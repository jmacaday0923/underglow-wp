<?php
defined( 'ABSPATH' ) || exit;

// The fields live in code so every site gets the same ones and the
// Next.js build can rely on their names.
add_action( 'acf/include_fields', 'underglow_register_fields' );

function underglow_register_fields() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	$text = fn( $key, $label, $extra = array() ) => array_merge(
		array(
			'key'   => "field_underglow_{$key}",
			'name'  => $key,
			'label' => $label,
			'type'  => 'text',
		),
		$extra
	);

	$location = array( array( array( 'param' => 'post_type', 'operator' => '==', 'value' => 'treatment' ) ) );

	acf_add_local_field_group(
		array(
			'key'          => 'group_underglow_treatment',
			'title'        => 'Treatment',
			'location'     => $location,
			'position'     => 'acf_after_title',
			'style'        => 'seamless',
			'show_in_rest' => 1,
			'fields'       => array(
				array(
					'key'           => 'field_underglow_layer',
					'name'          => 'layer',
					'label'         => 'Skin layer',
					'type'          => 'select',
					'choices'       => UNDERGLOW_LAYERS,
					'required'      => 1,
					'return_format' => 'value',
					'instructions'  => 'Where the treatment works. Sets its group in the price list.',
				),
				$text( 'concern', 'Concern', array( 'required' => 1, 'instructions' => 'Shown in the price list, for example "Dull or uneven tone".' ) ),
				array(
					'key'      => 'field_underglow_minutes',
					'name'     => 'minutes',
					'label'    => 'Minutes in the clinic',
					'type'     => 'number',
					'required' => 1,
					'min'      => 1,
					'wrapper'  => array( 'width' => '33' ),
				),
				array(
					'key'      => 'field_underglow_price',
					'name'     => 'price',
					'label'    => 'Price in dollars',
					'type'     => 'number',
					'required' => 1,
					'min'      => 1,
					'wrapper'  => array( 'width' => '33' ),
				),
				array(
					'key'     => 'field_underglow_price_from',
					'name'    => 'price_from',
					'label'   => 'Show as "From"',
					'type'    => 'true_false',
					'ui'      => 1,
					'wrapper' => array( 'width' => '33' ),
				),
			),
		)
	);

	acf_add_local_field_group(
		array(
			'key'          => 'group_underglow_finder',
			'title'        => 'Treatment finder',
			'location'     => $location,
			'position'     => 'normal',
			'show_in_rest' => 1,
			'fields'       => array(
				array(
					'key'     => 'field_underglow_finder_message',
					'label'   => '',
					'name'    => '',
					'type'    => 'message',
					'message' => 'Fill these in to show this treatment in the finder. Leave "Concern in the finder" empty to keep it out.',
				),
				$text( 'finder_concern', 'Concern in the finder', array( 'instructions' => 'Short, for example "Lost volume".' ) ),
				array(
					'key'   => 'field_underglow_finder_summary',
					'name'  => 'finder_summary',
					'label' => 'Summary',
					'type'  => 'textarea',
					'rows'  => 3,
				),
				$text( 'finder_depth', 'Depth label', array( 'instructions' => 'Shown on the illustration, for example "Fat, beneath the dermis".' ) ),
				$text( 'finder_downtime', 'Afterward', array( 'instructions' => 'For example "Up to a week of swelling".' ) ),
				$text( 'finder_course_label', 'Course label', array( 'instructions' => 'For example "Usually lasts" or "Course".', 'wrapper' => array( 'width' => '50' ) ) ),
				$text( 'finder_course_value', 'Course value', array( 'instructions' => 'For example "6 to 18 months".', 'wrapper' => array( 'width' => '50' ) ) ),
				array(
					'key'          => 'field_underglow_finder_order',
					'name'         => 'finder_order',
					'label'        => 'Position in the finder',
					'type'         => 'number',
					'min'          => 1,
					'instructions' => '1 is first.',
				),
			),
		)
	);
}

// Columns that make the admin list useful at a glance.
add_filter(
	'manage_treatment_posts_columns',
	function ( $columns ) {
		return array(
			'cb'     => $columns['cb'],
			'title'  => 'Treatment',
			'layer'  => 'Layer',
			'price'  => 'Price',
			'finder' => 'In the finder',
			'date'   => $columns['date'],
		);
	}
);

add_action(
	'manage_treatment_posts_custom_column',
	function ( $column, $post_id ) {
		switch ( $column ) {
			case 'layer':
				echo esc_html( UNDERGLOW_LAYERS[ get_field( 'layer', $post_id ) ] ?? '' );
				break;
			case 'price':
				echo esc_html( ( get_field( 'price_from', $post_id ) ? 'From ' : '' ) . '$' . get_field( 'price', $post_id ) );
				break;
			case 'finder':
				$concern = get_field( 'finder_concern', $post_id );
				echo $concern ? esc_html( $concern ) : '&ndash;';
				break;
		}
	},
	10,
	2
);
