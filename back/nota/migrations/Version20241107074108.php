<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20241107074108 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE contrat_urbanisme (id INT AUTO_INCREMENT NOT NULL, etude_id INT NOT NULL, user_id INT NOT NULL, etat INT NOT NULL, iban VARCHAR(20) DEFAULT NULL, bic VARCHAR(10) DEFAULT NULL, titulaire_compte VARCHAR(123) NOT NULL, created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', UNIQUE INDEX UNIQ_3DDED58B47ABD362 (etude_id), INDEX IDX_3DDED58BA76ED395 (user_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE contrat_urbanisme ADD CONSTRAINT FK_3DDED58B47ABD362 FOREIGN KEY (etude_id) REFERENCES etude (id)');
        $this->addSql('ALTER TABLE contrat_urbanisme ADD CONSTRAINT FK_3DDED58BA76ED395 FOREIGN KEY (user_id) REFERENCES `user` (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE contrat_urbanisme DROP FOREIGN KEY FK_3DDED58B47ABD362');
        $this->addSql('ALTER TABLE contrat_urbanisme DROP FOREIGN KEY FK_3DDED58BA76ED395');
        $this->addSql('DROP TABLE contrat_urbanisme');
    }
}
