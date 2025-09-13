<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250912003456 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Creates the performance_feedback table for user feedback';
    }

    public function up(Schema $schema): void
    {
        // Create performance_feedback table
        $this->addSql('CREATE TABLE performance_feedback (
            id INT AUTO_INCREMENT NOT NULL, 
            user_id INT DEFAULT NULL,
            rating INT NOT NULL, 
            page VARCHAR(255) NOT NULL, 
            load_time DOUBLE PRECISION DEFAULT NULL, 
            comment VARCHAR(1000) DEFAULT NULL, 
            user_agent VARCHAR(255) DEFAULT NULL, 
            ip_address VARCHAR(45) DEFAULT NULL, 
            created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', 
            INDEX IDX_PERF_USER (user_id), 
            PRIMARY KEY(id)
        ) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        
        // Add foreign key constraint
        $this->addSql('ALTER TABLE performance_feedback ADD CONSTRAINT FK_PERF_USER_FK FOREIGN KEY (user_id) REFERENCES users (id)');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE performance_feedback');
    }
}