<?php

namespace App\Controller;

use App\Entity\Project;
use App\Repository\ProjectRepository;
use App\Service\CacheService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/project', name: 'app_project_', priority: 2000)]
class ProjectController extends AbstractController
{
    private CacheService $cacheService;
    
    public function __construct(CacheService $cacheService)
    {
        $this->cacheService = $cacheService;
    }
    
    #[Route('', name: 'index')]
    public function index(Request $request, ProjectRepository $projectRepository): Response
    {
        // Get pagination parameters
        $page = max(1, $request->query->getInt('page', 1));
        $limit = $request->query->getInt('limit', 10);
        $offset = ($page - 1) * $limit;
        
        // Get filter parameters
        $search = $request->query->get('search');
        $status = $request->query->get('status');
        
        // Generate cache key based on request parameters
        $cacheKey = sprintf(
            'projects_page_%d_limit_%d_search_%s_status_%s',
            $page, 
            $limit,
            $search ?? 'all',
            $status ?? 'all'
        );
        
        // Get projects from cache or repository
        $projects = $this->cacheService->getQueryCache($cacheKey, function() use ($projectRepository, $search, $status, $limit, $offset) {
            // Apply filters
            if ($search || $status) {
                return $projectRepository->findByFilters(
                    $search, 
                    $status ? ['status' => $status] : [], 
                    ['createdAt' => 'DESC'],
                    [],
                    $limit,
                    $offset
                );
            } else {
                return $projectRepository->findPublished($limit, $offset);
            }
        }, 600); // Cache for 10 minutes
        
        // Get total count for pagination
        $totalCount = $this->cacheService->getQueryCache(
            'total_' . ($status ?? 'published'),
            function() use ($projectRepository, $status) {
                if ($status) {
                    return $projectRepository->countByStatus($status);
                } else {
                    return $projectRepository->countPublished();
                }
            },
            900 // Cache for 15 minutes
        );
        
        // Calculate pagination
        $totalPages = ceil($totalCount / $limit);
        
        // Get statuses for filter from cache
        $statuses = $this->cacheService->getSiteDataCache('project_statuses', function() use ($projectRepository) {
            return $projectRepository->findUniqueStatuses();
        }, 3600); // Cache for 1 hour
        
        return $this->render('project/index.html.twig', [
            'projects' => $projects,
            'statuses' => $statuses,
            'currentSearch' => $search,
            'currentStatus' => $status,
            'pagination' => [
                'page' => $page,
                'limit' => $limit,
                'totalItems' => $totalCount,
                'totalPages' => $totalPages
            ]
        ]);
    }
    
    #[Route('/status/{status}', name: 'status')]
    public function status(string $status, Request $request, ProjectRepository $projectRepository): Response
    {
        // Get pagination parameters
        $page = max(1, $request->query->getInt('page', 1));
        $limit = $request->query->getInt('limit', 10);
        $offset = ($page - 1) * $limit;
        
        // Get projects for this status with pagination
        $projects = $this->cacheService->getQueryCache(
            sprintf('projects_status_%s_page_%d_limit_%d', $status, $page, $limit),
            function() use ($projectRepository, $status, $limit, $offset) {
                return $projectRepository->findByStatus($status, $limit, $offset);
            },
            600 // Cache for 10 minutes
        );
        
        // Get total count for pagination
        $totalCount = $this->cacheService->getQueryCache(
            'total_status_' . $status,
            function() use ($projectRepository, $status) {
                return $projectRepository->countByStatus($status);
            },
            900 // Cache for 15 minutes
        );
        
        // Calculate pagination
        $totalPages = ceil($totalCount / $limit);
        
        return $this->render('project/index.html.twig', [
            'projects' => $projects,
            'statuses' => [$status],
            'currentStatus' => $status,
            'currentSearch' => null,
            'pagination' => [
                'page' => $page,
                'limit' => $limit,
                'totalItems' => $totalCount,
                'totalPages' => $totalPages
            ]
        ]);
    }
    
    #[Route('/{id}', name: 'show', methods: ['GET'], requirements: ['id' => '\d+'])]
    public function show(Request $request, Project $project): Response
    {
        if (!$project->isPublished() && !$this->isGranted('ROLE_ADMIN') && !$this->isGranted('ROLE_EDITOR')) {
            // Return a custom not found page instead of throwing an exception
            return $this->render('project/not_found.html.twig', [
                'message' => 'The requested project does not exist or is not published.'
            ], new Response('', Response::HTTP_NOT_FOUND));
        }
        
        return $this->render('project/show.html.twig', [
            'project' => $project,
        ]);
    }
}
