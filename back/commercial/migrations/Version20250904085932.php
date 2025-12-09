<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250904085932 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE prospect ADD activite_id INT DEFAULT NULL, ADD plateforme_id INT DEFAULT NULL, ADD statut_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE prospect ADD CONSTRAINT FK_C9CE8C7D9B0F88B1 FOREIGN KEY (activite_id) REFERENCES activite (id)');
        $this->addSql('ALTER TABLE prospect ADD CONSTRAINT FK_C9CE8C7D391E226B FOREIGN KEY (plateforme_id) REFERENCES plateforme (id)');
        $this->addSql('ALTER TABLE prospect ADD CONSTRAINT FK_C9CE8C7DF6203804 FOREIGN KEY (statut_id) REFERENCES statut_prospect (id)');
        $this->addSql('CREATE INDEX IDX_C9CE8C7D9B0F88B1 ON prospect (activite_id)');
        $this->addSql('CREATE INDEX IDX_C9CE8C7D391E226B ON prospect (plateforme_id)');
        $this->addSql('CREATE INDEX IDX_C9CE8C7DF6203804 ON prospect (statut_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE prospect DROP FOREIGN KEY FK_C9CE8C7D9B0F88B1');
        $this->addSql('ALTER TABLE prospect DROP FOREIGN KEY FK_C9CE8C7D391E226B');
        $this->addSql('ALTER TABLE prospect DROP FOREIGN KEY FK_C9CE8C7DF6203804');
        $this->addSql('DROP INDEX IDX_C9CE8C7D9B0F88B1 ON prospect');
        $this->addSql('DROP INDEX IDX_C9CE8C7D391E226B ON prospect');
        $this->addSql('DROP INDEX IDX_C9CE8C7DF6203804 ON prospect');
        $this->addSql('ALTER TABLE prospect DROP activite_id, DROP plateforme_id, DROP statut_id');
    }
}
