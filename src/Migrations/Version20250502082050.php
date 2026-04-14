<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250502082050 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE renter (id INT AUTO_INCREMENT NOT NULL, surname VARCHAR(255) DEFAULT NULL, other_name VARCHAR(255) DEFAULT NULL, street VARCHAR(255) DEFAULT NULL, city VARCHAR(255) DEFAULT NULL, country VARCHAR(255) DEFAULT NULL, email VARCHAR(255) NOT NULL, phone VARCHAR(255) DEFAULT NULL, created_at DATETIME DEFAULT NULL, updated_at DATETIME DEFAULT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE manual_booking ADD renter_id INT DEFAULT NULL, CHANGE renter flight VARCHAR(255) DEFAULT NULL');
        $this->addSql('ALTER TABLE manual_booking ADD CONSTRAINT FK_2FB0AFDE289A545 FOREIGN KEY (renter_id) REFERENCES renter (id)');
        $this->addSql('CREATE INDEX IDX_2FB0AFDE289A545 ON manual_booking (renter_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE manual_booking DROP FOREIGN KEY FK_2FB0AFDE289A545');
        $this->addSql('DROP TABLE renter');
        $this->addSql('DROP INDEX IDX_2FB0AFDE289A545 ON manual_booking');
        $this->addSql('ALTER TABLE manual_booking DROP renter_id, CHANGE flight renter VARCHAR(255) DEFAULT NULL');
    }
}
