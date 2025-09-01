<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250822093417 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE candidature ADD applied_at DATETIME NOT NULL, DROP date, DROP type, DROP poste, DROP etat, CHANGE student_id student_id INT NOT NULL, CHANGE offer_id offer_id INT NOT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE candidature ADD date DATE DEFAULT NULL, ADD type VARCHAR(100) NOT NULL, ADD poste VARCHAR(80) NOT NULL, ADD etat VARCHAR(50) NOT NULL, DROP applied_at, CHANGE student_id student_id INT DEFAULT NULL, CHANGE offer_id offer_id INT DEFAULT NULL');
    }
}
