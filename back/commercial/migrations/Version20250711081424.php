<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250711081424 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE INDEX IDX_65E8AA0A2DEF560B ON rendez_vous (masquer)');
        $this->addSql('CREATE INDEX IDX_65E8AA0A52EBEEF5 ON rendez_vous (date_debut)');
        $this->addSql('CREATE INDEX IDX_65E8AA0A1C22B544 ON rendez_vous (date_fin)');
        $this->addSql('CREATE INDEX IDX_8D93D649F85E0677 ON user (username)');
        $this->addSql('CREATE INDEX IDX_8D93D64935C246D5 ON user (password)');
        $this->addSql('CREATE INDEX IDX_8D93D6496C6E55B5 ON user (nom)');
        $this->addSql('CREATE INDEX IDX_8D93D649A625945B ON user (prenom)');
        $this->addSql('CREATE INDEX IDX_8D93D6492B4331DF ON user (compte_bloque)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP INDEX IDX_8D93D649F85E0677 ON `user`');
        $this->addSql('DROP INDEX IDX_8D93D64935C246D5 ON `user`');
        $this->addSql('DROP INDEX IDX_8D93D6496C6E55B5 ON `user`');
        $this->addSql('DROP INDEX IDX_8D93D649A625945B ON `user`');
        $this->addSql('DROP INDEX IDX_8D93D6492B4331DF ON `user`');
        $this->addSql('DROP INDEX IDX_65E8AA0A2DEF560B ON rendez_vous');
        $this->addSql('DROP INDEX IDX_65E8AA0A52EBEEF5 ON rendez_vous');
        $this->addSql('DROP INDEX IDX_65E8AA0A1C22B544 ON rendez_vous');
    }
}
