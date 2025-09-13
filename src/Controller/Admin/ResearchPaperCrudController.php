<?php

namespace App\Controller\Admin;

use App\Entity\ResearchPaper;
use App\Enum\ContentStatus;
use App\Form\Type\PdfField;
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
use EasyCorp\Bundle\EasyAdminBundle\Filter\BooleanFilter;
use EasyCorp\Bundle\EasyAdminBundle\Filter\ChoiceFilter;
use EasyCorp\Bundle\EasyAdminBundle\Filter\TextFilter;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class ResearchPaperCrudController extends AbstractFileUploadCrudController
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
        return ResearchPaper::class;
    }
    
    public function configureCrud(Crud $crud): Crud
    {
        return parent::configureCrud($crud)
            ->setEntityLabelInSingular('კვლევითი ნაშრომი')
            ->setEntityLabelInPlural('კვლევითი ნაშრომები')
            ->setSearchFields(['title', 'title_ka', 'abstract', 'abstract_ka', 'authors', 'authors_ka']);
    }
    
    public function configureFilters(Filters $filters): Filters
    {
        return parent::configureFilters($filters)
            ->add(TextFilter::new('title', 'სათაური (EN)'))
            ->add(TextFilter::new('title_ka', 'სათაური (KA)'))
            ->add(TextFilter::new('authors', 'ავტორები (EN)'))
            ->add(TextFilter::new('authors_ka', 'ავტორები (KA)'))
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
        
        yield TextField::new('authors', 'ავტორები (EN)')
            ->setRequired(true)
            ->setHelp('Comma-separated list of authors');
        
        yield TextField::new('authors_ka', 'ავტორები (KA)')
            ->setRequired(true)
            ->setHelp('ავტორების ჩამონათვალი, გამოყოფილი მძიმით');
        
        yield TextEditorField::new('abstract', 'აბსტრაქტი (EN)')
            ->setRequired(true)
            ->hideOnIndex();
        
        yield TextEditorField::new('abstract_ka', 'აბსტრაქტი (KA)')
            ->setRequired(true)
            ->hideOnIndex();
        
        yield PdfField::new('pdfFilename', 'PDF ფაილი')
            ->setBasePath('uploads/pdfs')
            ->setUploadDir('public/uploads/pdfs')
            ->setFormTypeOptions([
                'attr' => [
                    'accept' => 'application/pdf'
                ]
            ])
            ->setRequired(false);
        
        yield DateTimeField::new('publicationDate', 'გამოქვეყნების თარიღი')
            ->setRequired(false);
            
        yield TextField::new('journal', 'ჟურნალი (EN)')
            ->setRequired(false)
            ->hideOnIndex();
            
        yield TextField::new('journal_ka', 'ჟურნალი (KA)')
            ->setRequired(false)
            ->hideOnIndex();
        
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
    
    public function createEntity(string $entityFqcn)
    {
        $entity = new ResearchPaper();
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
        $researchPaper = $context->getEntity()->getInstance();
        $this->workflowService->publish($researchPaper);
        
        $this->addFlash('success', 'The research paper has been published.');
        
        return $this->redirect($context->getReferrer());
    }
    
    public function archiveContent(AdminContext $context): Response
    {
        $researchPaper = $context->getEntity()->getInstance();
        $this->workflowService->archive($researchPaper);
        
        $this->addFlash('success', 'The research paper has been archived.');
        
        return $this->redirect($context->getReferrer());
    }
    
    public function returnToDraft(AdminContext $context): Response
    {
        $researchPaper = $context->getEntity()->getInstance();
        $this->workflowService->returnToDraft($researchPaper);
        
        $this->addFlash('success', 'The research paper has been returned to draft status.');
        
        return $this->redirect($context->getReferrer());
    }
    
    public function batchPublish(BatchActionDto $batchActionDto): Response
    {
        $entityManager = $this->container->get('doctrine')->getManagerForClass($batchActionDto->getEntityFqcn());
        
        foreach ($batchActionDto->getEntityIds() as $id) {
            $researchPaper = $entityManager->find($batchActionDto->getEntityFqcn(), $id);
            $this->workflowService->publish($researchPaper);
        }
        
        $this->addFlash('success', sprintf(
            'Successfully published %d research papers.',
            count($batchActionDto->getEntityIds())
        ));
        
        return $this->redirect($batchActionDto->getReferrerUrl());
    }
    
    public function batchArchive(BatchActionDto $batchActionDto): Response
    {
        $entityManager = $this->container->get('doctrine')->getManagerForClass($batchActionDto->getEntityFqcn());
        
        foreach ($batchActionDto->getEntityIds() as $id) {
            $researchPaper = $entityManager->find($batchActionDto->getEntityFqcn(), $id);
            $this->workflowService->archive($researchPaper);
        }
        
        $this->addFlash('success', sprintf(
            'Successfully archived %d research papers.',
            count($batchActionDto->getEntityIds())
        ));
        
        return $this->redirect($batchActionDto->getReferrerUrl());
    }
    
    /**
     * Process file uploads for this entity
     */
    private function processUploads(ResearchPaper $researchPaper): void
    {
        $uploadFields = [];
        
        // Get the PDF file from the request
        $request = $this->container->get('request_stack')->getCurrentRequest();
        $pdfFile = $request->files->get('ResearchPaper')['pdfFilename'] ?? null;
        if ($pdfFile) {
            $uploadFields[] = [
                'file' => $pdfFile,
                'type' => 'pdfs',
                'property' => 'pdfFilename'
            ];
        }
        
        // Process uploads
        $this->handleFileUploads($researchPaper, $uploadFields);
    }
}
