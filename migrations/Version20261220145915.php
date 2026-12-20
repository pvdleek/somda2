<?php

declare(strict_types=1);

namespace App\Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261220145915 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // Convert legacy signed 32-bit ip2long() values to their unsigned equivalent, clear invalid ones
        $this->addSql('UPDATE banner_view SET ip = 0 WHERE ip < -2147483648 OR ip > 4294967295');
        $this->addSql('UPDATE banner_view SET ip = ip + 4294967296 WHERE ip < 0');

        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE banner_view CHANGE ip ip BIGINT UNSIGNED DEFAULT 0 NOT NULL, CHANGE timestamp timestamp DATETIME DEFAULT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
    }
}
