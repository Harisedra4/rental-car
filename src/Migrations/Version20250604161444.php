<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250604161444 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE booking_status (id INT AUTO_INCREMENT NOT NULL, manual_booking_id INT DEFAULT NULL, status VARCHAR(255) NOT NULL, booking_type VARCHAR(255) NOT NULL, booking_reference VARCHAR(255) NOT NULL, UNIQUE INDEX UNIQ_C09A5EE2BDDE6AF (manual_booking_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE booking_status ADD CONSTRAINT FK_C09A5EE2BDDE6AF FOREIGN KEY (manual_booking_id) REFERENCES manual_booking (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP TABLE booking_status');
    }
}
