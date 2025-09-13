<?php

namespace App\Repository;

use App\Entity\Statistics;
use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Statistics>
 *
 * @method Statistics|null find($id, $lockMode = null, $lockVersion = null)
 * @method Statistics|null findOneBy(array $criteria, array $orderBy = null)
 * @method Statistics[]    findAll()
 * @method Statistics[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class StatisticsRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Statistics::class);
    }

    /**
     * @return Statistics[] Returns an array of published Statistics
     */
    public function findPublished(): array
    {
        $query = $this->createQueryBuilder('s')
            ->where('s.isPublished = :isPublished')
            ->setParameter('isPublished', true)
            ->orderBy('s.createdAt', 'DESC')
            ->getQuery();
            
        // Enable query cache for better performance
        $query->enableResultCache(1800, 'statistics_published');
            
        return $query->getResult();
    }

    /**
     * Find statistics by filters (search, category, date range)
     * 
     * @param string|null $search Search query
     * @param array $criteria Criteria for filtering
     * @param array $orderBy Order by fields
     * @param array $dateFilters Date range filters ['from' => \DateTime, 'to' => \DateTime]
     * @return Statistics[] Returns filtered statistics
     */
    public function findByFilters(?string $search, array $criteria, array $orderBy = ['createdAt' => 'DESC'], array $dateFilters = []): array
    {
        $qb = $this->createQueryBuilder('s');
        
        // Add criteria
        foreach ($criteria as $field => $value) {
            $qb->andWhere("s.$field = :$field")
                ->setParameter($field, $value);
        }
        
        // Add search
        if ($search) {
            $qb->andWhere($qb->expr()->orX(
                $qb->expr()->like('s.title', ':search'),
                $qb->expr()->like('s.title_ka', ':search'),
                $qb->expr()->like('s.category', ':search'),
                $qb->expr()->like('s.category_ka', ':search'),
                $qb->expr()->like('s.description', ':search'),
                $qb->expr()->like('s.description_ka', ':search'),
                $qb->expr()->like('s.source', ':search'),
                $qb->expr()->like('s.source_ka', ':search')
            ))
            ->setParameter('search', '%' . $search . '%');
        }
        
        // Add date filters
        if (!empty($dateFilters['from'])) {
            $qb->andWhere('s.createdAt >= :dateFrom')
                ->setParameter('dateFrom', $dateFilters['from']);
        }
        
        if (!empty($dateFilters['to'])) {
            $qb->andWhere('s.createdAt <= :dateTo')
                ->setParameter('dateTo', $dateFilters['to']);
        }
        
        // Add order by
        foreach ($orderBy as $field => $direction) {
            $qb->addOrderBy("s.$field", $direction);
        }
        
        $query = $qb->getQuery();
        
        // Generate a cache key based on the filters
        $cacheKey = 'statistics_filters_' . 
            (is_string($search) ? md5($search) : 'null') . '_' . 
            md5(serialize($criteria)) . '_' . 
            md5(serialize($orderBy)) . '_' . 
            md5(serialize($dateFilters));
            
        // Enable query cache for better performance, but with a shorter lifetime for search results
        $query->enableResultCache(900, $cacheKey);
        
        return $query->getResult();
    }
    
    /**
     * Find statistics by category
     */
    public function findByCategory(string $category): array
    {
        return $this->findByFilters(null, ['category' => $category]);
    }
    
    /**
     * Find unique categories
     */
    public function findUniqueCategories(): array
    {
        $query = $this->createQueryBuilder('s')
            ->select('DISTINCT s.category')
            ->where('s.isPublished = :isPublished')
            ->setParameter('isPublished', true)
            ->orderBy('s.category', 'ASC')
            ->getQuery();
            
        // Cache this result for a long time as categories rarely change
        $query->enableResultCache(3600, 'statistics_unique_categories');
            
        $result = $query->getResult();
            
        return array_map(function($item) {
            return $item['category'];
        }, $result);
    }
    
    /**
     * Find statistics by user
     * 
     * @param User $user The user
     * @return Statistics[] Returns an array of user's statistics
     */
    public function findByUser($user): array
    {
        $query = $this->createQueryBuilder('s')
            ->andWhere('s.author = :user')
            ->setParameter('user', $user)
            ->orderBy('s.createdAt', 'DESC')
            ->getQuery();
            
        // Use a shorter cache lifetime for user-specific data and include user ID in cache key
        $userId = $user->getId();
        $query->enableResultCache(600, 'statistics_user_' . $userId);
            
        return $query->getResult();
    }
}
