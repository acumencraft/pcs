<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Add version_number field to versionable entities
 */
final class Version20250911170000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Adds version_number field to versionable entities';
    }

    public function up(Schema $schema): void
    {
        // Check if tables exist and add version_number to them
        if ($schema->hasTable('person')) {
            $this->addSql('ALTER TABLE person ADD version_number INT DEFAULT 1 NOT NULL');
        }
        
        if ($schema->hasTable('crime')) {
            $this->addSql('ALTER TABLE crime ADD version_number INT DEFAULT 1 NOT NULL');
        }
        
        if ($schema->hasTable('society')) {
            $this->addSql('ALTER TABLE society ADD version_number INT DEFAULT 1 NOT NULL');
        }
        
        if ($schema->hasTable('project')) {
            $this->addSql('ALTER TABLE project ADD version_number INT DEFAULT 1 NOT NULL');
        }
    }

    public function down(Schema $schema): void
    {
        // Check if tables exist and remove version_number from them
        if ($schema->hasTable('person')) {
            $this->addSql('ALTER TABLE person DROP version_number');
        }
        
        if ($schema->hasTable('crime')) {
            $this->addSql('ALTER TABLE crime DROP version_number');
        }
        
        if ($schema->hasTable('society')) {
            $this->addSql('ALTER TABLE society DROP version_number');
        }
        
        if ($schema->hasTable('project')) {
            $this->addSql('ALTER TABLE project DROP version_number');
        }
    }
}