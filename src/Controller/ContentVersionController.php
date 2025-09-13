<?php

namespace App\Controller;

use App\Entity\ContentVersion;
use App\Entity\Project;
use App\Service\ContentVersioningService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/content/version')]
class ContentVersionController extends AbstractController
{
    private $contentVersioningService;
    private $entityManager;
    private $security;
    
    public function __construct(
        ContentVersioningService $contentVersioningService,
        EntityManagerInterface $entityManager,
        Security $security
    ) {
        $this->contentVersioningService = $contentVersioningService;
        $this->entityManager = $entityManager;
        $this->security = $security;
    }
    
    #[Route('/create/project/{id}', name: 'app_content_version_create_project', methods: ['POST'])]
    #[IsGranted('ROLE_EDITOR')]
    public function createProjectVersion(Request $request, Project $project): Response
    {
        try {
            $changeDescription = $request->request->get('changeDescription');
            
            $version = $this->contentVersioningService->createVersion($project, $changeDescription);
            
            return new JsonResponse([
                'success' => true,
                'version' => [
                    'id' => $version->getId(),
                    'versionNumber' => $version->getVersionNumber(),
                    'createdAt' => $version->getCreatedAt()->format('Y-m-d H:i:s'),
                    'createdBy' => $version->getCreatedBy()->getEmail(),
                    'changeDescription' => $version->getChangeDescription(),
                ]
            ]);
            
        } catch (\Exception $e) {
            return new JsonResponse(['error' => $e->getMessage()], Response::HTTP_BAD_REQUEST);
        }
    }
    
    #[Route('/list/project/{id}', name: 'app_content_version_list_project', methods: ['GET'])]
    public function listProjectVersions(Project $project): Response
    {
        // Check if user has access to the project
        if (!$this->isGranted('ROLE_EDITOR') && !$project->getStatus()->isPublic()) {
            throw $this->createAccessDeniedException('You do not have permission to view this project');
        }
        
        $versions = $this->contentVersioningService->getVersions($project);
        
        $result = [];
        foreach ($versions as $version) {
            $result[] = [
                'id' => $version->getId(),
                'versionNumber' => $version->getVersionNumber(),
                'createdAt' => $version->getCreatedAt()->format('Y-m-d H:i:s'),
                'createdBy' => $version->getCreatedBy()->getEmail(),
                'changeDescription' => $version->getChangeDescription(),
                'isRestoredVersion' => $version->isRestoredVersion(),
                'viewUrl' => $this->generateUrl('app_content_version_view', ['id' => $version->getId()]),
                'restoreUrl' => $this->generateUrl('app_content_version_restore', ['id' => $version->getId()]),
            ];
        }
        
        return new JsonResponse($result);
    }
    
    #[Route('/view/{id}', name: 'app_content_version_view', methods: ['GET'])]
    public function viewVersion(ContentVersion $version): Response
    {
        // Check access based on content type
        if (!$this->isGranted('ROLE_EDITOR')) {
            throw $this->createAccessDeniedException('You do not have permission to view this version');
        }
        
        $data = $version->getData();
        
        return new JsonResponse([
            'version' => [
                'id' => $version->getId(),
                'versionNumber' => $version->getVersionNumber(),
                'contentId' => $version->getContentId(),
                'contentType' => $version->getContentType(),
                'createdAt' => $version->getCreatedAt()->format('Y-m-d H:i:s'),
                'createdBy' => $version->getCreatedBy()->getEmail(),
                'changeDescription' => $version->getChangeDescription(),
                'isRestoredVersion' => $version->isRestoredVersion(),
            ],
            'data' => $data
        ]);
    }
    
    #[Route('/restore/{id}', name: 'app_content_version_restore', methods: ['POST'])]
    #[IsGranted('ROLE_EDITOR')]
    public function restoreVersion(Request $request, ContentVersion $version): Response
    {
        try {
            $restoreNote = $request->request->get('restoreNote');
            
            $content = $this->contentVersioningService->restoreVersion($version, $restoreNote);
            
            return new JsonResponse([
                'success' => true,
                'message' => 'Version restored successfully',
                'contentId' => $content->getId()
            ]);
            
        } catch (\Exception $e) {
            return new JsonResponse(['error' => $e->getMessage()], Response::HTTP_BAD_REQUEST);
        }
    }
    
    #[Route('/compare', name: 'app_content_version_compare', methods: ['GET'])]
    #[IsGranted('ROLE_EDITOR')]
    public function compareVersions(Request $request): Response
    {
        $version1Id = $request->query->get('version1');
        $version2Id = $request->query->get('version2');
        
        if (!$version1Id || !$version2Id) {
            return new JsonResponse(['error' => 'Two version IDs are required'], Response::HTTP_BAD_REQUEST);
        }
        
        $version1 = $this->entityManager->getRepository(ContentVersion::class)->find($version1Id);
        $version2 = $this->entityManager->getRepository(ContentVersion::class)->find($version2Id);
        
        if (!$version1 || !$version2) {
            return new JsonResponse(['error' => 'One or both versions not found'], Response::HTTP_NOT_FOUND);
        }
        
        // Verify both versions are for the same content
        if ($version1->getContentId() !== $version2->getContentId() || 
            $version1->getContentType() !== $version2->getContentType()) {
            return new JsonResponse(
                ['error' => 'Versions must be for the same content item'], 
                Response::HTTP_BAD_REQUEST
            );
        }
        
        $differences = $this->contentVersioningService->compareVersions($version1, $version2);
        
        return new JsonResponse([
            'version1' => [
                'id' => $version1->getId(),
                'versionNumber' => $version1->getVersionNumber(),
                'createdAt' => $version1->getCreatedAt()->format('Y-m-d H:i:s'),
            ],
            'version2' => [
                'id' => $version2->getId(),
                'versionNumber' => $version2->getVersionNumber(),
                'createdAt' => $version2->getCreatedAt()->format('Y-m-d H:i:s'),
            ],
            'differences' => $differences
        ]);
    }
}