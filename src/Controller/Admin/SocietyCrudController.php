<?php

namespace App\Controller\Admin;

use App\Entity\Society;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\BooleanField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ImageField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

class SocietyCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Society::class;
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setEntityLabelInSingular('Society')
            ->setEntityLabelInPlural('Societies')
            ->setSearchFields(['title', 'title_ka', 'content', 'content_ka', 'organization', 'organization_ka'])
            ->setDefaultSort(['createdAt' => 'DESC']);
    }

    public function configureFields(string $pageName): iterable
    {
        yield IdField::new('id')->hideOnForm();
        
        yield TextField::new('title', 'Title (English)');
        yield TextField::new('title_ka', 'Title (Georgian)');
        
        yield TextField::new('organization', 'Organization (English)');
        yield TextField::new('organization_ka', 'Organization (Georgian)');
        
        yield TextareaField::new('content', 'Content (English)')
            ->hideOnIndex()
            ->setFormTypeOptions(['attr' => ['rows' => 10]]);
            
        yield TextareaField::new('content_ka', 'Content (Georgian)')
            ->hideOnIndex()
            ->setFormTypeOptions(['attr' => ['rows' => 10]]);
        
        yield ImageField::new('imageFilename', 'Image')
            ->setBasePath('/uploads/societies')
            ->setUploadDir('public/uploads/societies')
            ->setUploadedFileNamePattern('[randomhash].[extension]')
            ->setRequired(false);
            
        yield BooleanField::new('isPublished', 'Published');
        
        yield DateTimeField::new('createdAt')->hideOnForm();
        yield DateTimeField::new('updatedAt')->hideOnForm();
    }
}
