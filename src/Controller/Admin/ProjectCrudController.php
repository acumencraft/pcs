<?php

namespace App\Controller\Admin;

use App\Entity\Project;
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

class ProjectCrudController extends AbstractBaseCrudController
{
    private Security $security;
    
    public function __construct(Security $security)
    {
        $this->security = $security;
    }
    
    public static function getEntityFqcn(): string
    {
        return Project::class;
    }
    
    public function configureCrud(Crud $crud): Crud
    {
        return parent::configureCrud($crud)
            ->setEntityLabelInSingular('პროექტი')
            ->setEntityLabelInPlural('პროექტები')
            ->setSearchFields(['title', 'title_ka', 'content', 'content_ka', 'summary', 'summary_ka', 'goals', 'goals_ka', 'category', 'category_ka', 'fundingSource', 'fundingSource_ka', 'partners', 'partners_ka']);
    }
    
    public function configureFilters(Filters $filters): Filters
    {
        return parent::configureFilters($filters)
            ->add(TextFilter::new('title', 'სათაური (EN)'))
            ->add(TextFilter::new('title_ka', 'სათაური (KA)'))
            ->add(TextFilter::new('category', 'კატეგორია (EN)'))
            ->add(TextFilter::new('status', 'სტატუსი'))
            ->add(TextFilter::new('fundingSource', 'დაფინანსების წყარო (EN)'))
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
        
        yield TextareaField::new('summary', 'შეჯამება (EN)')
            ->hideOnIndex();
        
        yield TextareaField::new('summary_ka', 'შეჯამება (KA)')
            ->hideOnIndex();
        
        yield TextEditorField::new('content', 'შინაარსი (EN)')
            ->setRequired(true)
            ->hideOnIndex();
        
        yield TextEditorField::new('content_ka', 'შინაარსი (KA)')
            ->setRequired(true)
            ->hideOnIndex();
        
        yield ImageField::new('imageFilename', 'სურათი')
            ->setBasePath('uploads/projects')
            ->setUploadDir('public/uploads/projects')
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
        
        // Using EnumField instead of TextField for status
        yield \EasyCorp\Bundle\EasyAdminBundle\Field\ChoiceField::new('status', 'სტატუსი')
            ->setChoices(\App\Enum\ContentStatus::cases())
            ->renderExpanded()
            ->setFormTypeOption('choice_label', function($choice) {
                return $choice->getGeorgianLabel();
            });
        
        yield DateTimeField::new('startDate', 'დაწყების თარიღი')
            ->setRequired(false);
        
        yield DateTimeField::new('endDate', 'დასრულების თარიღი')
            ->setRequired(false);
        
        yield TextField::new('fundingSource', 'დაფინანსების წყარო (EN)');
        
        yield TextField::new('fundingSource_ka', 'დაფინანსების წყარო (KA)');
        
        yield TextField::new('partners', 'პარტნიორები (EN)');
        
        yield TextField::new('partners_ka', 'პარტნიორები (KA)');
        
        yield TextEditorField::new('goals', 'მიზნები (EN)')
            ->hideOnIndex();
        
        yield TextEditorField::new('goals_ka', 'მიზნები (KA)')
            ->hideOnIndex();
        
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
        $entity = new Project();
        $entity->setCreatedBy($this->security->getUser());
        
        return $entity;
    }
}
