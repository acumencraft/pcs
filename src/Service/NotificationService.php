<?php

namespace App\Service;

use App\Entity\User;
use App\Entity\Notification;
use App\Repository\ReviewRepository;
use App\Repository\NotificationRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

class NotificationService
{
    private Security $security;
    private ReviewRepository $reviewRepository;
    private EntityManagerInterface $entityManager;
    private UrlGeneratorInterface $urlGenerator;
    
    public function __construct(
        Security $security,
        ReviewRepository $reviewRepository,
        EntityManagerInterface $entityManager,
        UrlGeneratorInterface $urlGenerator
    ) {
        $this->security = $security;
        $this->reviewRepository = $reviewRepository;
        $this->entityManager = $entityManager;
        $this->urlGenerator = $urlGenerator;
    }
    
    /**
     * Get pending review notifications for the current user
     * 
     * @return array Array of notifications
     */
    public function getPendingReviewNotifications(): array
    {
        $user = $this->security->getUser();
        if (!$user || !$this->security->isGranted('ROLE_REVIEWER')) {
            return [];
        }
        
        $pendingReviews = $this->reviewRepository->findPendingByReviewer($user);
        $notifications = [];
        
        foreach ($pendingReviews as $review) {
            $dueText = '';
            // Check if assignedAt is set
            if ($review->getAssignedAt()) {
                $now = new \DateTime();
                // Calculate 7 days from assignment as due date
                $dueDate = (clone $review->getAssignedAt())->modify('+7 days');
                $daysUntilDue = $now->diff($dueDate)->days;
                
                if ($dueDate < $now) {
                    $dueText = '<span class="text-danger">Overdue</span>';
                } elseif ($daysUntilDue <= 1) {
                    $dueText = '<span class="text-warning">Due today</span>';
                } elseif ($daysUntilDue <= 3) {
                    $dueText = '<span class="text-warning">Due soon</span>';
                }
            }
            
            $contentType = $review->getContentType();
            $contentId = $review->getContentId();
            $contentClass = $review->getContentClass();
            
            // Get the actual content object
            $content = $this->getContentObject($contentClass, $contentId);
            
            if ($content) {
                $title = method_exists($content, 'getTitle') ? $content->getTitle() : 'Content #' . $contentId;
                $notifications[] = [
                    'type' => 'review',
                    'title' => 'Review needed: ' . $title,
                    'message' => 'You have a pending review for ' . $contentType,
                    'due' => $dueText,
                    'link' => '/review/complete/' . $review->getId(),
                    'date' => $review->getAssignedAt(),
                ];
            }
        }
        
        return $notifications;
    }
    
    /**
     * Get content feedback notifications for the current user
     * 
     * @return array Array of notifications
     */
    public function getContentFeedbackNotifications(): array
    {
        $user = $this->security->getUser();
        if (!$user) {
            return [];
        }
        
        // Find reviews for content created by the user
        $contentReviews = $this->reviewRepository->findCompletedReviewsByAuthorId($user->getId());
        $notifications = [];
        
        foreach ($contentReviews as $review) {
            $contentType = $review->getContentType();
            $contentId = $review->getContentId();
            $contentClass = $review->getContentClass();
            
            // Get the actual content object
            $content = $this->getContentObject($contentClass, $contentId);
            
            if ($content) {
                $title = method_exists($content, 'getTitle') ? $content->getTitle() : 'Content #' . $contentId;
                $notifications[] = [
                    'type' => 'feedback',
                    'title' => ($review->isApproved() ? 'Content approved' : 'Revision needed') . ': ' . $title,
                    'message' => 'Review completed by ' . $review->getReviewer()->getFullName(),
                    'status' => $review->isApproved() ? 'approved' : 'rejected',
                    'link' => '/review/view/' . $review->getId(),
                    'date' => $review->getCompletedAt(),
                ];
            }
        }
        
        return $notifications;
    }
    
    /**
     * Get content object from content class and id
     *
     * @param string $contentClass The fully qualified class name
     * @param int $contentId The content ID
     * @return object|null The content object or null if not found
     */
    private function getContentObject(string $contentClass, int $contentId): ?object
    {
        if (!class_exists($contentClass)) {
            return null;
        }
        
        return $this->entityManager->getRepository($contentClass)->find($contentId);
    }
    
    /**
     * Get all notifications for the current user
     * 
     * @return array Array of notifications
     */
    public function getAllNotifications(): array
    {
        $notifications = array_merge(
            $this->getPendingReviewNotifications(),
            $this->getContentFeedbackNotifications()
        );
        
        // Sort by date, newest first
        usort($notifications, function($a, $b) {
            return $b['date'] <=> $a['date'];
        });
        
        return $notifications;
    }
    
    /**
     * Count unread notifications for the current user
     * 
     * @return int Number of unread notifications
     */
    public function countUnreadNotifications(): int
    {
        $user = $this->security->getUser();
        if (!$user instanceof User) {
            return 0;
        }

        $repo = $this->entityManager->getRepository(Notification::class);
        return $repo->countUnreadByUser($user);
    }
    
    /**
     * Create a notification
     *
     * @param string $type Notification type
     * @param User $recipient Recipient user
     * @param string $message Notification message
     * @param string|null $messageKa Georgian message (optional)
     * @param User|null $sender Sender user (optional)
     * @param int|null $contentId Content ID (optional)
     * @param string|null $contentType Content type (optional)
     * @param string|null $actionUrl Action URL (optional)
     * @return Notification The created notification
     */
    public function createNotification(
        string $type,
        User $recipient,
        string $message,
        ?string $messageKa = null,
        ?User $sender = null,
        ?int $contentId = null,
        ?string $contentType = null,
        ?string $actionUrl = null
    ): Notification {
        $notification = new Notification();
        $notification->setType($type);
        $notification->setRecipient($recipient);
        $notification->setMessage($message);
        $notification->setMessageKa($messageKa);
        $notification->setSender($sender);
        $notification->setContentId($contentId);
        $notification->setContentType($contentType);
        $notification->setActionUrl($actionUrl);
        
        $this->entityManager->persist($notification);
        $this->entityManager->flush();
        
        return $notification;
    }
    
    /**
     * Create a content-related notification
     *
     * @param string $type Notification type
     * @param User $recipient Recipient user
     * @param string $message Notification message
     * @param string|null $messageKa Georgian message (optional)
     * @param object $content Content entity
     * @param User|null $sender Sender user (optional)
     * @param string|null $route Route name for action URL (optional)
     * @param array $routeParams Route parameters for action URL (optional)
     * @return Notification The created notification
     */
    public function createContentNotification(
        string $type,
        User $recipient,
        string $message,
        ?string $messageKa,
        object $content,
        ?User $sender = null,
        ?string $route = null,
        array $routeParams = []
    ): Notification {
        $contentId = method_exists($content, 'getId') ? $content->getId() : null;
        $contentType = get_class($content);
        
        $actionUrl = null;
        if ($route) {
            $actionUrl = $this->urlGenerator->generate($route, $routeParams, UrlGeneratorInterface::ABSOLUTE_URL);
        }
        
        return $this->createNotification(
            $type,
            $recipient,
            $message,
            $messageKa,
            $sender,
            $contentId,
            $contentType,
            $actionUrl
        );
    }
    
    /**
     * Create a content submission notification
     *
     * @param object $content Content entity
     * @param User $author Content author
     * @param User[] $reviewers Reviewers to notify
     * @return void
     */
    public function notifyContentSubmission(object $content, User $author, array $reviewers): void
    {
        $contentId = method_exists($content, 'getId') ? $content->getId() : null;
        $contentType = get_class($content);
        $contentTitle = method_exists($content, 'getTitle') ? $content->getTitle() : 'Content';
        
        // Base route and params
        $route = 'admin_content_approval_' . $this->getContentTypeName($contentType) . '_detail';
        $routeParams = ['entityId' => $contentId];
        
        // Notify reviewers
        foreach ($reviewers as $reviewer) {
            $message = sprintf('New content "%s" has been submitted for review', $contentTitle);
            $messageKa = sprintf('ახალი კონტენტი "%s" გადაეცა განსახილველად', $contentTitle);
            
            $this->createContentNotification(
                Notification::TYPE_CONTENT_SUBMITTED,
                $reviewer,
                $message,
                $messageKa,
                $content,
                $author,
                $route,
                $routeParams
            );
        }
    }
    
    /**
     * Create a content approval notification
     *
     * @param object $content Content entity
     * @param User $approver User who approved the content
     * @param User $author Content author
     * @return void
     */
    public function notifyContentApproval(object $content, User $approver, User $author): void
    {
        $contentId = method_exists($content, 'getId') ? $content->getId() : null;
        $contentType = get_class($content);
        $contentTitle = method_exists($content, 'getTitle') ? $content->getTitle() : 'Content';
        
        // Base route and params
        $route = 'admin_content_approval_' . $this->getContentTypeName($contentType) . '_detail';
        $routeParams = ['entityId' => $contentId];
        
        // Notify author
        $message = sprintf('Your content "%s" has been approved', $contentTitle);
        $messageKa = sprintf('თქვენი კონტენტი "%s" დამტკიცებულია', $contentTitle);
        
        $this->createContentNotification(
            Notification::TYPE_CONTENT_APPROVED,
            $author,
            $message,
            $messageKa,
            $content,
            $approver,
            $route,
            $routeParams
        );
    }
    
    /**
     * Create a new version notification
     *
     * @param object $content Content entity
     * @param User $editor User who created the new version
     * @param int $versionNumber Version number
     * @param User[] $notifyUsers Users to notify
     * @return void
     */
    public function notifyNewVersion(object $content, User $editor, int $versionNumber, array $notifyUsers): void
    {
        $contentId = method_exists($content, 'getId') ? $content->getId() : null;
        $contentType = get_class($content);
        $contentTitle = method_exists($content, 'getTitle') ? $content->getTitle() : 'Content';
        
        // Base route and params
        $route = 'admin_content_approval_' . $this->getContentTypeName($contentType) . '_detail';
        $routeParams = ['entityId' => $contentId];
        
        foreach ($notifyUsers as $user) {
            // Skip if user is the editor
            if ($user->getId() === $editor->getId()) {
                continue;
            }
            
            $message = sprintf('New version (v%d) of "%s" has been created', $versionNumber, $contentTitle);
            $messageKa = sprintf('შეიქმნა "%s"-ის ახალი ვერსია (v%d)', $contentTitle, $versionNumber);
            
            $this->createContentNotification(
                Notification::TYPE_VERSION_CREATED,
                $user,
                $message,
                $messageKa,
                $content,
                $editor,
                $route,
                $routeParams
            );
        }
    }
    
    /**
     * Mark a notification as read
     *
     * @param Notification $notification The notification
     * @return void
     */
    public function markAsRead(Notification $notification): void
    {
        $notification->setIsRead(true);
        $this->entityManager->flush();
    }
    
    /**
     * Mark all notifications as read for a user
     *
     * @param User $user The user
     * @return int Number of notifications marked as read
     */
    public function markAllAsRead(User $user): int
    {
        $repo = $this->entityManager->getRepository(Notification::class);
        return $repo->markAllAsRead($user);
    }
    
    /**
     * Get the content type name for URL generation
     *
     * @param string $contentType Full class name
     * @return string Simplified content type name
     */
    private function getContentTypeName(string $contentType): string
    {
        $parts = explode('\\', $contentType);
        $className = end($parts);
        return strtolower(preg_replace('/(?<!^)[A-Z]/', '-$0', $className));
    }
}