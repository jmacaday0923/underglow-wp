<?php
namespace Underglow\Widgets;

use Elementor\Controls_Manager;
use Elementor\Repeater;
use Elementor\Widget_Base;

defined( 'ABSPATH' ) || exit;

class Visit_Steps extends Widget_Base {
	const BAR_STYLE = array( 'bg-surface text-ink', 'bg-dermis text-ink', 'bg-epidermis text-white', 'bg-muscle text-white' );

	public function get_name() {
		return 'underglow-visit-steps';
	}

	public function get_title() {
		return 'Visit timeline';
	}

	public function get_icon() {
		return 'eicon-time-line';
	}

	public function get_categories() {
		return array( 'underglow' );
	}

	protected function register_controls() {
		$this->start_controls_section( 'content', array( 'label' => 'Steps' ) );

		$repeater = new Repeater();
		$repeater->add_control( 'minutes', array( 'label' => 'Minutes', 'type' => Controls_Manager::NUMBER, 'min' => 1, 'default' => 10 ) );
		$repeater->add_control( 'title', array( 'label' => 'Title', 'type' => Controls_Manager::TEXT, 'default' => 'Talk' ) );
		$repeater->add_control( 'text', array( 'label' => 'Text', 'type' => Controls_Manager::TEXTAREA, 'default' => '' ) );

		$this->add_control(
			'steps',
			array(
				'label'       => 'Steps',
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{{ minutes }}} min: {{{ title }}}',
				'description' => 'Each bar is as wide as its minutes. Up to four steps.',
				'max_items'   => 4,
				'default'     => array(
					array( 'minutes' => 10, 'title' => 'Talk', 'text' => "Your history, your medications and what you've already tried." ),
					array( 'minutes' => 15, 'title' => 'Look', 'text' => 'We photograph your skin in normal and UV light, then go through it with you.' ),
					array( 'minutes' => 20, 'title' => 'Plan', 'text' => 'You leave with a written plan, the prices and what happens if you do nothing.' ),
				),
			)
		);

		$this->end_controls_section();
	}

	protected function render() {
		$steps = array_slice( $this->get_settings_for_display( 'steps' ) ?: array(), 0, 4 );
		if ( ! $steps ) {
			return;
		}
		$columns = implode( ' ', array_map( fn( $step ) => max( 1, (int) $step['minutes'] ) . 'fr', $steps ) );
		?>
		<ol class="grid gap-4 lg:grid-cols-(--steps) lg:gap-0" style="--steps:<?php echo esc_attr( $columns ); ?>">
			<?php foreach ( $steps as $index => $step ) : ?>
				<li class="grid grid-cols-[100px_1fr] gap-5 lg:block">
					<p class="flex min-h-(--bar) items-start px-4 py-4 font-serif text-[22px] leading-tight whitespace-nowrap lg:h-24 lg:min-h-0 lg:items-center lg:px-6 lg:text-row <?php echo esc_attr( self::BAR_STYLE[ $index ] ); ?>" style="--bar:<?php echo esc_attr( max( 1, (int) $step['minutes'] ) * 7 ); ?>px"><?php echo esc_html( (int) $step['minutes'] . ' min' ); ?></p>
					<div class="lg:mt-7 lg:pr-10">
						<h3 class="text-row"><?php echo esc_html( $step['title'] ); ?></h3>
						<p class="mt-2 text-[15px] text-soft"><?php echo esc_html( $step['text'] ); ?></p>
					</div>
				</li>
			<?php endforeach; ?>
		</ol>
		<?php
	}
}
