<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250912152018 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE blog_post ADD rejected_by_id INT DEFAULT NULL, ADD submitted_for_review_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', ADD rejected_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', ADD rejection_reason LONGTEXT DEFAULT NULL');
        $this->addSql('ALTER TABLE blog_post ADD CONSTRAINT FK_BA5AE01DCBF05FC9 FOREIGN KEY (rejected_by_id) REFERENCES users (id)');
        $this->addSql('CREATE INDEX IDX_BA5AE01DCBF05FC9 ON blog_post (rejected_by_id)');
        
        $this->addSql('ALTER TABLE page ADD rejected_by_id INT DEFAULT NULL, ADD submitted_for_review_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', ADD rejected_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', ADD rejection_reason LONGTEXT DEFAULT NULL');
        $this->addSql('ALTER TABLE page ADD CONSTRAINT FK_140AB620CBF05FC9 FOREIGN KEY (rejected_by_id) REFERENCES users (id)');
        $this->addSql('CREATE INDEX IDX_140AB620CBF05FC9 ON page (rejected_by_id)');
        
        $this->addSql('ALTER TABLE program ADD rejected_by_id INT DEFAULT NULL, ADD submitted_for_review_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', ADD rejected_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', ADD rejection_reason LONGTEXT DEFAULT NULL');
        $this->addSql('ALTER TABLE program ADD CONSTRAINT FK_92ED7784CBF05FC9 FOREIGN KEY (rejected_by_id) REFERENCES users (id)');
        $this->addSql('CREATE INDEX IDX_92ED7784CBF05FC9 ON program (rejected_by_id)');
        
        $this->addSql('ALTER TABLE project ADD rejected_by_id INT DEFAULT NULL, ADD submitted_for_review_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', ADD rejected_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', ADD rejection_reason LONGTEXT DEFAULT NULL');
        $this->addSql('ALTER TABLE project ADD CONSTRAINT FK_2FB3D0EECBF05FC9 FOREIGN KEY (rejected_by_id) REFERENCES users (id)');
        $this->addSql('CREATE INDEX IDX_2FB3D0EECBF05FC9 ON project (rejected_by_id)');
        
        $this->addSql('ALTER TABLE research_paper ADD rejected_by_id INT DEFAULT NULL, ADD submitted_for_review_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', ADD rejected_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', ADD rejection_reason LONGTEXT DEFAULT NULL');
        $this->addSql('ALTER TABLE research_paper ADD CONSTRAINT FK_C89C02F2CBF05FC9 FOREIGN KEY (rejected_by_id) REFERENCES users (id)');
        $this->addSql('CREATE INDEX IDX_C89C02F2CBF05FC9 ON research_paper (rejected_by_id)');
        
        $this->addSql('ALTER TABLE societies ADD rejected_by_id INT DEFAULT NULL, ADD submitted_for_review_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', ADD rejected_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', ADD rejection_reason LONGTEXT DEFAULT NULL, ADD is_submitted TINYINT(1) DEFAULT NULL');
        $this->addSql('ALTER TABLE societies ADD CONSTRAINT FK_9046D17ECBF05FC9 FOREIGN KEY (rejected_by_id) REFERENCES users (id)');
        $this->addSql('CREATE INDEX IDX_9046D17ECBF05FC9 ON societies (rejected_by_id)');
        
        $this->addSql('ALTER TABLE statistics ADD rejected_by_id INT DEFAULT NULL, ADD submitted_for_review_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', ADD rejected_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', ADD rejection_reason LONGTEXT DEFAULT NULL');
        $this->addSql('ALTER TABLE statistics ADD CONSTRAINT FK_E2D38B22CBF05FC9 FOREIGN KEY (rejected_by_id) REFERENCES users (id)');
        $this->addSql('CREATE INDEX IDX_E2D38B22CBF05FC9 ON statistics (rejected_by_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE blog_post DROP FOREIGN KEY FK_BA5AE01DCBF05FC9');
        $this->addSql('DROP INDEX IDX_BA5AE01DCBF05FC9 ON blog_post');
        $this->addSql('ALTER TABLE blog_post DROP rejected_by_id, DROP submitted_for_review_at, DROP rejected_at, DROP rejection_reason');
        
        $this->addSql('ALTER TABLE page DROP FOREIGN KEY FK_140AB620CBF05FC9');
        $this->addSql('DROP INDEX IDX_140AB620CBF05FC9 ON page');
        $this->addSql('ALTER TABLE page DROP rejected_by_id, DROP submitted_for_review_at, DROP rejected_at, DROP rejection_reason');
        
        $this->addSql('ALTER TABLE program DROP FOREIGN KEY FK_92ED7784CBF05FC9');
        $this->addSql('DROP INDEX IDX_92ED7784CBF05FC9 ON program');
        $this->addSql('ALTER TABLE program DROP rejected_by_id, DROP submitted_for_review_at, DROP rejected_at, DROP rejection_reason');
        
        $this->addSql('ALTER TABLE project DROP FOREIGN KEY FK_2FB3D0EECBF05FC9');
        $this->addSql('DROP INDEX IDX_2FB3D0EECBF05FC9 ON project');
        $this->addSql('ALTER TABLE project DROP rejected_by_id, DROP submitted_for_review_at, DROP rejected_at, DROP rejection_reason');
        
        $this->addSql('ALTER TABLE research_paper DROP FOREIGN KEY FK_C89C02F2CBF05FC9');
        $this->addSql('DROP INDEX IDX_C89C02F2CBF05FC9 ON research_paper');
        $this->addSql('ALTER TABLE research_paper DROP rejected_by_id, DROP submitted_for_review_at, DROP rejected_at, DROP rejection_reason');
        
        $this->addSql('ALTER TABLE `societies` DROP FOREIGN KEY FK_9046D17ECBF05FC9');
        $this->addSql('DROP INDEX IDX_9046D17ECBF05FC9 ON `societies`');
        $this->addSql('ALTER TABLE `societies` DROP rejected_by_id, DROP submitted_for_review_at, DROP rejected_at, DROP rejection_reason, DROP is_submitted');
        
        $this->addSql('ALTER TABLE statistics DROP FOREIGN KEY FK_E2D38B22CBF05FC9');
        $this->addSql('DROP INDEX IDX_E2D38B22CBF05FC9 ON statistics');
        $this->addSql('ALTER TABLE statistics DROP rejected_by_id, DROP submitted_for_review_at, DROP rejected_at, DROP rejection_reason');
    }
}
