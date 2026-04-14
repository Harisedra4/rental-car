<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20221201113251 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        if (!$schema->hasTable('vendor_activity')) {
            $this->addSql('CREATE TABLE vendor_activity (id INT AUTO_INCREMENT NOT NULL, vendor_id INT DEFAULT NULL, title VARCHAR(255) NOT NULL, category VARCHAR(255) NOT NULL, description LONGTEXT DEFAULT NULL, latitude VARCHAR(255) NOT NULL, longitude VARCHAR(255) NOT NULL, phone VARCHAR(255) DEFAULT NULL, address VARCHAR(255) DEFAULT NULL, opening_hours_monday VARCHAR(255) DEFAULT NULL, opening_hours_tuesday VARCHAR(255) DEFAULT NULL, opening_hours_wednesday VARCHAR(255) DEFAULT NULL, opening_hours_thursday VARCHAR(255) DEFAULT NULL, opening_hours_friday VARCHAR(255) DEFAULT NULL, opening_hours_saturday VARCHAR(255) DEFAULT NULL, opening_hours_sunday VARCHAR(255) DEFAULT NULL, icon VARCHAR(255) DEFAULT NULL, INDEX IDX_716702ABF603EE73 (vendor_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
            $this->addSql('ALTER TABLE vendor_activity ADD CONSTRAINT FK_716702ABF603EE73 FOREIGN KEY (vendor_id) REFERENCES vendor (id)');
        }
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP TABLE vendor_activity');
    }
}
