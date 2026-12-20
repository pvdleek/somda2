<?php

declare(strict_types=1);

namespace App\Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261220120000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Rename all tables to the default names of the Doctrine naming strategy';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('RENAME TABLE
            `somda_banner` TO `banner`,
            `somda_banner_customer` TO `banner_customer`,
            `somda_banner_customer_user` TO `banner_customer_user`,
            `somda_banner_hits` TO `banner_hit`,
            `somda_banner_views` TO `banner_view`,
            `somda_blokken` TO `block`,
            `somda_help_text` TO `block_help`,
            `somda_karakteristiek` TO `characteristic`,
            `somda_ddar` TO `ddar`,
            `somda_forum_cats` TO `forum_category`,
            `somda_forum_discussion` TO `forum_discussion`,
            `somda_forum_discussion_wiki` TO `forum_discussion_wiki`,
            `somda_forum_favorites` TO `forum_favorite`,
            `somda_forum_forums` TO `forum_forum`,
            `somda_forum_mods` TO `forum_forum_user`,
            `somda_forum_posts` TO `forum_post`,
            `somda_forum_alerts` TO `forum_post_alert`,
            `somda_forum_alerts_notes` TO `forum_post_alert_note`,
            `fpf_forum_post_favorite` TO `forum_post_favorite`,
            `somda_forum_log` TO `forum_post_log`,
            `somda_forum_posts_text` TO `forum_post_text`,
            `somda_forum_zoeken_lijst` TO `forum_search_list`,
            `somda_forum_zoeken_woorden` TO `forum_search_word`,
            `somda_help` TO `help`,
            `somda_jargon` TO `jargon`,
            `somda_verk` TO `location`,
            `somda_verk_cats` TO `location_category`,
            `somda_logging` TO `log`,
            `somda_news` TO `news`,
            `somda_news_read` TO `news_user`,
            `ofo_official_footnote` TO `official_footnote`,
            `ott_official_train_table` TO `official_train_table`,
            `somda_spot_punt` TO `poi`,
            `somda_spot_provincie` TO `poi_category`,
            `somda_spot_punt_text` TO `poi_text`,
            `somda_positie` TO `position`,
            `somda_sns_spoor_nieuws` TO `rail_news`,
            `somda_snb_spoor_nieuws_bron` TO `rail_news_source`,
            `somda_snf_spoor_nieuws_bron_feed` TO `rail_news_source_feed`,
            `somda_trein` TO `route`,
            `somda_tdr_treinnummerlijst` TO `route_list`,
            `somda_tdr_trein_treinnummerlijst` TO `route_list_route`,
            `somda_tdr_route` TO `route_list_locations`,
            `somda_rijdagen` TO `route_operation_days`,
            `somda_tdr_trein_mat` TO `route_train`,
            `somda_drgl` TO `special_route`,
            `somda_drgl_read` TO `special_route_user`,
            `somda_spots` TO `spot`,
            `somda_spots_extra` TO `spot_extra`,
            `somda_stats` TO `statistic`,
            `somda_stats_blokken` TO `statistic_block`,
            `somda_mat` TO `train`,
            `somda_mat_sms` TO `train_composition`,
            `somda_mat_changes` TO `train_composition_proposition`,
            `somda_mat_types` TO `train_composition_type`,
            `somda_mat_patterns` TO `train_name_pattern`,
            `somda_tdr` TO `train_table`,
            `somda_tdr_s_e` TO `train_table_first_last`,
            `somda_tdr_drgl` TO `train_table_year`,
            `somda_trains_for_forum` TO `trains_for_forum`,
            `somda_vervoerder` TO `transporter`,
            `somda_users` TO `user`,
            `somda_users_companies` TO `user_company`,
            `somda_groups` TO `user_group`,
            `somda_users_groups` TO `user_group_user`,
            `somda_users_info` TO `user_info`,
            `somda_prefs` TO `user_preference`,
            `somda_users_prefs` TO `user_preference_value`,
            `somda_forum_last_read` TO `forum_last_read`
        ');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
    }
}
