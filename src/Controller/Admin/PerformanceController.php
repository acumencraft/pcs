<?php

namespace App\Controller\Admin;

use App\Repository\PerformanceFeedbackRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/admin')]
#[IsGranted('ROLE_ADMIN')]
class PerformanceController extends AbstractController
{
    #[Route('/performance', name: 'admin_performance_dashboard')]
    public function dashboard(PerformanceFeedbackRepository $feedbackRepository): Response
    {
        $ratingsByPage = $feedbackRepository->getAverageRatingsByPage();
        $loadTimesByPage = $feedbackRepository->getAverageLoadTimesByPage();
        $recentFeedback = $feedbackRepository->getRecentFeedback(20);
        
        return $this->render('admin/performance/dashboard.html.twig', [
            'ratingsByPage' => $ratingsByPage,
            'loadTimesByPage' => $loadTimesByPage,
            'recentFeedback' => $recentFeedback,
        ]);
    }
}