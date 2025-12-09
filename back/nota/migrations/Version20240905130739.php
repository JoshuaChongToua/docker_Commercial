<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20240905130739 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE credit ADD etude_id INT NOT NULL, ADD groupe_etude_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE credit ADD CONSTRAINT FK_1CC16EFE47ABD362 FOREIGN KEY (etude_id) REFERENCES etude (id)');
        $this->addSql('ALTER TABLE credit ADD CONSTRAINT FK_1CC16EFED609D812 FOREIGN KEY (groupe_etude_id) REFERENCES groupe_etude (id)');
        $this->addSql('CREATE INDEX IDX_1CC16EFE47ABD362 ON credit (etude_id)');
        $this->addSql('CREATE INDEX IDX_1CC16EFED609D812 ON credit (groupe_etude_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE credit DROP FOREIGN KEY FK_1CC16EFE47ABD362');
        $this->addSql('ALTER TABLE credit DROP FOREIGN KEY FK_1CC16EFED609D812');
        $this->addSql('DROP INDEX IDX_1CC16EFE47ABD362 ON credit');
        $this->addSql('DROP INDEX IDX_1CC16EFED609D812 ON credit');
        $this->addSql('ALTER TABLE credit DROP etude_id, DROP groupe_etude_id');
    }
}
