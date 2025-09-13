<?php

namespace App\Controller;

use App\Entity\Project;
use App\Entity\ProjectAttachment;
use App\Entity\User;
use App\Service\FileUploadService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\File\Exception\FileException;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\HttpFoundation\HeaderUtils;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\String\Slugger\SluggerInterface;

#[Route('/project/attachment')]
class ProjectAttachmentController extends AbstractController
{
    private $fileUploadService;
    private $entityManager;
    private $security;
    
    public function __construct(
        FileUploadService $fileUploadService,
        EntityManagerInterface $entityManager,
        Security $security
    ) {
        $this->fileUploadService = $fileUploadService;
        $this->entityManager = $entityManager;
        $this->security = $security;
    }
    
    #[Route('/upload/{id}', name: 'app_project_attachment_upload', methods: ['POST'])]
    #[IsGranted('ROLE_EDITOR')]
    public function upload(Request $request, Project $project): Response
    {
        $file = $request->files->get('attachment');
        
        if (!$file instanceof UploadedFile) {
            return new JsonResponse(['error' => 'No file uploaded'], Response::HTTP_BAD_REQUEST);
        }
        
        // Get the current user
        $user = $this->security->getUser();
        if (!$user instanceof User) {
            return new JsonResponse(['error' => 'User not authenticated'], Response::HTTP_UNAUTHORIZED);
        }
        
        try {
            // Set allowed MIME types (adjust based on your requirements)
            $allowedMimeTypes = [
                'application/pdf',
                'application/msword',
                'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                'application/vnd.ms-excel',
                'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                'application/zip',
                'application/x-rar-compressed',
                'image/jpeg',
                'image/png',
                'image/gif',
                'text/plain',
            ];
            
            // Max file size: 10MB
            $maxSize = 10 * 1024 * 1024;
            
            // Upload the file
            $result = $this->fileUploadService->upload(
                $file,
                'projects/' . $project->getId() . '/attachments',
                $allowedMimeTypes,
                $maxSize
            );
            
            // Create a new ProjectAttachment entity
            $attachment = new ProjectAttachment();
            $attachment->setProject($project);
            $attachment->setFilename($result['filename']);
            $attachment->setOriginalFilename($result['metadata']['originalName']);
            $attachment->setMimeType($result['metadata']['mimeType']);
            $attachment->setFileSize($result['metadata']['size']);
            $attachment->setUploadedBy($user);
            $attachment->setTitle($request->request->get('title') ?? $result['metadata']['originalName']);
            $attachment->setDescription($request->request->get('description'));
            
            // Save to database
            $this->entityManager->persist($attachment);
            $this->entityManager->flush();
            
            return new JsonResponse([
                'success' => true,
                'attachment' => [
                    'id' => $attachment->getId(),
                    'filename' => $attachment->getFilename(),
                    'originalFilename' => $attachment->getOriginalFilename(),
                    'mimeType' => $attachment->getMimeType(),
                    'fileSize' => $attachment->getFileSizeFormatted(),
                    'title' => $attachment->getTitle(),
                ]
            ]);
            
        } catch (\Exception $e) {
            return new JsonResponse(['error' => $e->getMessage()], Response::HTTP_BAD_REQUEST);
        }
    }
    
    #[Route('/download/{id}', name: 'app_project_attachment_download', methods: ['GET'])]
    public function download(ProjectAttachment $attachment): Response
    {
        // Get the project and check access
        $project = $attachment->getProject();
        
        // Check if user has access to the project
        if (!$this->isGranted('ROLE_EDITOR') && !$project->getStatus()->isPublic()) {
            throw $this->createAccessDeniedException('You do not have permission to download this file');
        }
        
        // Get the file path
        $filePath = $this->fileUploadService->getFilePath(
            $attachment->getFilename(),
            'projects/' . $project->getId() . '/attachments'
        );
        
        // Check if file exists
        if (!file_exists($filePath)) {
            throw $this->createNotFoundException('File not found');
        }
        
        // Increment download count
        $attachment->incrementDownloadCount();
        $this->entityManager->flush();
        
        // Create response
        $response = new BinaryFileResponse($filePath);
        
        // Set content disposition
        $disposition = HeaderUtils::makeDisposition(
            HeaderUtils::DISPOSITION_ATTACHMENT,
            $attachment->getOriginalFilename()
        );
        $response->headers->set('Content-Disposition', $disposition);
        
        return $response;
    }
    
    #[Route('/delete/{id}', name: 'app_project_attachment_delete', methods: ['POST'])]
    #[IsGranted('ROLE_EDITOR')]
    public function delete(Request $request, ProjectAttachment $attachment): Response
    {
        // Get the project and check ownership
        $project = $attachment->getProject();
        
        // Check if user is an admin or the project creator
        $user = $this->security->getUser();
        if (!$this->isGranted('ROLE_ADMIN') && $project->getCreatedBy() !== $user) {
            throw $this->createAccessDeniedException('You do not have permission to delete this attachment');
        }
        
        try {
            // Delete the file
            $this->fileUploadService->deleteFile(
                $attachment->getFilename(),
                'projects/' . $project->getId() . '/attachments'
            );
            
            // Remove the attachment from the database
            $this->entityManager->remove($attachment);
            $this->entityManager->flush();
            
            return new JsonResponse(['success' => true]);
            
        } catch (\Exception $e) {
            return new JsonResponse(['error' => $e->getMessage()], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
    
    #[Route('/list/{id}', name: 'app_project_attachment_list', methods: ['GET'])]
    public function list(Project $project): Response
    {
        // Check if user has access to the project
        if (!$this->isGranted('ROLE_EDITOR') && !$project->getStatus()->isPublic()) {
            throw $this->createAccessDeniedException('You do not have permission to view this project');
        }
        
        $attachments = $project->getAttachments();
        
        $result = [];
        foreach ($attachments as $attachment) {
            $result[] = [
                'id' => $attachment->getId(),
                'filename' => $attachment->getFilename(),
                'originalFilename' => $attachment->getOriginalFilename(),
                'mimeType' => $attachment->getMimeType(),
                'fileSize' => $attachment->getFileSizeFormatted(),
                'title' => $attachment->getTitle(),
                'description' => $attachment->getDescription(),
                'uploadedBy' => $attachment->getUploadedBy()->getEmail(),
                'uploadedAt' => $attachment->getCreatedAt()->format('Y-m-d H:i:s'),
                'downloadCount' => $attachment->getDownloadCount(),
                'downloadUrl' => $this->generateUrl('app_project_attachment_download', ['id' => $attachment->getId()]),
                'deleteUrl' => $this->generateUrl('app_project_attachment_delete', ['id' => $attachment->getId()]),
            ];
        }
        
        return new JsonResponse($result);
    }
}