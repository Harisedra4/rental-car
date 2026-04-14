<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260409155319 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE payment ADD payment_method VARCHAR(50) DEFAULT NULL, ADD payment_amount NUMERIC(10, 2) DEFAULT NULL, DROP payment_type_cash_mur, DROP payment_type_cash_eur, DROP payment_type_online, DROP payment_type_pos');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE payment ADD payment_type_cash_mur NUMERIC(10, 2) NOT NULL, ADD payment_type_cash_eur NUMERIC(10, 2) NOT NULL, ADD payment_type_online NUMERIC(10, 2) NOT NULL, ADD payment_type_pos NUMERIC(10, 2) NOT NULL, DROP payment_method, DROP payment_amount');
    }
}
