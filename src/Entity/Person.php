<?php

namespace App\Entity;

use App\Repository\PersonRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: PersonRepository::class)]
#[ORM\Table(name: '`persons`')]
#[ORM\HasLifecycleCallbacks]
class Person
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 100)]
    #[Assert\NotBlank(message: "სახელი აუცილებელია")]
    #[Assert\Length(
        min: 2,
        max: 100,
        minMessage: "სახელი უნდა შეიცავდეს მინიმუმ {{ limit }} სიმბოლოს",
        maxMessage: "სახელი უნდა შეიცავდეს მაქსიმუმ {{ limit }} სიმბოლოს"
    )]
    private ?string $name = null;

    #[ORM\Column(length: 100)]
    #[Assert\NotBlank(message: "სახელი ქართულად აუცილებელია")]
    #[Assert\Length(
        min: 2,
        max: 100,
        minMessage: "სახელი ქართულად უნდა შეიცავდეს მინიმუმ {{ limit }} სიმბოლოს",
        maxMessage: "სახელი ქართულად უნდა შეიცავდეს მაქსიმუმ {{ limit }} სიმბოლოს"
    )]
    private ?string $name_ka = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    #[Assert\Type(type: "string", message: "აღწერა უნდა იყოს ტექსტური მნიშვნელობა")]
    #[Assert\Length(
        min: 10,
        minMessage: "აღწერა უნდა შეიცავდეს მინიმუმ {{ limit }} სიმბოლოს"
    )]
    private ?string $description = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    #[Assert\Type(type: "string", message: "აღწერა ქართულად უნდა იყოს ტექსტური მნიშვნელობა")]
    #[Assert\Length(
        min: 10,
        minMessage: "აღწერა ქართულად უნდა შეიცავდეს მინიმუმ {{ limit }} სიმბოლოს"
    )]
    private ?string $description_ka = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $imageFilename = null;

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

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = $name;

        return $this;
    }

    public function getNameKa(): ?string
    {
        return $this->name_ka;
    }

    public function setNameKa(string $name_ka): static
    {
        $this->name_ka = $name_ka;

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

    public function getImageFilename(): ?string
    {
        return $this->imageFilename;
    }

    public function setImageFilename(?string $imageFilename): static
    {
        $this->imageFilename = $imageFilename;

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
