<?php defined( 'ABSPATH' ) || exit; ?>
	</main>
</div>
<footer class="bg-ink pt-20 pb-10 text-white lg:pt-24">
	<div class="container-page">
		<div class="flex flex-col gap-10 lg:flex-row lg:items-end lg:justify-between">
			<p aria-hidden="true" class="font-serif text-[72px] leading-none tracking-[-0.03em] lg:text-[128px]"><?php bloginfo( 'name' ); ?></p>
			<nav aria-label="Footer">
				<ul class="flex flex-col gap-4 font-medium lg:flex-row lg:gap-8">
					<?php foreach ( array_merge( underglow_menu_links( 'footer' ), array( array( 'label' => 'Book', 'url' => '#book' ) ) ) as $link ) : ?>
						<li><a href="<?php echo esc_url( underglow_link( $link['url'] ) ); ?>" class="hover:text-dermis"><?php echo esc_html( $link['label'] ); ?></a></li>
					<?php endforeach; ?>
				</ul>
			</nav>
		</div>
		<div class="mt-14 flex flex-col gap-3 text-[15px] text-surface lg:flex-row lg:justify-between">
			<p>Underglow is a fictional clinic, created as a website design concept. Treatments, prices and times are illustrative.</p>
			<p>Designed and built by <a href="<?php echo esc_url( underglow_case_study_url() ); ?>" class="font-semibold text-white underline underline-offset-2 hover:text-dermis">John Macaday</a></p>
		</div>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
