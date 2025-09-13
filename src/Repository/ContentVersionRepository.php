<?php

namespace App\Repository;

use App\Entity\ContentVersion;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<ContentVersion>
 *
 * @method ContentVersion|null find($id, $lockMode = null, $lockVersion = null)
 * @method ContentVersion|null findOneBy(array $criteria, array $orderBy = null)
 * @method ContentVersion[]    findAll()
 * @method ContentVersion[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class ContentVersionRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, ContentVersion::class);
    }

    /**
     * Find versions of a specific content item
     *
     * @param int $contentId The content ID
     * @param string $contentType The content type (entity class name)
     * @return ContentVersion[] Returns an array of ContentVersion objects
     */
    public function findVersions(int $contentId, string $contentType): array
    {
        return $this->createQueryBuilder('v')
            ->where('v.contentId = :contentId')
            ->andWhere('v.contentType = :contentType')
            ->setParameter('contentId', $contentId)
            ->setParameter('contentType', $contentType)
            ->orderBy('v.versionNumber', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Find the latest version of a content item
     *
     * @param int $contentId The content ID
     * @param string $contentType The content type (entity class name)
     * @return ContentVersion|null Returns the latest ContentVersion or null
     */
    public function findLatestVersion(int $contentId, string $contentType): ?ContentVersion
    {
        return $this->createQueryBuilder('v')
            ->where('v.contentId = :contentId')
            ->andWhere('v.contentType = :contentType')
            ->setParameter('contentId', $contentId)
            ->setParameter('contentType', $contentType)
            ->orderBy('v.versionNumber', 'DESC')
            ->setMaxResults(1)
            ->getQuery()
            ->getOneOrNullResult();
    }

    /**
     * Get the next version number for a content item
     *
     * @param int $contentId The content ID
     * @param string $contentType The content type (entity class name)
     * @return int The next version number
     */
    public function getNextVersionNumber(int $contentId, string $contentType): int
    {
        $latestVersion = $this->findLatestVersion($contentId, $contentType);
        if ($latestVersion) {
            return $latestVersion->getVersionNumber() + 1;
        }
        return 1;
    }
}