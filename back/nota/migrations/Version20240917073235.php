<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20240917073235 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE credit DROP INDEX IDX_1CC16EFED609D812, ADD UNIQUE INDEX UNIQ_1CC16EFED609D812 (groupe_etude_id)');
        $this->addSql('ALTER TABLE credit DROP INDEX IDX_1CC16EFE47ABD362, ADD UNIQUE INDEX UNIQ_1CC16EFE47ABD362 (etude_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE credit DROP INDEX UNIQ_1CC16EFE47ABD362, ADD INDEX IDX_1CC16EFE47ABD362 (etude_id)');
        $this->addSql('ALTER TABLE credit DROP INDEX UNIQ_1CC16EFED609D812, ADD INDEX IDX_1CC16EFED609D812 (groupe_etude_id)');
    }
}
