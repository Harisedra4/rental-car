<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251009202159 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP INDEX UNIQ_5AB2D4A7320A0774 ON job_assignment');
        $this->addSql('CREATE UNIQUE INDEX booking_task_unique ON job_assignment (booking_ref, task_type)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP INDEX booking_task_unique ON job_assignment');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_5AB2D4A7320A0774 ON job_assignment (booking_ref)');
    }
}
