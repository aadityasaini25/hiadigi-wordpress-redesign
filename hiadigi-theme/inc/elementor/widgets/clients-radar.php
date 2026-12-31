<?php
/**
 * Clients radar: heading on the left, animated radar of client names on the right.
 *
 * @package HiaDigi
 */

defined( 'ABSPATH' ) || exit;

use Elementor\Controls_Manager;
use Elementor\Repeater;

class HD_Clients_Radar extends HD_Widget {

	public function get_name() {
		return 'hd_clients_radar';
	}

	public function get_title() {
		return __( 'HiaDigi · Clients radar', 'hiadigi' );
	}

	public function get_icon() {
		return 'eicon-circle-o';
	}

	protected function register_controls() {
		$this->start_controls_section( 'c', array( 'label' => __( 'Content', 'hiadigi' ) ) );
		$this->text( 'chip', __( 'Label', 'hiadigi' ), '' );
		$this->textarea( 'title', __( 'Heading', 'hiadigi' ), '' );
		$this->textarea( 'text', __( 'Text', 'hiadigi' ), '' );
		$this->textarea( 'meta', __( 'Facts (one per line)', 'hiadigi' ), '' );
		$this->text( 'ping_label', __( 'Live line label', 'hiadigi' ), __( 'Latest', 'hiadigi' ) );
		$this->end_controls_section();

		$this->start_controls_section( 'r', array( 'label' => __( 'Radar', 'hiadigi' ) ) );
		$this->text( 'rings', __( 'Ring labels, inner → outer (comma separated)', 'hiadigi' ), 'Local, Regional, National, Global' );
		$r = new Repeater();
		$r->add_control( 'name', array( 'label' => __( 'Client', 'hiadigi' ), 'type' => Controls_Manager::TEXT ) );
		$r->add_control( 'tag', array( 'label' => __( 'Tag (e.g. service or country)', 'hiadigi' ), 'type' => Controls_Manager::TEXT ) );
		$r->add_control( 'ring', array( 'label' => __( 'Ring (1 = inner … 4 = outer)', 'hiadigi' ), 'type' => Controls_Manager::NUMBER, 'min' => 1, 'max' => 4, 'default' => 2 ) );
		$r->add_control( 'angle', array( 'label' => __( 'Angle (0–359°, 0 = top)', 'hiadigi' ), 'type' => Controls_Manager::NUMBER, 'min' => 0, 'max' => 359, 'default' => 45 ) );
		$r->add_control( 'mono', array( 'label' => __( 'Mono label style', 'hiadigi' ), 'type' => Controls_Manager::SWITCHER, 'return_value' => 'yes' ) );
		$this->repeater( 'points', __( 'Clients', 'hiadigi' ), $r, array(), '{{{ name }}}' );
		$this->end_controls_section();
		$this->anchor_control();
	}

	protected function render() {
		$s     = $this->get_settings_for_display();
		$rings = array_values( array_filter( array_map( 'trim', explode( ',', (string) $s['rings'] ) ) ) );
		$meta  = array_filter( array_map( 'trim', explode( "\n", (string) $s['meta'] ) ) );
		$pts   = (array) $s['points'];
		$this->open( 'sec sec--radar', 'light' );
		?>
		<div class="container radar">
			<div class="radar__text">
				<?php echo hd_chip( $s['chip'] ); // phpcs:ignore ?>
				<h2 class="h2" data-reveal><?php echo hd_hl( $s['title'] ); // phpcs:ignore ?></h2>
				<?php if ( $s['text'] ) : ?>
					<p class="body" data-reveal style="--d:.1s"><?php echo esc_html( $s['text'] ); ?></p>
				<?php endif; ?>
				<ul class="radar__meta mono" data-reveal style="--d:.2s">
					<?php foreach ( $meta as $m ) : ?>
						<li><?php echo esc_html( $m ); ?></li>
					<?php endforeach; ?>
					<?php if ( $pts ) : ?>
						<li><span class="ring" aria-hidden="true"></span><span class="muted"><?php echo esc_html( $s['ping_label'] ); ?></span> <span data-radar-ping><?php echo esc_html( $pts[0]['name'] . ( $pts[0]['tag'] ? ' · ' . $pts[0]['tag'] : '' ) ); ?></span></li>
					<?php endif; ?>
				</ul>
			</div>

			<div class="radar__viz" data-radar data-reveal="scale">
				<svg class="radar__svg" viewBox="0 0 500 500" aria-hidden="true">
					<?php
					$c = 250;
					$R = 192; // outer radius = 38.5% of 500 → matches .radar__disc inset 11.5%.
					for ( $i = 1; $i <= 4; $i++ ) {
						printf( '<circle cx="%1$d" cy="%1$d" r="%2$.1f" fill="none" stroke="currentColor" stroke-opacity="%3$s" stroke-width="1"/>', $c, $R * $i / 4, 4 === $i ? '.55' : '.28' );
					}
					echo '<line x1="' . ( $c - $R - 20 ) . '" y1="250" x2="' . ( $c + $R + 20 ) . '" y2="250" stroke="currentColor" stroke-opacity=".35"/>';
					echo '<line x1="250" y1="' . ( $c - $R - 20 ) . '" x2="250" y2="' . ( $c + $R + 20 ) . '" stroke="currentColor" stroke-opacity=".35"/>';
					for ( $a = 0; $a < 360; $a += 10 ) {
						$len = 0 === $a % 30 ? 10 : 5;
						$rad = deg2rad( $a - 90 );
						printf( '<line x1="%.1f" y1="%.1f" x2="%.1f" y2="%.1f" stroke="currentColor" stroke-opacity=".5"/>', $c + cos( $rad ) * $R, $c + sin( $rad ) * $R, $c + cos( $rad ) * ( $R + $len ), $c + sin( $rad ) * ( $R + $len ) );
					}
					foreach ( array( 0 => array( 250, 34 ), 90 => array( 478, 254 ), 180 => array( 250, 478 ), 270 => array( 22, 254 ) ) as $deg => $p ) {
						printf( '<text x="%d" y="%d" text-anchor="middle">%03d°</text>', $p[0], $p[1], $deg );
					}
					foreach ( $rings as $i => $label ) {
						$rr = $R * ( $i + 1 ) / 4;
						printf( '<text x="%.1f" y="%.1f" text-anchor="start">%s</text>', $c + 7, $c - $rr - 5, esc_html( strtoupper( $label ) ) ); // along the top axis
					}
					?>
				</svg>
				<div class="radar__disc"><div class="radar__sweep"></div></div>
				<span class="radar__core" aria-hidden="true"></span>
				<ul class="radar__pts">
					<?php
					foreach ( $pts as $p ) {
						$ring  = max( 1, min( 4, (float) $p['ring'] ) ); // decimals allowed (e.g. 1.35 sits between the two India rings)
						$ang   = fmod( (float) $p['angle'], 360 );
						$r     = 50 * ( $ring - .45 ) / 4;
						$rad   = deg2rad( $ang - 90 );
						$x     = 50 + cos( $rad ) * $r;
						$y     = 50 + sin( $rad ) * $r;
						$left  = $ang > 180 ? ' radar__pt--left' : '';
						$mono  = 'yes' === ( $p['mono'] ?? '' ) ? ' radar__pt--mono' : '';
						printf(
							'<li class="radar__pt%s%s" style="--x:%.2f%%;--y:%.2f%%" data-angle="%.1f" data-ping="%s"><span class="radar__dot" aria-hidden="true"></span><span class="radar__name">%s</span>%s</li>',
							esc_attr( $left ),
							esc_attr( $mono ),
							$x,
							$y,
							$ang,
							esc_attr( $p['name'] . ( $p['tag'] ? ' · ' . $p['tag'] : '' ) ),
							esc_html( $p['name'] ),
							$p['tag'] ? '<span class="radar__tag">' . esc_html( $p['tag'] ) . '</span>' : ''
						);
					}
					?>
				</ul>
			</div>
		</div>
		</section>
		<?php
	}
}
