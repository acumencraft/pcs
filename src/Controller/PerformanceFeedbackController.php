<?php

namespace App\Controller;

use App\Entity\PerformanceFeedback;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class PerformanceFeedbackController extends AbstractController
{
    #[Route('/api/performance-feedback', name: 'api_performance_feedback', methods: ['POST'])]
    public function submitFeedback(Request $request, EntityManagerInterface $entityManager): JsonResponse
    {
        $data = json_decode($request->getContent(), true);
        
        if (!isset($data['rating']) || !is_numeric($data['rating']) || !isset($data['page'])) {
            return $this->json(['error' => 'Invalid data'], Response::HTTP_BAD_REQUEST);
        }
        
        $feedback = new PerformanceFeedback();
        $feedback->setRating((int)$data['rating']);
        $feedback->setPage($data['page']);
        
        if (isset($data['loadTime']) && is_numeric($data['loadTime'])) {
            $feedback->setLoadTime((float)$data['loadTime']);
        }
        
        if (isset($data['comment']) && !empty($data['comment'])) {
            $feedback->setComment($data['comment']);
        }
        
        // Add user if authenticated
        if ($this->getUser()) {
            $feedback->setUser($this->getUser());
        }
        
        // Add user agent and IP
        $feedback->setUserAgent($request->headers->get('User-Agent'));
        $feedback->setIpAddress($request->getClientIp());
        
        $entityManager->persist($feedback);
        $entityManager->flush();
        
        return $this->json(['status' => 'success']);
    }
}