<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250910205001 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE research_paper ADD approved_by_id INT DEFAULT NULL, ADD status VARCHAR(20) NOT NULL, ADD published_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', ADD archived_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\'');
        $this->addSql('ALTER TABLE research_paper ADD CONSTRAINT FK_C89C02F22D234F6A FOREIGN KEY (approved_by_id) REFERENCES `users` (id)');
        $this->addSql('CREATE INDEX IDX_C89C02F22D234F6A ON research_paper (approved_by_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE research_paper DROP FOREIGN KEY FK_C89C02F22D234F6A');
        $this->addSql('DROP INDEX IDX_C89C02F22D234F6A ON research_paper');
        $this->addSql('ALTER TABLE research_paper DROP approved_by_id, DROP status, DROP published_at, DROP archived_at');
    }
}
