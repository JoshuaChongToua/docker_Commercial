<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20241011104232 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE yousign (id INT AUTO_INCREMENT NOT NULL, etude_id INT NOT NULL, type VARCHAR(10) NOT NULL, signature_request_id VARCHAR(255) NOT NULL, etat INT NOT NULL, INDEX IDX_9236D65447ABD362 (etude_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE yousign ADD CONSTRAINT FK_9236D65447ABD362 FOREIGN KEY (etude_id) REFERENCES etude (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE yousign DROP FOREIGN KEY FK_9236D65447ABD362');
        $this->addSql('DROP TABLE yousign');
    }
}
