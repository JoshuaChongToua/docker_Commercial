<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250204135734 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE recapitulatif_impayes ADD user_id INT NOT NULL');
        $this->addSql('ALTER TABLE recapitulatif_impayes ADD CONSTRAINT FK_96C00E35A76ED395 FOREIGN KEY (user_id) REFERENCES `user` (id)');
        $this->addSql('CREATE INDEX IDX_96C00E35A76ED395 ON recapitulatif_impayes (user_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE recapitulatif_impayes DROP FOREIGN KEY FK_96C00E35A76ED395');
        $this->addSql('DROP INDEX IDX_96C00E35A76ED395 ON recapitulatif_impayes');
        $this->addSql('ALTER TABLE recapitulatif_impayes DROP user_id');
    }
}
