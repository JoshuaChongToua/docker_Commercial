<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250317085809 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE type_credit (id INT AUTO_INCREMENT NOT NULL, libelle VARCHAR(255) NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE suivi_credit CHANGE type type_credit_id INT NOT NULL');
        $this->addSql('ALTER TABLE suivi_credit ADD CONSTRAINT FK_BE0513AC7AC06EE9 FOREIGN KEY (type_credit_id) REFERENCES type_credit (id)');
        $this->addSql('CREATE INDEX IDX_BE0513AC7AC06EE9 ON suivi_credit (type_credit_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE suivi_credit DROP FOREIGN KEY FK_BE0513AC7AC06EE9');
        $this->addSql('DROP TABLE type_credit');
        $this->addSql('DROP INDEX IDX_BE0513AC7AC06EE9 ON suivi_credit');
        $this->addSql('ALTER TABLE suivi_credit CHANGE type_credit_id type INT NOT NULL');
    }
}
