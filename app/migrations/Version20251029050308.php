<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251029050308 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE doctors_schedule (id INT AUTO_INCREMENT NOT NULL, store_id INT NOT NULL, doctor_id INT NOT NULL, selected TINYINT(1) NOT NULL, schedule VARCHAR(1000) NOT NULL, INDEX IDX_EE8BD62EB092A811 (store_id), INDEX IDX_EE8BD62E87F4FB17 (doctor_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE doctors_schedule ADD CONSTRAINT FK_EE8BD62EB092A811 FOREIGN KEY (store_id) REFERENCES store (id)');
        $this->addSql('ALTER TABLE doctors_schedule ADD CONSTRAINT FK_EE8BD62E87F4FB17 FOREIGN KEY (doctor_id) REFERENCES doctors (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE doctors_schedule DROP FOREIGN KEY FK_EE8BD62EB092A811');
        $this->addSql('ALTER TABLE doctors_schedule DROP FOREIGN KEY FK_EE8BD62E87F4FB17');
        $this->addSql('DROP TABLE doctors_schedule');
    }
}
