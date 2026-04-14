<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250505080451 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE billing DROP FOREIGN KEY FK_EC224CAA3301C60');
        $this->addSql('DROP INDEX UNIQ_EC224CAA3301C60 ON billing');
        $this->addSql('ALTER TABLE billing DROP booking_id');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE billing ADD booking_id INT NOT NULL');
        $this->addSql('ALTER TABLE billing ADD CONSTRAINT FK_EC224CAA3301C60 FOREIGN KEY (booking_id) REFERENCES manual_booking (id) ON UPDATE NO ACTION ON DELETE NO ACTION');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_EC224CAA3301C60 ON billing (booking_id)');
    }
}
