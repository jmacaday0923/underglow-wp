<?php
namespace Underglow\Widgets;

defined( 'ABSPATH' ) || exit;

/**
 * The layered skin illustration: one image per layer, stacked, so the hero
 * can raise them one by one and the finder can fade every layer but one.
 */
function skin_layers( string $name, bool $rise = false, bool $lazy = false ) {
	$sizes = array(
		'hero'   => array( 1440, 660 ),
		'finder' => array( 520, 680 ),
	);
	list( $width, $height ) = $sizes[ $name ];

	$html = '<div aria-hidden="true" class="absolute inset-0 overflow-hidden">';
	foreach ( array( 'muscle', 'fat', 'dermis', 'epidermis', 'surface' ) as $depth => $layer ) {
		$html .= sprintf(
			'<img src="%s" alt="" width="%d" height="%d" decoding="async"%s data-layer="%s" class="skin-layer absolute inset-0 size-full object-cover%s"%s>',
			esc_url( UNDERGLOW_URL . "assets/skin/{$name}-{$layer}.svg" ),
			$width,
			$height,
			$lazy ? ' loading="lazy"' : '',
			$layer,
			$rise ? ' hero-layer' : '',
			$rise ? " style=\"--depth:{$depth}\"" : ''
		);
	}
	return $html . '</div>';
}

function button_class( string $variant = 'primary', string $extra = '' ) {
	return trim( "ug-button ug-button-{$variant} {$extra}" );
}
