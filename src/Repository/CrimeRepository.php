<?php

namespace App\Repository;

use App\Entity\Crime;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Crime>
 *
 * @method Crime|null find($id, $lockMode = null, $lockVersion = null)
 * @method Crime|null findOneBy(array $criteria, array $orderBy = null)
 * @method Crime[]    findAll()
 * @method Crime[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class CrimeRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Crime::class);
    }

    /**
     * @return Crime[] Returns an array of published Crime entities
     */
    public function findPublished(): array
    {
        $query = $this->createQueryBuilder('c')
            ->andWhere('c.isPublished = :val')
            ->setParameter('val', true)
            ->orderBy('c.createdAt', 'DESC')
            ->getQuery();
            
        // Enable query cache for better performance
        $query->enableResultCache(1800, 'crimes_published');
            
        return $query->getResult();
    }

    /**
     * @return Crime[] Returns an array of the most recent published Crime entities
     */
    public function findRecentPublished(int $limit = 5): array
    {
        $query = $this->createQueryBuilder('c')
            ->andWhere('c.isPublished = :val')
            ->setParameter('val', true)
            ->orderBy('c.createdAt', 'DESC')
            ->setMaxResults($limit)
            ->getQuery();
            
        // Enable query cache for better performance
        $query->enableResultCache(1800, 'crimes_recent_' . $limit);
            
        return $query->getResult();
    }

    /**
     * @return Crime[] Returns an array of published Crime entities by category
     */
    public function findByCategory(string $category): array
    {
        $query = $this->createQueryBuilder('c')
            ->andWhere('c.isPublished = :published')
            ->andWhere('c.category = :category')
            ->setParameter('published', true)
            ->setParameter('category', $category)
            ->orderBy('c.createdAt', 'DESC')
            ->getQuery();
            
        // Enable query cache for better performance
        $query->enableResultCache(1800, 'crimes_cat_' . md5($category));
            
        return $query->getResult();
    }
}
