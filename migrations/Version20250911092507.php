<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250911092507 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE program ADD approved_by_id INT DEFAULT NULL, ADD is_submitted TINYINT(1) DEFAULT 0 NOT NULL, ADD submitted_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', ADD published_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', ADD archived_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', ADD description LONGTEXT DEFAULT NULL, ADD description_ka LONGTEXT DEFAULT NULL, CHANGE status status VARCHAR(20) NOT NULL');
        $this->addSql('ALTER TABLE program ADD CONSTRAINT FK_92ED77842D234F6A FOREIGN KEY (approved_by_id) REFERENCES users (id)');
        $this->addSql('CREATE INDEX IDX_92ED77842D234F6A ON program (approved_by_id)');
        $this->addSql('ALTER TABLE statistics ADD approved_by_id INT DEFAULT NULL, ADD is_submitted TINYINT(1) DEFAULT 0 NOT NULL, ADD submitted_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', ADD status VARCHAR(20) NOT NULL, ADD published_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', ADD archived_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\'');
        $this->addSql('ALTER TABLE statistics ADD CONSTRAINT FK_E2D38B222D234F6A FOREIGN KEY (approved_by_id) REFERENCES users (id)');
        $this->addSql('CREATE INDEX IDX_E2D38B222D234F6A ON statistics (approved_by_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE program DROP FOREIGN KEY FK_92ED77842D234F6A');
        $this->addSql('DROP INDEX IDX_92ED77842D234F6A ON program');
        $this->addSql('ALTER TABLE program DROP approved_by_id, DROP is_submitted, DROP submitted_at, DROP published_at, DROP archived_at, DROP description, DROP description_ka, CHANGE status status VARCHAR(255) DEFAULT NULL');
        $this->addSql('ALTER TABLE statistics DROP FOREIGN KEY FK_E2D38B222D234F6A');
        $this->addSql('DROP INDEX IDX_E2D38B222D234F6A ON statistics');
        $this->addSql('ALTER TABLE statistics DROP approved_by_id, DROP is_submitted, DROP submitted_at, DROP status, DROP published_at, DROP archived_at');
    }
}
