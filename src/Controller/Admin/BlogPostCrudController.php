<?php

namespace App\Controller\Admin;

use App\Entity\BlogPost;
use App\Enum\ContentStatus;
use App\Form\Type\OptimizedImageField;
use App\Service\ContentWorkflowService;
use App\Service\FileUploader;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use EasyCorp\Bundle\EasyAdminBundle\Config\Actions;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Config\Filters;
use EasyCorp\Bundle\EasyAdminBundle\Context\AdminContext;
use EasyCorp\Bundle\EasyAdminBundle\Dto\BatchActionDto;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\BooleanField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ChoiceField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\SlugField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextEditorField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;
use EasyCorp\Bundle\EasyAdminBundle\Filter\ChoiceFilter;
use EasyCorp\Bundle\EasyAdminBundle\Filter\TextFilter;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class BlogPostCrudController extends AbstractFileUploadCrudController
{
    private Security $security;
    private ContentWorkflowService $workflowService;
    
    public function __construct(FileUploader $fileUploader, Security $security, ContentWorkflowService $workflowService)
    {
        parent::__construct($fileUploader);
        $this->security = $security;
        $this->workflowService = $workflowService;
    }
    
    public static function getEntityFqcn(): string
    {
        return BlogPost::class;
    }
    
    public function configureCrud(Crud $crud): Crud
    {
        return parent::configureCrud($crud)
            ->setEntityLabelInSingular('ბლოგის ჩანაწერი')
            ->setEntityLabelInPlural('ბლოგის ჩანაწერები')
            ->setSearchFields(['title', 'title_ka', 'content', 'content_ka', 'excerpt', 'excerpt_ka', 'category', 'category_ka', 'tags']);
    }
    
    public function configureFilters(Filters $filters): Filters
    {
        return parent::configureFilters($filters)
            ->add(TextFilter::new('title', 'სათაური (EN)'))
            ->add(TextFilter::new('title_ka', 'სათაური (KA)'))
            ->add(TextFilter::new('category', 'კატეგორია (EN)'))
            ->add(TextFilter::new('tags', 'თეგები'))
            ->add(ChoiceFilter::new('status', 'სტატუსი')
                ->setChoices(ContentStatus::getChoices()));
    }
    
    public function configureFields(string $pageName): iterable
    {
        yield IdField::new('id')
            ->hideOnForm();
        
        yield TextField::new('title', 'სათაური (EN)')
            ->setRequired(true);
        
        yield TextField::new('title_ka', 'სათაური (KA)')
            ->setRequired(true);
        
        yield SlugField::new('slug', 'Slug')
            ->setTargetFieldName('title')
            ->hideOnIndex();
        
        yield TextareaField::new('excerpt', 'ანოტაცია (EN)')
            ->setHelp('A short summary of the blog post')
            ->hideOnIndex();
        
        yield TextareaField::new('excerpt_ka', 'ანოტაცია (KA)')
            ->setHelp('ბლოგის ჩანაწერის მოკლე შეჯამება')
            ->hideOnIndex();
        
        yield TextEditorField::new('content', 'შინაარსი (EN)')
            ->setRequired(true)
            ->hideOnIndex();
        
        yield TextEditorField::new('content_ka', 'შინაარსი (KA)')
            ->setRequired(true)
            ->hideOnIndex();
        
        yield OptimizedImageField::new('imageFilename', 'სურათი')
            ->setBasePath('uploads/images')
            ->setUploadDir('public/uploads/images')
            ->setRequired(false);
        
        yield TextField::new('category', 'კატეგორია (EN)');
        
        yield TextField::new('category_ka', 'კატეგორია (KA)');
        
        yield TextField::new('tags', 'თეგები')
            ->setHelp('Comma-separated list of tags');
        
        yield AssociationField::new('author', 'ავტორი')
            ->setRequired(true);
            
        yield ChoiceField::new('status', 'სტატუსი')
            ->setChoices(ContentStatus::getChoices())
            ->renderAsBadges([
                ContentStatus::DRAFT->value => 'warning',
                ContentStatus::PUBLISHED->value => 'success',
                ContentStatus::ARCHIVED->value => 'secondary',
            ])
            ->setPermission('ROLE_EDITOR');
        
        // Legacy field, hidden but kept for backwards compatibility
        yield BooleanField::new('isPublished', 'გამოქვეყნებულია (Legacy)')
            ->hideOnIndex()
            ->hideOnForm();
        
        yield DateTimeField::new('publishedAt', 'გამოქვეყნების თარიღი')
            ->hideOnForm();
        
        yield DateTimeField::new('createdAt', 'შექმნის თარიღი')
            ->hideOnForm();
        
        yield DateTimeField::new('updatedAt', 'განახლების თარიღი')
            ->hideOnForm();
    }
    
    public function createEntity(string $entityFqcn)
    {
        $entity = new BlogPost();
        $entity->setAuthor($this->security->getUser());
        
        return $entity;
    }
    
    /**
     * Process uploads before persisting the entity
     */
    public function persistEntity($entityManager, $entityInstance): void
    {
        $this->processUploads($entityInstance);
        parent::persistEntity($entityManager, $entityInstance);
    }
    
    /**
     * Process uploads before updating the entity
     */
    public function updateEntity($entityManager, $entityInstance): void
    {
        $this->processUploads($entityInstance);
        parent::updateEntity($entityManager, $entityInstance);
    }
    
    public function configureActions(Actions $actions): Actions
    {
        $publishAction = Action::new('publish', 'Publish')
            ->setIcon('fa fa-check-circle')
            ->setHtmlAttributes(['title' => 'Publish the content'])
            ->linkToCrudAction('publishContent')
            ->setCssClass('btn btn-success')
            ->displayIf(static function ($entity) {
                return $entity->getStatus() === ContentStatus::DRAFT;
            });
            
        $archiveAction = Action::new('archive', 'Archive')
            ->setIcon('fa fa-archive')
            ->setHtmlAttributes(['title' => 'Archive the content'])
            ->linkToCrudAction('archiveContent')
            ->setCssClass('btn btn-secondary')
            ->displayIf(static function ($entity) {
                return $entity->getStatus() === ContentStatus::PUBLISHED;
            });
            
        $draftAction = Action::new('returnToDraft', 'Return to Draft')
            ->setIcon('fa fa-edit')
            ->setHtmlAttributes(['title' => 'Return to draft status'])
            ->linkToCrudAction('returnToDraft')
            ->setCssClass('btn btn-warning')
            ->displayIf(static function ($entity) {
                return $entity->getStatus() !== ContentStatus::DRAFT;
            });
            
        return parent::configureActions($actions)
            ->add(Crud::PAGE_EDIT, $publishAction)
            ->add(Crud::PAGE_EDIT, $archiveAction)
            ->add(Crud::PAGE_EDIT, $draftAction)
            ->add(Crud::PAGE_INDEX, $publishAction)
            ->add(Crud::PAGE_INDEX, $archiveAction)
            ->add(Crud::PAGE_INDEX, $draftAction)
            ->addBatchAction(Action::new('batchPublish', 'Publish')
                ->setIcon('fa fa-check-circle')
                ->linkToCrudAction('batchPublish')
                ->setHtmlAttributes(['title' => 'Publish selected items'])
                ->setCssClass('btn btn-success'))
            ->addBatchAction(Action::new('batchArchive', 'Archive')
                ->setIcon('fa fa-archive')
                ->linkToCrudAction('batchArchive')
                ->setHtmlAttributes(['title' => 'Archive selected items'])
                ->setCssClass('btn btn-secondary'));
    }
    
    public function publishContent(AdminContext $context): Response
    {
        $blogPost = $context->getEntity()->getInstance();
        $this->workflowService->publish($blogPost);
        
        $this->addFlash('success', 'The blog post has been published.');
        
        return $this->redirect($context->getReferrer());
    }
    
    public function archiveContent(AdminContext $context): Response
    {
        $blogPost = $context->getEntity()->getInstance();
        $this->workflowService->archive($blogPost);
        
        $this->addFlash('success', 'The blog post has been archived.');
        
        return $this->redirect($context->getReferrer());
    }
    
    public function returnToDraft(AdminContext $context): Response
    {
        $blogPost = $context->getEntity()->getInstance();
        $this->workflowService->returnToDraft($blogPost);
        
        $this->addFlash('success', 'The blog post has been returned to draft status.');
        
        return $this->redirect($context->getReferrer());
    }
    
    public function batchPublish(BatchActionDto $batchActionDto): Response
    {
        $entityManager = $this->container->get('doctrine')->getManagerForClass($batchActionDto->getEntityFqcn());
        
        foreach ($batchActionDto->getEntityIds() as $id) {
            $blogPost = $entityManager->find($batchActionDto->getEntityFqcn(), $id);
            $this->workflowService->publish($blogPost);
        }
        
        $this->addFlash('success', sprintf(
            'Successfully published %d blog posts.',
            count($batchActionDto->getEntityIds())
        ));
        
        return $this->redirect($batchActionDto->getReferrerUrl());
    }
    
    public function batchArchive(BatchActionDto $batchActionDto): Response
    {
        $entityManager = $this->container->get('doctrine')->getManagerForClass($batchActionDto->getEntityFqcn());
        
        foreach ($batchActionDto->getEntityIds() as $id) {
            $blogPost = $entityManager->find($batchActionDto->getEntityFqcn(), $id);
            $this->workflowService->archive($blogPost);
        }
        
        $this->addFlash('success', sprintf(
            'Successfully archived %d blog posts.',
            count($batchActionDto->getEntityIds())
        ));
        
        return $this->redirect($batchActionDto->getReferrerUrl());
    }
    
    /**
     * Process file uploads for this entity
     */
    private function processUploads(BlogPost $blogPost): void
    {
        $uploadFields = [];
        
        // Get the image file from the request
        $request = $this->container->get('request_stack')->getCurrentRequest();
        $imageFile = $request->files->get('BlogPost')['imageFilename'] ?? null;
        if ($imageFile) {
            $uploadFields[] = [
                'file' => $imageFile,
                'type' => 'images',
                'property' => 'imageFilename'
            ];
        }
        
        // Process uploads
        $this->handleFileUploads($blogPost, $uploadFields);
    }
}
