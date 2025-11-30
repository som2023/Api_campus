<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250914222146 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE fidele ADD nationalite VARCHAR(255) DEFAULT NULL');
        $this->addSql('ALTER TABLE fidele ADD quartier VARCHAR(255) DEFAULT NULL');
        $this->addSql('ALTER TABLE fidele ADD commune VARCHAR(255) DEFAULT NULL');
        $this->addSql('ALTER TABLE fidele ADD PRIMARY KEY (matricule)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE SCHEMA public');
        $this->addSql('ALTER TABLE fidele DROP CONSTRAINT fidele_pkey');
        $this->addSql('ALTER TABLE fidele DROP nationalite');
        $this->addSql('ALTER TABLE fidele DROP quartier');
        $this->addSql('ALTER TABLE fidele DROP commune');
    }
}
