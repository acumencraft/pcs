<?php

// File: tests/ContentReviewWorkflowTest.php

namespace App\Tests;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use App\Entity\User;
use App\Entity\Review;
use App\Enum\ContentStatus;

class ContentReviewWorkflowTest extends WebTestCase
{
    private $client;
    private $entityManager;
    
    protected function setUp(): void
    {
        $this->client = static::createClient();
        $this->entityManager = $this->client->getContainer()->get('doctrine')->getManager();
    }
    
    /**
     * Test the entire content review workflow
     */
    public function testContentReviewWorkflow(): void
    {
        // 1. Create test users with different roles
        $this->createTestUsers();
        
        // 2. Create test content as a regular user
        $this->loginAs('user@example.com');
        $contentId = $this->createTestContent();
        
        // 3. Submit content for review
        $this->submitContentForReview($contentId);
        
        // 4. Assign reviewers as an editor
        $this->loginAs('editor@example.com');
        $this->assignReviewers($contentId);
        
        // 5. Complete reviews as reviewers
        $this->loginAs('reviewer@example.com');
        $this->completeReview($contentId, true); // Approve
        
        // 6. Publish content as an editor after review
        $this->loginAs('editor@example.com');
        $this->publishContent($contentId);
        
        // 7. Verify content status
        $this->verifyContentStatus($contentId, ContentStatus::PUBLISHED);
    }
    
    private function createTestUsers(): void
    {
        // Create users with different roles for testing
        $this->createUser('user@example.com', 'User Name', ['ROLE_USER']);
        $this->createUser('reviewer@example.com', 'Reviewer Name', ['ROLE_USER', 'ROLE_REVIEWER']);
        $this->createUser('editor@example.com', 'Editor Name', ['ROLE_USER', 'ROLE_REVIEWER', 'ROLE_EDITOR']);
        $this->createUser('admin@example.com', 'Admin Name', ['ROLE_USER', 'ROLE_REVIEWER', 'ROLE_EDITOR', 'ROLE_ADMIN']);
    }
    
    private function createUser(string $email, string $name, array $roles): User
    {
        $user = new User();
        $user->setEmail($email);
        $user->setFullName($name);
        $user->setRoles($roles);
        $user->setPassword('password'); // In a real test, we'd hash this
        
        $this->entityManager->persist($user);
        $this->entityManager->flush();
        
        return $user;
    }
    
    private function loginAs(string $email): void
    {
        $user = $this->entityManager->getRepository(User::class)->findOneBy(['email' => $email]);
        $this->client->loginUser($user);
    }
    
    private function createTestContent(): int
    {
        // Create a blog post for testing
        $crawler = $this->client->request('GET', '/blog-post/new');
        $form = $crawler->selectButton('Save')->form();
        
        $form['blog_post[title]'] = 'Test Blog Post';
        $form['blog_post[content]'] = 'This is test content for the review workflow.';
        
        $this->client->submit($form);
        
        // Get the newly created content ID from the redirect URL
        $location = $this->client->getResponse()->headers->get('Location');
        preg_match('/\/blog-post\/(\d+)/', $location, $matches);
        
        return (int)$matches[1];
    }
    
    private function submitContentForReview(int $contentId): void
    {
        $this->client->request('GET', "/content/submit/{$contentId}/blog_post");
        $this->assertEquals(302, $this->client->getResponse()->getStatusCode());
    }
    
    private function assignReviewers(int $contentId): void
    {
        $crawler = $this->client->request('GET', "/review/assign/{$contentId}/blog_post");
        $form = $crawler->selectButton('Assign Reviewers')->form();
        
        // Select the reviewer
        $reviewerId = $this->entityManager->getRepository(User::class)
            ->findOneBy(['email' => 'reviewer@example.com'])->getId();
        
        $form['review_assign[reviewers]']->select([$reviewerId]);
        
        $this->client->submit($form);
        $this->assertEquals(302, $this->client->getResponse()->getStatusCode());
    }
    
    private function completeReview(int $contentId, bool $approve): void
    {
        // Get the review ID assigned to this reviewer
        $user = $this->entityManager->getRepository(User::class)
            ->findOneBy(['email' => 'reviewer@example.com']);
        
        $review = $this->entityManager->getRepository(Review::class)
            ->findOneBy(['reviewer' => $user->getId(), 'completedAt' => null]);
        
        $crawler = $this->client->request('GET', "/review/complete/{$review->getId()}");
        $form = $crawler->selectButton('Submit Review')->form();
        
        if ($approve) {
            $form['review_complete[approved]']->tick();
        } else {
            $form['review_complete[approved]']->untick();
        }
        
        $form['review_complete[feedback]'] = 'This content looks good.';
        
        $this->client->submit($form);
        $this->assertEquals(302, $this->client->getResponse()->getStatusCode());
    }
    
    private function publishContent(int $contentId): void
    {
        $this->client->request('GET', "/content/publish/{$contentId}/blog_post");
        $this->assertEquals(302, $this->client->getResponse()->getStatusCode());
    }
    
    private function verifyContentStatus(int $contentId, ContentStatus $expectedStatus): void
    {
        $content = $this->entityManager->getRepository(BlogPost::class)->find($contentId);
        $this->assertEquals($expectedStatus, $content->getStatus());
    }
}