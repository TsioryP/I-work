<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250821212455 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE offer DROP INDEX UNIQ_29D6873E979B1AD6, ADD INDEX IDX_29D6873E979B1AD6 (company_id)');
        $this->addSql('ALTER TABLE offer CHANGE company_id company_id INT DEFAULT NULL, CHANGE mention mention VARCHAR(20) NOT NULL, CHANGE validity validity DATE NOT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE offer DROP INDEX IDX_29D6873E979B1AD6, ADD UNIQUE INDEX UNIQ_29D6873E979B1AD6 (company_id)');
        $this->addSql('ALTER TABLE offer CHANGE company_id company_id INT NOT NULL, CHANGE mention mention VARCHAR(30) NOT NULL, CHANGE validity validity DATE DEFAULT NULL');
    }
}
