<?php

namespace App\Controller;

use App\Repository\CrimeRepository;
use App\Repository\PersonRepository;
use App\Repository\SocietyRepository;
use App\Service\CacheService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class HomeController extends AbstractController
{
    private CacheService $cacheService;
    
    public function __construct(CacheService $cacheService)
    {
        $this->cacheService = $cacheService;
    }
    
    #[Route('/', name: 'app_home')]
    public function index(
        PersonRepository $personRepository,
        CrimeRepository $crimeRepository,
        SocietyRepository $societyRepository
    ): Response
    {
        // Get latest people from cache
        $people = $this->cacheService->getSiteDataCache('home_latest_people', function() use ($personRepository) {
            return $personRepository->findPublished(3);
        }, 1800); // Cache for 30 minutes
        
        // Get latest crimes from cache
        $crimes = $this->cacheService->getSiteDataCache('home_latest_crimes', function() use ($crimeRepository) {
            return $crimeRepository->findPublished(3);
        }, 1800); // Cache for 30 minutes
        
        // Get latest societies from cache
        $societies = $this->cacheService->getSiteDataCache('home_latest_societies', function() use ($societyRepository) {
            return $societyRepository->findPublished(3);
        }, 1800); // Cache for 30 minutes
        
        // Get stats from cache
        $stats = $this->cacheService->getSiteDataCache('home_stats', function() use ($personRepository, $crimeRepository, $societyRepository) {
            return [
                'research_count' => count($personRepository->findAll()) + count($crimeRepository->findAll()),
                'programs_count' => count($societyRepository->findAll()),
                'beneficiaries_count' => 500, // Demo value
                'partners_count' => 15, // Demo value
            ];
        }, 3600); // Cache for 1 hour
        
        return $this->render('home/index.html.twig', [
            'people' => $people,
            'crimes' => $crimes,
            'societies' => $societies,
            'stats' => $stats
        ]);
    }
}
