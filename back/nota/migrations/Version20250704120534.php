<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250704120534 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE etude ADD logiciel_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE etude ADD CONSTRAINT FK_1DDEA924CA84195D FOREIGN KEY (logiciel_id) REFERENCES logiciel (id)');
        $this->addSql('CREATE INDEX IDX_1DDEA924CA84195D ON etude (logiciel_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE etude DROP FOREIGN KEY FK_1DDEA924CA84195D');
        $this->addSql('DROP INDEX IDX_1DDEA924CA84195D ON etude');
        $this->addSql('ALTER TABLE etude DROP logiciel_id');
    }
}
