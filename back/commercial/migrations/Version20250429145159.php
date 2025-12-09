<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250429145159 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE departement DROP FOREIGN KEY FK_C1765B634322D17E');
        $this->addSql('DROP INDEX IDX_C1765B634322D17E ON departement');
        $this->addSql('ALTER TABLE departement CHANGE secteur_id_id secteur_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE departement ADD CONSTRAINT FK_C1765B639F7E4405 FOREIGN KEY (secteur_id) REFERENCES secteur (id)');
        $this->addSql('CREATE INDEX IDX_C1765B639F7E4405 ON departement (secteur_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE departement DROP FOREIGN KEY FK_C1765B639F7E4405');
        $this->addSql('DROP INDEX IDX_C1765B639F7E4405 ON departement');
        $this->addSql('ALTER TABLE departement CHANGE secteur_id secteur_id_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE departement ADD CONSTRAINT FK_C1765B634322D17E FOREIGN KEY (secteur_id_id) REFERENCES secteur (id) ON UPDATE NO ACTION ON DELETE NO ACTION');
        $this->addSql('CREATE INDEX IDX_C1765B634322D17E ON departement (secteur_id_id)');
    }
}
