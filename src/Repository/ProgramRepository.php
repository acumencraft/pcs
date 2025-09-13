<?php

namespace App\Repository;

use App\Entity\Program;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Program>
 *
 * @method Program|null find($id, $lockMode = null, $lockVersion = null)
 * @method Program|null findOneBy(array $criteria, array $orderBy = null)
 * @method Program[]    findAll()
 * @method Program[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class ProgramRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Program::class);
    }

    /**
     * @return Program[] Returns an array of published Programs
     */
    public function findPublished(): array
    {
        $query = $this->createQueryBuilder('p')
            ->where('p.status = :status')
            ->setParameter('status', \App\Enum\ContentStatus::PUBLISHED->value)
            ->orderBy('p.createdAt', 'DESC')
            ->getQuery();
            
        // Enable query cache for better performance
        $query->enableResultCache(1800, 'programs_published');
            
        return $query->getResult();
    }

    /**
     * Find programs by filters (search, type, date range)
     * 
     * @param string|null $search Search query
     * @param array $criteria Criteria for filtering
     * @param array $orderBy Order by fields
     * @param array $dateFilters Date range filters ['from' => \DateTime, 'to' => \DateTime]
     * @return Program[] Returns filtered programs
     */
    public function findByFilters(?string $search, array $criteria, array $orderBy = ['createdAt' => 'DESC'], array $dateFilters = []): array
    {
        $qb = $this->createQueryBuilder('p');
        
        // Add criteria
        foreach ($criteria as $field => $value) {
            $qb->andWhere("p.$field = :$field")
                ->setParameter($field, $value);
        }
        
        // Add search
        if ($search) {
            $qb->andWhere($qb->expr()->orX(
                $qb->expr()->like('p.title', ':search'),
                $qb->expr()->like('p.title_ka', ':search'),
                $qb->expr()->like('p.content', ':search'),
                $qb->expr()->like('p.content_ka', ':search'),
                $qb->expr()->like('p.category', ':search')
            ))
            ->setParameter('search', '%' . $search . '%');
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
        
        $query = $qb->getQuery();
        
        // Generate a cache key based on the filters
        $cacheKey = 'programs_filters_' . 
            (is_string($search) ? md5($search) : 'null') . '_' . 
            md5(serialize($criteria)) . '_' . 
            md5(serialize($orderBy)) . '_' . 
            md5(serialize($dateFilters));
            
        // Enable query cache for better performance, but with a shorter lifetime for search results
        $query->enableResultCache(900, $cacheKey);
        
        return $query->getResult();
    }
    
    /**
     * Find programs by type
     */
    public function findByType(string $type): array
    {
        return $this->findByFilters(null, ['category' => $type]);
    }
    
    /**
     * Find unique types
     */
    public function findUniqueTypes(): array
    {
        $query = $this->createQueryBuilder('p')
            ->select('p.category')
            ->where('p.status = :status')
            ->setParameter('status', 'PUBLISHED')
            ->distinct()
            ->orderBy('p.category', 'ASC')
            ->getQuery();
            
        // Cache this result for a long time as categories rarely change
        $query->enableResultCache(3600, 'programs_unique_types');
            
        $result = $query->getResult();
            
        return array_column($result, 'category');
    }
}
