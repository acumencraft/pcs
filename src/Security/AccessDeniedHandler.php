<?php

namespace App\Security;

use Psr\Log\LoggerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Symfony\Component\Security\Core\Exception\AccessDeniedException;
use Symfony\Component\Security\Http\Authorization\AccessDeniedHandlerInterface;
use Symfony\Bundle\SecurityBundle\Security;

class AccessDeniedHandler implements AccessDeniedHandlerInterface
{
    private $urlGenerator;
    private $logger;
    private $security;

    public function __construct(
        UrlGeneratorInterface $urlGenerator, 
        LoggerInterface $logger,
        Security $security
    ) {
        $this->urlGenerator = $urlGenerator;
        $this->logger = $logger;
        $this->security = $security;
    }

    public function handle(Request $request, AccessDeniedException $accessDeniedException): ?Response
    {
        // Log the access denied event with details
        $user = $this->security->getUser();
        $userRoles = $user ? $user->getRoles() : ['ANONYMOUS'];
        $userEmail = $user ? $user->getUserIdentifier() : 'anonymous';
        
        $this->logger->warning('Access denied to path: {path}', [
            'path' => $request->getPathInfo(),
            'user_id' => $userEmail,
            'user_roles' => $userRoles,
            'request_method' => $request->getMethod(),
            'exception' => $accessDeniedException->getMessage()
        ]);
        
        // Create appropriate flash message
        $currentPath = $request->getPathInfo();
        
        if (str_starts_with($currentPath, '/admin')) {
            // For admin routes
            $request->getSession()->getFlashBag()->add(
                'error',
                'თქვენ არ გაქვთ ადმინისტრაციული პანელის გვერდზე წვდომის უფლება.'
            );
        } else {
            // For frontend routes
            $request->getSession()->getFlashBag()->add(
                'error',
                'თქვენ არ გაქვთ ამ გვერდზე წვდომის უფლება.'
            );
        }
        
        // Redirect to appropriate page based on authentication status and roles
        if ($user) {
            // User is logged in but doesn't have proper permissions
            if (str_starts_with($currentPath, '/admin')) {
                // User trying to access admin pages without proper roles
                if (in_array('ROLE_ADMIN', $userRoles) || in_array('ROLE_EDITOR', $userRoles)) {
                    // Admin/Editor trying to access restricted admin area - send to admin dashboard
                    return new RedirectResponse($this->urlGenerator->generate('admin'));
                } else {
                    // Regular user trying to access admin - redirect to frontend
                    return new RedirectResponse($this->urlGenerator->generate('app_home'));
                }
            } else {
                // User trying to access frontend restricted pages
                if (in_array('ROLE_ADMIN', $userRoles)) {
                    // Admin can access everything - redirect to home if access denied (edge case)
                    return new RedirectResponse($this->urlGenerator->generate('app_home'));
                } elseif (in_array('ROLE_EDITOR', $userRoles)) {
                    // Editor being restricted - send to editor dashboard
                    return new RedirectResponse($this->urlGenerator->generate('app_editor_dashboard'));
                } else {
                    // Regular user - send to user home
                    return new RedirectResponse($this->urlGenerator->generate('app_home'));
                }
            }
        } else {
            // User is not logged in - redirect to appropriate login page
            if (str_starts_with($currentPath, '/admin')) {
                return new RedirectResponse($this->urlGenerator->generate('admin_login'));
            } else {
                return new RedirectResponse($this->urlGenerator->generate('app_login'));
            }
        }
    }
}
