<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Migration to update existing Society records with a default status value
 */
final class Version20250911144900 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Update existing Society records with a default status value';
    }

    public function up(Schema $schema): void
    {
        // Update existing Society records with empty status to have DRAFT status
        $this->addSql("UPDATE `societies` SET status = 'draft' WHERE status = '' OR status IS NULL");
    }

    public function down(Schema $schema): void
    {
        // No down migration as we don't want to revert to invalid status values
    }
}
