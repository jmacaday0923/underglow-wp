<?php
defined( 'ABSPATH' ) || exit;

const UNDERGLOW_THEME_VERSION = '1.0.0';

add_action(
	'after_setup_theme',
	function () {
		add_theme_support( 'title-tag' );
		add_theme_support( 'html5', array( 'script', 'style', 'navigation-widgets' ) );
		add_theme_support( 'responsive-embeds' );
		register_nav_menus(
			array(
				'primary' => 'Main menu',
				'footer'  => 'Footer menu',
			)
		);
	}
);

add_action(
	'wp_enqueue_scripts',
	function () {
		$css = get_theme_file_path( 'assets/site.css' );
		// After Elementor's stylesheet, so equal rules resolve in the theme's favor.
		$deps = wp_style_is( 'elementor-frontend', 'registered' ) ? array( 'elementor-frontend' ) : array();
		wp_enqueue_style( 'underglow', get_theme_file_uri( 'assets/site.css' ), $deps, UNDERGLOW_THEME_VERSION . '.' . filemtime( $css ) );

		// Nothing on the page uses these.
		wp_dequeue_style( 'wp-block-library' );
		wp_dequeue_style( 'classic-theme-styles' );
		wp_dequeue_style( 'global-styles' );
	},
	20
);

add_action(
	'wp_head',
	function () {
		$fonts = array( 'hedvig-letters-serif', 'instrument-sans' );
		foreach ( $fonts as $font ) {
			printf( '<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n", esc_url( get_theme_file_uri( "assets/fonts/{$font}.woff2" ) ) );
		}
		printf( '<link rel="icon" href="%s" type="image/svg+xml">' . "\n", esc_url( get_theme_file_uri( 'assets/img/icon.svg' ) ) );
		echo '<meta name="theme-color" content="#fcf8fb">' . "\n";
		echo '<meta name="description" content="' . esc_attr( 'A website concept for a fictional skin clinic. Find out which layer of skin a concern sits in, and what reaches it.' ) . '">' . "\n";
	},
	1
);

// Belt and braces with the "Discourage search engines" setting.
add_filter( 'wp_robots', fn( $robots ) => array_merge( $robots, array( 'noindex' => true, 'nofollow' => true ) ) );
add_action( 'send_headers', fn() => header( 'X-Robots-Tag: noindex, nofollow' ) );

// Keep the head lean: no emoji script, no feed links for a one-page site.
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
remove_action( 'wp_head', 'feed_links', 2 );
remove_action( 'wp_head', 'feed_links_extra', 3 );
remove_action( 'wp_head', 'rsd_link' );
remove_action( 'wp_head', 'wlwmanifest_link' );
remove_action( 'wp_head', 'wp_generator' );

add_filter( 'document_title_parts', function ( $parts ) {
	if ( is_front_page() ) {
		return array( 'title' => 'Underglow', 'tagline' => 'Skin clinic website concept' );
	}
	return $parts;
} );
add_filter( 'document_title_separator', fn() => '|' );

function underglow_case_study_url() {
	return 'https://johnmacaday.com/work/underglow/';
}

/**
 * Menu links, from the menu set in Appearance, or the defaults.
 *
 * @return array<int, array{label: string, url: string}>
 */
function underglow_menu_links( string $location ) {
	$locations = get_nav_menu_locations();
	$items     = ! empty( $locations[ $location ] ) ? wp_get_nav_menu_items( $locations[ $location ] ) : array();
	if ( $items ) {
		return array_map( fn( $item ) => array( 'label' => $item->title, 'url' => $item->url ), $items );
	}
	return array(
		array( 'label' => 'Find a treatment', 'url' => '#finder' ),
		array( 'label' => 'Prices', 'url' => '#prices' ),
		array( 'label' => 'Your first visit', 'url' => '#first-visit' ),
	);
}

// On inner pages the one-page anchors need the home page in front of them.
function underglow_link( string $url ) {
	return ( str_starts_with( $url, '#' ) && ! is_front_page() ) ? home_url( '/' . $url ) : $url;
}
