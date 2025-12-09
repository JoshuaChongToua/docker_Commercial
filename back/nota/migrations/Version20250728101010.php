<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250728101010 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<SQL
            CREATE FUNCTION add_new_facture() RETURNS INT
            BEGIN
            DECLARE max_idFacture INT;
            DECLARE new_idFacture INT;
            
            -- Obtenir la valeur maximale actuelle de idFacture
            SELECT IFNULL(MAX(id_facture), 0) INTO max_idFacture FROM gen_num_facture;
            
            -- Calculer la nouvelle valeur de idFacture
            SET new_idFacture = max_idFacture + 1;
            
            -- Insérer la nouvelle facture avec idFacture + 1
            INSERT INTO gen_num_facture (id_facture) VALUES (new_idFacture);
            
            -- Retourner la nouvelle valeur de idFacture
            RETURN new_idFacture;
            END
        SQL);
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<SQL
            CREATE FUNCTION add_new_avoir() RETURNS INT
            BEGIN
            DECLARE max_idAvoir INT;
            DECLARE new_idAvoir INT;
            
            -- Obtenir la valeur maximale actuelle de idAvoir
            SELECT IFNULL(MAX(id_avoir), 0) INTO max_idAvoir FROM gen_num_avoir;
            
            -- Calculer la nouvelle valeur de idAvoir
            SET new_idAvoir = max_idAvoir + 1;
            
            -- Insérer la nouvelle facture avec idAvoir + 1
            INSERT INTO gen_num_avoir (id_avoir) VALUES (new_idAvoir);
            
            -- Retourner la nouvelle valeur de idAvoir
            RETURN new_idAvoir;
            END
        SQL);
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            DROP FUNCTION add_new_facture;
        SQL);
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            DROP FUNCTION add_new_avoir;
        SQL);
    }
}
