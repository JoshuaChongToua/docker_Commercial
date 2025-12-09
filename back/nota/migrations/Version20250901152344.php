<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250901152344 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            ALTER TABLE passerelle ADD reference_dossier VARCHAR(255) DEFAULT NULL, ADD vendeur VARCHAR(255) DEFAULT NULL, ADD acquereur VARCHAR(255) DEFAULT NULL
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_C30A8D833A38459F ON passerelle (reference_dossier)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_C30A8D837AF49996 ON passerelle (vendeur)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_C30A8D83D03E65BE ON passerelle (acquereur)
        SQL);
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_C30A8D833A38459F ON passerelle
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_C30A8D837AF49996 ON passerelle
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_C30A8D83D03E65BE ON passerelle
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE passerelle DROP reference_dossier, DROP vendeur, DROP acquereur
        SQL);
    }
}
