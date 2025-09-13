<?php

namespace App\Controller;

use App\Repository\ContentRepositoryInterface;
use App\Repository\ReviewRepository;
use App\Repository\UserRepository;
use App\Service\ContentService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

class DashboardController extends AbstractController
{
    #[Route('/dashboard', name: 'app_dashboard')]
    #[IsGranted('ROLE_USER')]
    public function index(
        ContentService $contentService,
        ReviewRepository $reviewRepository,
        UserRepository $userRepository
    ): Response
    {
        $user = $this->getUser();
        
        // Get counts for dashboard widgets
        $myContentCount = $contentService->countUserContent($user);
        
        // Default values
        $data = [
            'myContentCount' => $myContentCount,
            'pendingReviewsCount' => 0,
            'pendingApprovalCount' => 0,
            'userCount' => 0,
        ];
        
        // For reviewers, get pending reviews
        if ($this->isGranted('ROLE_REVIEWER')) {
            $pendingReviews = $reviewRepository->findPendingByReviewer($user, 5);
            $data['pendingReviews'] = $pendingReviews;
            $data['pendingReviewsCount'] = count($reviewRepository->findPendingByReviewer($user));
        }
        
        // For content creators, get recent feedback
        $recentFeedback = $reviewRepository->findRecentFeedbackByAuthorId($user->getId(), 5);
        if (count($recentFeedback) > 0) {
            $data['recentFeedback'] = $recentFeedback;
        }
        
        // For editors, get content pending approval
        if ($this->isGranted('ROLE_EDITOR')) {
            $data['pendingApprovalCount'] = $contentService->countPendingApprovalContent();
        }
        
        // For admins, get user count
        if ($this->isGranted('ROLE_ADMIN')) {
            $data['userCount'] = $userRepository->count([]);
        }
        
        return $this->render('dashboard/index.html.twig', $data);
    }
}