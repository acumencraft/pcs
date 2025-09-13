<?php

namespace App\Service;

use App\Entity\ContentVersion;
use App\Entity\User;
use App\Repository\ContentVersionRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\Serializer\SerializerInterface;

class ContentVersioningService
{
    private $entityManager;
    private $security;
    private $serializer;
    private $fileUploadService;
    private $notificationService;
    
    public function __construct(
        EntityManagerInterface $entityManager,
        Security $security,
        SerializerInterface $serializer,
        FileUploadService $fileUploadService,
        NotificationService $notificationService
    ) {
        $this->entityManager = $entityManager;
        $this->security = $security;
        $this->serializer = $serializer;
        $this->fileUploadService = $fileUploadService;
        $this->notificationService = $notificationService;
    }
    
    /**
     * Create a new version of a content entity
     *
     * @param object $content The content entity
     * @param string|null $changeDescription Description of changes
     * @param bool $isRestoredVersion Whether this is a restored version
     * @param User|null $user User creating the version (defaults to current user)
     * @return ContentVersion The created version
     * @throws \Exception If content has no ID
     */
    public function createVersion(
        object $content,
        ?string $changeDescription = null,
        bool $isRestoredVersion = false,
        ?User $user = null
    ): ContentVersion {
        if (!method_exists($content, 'getId') || !$content->getId()) {
            throw new \Exception('Cannot version content without an ID');
        }
        
        $contentId = $content->getId();
        $contentType = get_class($content);
        
        // Get current user if not provided
        if (!$user) {
            $user = $this->security->getUser();
            if (!$user instanceof User) {
                throw new \Exception('Cannot create version: no authenticated user');
            }
        }
        
        // Get repository
        $repository = $this->entityManager->getRepository(ContentVersion::class);
        
        // Determine version number
        $versionNumber = $repository->getNextVersionNumber($contentId, $contentType);
        
        // Serialize content data (excluding certain fields)
        $data = $this->serializeContent($content);
        
        // Create version
        $version = new ContentVersion();
        $version->setContentId($contentId);
        $version->setContentType($contentType);
        $version->setVersionNumber($versionNumber);
        $version->setData($data);
        $version->setCreatedBy($user);
        $version->setChangeDescription($changeDescription);
        $version->setIsRestoredVersion($isRestoredVersion);
        
        // Handle file snapshot if content has file(s)
        if (method_exists($content, 'getImageFilename') && $content->getImageFilename()) {
            $imageFilename = $content->getImageFilename();
            $snapshotFilename = $this->copyFileForVersioning($imageFilename, $contentType, $contentId, $versionNumber);
            $version->setFileSnapshot($snapshotFilename);
        }
        
        // Save version
        $this->entityManager->persist($version);
        $this->entityManager->flush();
        
        // Notify relevant users if it's not a restored version
        if (!$isRestoredVersion) {
            $this->notifyAboutNewVersion($content, $user, $versionNumber);
        }
        
        return $version;
    }
    
    /**
     * Restore a specific version of content
     *
     * @param ContentVersion $version The version to restore
     * @param string|null $restoreNote Note about the restoration
     * @param User|null $user User restoring the version (defaults to current user)
     * @return object The restored content entity
     * @throws \Exception If content cannot be found or restored
     */
    public function restoreVersion(
        ContentVersion $version,
        ?string $restoreNote = null,
        ?User $user = null
    ): object {
        // Get current user if not provided
        if (!$user) {
            $user = $this->security->getUser();
            if (!$user instanceof User) {
                throw new \Exception('Cannot restore version: no authenticated user');
            }
        }
        
        // Find the content entity
        $contentId = $version->getContentId();
        $contentType = $version->getContentType();
        
        $content = $this->entityManager->getRepository($contentType)->find($contentId);
        if (!$content) {
            throw new \Exception('Content entity not found');
        }
        
        // Get the data from the version
        $data = $version->getData();
        
        // Update the content entity with the version data
        $this->applyVersionDataToContent($content, $data);
        
        // If there's a file snapshot, restore it
        if ($version->getFileSnapshot()) {
            $this->restoreFileSnapshot($content, $version);
        }
        
        // Save the updated content
        $this->entityManager->flush();
        
        // Create a new version marking it as restored
        $changeDescription = $restoreNote ?? 'Restored from version ' . $version->getVersionNumber();
        $this->createVersion($content, $changeDescription, true, $user);
        
        return $content;
    }
    
    /**
     * Get all versions of a content entity
     *
     * @param object $content The content entity
     * @return ContentVersion[] Array of versions
     */
    public function getVersions(object $content): array
    {
        if (!method_exists($content, 'getId') || !$content->getId()) {
            return [];
        }
        
        $contentId = $content->getId();
        $contentType = get_class($content);
        
        $repository = $this->entityManager->getRepository(ContentVersion::class);
        return $repository->findVersions($contentId, $contentType);
    }
    
    /**
     * Get the latest version of a content entity
     *
     * @param object $content The content entity
     * @return ContentVersion|null The latest version or null
     */
    public function getLatestVersion(object $content): ?ContentVersion
    {
        if (!method_exists($content, 'getId') || !$content->getId()) {
            return null;
        }
        
        $contentId = $content->getId();
        $contentType = get_class($content);
        
        $repository = $this->entityManager->getRepository(ContentVersion::class);
        return $repository->findLatestVersion($contentId, $contentType);
    }
    
    /**
     * Compare two versions of content
     *
     * @param ContentVersion $version1 First version
     * @param ContentVersion $version2 Second version
     * @return array Differences between versions
     */
    public function compareVersions(ContentVersion $version1, ContentVersion $version2): array
    {
        $data1 = $version1->getData();
        $data2 = $version2->getData();
        
        $differences = [];
        
        // Compare all fields in data1
        foreach ($data1 as $field => $value1) {
            if (!isset($data2[$field])) {
                $differences[$field] = [
                    'type' => 'removed',
                    'old' => $value1,
                    'new' => null
                ];
                continue;
            }
            
            $value2 = $data2[$field];
            
            // Skip if values are identical
            if ($value1 === $value2) {
                continue;
            }
            
            $differences[$field] = [
                'type' => 'changed',
                'old' => $value1,
                'new' => $value2
            ];
        }
        
        // Check for new fields in data2
        foreach ($data2 as $field => $value2) {
            if (!isset($data1[$field])) {
                $differences[$field] = [
                    'type' => 'added',
                    'old' => null,
                    'new' => $value2
                ];
            }
        }
        
        return $differences;
    }
    
    /**
     * Serialize content for versioning
     *
     * @param object $content The content entity
     * @return array Serialized content data
     */
    private function serializeContent(object $content): array
    {
        // Create a context to exclude certain fields
        $context = [
            'ignored_attributes' => ['id', 'reviews', 'createdAt', 'updatedAt', 'approvedBy']
        ];
        
        // Serialize to JSON then decode back to array
        $json = $this->serializer->serialize($content, 'json', $context);
        return json_decode($json, true);
    }
    
    /**
     * Apply version data to content entity
     *
     * @param object $content The content entity to update
     * @param array $data The version data
     * @return void
     */
    private function applyVersionDataToContent(object $content, array $data): void
    {
        foreach ($data as $property => $value) {
            $setter = 'set' . ucfirst($property);
            
            // Skip if setter doesn't exist
            if (!method_exists($content, $setter)) {
                continue;
            }
            
            $content->$setter($value);
        }
    }
    
    /**
     * Copy a file for versioning
     *
     * @param string $filename The filename to copy
     * @param string $contentType The content type
     * @param int $contentId The content ID
     * @param int $versionNumber The version number
     * @return string|null The new filename or null
     */
    private function copyFileForVersioning(
        string $filename,
        string $contentType,
        int $contentId,
        int $versionNumber
    ): ?string {
        // Determine source and target subdirectories
        $sourceSubdir = $this->getContentTypeFolder($contentType);
        $targetSubdir = 'versions/' . $contentId;
        
        // Create a unique filename for the version
        $filenameParts = pathinfo($filename);
        $versionedFilename = $filenameParts['filename'] . '-v' . $versionNumber;
        if (isset($filenameParts['extension'])) {
            $versionedFilename .= '.' . $filenameParts['extension'];
        }
        
        // Copy the file
        $newFilename = $this->fileUploadService->copyFile(
            $filename,
            $sourceSubdir,
            $targetSubdir
        );
        
        return $newFilename ? $targetSubdir . '/' . $newFilename : null;
    }
    
    /**
     * Restore a file snapshot to content
     *
     * @param object $content The content entity
     * @param ContentVersion $version The version with file snapshot
     * @return void
     */
    private function restoreFileSnapshot(object $content, ContentVersion $version): void
    {
        if (!method_exists($content, 'setImageFilename')) {
            return;
        }
        
        $snapshotPath = $version->getFileSnapshot();
        if (!$snapshotPath) {
            return;
        }
        
        // Extract filename from snapshot path
        $filename = basename($snapshotPath);
        
        // Determine target subdirectory
        $contentType = get_class($content);
        $targetSubdir = $this->getContentTypeFolder($contentType);
        
        // Copy the snapshot file back to the content location
        $restoredFilename = $this->fileUploadService->copyFile(
            $filename,
            dirname($snapshotPath),
            $targetSubdir
        );
        
        if ($restoredFilename) {
            $content->setImageFilename($restoredFilename);
        }
    }
    
    /**
     * Get the folder name for a content type
     *
     * @param string $contentType The content type class name
     * @return string The folder name
     */
    private function getContentTypeFolder(string $contentType): string
    {
        $parts = explode('\\', $contentType);
        $className = end($parts);
        return strtolower($className) . 's';
    }
    
    /**
     * Notify relevant users about a new version
     *
     * @param object $content The content entity
     * @param User $editor The user who created the version
     * @param int $versionNumber The version number
     * @return void
     */
    private function notifyAboutNewVersion(object $content, User $editor, int $versionNumber): void
    {
        // Get users to notify (e.g., reviewers, editors, etc.)
        $usersToNotify = [];
        
        // If content has an author, add them
        if (method_exists($content, 'getAuthor') && $content->getAuthor() instanceof User) {
            $usersToNotify[] = $content->getAuthor();
        }
        
        // Add reviewers if content has reviews
        if (method_exists($content, 'getReviews')) {
            $reviews = $content->getReviews();
            foreach ($reviews as $review) {
                if ($review->getReviewer() instanceof User) {
                    $usersToNotify[] = $review->getReviewer();
                }
            }
        }
        
        // If there are users to notify, send notifications
        if (!empty($usersToNotify)) {
            $this->notificationService->notifyNewVersion($content, $editor, $versionNumber, $usersToNotify);
        }
    }
}