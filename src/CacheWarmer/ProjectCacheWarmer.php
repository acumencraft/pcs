<?php

namespace App\CacheWarmer;

use App\Repository\ProjectRepository;
use App\Service\CacheService;
use Symfony\Component\HttpKernel\CacheWarmer\CacheWarmerInterface;

/**
 * Cache warmer for pre-populating common project data
 */
class ProjectCacheWarmer implements CacheWarmerInterface
{
    private ProjectRepository $projectRepository;
    private CacheService $cacheService;

    public function __construct(ProjectRepository $projectRepository, CacheService $cacheService)
    {
        $this->projectRepository = $projectRepository;
        $this->cacheService = $cacheService;
    }

    public function isOptional(): bool
    {
        return true;
    }

    public function warmUp(string $cacheDir, ?string $buildDir = null): array
    {
        // Pre-populate statuses
        $this->cacheService->getSiteDataCache('project_statuses', function() {
            return $this->projectRepository->findUniqueStatuses();
        });

        // Pre-populate project counts
        $this->cacheService->getQueryCache('total_published', function() {
            return $this->projectRepository->countPublished();
        });

        // Pre-populate latest projects
        $this->cacheService->getQueryCache('projects_latest_5', function() {
            return $this->projectRepository->findLatest(5);
        });

        // Pre-populate first page of published projects
        $this->cacheService->getQueryCache('projects_page_1_limit_10_search_all_status_all', function() {
            return $this->projectRepository->findPublished(10);
        });

        return [];
    }
}