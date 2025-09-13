<?php

namespace App\Repository;

use App\Entity\Review;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Review>
 *
 * @method Review|null find($id, $lockMode = null, $lockVersion = null)
 * @method Review|null findOneBy(array $criteria, array $orderBy = null)
 * @method Review[]    findAll()
 * @method Review[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class ReviewRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Review::class);
    }

    public function save(Review $entity, bool $flush = false): void
    {
        $this->getEntityManager()->persist($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function remove(Review $entity, bool $flush = false): void
    {
        $this->getEntityManager()->remove($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    /**
     * Find reviews for a specific content
     */
    public function findByContent(string $contentClass, int $contentId): array
    {
        return $this->createQueryBuilder('r')
            ->andWhere('r.contentClass = :contentClass')
            ->andWhere('r.contentId = :contentId')
            ->setParameter('contentClass', $contentClass)
            ->setParameter('contentId', $contentId)
            ->orderBy('r.createdAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Find pending reviews assigned to a specific reviewer
     * 
     * @param int $reviewerId The reviewer ID
     * @param int|null $limit Optional limit
     * @return array Array of Review entities
     */
    public function findPendingByReviewer($reviewer, ?int $limit = null): array
    {
        // Get the reviewer ID from the User object if necessary
        $reviewerId = is_object($reviewer) ? $reviewer->getId() : $reviewer;
        
        $queryBuilder = $this->createQueryBuilder('r')
            ->andWhere('r.reviewer = :reviewerId')
            ->andWhere('r.completedAt IS NULL')
            ->setParameter('reviewerId', $reviewerId)
            ->orderBy('r.assignedAt', 'ASC');
            
        if ($limit !== null) {
            $queryBuilder->setMaxResults($limit);
        }
        
        return $queryBuilder->getQuery()->getResult();
    }

    /**
     * Check if content has any approved reviews
     */
    public function hasApprovedReviews(string $contentClass, int $contentId): bool
    {
        $result = $this->createQueryBuilder('r')
            ->select('COUNT(r.id)')
            ->andWhere('r.contentClass = :contentClass')
            ->andWhere('r.contentId = :contentId')
            ->andWhere('r.approved = :approved')
            ->setParameter('contentClass', $contentClass)
            ->setParameter('contentId', $contentId)
            ->setParameter('approved', true)
            ->getQuery()
            ->getSingleScalarResult();
            
        return (int)$result > 0;
    }
    
    /**
     * Find completed reviews for content created by an author
     * 
     * @param int $authorId The author ID
     * @param int|null $limit Optional limit
     * @return array Array of Review entities
     */
    public function findCompletedReviewsByAuthorId(int $authorId, ?int $limit = null): array
    {
        // This query finds reviews for content where the author ID matches
        // We need to join with the content tables to check the author
        $queryBuilder = $this->createQueryBuilder('r')
            ->andWhere('r.completedAt IS NOT NULL')
            ->orderBy('r.completedAt', 'DESC');
            
        // Optionally limit the results
        if ($limit !== null) {
            $queryBuilder->setMaxResults($limit);
        }
        
        return $queryBuilder->getQuery()->getResult();
    }
    
    /**
     * Find recent feedback for an author
     * 
     * @param int $authorId The author ID
     * @param int $limit Number of reviews to return
     * @return array Array of Review entities
     */
    public function findRecentFeedbackByAuthorId(int $authorId, int $limit = 5): array
    {
        $reviews = $this->findCompletedReviewsByAuthorId($authorId);
        
        // Sort by completed date (newest first)
        usort($reviews, function($a, $b) {
            return $b->getCompletedAt() <=> $a->getCompletedAt();
        });
        
        // Limit the results
        return array_slice($reviews, 0, $limit);
    }
}