<?php

namespace App\Tests\Security\Voter;

use App\Entity\Project;
use App\Entity\User;
use App\Enum\ContentStatus;
use App\Security\Voter\ContentVoter;
use App\Security\Voter\ProjectVoter;
use PHPUnit\Framework\TestCase;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\Voter\VoterInterface;

class ProjectVoterTest extends TestCase
{
    private $security;
    private $contentVoter;
    private $projectVoter;
    private $token;
    private $project;
    
    private $adminUser;
    private $editorUser;
    private $reviewerUser;
    private $regularUser;
    
    protected function setUp(): void
    {
        $this->security = $this->createMock(Security::class);
        $this->contentVoter = $this->createMock(ContentVoter::class);
        $this->token = $this->createMock(TokenInterface::class);
        
        // Create users with different roles
        $this->adminUser = $this->createUser(['ROLE_ADMIN', 'ROLE_EDITOR', 'ROLE_REVIEWER', 'ROLE_USER']);
        $this->editorUser = $this->createUser(['ROLE_EDITOR', 'ROLE_REVIEWER', 'ROLE_USER']);
        $this->reviewerUser = $this->createUser(['ROLE_REVIEWER', 'ROLE_USER']);
        $this->regularUser = $this->createUser(['ROLE_USER']);
        
        // Create a test project
        $this->project = $this->createProject();
        
        // Create the voter to test
        $this->projectVoter = new ProjectVoter($this->security, $this->contentVoter);
    }
    
    /**
     * Test that the voter correctly supports attributes and subjects
     */
    public function testSupports(): void
    {
        // Test supported attributes
        $this->assertTrue($this->projectVoter->supportsAttribute(ProjectVoter::PROJECT_VIEW));
        $this->assertTrue($this->projectVoter->supportsAttribute(ProjectVoter::PROJECT_EDIT));
        $this->assertTrue($this->projectVoter->supportsAttribute(ProjectVoter::PROJECT_DELETE));
        $this->assertTrue($this->projectVoter->supportsAttribute(ProjectVoter::PROJECT_PUBLISH));
        $this->assertTrue($this->projectVoter->supportsAttribute(ProjectVoter::PROJECT_REJECT));
        $this->assertTrue($this->projectVoter->supportsAttribute(ProjectVoter::PROJECT_REVIEW));
        
        // Test unsupported attribute
        $this->assertFalse($this->projectVoter->supportsAttribute('UNSUPPORTED_ATTRIBUTE'));
        
        // Test supported subject
        $this->assertTrue($this->projectVoter->supportsSubject(ProjectVoter::PROJECT_VIEW, $this->project));
        
        // Test unsupported subject
        $this->assertFalse($this->projectVoter->supportsSubject(ProjectVoter::PROJECT_VIEW, new \stdClass()));
    }
    
    /**
     * Test viewing permissions for different user roles
     */
    public function testViewPermissions(): void
    {
        // Configure content voter to approve view permissions for all roles
        $this->contentVoter->expects($this->any())
            ->method('vote')
            ->with(
                $this->anything(),
                $this->equalTo($this->project),
                $this->equalTo([ContentVoter::VIEW])
            )
            ->willReturn(VoterInterface::ACCESS_GRANTED);
        
        // Test with admin user
        $this->assertTrue($this->voteWithUser($this->adminUser, ProjectVoter::PROJECT_VIEW));
        
        // Test with editor user
        $this->assertTrue($this->voteWithUser($this->editorUser, ProjectVoter::PROJECT_VIEW));
        
        // Test with reviewer user
        $this->assertTrue($this->voteWithUser($this->reviewerUser, ProjectVoter::PROJECT_VIEW));
        
        // Test with regular user
        $this->assertTrue($this->voteWithUser($this->regularUser, ProjectVoter::PROJECT_VIEW));
    }
    
    /**
     * Test edit permissions for different user roles
     */
    public function testEditPermissions(): void
    {
        // Admin and editor should be granted
        $this->contentVoter->expects($this->any())
            ->method('vote')
            ->willReturnCallback(function($token, $subject, $attributes) {
                $currentUser = $token->getUser();
                if (in_array('ROLE_ADMIN', $currentUser->getRoles()) || 
                    in_array('ROLE_EDITOR', $currentUser->getRoles())) {
                    return VoterInterface::ACCESS_GRANTED;
                }
                return VoterInterface::ACCESS_DENIED;
            });
        
        // Test with admin user - should be allowed
        $this->assertTrue($this->voteWithUser($this->adminUser, ProjectVoter::PROJECT_EDIT));
        
        // Test with editor user - should be allowed
        $this->assertTrue($this->voteWithUser($this->editorUser, ProjectVoter::PROJECT_EDIT));
        
        // Test with reviewer user - should be denied
        $this->assertFalse($this->voteWithUser($this->reviewerUser, ProjectVoter::PROJECT_EDIT));
        
        // Test with regular user - should be denied
        $this->assertFalse($this->voteWithUser($this->regularUser, ProjectVoter::PROJECT_EDIT));
    }
    
    /**
     * Test delete permissions for different user roles
     */
    public function testDeletePermissions(): void
    {
        // Only admin should be granted
        $this->contentVoter->expects($this->any())
            ->method('vote')
            ->willReturnCallback(function($token, $subject, $attributes) {
                $currentUser = $token->getUser();
                if (in_array('ROLE_ADMIN', $currentUser->getRoles())) {
                    return VoterInterface::ACCESS_GRANTED;
                }
                return VoterInterface::ACCESS_DENIED;
            });
        
        // Test with admin user - should be allowed
        $this->assertTrue($this->voteWithUser($this->adminUser, ProjectVoter::PROJECT_DELETE));
        
        // Test with editor user - should be denied
        $this->assertFalse($this->voteWithUser($this->editorUser, ProjectVoter::PROJECT_DELETE));
        
        // Test with reviewer user - should be denied
        $this->assertFalse($this->voteWithUser($this->reviewerUser, ProjectVoter::PROJECT_DELETE));
        
        // Test with regular user - should be denied
        $this->assertFalse($this->voteWithUser($this->regularUser, ProjectVoter::PROJECT_DELETE));
    }
    
    /**
     * Test publish permissions for different user roles
     */
    public function testPublishPermissions(): void
    {
        // Admin and editor should be granted
        $this->contentVoter->expects($this->any())
            ->method('vote')
            ->willReturnCallback(function($token, $subject, $attributes) {
                $currentUser = $token->getUser();
                if (in_array('ROLE_ADMIN', $currentUser->getRoles()) || 
                    in_array('ROLE_EDITOR', $currentUser->getRoles())) {
                    return VoterInterface::ACCESS_GRANTED;
                }
                return VoterInterface::ACCESS_DENIED;
            });
        
        // Test with admin user - should be allowed
        $this->assertTrue($this->voteWithUser($this->adminUser, ProjectVoter::PROJECT_PUBLISH));
        
        // Test with editor user - should be allowed
        $this->assertTrue($this->voteWithUser($this->editorUser, ProjectVoter::PROJECT_PUBLISH));
        
        // Test with reviewer user - should be denied
        $this->assertFalse($this->voteWithUser($this->reviewerUser, ProjectVoter::PROJECT_PUBLISH));
        
        // Test with regular user - should be denied
        $this->assertFalse($this->voteWithUser($this->regularUser, ProjectVoter::PROJECT_PUBLISH));
    }
    
    /**
     * Test review permissions for different user roles
     */
    public function testReviewPermissions(): void
    {
        // Admin, editor, and reviewer should be granted
        $this->contentVoter->expects($this->any())
            ->method('vote')
            ->willReturnCallback(function($token, $subject, $attributes) {
                $currentUser = $token->getUser();
                if (in_array('ROLE_ADMIN', $currentUser->getRoles()) || 
                    in_array('ROLE_EDITOR', $currentUser->getRoles()) ||
                    in_array('ROLE_REVIEWER', $currentUser->getRoles())) {
                    return VoterInterface::ACCESS_GRANTED;
                }
                return VoterInterface::ACCESS_DENIED;
            });
        
        // Test with admin user - should be allowed
        $this->assertTrue($this->voteWithUser($this->adminUser, ProjectVoter::PROJECT_REVIEW));
        
        // Test with editor user - should be allowed
        $this->assertTrue($this->voteWithUser($this->editorUser, ProjectVoter::PROJECT_REVIEW));
        
        // Test with reviewer user - should be allowed
        $this->assertTrue($this->voteWithUser($this->reviewerUser, ProjectVoter::PROJECT_REVIEW));
        
        // Test with regular user - should be denied
        $this->assertFalse($this->voteWithUser($this->regularUser, ProjectVoter::PROJECT_REVIEW));
    }
    
    /**
     * Test reject permissions for different user roles
     */
    public function testRejectPermissions(): void
    {
        // Admin, editor, and reviewer should be granted
        $this->contentVoter->expects($this->any())
            ->method('vote')
            ->willReturnCallback(function($token, $subject, $attributes) {
                $currentUser = $token->getUser();
                if (in_array('ROLE_ADMIN', $currentUser->getRoles()) || 
                    in_array('ROLE_EDITOR', $currentUser->getRoles()) ||
                    in_array('ROLE_REVIEWER', $currentUser->getRoles())) {
                    return VoterInterface::ACCESS_GRANTED;
                }
                return VoterInterface::ACCESS_DENIED;
            });
        
        // Test with admin user - should be allowed
        $this->assertTrue($this->voteWithUser($this->adminUser, ProjectVoter::PROJECT_REJECT));
        
        // Test with editor user - should be allowed
        $this->assertTrue($this->voteWithUser($this->editorUser, ProjectVoter::PROJECT_REJECT));
        
        // Test with reviewer user - should be allowed
        $this->assertTrue($this->voteWithUser($this->reviewerUser, ProjectVoter::PROJECT_REJECT));
        
        // Test with regular user - should be denied
        $this->assertFalse($this->voteWithUser($this->regularUser, ProjectVoter::PROJECT_REJECT));
    }
    
    /**
     * Helper method to create a mock user with specific roles
     */
    private function createUser(array $roles): User
    {
        $user = $this->createMock(User::class);
        $user->method('getRoles')->willReturn($roles);
        return $user;
    }
    
    /**
     * Helper method to create a mock project
     */
    private function createProject(): Project
    {
        $project = $this->createMock(Project::class);
        $project->method('getStatus')->willReturn(ContentStatus::DRAFT);
        return $project;
    }
    
    /**
     * Helper method to vote with a specific user
     */
    private function voteWithUser(User $user, string $attribute): bool
    {
        // Configure token to return current user
        $this->token->method('getUser')->willReturn($user);
        
        // Vote on the attribute and subject
        return $this->projectVoter->vote($this->token, $this->project, [$attribute]) === VoterInterface::ACCESS_GRANTED;
    }
}