<?php

declare(strict_types=1);

namespace App\Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261220151722 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE official_train_table DROP FOREIGN KEY FK_ott_route_id');
        $this->addSql('ALTER TABLE route_list_route DROP FOREIGN KEY FK_95ACCAE668F454BD');
        $this->addSql('ALTER TABLE route_train DROP FOREIGN KEY FK_C2BF79AA68F454BD');
        $this->addSql('ALTER TABLE spot DROP FOREIGN KEY FK_11A6C5C868F454BD');
        $this->addSql('ALTER TABLE train_table DROP FOREIGN KEY FK_84B606F668F454BD');
        $this->addSql('ALTER TABLE train_table DROP FOREIGN KEY FK_84B606F687CF3DBF');
        $this->addSql('ALTER TABLE train_table_first_last DROP FOREIGN KEY FK_1BACB96368F454BD');

        $this->addSql('ALTER TABLE official_train_table CHANGE ott_route_id ott_route_id INT UNSIGNED DEFAULT NULL');
        $this->addSql('ALTER TABLE route CHANGE treinid treinid INT UNSIGNED AUTO_INCREMENT NOT NULL');
        $this->addSql('ALTER TABLE route_list_route CHANGE treinid treinid INT UNSIGNED NOT NULL');
        $this->addSql('ALTER TABLE route_operation_days CHANGE rijdagenid rijdagenid INT UNSIGNED AUTO_INCREMENT NOT NULL');
        $this->addSql('ALTER TABLE route_train CHANGE treinid treinid INT UNSIGNED NOT NULL');
        $this->addSql('ALTER TABLE spot CHANGE treinid treinid INT UNSIGNED DEFAULT NULL');
        $this->addSql('ALTER TABLE train_table CHANGE treinid treinid INT UNSIGNED DEFAULT NULL, CHANGE rijdagenid rijdagenid INT UNSIGNED DEFAULT NULL');
        $this->addSql('ALTER TABLE train_table_first_last CHANGE treinid treinid INT UNSIGNED NOT NULL');

        $this->addSql('ALTER TABLE official_train_table ADD CONSTRAINT FK_ott_route_id FOREIGN KEY (ott_route_id) REFERENCES route (treinid)');
        $this->addSql('ALTER TABLE route_list_route ADD CONSTRAINT FK_95ACCAE668F454BD FOREIGN KEY (treinid) REFERENCES route (treinid)');
        $this->addSql('ALTER TABLE route_train ADD CONSTRAINT FK_C2BF79AA68F454BD FOREIGN KEY (treinid) REFERENCES route (treinid)');
        $this->addSql('ALTER TABLE spot ADD CONSTRAINT FK_11A6C5C868F454BD FOREIGN KEY (treinid) REFERENCES route (treinid)');
        $this->addSql('ALTER TABLE train_table ADD CONSTRAINT FK_84B606F668F454BD FOREIGN KEY (treinid) REFERENCES route (treinid)');
        $this->addSql('ALTER TABLE train_table ADD CONSTRAINT FK_84B606F687CF3DBF FOREIGN KEY (rijdagenid) REFERENCES route_operation_days (rijdagenid)');
        $this->addSql('ALTER TABLE train_table_first_last ADD CONSTRAINT FK_1BACB96368F454BD FOREIGN KEY (treinid) REFERENCES route (treinid)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
    }
}
