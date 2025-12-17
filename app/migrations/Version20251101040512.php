<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251101040512 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE `order` ADD doctor_id INT NOT NULL, DROP doctor');
        $this->addSql('ALTER TABLE `order` ADD CONSTRAINT FK_F529939887F4FB17 FOREIGN KEY (doctor_id) REFERENCES doctors (id)');
        $this->addSql('CREATE INDEX IDX_F529939887F4FB17 ON `order` (doctor_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE `order` DROP FOREIGN KEY FK_F529939887F4FB17');
        $this->addSql('DROP INDEX IDX_F529939887F4FB17 ON `order`');
        $this->addSql('ALTER TABLE `order` ADD doctor VARCHAR(255) NOT NULL, DROP doctor_id');
    }
}
