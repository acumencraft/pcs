<?php

namespace App\Repository;

use App\Entity\Project;
use App\Entity\ProjectAttachment;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<ProjectAttachment>
 *
 * @method ProjectAttachment|null find($id, $lockMode = null, $lockVersion = null)
 * @method ProjectAttachment|null findOneBy(array $criteria, array $orderBy = null)
 * @method ProjectAttachment[]    findAll()
 * @method ProjectAttachment[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class ProjectAttachmentRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, ProjectAttachment::class);
    }

    /**
     * Find attachments for a project
     */
    public function findByProject(Project $project): array
    {
        $query = $this->createQueryBuilder('a')
            ->where('a.project = :project')
            ->setParameter('project', $project)
            ->orderBy('a.createdAt', 'DESC')
            ->getQuery();
            
        // Cache project attachments for 30 minutes
        $query->enableResultCache(1800, 'project_attachments_' . $project->getId());
            
        return $query->getResult();
    }
    
    /**
     * Find attachment by filename
     */
    public function findOneByFilename(string $filename): ?ProjectAttachment
    {
        $query = $this->createQueryBuilder('a')
            ->where('a.filename = :filename')
            ->setParameter('filename', $filename)
            ->getQuery();
            
        // Cache attachment lookups for 1 hour
        $query->enableResultCache(3600, 'attachment_filename_' . md5($filename));
            
        return $query->getOneOrNullResult();
    }
    
    /**
     * Count attachments for a project
     */
    public function countByProject(Project $project): int
    {
        $query = $this->createQueryBuilder('a')
            ->select('COUNT(a.id)')
            ->where('a.project = :project')
            ->setParameter('project', $project)
            ->getQuery();
            
        // Cache counts for 30 minutes
        $query->enableResultCache(1800, 'project_attachment_count_' . $project->getId());
            
        return $query->getSingleScalarResult();
    }
    
    /**
     * Find most recent attachments
     */
    public function findMostRecent(int $limit = 10): array
    {
        $query = $this->createQueryBuilder('a')
            ->orderBy('a.createdAt', 'DESC')
            ->setMaxResults($limit)
            ->getQuery();
            
        // Cache recent attachments for 15 minutes
        $query->enableResultCache(900, 'attachments_recent_' . $limit);
            
        return $query->getResult();
    }
    
    /**
     * Find most downloaded attachments
     */
    public function findMostDownloaded(int $limit = 10): array
    {
        $query = $this->createQueryBuilder('a')
            ->orderBy('a.downloadCount', 'DESC')
            ->setMaxResults($limit)
            ->getQuery();
            
        // Cache popular attachments for 1 hour
        $query->enableResultCache(3600, 'attachments_popular_' . $limit);
            
        return $query->getResult();
    }
}