<?php

namespace App\Repository;

use App\Entity\Page;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Page>
 *
 * @method Page|null find($id, $lockMode = null, $lockVersion = null)
 * @method Page|null findOneBy(array $criteria, array $orderBy = null)
 * @method Page[]    findAll()
 * @method Page[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class PageRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Page::class);
    }

    /**
     * @return Page[] Returns an array of published Page entities
     */
    public function findPublished(): array
    {
        $query = $this->createQueryBuilder('p')
            ->andWhere('p.isPublished = :val')
            ->setParameter('val', true)
            ->orderBy('p.createdAt', 'DESC')
            ->getQuery();
            
        // Cache published pages for 1 hour as they rarely change
        $query->enableResultCache(3600, 'pages_published');
            
        return $query->getResult();
    }

    /**
     * Find page by slug
     */
    public function findBySlug(string $slug): ?Page
    {
        $query = $this->createQueryBuilder('p')
            ->andWhere('p.slug = :slug')
            ->andWhere('p.isPublished = :published')
            ->setParameter('slug', $slug)
            ->setParameter('published', true)
            ->getQuery();
            
        // Cache page by slug for 1 hour as they rarely change
        $query->enableResultCache(3600, 'page_slug_' . $slug);
            
        return $query->getOneOrNullResult();
    }
}
