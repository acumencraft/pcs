<?php

namespace App\Repository;

use App\Entity\Person;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Person>
 *
 * @method Person|null find($id, $lockMode = null, $lockVersion = null)
 * @method Person|null findOneBy(array $criteria, array $orderBy = null)
 * @method Person[]    findAll()
 * @method Person[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class PersonRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Person::class);
    }

    /**
     * @return Person[] Returns an array of published Person entities
     */
    public function findPublished(int $limit = null, int $offset = null): array
    {
        $query = $this->createQueryBuilder('p')
            ->andWhere('p.isPublished = :val')
            ->setParameter('val', true)
            ->orderBy('p.createdAt', 'DESC');
            
        if ($limit) {
            $query->setMaxResults($limit);
        }
        
        if ($offset) {
            $query->setFirstResult($offset);
        }
        
        // Enable query cache for better performance
        $query = $query->getQuery();
        $query->enableResultCache(1800, 'people_published_' . ($limit ?: 'all') . '_' . ($offset ?: '0'));
        
        return $query->getResult();
    }

    /**
     * @return Person[] Returns an array of the most recent published Person entities
     */
    public function findRecentPublished(int $limit = 5): array
    {
        $query = $this->createQueryBuilder('p')
            ->andWhere('p.isPublished = :val')
            ->setParameter('val', true)
            ->orderBy('p.createdAt', 'DESC')
            ->setMaxResults($limit)
            ->getQuery();
            
        // Enable query cache for better performance
        $query->enableResultCache(1800, 'people_recent_' . $limit);
            
        return $query->getResult();
    }
}
