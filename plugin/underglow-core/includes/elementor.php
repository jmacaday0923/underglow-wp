<?php
defined( 'ABSPATH' ) || exit;

add_action(
	'elementor/elements/categories_registered',
	function ( $elements ) {
		$elements->add_category( 'underglow', array( 'title' => 'Underglow', 'icon' => 'eicon-heart' ) );
	}
);

add_action(
	'elementor/widgets/register',
	function ( $widgets ) {
		require_once UNDERGLOW_DIR . 'widgets/skin.php';
		require_once UNDERGLOW_DIR . 'widgets/hero-skin.php';
		require_once UNDERGLOW_DIR . 'widgets/finder.php';
		require_once UNDERGLOW_DIR . 'widgets/prices.php';
		require_once UNDERGLOW_DIR . 'widgets/visit-steps.php';
		require_once UNDERGLOW_DIR . 'widgets/booking.php';

		$widgets->register( new Underglow\Widgets\Hero_Skin() );
		$widgets->register( new Underglow\Widgets\Finder() );
		$widgets->register( new Underglow\Widgets\Prices() );
		$widgets->register( new Underglow\Widgets\Visit_Steps() );
		$widgets->register( new Underglow\Widgets\Booking() );
	}
);

add_action(
	'wp_enqueue_scripts',
	function () {
		wp_register_script( 'underglow-finder', UNDERGLOW_URL . 'assets/finder.js', array(), UNDERGLOW_VERSION, array( 'strategy' => 'defer', 'in_footer' => true ) );
		wp_register_script( 'underglow-booking', UNDERGLOW_URL . 'assets/booking.js', array(), UNDERGLOW_VERSION, array( 'strategy' => 'defer', 'in_footer' => true ) );
	}
);
