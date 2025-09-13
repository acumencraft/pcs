<?php

namespace App\Service;

use App\Entity\Review;
use App\Entity\User;
use App\Repository\ReviewRepository;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\HttpFoundation\RequestStack;

class ReviewService
{
    private EntityManagerInterface $entityManager;
    private ReviewRepository $reviewRepository;
    private UserRepository $userRepository;
    private Security $security;
    private RequestStack $requestStack;

    public function __construct(
        EntityManagerInterface $entityManager,
        ReviewRepository $reviewRepository,
        UserRepository $userRepository,
        Security $security,
        RequestStack $requestStack
    ) {
        $this->entityManager = $entityManager;
        $this->reviewRepository = $reviewRepository;
        $this->userRepository = $userRepository;
        $this->security = $security;
        $this->requestStack = $requestStack;
    }

    /**
     * Create a new review for content
     */
    public function createReview(object $content, ?User $reviewer = null, string $comment = '', bool $approved = null): Review
    {
        // Extract content class and ID
        $contentClass = get_class($content);
        $contentId = $content->getId();
        $contentType = $this->getContentTypeFromClass($contentClass);
        
        // Create new review
        $review = new Review();
        $review->setContentClass($contentClass);
        $review->setContentId($contentId);
        $review->setContentType($contentType);
        $review->setComment($comment);
        $review->setApproved($approved);
        $review->setCreatedBy($this->security->getUser());
        
        // If reviewer is provided, assign them
        if ($reviewer) {
            $review->setReviewer($reviewer);
        }
        
        // Save the review
        $this->reviewRepository->save($review, true);
        
        return $review;
    }
    
    /**
     * Assign content to reviewers
     */
    public function assignReviewers(object $content, array $reviewerIds): array
    {
        $reviews = [];
        
        foreach ($reviewerIds as $reviewerId) {
            $reviewer = $this->userRepository->find($reviewerId);
            
            if (!$reviewer) {
                continue;
            }
            
            // Check if this reviewer can review (has ROLE_REVIEWER or higher)
            if (!$reviewer->hasRole('ROLE_REVIEWER') && !$reviewer->hasRole('ROLE_EDITOR')) {
                continue;
            }
            
            // Create a review assignment
            $review = $this->createReview(
                $content,
                $reviewer,
                'შექმნილია ავტომატურად განსახილველად',
                null // null means pending review
            );
            
            $reviews[] = $review;
        }
        
        if (count($reviews) > 0) {
            $this->requestStack->getSession()->getFlashBag()->add('success', count($reviews) . ' მიმომხილველი დანიშნულია');
        } else {
            $this->requestStack->getSession()->getFlashBag()->add('warning', 'მიმომხილველები ვერ დაინიშნა');
        }
        
        return $reviews;
    }
    
    /**
     * Complete a review
     */
    public function completeReview(Review $review, bool $approved, string $comment, string $improvements = null): void
    {
        $review->setApproved($approved);
        $review->setComment($comment);
        
        if ($improvements) {
            $review->setImprovements($improvements);
        }
        
        $this->reviewRepository->save($review, true);
        
        $this->requestStack->getSession()->getFlashBag()->add('success', 'მიმოხილვა წარმატებით დასრულდა');
    }
    
    /**
     * Check if content has enough approvals to be published
     */
    public function hasEnoughApprovals(object $content): bool
    {
        $contentClass = get_class($content);
        $contentId = $content->getId();
        
        // Get all reviews for this content
        $reviews = $this->reviewRepository->findByContent($contentClass, $contentId);
        
        // Filter to approved reviews
        $approvedReviews = array_filter($reviews, function($review) {
            return $review->isApproved() === true;
        });
        
        // Get required approvals count
        $requiredApprovals = method_exists($content, 'getRequiredReviewsCount') 
            ? $content->getRequiredReviewsCount()
            : 1;
        
        return count($approvedReviews) >= $requiredApprovals;
    }
    
    /**
     * Get all reviews for content
     */
    public function getReviewsForContent(object $content): array
    {
        $contentClass = get_class($content);
        $contentId = $content->getId();
        
        return $this->reviewRepository->findByContent($contentClass, $contentId);
    }
    
    /**
     * Get pending reviews for a reviewer
     */
    public function getPendingReviewsForReviewer(User $reviewer): array
    {
        return $this->reviewRepository->findPendingByReviewer($reviewer->getId());
    }
    
    /**
     * Get content type string from class name
     */
    private function getContentTypeFromClass(string $className): string
    {
        // Extract the short class name
        $parts = explode('\\', $className);
        $shortName = end($parts);
        
        // Convert CamelCase to snake_case
        $snakeCase = strtolower(preg_replace('/(?<!^)[A-Z]/', '_$0', $shortName));
        
        return $snakeCase;
    }
}