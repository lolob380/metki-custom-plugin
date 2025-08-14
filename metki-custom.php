<?php
/**
 * Plugin Name: Metki Custom
 * Plugin URI: https://metki.co
 * Description: Custom functionality for Metki (shortcodes, REST endpoints, admin settings, integrations).
 * Version: 0.1.0
 * Author: Metki
 * License: GPLv2 or later
 * Text Domain: metki
 */

if (!defined('ABSPATH')) { exit; }

define('METKI_PLUGIN_VERSION', '0.1.0');
define('METKI_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('METKI_PLUGIN_URL', plugin_dir_url(__FILE__));

// Autoload includes
require_once METKI_PLUGIN_DIR . 'includes/admin.php';
require_once METKI_PLUGIN_DIR . 'includes/shortcodes.php';
require_once METKI_PLUGIN_DIR . 'includes/rest.php';

/**
 * Simple activation hook to create default options.
 */
register_activation_hook(__FILE__, function () {
    if (false === get_option('metki_settings')) {
        add_option('metki_settings', [
            'openai_api_key' => '',
        ]);
    }
});
// Test push to deploy - 14 Aug 2025
