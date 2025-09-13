<?php

namespace App\Security\Voter;

use App\Entity\Program;
use App\Enum\ContentStatus;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;
use Symfony\Bundle\SecurityBundle\Security;

class ProgramVoter extends Voter
{
    // Define constants for program-specific actions
    const PROGRAM_VIEW = 'PROGRAM_VIEW';
    const PROGRAM_EDIT = 'PROGRAM_EDIT';
    const PROGRAM_DELETE = 'PROGRAM_DELETE';
    const PROGRAM_PUBLISH = 'PROGRAM_PUBLISH';
    const PROGRAM_REJECT = 'PROGRAM_REJECT';
    const PROGRAM_REVIEW = 'PROGRAM_REVIEW';

    private Security $security;
    private ContentVoter $contentVoter;

    public function __construct(Security $security, ContentVoter $contentVoter)
    {
        $this->security = $security;
        $this->contentVoter = $contentVoter;
    }

    protected function supports(string $attribute, $subject): bool
    {
        // Only vote on Program objects for the supported attributes
        if (!in_array($attribute, [
            self::PROGRAM_VIEW,
            self::PROGRAM_EDIT,
            self::PROGRAM_DELETE,
            self::PROGRAM_PUBLISH,
            self::PROGRAM_REJECT,
            self::PROGRAM_REVIEW
        ])) {
            return false;
        }

        if (!$subject instanceof Program) {
            return false;
        }

        return true;
    }

    protected function voteOnAttribute(string $attribute, $subject, TokenInterface $token): bool
    {
        $program = $subject;

        // Map program-specific permissions to general content permissions
        $contentAttribute = match($attribute) {
            self::PROGRAM_VIEW => ContentVoter::VIEW,
            self::PROGRAM_EDIT => ContentVoter::EDIT,
            self::PROGRAM_DELETE => ContentVoter::DELETE,
            self::PROGRAM_PUBLISH => ContentVoter::PUBLISH,
            self::PROGRAM_REJECT => ContentVoter::REJECT,
            self::PROGRAM_REVIEW => ContentVoter::REVIEW,
            default => null,
        };

        if ($contentAttribute) {
            // Delegate to the ContentVoter for standard permissions
            return $this->contentVoter->vote($token, $program, [$contentAttribute]) === Voter::ACCESS_GRANTED;
        }

        // For any program-specific logic not covered by ContentVoter
        return false;
    }
}