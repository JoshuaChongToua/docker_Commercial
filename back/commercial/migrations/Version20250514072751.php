<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250514072751 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE alerte DROP FOREIGN KEY FK_3AE753AE173B1B8');
        $this->addSql('ALTER TABLE rendez_vous DROP FOREIGN KEY FK_65E8AA0AE173B1B8');
        $this->addSql('ALTER TABLE commentaire DROP FOREIGN KEY FK_67F068BCE173B1B8');
        $this->addSql('CREATE TABLE plateforme (id INT AUTO_INCREMENT NOT NULL, libelle VARCHAR(255) NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('DROP TABLE client');
        $this->addSql('DROP INDEX IDX_3AE753AE173B1B8 ON alerte');
        $this->addSql('ALTER TABLE alerte ADD plateforme_client_id INT NOT NULL, CHANGE id_client id_client INT NOT NULL');
        $this->addSql('ALTER TABLE alerte ADD CONSTRAINT FK_3AE753A57C919A5 FOREIGN KEY (plateforme_client_id) REFERENCES plateforme (id)');
        $this->addSql('CREATE INDEX IDX_3AE753A57C919A5 ON alerte (plateforme_client_id)');
        $this->addSql('DROP INDEX IDX_67F068BCE173B1B8 ON commentaire');
        $this->addSql('ALTER TABLE commentaire ADD plateforme_client_id INT NOT NULL, CHANGE id_client id_client INT NOT NULL');
        $this->addSql('ALTER TABLE commentaire ADD CONSTRAINT FK_67F068BC57C919A5 FOREIGN KEY (plateforme_client_id) REFERENCES plateforme (id)');
        $this->addSql('CREATE INDEX IDX_67F068BC57C919A5 ON commentaire (plateforme_client_id)');
        $this->addSql('ALTER TABLE modification_fiche_client ADD plateforme_client_id INT NOT NULL, CHANGE date_modif date_modif DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\'');
        $this->addSql('ALTER TABLE modification_fiche_client ADD CONSTRAINT FK_44C973A857C919A5 FOREIGN KEY (plateforme_client_id) REFERENCES plateforme (id)');
        $this->addSql('CREATE INDEX IDX_44C973A857C919A5 ON modification_fiche_client (plateforme_client_id)');
        $this->addSql('DROP INDEX IDX_65E8AA0AE173B1B8 ON rendez_vous');
        $this->addSql('ALTER TABLE rendez_vous ADD plateforme_client_id INT NOT NULL, CHANGE id_client id_client INT NOT NULL');
        $this->addSql('ALTER TABLE rendez_vous ADD CONSTRAINT FK_65E8AA0A57C919A5 FOREIGN KEY (plateforme_client_id) REFERENCES plateforme (id)');
        $this->addSql('CREATE INDEX IDX_65E8AA0A57C919A5 ON rendez_vous (plateforme_client_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE alerte DROP FOREIGN KEY FK_3AE753A57C919A5');
        $this->addSql('ALTER TABLE commentaire DROP FOREIGN KEY FK_67F068BC57C919A5');
        $this->addSql('ALTER TABLE modification_fiche_client DROP FOREIGN KEY FK_44C973A857C919A5');
        $this->addSql('ALTER TABLE rendez_vous DROP FOREIGN KEY FK_65E8AA0A57C919A5');
        $this->addSql('CREATE TABLE client (id INT AUTO_INCREMENT NOT NULL, ref_client INT NOT NULL, plateforme VARCHAR(255) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_unicode_ci`, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB COMMENT = \'\' ');
        $this->addSql('DROP TABLE plateforme');
        $this->addSql('DROP INDEX IDX_3AE753A57C919A5 ON alerte');
        $this->addSql('ALTER TABLE alerte DROP plateforme_client_id, CHANGE id_client id_client INT DEFAULT NULL');
        $this->addSql('ALTER TABLE alerte ADD CONSTRAINT FK_3AE753AE173B1B8 FOREIGN KEY (id_client) REFERENCES client (id) ON UPDATE NO ACTION ON DELETE NO ACTION');
        $this->addSql('CREATE INDEX IDX_3AE753AE173B1B8 ON alerte (id_client)');
        $this->addSql('DROP INDEX IDX_65E8AA0A57C919A5 ON rendez_vous');
        $this->addSql('ALTER TABLE rendez_vous DROP plateforme_client_id, CHANGE id_client id_client INT DEFAULT NULL');
        $this->addSql('ALTER TABLE rendez_vous ADD CONSTRAINT FK_65E8AA0AE173B1B8 FOREIGN KEY (id_client) REFERENCES client (id) ON UPDATE NO ACTION ON DELETE NO ACTION');
        $this->addSql('CREATE INDEX IDX_65E8AA0AE173B1B8 ON rendez_vous (id_client)');
        $this->addSql('DROP INDEX IDX_44C973A857C919A5 ON modification_fiche_client');
        $this->addSql('ALTER TABLE modification_fiche_client DROP plateforme_client_id, CHANGE date_modif date_modif VARCHAR(255) NOT NULL');
        $this->addSql('DROP INDEX IDX_67F068BC57C919A5 ON commentaire');
        $this->addSql('ALTER TABLE commentaire DROP plateforme_client_id, CHANGE id_client id_client INT DEFAULT NULL');
        $this->addSql('ALTER TABLE commentaire ADD CONSTRAINT FK_67F068BCE173B1B8 FOREIGN KEY (id_client) REFERENCES client (id) ON UPDATE NO ACTION ON DELETE NO ACTION');
        $this->addSql('CREATE INDEX IDX_67F068BCE173B1B8 ON commentaire (id_client)');
    }
}
