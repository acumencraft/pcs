<?php

namespace App\Entity;

use App\Repository\ContentVersionRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ContentVersionRepository::class)]
#[ORM\HasLifecycleCallbacks]
class ContentVersion
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    private ?int $contentId = null;

    #[ORM\Column(length: 255)]
    private ?string $contentType = null;

    #[ORM\Column]
    private ?int $versionNumber = null;

    #[ORM\Column(type: Types::JSON)]
    private array $data = [];

    #[ORM\Column]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?User $createdBy = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $changeDescription = null;

    #[ORM\Column]
    private ?bool $isRestoredVersion = false;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $fileSnapshot = null;

    #[ORM\PrePersist]
    public function setCreatedAtValue(): void
    {
        $this->createdAt = new \DateTimeImmutable();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getContentId(): ?int
    {
        return $this->contentId;
    }

    public function setContentId(int $contentId): static
    {
        $this->contentId = $contentId;
        return $this;
    }

    public function getContentType(): ?string
    {
        return $this->contentType;
    }

    public function setContentType(string $contentType): static
    {
        $this->contentType = $contentType;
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

    public function getData(): array
    {
        return $this->data;
    }

    public function setData(array $data): static
    {
        $this->data = $data;
        return $this;
    }

    public function getCreatedAt(): ?\DateTimeImmutable
    {
        return $this->createdAt;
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

    public function getChangeDescription(): ?string
    {
        return $this->changeDescription;
    }

    public function setChangeDescription(?string $changeDescription): static
    {
        $this->changeDescription = $changeDescription;
        return $this;
    }

    public function isRestoredVersion(): ?bool
    {
        return $this->isRestoredVersion;
    }

    public function setIsRestoredVersion(bool $isRestoredVersion): static
    {
        $this->isRestoredVersion = $isRestoredVersion;
        return $this;
    }

    public function getFileSnapshot(): ?string
    {
        return $this->fileSnapshot;
    }

    public function setFileSnapshot(?string $fileSnapshot): static
    {
        $this->fileSnapshot = $fileSnapshot;
        return $this;
    }
}