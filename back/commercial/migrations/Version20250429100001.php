<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250429100001 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE departement (id INT AUTO_INCREMENT NOT NULL, secteur_id_id INT DEFAULT NULL, numero VARCHAR(255) NOT NULL, INDEX IDX_C1765B634322D17E (secteur_id_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE secteur (id INT AUTO_INCREMENT NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE departement ADD CONSTRAINT FK_C1765B634322D17E FOREIGN KEY (secteur_id_id) REFERENCES secteur (id)');
        $this->addSql('ALTER TABLE alerte ADD attribue_a_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE alerte ADD CONSTRAINT FK_3AE753A63A4AE04 FOREIGN KEY (attribue_a_id) REFERENCES `user` (id)');
        $this->addSql('CREATE INDEX IDX_3AE753A63A4AE04 ON alerte (attribue_a_id)');
        $this->addSql('ALTER TABLE commentaire DROP FOREIGN KEY FK_67F068BC79F37AE5');
        $this->addSql('DROP INDEX IDX_67F068BC79F37AE5 ON commentaire');
        $this->addSql('ALTER TABLE commentaire CHANGE id_user_id cree_par_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE commentaire ADD CONSTRAINT FK_67F068BCFC29C013 FOREIGN KEY (cree_par_id) REFERENCES `user` (id)');
        $this->addSql('CREATE INDEX IDX_67F068BCFC29C013 ON commentaire (cree_par_id)');
        $this->addSql('ALTER TABLE rendez_vous DROP FOREIGN KEY FK_65E8AA0A79F37AE5');
        $this->addSql('DROP INDEX IDX_65E8AA0A79F37AE5 ON rendez_vous');
        $this->addSql('ALTER TABLE rendez_vous CHANGE id_user_id cree_par_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE rendez_vous ADD CONSTRAINT FK_65E8AA0AFC29C013 FOREIGN KEY (cree_par_id) REFERENCES `user` (id)');
        $this->addSql('CREATE INDEX IDX_65E8AA0AFC29C013 ON rendez_vous (cree_par_id)');
        $this->addSql('ALTER TABLE user ADD secteur_id_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE user ADD CONSTRAINT FK_8D93D6494322D17E FOREIGN KEY (secteur_id_id) REFERENCES secteur (id)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_8D93D6494322D17E ON user (secteur_id_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE `user` DROP FOREIGN KEY FK_8D93D6494322D17E');
        $this->addSql('ALTER TABLE departement DROP FOREIGN KEY FK_C1765B634322D17E');
        $this->addSql('DROP TABLE departement');
        $this->addSql('DROP TABLE secteur');
        $this->addSql('ALTER TABLE rendez_vous DROP FOREIGN KEY FK_65E8AA0AFC29C013');
        $this->addSql('DROP INDEX IDX_65E8AA0AFC29C013 ON rendez_vous');
        $this->addSql('ALTER TABLE rendez_vous CHANGE cree_par_id id_user_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE rendez_vous ADD CONSTRAINT FK_65E8AA0A79F37AE5 FOREIGN KEY (id_user_id) REFERENCES user (id) ON UPDATE NO ACTION ON DELETE NO ACTION');
        $this->addSql('CREATE INDEX IDX_65E8AA0A79F37AE5 ON rendez_vous (id_user_id)');
        $this->addSql('ALTER TABLE alerte DROP FOREIGN KEY FK_3AE753A63A4AE04');
        $this->addSql('DROP INDEX IDX_3AE753A63A4AE04 ON alerte');
        $this->addSql('ALTER TABLE alerte DROP attribue_a_id');
        $this->addSql('ALTER TABLE commentaire DROP FOREIGN KEY FK_67F068BCFC29C013');
        $this->addSql('DROP INDEX IDX_67F068BCFC29C013 ON commentaire');
        $this->addSql('ALTER TABLE commentaire CHANGE cree_par_id id_user_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE commentaire ADD CONSTRAINT FK_67F068BC79F37AE5 FOREIGN KEY (id_user_id) REFERENCES user (id) ON UPDATE NO ACTION ON DELETE NO ACTION');
        $this->addSql('CREATE INDEX IDX_67F068BC79F37AE5 ON commentaire (id_user_id)');
        $this->addSql('DROP INDEX UNIQ_8D93D6494322D17E ON `user`');
        $this->addSql('ALTER TABLE `user` DROP secteur_id_id');
    }
}
