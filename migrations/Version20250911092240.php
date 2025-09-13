<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250911092240 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE project ADD approved_by_id INT DEFAULT NULL, ADD is_submitted TINYINT(1) DEFAULT 0 NOT NULL, ADD submitted_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', ADD published_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', ADD archived_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', ADD description LONGTEXT DEFAULT NULL, ADD description_ka LONGTEXT DEFAULT NULL, CHANGE status status VARCHAR(20) NOT NULL');
        $this->addSql('ALTER TABLE project ADD CONSTRAINT FK_2FB3D0EE2D234F6A FOREIGN KEY (approved_by_id) REFERENCES users (id)');
        $this->addSql('CREATE INDEX IDX_2FB3D0EE2D234F6A ON project (approved_by_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE project DROP FOREIGN KEY FK_2FB3D0EE2D234F6A');
        $this->addSql('DROP INDEX IDX_2FB3D0EE2D234F6A ON project');
        $this->addSql('ALTER TABLE project DROP approved_by_id, DROP is_submitted, DROP submitted_at, DROP published_at, DROP archived_at, DROP description, DROP description_ka, CHANGE status status VARCHAR(255) DEFAULT NULL');
    }
}
