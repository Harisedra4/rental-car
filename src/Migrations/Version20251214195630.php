<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251214195630 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE insurance_deposit (id INT AUTO_INCREMENT NOT NULL, is_claimed TINYINT(1) DEFAULT NULL, claimed_amount INT DEFAULT NULL, by_cash TINYINT(1) DEFAULT NULL, by_cash_pre_authorised_ammount INT DEFAULT NULL, by_cash_released_amount INT DEFAULT NULL, by_card TINYINT(1) DEFAULT NULL, by_card_pre_authorised_amount INT DEFAULT NULL, by_card_released_amount INT DEFAULT NULL, by_online TINYINT(1) DEFAULT NULL, by_online_pre_authorised_amount INT DEFAULT NULL, by_online_released_amount INT DEFAULT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE equipment DROP brn_file_name');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP TABLE insurance_deposit');
        $this->addSql('ALTER TABLE equipment ADD brn_file_name VARCHAR(255) DEFAULT NULL');
    }
}
