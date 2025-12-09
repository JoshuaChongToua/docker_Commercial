<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250919130802 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE yousign ADD abonnement_id INT DEFAULT NULL, ADD contrat_urbanisme_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE yousign ADD CONSTRAINT FK_9236D654F1D74413 FOREIGN KEY (abonnement_id) REFERENCES abonnement (id)');
        $this->addSql('ALTER TABLE yousign ADD CONSTRAINT FK_9236D6541605FFE5 FOREIGN KEY (contrat_urbanisme_id) REFERENCES contrat_urbanisme (id)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_9236D654F1D74413 ON yousign (abonnement_id)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_9236D6541605FFE5 ON yousign (contrat_urbanisme_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE yousign DROP FOREIGN KEY FK_9236D654F1D74413');
        $this->addSql('ALTER TABLE yousign DROP FOREIGN KEY FK_9236D6541605FFE5');
        $this->addSql('DROP INDEX UNIQ_9236D654F1D74413 ON yousign');
        $this->addSql('DROP INDEX UNIQ_9236D6541605FFE5 ON yousign');
        $this->addSql('ALTER TABLE yousign DROP abonnement_id, DROP contrat_urbanisme_id');
    }
}
