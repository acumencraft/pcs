<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250909094526 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE `crimes` (id INT AUTO_INCREMENT NOT NULL, title VARCHAR(150) NOT NULL, title_ka VARCHAR(150) NOT NULL, content LONGTEXT DEFAULT NULL, content_ka LONGTEXT DEFAULT NULL, image_filename VARCHAR(255) DEFAULT NULL, category VARCHAR(50) DEFAULT NULL, category_ka VARCHAR(50) DEFAULT NULL, is_published TINYINT(1) NOT NULL, created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', updated_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE `societies` (id INT AUTO_INCREMENT NOT NULL, title VARCHAR(150) NOT NULL, title_ka VARCHAR(150) NOT NULL, content LONGTEXT DEFAULT NULL, content_ka LONGTEXT DEFAULT NULL, image_filename VARCHAR(255) DEFAULT NULL, organization VARCHAR(100) DEFAULT NULL, organization_ka VARCHAR(100) DEFAULT NULL, is_published TINYINT(1) NOT NULL, created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', updated_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP TABLE `crimes`');
        $this->addSql('DROP TABLE `societies`');
    }
}
