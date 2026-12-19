<?php
namespace Underglow\Widgets;

use Elementor\Controls_Manager;
use Elementor\Repeater;
use Elementor\Widget_Base;

defined( 'ABSPATH' ) || exit;

class Booking extends Widget_Base {
	const OPTION = 'flex cursor-pointer items-center justify-center rounded-control border border-hairline bg-white px-2 py-3 text-[15px] font-medium transition-colors duration-150 has-checked:border-2 has-checked:border-epidermis has-checked:bg-tint has-focus-visible:outline-3 has-focus-visible:outline-offset-2 has-focus-visible:outline-epidermis';

	public function get_name() {
		return 'underglow-booking';
	}

	public function get_title() {
		return 'Booking (demo)';
	}

	public function get_icon() {
		return 'eicon-calendar';
	}

	public function get_categories() {
		return array( 'underglow' );
	}

	public function get_script_depends() {
		return array( 'underglow-booking' );
	}

	protected function register_controls() {
		$this->start_controls_section( 'times', array( 'label' => 'Days and times' ) );

		$this->add_control( 'month', array( 'label' => 'Month', 'type' => Controls_Manager::TEXT, 'default' => 'January 2027' ) );

		$repeater = new Repeater();
		$repeater->add_control( 'short', array( 'label' => 'Short', 'type' => Controls_Manager::TEXT, 'default' => 'Tue 12' ) );
		$repeater->add_control( 'long', array( 'label' => 'Day name', 'type' => Controls_Manager::TEXT, 'default' => 'Tuesday' ) );

		$this->add_control(
			'days',
			array(
				'label'       => 'Days',
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{{ short }}}',
				'default'     => array(
					array( 'short' => 'Tue 12', 'long' => 'Tuesday' ),
					array( 'short' => 'Wed 13', 'long' => 'Wednesday' ),
					array( 'short' => 'Thu 14', 'long' => 'Thursday' ),
					array( 'short' => 'Fri 15', 'long' => 'Friday' ),
					array( 'short' => 'Sat 16', 'long' => 'Saturday' ),
				),
			)
		);
		$this->add_control(
			'times_list',
			array(
				'label'       => 'Open times',
				'type'        => Controls_Manager::TEXTAREA,
				'description' => 'One per line.',
				'default'     => "9:00 AM\n10:15 AM\n11:30 AM\n1:45 PM\n3:00 PM\n4:15 PM",
			)
		);
		$this->add_control( 'default_day', array( 'label' => 'Day chosen at first', 'type' => Controls_Manager::NUMBER, 'min' => 1, 'default' => 3 ) );
		$this->add_control( 'default_time', array( 'label' => 'Time chosen at first', 'type' => Controls_Manager::NUMBER, 'min' => 1, 'default' => 2 ) );
		$this->end_controls_section();

		$this->start_controls_section( 'words', array( 'label' => 'Wording' ) );
		$this->add_control( 'times_label', array( 'label' => 'Times label', 'type' => Controls_Manager::TEXT, 'default' => 'Open times' ) );
		$this->add_control( 'button', array( 'label' => 'Button starts with', 'type' => Controls_Manager::TEXT, 'default' => 'Book' ) );
		$this->add_control( 'demo_note', array( 'label' => 'Note under the button', 'type' => Controls_Manager::TEXT, 'default' => 'This is a demo. Nothing is sent or booked.' ) );
		$this->add_control( 'done_title', array( 'label' => 'Confirmation title', 'type' => Controls_Manager::TEXT, 'default' => "You're booked in" ) );
		$this->add_control( 'done_text', array( 'label' => 'Confirmation text', 'type' => Controls_Manager::TEXTAREA, 'default' => "Bring a list of any medications you take. We'll do the rest together." ) );
		$this->add_control( 'change', array( 'label' => 'Change button', 'type' => Controls_Manager::TEXT, 'default' => 'Change the time' ) );
		$this->end_controls_section();
	}

	protected function render() {
		$s     = $this->get_settings_for_display();
		$days  = $s['days'] ?: array();
		$times = array_values( array_filter( array_map( 'trim', explode( "\n", (string) $s['times_list'] ) ) ) );
		if ( ! $days || ! $times ) {
			return;
		}

		$day_index  = min( count( $days ), max( 1, (int) $s['default_day'] ) ) - 1;
		$time_index = min( count( $times ), max( 1, (int) $s['default_time'] ) ) - 1;
		$slot       = $days[ $day_index ]['long'] . ' at ' . $times[ $time_index ];
		$id         = 'ug-book-' . $this->get_id();
		?>
		<div class="ug-booking rounded-card border border-hairline bg-white p-6 lg:p-9" data-booking data-prefix="<?php echo esc_attr( $s['button'] ); ?>">
			<div data-done hidden>
				<span aria-hidden="true" class="block size-5 rounded-full border-[5px] border-epidermis bg-white"></span>
				<h3 tabindex="-1" class="mt-5 text-[40px] leading-tight outline-none lg:text-[48px]"><?php echo esc_html( $s['done_title'] ); ?></h3>
				<p data-slot class="mt-2 font-serif text-row text-epidermis"><?php echo esc_html( $slot ); ?></p>
				<p class="mt-4 max-w-[400px] text-soft"><?php echo esc_html( $s['done_text'] ); ?></p>
				<button type="button" data-change class="<?php echo esc_attr( button_class( 'quiet', 'mt-6' ) ); ?>"><?php echo esc_html( $s['change'] ); ?></button>
			</div>

			<form data-form>
				<fieldset>
					<legend class="text-[15px] font-semibold"><?php echo esc_html( $s['month'] ); ?></legend>
					<div class="mt-3 grid grid-cols-3 gap-2 sm:grid-cols-5">
						<?php foreach ( $days as $i => $day ) : ?>
							<label class="<?php echo esc_attr( self::OPTION ); ?>">
								<input type="radio" name="<?php echo esc_attr( $id ); ?>-day" value="<?php echo esc_attr( $day['long'] ); ?>" class="sr-only" <?php checked( $day_index, $i ); ?>>
								<span aria-hidden="true"><?php echo esc_html( $day['short'] ); ?></span>
								<span class="sr-only"><?php echo esc_html( trim( $day['long'] . ' ' . ( explode( ' ', $day['short'] )[1] ?? '' ) . ' ' . $s['month'] ) ); ?></span>
							</label>
						<?php endforeach; ?>
					</div>
				</fieldset>

				<fieldset class="mt-6">
					<legend class="text-[15px] font-semibold"><?php echo esc_html( $s['times_label'] ); ?></legend>
					<div class="mt-3 grid grid-cols-2 gap-2 sm:grid-cols-3">
						<?php foreach ( $times as $i => $time ) : ?>
							<label class="<?php echo esc_attr( self::OPTION ); ?>">
								<input type="radio" name="<?php echo esc_attr( $id ); ?>-time" value="<?php echo esc_attr( $time ); ?>" class="sr-only" <?php checked( $time_index, $i ); ?>>
								<?php echo esc_html( $time ); ?>
							</label>
						<?php endforeach; ?>
					</div>
				</fieldset>

				<button type="submit" data-submit class="<?php echo esc_attr( button_class( 'primary', 'mt-6 w-full' ) ); ?>"><?php echo esc_html( $s['button'] . ' ' . $slot ); ?></button>
				<p class="mt-3 text-center text-[14px] text-soft"><?php echo esc_html( $s['demo_note'] ); ?></p>
			</form>
		</div>
		<?php
	}
}
