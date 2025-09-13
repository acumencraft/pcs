<?php

namespace App\Security\Voter;

use App\Entity\User;
use App\Enum\ContentStatus;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\Security\Core\User\UserInterface;

class ContentVoter extends Voter
{
    // Define constants for actions
    const VIEW = 'view';
    const EDIT = 'edit';
    const CREATE = 'create';
    const DELETE = 'delete';
    const PUBLISH = 'publish';
    const ARCHIVE = 'archive';
    const SUBMIT = 'submit';
    const REJECT = 'reject';
    const REVIEW = 'review';
    const COMMENT = 'comment';

    private Security $security;

    public function __construct(Security $security)
    {
        $this->security = $security;
    }

    protected function supports(string $attribute, $subject): bool
    {
        // Only vote on our supported attributes
        if (!in_array($attribute, [
            self::VIEW, 
            self::EDIT, 
            self::CREATE, 
            self::DELETE, 
            self::PUBLISH, 
            self::ARCHIVE,
            self::SUBMIT,
            self::REJECT,
            self::REVIEW,
            self::COMMENT
        ])) {
            return false;
        }

        // If we're checking CREATE permission, no subject is needed
        if ($attribute === self::CREATE) {
            return true;
        }

        // Check if subject has necessary methods for other permissions
        if (is_object($subject)) {
            // All content should have status method for permission checks
            return method_exists($subject, 'getStatus');
        }

        return false;
    }

    protected function voteOnAttribute(string $attribute, $subject, TokenInterface $token): bool
    {
        $user = $token->getUser();
        
        // If the user is anonymous, deny access
        if (!$user instanceof UserInterface) {
            return false;
        }

        // ROLE_ADMIN can do anything
        if ($this->security->isGranted('ROLE_ADMIN')) {
            return true;
        }

        // For CREATE permission, we don't need a subject
        if ($attribute === self::CREATE) {
            // Editors and reviewers can create content
            return $this->security->isGranted('ROLE_EDITOR') || $this->security->isGranted('ROLE_REVIEWER');
        }

        // For other permissions, get content details
        $isOwner = $this->isContentOwner($subject, $user);
        $status = $subject->getStatus();
        $isSubmitted = method_exists($subject, 'isSubmitted') ? $subject->isSubmitted() : false;
        $hasReviews = method_exists($subject, 'hasReviews') ? $subject->hasReviews() : false;

        return match($attribute) {
            self::VIEW => $this->canView($subject, $user, $isOwner, $status),
            self::EDIT => $this->canEdit($subject, $user, $isOwner, $status, $isSubmitted),
            self::DELETE => $this->canDelete($subject, $user, $isOwner, $status, $isSubmitted),
            self::PUBLISH => $this->canPublish($user, $status, $isSubmitted, $hasReviews),
            self::ARCHIVE => $this->canArchive($user, $status),
            self::SUBMIT => $this->canSubmit($subject, $user, $isOwner, $status, $isSubmitted),
            self::REJECT => $this->canReject($user, $status, $isSubmitted),
            self::REVIEW => $this->canReview($user, $status, $isSubmitted),
            self::COMMENT => $this->canComment($subject, $user, $isOwner, $status),
            default => false,
        };
    }

    /**
     * Check if user is the owner of the content
     */
    private function isContentOwner(object $content, UserInterface $user): bool
    {
        if (method_exists($content, 'getCreatedBy') && $content->getCreatedBy() === $user) {
            return true;
        }
        
        if (method_exists($content, 'getAuthor') && $content->getAuthor() === $user) {
            return true;
        }
        
        return false;
    }
    
    /**
     * Check if user can view content
     */
    private function canView(object $content, UserInterface $user, bool $isOwner, ContentStatus $status): bool
    {
        // Editors and reviewers can view anything
        if ($this->security->isGranted('ROLE_EDITOR') || $this->security->isGranted('ROLE_REVIEWER')) {
            return true;
        }
        
        // Regular users can view their own content or published content
        if ($this->security->isGranted('ROLE_USER')) {
            return $isOwner || $status === ContentStatus::PUBLISHED;
        }
        
        // Public users can only view published content
        return $status === ContentStatus::PUBLISHED;
    }
    
    /**
     * Check if user can edit content
     */
    private function canEdit(object $content, UserInterface $user, bool $isOwner, ContentStatus $status, bool $isSubmitted): bool
    {
        // Editors can edit draft content or their own content
        if ($this->security->isGranted('ROLE_EDITOR')) {
            return $status === ContentStatus::DRAFT || $isOwner;
        }
        
        // Reviewers can edit draft content if they are owners or if it's submitted for review
        if ($this->security->isGranted('ROLE_REVIEWER')) {
            if ($isOwner) {
                return $status === ContentStatus::DRAFT;
            }
            // Can edit content submitted for review to make minor corrections
            return $status === ContentStatus::DRAFT && $isSubmitted;
        }
        
        // Regular users can only edit their own draft content that's not submitted
        if ($this->security->isGranted('ROLE_USER')) {
            return $isOwner && $status === ContentStatus::DRAFT && !$isSubmitted;
        }
        
        return false;
    }
    
    /**
     * Check if user can delete content
     */
    private function canDelete(object $content, UserInterface $user, bool $isOwner, ContentStatus $status, bool $isSubmitted): bool
    {
        // Editors can delete draft content or their own content
        if ($this->security->isGranted('ROLE_EDITOR')) {
            return $status === ContentStatus::DRAFT || $isOwner;
        }
        
        // Reviewers can only delete their own draft content
        if ($this->security->isGranted('ROLE_REVIEWER')) {
            return $isOwner && $status === ContentStatus::DRAFT;
        }
        
        // Regular users can only delete their own draft content that's not submitted
        if ($this->security->isGranted('ROLE_USER')) {
            return $isOwner && $status === ContentStatus::DRAFT && !$isSubmitted;
        }
        
        return false;
    }
    
    /**
     * Check if user can publish content
     */
    private function canPublish(UserInterface $user, ContentStatus $status, bool $isSubmitted, bool $hasReviews): bool
    {
        // Editors can publish content
        if ($this->security->isGranted('ROLE_EDITOR')) {
            // Content must be in draft status and submitted for review
            if ($status === ContentStatus::DRAFT && $isSubmitted) {
                // For enhanced workflow, require at least one review before publishing
                return !$this->requireReviewsBeforePublishing() || $hasReviews;
            }
            return false;
        }
        
        return false;
    }
    
    /**
     * Check if reviews are required before publishing
     * This could be a configurable setting in the future
     */
    private function requireReviewsBeforePublishing(): bool
    {
        // Feature flag for requiring reviews
        return true; // Change to false to disable mandatory reviews
    }
    
    /**
     * Check if user can archive content
     */
    private function canArchive(UserInterface $user, ContentStatus $status): bool
    {
        // Only editors can archive content
        if (!$this->security->isGranted('ROLE_EDITOR')) {
            return false;
        }
        
        // Content must be published to be archived
        return $status === ContentStatus::PUBLISHED;
    }
    
    /**
     * Check if user can submit content for review
     */
    private function canSubmit(object $content, UserInterface $user, bool $isOwner, ContentStatus $status, bool $isSubmitted): bool
    {
        // Content must be in draft status and not already submitted
        if ($status !== ContentStatus::DRAFT || $isSubmitted) {
            return false;
        }
        
        // User must be the owner of the content
        return $isOwner;
    }
    
    /**
     * Check if user can reject submitted content
     */
    private function canReject(UserInterface $user, ContentStatus $status, bool $isSubmitted): bool
    {
        // Editors can reject any content
        if ($this->security->isGranted('ROLE_EDITOR')) {
            return $status === ContentStatus::DRAFT && $isSubmitted;
        }
        
        // Reviewers can also reject content
        if ($this->security->isGranted('ROLE_REVIEWER')) {
            return $status === ContentStatus::DRAFT && $isSubmitted;
        }
        
        return false;
    }
    
    /**
     * Check if user can review content
     */
    private function canReview(UserInterface $user, ContentStatus $status, bool $isSubmitted): bool
    {
        // Content must be submitted for review
        if ($status !== ContentStatus::DRAFT || !$isSubmitted) {
            return false;
        }
        
        // Editors and reviewers can review content
        return $this->security->isGranted('ROLE_REVIEWER') || $this->security->isGranted('ROLE_EDITOR');
    }
    
    /**
     * Check if user can comment on content
     */
    private function canComment(object $content, UserInterface $user, bool $isOwner, ContentStatus $status): bool
    {
        // Any authenticated user can comment on published content
        if ($status === ContentStatus::PUBLISHED) {
            return true;
        }
        
        // Editors and reviewers can comment on any content
        if ($this->security->isGranted('ROLE_EDITOR') || $this->security->isGranted('ROLE_REVIEWER')) {
            return true;
        }
        
        // Content owners can comment on their own content
        return $isOwner;
    }
}
