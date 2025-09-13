<?php

namespace App\Controller;

use App\Entity\ContentStatus;
use App\Service\ContentService;
use App\Service\ReviewService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/content')]
class ContentController extends AbstractController
{
    private ContentService $contentService;
    private ReviewService $reviewService;
    
    public function __construct(ContentService $contentService, ReviewService $reviewService)
    {
        $this->contentService = $contentService;
        $this->reviewService = $reviewService;
    }
    
    #[Route('/submit/{id}/{type}', name: 'app_content_submit', methods: ['GET'])]
    #[IsGranted('ROLE_USER')]
    public function submit(string $id, string $type): Response
    {
        $content = $this->contentService->getContentById($id, $type);
        
        if (!$content) {
            throw $this->createNotFoundException('Content not found');
        }
        
        // Check if user can submit this content
        if (!$this->isGranted('EDIT', $content)) {
            throw $this->createAccessDeniedException('You do not have permission to submit this content.');
        }
        
        // Check if content is in draft status
        if (!method_exists($content, 'getStatus') || $content->getStatus() !== ContentStatus::DRAFT) {
            $this->addFlash('error', 'Only draft content can be submitted for review.');
            return $this->redirectToRoute('app_' . strtolower($type) . '_show', ['id' => $id]);
        }
        
        // Mark content as submitted
        if (method_exists($content, 'setSubmitted')) {
            $content->setSubmitted(true);
            $this->contentService->save($content);
            
            $this->addFlash('success', 'Content has been successfully submitted for review.');
        } else {
            $this->addFlash('error', 'This content type does not support the review workflow.');
        }
        
        return $this->redirectToRoute('app_' . strtolower($type) . '_show', ['id' => $id]);
    }
    
    #[Route('/publish/{id}/{type}', name: 'app_content_publish', methods: ['GET'])]
    #[IsGranted('ROLE_EDITOR')]
    public function publish(string $id, string $type): Response
    {
        $content = $this->contentService->getContentById($id, $type);
        
        if (!$content) {
            throw $this->createNotFoundException('Content not found');
        }
        
        // Check if user can publish this content
        if (!$this->isGranted('PUBLISH', $content)) {
            throw $this->createAccessDeniedException('You do not have permission to publish this content.');
        }
        
        try {
            $this->contentService->publishContent($content);
            $this->addFlash('success', 'Content has been successfully published.');
        } catch (\Exception $e) {
            $this->addFlash('error', $e->getMessage());
        }
        
        return $this->redirectToRoute('app_' . strtolower($type) . '_show', ['id' => $id]);
    }
    
    #[Route('/unpublish/{id}/{type}', name: 'app_content_unpublish', methods: ['GET'])]
    #[IsGranted('ROLE_EDITOR')]
    public function unpublish(string $id, string $type): Response
    {
        $content = $this->contentService->getContentById($id, $type);
        
        if (!$content) {
            throw $this->createNotFoundException('Content not found');
        }
        
        // Check if user can unpublish this content
        if (!$this->isGranted('PUBLISH', $content)) {
            throw $this->createAccessDeniedException('You do not have permission to unpublish this content.');
        }
        
        try {
            $this->contentService->unpublishContent($content);
            $this->addFlash('success', 'Content has been unpublished and returned to draft status.');
        } catch (\Exception $e) {
            $this->addFlash('error', $e->getMessage());
        }
        
        return $this->redirectToRoute('app_' . strtolower($type) . '_show', ['id' => $id]);
    }
    
    #[Route('/archive/{id}/{type}', name: 'app_content_archive', methods: ['GET'])]
    #[IsGranted('ROLE_ADMIN')]
    public function archive(string $id, string $type): Response
    {
        $content = $this->contentService->getContentById($id, $type);
        
        if (!$content) {
            throw $this->createNotFoundException('Content not found');
        }
        
        try {
            $this->contentService->archiveContent($content);
            $this->addFlash('success', 'Content has been archived.');
        } catch (\Exception $e) {
            $this->addFlash('error', $e->getMessage());
        }
        
        return $this->redirectToRoute('app_' . strtolower($type) . '_show', ['id' => $id]);
    }
    
    #[Route('/restore/{id}/{type}', name: 'app_content_restore', methods: ['GET'])]
    #[IsGranted('ROLE_EDITOR')]
    public function restore(string $id, string $type): Response
    {
        $content = $this->contentService->getContentById($id, $type);
        
        if (!$content) {
            throw $this->createNotFoundException('Content not found');
        }
        
        // Check if user can restore this content
        if (!$this->isGranted('EDIT', $content)) {
            throw $this->createAccessDeniedException('You do not have permission to restore this content.');
        }
        
        try {
            $this->contentService->restoreContent($content);
            $this->addFlash('success', 'Content has been restored to draft status.');
        } catch (\Exception $e) {
            $this->addFlash('error', $e->getMessage());
        }
        
        return $this->redirectToRoute('app_' . strtolower($type) . '_show', ['id' => $id]);
    }
}