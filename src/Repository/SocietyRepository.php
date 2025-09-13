<?php

namespace App\Repository;

use App\Entity\Society;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Society>
 *
 * @method Society|null find($id, $lockMode = null, $lockVersion = null)
 * @method Society|null findOneBy(array $criteria, array $orderBy = null)
 * @method Society[]    findAll()
 * @method Society[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class SocietyRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Society::class);
    }

    /**
     * @return Society[] Returns an array of published Society entities
     */
    public function findPublished(): array
    {
        $query = $this->createQueryBuilder('s')
            ->andWhere('s.isPublished = :val')
            ->setParameter('val', true)
            ->orderBy('s.createdAt', 'DESC')
            ->getQuery();
            
        // Enable query cache for better performance
        $query->enableResultCache(1800, 'societies_published');
            
        return $query->getResult();
    }

    /**
     * @return Society[] Returns an array of the most recent published Society entities
     */
    public function findRecentPublished(int $limit = 5): array
    {
        $query = $this->createQueryBuilder('s')
            ->andWhere('s.isPublished = :val')
            ->setParameter('val', true)
            ->orderBy('s.createdAt', 'DESC')
            ->setMaxResults($limit)
            ->getQuery();
            
        // Enable query cache for better performance
        $query->enableResultCache(1800, 'societies_recent_' . $limit);
            
        return $query->getResult();
    }

    /**
     * @return Society[] Returns an array of published Society entities by organization
     */
    public function findByOrganization(string $organization): array
    {
        $query = $this->createQueryBuilder('s')
            ->andWhere('s.isPublished = :published')
            ->andWhere('s.organization = :organization')
            ->setParameter('published', true)
            ->setParameter('organization', $organization)
            ->orderBy('s.createdAt', 'DESC')
            ->getQuery();
            
        // Enable query cache for better performance
        $query->enableResultCache(1800, 'societies_org_' . md5($organization));
            
        return $query->getResult();
    }
    
    /**
     * Returns a list of unique organization names for filtering
     * 
     * @return array Array of unique organization names
     */
    public function findUniqueOrganizations(): array
    {
        $qb = $this->createQueryBuilder('s')
            ->select('DISTINCT s.organization, s.organization_ka')
            ->andWhere('s.isPublished = :published')
            ->andWhere('s.organization IS NOT NULL')
            ->setParameter('published', true)
            ->orderBy('s.organization', 'ASC');
        
        $query = $qb->getQuery();
        
        // Cache this result for a long time as organizations rarely change
        $query->enableResultCache(3600, 'societies_unique_orgs');
        
        $result = $query->getResult();
        
        // Convert the result to a simpler array format
        $organizations = [];
        foreach ($result as $item) {
            $organizations[] = [
                'name' => $item['organization'],
                'name_ka' => $item['organization_ka'],
            ];
        }
        
        return $organizations;
    }
    
    /**
     * Find societies by applied filters
     * 
     * @param string|null $organization Filter by organization
     * @param string|null $search Search in title and content
     * @return Society[] Returns filtered Society entities
     */
    public function findByFilters(?string $organization = null, ?string $search = null): array
    {
        $qb = $this->createQueryBuilder('s')
            ->andWhere('s.isPublished = :published')
            ->setParameter('published', true);
        
        // Apply organization filter
        if ($organization) {
            $qb->andWhere('s.organization = :organization')
               ->setParameter('organization', $organization);
        }
        
        // Apply search filter
        if ($search) {
            $qb->andWhere('(s.title LIKE :search OR s.title_ka LIKE :search OR s.content LIKE :search OR s.content_ka LIKE :search)')
               ->setParameter('search', '%' . $search . '%');
        }
        
        $qb->orderBy('s.createdAt', 'DESC');
        
        $query = $qb->getQuery();
        
        // Generate a cache key based on the filters
        $cacheKey = 'societies_filters_' . 
            (is_string($organization) ? md5($organization) : 'null') . '_' . 
            (is_string($search) ? md5($search) : 'null');
            
        // Enable query cache for better performance, but with a shorter lifetime for search results
        $query->enableResultCache(900, $cacheKey);
        
        return $query->getResult();
    }
}
