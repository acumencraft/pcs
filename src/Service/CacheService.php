<?php

namespace App\Service;

use Psr\Cache\CacheItemPoolInterface;
use Symfony\Contracts\Cache\CacheInterface;
use Symfony\Contracts\Cache\ItemInterface;

/**
 * Service for managing application caching
 */
class CacheService
{
    private CacheItemPoolInterface $projectCache;
    private CacheItemPoolInterface $siteDataCache;
    private CacheItemPoolInterface $queryCache;
    private CacheItemPoolInterface $userCache;

    public function __construct(
        CacheItemPoolInterface $projectCache,
        CacheItemPoolInterface $siteDataCache,
        CacheItemPoolInterface $queryCache,
        CacheItemPoolInterface $userCache
    ) {
        $this->projectCache = $projectCache;
        $this->siteDataCache = $siteDataCache;
        $this->queryCache = $queryCache;
        $this->userCache = $userCache;
    }

    /**
     * Get or create a cached item for project data
     *
     * @param string $key Cache key
     * @param callable $callback Function to generate the value if not cached
     * @param int|null $expiry Custom expiry time in seconds (default: 3600)
     * @return mixed The cached value
     */
    public function getProjectCache(string $key, callable $callback, ?int $expiry = null)
    {
        if ($this->projectCache instanceof CacheInterface) {
            return $this->projectCache->get($key, function (ItemInterface $item) use ($callback, $expiry) {
                if ($expiry !== null) {
                    $item->expiresAfter($expiry);
                }
                return $callback();
            });
        }
        
        $item = $this->projectCache->getItem($key);
        if (!$item->isHit()) {
            $value = $callback();
            $item->set($value);
            if ($expiry !== null) {
                $item->expiresAfter($expiry);
            }
            $this->projectCache->save($item);
            return $value;
        }
        
        return $item->get();
    }

    /**
     * Get or create a cached item for site data
     *
     * @param string $key Cache key
     * @param callable $callback Function to generate the value if not cached
     * @param int|null $expiry Custom expiry time in seconds (default: 7200)
     * @return mixed The cached value
     */
    public function getSiteDataCache(string $key, callable $callback, ?int $expiry = null)
    {
        if ($this->siteDataCache instanceof CacheInterface) {
            return $this->siteDataCache->get($key, function (ItemInterface $item) use ($callback, $expiry) {
                if ($expiry !== null) {
                    $item->expiresAfter($expiry);
                }
                return $callback();
            });
        }
        
        $item = $this->siteDataCache->getItem($key);
        if (!$item->isHit()) {
            $value = $callback();
            $item->set($value);
            if ($expiry !== null) {
                $item->expiresAfter($expiry);
            }
            $this->siteDataCache->save($item);
            return $value;
        }
        
        return $item->get();
    }

    /**
     * Get or create a cached item for query results
     *
     * @param string $key Cache key
     * @param callable $callback Function to generate the value if not cached
     * @param int|null $expiry Custom expiry time in seconds (default: 1800)
     * @return mixed The cached value
     */
    public function getQueryCache(string $key, callable $callback, ?int $expiry = null)
    {
        if ($this->queryCache instanceof CacheInterface) {
            return $this->queryCache->get($key, function (ItemInterface $item) use ($callback, $expiry) {
                if ($expiry !== null) {
                    $item->expiresAfter($expiry);
                }
                return $callback();
            });
        }
        
        $item = $this->queryCache->getItem($key);
        if (!$item->isHit()) {
            $value = $callback();
            $item->set($value);
            if ($expiry !== null) {
                $item->expiresAfter($expiry);
            }
            $this->queryCache->save($item);
            return $value;
        }
        
        return $item->get();
    }

    /**
     * Get or create a cached item for user-specific data
     *
     * @param string $key Cache key
     * @param callable $callback Function to generate the value if not cached
     * @param int|null $expiry Custom expiry time in seconds (default: 900)
     * @return mixed The cached value
     */
    public function getUserCache(string $key, callable $callback, ?int $expiry = null)
    {
        if ($this->userCache instanceof CacheInterface) {
            return $this->userCache->get($key, function (ItemInterface $item) use ($callback, $expiry) {
                if ($expiry !== null) {
                    $item->expiresAfter($expiry);
                }
                return $callback();
            });
        }
        
        $item = $this->userCache->getItem($key);
        if (!$item->isHit()) {
            $value = $callback();
            $item->set($value);
            if ($expiry !== null) {
                $item->expiresAfter($expiry);
            }
            $this->userCache->save($item);
            return $value;
        }
        
        return $item->get();
    }

    /**
     * Delete an item from project cache
     *
     * @param string $key Cache key
     * @return bool True if successful
     */
    public function deleteProjectCache(string $key): bool
    {
        return $this->projectCache->deleteItem($key);
    }

    /**
     * Delete an item from site data cache
     *
     * @param string $key Cache key
     * @return bool True if successful
     */
    public function deleteSiteDataCache(string $key): bool
    {
        return $this->siteDataCache->deleteItem($key);
    }

    /**
     * Delete an item from query cache
     *
     * @param string $key Cache key
     * @return bool True if successful
     */
    public function deleteQueryCache(string $key): bool
    {
        return $this->queryCache->deleteItem($key);
    }

    /**
     * Delete an item from user cache
     *
     * @param string $key Cache key
     * @return bool True if successful
     */
    public function deleteUserCache(string $key): bool
    {
        return $this->userCache->deleteItem($key);
    }

    /**
     * Clear all project cache
     *
     * @return bool True if successful
     */
    public function clearProjectCache(): bool
    {
        return $this->projectCache->clear();
    }

    /**
     * Clear all site data cache
     *
     * @return bool True if successful
     */
    public function clearSiteDataCache(): bool
    {
        return $this->siteDataCache->clear();
    }

    /**
     * Clear all query cache
     *
     * @return bool True if successful
     */
    public function clearQueryCache(): bool
    {
        return $this->queryCache->clear();
    }

    /**
     * Clear all user cache
     *
     * @return bool True if successful
     */
    public function clearUserCache(): bool
    {
        return $this->userCache->clear();
    }
}