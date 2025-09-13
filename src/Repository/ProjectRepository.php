<?php

namespace App\Repository;

use App\Entity\Project;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Project>
 *
 * @method Project|null find($id, $lockMode = null, $lockVersion = null)
 * @method Project|null findOneBy(array $criteria, array $orderBy = null)
 * @method Project[]    findAll()
 * @method Project[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class ProjectRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Project::class);
    }

    /**
     * @return Project[] Returns an array of published Projects
     */
    public function findPublished(int $limit = null, int $offset = null): array
    {
        $query = $this->createQueryBuilder('p')
            ->where('p.status = :status')
            ->setParameter('status', \App\Enum\ContentStatus::PUBLISHED->value)
            ->orderBy('p.createdAt', 'DESC');
            
        if ($limit) {
            $query->setMaxResults($limit);
        }
        
        if ($offset) {
            $query->setFirstResult($offset);
        }
        
        // Use second-level cache for frequently accessed data
        $query = $query->getQuery();
        $query->enableResultCache(3600, 'published_projects_' . ($limit ?: 'all'));
        
        return $query->getResult();
    }

    /**
     * Find projects by filters (search, status, date range)
     * 
     * @param string|null $search Search query
     * @param array $criteria Criteria for filtering
     * @param array $orderBy Order by fields
     * @param array $dateFilters Date range filters ['from' => \DateTime, 'to' => \DateTime]
     * @param int|null $limit Maximum number of results to return
     * @param int|null $offset Offset for pagination
     * @return Project[] Returns filtered projects
     */
    public function findByFilters(
        ?string $search, 
        array $criteria, 
        array $orderBy = ['createdAt' => 'DESC'], 
        array $dateFilters = [],
        ?int $limit = null,
        ?int $offset = null
    ): array {
        $qb = $this->createQueryBuilder('p');
        
        // Add criteria
        foreach ($criteria as $field => $value) {
            $qb->andWhere("p.$field = :$field")
                ->setParameter($field, $value);
        }
        
        // Optimize search to use indexed fields and minimize OR conditions
        if ($search) {
            $searchParam = '%' . $search . '%';
            
            // First try to match by title only, as it's more likely to be indexed
            // and contains the most important information
            if (strlen($search) < 5) { // For short search terms, just use title
                $qb->andWhere($qb->expr()->orX(
                    $qb->expr()->like('p.title', ':search'),
                    $qb->expr()->like('p.title_ka', ':search')
                ))
                ->setParameter('search', $searchParam);
            } else { // For longer search terms, include content
                $qb->andWhere($qb->expr()->orX(
                    $qb->expr()->like('p.title', ':search'),
                    $qb->expr()->like('p.title_ka', ':search'),
                    $qb->expr()->like('p.content', ':search'),
                    $qb->expr()->like('p.content_ka', ':search'),
                    $qb->expr()->like('p.summary', ':search'),
                    $qb->expr()->like('p.summary_ka', ':search')
                ))
                ->setParameter('search', $searchParam);
            }
        }
        
        // Add date filters
        if (!empty($dateFilters['from'])) {
            $qb->andWhere('p.createdAt >= :dateFrom')
                ->setParameter('dateFrom', $dateFilters['from']);
        }
        
        if (!empty($dateFilters['to'])) {
            $qb->andWhere('p.createdAt <= :dateTo')
                ->setParameter('dateTo', $dateFilters['to']);
        }
        
        // Add order by
        foreach ($orderBy as $field => $direction) {
            $qb->addOrderBy("p.$field", $direction);
        }
        
        // Add pagination
        if ($limit) {
            $qb->setMaxResults($limit);
        }
        
        if ($offset) {
            $qb->setFirstResult($offset);
        }
        
        // Enable query caching for better performance
        $query = $qb->getQuery();
        
        // Generate a cache key based on the query parameters
        $cacheKey = 'projects_' . md5(serialize([
            'search' => $search,
            'criteria' => $criteria,
            'orderBy' => $orderBy,
            'dateFilters' => array_map(fn($date) => $date instanceof \DateTimeInterface ? $date->format('Y-m-d') : null, $dateFilters),
            'limit' => $limit,
            'offset' => $offset
        ]));
        
        // Cache for 15 minutes (900 seconds)
        $query->enableResultCache(900, $cacheKey);
        
        return $query->getResult();
    }
    
    /**
     * Find projects by status
     * 
     * @param string $status Project status
     * @param int|null $limit Maximum number of results
     * @param int|null $offset Offset for pagination
     * @return Project[] Returns projects with the given status
     */
    public function findByStatus(string $status, ?int $limit = null, ?int $offset = null): array
    {
        return $this->findByFilters(null, ['status' => $status], ['createdAt' => 'DESC'], [], $limit, $offset);
    }
    
    /**
     * Find unique statuses
     * 
     * @return array Returns an array of unique status values
     */
    public function findUniqueStatuses(): array
    {
        $result = $this->createQueryBuilder('p')
            ->select('p.status')
            ->distinct()
            ->orderBy('p.status', 'ASC')
            ->getQuery()
            ->enableResultCache(3600, 'project_unique_statuses')
            ->getResult();
            
        // Convert enum objects to their string values
        $statuses = [];
        foreach ($result as $item) {
            $statuses[] = $item['status']->value;
        }
        
        return $statuses;
    }
    
    /**
     * Count projects by status
     * 
     * @param string $status Project status
     * @return int Number of projects with the given status
     */
    public function countByStatus(string $status): int
    {
        return $this->createQueryBuilder('p')
            ->select('COUNT(p.id)')
            ->where('p.status = :status')
            ->setParameter('status', $status)
            ->getQuery()
            ->enableResultCache(900, 'project_count_status_' . $status)
            ->getSingleScalarResult();
    }
    
    /**
     * Count all published projects
     * 
     * @return int Number of published projects
     */
    public function countPublished(): int
    {
        return $this->createQueryBuilder('p')
            ->select('COUNT(p.id)')
            ->where('p.status = :status')
            ->setParameter('status', 'PUBLISHED')
            ->getQuery()
            ->enableResultCache(900, 'project_count_published')
            ->getSingleScalarResult();
    }
    
    /**
     * Find latest projects
     * 
     * @param int $limit Maximum number of projects to return
     * @return Project[] Returns the latest projects
     */
    public function findLatest(int $limit = 5): array
    {
        return $this->createQueryBuilder('p')
            ->where('p.status = :status')
            ->setParameter('status', 'PUBLISHED')
            ->orderBy('p.createdAt', 'DESC')
            ->setMaxResults($limit)
            ->getQuery()
            ->enableResultCache(600, 'project_latest_' . $limit)
            ->getResult();
    }
}
