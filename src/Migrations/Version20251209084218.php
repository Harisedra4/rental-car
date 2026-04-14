<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251209084218 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE equipment ADD roof_rack TINYINT(1) NOT NULL, ADD baby_seat TINYINT(1) NOT NULL, ADD prams TINYINT(1) NOT NULL, ADD gps TINYINT(1) NOT NULL, ADD wifi TINYINT(1) NOT NULL, ADD one_way_return TINYINT(1) NOT NULL, ADD odd_hours TINYINT(1) NOT NULL, ADD additional_driver TINYINT(1) NOT NULL, ADD return_to_different_location TINYINT(1) NOT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE equipment DROP roof_rack, DROP baby_seat, DROP prams, DROP gps, DROP wifi, DROP one_way_return, DROP odd_hours, DROP additional_driver, DROP return_to_different_location');
    }
}
