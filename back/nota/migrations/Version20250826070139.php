<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250826070139 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            ALTER TABLE pieces_urbanisme ADD prestation_id INT NOT NULL
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE pieces_urbanisme ADD CONSTRAINT FK_7328B9EE9E45C554 FOREIGN KEY (prestation_id) REFERENCES prestation (id)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE UNIQUE INDEX UNIQ_7328B9EE9E45C554 ON pieces_urbanisme (prestation_id)
        SQL);
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            ALTER TABLE pieces_urbanisme DROP FOREIGN KEY FK_7328B9EE9E45C554
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX UNIQ_7328B9EE9E45C554 ON pieces_urbanisme
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE pieces_urbanisme DROP prestation_id
        SQL);
    }
}
