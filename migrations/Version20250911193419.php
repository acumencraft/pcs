<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250911193419 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE content_version (id INT AUTO_INCREMENT NOT NULL, created_by_id INT NOT NULL, content_id INT NOT NULL, content_type VARCHAR(255) NOT NULL, version_number INT NOT NULL, data JSON NOT NULL, created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', change_description LONGTEXT DEFAULT NULL, is_restored_version TINYINT(1) NOT NULL, file_snapshot VARCHAR(255) DEFAULT NULL, INDEX IDX_60140A70B03A8386 (created_by_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE notification (id INT AUTO_INCREMENT NOT NULL, recipient_id INT NOT NULL, sender_id INT DEFAULT NULL, type VARCHAR(255) NOT NULL, message LONGTEXT NOT NULL, message_ka LONGTEXT DEFAULT NULL, is_read TINYINT(1) NOT NULL, created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', read_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', content_id INT DEFAULT NULL, content_type VARCHAR(255) DEFAULT NULL, action_url VARCHAR(255) DEFAULT NULL, INDEX IDX_BF5476CAE92F8F78 (recipient_id), INDEX IDX_BF5476CAF624B39D (sender_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE project_attachment (id INT AUTO_INCREMENT NOT NULL, project_id INT NOT NULL, uploaded_by_id INT NOT NULL, filename VARCHAR(255) NOT NULL, original_filename VARCHAR(255) NOT NULL, mime_type VARCHAR(255) NOT NULL, file_size INT NOT NULL, title VARCHAR(255) DEFAULT NULL, description LONGTEXT DEFAULT NULL, created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', download_count INT NOT NULL, INDEX IDX_61F9A289166D1F9C (project_id), INDEX IDX_61F9A289A2B28FE8 (uploaded_by_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE content_version ADD CONSTRAINT FK_60140A70B03A8386 FOREIGN KEY (created_by_id) REFERENCES users (id)');
        $this->addSql('ALTER TABLE notification ADD CONSTRAINT FK_BF5476CAE92F8F78 FOREIGN KEY (recipient_id) REFERENCES users (id)');
        $this->addSql('ALTER TABLE notification ADD CONSTRAINT FK_BF5476CAF624B39D FOREIGN KEY (sender_id) REFERENCES users (id)');
        $this->addSql('ALTER TABLE project_attachment ADD CONSTRAINT FK_61F9A289166D1F9C FOREIGN KEY (project_id) REFERENCES project (id)');
        $this->addSql('ALTER TABLE project_attachment ADD CONSTRAINT FK_61F9A289A2B28FE8 FOREIGN KEY (uploaded_by_id) REFERENCES users (id)');
        $this->addSql('DROP INDEX idx_project_created_at ON project');
        $this->addSql('DROP INDEX idx_project_created_by ON project');
        $this->addSql('DROP INDEX idx_project_published ON project');
        $this->addSql('DROP INDEX idx_project_status ON project');
        $this->addSql('DROP INDEX idx_project_title ON project');
        $this->addSql('DROP INDEX idx_project_title_ka ON project');
        $this->addSql('ALTER TABLE project ADD version_number INT NOT NULL, ADD last_versioned_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\'');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE content_version DROP FOREIGN KEY FK_60140A70B03A8386');
        $this->addSql('ALTER TABLE notification DROP FOREIGN KEY FK_BF5476CAE92F8F78');
        $this->addSql('ALTER TABLE notification DROP FOREIGN KEY FK_BF5476CAF624B39D');
        $this->addSql('ALTER TABLE project_attachment DROP FOREIGN KEY FK_61F9A289166D1F9C');
        $this->addSql('ALTER TABLE project_attachment DROP FOREIGN KEY FK_61F9A289A2B28FE8');
        $this->addSql('DROP TABLE content_version');
        $this->addSql('DROP TABLE notification');
        $this->addSql('DROP TABLE project_attachment');
        $this->addSql('ALTER TABLE project DROP version_number, DROP last_versioned_at');
        $this->addSql('CREATE INDEX idx_project_created_at ON project (created_at)');
        $this->addSql('CREATE INDEX idx_project_created_by ON project (created_by_id)');
        $this->addSql('CREATE INDEX idx_project_published ON project (is_published)');
        $this->addSql('CREATE INDEX idx_project_status ON project (status)');
        $this->addSql('CREATE INDEX idx_project_title ON project (title)');
        $this->addSql('CREATE INDEX idx_project_title_ka ON project (title_ka)');
    }
}
