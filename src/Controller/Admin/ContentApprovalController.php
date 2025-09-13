<?php

namespace App\Controller\Admin;

use App\Enum\ContentStatus;
use App\Service\ContentWorkflowService;
use Doctrine\ORM\EntityManagerInterface;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use EasyCorp\Bundle\EasyAdminBundle\Config\Actions;
use EasyCorp\Bundle\EasyAdminBundle\Config\Assets;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Config\Dashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\MenuItem;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractDashboardController;
use EasyCorp\Bundle\EasyAdminBundle\Router\AdminUrlGenerator;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\UX\Chartjs\Builder\ChartBuilderInterface;
use Symfony\UX\Chartjs\Model\Chart;

#[Route('/admin/content-approval')]
#[IsGranted('ROLE_EDITOR')]
class ContentApprovalController extends AbstractDashboardController
{
    private ContentWorkflowService $workflowService;
    private AdminUrlGenerator $adminUrlGenerator;
    private EntityManagerInterface $entityManager;

    public function __construct(
        ContentWorkflowService $workflowService,
        AdminUrlGenerator $adminUrlGenerator,
        EntityManagerInterface $entityManager
    ) {
        $this->workflowService = $workflowService;
        $this->adminUrlGenerator = $adminUrlGenerator;
        $this->entityManager = $entityManager;
    }

    #[Route('', name: 'admin_content_approval')]
    public function index(): Response
    {
        return $this->render('admin/content_approval/dashboard.html.twig', [
            'pendingCounts' => [
                'Page' => $this->countPendingContent('App\Entity\Page'),
                'BlogPost' => $this->countPendingContent('App\Entity\BlogPost'),
                'ResearchPaper' => $this->countPendingContent('App\Entity\ResearchPaper'),
                'Program' => $this->countPendingContent('App\Entity\Program'),
                'Project' => $this->countPendingContent('App\Entity\Project'),
                'Statistics' => $this->countPendingContent('App\Entity\Statistics'),
            ]
        ]);
    }

    #[Route('/page', name: 'admin_content_approval_page')]
    public function pageApproval(): Response
    {
        return $this->renderContentApproval('App\Entity\Page', 'page');
    }

    #[Route('/blog-post', name: 'admin_content_approval_blog_post')]
    public function blogPostApproval(): Response
    {
        return $this->renderContentApproval('App\Entity\BlogPost', 'blog_post');
    }

    #[Route('/research-paper', name: 'admin_content_approval_research_paper')]
    public function researchPaperApproval(): Response
    {
        return $this->renderContentApproval('App\Entity\ResearchPaper', 'research_paper');
    }

    #[Route('/program', name: 'admin_content_approval_program')]
    public function programApproval(): Response
    {
        return $this->renderContentApproval('App\Entity\Program', 'program');
    }

    #[Route('/project', name: 'admin_content_approval_project')]
    public function projectApproval(): Response
    {
        return $this->renderContentApproval('App\Entity\Project', 'project');
    }

    #[Route('/statistics', name: 'admin_content_approval_statistics')]
    public function statisticsApproval(): Response
    {
        return $this->renderContentApproval('App\Entity\Statistics', 'statistics');
    }

    #[Route('/publish/{entityType}/{id}', name: 'admin_content_publish')]
    public function publishContent(string $entityType, int $id): Response
    {
        $className = $this->getEntityClass($entityType);
        $content = $this->entityManager->getRepository($className)->find($id);
        
        if (!$content) {
            throw $this->createNotFoundException('Content not found');
        }
        
        $this->workflowService->publish($content);
        
        $this->addFlash('success', 'Content has been published successfully.');
        
        return $this->redirectToRoute('admin_content_approval_' . $entityType);
    }
    
    #[Route('/reject/{entityType}/{id}', name: 'admin_content_reject', methods: ['POST'])]
    public function rejectContent(Request $request, string $entityType, int $id): Response
    {
        $className = $this->getEntityClass($entityType);
        $content = $this->entityManager->getRepository($className)->find($id);
        
        if (!$content) {
            throw $this->createNotFoundException('Content not found');
        }
        
        // Get rejection reason from request
        $reason = $request->request->get('rejection_reason');
        
        // Reject content
        if (method_exists($content, 'reject')) {
            $content->reject($this->getUser(), $reason);
            $this->entityManager->flush();
            
            $this->addFlash('success', 'Content has been rejected.');
        } else {
            // Fallback if the content doesn't have the reject method
            $content->setStatus(ContentStatus::REJECTED);
            $content->setRejectionReason($reason);
            $content->setRejectedBy($this->getUser());
            $content->setRejectedAt(new \DateTimeImmutable());
            $this->entityManager->flush();
            
            $this->addFlash('success', 'Content has been rejected.');
        }
        
        return $this->redirectToRoute('admin_content_approval_' . $entityType);
    }

    #[Route('/archive/{entityType}/{id}', name: 'admin_content_archive')]
    public function archiveContent(string $entityType, int $id): Response
    {
        $className = $this->getEntityClass($entityType);
        $content = $this->entityManager->getRepository($className)->find($id);
        
        if (!$content) {
            throw $this->createNotFoundException('Content not found');
        }
        
        $this->workflowService->archive($content);
        
        $this->addFlash('success', 'Content has been archived successfully.');
        
        return $this->redirectToRoute('admin_content_approval_' . $entityType);
    }

    #[Route('/return-to-draft/{entityType}/{id}', name: 'admin_content_return_to_draft')]
    public function returnToDraft(string $entityType, int $id): Response
    {
        $className = $this->getEntityClass($entityType);
        $content = $this->entityManager->getRepository($className)->find($id);
        
        if (!$content) {
            throw $this->createNotFoundException('Content not found');
        }
        
        $this->workflowService->returnToDraft($content);
        
        $this->addFlash('success', 'Content has been returned to draft status.');
        
        return $this->redirectToRoute('admin_content_approval_' . $entityType);
    }

    public function configureDashboard(): Dashboard
    {
        return Dashboard::new()
            ->setTitle('Content Approval Dashboard')
            ->renderSidebarMinimized();
    }

    public function configureMenuItems(): iterable
    {
        yield MenuItem::linkToDashboard('Dashboard', 'fa fa-home');
        
        yield MenuItem::section('Pending Content');
        yield MenuItem::linkToRoute('Pages', 'fa fa-file', 'admin_content_approval_page');
        yield MenuItem::linkToRoute('Blog Posts', 'fa fa-blog', 'admin_content_approval_blog_post');
        yield MenuItem::linkToRoute('Blog Posts', 'fa fa-blog', 'admin_content_approval_blog_post');
        yield MenuItem::linkToRoute('Research Papers', 'fa fa-scroll', 'admin_content_approval_research_paper');
        yield MenuItem::linkToRoute('Programs', 'fa fa-project-diagram', 'admin_content_approval_program');
        yield MenuItem::linkToRoute('Projects', 'fa fa-tasks', 'admin_content_approval_project');
        yield MenuItem::linkToRoute('Statistics', 'fa fa-chart-bar', 'admin_content_approval_statistics');
        yield MenuItem::linkToRoute('Society', 'fa fa-users-cog', 'admin_society_approval_index');
        
        yield MenuItem::section('Actions');
        yield MenuItem::linkToRoute('Back to Main Dashboard', 'fa fa-arrow-left', 'admin');
    }

    private function renderContentApproval(string $entityClass, string $entityType): Response
    {
        $pendingContent = $this->workflowService->getPendingContent($entityClass);
        
        return $this->render('admin/content_approval/list.html.twig', [
            'entityType' => $entityType,
            'pendingContent' => $pendingContent,
        ]);
    }

    private function countPendingContent(string $entityClass): int
    {
        return $this->entityManager->getRepository($entityClass)
            ->count([
                'status' => ContentStatus::PENDING_REVIEW->value
            ]);
    }

    private function getEntityClass(string $entityType): string
    {
        return match($entityType) {
            'page' => 'App\Entity\Page',
            'blog_post' => 'App\Entity\BlogPost',
            'research_paper' => 'App\Entity\ResearchPaper',
            'program' => 'App\Entity\Program',
            'project' => 'App\Entity\Project',
            'statistics' => 'App\Entity\Statistics',
            default => throw new \InvalidArgumentException('Invalid entity type'),
        };
    }
}
