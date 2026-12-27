<?php
/**
 * Numbers band (accent): dark dashboard card of verified figures + ticker.
 *
 * @package HiaDigi
 */

defined( 'ABSPATH' ) || exit;

use Elementor\Controls_Manager;
use Elementor\Repeater;

class HD_Numbers extends HD_Widget {

	public function get_name() {
		return 'hd_numbers';
	}

	public function get_title() {
		return __( 'HiaDigi · Numbers band', 'hiadigi' );
	}

	public function get_icon() {
		return 'eicon-counter';
	}

	protected function register_controls() {
		$this->head_controls();
		$this->start_controls_section( 'd', array( 'label' => __( 'Dashboard', 'hiadigi' ) ) );
		$this->help( 'd_help', __( 'Only publish figures you can verify.', 'hiadigi' ) );
		$this->text( 'dash_left', __( 'Card label (left)', 'hiadigi' ), '' );
		$this->text( 'dash_right', __( 'Card label (right)', 'hiadigi' ), '' );
		$r = new Repeater();
		$r->add_control( 'label', array( 'label' => __( 'Label', 'hiadigi' ), 'type' => Controls_Manager::TEXT ) );
		$r->add_control( 'value', array( 'label' => __( 'Value', 'hiadigi' ), 'type' => Controls_Manager::TEXT ) );
		$r->add_control( 'pill', array( 'label' => __( 'Pill text', 'hiadigi' ), 'type' => Controls_Manager::TEXT ) );
		$r->add_control( 'desc', array( 'label' => __( 'Description', 'hiadigi' ), 'type' => Controls_Manager::TEXTAREA ) );
		$this->repeater( 'stats', __( 'Figures', 'hiadigi' ), $r, array(), '{{{ label }}}' );
		$this->textarea( 'ticker', __( 'Ticker items (one per line, empty = no ticker)', 'hiadigi' ), '' );
		$this->end_controls_section();
		$this->anchor_control();
	}

	protected function render() {
		$s      = $this->get_settings_for_display();
		$stats  = (array) $s['stats'];
		$ticker = array_filter( array_map( 'trim', explode( "\n", (string) $s['ticker'] ) ) );
		$this->open( 'sec sec--numbers', 'accent' );
		echo '<div class="container">';
		$this->render_head( $s, 'dark' );
		if ( $stats ) :
			?>
			<div class="dash" data-theme="dark" data-reveal>
				<?php if ( $s['dash_left'] || $s['dash_right'] ) : ?>
					<div class="dash__head"><p class="mono"><span class="dot dot--signal" aria-hidden="true"></span><?php echo esc_html( $s['dash_left'] ); ?></p><p class="mono"><?php echo esc_html( $s['dash_right'] ); ?></p></div>
				<?php endif; ?>
				<div class="dash__grid" style="--n:<?php echo (int) min( 4, count( $stats ) ); ?>">
					<?php foreach ( $stats as $i => $st ) : ?>
						<?php
						$num    = preg_replace( '/[^0-9.]/', '', (string) $st['value'] );
						$suffix = preg_replace( '/^[0-9.,]+/', '', (string) $st['value'] );
						$is_year = preg_match( '/^(19|20)\d{2}$/', (string) $st['value'] );
						?>
						<div class="dash__cell">
							<p class="mono"><span><?php echo esc_html( hd_num( $i + 1 ) ); ?></span><?php echo esc_html( $st['label'] ); ?></p>
							<p class="dash__value"<?php echo ( $num && ! $is_year ) ? ' data-count="' . esc_attr( $num ) . '" data-suffix="' . esc_attr( $suffix ) . '"' : ''; ?>><?php echo esc_html( $st['value'] ); ?></p>
							<?php if ( $st['pill'] ) : ?>
								<p class="dash__pill"><i aria-hidden="true">▲</i><?php echo esc_html( $st['pill'] ); ?></p>
							<?php endif; ?>
							<?php if ( $st['desc'] ) : ?>
								<p class="dash__desc"><?php echo esc_html( $st['desc'] ); ?></p>
							<?php endif; ?>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
			<?php
		endif;
		echo '</div>';
		if ( $ticker ) {
			echo '<div class="ticker" aria-hidden="true"><div class="ticker__track" style="--dur:' . (int) max( 25, count( $ticker ) * 5 ) . 's">';
			for ( $k = 0; $k < 2; $k++ ) {
				foreach ( $ticker as $t ) {
					echo '<span class="ticker__item">' . esc_html( $t ) . '</span>';
				}
			}
			echo '</div></div>';
		}
		echo '</section>';
	}
}
