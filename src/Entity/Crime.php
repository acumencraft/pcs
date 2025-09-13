<?php

namespace App\Entity;

use App\Repository\CrimeRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: CrimeRepository::class)]
#[ORM\Table(name: '`crimes`')]
#[ORM\HasLifecycleCallbacks]
class Crime
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 150)]
    #[Assert\NotBlank(message: "სათაური აუცილებელია")]
    #[Assert\Length(
        min: 3,
        max: 150,
        minMessage: "სათაური უნდა შეიცავდეს მინიმუმ {{ limit }} სიმბოლოს",
        maxMessage: "სათაური უნდა შეიცავდეს მაქსიმუმ {{ limit }} სიმბოლოს"
    )]
    private ?string $title = null;

    #[ORM\Column(length: 150)]
    #[Assert\NotBlank(message: "სათაური ქართულად აუცილებელია")]
    #[Assert\Length(
        min: 3,
        max: 150,
        minMessage: "სათაური ქართულად უნდა შეიცავდეს მინიმუმ {{ limit }} სიმბოლოს",
        maxMessage: "სათაური ქართულად უნდა შეიცავდეს მაქსიმუმ {{ limit }} სიმბოლოს"
    )]
    private ?string $title_ka = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    #[Assert\Type(type: "string", message: "კონტენტი უნდა იყოს ტექსტური მნიშვნელობა")]
    #[Assert\Length(
        min: 10,
        minMessage: "კონტენტი უნდა შეიცავდეს მინიმუმ {{ limit }} სიმბოლოს"
    )]
    private ?string $content = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    #[Assert\Type(type: "string", message: "კონტენტი ქართულად უნდა იყოს ტექსტური მნიშვნელობა")]
    #[Assert\Length(
        min: 10,
        minMessage: "კონტენტი ქართულად უნდა შეიცავდეს მინიმუმ {{ limit }} სიმბოლოს"
    )]
    private ?string $content_ka = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $imageFilename = null;

    #[ORM\Column(length: 50, nullable: true)]
    #[Assert\Length(
        max: 50,
        maxMessage: "კატეგორიის სახელი უნდა შეიცავდეს მაქსიმუმ {{ limit }} სიმბოლოს"
    )]
    private ?string $category = null;

    #[ORM\Column(length: 50, nullable: true)]
    #[Assert\Length(
        max: 50,
        maxMessage: "კატეგორიის სახელი ქართულად უნდა შეიცავდეს მაქსიმუმ {{ limit }} სიმბოლოს"
    )]
    private ?string $category_ka = null;

    #[ORM\Column]
    private ?bool $isPublished = false;

    #[ORM\Column]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $updatedAt = null;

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

    public function setContent(?string $content): static
    {
        $this->content = $content;

        return $this;
    }

    public function getContentKa(): ?string
    {
        return $this->content_ka;
    }

    public function setContentKa(?string $content_ka): static
    {
        $this->content_ka = $content_ka;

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
}
