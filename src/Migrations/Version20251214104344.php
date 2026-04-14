<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251214104344 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE pickup ADD extras_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE pickup ADD CONSTRAINT FK_419E39FD955D4F3F FOREIGN KEY (extras_id) REFERENCES extras (id)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_419E39FD955D4F3F ON pickup (extras_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE pickup DROP FOREIGN KEY FK_419E39FD955D4F3F');
        $this->addSql('DROP INDEX UNIQ_419E39FD955D4F3F ON pickup');
        $this->addSql('ALTER TABLE pickup DROP extras_id');
    }
}
