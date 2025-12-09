<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20240919062121 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE statut_paiement ADD etude_id INT NOT NULL, ADD order_id VARCHAR(255) NOT NULL, ADD prix_ht DOUBLE PRECISION NOT NULL');
        $this->addSql('ALTER TABLE statut_paiement ADD CONSTRAINT FK_CEDAC6BF47ABD362 FOREIGN KEY (etude_id) REFERENCES etude (id)');
        $this->addSql('CREATE INDEX IDX_CEDAC6BF47ABD362 ON statut_paiement (etude_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE statut_paiement DROP FOREIGN KEY FK_CEDAC6BF47ABD362');
        $this->addSql('DROP INDEX IDX_CEDAC6BF47ABD362 ON statut_paiement');
        $this->addSql('ALTER TABLE statut_paiement DROP etude_id, DROP order_id, DROP prix_ht');
    }
}
