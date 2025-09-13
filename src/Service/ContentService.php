<?php

namespace App\Service;

use App\Entity\ContentStatus;
use App\Entity\User;
use App\Event\ContentEvent;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\EventDispatcher\EventDispatcherInterface;
use Symfony\Component\Security\Core\Exception\AccessDeniedException;
use Symfony\Bundle\SecurityBundle\Security;

class ContentService
{
    private EntityManagerInterface $entityManager;
    private Security $security;
    private EventDispatcherInterface $eventDispatcher;
    private array $contentRepositories = [];
    
    public function __construct(
        EntityManagerInterface $entityManager,
        Security $security,
        EventDispatcherInterface $eventDispatcher
    ) {
        $this->entityManager = $entityManager;
        $this->security = $security;
        $this->eventDispatcher = $eventDispatcher;
    }
    
    /**
     * Register a content repository
     * 
     * @param string $type The content type
     * @param object $repository The repository for this content type
     */
    public function registerContentRepository(string $type, object $repository): void
    {
        $this->contentRepositories[$type] = $repository;
    }
    
    /**
     * Get content by ID and type
     * 
     * @param string $id The content ID
     * @param string $type The content type
     * @return object|null The content object or null if not found
     */
    public function getContentById(string $id, string $type): ?object
    {
        if (!isset($this->contentRepositories[$type])) {
            return null;
        }
        
        $repository = $this->contentRepositories[$type];
        return $repository->find($id);
    }
    
    /**
     * Save content
     * 
     * @param object $content The content to save
     * @return bool Whether the operation was successful
     */
    public function save(object $content): bool
    {
        $this->entityManager->persist($content);
        $this->entityManager->flush();
        
        return true;
    }
    
    /**
     * Publish content
     * 
     * @param object $content The content to publish
     * @return bool Whether the operation was successful
     * @throws AccessDeniedException
     */
    public function publishContent(object $content): bool
    {
        // Check if the user has permission to publish
        if (!$this->security->isGranted('PUBLISH', $content)) {
            throw new AccessDeniedException('You do not have permission to publish this content.');
        }
        
        // For non-admin users, check if the content has been reviewed and approved
        if (!$this->security->isGranted('ROLE_ADMIN')) {
            $hasReviews = false;
            $allApproved = true;
            
            // Check if content has a getReviews method
            if (method_exists($content, 'getReviews')) {
                $reviews = $content->getReviews();
                if (count($reviews) > 0) {
                    $hasReviews = true;
                    
                    // Check if all completed reviews approve the content
                    $completedReviews = array_filter($reviews->toArray(), function($review) {
                        return $review->getCompletedAt() !== null;
                    });
                    
                    if (count($completedReviews) === 0) {
                        $allApproved = false;
                    } else {
                        foreach ($completedReviews as $review) {
                            if (!$review->isApproved()) {
                                $allApproved = false;
                                break;
                            }
                        }
                    }
                }
            }
            
            // Require at least one review and all completed reviews to be approved
            if (!$hasReviews || !$allApproved) {
                throw new AccessDeniedException('This content cannot be published until it has been reviewed and approved.');
            }
        }
        
        // Update status
        if (method_exists($content, 'setStatus')) {
            $content->setStatus(ContentStatus::PUBLISHED);
        }
        
        // Update published date
        if (method_exists($content, 'setPublishedAt')) {
            $content->setPublishedAt(new \DateTime());
        }
        
        // If the content was submitted for review, mark it as no longer submitted
        if (method_exists($content, 'setSubmitted')) {
            $content->setSubmitted(false);
        }
        
        // Persist changes
        $this->entityManager->persist($content);
        $this->entityManager->flush();
        
        // Trigger event
        $this->eventDispatcher->dispatch(new ContentEvent($content, 'publish'));
        
        return true;
    }
    
    /**
     * Unpublish content
     * 
     * @param object $content The content to unpublish
     * @return bool Whether the operation was successful
     * @throws AccessDeniedException
     */
    public function unpublishContent(object $content): bool
    {
        // Check if the user has permission to unpublish
        if (!$this->security->isGranted('PUBLISH', $content)) {
            throw new AccessDeniedException('You do not have permission to unpublish this content.');
        }
        
        // Update status
        if (method_exists($content, 'setStatus')) {
            $content->setStatus(ContentStatus::DRAFT);
        }
        
        // Persist changes
        $this->entityManager->persist($content);
        $this->entityManager->flush();
        
        // Trigger event
        $this->eventDispatcher->dispatch(new ContentEvent($content, 'unpublish'));
        
        return true;
    }
    
    /**
     * Archive content
     * 
     * @param object $content The content to archive
     * @return bool Whether the operation was successful
     */
    public function archiveContent(object $content): bool
    {
        // Update status
        if (method_exists($content, 'setStatus')) {
            $content->setStatus(ContentStatus::ARCHIVED);
        }
        
        // Persist changes
        $this->entityManager->persist($content);
        $this->entityManager->flush();
        
        // Trigger event
        $this->eventDispatcher->dispatch(new ContentEvent($content, 'archive'));
        
        return true;
    }
    
    /**
     * Restore content from archive
     * 
     * @param object $content The content to restore
     * @return bool Whether the operation was successful
     */
    public function restoreContent(object $content): bool
    {
        // Update status
        if (method_exists($content, 'setStatus')) {
            $content->setStatus(ContentStatus::DRAFT);
        }
        
        // Persist changes
        $this->entityManager->persist($content);
        $this->entityManager->flush();
        
        // Trigger event
        $this->eventDispatcher->dispatch(new ContentEvent($content, 'restore'));
        
        return true;
    }
    
    /**
     * Count content items created by a user
     * 
     * @param User $user The user
     * @return int Number of content items
     */
    public function countUserContent(User $user): int
    {
        $count = 0;
        
        // Iterate through all registered content repositories
        foreach ($this->contentRepositories as $type => $repository) {
            // Add to count if repository has a method to count by author/creator
            if (method_exists($repository, 'countByAuthor')) {
                $count += $repository->countByAuthor($user);
            } elseif (method_exists($repository, 'countByCreatedBy')) {
                $count += $repository->countByCreatedBy($user);
            }
        }
        
        return $count;
    }

    /**
     * Count content items pending approval (submitted but not published)
     * 
     * @return int Number of content items pending approval
     */
    public function countPendingApprovalContent(): int
    {
        $count = 0;
        
        // Iterate through all registered content repositories
        foreach ($this->contentRepositories as $type => $repository) {
            // Add to count if repository has a method to count pending approval
            if (method_exists($repository, 'countPendingApproval')) {
                $count += $repository->countPendingApproval();
            }
        }
        
        return $count;
    }
}