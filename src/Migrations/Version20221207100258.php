<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20221207100258 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE vendor ADD latitude VARCHAR(255) NOT NULL, ADD longitude VARCHAR(255) NOT NULL, ADD phone VARCHAR(255) DEFAULT NULL, ADD address VARCHAR(255) DEFAULT NULL, ADD opening_hours_monday VARCHAR(255) DEFAULT NULL, ADD opening_hours_tuesday VARCHAR(255) DEFAULT NULL, ADD opening_hours_wednesday VARCHAR(255) DEFAULT NULL, ADD opening_hours_thursday VARCHAR(255) DEFAULT NULL, ADD opening_hours_friday VARCHAR(255) DEFAULT NULL, ADD opening_hours_saturday VARCHAR(255) DEFAULT NULL, ADD opening_hours_sunday VARCHAR(255) DEFAULT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE vendor DROP latitude, DROP longitude, DROP phone, DROP address, DROP opening_hours_monday, DROP opening_hours_tuesday, DROP opening_hours_wednesday, DROP opening_hours_thursday, DROP opening_hours_friday, DROP opening_hours_saturday, DROP opening_hours_sunday');
    }
}
