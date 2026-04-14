<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260407204904 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE payment ADD digi_platform_fee NUMERIC(10, 2) DEFAULT NULL, ADD brand_fee NUMERIC(10, 2) DEFAULT NULL, CHANGE to_car_supplier to_car_supplier NUMERIC(10, 2) DEFAULT NULL, CHANGE to_service_provider to_service_provider NUMERIC(10, 2) DEFAULT NULL, CHANGE rcfa_fee rcfa_fee NUMERIC(10, 2) DEFAULT NULL, CHANGE admin_fee admin_fee NUMERIC(10, 2) DEFAULT NULL, CHANGE at_desk at_desk NUMERIC(10, 2) DEFAULT NULL, CHANGE payment_type_cash_mur payment_type_cash_mur NUMERIC(10, 2) NOT NULL, CHANGE payment_type_cash_eur payment_type_cash_eur NUMERIC(10, 2) NOT NULL, CHANGE payment_type_online payment_type_online NUMERIC(10, 2) NOT NULL, CHANGE payment_type_pos payment_type_pos NUMERIC(10, 2) NOT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE payment DROP digi_platform_fee, DROP brand_fee, CHANGE payment_type_cash_mur payment_type_cash_mur INT NOT NULL, CHANGE payment_type_cash_eur payment_type_cash_eur INT NOT NULL, CHANGE payment_type_online payment_type_online INT NOT NULL, CHANGE payment_type_pos payment_type_pos INT NOT NULL, CHANGE to_car_supplier to_car_supplier INT DEFAULT NULL, CHANGE to_service_provider to_service_provider INT DEFAULT NULL, CHANGE rcfa_fee rcfa_fee INT DEFAULT NULL, CHANGE admin_fee admin_fee INT DEFAULT NULL, CHANGE at_desk at_desk INT DEFAULT NULL');
    }
}
