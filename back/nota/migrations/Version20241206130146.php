<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20241206130146 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE suivi_credit (id INT AUTO_INCREMENT NOT NULL, etude_id INT NOT NULL, erp_id INT DEFAULT NULL, type INT NOT NULL, nb_credit INT NOT NULL, libelle VARCHAR(123) DEFAULT NULL, created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', INDEX IDX_BE0513AC47ABD362 (etude_id), INDEX IDX_BE0513AC98D6305B (erp_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE suivi_credit ADD CONSTRAINT FK_BE0513AC47ABD362 FOREIGN KEY (etude_id) REFERENCES etude (id)');
        $this->addSql('ALTER TABLE suivi_credit ADD CONSTRAINT FK_BE0513AC98D6305B FOREIGN KEY (erp_id) REFERENCES erp (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE suivi_credit DROP FOREIGN KEY FK_BE0513AC47ABD362');
        $this->addSql('ALTER TABLE suivi_credit DROP FOREIGN KEY FK_BE0513AC98D6305B');
        $this->addSql('DROP TABLE suivi_credit');
    }
}
