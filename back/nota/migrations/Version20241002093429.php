<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20241002093429 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE facture ADD statut_paiement_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE facture ADD CONSTRAINT FK_FE86641053E537D1 FOREIGN KEY (statut_paiement_id) REFERENCES statut_paiement (id)');
        $this->addSql('CREATE INDEX IDX_FE86641053E537D1 ON facture (statut_paiement_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE facture DROP FOREIGN KEY FK_FE86641053E537D1');
        $this->addSql('DROP INDEX IDX_FE86641053E537D1 ON facture');
        $this->addSql('ALTER TABLE facture DROP statut_paiement_id');
    }
}
