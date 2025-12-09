<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20240918131751 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE piece_jointe DROP FOREIGN KEY FK_AB5111D49AC0396');
        $this->addSql('DROP INDEX IDX_AB5111D49AC0396 ON piece_jointe');
        $this->addSql('ALTER TABLE piece_jointe ADD message_id INT DEFAULT NULL, DROP conversation_id');
        $this->addSql('ALTER TABLE piece_jointe ADD CONSTRAINT FK_AB5111D4537A1329 FOREIGN KEY (message_id) REFERENCES message (id)');
        $this->addSql('CREATE INDEX IDX_AB5111D4537A1329 ON piece_jointe (message_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE piece_jointe DROP FOREIGN KEY FK_AB5111D4537A1329');
        $this->addSql('DROP INDEX IDX_AB5111D4537A1329 ON piece_jointe');
        $this->addSql('ALTER TABLE piece_jointe ADD conversation_id INT NOT NULL, DROP message_id');
        $this->addSql('ALTER TABLE piece_jointe ADD CONSTRAINT FK_AB5111D49AC0396 FOREIGN KEY (conversation_id) REFERENCES conversation (id) ON UPDATE NO ACTION ON DELETE NO ACTION');
        $this->addSql('CREATE INDEX IDX_AB5111D49AC0396 ON piece_jointe (conversation_id)');
    }
}
