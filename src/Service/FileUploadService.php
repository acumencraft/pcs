<?php

namespace App\Service;

use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;
use Symfony\Component\HttpFoundation\File\Exception\FileException;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\String\Slugger\SluggerInterface;
use Symfony\Component\Filesystem\Filesystem;
use Symfony\Component\Mime\MimeTypes;

class FileUploadService
{
    private $targetDirectory;
    private $slugger;
    private $params;
    private $filesystem;
    private $mimeTypesService;

    public function __construct(
        ParameterBagInterface $params,
        SluggerInterface $slugger,
        string $targetDirectory = null
    ) {
        $this->params = $params;
        $this->slugger = $slugger;
        $this->targetDirectory = $targetDirectory ?? $this->params->get('uploads_directory');
        $this->filesystem = new Filesystem();
        $this->mimeTypesService = new MimeTypes();
    }

    /**
     * Upload a file
     *
     * @param UploadedFile $file The file to upload
     * @param string|null $subdirectory Optional subdirectory
     * @param array $allowedMimeTypes Allowed MIME types (empty array = no restriction)
     * @param int $maxSize Maximum file size in bytes (0 = no restriction)
     * @return array Filename and metadata
     * @throws \Exception If file upload fails
     */
    public function upload(
        UploadedFile $file,
        ?string $subdirectory = null,
        array $allowedMimeTypes = [],
        int $maxSize = 0
    ): array {
        // Validate file size
        if ($maxSize > 0 && $file->getSize() > $maxSize) {
            throw new \Exception('File size exceeds the maximum allowed size.');
        }

        // Validate file type
        $mimeType = $file->getMimeType();
        if (!empty($allowedMimeTypes) && !in_array($mimeType, $allowedMimeTypes)) {
            throw new \Exception('File type not allowed.');
        }

        // Create directory if it doesn't exist
        $targetDir = $this->getTargetDirectory($subdirectory);
        if (!$this->filesystem->exists($targetDir)) {
            $this->filesystem->mkdir($targetDir, 0775);
        }

        // Generate a unique name
        $originalFilename = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $safeFilename = $this->slugger->slug($originalFilename);
        $fileName = $safeFilename . '-' . uniqid() . '.' . $file->guessExtension();

        try {
            $file->move($targetDir, $fileName);
        } catch (FileException $e) {
            throw new \Exception('Failed to upload file: ' . $e->getMessage());
        }

        // Create metadata
        $metadata = [
            'originalName' => $file->getClientOriginalName(),
            'mimeType' => $mimeType,
            'size' => $file->getSize(),
            'uploadedAt' => new \DateTimeImmutable(),
            'extension' => $file->guessExtension(),
            'directory' => $subdirectory ?? '',
            'fullPath' => $targetDir . '/' . $fileName,
        ];

        return [
            'filename' => $fileName,
            'metadata' => $metadata
        ];
    }

    /**
     * Create a copy of an existing file
     *
     * @param string $filename The filename to copy
     * @param string|null $originalSubdirectory The original subdirectory
     * @param string|null $targetSubdirectory The target subdirectory
     * @return string|null The new filename or null if copy failed
     */
    public function copyFile(
        string $filename,
        ?string $originalSubdirectory = null,
        ?string $targetSubdirectory = null
    ): ?string {
        $sourceDir = $this->getTargetDirectory($originalSubdirectory);
        $targetDir = $this->getTargetDirectory($targetSubdirectory);
        
        $sourcePath = $sourceDir . '/' . $filename;
        
        if (!$this->filesystem->exists($sourcePath)) {
            return null;
        }
        
        // Create a unique filename for the copy
        $filenameParts = pathinfo($filename);
        $newFilename = $filenameParts['filename'] . '-copy-' . uniqid();
        if (isset($filenameParts['extension'])) {
            $newFilename .= '.' . $filenameParts['extension'];
        }
        
        $targetPath = $targetDir . '/' . $newFilename;
        
        try {
            if (!$this->filesystem->exists($targetDir)) {
                $this->filesystem->mkdir($targetDir, 0775);
            }
            $this->filesystem->copy($sourcePath, $targetPath);
            return $newFilename;
        } catch (\Exception $e) {
            return null;
        }
    }

    /**
     * Delete a file
     *
     * @param string $filename The filename to delete
     * @param string|null $subdirectory Optional subdirectory
     * @return bool Whether the file was deleted successfully
     */
    public function deleteFile(string $filename, ?string $subdirectory = null): bool
    {
        $targetDir = $this->getTargetDirectory($subdirectory);
        $filePath = $targetDir . '/' . $filename;
        
        if (!$this->filesystem->exists($filePath)) {
            return false;
        }
        
        try {
            $this->filesystem->remove($filePath);
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Get the path to the file
     *
     * @param string $filename The filename
     * @param string|null $subdirectory Optional subdirectory
     * @return string The file path
     */
    public function getFilePath(string $filename, ?string $subdirectory = null): string
    {
        $targetDir = $this->getTargetDirectory($subdirectory);
        return $targetDir . '/' . $filename;
    }

    /**
     * Get the URL for a file
     *
     * @param string $filename The filename
     * @param string|null $subdirectory Optional subdirectory
     * @return string The file URL
     */
    public function getFileUrl(string $filename, ?string $subdirectory = null): string
    {
        $basePath = $this->params->get('uploads_base_url');
        $path = $subdirectory ? $subdirectory . '/' . $filename : $filename;
        return $basePath . '/' . $path;
    }

    /**
     * Get the target directory
     *
     * @param string|null $subdirectory Optional subdirectory
     * @return string The target directory
     */
    private function getTargetDirectory(?string $subdirectory = null): string
    {
        if ($subdirectory) {
            return $this->targetDirectory . '/' . $subdirectory;
        }
        return $this->targetDirectory;
    }

    /**
     * Get file metadata
     *
     * @param string $filename The filename
     * @param string|null $subdirectory Optional subdirectory
     * @return array|null File metadata or null if file not found
     */
    public function getFileMetadata(string $filename, ?string $subdirectory = null): ?array
    {
        $filePath = $this->getFilePath($filename, $subdirectory);
        
        if (!$this->filesystem->exists($filePath)) {
            return null;
        }
        
        $mimeType = $this->mimeTypesService->guessMimeType($filePath);
        $fileExtension = pathinfo($filePath, PATHINFO_EXTENSION);
        
        return [
            'originalName' => $filename,
            'mimeType' => $mimeType,
            'size' => filesize($filePath),
            'extension' => $fileExtension,
            'directory' => $subdirectory ?? '',
            'fullPath' => $filePath,
            'url' => $this->getFileUrl($filename, $subdirectory),
        ];
    }
}