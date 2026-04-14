<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250922205443 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE job_assignment (id INT AUTO_INCREMENT NOT NULL, assigned_rep_id INT NOT NULL, assignment_date DATETIME NOT NULL, INDEX IDX_5AB2D4A7CCD3E164 (assigned_rep_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE job_assignment_booking (id INT AUTO_INCREMENT NOT NULL, job_assignement_id INT NOT NULL, booking_ref VARCHAR(255) NOT NULL, task_type VARCHAR(255) DEFAULT NULL, INDEX IDX_4EE1A074FBF51647 (job_assignement_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE job_assignment ADD CONSTRAINT FK_5AB2D4A7CCD3E164 FOREIGN KEY (assigned_rep_id) REFERENCES user (id)');
        $this->addSql('ALTER TABLE job_assignment_booking ADD CONSTRAINT FK_4EE1A074FBF51647 FOREIGN KEY (job_assignement_id) REFERENCES job_assignment (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE job_assignment_booking DROP FOREIGN KEY FK_4EE1A074FBF51647');
        $this->addSql('DROP TABLE job_assignment');
        $this->addSql('DROP TABLE job_assignment_booking');
    }
}
