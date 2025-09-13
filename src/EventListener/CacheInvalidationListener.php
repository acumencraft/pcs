<?php

namespace App\EventListener;

use App\Entity\Project;
use App\Service\CacheService;
use Doctrine\Bundle\DoctrineBundle\Attribute\AsDoctrineListener;
use Doctrine\ORM\Event\PostPersistEventArgs;
use Doctrine\ORM\Event\PostRemoveEventArgs;
use Doctrine\ORM\Event\PostUpdateEventArgs;
use Doctrine\ORM\Events;

/**
 * Listener to invalidate cache when entities are modified
 */
#[AsDoctrineListener(event: Events::postPersist)]
#[AsDoctrineListener(event: Events::postUpdate)]
#[AsDoctrineListener(event: Events::postRemove)]
class CacheInvalidationListener
{
    private CacheService $cacheService;

    public function __construct(CacheService $cacheService)
    {
        $this->cacheService = $cacheService;
    }

    public function postPersist(PostPersistEventArgs $args): void
    {
        $entity = $args->getObject();
        $this->invalidateEntityCache($entity);
    }

    public function postUpdate(PostUpdateEventArgs $args): void
    {
        $entity = $args->getObject();
        $this->invalidateEntityCache($entity);
    }

    public function postRemove(PostRemoveEventArgs $args): void
    {
        $entity = $args->getObject();
        $this->invalidateEntityCache($entity);
    }

    private function invalidateEntityCache(object $entity): void
    {
        if ($entity instanceof Project) {
            // Clear project-specific cache
            $this->cacheService->deleteProjectCache('project_' . $entity->getId());
            
            // Clear lists that might contain this project
            $this->cacheService->clearQueryCache();
            
            // Clear statuses if the project status might have changed
            $this->cacheService->deleteSiteDataCache('project_statuses');
        }
    }
}