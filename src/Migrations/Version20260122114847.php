<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260122114847 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE insurance_deposit CHANGE claimed_amount claimed_amount NUMERIC(10, 2) DEFAULT NULL, CHANGE by_cash_pre_authorised_ammount by_cash_pre_authorised_ammount NUMERIC(10, 2) DEFAULT NULL, CHANGE by_cash_released_amount by_cash_released_amount NUMERIC(10, 2) DEFAULT NULL, CHANGE by_card_pre_authorised_amount by_card_pre_authorised_amount NUMERIC(10, 2) DEFAULT NULL, CHANGE by_card_released_amount by_card_released_amount NUMERIC(10, 2) DEFAULT NULL, CHANGE by_online_pre_authorised_amount by_online_pre_authorised_amount NUMERIC(10, 2) DEFAULT NULL, CHANGE by_online_released_amount by_online_released_amount NUMERIC(10, 2) DEFAULT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE insurance_deposit CHANGE claimed_amount claimed_amount INT DEFAULT NULL, CHANGE by_cash_pre_authorised_ammount by_cash_pre_authorised_ammount INT DEFAULT NULL, CHANGE by_cash_released_amount by_cash_released_amount INT DEFAULT NULL, CHANGE by_card_pre_authorised_amount by_card_pre_authorised_amount INT DEFAULT NULL, CHANGE by_card_released_amount by_card_released_amount INT DEFAULT NULL, CHANGE by_online_pre_authorised_amount by_online_pre_authorised_amount INT DEFAULT NULL, CHANGE by_online_released_amount by_online_released_amount INT DEFAULT NULL');
    }
}
