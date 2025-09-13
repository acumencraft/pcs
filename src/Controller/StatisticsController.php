<?php

namespace App\Controller;

use App\Entity\Statistics;
use App\Repository\StatisticsRepository;
use App\Service\CacheService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/statistics', name: 'app_statistics_', priority: 2000)]
class StatisticsController extends AbstractController
{
    private CacheService $cacheService;
    
    public function __construct(CacheService $cacheService)
    {
        $this->cacheService = $cacheService;
    }
    
    #[Route('', name: 'index')]
    public function index(Request $request, StatisticsRepository $statisticsRepository): Response
    {
        // Get filter parameters
        $search = $request->query->get('q', $request->query->get('search')); // მხარს უჭერს ორივე პარამეტრს
        $category = $request->query->get('category');
        
        // Generate cache key based on request parameters
        $cacheKey = sprintf(
            'statistics_search_%s_category_%s',
            $search ?? 'all',
            $category ?? 'all'
        );
        
        // Get statistics from cache or repository
        $statistics = $this->cacheService->getQueryCache($cacheKey, function() use ($statisticsRepository, $search, $category) {
            // Apply filters
            if ($search || $category) {
                $criteria = [];
                if ($category) {
                    $criteria['category'] = $category;
                }
                return $statisticsRepository->findByFilters($search, $criteria);
            } else {
                return $statisticsRepository->findPublished();
            }
        }, 600); // Cache for 10 minutes
        
        // Get categories for filter from cache
        $categories = $this->cacheService->getSiteDataCache('statistics_categories', function() use ($statisticsRepository) {
            return $statisticsRepository->findUniqueCategories();
        }, 3600); // Cache for 1 hour
        
        return $this->render('statistics/index.html.twig', [
            'statistics' => $statistics,
            'categories' => $categories,
            'currentSearch' => $search,
            'currentCategory' => $category,
        ]);
    }
    
    #[Route('/category/{category}', name: 'category')]
    public function category(string $category, StatisticsRepository $statisticsRepository): Response
    {
        // Get statistics for category from cache
        $statistics = $this->cacheService->getQueryCache('statistics_category_' . $category, function() use ($statisticsRepository, $category) {
            return $statisticsRepository->findByCategory($category);
        }, 600); // Cache for 10 minutes
        
        return $this->render('statistics/index.html.twig', [
            'statistics' => $statistics,
            'categories' => [$category],
            'currentCategory' => $category,
        ]);
    }
    
    #[Route('/{id}', name: 'show', methods: ['GET'], requirements: ['id' => '\d+'])]
    public function show(Statistics $statistics): Response
    {
        if (!$statistics->isPublished() && !$this->isGranted('ROLE_ADMIN')) {
            throw $this->createNotFoundException('The requested statistics does not exist or is not published.');
        }
        
        return $this->render('statistics/show.html.twig', [
            'statistics' => $statistics,
        ]);
    }
}
