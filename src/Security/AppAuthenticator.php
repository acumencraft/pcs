<?php

namespace App\Security;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\Security\Http\Authenticator\AbstractLoginFormAuthenticator;
use Symfony\Component\Security\Http\Authenticator\Passport\Badge\CsrfTokenBadge;
use Symfony\Component\Security\Http\Authenticator\Passport\Badge\RememberMeBadge;
use Symfony\Component\Security\Http\Authenticator\Passport\Badge\UserBadge;
use Symfony\Component\Security\Http\Authenticator\Passport\Credentials\PasswordCredentials;
use Symfony\Component\Security\Http\Authenticator\Passport\Passport;
use Symfony\Component\Security\Http\Util\TargetPathTrait;

class AppAuthenticator extends AbstractLoginFormAuthenticator
{
    use TargetPathTrait;

    public const LOGIN_ROUTE = 'app_login';

    public function __construct(
        private UrlGeneratorInterface $urlGenerator,
        private EntityManagerInterface $entityManager
    ) {
    }

    public function authenticate(Request $request): Passport
    {
        $loginForm = $request->request->all('login_form');
        $email = $loginForm['email'] ?? '';
        $password = $loginForm['password'] ?? '';
        $csrfToken = $loginForm['_csrf_token'] ?? '';

        // Add flash message for debugging
        $flashBag = $request->getSession()->getFlashBag();
        $flashBag->add('debug', "Login attempt for email: " . $email);
        $flashBag->add('debug', "CSRF Token: " . ($csrfToken ? 'present' : 'missing'));
        $flashBag->add('debug', "Raw form data: " . json_encode($loginForm));
        
        // Debug user info
        try {
            $userRepository = $this->entityManager->getRepository(User::class);
            $user = $userRepository->findOneBy(['email' => $email]);
            if ($user) {
                $flashBag->add('debug', "User found in database: " . $email);
                $flashBag->add('debug', "User roles: " . json_encode($user->getRoles()));
                $flashBag->add('debug', "Password hash: " . substr($user->getPassword(), 0, 20) . '...');
                
                // Ensure the user has the base ROLE_USER
                $roles = $user->getRoles();
                if (!in_array('ROLE_USER', $roles)) {
                    $roles[] = 'ROLE_USER';
                    $user->setRoles(array_unique($roles));
                    $this->entityManager->persist($user);
                    $this->entityManager->flush();
                    $flashBag->add('debug', "Added missing ROLE_USER to user");
                }
            } else {
                $flashBag->add('debug', "User NOT found in database: " . $email);
            }
        } catch (\Exception $e) {
            $flashBag->add('debug', "Error checking user: " . $e->getMessage());
        }

        // Store the last username for form pre-filling
        $request->getSession()->set('_security.last_username', $email);

        return new Passport(
            new UserBadge($email),
            new PasswordCredentials($password),
            [
                new CsrfTokenBadge('authenticate', $csrfToken),
                new RememberMeBadge(),
            ]
        );
    }

    public function onAuthenticationSuccess(Request $request, TokenInterface $token, string $firewallName): ?Response
    {
        if ($targetPath = $this->getTargetPath($request->getSession(), $firewallName)) {
            return new RedirectResponse($targetPath);
        }

        // Get the user's roles
        $roles = $token->getRoleNames();
        
        // Debug roles
        $request->getSession()->getFlashBag()->add('debug', "Authentication successful. User roles: " . json_encode($roles));
        
        // Redirect based on role
        if (in_array('ROLE_ADMIN', $roles)) {
            return new RedirectResponse($this->urlGenerator->generate('admin'));
        } elseif (in_array('ROLE_EDITOR', $roles)) {
            return new RedirectResponse($this->urlGenerator->generate('admin'));
        } else {
            // Regular users (ROLE_USER)
            return new RedirectResponse($this->urlGenerator->generate('app_user_content'));
        }
    }

    protected function getLoginUrl(Request $request): string
    {
        return $this->urlGenerator->generate(self::LOGIN_ROUTE);
    }
    
    public function onAuthenticationFailure(Request $request, \Symfony\Component\Security\Core\Exception\AuthenticationException $exception): Response
    {
        $flashBag = $request->getSession()->getFlashBag();
        $flashBag->add('debug', "Authentication failed: " . $exception->getMessage());
        $flashBag->add('debug', "Exception class: " . get_class($exception));
        
        if ($exception->getPrevious()) {
            $flashBag->add('debug', "Previous exception: " . $exception->getPrevious()->getMessage());
            $flashBag->add('debug', "Previous exception class: " . get_class($exception->getPrevious()));
            $flashBag->add('debug', "Trace: " . $exception->getPrevious()->getTraceAsString());
        }
        
        return parent::onAuthenticationFailure($request, $exception);
    }
}
