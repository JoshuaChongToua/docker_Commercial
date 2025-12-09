<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250912074532 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE alerte ADD prospect_id INT DEFAULT NULL, CHANGE plateforme_client_id plateforme_client_id INT DEFAULT NULL, CHANGE id_client id_client INT DEFAULT NULL');
        $this->addSql('ALTER TABLE alerte ADD CONSTRAINT FK_3AE753AD182060A FOREIGN KEY (prospect_id) REFERENCES prospect (id)');
        $this->addSql('CREATE INDEX IDX_3AE753AD182060A ON alerte (prospect_id)');
        $this->addSql('ALTER TABLE commentaire ADD prospect_id INT DEFAULT NULL, CHANGE plateforme_client_id plateforme_client_id INT DEFAULT NULL, CHANGE id_client id_client INT DEFAULT NULL');
        $this->addSql('ALTER TABLE commentaire ADD CONSTRAINT FK_67F068BCD182060A FOREIGN KEY (prospect_id) REFERENCES prospect (id)');
        $this->addSql('CREATE INDEX IDX_67F068BCD182060A ON commentaire (prospect_id)');
        $this->addSql('ALTER TABLE rendez_vous ADD prospect_id INT DEFAULT NULL, CHANGE plateforme_client_id plateforme_client_id INT DEFAULT NULL, CHANGE id_client id_client INT DEFAULT NULL');
        $this->addSql('ALTER TABLE rendez_vous ADD CONSTRAINT FK_65E8AA0AD182060A FOREIGN KEY (prospect_id) REFERENCES prospect (id)');
        $this->addSql('CREATE INDEX IDX_65E8AA0AD182060A ON rendez_vous (prospect_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE alerte DROP FOREIGN KEY FK_3AE753AD182060A');
        $this->addSql('DROP INDEX IDX_3AE753AD182060A ON alerte');
        $this->addSql('ALTER TABLE alerte DROP prospect_id, CHANGE plateforme_client_id plateforme_client_id INT NOT NULL, CHANGE id_client id_client INT NOT NULL');
        $this->addSql('ALTER TABLE commentaire DROP FOREIGN KEY FK_67F068BCD182060A');
        $this->addSql('DROP INDEX IDX_67F068BCD182060A ON commentaire');
        $this->addSql('ALTER TABLE commentaire DROP prospect_id, CHANGE plateforme_client_id plateforme_client_id INT NOT NULL, CHANGE id_client id_client INT NOT NULL');
        $this->addSql('ALTER TABLE rendez_vous DROP FOREIGN KEY FK_65E8AA0AD182060A');
        $this->addSql('DROP INDEX IDX_65E8AA0AD182060A ON rendez_vous');
        $this->addSql('ALTER TABLE rendez_vous DROP prospect_id, CHANGE plateforme_client_id plateforme_client_id INT NOT NULL, CHANGE id_client id_client INT NOT NULL');
    }
}
