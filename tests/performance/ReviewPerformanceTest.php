<?php

// File: tests/performance/ReviewPerformanceTest.php

namespace App\Tests\Performance;

use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Doctrine\ORM\EntityManagerInterface;
use App\Entity\User;
use App\Entity\Review;
use App\Entity\BlogPost;
use App\Service\ReviewService;

/**
 * Tests the performance of the review system with a large number of reviews
 */
class ReviewPerformanceTest extends Command
{
    protected static $defaultName = 'app:test:review-performance';
    
    private EntityManagerInterface $entityManager;
    private ReviewService $reviewService;
    
    public function __construct(EntityManagerInterface $entityManager, ReviewService $reviewService)
    {
        $this->entityManager = $entityManager;
        $this->reviewService = $reviewService;
        
        parent::__construct();
    }
    
    protected function configure()
    {
        $this->setDescription('Tests the performance of the review system with a large number of reviews');
    }
    
    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $io->title('Review System Performance Test');
        
        // Create test users if they don't exist
        $io->section('Creating test users');
        $this->createTestUsers();
        
        // Create test content
        $io->section('Creating test content');
        $contentIds = $this->createTestContent(10);
        
        // Measure performance of review assignment
        $io->section('Testing review assignment performance');
        $this->testReviewAssignmentPerformance($contentIds, $io);
        
        // Measure performance of listing reviews
        $io->section('Testing review listing performance');
        $this->testReviewListingPerformance($io);
        
        // Measure performance of content with many reviews
        $io->section('Testing content with many reviews');
        $this->testContentWithManyReviews($io);
        
        $io->success('Performance test completed');
        
        return Command::SUCCESS;
    }
    
    private function createTestUsers(): void
    {
        $roles = [
            'user' => ['ROLE_USER'],
            'reviewer' => ['ROLE_USER', 'ROLE_REVIEWER'],
            'editor' => ['ROLE_USER', 'ROLE_REVIEWER', 'ROLE_EDITOR'],
            'admin' => ['ROLE_USER', 'ROLE_REVIEWER', 'ROLE_EDITOR', 'ROLE_ADMIN']
        ];
        
        foreach ($roles as $role => $roleArray) {
            $email = "performance-{$role}@example.com";
            $existingUser = $this->entityManager->getRepository(User::class)->findOneBy(['email' => $email]);
            
            if (!$existingUser) {
                $user = new User();
                $user->setEmail($email);
                $user->setFullName("Performance Test {$role}");
                $user->setRoles($roleArray);
                $user->setPassword('password'); // In a real test, we'd hash this
                
                $this->entityManager->persist($user);
            }
        }
        
        // Create 20 reviewers for performance testing
        for ($i = 1; $i <= 20; $i++) {
            $email = "performance-reviewer-{$i}@example.com";
            $existingUser = $this->entityManager->getRepository(User::class)->findOneBy(['email' => $email]);
            
            if (!$existingUser) {
                $user = new User();
                $user->setEmail($email);
                $user->setFullName("Performance Reviewer {$i}");
                $user->setRoles(['ROLE_USER', 'ROLE_REVIEWER']);
                $user->setPassword('password'); // In a real test, we'd hash this
                
                $this->entityManager->persist($user);
            }
        }
        
        $this->entityManager->flush();
    }
    
    private function createTestContent(int $count): array
    {
        $author = $this->entityManager->getRepository(User::class)
            ->findOneBy(['email' => 'performance-user@example.com']);
            
        $contentIds = [];
        
        for ($i = 1; $i <= $count; $i++) {
            $blogPost = new BlogPost();
            $blogPost->setTitle("Performance Test Blog Post {$i}");
            $blogPost->setContent("This is test content {$i} for performance testing.");
            $blogPost->setAuthor($author);
            $blogPost->setStatus(ContentStatus::DRAFT);
            $blogPost->setSubmitted(true);
            
            $this->entityManager->persist($blogPost);
            $this->entityManager->flush();
            
            $contentIds[] = $blogPost->getId();
        }
        
        return $contentIds;
    }
    
    private function testReviewAssignmentPerformance(array $contentIds, SymfonyStyle $io): void
    {
        $editor = $this->entityManager->getRepository(User::class)
            ->findOneBy(['email' => 'performance-editor@example.com']);
            
        $reviewers = $this->entityManager->getRepository(User::class)
            ->createQueryBuilder('u')
            ->where('u.email LIKE :pattern')
            ->setParameter('pattern', 'performance-reviewer-%')
            ->getQuery()
            ->getResult();
            
        // Test assigning multiple reviewers to multiple content items
        $startTime = microtime(true);
        
        foreach ($contentIds as $contentId) {
            $content = $this->entityManager->getRepository(BlogPost::class)->find($contentId);
            
            // Assign 5 random reviewers to each content
            $selectedReviewers = array_rand(array_flip($reviewers), 5);
            
            foreach ($selectedReviewers as $reviewer) {
                $this->reviewService->createReview($content, $reviewer);
            }
        }
        
        $endTime = microtime(true);
        $duration = $endTime - $startTime;
        
        $io->table(
            ['Operation', 'Items', 'Duration (s)', 'Avg Time (ms)'],
            [['Assign Reviews', count($contentIds) * 5, round($duration, 3), round(($duration * 1000) / (count($contentIds) * 5), 2)]]
        );
    }
    
    private function testReviewListingPerformance(SymfonyStyle $io): void
    {
        // Test performance of listing pending reviews
        $startTime = microtime(true);
        
        for ($i = 1; $i <= 20; $i++) {
            $reviewer = $this->entityManager->getRepository(User::class)
                ->findOneBy(['email' => "performance-reviewer-{$i}@example.com"]);
                
            $pendingReviews = $this->entityManager->getRepository(Review::class)
                ->findPendingByReviewer($reviewer->getId());
        }
        
        $endTime = microtime(true);
        $duration = $endTime - $startTime;
        
        $io->table(
            ['Operation', 'Queries', 'Duration (s)', 'Avg Time (ms)'],
            [['List Pending Reviews', 20, round($duration, 3), round(($duration * 1000) / 20, 2)]]
        );
    }
    
    private function testContentWithManyReviews(SymfonyStyle $io): void
    {
        // Create a content item with many reviews
        $author = $this->entityManager->getRepository(User::class)
            ->findOneBy(['email' => 'performance-user@example.com']);
            
        $blogPost = new BlogPost();
        $blogPost->setTitle("Performance Test - Many Reviews");
        $blogPost->setContent("This content has many reviews for performance testing.");
        $blogPost->setAuthor($author);
        $blogPost->setStatus(ContentStatus::DRAFT);
        $blogPost->setSubmitted(true);
        
        $this->entityManager->persist($blogPost);
        $this->entityManager->flush();
        
        // Add 100 reviews to this content
        $reviewers = $this->entityManager->getRepository(User::class)
            ->createQueryBuilder('u')
            ->where('u.roles LIKE :role')
            ->setParameter('role', '%"ROLE_REVIEWER"%')
            ->getQuery()
            ->getResult();
            
        foreach ($reviewers as $reviewer) {
            for ($i = 1; $i <= 5; $i++) {
                $review = new Review();
                $review->setContent($blogPost);
                $review->setReviewer($reviewer);
                $review->setContentType('blog_post');
                $review->setContentId($blogPost->getId());
                $review->setContentClass(get_class($blogPost));
                $review->setAssignedAt(new \DateTime());
                
                // Mark some as completed
                if ($i % 2 === 0) {
                    $review->setCompletedAt(new \DateTime());
                    $review->setApproved($i % 3 === 0);
                    $review->setFeedback("Performance test feedback {$i}");
                }
                
                $this->entityManager->persist($review);
            }
        }
        
        $this->entityManager->flush();
        
        // Test loading content with many reviews
        $startTime = microtime(true);
        
        $content = $this->entityManager->getRepository(BlogPost::class)
            ->find($blogPost->getId());
            
        $reviews = $this->entityManager->getRepository(Review::class)
            ->findByContent(get_class($content), $content->getId());
            
        $endTime = microtime(true);
        $duration = $endTime - $startTime;
        
        $io->table(
            ['Operation', 'Reviews', 'Duration (s)'],
            [['Load Content with Reviews', count($reviews), round($duration, 3)]]
        );
    }
}