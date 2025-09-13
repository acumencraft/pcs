<?php

namespace App\Tests\Service;

use App\Service\CacheService;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\Cache\Adapter\AdapterInterface;

class CacheServiceTest extends KernelTestCase
{
    private CacheService $cacheService;
    
    protected function setUp(): void
    {
        self::bootKernel();
        $container = static::getContainer();
        $this->cacheService = $container->get(CacheService::class);
    }
    
    public function testGetProjectCache(): void
    {
        // Arrange
        $key = 'test_project_key_' . uniqid();
        $value = ['test' => 'data', 'timestamp' => time()];
        
        // Act
        $result1 = $this->cacheService->getProjectCache($key, function() use ($value) {
            return $value;
        });
        
        // Should retrieve from cache now
        $result2 = $this->cacheService->getProjectCache($key, function() {
            return ['different' => 'data'];
        });
        
        // Assert
        $this->assertEquals($value, $result1);
        $this->assertEquals($value, $result2); // Should return cached value, not the new one
        
        // Cleanup
        $this->cacheService->deleteProjectCache($key);
    }
    
    public function testGetSiteDataCache(): void
    {
        // Arrange
        $key = 'test_site_data_key_' . uniqid();
        $value = ['config' => 'value', 'timestamp' => time()];
        
        // Act
        $result1 = $this->cacheService->getSiteDataCache($key, function() use ($value) {
            return $value;
        });
        
        // Should retrieve from cache now
        $result2 = $this->cacheService->getSiteDataCache($key, function() {
            return ['different' => 'data'];
        });
        
        // Assert
        $this->assertEquals($value, $result1);
        $this->assertEquals($value, $result2); // Should return cached value, not the new one
        
        // Cleanup
        $this->cacheService->deleteSiteDataCache($key);
    }
    
    public function testGetQueryCache(): void
    {
        // Arrange
        $key = 'test_query_key_' . uniqid();
        $value = ['results' => [1, 2, 3], 'timestamp' => time()];
        
        // Act
        $result1 = $this->cacheService->getQueryCache($key, function() use ($value) {
            return $value;
        });
        
        // Should retrieve from cache now
        $result2 = $this->cacheService->getQueryCache($key, function() {
            return ['different' => 'data'];
        });
        
        // Assert
        $this->assertEquals($value, $result1);
        $this->assertEquals($value, $result2); // Should return cached value, not the new one
        
        // Cleanup
        $this->cacheService->deleteQueryCache($key);
    }
    
    public function testGetUserCache(): void
    {
        // Arrange
        $key = 'test_user_key_' . uniqid();
        $value = ['preferences' => ['theme' => 'dark'], 'timestamp' => time()];
        
        // Act
        $result1 = $this->cacheService->getUserCache($key, function() use ($value) {
            return $value;
        });
        
        // Should retrieve from cache now
        $result2 = $this->cacheService->getUserCache($key, function() {
            return ['different' => 'data'];
        });
        
        // Assert
        $this->assertEquals($value, $result1);
        $this->assertEquals($value, $result2); // Should return cached value, not the new one
        
        // Cleanup
        $this->cacheService->deleteUserCache($key);
    }
    
    public function testDeleteProjectCache(): void
    {
        // Arrange
        $key = 'test_project_delete_' . uniqid();
        $value = ['data' => 'to delete'];
        
        // First put something in cache
        $this->cacheService->getProjectCache($key, function() use ($value) {
            return $value;
        });
        
        // Act
        $deleted = $this->cacheService->deleteProjectCache($key);
        
        // Try to get the deleted item
        $result = $this->cacheService->getProjectCache($key, function() {
            return ['new' => 'value'];
        });
        
        // Assert
        $this->assertTrue($deleted);
        $this->assertEquals(['new' => 'value'], $result); // Should return new value since cache was deleted
        
        // Cleanup
        $this->cacheService->deleteProjectCache($key);
    }
    
    public function testClearCaches(): void
    {
        // This is a basic test since we can't verify all items are cleared without internal access
        
        // Act
        $clearProject = $this->cacheService->clearProjectCache();
        $clearSiteData = $this->cacheService->clearSiteDataCache();
        $clearQuery = $this->cacheService->clearQueryCache();
        $clearUser = $this->cacheService->clearUserCache();
        
        // Assert
        $this->assertTrue($clearProject);
        $this->assertTrue($clearSiteData);
        $this->assertTrue($clearQuery);
        $this->assertTrue($clearUser);
    }
    
    public function testCacheExpiryTime(): void
    {
        // Arrange
        $key = 'test_expiry_' . uniqid();
        $value = ['expiring' => 'data'];
        $shortExpiry = 1; // 1 second
        
        // Act
        $result1 = $this->cacheService->getProjectCache($key, function() use ($value) {
            return $value;
        }, $shortExpiry);
        
        // Wait for cache to expire
        sleep(2);
        
        // Try to get the expired item
        $result2 = $this->cacheService->getProjectCache($key, function() {
            return ['new' => 'data'];
        });
        
        // Assert
        $this->assertEquals($value, $result1);
        $this->assertEquals(['new' => 'data'], $result2); // Should return new value since cache expired
        
        // Cleanup
        $this->cacheService->deleteProjectCache($key);
    }
}