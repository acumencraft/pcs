<?php

namespace App\Entity;

use App\Enum\ContentStatus;
use App\Repository\ProjectRepository;
use App\Trait\ContentWorkflowTrait;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: ProjectRepository::class)]
#[ORM\HasLifecycleCallbacks]
class Project implements ContentVersionInterface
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
    private ?string $summary = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $summary_ka = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $imageFilename = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $category = null;
    
    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $goals = null;
    
    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $goals_ka = null;
    
    #[ORM\OneToMany(mappedBy: 'project', targetEntity: ProjectAttachment::class, orphanRemoval: true)]
    private Collection $attachments;

    #[ORM\Column]
    private ?int $versionNumber = 1;
    
    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $lastVersionedAt = null;
    
    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $results = null;
    
    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $results_ka = null;
    
    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $timeline = null;
    
    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $timeline_ka = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $category_ka = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $startDate = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $endDate = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $budget = null;
    
    #[ORM\Column(length: 255, nullable: true)]
    private ?string $budget_ka = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $fundingSource = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $fundingSource_ka = null;
    
    #[ORM\Column(length: 255, nullable: true)]
    private ?string $funder = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $funderKa = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $partners = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $partners_ka = null;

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
        $this->attachments = new ArrayCollection();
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

    public function getSummary(): ?string
    {
        return $this->summary;
    }

    public function setSummary(?string $summary): static
    {
        $this->summary = $summary;

        return $this;
    }

    public function getSummaryKa(): ?string
    {
        return $this->summary_ka;
    }

    public function setSummaryKa(?string $summary_ka): static
    {
        $this->summary_ka = $summary_ka;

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
    
    public function getGoals(): ?string
    {
        return $this->goals;
    }

    public function setGoals(?string $goals): static
    {
        $this->goals = $goals;

        return $this;
    }
    
    public function getGoalsKa(): ?string
    {
        return $this->goals_ka;
    }

    public function setGoalsKa(?string $goals_ka): static
    {
        $this->goals_ka = $goals_ka;

        return $this;
    }
    
    public function getResults(): ?string
    {
        return $this->results;
    }

    public function setResults(?string $results): static
    {
        $this->results = $results;

        return $this;
    }
    
    public function getResultsKa(): ?string
    {
        return $this->results_ka;
    }

    public function setResultsKa(?string $results_ka): static
    {
        $this->results_ka = $results_ka;

        return $this;
    }
    
    public function getTimeline(): ?string
    {
        return $this->timeline;
    }

    public function setTimeline(?string $timeline): static
    {
        $this->timeline = $timeline;

        return $this;
    }
    
    public function getTimelineKa(): ?string
    {
        return $this->timeline_ka;
    }

    public function setTimelineKa(?string $timeline_ka): static
    {
        $this->timeline_ka = $timeline_ka;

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
    
    public function getBudget(): ?string
    {
        return $this->budget;
    }

    public function setBudget(?string $budget): static
    {
        $this->budget = $budget;

        return $this;
    }
    
    public function getBudgetKa(): ?string
    {
        return $this->budget_ka;
    }

    public function setBudgetKa(?string $budget_ka): static
    {
        $this->budget_ka = $budget_ka;

        return $this;
    }

    public function getFundingSource(): ?string
    {
        return $this->fundingSource;
    }

    public function setFundingSource(?string $fundingSource): static
    {
        $this->fundingSource = $fundingSource;

        return $this;
    }

    public function getFundingSourceKa(): ?string
    {
        return $this->fundingSource_ka;
    }

    public function setFundingSourceKa(?string $fundingSource_ka): static
    {
        $this->fundingSource_ka = $fundingSource_ka;

        return $this;
    }

    public function getFunder(): ?string
    {
        return $this->funder;
    }

    public function setFunder(?string $funder): static
    {
        $this->funder = $funder;

        return $this;
    }

    public function getFunderKa(): ?string
    {
        return $this->funderKa;
    }

    public function setFunderKa(?string $funderKa): static
    {
        $this->funderKa = $funderKa;

        return $this;
    }

    public function getPartners(): ?string
    {
        return $this->partners;
    }

    public function setPartners(?string $partners): static
    {
        $this->partners = $partners;

        return $this;
    }

    public function getPartnersKa(): ?string
    {
        return $this->partners_ka;
    }

    public function setPartnersKa(?string $partners_ka): static
    {
        $this->partners_ka = $partners_ka;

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
    
    /**
     * Alias for getCreatedBy to maintain consistency with other entities
     */
    public function getAuthor(): ?User
    {
        return $this->getCreatedBy();
    }
    
    /**
     * Alias for setCreatedBy to maintain consistency with other entities
     */
    public function setAuthor(?User $author): static
    {
        return $this->setCreatedBy($author);
    }

    /**
     * @return Collection<int, ProjectAttachment>
     */
    public function getAttachments(): Collection
    {
        return $this->attachments;
    }

    public function addAttachment(ProjectAttachment $attachment): static
    {
        if (!$this->attachments->contains($attachment)) {
            $this->attachments->add($attachment);
            $attachment->setProject($this);
        }

        return $this;
    }

    public function removeAttachment(ProjectAttachment $attachment): static
    {
        if ($this->attachments->removeElement($attachment)) {
            // set the owning side to null (unless already changed)
            if ($attachment->getProject() === $this) {
                $attachment->setProject(null);
            }
        }

        return $this;
    }

    public function getVersionNumber(): ?int
    {
        return $this->versionNumber;
    }

    public function setVersionNumber(int $versionNumber): static
    {
        $this->versionNumber = $versionNumber;
        return $this;
    }

    public function incrementVersionNumber(): static
    {
        $this->versionNumber++;
        $this->lastVersionedAt = new \DateTimeImmutable();
        return $this;
    }

    public function getLastVersionedAt(): ?\DateTimeImmutable
    {
        return $this->lastVersionedAt;
    }

    public function setLastVersionedAt(?\DateTimeImmutable $lastVersionedAt): static
    {
        $this->lastVersionedAt = $lastVersionedAt;
        return $this;
    }
}
