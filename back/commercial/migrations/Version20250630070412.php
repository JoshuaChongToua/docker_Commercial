<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250630070412 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE departement DROP FOREIGN KEY FK_C1765B639F7E4405');
        $this->addSql('ALTER TABLE user DROP FOREIGN KEY FK_8D93D6499F7E4405');
        $this->addSql('CREATE TABLE departement_user (departement_id INT NOT NULL, user_id INT NOT NULL, INDEX IDX_90B5D181CCF9E01E (departement_id), INDEX IDX_90B5D181A76ED395 (user_id), PRIMARY KEY(departement_id, user_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE departement_user ADD CONSTRAINT FK_90B5D181CCF9E01E FOREIGN KEY (departement_id) REFERENCES departement (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE departement_user ADD CONSTRAINT FK_90B5D181A76ED395 FOREIGN KEY (user_id) REFERENCES `user` (id) ON DELETE CASCADE');
        $this->addSql('DROP TABLE secteur');
        $this->addSql('DROP INDEX IDX_C1765B639F7E4405 ON departement');
        $this->addSql('ALTER TABLE departement DROP secteur_id');
        $this->addSql('DROP INDEX UNIQ_8D93D6499F7E4405 ON user');
        $this->addSql('ALTER TABLE user DROP secteur_id');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE secteur (id INT AUTO_INCREMENT NOT NULL, libelle VARCHAR(255) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_unicode_ci`, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB COMMENT = \'\' ');
        $this->addSql('ALTER TABLE departement_user DROP FOREIGN KEY FK_90B5D181CCF9E01E');
        $this->addSql('ALTER TABLE departement_user DROP FOREIGN KEY FK_90B5D181A76ED395');
        $this->addSql('DROP TABLE departement_user');
        $this->addSql('ALTER TABLE departement ADD secteur_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE departement ADD CONSTRAINT FK_C1765B639F7E4405 FOREIGN KEY (secteur_id) REFERENCES secteur (id) ON UPDATE NO ACTION ON DELETE NO ACTION');
        $this->addSql('CREATE INDEX IDX_C1765B639F7E4405 ON departement (secteur_id)');
        $this->addSql('ALTER TABLE `user` ADD secteur_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE `user` ADD CONSTRAINT FK_8D93D6499F7E4405 FOREIGN KEY (secteur_id) REFERENCES secteur (id) ON UPDATE NO ACTION ON DELETE NO ACTION');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_8D93D6499F7E4405 ON `user` (secteur_id)');
    }
}
