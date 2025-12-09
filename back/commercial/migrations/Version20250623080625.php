<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250623080625 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE alerte ADD reporte_par_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE alerte ADD CONSTRAINT FK_3AE753ACB23539C FOREIGN KEY (reporte_par_id) REFERENCES `user` (id)');
        $this->addSql('CREATE INDEX IDX_3AE753ACB23539C ON alerte (reporte_par_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE alerte DROP FOREIGN KEY FK_3AE753ACB23539C');
        $this->addSql('DROP INDEX IDX_3AE753ACB23539C ON alerte');
        $this->addSql('ALTER TABLE alerte DROP reporte_par_id');
    }
}
