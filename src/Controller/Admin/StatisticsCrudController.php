<?php

namespace App\Controller\Admin;

use App\Entity\Statistics;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Config\Filters;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\BooleanField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ImageField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IntegerField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;
use EasyCorp\Bundle\EasyAdminBundle\Filter\BooleanFilter;
use EasyCorp\Bundle\EasyAdminBundle\Filter\NumericFilter;
use EasyCorp\Bundle\EasyAdminBundle\Filter\TextFilter;
use Symfony\Bundle\SecurityBundle\Security;

class StatisticsCrudController extends AbstractBaseCrudController
{
    private Security $security;
    
    public function __construct(Security $security)
    {
        $this->security = $security;
    }
    
    public static function getEntityFqcn(): string
    {
        return Statistics::class;
    }
    
    public function configureCrud(Crud $crud): Crud
    {
        return parent::configureCrud($crud)
            ->setEntityLabelInSingular('სტატისტიკა')
            ->setEntityLabelInPlural('სტატისტიკა')
            ->setSearchFields(['title', 'title_ka', 'description', 'description_ka', 'category', 'category_ka', 'source', 'source_ka']);
    }
    
    public function configureFilters(Filters $filters): Filters
    {
        return parent::configureFilters($filters)
            ->add(TextFilter::new('title', 'სათაური (EN)'))
            ->add(TextFilter::new('title_ka', 'სათაური (KA)'))
            ->add(TextFilter::new('category', 'კატეგორია (EN)'))
            ->add(TextFilter::new('category_ka', 'კატეგორია (KA)'))
            ->add(NumericFilter::new('year', 'წელი'))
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
        
        yield TextareaField::new('description', 'აღწერა (EN)')
            ->hideOnIndex();
        
        yield TextareaField::new('description_ka', 'აღწერა (KA)')
            ->hideOnIndex();
        
        yield TextField::new('category', 'კატეგორია (EN)')
            ->setRequired(true);
        
        yield TextField::new('category_ka', 'კატეგორია (KA)')
            ->setRequired(true);
        
        yield TextField::new('source', 'წყარო (EN)')
            ->hideOnIndex();
        
        yield TextField::new('source_ka', 'წყარო (KA)')
            ->hideOnIndex();
        
        yield TextareaField::new('data', 'მონაცემები (JSON)')
            ->setHelp('JSON format data for chart or visualization')
            ->hideOnIndex();
        
        yield ImageField::new('imageFilename', 'სურათი')
            ->setBasePath('uploads/statistics')
            ->setUploadDir('public/uploads/statistics')
            ->setUploadedFileNamePattern('[randomhash].[extension]')
            ->setFormTypeOptions([
                'attr' => [
                    'accept' => 'image/*'
                ]
            ])
            ->setRequired(false)
            ->hideOnIndex();
        
        yield IntegerField::new('year', 'წელი');
        
        // Using EnumField for status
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
        $entity = new Statistics();
        $entity->setCreatedBy($this->security->getUser());
        
        return $entity;
    }
}
