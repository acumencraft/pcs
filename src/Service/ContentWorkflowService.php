<?php

namespace App\Service;

use App\Enum\ContentStatus;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\Security\Core\Exception\AccessDeniedException;

class ContentWorkflowService
{
    private EntityManagerInterface $entityManager;
    private Security $security;

    public function __construct(
        EntityManagerInterface $entityManager,
        Security $security
    ) {
        $this->entityManager = $entityManager;
        $this->security = $security;
    }

    /**
     * Publish content if the user has the necessary permissions
     */
    public function publish(object $content): void
    {
        // Check if the user has permission to publish
        if (!$this->security->isGranted('publish', $content)) {
            throw new AccessDeniedException('You do not have permission to publish this content.');
        }

        // Check if the entity has the right methods
        if (!method_exists($content, 'setStatus') || !method_exists($content, 'setApprovedBy')) {
            throw new \InvalidArgumentException('The content object does not implement the necessary methods.');
        }

        // Update the content status
        $content->setStatus(ContentStatus::PUBLISHED);
        $content->setApprovedBy($this->security->getUser());

        // Save changes
        $this->entityManager->persist($content);
        $this->entityManager->flush();
    }

    /**
     * Archive content if the user has the necessary permissions
     */
    public function archive(object $content): void
    {
        // Check if the user has permission to archive
        if (!$this->security->isGranted('archive', $content)) {
            throw new AccessDeniedException('You do not have permission to archive this content.');
        }

        // Check if the entity has the right methods
        if (!method_exists($content, 'setStatus')) {
            throw new \InvalidArgumentException('The content object does not implement the necessary methods.');
        }

        // Update the content status
        $content->setStatus(ContentStatus::ARCHIVED);

        // Save changes
        $this->entityManager->persist($content);
        $this->entityManager->flush();
    }
    
    /**
     * Reject content if the user has the necessary permissions
     */
    public function reject(object $content, string $reason = null): void
    {
        // Check if the user has permission to reject
        if (!$this->security->isGranted('reject', $content)) {
            throw new AccessDeniedException('You do not have permission to reject this content.');
        }

        // Check if the entity has the right methods
        if (!method_exists($content, 'setStatus') || 
            !method_exists($content, 'setRejectedBy') || 
            !method_exists($content, 'setRejectionReason')) {
            throw new \InvalidArgumentException('The content object does not implement the necessary methods.');
        }

        // Update the content status
        $content->setStatus(ContentStatus::REJECTED);
        $content->setRejectedBy($this->security->getUser());
        
        if ($reason) {
            $content->setRejectionReason($reason);
        }

        // Save changes
        $this->entityManager->persist($content);
        $this->entityManager->flush();
    }

    /**
     * Return content to draft status
     */
    public function returnToDraft(object $content): void
    {
        // Only editors and admins can return content to draft
        if (!$this->security->isGranted('ROLE_EDITOR')) {
            throw new AccessDeniedException('You do not have permission to change the status of this content.');
        }

        // Check if the entity has the right methods
        if (!method_exists($content, 'setStatus')) {
            throw new \InvalidArgumentException('The content object does not implement the necessary methods.');
        }

        // Update the content status
        $content->setStatus(ContentStatus::DRAFT);

        // Save changes
        $this->entityManager->persist($content);
        $this->entityManager->flush();
    }

    /**
     * Get all content pending approval (in draft status that has been submitted)
     */
    public function getPendingContent(string $entityClass): array
    {
        // Only editors and admins can see pending content
        if (!$this->security->isGranted('ROLE_EDITOR')) {
            throw new AccessDeniedException('You do not have permission to view pending content.');
        }

        // Get all content with pending review status
        return $this->entityManager->getRepository($entityClass)
            ->findBy([
                'status' => ContentStatus::PENDING_REVIEW->value
            ]);
    }
}
