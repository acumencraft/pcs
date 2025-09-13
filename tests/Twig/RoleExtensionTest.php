<?php

namespace App\Tests\Twig;

use App\Entity\User;
use App\Enum\ContentStatus;
use App\Twig\RoleExtension;
use PHPUnit\Framework\TestCase;
use Symfony\Bundle\SecurityBundle\Security;

class RoleExtensionTest extends TestCase
{
    private $security;
    private $roleExtension;
    private $adminUser;
    private $editorUser;
    private $reviewerUser;
    private $regularUser;
    
    protected function setUp(): void
    {
        $this->security = $this->createMock(Security::class);
        
        // Create users with different roles
        $this->adminUser = $this->createUser(['ROLE_ADMIN', 'ROLE_EDITOR', 'ROLE_REVIEWER', 'ROLE_USER']);
        $this->editorUser = $this->createUser(['ROLE_EDITOR', 'ROLE_REVIEWER', 'ROLE_USER']);
        $this->reviewerUser = $this->createUser(['ROLE_REVIEWER', 'ROLE_USER']);
        $this->regularUser = $this->createUser(['ROLE_USER']);
        
        // Create the extension to test
        $this->roleExtension = new RoleExtension($this->security);
    }
    
    /**
     * Test can create content function
     */
    public function testCanCreateContent(): void
    {
        // Test with admin user - should return true
        $this->configureUserRole($this->adminUser);
        $this->assertTrue($this->roleExtension->canCreateContent());
        
        // Test with editor user - should return true
        $this->configureUserRole($this->editorUser);
        $this->assertTrue($this->roleExtension->canCreateContent());
        
        // Test with reviewer user - should return true
        $this->configureUserRole($this->reviewerUser);
        $this->assertTrue($this->roleExtension->canCreateContent());
        
        // Test with regular user - should return false
        $this->configureUserRole($this->regularUser);
        $this->assertFalse($this->roleExtension->canCreateContent());
    }
    
    /**
     * Test can edit content function
     */
    public function testCanEditContent(): void
    {
        // Create mock content with different scenarios
        $ownedDraftContent = $this->createContent(ContentStatus::DRAFT, true, false);
        $unownedDraftContent = $this->createContent(ContentStatus::DRAFT, false, false);
        $ownedDraftSubmittedContent = $this->createContent(ContentStatus::DRAFT, true, true);
        $publishedContent = $this->createContent(ContentStatus::PUBLISHED, false, false);
        
        // Test with admin user - should be able to edit any content
        $this->configureUserRole($this->adminUser);
        $this->assertTrue($this->roleExtension->canEditContent($ownedDraftContent));
        $this->assertTrue($this->roleExtension->canEditContent($unownedDraftContent));
        $this->assertTrue($this->roleExtension->canEditContent($ownedDraftSubmittedContent));
        $this->assertTrue($this->roleExtension->canEditContent($publishedContent));
        
        // Test with editor user
        $this->configureUserRole($this->editorUser);
        $this->assertTrue($this->roleExtension->canEditContent($ownedDraftContent)); // Can edit own content
        $this->assertTrue($this->roleExtension->canEditContent($unownedDraftContent)); // Can edit draft content
        $this->assertTrue($this->roleExtension->canEditContent($ownedDraftSubmittedContent)); // Can edit submitted content
        $this->assertFalse($this->roleExtension->canEditContent($publishedContent)); // Cannot edit published content
        
        // Test with reviewer user
        $this->configureUserRole($this->reviewerUser);
        $this->assertTrue($this->roleExtension->canEditContent($ownedDraftContent)); // Can edit own draft content
        $this->assertFalse($this->roleExtension->canEditContent($unownedDraftContent)); // Cannot edit others' draft content
        $this->assertTrue($this->roleExtension->canEditContent($ownedDraftSubmittedContent)); // Can edit own submitted content
        $this->assertFalse($this->roleExtension->canEditContent($publishedContent)); // Cannot edit published content
        
        // Test with regular user
        $this->configureUserRole($this->regularUser);
        $this->assertTrue($this->roleExtension->canEditContent($ownedDraftContent)); // Can edit own draft content
        $this->assertFalse($this->roleExtension->canEditContent($unownedDraftContent)); // Cannot edit others' content
        $this->assertFalse($this->roleExtension->canEditContent($ownedDraftSubmittedContent)); // Cannot edit submitted content
        $this->assertFalse($this->roleExtension->canEditContent($publishedContent)); // Cannot edit published content
    }
    
    /**
     * Test can delete content function
     */
    public function testCanDeleteContent(): void
    {
        // Create mock content with different scenarios
        $ownedDraftContent = $this->createContent(ContentStatus::DRAFT, true, false);
        $unownedDraftContent = $this->createContent(ContentStatus::DRAFT, false, false);
        $ownedDraftSubmittedContent = $this->createContent(ContentStatus::DRAFT, true, true);
        $publishedContent = $this->createContent(ContentStatus::PUBLISHED, false, false);
        
        // Test with admin user - should be able to delete any content
        $this->configureUserRole($this->adminUser);
        $this->assertTrue($this->roleExtension->canDeleteContent($ownedDraftContent));
        $this->assertTrue($this->roleExtension->canDeleteContent($unownedDraftContent));
        $this->assertTrue($this->roleExtension->canDeleteContent($ownedDraftSubmittedContent));
        $this->assertTrue($this->roleExtension->canDeleteContent($publishedContent));
        
        // Test with editor user
        $this->configureUserRole($this->editorUser);
        $this->assertTrue($this->roleExtension->canDeleteContent($ownedDraftContent)); // Can delete own content
        $this->assertTrue($this->roleExtension->canDeleteContent($unownedDraftContent)); // Can delete draft content
        $this->assertTrue($this->roleExtension->canDeleteContent($ownedDraftSubmittedContent)); // Can delete submitted content
        $this->assertFalse($this->roleExtension->canDeleteContent($publishedContent)); // Cannot delete published content
        
        // Test with regular user
        $this->configureUserRole($this->regularUser);
        $this->assertTrue($this->roleExtension->canDeleteContent($ownedDraftContent)); // Can delete own draft content
        $this->assertFalse($this->roleExtension->canDeleteContent($unownedDraftContent)); // Cannot delete others' content
        $this->assertFalse($this->roleExtension->canDeleteContent($ownedDraftSubmittedContent)); // Cannot delete submitted content
        $this->assertFalse($this->roleExtension->canDeleteContent($publishedContent)); // Cannot delete published content
    }
    
    /**
     * Test can approve content function
     */
    public function testCanApproveContent(): void
    {
        $pendingReviewContent = $this->createContent(ContentStatus::PENDING_REVIEW, false, true);
        $draftContent = $this->createContent(ContentStatus::DRAFT, false, false);
        
        // Test with admin user
        $this->configureUserRole($this->adminUser);
        $this->assertTrue($this->roleExtension->canApproveContent($pendingReviewContent));
        $this->assertFalse($this->roleExtension->canApproveContent($draftContent));
        
        // Test with editor user
        $this->configureUserRole($this->editorUser);
        $this->assertTrue($this->roleExtension->canApproveContent($pendingReviewContent));
        $this->assertFalse($this->roleExtension->canApproveContent($draftContent));
        
        // Test with reviewer user
        $this->configureUserRole($this->reviewerUser);
        $this->assertFalse($this->roleExtension->canApproveContent($pendingReviewContent));
        $this->assertFalse($this->roleExtension->canApproveContent($draftContent));
        
        // Test with regular user
        $this->configureUserRole($this->regularUser);
        $this->assertFalse($this->roleExtension->canApproveContent($pendingReviewContent));
        $this->assertFalse($this->roleExtension->canApproveContent($draftContent));
    }
    
    /**
     * Test can reject content function
     */
    public function testCanRejectContent(): void
    {
        $pendingReviewContent = $this->createContent(ContentStatus::PENDING_REVIEW, false, true);
        $draftContent = $this->createContent(ContentStatus::DRAFT, false, false);
        
        // Test with admin user
        $this->configureUserRole($this->adminUser);
        $this->assertTrue($this->roleExtension->canRejectContent($pendingReviewContent));
        $this->assertFalse($this->roleExtension->canRejectContent($draftContent));
        
        // Test with editor user
        $this->configureUserRole($this->editorUser);
        $this->assertTrue($this->roleExtension->canRejectContent($pendingReviewContent));
        $this->assertFalse($this->roleExtension->canRejectContent($draftContent));
        
        // Test with reviewer user
        $this->configureUserRole($this->reviewerUser);
        $this->assertFalse($this->roleExtension->canRejectContent($pendingReviewContent));
        $this->assertFalse($this->roleExtension->canRejectContent($draftContent));
        
        // Test with regular user
        $this->configureUserRole($this->regularUser);
        $this->assertFalse($this->roleExtension->canRejectContent($pendingReviewContent));
        $this->assertFalse($this->roleExtension->canRejectContent($draftContent));
    }
    
    /**
     * Test get content actions function
     */
    public function testGetContentActions(): void
    {
        // Create content with different scenarios
        $draftContent = $this->createContent(ContentStatus::DRAFT, false, false);
        $ownedDraftContent = $this->createContent(ContentStatus::DRAFT, true, false);
        $pendingReviewContent = $this->createContent(ContentStatus::PENDING_REVIEW, false, true);
        $publishedContent = $this->createContent(ContentStatus::PUBLISHED, false, false);
        $archivedContent = $this->createContent(ContentStatus::ARCHIVED, false, false);
        
        // Test with admin user
        $this->configureUserRole($this->adminUser);
        
        $adminDraftActions = $this->roleExtension->getContentActions($draftContent);
        $this->assertContains('view', $adminDraftActions);
        $this->assertContains('edit', $adminDraftActions);
        $this->assertContains('delete', $adminDraftActions);
        $this->assertContains('publish', $adminDraftActions);
        
        $adminPendingActions = $this->roleExtension->getContentActions($pendingReviewContent);
        $this->assertContains('view', $adminPendingActions);
        $this->assertContains('edit', $adminPendingActions);
        $this->assertContains('publish', $adminPendingActions);
        
        $adminPublishedActions = $this->roleExtension->getContentActions($publishedContent);
        $this->assertContains('view', $adminPublishedActions);
        $this->assertContains('edit', $adminPublishedActions);
        $this->assertContains('archive', $adminPublishedActions);
        
        // Test with editor user
        $this->configureUserRole($this->editorUser);
        
        $editorDraftActions = $this->roleExtension->getContentActions($draftContent);
        $this->assertContains('view', $editorDraftActions);
        $this->assertContains('edit', $editorDraftActions);
        $this->assertContains('publish', $editorDraftActions);
        
        $editorOwnedDraftActions = $this->roleExtension->getContentActions($ownedDraftContent);
        $this->assertContains('view', $editorOwnedDraftActions);
        $this->assertContains('edit', $editorOwnedDraftActions);
        $this->assertContains('delete', $editorOwnedDraftActions);
        $this->assertContains('publish', $editorOwnedDraftActions);
        
        $editorPendingActions = $this->roleExtension->getContentActions($pendingReviewContent);
        $this->assertContains('view', $editorPendingActions);
        $this->assertContains('publish', $editorPendingActions);
        $this->assertContains('approve', $editorPendingActions);
        $this->assertContains('reject', $editorPendingActions);
        
        // Test with regular user
        $this->configureUserRole($this->regularUser);
        
        $userOwnedDraftActions = $this->roleExtension->getContentActions($ownedDraftContent);
        $this->assertContains('view', $userOwnedDraftActions);
        $this->assertContains('edit', $userOwnedDraftActions);
        $this->assertContains('delete', $userOwnedDraftActions);
        $this->assertContains('submit', $userOwnedDraftActions);
        
        $userDraftActions = $this->roleExtension->getContentActions($draftContent);
        $this->assertContains('view', $userDraftActions);
        $this->assertNotContains('edit', $userDraftActions);
        $this->assertNotContains('delete', $userDraftActions);
    }
    
    /**
     * Test get user role label function
     */
    public function testGetUserRoleLabel(): void
    {
        $this->assertEquals('ადმინისტრატორი', $this->roleExtension->getUserRoleLabel('ROLE_ADMIN'));
        $this->assertEquals('რედაქტორი', $this->roleExtension->getUserRoleLabel('ROLE_EDITOR'));
        $this->assertEquals('მიმომხილველი', $this->roleExtension->getUserRoleLabel('ROLE_REVIEWER'));
        $this->assertEquals('მომხმარებელი', $this->roleExtension->getUserRoleLabel('ROLE_USER'));
        $this->assertEquals('UNKNOWN_ROLE', $this->roleExtension->getUserRoleLabel('UNKNOWN_ROLE'));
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
     * Helper method to configure security to return specific user
     */
    private function configureUserRole(User $user): void
    {
        // Configure security to return current user
        $this->security->method('getUser')->willReturn($user);
        
        // Configure isGranted method to check roles
        $this->security->method('isGranted')
            ->willReturnCallback(function($role) use ($user) {
                return in_array($role, $user->getRoles());
            });
    }
    
    /**
     * Helper method to create mock content with specific state
     */
    private function createContent(ContentStatus $status, bool $isOwner, bool $isSubmitted): object
    {
        $content = $this->createMock(\stdClass::class);
        
        // Add getStatus method
        $content->method('getStatus')->willReturn($status);
        
        // Add isSubmitted method
        $content->method('isSubmitted')->willReturn($isSubmitted);
        
        // Add author/createdBy methods if content is owned by current user
        if ($isOwner) {
            $content->method('getAuthor')->willReturn($this->security->getUser());
        } else {
            $content->method('getAuthor')->willReturn($this->createUser(['ROLE_USER']));
        }
        
        return $content;
    }
}