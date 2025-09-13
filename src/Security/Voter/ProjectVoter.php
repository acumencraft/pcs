<?php

namespace App\Security\Voter;

use App\Entity\Project;
use App\Enum\ContentStatus;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;
use Symfony\Bundle\SecurityBundle\Security;

class ProjectVoter extends Voter
{
    // Define constants for project-specific actions
    const PROJECT_VIEW = 'PROJECT_VIEW';
    const PROJECT_EDIT = 'PROJECT_EDIT';
    const PROJECT_DELETE = 'PROJECT_DELETE';
    const PROJECT_PUBLISH = 'PROJECT_PUBLISH';
    const PROJECT_REJECT = 'PROJECT_REJECT';
    const PROJECT_REVIEW = 'PROJECT_REVIEW';

    private Security $security;
    private ContentVoter $contentVoter;

    public function __construct(Security $security, ContentVoter $contentVoter)
    {
        $this->security = $security;
        $this->contentVoter = $contentVoter;
    }

    protected function supports(string $attribute, $subject): bool
    {
        // Only vote on Project objects for the supported attributes
        if (!in_array($attribute, [
            self::PROJECT_VIEW,
            self::PROJECT_EDIT,
            self::PROJECT_DELETE,
            self::PROJECT_PUBLISH,
            self::PROJECT_REJECT,
            self::PROJECT_REVIEW
        ])) {
            return false;
        }

        if (!$subject instanceof Project) {
            return false;
        }

        return true;
    }

    protected function voteOnAttribute(string $attribute, $subject, TokenInterface $token): bool
    {
        $project = $subject;

        // Map project-specific permissions to general content permissions
        $contentAttribute = match($attribute) {
            self::PROJECT_VIEW => ContentVoter::VIEW,
            self::PROJECT_EDIT => ContentVoter::EDIT,
            self::PROJECT_DELETE => ContentVoter::DELETE,
            self::PROJECT_PUBLISH => ContentVoter::PUBLISH,
            self::PROJECT_REJECT => ContentVoter::REJECT,
            self::PROJECT_REVIEW => ContentVoter::REVIEW,
            default => null,
        };

        if ($contentAttribute) {
            // Delegate to the ContentVoter for standard permissions
            return $this->contentVoter->vote($token, $project, [$contentAttribute]) === Voter::ACCESS_GRANTED;
        }

        // For any project-specific logic not covered by ContentVoter
        return false;
    }
}