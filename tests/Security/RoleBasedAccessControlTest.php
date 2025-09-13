<?php

namespace App\Tests\Security;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\Security\Core\Authentication\Token\UsernamePasswordToken;
use App\Entity\User;
use App\Entity\Content;
use App\Entity\Review;

class RoleBasedAccessControlTest extends WebTestCase
{
    private $client;
    private $entityManager;
    private $users = [];
    
    protected function setUp(): void
    {
        $this->client = static::createClient();
        $this->entityManager = $this->client->getContainer()
            ->get('doctrine')
            ->getManager();
        
        // Create users with different roles
        $this->users = [
            'user' => $this->createUser('user@example.com', ['ROLE_USER']),
            'reviewer' => $this->createUser('reviewer@example.com', ['ROLE_USER', 'ROLE_REVIEWER']),
            'editor' => $this->createUser('editor@example.com', ['ROLE_USER', 'ROLE_REVIEWER', 'ROLE_EDITOR']),
            'admin' => $this->createUser('admin@example.com', ['ROLE_USER', 'ROLE_REVIEWER', 'ROLE_EDITOR', 'ROLE_ADMIN']),
        ];
    }

    /**
     * Test the access rights of a regular user
     */
    public function testUserAccess(): void
    {
        $this->logIn($this->users['user']);
        
        // Routes user should have access to
        $accessibleRoutes = [
            '/dashboard',
            '/content/my-content',
            '/content/create',
            '/profile',
        ];
        
        foreach ($accessibleRoutes as $route) {
            $this->client->request('GET', $route);
            $this->assertResponseIsSuccessful();
        }
        
        // Routes user should NOT have access to
        $inaccessibleRoutes = [
            '/reviews/pending',
            '/reviews/assigned',
            '/editor/dashboard',
            '/admin/dashboard',
            '/admin/users',
        ];
        
        foreach ($inaccessibleRoutes as $route) {
            $this->client->request('GET', $route);
            $this->assertResponseStatusCodeSame(403);
        }
    }
    
    /**
     * Test the access rights of a reviewer
     */
    public function testReviewerAccess(): void
    {
        $this->logIn($this->users['reviewer']);
        
        // Routes reviewer should have access to
        $accessibleRoutes = [
            '/dashboard',
            '/content/my-content',
            '/content/create',
            '/profile',
            '/reviews/pending',
            '/reviews/assigned',
            '/reviews/completed',
        ];
        
        foreach ($accessibleRoutes as $route) {
            $this->client->request('GET', $route);
            $this->assertResponseIsSuccessful();
        }
        
        // Routes reviewer should NOT have access to
        $inaccessibleRoutes = [
            '/editor/dashboard',
            '/editor/all-content',
            '/admin/dashboard',
            '/admin/users',
        ];
        
        foreach ($inaccessibleRoutes as $route) {
            $this->client->request('GET', $route);
            $this->assertResponseStatusCodeSame(403);
        }
    }
    
    /**
     * Test the access rights of an editor
     */
    public function testEditorAccess(): void
    {
        $this->logIn($this->users['editor']);
        
        // Routes editor should have access to
        $accessibleRoutes = [
            '/dashboard',
            '/content/my-content',
            '/content/create',
            '/profile',
            '/reviews/pending',
            '/reviews/assigned',
            '/reviews/completed',
            '/editor/dashboard',
            '/editor/all-content',
            '/editor/assign-reviewers',
        ];
        
        foreach ($accessibleRoutes as $route) {
            $this->client->request('GET', $route);
            $this->assertResponseIsSuccessful();
        }
        
        // Routes editor should NOT have access to
        $inaccessibleRoutes = [
            '/admin/dashboard',
            '/admin/users',
            '/admin/roles',
        ];
        
        foreach ($inaccessibleRoutes as $route) {
            $this->client->request('GET', $route);
            $this->assertResponseStatusCodeSame(403);
        }
    }
    
    /**
     * Test the access rights of an admin
     */
    public function testAdminAccess(): void
    {
        $this->logIn($this->users['admin']);
        
        // Routes admin should have access to
        $accessibleRoutes = [
            '/dashboard',
            '/content/my-content',
            '/content/create',
            '/profile',
            '/reviews/pending',
            '/reviews/assigned',
            '/reviews/completed',
            '/editor/dashboard',
            '/editor/all-content',
            '/editor/assign-reviewers',
            '/admin/dashboard',
            '/admin/users',
            '/admin/roles',
            '/admin/settings',
        ];
        
        foreach ($accessibleRoutes as $route) {
            $this->client->request('GET', $route);
            $this->assertResponseIsSuccessful();
        }
    }
    
    /**
     * Test content workflow access by role
     */
    public function testContentWorkflowRoleAccess(): void
    {
        // Create test content
        $content = new Content();
        $content->setTitle('Test Content');
        $content->setBody('Test content body');
        $content->setAuthor($this->users['user']);
        $content->setStatus('submitted');
        
        $this->entityManager->persist($content);
        $this->entityManager->flush();
        
        $contentId = $content->getId();
        
        // Test review assignment (only editor should be able to do this)
        $this->logIn($this->users['user']);
        $this->client->request('GET', '/content/assign-reviewer/' . $contentId);
        $this->assertResponseStatusCodeSame(403);
        
        $this->logIn($this->users['reviewer']);
        $this->client->request('GET', '/content/assign-reviewer/' . $contentId);
        $this->assertResponseStatusCodeSame(403);
        
        $this->logIn($this->users['editor']);
        $this->client->request('GET', '/content/assign-reviewer/' . $contentId);
        $this->assertResponseIsSuccessful();
        
        // Create a review assignment
        $review = new Review();
        $review->setContent($content);
        $review->setReviewer($this->users['reviewer']);
        $review->setStatus('pending');
        
        $this->entityManager->persist($review);
        $this->entityManager->flush();
        
        $reviewId = $review->getId();
        
        // Test review submission (only assigned reviewer should be able to do this)
        $this->logIn($this->users['user']);
        $this->client->request('GET', '/review/submit/' . $reviewId);
        $this->assertResponseStatusCodeSame(403);
        
        $this->logIn($this->users['editor']);
        $this->client->request('GET', '/review/submit/' . $reviewId);
        $this->assertResponseStatusCodeSame(403);
        
        $this->logIn($this->users['reviewer']);
        $this->client->request('GET', '/review/submit/' . $reviewId);
        $this->assertResponseIsSuccessful();
        
        // Test content approval (only editor and admin should be able to do this)
        $this->logIn($this->users['user']);
        $this->client->request('GET', '/content/approve/' . $contentId);
        $this->assertResponseStatusCodeSame(403);
        
        $this->logIn($this->users['reviewer']);
        $this->client->request('GET', '/content/approve/' . $contentId);
        $this->assertResponseStatusCodeSame(403);
        
        $this->logIn($this->users['editor']);
        $this->client->request('GET', '/content/approve/' . $contentId);
        $this->assertResponseIsSuccessful();
    }
    
    /**
     * Test that reviewers can only access their assigned reviews
     */
    public function testReviewerAssignmentRestriction(): void
    {
        // Create another reviewer
        $anotherReviewer = $this->createUser('another-reviewer@example.com', ['ROLE_USER', 'ROLE_REVIEWER']);
        
        // Create test content
        $content = new Content();
        $content->setTitle('Reviewer Assignment Test');
        $content->setBody('Testing reviewer assignment restrictions');
        $content->setAuthor($this->users['user']);
        $content->setStatus('submitted');
        
        $this->entityManager->persist($content);
        $this->entityManager->flush();
        
        // Create a review assigned to the first reviewer
        $review = new Review();
        $review->setContent($content);
        $review->setReviewer($this->users['reviewer']);
        $review->setStatus('pending');
        
        $this->entityManager->persist($review);
        $this->entityManager->flush();
        
        $reviewId = $review->getId();
        
        // The assigned reviewer should be able to access the review
        $this->logIn($this->users['reviewer']);
        $this->client->request('GET', '/review/view/' . $reviewId);
        $this->assertResponseIsSuccessful();
        
        // Another reviewer should not be able to access the review
        $this->logIn($anotherReviewer);
        $this->client->request('GET', '/review/view/' . $reviewId);
        $this->assertResponseStatusCodeSame(403);
        
        // Editors should be able to see all reviews
        $this->logIn($this->users['editor']);
        $this->client->request('GET', '/review/view/' . $reviewId);
        $this->assertResponseIsSuccessful();
    }
    
    // Helper methods
    
    private function createUser(string $email, array $roles): User
    {
        $user = new User();
        $user->setEmail($email);
        $user->setPassword('$2y$13$hMmMGJj8J7ST/rCvION3N.uxA8tXpfmxKdJ49N3Ed7wqRMPS.Mtb.'); // password: 'password'
        $user->setRoles($roles);
        
        $this->entityManager->persist($user);
        $this->entityManager->flush();
        
        return $user;
    }
    
    private function logIn(User $user): void
    {
        $firewallName = 'main';
        $firewallContext = 'main';
        
        // Create token and log in user
        $token = new UsernamePasswordToken($user, null, $firewallName, $user->getRoles());
        $session = $this->client->getContainer()->get('session');
        $session->set('_security_' . $firewallContext, serialize($token));
        $session->save();
        
        $cookie = new \Symfony\Component\BrowserKit\Cookie($session->getName(), $session->getId());
        $this->client->getCookieJar()->set($cookie);
    }
    
    /**
     * Test the access rights to the editor dashboard
     */
    public function testEditorDashboardAccess(): void
    {
        $editorDashboardUrl = '/editor/dashboard';
        
        // Test access for regular user - should be denied
        $this->logIn($this->users['user']);
        $this->client->request('GET', $editorDashboardUrl);
        $this->assertResponseStatusCodeSame(403);
        
        // Test access for reviewer - should be denied
        $this->logIn($this->users['reviewer']);
        $this->client->request('GET', $editorDashboardUrl);
        $this->assertResponseStatusCodeSame(403);
        
        // Test access for editor - should be allowed
        $this->logIn($this->users['editor']);
        $this->client->request('GET', $editorDashboardUrl);
        $this->assertResponseIsSuccessful();
        
        // Test access for admin - should be allowed
        $this->logIn($this->users['admin']);
        $this->client->request('GET', $editorDashboardUrl);
        $this->assertResponseIsSuccessful();
    }
    
    /**
     * Test the login redirects based on user role
     */
    public function testLoginRedirects(): void
    {
        $client = static::createClient();
        $client->followRedirects(false);
        
        // Test admin login
        $client->request('GET', '/admin/login');
        $this->assertResponseIsSuccessful();
        
        $client->submitForm('Sign in', [
            'admin_login_form[email]' => 'admin@example.com',
            'admin_login_form[password]' => 'password',
        ]);
        
        $this->assertResponseRedirects('/admin');
        
        // Test frontend login as admin - should redirect to admin
        $client->request('GET', '/login');
        $this->assertResponseIsSuccessful();
        
        $client->submitForm('Sign in', [
            'login_form[email]' => 'admin@example.com',
            'login_form[password]' => 'password',
        ]);
        
        $this->assertResponseRedirects('/admin');
        
        // Test frontend login as editor - should redirect to admin
        $client->request('GET', '/login');
        $this->assertResponseIsSuccessful();
        
        $client->submitForm('Sign in', [
            'login_form[email]' => 'editor@example.com',
            'login_form[password]' => 'password',
        ]);
        
        $this->assertResponseRedirects('/admin');
        
        // Test frontend login as regular user - should redirect to homepage
        $client->request('GET', '/login');
        $this->assertResponseIsSuccessful();
        
        $client->submitForm('Sign in', [
            'login_form[email]' => 'user@example.com',
            'login_form[password]' => 'password',
        ]);
        
        $this->assertResponseRedirects('/home');
    }
    
    /**
     * Test the access denied handler redirects
     */
    public function testAccessDeniedRedirects(): void
    {
        $client = static::createClient();
        $client->followRedirects(false);
        
        // Test anonymous user trying to access admin
        $client->request('GET', '/admin/dashboard');
        $this->assertResponseRedirects('/admin/login');
        
        // Test anonymous user trying to access protected frontend
        $client->request('GET', '/content/create');
        $this->assertResponseRedirects('/login');
        
        // Test regular user trying to access admin
        $this->logIn($this->users['user']);
        $client->request('GET', '/admin/dashboard');
        $this->assertResponseRedirects('/home');
        
        // Test editor trying to access admin-only area
        $this->logIn($this->users['editor']);
        $client->request('GET', '/admin/roles');
        $this->assertResponseRedirects('/admin');
    }
    
    /**
     * Test project content workflow with roles
     */
    public function testProjectWorkflowRoleAccess(): void
    {
        $client = static::createClient();
        $client->followRedirects(false);
        
        // Create test project
        $project = new \App\Entity\Project();
        $project->setTitle('Test Project');
        $project->setDescription('Test project description');
        $project->setAuthor($this->users['user']);
        $project->setStatus(\App\Enum\ContentStatus::DRAFT);
        
        $this->entityManager->persist($project);
        $this->entityManager->flush();
        
        $projectId = $project->getId();
        
        // Test regular user can view own project
        $this->logIn($this->users['user']);
        $client->request('GET', '/project/' . $projectId);
        $this->assertResponseIsSuccessful();
        
        // Test regular user can edit own draft project
        $client->request('GET', '/project/edit/' . $projectId);
        $this->assertResponseIsSuccessful();
        
        // Test regular user cannot publish project
        $client->request('GET', '/project/publish/' . $projectId);
        $this->assertResponseStatusCodeSame(403);
        
        // Test editor can publish project
        $this->logIn($this->users['editor']);
        $client->request('GET', '/project/publish/' . $projectId);
        $this->assertResponseIsSuccessful();
        
        // Update project status
        $project->setStatus(\App\Enum\ContentStatus::PUBLISHED);
        $this->entityManager->flush();
        
        // Test regular user cannot edit published project
        $this->logIn($this->users['user']);
        $client->request('GET', '/project/edit/' . $projectId);
        $this->assertResponseStatusCodeSame(403);
        
        // Test editor can edit published project
        $this->logIn($this->users['editor']);
        $client->request('GET', '/project/edit/' . $projectId);
        $this->assertResponseIsSuccessful();
    }
}