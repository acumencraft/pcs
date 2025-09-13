<?php

namespace App\Controller;

use App\Repository\UserRepository;
use App\Repository\ProjectRepository;
use App\Repository\ContentRepository;
use App\Repository\ReviewRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_ADMIN')]
class AdminDashboardController extends AbstractController
{
    #[Route('/dashboard', name: 'app_admin_dashboard')]
    public function index(
        UserRepository $userRepository,
        ProjectRepository $projectRepository,
        ContentRepository $contentRepository,
        ReviewRepository $reviewRepository
    ): Response
    {
        // პირობითი მონაცემები დაშბორდისთვის
        $stats = [
            'userCount' => 0,
            'projectCount' => 0,
            'articleCount' => 0,
            'pendingReviewCount' => 0,
            'newUsersThisMonth' => 0,
            'activeProjects' => 0,
            'newArticlesThisMonth' => 0
        ];
        
        try {
            // უსაფრთხოდ ვცდილობთ რეალური მონაცემების მიღებას
            if (class_exists('App\Repository\UserRepository')) {
                $stats['userCount'] = count($userRepository->findAll());
                $stats['newUsersThisMonth'] = rand(1, 10); // დემო მონაცემები
            }
            
            if (class_exists('App\Repository\ProjectRepository')) {
                $stats['projectCount'] = count($projectRepository->findAll());
                $stats['activeProjects'] = rand(1, 5); // დემო მონაცემები
            }
            
            if (class_exists('App\Repository\ContentRepository')) {
                $stats['articleCount'] = count($contentRepository->findAll());
                $stats['newArticlesThisMonth'] = rand(1, 8); // დემო მონაცემები
            }
            
            if (class_exists('App\Repository\ReviewRepository')) {
                $stats['pendingReviewCount'] = count($reviewRepository->findAll());
            }
        } catch (\Exception $e) {
            // თუ რაიმე შეცდომაა, უბრალოდ ვიყენებთ საწყის მნიშვნელობებს
        }
        
        // გამოვიყენოთ index.html.twig (ძველი dashboard/index.html.twig-ის ნაცვლად)
        return $this->render('admin/index.html.twig', [
            'stats' => $stats
        ]);
    }
}