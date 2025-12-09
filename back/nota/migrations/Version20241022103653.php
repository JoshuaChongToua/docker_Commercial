<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20241022103653 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE statut_paiement ADD user_id INT NOT NULL');
        $this->addSql('ALTER TABLE statut_paiement ADD CONSTRAINT FK_CEDAC6BFA76ED395 FOREIGN KEY (user_id) REFERENCES `user` (id)');
        $this->addSql('CREATE INDEX IDX_CEDAC6BFA76ED395 ON statut_paiement (user_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE statut_paiement DROP FOREIGN KEY FK_CEDAC6BFA76ED395');
        $this->addSql('DROP INDEX IDX_CEDAC6BFA76ED395 ON statut_paiement');
        $this->addSql('ALTER TABLE statut_paiement DROP user_id');
    }
}
