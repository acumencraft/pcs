<?php

namespace App\Service;

use Symfony\Component\HttpFoundation\File\Exception\FileException;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\String\Slugger\SluggerInterface;

class FileUploader
{
    private $targetDirectory;
    private $slugger;
    private $imageOptimizer;

    public function __construct(
        SluggerInterface $slugger, 
        ImageOptimizer $imageOptimizer
    ) {
        $this->slugger = $slugger;
        $this->imageOptimizer = $imageOptimizer;
    }

    /**
     * Upload a file to the target directory
     */
    public function upload(UploadedFile $file, string $type = 'images'): string
    {
        // Validate file type
        $this->validateFileType($file, $type);

        // Set appropriate target directory
        $this->targetDirectory = $this->getTargetDirectory($type);
        
        // Create year/month directory structure
        $yearMonth = $this->createYearMonthDirectory();

        // Generate a safe filename
        $originalFilename = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $safeFilename = $this->slugger->slug($originalFilename);
        $extension = $file->guessExtension();
        $newFilename = $yearMonth . '/' . uniqid() . '.' . $extension;

        // Move the file to the target directory
        try {
            $file->move($this->targetDirectory . '/' . $yearMonth, basename($newFilename));
            
            // Optimize image if it's an image
            if ($type === 'images') {
                $this->imageOptimizer->optimize($this->targetDirectory . '/' . $newFilename);
            }
        } catch (FileException $e) {
            throw new FileException('Failed to upload file: ' . $e->getMessage());
        }

        return $newFilename;
    }

    /**
     * Get the target directory based on file type
     */
    private function getTargetDirectory(string $type): string
    {
        return $_SERVER['DOCUMENT_ROOT'] . '/uploads/' . $type;
    }

    /**
     * Create year/month directory structure
     */
    private function createYearMonthDirectory(): string
    {
        $year = date('Y');
        $month = date('m');
        $yearMonthPath = $year . '/' . $month;
        
        // Create directory if it doesn't exist
        if (!is_dir($this->targetDirectory . '/' . $yearMonthPath)) {
            mkdir($this->targetDirectory . '/' . $yearMonthPath, 0755, true);
        }
        
        return $yearMonthPath;
    }

    /**
     * Validate file type based on the target type
     */
    private function validateFileType(UploadedFile $file, string $type): void
    {
        $mimeType = $file->getMimeType();
        
        if ($type === 'images') {
            $allowedMimeTypes = [
                'image/jpeg',
                'image/png',
                'image/gif',
                'image/webp'
            ];
            
            if (!in_array($mimeType, $allowedMimeTypes)) {
                throw new FileException('Invalid image file type. Allowed types: JPEG, PNG, GIF, WEBP.');
            }
        } elseif ($type === 'pdfs') {
            if ($mimeType !== 'application/pdf') {
                throw new FileException('Invalid file type. Only PDF files are allowed.');
            }
        } else {
            throw new FileException('Invalid file type category.');
        }
    }
}
