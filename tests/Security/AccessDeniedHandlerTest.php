<?php

namespace App\Tests\Security;

use App\Entity\User;
use App\Security\AccessDeniedHandler;
use PHPUnit\Framework\TestCase;
use Psr\Log\LoggerInterface;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Session\Flash\FlashBagInterface;
use Symfony\Component\HttpFoundation\Session\SessionInterface;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Symfony\Component\Security\Core\Exception\AccessDeniedException;

class AccessDeniedHandlerTest extends TestCase
{
    private $urlGenerator;
    private $logger;
    private $security;
    private $session;
    private $flashBag;
    private $accessDeniedHandler;
    
    protected function setUp(): void
    {
        $this->urlGenerator = $this->createMock(UrlGeneratorInterface::class);
        $this->logger = $this->createMock(LoggerInterface::class);
        $this->security = $this->createMock(Security::class);
        $this->session = $this->createMock(SessionInterface::class);
        $this->flashBag = $this->createMock(FlashBagInterface::class);
        
        // Configure session to return flash bag
        $this->session->method('getFlashBag')->willReturn($this->flashBag);
        
        // Create the handler to test
        $this->accessDeniedHandler = new AccessDeniedHandler(
            $this->urlGenerator,
            $this->logger,
            $this->security
        );
    }
    
    /**
     * Test handling of access denied for anonymous user to admin area
     */
    public function testHandleAnonymousToAdmin(): void
    {
        // Configure mocks
        $request = $this->createRequestWithPath('/admin/dashboard');
        
        // Configure security to return null user (anonymous)
        $this->security->method('getUser')->willReturn(null);
        
        // Configure URL generator to return login URL
        $this->urlGenerator->method('generate')
            ->with('admin_login')
            ->willReturn('/admin/login');
        
        // Expect logger to log a warning
        $this->logger->expects($this->once())->method('warning');
        
        // Expect flash message
        $this->flashBag->expects($this->once())
            ->method('add')
            ->with(
                'error',
                'თქვენ არ გაქვთ ადმინისტრაციული პანელის გვერდზე წვდომის უფლება.'
            );
        
        // Handle the access denied
        $response = $this->accessDeniedHandler->handle(
            $request, 
            new AccessDeniedException('Access Denied')
        );
        
        // Assert response is redirect to admin login
        $this->assertEquals('/admin/login', $response->getTargetUrl());
        $this->assertEquals(302, $response->getStatusCode());
    }
    
    /**
     * Test handling of access denied for anonymous user to frontend
     */
    public function testHandleAnonymousToFrontend(): void
    {
        // Configure mocks
        $request = $this->createRequestWithPath('/content/create');
        
        // Configure security to return null user (anonymous)
        $this->security->method('getUser')->willReturn(null);
        
        // Configure URL generator to return login URL
        $this->urlGenerator->method('generate')
            ->with('app_login')
            ->willReturn('/login');
        
        // Expect logger to log a warning
        $this->logger->expects($this->once())->method('warning');
        
        // Expect flash message
        $this->flashBag->expects($this->once())
            ->method('add')
            ->with(
                'error',
                'თქვენ არ გაქვთ ამ გვერდზე წვდომის უფლება.'
            );
        
        // Handle the access denied
        $response = $this->accessDeniedHandler->handle(
            $request, 
            new AccessDeniedException('Access Denied')
        );
        
        // Assert response is redirect to frontend login
        $this->assertEquals('/login', $response->getTargetUrl());
        $this->assertEquals(302, $response->getStatusCode());
    }
    
    /**
     * Test handling of access denied for regular user to admin area
     */
    public function testHandleRegularUserToAdmin(): void
    {
        // Configure mocks
        $request = $this->createRequestWithPath('/admin/users');
        
        // Create a regular user
        $user = $this->createMock(User::class);
        $user->method('getRoles')->willReturn(['ROLE_USER']);
        $user->method('getUserIdentifier')->willReturn('user@example.com');
        
        // Configure security to return user
        $this->security->method('getUser')->willReturn($user);
        
        // Configure URL generator
        $this->urlGenerator->method('generate')
            ->with('app_home')
            ->willReturn('/home');
        
        // Expect logger to log a warning
        $this->logger->expects($this->once())->method('warning');
        
        // Expect flash message
        $this->flashBag->expects($this->once())
            ->method('add')
            ->with(
                'error',
                'თქვენ არ გაქვთ ადმინისტრაციული პანელის გვერდზე წვდომის უფლება.'
            );
        
        // Handle the access denied
        $response = $this->accessDeniedHandler->handle(
            $request, 
            new AccessDeniedException('Access Denied')
        );
        
        // Assert response is redirect to home
        $this->assertEquals('/home', $response->getTargetUrl());
        $this->assertEquals(302, $response->getStatusCode());
    }
    
    /**
     * Test handling of access denied for editor to restricted admin area
     */
    public function testHandleEditorToRestrictedAdmin(): void
    {
        // Configure mocks
        $request = $this->createRequestWithPath('/admin/roles');
        
        // Create an editor user
        $user = $this->createMock(User::class);
        $user->method('getRoles')->willReturn(['ROLE_EDITOR', 'ROLE_USER']);
        $user->method('getUserIdentifier')->willReturn('editor@example.com');
        
        // Configure security to return user
        $this->security->method('getUser')->willReturn($user);
        
        // Configure URL generator
        $this->urlGenerator->method('generate')
            ->with('admin')
            ->willReturn('/admin');
        
        // Expect logger to log a warning
        $this->logger->expects($this->once())->method('warning');
        
        // Expect flash message
        $this->flashBag->expects($this->once())
            ->method('add')
            ->with(
                'error',
                'თქვენ არ გაქვთ ადმინისტრაციული პანელის გვერდზე წვდომის უფლება.'
            );
        
        // Handle the access denied
        $response = $this->accessDeniedHandler->handle(
            $request, 
            new AccessDeniedException('Access Denied')
        );
        
        // Assert response is redirect to admin dashboard
        $this->assertEquals('/admin', $response->getTargetUrl());
        $this->assertEquals(302, $response->getStatusCode());
    }
    
    /**
     * Test handling of access denied for admin to restricted frontend area
     */
    public function testHandleAdminToRestrictedFrontend(): void
    {
        // Configure mocks
        $request = $this->createRequestWithPath('/content/edit/123');
        
        // Create an admin user
        $user = $this->createMock(User::class);
        $user->method('getRoles')->willReturn(['ROLE_ADMIN', 'ROLE_EDITOR', 'ROLE_USER']);
        $user->method('getUserIdentifier')->willReturn('admin@example.com');
        
        // Configure security to return user
        $this->security->method('getUser')->willReturn($user);
        
        // Configure URL generator
        $this->urlGenerator->method('generate')
            ->with('app_home')
            ->willReturn('/home');
        
        // Expect logger to log a warning
        $this->logger->expects($this->once())->method('warning');
        
        // Expect flash message
        $this->flashBag->expects($this->once())
            ->method('add')
            ->with(
                'error',
                'თქვენ არ გაქვთ ამ გვერდზე წვდომის უფლება.'
            );
        
        // Handle the access denied
        $response = $this->accessDeniedHandler->handle(
            $request, 
            new AccessDeniedException('Access Denied')
        );
        
        // Assert response is redirect to home
        $this->assertEquals('/home', $response->getTargetUrl());
        $this->assertEquals(302, $response->getStatusCode());
    }
    
    /**
     * Helper method to create a request with a specific path
     */
    private function createRequestWithPath(string $path): Request
    {
        $request = $this->createMock(Request::class);
        $request->method('getPathInfo')->willReturn($path);
        $request->method('getSession')->willReturn($this->session);
        $request->method('getMethod')->willReturn('GET');
        return $request;
    }
}