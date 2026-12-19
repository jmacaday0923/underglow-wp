<?php
defined( 'ABSPATH' ) || exit;

const UNDERGLOW_LAYERS = array(
	'epidermis' => 'Epidermis',
	'dermis'    => 'Dermis',
	'fat'       => 'Fat',
	'muscle'    => 'Muscle',
);

add_action( 'init', 'underglow_register_treatments' );

function underglow_register_treatments() {
	register_post_type(
		'treatment',
		array(
			'labels'          => array(
				'name'          => 'Treatments',
				'singular_name' => 'Treatment',
				'add_new_item'  => 'Add treatment',
				'edit_item'     => 'Edit treatment',
				'all_items'     => 'All treatments',
				'menu_name'     => 'Treatments',
			),
			'public'          => false,
			'show_ui'         => true,
			'show_in_rest'    => true,
			'rest_base'       => 'treatments',
			'menu_icon'       => 'dashicons-heart',
			'menu_position'   => 20,
			'supports'        => array( 'title', 'page-attributes' ),
			'hierarchical'    => false,
			'capability_type' => 'post',
		)
	);
}

// The REST route lists menu_order only when it is asked for by name.
add_filter(
	'rest_prepare_treatment',
	function ( $response, $post ) {
		$response->data['menu_order'] = (int) $post->menu_order;
		return $response;
	},
	10,
	2
);

// Order the admin list the way the site shows it.
add_action(
	'pre_get_posts',
	function ( $query ) {
		if ( is_admin() && $query->is_main_query() && 'treatment' === $query->get( 'post_type' ) && ! $query->get( 'orderby' ) ) {
			$query->set( 'orderby', array( 'menu_order' => 'ASC', 'title' => 'ASC' ) );
		}
	}
);

/**
 * All published treatments, surface first, then by page order.
 *
 * @return array<int, array<string, mixed>>
 */
function underglow_treatments() {
	static $cache = null;
	if ( null !== $cache ) {
		return $cache;
	}

	$posts = get_posts(
		array(
			'post_type'      => 'treatment',
			'post_status'    => 'publish',
			'posts_per_page' => 100,
			'orderby'        => array( 'menu_order' => 'ASC', 'title' => 'ASC' ),
		)
	);

	$layers = array_keys( UNDERGLOW_LAYERS );
	$items  = array();

	foreach ( $posts as $post ) {
		$layer = get_field( 'layer', $post->ID );
		if ( ! in_array( $layer, $layers, true ) ) {
			continue;
		}

		$item = array(
			'slug'      => $post->post_name,
			'name'      => get_the_title( $post ),
			'layer'     => $layer,
			'concern'   => (string) get_field( 'concern', $post->ID ),
			'minutes'   => (int) get_field( 'minutes', $post->ID ),
			'price'     => (int) get_field( 'price', $post->ID ),
			'price_from' => (bool) get_field( 'price_from', $post->ID ),
			'order'     => (int) $post->menu_order,
			'finder'    => null,
		);

		$concern = trim( (string) get_field( 'finder_concern', $post->ID ) );
		if ( '' !== $concern ) {
			$item['finder'] = array(
				'concern'      => $concern,
				'summary'      => (string) get_field( 'finder_summary', $post->ID ),
				'depth'        => (string) get_field( 'finder_depth', $post->ID ),
				'downtime'     => (string) get_field( 'finder_downtime', $post->ID ),
				'course_label' => (string) get_field( 'finder_course_label', $post->ID ),
				'course_value' => (string) get_field( 'finder_course_value', $post->ID ),
				'order'        => (int) get_field( 'finder_order', $post->ID ),
			);
		}

		$items[] = $item;
	}

	usort(
		$items,
		fn( $a, $b ) => array_search( $a['layer'], $layers, true ) <=> array_search( $b['layer'], $layers, true )
			?: $a['order'] <=> $b['order']
	);

	$cache = $items;
	return $items;
}

function underglow_price( array $treatment ) {
	return ( $treatment['price_from'] ? 'From ' : '' ) . '$' . number_format_i18n( $treatment['price'] );
}
