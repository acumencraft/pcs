<?php

namespace App\Repository;

use App\Entity\PerformanceFeedback;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<PerformanceFeedback>
 *
 * @method PerformanceFeedback|null find($id, $lockMode = null, $lockVersion = null)
 * @method PerformanceFeedback|null findOneBy(array $criteria, array $orderBy = null)
 * @method PerformanceFeedback[]    findAll()
 * @method PerformanceFeedback[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class PerformanceFeedbackRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, PerformanceFeedback::class);
    }

    /**
     * Get average rating by page
     * 
     * @return array [page => average_rating]
     */
    public function getAverageRatingsByPage(): array
    {
        $query = $this->createQueryBuilder('f')
            ->select('f.page, AVG(f.rating) as average_rating, COUNT(f.id) as count')
            ->groupBy('f.page')
            ->orderBy('average_rating', 'DESC')
            ->getQuery();
            
        $results = $query->getResult();
        
        $formatted = [];
        foreach ($results as $result) {
            $formatted[$result['page']] = [
                'average_rating' => round($result['average_rating'], 2),
                'count' => $result['count']
            ];
        }
        
        return $formatted;
    }
    
    /**
     * Get average page load times by page
     * 
     * @return array [page => average_load_time]
     */
    public function getAverageLoadTimesByPage(): array
    {
        $query = $this->createQueryBuilder('f')
            ->select('f.page, AVG(f.loadTime) as average_load_time, COUNT(f.id) as count')
            ->where('f.loadTime IS NOT NULL')
            ->groupBy('f.page')
            ->orderBy('average_load_time', 'ASC')
            ->getQuery();
            
        $results = $query->getResult();
        
        $formatted = [];
        foreach ($results as $result) {
            $formatted[$result['page']] = [
                'average_load_time' => round($result['average_load_time'], 2),
                'count' => $result['count']
            ];
        }
        
        return $formatted;
    }
    
    /**
     * Get recent feedback with details
     */
    public function getRecentFeedback(int $limit = 50): array
    {
        $query = $this->createQueryBuilder('f')
            ->orderBy('f.createdAt', 'DESC')
            ->setMaxResults($limit)
            ->getQuery();
            
        return $query->getResult();
    }
    
    /**
     * Get overall average rating
     */
    public function getAverageRating(): float
    {
        $query = $this->createQueryBuilder('f')
            ->select('AVG(f.rating) as average_rating')
            ->getQuery();
            
        $result = $query->getSingleScalarResult();
        return $result ? round((float)$result, 2) : 0;
    }
    
    /**
     * Get overall average load time
     */
    public function getAverageLoadTime(): float
    {
        $query = $this->createQueryBuilder('f')
            ->select('AVG(f.loadTime) as average_load_time')
            ->where('f.loadTime IS NOT NULL')
            ->getQuery();
            
        $result = $query->getSingleScalarResult();
        return $result ? round((float)$result, 2) : 0;
    }
    
    /**
     * Get feedback count by page
     */
    public function getFeedbackCountByPage(): array
    {
        $query = $this->createQueryBuilder('f')
            ->select('f.page, COUNT(f.id) as count')
            ->groupBy('f.page')
            ->orderBy('count', 'DESC')
            ->getQuery();
            
        $results = $query->getResult();
        
        $formatted = [];
        foreach ($results as $result) {
            $formatted[$result['page']] = $result['count'];
        }
        
        return $formatted;
    }
    
    /**
     * Get daily feedback trends
     */
    public function getDailyFeedbackTrends(int $days = 7): array
    {
        $date = new \DateTime();
        $date->modify("-{$days} days");
        
        $query = $this->createQueryBuilder('f')
            ->select('DATE(f.createdAt) as date, COUNT(f.id) as count, AVG(f.rating) as avg_rating')
            ->where('f.createdAt >= :date')
            ->setParameter('date', $date)
            ->groupBy('date')
            ->orderBy('date', 'ASC')
            ->getQuery();
            
        $results = $query->getResult();
        
        $formatted = [];
        foreach ($results as $result) {
            $formatted[$result['date']] = [
                'count' => $result['count'],
                'avg_rating' => round($result['avg_rating'], 2)
            ];
        }
        
        return $formatted;
    }
}