<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251008150649 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs

        // Clean up existing data before structural changes
        $this->addSql('SET FOREIGN_KEY_CHECKS = 0');
        $this->addSql('DROP TABLE IF EXISTS job_assignment_booking');
        $this->addSql('DROP TABLE IF EXISTS job_assignment');

        // Create new job_assignment table with correct structure
        $this->addSql('CREATE TABLE job_assignment (
            id INT AUTO_INCREMENT NOT NULL,
            assigned_rep_id INT NOT NULL,
            booking_ref VARCHAR(255) NOT NULL,
            task_type VARCHAR(255) DEFAULT NULL,
            assignment_date DATETIME NOT NULL,
            created_at DATETIME DEFAULT NULL,
            updated_at DATETIME DEFAULT NULL,
            UNIQUE INDEX UNIQ_5AB2D4A7320A0774 (booking_ref),
            INDEX IDX_5AB2D4A77C05C664 (assigned_rep_id),
            PRIMARY KEY(id)
        ) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');

        // Add foreign key constraint
        $this->addSql('ALTER TABLE job_assignment ADD CONSTRAINT FK_5AB2D4A77C05C664 FOREIGN KEY (assigned_rep_id) REFERENCES user (id)');

        $this->addSql('SET FOREIGN_KEY_CHECKS = 1');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs

        // Drop new structure
        $this->addSql('DROP TABLE job_assignment');

        // Note: Cannot restore old structure as data would be lost
        // Manual intervention required if rollback is needed
    }
}
