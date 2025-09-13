<?php

namespace App\Repository;

use App\Entity\Notification;
use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Notification>
 *
 * @method Notification|null find($id, $lockMode = null, $lockVersion = null)
 * @method Notification|null findOneBy(array $criteria, array $orderBy = null)
 * @method Notification[]    findAll()
 * @method Notification[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class NotificationRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Notification::class);
    }

    /**
     * Find unread notifications for a user
     *
     * @param User $user The user
     * @return Notification[] Returns an array of unread Notification objects
     */
    public function findUnreadByUser(User $user): array
    {
        $query = $this->createQueryBuilder('n')
            ->where('n.recipient = :recipient')
            ->andWhere('n.isRead = :isRead')
            ->setParameter('recipient', $user)
            ->setParameter('isRead', false)
            ->orderBy('n.createdAt', 'DESC')
            ->getQuery();
            
        // Use a short cache lifetime (5 minutes) for unread notifications as they change frequently
        $userId = $user->getId();
        $query->enableResultCache(300, 'notifications_unread_' . $userId);
            
        return $query->getResult();
    }
    
    /**
     * Count unread notifications for a user
     *
     * @param User $user The user
     * @return int The number of unread notifications
     */
    public function countUnreadByUser(User $user): int
    {
        $query = $this->createQueryBuilder('n')
            ->select('COUNT(n.id)')
            ->where('n.recipient = :recipient')
            ->andWhere('n.isRead = :isRead')
            ->setParameter('recipient', $user)
            ->setParameter('isRead', false)
            ->getQuery();
            
        // Use a short cache lifetime (5 minutes) for notification count
        $userId = $user->getId();
        $query->enableResultCache(300, 'notifications_unread_count_' . $userId);
            
        return $query->getSingleScalarResult();
    }
    
    /**
     * Find all notifications for a user
     *
     * @param User $user The user
     * @param int $limit Maximum number of notifications to return
     * @param int $offset Offset for pagination
     * @return Notification[] Returns an array of Notification objects
     */
    public function findByUser(User $user, int $limit = 20, int $offset = 0): array
    {
        $query = $this->createQueryBuilder('n')
            ->where('n.recipient = :recipient')
            ->setParameter('recipient', $user)
            ->orderBy('n.createdAt', 'DESC')
            ->setMaxResults($limit)
            ->setFirstResult($offset)
            ->getQuery();
            
        // Use a short cache lifetime (5 minutes) for user notifications with pagination
        $userId = $user->getId();
        $query->enableResultCache(300, 'notifications_user_' . $userId . '_' . $limit . '_' . $offset);
            
        return $query->getResult();
    }
    
    /**
     * Find notifications related to a specific content item
     *
     * @param int $contentId The content ID
     * @param string $contentType The content type
     * @return Notification[] Returns an array of Notification objects
     */
    public function findByContent(int $contentId, string $contentType): array
    {
        $query = $this->createQueryBuilder('n')
            ->where('n.contentId = :contentId')
            ->andWhere('n.contentType = :contentType')
            ->setParameter('contentId', $contentId)
            ->setParameter('contentType', $contentType)
            ->orderBy('n.createdAt', 'DESC')
            ->getQuery();
            
        // Cache content-related notifications for 15 minutes
        $query->enableResultCache(900, 'notifications_content_' . $contentType . '_' . $contentId);
            
        return $query->getResult();
    }
    
    /**
     * Mark all notifications as read for a user
     *
     * @param User $user The user
     * @return int The number of notifications marked as read
     */
    public function markAllAsRead(User $user): int
    {
        $now = new \DateTimeImmutable();
        
        return $this->createQueryBuilder('n')
            ->update()
            ->set('n.isRead', ':isRead')
            ->set('n.readAt', ':readAt')
            ->where('n.recipient = :recipient')
            ->andWhere('n.isRead = :unread')
            ->setParameter('isRead', true)
            ->setParameter('readAt', $now)
            ->setParameter('recipient', $user)
            ->setParameter('unread', false)
            ->getQuery()
            ->execute();
    }
}