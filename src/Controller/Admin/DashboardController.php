<?php

namespace App\Controller\Admin;

use App\Config\EasyAdmin\AdminConfigTrait;
use App\Entity\BlogPost;
use App\Entity\Content;
use App\Entity\Crime;
use App\Entity\Page;
use App\Entity\Person;
use App\Entity\Program;
use App\Entity\Project;
use App\Entity\ResearchPaper;
use App\Entity\Society;
use App\Entity\Statistics;
use App\Entity\User;
use EasyCorp\Bundle\EasyAdminBundle\Config\Assets;
use EasyCorp\Bundle\EasyAdminBundle\Config\Dashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\MenuItem;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractDashboardController;
use EasyCorp\Bundle\EasyAdminBundle\Router\AdminUrlGenerator;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_EDITOR')]
class DashboardController extends AbstractDashboardController
{
    use AdminConfigTrait;
    
    public function __construct(
        private AdminUrlGenerator $adminUrlGenerator
    ) {
    }

    #[Route('/admin', name: 'admin')]
    public function index(): Response
    {
        // Redirect based on user role
        if ($this->isGranted('ROLE_ADMIN')) {
            return $this->redirect(
                $this->adminUrlGenerator
                    ->setController(UserCrudController::class)
                    ->generateUrl()
            );
        } else {
            // For editors, redirect to content management
            return $this->redirect(
                $this->adminUrlGenerator
                    ->setController(ContentCrudController::class)
                    ->generateUrl()
            );
        }
    }

    public function configureDashboard(): Dashboard
    {
        return Dashboard::new()
            ->setTitle('PCS Admin')
            ->setFaviconPath('data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 128 128%22><text y=%221.2em%22 font-size=%2296%22>⚖️</text></svg>')
            ->renderContentMaximized();
    }
    
    public function configureAssets(): Assets
    {
        return Assets::new()
            ->addCssFile('css/admin.css')
            ->addJsFile('js/admin.js');
    }

    public function configureMenuItems(): iterable
    {
        yield MenuItem::linkToDashboard('Dashboard', 'fa fa-home');
        
        // Content section - available to editors
        yield MenuItem::section('Content Management');
        yield MenuItem::linkToCrud('Content', 'fas fa-file-alt', Content::class);
        yield MenuItem::linkToCrud('Persons', 'fas fa-user-circle', Person::class);
        yield MenuItem::linkToCrud('Crimes', 'fas fa-balance-scale', Crime::class);
        yield MenuItem::linkToCrud('Society', 'fas fa-users-cog', Society::class);
        
        // New content types
        yield MenuItem::section('Website Content');
        yield MenuItem::linkToCrud('Pages', 'fas fa-file', Page::class);
        yield MenuItem::linkToCrud('Blog Posts', 'fas fa-blog', BlogPost::class);
        yield MenuItem::linkToCrud('Research Papers', 'fas fa-book', ResearchPaper::class);
        yield MenuItem::linkToCrud('Statistics', 'fas fa-chart-bar', Statistics::class);
        yield MenuItem::linkToCrud('Programs', 'fas fa-project-diagram', Program::class);
        yield MenuItem::linkToCrud('Projects', 'fas fa-tasks', Project::class);
        
        // Content workflow - only visible to editors and admins
        yield MenuItem::section('Content Workflow');
        yield MenuItem::linkToRoute('Content Approval', 'fas fa-check-circle', 'admin_content_approval')
            ->setPermission('ROLE_EDITOR');
        yield MenuItem::linkToRoute('Pending Content', 'fas fa-hourglass-half', 'app_content_approval')
            ->setPermission('ROLE_EDITOR');
        
        // Admin section - only visible to admins
        if ($this->isGranted('ROLE_ADMIN')) {
            yield MenuItem::section('Administration');
            yield MenuItem::linkToCrud('Users', 'fas fa-users', User::class);
            yield MenuItem::linkToRoute('Performance Dashboard', 'fas fa-tachometer-alt', 'admin_performance_dashboard');
            yield MenuItem::linkToRoute('System Settings', 'fas fa-cogs', 'admin');
        }
        
        yield MenuItem::section('');
        yield MenuItem::linkToRoute('Back to Website', 'fas fa-arrow-left', 'app_home');
        yield MenuItem::linkToLogout('Logout', 'fas fa-sign-out-alt');
    }
}
