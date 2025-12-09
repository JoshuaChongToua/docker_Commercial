<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20241010113243 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE avoir ADD etude_id INT NOT NULL');
        $this->addSql('ALTER TABLE avoir ADD CONSTRAINT FK_659B1A4347ABD362 FOREIGN KEY (etude_id) REFERENCES etude (id)');
        $this->addSql('CREATE INDEX IDX_659B1A4347ABD362 ON avoir (etude_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE avoir DROP FOREIGN KEY FK_659B1A4347ABD362');
        $this->addSql('DROP INDEX IDX_659B1A4347ABD362 ON avoir');
        $this->addSql('ALTER TABLE avoir DROP etude_id');
    }
}
