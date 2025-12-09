<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20240904134246 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE etude ADD groupe_etude_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE etude ADD CONSTRAINT FK_1DDEA924D609D812 FOREIGN KEY (groupe_etude_id) REFERENCES groupe_etude (id)');
        $this->addSql('CREATE INDEX IDX_1DDEA924D609D812 ON etude (groupe_etude_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE etude DROP FOREIGN KEY FK_1DDEA924D609D812');
        $this->addSql('DROP INDEX IDX_1DDEA924D609D812 ON etude');
        $this->addSql('ALTER TABLE etude DROP groupe_etude_id');
    }
}
