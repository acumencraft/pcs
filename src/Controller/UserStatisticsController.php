<?php

namespace App\Controller;

use App\Entity\Statistics;
use App\Form\StatisticsType;
use App\Repository\StatisticsRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/user/statistics', name: 'app_user_statistics_')]
#[IsGranted('ROLE_USER')]
class UserStatisticsController extends AbstractController
{
    #[Route('', name: 'index')]
    public function index(StatisticsRepository $repository): Response
    {
        $user = $this->getUser();
        
        $statistics = $repository->findByUser($user);
        
        return $this->render('user_statistics/index.html.twig', [
            'statistics' => $statistics
        ]);
    }
    
    #[Route('/new', name: 'new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $statistics = new Statistics();
        $statistics->setAuthor($this->getUser());
        
        $form = $this->createForm(StatisticsType::class, $statistics);
        $form->handleRequest($request);
        
        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($statistics);
            $entityManager->flush();
            
            $this->addFlash('success', 'Statistics created successfully.');
            return $this->redirectToRoute('app_user_statistics_index');
        }
        
        return $this->render('user_statistics/form.html.twig', [
            'form' => $form->createView(),
            'statistics' => $statistics,
            'isNew' => true
        ]);
    }
    
    #[Route('/{id}/edit', name: 'edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Statistics $statistics, EntityManagerInterface $entityManager): Response
    {
        // Check if the user is the author
        if ($statistics->getAuthor() !== $this->getUser() && !$this->isGranted('ROLE_ADMIN')) {
            throw $this->createAccessDeniedException('You cannot edit statistics that you did not create.');
        }
        
        $form = $this->createForm(StatisticsType::class, $statistics);
        $form->handleRequest($request);
        
        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();
            
            $this->addFlash('success', 'Statistics updated successfully.');
            return $this->redirectToRoute('app_user_statistics_index');
        }
        
        return $this->render('user_statistics/form.html.twig', [
            'form' => $form->createView(),
            'statistics' => $statistics,
            'isNew' => false
        ]);
    }
    
    #[Route('/{id}/delete', name: 'delete', methods: ['POST'])]
    public function delete(Request $request, Statistics $statistics, EntityManagerInterface $entityManager): Response
    {
        // Check if the user is the author
        if ($statistics->getAuthor() !== $this->getUser() && !$this->isGranted('ROLE_ADMIN')) {
            throw $this->createAccessDeniedException('You cannot delete statistics that you did not create.');
        }
        
        if ($this->isCsrfTokenValid('delete'.$statistics->getId(), $request->request->get('_token'))) {
            $entityManager->remove($statistics);
            $entityManager->flush();
            
            $this->addFlash('success', 'Statistics deleted successfully.');
        }
        
        return $this->redirectToRoute('app_user_statistics_index');
    }
    
    #[Route('/{id}/submit', name: 'submit', methods: ['POST'])]
    public function submit(Request $request, Statistics $statistics, EntityManagerInterface $entityManager): Response
    {
        // Check if the user is the author
        if ($statistics->getAuthor() !== $this->getUser() && !$this->isGranted('ROLE_ADMIN')) {
            throw $this->createAccessDeniedException('You cannot submit statistics that you did not create.');
        }
        
        if ($this->isCsrfTokenValid('submit'.$statistics->getId(), $request->request->get('_token'))) {
            $statistics->setSubmittedForReview(true);
            $entityManager->flush();
            
            $this->addFlash('success', 'Statistics submitted for review.');
        }
        
        return $this->redirectToRoute('app_user_statistics_index');
    }
}