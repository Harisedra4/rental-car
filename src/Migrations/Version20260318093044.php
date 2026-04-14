<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260318093044 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE booking ADD pickup_reminder_email_sent_at DATETIME DEFAULT NULL, ADD pickup_reminder_whatsapp_sent_at DATETIME DEFAULT NULL, ADD return_reminder_email_sent_at DATETIME DEFAULT NULL, ADD return_reminder_whatsapp_sent_at DATETIME DEFAULT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE booking DROP pickup_reminder_email_sent_at, DROP pickup_reminder_whatsapp_sent_at, DROP return_reminder_email_sent_at, DROP return_reminder_whatsapp_sent_at');
    }
}
