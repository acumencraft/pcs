<?php

namespace App\DataFixtures;

use App\Entity\Project;
use App\Entity\Review;
use App\Entity\User;
use App\Enum\ContentStatus;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    private UserPasswordHasherInterface $passwordHasher;

    public function __construct(UserPasswordHasherInterface $passwordHasher)
    {
        $this->passwordHasher = $passwordHasher;
    }

    public function load(ObjectManager $manager): void
    {
        // Create users with different roles
        $admin = $this->createUser(
            $manager,
            'admin@example.com',
            'ადმინისტრატორი',
            'ადმინისტრატორი',
            'Admin',
            'User',
            ['ROLE_ADMIN', 'ROLE_EDITOR', 'ROLE_REVIEWER', 'ROLE_USER']
        );

        $editor = $this->createUser(
            $manager,
            'editor@example.com',
            'რედაქტორი',
            'რედაქტორი',
            'Editor',
            'User',
            ['ROLE_EDITOR', 'ROLE_REVIEWER', 'ROLE_USER']
        );

        $reviewer = $this->createUser(
            $manager,
            'reviewer@example.com',
            'მიმომხილველი',
            'მიმომხილველი',
            'Reviewer',
            'User',
            ['ROLE_REVIEWER', 'ROLE_USER']
        );

        $user = $this->createUser(
            $manager,
            'user@example.com',
            'ჩვეულებრივი',
            'მომხმარებელი',
            'Regular',
            'User',
            ['ROLE_USER']
        );

        // Create projects with different statuses
        // 1. Draft project created by regular user
        $draftProject = $this->createProject(
            $manager,
            $user,
            'Test Draft Project',
            'ტესტური დრაფტ პროექტი',
            'This is a test draft project created by a regular user',
            'ეს არის ტესტური დრაფტ პროექტი, შექმნილი ჩვეულებრივი მომხმარებლის მიერ',
            ContentStatus::DRAFT
        );

        // 2. Submitted project created by regular user
        $submittedProject = $this->createProject(
            $manager,
            $user,
            'Test Submitted Project',
            'ტესტური წარდგენილი პროექტი',
            'This is a test project submitted for review',
            'ეს არის ტესტური პროექტი, წარდგენილი დასამოწმებლად',
            ContentStatus::PENDING_REVIEW
        );
        $submittedProject->setIsSubmitted(true);
        $submittedProject->setSubmittedForReviewAt(new \DateTimeImmutable());

        // 3. Published project created by editor
        $publishedProject = $this->createProject(
            $manager,
            $editor,
            'Test Published Project',
            'ტესტური გამოქვეყნებული პროექტი',
            'This is a test published project created by an editor',
            'ეს არის ტესტური გამოქვეყნებული პროექტი, შექმნილი რედაქტორის მიერ',
            ContentStatus::PUBLISHED
        );
        $publishedProject->setPublishedAt(new \DateTimeImmutable());
        $publishedProject->setApprovedBy($admin);

        // 4. Archived project
        $archivedProject = $this->createProject(
            $manager,
            $editor,
            'Test Archived Project',
            'ტესტური დაარქივებული პროექტი',
            'This is a test archived project',
            'ეს არის ტესტური დაარქივებული პროექტი',
            ContentStatus::ARCHIVED
        );
        $archivedProject->setArchivedAt(new \DateTimeImmutable());

        // 5. Rejected project
        $rejectedProject = $this->createProject(
            $manager,
            $user,
            'Test Rejected Project',
            'ტესტური უარყოფილი პროექტი',
            'This is a test rejected project',
            'ეს არის ტესტური უარყოფილი პროექტი',
            ContentStatus::REJECTED
        );
        $rejectedProject->setRejectedAt(new \DateTimeImmutable());
        $rejectedProject->setRejectedBy($editor);
        $rejectedProject->setRejectionReason('The project does not meet our criteria');

        // 6. Draft project by editor
        $editorDraftProject = $this->createProject(
            $manager,
            $editor,
            'Editor Draft Project',
            'რედაქტორის დრაფტ პროექტი',
            'This is a draft project created by an editor',
            'ეს არის დრაფტ პროექტი, შექმნილი რედაქტორის მიერ',
            ContentStatus::DRAFT
        );

        // 7. Reviewer's draft project
        $reviewerDraftProject = $this->createProject(
            $manager,
            $reviewer,
            'Reviewer Draft Project',
            'მიმომხილველის დრაფტ პროექტი',
            'This is a draft project created by a reviewer',
            'ეს არის დრაფტ პროექტი, შექმნილი მიმომხილველის მიერ',
            ContentStatus::DRAFT
        );

        // First flush to get IDs for projects
        $manager->flush();

        // Create some reviews
        $this->createReview(
            $manager,
            $submittedProject,
            $reviewer,
            'The project needs some improvements before approval',
            false
        );

        $this->createReview(
            $manager,
            $publishedProject,
            $reviewer,
            'The project meets all criteria and can be published',
            true
        );

        // Final flush
        $manager->flush();
    }

    private function createUser(
        ObjectManager $manager,
        string $email,
        string $firstNameKa,
        string $lastNameKa,
        string $firstName,
        string $lastName,
        array $roles
    ): User {
        $user = new User();
        $user->setEmail($email);
        $user->setPassword($this->passwordHasher->hashPassword($user, 'password'));
        $user->setFirstName($firstName);
        $user->setLastName($lastName);
        $user->setFirstNameKa($firstNameKa);
        $user->setLastNameKa($lastNameKa);
        $user->setRoles($roles);
        $user->setIsVerified(true);

        $manager->persist($user);
        return $user;
    }

    private function createProject(
        ObjectManager $manager,
        User $createdBy,
        string $title,
        string $titleKa,
        string $content,
        string $contentKa,
        ContentStatus $status
    ): Project {
        $project = new Project();
        $project->setTitle($title);
        $project->setTitleKa($titleKa);
        $project->setContent($content);
        $project->setContentKa($contentKa);
        $project->setCreatedBy($createdBy);
        $project->setStatus($status);

        $manager->persist($project);
        return $project;
    }

    private function createReview(
        ObjectManager $manager,
        Project $project,
        User $reviewer,
        string $comment,
        bool $approved
    ): Review {
        // Project ID is now available because we've flushed projects before creating reviews
        $review = new Review();
        $review->setContentType('project');
        $review->setContentId($project->getId());
        $review->setContentClass(Project::class);
        $review->setReviewer($reviewer);
        $review->setComment($comment);
        $review->setApproved($approved);
        // createdAt is set automatically via lifecycle callback
        $review->setCreatedBy($reviewer);
        // Set completedAt for completed reviews
        if ($approved) {
            $review->setCompletedAt(new \DateTimeImmutable());
        }

        $manager->persist($review);
        return $review;
    }
}
