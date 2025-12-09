<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250417152026 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE abonnement CHANGE etat etat INT NOT NULL COMMENT \'0: crée, 1: généré et envoyé au client , 2: annulé, 3: terminé, 4:supprimé par un admin \'');
        $this->addSql('ALTER TABLE offre CHANGE duree_engagement duree_engagement INT DEFAULT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE abonnement CHANGE etat etat INT NOT NULL');
        $this->addSql('ALTER TABLE offre CHANGE duree_engagement duree_engagement INT NOT NULL');
    }
}
