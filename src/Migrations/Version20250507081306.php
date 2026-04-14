<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250507081306 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE billing CHANGE days days INT DEFAULT NULL, CHANGE rate_per_day rate_per_day NUMERIC(10, 2) DEFAULT NULL, CHANGE sub_total sub_total NUMERIC(10, 2) DEFAULT NULL, CHANGE extras_sub_total extras_sub_total NUMERIC(10, 2) DEFAULT NULL, CHANGE grand_total grand_total NUMERIC(10, 2) DEFAULT NULL, CHANGE deposit_percentage deposit_percentage NUMERIC(10, 2) DEFAULT NULL, CHANGE deposit_amount deposit_amount NUMERIC(10, 2) DEFAULT NULL, CHANGE payment_at_desk payment_at_desk NUMERIC(10, 2) DEFAULT NULL, CHANGE insurance_deposit insurance_deposit NUMERIC(10, 2) DEFAULT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE billing CHANGE days days INT NOT NULL, CHANGE rate_per_day rate_per_day NUMERIC(10, 2) NOT NULL, CHANGE sub_total sub_total NUMERIC(10, 2) NOT NULL, CHANGE extras_sub_total extras_sub_total NUMERIC(10, 2) NOT NULL, CHANGE grand_total grand_total NUMERIC(10, 2) NOT NULL, CHANGE deposit_percentage deposit_percentage NUMERIC(5, 2) NOT NULL, CHANGE deposit_amount deposit_amount NUMERIC(10, 2) NOT NULL, CHANGE payment_at_desk payment_at_desk NUMERIC(10, 2) NOT NULL, CHANGE insurance_deposit insurance_deposit NUMERIC(10, 2) NOT NULL');
    }
}
