<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250909222232 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE blog_post ADD approved_by_id INT DEFAULT NULL, ADD status VARCHAR(20) NOT NULL, ADD archived_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\'');
        $this->addSql('ALTER TABLE blog_post ADD CONSTRAINT FK_BA5AE01D2D234F6A FOREIGN KEY (approved_by_id) REFERENCES `users` (id)');
        $this->addSql('CREATE INDEX IDX_BA5AE01D2D234F6A ON blog_post (approved_by_id)');
        $this->addSql('ALTER TABLE page ADD image_filename VARCHAR(255) DEFAULT NULL');
        
        // Set default status based on isPublished flag for blog posts
        $this->addSql('UPDATE blog_post SET status = CASE WHEN is_published = 1 THEN "published" ELSE "draft" END');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE blog_post DROP FOREIGN KEY FK_BA5AE01D2D234F6A');
        $this->addSql('DROP INDEX IDX_BA5AE01D2D234F6A ON blog_post');
        $this->addSql('ALTER TABLE blog_post DROP approved_by_id, DROP status, DROP archived_at');
        $this->addSql('ALTER TABLE page DROP image_filename');
    }
}
