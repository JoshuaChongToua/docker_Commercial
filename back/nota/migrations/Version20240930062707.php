<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20240930062707 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE statut_paiement DROP FOREIGN KEY FK_CEDAC6BF5DDBF62C');
        $this->addSql('ALTER TABLE statut_paiement DROP FOREIGN KEY FK_CEDAC6BF98D6305B');
        $this->addSql('DROP INDEX UNIQ_CEDAC6BF98D6305B ON statut_paiement');
        $this->addSql('DROP INDEX UNIQ_CEDAC6BF5DDBF62C ON statut_paiement');
        $this->addSql('ALTER TABLE statut_paiement ADD type VARCHAR(10) NOT NULL, DROP erp_id, DROP urbanisme_id');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE statut_paiement ADD erp_id INT DEFAULT NULL, ADD urbanisme_id INT DEFAULT NULL, DROP type');
        $this->addSql('ALTER TABLE statut_paiement ADD CONSTRAINT FK_CEDAC6BF5DDBF62C FOREIGN KEY (urbanisme_id) REFERENCES urbanisme (id) ON UPDATE NO ACTION ON DELETE NO ACTION');
        $this->addSql('ALTER TABLE statut_paiement ADD CONSTRAINT FK_CEDAC6BF98D6305B FOREIGN KEY (erp_id) REFERENCES erp (id) ON UPDATE NO ACTION ON DELETE NO ACTION');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_CEDAC6BF98D6305B ON statut_paiement (erp_id)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_CEDAC6BF5DDBF62C ON statut_paiement (urbanisme_id)');
    }
}
