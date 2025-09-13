<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250911143802 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE societies ADD approved_by_id INT DEFAULT NULL, ADD status VARCHAR(20) NOT NULL, ADD published_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', ADD archived_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', ADD description LONGTEXT DEFAULT NULL, ADD description_ka LONGTEXT DEFAULT NULL');
        $this->addSql('ALTER TABLE societies ADD CONSTRAINT FK_9046D17E2D234F6A FOREIGN KEY (approved_by_id) REFERENCES users (id)');
        $this->addSql('CREATE INDEX IDX_9046D17E2D234F6A ON societies (approved_by_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE `societies` DROP FOREIGN KEY FK_9046D17E2D234F6A');
        $this->addSql('DROP INDEX IDX_9046D17E2D234F6A ON `societies`');
        $this->addSql('ALTER TABLE `societies` DROP approved_by_id, DROP status, DROP published_at, DROP archived_at, DROP description, DROP description_ka');
    }
}
