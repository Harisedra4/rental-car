<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260406213446 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE payment ADD payment_type_cash_mur INT NOT NULL, ADD payment_type_cash_eur INT NOT NULL, ADD payment_type_online INT NOT NULL, ADD payment_type_pos INT NOT NULL, DROP payment_type_cash, DROP payment_type_cheque, DROP payment_type_card');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE payment ADD payment_type_cash INT NOT NULL, ADD payment_type_cheque INT NOT NULL, ADD payment_type_card INT NOT NULL, DROP payment_type_cash_mur, DROP payment_type_cash_eur, DROP payment_type_online, DROP payment_type_pos');
    }
}
