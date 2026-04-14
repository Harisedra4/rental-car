<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251008190145 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE job_assignment ADD action_id VARCHAR(255) DEFAULT NULL');
        $this->addSql('ALTER TABLE job_assignment RENAME INDEX idx_5ab2d4a77c05c664 TO IDX_5AB2D4A7CCD3E164');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE job_assignment DROP action_id');
        $this->addSql('ALTER TABLE job_assignment RENAME INDEX idx_5ab2d4a7ccd3e164 TO IDX_5AB2D4A77C05C664');
    }
}
