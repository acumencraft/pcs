<?php

namespace App\Tests\Security;

use App\Entity\User;
use App\Security\FrontendAuthenticator;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\EntityRepository;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Session\Flash\FlashBagInterface;
use Symfony\Component\HttpFoundation\Session\SessionInterface;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Http\Authenticator\Passport\Badge\UserBadge;
use Symfony\Component\Security\Http\Authenticator\Passport\Credentials\PasswordCredentials;
use Symfony\Component\Security\Http\Authenticator\Passport\Passport;

class FrontendAuthenticatorTest extends TestCase
{
    private $urlGenerator;
    private $entityManager;
    private $frontendAuthenticator;
    private $request;
    private $session;
    private $flashBag;
    private $token;
    private $userRepository;
    
    protected function setUp(): void
    {
        $this->urlGenerator = $this->createMock(UrlGeneratorInterface::class);
        $this->entityManager = $this->createMock(EntityManagerInterface::class);
        $this->userRepository = $this->createMock(EntityRepository::class);
        $this->session = $this->createMock(SessionInterface::class);
        $this->flashBag = $this->createMock(FlashBagInterface::class);
        $this->token = $this->createMock(TokenInterface::class);
        
        // Configure session to return flash bag
        $this->session->method('getFlashBag')->willReturn($this->flashBag);
        
        // Configure entity manager to return user repository
        $this->entityManager->method('getRepository')
            ->with(User::class)
            ->willReturn($this->userRepository);
        
        // Create the authenticator to test
        $this->frontendAuthenticator = new FrontendAuthenticator(
            $this->urlGenerator,
            $this->entityManager
        );
        
        // Setup a basic frontend login request
        $this->request = $this->createMock(Request::class);
        $this->request->method('getSession')->willReturn($this->session);
    }
    
    /**
     * Test authenticate method with regular user
     */
    public function testAuthenticateWithRegularUser(): void
    {
        // Create regular user
        $regularUser = $this->createMock(User::class);
        $regularUser->method('getRoles')->willReturn(['ROLE_USER']);
        
        // Configure request to return login form data
        $loginForm = [
            'email' => 'user@example.com',
            'password' => 'password',
            '_csrf_token' => 'token'
        ];
        $this->request->request = $this->createRequestBag('login_form', $loginForm);
        
        // Configure user repository to return regular user
        $this->userRepository->method('findOneBy')
            ->with(['email' => 'user@example.com'])
            ->willReturn($regularUser);
        
        // Information flash messages are expected
        $this->flashBag->expects($this->exactly(3))
            ->method('add')
            ->withConsecutive(
                ['info', 'Frontend login attempt for email: user@example.com'],
                ['info', 'CSRF Token: present'],
                ['info', 'User found in database: user@example.com']
            );
        
        // Session should store last username
        $this->session->expects($this->once())
            ->method('set')
            ->with('_security.main.last_username', 'user@example.com');
        
        // Authenticate
        $passport = $this->frontendAuthenticator->authenticate($this->request);
        
        // Assert passport has correct structure
        $this->assertInstanceOf(Passport::class, $passport);
        $this->assertInstanceOf(UserBadge::class, $passport->getBadge(UserBadge::class));
        $this->assertInstanceOf(PasswordCredentials::class, $passport->getBadge(PasswordCredentials::class));
    }
    
    /**
     * Test authenticate method with non-existent user
     */
    public function testAuthenticateWithNonExistentUser(): void
    {
        // Configure request to return login form data
        $loginForm = [
            'email' => 'nonexistent@example.com',
            'password' => 'password',
            '_csrf_token' => 'token'
        ];
        $this->request->request = $this->createRequestBag('login_form', $loginForm);
        
        // Configure user repository to return no user
        $this->userRepository->method('findOneBy')
            ->with(['email' => 'nonexistent@example.com'])
            ->willReturn(null);
        
        // Warning flash message is expected
        $this->flashBag->expects($this->exactly(3))
            ->method('add')
            ->withConsecutive(
                ['info', 'Frontend login attempt for email: nonexistent@example.com'],
                ['info', 'CSRF Token: present'],
                ['warning', 'User NOT found in database: nonexistent@example.com']
            );
        
        // Session should store last username
        $this->session->expects($this->once())
            ->method('set')
            ->with('_security.main.last_username', 'nonexistent@example.com');
        
        // Authenticate
        $passport = $this->frontendAuthenticator->authenticate($this->request);
        
        // Assert passport has correct structure
        $this->assertInstanceOf(Passport::class, $passport);
    }
    
    /**
     * Test onAuthenticationSuccess for admin user
     */
    public function testOnAuthenticationSuccessForAdminUser(): void
    {
        // Configure roles for admin
        $this->token->method('getRoleNames')->willReturn(['ROLE_ADMIN', 'ROLE_USER']);
        
        // Configure URL generator
        $this->urlGenerator->method('generate')
            ->with('admin')
            ->willReturn('/admin');
        
        // Expect success flash message
        $this->flashBag->expects($this->once())
            ->method('add')
            ->with('success', 'ავტორიზაცია წარმატებულია');
        
        // Call onAuthenticationSuccess
        $response = $this->frontendAuthenticator->onAuthenticationSuccess(
            $this->request,
            $this->token,
            'main'
        );
        
        // Assert redirects to admin dashboard
        $this->assertInstanceOf(RedirectResponse::class, $response);
        $this->assertEquals('/admin', $response->getTargetUrl());
    }
    
    /**
     * Test onAuthenticationSuccess for editor user
     */
    public function testOnAuthenticationSuccessForEditorUser(): void
    {
        // Configure roles for editor
        $this->token->method('getRoleNames')->willReturn(['ROLE_EDITOR', 'ROLE_USER']);
        
        // Configure URL generator
        $this->urlGenerator->method('generate')
            ->with('admin')
            ->willReturn('/admin');
        
        // Expect success flash message
        $this->flashBag->expects($this->once())
            ->method('add')
            ->with('success', 'ავტორიზაცია წარმატებულია');
        
        // Call onAuthenticationSuccess
        $response = $this->frontendAuthenticator->onAuthenticationSuccess(
            $this->request,
            $this->token,
            'main'
        );
        
        // Assert redirects to admin dashboard
        $this->assertInstanceOf(RedirectResponse::class, $response);
        $this->assertEquals('/admin', $response->getTargetUrl());
    }
    
    /**
     * Test onAuthenticationSuccess for regular user
     */
    public function testOnAuthenticationSuccessForRegularUser(): void
    {
        // Configure roles for regular user
        $this->token->method('getRoleNames')->willReturn(['ROLE_USER']);
        
        // Configure URL generator
        $this->urlGenerator->method('generate')
            ->with('app_home')
            ->willReturn('/home');
        
        // Expect success flash message
        $this->flashBag->expects($this->once())
            ->method('add')
            ->with('success', 'ავტორიზაცია წარმატებულია');
        
        // Call onAuthenticationSuccess
        $response = $this->frontendAuthenticator->onAuthenticationSuccess(
            $this->request,
            $this->token,
            'main'
        );
        
        // Assert redirects to homepage
        $this->assertInstanceOf(RedirectResponse::class, $response);
        $this->assertEquals('/home', $response->getTargetUrl());
    }
    
    /**
     * Test getLoginUrl
     */
    public function testGetLoginUrl(): void
    {
        // Configure URL generator
        $this->urlGenerator->expects($this->once())
            ->method('generate')
            ->with('app_login')
            ->willReturn('/login');
        
        // Call getLoginUrl
        $loginUrl = $this->frontendAuthenticator->getLoginUrl($this->request);
        
        // Assert correct URL
        $this->assertEquals('/login', $loginUrl);
    }
    
    /**
     * Helper method to create a request bag with form data
     */
    private function createRequestBag(string $formName, array $formData): object
    {
        $requestBag = new class($formName, $formData) {
            private $formName;
            private $formData;
            
            public function __construct(string $formName, array $formData)
            {
                $this->formName = $formName;
                $this->formData = $formData;
            }
            
            public function all(string $key = null)
            {
                if ($key === $this->formName) {
                    return $this->formData;
                }
                return [];
            }
        };
        
        return $requestBag;
    }
}