<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Add performance-optimizing indexes to Project entity
 */
final class Version20250911000000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add performance-optimizing indexes to Project entity';
    }

    public function up(Schema $schema): void
    {
        // Add indexes for frequently queried fields
        $this->addSql('CREATE INDEX idx_project_published ON project (is_published)');
        $this->addSql('CREATE INDEX idx_project_status ON project (status)');
        $this->addSql('CREATE INDEX idx_project_created_at ON project (created_at)');
        $this->addSql('CREATE INDEX idx_project_title ON project (title)');
        $this->addSql('CREATE INDEX idx_project_title_ka ON project (title_ka)');
        
        // Add indexes for relationship fields
        $this->addSql('CREATE INDEX idx_project_created_by ON project (created_by_id)');
        $this->addSql('CREATE INDEX idx_project_updated_by ON project (updated_by_id)');
    }

    public function down(Schema $schema): void
    {
        // Remove indexes
        $this->addSql('DROP INDEX idx_project_published ON project');
        $this->addSql('DROP INDEX idx_project_status ON project');
        $this->addSql('DROP INDEX idx_project_created_at ON project');
        $this->addSql('DROP INDEX idx_project_title ON project');
        $this->addSql('DROP INDEX idx_project_title_ka ON project');
        $this->addSql('DROP INDEX idx_project_created_by ON project');
        $this->addSql('DROP INDEX idx_project_updated_by ON project');
    }
}