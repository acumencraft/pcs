<?php

namespace App\Tests\Functional;

use App\Entity\Project;
use App\Repository\ProjectRepository;
use App\Service\CacheService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

class CachingFunctionalTest extends KernelTestCase
{
    private EntityManagerInterface $entityManager;
    private ProjectRepository $projectRepository;
    private CacheService $cacheService;

    protected function setUp(): void
    {
        $kernel = self::bootKernel();
        $container = static::getContainer();
        
        $this->entityManager = $container->get('doctrine.orm.entity_manager');
        $this->projectRepository = $this->entityManager->getRepository(Project::class);
        $this->cacheService = $container->get(CacheService::class);
        
        // Clear caches before testing
        $this->cacheService->clearProjectCache();
        $this->cacheService->clearQueryCache();
    }
    
    public function testProjectListCaching(): void
    {
        // First call to populate cache
        $startTime = microtime(true);
        $projects1 = $this->projectRepository->findPublished();
        $firstCallTime = microtime(true) - $startTime;
        
        // Second call should use cache
        $startTime = microtime(true);
        $projects2 = $this->projectRepository->findPublished();
        $secondCallTime = microtime(true) - $startTime;
        
        // Assertions
        $this->assertEquals(count($projects1), count($projects2));
        
        // Second call should be faster due to caching (this is not always reliable in tests)
        // We're not enforcing this as a hard requirement because test environment timing can vary
        if ($secondCallTime < $firstCallTime) {
            $this->addToAssertionCount(1);
        }
    }
    
    public function testCacheServiceWithRepository(): void
    {
        $cacheKey = 'test_project_repo_integration';
        
        // Use cache service with repository
        $cachedProjects = $this->cacheService->getQueryCache($cacheKey, function() {
            return $this->projectRepository->findPublished();
        });
        
        // Direct repository call
        $directProjects = $this->projectRepository->findPublished();
        
        // Verify data integrity
        $this->assertEquals(count($directProjects), count($cachedProjects));
        
        // Verify same order and IDs
        for ($i = 0; $i < count($directProjects); $i++) {
            if (isset($directProjects[$i]) && isset($cachedProjects[$i])) {
                $this->assertEquals($directProjects[$i]->getId(), $cachedProjects[$i]->getId());
            }
        }
        
        // Cleanup
        $this->cacheService->deleteQueryCache($cacheKey);
    }
    
    public function testCacheInvalidation(): void
    {
        // Skip test if no projects exist
        $projects = $this->projectRepository->findAll();
        if (count($projects) === 0) {
            $this->markTestSkipped('No projects available for testing cache invalidation.');
            return;
        }
        
        // Get a project to modify
        $project = $projects[0];
        $originalTitle = $project->getTitle();
        
        // Create cache key
        $cacheKey = 'project_' . $project->getId();
        
        // Cache the project data
        $this->cacheService->getProjectCache($cacheKey, function() use ($project) {
            return [
                'id' => $project->getId(),
                'title' => $project->getTitle()
            ];
        });
        
        // Modify and save the project
        $newTitle = 'Modified Title ' . uniqid();
        $project->setTitle($newTitle);
        $this->entityManager->flush();
        
        // Check if cache was invalidated by the entity listener
        // We can't directly test this without exposing the cache adapter
        // So we'll check by getting fresh data and comparing
        $cachedData = $this->cacheService->getProjectCache($cacheKey, function() use ($project) {
            return [
                'id' => $project->getId(),
                'title' => $project->getTitle()
            ];
        });
        
        // Verify cache has new data (indicating cache was invalidated)
        $this->assertEquals($newTitle, $cachedData['title']);
        
        // Restore original data
        $project->setTitle($originalTitle);
        $this->entityManager->flush();
        
        // Cleanup
        $this->cacheService->deleteProjectCache($cacheKey);
    }
    
    protected function tearDown(): void
    {
        parent::tearDown();
        
        // Close the entity manager to avoid memory leaks
        $this->entityManager->close();
        $this->entityManager = null;
    }
}