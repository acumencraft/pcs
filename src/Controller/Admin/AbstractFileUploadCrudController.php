<?php

namespace App\Controller\Admin;

use App\Service\FileUploader;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use Symfony\Component\HttpFoundation\File\UploadedFile;

/**
 * Base controller with file upload functionality
 */
abstract class AbstractFileUploadCrudController extends AbstractBaseCrudController
{
    protected FileUploader $fileUploader;

    public function __construct(FileUploader $fileUploader)
    {
        $this->fileUploader = $fileUploader;
    }

    /**
     * Process file uploads for the entity
     */
    protected function handleFileUploads(object $entity, array $uploadFields): void
    {
        foreach ($uploadFields as $field) {
            $file = $field['file'] ?? null;
            if (!$file instanceof UploadedFile) {
                continue;
            }

            $type = $field['type'] ?? 'images';
            $property = $field['property'] ?? null;
            $getter = 'get' . ucfirst($property);
            $setter = 'set' . ucfirst($property);

            if (method_exists($entity, $getter) && method_exists($entity, $setter)) {
                // Upload the file
                $newFilename = $this->fileUploader->upload($file, $type);
                
                // Set the new filename on the entity
                $entity->$setter($newFilename);
            }
        }
    }
}
