<?php

function mcr_reactions_table() {
    global $wpdb;
    $db_version      = MCR_PLUGIN_DB_VERSION;
    $charset_collate = $wpdb->get_charset_collate();

    require_once ABSPATH . 'wp-admin/includes/upgrade.php';

    // ---------- Reactions Table ----------
    $table_reactions = $wpdb->prefix . 'reactions';
    $sql_reactions = "CREATE TABLE {$table_reactions} (
        id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
        post_id BIGINT(20) UNSIGNED NOT NULL,
        user_id BIGINT(20) UNSIGNED DEFAULT NULL,
        reaction_type VARCHAR(50) NOT NULL,
        reaction_count INT UNSIGNED DEFAULT 1,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        PRIMARY KEY  (id),
        UNIQUE KEY unique_reaction (post_id, user_id, reaction_type),
        KEY post_id_idx (post_id),
        KEY user_id_idx (user_id),
        KEY reaction_type_idx (reaction_type)
    ) $charset_collate;";

    dbDelta($sql_reactions);

    // ---------- Votes Table ----------
    $table_votes = $wpdb->prefix . 'votes';
    $sql_votes = "CREATE TABLE {$table_votes} (
        id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
        post_id BIGINT(20) UNSIGNED NOT NULL,
        user_id BIGINT(20) UNSIGNED DEFAULT NULL,
        vote_type VARCHAR(50) NOT NULL,
        voted_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY  (id),
        KEY post_id_idx (post_id),
        KEY user_id_idx (user_id),
        KEY voted_at_idx (voted_at)
    ) $charset_collate;";

    dbDelta($sql_votes);

    add_option('mcr_db_version', $db_version);
}


function mcr_upgrade_to_101() {
    global $wpdb;
    $charset_collate = $wpdb->get_charset_collate();

    $install_db_version = get_option('mcr_db_version');
    $current_db_version = MCR_PLUGIN_DB_VERSION;

    if ($install_db_version != $current_db_version) {
        $table_summary = $wpdb->prefix . 'post_votes';
        $sql = "CREATE TABLE IF NOT EXISTS {$table_summary} (
            id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
            post_id BIGINT(20) UNSIGNED NOT NULL,
            reaction_type VARCHAR(50) NOT NULL,
            total BIGINT(20) UNSIGNED NOT NULL DEFAULT 0,
            updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY  (id),
            UNIQUE KEY post_reaction_unique (post_id, reaction_type)
        ) $charset_collate;";

        require_once ABSPATH . 'wp-admin/includes/upgrade.php';
        dbDelta($sql);

        update_option('mcr_db_version', $current_db_version);
    }
}

function mcr_plugin_update_db_check() {
    $install_db_version = get_option('mcr_db_version');
    $current_db_version = MCR_PLUGIN_DB_VERSION;

    if ($install_db_version != $current_db_version) {
        mcr_upgrade_to_101();
    }
}


// Run on plugins_loaded (upgrade check)
add_action('plugins_loaded', 'mcr_plugin_update_db_check');
