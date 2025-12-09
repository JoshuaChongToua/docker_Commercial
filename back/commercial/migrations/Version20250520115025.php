<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250520115025 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE alerte ADD date_debut DATETIME NOT NULL, ADD date_fin DATETIME NOT NULL, DROP date');
        $this->addSql('ALTER TABLE rendez_vous ADD date_debut DATETIME NOT NULL, ADD date_fin DATETIME NOT NULL, DROP date');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE alerte ADD date DATETIME DEFAULT NULL, DROP date_debut, DROP date_fin');
        $this->addSql('ALTER TABLE rendez_vous ADD date DATETIME DEFAULT NULL, DROP date_debut, DROP date_fin');
    }
}
