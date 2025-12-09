<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250429101543 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE alerte DROP FOREIGN KEY FK_3AE753A63A4AE04');
        $this->addSql('ALTER TABLE alerte DROP FOREIGN KEY FK_3AE753A6B3CA4B');
        $this->addSql('DROP INDEX IDX_3AE753A6B3CA4B ON alerte');
        $this->addSql('DROP INDEX IDX_3AE753A63A4AE04 ON alerte');
        $this->addSql('ALTER TABLE alerte ADD cree_par INT DEFAULT NULL, ADD attribue_a INT DEFAULT NULL, DROP id_user, DROP attribue_a_id');
        $this->addSql('ALTER TABLE alerte ADD CONSTRAINT FK_3AE753A4C28E2B5 FOREIGN KEY (cree_par) REFERENCES `user` (id)');
        $this->addSql('ALTER TABLE alerte ADD CONSTRAINT FK_3AE753AFA6FF806 FOREIGN KEY (attribue_a) REFERENCES `user` (id)');
        $this->addSql('CREATE INDEX IDX_3AE753A4C28E2B5 ON alerte (cree_par)');
        $this->addSql('CREATE INDEX IDX_3AE753AFA6FF806 ON alerte (attribue_a)');
        $this->addSql('ALTER TABLE commentaire DROP FOREIGN KEY FK_67F068BC99DED506');
        $this->addSql('ALTER TABLE commentaire DROP FOREIGN KEY FK_67F068BCFC29C013');
        $this->addSql('DROP INDEX IDX_67F068BC99DED506 ON commentaire');
        $this->addSql('DROP INDEX IDX_67F068BCFC29C013 ON commentaire');
        $this->addSql('ALTER TABLE commentaire ADD id_client INT DEFAULT NULL, ADD cree_par INT DEFAULT NULL, DROP id_client_id, DROP cree_par_id');
        $this->addSql('ALTER TABLE commentaire ADD CONSTRAINT FK_67F068BCE173B1B8 FOREIGN KEY (id_client) REFERENCES client (id)');
        $this->addSql('ALTER TABLE commentaire ADD CONSTRAINT FK_67F068BC4C28E2B5 FOREIGN KEY (cree_par) REFERENCES `user` (id)');
        $this->addSql('CREATE INDEX IDX_67F068BCE173B1B8 ON commentaire (id_client)');
        $this->addSql('CREATE INDEX IDX_67F068BC4C28E2B5 ON commentaire (cree_par)');
        $this->addSql('ALTER TABLE rendez_vous DROP FOREIGN KEY FK_65E8AA0A99DED506');
        $this->addSql('ALTER TABLE rendez_vous DROP FOREIGN KEY FK_65E8AA0AFC29C013');
        $this->addSql('DROP INDEX IDX_65E8AA0A99DED506 ON rendez_vous');
        $this->addSql('DROP INDEX IDX_65E8AA0AFC29C013 ON rendez_vous');
        $this->addSql('ALTER TABLE rendez_vous ADD id_client INT DEFAULT NULL, ADD cree_par INT DEFAULT NULL, ADD attribue_a INT DEFAULT NULL, DROP id_client_id, DROP cree_par_id');
        $this->addSql('ALTER TABLE rendez_vous ADD CONSTRAINT FK_65E8AA0AE173B1B8 FOREIGN KEY (id_client) REFERENCES client (id)');
        $this->addSql('ALTER TABLE rendez_vous ADD CONSTRAINT FK_65E8AA0A4C28E2B5 FOREIGN KEY (cree_par) REFERENCES `user` (id)');
        $this->addSql('ALTER TABLE rendez_vous ADD CONSTRAINT FK_65E8AA0AFA6FF806 FOREIGN KEY (attribue_a) REFERENCES `user` (id)');
        $this->addSql('CREATE INDEX IDX_65E8AA0AE173B1B8 ON rendez_vous (id_client)');
        $this->addSql('CREATE INDEX IDX_65E8AA0A4C28E2B5 ON rendez_vous (cree_par)');
        $this->addSql('CREATE INDEX IDX_65E8AA0AFA6FF806 ON rendez_vous (attribue_a)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE commentaire DROP FOREIGN KEY FK_67F068BCE173B1B8');
        $this->addSql('ALTER TABLE commentaire DROP FOREIGN KEY FK_67F068BC4C28E2B5');
        $this->addSql('DROP INDEX IDX_67F068BCE173B1B8 ON commentaire');
        $this->addSql('DROP INDEX IDX_67F068BC4C28E2B5 ON commentaire');
        $this->addSql('ALTER TABLE commentaire ADD id_client_id INT DEFAULT NULL, ADD cree_par_id INT DEFAULT NULL, DROP id_client, DROP cree_par');
        $this->addSql('ALTER TABLE commentaire ADD CONSTRAINT FK_67F068BC99DED506 FOREIGN KEY (id_client_id) REFERENCES client (id) ON UPDATE NO ACTION ON DELETE NO ACTION');
        $this->addSql('ALTER TABLE commentaire ADD CONSTRAINT FK_67F068BCFC29C013 FOREIGN KEY (cree_par_id) REFERENCES user (id) ON UPDATE NO ACTION ON DELETE NO ACTION');
        $this->addSql('CREATE INDEX IDX_67F068BC99DED506 ON commentaire (id_client_id)');
        $this->addSql('CREATE INDEX IDX_67F068BCFC29C013 ON commentaire (cree_par_id)');
        $this->addSql('ALTER TABLE alerte DROP FOREIGN KEY FK_3AE753A4C28E2B5');
        $this->addSql('ALTER TABLE alerte DROP FOREIGN KEY FK_3AE753AFA6FF806');
        $this->addSql('DROP INDEX IDX_3AE753A4C28E2B5 ON alerte');
        $this->addSql('DROP INDEX IDX_3AE753AFA6FF806 ON alerte');
        $this->addSql('ALTER TABLE alerte ADD id_user INT DEFAULT NULL, ADD attribue_a_id INT DEFAULT NULL, DROP cree_par, DROP attribue_a');
        $this->addSql('ALTER TABLE alerte ADD CONSTRAINT FK_3AE753A63A4AE04 FOREIGN KEY (attribue_a_id) REFERENCES user (id) ON UPDATE NO ACTION ON DELETE NO ACTION');
        $this->addSql('ALTER TABLE alerte ADD CONSTRAINT FK_3AE753A6B3CA4B FOREIGN KEY (id_user) REFERENCES user (id) ON UPDATE NO ACTION ON DELETE NO ACTION');
        $this->addSql('CREATE INDEX IDX_3AE753A6B3CA4B ON alerte (id_user)');
        $this->addSql('CREATE INDEX IDX_3AE753A63A4AE04 ON alerte (attribue_a_id)');
        $this->addSql('ALTER TABLE rendez_vous DROP FOREIGN KEY FK_65E8AA0AE173B1B8');
        $this->addSql('ALTER TABLE rendez_vous DROP FOREIGN KEY FK_65E8AA0A4C28E2B5');
        $this->addSql('ALTER TABLE rendez_vous DROP FOREIGN KEY FK_65E8AA0AFA6FF806');
        $this->addSql('DROP INDEX IDX_65E8AA0AE173B1B8 ON rendez_vous');
        $this->addSql('DROP INDEX IDX_65E8AA0A4C28E2B5 ON rendez_vous');
        $this->addSql('DROP INDEX IDX_65E8AA0AFA6FF806 ON rendez_vous');
        $this->addSql('ALTER TABLE rendez_vous ADD id_client_id INT DEFAULT NULL, ADD cree_par_id INT DEFAULT NULL, DROP id_client, DROP cree_par, DROP attribue_a');
        $this->addSql('ALTER TABLE rendez_vous ADD CONSTRAINT FK_65E8AA0A99DED506 FOREIGN KEY (id_client_id) REFERENCES client (id) ON UPDATE NO ACTION ON DELETE NO ACTION');
        $this->addSql('ALTER TABLE rendez_vous ADD CONSTRAINT FK_65E8AA0AFC29C013 FOREIGN KEY (cree_par_id) REFERENCES user (id) ON UPDATE NO ACTION ON DELETE NO ACTION');
        $this->addSql('CREATE INDEX IDX_65E8AA0A99DED506 ON rendez_vous (id_client_id)');
        $this->addSql('CREATE INDEX IDX_65E8AA0AFC29C013 ON rendez_vous (cree_par_id)');
    }
}
