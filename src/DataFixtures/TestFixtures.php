<?php

namespace App\DataFixtures;

use App\Entity\Project;
use App\Entity\User;
use App\Enum\ContentStatus;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class TestFixtures extends Fixture
{
    private UserPasswordHasherInterface $passwordHasher;

    public function __construct(UserPasswordHasherInterface $passwordHasher)
    {
        $this->passwordHasher = $passwordHasher;
    }

    public function load(ObjectManager $manager): void
    {
        // Create test users
        $admin = $this->createUser($manager, 'admin', 'admin-test@example.com', ['ROLE_ADMIN']);
        $editor = $this->createUser($manager, 'editor', 'editor-test@example.com', ['ROLE_EDITOR']);
        $reviewer = $this->createUser($manager, 'reviewer', 'reviewer-test@example.com', ['ROLE_REVIEWER']);
        $user = $this->createUser($manager, 'user', 'user-test@example.com', ['ROLE_USER']);
        
        // Create test projects
        $this->createProject(
            $manager,
            'Test Project 1',
            'ტესტური პროექტი 1',
            'This is test project 1 content.',
            'ეს არის ტესტური პროექტი 1-ის შინაარსი.',
            'Summary of test project 1',
            'ტესტური პროექტი 1-ის მოკლე აღწერა',
            ContentStatus::PUBLISHED,
            $admin,
            true
        );
        
        $this->createProject(
            $manager,
            'Test Project 2',
            'ტესტური პროექტი 2',
            'This is test project 2 content.',
            'ეს არის ტესტური პროექტი 2-ის შინაარსი.',
            'Summary of test project 2',
            'ტესტური პროექტი 2-ის მოკლე აღწერა',
            ContentStatus::DRAFT,
            $editor,
            false
        );
        
        $this->createProject(
            $manager,
            'Test Project 3',
            'ტესტური პროექტი 3',
            'This is test project 3 content.',
            'ეს არის ტესტური პროექტი 3-ის შინაარსი.',
            'Summary of test project 3',
            'ტესტური პროექტი 3-ის მოკლე აღწერა',
            ContentStatus::PENDING_REVIEW,
            $editor,
            false
        );
        
        $this->createProject(
            $manager,
            'Test Project 4',
            'ტესტური პროექტი 4',
            'This is test project 4 content.',
            'ეს არის ტესტური პროექტი 4-ის შინაარსი.',
            'Summary of test project 4',
            'ტესტური პროექტი 4-ის მოკლე აღწერა',
            ContentStatus::PUBLISHED,
            $editor,
            true
        );
        
        $this->createProject(
            $manager,
            'Test Project 5',
            'ტესტური პროექტი 5',
            'This is test project 5 content.',
            'ეს არის ტესტური პროექტი 5-ის შინაარსი.',
            'Summary of test project 5',
            'ტესტური პროექტი 5-ის მოკლე აღწერა',
            ContentStatus::PUBLISHED,
            $editor,
            true
        );
        
        $manager->flush();
    }
    
    private function createUser(ObjectManager $manager, string $username, string $email, array $roles): User
    {
        $user = new User();
        // User entity doesn't have username field, use firstName/lastName instead
        $nameParts = explode(' ', $username, 2);
        $user->setFirstName($nameParts[0]);
        if (isset($nameParts[1])) {
            $user->setLastName($nameParts[1]);
        }
        $user->setEmail($email);
        $user->setRoles($roles);
        $user->setPassword($this->passwordHasher->hashPassword($user, 'password'));
        $user->setIsVerified(true);
        
        $manager->persist($user);
        
        return $user;
    }
    
    private function createProject(
        ObjectManager $manager,
        string $title,
        string $titleKa,
        string $content,
        string $contentKa,
        string $summary,
        string $summaryKa,
        ContentStatus $status,
        User $createdBy,
        bool $isPublished
    ): Project {
        $project = new Project();
        $project->setTitle($title);
        $project->setTitleKa($titleKa);
        $project->setContent($content);
        $project->setContentKa($contentKa);
        $project->setSummary($summary);
        $project->setSummaryKa($summaryKa);
        $project->setStatus($status);
        $project->setCreatedBy($createdBy);
        // Project doesn't have updateBy setter
        $project->setIsPublished($isPublished);
        
        $manager->persist($project);
        
        return $project;
    }
}