<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250912002655 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE performance_feedback (id INT AUTO_INCREMENT NOT NULL, user_id INT DEFAULT NULL, rating INT NOT NULL, page VARCHAR(255) NOT NULL, load_time DOUBLE PRECISION DEFAULT NULL, comment VARCHAR(1000) DEFAULT NULL, user_agent VARCHAR(255) DEFAULT NULL, ip_address VARCHAR(45) DEFAULT NULL, created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', INDEX IDX_5934205AA76ED395 (user_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE performance_feedback ADD CONSTRAINT FK_5934205AA76ED395 FOREIGN KEY (user_id) REFERENCES users (id)');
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
        $this->addSql('ALTER TABLE performance_feedback DROP FOREIGN KEY FK_5934205AA76ED395');
        $this->addSql('DROP TABLE performance_feedback');
        $this->addSql('CREATE INDEX idx_project_created_at ON project (created_at)');
        $this->addSql('CREATE INDEX idx_project_created_by ON project (created_by_id)');
        $this->addSql('CREATE INDEX idx_project_published ON project (is_published)');
        $this->addSql('CREATE INDEX idx_project_status ON project (status)');
        $this->addSql('CREATE INDEX idx_project_title ON project (title)');
        $this->addSql('CREATE INDEX idx_project_title_ka ON project (title_ka)');
    }
}
