<?php

namespace App\Trait;

use App\Entity\User;
use App\Enum\ContentStatus;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

trait ContentWorkflowTrait
{
    #[ORM\Column(type: Types::STRING, length: 20, enumType: ContentStatus::class)]
    private ContentStatus $status = ContentStatus::DRAFT;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $publishedAt = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $archivedAt = null;
    
    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $submittedForReviewAt = null;
    
    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $rejectedAt = null;
    
    #[ORM\ManyToOne]
    private ?User $approvedBy = null;
    
    #[ORM\ManyToOne]
    private ?User $rejectedBy = null;
    
    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $rejectionReason = null;
    
    #[ORM\Column(nullable: true)]
    private ?bool $isSubmitted = false;
    
    #[ORM\Column(nullable: true)]
    #[Assert\Type(type: "string", message: "სათაური უნდა იყოს ტექსტური მნიშვნელობა")]
    #[Assert\NotBlank(message: "სათაური აუცილებელია")]
    #[Assert\Length(
        min: 3,
        max: 255,
        minMessage: "სათაური უნდა შეიცავდეს მინიმუმ {{ limit }} სიმბოლოს",
        maxMessage: "სათაური უნდა შეიცავდეს მაქსიმუმ {{ limit }} სიმბოლოს"
    )]
    private ?string $title = null;
    
    #[ORM\Column(nullable: true)]
    #[Assert\Type(type: "string", message: "სათაური ქართულად უნდა იყოს ტექსტური მნიშვნელობა")]
    #[Assert\NotBlank(message: "სათაური ქართულად აუცილებელია")]
    #[Assert\Length(
        min: 3,
        max: 255,
        minMessage: "სათაური ქართულად უნდა შეიცავდეს მინიმუმ {{ limit }} სიმბოლოს",
        maxMessage: "სათაური ქართულად უნდა შეიცავდეს მაქსიმუმ {{ limit }} სიმბოლოს"
    )]
    private ?string $title_ka = null;
    
    #[ORM\Column(type: Types::TEXT, nullable: true)]
    #[Assert\Type(type: "string", message: "აღწერა უნდა იყოს ტექსტური მნიშვნელობა")]
    #[Assert\NotBlank(message: "აღწერა აუცილებელია")]
    #[Assert\Length(
        min: 10,
        minMessage: "აღწერა უნდა შეიცავდეს მინიმუმ {{ limit }} სიმბოლოს"
    )]
    private ?string $description = null;
    
    #[ORM\Column(type: Types::TEXT, nullable: true)]
    #[Assert\Type(type: "string", message: "აღწერა ქართულად უნდა იყოს ტექსტური მნიშვნელობა")]
    #[Assert\NotBlank(message: "აღწერა ქართულად აუცილებელია")]
    #[Assert\Length(
        min: 10,
        minMessage: "აღწერა ქართულად უნდა შეიცავდეს მინიმუმ {{ limit }} სიმბოლოს"
    )]
    private ?string $description_ka = null;

    public function getStatus(): ContentStatus
    {
        return $this->status;
    }

    public function setStatus(ContentStatus $status): static
    {
        $this->status = $status;

        // Set timestamp based on the status
        if ($status === ContentStatus::PUBLISHED && $this->publishedAt === null) {
            $this->publishedAt = new \DateTimeImmutable();
        } elseif ($status === ContentStatus::ARCHIVED && $this->archivedAt === null) {
            $this->archivedAt = new \DateTimeImmutable();
        } elseif ($status === ContentStatus::PENDING_REVIEW && $this->submittedForReviewAt === null) {
            $this->submittedForReviewAt = new \DateTimeImmutable();
            $this->isSubmitted = true;
        } elseif ($status === ContentStatus::REJECTED && $this->rejectedAt === null) {
            $this->rejectedAt = new \DateTimeImmutable();
        }

        return $this;
    }

    public function getPublishedAt(): ?\DateTimeImmutable
    {
        return $this->publishedAt;
    }

    public function setPublishedAt(?\DateTimeImmutable $publishedAt): static
    {
        $this->publishedAt = $publishedAt;
        return $this;
    }

    public function getArchivedAt(): ?\DateTimeImmutable
    {
        return $this->archivedAt;
    }

    public function setArchivedAt(?\DateTimeImmutable $archivedAt): static
    {
        $this->archivedAt = $archivedAt;
        return $this;
    }

    public function getSubmittedForReviewAt(): ?\DateTimeImmutable
    {
        return $this->submittedForReviewAt;
    }

    public function setSubmittedForReviewAt(?\DateTimeImmutable $submittedForReviewAt): static
    {
        $this->submittedForReviewAt = $submittedForReviewAt;
        return $this;
    }

    public function getRejectedAt(): ?\DateTimeImmutable
    {
        return $this->rejectedAt;
    }

    public function setRejectedAt(?\DateTimeImmutable $rejectedAt): static
    {
        $this->rejectedAt = $rejectedAt;
        return $this;
    }

    public function getRejectedBy(): ?User
    {
        return $this->rejectedBy;
    }

    public function setRejectedBy(?User $rejectedBy): static
    {
        $this->rejectedBy = $rejectedBy;
        return $this;
    }

    public function getRejectionReason(): ?string
    {
        return $this->rejectionReason;
    }

    public function setRejectionReason(?string $rejectionReason): static
    {
        $this->rejectionReason = $rejectionReason;
        return $this;
    }

    public function getIsSubmitted(): ?bool
    {
        return $this->isSubmitted;
    }

    public function setIsSubmitted(?bool $isSubmitted): static
    {
        $this->isSubmitted = $isSubmitted;
        return $this;
    }

    public function getApprovedBy(): ?User
    {
        return $this->approvedBy;
    }

    public function setApprovedBy(?User $approvedBy): static
    {
        $this->approvedBy = $approvedBy;
        return $this;
    }
    
    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function setTitle(?string $title): static
    {
        $this->title = $title;
        return $this;
    }
    
    public function getTitleKa(): ?string
    {
        return $this->title_ka;
    }

    public function setTitleKa(?string $title_ka): static
    {
        $this->title_ka = $title_ka;
        return $this;
    }
    
    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): static
    {
        $this->description = $description;
        return $this;
    }
    
    public function getDescriptionKa(): ?string
    {
        return $this->description_ka;
    }

    public function setDescriptionKa(?string $description_ka): static
    {
        $this->description_ka = $description_ka;
        return $this;
    }

    /**
     * Check if the content is in draft status
     */
    public function isDraft(): bool
    {
        return $this->status === ContentStatus::DRAFT;
    }

    /**
     * Check if the content is published
     */
    public function isPublished(): bool
    {
        return $this->status === ContentStatus::PUBLISHED;
    }

    /**
     * Check if the content is archived
     */
    public function isArchived(): bool
    {
        return $this->status === ContentStatus::ARCHIVED;
    }
    
    /**
     * Check if the content is pending review
     */
    public function isPendingReview(): bool
    {
        return $this->status === ContentStatus::PENDING_REVIEW;
    }
    
    /**
     * Check if the content was rejected
     */
    public function isRejected(): bool
    {
        return $this->status === ContentStatus::REJECTED;
    }
    
    /**
     * Submit content for review
     */
    public function submitForReview(?User $user = null): static
    {
        if ($this->isDraft()) {
            $this->setStatus(ContentStatus::PENDING_REVIEW);
            $this->setSubmittedForReviewAt(new \DateTimeImmutable());
            $this->setIsSubmitted(true);
        }
        
        return $this;
    }
    
    /**
     * Approve and publish content
     */
    public function approve(?User $approver = null): static
    {
        if ($this->isPendingReview()) {
            $this->setStatus(ContentStatus::PUBLISHED);
            $this->setPublishedAt(new \DateTimeImmutable());
            $this->setApprovedBy($approver);
        }
        
        return $this;
    }
    
    /**
     * Reject content
     */
    public function reject(?User $rejector = null, ?string $reason = null): static
    {
        if ($this->isPendingReview()) {
            $this->setStatus(ContentStatus::REJECTED);
            $this->setRejectedAt(new \DateTimeImmutable());
            $this->setRejectedBy($rejector);
            $this->setRejectionReason($reason);
        }
        
        return $this;
    }
    
    /**
     * Return rejected content to draft status
     */
    public function returnToDraft(): static
    {
        if ($this->isRejected() || $this->isPendingReview()) {
            $this->setStatus(ContentStatus::DRAFT);
            $this->setIsSubmitted(false);
        }
        
        return $this;
    }
    
    /**
     * Check if the content has reviews
     * This method needs to be implemented in classes using this trait
     */
    public function hasReviews(): bool
    {
        // By default, assume no reviews
        // Classes using this trait should override this method
        return false;
    }
    
    /**
     * Get required reviews count
     * Override this in your entity classes to set different requirements
     */
    public function getRequiredReviewsCount(): int
    {
        // Default is 1 review required
        return 1;
    }
}
