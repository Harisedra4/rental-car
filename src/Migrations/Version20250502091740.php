<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250502091740 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE billing (id INT AUTO_INCREMENT NOT NULL, booking_id INT NOT NULL, days INT NOT NULL, rate_per_day NUMERIC(10, 2) NOT NULL, sub_total NUMERIC(10, 2) NOT NULL, after_office_hours_unit NUMERIC(10, 2) DEFAULT NULL, after_office_hours_quantity INT DEFAULT NULL, additional_driver_unit NUMERIC(10, 2) DEFAULT NULL, additional_driver_quantity INT DEFAULT NULL, gps_unit NUMERIC(10, 2) DEFAULT NULL, gps_quantity INT DEFAULT NULL, baby_seat_unit NUMERIC(10, 2) DEFAULT NULL, baby_seat_quantity INT DEFAULT NULL, other_fees_unit NUMERIC(10, 2) DEFAULT NULL, other_fees_quantity INT DEFAULT NULL, extras_sub_total NUMERIC(10, 2) NOT NULL, grand_total NUMERIC(10, 2) NOT NULL, deposit_percentage NUMERIC(5, 2) NOT NULL, deposit_amount NUMERIC(10, 2) NOT NULL, payment_at_desk NUMERIC(10, 2) NOT NULL, insurance_deposit NUMERIC(10, 2) NOT NULL, created_at DATETIME DEFAULT NULL, updated_at DATETIME DEFAULT NULL, UNIQUE INDEX UNIQ_EC224CAA3301C60 (booking_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE billing ADD CONSTRAINT FK_EC224CAA3301C60 FOREIGN KEY (booking_id) REFERENCES manual_booking (id)');
        $this->addSql('ALTER TABLE manual_booking ADD billing_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE manual_booking ADD CONSTRAINT FK_2FB0AFD3B025C87 FOREIGN KEY (billing_id) REFERENCES billing (id)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_2FB0AFD3B025C87 ON manual_booking (billing_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE manual_booking DROP FOREIGN KEY FK_2FB0AFD3B025C87');
        $this->addSql('DROP TABLE billing');
        $this->addSql('DROP INDEX UNIQ_2FB0AFD3B025C87 ON manual_booking');
        $this->addSql('ALTER TABLE manual_booking DROP billing_id');
    }
}
