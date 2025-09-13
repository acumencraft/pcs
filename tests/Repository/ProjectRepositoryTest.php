<?php

namespace App\Tests\Repository;

use App\Entity\Project;
use App\Enum\ContentStatus;
use App\Repository\ProjectRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

class ProjectRepositoryTest extends KernelTestCase
{
    private EntityManagerInterface $entityManager;
    private ProjectRepository $projectRepository;

    protected function setUp(): void
    {
        $kernel = self::bootKernel();
        $this->entityManager = $kernel->getContainer()
            ->get('doctrine')
            ->getManager();
        $this->projectRepository = $this->entityManager->getRepository(Project::class);
    }

    public function testFindPublished(): void
    {
        // Act
        $projects = $this->projectRepository->findPublished();
        
        // Assert
        $this->assertIsArray($projects);
        
        // Check that all projects are published
        foreach ($projects as $project) {
            $this->assertTrue($project->isPublished());
        }
    }
    
    public function testFindPublishedWithLimit(): void
    {
        // Act
        $limit = 3;
        $projects = $this->projectRepository->findPublished($limit);
        
        // Assert
        $this->assertIsArray($projects);
        $this->assertLessThanOrEqual($limit, count($projects));
    }
    
    public function testFindByFilters(): void
    {
        // Arrange
        $search = null;
        $criteria = ['isPublished' => true];
        $orderBy = ['createdAt' => 'DESC'];
        
        // Act
        $projects = $this->projectRepository->findByFilters($search, $criteria, $orderBy);
        
        // Assert
        $this->assertIsArray($projects);
        
        // Check that all projects match the criteria
        foreach ($projects as $project) {
            $this->assertTrue($project->isPublished());
        }
    }
    
    public function testFindByFiltersWithSearch(): void
    {
        // We need at least one project to test search
        $allProjects = $this->projectRepository->findAll();
        if (count($allProjects) === 0) {
            $this->markTestSkipped('No projects in database to test search functionality.');
        }
        
        // Get a title fragment to search for
        $sampleProject = $allProjects[0];
        $titleFragment = substr($sampleProject->getTitle(), 0, 3);
        
        // Verify we have a valid search term
        if (strlen($titleFragment) < 3) {
            $this->markTestSkipped('Sample project title too short for search test.');
        }
        
        // Act
        $projects = $this->projectRepository->findByFilters($titleFragment, []);
        
        // Assert
        $this->assertIsArray($projects);
        
        // Skip further checks if no results (could be legitimate)
        if (count($projects) === 0) {
            return;
        }
        
        // Check that at least one project contains the search term
        $found = false;
        foreach ($projects as $project) {
            if (stripos($project->getTitle(), $titleFragment) !== false ||
                stripos($project->getTitle_ka(), $titleFragment) !== false) {
                $found = true;
                break;
            }
        }
        
        $this->assertTrue($found, 'Search results should contain at least one matching project');
    }
    
    public function testFindByStatus(): void
    {
        // Find a status that exists in the database
        $statuses = $this->projectRepository->findUniqueStatuses();
        
        if (empty($statuses)) {
            $this->markTestSkipped('No project statuses available to test.');
            return;
        }
        
        $status = $statuses[0];
        
        // Act
        $projects = $this->projectRepository->findByStatus($status);
        
        // Assert
        $this->assertIsArray($projects);
        
        // Check that all projects have the specified status
        foreach ($projects as $project) {
            $this->assertEquals($status, $project->getStatus()->value);
        }
    }
    
    public function testFindUniqueStatuses(): void
    {
        // Act
        $statuses = $this->projectRepository->findUniqueStatuses();
        
        // Assert
        $this->assertIsArray($statuses);
        
        // Check that there are no duplicate statuses
        $this->assertEquals(count($statuses), count(array_unique($statuses)));
    }
    
    public function testCountByStatus(): void
    {
        // Find a status that exists in the database
        $statuses = $this->projectRepository->findUniqueStatuses();
        
        if (empty($statuses)) {
            $this->markTestSkipped('No project statuses available to test.');
            return;
        }
        
        $status = $statuses[0];
        
        // Act
        $count = $this->projectRepository->countByStatus($status);
        
        // Assert
        $this->assertIsInt($count);
        $this->assertGreaterThanOrEqual(0, $count);
        
        // Verify that the count matches the number of projects with this status
        $projects = $this->projectRepository->findByStatus($status);
        $this->assertEquals(count($projects), $count);
    }
    
    public function testCountPublished(): void
    {
        // Act
        $count = $this->projectRepository->countPublished();
        
        // Assert
        $this->assertIsInt($count);
        $this->assertGreaterThanOrEqual(0, $count);
        
        // Verify that the count matches the number of published projects
        $projects = $this->projectRepository->findPublished();
        $this->assertEquals(count($projects), $count);
    }
    
    public function testFindLatest(): void
    {
        // Act
        $limit = 2;
        $projects = $this->projectRepository->findLatest($limit);
        
        // Assert
        $this->assertIsArray($projects);
        $this->assertLessThanOrEqual($limit, count($projects));
        
        // Check that all projects are published
        foreach ($projects as $project) {
            $this->assertTrue($project->isPublished());
        }
        
        // Check that projects are ordered by creation date (DESC)
        for ($i = 0; $i < count($projects) - 1; $i++) {
            $current = $projects[$i]->getCreatedAt();
            $next = $projects[$i + 1]->getCreatedAt();
            
            // Current should be newer than or equal to next
            $this->assertGreaterThanOrEqual($next, $current);
        }
    }
    
    protected function tearDown(): void
    {
        parent::tearDown();
        
        // Close the entity manager to avoid memory leaks
        $this->entityManager->close();
        $this->entityManager = null;
    }
}