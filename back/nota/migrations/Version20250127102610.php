<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250127102610 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE recapitulatif_facure_impayee_facture DROP FOREIGN KEY FK_23A2089C7F2DEE08');
        $this->addSql('ALTER TABLE recapitulatif_facure_impayee_facture DROP FOREIGN KEY FK_23A2089C9A8ADAE9');
        $this->addSql('DROP TABLE recapitulatif_facure_impayee');
        $this->addSql('DROP TABLE recapitulatif_facure_impayee_facture');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE recapitulatif_facure_impayee (id INT AUTO_INCREMENT NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB COMMENT = \'\' ');
        $this->addSql('CREATE TABLE recapitulatif_facure_impayee_facture (recapitulatif_facure_impayee_id INT NOT NULL, facture_id INT NOT NULL, INDEX IDX_23A2089C9A8ADAE9 (recapitulatif_facure_impayee_id), INDEX IDX_23A2089C7F2DEE08 (facture_id), PRIMARY KEY(recapitulatif_facure_impayee_id, facture_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB COMMENT = \'\' ');
        $this->addSql('ALTER TABLE recapitulatif_facure_impayee_facture ADD CONSTRAINT FK_23A2089C7F2DEE08 FOREIGN KEY (facture_id) REFERENCES facture (id) ON UPDATE NO ACTION ON DELETE CASCADE');
        $this->addSql('ALTER TABLE recapitulatif_facure_impayee_facture ADD CONSTRAINT FK_23A2089C9A8ADAE9 FOREIGN KEY (recapitulatif_facure_impayee_id) REFERENCES recapitulatif_facure_impayee (id) ON UPDATE NO ACTION ON DELETE CASCADE');
    }
}
