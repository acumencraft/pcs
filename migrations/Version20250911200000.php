<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Add completedAt field to Review entity
 */
final class Version20250911200000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add completedAt field to Review entity';
    }

    public function up(Schema $schema): void
    {
        // Add completedAt field to content_reviews table
        $this->addSql('ALTER TABLE content_reviews ADD completed_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\'');
    }

    public function down(Schema $schema): void
    {
        // Remove completedAt field from content_reviews table
        $this->addSql('ALTER TABLE content_reviews DROP completed_at');
    }
}