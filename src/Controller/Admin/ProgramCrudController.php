<?php

namespace App\Controller\Admin;

use App\Entity\Program;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Config\Filters;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\BooleanField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ImageField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextEditorField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;
use EasyCorp\Bundle\EasyAdminBundle\Filter\BooleanFilter;
use EasyCorp\Bundle\EasyAdminBundle\Filter\TextFilter;
use Symfony\Bundle\SecurityBundle\Security;

class ProgramCrudController extends AbstractBaseCrudController
{
    private Security $security;
    
    public function __construct(Security $security)
    {
        $this->security = $security;
    }
    
    public static function getEntityFqcn(): string
    {
        return Program::class;
    }
    
    public function configureCrud(Crud $crud): Crud
    {
        return parent::configureCrud($crud)
            ->setEntityLabelInSingular('პროგრამა')
            ->setEntityLabelInPlural('პროგრამები')
            ->setSearchFields(['title', 'title_ka', 'content', 'content_ka', 'shortDescription', 'shortDescription_ka', 
                              'objectives', 'objectives_ka', 'structure', 'structure_ka', 
                              'benefits', 'benefits_ka', 'eligibility', 'eligibility_ka',
                              'duration', 'duration_ka', 'location', 'location_ka', 'capacity', 'cost', 'contactInfo',
                              'category', 'category_ka']);
    }
    
    public function configureFilters(Filters $filters): Filters
    {
        return parent::configureFilters($filters)
            ->add(TextFilter::new('title', 'სათაური (EN)'))
            ->add(TextFilter::new('title_ka', 'სათაური (KA)'))
            ->add(TextFilter::new('category', 'კატეგორია (EN)'))
            ->add(TextFilter::new('status', 'სტატუსი'))
            ->add(BooleanFilter::new('isPublished', 'გამოქვეყნებულია'));
    }
    
    public function configureFields(string $pageName): iterable
    {
        yield IdField::new('id')
            ->hideOnForm();
        
        yield TextField::new('title', 'სათაური (EN)')
            ->setRequired(true);
        
        yield TextField::new('title_ka', 'სათაური (KA)')
            ->setRequired(true);
        
        yield TextareaField::new('shortDescription', 'მოკლე აღწერა (EN)')
            ->hideOnIndex();
        
        yield TextareaField::new('shortDescription_ka', 'მოკლე აღწერა (KA)')
            ->hideOnIndex();
        
        yield TextEditorField::new('content', 'შინაარსი (EN)')
            ->setRequired(true)
            ->hideOnIndex();
        
        yield TextEditorField::new('content_ka', 'შინაარსი (KA)')
            ->setRequired(true)
            ->hideOnIndex();
        
        yield ImageField::new('imageFilename', 'სურათი')
            ->setBasePath('uploads/programs')
            ->setUploadDir('public/uploads/programs')
            ->setUploadedFileNamePattern('[randomhash].[extension]')
            ->setFormTypeOptions([
                'attr' => [
                    'accept' => 'image/*'
                ]
            ])
            ->setRequired(false)
            ->hideOnIndex();
        
        yield TextField::new('category', 'კატეგორია (EN)');
        
        yield TextField::new('category_ka', 'კატეგორია (KA)');
        
        yield TextField::new('duration', 'ხანგრძლივობა (EN)');
        
        yield TextField::new('duration_ka', 'ხანგრძლივობა (KA)');
        
        yield TextField::new('location', 'ადგილმდებარეობა (EN)');
        
        yield TextField::new('location_ka', 'ადგილმდებარეობა (KA)');
        
        yield TextField::new('capacity', 'მოცულობა');
        
        yield TextField::new('cost', 'ღირებულება');
        
        yield TextEditorField::new('contactInfo', 'საკონტაქტო ინფორმაცია');
        
        yield TextEditorField::new('objectives', 'მიზნები (EN)')
            ->hideOnIndex();
        
        yield TextEditorField::new('objectives_ka', 'მიზნები (KA)')
            ->hideOnIndex();
        
        yield TextEditorField::new('structure', 'სტრუქტურა (EN)')
            ->hideOnIndex();
        
        yield TextEditorField::new('structure_ka', 'სტრუქტურა (KA)')
            ->hideOnIndex();
        
        yield TextEditorField::new('benefits', 'სარგებელი (EN)')
            ->hideOnIndex();
        
        yield TextEditorField::new('benefits_ka', 'სარგებელი (KA)')
            ->hideOnIndex();
        
        yield TextEditorField::new('eligibility', 'უფლებამოსილების კრიტერიუმები (EN)')
            ->hideOnIndex();
        
        yield TextEditorField::new('eligibility_ka', 'უფლებამოსილების კრიტერიუმები (KA)')
            ->hideOnIndex();
        
        yield DateTimeField::new('startDate', 'დაწყების თარიღი')
            ->setRequired(false);
        
        yield DateTimeField::new('endDate', 'დასრულების თარიღი')
            ->setRequired(false);
        
        // Using EnumField instead of TextField for status
        yield \EasyCorp\Bundle\EasyAdminBundle\Field\ChoiceField::new('status', 'სტატუსი')
            ->setChoices(\App\Enum\ContentStatus::cases())
            ->renderExpanded()
            ->setFormTypeOption('choice_label', function($choice) {
                return $choice->getGeorgianLabel();
            });
        
        yield BooleanField::new('isPublished', 'გამოქვეყნებულია');
        
        yield AssociationField::new('createdBy', 'შემქმნელი')
            ->hideOnForm();
        
        yield DateTimeField::new('createdAt', 'შექმნის თარიღი')
            ->hideOnForm();
        
        yield DateTimeField::new('updatedAt', 'განახლების თარიღი')
            ->hideOnForm();
    }
    
    public function createEntity(string $entityFqcn)
    {
        $entity = new Program();
        $entity->setCreatedBy($this->security->getUser());
        
        return $entity;
    }
}
