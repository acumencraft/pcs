<?php

namespace App\Controller\Admin;

use App\Entity\Society;
use App\Enum\ContentStatus;
use App\Service\ContentWorkflowService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/admin/society-approval')]
#[IsGranted('ROLE_EDITOR')]
class SocietyApprovalController extends AbstractController
{
    private ContentWorkflowService $workflowService;
    private EntityManagerInterface $entityManager;

    public function __construct(
        ContentWorkflowService $workflowService,
        EntityManagerInterface $entityManager
    ) {
        $this->workflowService = $workflowService;
        $this->entityManager = $entityManager;
    }

    #[Route('/', name: 'admin_society_approval_index')]
    public function index(): Response
    {
        $societies = $this->entityManager->getRepository(Society::class)
            ->findBy([
                'status' => ContentStatus::DRAFT,
                'isSubmitted' => true
            ]);
        
        return $this->render('admin/society_approval/index.html.twig', [
            'societies' => $societies,
        ]);
    }

    #[Route('/publish/{id}', name: 'admin_society_approval_publish')]
    public function publish(Society $society): Response
    {
        $this->workflowService->publish($society);
        
        $this->addFlash('success', 'Society content has been published successfully.');
        
        return $this->redirectToRoute('admin_society_approval_index');
    }

    #[Route('/archive/{id}', name: 'admin_society_approval_archive')]
    public function archive(Society $society): Response
    {
        $this->workflowService->archive($society);
        
        $this->addFlash('success', 'Society content has been archived successfully.');
        
        return $this->redirectToRoute('admin_society_approval_index');
    }

    #[Route('/return-to-draft/{id}', name: 'admin_society_approval_return_to_draft')]
    public function returnToDraft(Society $society): Response
    {
        $this->workflowService->returnToDraft($society);
        
        $this->addFlash('success', 'Society content has been returned to draft status.');
        
        return $this->redirectToRoute('admin_society_approval_index');
    }
}
