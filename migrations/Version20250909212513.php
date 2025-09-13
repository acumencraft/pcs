<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250909212513 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE blog_post (id INT AUTO_INCREMENT NOT NULL, author_id INT DEFAULT NULL, title VARCHAR(255) NOT NULL, title_ka VARCHAR(255) NOT NULL, content LONGTEXT NOT NULL, content_ka LONGTEXT NOT NULL, excerpt LONGTEXT DEFAULT NULL, excerpt_ka LONGTEXT DEFAULT NULL, image_filename VARCHAR(255) DEFAULT NULL, slug VARCHAR(255) DEFAULT NULL, category VARCHAR(255) DEFAULT NULL, category_ka VARCHAR(255) DEFAULT NULL, is_published TINYINT(1) NOT NULL, created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', published_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', updated_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', tags VARCHAR(255) DEFAULT NULL, INDEX IDX_BA5AE01DF675F31B (author_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE page (id INT AUTO_INCREMENT NOT NULL, created_by_id INT DEFAULT NULL, updated_by_id INT DEFAULT NULL, title VARCHAR(255) NOT NULL, title_ka VARCHAR(255) NOT NULL, content LONGTEXT NOT NULL, content_ka LONGTEXT NOT NULL, slug VARCHAR(255) NOT NULL, is_published TINYINT(1) NOT NULL, created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', updated_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', UNIQUE INDEX UNIQ_140AB620989D9B62 (slug), INDEX IDX_140AB620B03A8386 (created_by_id), INDEX IDX_140AB620896DBBDE (updated_by_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE program (id INT AUTO_INCREMENT NOT NULL, created_by_id INT DEFAULT NULL, title VARCHAR(255) NOT NULL, title_ka VARCHAR(255) NOT NULL, content LONGTEXT NOT NULL, content_ka LONGTEXT NOT NULL, short_description LONGTEXT DEFAULT NULL, short_description_ka LONGTEXT DEFAULT NULL, image_filename VARCHAR(255) DEFAULT NULL, category VARCHAR(255) DEFAULT NULL, category_ka VARCHAR(255) DEFAULT NULL, start_date DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', end_date DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', status VARCHAR(255) DEFAULT NULL, is_published TINYINT(1) NOT NULL, created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', updated_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', INDEX IDX_92ED7784B03A8386 (created_by_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE project (id INT AUTO_INCREMENT NOT NULL, created_by_id INT DEFAULT NULL, title VARCHAR(255) NOT NULL, title_ka VARCHAR(255) NOT NULL, content LONGTEXT NOT NULL, content_ka LONGTEXT NOT NULL, summary LONGTEXT DEFAULT NULL, summary_ka LONGTEXT DEFAULT NULL, image_filename VARCHAR(255) DEFAULT NULL, category VARCHAR(255) DEFAULT NULL, category_ka VARCHAR(255) DEFAULT NULL, status VARCHAR(255) DEFAULT NULL, start_date DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', end_date DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', funding_source VARCHAR(255) DEFAULT NULL, funding_source_ka VARCHAR(255) DEFAULT NULL, partners VARCHAR(255) DEFAULT NULL, partners_ka VARCHAR(255) DEFAULT NULL, is_published TINYINT(1) NOT NULL, created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', updated_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', INDEX IDX_2FB3D0EEB03A8386 (created_by_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE research_paper (id INT AUTO_INCREMENT NOT NULL, created_by_id INT DEFAULT NULL, title VARCHAR(255) NOT NULL, title_ka VARCHAR(255) NOT NULL, abstract LONGTEXT NOT NULL, abstract_ka LONGTEXT NOT NULL, authors VARCHAR(255) DEFAULT NULL, authors_ka VARCHAR(255) DEFAULT NULL, pdf_filename VARCHAR(255) DEFAULT NULL, image_filename VARCHAR(255) DEFAULT NULL, publication_date DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', is_published TINYINT(1) NOT NULL, created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', updated_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', INDEX IDX_C89C02F2B03A8386 (created_by_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE statistics (id INT AUTO_INCREMENT NOT NULL, created_by_id INT DEFAULT NULL, title VARCHAR(255) NOT NULL, title_ka VARCHAR(255) NOT NULL, description LONGTEXT DEFAULT NULL, description_ka LONGTEXT DEFAULT NULL, category VARCHAR(255) NOT NULL, category_ka VARCHAR(255) NOT NULL, source VARCHAR(255) DEFAULT NULL, source_ka VARCHAR(255) DEFAULT NULL, data LONGTEXT DEFAULT NULL, image_filename VARCHAR(255) DEFAULT NULL, year INT DEFAULT NULL, is_published TINYINT(1) NOT NULL, created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', updated_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', INDEX IDX_E2D38B22B03A8386 (created_by_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE blog_post ADD CONSTRAINT FK_BA5AE01DF675F31B FOREIGN KEY (author_id) REFERENCES `users` (id)');
        $this->addSql('ALTER TABLE page ADD CONSTRAINT FK_140AB620B03A8386 FOREIGN KEY (created_by_id) REFERENCES `users` (id)');
        $this->addSql('ALTER TABLE page ADD CONSTRAINT FK_140AB620896DBBDE FOREIGN KEY (updated_by_id) REFERENCES `users` (id)');
        $this->addSql('ALTER TABLE program ADD CONSTRAINT FK_92ED7784B03A8386 FOREIGN KEY (created_by_id) REFERENCES `users` (id)');
        $this->addSql('ALTER TABLE project ADD CONSTRAINT FK_2FB3D0EEB03A8386 FOREIGN KEY (created_by_id) REFERENCES `users` (id)');
        $this->addSql('ALTER TABLE research_paper ADD CONSTRAINT FK_C89C02F2B03A8386 FOREIGN KEY (created_by_id) REFERENCES `users` (id)');
        $this->addSql('ALTER TABLE statistics ADD CONSTRAINT FK_E2D38B22B03A8386 FOREIGN KEY (created_by_id) REFERENCES `users` (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE blog_post DROP FOREIGN KEY FK_BA5AE01DF675F31B');
        $this->addSql('ALTER TABLE page DROP FOREIGN KEY FK_140AB620B03A8386');
        $this->addSql('ALTER TABLE page DROP FOREIGN KEY FK_140AB620896DBBDE');
        $this->addSql('ALTER TABLE program DROP FOREIGN KEY FK_92ED7784B03A8386');
        $this->addSql('ALTER TABLE project DROP FOREIGN KEY FK_2FB3D0EEB03A8386');
        $this->addSql('ALTER TABLE research_paper DROP FOREIGN KEY FK_C89C02F2B03A8386');
        $this->addSql('ALTER TABLE statistics DROP FOREIGN KEY FK_E2D38B22B03A8386');
        $this->addSql('DROP TABLE blog_post');
        $this->addSql('DROP TABLE page');
        $this->addSql('DROP TABLE program');
        $this->addSql('DROP TABLE project');
        $this->addSql('DROP TABLE research_paper');
        $this->addSql('DROP TABLE statistics');
    }
}
