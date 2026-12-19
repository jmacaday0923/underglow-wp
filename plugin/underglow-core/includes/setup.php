<?php
// One-time setup: treatments, the Elementor home page, the menu and site settings.
// Runs once on the first page load after the plugin is active, or with
// `wp underglow setup`. Existing content is left alone unless --force is used.
defined( 'ABSPATH' ) || exit;

const UNDERGLOW_SETUP_VERSION = 2;

add_action(
	'wp_loaded',
	function () {
		if ( (int) get_option( 'underglow_setup_version' ) >= UNDERGLOW_SETUP_VERSION ) {
			return;
		}
		if ( ! did_action( 'elementor/loaded' ) || ! function_exists( 'update_field' ) ) {
			return;
		}
		underglow_setup();
	}
);

if ( defined( 'WP_CLI' ) && WP_CLI ) {
	WP_CLI::add_command(
		'underglow setup',
		function ( $args, $assoc ) {
			underglow_setup( ! empty( $assoc['force'] ) );
			WP_CLI::success( 'Underglow is set up.' );
		},
		array( 'shortdesc' => 'Create the treatments, home page, menu and settings. --force rebuilds the home page.' )
	);
}

function underglow_setup( bool $force = false ) {
	// Elementor checks permissions when site settings change, so the first
	// run, which happens on a visitor's request, acts as the site's admin.
	$previous = get_current_user_id();
	if ( ! current_user_can( 'manage_options' ) ) {
		$admins = get_users( array( 'role' => 'administrator', 'number' => 1, 'fields' => 'ID' ) );
		if ( ! $admins ) {
			return;
		}
		wp_set_current_user( (int) $admins[0] );
	}

	try {
		underglow_setup_settings();
		underglow_setup_treatments();
		underglow_setup_menu();
		underglow_setup_home( $force );

		if ( class_exists( '\Elementor\Plugin' ) ) {
			\Elementor\Plugin::$instance->files_manager->clear_cache();
		}

		// Marked done last, so a setup that fails part way runs again.
		update_option( 'underglow_setup_version', UNDERGLOW_SETUP_VERSION );
	} catch ( \Throwable $error ) {
		error_log( 'Underglow setup stopped: ' . $error->getMessage() );
	} finally {
		wp_set_current_user( $previous );
	}
}

function underglow_setup_settings() {
	// A fictional clinic should stay out of search results.
	update_option( 'blog_public', '0' );
	update_option( 'blogname', 'Underglow' );
	update_option( 'blogdescription', 'A website concept for a fictional skin clinic.' );
	update_option( 'permalink_structure', '/%postname%/' );

	// The theme owns colors and fonts; Elementor should not add its own.
	update_option( 'elementor_disable_color_schemes', 'yes' );
	update_option( 'elementor_disable_typography_schemes', 'yes' );
	update_option( 'elementor_google_font', '0' );
	update_option( 'elementor_font_display', 'swap' );
	update_option( 'elementor_load_fa4_shim', '' );
	update_option( 'elementor_unfiltered_files_upload', '' );
	update_option( 'elementor_cpt_support', array( 'page' ) );

	flush_rewrite_rules();
}

function underglow_setup_treatments() {
	if ( get_posts( array( 'post_type' => 'treatment', 'post_status' => 'any', 'numberposts' => 1, 'fields' => 'ids' ) ) ) {
		return;
	}

	$treatments = require UNDERGLOW_DIR . 'includes/content-treatments.php';
	foreach ( $treatments as $order => $t ) {
		$id = wp_insert_post(
			array(
				'post_type'   => 'treatment',
				'post_status' => 'publish',
				'post_title'  => $t['name'],
				'post_name'   => $t['slug'],
				'menu_order'  => $order,
			)
		);
		if ( ! $id || is_wp_error( $id ) ) {
			continue;
		}
		foreach ( $t['fields'] as $key => $value ) {
			update_field( $key, $value, $id );
		}
	}
}

function underglow_setup_menu() {
	if ( has_nav_menu( 'primary' ) ) {
		return;
	}
	$menu = wp_get_nav_menu_object( 'Main' );
	$id   = $menu ? $menu->term_id : wp_create_nav_menu( 'Main' );
	if ( is_wp_error( $id ) ) {
		return;
	}
	if ( ! $menu ) {
		$links = array(
			'Find a treatment' => '#finder',
			'Prices'           => '#prices',
			'Your first visit' => '#first-visit',
		);
		foreach ( $links as $title => $url ) {
			wp_update_nav_menu_item(
				$id,
				0,
				array(
					'menu-item-title'  => $title,
					'menu-item-url'    => $url,
					'menu-item-status' => 'publish',
					'menu-item-type'   => 'custom',
				)
			);
		}
	}
	$locations            = get_theme_mod( 'nav_menu_locations', array() );
	$locations['primary'] = $id;
	$locations['footer']  = $id;
	set_theme_mod( 'nav_menu_locations', $locations );
}

function underglow_setup_home( bool $force ) {
	$page_id = (int) get_option( 'page_on_front' );
	$page    = $page_id ? get_post( $page_id ) : null;

	if ( $page && get_post_meta( $page_id, '_elementor_data', true ) && ! $force ) {
		return;
	}

	if ( ! $page ) {
		$page_id = wp_insert_post(
			array(
				'post_type'   => 'page',
				'post_status' => 'publish',
				'post_title'  => 'Home',
				'post_name'   => 'home',
			)
		);
	}

	$data = require UNDERGLOW_DIR . 'includes/content-home.php';

	update_post_meta( $page_id, '_elementor_edit_mode', 'builder' );
	update_post_meta( $page_id, '_elementor_template_type', 'wp-page' );
	update_post_meta( $page_id, '_elementor_version', defined( 'ELEMENTOR_VERSION' ) ? ELEMENTOR_VERSION : '' );
	update_post_meta( $page_id, '_wp_page_template', 'default' );
	update_post_meta( $page_id, '_elementor_data', wp_slash( wp_json_encode( $data ) ) );
	delete_post_meta( $page_id, '_elementor_css' );

	update_option( 'show_on_front', 'page' );
	update_option( 'page_on_front', $page_id );
}
