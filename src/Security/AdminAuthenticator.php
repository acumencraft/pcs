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

class AdminAuthenticator extends AbstractLoginFormAuthenticator
{
    use TargetPathTrait;

    public const LOGIN_ROUTE = 'admin_login';

    public function __construct(
        private UrlGeneratorInterface $urlGenerator,
        private EntityManagerInterface $entityManager
    ) {
    }

    public function authenticate(Request $request): Passport
    {
        $loginForm = $request->request->all('admin_login_form');
        $email = $loginForm['email'] ?? '';
        $password = $loginForm['password'] ?? '';
        $csrfToken = $loginForm['_csrf_token'] ?? '';

        // Store the last username for form pre-filling
        $request->getSession()->set('_security.admin.last_username', $email);
        
        // Debug user info
        try {
            $userRepository = $this->entityManager->getRepository(User::class);
            $user = $userRepository->findOneBy(['email' => $email]);
            if ($user) {
                $roles = $user->getRoles();
                // Check if user has admin or editor role
                if (!in_array('ROLE_ADMIN', $roles) && !in_array('ROLE_EDITOR', $roles)) {
                    $request->getSession()->getFlashBag()->add(
                        'warning', 
                        'თქვენ არ გაქვთ ადმინისტრატორის პანელზე წვდომის უფლება'
                    );
                }
            }
        } catch (\Exception $e) {
            // Silent fail, authentication will fail normally if needed
        }

        // Store the last username for form pre-filling
        $request->getSession()->set('_security.admin.last_username', $email);

        return new Passport(
            new UserBadge($email),
            new PasswordCredentials($password),
            [
                new CsrfTokenBadge('authenticate_admin', $csrfToken),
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
        
        // Add success message
        $request->getSession()->getFlashBag()->add('success', "ადმინისტრატორის პანელში შესვლა წარმატებულია");
        
        // Admins/Editors always go to admin dashboard
        return new RedirectResponse($this->urlGenerator->generate('admin'));
    }

    public function onAuthenticationFailure(Request $request, \Symfony\Component\Security\Core\Exception\AuthenticationException $exception): Response
    {
        $flashBag = $request->getSession()->getFlashBag();
        $flashBag->add('danger', "Admin authentication failed: " . $exception->getMessage());
        $flashBag->add('warning', "Exception class: " . get_class($exception));
        
        if ($exception->getPrevious()) {
            $flashBag->add('warning', "Previous exception: " . $exception->getPrevious()->getMessage());
            $flashBag->add('warning', "Previous exception class: " . get_class($exception->getPrevious()));
            $flashBag->add('info', "Trace: " . $exception->getPrevious()->getTraceAsString());
        }
        
        return parent::onAuthenticationFailure($request, $exception);
    }

    protected function getLoginUrl(Request $request): string
    {
        return $this->urlGenerator->generate(self::LOGIN_ROUTE);
    }
}
