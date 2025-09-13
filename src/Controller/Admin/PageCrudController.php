<?php

namespace App\Controller\Admin;

use App\Entity\Page;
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
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextEditorField;
use EasyCorp\Bundle\EasyAdminBundle\Filter\ChoiceFilter;
use EasyCorp\Bundle\EasyAdminBundle\Filter\TextFilter;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class PageCrudController extends AbstractFileUploadCrudController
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
        return Page::class;
    }
    
    public function configureCrud(Crud $crud): Crud
    {
        return parent::configureCrud($crud)
            ->setEntityLabelInSingular('გვერდი')
            ->setEntityLabelInPlural('გვერდები')
            ->setSearchFields(['title', 'title_ka', 'content', 'content_ka', 'slug']);
    }
    
    public function configureFilters(Filters $filters): Filters
    {
        return parent::configureFilters($filters)
            ->add(TextFilter::new('title', 'სათაური (EN)'))
            ->add(TextFilter::new('title_ka', 'სათაური (KA)'))
            ->add(TextFilter::new('slug', 'Slug'))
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
        
        yield TextField::new('slug', 'Slug')
            ->setHelp('URL-friendly name (e.g., about-us)')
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
        
        yield AssociationField::new('createdBy', 'შემქმნელი')
            ->hideOnForm();
        
        yield DateTimeField::new('createdAt', 'შექმნის თარიღი')
            ->hideOnForm();
        
        yield DateTimeField::new('updatedAt', 'განახლების თარიღი')
            ->hideOnForm();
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
        $page = $context->getEntity()->getInstance();
        $this->workflowService->publish($page);
        
        $this->addFlash('success', 'The page has been published.');
        
        return $this->redirect($context->getReferrer());
    }
    
    public function archiveContent(AdminContext $context): Response
    {
        $page = $context->getEntity()->getInstance();
        $this->workflowService->archive($page);
        
        $this->addFlash('success', 'The page has been archived.');
        
        return $this->redirect($context->getReferrer());
    }
    
    public function returnToDraft(AdminContext $context): Response
    {
        $page = $context->getEntity()->getInstance();
        $this->workflowService->returnToDraft($page);
        
        $this->addFlash('success', 'The page has been returned to draft status.');
        
        return $this->redirect($context->getReferrer());
    }
    
    public function batchPublish(BatchActionDto $batchActionDto): Response
    {
        $entityManager = $this->container->get('doctrine')->getManagerForClass($batchActionDto->getEntityFqcn());
        
        foreach ($batchActionDto->getEntityIds() as $id) {
            $page = $entityManager->find($batchActionDto->getEntityFqcn(), $id);
            $this->workflowService->publish($page);
        }
        
        $this->addFlash('success', sprintf(
            'Successfully published %d pages.',
            count($batchActionDto->getEntityIds())
        ));
        
        return $this->redirect($batchActionDto->getReferrerUrl());
    }
    
    public function batchArchive(BatchActionDto $batchActionDto): Response
    {
        $entityManager = $this->container->get('doctrine')->getManagerForClass($batchActionDto->getEntityFqcn());
        
        foreach ($batchActionDto->getEntityIds() as $id) {
            $page = $entityManager->find($batchActionDto->getEntityFqcn(), $id);
            $this->workflowService->archive($page);
        }
        
        $this->addFlash('success', sprintf(
            'Successfully archived %d pages.',
            count($batchActionDto->getEntityIds())
        ));
        
        return $this->redirect($batchActionDto->getReferrerUrl());
    }
    
    public function createEntity(string $entityFqcn)
    {
        $entity = new Page();
        $entity->setCreatedBy($this->security->getUser());
        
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
    
    /**
     * Process file uploads for this entity
     */
    private function processUploads(Page $page): void
    {
        $uploadFields = [];
        
        // Get the image file from the request
        $request = $this->container->get('request_stack')->getCurrentRequest();
        $imageFile = $request->files->get('Page')['imageFilename'] ?? null;
        if ($imageFile) {
            $uploadFields[] = [
                'file' => $imageFile,
                'type' => 'images',
                'property' => 'imageFilename'
            ];
        }
        
        // Process uploads
        $this->handleFileUploads($page, $uploadFields);
    }
}
