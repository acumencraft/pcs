<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250911061526 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE blog_post ADD is_submitted TINYINT(1) DEFAULT 0 NOT NULL, ADD submitted_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', ADD description LONGTEXT DEFAULT NULL, ADD description_ka LONGTEXT DEFAULT NULL');
        $this->addSql('ALTER TABLE page ADD description LONGTEXT DEFAULT NULL, ADD description_ka LONGTEXT DEFAULT NULL');
        $this->addSql('ALTER TABLE research_paper ADD is_submitted TINYINT(1) DEFAULT 0 NOT NULL, ADD submitted_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', ADD description LONGTEXT DEFAULT NULL, ADD description_ka LONGTEXT DEFAULT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE blog_post DROP is_submitted, DROP submitted_at, DROP description, DROP description_ka');
        $this->addSql('ALTER TABLE page DROP description, DROP description_ka');
        $this->addSql('ALTER TABLE research_paper DROP is_submitted, DROP submitted_at, DROP description, DROP description_ka');
    }
}
