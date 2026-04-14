<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260407084107 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE billing_item (id INT AUTO_INCREMENT NOT NULL, billing_id INT NOT NULL, item_type VARCHAR(32) NOT NULL, sort_order SMALLINT NOT NULL, days INT DEFAULT NULL, quantity INT NOT NULL, unit_price NUMERIC(10, 2) NOT NULL, amount_cash_mur NUMERIC(10, 2) NOT NULL, amount_cash_eur NUMERIC(10, 2) NOT NULL, amount_pos NUMERIC(10, 2) NOT NULL, amount_online NUMERIC(10, 2) NOT NULL, INDEX IDX_60691BD93B025C87 (billing_id), UNIQUE INDEX billing_item_billing_id_item_type_unique (billing_id, item_type), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE billing_item ADD CONSTRAINT FK_60691BD93B025C87 FOREIGN KEY (billing_id) REFERENCES billing (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE billing ADD payment_mode_card_percent NUMERIC(10, 2) DEFAULT NULL, ADD payment_mode_mobipaid_percent NUMERIC(10, 2) DEFAULT NULL, ADD payment_mode_fx_euro NUMERIC(12, 4) DEFAULT NULL, ADD payment_mode_pay_now_percent NUMERIC(10, 2) DEFAULT NULL, ADD digi_platform_percent NUMERIC(10, 2) DEFAULT NULL, ADD brand_fee_percent NUMERIC(10, 2) DEFAULT NULL, DROP days, DROP rate_per_day, DROP sub_total, DROP after_office_hours_unit, DROP after_office_hours_quantity, DROP additional_driver_unit, DROP additional_driver_quantity, DROP gps_unit, DROP gps_quantity, DROP baby_seat_unit, DROP baby_seat_quantity, DROP other_fees_unit, DROP other_fees_quantity, DROP extras_sub_total, DROP grand_total, DROP booking_admin_fee');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP TABLE billing_item');
        $this->addSql('ALTER TABLE billing ADD days INT DEFAULT NULL, ADD rate_per_day NUMERIC(10, 2) DEFAULT NULL, ADD sub_total NUMERIC(10, 2) DEFAULT NULL, ADD after_office_hours_unit NUMERIC(10, 2) DEFAULT NULL, ADD after_office_hours_quantity INT DEFAULT NULL, ADD additional_driver_unit NUMERIC(10, 2) DEFAULT NULL, ADD additional_driver_quantity INT DEFAULT NULL, ADD gps_unit NUMERIC(10, 2) DEFAULT NULL, ADD gps_quantity INT DEFAULT NULL, ADD baby_seat_unit NUMERIC(10, 2) DEFAULT NULL, ADD baby_seat_quantity INT DEFAULT NULL, ADD other_fees_unit NUMERIC(10, 2) DEFAULT NULL, ADD other_fees_quantity INT DEFAULT NULL, ADD extras_sub_total NUMERIC(10, 2) DEFAULT NULL, ADD grand_total NUMERIC(10, 2) DEFAULT NULL, ADD booking_admin_fee NUMERIC(10, 2) DEFAULT NULL, DROP payment_mode_card_percent, DROP payment_mode_mobipaid_percent, DROP payment_mode_fx_euro, DROP payment_mode_pay_now_percent, DROP digi_platform_percent, DROP brand_fee_percent');
    }
}
