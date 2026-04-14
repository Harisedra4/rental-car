<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250408160823 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE supplier (id INT AUTO_INCREMENT NOT NULL, uuid VARCHAR(36) NOT NULL, name VARCHAR(255) DEFAULT NULL, type VARCHAR(255) NOT NULL, address VARCHAR(255) DEFAULT NULL, brn VARCHAR(255) DEFAULT NULL, phone VARCHAR(255) DEFAULT NULL, main_contact VARCHAR(255) NOT NULL, email VARCHAR(255) NOT NULL, bank_detail VARCHAR(255) DEFAULT NULL, status VARCHAR(255) DEFAULT NULL, director_id VARCHAR(255) DEFAULT NULL, created_at DATETIME DEFAULT NULL, updated_at DATETIME DEFAULT NULL, UNIQUE INDEX UNIQ_9B2A6C7ED17F50A6 (uuid), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE vehicle (id INT AUTO_INCREMENT NOT NULL, supplier_id INT DEFAULT NULL, uuid VARCHAR(36) NOT NULL, number VARCHAR(255) DEFAULT NULL, status VARCHAR(255) DEFAULT NULL, information LONGTEXT DEFAULT NULL, model VARCHAR(255) DEFAULT NULL, category VARCHAR(255) DEFAULT NULL, insurance_renewal_date DATE DEFAULT NULL, road_tax_renewal DATE DEFAULT NULL, fitness_test_date DATE DEFAULT NULL, created_at DATETIME DEFAULT NULL, updated_at DATETIME DEFAULT NULL, UNIQUE INDEX UNIQ_1B80E486D17F50A6 (uuid), INDEX IDX_1B80E4862ADD6D8C (supplier_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE vehicle ADD CONSTRAINT FK_1B80E4862ADD6D8C FOREIGN KEY (supplier_id) REFERENCES supplier (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE vehicle DROP FOREIGN KEY FK_1B80E4862ADD6D8C');
        $this->addSql('DROP TABLE supplier');
        $this->addSql('DROP TABLE vehicle');
    }
}
