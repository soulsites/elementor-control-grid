<?php
/**
 * Plugin Name: Elementor Control Grid
 * Description: Fügt ein Grid-Overlay-System zum Elementor Live-Editor hinzu
 * Version: 1.1.0
 * Author: Your Name
 * Text Domain: elementor-control-grid
 * Requires Plugins: elementor
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}

define( 'ECG_PLUGIN_FILE', __FILE__ );
define( 'ECG_VERSION', '1.1.0' );

// Freemius must be the very first thing loaded by the plugin.
require_once __DIR__ . '/includes/freemius.php';

require_once __DIR__ . '/includes/class-elementor-control-grid.php';

/**
 * Cleanup on uninstall. Freemius needs this hook to be registered directly
 * in the main plugin file (it can't be added via an included file's
 * register_uninstall_hook call reliably), so it lives here.
 */
function ecg_fs_uninstall_cleanup() {
    // No custom options/tables to clean up yet — settings live in the
    // browser's LocalStorage, not in the WordPress database.
}
register_uninstall_hook( __FILE__, 'ecg_fs_uninstall_cleanup' );

// Initialize the plugin.
Elementor_Control_Grid::get_instance();
