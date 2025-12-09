<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250711071411 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_9236D6548CDE5729 ON yousign (type)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_9236D654BB7BB225 ON yousign (signature_request_id)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_9236D65455CAF762 ON yousign (etat)
        SQL);
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_9236D6548CDE5729 ON yousign
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_9236D654BB7BB225 ON yousign
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_9236D65455CAF762 ON yousign
        SQL);
    }
}
