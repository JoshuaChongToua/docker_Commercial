<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250911103333 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE suivi_statut_prospect (id INT AUTO_INCREMENT NOT NULL, statut_prospect_id INT NOT NULL, prospect_id INT NOT NULL, user_id INT NOT NULL, created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', INDEX IDX_B1BFD610A82B75A3 (statut_prospect_id), INDEX IDX_B1BFD610D182060A (prospect_id), INDEX IDX_B1BFD610A76ED395 (user_id), INDEX IDX_B1BFD6108B8E8428 (created_at), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE suivi_statut_prospect ADD CONSTRAINT FK_B1BFD610A82B75A3 FOREIGN KEY (statut_prospect_id) REFERENCES statut_prospect (id)');
        $this->addSql('ALTER TABLE suivi_statut_prospect ADD CONSTRAINT FK_B1BFD610D182060A FOREIGN KEY (prospect_id) REFERENCES prospect (id)');
        $this->addSql('ALTER TABLE suivi_statut_prospect ADD CONSTRAINT FK_B1BFD610A76ED395 FOREIGN KEY (user_id) REFERENCES `user` (id)');
        $this->addSql('CREATE INDEX IDX_B87555156C6E55B5 ON activite (nom)');
        $this->addSql('ALTER TABLE prospect ADD masque TINYINT(1) DEFAULT 0 NOT NULL');
        $this->addSql('CREATE INDEX IDX_C9CE8C7D19653DBD ON prospect (societe)');
        $this->addSql('CREATE INDEX IDX_C9CE8C7D2A366F30 ON prospect (nom_dirigeant)');
        $this->addSql('CREATE INDEX IDX_C9CE8C7DB03B5B87 ON prospect (prenom_dirigeant)');
        $this->addSql('CREATE INDEX IDX_C9CE8C7DC35F0816 ON prospect (adresse)');
        $this->addSql('CREATE INDEX IDX_C9CE8C7D5F0C5BA7 ON prospect (cp)');
        $this->addSql('CREATE INDEX IDX_C9CE8C7D43C3D9C3 ON prospect (ville)');
        $this->addSql('CREATE INDEX IDX_C9CE8C7DDB8BBA08 ON prospect (siren)');
        $this->addSql('CREATE INDEX IDX_C9CE8C7D450FF010 ON prospect (telephone)');
        $this->addSql('CREATE INDEX IDX_C9CE8C7D8B8E8428 ON prospect (created_at)');
        $this->addSql('CREATE INDEX IDX_C9CE8C7D4AF38FD1 ON prospect (deleted_at)');
        $this->addSql('CREATE INDEX IDX_B6C830DC6C6E55B5 ON statut_prospect (nom)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE suivi_statut_prospect DROP FOREIGN KEY FK_B1BFD610A82B75A3');
        $this->addSql('ALTER TABLE suivi_statut_prospect DROP FOREIGN KEY FK_B1BFD610D182060A');
        $this->addSql('ALTER TABLE suivi_statut_prospect DROP FOREIGN KEY FK_B1BFD610A76ED395');
        $this->addSql('DROP TABLE suivi_statut_prospect');
        $this->addSql('DROP INDEX IDX_B87555156C6E55B5 ON activite');
        $this->addSql('DROP INDEX IDX_C9CE8C7D19653DBD ON prospect');
        $this->addSql('DROP INDEX IDX_C9CE8C7D2A366F30 ON prospect');
        $this->addSql('DROP INDEX IDX_C9CE8C7DB03B5B87 ON prospect');
        $this->addSql('DROP INDEX IDX_C9CE8C7DC35F0816 ON prospect');
        $this->addSql('DROP INDEX IDX_C9CE8C7D5F0C5BA7 ON prospect');
        $this->addSql('DROP INDEX IDX_C9CE8C7D43C3D9C3 ON prospect');
        $this->addSql('DROP INDEX IDX_C9CE8C7DDB8BBA08 ON prospect');
        $this->addSql('DROP INDEX IDX_C9CE8C7D450FF010 ON prospect');
        $this->addSql('DROP INDEX IDX_C9CE8C7D8B8E8428 ON prospect');
        $this->addSql('DROP INDEX IDX_C9CE8C7D4AF38FD1 ON prospect');
        $this->addSql('ALTER TABLE prospect DROP masque');
        $this->addSql('DROP INDEX IDX_B6C830DC6C6E55B5 ON statut_prospect');
    }
}
