<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250515102552 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE manual_booking ADD vehicle_id INT NOT NULL, DROP car');
        $this->addSql('DELETE FROM manual_booking WHERE vehicle_id NOT IN (SELECT id FROM vehicle)');
        $this->addSql('ALTER TABLE manual_booking ADD CONSTRAINT FK_2FB0AFD545317D1 FOREIGN KEY (vehicle_id) REFERENCES vehicle (id)');
        $this->addSql('CREATE INDEX IDX_2FB0AFD545317D1 ON manual_booking (vehicle_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE manual_booking DROP FOREIGN KEY FK_2FB0AFD545317D1');
        $this->addSql('DROP INDEX IDX_2FB0AFD545317D1 ON manual_booking');
        $this->addSql('ALTER TABLE manual_booking ADD car VARCHAR(255) DEFAULT NULL, DROP vehicle_id');
    }
}
