<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251207200158 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE user_business_lead (user_id INT NOT NULL, business_lead_id INT NOT NULL, INDEX IDX_9684CE96A76ED395 (user_id), INDEX IDX_9684CE965D66FEC0 (business_lead_id), PRIMARY KEY(user_id, business_lead_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE user_business_lead ADD CONSTRAINT FK_9684CE96A76ED395 FOREIGN KEY (user_id) REFERENCES user (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE user_business_lead ADD CONSTRAINT FK_9684CE965D66FEC0 FOREIGN KEY (business_lead_id) REFERENCES business_lead (id) ON DELETE CASCADE');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP TABLE user_business_lead');
    }
}
