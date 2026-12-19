<?php
namespace Underglow\Widgets;

use Elementor\Controls_Manager;
use Elementor\Widget_Base;

defined( 'ABSPATH' ) || exit;

class Prices extends Widget_Base {
	const LAYER_STYLE = array(
		'epidermis' => 'bg-epidermis text-white',
		'dermis'    => 'bg-dermis text-ink',
		'fat'       => 'bg-fat text-ink',
		'muscle'    => 'bg-muscle text-white',
	);

	public function get_name() {
		return 'underglow-prices';
	}

	public function get_title() {
		return 'Price list';
	}

	public function get_icon() {
		return 'eicon-price-list';
	}

	public function get_categories() {
		return array( 'underglow' );
	}

	protected function register_controls() {
		$this->start_controls_section( 'content', array( 'label' => 'Content' ) );
		$this->add_control(
			'source',
			array(
				'type'            => Controls_Manager::RAW_HTML,
				'raw'             => sprintf(
					'Prices come from <a href="%s" target="_blank">Treatments</a>, grouped by skin layer. Change a price there and it updates here and in the finder.',
					esc_url( admin_url( 'edit.php?post_type=treatment' ) )
				),
				'content_classes' => 'elementor-descriptor',
			)
		);
		$this->add_control( 'minutes_label', array( 'label' => 'After the minutes', 'type' => Controls_Manager::TEXT, 'default' => 'minutes' ) );
		$this->end_controls_section();
	}

	protected function render() {
		$minutes = $this->get_settings_for_display( 'minutes_label' );
		$groups  = array();
		foreach ( underglow_treatments() as $treatment ) {
			$groups[ $treatment['layer'] ][] = $treatment;
		}
		if ( ! $groups ) {
			return;
		}
		$first = array_key_first( $groups );
		?>
		<ul class="overflow-hidden rounded-card border border-hairline bg-white">
			<?php foreach ( $groups as $layer => $items ) : ?>
				<li class="lg:grid lg:grid-cols-[180px_1fr]" aria-labelledby="price-layer-<?php echo esc_attr( $layer ); ?>">
					<h3 id="price-layer-<?php echo esc_attr( $layer ); ?>" class="px-6 py-3 font-sans text-[15px] font-semibold tracking-normal lg:px-7 lg:py-11 <?php echo esc_attr( self::LAYER_STYLE[ $layer ] ); ?>"><?php echo esc_html( UNDERGLOW_LAYERS[ $layer ] ); ?></h3>
					<ul class="px-6 lg:px-9">
						<?php foreach ( $items as $index => $treatment ) : ?>
							<li class="grid grid-cols-[1fr_auto] gap-x-6 gap-y-1 py-5 lg:grid-cols-[1.25fr_1.4fr_0.7fr_0.5fr] lg:items-center lg:py-7<?php echo $index > 0 ? ' border-t border-hairline' : ''; ?><?php echo 0 === $index && $layer !== $first ? ' lg:border-t lg:border-hairline' : ''; ?>">
								<p class="font-serif text-row"><?php echo esc_html( $treatment['name'] ); ?></p>
								<p class="order-3 text-[15px] text-soft lg:order-none lg:text-base"><?php echo esc_html( $treatment['concern'] ); ?></p>
								<p class="order-4 text-right text-[15px] text-soft lg:order-none lg:text-left lg:text-base"><?php echo esc_html( $treatment['minutes'] . ' ' . $minutes ); ?></p>
								<p class="order-2 text-right font-semibold lg:order-none"><?php echo esc_html( underglow_price( $treatment ) ); ?></p>
							</li>
						<?php endforeach; ?>
					</ul>
				</li>
			<?php endforeach; ?>
		</ul>
		<?php
	}
}
