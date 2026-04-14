<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250709081441 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE vehicle ADD business_lead_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE vehicle ADD CONSTRAINT FK_1B80E4865D66FEC0 FOREIGN KEY (business_lead_id) REFERENCES business_lead (id)');
        $this->addSql('CREATE INDEX IDX_1B80E4865D66FEC0 ON vehicle (business_lead_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE vehicle DROP FOREIGN KEY FK_1B80E4865D66FEC0');
        $this->addSql('DROP INDEX IDX_1B80E4865D66FEC0 ON vehicle');
        $this->addSql('ALTER TABLE vehicle DROP business_lead_id');
    }
}
