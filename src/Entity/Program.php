<?php

namespace App\Entity;

use App\Enum\ContentStatus;
use App\Repository\ProgramRepository;
use App\Trait\ContentWorkflowTrait;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: ProgramRepository::class)]
#[ORM\HasLifecycleCallbacks]
class Program
{
    use ContentWorkflowTrait;
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank]
    private ?string $title = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank]
    private ?string $title_ka = null;

    #[ORM\Column(type: Types::TEXT)]
    #[Assert\NotBlank]
    private ?string $content = null;

    #[ORM\Column(type: Types::TEXT)]
    #[Assert\NotBlank]
    private ?string $content_ka = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $shortDescription = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $shortDescription_ka = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $imageFilename = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $category = null;
    
    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $objectives = null;
    
    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $objectives_ka = null;
    
    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $structure = null;
    
    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $structure_ka = null;
    
    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $benefits = null;
    
    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $benefits_ka = null;
    
    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $eligibility = null;
    
    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $eligibility_ka = null;
    
    #[ORM\Column(length: 255, nullable: true)]
    private ?string $duration = null;
    
    #[ORM\Column(length: 255, nullable: true)]
    private ?string $duration_ka = null;
    
    #[ORM\Column(length: 255, nullable: true)]
    private ?string $location = null;
    
    #[ORM\Column(length: 255, nullable: true)]
    private ?string $location_ka = null;
    
    #[ORM\Column(length: 255, nullable: true)]
    private ?string $capacity = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $cost = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $contactInfo = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $category_ka = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $startDate = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $endDate = null;

    #[ORM\Column]
    private ?bool $isPublished = false;

    #[ORM\Column]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $updatedAt = null;

    #[ORM\Column(options: ["default" => false])]
    private ?bool $isSubmitted = false;
    
    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $submittedAt = null;

    #[ORM\ManyToOne]
    private ?User $createdBy = null;

    public function __construct()
    {
        $this->createdAt = new \DateTimeImmutable();
    }

    #[ORM\PreUpdate]
    public function setUpdatedAtValue(): void
    {
        $this->updatedAt = new \DateTimeImmutable();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function setTitle(string $title): static
    {
        $this->title = $title;

        return $this;
    }

    public function getTitleKa(): ?string
    {
        return $this->title_ka;
    }

    public function setTitleKa(string $title_ka): static
    {
        $this->title_ka = $title_ka;

        return $this;
    }

    public function getContent(): ?string
    {
        return $this->content;
    }

    public function setContent(string $content): static
    {
        $this->content = $content;

        return $this;
    }

    public function getContentKa(): ?string
    {
        return $this->content_ka;
    }

    public function setContentKa(string $content_ka): static
    {
        $this->content_ka = $content_ka;

        return $this;
    }

    public function getShortDescription(): ?string
    {
        return $this->shortDescription;
    }

    public function setShortDescription(?string $shortDescription): static
    {
        $this->shortDescription = $shortDescription;

        return $this;
    }

    public function getShortDescriptionKa(): ?string
    {
        return $this->shortDescription_ka;
    }

    public function setShortDescriptionKa(?string $shortDescription_ka): static
    {
        $this->shortDescription_ka = $shortDescription_ka;

        return $this;
    }

    public function getImageFilename(): ?string
    {
        return $this->imageFilename;
    }

    public function setImageFilename(?string $imageFilename): static
    {
        $this->imageFilename = $imageFilename;

        return $this;
    }

    public function getCategory(): ?string
    {
        return $this->category;
    }

    public function setCategory(?string $category): static
    {
        $this->category = $category;

        return $this;
    }

    public function getCategoryKa(): ?string
    {
        return $this->category_ka;
    }

    public function setCategoryKa(?string $category_ka): static
    {
        $this->category_ka = $category_ka;

        return $this;
    }
    
    public function getObjectives(): ?string
    {
        return $this->objectives;
    }

    public function setObjectives(?string $objectives): static
    {
        $this->objectives = $objectives;

        return $this;
    }
    
    public function getObjectivesKa(): ?string
    {
        return $this->objectives_ka;
    }

    public function setObjectivesKa(?string $objectives_ka): static
    {
        $this->objectives_ka = $objectives_ka;

        return $this;
    }
    
    public function getStructure(): ?string
    {
        return $this->structure;
    }

    public function setStructure(?string $structure): static
    {
        $this->structure = $structure;

        return $this;
    }
    
    public function getStructureKa(): ?string
    {
        return $this->structure_ka;
    }

    public function setStructureKa(?string $structure_ka): static
    {
        $this->structure_ka = $structure_ka;

        return $this;
    }

    public function getStartDate(): ?\DateTimeImmutable
    {
        return $this->startDate;
    }

    public function setStartDate(?\DateTimeImmutable $startDate): static
    {
        $this->startDate = $startDate;

        return $this;
    }

    public function getEndDate(): ?\DateTimeImmutable
    {
        return $this->endDate;
    }

    public function setEndDate(?\DateTimeImmutable $endDate): static
    {
        $this->endDate = $endDate;

        return $this;
    }

    public function isPublished(): ?bool
    {
        return $this->isPublished;
    }

    public function setIsPublished(bool $isPublished): static
    {
        $this->isPublished = $isPublished;

        return $this;
    }

    public function getCreatedAt(): ?\DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function setCreatedAt(\DateTimeImmutable $createdAt): static
    {
        $this->createdAt = $createdAt;

        return $this;
    }

    public function getUpdatedAt(): ?\DateTimeImmutable
    {
        return $this->updatedAt;
    }

    public function setUpdatedAt(?\DateTimeImmutable $updatedAt): static
    {
        $this->updatedAt = $updatedAt;

        return $this;
    }

    public function isSubmitted(): ?bool
    {
        return $this->isSubmitted;
    }

    public function setIsSubmitted(bool $isSubmitted): static
    {
        $this->isSubmitted = $isSubmitted;
        
        if ($isSubmitted && $this->submittedAt === null) {
            $this->submittedAt = new \DateTimeImmutable();
        }

        return $this;
    }

    public function getSubmittedAt(): ?\DateTimeImmutable
    {
        return $this->submittedAt;
    }

    public function setSubmittedAt(?\DateTimeImmutable $submittedAt): static
    {
        $this->submittedAt = $submittedAt;

        return $this;
    }

    public function getCreatedBy(): ?User
    {
        return $this->createdBy;
    }

    public function setCreatedBy(?User $createdBy): static
    {
        $this->createdBy = $createdBy;

        return $this;
    }
    
    public function getBenefits(): ?string
    {
        return $this->benefits;
    }

    public function setBenefits(?string $benefits): static
    {
        $this->benefits = $benefits;

        return $this;
    }

    public function getBenefitsKa(): ?string
    {
        return $this->benefits_ka;
    }

    public function setBenefitsKa(?string $benefits_ka): static
    {
        $this->benefits_ka = $benefits_ka;

        return $this;
    }

    public function getEligibility(): ?string
    {
        return $this->eligibility;
    }

    public function setEligibility(?string $eligibility): static
    {
        $this->eligibility = $eligibility;

        return $this;
    }

    public function getEligibilityKa(): ?string
    {
        return $this->eligibility_ka;
    }

    public function setEligibilityKa(?string $eligibility_ka): static
    {
        $this->eligibility_ka = $eligibility_ka;

        return $this;
    }

    public function getDuration(): ?string
    {
        return $this->duration;
    }

    public function setDuration(?string $duration): static
    {
        $this->duration = $duration;

        return $this;
    }

    public function getDurationKa(): ?string
    {
        return $this->duration_ka;
    }

    public function setDurationKa(?string $duration_ka): static
    {
        $this->duration_ka = $duration_ka;

        return $this;
    }

    public function getLocation(): ?string
    {
        return $this->location;
    }

    public function setLocation(?string $location): static
    {
        $this->location = $location;

        return $this;
    }

    public function getLocationKa(): ?string
    {
        return $this->location_ka;
    }

    public function setLocationKa(?string $location_ka): static
    {
        $this->location_ka = $location_ka;

        return $this;
    }

    public function getCapacity(): ?string
    {
        return $this->capacity;
    }

    public function setCapacity(?string $capacity): static
    {
        $this->capacity = $capacity;

        return $this;
    }

    public function getCost(): ?string
    {
        return $this->cost;
    }

    public function setCost(?string $cost): static
    {
        $this->cost = $cost;

        return $this;
    }

    public function getContactInfo(): ?string
    {
        return $this->contactInfo;
    }

    public function setContactInfo(?string $contactInfo): static
    {
        $this->contactInfo = $contactInfo;

        return $this;
    }
}
