<?php

namespace App\Twig;

use Symfony\Bundle\SecurityBundle\Security;
use Twig\Extension\AbstractExtension;
use Twig\TwigFunction;

class RoleExtension extends AbstractExtension
{
    private Security $security;

    public function __construct(Security $security)
    {
        $this->security = $security;
    }

    public function getFunctions(): array
    {
        return [
            new TwigFunction('can_create_content', [$this, 'canCreateContent']),
            new TwigFunction('can_edit_content', [$this, 'canEditContent']),
            new TwigFunction('can_delete_content', [$this, 'canDeleteContent']),
            new TwigFunction('can_approve_content', [$this, 'canApproveContent']),
            new TwigFunction('can_reject_content', [$this, 'canRejectContent']),
            new TwigFunction('can_manage_users', [$this, 'canManageUsers']),
            new TwigFunction('get_content_actions', [$this, 'getContentActions']),
            new TwigFunction('get_user_role_label', [$this, 'getUserRoleLabel']),
            new TwigFunction('get_status_badge', [$this, 'getStatusBadge']),
        ];
    }

    /**
     * Check if the current user can create content
     */
    public function canCreateContent(): bool
    {
        return $this->security->isGranted('ROLE_EDITOR') || $this->security->isGranted('ROLE_REVIEWER');
    }

    /**
     * Check if the current user can edit content
     */
    public function canEditContent(object $content = null): bool
    {
        // Admins can edit any content
        if ($this->security->isGranted('ROLE_ADMIN')) {
            return true;
        }
        
        // Editors can edit content if they created it or if status is draft
        if ($this->security->isGranted('ROLE_EDITOR')) {
            if (!$content) {
                return true;
            }
            
            // If the content has a createdBy or author property, check ownership
            if ((method_exists($content, 'getCreatedBy') && $content->getCreatedBy() === $this->security->getUser()) ||
                (method_exists($content, 'getAuthor') && $content->getAuthor() === $this->security->getUser())) {
                return true;
            }
            
            // Check status if available
            if (method_exists($content, 'getStatus')) {
                return $content->getStatus()->value === 'draft';
            }
            
            return true;
        }
        
        // Reviewers can edit content if they created it or if it's submitted for review
        if ($this->security->isGranted('ROLE_REVIEWER')) {
            if (!$content) {
                return true;
            }
            
            // Check if user is the creator/author of the content
            $isOwner = false;
            if (method_exists($content, 'getCreatedBy') && $content->getCreatedBy() === $this->security->getUser()) {
                $isOwner = true;
            } elseif (method_exists($content, 'getAuthor') && $content->getAuthor() === $this->security->getUser()) {
                $isOwner = true;
            }
            
            // If owner, can edit draft content
            if ($isOwner && method_exists($content, 'getStatus') && $content->getStatus()->value === 'draft') {
                return true;
            }
            
            // Reviewers can make edits to submitted content
            $isSubmitted = false;
            if (method_exists($content, 'isSubmitted')) {
                $isSubmitted = $content->isSubmitted();
            }
            
            return method_exists($content, 'getStatus') && 
                   $content->getStatus()->value === 'draft' && 
                   $isSubmitted;
        }
        
        // Regular users can edit only their own draft content
        if ($this->security->isGranted('ROLE_USER')) {
            if (!$content) {
                return false;
            }
            
            // Check if user is the creator/author of the content
            $isOwner = false;
            if (method_exists($content, 'getCreatedBy') && $content->getCreatedBy() === $this->security->getUser()) {
                $isOwner = true;
            } elseif (method_exists($content, 'getAuthor') && $content->getAuthor() === $this->security->getUser()) {
                $isOwner = true;
            }
            
            // Check if content is in draft status
            $isDraft = false;
            if (method_exists($content, 'getStatus')) {
                $isDraft = $content->getStatus()->value === 'draft';
            }
            
            // Check if content is not submitted
            $isNotSubmitted = true;
            if (method_exists($content, 'isSubmitted')) {
                $isNotSubmitted = !$content->isSubmitted();
            }
            
            return $isOwner && $isDraft && $isNotSubmitted;
        }
        
        return false;
    }

    /**
     * Check if the current user can manage users
     */
    public function canManageUsers(): bool
    {
        return $this->security->isGranted('ROLE_ADMIN');
    }

    /**
     * Get available actions for content based on user role and content status
     */
    public function getContentActions(object $content): array
    {
        $actions = [];
        $user = $this->security->getUser();
        $isOwner = false;
        $status = null;
        
        // Check ownership
        if (method_exists($content, 'getCreatedBy') && $content->getCreatedBy() === $user) {
            $isOwner = true;
        } elseif (method_exists($content, 'getAuthor') && $content->getAuthor() === $user) {
            $isOwner = true;
        }
        
        // Get status
        if (method_exists($content, 'getStatus')) {
            $status = $content->getStatus()->value;
        }
        
        // Add actions based on role and status
        if ($this->security->isGranted('ROLE_ADMIN')) {
            // Admins can perform all actions
            $actions[] = 'view';
            $actions[] = 'edit';
            
            // Delete button should only appear for drafts or archived content
            if ($status === 'draft' || $status === 'archived') {
                $actions[] = 'delete';
            }
            
            // Publish button only for draft/pending review content
            if ($status === 'draft' || $status === 'pending_review') {
                $actions[] = 'publish';
            }
            
            // Archive button only for published content
            if ($status === 'published') {
                $actions[] = 'archive';
            }
            
            // Restore only for archived content
            if ($status === 'archived') {
                $actions[] = 'restore';
            }
        } elseif ($this->security->isGranted('ROLE_EDITOR')) {
            // Editors can view, edit their own content and review
            $actions[] = 'view';
            
            if ($isOwner || $status === 'draft') {
                $actions[] = 'edit';
            }
            
            if ($status === 'draft' || $status === 'pending_review') {
                $actions[] = 'publish';
            } elseif ($status === 'published') {
                $actions[] = 'archive';
            }
            
            // Only allow delete for draft content they own
            if ($isOwner && $status === 'draft') {
                $actions[] = 'delete';
            }
            
            // Approve/reject options for pending review content
            if ($status === 'pending_review') {
                $actions[] = 'approve';
                $actions[] = 'reject';
            }
        } elseif ($this->security->isGranted('ROLE_REVIEWER')) {
            // Reviewers can view content and submit reviews
            $actions[] = 'view';
            
            // Reviewers can edit and delete only their own content in draft status
            if ($isOwner) {
                if ($status === 'draft') {
                    $actions[] = 'edit';
                    $actions[] = 'delete';
                    $actions[] = 'submit';
                }
            }
            
            // Reviewers can review pending content
            if ($status === 'pending_review') {
                $actions[] = 'review';
            }
        } elseif ($this->security->isGranted('ROLE_USER')) {
            // Regular users can only manage their own draft content
            $actions[] = 'view';
            
            if ($isOwner) {
                if ($status === 'draft') {
                    $actions[] = 'edit';
                    $actions[] = 'delete';
                    $actions[] = 'submit';
                }
            }
        }
        
        return $actions;
    }

    /**
     * Get a user-friendly label for a role
     */
    public function getUserRoleLabel(string $role): string
    {
        return match($role) {
            'ROLE_ADMIN' => 'ადმინისტრატორი',
            'ROLE_EDITOR' => 'რედაქტორი',
            'ROLE_REVIEWER' => 'მიმომხილველი',
            'ROLE_USER' => 'მომხმარებელი',
            default => $role,
        };
    }

    /**
     * Get a bootstrap badge for content status
     */
    public function getStatusBadge($content): string
    {
        // Handle entity object
        if (is_object($content)) {
            $status = '';
            $isSubmitted = false;
            
            // Get status value
            if (method_exists($content, 'getStatus')) {
                $statusObj = $content->getStatus();
                if (method_exists($statusObj, 'getValue')) {
                    $status = $statusObj->getValue();
                } elseif (property_exists($statusObj, 'value')) {
                    $status = $statusObj->value;
                } elseif (is_string($statusObj)) {
                    $status = $statusObj;
                }
            }
            
            // Check if content is submitted
            if (method_exists($content, 'isSubmitted')) {
                $isSubmitted = $content->isSubmitted();
            } elseif (method_exists($content, 'getIsSubmitted')) {
                $isSubmitted = $content->getIsSubmitted();
            }
            
            // Return badge based on status and submission state
            if ($status === 'draft') {
                if ($isSubmitted) {
                    return '<span class="badge bg-info">წარდგენილი</span>';
                }
                return '<span class="badge bg-secondary">დრაფტი</span>';
            } elseif ($status === 'published') {
                return '<span class="badge bg-success">გამოქვეყნებული</span>';
            } elseif ($status === 'archived') {
                return '<span class="badge bg-danger">არქივირებული</span>';
            } else {
                return '<span class="badge bg-light text-dark">' . $status . '</span>';
            }
        } 
        // Handle string status (for backward compatibility)
        elseif (is_string($content)) {
            $status = $content;
            $isSubmitted = func_num_args() > 1 ? func_get_arg(1) : false;
            
            if ($status === 'draft') {
                if ($isSubmitted) {
                    return '<span class="badge bg-info">წარდგენილი</span>';
                }
                return '<span class="badge bg-secondary">დრაფტი</span>';
            } elseif ($status === 'published') {
                return '<span class="badge bg-success">გამოქვეყნებული</span>';
            } elseif ($status === 'archived') {
                return '<span class="badge bg-danger">არქივირებული</span>';
            } else {
                return '<span class="badge bg-light text-dark">' . $status . '</span>';
            }
        }
        
        // Fallback
        return '<span class="badge bg-light text-dark">უცნობი</span>';
    }
    
    /**
     * Check if the current user can delete content
     */
    public function canDeleteContent(object $content = null): bool
    {
        // Admins can delete any content
        if ($this->security->isGranted('ROLE_ADMIN')) {
            return true;
        }
        
        // Editors can delete content if they created it or it's in draft status
        if ($this->security->isGranted('ROLE_EDITOR')) {
            if (!$content) {
                return true;
            }
            
            // Check ownership
            $isOwner = false;
            if (method_exists($content, 'getCreatedBy') && $content->getCreatedBy() === $this->security->getUser()) {
                $isOwner = true;
            } elseif (method_exists($content, 'getAuthor') && $content->getAuthor() === $this->security->getUser()) {
                $isOwner = true;
            }
            
            // Editors can delete their own content or drafts
            if ($isOwner) {
                return true;
            }
            
            // Check status if available - can delete drafts
            if (method_exists($content, 'getStatus')) {
                return $content->getStatus()->value === 'draft';
            }
        }
        
        // Regular users can only delete their own draft content
        if ($this->security->isGranted('ROLE_USER')) {
            if (!$content) {
                return false;
            }
            
            // Check ownership
            $isOwner = false;
            if (method_exists($content, 'getCreatedBy') && $content->getCreatedBy() === $this->security->getUser()) {
                $isOwner = true;
            } elseif (method_exists($content, 'getAuthor') && $content->getAuthor() === $this->security->getUser()) {
                $isOwner = true;
            }
            
            // Must be owner
            if (!$isOwner) {
                return false;
            }
            
            // And must be in draft status
            if (method_exists($content, 'getStatus')) {
                return $content->getStatus()->value === 'draft';
            }
        }
        
        return false;
    }

    /**
     * Check if the current user can approve content
     */
    public function canApproveContent(object $content = null): bool
    {
        // Only editors and admins can approve content
        if (!$this->security->isGranted('ROLE_EDITOR')) {
            return false;
        }
        
        if (!$content) {
            return true;
        }
        
        // Content must be in pending_review status
        if (method_exists($content, 'getStatus')) {
            return $content->getStatus()->value === 'pending_review';
        }
        
        return false;
    }

    /**
     * Check if the current user can reject content
     */
    public function canRejectContent(object $content = null): bool
    {
        // Same logic as approval
        return $this->canApproveContent($content);
    }
}
