<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Add assignedAt field to Review entity
 */
final class Version20250911200100 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add assignedAt field to Review entity';
    }

    public function up(Schema $schema): void
    {
        // Add assignedAt field to content_reviews table
        $this->addSql('ALTER TABLE content_reviews ADD assigned_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\'');
    }

    public function down(Schema $schema): void
    {
        // Remove assignedAt field from content_reviews table
        $this->addSql('ALTER TABLE content_reviews DROP assigned_at');
    }
}