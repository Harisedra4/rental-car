<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250604221918 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE vehicle_occupation (id INT AUTO_INCREMENT NOT NULL, vehicle_id INT NOT NULL, booking_reference VARCHAR(255) NOT NULL, booking_type VARCHAR(255) NOT NULL, start_date DATETIME NOT NULL, end_date DATETIME NOT NULL, INDEX IDX_876AF2CC545317D1 (vehicle_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE vehicle_occupation ADD CONSTRAINT FK_876AF2CC545317D1 FOREIGN KEY (vehicle_id) REFERENCES vehicle (id)');
        $this->addSql('ALTER TABLE manual_booking DROP FOREIGN KEY FK_2FB0AFD545317D1');
        $this->addSql('DROP INDEX IDX_2FB0AFD545317D1 ON manual_booking');
        $this->addSql('ALTER TABLE manual_booking DROP vehicle_id');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP TABLE vehicle_occupation');
        $this->addSql('ALTER TABLE manual_booking ADD vehicle_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE manual_booking ADD CONSTRAINT FK_2FB0AFD545317D1 FOREIGN KEY (vehicle_id) REFERENCES vehicle (id) ON UPDATE NO ACTION ON DELETE NO ACTION');
        $this->addSql('CREATE INDEX IDX_2FB0AFD545317D1 ON manual_booking (vehicle_id)');
    }
}
