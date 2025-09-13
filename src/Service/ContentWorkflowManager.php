<?php

namespace App\Service;

use App\Entity\User;
use App\Enum\ContentStatus;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\HttpFoundation\Session\Flash\FlashBagInterface;

class ContentWorkflowManager
{
    private EntityManagerInterface $entityManager;
    private Security $security;
    private FlashBagInterface $flashBag;
    private ?ReviewService $reviewService = null;

    public function __construct(
        EntityManagerInterface $entityManager,
        Security $security,
        FlashBagInterface $flashBag,
        ReviewService $reviewService = null
    ) {
        $this->entityManager = $entityManager;
        $this->security = $security;
        $this->flashBag = $flashBag;
        $this->reviewService = $reviewService;
    }

    /**
     * Submit content for review
     */
    public function submitForReview(object $content): bool
    {
        if (!method_exists($content, 'setIsSubmitted') || !method_exists($content, 'setSubmittedAt')) {
            throw new \InvalidArgumentException('Content object must have setIsSubmitted and setSubmittedAt methods');
        }

        try {
            $content->setIsSubmitted(true);
            $content->setSubmittedAt(new \DateTimeImmutable());
            $this->entityManager->flush();
            
            // Add flash message
            $this->flashBag->add('success', 'კონტენტი წარმატებით გაიგზავნა განხილვაზე');
            
            return true;
        } catch (\Exception $e) {
            $this->flashBag->add('danger', 'შეცდომა: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Publish content
     */
    public function publishContent(object $content): bool
    {
        if (!$this->security->isGranted('ROLE_EDITOR')) {
            throw new \Exception('კონტენტის გამოქვეყნება შეუძლიათ მხოლოდ რედაქტორებს და ადმინისტრატორებს');
        }

        if (!method_exists($content, 'setStatus') || !method_exists($content, 'setPublishedAt')) {
            throw new \InvalidArgumentException('Content object must have setStatus and setPublishedAt methods');
        }
        
        // Check if reviews are required and if content has enough approvals
        if ($this->reviewService && $this->requiresReviewBeforePublishing($content)) {
            if (!$this->reviewService->hasEnoughApprovals($content)) {
                $this->flashBag->add('danger', 'კონტენტს სჭირდება მინიმუმ ერთი დამტკიცებული მიმოხილვა გამოქვეყნებამდე');
                return false;
            }
        }

        try {
            $content->setStatus(ContentStatus::PUBLISHED);
            $content->setPublishedAt(new \DateTimeImmutable());
            $content->setApprovedBy($this->security->getUser());
            
            $this->entityManager->flush();
            
            // Add flash message
            $this->flashBag->add('success', 'კონტენტი წარმატებით გამოქვეყნდა');
            
            return true;
        } catch (\Exception $e) {
            $this->flashBag->add('danger', 'შეცდომა: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Check if content requires review before publishing
     */
    private function requiresReviewBeforePublishing(object $content): bool
    {
        // If review service is not available, don't require reviews
        if (!$this->reviewService) {
            return false;
        }
        
        // Allow admins to bypass review requirements
        if ($this->security->isGranted('ROLE_ADMIN')) {
            return false;
        }
        
        // By default, require reviews for all content
        return true;
    }

    /**
     * Archive content
     */
    public function archiveContent(object $content): bool
    {
        if (!$this->security->isGranted('ROLE_EDITOR')) {
            throw new \Exception('კონტენტის არქივირება შეუძლიათ მხოლოდ რედაქტორებს და ადმინისტრატორებს');
        }

        if (!method_exists($content, 'setStatus') || !method_exists($content, 'setArchivedAt')) {
            throw new \InvalidArgumentException('Content object must have setStatus and setArchivedAt methods');
        }

        try {
            $content->setStatus(ContentStatus::ARCHIVED);
            $content->setArchivedAt(new \DateTimeImmutable());
            
            $this->entityManager->flush();
            
            // Add flash message
            $this->flashBag->add('success', 'კონტენტი წარმატებით დაარქივდა');
            
            return true;
        } catch (\Exception $e) {
            $this->flashBag->add('danger', 'შეცდომა: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Reject submitted content
     */
    public function rejectContent(object $content, string $reason = ''): bool
    {
        if (!$this->security->isGranted('ROLE_EDITOR')) {
            throw new \Exception('კონტენტის უარყოფა შეუძლიათ მხოლოდ რედაქტორებს და ადმინისტრატორებს');
        }

        if (!method_exists($content, 'setIsSubmitted') || !method_exists($content, 'setSubmittedAt')) {
            throw new \InvalidArgumentException('Content object must have setIsSubmitted and setSubmittedAt methods');
        }

        try {
            $content->setIsSubmitted(false);
            
            // Add rejection reason if field exists
            if (method_exists($content, 'setRejectionReason')) {
                $content->setRejectionReason($reason);
            }
            
            // Add rejection timestamp if field exists
            if (method_exists($content, 'setRejectedAt')) {
                $content->setRejectedAt(new \DateTimeImmutable());
            }
            
            // Add rejector if field exists
            if (method_exists($content, 'setRejectedBy')) {
                $content->setRejectedBy($this->security->getUser());
            }
            
            $this->entityManager->flush();
            
            // Add flash message
            $this->flashBag->add('warning', 'კონტენტი უარყოფილია და დაბრუნებულია დრაფტის სტატუსით');
            
            return true;
        } catch (\Exception $e) {
            $this->flashBag->add('danger', 'შეცდომა: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Check if user can edit content
     */
    public function canEditContent(object $content): bool
    {
        $user = $this->security->getUser();
        
        // Admins can edit anything
        if ($this->security->isGranted('ROLE_ADMIN')) {
            return true;
        }
        
        // Editors can edit their own content or content in draft status
        if ($this->security->isGranted('ROLE_EDITOR')) {
            // Check ownership
            $isOwner = false;
            if (method_exists($content, 'getCreatedBy') && $content->getCreatedBy() === $user) {
                $isOwner = true;
            } elseif (method_exists($content, 'getAuthor') && $content->getAuthor() === $user) {
                $isOwner = true;
            }
            
            // Check status
            $isDraft = false;
            if (method_exists($content, 'getStatus')) {
                $isDraft = $content->getStatus() === ContentStatus::DRAFT;
            }
            
            return $isOwner || $isDraft;
        }
        
        // Regular users can only edit their own draft content that's not submitted
        if ($this->security->isGranted('ROLE_USER')) {
            // Check ownership
            $isOwner = false;
            if (method_exists($content, 'getCreatedBy') && $content->getCreatedBy() === $user) {
                $isOwner = true;
            } elseif (method_exists($content, 'getAuthor') && $content->getAuthor() === $user) {
                $isOwner = true;
            }
            
            // Check status
            $isDraft = false;
            if (method_exists($content, 'getStatus')) {
                $isDraft = $content->getStatus() === ContentStatus::DRAFT;
            }
            
            // Check if not submitted
            $isNotSubmitted = true;
            if (method_exists($content, 'isSubmitted')) {
                $isNotSubmitted = !$content->isSubmitted();
            }
            
            return $isOwner && $isDraft && $isNotSubmitted;
        }
        
        return false;
    }

    /**
     * Get statistics for content by status
     */
    public function getContentStatistics(): array
    {
        $stats = [
            'total' => 0,
            'draft' => 0,
            'submitted' => 0,
            'published' => 0,
            'archived' => 0,
            'byType' => []
        ];
        
        // Placeholder for actual database queries
        // In a real implementation, this would query the database for counts
        
        return $stats;
    }
    
    /**
     * Assign content to reviewers
     */
    public function assignReviewers(object $content, array $reviewerIds): array
    {
        if (!$this->reviewService) {
            throw new \RuntimeException('Review service is not available');
        }
        
        return $this->reviewService->assignReviewers($content, $reviewerIds);
    }
    
    /**
     * Get reviews for content
     */
    public function getReviewsForContent(object $content): array
    {
        if (!$this->reviewService) {
            return [];
        }
        
        return $this->reviewService->getReviewsForContent($content);
    }
    
    /**
     * Check if content has required approvals
     */
    public function hasRequiredApprovals(object $content): bool
    {
        if (!$this->reviewService) {
            return true; // If review system is not available, assume it's fine
        }
        
        return $this->reviewService->hasEnoughApprovals($content);
    }
}
