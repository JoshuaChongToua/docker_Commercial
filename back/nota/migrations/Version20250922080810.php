<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250922080810 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_1DDEA92415992E6 ON etude
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE etude ADD forme_juridique_id INT DEFAULT NULL, DROP forme_juridique
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE etude ADD CONSTRAINT FK_1DDEA9249AEE68EB FOREIGN KEY (forme_juridique_id) REFERENCES forme_juridique (id)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_1DDEA9249AEE68EB ON etude (forme_juridique_id)
        SQL);
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            ALTER TABLE etude DROP FOREIGN KEY FK_1DDEA9249AEE68EB
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_1DDEA9249AEE68EB ON etude
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE etude ADD forme_juridique VARCHAR(123) NOT NULL, DROP forme_juridique_id
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_1DDEA92415992E6 ON etude (forme_juridique)
        SQL);
    }
}
