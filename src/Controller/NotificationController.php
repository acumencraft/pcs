<?php

namespace App\Controller;

use App\Entity\Notification;
use App\Entity\User;
use App\Service\NotificationService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/notifications')]
#[IsGranted('ROLE_USER')]
class NotificationController extends AbstractController
{
    private $notificationService;
    private $entityManager;
    private $security;
    
    public function __construct(
        NotificationService $notificationService,
        EntityManagerInterface $entityManager,
        Security $security
    ) {
        $this->notificationService = $notificationService;
        $this->entityManager = $entityManager;
        $this->security = $security;
    }
    
    #[Route('/', name: 'app_notifications_index', methods: ['GET'])]
    public function index(): Response
    {
        // Get the current user
        $user = $this->security->getUser();
        if (!$user instanceof User) {
            return $this->redirectToRoute('app_login');
        }
        
        // Get notifications repository
        $repository = $this->entityManager->getRepository(Notification::class);
        
        // Get all notifications for the user
        $notifications = $repository->findByUser($user, 50);
        
        // Format the notifications
        $formattedNotifications = [];
        foreach ($notifications as $notification) {
            $formattedNotifications[] = $this->formatNotification($notification);
        }
        
        return $this->render('notification/index.html.twig', [
            'notifications' => $formattedNotifications,
            'unreadCount' => $repository->countUnreadByUser($user),
        ]);
    }
    
    #[Route('/list', name: 'app_notifications_list', methods: ['GET'])]
    public function list(Request $request): JsonResponse
    {
        // Get the current user
        $user = $this->security->getUser();
        if (!$user instanceof User) {
            return new JsonResponse(['error' => 'User not authenticated'], Response::HTTP_UNAUTHORIZED);
        }
        
        // Get notifications repository
        $repository = $this->entityManager->getRepository(Notification::class);
        
        // Get pagination parameters
        $limit = $request->query->getInt('limit', 20);
        $offset = $request->query->getInt('offset', 0);
        
        // Get notifications for the user
        $notifications = $repository->findByUser($user, $limit, $offset);
        
        // Format the notifications
        $formattedNotifications = [];
        foreach ($notifications as $notification) {
            $formattedNotifications[] = $this->formatNotification($notification);
        }
        
        return new JsonResponse([
            'notifications' => $formattedNotifications,
            'unreadCount' => $repository->countUnreadByUser($user),
            'total' => count($repository->findByUser($user, 1000)), // Approximation
        ]);
    }
    
    #[Route('/unread', name: 'app_notifications_unread', methods: ['GET'])]
    public function unread(): JsonResponse
    {
        // Get the current user
        $user = $this->security->getUser();
        if (!$user instanceof User) {
            return new JsonResponse(['error' => 'User not authenticated'], Response::HTTP_UNAUTHORIZED);
        }
        
        // Get notifications repository
        $repository = $this->entityManager->getRepository(Notification::class);
        
        // Get unread notifications
        $notifications = $repository->findUnreadByUser($user);
        
        // Format the notifications
        $formattedNotifications = [];
        foreach ($notifications as $notification) {
            $formattedNotifications[] = $this->formatNotification($notification);
        }
        
        return new JsonResponse([
            'notifications' => $formattedNotifications,
            'unreadCount' => count($notifications),
        ]);
    }
    
    #[Route('/mark-read/{id}', name: 'app_notifications_mark_read', methods: ['POST'])]
    public function markAsRead(Notification $notification): JsonResponse
    {
        // Get the current user
        $user = $this->security->getUser();
        if (!$user instanceof User) {
            return new JsonResponse(['error' => 'User not authenticated'], Response::HTTP_UNAUTHORIZED);
        }
        
        // Check if the notification belongs to the user
        if ($notification->getRecipient() !== $user) {
            return new JsonResponse(['error' => 'Unauthorized'], Response::HTTP_FORBIDDEN);
        }
        
        // Mark the notification as read
        $this->notificationService->markAsRead($notification);
        
        return new JsonResponse(['success' => true]);
    }
    
    #[Route('/mark-all-read', name: 'app_notifications_mark_all_read', methods: ['POST'])]
    public function markAllAsRead(): JsonResponse
    {
        // Get the current user
        $user = $this->security->getUser();
        if (!$user instanceof User) {
            return new JsonResponse(['error' => 'User not authenticated'], Response::HTTP_UNAUTHORIZED);
        }
        
        // Mark all notifications as read
        $count = $this->notificationService->markAllAsRead($user);
        
        return new JsonResponse([
            'success' => true,
            'count' => $count,
        ]);
    }
    
    #[Route('/count', name: 'app_notifications_count', methods: ['GET'])]
    public function count(): JsonResponse
    {
        // Get the current user
        $user = $this->security->getUser();
        if (!$user instanceof User) {
            return new JsonResponse(['error' => 'User not authenticated'], Response::HTTP_UNAUTHORIZED);
        }
        
        // Get notifications repository
        $repository = $this->entityManager->getRepository(Notification::class);
        
        // Get the count of unread notifications
        $count = $repository->countUnreadByUser($user);
        
        return new JsonResponse(['count' => $count]);
    }
    
    /**
     * Format a notification for the response
     */
    private function formatNotification(Notification $notification): array
    {
        return [
            'id' => $notification->getId(),
            'type' => $notification->getType(),
            'message' => $notification->getMessage(),
            'message_ka' => $notification->getMessageKa(),
            'isRead' => $notification->isRead(),
            'createdAt' => $notification->getCreatedAt()->format('Y-m-d H:i:s'),
            'readAt' => $notification->getReadAt() ? $notification->getReadAt()->format('Y-m-d H:i:s') : null,
            'sender' => $notification->getSender() ? [
                'id' => $notification->getSender()->getId(),
                'email' => $notification->getSender()->getEmail(),
            ] : null,
            'contentId' => $notification->getContentId(),
            'contentType' => $notification->getContentType(),
            'actionUrl' => $notification->getActionUrl(),
        ];
    }
}