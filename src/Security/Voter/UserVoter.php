<?php

namespace App\Security\Voter;

use App\Entity\User;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\Security\Core\User\UserInterface;

class UserVoter extends Voter
{
    // Define constants for actions
    const VIEW = 'view';
    const EDIT = 'edit';
    const CREATE = 'create';
    const DELETE = 'delete';

    private Security $security;

    public function __construct(Security $security)
    {
        $this->security = $security;
    }

    protected function supports(string $attribute, $subject): bool
    {
        // Only vote on our supported attributes
        if (!in_array($attribute, [self::VIEW, self::EDIT, self::CREATE, self::DELETE])) {
            return false;
        }

        // Only vote on User objects or null (for collection actions)
        return $subject === null || $subject instanceof User;
    }

    protected function voteOnAttribute(string $attribute, $subject, TokenInterface $token): bool
    {
        $currentUser = $token->getUser();
        
        // If the user is anonymous, deny access
        if (!$currentUser instanceof UserInterface) {
            return false;
        }

        // ROLE_ADMIN can do anything
        if ($this->security->isGranted('ROLE_ADMIN')) {
            return true;
        }
        
        // Users can view and edit their own profile
        if ($subject instanceof User && $subject->getId() === $currentUser->getId()) {
            if (in_array($attribute, [self::VIEW, self::EDIT])) {
                return true;
            }
        }
        
        // Check permissions based on attribute
        switch ($attribute) {
            case self::VIEW:
                // Editors can view user details
                return $this->security->isGranted('ROLE_EDITOR');

            case self::EDIT:
            case self::CREATE:
            case self::DELETE:
                // Only admins can manage users (handled by the admin check above)
                return false;
        }

        return false;
    }
}
