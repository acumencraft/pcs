<?php

namespace App\Repository;

use App\Entity\ResearchPaper;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<ResearchPaper>
 *
 * @method ResearchPaper|null find($id, $lockMode = null, $lockVersion = null)
 * @method ResearchPaper|null findOneBy(array $criteria, array $orderBy = null)
 * @method ResearchPaper[]    findAll()
 * @method ResearchPaper[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class ResearchPaperRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, ResearchPaper::class);
    }

    /**
     * @return ResearchPaper[] Returns an array of published ResearchPaper entities
     */
    public function findPublished(): array
    {
        return $this->createQueryBuilder('r')
            ->andWhere('r.isPublished = :val')
            ->setParameter('val', true)
            ->orderBy('r.publicationDate', 'DESC')
            ->getQuery()
            ->getResult()
        ;
    }

    /**
     * @return ResearchPaper[] Returns an array of recent published ResearchPaper entities
     */
    public function findRecentPublished(int $limit = 5): array
    {
        return $this->createQueryBuilder('r')
            ->andWhere('r.isPublished = :val')
            ->setParameter('val', true)
            ->orderBy('r.publicationDate', 'DESC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult()
        ;
    }
    
    /**
     * Find ResearchPapers by filters (search, criteria, orderBy, dateFilters)
     * Compatible with the UserContentController
     * 
     * @param string $search Search query
     * @param array $criteria Criteria for filtering
     * @param array $orderBy Order by fields
     * @param array $dateFilters Date range filters ['from' => \DateTime, 'to' => \DateTime]
     * @return ResearchPaper[] Returns filtered research papers
     */
    public function findByFilters(string $search, array $criteria, array $orderBy = ['createdAt' => 'DESC'], array $dateFilters = []): array
    {
        $qb = $this->createQueryBuilder('r');
        
        // Add criteria
        foreach ($criteria as $field => $value) {
            $qb->andWhere("r.$field = :$field")
                ->setParameter($field, $value);
        }
        
        // Add search
        if ($search) {
            $qb->andWhere($qb->expr()->orX(
                $qb->expr()->like('r.title', ':search'),
                $qb->expr()->like('r.title_ka', ':search'),
                $qb->expr()->like('r.abstract', ':search'),
                $qb->expr()->like('r.abstract_ka', ':search'),
                $qb->expr()->like('r.authors', ':search'),
                $qb->expr()->like('r.authors_ka', ':search'),
                $qb->expr()->like('r.keywords', ':search'),
                $qb->expr()->like('r.keywords_ka', ':search')
            ))
            ->setParameter('search', '%' . $search . '%');
        }
        
        // Add date filters
        if (!empty($dateFilters['from'])) {
            $qb->andWhere('r.createdAt >= :dateFrom')
                ->setParameter('dateFrom', $dateFilters['from']);
        }
        
        if (!empty($dateFilters['to'])) {
            $qb->andWhere('r.createdAt <= :dateTo')
                ->setParameter('dateTo', $dateFilters['to']);
        }
        
        // Add order by
        foreach ($orderBy as $field => $direction) {
            $qb->addOrderBy("r.$field", $direction);
        }
        
        return $qb->getQuery()->getResult();
    }
}
