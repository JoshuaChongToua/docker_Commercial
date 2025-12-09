<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250414094851 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE gen_num_facture (id INT AUTO_INCREMENT NOT NULL, id_facture INT NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE abonnement DROP depassement');
        $this->addSql('ALTER TABLE facture CHANGE numero numero VARCHAR(123) NOT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP TABLE gen_num_facture');
        $this->addSql('ALTER TABLE abonnement ADD depassement INT DEFAULT NULL');
        $this->addSql('ALTER TABLE facture CHANGE numero numero VARCHAR(123) DEFAULT NULL');
    }
}
