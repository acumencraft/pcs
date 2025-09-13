<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250912005630 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE performance_feedback RENAME INDEX idx_perf_user TO IDX_5934205AA76ED395');
        $this->addSql('ALTER TABLE program ADD benefits LONGTEXT DEFAULT NULL, ADD benefits_ka LONGTEXT DEFAULT NULL, ADD eligibility LONGTEXT DEFAULT NULL, ADD eligibility_ka LONGTEXT DEFAULT NULL');
        $this->addSql('DROP INDEX idx_project_created_at ON project');
        $this->addSql('DROP INDEX idx_project_created_by ON project');
        $this->addSql('DROP INDEX idx_project_published ON project');
        $this->addSql('DROP INDEX idx_project_status ON project');
        $this->addSql('DROP INDEX idx_project_title ON project');
        $this->addSql('DROP INDEX idx_project_title_ka ON project');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE performance_feedback RENAME INDEX idx_5934205aa76ed395 TO IDX_PERF_USER');
        $this->addSql('ALTER TABLE program DROP benefits, DROP benefits_ka, DROP eligibility, DROP eligibility_ka');
        $this->addSql('CREATE INDEX idx_project_created_at ON project (created_at)');
        $this->addSql('CREATE INDEX idx_project_created_by ON project (created_by_id)');
        $this->addSql('CREATE INDEX idx_project_published ON project (is_published)');
        $this->addSql('CREATE INDEX idx_project_status ON project (status)');
        $this->addSql('CREATE INDEX idx_project_title ON project (title)');
        $this->addSql('CREATE INDEX idx_project_title_ka ON project (title_ka)');
    }
}
