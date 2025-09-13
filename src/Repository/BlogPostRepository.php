<?php

namespace App\Repository;

use App\Entity\BlogPost;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<BlogPost>
 *
 * @method BlogPost|null find($id, $lockMode = null, $lockVersion = null)
 * @method BlogPost|null findOneBy(array $criteria, array $orderBy = null)
 * @method BlogPost[]    findAll()
 * @method BlogPost[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class BlogPostRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, BlogPost::class);
    }

    /**
     * @return BlogPost[] Returns an array of published BlogPost entities
     */
    public function findPublished(string $locale = 'en', int $limit = null): array
    {
        $qb = $this->createQueryBuilder('b')
            ->where('b.isPublished = :isPublished')
            ->setParameter('isPublished', true)
            ->orderBy('b.publishedAt', 'DESC');

        if ($limit) {
            $qb->setMaxResults($limit);
        }

        return $qb->getQuery()->getResult();
    }

    /**
     * @return BlogPost|null Returns a BlogPost by its slug
     */
    public function findOneBySlug(string $slug): ?BlogPost
    {
        return $this->createQueryBuilder('b')
            ->where('b.slug = :slug')
            ->setParameter('slug', $slug)
            ->getQuery()
            ->getOneOrNullResult();
    }

    /**
     * @return BlogPost[] Returns an array of BlogPosts filtered by criteria
     */
    public function findBySearchCriteria(array $criteria, string $locale = 'en'): array
    {
        $qb = $this->createQueryBuilder('b');

        if (!empty($criteria['search'])) {
            $search = $criteria['search'];
            $titleField = $locale === 'ka' ? 'b.title_ka' : 'b.title';
            $contentField = $locale === 'ka' ? 'b.content_ka' : 'b.content';
            $categoryField = $locale === 'ka' ? 'b.category_ka' : 'b.category';
            
            $qb->andWhere(
                $qb->expr()->orX(
                    $qb->expr()->like($titleField, ':search'),
                    $qb->expr()->like($contentField, ':search'),
                    $qb->expr()->like($categoryField, ':search'),
                    $qb->expr()->like('b.tags', ':search')
                )
            )
            ->setParameter('search', '%' . $search . '%');
        }

        if (isset($criteria['category'])) {
            $qb->andWhere('b.category = :category')
                ->setParameter('category', $criteria['category']);
        }

        if (isset($criteria['author'])) {
            $qb->andWhere('b.author = :author')
                ->setParameter('author', $criteria['author']);
        }

        if (isset($criteria['tag'])) {
            $qb->andWhere('b.tags LIKE :tag')
                ->setParameter('tag', '%' . $criteria['tag'] . '%');
        }

        if (isset($criteria['isPublished'])) {
            $qb->andWhere('b.isPublished = :isPublished')
                ->setParameter('isPublished', $criteria['isPublished']);
        }

        $qb->orderBy('b.publishedAt', 'DESC');

        return $qb->getQuery()->getResult();
    }

    /**
     * Find unique categories from blog posts
     */
    public function findUniqueCategories(string $locale = 'en'): array
    {
        $field = $locale === 'ka' ? 'category_ka' : 'category';
        
        $qb = $this->createQueryBuilder('b')
            ->select("b.$field as category")
            ->distinct()
            ->where("b.$field IS NOT NULL")
            ->orderBy("b.$field", 'ASC');

        $result = $qb->getQuery()->getResult();
        return array_column($result, 'category');
    }

    /**
     * Find all unique tags from blog posts
     */
    public function findUniqueTags(): array
    {
        $qb = $this->createQueryBuilder('b')
            ->select('b.tags')
            ->where('b.tags IS NOT NULL');

        $result = $qb->getQuery()->getResult();
        
        $allTags = [];
        foreach ($result as $row) {
            $tags = explode(',', $row['tags']);
            foreach ($tags as $tag) {
                $tag = trim($tag);
                if ($tag && !in_array($tag, $allTags)) {
                    $allTags[] = $tag;
                }
            }
        }
        
        sort($allTags);
        return $allTags;
    }
    
    /**
     * Find BlogPosts by filters (search, criteria, orderBy, dateFilters)
     * Compatible with the UserContentController
     * 
     * @param string $search Search query
     * @param array $criteria Criteria for filtering
     * @param array $orderBy Order by fields
     * @param array $dateFilters Date range filters ['from' => \DateTime, 'to' => \DateTime]
     * @return BlogPost[] Returns filtered blog posts
     */
    public function findByFilters(string $search, array $criteria, array $orderBy = ['createdAt' => 'DESC'], array $dateFilters = []): array
    {
        $qb = $this->createQueryBuilder('b');
        
        // Add criteria
        foreach ($criteria as $field => $value) {
            $qb->andWhere("b.$field = :$field")
                ->setParameter($field, $value);
        }
        
        // Add search
        if ($search) {
            $qb->andWhere($qb->expr()->orX(
                $qb->expr()->like('b.title', ':search'),
                $qb->expr()->like('b.title_ka', ':search'),
                $qb->expr()->like('b.content', ':search'),
                $qb->expr()->like('b.content_ka', ':search'),
                $qb->expr()->like('b.excerpt', ':search'),
                $qb->expr()->like('b.excerpt_ka', ':search'),
                $qb->expr()->like('b.category', ':search'),
                $qb->expr()->like('b.category_ka', ':search'),
                $qb->expr()->like('b.tags', ':search')
            ))
            ->setParameter('search', '%' . $search . '%');
        }
        
        // Add date filters
        if (!empty($dateFilters['from'])) {
            $qb->andWhere('b.createdAt >= :dateFrom')
                ->setParameter('dateFrom', $dateFilters['from']);
        }
        
        if (!empty($dateFilters['to'])) {
            $qb->andWhere('b.createdAt <= :dateTo')
                ->setParameter('dateTo', $dateFilters['to']);
        }
        
        // Add order by
        foreach ($orderBy as $field => $direction) {
            $qb->addOrderBy("b.$field", $direction);
        }
        
        return $qb->getQuery()->getResult();
    }
}
