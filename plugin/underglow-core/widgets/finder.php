<?php
namespace Underglow\Widgets;

use Elementor\Controls_Manager;
use Elementor\Widget_Base;

defined( 'ABSPATH' ) || exit;

class Finder extends Widget_Base {
	// Where the probe stops in each layer, in the 680-tall illustration.
	const DEPTH = array(
		'epidermis' => 116,
		'dermis'    => 270,
		'fat'       => 500,
		'muscle'    => 640,
	);

	public function get_name() {
		return 'underglow-finder';
	}

	public function get_title() {
		return 'Treatment finder';
	}

	public function get_icon() {
		return 'eicon-radio';
	}

	public function get_categories() {
		return array( 'underglow' );
	}

	public function get_script_depends() {
		return array( 'underglow-finder' );
	}

	protected function register_controls() {
		$this->start_controls_section( 'content', array( 'label' => 'Content' ) );

		$this->add_control(
			'source',
			array(
				'type' => Controls_Manager::RAW_HTML,
				'raw'  => sprintf(
					'The concerns and details come from <a href="%s" target="_blank">Treatments</a>. Fill in the finder fields on a treatment to show it here.',
					esc_url( admin_url( 'edit.php?post_type=treatment' ) )
				),
				'content_classes' => 'elementor-descriptor',
			)
		);
		$this->add_control( 'question', array( 'label' => 'Question', 'type' => Controls_Manager::TEXT, 'default' => 'What would you like to change?' ) );
		$this->add_control( 'button_text', array( 'label' => 'Button text', 'type' => Controls_Manager::TEXT, 'default' => 'Book a consultation' ) );
		$this->add_control(
			'button_link',
			array(
				'label'   => 'Button link',
				'type'    => Controls_Manager::URL,
				'default' => array( 'url' => '#book' ),
			)
		);
		$this->add_control(
			'note',
			array(
				'label'   => 'Note',
				'type'    => Controls_Manager::TEXTAREA,
				'default' => 'Illustration is not to scale. A clinician confirms what suits your skin.',
			)
		);

		$this->end_controls_section();
	}

	private function options() {
		$items = array_values( array_filter( underglow_treatments(), fn( $t ) => $t['finder'] ) );
		usort( $items, fn( $a, $b ) => $a['finder']['order'] <=> $b['finder']['order'] );

		return array_map(
			fn( $t ) => array(
				'slug'    => $t['slug'],
				'name'    => $t['name'],
				'concern' => $t['finder']['concern'],
				'layer'   => $t['layer'],
				'summary' => $t['finder']['summary'],
				'depth'   => $t['finder']['depth'],
				'top'     => round( self::DEPTH[ $t['layer'] ] / 680 * 100, 4 ) . '%',
				'details' => array(
					array( 'In the clinic', $t['minutes'] . ' minutes' ),
					array( 'Afterward', $t['finder']['downtime'] ),
					array( $t['finder']['course_label'], $t['finder']['course_value'] ),
					array( 'Per visit', underglow_price( $t ) ),
				),
			),
			$items
		);
	}

	protected function render() {
		$s       = $this->get_settings_for_display();
		$options = $this->options();

		if ( ! $options ) {
			if ( \Elementor\Plugin::$instance->editor->is_edit_mode() ) {
				echo '<p>No treatments have finder fields yet.</p>';
			}
			return;
		}

		$active = $options[0];
		$id     = 'ug-finder-' . $this->get_id();
		$link   = $s['button_link']['url'] ?? '#book';
		?>
		<div class="ug-finder grid overflow-hidden rounded-card border border-hairline bg-white lg:grid-cols-[minmax(0,0.86fr)_minmax(0,1fr)_minmax(0,0.72fr)]" data-finder>
			<script type="application/json" data-finder-options><?php echo wp_json_encode( $options, JSON_HEX_TAG | JSON_HEX_AMP ); ?></script>
			<fieldset class="order-2 flex flex-col p-6 lg:order-1 lg:p-9">
				<legend class="sr-only"><?php echo esc_html( $s['question'] ); ?></legend>
				<p aria-hidden="true" class="max-w-[300px] font-serif text-card"><?php echo esc_html( $s['question'] ); ?></p>
				<div class="mt-6 lg:mt-auto">
					<?php foreach ( $options as $i => $option ) : ?>
						<label class="group flex cursor-pointer items-center gap-3.5 border-t border-hairline py-5 has-focus-visible:outline-3 has-focus-visible:outline-epidermis">
							<input type="radio" name="<?php echo esc_attr( $id ); ?>" value="<?php echo esc_attr( $option['slug'] ); ?>" class="sr-only" <?php checked( 0, $i ); ?>>
							<span aria-hidden="true" data-dot="<?php echo esc_attr( $option['layer'] ); ?>" class="ug-dot size-4 shrink-0 rounded-full transition-colors duration-150"></span>
							<span class="font-serif text-row transition-colors duration-150 text-soft group-hover:text-ink group-has-checked:text-ink"><?php echo esc_html( $option['concern'] ); ?></span>
						</label>
					<?php endforeach; ?>
				</div>
			</fieldset>

			<div data-active="<?php echo esc_attr( $active['layer'] ); ?>" class="finder-skin relative order-1 aspect-520/680 overflow-hidden lg:order-2 lg:aspect-auto lg:min-h-[680px]">
				<?php echo skin_layers( 'finder', false, true ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				<div class="absolute inset-y-0 left-[30%]">
					<span aria-hidden="true" data-probe class="finder-move absolute top-0 left-0 w-0.5 -translate-x-1/2 bg-ink" style="height:<?php echo esc_attr( $active['top'] ); ?>"></span>
					<span data-mark class="finder-move absolute left-0 flex items-center" style="top:<?php echo esc_attr( $active['top'] ); ?>">
						<span aria-hidden="true" class="absolute left-0 size-5 -translate-x-1/2 -translate-y-1/2 rounded-full border-[5px] border-ink bg-white"></span>
						<span data-depth class="absolute left-6 -translate-y-1/2 rounded-control bg-ink px-3.5 py-1.5 text-[15px] leading-5 font-medium whitespace-nowrap text-white"><?php echo esc_html( $active['depth'] ); ?></span>
					</span>
				</div>
			</div>

			<div aria-live="polite" class="order-3 flex flex-col border-t border-hairline p-6 lg:border-t-0 lg:p-9">
				<h3 data-name class="text-card"><?php echo esc_html( $active['name'] ); ?></h3>
				<p data-summary class="mt-4 text-soft"><?php echo esc_html( $active['summary'] ); ?></p>
				<dl data-details class="mt-6 border-b border-hairline">
					<?php foreach ( $active['details'] as $detail ) : ?>
						<div class="flex justify-between gap-4 border-t border-hairline py-3">
							<dt class="text-[15px] text-soft"><?php echo esc_html( $detail[0] ); ?></dt>
							<dd class="text-right text-[15px] font-medium"><?php echo esc_html( $detail[1] ); ?></dd>
						</div>
					<?php endforeach; ?>
				</dl>
				<div class="mt-8 lg:mt-auto lg:pt-8">
					<a href="<?php echo esc_url( $link ); ?>" class="<?php echo esc_attr( button_class( 'primary', 'w-full' ) ); ?>"><?php echo esc_html( $s['button_text'] ); ?></a>
					<p class="mt-4 text-[14px] leading-5 text-soft"><?php echo esc_html( $s['note'] ); ?></p>
				</div>
			</div>
		</div>
		<?php
	}
}
