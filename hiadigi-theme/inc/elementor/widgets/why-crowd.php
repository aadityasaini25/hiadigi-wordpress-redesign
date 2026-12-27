<?php
/**
 * "Why us": split heading + animated audience panel (canvas particles).
 *
 * @package HiaDigi
 */

defined( 'ABSPATH' ) || exit;

use Elementor\Controls_Manager;
use Elementor\Repeater;

class HD_Why_Crowd extends HD_Widget {

	public function get_name() {
		return 'hd_why_crowd';
	}

	public function get_title() {
		return __( 'HiaDigi · Why us (audience panel)', 'hiadigi' );
	}

	public function get_icon() {
		return 'eicon-person';
	}

	protected function register_controls() {
		$this->head_controls();
		$this->start_controls_section( 'facts_s', array( 'label' => __( 'Facts', 'hiadigi' ) ) );
		$this->textarea( 'facts', __( 'Facts (one per line)', 'hiadigi' ), '' );
		$this->end_controls_section();

		$this->start_controls_section( 'p', array( 'label' => __( 'Audience panel', 'hiadigi' ) ) );
		$this->toggle( 'show_panel', __( 'Show panel', 'hiadigi' ) );
		$this->text( 'count_label', __( 'Top label', 'hiadigi' ), '' );
		$this->text( 'big_small', __( 'Big text: first line', 'hiadigi' ), '' );
		$this->text( 'big', __( 'Big text: accent line', 'hiadigi' ), '' );
		$this->text( 'big_sub', __( 'Big text: last line', 'hiadigi' ), '' );
		$r = new Repeater();
		$r->add_control( 'tag', array( 'label' => __( 'Tag', 'hiadigi' ), 'type' => Controls_Manager::TEXT ) );
		$r->add_control( 'text', array( 'label' => __( 'Text', 'hiadigi' ), 'type' => Controls_Manager::TEXT ) );
		$this->repeater( 'groups', __( 'Audience groups (max 3)', 'hiadigi' ), $r, array(), '{{{ tag }}}' );
		$this->end_controls_section();
		$this->anchor_control();
	}

	protected function render() {
		$s     = $this->get_settings_for_display();
		$facts = array_filter( array_map( 'trim', explode( "\n", (string) $s['facts'] ) ) );
		$extra = '';
		if ( $facts ) {
			$extra = '<ul class="shead__facts mono">';
			foreach ( $facts as $f ) {
				$extra .= '<li>' . esc_html( $f ) . '</li>';
			}
			$extra .= '</ul>';
		}
		$pos = array( array( 30, 58 ), array( 52, 16 ), array( 74, 64 ) );
		$this->open( 'sec sec--why', 'light' );
		echo '<div class="container">';
		$this->render_head( $s, 'ghost', $extra );
		if ( 'yes' === $s['show_panel'] ) :
			?>
			<div class="crowd" data-crowd data-theme="dark" data-reveal="fade">
				<canvas class="crowd__canvas" aria-hidden="true"></canvas>
				<?php if ( $s['count_label'] ) : ?>
					<p class="crowd__count mono"><span class="ring" aria-hidden="true"></span><?php echo esc_html( $s['count_label'] ); ?></p>
				<?php endif; ?>
				<?php foreach ( array_slice( (array) $s['groups'], 0, 3 ) as $i => $g ) : ?>
					<div class="crowd__group" style="--x:<?php echo (int) $pos[ $i ][0]; ?>%;--y:<?php echo (int) $pos[ $i ][1]; ?>%" data-group="<?php echo (int) $i; ?>">
						<span class="tag tag--accent"><?php echo esc_html( $g['tag'] ); ?></span>
						<?php if ( $g['text'] ) : ?>
							<p><?php echo esc_html( $g['text'] ); ?></p>
						<?php endif; ?>
					</div>
				<?php endforeach; ?>
				<p class="crowd__big">
					<?php if ( $s['big_small'] ) : ?><span class="crowd__big-sm"><?php echo esc_html( $s['big_small'] ); ?></span><?php endif; ?>
					<?php if ( $s['big'] ) : ?><span class="crowd__big-lg"><?php echo esc_html( $s['big'] ); ?></span><?php endif; ?>
					<?php if ( $s['big_sub'] ) : ?><span class="crowd__big-sm"><?php echo esc_html( $s['big_sub'] ); ?></span><?php endif; ?>
				</p>
			</div>
			<?php
		endif;
		echo '</div></section>';
	}
}
