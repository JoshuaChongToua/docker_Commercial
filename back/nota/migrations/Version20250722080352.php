<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250722080352 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            ALTER TABLE docusign_envelopes DROP FOREIGN KEY FK_ACB6ED71F1D74413
        SQL);
        $this->addSql(<<<'SQL'
            DROP TABLE docusign_envelopes
        SQL);
        $this->addSql(<<<'SQL'
            DROP TABLE grand_compte
        SQL);
        $this->addSql(<<<'SQL'
            DROP TABLE log
        SQL);
        $this->addSql(<<<'SQL'
            DROP TABLE popup
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_351268BB4F02B216 ON abonnement (contrat_signe)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_351268BB4C9FAB1A ON abonnement (duree_engagement)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_351268BBE4C1AFD ON abonnement (nb_credits)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_351268BBDC0208E4 ON abonnement (date_prochaine_facture)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_351268BBEC37B295 ON abonnement (date_cloture)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_351268BB8B8E8428 ON abonnement (created_at)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_351268BB358F19D ON abonnement (sepa)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_351268BB52EBEEF5 ON abonnement (date_debut)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_351268BB90EB03D7 ON abonnement (prix_ht)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_2FE5CE5FAD56E62 ON avenant (iban)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_2FE5CE5D4962650 ON avenant (bic)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_2FE5CE58B8E8428 ON avenant (created_at)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_2FE5CE5ED4417D2 ON avenant (moyen_paiement)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_659B1A43554F06D ON avoir (montant_ht)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_659B1A432083CC6E ON avoir (montant_ttc)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_659B1A43200E2F25 ON avoir (export_sage)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_659B1A438B8E8428 ON avoir (created_at)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_659B1A438CDE5729 ON avoir (type)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_659B1A43808E1FD0 ON avoir (montant_residuel)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_659B1A4355CAF762 ON avoir (etat)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_7E081C848B8E8428 ON commande_genapi (created_at)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_7E081C8496E4F388 ON commande_genapi (sent_at)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_7E081C84C8C7EBFF ON commande_genapi (nom_dossier)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_7E081C849A211F02 ON commande_genapi (compte_primaire)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_7E081C84B98F8721 ON commande_genapi (compte_secondaire)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_67B4D00F8CDE5729 ON conditions_generales (type)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_3DDED58B55CAF762 ON contrat_urbanisme (etat)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_3DDED58BFAD56E62 ON contrat_urbanisme (iban)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_3DDED58BD4962650 ON contrat_urbanisme (bic)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_3DDED58BFBBF7D54 ON contrat_urbanisme (titulaire_compte)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_3DDED58B8B8E8428 ON contrat_urbanisme (created_at)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_3DDED58BED4417D2 ON contrat_urbanisme (moyen_paiement)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_3DDED58B4F02B216 ON contrat_urbanisme (contrat_signe)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_8A8E26E9FF7747B4 ON conversation (titre)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_8A8E26E9A8FEB3E7 ON conversation (lu)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_8A8E26E98B8E8428 ON conversation (created_at)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_8A8E26E97653F3AE ON conversation (commercial)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_8A8E26E943625D9F ON conversation (updated_at)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_8A8E26E99F4F681C ON conversation (lu_by_commercial)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_1CC16EFE44229184 ON credit (offert)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_1CC16EFE66918367 ON credit (solde)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_1CC16EFE23B1DFE ON credit (solde_dernier_achat)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_FC51BA918CDE5729 ON erp (type)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_FC51BA913A38459F ON erp (reference_dossier)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_FC51BA916C6E55B5 ON erp (nom)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_FC51BA91B140D802 ON erp (beneficiaire)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_FC51BA91C35F0816 ON erp (adresse)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_FC51BA915F0C5BA7 ON erp (cp)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_FC51BA9143C3D9C3 ON erp (ville)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_FC51BA911649A761 ON erp (code_insee)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_FC51BA918B8E8428 ON erp (created_at)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_FC51BA9125B909F6 ON erp (generated_at)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_FC51BA912BC69C3D ON erp (token_passerelle)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_FC51BA91DD6FA5AE ON erp (generation_justificatif)
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE etude ADD logo_etude VARCHAR(255) DEFAULT NULL
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_1DDEA92419653DBD ON etude (societe)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_1DDEA92415992E6 ON etude (forme_juridique)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_1DDEA924DB8BBA08 ON etude (siren)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_1DDEA92426E94372 ON etude (siret)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_1DDEA924450FF010 ON etude (telephone)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_1DDEA924C35F0816 ON etude (adresse)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_1DDEA92443C3D9C3 ON etude (ville)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_1DDEA9245F0C5BA7 ON etude (cp)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_1DDEA9242F9E69A0 ON etude (crpcen)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_1DDEA924E7F0E78A ON etude (facturation_differente)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_1DDEA924D9E5A8D5 ON etude (adresse_facturation)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_1DDEA9246EE9B57A ON etude (ville_facturation)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_1DDEA924A9708A1A ON etude (cp_facturation)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_1DDEA9248B8E8428 ON etude (created_at)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_1DDEA924D0FCFC6B ON etude (periode_gratuite_erp)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_1DDEA924510E05FE ON etude (date_fin_periode_gratuite_erp)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_1DDEA9241AEADD23 ON etude (periode_gratuite_urba)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_1DDEA9249A0E4811 ON etude (date_fin_periode_gratuite_urba)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_1DDEA92422226133 ON etude (pack_urba_gratuit_restant)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_FE866410554F06D ON facture (montant_ht)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_FE8664102083CC6E ON facture (montant_ttc)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_FE866410200E2F25 ON facture (export_sage)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_FE8664108B8E8428 ON facture (created_at)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_FE8664108CDE5729 ON facture (type)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_FE86641055CAF762 ON facture (etat)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_FE8664106BFF0C9 ON facture (notification_fin_pack)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_FE8664107A04606F ON facture (depassement)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_FE866410F993F0A2 ON facture (consommation)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_FE86641083ECE09D ON facture (date_echeance)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_15992E6A4D60759 ON forme_juridique (libelle)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_42A95EFC8B1E5B73 ON gen_num_avoir (id_avoir)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_EC6A74DC201BCD60 ON gen_num_facture (id_facture)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_48736774BD374845 ON groupe_etude (date_entree)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_48736774D88BEC11 ON groupe_etude (date_sortie)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_2C50669C6C6E55B5 ON logiciel (nom)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_2C50669C8F52502 ON logiciel (actif)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_B6BD307F8B8E8428 ON message (created_at)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_B6BD307F55AB140 ON message (auteur)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_BF5476CA8B8E8428 ON notification (created_at)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_BF5476CAC253ECC4 ON notification (expired_at)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_BF5476CAA2F98E47 ON notification (channel)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_BF5476CA466F2FFC ON notification (target)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_AF86866F98F8BF5D ON offre (nb_credit)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_AF86866F90EB03D7 ON offre (prix_ht)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_AF86866F4C9FAB1A ON offre (duree_engagement)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_AF86866F64A42667 ON offre (debut_abo)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_AF86866F8B8E8428 ON offre (created_at)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_AF86866FC253ECC4 ON offre (expired_at)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_AF86866F8CDE5729 ON offre (type)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_AF86866F78A39C2F ON offre (offre_nationale)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_AF86866F55CAF762 ON offre (etat)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_E2F32DE55CAF762 ON pack_urba (etat)
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE parametres_compte DROP slogan_compte, DROP compte_parrain, DROP code_parrainage, DROP avertir_grand_compte, DROP comment_connaitre_nru, DROP comment_connaitre_nru_precision_autre, DROP moyen_paiement_urba
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_5F91CB5318CDCBD5 ON parametres_compte (compte_valide)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_5F91CB532B4331DF ON parametres_compte (compte_bloque)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_5F91CB5314CC14C3 ON parametres_compte (accord_reception_mail)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_5F91CB53583921DB ON parametres_compte (accord_reception_news)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_5F91CB531E60ACB7 ON parametres_compte (derniere_connexion)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_5F91CB53F38A6B7B ON parametres_compte (derniere_connexion_ip)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_5F91CB531130D85C ON parametres_compte (ip_compte)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_5F91CB538BC5DE09 ON parametres_compte (logo_compte)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_5F91CB539DF7DF9D ON parametres_compte (affiche_logo)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_5F91CB53364BD97B ON parametres_compte (acceptation_cgv)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_5F91CB53AF4288C1 ON parametres_compte (acceptation_cgu)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_5F91CB531FB9E6DC ON parametres_compte (doublon_crpcen)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_5F91CB538F52502 ON parametres_compte (actif)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_5F91CB53EE6E3DDD ON parametres_compte (joindre_georisques)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_AB5111D46C6E55B5 ON piece_jointe (nom)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_AB5111D49B76551F ON piece_jointe (fichier)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_AB5111D49FB73D77 ON piece_jointe (extension)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_7328B9EEA4D60759 ON pieces_urbanisme (libelle)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_7328B9EEF3E736B0 ON pieces_urbanisme (acronyme)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_7328B9EE989D9B62 ON pieces_urbanisme (slug)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_7328B9EEE20D81B1 ON pieces_urbanisme (puht)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_51C88FADE4C1AFD ON prestation (nb_credits)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_51C88FAD90EB03D7 ON prestation (prix_ht)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_51C88FADA4D60759 ON prestation (libelle)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_51C88FAD8CDE5729 ON prestation (type)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_96C00E358B8E8428 ON recapitulatif_impayes (created_at)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_96C00E3525B909F6 ON recapitulatif_impayes (generated_at)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_E19D9AD2A4D60759 ON service (libelle)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_E19D9AD2989D9B62 ON service (slug)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_CEDAC6BFE564F0BF ON statut_paiement (statut)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_CEDAC6BF8B8E8428 ON statut_paiement (created_at)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_CEDAC6BF90EB03D7 ON statut_paiement (prix_ht)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_CEDAC6BF8CDE5729 ON statut_paiement (type)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_CEDAC6BFED4417D2 ON statut_paiement (moyen_paiement)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_CEDAC6BFFAD56E62 ON statut_paiement (iban)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_CEDAC6BFD4962650 ON statut_paiement (bic)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_CEDAC6BFFBBF7D54 ON statut_paiement (titulaire_compte)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_BE0513AC98F8BF5D ON suivi_credit (nb_credit)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_BE0513ACA4D60759 ON suivi_credit (libelle)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_BE0513AC8B8E8428 ON suivi_credit (created_at)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_EF699620C1765B63 ON tva (departement)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_EF699620809A3D7D ON tva (taux)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_3F1605C6A4D60759 ON type_credit (libelle)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_3817CCCFA4D60759 ON type_notification (libelle)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_3817CCCF989D9B62 ON type_notification (slug)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_B6D9A27B8B8E8428 ON urbanisme (created_at)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_B6D9A27B25B909F6 ON urbanisme (generated_at)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_B6D9A27B3A38459F ON urbanisme (reference_dossier)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_B6D9A27B7AF49996 ON urbanisme (vendeur)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_B6D9A27BD03E65BE ON urbanisme (acquereur)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_B6D9A27BC35F0816 ON urbanisme (adresse)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_B6D9A27B5F0C5BA7 ON urbanisme (cp)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_B6D9A27B43C3D9C3 ON urbanisme (ville)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_B6D9A27B2BC69C3D ON urbanisme (token_passerelle)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_8D93D64935C246D5 ON user (password)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_8D93D649B98A643 ON user (email_communication)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_8D93D64916F13832 ON user (password_passerelle)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_8D93D6498B8E8428 ON user (created_at)
        SQL);
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            CREATE TABLE docusign_envelopes (id INT AUTO_INCREMENT NOT NULL, abonnement_id INT NOT NULL, docusign_id VARCHAR(123) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_unicode_ci`, type VARCHAR(123) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_unicode_ci`, UNIQUE INDEX UNIQ_ACB6ED71F1D74413 (abonnement_id), INDEX IDX_ACB6ED71B1A88A55 (docusign_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB COMMENT = '' 
        SQL);
        $this->addSql(<<<'SQL'
            CREATE TABLE grand_compte (id INT AUTO_INCREMENT NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB COMMENT = '' 
        SQL);
        $this->addSql(<<<'SQL'
            CREATE TABLE log (id INT AUTO_INCREMENT NOT NULL, type VARCHAR(255) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_unicode_ci`, envoi VARCHAR(255) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_unicode_ci`, reponse VARCHAR(255) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_unicode_ci`, created_at DATETIME NOT NULL COMMENT '(DC2Type:datetime_immutable)', PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB COMMENT = '' 
        SQL);
        $this->addSql(<<<'SQL'
            CREATE TABLE popup (id INT AUTO_INCREMENT NOT NULL, titre VARCHAR(255) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_unicode_ci`, description LONGTEXT CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_unicode_ci`, piece_jointe VARCHAR(255) CHARACTER SET utf8mb4 DEFAULT NULL COLLATE `utf8mb4_unicode_ci`, afficher TINYINT(1) NOT NULL, created_at DATETIME NOT NULL COMMENT '(DC2Type:datetime_immutable)', expired_at DATETIME NOT NULL COMMENT '(DC2Type:datetime_immutable)', PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB COMMENT = '' 
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE docusign_envelopes ADD CONSTRAINT FK_ACB6ED71F1D74413 FOREIGN KEY (abonnement_id) REFERENCES abonnement (id) ON UPDATE NO ACTION ON DELETE NO ACTION
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_351268BB4F02B216 ON abonnement
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_351268BB4C9FAB1A ON abonnement
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_351268BBE4C1AFD ON abonnement
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_351268BBDC0208E4 ON abonnement
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_351268BBEC37B295 ON abonnement
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_351268BB8B8E8428 ON abonnement
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_351268BB358F19D ON abonnement
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_351268BB52EBEEF5 ON abonnement
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_351268BB90EB03D7 ON abonnement
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_2FE5CE5FAD56E62 ON avenant
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_2FE5CE5D4962650 ON avenant
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_2FE5CE58B8E8428 ON avenant
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_2FE5CE5ED4417D2 ON avenant
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_659B1A43554F06D ON avoir
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_659B1A432083CC6E ON avoir
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_659B1A43200E2F25 ON avoir
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_659B1A438B8E8428 ON avoir
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_659B1A438CDE5729 ON avoir
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_659B1A43808E1FD0 ON avoir
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_659B1A4355CAF762 ON avoir
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_7E081C848B8E8428 ON commande_genapi
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_7E081C8496E4F388 ON commande_genapi
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_7E081C84C8C7EBFF ON commande_genapi
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_7E081C849A211F02 ON commande_genapi
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_7E081C84B98F8721 ON commande_genapi
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_67B4D00F8CDE5729 ON conditions_generales
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_3DDED58B55CAF762 ON contrat_urbanisme
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_3DDED58BFAD56E62 ON contrat_urbanisme
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_3DDED58BD4962650 ON contrat_urbanisme
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_3DDED58BFBBF7D54 ON contrat_urbanisme
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_3DDED58B8B8E8428 ON contrat_urbanisme
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_3DDED58BED4417D2 ON contrat_urbanisme
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_3DDED58B4F02B216 ON contrat_urbanisme
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_8A8E26E9FF7747B4 ON conversation
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_8A8E26E9A8FEB3E7 ON conversation
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_8A8E26E98B8E8428 ON conversation
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_8A8E26E97653F3AE ON conversation
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_8A8E26E943625D9F ON conversation
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_8A8E26E99F4F681C ON conversation
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_1CC16EFE44229184 ON credit
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_1CC16EFE66918367 ON credit
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_1CC16EFE23B1DFE ON credit
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_FC51BA918CDE5729 ON erp
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_FC51BA913A38459F ON erp
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_FC51BA916C6E55B5 ON erp
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_FC51BA91B140D802 ON erp
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_FC51BA91C35F0816 ON erp
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_FC51BA915F0C5BA7 ON erp
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_FC51BA9143C3D9C3 ON erp
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_FC51BA911649A761 ON erp
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_FC51BA918B8E8428 ON erp
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_FC51BA9125B909F6 ON erp
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_FC51BA912BC69C3D ON erp
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_FC51BA91DD6FA5AE ON erp
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_1DDEA92419653DBD ON etude
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_1DDEA92415992E6 ON etude
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_1DDEA924DB8BBA08 ON etude
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_1DDEA92426E94372 ON etude
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_1DDEA924450FF010 ON etude
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_1DDEA924C35F0816 ON etude
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_1DDEA92443C3D9C3 ON etude
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_1DDEA9245F0C5BA7 ON etude
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_1DDEA9242F9E69A0 ON etude
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_1DDEA924E7F0E78A ON etude
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_1DDEA924D9E5A8D5 ON etude
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_1DDEA9246EE9B57A ON etude
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_1DDEA924A9708A1A ON etude
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_1DDEA9248B8E8428 ON etude
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_1DDEA924D0FCFC6B ON etude
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_1DDEA924510E05FE ON etude
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_1DDEA9241AEADD23 ON etude
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_1DDEA9249A0E4811 ON etude
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_1DDEA92422226133 ON etude
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE etude DROP logo_etude
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_FE866410554F06D ON facture
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_FE8664102083CC6E ON facture
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_FE866410200E2F25 ON facture
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_FE8664108B8E8428 ON facture
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_FE8664108CDE5729 ON facture
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_FE86641055CAF762 ON facture
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_FE8664106BFF0C9 ON facture
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_FE8664107A04606F ON facture
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_FE866410F993F0A2 ON facture
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_FE86641083ECE09D ON facture
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_15992E6A4D60759 ON forme_juridique
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_42A95EFC8B1E5B73 ON gen_num_avoir
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_EC6A74DC201BCD60 ON gen_num_facture
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_48736774BD374845 ON groupe_etude
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_48736774D88BEC11 ON groupe_etude
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_2C50669C6C6E55B5 ON logiciel
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_2C50669C8F52502 ON logiciel
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_B6BD307F8B8E8428 ON message
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_B6BD307F55AB140 ON message
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_BF5476CA8B8E8428 ON notification
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_BF5476CAC253ECC4 ON notification
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_BF5476CAA2F98E47 ON notification
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_BF5476CA466F2FFC ON notification
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_AF86866F98F8BF5D ON offre
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_AF86866F90EB03D7 ON offre
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_AF86866F4C9FAB1A ON offre
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_AF86866F64A42667 ON offre
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_AF86866F8B8E8428 ON offre
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_AF86866FC253ECC4 ON offre
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_AF86866F8CDE5729 ON offre
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_AF86866F78A39C2F ON offre
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_AF86866F55CAF762 ON offre
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_E2F32DE55CAF762 ON pack_urba
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_5F91CB5318CDCBD5 ON parametres_compte
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_5F91CB532B4331DF ON parametres_compte
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_5F91CB5314CC14C3 ON parametres_compte
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_5F91CB53583921DB ON parametres_compte
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_5F91CB531E60ACB7 ON parametres_compte
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_5F91CB53F38A6B7B ON parametres_compte
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_5F91CB531130D85C ON parametres_compte
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_5F91CB538BC5DE09 ON parametres_compte
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_5F91CB539DF7DF9D ON parametres_compte
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_5F91CB53364BD97B ON parametres_compte
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_5F91CB53AF4288C1 ON parametres_compte
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_5F91CB531FB9E6DC ON parametres_compte
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_5F91CB538F52502 ON parametres_compte
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_5F91CB53EE6E3DDD ON parametres_compte
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE parametres_compte ADD slogan_compte VARCHAR(255) DEFAULT NULL, ADD compte_parrain VARCHAR(255) DEFAULT NULL, ADD code_parrainage VARCHAR(255) DEFAULT NULL, ADD avertir_grand_compte TINYINT(1) DEFAULT NULL, ADD comment_connaitre_nru VARCHAR(255) DEFAULT NULL, ADD comment_connaitre_nru_precision_autre VARCHAR(255) DEFAULT NULL, ADD moyen_paiement_urba VARCHAR(64) DEFAULT NULL
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_AB5111D46C6E55B5 ON piece_jointe
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_AB5111D49B76551F ON piece_jointe
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_AB5111D49FB73D77 ON piece_jointe
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_7328B9EEA4D60759 ON pieces_urbanisme
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_7328B9EEF3E736B0 ON pieces_urbanisme
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_7328B9EE989D9B62 ON pieces_urbanisme
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_7328B9EEE20D81B1 ON pieces_urbanisme
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_51C88FADE4C1AFD ON prestation
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_51C88FAD90EB03D7 ON prestation
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_51C88FADA4D60759 ON prestation
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_51C88FAD8CDE5729 ON prestation
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_96C00E358B8E8428 ON recapitulatif_impayes
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_96C00E3525B909F6 ON recapitulatif_impayes
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_E19D9AD2A4D60759 ON service
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_E19D9AD2989D9B62 ON service
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_CEDAC6BFE564F0BF ON statut_paiement
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_CEDAC6BF8B8E8428 ON statut_paiement
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_CEDAC6BF90EB03D7 ON statut_paiement
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_CEDAC6BF8CDE5729 ON statut_paiement
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_CEDAC6BFED4417D2 ON statut_paiement
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_CEDAC6BFFAD56E62 ON statut_paiement
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_CEDAC6BFD4962650 ON statut_paiement
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_CEDAC6BFFBBF7D54 ON statut_paiement
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_BE0513AC98F8BF5D ON suivi_credit
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_BE0513ACA4D60759 ON suivi_credit
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_BE0513AC8B8E8428 ON suivi_credit
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_EF699620C1765B63 ON tva
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_EF699620809A3D7D ON tva
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_3F1605C6A4D60759 ON type_credit
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_3817CCCFA4D60759 ON type_notification
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_3817CCCF989D9B62 ON type_notification
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_B6D9A27B8B8E8428 ON urbanisme
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_B6D9A27B25B909F6 ON urbanisme
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_B6D9A27B3A38459F ON urbanisme
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_B6D9A27B7AF49996 ON urbanisme
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_B6D9A27BD03E65BE ON urbanisme
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_B6D9A27BC35F0816 ON urbanisme
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_B6D9A27B5F0C5BA7 ON urbanisme
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_B6D9A27B43C3D9C3 ON urbanisme
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_B6D9A27B2BC69C3D ON urbanisme
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_8D93D64935C246D5 ON `user`
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_8D93D649B98A643 ON `user`
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_8D93D64916F13832 ON `user`
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_8D93D6498B8E8428 ON `user`
        SQL);
    }
}
