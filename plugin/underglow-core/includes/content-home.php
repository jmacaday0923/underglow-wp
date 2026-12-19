<?php
// The home page as Elementor data. Layout and type come from the theme's
// classes; everything a client would change is a normal Elementor setting.
defined( 'ABSPATH' ) || exit;

$ug_id = 0;
$id    = function () use ( &$ug_id ) {
	return substr( md5( 'underglow-' . ( ++$ug_id ) ), 0, 7 );
};

// Containers take css_classes; widgets take _css_classes.
$box = fn( array $settings, array $children, bool $inner = true ) => array(
	'id'       => $id(),
	'elType'   => 'container',
	'isInner'  => $inner,
	'settings' => array_merge( array( 'content_width' => 'full' ), $settings ),
	'elements' => $children,
);

$section = fn( string $title, string $anchor, string $classes, array $children ) => $box(
	array_filter(
		array(
			'_title'      => $title,
			'html_tag'    => 'section',
			'_element_id' => $anchor,
			'css_classes' => "ug-section {$classes}",
		)
	),
	array( $box( array( 'css_classes' => 'ug-page' ), $children ) ),
	false
);

$widget = fn( string $type, array $settings ) => array(
	'id'         => $id(),
	'elType'     => 'widget',
	'widgetType' => $type,
	'settings'   => $settings,
	'elements'   => array(),
);

$heading = fn( string $title, string $tag, string $classes, string $anchor = '' ) => $widget(
	'heading',
	array_filter(
		array(
			'title'        => $title,
			'header_size'  => $tag,
			'_css_classes' => $classes,
			'_element_id'  => $anchor,
		)
	)
);

$text = fn( string $html, string $classes ) => $widget(
	'text-editor',
	array(
		'editor'       => $html,
		'_css_classes' => $classes,
	)
);

$button = fn( string $label, string $url, string $variant = 'primary' ) => $widget(
	'button',
	array(
		'text'         => $label,
		'link'         => array( 'url' => $url, 'is_external' => '', 'nofollow' => '' ),
		'size'         => 'sm',
		'_css_classes' => "ug-btn ug-btn-{$variant}",
	)
);

$section_heading = fn( string $anchor, string $title, string $intro ) => $box(
				array( 'css_classes' => 'ug-heading-row' ),
	array(
		$heading( $title, 'h2', 'ug-section-title', "{$anchor}-title" ),
		$text( "<p>{$intro}</p>", 'ug-intro' ),
	)
);

return array(
	$box(
		array(
			'_title'      => 'Hero',
			'html_tag'    => 'section',
			'css_classes' => 'ug-section ug-hero',
		),
		array(
			$box(
				array( 'css_classes' => 'ug-page ug-hero-copy' ),
				array(
					$heading( '<span>Good skin work</span> <span>starts below the surface</span>', 'h1', 'ug-hero-title', 'hero-title' ),
					$box(
						array( 'css_classes' => 'ug-hero-row' ),
						array(
							$text( "<p>Tell us what bothers you. We'll show you which layer of skin it sits in, and what reaches it.</p>", 'ug-lead' ),
							$box(
								array( 'css_classes' => 'ug-buttons' ),
								array(
									$button( 'Find my treatment', '#finder' ),
									$button( 'See prices', '#prices', 'quiet' ),
								)
							),
						)
					),
				)
			),
			$widget( 'underglow-hero-skin', array() ),
		),
		false
	),

	$section(
		'Treatment finder',
		'finder',
		'ug-space',
		array(
			$section_heading( 'finder', 'Find the layer first, then the treatment', 'Pick a concern to see where it sits, what reaches it and what the visit involves.' ),
			$widget( 'underglow-finder', array() ),
		)
	),

	$section(
		'Prices',
		'prices',
		'ug-space ug-space-tight',
		array(
			$section_heading( 'prices', 'Prices, from the surface down', "Every price includes your follow-up visit. You'll have it in writing before we start." ),
			$widget( 'underglow-prices', array() ),
		)
	),

	$section(
		'First visit',
		'first-visit',
		'ug-space ug-tint',
		array(
			$heading( 'Your first visit takes 45 minutes', 'h2', 'ug-section-title ug-narrow', 'first-visit-title' ),
			$text( "<p>We don't treat on the first day. You get time to look, ask and think it over.</p>", 'ug-intro ug-intro-stacked' ),
			$widget( 'underglow-visit-steps', array( '_css_classes' => 'ug-steps' ) ),
		)
	),

	$section(
		'Honesty',
		'',
		'ug-space ug-honesty',
		array(
			$box(
				array( 'css_classes' => 'ug-two-columns' ),
				array(
					$heading( 'Sometimes the right answer is no', 'h2', 'ug-section-title ug-narrow', 'honesty-title' ),
					$text(
						"<ul><li>If a cheaper option does the same job, we'll tell you.</li><li>If a mole or rash needs a diagnosis, we'll refer you to a dermatologist.</li><li>If a treatment won't make a difference you can see, we won't sell it to you.</li></ul>",
						'ug-points'
					),
				)
			),
		)
	),

	$section(
		'Booking',
		'book',
		'ug-space',
		array(
			$box(
				array( 'css_classes' => 'ug-two-columns ug-center' ),
				array(
					$box(
						array( 'css_classes' => 'ug-stack' ),
						array(
							$heading( 'Book 45 minutes with a clinician', 'h2', 'ug-section-title ug-narrow', 'book-title' ),
							$text( '<p>It costs $75, and we take that off your first treatment. Move or cancel for free up to 24 hours before.</p>', 'ug-lead ug-lead-spaced' ),
						)
					),
					$widget( 'underglow-booking', array() ),
				)
			),
		)
	),
);
