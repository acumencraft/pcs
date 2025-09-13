<?php

namespace App\Service;

use Imagine\Gd\Imagine;
use Imagine\Image\Box;
use Imagine\Image\Point;
use Liip\ImagineBundle\Imagine\Cache\CacheManager;
use Liip\ImagineBundle\Imagine\Data\DataManager;
use Liip\ImagineBundle\Imagine\Filter\FilterManager;
use Symfony\Component\HttpFoundation\File\UploadedFile;

class ImageOptimizer
{
    private $maxWidth = 1200;
    private $jpegQuality = 80;
    private $pngCompression = 6;
    private $cacheManager;
    private $dataManager;
    private $filterManager;

    public function __construct(
        CacheManager $cacheManager = null,
        DataManager $dataManager = null,
        FilterManager $filterManager = null
    ) {
        $this->cacheManager = $cacheManager;
        $this->dataManager = $dataManager;
        $this->filterManager = $filterManager;
    }

    /**
     * Optimizes an image by resizing and compressing it
     */
    public function optimize(string $filePath): void
    {
        // Skip if not an image file
        if (!$this->isImage($filePath)) {
            return;
        }
        
        // If LiipImagine is available, use it for optimization
        if ($this->cacheManager && $this->dataManager && $this->filterManager) {
            $this->optimizeWithLiip($filePath);
            return;
        }
        
        // Fallback to basic optimization with Imagine
        $this->optimizeWithImagine($filePath);
    }
    
    /**
     * Optimize using LiipImagineBundle
     */
    private function optimizeWithLiip(string $filePath): void
    {
        // Get relative path for LiipImagineBundle
        $relativePath = $this->getRelativePath($filePath);
        
        try {
            // Apply large filter (max width 1200px with quality 80%)
            $this->cacheManager->getBrowserPath($relativePath, 'large');
        } catch (\Exception $e) {
            // Fallback to basic optimization
            $this->optimizeWithImagine($filePath);
        }
    }
    
    /**
     * Optimize using Imagine directly
     */
    private function optimizeWithImagine(string $filePath): void
    {
        $imagine = new Imagine();
        $image = $imagine->open($filePath);
        
        // Get current dimensions
        $size = $image->getSize();
        $width = $size->getWidth();
        $height = $size->getHeight();
        
        // Resize if width is greater than maxWidth
        if ($width > $this->maxWidth) {
            $ratio = $this->maxWidth / $width;
            $newHeight = $height * $ratio;
            $newWidth = $this->maxWidth;
            
            $image->resize(new Box($newWidth, $newHeight));
        }
        
        // Determine file format and save with appropriate options
        $format = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
        
        switch ($format) {
            case 'jpg':
            case 'jpeg':
                $options = ['jpeg_quality' => $this->jpegQuality];
                break;
                
            case 'png':
                $options = [
                    'png_compression_level' => $this->pngCompression,
                    'flatten' => false
                ];
                break;
                
            default:
                $options = [];
        }
        
        $image->save($filePath, $options);
    }
    
    /**
     * Get relative path from public directory
     */
    private function getRelativePath(string $filePath): string
    {
        $publicDir = $_SERVER['DOCUMENT_ROOT'];
        
        if (strpos($filePath, $publicDir) === 0) {
            return substr($filePath, strlen($publicDir) + 1);
        }
        
        return $filePath;
    }
    
    /**
     * Checks if a file is an image based on its extension
     */
    private function isImage(string $filePath): bool
    {
        $extension = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
        return in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp']);
    }
}
