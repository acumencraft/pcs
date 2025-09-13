<?php

namespace App\Service;

use App\Entity\User;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorageInterface;
use Symfony\Component\Security\Core\Authentication\Token\UsernamePasswordToken;

class SecurityService
{
    private $tokenStorage;
    private $requestStack;
    private $firewallName;

    public function __construct(
        TokenStorageInterface $tokenStorage,
        RequestStack $requestStack,
        string $firewallName = 'main'
    ) {
        $this->tokenStorage = $tokenStorage;
        $this->requestStack = $requestStack;
        $this->firewallName = $firewallName;
    }

    public function login(User $user): void
    {
        $token = new UsernamePasswordToken($user, $this->firewallName, $user->getRoles());
        $this->tokenStorage->setToken($token);

        // Update the session with this token
        $session = $this->requestStack->getSession();
        $session->set('_security_'.$this->firewallName, serialize($token));
    }

    public function isAuthenticated(): bool
    {
        $token = $this->tokenStorage->getToken();
        return $token !== null && $token->getUser() instanceof User;
    }

    public function getUser(): ?User
    {
        $token = $this->tokenStorage->getToken();
        if ($token === null) {
            return null;
        }

        $user = $token->getUser();
        return $user instanceof User ? $user : null;
    }
}
