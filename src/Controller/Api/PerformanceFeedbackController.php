<?php

namespace App\Controller\Api;

use App\Entity\PerformanceFeedback;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/api')]
class PerformanceFeedbackController extends AbstractController
{
    #[Route('/performance-feedback', name: 'api_performance_feedback', methods: ['POST'])]
    public function submitFeedback(Request $request, EntityManagerInterface $entityManager): JsonResponse
    {
        $data = json_decode($request->getContent(), true);
        
        if (!isset($data['rating']) || !isset($data['page'])) {
            return $this->json(['success' => false, 'message' => 'Missing required fields'], 400);
        }
        
        $feedback = new PerformanceFeedback();
        $feedback->setRating((int) $data['rating']);
        $feedback->setPage($data['page']);
        $feedback->setLoadTime(isset($data['loadTime']) ? (float) $data['loadTime'] : null);
        $feedback->setComment($data['comment'] ?? null);
        $feedback->setUserAgent($data['userAgent'] ?? null);
        $feedback->setIpAddress($request->getClientIp());
        $feedback->setCreatedAt(new \DateTimeImmutable());
        
        // Add user info if authenticated
        if ($this->getUser()) {
            $feedback->setUser($this->getUser());
        }
        
        $entityManager->persist($feedback);
        $entityManager->flush();
        
        return $this->json(['success' => true, 'message' => 'Feedback recorded successfully']);
    }
}