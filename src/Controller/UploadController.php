<?php

namespace App\Controller;

use App\Service\FileUploader;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/upload')]
#[IsGranted('ROLE_USER')]
class UploadController extends AbstractController
{
    private FileUploader $fileUploader;

    public function __construct(FileUploader $fileUploader)
    {
        $this->fileUploader = $fileUploader;
    }

    #[Route('/image', name: 'app_upload_image', methods: ['POST'])]
    public function uploadImage(Request $request): Response
    {
        // Get the file from the request
        $file = $request->files->get('file');

        if (!$file) {
            return new JsonResponse([
                'success' => false,
                'message' => 'No file uploaded',
            ], Response::HTTP_BAD_REQUEST);
        }

        // Check file type
        $mimeType = $file->getMimeType();
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];

        if (!in_array($mimeType, $allowedTypes)) {
            return new JsonResponse([
                'success' => false,
                'message' => 'Invalid file type. Only JPG, PNG, GIF, and WEBP are allowed.',
            ], Response::HTTP_BAD_REQUEST);
        }

        try {
            // Upload the file
            $filename = $this->fileUploader->upload($file, 'editor');

            // Return the file URL for TinyMCE
            return new JsonResponse([
                'location' => $this->getParameter('app.uploads_base_url') . '/editor/' . $filename,
            ]);
        } catch (\Exception $e) {
            return new JsonResponse([
                'success' => false,
                'message' => 'Failed to upload image: ' . $e->getMessage(),
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}
