<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250605083440 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE alerte DROP FOREIGN KEY FK_3AE753AFA6FF806');
        $this->addSql('DROP INDEX IDX_3AE753AFA6FF806 ON alerte');
        $this->addSql('ALTER TABLE alerte DROP attribue_a');
        $this->addSql('ALTER TABLE rendez_vous CHANGE etat etat TINYINT(1) NOT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE rendez_vous CHANGE etat etat VARCHAR(255) NOT NULL');
        $this->addSql('ALTER TABLE alerte ADD attribue_a INT DEFAULT NULL');
        $this->addSql('ALTER TABLE alerte ADD CONSTRAINT FK_3AE753AFA6FF806 FOREIGN KEY (attribue_a) REFERENCES user (id) ON UPDATE NO ACTION ON DELETE NO ACTION');
        $this->addSql('CREATE INDEX IDX_3AE753AFA6FF806 ON alerte (attribue_a)');
    }
}
