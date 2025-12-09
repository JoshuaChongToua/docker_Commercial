<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250611090358 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            ALTER TABLE avoir CHANGE type type VARCHAR(20) NOT NULL
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE contrat_urbanisme CHANGE titulaire_compte titulaire_compte VARCHAR(123) DEFAULT NULL
        SQL);
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            ALTER TABLE avoir CHANGE type type VARCHAR(12) NOT NULL
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE contrat_urbanisme CHANGE titulaire_compte titulaire_compte VARCHAR(123) NOT NULL
        SQL);
    }
}
