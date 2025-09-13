<?php

namespace App\Controller;

use App\Entity\Program;
use App\Repository\ProgramRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/program', name: 'app_program_', priority: 2000)]
class ProgramController extends AbstractController
{
    #[Route('', name: 'index')]
    public function index(Request $request, ProgramRepository $programRepository): Response
    {
        // Get filter parameters
        $search = $request->query->get('search');
        $type = $request->query->get('type');
        
        // Apply filters
        if ($search || $type) {
            $programs = $programRepository->findByFilters($search, $type);
        } else {
            $programs = $programRepository->findPublished();
        }
        
        // Get program types for filter
        $types = $programRepository->findUniqueTypes();
        
        return $this->render('program/index.html.twig', [
            'programs' => $programs,
            'types' => $types,
            'currentSearch' => $search,
            'currentType' => $type,
        ]);
    }
    
    #[Route('/type/{type}', name: 'type')]
    public function type(string $type, ProgramRepository $programRepository): Response
    {
        $programs = $programRepository->findByType($type);
        
        return $this->render('program/index.html.twig', [
            'programs' => $programs,
            'types' => [$type],
            'currentType' => $type,
            'currentSearch' => null,
        ]);
    }
    
    #[Route('/{id}', name: 'show', methods: ['GET'], requirements: ['id' => '\d+'])]
    public function show(Program $program): Response
    {
        if (!$program->isPublished() && !$this->isGranted('ROLE_ADMIN') && !$this->isGranted('ROLE_EDITOR')) {
            throw $this->createNotFoundException('The requested program does not exist or is not published.');
        }
        
        return $this->render('program/show.html.twig', [
            'program' => $program,
        ]);
    }
}
