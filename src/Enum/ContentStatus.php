<?php

namespace App\Enum;

enum ContentStatus: string
{
    case DRAFT = 'draft';
    case PENDING_REVIEW = 'pending_review';
    case PUBLISHED = 'published';
    case ARCHIVED = 'archived';
    case REJECTED = 'rejected';

    /**
     * Get all available status values
     *
     * @return array
     */
    public static function getValues(): array
    {
        return array_column(self::cases(), 'value');
    }

    /**
     * Get all status options for form choices
     *
     * @return array
     */
    public static function getChoices(): array
    {
        return [
            'Draft' => self::DRAFT->value,
            'Pending Review' => self::PENDING_REVIEW->value,
            'Published' => self::PUBLISHED->value,
            'Archived' => self::ARCHIVED->value,
            'Rejected' => self::REJECTED->value,
        ];
    }

    /**
     * Get the Georgian translation of the status
     *
     * @return string
     */
    public function getGeorgianLabel(): string
    {
        return match($this) {
            self::DRAFT => 'დრაფტი',
            self::PENDING_REVIEW => 'დასამოწმებლად გაგზავნილი',
            self::PUBLISHED => 'გამოქვეყნებული',
            self::ARCHIVED => 'დაარქივებული',
            self::REJECTED => 'უარყოფილი',
        };
    }

    /**
     * Get CSS class for the status
     *
     * @return string
     */
    public function getCssClass(): string
    {
        return match($this) {
            self::DRAFT => 'warning',
            self::PENDING_REVIEW => 'info',
            self::PUBLISHED => 'success',
            self::ARCHIVED => 'secondary',
            self::REJECTED => 'danger',
        };
    }
}
