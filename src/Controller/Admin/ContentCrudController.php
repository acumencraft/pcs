<?php

namespace App\Controller\Admin;

use App\Entity\Content;
use App\Security\Voter\ContentVoter;
use Doctrine\ORM\EntityManagerInterface;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use EasyCorp\Bundle\EasyAdminBundle\Config\Actions;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextEditorField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use Symfony\Component\Security\Http\Attribute\IsGranted;

/**
 * Content CRUD controller accessible to editors
 */
#[IsGranted('ROLE_EDITOR')]
class ContentCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        // Replace with your actual Content entity class
        // If it doesn't exist, you'll need to create it
        return Content::class;
    }
    
    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setEntityLabelInSingular('Content')
            ->setEntityLabelInPlural('Content Items')
            ->setSearchFields(['title', 'content'])
            ->setDefaultSort(['id' => 'DESC']);
    }

    public function configureFields(string $pageName): iterable
    {
        yield IdField::new('id')->hideOnForm();
        yield TextField::new('title', 'Title');
        yield TextField::new('title_ka', 'Title (Georgian)');
        yield TextEditorField::new('content', 'Content');
        yield TextEditorField::new('content_ka', 'Content (Georgian)');
        // Add other fields as needed
    }

    public function configureActions(Actions $actions): Actions
    {
        $actions = parent::configureActions($actions);

        // Disable delete action for all users by default
        $actions->disable(Action::DELETE);
        
        // Re-enable delete action only for admins with proper permission
        if ($this->isGranted('ROLE_ADMIN')) {
            $actions->remove(Crud::PAGE_INDEX, Action::DELETE);
            $actions
                ->add(Crud::PAGE_INDEX, 
                    Action::new('delete', 'Delete')
                    ->linkToCrudAction('delete')
                    ->setCssClass('btn btn-danger')
                );
        }

        return $actions;
    }

    public function deleteEntity(EntityManagerInterface $entityManager, $entityInstance): void
    {
        // Use our voter to check permission
        $this->denyAccessUnlessGranted(ContentVoter::DELETE, $entityInstance);
        
        parent::deleteEntity($entityManager, $entityInstance);
    }
}
