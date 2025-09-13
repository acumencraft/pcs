<?php

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class ProjectControllerTest extends WebTestCase
{
    public function testIndex(): void
    {
        $client = static::createClient();
        $client->request('GET', '/project');

        $this->assertResponseIsSuccessful();
        $this->assertSelectorTextContains('h1', 'Projects');
    }
    
    public function testIndexWithSearch(): void
    {
        $client = static::createClient();
        $client->request('GET', '/project?search=test');

        $this->assertResponseIsSuccessful();
    }
    
    public function testIndexWithStatus(): void
    {
        $client = static::createClient();
        $client->request('GET', '/project?status=active');

        $this->assertResponseIsSuccessful();
    }
    
    public function testIndexWithPagination(): void
    {
        $client = static::createClient();
        $client->request('GET', '/project?page=1&limit=5');

        $this->assertResponseIsSuccessful();
    }
    
    public function testStatusRoute(): void
    {
        $client = static::createClient();
        $client->request('GET', '/project/status/active');

        $this->assertResponseIsSuccessful();
        $this->assertSelectorExists('.projects-list');
    }
    
    public function testShowWithNonExistentProject(): void
    {
        $client = static::createClient();
        $client->request('GET', '/project/99999'); // Non-existent ID
        
        $this->assertResponseStatusCodeSame(404); // Should return 404 Not Found
    }
}