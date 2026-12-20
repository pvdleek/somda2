<?php

declare(strict_types=1);

namespace App\Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261220143422 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE banner CHANGE link link VARCHAR(255) DEFAULT \'\' NOT NULL, CHANGE email email VARCHAR(50) DEFAULT \'\' NOT NULL, CHANGE max_views max_views INT DEFAULT 0 NOT NULL, CHANGE max_hits max_hits INT DEFAULT 0 NOT NULL');
        $this->addSql('ALTER TABLE banner RENAME INDEX idx_d93888c264fbf307 TO IDX_6F9DB8E764FBF307');
        $this->addSql('ALTER TABLE banner_customer CHANGE name name VARCHAR(6) DEFAULT \'\' NOT NULL, CHANGE max_days max_days INT UNSIGNED DEFAULT NULL');
        $this->addSql('ALTER TABLE banner_customer_user RENAME INDEX idx_c9a88e10bf396750 TO IDX_D07D0242BF396750');
        $this->addSql('ALTER TABLE banner_customer_user RENAME INDEX idx_c9a88e10539b0606 TO IDX_D07D0242539B0606');
        $this->addSql('ALTER TABLE banner_hit CHANGE timestamp timestamp DATETIME DEFAULT NULL, CHANGE ip_address ip_address BIGINT UNSIGNED DEFAULT 0 NOT NULL');
        $this->addSql('ALTER TABLE banner_hit RENAME INDEX idx_8610f3216bbc5658 TO IDX_8EBE610C6BBC5658');
        $this->addSql('ALTER TABLE block DROP do_separator');
        $this->addSql('ALTER TABLE block RENAME INDEX idx_b4865b064f2a0381 TO IDX_831B97224F2A0381');
        $this->addSql('ALTER TABLE block_help DROP ad_code, CHANGE text text LONGTEXT NOT NULL');
        $this->addSql('ALTER TABLE characteristic CHANGE naam naam VARCHAR(5) DEFAULT \'\' NOT NULL, CHANGE omschrijving omschrijving VARCHAR(25) DEFAULT \'\' NOT NULL');
        $this->addSql('ALTER TABLE ddar CHANGE spot_eerste spot_eerste DATE DEFAULT NULL, CHANGE extra extra VARCHAR(150) DEFAULT \'\' NOT NULL');
        $this->addSql('ALTER TABLE ddar RENAME INDEX idx_9a508bfc65f5051 TO IDX_18339642C65F5051');
        $this->addSql('ALTER TABLE forum_category CHANGE name name VARCHAR(30) DEFAULT \'\' NOT NULL');
        $this->addSql('ALTER TABLE forum_discussion CHANGE title title VARCHAR(75) DEFAULT \'\' NOT NULL');
        $this->addSql('ALTER TABLE forum_discussion RENAME INDEX idx_64c2df7e3412dd5f TO IDX_428F444A3412DD5F');
        $this->addSql('ALTER TABLE forum_discussion_wiki CHANGE wiki wiki VARCHAR(50) DEFAULT \'\' NOT NULL');
        $this->addSql('ALTER TABLE forum_favorite RENAME INDEX idx_4e8b7c93fcc0f19e TO IDX_4F36033EFCC0F19E');
        $this->addSql('ALTER TABLE forum_favorite RENAME INDEX idx_4e8b7c93539b0606 TO IDX_4F36033E539B0606');
        $this->addSql('ALTER TABLE forum_forum CHANGE name name VARCHAR(40) DEFAULT \'\' NOT NULL, CHANGE description description VARCHAR(100) DEFAULT \'\' NOT NULL');
        $this->addSql('ALTER TABLE forum_forum_user RENAME INDEX idx_e20ab6a4edb4d5f3 TO IDX_CC44CBDBEDB4D5F3');
        $this->addSql('ALTER TABLE forum_forum_user RENAME INDEX idx_e20ab6a4539b0606 TO IDX_CC44CBDB539B0606');
        $this->addSql('ALTER TABLE forum_post CHANGE sign_on sign_on TINYINT DEFAULT 0 NOT NULL, CHANGE timestamp timestamp DATETIME DEFAULT NULL');
        $this->addSql('ALTER TABLE forum_post RENAME INDEX idx_40fd24d9ecdc13d TO IDX_996BCC5A9ECDC13D');
        $this->addSql('ALTER TABLE forum_post RENAME INDEX idx_40fd24d143c6493 TO IDX_996BCC5A143C6493');
        $this->addSql('ALTER TABLE forum_post_alert CHANGE closed closed TINYINT DEFAULT 0 NOT NULL, CHANGE timestamp timestamp DATETIME DEFAULT NULL');
        $this->addSql('ALTER TABLE forum_post_alert RENAME INDEX idx_a2f3b42c65525b5f TO IDX_2D0776B65525B5F');
        $this->addSql('ALTER TABLE forum_post_alert_note CHANGE sent_to_reporter sent_to_reporter TINYINT DEFAULT 0 NOT NULL, CHANGE timestamp timestamp DATETIME DEFAULT NULL');
        $this->addSql('ALTER TABLE forum_post_alert_note RENAME INDEX idx_502511ce3412dd5f TO IDX_352D03C43412DD5F');
        $this->addSql('ALTER TABLE forum_post_favorite RENAME INDEX idx_aa766afc7510f6af TO IDX_3FA80DBD7510F6AF');
        $this->addSql('ALTER TABLE forum_post_favorite RENAME INDEX idx_aa766afc539b0606 TO IDX_3FA80DBD539B0606');
        $this->addSql('ALTER TABLE forum_post_log RENAME INDEX idx_256dfb117510f6af TO IDX_F18B68517510F6AF');
        $this->addSql('ALTER TABLE forum_search_list CHANGE titel titel TINYINT DEFAULT 0 NOT NULL');
        $this->addSql('ALTER TABLE forum_search_list RENAME INDEX idx_c9d9a41ee9bd09ba TO IDX_19E66ED3E9BD09BA');
        $this->addSql('ALTER TABLE forum_search_list RENAME INDEX idx_c9d9a41e7510f6af TO IDX_19E66ED37510F6AF');
        $this->addSql('ALTER TABLE forum_search_word CHANGE woord woord VARCHAR(50) DEFAULT \'\' NOT NULL');
        $this->addSql('ALTER TABLE help CHANGE titel titel LONGTEXT NOT NULL, CHANGE template template VARCHAR(255) DEFAULT \'\' NOT NULL');
        $this->addSql('ALTER TABLE jargon CHANGE term term VARCHAR(15) DEFAULT \'\' NOT NULL, CHANGE image image VARCHAR(20) DEFAULT \'\' NOT NULL, CHANGE description description VARCHAR(150) DEFAULT \'\' NOT NULL');
        $this->addSql('ALTER TABLE location DROP traject, DROP route_overstaptijd, CHANGE afkorting afkorting VARCHAR(10) DEFAULT \'\' NOT NULL, CHANGE description description VARCHAR(100) DEFAULT \'\' NOT NULL, CHANGE spot_allowed spot_allowed TINYINT DEFAULT 1 NOT NULL');
        $this->addSql('ALTER TABLE location_category CHANGE name name VARCHAR(20) DEFAULT \'\' NOT NULL, CHANGE code code VARCHAR(5) DEFAULT \'\' NOT NULL');
        $this->addSql('ALTER TABLE `log` CHANGE datumtijd datumtijd DATETIME DEFAULT NULL, CHANGE ip ip INT UNSIGNED DEFAULT 0 NOT NULL, CHANGE route route VARCHAR(255) DEFAULT \'\' NOT NULL, CHANGE route_parameters route_parameters JSON NOT NULL');
        $this->addSql('ALTER TABLE `log` RENAME INDEX idx_8127138d539b0606 TO IDX_8F3F68C5539B0606');
        $this->addSql('ALTER TABLE news CHANGE title title VARCHAR(50) DEFAULT \'\' NOT NULL, CHANGE timestamp timestamp DATETIME DEFAULT NULL, CHANGE archief archief TINYINT DEFAULT 0 NOT NULL');
        $this->addSql('ALTER TABLE news_user RENAME INDEX idx_af652c58c510c37 TO IDX_584E20C28C510C37');
        $this->addSql('ALTER TABLE news_user RENAME INDEX idx_af652c5539b0606 TO IDX_584E20C2539B0606');
        $this->addSql('ALTER TABLE official_footnote CHANGE ofo_date ofo_date DATE DEFAULT NULL');
        $this->addSql('ALTER TABLE official_train_table RENAME INDEX idx_4577f52e2eddb7b4 TO IDX_90EA21842EDDB7B4');
        $this->addSql('ALTER TABLE official_train_table RENAME INDEX idx_4577f52ebe696bf TO IDX_90EA2184BE696BF');
        $this->addSql('ALTER TABLE poi CHANGE naam naam VARCHAR(50) DEFAULT \'\' NOT NULL');
        $this->addSql('ALTER TABLE poi RENAME INDEX idx_6164dedfa5300e5 TO IDX_7DBB1FD6FA5300E5');
        $this->addSql('ALTER TABLE poi RENAME INDEX idx_6164ded2c0a1ccc TO IDX_7DBB1FD62C0A1CCC');
        $this->addSql('ALTER TABLE poi RENAME INDEX idx_6164dedb5034d76 TO IDX_7DBB1FD6B5034D76');
        $this->addSql('ALTER TABLE poi RENAME INDEX idx_6164dede2d85197 TO IDX_7DBB1FD6E2D85197');
        $this->addSql('ALTER TABLE poi RENAME INDEX idx_6164ded8a6cceb4 TO IDX_7DBB1FD68A6CCEB4');
        $this->addSql('ALTER TABLE poi_category CHANGE naam naam VARCHAR(15) DEFAULT \'\' NOT NULL');
        $this->addSql('ALTER TABLE position CHANGE positie positie VARCHAR(2) DEFAULT \'\' NOT NULL');
        $this->addSql('ALTER TABLE rail_news CHANGE sns_titel sns_titel VARCHAR(255) DEFAULT \'\' NOT NULL, CHANGE sns_url sns_url VARCHAR(255) DEFAULT \'\' NOT NULL, CHANGE sns_gekeurd sns_gekeurd TINYINT DEFAULT 0 NOT NULL, CHANGE sns_timestamp sns_timestamp DATETIME DEFAULT NULL');
        $this->addSql('ALTER TABLE rail_news RENAME INDEX idx_4fa5f8213e8c961f TO IDX_C3D187993E8C961F');
        $this->addSql('ALTER TABLE rail_news_source CHANGE snb_bron snb_bron VARCHAR(7) DEFAULT \'\' NOT NULL, CHANGE snb_logo snb_logo VARCHAR(25) DEFAULT \'\' NOT NULL, CHANGE snb_url snb_url VARCHAR(30) DEFAULT \'\' NOT NULL, CHANGE snb_description snb_description VARCHAR(100) DEFAULT \'\' NOT NULL');
        $this->addSql('ALTER TABLE rail_news_source_feed CHANGE snf_url snf_url VARCHAR(255) DEFAULT \'\' NOT NULL');
        $this->addSql('ALTER TABLE rail_news_source_feed RENAME INDEX idx_8a257aa6ad7a950 TO IDX_E242303DAD7A950');
        $this->addSql('ALTER TABLE route CHANGE treinnr treinnr VARCHAR(25) DEFAULT \'\' NOT NULL');
        $this->addSql('ALTER TABLE route_list RENAME INDEX idx_d7a60660ae60685a TO IDX_E98DF99DAE60685A');
        $this->addSql('ALTER TABLE route_list RENAME INDEX idx_d7a6066022a00c2 TO IDX_E98DF99D22A00C2');
        $this->addSql('ALTER TABLE route_list RENAME INDEX idx_d7a60660fbde844f TO IDX_E98DF99DFBDE844F');
        $this->addSql('ALTER TABLE route_list_route RENAME INDEX idx_95accae69cbf59b5 TO IDX_D5207E9D9CBF59B5');
        $this->addSql('ALTER TABLE route_list_route RENAME INDEX idx_95accae668f454bd TO IDX_D5207E9D68F454BD');
        $this->addSql('ALTER TABLE route_list_locations RENAME INDEX idx_1a52615bae60685a TO IDX_A7CEEF0AE60685A');
        $this->addSql('ALTER TABLE route_list_locations RENAME INDEX idx_1a52615b9cbf59b5 TO IDX_A7CEEF09CBF59B5');
        $this->addSql('ALTER TABLE route_list_locations RENAME INDEX idx_1a52615bd6e3dc6c TO IDX_A7CEEF0D6E3DC6C');
        $this->addSql('ALTER TABLE route_operation_days CHANGE ma ma TINYINT DEFAULT 0 NOT NULL, CHANGE di di TINYINT DEFAULT 0 NOT NULL, CHANGE wo wo TINYINT DEFAULT 0 NOT NULL, CHANGE do do TINYINT DEFAULT 0 NOT NULL, CHANGE vr vr TINYINT DEFAULT 0 NOT NULL, CHANGE za za TINYINT DEFAULT 0 NOT NULL, CHANGE zf zf TINYINT DEFAULT 0 NOT NULL');
        $this->addSql('ALTER TABLE route_train CHANGE spots spots INT UNSIGNED DEFAULT 0 NOT NULL');
        $this->addSql('ALTER TABLE route_train RENAME INDEX idx_c2bf79aaae60685a TO IDX_C119D60DAE60685A');
        $this->addSql('ALTER TABLE route_train RENAME INDEX idx_c2bf79aa68f454bd TO IDX_C119D60D68F454BD');
        $this->addSql('ALTER TABLE route_train RENAME INDEX idx_c2bf79aaf4e25321 TO IDX_C119D60DF4E25321');
        $this->addSql('ALTER TABLE route_train RENAME INDEX idx_c2bf79aae14ddc7e TO IDX_C119D60DE14DDC7E');
        $this->addSql('ALTER TABLE special_route CHANGE datum datum DATE DEFAULT NULL, CHANGE title title VARCHAR(75) DEFAULT \'\' NOT NULL, CHANGE image image VARCHAR(20) DEFAULT \'\' NOT NULL, CHANGE public public TINYINT DEFAULT 0 NOT NULL');
        $this->addSql('ALTER TABLE special_route_user RENAME INDEX idx_7cf8cce9b869d711 TO IDX_C4B6F37CB869D711');
        $this->addSql('ALTER TABLE special_route_user RENAME INDEX idx_7cf8cce9539b0606 TO IDX_C4B6F37C539B0606');
        $this->addSql('ALTER TABLE spot CHANGE datum datum DATETIME DEFAULT NULL, CHANGE timestamp timestamp DATETIME DEFAULT NULL, CHANGE input_feedback_flag input_feedback_flag SMALLINT UNSIGNED DEFAULT 0 NOT NULL, CHANGE dag dag SMALLINT UNSIGNED DEFAULT 1 NOT NULL');
        $this->addSql('ALTER TABLE spot RENAME INDEX idx_11a6c5c868f454bd TO IDX_B9327A7368F454BD');
        $this->addSql('ALTER TABLE spot RENAME INDEX idx_11a6c5c8f4e25321 TO IDX_B9327A73F4E25321');
        $this->addSql('ALTER TABLE spot RENAME INDEX idx_11a6c5c8d6e3dc6c TO IDX_B9327A73D6E3DC6C');
        $this->addSql('ALTER TABLE spot_extra CHANGE extra extra VARCHAR(255) DEFAULT \'\' NOT NULL, CHANGE user_extra user_extra VARCHAR(255) DEFAULT \'\' NOT NULL');
        $this->addSql('ALTER TABLE statistic CHANGE datum datum DATETIME DEFAULT NULL');
        $this->addSql('ALTER TABLE statistic_block CHANGE pageviews pageviews INT UNSIGNED DEFAULT 0 NOT NULL');
        $this->addSql('ALTER TABLE statistic_block RENAME INDEX idx_7faf7b1a711b2385 TO IDX_91AB0536711B2385');
        $this->addSql('ALTER TABLE train CHANGE nummer nummer VARCHAR(20) DEFAULT \'\' NOT NULL');
        $this->addSql('ALTER TABLE train RENAME INDEX idx_355cf79f734a20f TO IDX_5C66E4A3F734A20F');
        $this->addSql('ALTER TABLE train_composition CHANGE index_regel index_regel TINYINT DEFAULT 0 NOT NULL');
        $this->addSql('ALTER TABLE train_composition_proposition CHANGE datum datum DATETIME DEFAULT NULL');
        $this->addSql('ALTER TABLE train_composition_proposition RENAME INDEX idx_c6c1df0d4cd774e2 TO IDX_472C802F4CD774E2');
        $this->addSql('ALTER TABLE train_composition_proposition RENAME INDEX idx_c6c1df0d539b0606 TO IDX_472C802F539B0606');
        $this->addSql('ALTER TABLE train_composition_type CHANGE omschrijving omschrijving VARCHAR(25) DEFAULT \'\' NOT NULL, CHANGE bak1 bak1 VARCHAR(15) DEFAULT NULL, CHANGE bak2 bak2 VARCHAR(15) DEFAULT NULL, CHANGE bak3 bak3 VARCHAR(15) DEFAULT NULL, CHANGE bak4 bak4 VARCHAR(15) DEFAULT NULL, CHANGE bak5 bak5 VARCHAR(15) DEFAULT NULL, CHANGE bak6 bak6 VARCHAR(15) DEFAULT NULL, CHANGE bak7 bak7 VARCHAR(15) DEFAULT NULL, CHANGE bak8 bak8 VARCHAR(15) DEFAULT NULL, CHANGE bak9 bak9 VARCHAR(15) DEFAULT NULL, CHANGE bak10 bak10 VARCHAR(15) DEFAULT NULL, CHANGE bak11 bak11 VARCHAR(15) DEFAULT NULL, CHANGE bak12 bak12 VARCHAR(15) DEFAULT NULL, CHANGE bak13 bak13 VARCHAR(15) DEFAULT NULL');
        $this->addSql('ALTER TABLE train_name_pattern CHANGE volgorde volgorde INT UNSIGNED DEFAULT 1 NOT NULL');
        $this->addSql('ALTER TABLE train_table DROP spoor');
        $this->addSql('ALTER TABLE train_table RENAME INDEX idx_84b606f6ae60685a TO IDX_45261E8EAE60685A');
        $this->addSql('ALTER TABLE train_table RENAME INDEX idx_84b606f687cf3dbf TO IDX_45261E8E87CF3DBF');
        $this->addSql('ALTER TABLE train_table_first_last RENAME INDEX idx_1bacb963ae60685a TO IDX_52047E8EAE60685A');
        $this->addSql('ALTER TABLE train_table_first_last RENAME INDEX idx_1bacb96368f454bd TO IDX_52047E8E68F454BD');
        $this->addSql('ALTER TABLE train_table_first_last RENAME INDEX idx_1bacb9635e53c5b TO IDX_52047E8E5E53C5B');
        $this->addSql('ALTER TABLE train_table_first_last RENAME INDEX idx_1bacb9638228ed13 TO IDX_52047E8E8228ED13');
        $this->addSql('ALTER TABLE train_table_year CHANGE naam naam VARCHAR(10) DEFAULT \'\' NOT NULL, CHANGE start_datum start_datum DATE DEFAULT NULL, CHANGE eind_datum eind_datum DATE DEFAULT NULL');
        $this->addSql('ALTER TABLE transporter CHANGE omschrijving omschrijving VARCHAR(50) DEFAULT \'\' NOT NULL');
        $this->addSql('ALTER TABLE user DROP api_token, DROP api_token_expiry_timestamp, CHANGE username username VARCHAR(20) DEFAULT \'\' NOT NULL, CHANGE name name VARCHAR(100) DEFAULT \'\', CHANGE password password VARCHAR(255) DEFAULT \'\' NOT NULL, CHANGE email email VARCHAR(100) DEFAULT \'\' NOT NULL, CHANGE regdate regdate DATETIME DEFAULT NULL, CHANGE active active TINYINT DEFAULT 0 NOT NULL, CHANGE roles roles JSON NOT NULL');
        $this->addSql('ALTER TABLE user_company CHANGE naam naam VARCHAR(15) DEFAULT \'\' NOT NULL');
        $this->addSql('ALTER TABLE user_group CHANGE name name VARCHAR(15) DEFAULT \'\' NOT NULL, CHANGE roles roles JSON NOT NULL');
        $this->addSql('ALTER TABLE user_group_user RENAME INDEX idx_b2acf0767805ac12 TO IDX_3AE4BD57805AC12');
        $this->addSql('ALTER TABLE user_group_user RENAME INDEX idx_b2acf076539b0606 TO IDX_3AE4BD5539B0606');
        $this->addSql('ALTER TABLE user_info CHANGE mob_tel mob_tel BIGINT DEFAULT NULL');
        $this->addSql('ALTER TABLE user_info RENAME INDEX idx_46f59bd0740e9210 TO IDX_B1087D9E740E9210');
        $this->addSql('ALTER TABLE user_preference CHANGE sleutel sleutel VARCHAR(25) DEFAULT \'\' NOT NULL, CHANGE type type VARCHAR(50) DEFAULT \'\' NOT NULL, CHANGE description description VARCHAR(90) DEFAULT \'\' NOT NULL, CHANGE default_value default_value VARCHAR(200) DEFAULT \'\' NOT NULL, CHANGE volgorde volgorde SMALLINT UNSIGNED DEFAULT 0 NOT NULL');
        $this->addSql('ALTER TABLE user_preference_value CHANGE value value VARCHAR(200) DEFAULT \'\' NOT NULL');
        $this->addSql('ALTER TABLE user_preference_value RENAME INDEX idx_3920f080539b0606 TO IDX_52CD8152539B0606');
        $this->addSql('ALTER TABLE user_preference_value RENAME INDEX idx_3920f08087b0dac1 TO IDX_52CD815287B0DAC1');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
    }
}
