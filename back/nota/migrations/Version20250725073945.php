<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250725073945 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            CREATE TABLE passerelle (id INT AUTO_INCREMENT NOT NULL, erp_id INT DEFAULT NULL, urbanisme_id INT DEFAULT NULL, logiciel VARCHAR(255) NOT NULL, token VARCHAR(255) DEFAULT NULL, cle VARCHAR(255) NOT NULL, created_at DATETIME NOT NULL COMMENT '(DC2Type:datetime_immutable)', sent_at DATETIME DEFAULT NULL COMMENT '(DC2Type:datetime_immutable)', signature_alias VARCHAR(255) DEFAULT NULL, signature_id INT DEFAULT NULL, UNIQUE INDEX UNIQ_C30A8D8398D6305B (erp_id), UNIQUE INDEX UNIQ_C30A8D835DDBF62C (urbanisme_id), INDEX IDX_C30A8D832C50669C (logiciel), INDEX IDX_C30A8D835F37A13B (token), INDEX IDX_C30A8D8341401D17 (cle), INDEX IDX_C30A8D83ED61183A (signature_id), INDEX IDX_C30A8D83693B99CF (signature_alias), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE passerelle ADD CONSTRAINT FK_C30A8D8398D6305B FOREIGN KEY (erp_id) REFERENCES erp (id)
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE passerelle ADD CONSTRAINT FK_C30A8D835DDBF62C FOREIGN KEY (urbanisme_id) REFERENCES urbanisme (id)
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_FC51BA912BC69C3D ON erp
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE erp DROP token_passerelle
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_B6D9A27B2BC69C3D ON urbanisme
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE urbanisme DROP token_passerelle
        SQL);
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            ALTER TABLE passerelle DROP FOREIGN KEY FK_C30A8D8398D6305B
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE passerelle DROP FOREIGN KEY FK_C30A8D835DDBF62C
        SQL);
        $this->addSql(<<<'SQL'
            DROP TABLE passerelle
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE erp ADD token_passerelle VARCHAR(255) DEFAULT NULL
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_FC51BA912BC69C3D ON erp (token_passerelle)
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE urbanisme ADD token_passerelle VARCHAR(255) DEFAULT NULL
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_B6D9A27B2BC69C3D ON urbanisme (token_passerelle)
        SQL);
    }
}
