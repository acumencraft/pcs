<?php

namespace App\Form\Type;

use App\Service\FileUploader;
use EasyCorp\Bundle\EasyAdminBundle\Contracts\Field\FieldInterface;
use EasyCorp\Bundle\EasyAdminBundle\Field\FieldTrait;
use Symfony\Component\Form\Extension\Core\Type\FileType;

/**
 * Custom field for optimized image uploads
 */
final class OptimizedImageField implements FieldInterface
{
    use FieldTrait;

    public static function new(string $propertyName, ?string $label = null): self
    {
        return (new self())
            ->setProperty($propertyName)
            ->setLabel($label)
            ->setTemplatePath('admin/field/optimized_image.html.twig')
            ->setFormType(FileType::class)
            ->setFormTypeOptions([
                'mapped' => false,
                'required' => false,
                'attr' => [
                    'accept' => 'image/jpeg, image/png, image/gif, image/webp'
                ]
            ]);
    }

    public function setUploadDir(string $uploadDir): self
    {
        $this->setCustomOption('uploadDir', $uploadDir);
        
        return $this;
    }

    public function setBasePath(string $basePath): self
    {
        $this->setCustomOption('basePath', $basePath);
        
        return $this;
    }

    public function setUploadedFileNamePattern(string $pattern): self
    {
        $this->setCustomOption('uploadedFileNamePattern', $pattern);
        
        return $this;
    }
}
