<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250423061615 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            ALTER TABLE abonnement ADD statut_paiement_id INT NOT NULL, CHANGE etat etat INT NOT NULL COMMENT '0: crée, 1: généré et envoyé au client , 2: annulé, 3: terminé, 4:supprimé par un admin '
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE abonnement ADD CONSTRAINT FK_351268BB53E537D1 FOREIGN KEY (statut_paiement_id) REFERENCES statut_paiement (id)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE UNIQUE INDEX UNIQ_351268BB53E537D1 ON abonnement (statut_paiement_id)
        SQL);
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            ALTER TABLE abonnement DROP FOREIGN KEY FK_351268BB53E537D1
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX UNIQ_351268BB53E537D1 ON abonnement
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE abonnement DROP statut_paiement_id, CHANGE etat etat INT NOT NULL
        SQL);
    }
}
