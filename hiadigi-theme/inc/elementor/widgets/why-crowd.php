<?php
/**
 * "Why us": split heading + presence globe (canvas). Markets, office and client
 * countries are editable; the globe spins to each market in turn.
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
		return __( 'HiaDigi · Why us (presence globe)', 'hiadigi' );
	}

	public function get_icon() {
		return 'eicon-globe';
	}

	/** Real markets with their location pages. */
	public static function default_markets(): array {
		return array(
			array( 'name' => 'India', 'lat' => '28.61', 'lng' => '77.21', 'places' => "Delhi | /delhi/" ),
			array( 'name' => 'Singapore', 'lat' => '1.35', 'lng' => '103.82', 'places' => "Tampines | /tampines/\nBukit Batok | /bukit-batoks/\nJurong East | /jurong-east/\nWoodlands | /woodlands/\nAng Mo Kio | /ang-mo-kio/" ),
			array( 'name' => 'UAE', 'lat' => '25.20', 'lng' => '55.27', 'places' => "Dubai | /dubai/\nAbu Dhabi | /abu-dhabi/\nSharjah | /sharjah/\nAjman | /ajman/\nAl Ain | /al-ain/" ),
			array( 'name' => 'Australia', 'lat' => '-33.87', 'lng' => '151.21', 'places' => "Sydney | /sydney/\nMelbourne | /melbourne/\nBrisbane | /brisbane/\nAdelaide | /adelaide/\nPerth | /perth/" ),
			array( 'name' => 'Malaysia', 'lat' => '3.14', 'lng' => '101.69', 'places' => '' ),
			array( 'name' => 'China', 'lat' => '39.90', 'lng' => '116.40', 'places' => '' ),
			array( 'name' => 'USA', 'lat' => '40.71', 'lng' => '-74.01', 'places' => '' ),
		);
	}

	protected function register_controls() {
		$this->head_controls();
		$this->start_controls_section( 'facts_s', array( 'label' => __( 'Facts', 'hiadigi' ) ) );
		$this->textarea( 'facts', __( 'Facts (one per line)', 'hiadigi' ), '' );
		$this->end_controls_section();

		$this->start_controls_section( 'g', array( 'label' => __( 'Presence globe', 'hiadigi' ) ) );
		$this->toggle( 'show_panel', __( 'Show panel', 'hiadigi' ) );
		$this->text( 'g_label', __( 'Top label', 'hiadigi' ), __( 'Our presence', 'hiadigi' ) );
		$this->text( 'g_big', __( 'Big text ({count} = number of markets)', 'hiadigi' ), __( '{count} countries', 'hiadigi' ) );
		$this->textarea( 'g_sub', __( 'Text under the big text', 'hiadigi' ), __( 'One team in New Delhi, working with businesses in India, Singapore, the UAE, Australia, Malaysia, China and the USA.', 'hiadigi' ) );
		$this->text( 'g_hq', __( 'Office label', 'hiadigi' ), __( 'New Delhi · Office', 'hiadigi' ) );
		$this->text( 'g_hq_lat', __( 'Office latitude', 'hiadigi' ), '28.61' );
		$this->text( 'g_hq_lng', __( 'Office longitude', 'hiadigi' ), '77.21' );
		$r = new Repeater();
		$r->add_control( 'name', array( 'label' => __( 'Country', 'hiadigi' ), 'type' => Controls_Manager::TEXT ) );
		$r->add_control( 'lat', array( 'label' => __( 'Latitude', 'hiadigi' ), 'type' => Controls_Manager::TEXT ) );
		$r->add_control( 'lng', array( 'label' => __( 'Longitude', 'hiadigi' ), 'type' => Controls_Manager::TEXT ) );
		$r->add_control( 'places', array( 'label' => __( 'Places ("Name | /link/", one per line)', 'hiadigi' ), 'type' => Controls_Manager::TEXTAREA ) );
		$this->repeater( 'g_markets', __( 'Markets (pins with an arc from the office)', 'hiadigi' ), $r, self::default_markets(), '{{{ name }}}' );
		$this->textarea( 'g_projects', __( 'Client project countries ("Country | lat | lng", one per line)', 'hiadigi' ), "Canada | 43.65 | -79.38\nNorway | 59.91 | 10.75" );
		$this->text( 'g_projects_label', __( 'Legend: client projects', 'hiadigi' ), __( 'Client projects', 'hiadigi' ) );
		$this->text( 'g_markets_label', __( 'Legend: markets', 'hiadigi' ), __( 'Markets we serve', 'hiadigi' ) );
		$this->end_controls_section();
		$this->anchor_control();
	}

	/** "Name | /link/" lines → [ [name, url], … ]. */
	private function places( string $raw ): array {
		$out = array();
		foreach ( array_filter( array_map( 'trim', explode( "\n", $raw ) ) ) as $line ) {
			$p     = array_map( 'trim', explode( '|', $line, 2 ) );
			$url   = $p[1] ?? '';
			$out[] = array( $p[0], '' !== $url && '/' === $url[0] ? home_url( $url ) : $url );
		}
		return $out;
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
		$this->open( 'sec sec--why', 'light' );
		echo '<div class="container">';
		$this->render_head( $s, 'ghost', $extra );
		if ( 'yes' === $s['show_panel'] ) :
			$markets = array_values(
				array_filter(
					(array) ( $s['g_markets'] ?? array() ),
					static function ( $m ) {
						return '' !== trim( (string) ( $m['name'] ?? '' ) ) && is_numeric( $m['lat'] ?? '' ) && is_numeric( $m['lng'] ?? '' );
					}
				)
			);
			$projects = array();
			foreach ( array_filter( array_map( 'trim', explode( "\n", (string) ( $s['g_projects'] ?? '' ) ) ) ) as $line ) {
				$p = array_map( 'trim', explode( '|', $line ) );
				if ( 3 === count( $p ) && is_numeric( $p[1] ) && is_numeric( $p[2] ) ) {
					$projects[] = array( 'name' => $p[0], 'lat' => (float) $p[1], 'lng' => (float) $p[2] );
				}
			}
			$config = array(
				'hq'       => array( 'name' => (string) $s['g_hq'], 'lat' => (float) $s['g_hq_lat'], 'lng' => (float) $s['g_hq_lng'] ),
				'markets'  => array_map(
					static function ( $m ) {
						return array( 'name' => $m['name'], 'lat' => (float) $m['lat'], 'lng' => (float) $m['lng'] );
					},
					$markets
				),
				'projects' => $projects,
			);
			$big = str_replace( '{count}', (string) count( $markets ), (string) $s['g_big'] );
			?>
			<div class="globe" data-globe="<?php echo esc_attr( wp_json_encode( $config ) ); ?>" data-theme="dark" data-reveal="fade">
				<div class="globe__text">
					<?php if ( $s['g_label'] ) : ?>
						<p class="globe__label mono"><span class="ring" aria-hidden="true"></span><?php echo esc_html( $s['g_label'] ); ?></p>
					<?php endif; ?>
					<p class="globe__big">
						<?php if ( $big ) : ?><span class="globe__big-lg"><?php echo esc_html( $big ); ?></span><?php endif; ?>
						<?php if ( $s['g_sub'] ) : ?><span class="globe__big-sm"><?php echo esc_html( $s['g_sub'] ); ?></span><?php endif; ?>
					</p>
					<?php if ( $markets ) : ?>
						<ul class="globe__list">
							<?php foreach ( $markets as $i => $m ) : ?>
								<li class="globe__mkt<?php echo 0 === $i ? ' is-active' : ''; ?>" data-mkt="<?php echo (int) $i; ?>">
									<button class="globe__mkt-btn" type="button" aria-pressed="<?php echo 0 === $i ? 'true' : 'false'; ?>"><span class="globe__mkt-num mono"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></span><span class="globe__mkt-name"><?php echo esc_html( $m['name'] ); ?></span><span class="screen-reader-text"><?php esc_html_e( 'Show on the globe', 'hiadigi' ); ?></span></button>
									<?php $hd_places = $this->places( (string) ( $m['places'] ?? '' ) ); ?>
									<?php if ( $hd_places ) : ?>
									<p class="globe__places mono">
										<?php
										foreach ( $hd_places as $p ) {
											echo $p[1] ? '<a href="' . esc_url( $p[1] ) . '">' . esc_html( $p[0] ) . '</a>' : '<span>' . esc_html( $p[0] ) . '</span>'; // phpcs:ignore
										}
										?>
									</p>
									<?php endif; ?>
								</li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>
				</div>
				<div class="globe__stage">
					<canvas class="globe__canvas" aria-hidden="true"></canvas>
					<p class="globe__legend mono"><span class="globe__key globe__key--mkt"><?php echo esc_html( $s['g_markets_label'] ); ?></span><?php if ( $projects ) : ?><span class="globe__key globe__key--proj"><?php echo esc_html( $s['g_projects_label'] ); ?><span class="screen-reader-text">: <?php echo esc_html( implode( ', ', wp_list_pluck( $projects, 'name' ) ) ); ?></span></span><?php endif; ?></p>
				</div>
			</div>
			<?php
		endif;
		echo '</div></section>';
	}
}
