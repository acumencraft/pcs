<?php

namespace App\Entity;

/**
 * Interface for entities that support content versioning
 */
interface ContentVersionInterface
{
    /**
     * Get the version number of the content
     *
     * @return int|null
     */
    public function getVersionNumber(): ?int;
    
    /**
     * Set the version number of the content
     *
     * @param int $versionNumber
     * @return self
     */
    public function setVersionNumber(int $versionNumber): self;
    
    /**
     * Get the unique identifier of the content
     *
     * @return int|null
     */
    public function getId(): ?int;
}