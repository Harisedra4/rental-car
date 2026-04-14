<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251214102953 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE extras (id INT AUTO_INCREMENT NOT NULL, baby_seat TINYINT(1) DEFAULT NULL, gps TINYINT(1) DEFAULT NULL, wifi TINYINT(1) DEFAULT NULL, one_way_return TINYINT(1) DEFAULT NULL, rackroof TINYINT(1) DEFAULT NULL, odd_hours TINYINT(1) DEFAULT NULL, booster_seat TINYINT(1) DEFAULT NULL, pram TINYINT(1) DEFAULT NULL, add_driver TINYINT(1) DEFAULT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE equipment DROP extras, DROP roof_rack, DROP baby_seat, DROP prams, DROP gps, DROP wifi, DROP one_way_return, DROP odd_hours, DROP additional_driver, DROP return_to_different_location');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP TABLE extras');
        $this->addSql('ALTER TABLE equipment ADD extras TINYINT(1) NOT NULL, ADD roof_rack TINYINT(1) NOT NULL, ADD baby_seat TINYINT(1) NOT NULL, ADD prams TINYINT(1) NOT NULL, ADD gps TINYINT(1) NOT NULL, ADD wifi TINYINT(1) NOT NULL, ADD one_way_return TINYINT(1) NOT NULL, ADD odd_hours TINYINT(1) NOT NULL, ADD additional_driver TINYINT(1) NOT NULL, ADD return_to_different_location TINYINT(1) NOT NULL');
    }
}
