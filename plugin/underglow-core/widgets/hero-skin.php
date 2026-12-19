<?php
namespace Underglow\Widgets;

use Elementor\Controls_Manager;
use Elementor\Repeater;
use Elementor\Widget_Base;

defined( 'ABSPATH' ) || exit;

class Hero_Skin extends Widget_Base {
	const HEIGHT    = 660;
	const PROBE_END = 612;
	const MARKS     = array(
		'epidermis' => 126,
		'dermis'    => 292,
		'fat'       => 480,
		'muscle'    => 612,
	);

	public function get_name() {
		return 'underglow-hero-skin';
	}

	public function get_title() {
		return 'Skin layers (hero)';
	}

	public function get_icon() {
		return 'eicon-image-before-after';
	}

	public function get_categories() {
		return array( 'underglow' );
	}

	public function get_keywords() {
		return array( 'skin', 'layers', 'hero', 'underglow' );
	}

	protected function register_controls() {
		$this->start_controls_section( 'labels', array( 'label' => 'Layer labels' ) );

		$repeater = new Repeater();
		$repeater->add_control(
			'layer',
			array(
				'label'   => 'Layer',
				'type'    => Controls_Manager::SELECT,
				'options' => UNDERGLOW_LAYERS,
				'default' => 'epidermis',
			)
		);
		$repeater->add_control(
			'label',
			array(
				'label'   => 'Label',
				'type'    => Controls_Manager::TEXT,
				'default' => 'Epidermis: tone and glow',
			)
		);

		$this->add_control(
			'tags',
			array(
				'label'       => 'Labels, from the surface down',
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{{ label }}}',
				'default'     => array(
					array( 'layer' => 'epidermis', 'label' => 'Epidermis: tone and glow' ),
					array( 'layer' => 'dermis', 'label' => 'Dermis: scars and firmness' ),
					array( 'layer' => 'fat', 'label' => 'Fat: volume and shape' ),
					array( 'layer' => 'muscle', 'label' => 'Muscle: lines when you move' ),
				),
			)
		);

		$this->end_controls_section();
	}

	protected function render() {
		$tags  = $this->get_settings_for_display( 'tags' ) ?: array();
		$probe = round( self::PROBE_END / self::HEIGHT * 100, 4 );
		?>
		<div class="ug-hero-skin relative h-[max(460px,calc(100vw*660/1440))]" style="--probe-start:1.5s">
			<?php echo skin_layers( 'hero', true ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			<div class="absolute inset-y-0 left-[40px] md:left-[70%]">
				<span aria-hidden="true" class="hero-probe absolute top-0 left-0 w-0.5 -translate-x-1/2 bg-ink" style="height:<?php echo esc_attr( $probe ); ?>%"></span>
				<ul aria-label="Layers of skin, from the surface down">
					<?php
					foreach ( $tags as $tag ) :
						$mark = self::MARKS[ $tag['layer'] ] ?? null;
						if ( null === $mark ) {
							continue;
						}
						?>
						<li class="absolute left-0 flex items-center" style="top:<?php echo esc_attr( round( $mark / self::HEIGHT * 100, 4 ) ); ?>%;--at:<?php echo esc_attr( round( $mark / self::PROBE_END, 4 ) ); ?>">
							<span aria-hidden="true" class="hero-mark absolute left-0 size-5 -translate-x-1/2 -translate-y-1/2 rounded-full border-[5px] border-ink bg-white"></span>
							<span class="hero-tag absolute left-6 -translate-y-1/2 rounded-control bg-ink px-3.5 py-1.5 text-[15px] leading-5 font-medium whitespace-nowrap text-white"><?php echo esc_html( $tag['label'] ); ?></span>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
		</div>
		<?php
	}
}
