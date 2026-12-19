<?php
defined( 'ABSPATH' ) || exit;

get_header();

if ( have_posts() ) :
	while ( have_posts() ) :
		the_post();
		$elementor = class_exists( '\Elementor\Plugin' ) && \Elementor\Plugin::$instance->documents->get( get_the_ID() )?->is_built_with_elementor();
		if ( $elementor ) :
			the_content();
		else :
			?>
			<article class="container-page section-space">
				<h1 class="max-w-[900px] text-section"><?php the_title(); ?></h1>
				<div class="ug-prose mt-10 max-w-[700px]"><?php the_content(); ?></div>
			</article>
			<?php
		endif;
	endwhile;
else :
	?>
	<div class="container-page section-space">
		<h1 class="text-section">This page isn't here</h1>
		<p class="mt-5 text-large text-soft">It may have moved, or the link may be wrong.</p>
		<p class="mt-8"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="ug-button ug-button-primary">Back to the home page</a></p>
	</div>
	<?php
endif;

get_footer();
