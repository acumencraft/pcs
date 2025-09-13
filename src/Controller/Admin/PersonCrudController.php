<?php

namespace App\Controller\Admin;

use App\Entity\Person;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\BooleanField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ImageField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

class PersonCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Person::class;
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setEntityLabelInSingular('Person')
            ->setEntityLabelInPlural('Persons')
            ->setSearchFields(['name', 'name_ka', 'description', 'description_ka'])
            ->setDefaultSort(['createdAt' => 'DESC']);
    }

    public function configureFields(string $pageName): iterable
    {
        yield IdField::new('id')->hideOnForm();
        
        yield TextField::new('name', 'Name (English)');
        yield TextField::new('name_ka', 'Name (Georgian)');
        
        yield TextareaField::new('description', 'Description (English)')
            ->hideOnIndex()
            ->setFormTypeOptions(['attr' => ['rows' => 10]]);
            
        yield TextareaField::new('description_ka', 'Description (Georgian)')
            ->hideOnIndex()
            ->setFormTypeOptions(['attr' => ['rows' => 10]]);
        
        yield ImageField::new('imageFilename', 'Profile Image')
            ->setBasePath('/uploads/persons')
            ->setUploadDir('public/uploads/persons')
            ->setUploadedFileNamePattern('[randomhash].[extension]')
            ->setRequired(false);
            
        yield BooleanField::new('isPublished', 'Published');
        
        yield DateTimeField::new('createdAt')->hideOnForm();
        yield DateTimeField::new('updatedAt')->hideOnForm();
    }
}
