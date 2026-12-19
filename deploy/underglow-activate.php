<?php
/**
 * Plugin Name: Underglow first run
 * Description: Turns on the Underglow theme and plugin once, then deletes itself.
 *
 * Upload to wp-content/mu-plugins/ after the theme and plugin files are in place,
 * when there is no shell or wp-admin access to activate them by hand.
 */

defined( 'ABSPATH' ) || exit;

// After rewrite rules exist and before the theme loads.
add_action(
	'setup_theme',
	function () {
		require_once ABSPATH . 'wp-admin/includes/plugin.php';

		$needed = array( 'elementor/elementor.php', 'advanced-custom-fields/acf.php', 'underglow-core/underglow-core.php' );
		foreach ( $needed as $plugin ) {
			if ( ! file_exists( WP_PLUGIN_DIR . '/' . $plugin ) ) {
				return;
			}
		}

		foreach ( $needed as $plugin ) {
			if ( ! is_plugin_active( $plugin ) ) {
				activate_plugin( $plugin );
			}
		}

		if ( 'underglow' !== get_stylesheet() && wp_get_theme( 'underglow' )->exists() ) {
			switch_theme( 'underglow' );
		}

		// The setup in underglow-core runs on the next request, once it is loaded.
		wp_delete_file( __FILE__ );
	},
	1
);
