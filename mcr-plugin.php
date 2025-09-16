<?php
/*
Plugin Name: MCR Plugin
Description: Custom post type plugin with settings & tools.
Version: 1.2
Author: Hamza Khan
*/

if (! defined('ABSPATH')) {
    exit;
}

/* ---------- CONSTANTS ---------- */
define('MCR_PLUGIN_DIR_PATH', plugin_dir_path(__FILE__));
define('MCR_PLUGIN_DIR_URL', plugin_dir_url(__FILE__));
define('MCR_PLUGIN_VERSION', '1.2');
define('MCR_PLUGIN_DB_VERSION', '1.0.0');

/* ---------- INCLUDES ---------- */
require_once MCR_PLUGIN_DIR_PATH . 'inc/plugin.php';
require_once MCR_PLUGIN_DIR_PATH . 'inc/db.php';
// require_once MCR_PLUGIN_DIR_PATH . 'inc/cpt.php';

/* ---------- INIT ---------- */
new MCR_Plugin();

/* ---------- HOOKS ---------- */
register_activation_hook(__FILE__, 'mcr_reactions_table');
