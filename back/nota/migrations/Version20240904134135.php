<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20240904134135 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE abonnement (id INT AUTO_INCREMENT NOT NULL, user_id INT NOT NULL, contrat_signe TINYINT(1) NOT NULL, etat INT NOT NULL, duree_engagement INT NOT NULL, nb_credits INT NOT NULL, date_prochaine_facture DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', date_cloture DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', sepa INT NOT NULL, depassement INT DEFAULT NULL, INDEX IDX_351268BBA76ED395 (user_id), INDEX IDX_351268BB55CAF762 (etat), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE avenant (id INT AUTO_INCREMENT NOT NULL, abonnement_id INT NOT NULL, iban VARCHAR(255) NOT NULL, bic VARCHAR(255) NOT NULL, created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', INDEX IDX_2FE5CE5F1D74413 (abonnement_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE avoir (id INT AUTO_INCREMENT NOT NULL, facture_id INT NOT NULL, numero VARCHAR(123) NOT NULL, montant_ht DOUBLE PRECISION NOT NULL, montant_ttc DOUBLE PRECISION NOT NULL, export_sage TINYINT(1) NOT NULL, created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', type VARCHAR(12) NOT NULL, UNIQUE INDEX UNIQ_659B1A437F2DEE08 (facture_id), INDEX IDX_659B1A43F55AE19E (numero), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE commande_genapi (id INT AUTO_INCREMENT NOT NULL, erp_id INT DEFAULT NULL, urbanisme_id INT DEFAULT NULL, dossier INT NOT NULL, created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', sent_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', UNIQUE INDEX UNIQ_7E081C8498D6305B (erp_id), UNIQUE INDEX UNIQ_7E081C845DDBF62C (urbanisme_id), INDEX IDX_7E081C843D48E037 (dossier), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE conditions_generales (id INT AUTO_INCREMENT NOT NULL, type VARCHAR(255) NOT NULL, created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE conversation (id INT AUTO_INCREMENT NOT NULL, user_id INT NOT NULL, service_id INT NOT NULL, titre VARCHAR(255) NOT NULL, lu TINYINT(1) NOT NULL, created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', commercial INT NOT NULL, INDEX IDX_8A8E26E9A76ED395 (user_id), INDEX IDX_8A8E26E9ED5CA9E6 (service_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE credit (id INT AUTO_INCREMENT NOT NULL, facture_id INT DEFAULT NULL, recu INT NOT NULL, utilise INT NOT NULL, offert TINYINT(1) NOT NULL, created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', UNIQUE INDEX UNIQ_1CC16EFE7F2DEE08 (facture_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE docusign_envelopes (id INT AUTO_INCREMENT NOT NULL, abonnement_id INT NOT NULL, docusign_id VARCHAR(123) NOT NULL, type VARCHAR(123) NOT NULL, UNIQUE INDEX UNIQ_ACB6ED71F1D74413 (abonnement_id), INDEX IDX_ACB6ED71B1A88A55 (docusign_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE erp (id INT AUTO_INCREMENT NOT NULL, user_id INT NOT NULL, etude_id INT DEFAULT NULL, type INT NOT NULL, etat INT NOT NULL, cle VARCHAR(123) NOT NULL, reference_dossier VARCHAR(123) NOT NULL, nom VARCHAR(123) NOT NULL, beneficiaire VARCHAR(255) NOT NULL, adresse VARCHAR(255) NOT NULL, cp VARCHAR(123) NOT NULL, ville VARCHAR(123) NOT NULL, code_insee VARCHAR(123) NOT NULL, commentaire VARCHAR(512) NOT NULL, date_renouvellement DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', date_renouvellement_gratuit DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', date_maj_prefectorale DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', generated_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', INDEX IDX_FC51BA91A76ED395 (user_id), INDEX IDX_FC51BA9147ABD362 (etude_id), INDEX IDX_FC51BA9141401D17 (cle), INDEX IDX_FC51BA9155CAF762 (etat), INDEX IDX_FC51BA918634E307 (date_renouvellement), INDEX IDX_FC51BA91897DF3FE (date_renouvellement_gratuit), INDEX IDX_FC51BA9190EF3C12 (date_maj_prefectorale), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE etude (id INT AUTO_INCREMENT NOT NULL, societe VARCHAR(154) NOT NULL, forme_juridique VARCHAR(123) NOT NULL, siren VARCHAR(123) DEFAULT NULL, siret VARCHAR(123) DEFAULT NULL, telephone VARCHAR(123) DEFAULT NULL, adresse VARCHAR(123) NOT NULL, ville VARCHAR(123) NOT NULL, cp VARCHAR(123) NOT NULL, crpcen VARCHAR(123) NOT NULL, facturation_differente TINYINT(1) NOT NULL, adresse_facturation VARCHAR(123) DEFAULT NULL, ville_facturation VARCHAR(123) DEFAULT NULL, cp_facturation VARCHAR(123) DEFAULT NULL, horaires JSON DEFAULT NULL, tenant_id INT DEFAULT NULL, periode_gratuite DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', INDEX IDX_1DDEA9249033212A (tenant_id), INDEX IDX_1DDEA924E3A2885E (periode_gratuite), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE facture (id INT AUTO_INCREMENT NOT NULL, user_id INT NOT NULL, abonnement_id INT DEFAULT NULL, numero VARCHAR(123) NOT NULL, moyen_paiement VARCHAR(123) NOT NULL, paye TINYINT(1) NOT NULL, montant_ht DOUBLE PRECISION NOT NULL, montant_ttc DOUBLE PRECISION NOT NULL, export_sage TINYINT(1) NOT NULL, created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', type VARCHAR(123) NOT NULL, INDEX IDX_FE866410A76ED395 (user_id), INDEX IDX_FE866410F1D74413 (abonnement_id), INDEX IDX_FE866410F55AE19E (numero), INDEX IDX_FE866410ED4417D2 (moyen_paiement), INDEX IDX_FE866410C04B89FF (paye), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE forme_juridique (id INT AUTO_INCREMENT NOT NULL, libelle VARCHAR(255) NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE grand_compte (id INT AUTO_INCREMENT NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE groupe (id INT AUTO_INCREMENT NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE groupe_etude (id INT AUTO_INCREMENT NOT NULL, groupe_id INT NOT NULL, date_entree DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', date_sortie DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', INDEX IDX_487367747A45358C (groupe_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE horaire (id INT AUTO_INCREMENT NOT NULL, jour VARCHAR(255) NOT NULL, ouverture_matin VARCHAR(255) NOT NULL, fermeture_matin VARCHAR(255) NOT NULL, ouverture_aprem VARCHAR(255) NOT NULL, fermeture_aprem VARCHAR(255) NOT NULL, ouverture_journee TINYINT(1) NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE log (id INT AUTO_INCREMENT NOT NULL, type VARCHAR(255) NOT NULL, envoi VARCHAR(255) NOT NULL, reponse VARCHAR(255) NOT NULL, created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE logiciel (id INT AUTO_INCREMENT NOT NULL, nom VARCHAR(255) NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE mail (id INT AUTO_INCREMENT NOT NULL, objet VARCHAR(255) NOT NULL, contenu LONGTEXT NOT NULL, piece_jointe VARCHAR(255) NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE message (id INT AUTO_INCREMENT NOT NULL, conversation_id INT NOT NULL, contenu LONGTEXT NOT NULL, created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', INDEX IDX_B6BD307F9AC0396 (conversation_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE notification (id INT AUTO_INCREMENT NOT NULL, erp_id INT DEFAULT NULL, urbanisme_id INT DEFAULT NULL, type_notification_id INT NOT NULL, user_id INT DEFAULT NULL, etat INT NOT NULL, created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', expired_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', lu TINYINT(1) NOT NULL, contenu LONGTEXT DEFAULT NULL, sujet LONGTEXT DEFAULT NULL, channel VARCHAR(255) NOT NULL, target VARCHAR(255) DEFAULT NULL, INDEX IDX_BF5476CA98D6305B (erp_id), INDEX IDX_BF5476CA5DDBF62C (urbanisme_id), INDEX IDX_BF5476CA182E09F0 (type_notification_id), INDEX IDX_BF5476CAA76ED395 (user_id), INDEX IDX_BF5476CA55CAF762 (etat), INDEX IDX_BF5476CAA8FEB3E7 (lu), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE offre (id INT AUTO_INCREMENT NOT NULL, user_id INT NOT NULL, nb_credit INT NOT NULL, prix_ht DOUBLE PRECISION NOT NULL, duree_engagement INT NOT NULL, debut_abo DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', expired_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', INDEX IDX_AF86866FA76ED395 (user_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE pack_urba (id INT AUTO_INCREMENT NOT NULL, facture_id INT DEFAULT NULL, UNIQUE INDEX UNIQ_E2F32DE7F2DEE08 (facture_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE parametres_compte (id INT AUTO_INCREMENT NOT NULL, compte_valide TINYINT(1) DEFAULT NULL, compte_bloque TINYINT(1) DEFAULT NULL, accord_reception_mail TINYINT(1) DEFAULT NULL, accord_reception_news TINYINT(1) DEFAULT NULL, derniere_connexion DATETIME DEFAULT NULL, derniere_connexion_ip VARCHAR(255) DEFAULT NULL, ip_compte VARCHAR(255) DEFAULT NULL, logo_compte VARCHAR(255) DEFAULT NULL, affiche_logo TINYINT(1) DEFAULT NULL, slogan_compte VARCHAR(255) DEFAULT NULL, compte_parrain VARCHAR(255) DEFAULT NULL, code_parrainage VARCHAR(255) DEFAULT NULL, acceptation_cgv TINYINT(1) DEFAULT NULL, acceptation_cgu TINYINT(1) DEFAULT NULL, avertir_grand_compte TINYINT(1) DEFAULT NULL, comment_connaitre_nru VARCHAR(255) DEFAULT NULL, comment_connaitre_nru_precision_autre VARCHAR(255) DEFAULT NULL, doublon_crpcen TINYINT(1) DEFAULT NULL, moyen_paiement_urba VARCHAR(64) DEFAULT NULL, actif TINYINT(1) DEFAULT 1 NOT NULL, joindre_georisques TINYINT(1) DEFAULT 1 NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE piece_jointe (id INT AUTO_INCREMENT NOT NULL, conversation_id INT NOT NULL, nom VARCHAR(255) NOT NULL, fichier VARCHAR(255) NOT NULL, INDEX IDX_AB5111D49AC0396 (conversation_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE pieces_urbanisme (id INT AUTO_INCREMENT NOT NULL, libelle VARCHAR(255) NOT NULL, acronyme VARCHAR(255) NOT NULL, slug VARCHAR(255) NOT NULL, puht NUMERIC(10, 2) NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE popup (id INT AUTO_INCREMENT NOT NULL, titre VARCHAR(255) NOT NULL, description LONGTEXT NOT NULL, piece_jointe VARCHAR(255) DEFAULT NULL, afficher TINYINT(1) NOT NULL, created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', expired_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE preference_notification (id INT AUTO_INCREMENT NOT NULL, user_id INT NOT NULL, type_notification_id INT NOT NULL, INDEX IDX_42D2B37DA76ED395 (user_id), INDEX IDX_42D2B37D182E09F0 (type_notification_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE recapitulatif_impayes (id INT AUTO_INCREMENT NOT NULL, created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE recapitulatif_impayes_facture (recapitulatif_impayes_id INT NOT NULL, facture_id INT NOT NULL, INDEX IDX_58726F2D41060DE3 (recapitulatif_impayes_id), INDEX IDX_58726F2D7F2DEE08 (facture_id), PRIMARY KEY(recapitulatif_impayes_id, facture_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE service (id INT AUTO_INCREMENT NOT NULL, libelle VARCHAR(255) NOT NULL, slug VARCHAR(255) NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE statut_paiement (id INT AUTO_INCREMENT NOT NULL, erp_id INT DEFAULT NULL, urbanisme_id INT DEFAULT NULL, statut INT NOT NULL, created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', UNIQUE INDEX UNIQ_CEDAC6BF98D6305B (erp_id), UNIQUE INDEX UNIQ_CEDAC6BF5DDBF62C (urbanisme_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE tarif (id INT AUTO_INCREMENT NOT NULL, nb_credits INT NOT NULL, prix_ht DOUBLE PRECISION NOT NULL, type VARCHAR(10) NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE type_notification (id INT AUTO_INCREMENT NOT NULL, libelle VARCHAR(255) NOT NULL, slug VARCHAR(255) NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE urbanisme (id INT AUTO_INCREMENT NOT NULL, user_id INT NOT NULL, facture_id INT DEFAULT NULL, pack_urba_id INT DEFAULT NULL, etude_id INT DEFAULT NULL, type INT NOT NULL, etat INT NOT NULL, cle VARCHAR(123) NOT NULL, created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', generated_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', reference_dossier VARCHAR(123) DEFAULT NULL, vendeur VARCHAR(123) NOT NULL, acquereur VARCHAR(123) DEFAULT NULL, adresse VARCHAR(255) NOT NULL, cp VARCHAR(123) NOT NULL, ville VARCHAR(123) NOT NULL, commentaire VARCHAR(512) DEFAULT NULL, INDEX IDX_B6D9A27BA76ED395 (user_id), INDEX IDX_B6D9A27B7F2DEE08 (facture_id), INDEX IDX_B6D9A27BA7F7B42C (pack_urba_id), INDEX IDX_B6D9A27B47ABD362 (etude_id), INDEX IDX_B6D9A27B41401D17 (cle), INDEX IDX_B6D9A27B8CDE5729 (type), INDEX IDX_B6D9A27B55CAF762 (etat), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE `user` (id INT AUTO_INCREMENT NOT NULL, parametres_compte_id INT NOT NULL, etude_id INT NOT NULL, email VARCHAR(180) NOT NULL, roles JSON NOT NULL COMMENT \'(DC2Type:json)\', password VARCHAR(255) NOT NULL, nom VARCHAR(123) NOT NULL, prenom VARCHAR(123) NOT NULL, civilite INT NOT NULL, email_communication VARCHAR(123) DEFAULT NULL, password_passerelle VARCHAR(123) DEFAULT NULL, telephone_1 VARCHAR(123) DEFAULT NULL, telephone_2 VARCHAR(123) DEFAULT NULL, created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', token_active_account LONGTEXT DEFAULT NULL, token_reset_password LONGTEXT DEFAULT NULL, UNIQUE INDEX UNIQ_8D93D649A7BDF8D1 (parametres_compte_id), INDEX IDX_8D93D64947ABD362 (etude_id), INDEX IDX_8D93D6496C6E55B5 (nom), INDEX IDX_8D93D649A625945B (prenom), INDEX IDX_8D93D649DA5BF61C (telephone_1), UNIQUE INDEX UNIQ_IDENTIFIER_EMAIL (email), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE messenger_messages (id BIGINT AUTO_INCREMENT NOT NULL, body LONGTEXT NOT NULL, headers LONGTEXT NOT NULL, queue_name VARCHAR(190) NOT NULL, created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', available_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', delivered_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', INDEX IDX_75EA56E0FB7336F0 (queue_name), INDEX IDX_75EA56E0E3BD61CE (available_at), INDEX IDX_75EA56E016BA31DB (delivered_at), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE abonnement ADD CONSTRAINT FK_351268BBA76ED395 FOREIGN KEY (user_id) REFERENCES `user` (id)');
        $this->addSql('ALTER TABLE avenant ADD CONSTRAINT FK_2FE5CE5F1D74413 FOREIGN KEY (abonnement_id) REFERENCES abonnement (id)');
        $this->addSql('ALTER TABLE avoir ADD CONSTRAINT FK_659B1A437F2DEE08 FOREIGN KEY (facture_id) REFERENCES facture (id)');
        $this->addSql('ALTER TABLE commande_genapi ADD CONSTRAINT FK_7E081C8498D6305B FOREIGN KEY (erp_id) REFERENCES erp (id)');
        $this->addSql('ALTER TABLE commande_genapi ADD CONSTRAINT FK_7E081C845DDBF62C FOREIGN KEY (urbanisme_id) REFERENCES urbanisme (id)');
        $this->addSql('ALTER TABLE conversation ADD CONSTRAINT FK_8A8E26E9A76ED395 FOREIGN KEY (user_id) REFERENCES `user` (id)');
        $this->addSql('ALTER TABLE conversation ADD CONSTRAINT FK_8A8E26E9ED5CA9E6 FOREIGN KEY (service_id) REFERENCES service (id)');
        $this->addSql('ALTER TABLE credit ADD CONSTRAINT FK_1CC16EFE7F2DEE08 FOREIGN KEY (facture_id) REFERENCES facture (id)');
        $this->addSql('ALTER TABLE docusign_envelopes ADD CONSTRAINT FK_ACB6ED71F1D74413 FOREIGN KEY (abonnement_id) REFERENCES abonnement (id)');
        $this->addSql('ALTER TABLE erp ADD CONSTRAINT FK_FC51BA91A76ED395 FOREIGN KEY (user_id) REFERENCES `user` (id)');
        $this->addSql('ALTER TABLE erp ADD CONSTRAINT FK_FC51BA9147ABD362 FOREIGN KEY (etude_id) REFERENCES etude (id)');
        $this->addSql('ALTER TABLE facture ADD CONSTRAINT FK_FE866410A76ED395 FOREIGN KEY (user_id) REFERENCES `user` (id)');
        $this->addSql('ALTER TABLE facture ADD CONSTRAINT FK_FE866410F1D74413 FOREIGN KEY (abonnement_id) REFERENCES abonnement (id)');
        $this->addSql('ALTER TABLE groupe_etude ADD CONSTRAINT FK_487367747A45358C FOREIGN KEY (groupe_id) REFERENCES groupe (id)');
        $this->addSql('ALTER TABLE message ADD CONSTRAINT FK_B6BD307F9AC0396 FOREIGN KEY (conversation_id) REFERENCES conversation (id)');
        $this->addSql('ALTER TABLE notification ADD CONSTRAINT FK_BF5476CA98D6305B FOREIGN KEY (erp_id) REFERENCES erp (id)');
        $this->addSql('ALTER TABLE notification ADD CONSTRAINT FK_BF5476CA5DDBF62C FOREIGN KEY (urbanisme_id) REFERENCES urbanisme (id)');
        $this->addSql('ALTER TABLE notification ADD CONSTRAINT FK_BF5476CA182E09F0 FOREIGN KEY (type_notification_id) REFERENCES type_notification (id)');
        $this->addSql('ALTER TABLE notification ADD CONSTRAINT FK_BF5476CAA76ED395 FOREIGN KEY (user_id) REFERENCES `user` (id)');
        $this->addSql('ALTER TABLE offre ADD CONSTRAINT FK_AF86866FA76ED395 FOREIGN KEY (user_id) REFERENCES `user` (id)');
        $this->addSql('ALTER TABLE pack_urba ADD CONSTRAINT FK_E2F32DE7F2DEE08 FOREIGN KEY (facture_id) REFERENCES facture (id)');
        $this->addSql('ALTER TABLE piece_jointe ADD CONSTRAINT FK_AB5111D49AC0396 FOREIGN KEY (conversation_id) REFERENCES conversation (id)');
        $this->addSql('ALTER TABLE preference_notification ADD CONSTRAINT FK_42D2B37DA76ED395 FOREIGN KEY (user_id) REFERENCES `user` (id)');
        $this->addSql('ALTER TABLE preference_notification ADD CONSTRAINT FK_42D2B37D182E09F0 FOREIGN KEY (type_notification_id) REFERENCES type_notification (id)');
        $this->addSql('ALTER TABLE recapitulatif_impayes_facture ADD CONSTRAINT FK_58726F2D41060DE3 FOREIGN KEY (recapitulatif_impayes_id) REFERENCES recapitulatif_impayes (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE recapitulatif_impayes_facture ADD CONSTRAINT FK_58726F2D7F2DEE08 FOREIGN KEY (facture_id) REFERENCES facture (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE statut_paiement ADD CONSTRAINT FK_CEDAC6BF98D6305B FOREIGN KEY (erp_id) REFERENCES erp (id)');
        $this->addSql('ALTER TABLE statut_paiement ADD CONSTRAINT FK_CEDAC6BF5DDBF62C FOREIGN KEY (urbanisme_id) REFERENCES urbanisme (id)');
        $this->addSql('ALTER TABLE urbanisme ADD CONSTRAINT FK_B6D9A27BA76ED395 FOREIGN KEY (user_id) REFERENCES `user` (id)');
        $this->addSql('ALTER TABLE urbanisme ADD CONSTRAINT FK_B6D9A27B7F2DEE08 FOREIGN KEY (facture_id) REFERENCES facture (id)');
        $this->addSql('ALTER TABLE urbanisme ADD CONSTRAINT FK_B6D9A27BA7F7B42C FOREIGN KEY (pack_urba_id) REFERENCES pack_urba (id)');
        $this->addSql('ALTER TABLE urbanisme ADD CONSTRAINT FK_B6D9A27B47ABD362 FOREIGN KEY (etude_id) REFERENCES etude (id)');
        $this->addSql('ALTER TABLE `user` ADD CONSTRAINT FK_8D93D649A7BDF8D1 FOREIGN KEY (parametres_compte_id) REFERENCES parametres_compte (id)');
        $this->addSql('ALTER TABLE `user` ADD CONSTRAINT FK_8D93D64947ABD362 FOREIGN KEY (etude_id) REFERENCES etude (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE abonnement DROP FOREIGN KEY FK_351268BBA76ED395');
        $this->addSql('ALTER TABLE avenant DROP FOREIGN KEY FK_2FE5CE5F1D74413');
        $this->addSql('ALTER TABLE avoir DROP FOREIGN KEY FK_659B1A437F2DEE08');
        $this->addSql('ALTER TABLE commande_genapi DROP FOREIGN KEY FK_7E081C8498D6305B');
        $this->addSql('ALTER TABLE commande_genapi DROP FOREIGN KEY FK_7E081C845DDBF62C');
        $this->addSql('ALTER TABLE conversation DROP FOREIGN KEY FK_8A8E26E9A76ED395');
        $this->addSql('ALTER TABLE conversation DROP FOREIGN KEY FK_8A8E26E9ED5CA9E6');
        $this->addSql('ALTER TABLE credit DROP FOREIGN KEY FK_1CC16EFE7F2DEE08');
        $this->addSql('ALTER TABLE docusign_envelopes DROP FOREIGN KEY FK_ACB6ED71F1D74413');
        $this->addSql('ALTER TABLE erp DROP FOREIGN KEY FK_FC51BA91A76ED395');
        $this->addSql('ALTER TABLE erp DROP FOREIGN KEY FK_FC51BA9147ABD362');
        $this->addSql('ALTER TABLE facture DROP FOREIGN KEY FK_FE866410A76ED395');
        $this->addSql('ALTER TABLE facture DROP FOREIGN KEY FK_FE866410F1D74413');
        $this->addSql('ALTER TABLE groupe_etude DROP FOREIGN KEY FK_487367747A45358C');
        $this->addSql('ALTER TABLE message DROP FOREIGN KEY FK_B6BD307F9AC0396');
        $this->addSql('ALTER TABLE notification DROP FOREIGN KEY FK_BF5476CA98D6305B');
        $this->addSql('ALTER TABLE notification DROP FOREIGN KEY FK_BF5476CA5DDBF62C');
        $this->addSql('ALTER TABLE notification DROP FOREIGN KEY FK_BF5476CA182E09F0');
        $this->addSql('ALTER TABLE notification DROP FOREIGN KEY FK_BF5476CAA76ED395');
        $this->addSql('ALTER TABLE offre DROP FOREIGN KEY FK_AF86866FA76ED395');
        $this->addSql('ALTER TABLE pack_urba DROP FOREIGN KEY FK_E2F32DE7F2DEE08');
        $this->addSql('ALTER TABLE piece_jointe DROP FOREIGN KEY FK_AB5111D49AC0396');
        $this->addSql('ALTER TABLE preference_notification DROP FOREIGN KEY FK_42D2B37DA76ED395');
        $this->addSql('ALTER TABLE preference_notification DROP FOREIGN KEY FK_42D2B37D182E09F0');
        $this->addSql('ALTER TABLE recapitulatif_impayes_facture DROP FOREIGN KEY FK_58726F2D41060DE3');
        $this->addSql('ALTER TABLE recapitulatif_impayes_facture DROP FOREIGN KEY FK_58726F2D7F2DEE08');
        $this->addSql('ALTER TABLE statut_paiement DROP FOREIGN KEY FK_CEDAC6BF98D6305B');
        $this->addSql('ALTER TABLE statut_paiement DROP FOREIGN KEY FK_CEDAC6BF5DDBF62C');
        $this->addSql('ALTER TABLE urbanisme DROP FOREIGN KEY FK_B6D9A27BA76ED395');
        $this->addSql('ALTER TABLE urbanisme DROP FOREIGN KEY FK_B6D9A27B7F2DEE08');
        $this->addSql('ALTER TABLE urbanisme DROP FOREIGN KEY FK_B6D9A27BA7F7B42C');
        $this->addSql('ALTER TABLE urbanisme DROP FOREIGN KEY FK_B6D9A27B47ABD362');
        $this->addSql('ALTER TABLE `user` DROP FOREIGN KEY FK_8D93D649A7BDF8D1');
        $this->addSql('ALTER TABLE `user` DROP FOREIGN KEY FK_8D93D64947ABD362');
        $this->addSql('DROP TABLE abonnement');
        $this->addSql('DROP TABLE avenant');
        $this->addSql('DROP TABLE avoir');
        $this->addSql('DROP TABLE commande_genapi');
        $this->addSql('DROP TABLE conditions_generales');
        $this->addSql('DROP TABLE conversation');
        $this->addSql('DROP TABLE credit');
        $this->addSql('DROP TABLE docusign_envelopes');
        $this->addSql('DROP TABLE erp');
        $this->addSql('DROP TABLE etude');
        $this->addSql('DROP TABLE facture');
        $this->addSql('DROP TABLE forme_juridique');
        $this->addSql('DROP TABLE grand_compte');
        $this->addSql('DROP TABLE groupe');
        $this->addSql('DROP TABLE groupe_etude');
        $this->addSql('DROP TABLE horaire');
        $this->addSql('DROP TABLE log');
        $this->addSql('DROP TABLE logiciel');
        $this->addSql('DROP TABLE mail');
        $this->addSql('DROP TABLE message');
        $this->addSql('DROP TABLE notification');
        $this->addSql('DROP TABLE offre');
        $this->addSql('DROP TABLE pack_urba');
        $this->addSql('DROP TABLE parametres_compte');
        $this->addSql('DROP TABLE piece_jointe');
        $this->addSql('DROP TABLE pieces_urbanisme');
        $this->addSql('DROP TABLE popup');
        $this->addSql('DROP TABLE preference_notification');
        $this->addSql('DROP TABLE recapitulatif_impayes');
        $this->addSql('DROP TABLE recapitulatif_impayes_facture');
        $this->addSql('DROP TABLE service');
        $this->addSql('DROP TABLE statut_paiement');
        $this->addSql('DROP TABLE tarif');
        $this->addSql('DROP TABLE type_notification');
        $this->addSql('DROP TABLE urbanisme');
        $this->addSql('DROP TABLE `user`');
        $this->addSql('DROP TABLE messenger_messages');
    }
}
