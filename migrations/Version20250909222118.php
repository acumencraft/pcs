<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250909222118 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE page ADD approved_by_id INT DEFAULT NULL, ADD status VARCHAR(20) NOT NULL, ADD published_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', ADD archived_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\'');
        $this->addSql('ALTER TABLE page ADD CONSTRAINT FK_140AB6202D234F6A FOREIGN KEY (approved_by_id) REFERENCES `users` (id)');
        $this->addSql('CREATE INDEX IDX_140AB6202D234F6A ON page (approved_by_id)');
        
        // Set default status based on isPublished flag
        $this->addSql('UPDATE page SET status = CASE WHEN is_published = 1 THEN "published" ELSE "draft" END');
        
        // Set published_at for published pages
        $this->addSql('UPDATE page SET published_at = created_at WHERE is_published = 1');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE page DROP FOREIGN KEY FK_140AB6202D234F6A');
        $this->addSql('DROP INDEX IDX_140AB6202D234F6A ON page');
        $this->addSql('ALTER TABLE page DROP approved_by_id, DROP image_filename, DROP status, DROP published_at, DROP archived_at');
    }
}
