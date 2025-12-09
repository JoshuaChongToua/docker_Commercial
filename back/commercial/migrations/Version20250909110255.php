<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250909110255 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE INDEX IDX_3AE753AE173B1B8 ON alerte (id_client)');
        $this->addSql('CREATE INDEX IDX_3AE753A497DD634 ON alerte (categorie)');
        $this->addSql('CREATE INDEX IDX_3AE753A55CAF762 ON alerte (etat)');
        $this->addSql('CREATE INDEX IDX_3AE753A2E13599D ON alerte (sujet)');
        $this->addSql('CREATE INDEX IDX_3AE753A8B8E8428 ON alerte (created_at)');
        $this->addSql('CREATE INDEX IDX_3AE753A43625D9F ON alerte (updated_at)');
        $this->addSql('CREATE INDEX IDX_3AE753A2DEF560B ON alerte (masquer)');
        $this->addSql('CREATE INDEX IDX_3AE753A52EBEEF5 ON alerte (date_debut)');
        $this->addSql('CREATE INDEX IDX_3AE753A209B4867 ON alerte (date_report)');
        $this->addSql('CREATE INDEX IDX_67F068BC2E13599D ON commentaire (sujet)');
        $this->addSql('CREATE INDEX IDX_67F068BC497DD634 ON commentaire (categorie)');
        $this->addSql('CREATE INDEX IDX_67F068BC8B8E8428 ON commentaire (created_at)');
        $this->addSql('CREATE INDEX IDX_67F068BC43625D9F ON commentaire (updated_at)');
        $this->addSql('CREATE INDEX IDX_67F068BC2DEF560B ON commentaire (masquer)');
        $this->addSql('CREATE INDEX IDX_67F068BCE173B1B8 ON commentaire (id_client)');
        $this->addSql('CREATE INDEX IDX_C1765B63F55AE19E ON departement (numero)');
        $this->addSql('CREATE INDEX IDX_C1765B636C6E55B5 ON departement (nom)');
        $this->addSql('CREATE INDEX IDX_44C973A8EF6425D2 ON modification_fiche_client (modification)');
        $this->addSql('CREATE INDEX IDX_44C973A8C92704BB ON modification_fiche_client (avant)');
        $this->addSql('CREATE INDEX IDX_44C973A88FBC0A26 ON modification_fiche_client (apres)');
        $this->addSql('CREATE INDEX IDX_44C973A821053C47 ON modification_fiche_client (date_modif)');
        $this->addSql('CREATE INDEX IDX_44C973A8E173B1B8 ON modification_fiche_client (id_client)');
        $this->addSql('CREATE INDEX IDX_3C020C11A4D60759 ON plateforme (libelle)');
        $this->addSql('ALTER TABLE prospect ADD crpcen VARCHAR(255) DEFAULT NULL');
        $this->addSql('CREATE INDEX IDX_65E8AA0A497DD634 ON rendez_vous (categorie)');
        $this->addSql('CREATE INDEX IDX_65E8AA0A55CAF762 ON rendez_vous (etat)');
        $this->addSql('CREATE INDEX IDX_65E8AA0A2E13599D ON rendez_vous (sujet)');
        $this->addSql('CREATE INDEX IDX_65E8AA0A8B8E8428 ON rendez_vous (created_at)');
        $this->addSql('CREATE INDEX IDX_65E8AA0A43625D9F ON rendez_vous (updated_at)');
        $this->addSql('CREATE INDEX IDX_65E8AA0AE173B1B8 ON rendez_vous (id_client)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP INDEX IDX_65E8AA0A497DD634 ON rendez_vous');
        $this->addSql('DROP INDEX IDX_65E8AA0A55CAF762 ON rendez_vous');
        $this->addSql('DROP INDEX IDX_65E8AA0A2E13599D ON rendez_vous');
        $this->addSql('DROP INDEX IDX_65E8AA0A8B8E8428 ON rendez_vous');
        $this->addSql('DROP INDEX IDX_65E8AA0A43625D9F ON rendez_vous');
        $this->addSql('DROP INDEX IDX_65E8AA0AE173B1B8 ON rendez_vous');
        $this->addSql('ALTER TABLE prospect DROP crpcen');
        $this->addSql('DROP INDEX IDX_C1765B63F55AE19E ON departement');
        $this->addSql('DROP INDEX IDX_C1765B636C6E55B5 ON departement');
        $this->addSql('DROP INDEX IDX_3C020C11A4D60759 ON plateforme');
        $this->addSql('DROP INDEX IDX_3AE753AE173B1B8 ON alerte');
        $this->addSql('DROP INDEX IDX_3AE753A497DD634 ON alerte');
        $this->addSql('DROP INDEX IDX_3AE753A55CAF762 ON alerte');
        $this->addSql('DROP INDEX IDX_3AE753A2E13599D ON alerte');
        $this->addSql('DROP INDEX IDX_3AE753A8B8E8428 ON alerte');
        $this->addSql('DROP INDEX IDX_3AE753A43625D9F ON alerte');
        $this->addSql('DROP INDEX IDX_3AE753A2DEF560B ON alerte');
        $this->addSql('DROP INDEX IDX_3AE753A52EBEEF5 ON alerte');
        $this->addSql('DROP INDEX IDX_3AE753A209B4867 ON alerte');
        $this->addSql('DROP INDEX IDX_67F068BC2E13599D ON commentaire');
        $this->addSql('DROP INDEX IDX_67F068BC497DD634 ON commentaire');
        $this->addSql('DROP INDEX IDX_67F068BC8B8E8428 ON commentaire');
        $this->addSql('DROP INDEX IDX_67F068BC43625D9F ON commentaire');
        $this->addSql('DROP INDEX IDX_67F068BC2DEF560B ON commentaire');
        $this->addSql('DROP INDEX IDX_67F068BCE173B1B8 ON commentaire');
        $this->addSql('DROP INDEX IDX_44C973A8EF6425D2 ON modification_fiche_client');
        $this->addSql('DROP INDEX IDX_44C973A8C92704BB ON modification_fiche_client');
        $this->addSql('DROP INDEX IDX_44C973A88FBC0A26 ON modification_fiche_client');
        $this->addSql('DROP INDEX IDX_44C973A821053C47 ON modification_fiche_client');
        $this->addSql('DROP INDEX IDX_44C973A8E173B1B8 ON modification_fiche_client');
    }
}
