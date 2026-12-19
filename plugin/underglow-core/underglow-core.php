<?php
/**
 * Plugin Name: Underglow Core
 * Description: Treatments, Elementor widgets and the Next.js rebuild hook for the Underglow concept site.
 * Version: 1.0.0
 * Requires at least: 6.5
 * Requires PHP: 8.1
 * Requires Plugins: elementor, advanced-custom-fields
 * Author: John Macaday
 * Author URI: https://johnmacaday.com
 * License: GPL-2.0-or-later
 * Text Domain: underglow
 */

defined( 'ABSPATH' ) || exit;

define( 'UNDERGLOW_VERSION', '1.0.0' );
define( 'UNDERGLOW_DIR', plugin_dir_path( __FILE__ ) );
define( 'UNDERGLOW_URL', plugin_dir_url( __FILE__ ) );

require_once UNDERGLOW_DIR . 'includes/treatments.php';
require_once UNDERGLOW_DIR . 'includes/fields.php';
require_once UNDERGLOW_DIR . 'includes/rebuild.php';
require_once UNDERGLOW_DIR . 'includes/elementor.php';
require_once UNDERGLOW_DIR . 'includes/setup.php';

register_activation_hook( __FILE__, 'underglow_activate' );

function underglow_activate() {
	underglow_register_treatments();
	flush_rewrite_rules();
}
