<?php defined( 'ABSPATH' ) || exit; ?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a href="#main" class="sr-only focus:not-sr-only focus:absolute focus:top-2 focus:left-2 focus:z-10 focus:rounded-control focus:bg-white focus:px-4 focus:py-2">Skip to content</a>
<p class="bg-ink px-4 py-2 text-center text-[14px] leading-5 text-white">
	Concept site by John Macaday. Underglow is a fictional clinic.
	<a href="<?php echo esc_url( underglow_case_study_url() ); ?>" class="font-semibold underline underline-offset-2 hover:text-tint">Read the case study</a>
</p>
<div id="top">
	<header class="container-page flex items-center justify-between gap-6 py-6">
		<a href="<?php echo esc_url( is_front_page() ? '#top' : home_url( '/' ) ); ?>" class="font-serif text-[32px] leading-none tracking-[-0.02em] md:text-[36px]"><?php bloginfo( 'name' ); ?></a>
		<nav aria-label="Main" class="flex items-center gap-9">
			<ul class="hidden items-center gap-9 lg:flex">
				<?php foreach ( underglow_menu_links( 'primary' ) as $link ) : ?>
					<li><a href="<?php echo esc_url( underglow_link( $link['url'] ) ); ?>" class="font-medium transition-colors duration-150 hover:text-epidermis"><?php echo esc_html( $link['label'] ); ?></a></li>
				<?php endforeach; ?>
			</ul>
			<a href="<?php echo esc_url( underglow_link( '#book' ) ); ?>" class="ug-button ug-button-primary">
				<span class="lg:hidden">Book</span>
				<span class="hidden lg:inline">Book a consultation</span>
			</a>
		</nav>
	</header>
	<main id="main">
