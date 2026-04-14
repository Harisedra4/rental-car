<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260311061151 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE insurance_deposit ADD payment_method VARCHAR(255) DEFAULT NULL, ADD pre_authorised_ammount NUMERIC(10, 2) DEFAULT NULL, ADD released_amount NUMERIC(10, 2) DEFAULT NULL, DROP by_cash, DROP by_cash_pre_authorised_ammount, DROP by_cash_released_amount, DROP by_card, DROP by_card_pre_authorised_amount, DROP by_card_released_amount, DROP by_online, DROP by_online_pre_authorised_amount, DROP by_online_released_amount');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE insurance_deposit ADD by_cash TINYINT(1) DEFAULT NULL, ADD by_cash_pre_authorised_ammount NUMERIC(10, 2) DEFAULT NULL, ADD by_cash_released_amount NUMERIC(10, 2) DEFAULT NULL, ADD by_card TINYINT(1) DEFAULT NULL, ADD by_card_pre_authorised_amount NUMERIC(10, 2) DEFAULT NULL, ADD by_card_released_amount NUMERIC(10, 2) DEFAULT NULL, ADD by_online TINYINT(1) DEFAULT NULL, ADD by_online_pre_authorised_amount NUMERIC(10, 2) DEFAULT NULL, ADD by_online_released_amount NUMERIC(10, 2) DEFAULT NULL, DROP payment_method, DROP pre_authorised_ammount, DROP released_amount');
    }
}
