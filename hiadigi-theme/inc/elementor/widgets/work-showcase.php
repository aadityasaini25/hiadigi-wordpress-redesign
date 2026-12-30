<?php
/**
 * Portfolio showcase (dark): a moving strip of client sites on phone screens,
 * then the project index (pulls Portfolio entries).
 *
 * @package HiaDigi
 */

defined( 'ABSPATH' ) || exit;

use Elementor\Controls_Manager;
use Elementor\Repeater;

class HD_Work_Showcase extends HD_Widget {

	public function get_name() {
		return 'hd_work_showcase';
	}

	public function get_title() {
		return __( 'HiaDigi · Portfolio showcase', 'hiadigi' );
	}

	public function get_icon() {
		return 'eicon-gallery-grid';
	}

	protected function register_controls() {
		$this->head_controls();
		$this->start_controls_section( 'q', array( 'label' => __( 'Projects', 'hiadigi' ) ) );
		$this->toggle( 'show_index', __( 'Show the project list', 'hiadigi' ), '' );
		$this->help( 'q_help', __( 'The list is used on the Portfolio page; the home page shows only the phone strip. Projects come from Portfolio (wp-admin → Portfolio). Order follows the "Order" field, then newest first.', 'hiadigi' ) );
		$this->number( 'count', __( 'Number of projects', 'hiadigi' ), 6, 2, 8 );
		$this->text( 'ids', __( 'Specific project IDs (optional, comma separated)', 'hiadigi' ), '' );
		$this->text( 'view_label', __( 'Project button label', 'hiadigi' ), __( 'View project', 'hiadigi' ) );
		$this->end_controls_section();

		$this->start_controls_section( 'screens_s', array( 'label' => __( 'Live sites (phone screens)', 'hiadigi' ) ) );
		$this->toggle( 'show_screens', __( 'Show the moving strip', 'hiadigi' ) );
		$this->help( 'screens_help', __( 'Phone screenshots of client websites, 440 px wide. A taller image (a long strip of the page, up to about 440 × 2500 px) scrolls inside the phone on hover.', 'hiadigi' ) );
		$r = new Repeater();
		$r->add_control( 'name', array( 'label' => __( 'Client', 'hiadigi' ), 'type' => Controls_Manager::TEXT ) );
		$r->add_control( 'location', array( 'label' => __( 'Location', 'hiadigi' ), 'type' => Controls_Manager::TEXT ) );
		$r->add_control( 'service', array( 'label' => __( 'What we did (e.g. SEO, Web Development)', 'hiadigi' ), 'type' => Controls_Manager::TEXT ) );
		$r->add_control( 'image', array( 'label' => __( 'Phone screenshot', 'hiadigi' ), 'type' => Controls_Manager::MEDIA ) );
		$this->repeater( 'screens', __( 'Sites', 'hiadigi' ), $r, self::default_screens(), '{{{ name }}}' );
		$this->end_controls_section();
		$this->anchor_control();
	}

	/** Client sites shipped with the theme (screenshots in assets/img/sites). */
	public static function default_screens(): array {
		$sites = array(
			array( 'Ozcoolers', 'Australia', 'SEO', 'ozcoolers' ),
			array( 'Innovative Aviation', 'India', 'Social Media Marketing', 'innovative-aviation' ),
			array( 'Printouts', 'Dubai', 'Social Media Marketing', 'printouts' ),
			array( 'Pciservices', 'Canada', 'Social Media Marketing', 'pciservices' ),
			array( 'Kritva Technologies', 'India', 'Web Development', 'kritva' ),
			array( 'Digiwiz', 'India', 'Web Development', 'digiwiz' ),
			array( 'Gaeevents', 'Dubai', 'Digital Marketing', 'gaeevents' ),
			array( 'Hotelonlinegroup', 'Norway', 'Digital Marketing', 'hotelonlinegroup' ),
			array( 'Dr. Maj. Sharad Shrivastava', 'India', 'Web Development', 'drsharad' ),
		);
		return array_map(
			static function ( $s ) {
				return array(
					'name'     => $s[0],
					'location' => $s[1],
					'service'  => $s[2],
					'image'    => array( 'id' => '', 'url' => HD_URI . '/assets/img/sites/' . $s[3] . '.webp' ),
				);
			},
			$sites
		);
	}

	/** width/height attributes for a screenshot shipped in the theme (tall ones scroll on hover). */
	private static function dims( string $url ): string {
		static $cache = array();
		if ( ! isset( $cache[ $url ] ) ) {
			$cache[ $url ] = ' width="440" height="840"';
			if ( 0 === strpos( $url, HD_URI . '/' ) ) {
				$size = @getimagesize( HD_DIR . substr( $url, strlen( HD_URI ) ) ); // phpcs:ignore WordPress.PHP.NoSilencedErrors
				if ( $size ) {
					$cache[ $url ] = ' width="' . (int) $size[0] . '" height="' . (int) $size[1] . '"';
				}
			}
		}
		return $cache[ $url ];
	}

	/** Phone status bar: signal bars + battery. */
	const STATUS_ICONS = '<svg class="sitecard__icons" viewBox="0 0 34 10" fill="currentColor" aria-hidden="true" focusable="false"><rect x="0" y="6" width="2" height="4" rx=".5"/><rect x="3" y="4" width="2" height="6" rx=".5"/><rect x="6" y="2" width="2" height="8" rx=".5"/><rect x="9" y="0" width="2" height="10" rx=".5"/><rect x="15.5" y=".5" width="16" height="9" rx="2.5" fill="none" stroke="currentColor" stroke-opacity=".5"/><rect x="17" y="2" width="11" height="6" rx="1.2"/><rect x="32.3" y="3.2" width="1.4" height="3.6" rx=".6" fill-opacity=".5"/></svg>';

	/** "Location / Service" line under the client name. */
	private static function meta( string $loc, string $svc ): string {
		$loc = trim( $loc );
		$svc = trim( $svc );
		if ( '' === $loc && '' === $svc ) {
			return '';
		}
		return '<span class="sitecard__meta mono">'
			. ( '' !== $loc ? '<span class="sitecard__loc">' . esc_html( $loc ) . '</span>' : '' )
			. ( '' !== $svc ? '<span class="sitecard__svc">' . esc_html( $svc ) . '</span>' : '' )
			. '</span>';
	}

	/** One phone card. $copy = the duplicate set that makes the loop seamless (hidden from assistive tech). */
	private function screen( array $row, int $i, bool $copy ): string {
		$alt  = $copy ? '' : sprintf( /* translators: %s: client name */ __( '%s website on a phone', 'hiadigi' ), $row['name'] );
		$img  = ! empty( $row['image']['id'] )
			? hd_img( (int) $row['image']['id'], 'large', array( 'alt' => $alt, 'sizes' => '(min-width: 1025px) 14rem, 9rem' ) )
			: '<img src="' . esc_url( $row['image']['url'] ?? '' ) . '" alt="' . esc_attr( $alt ) . '"' . self::dims( (string) ( $row['image']['url'] ?? '' ) ) . ' loading="lazy" decoding="async">';
		$tilt = array( -2, 1.5, -1, 2, -1.5, 1 );
		$lift = array( 0, 14, -6, 10, -12, 4 );
		$in   = '<span class="sitecard__frame"><span class="sitecard__screen">'
			. '<span class="sitecard__bar" aria-hidden="true"><span class="sitecard__time" data-clock data-local></span>' . self::STATUS_ICONS . '</span>'
			. '<span class="sitecard__view">' . $img . '</span>'
			. '<span class="sitecard__home" aria-hidden="true"></span>'
			. '</span></span>'
			. '<figcaption class="sitecard__cap"><span class="sitecard__name">' . esc_html( $row['name'] ) . '</span>'
			. self::meta( (string) ( $row['location'] ?? '' ), (string) ( $row['service'] ?? '' ) ) . '</figcaption>';
		// Display only (no link out): hover, focus or tap scrolls the page inside the phone.
		return '<figure class="sitecard" style="--tilt:' . $tilt[ $i % 6 ] . 'deg;--lift:' . $lift[ $i % 6 ] . 'px"' . ( $copy ? ' aria-hidden="true"' : ' tabindex="0"' ) . '>' . $in . '</figure>';
	}

	protected function render() {
		$s    = $this->get_settings_for_display();
		$args = array( 'post_type' => 'cpt_portfolio', 'posts_per_page' => (int) $s['count'], 'orderby' => array( 'menu_order' => 'ASC', 'date' => 'DESC' ), 'no_found_rows' => true );
		$ids  = array_filter( array_map( 'absint', explode( ',', (string) $s['ids'] ) ) );
		if ( $ids ) {
			$args['post__in'] = $ids;
			$args['orderby']  = 'post__in';
		}
		$posts = 'yes' === ( $s['show_index'] ?? '' ) ? get_posts( $args ) : array();
		$this->open( 'sec sec--work', 'dark' );
		echo '<div class="container">';
		$screens = 'yes' === ( $s['show_screens'] ?? 'yes' ) ? array_values( array_filter( (array) ( $s['screens'] ?? array() ), static function ( $r ) { return ! empty( $r['image']['url'] ) || ! empty( $r['image']['id'] ); } ) ) : array();
		// With the phone strip, the "All projects" button sits under the phones instead of in the heading.
		$this->render_head( $screens ? array_merge( $s, array( 'btn_label' => '' ) ) : $s, 'ghost' );
		if ( $screens ) {
			echo '</div>';
			echo '<div class="phones" data-reveal="fade" style="--n:' . count( $screens ) . '"><div class="phones__track">';
			foreach ( array( false, true ) as $copy ) {
				echo '<div class="phones__set"' . ( $copy ? ' aria-hidden="true"' : '' ) . '>';
				foreach ( $screens as $i => $row ) {
					echo $this->screen( $row, $i, $copy ); // phpcs:ignore
				}
				echo '</div>';
			}
			echo '</div></div>';
			echo '<div class="container">';
			$more = hd_el_button( $s['btn_label'] ?? '', $s['btn_link'] ?? '', 'ghost' );
			if ( $more ) {
				echo '<div class="work__more" data-reveal>' . $more . '</div>'; // phpcs:ignore
			}
		}
		if ( ! $posts ) {
			if ( 'yes' === ( $s['show_index'] ?? '' ) ) {
				$this->editor_notice( __( 'No portfolio projects found.', 'hiadigi' ) );
			}
			echo '</div></section>';
			return;
		}
		$items = array();
		foreach ( $posts as $p ) {
			list( $name, $country ) = hd_split_country( get_the_title( $p ) );
			$cats                   = get_the_terms( $p, 'cpt_portfolio_group' );
			$items[]                = array(
				'post'    => $p,
				'name'    => $name,
				'country' => $country ?: __( 'Client project', 'hiadigi' ),
				'service' => $cats && ! is_wp_error( $cats ) ? $cats[0]->name : '',
				'link'    => hd_portfolio_link( $p->ID ),
			);
		}
		?>
		<div class="pindex" data-pindex>
			<ol class="pindex__list" data-reveal>
				<?php foreach ( $items as $i => $it ) : ?>
					<li class="pindex__item">
						<a class="pindex__row" href="<?php echo esc_url( $it['link'] ); ?>" data-index="<?php echo (int) $i; ?>">
							<span class="pindex__num mono"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></span>
							<span class="pindex__thumb" aria-hidden="true"><?php echo get_the_post_thumbnail( $it['post'], 'hd-card', array( 'alt' => '', 'loading' => 'lazy', 'sizes' => '(min-width: 1025px) 7rem, 4rem' ) ); ?></span>
							<span class="pindex__name"><?php echo esc_html( $it['name'] ); ?></span>
							<span class="pindex__meta mono"><span class="pindex__country"><?php echo esc_html( $it['country'] ); ?></span><?php if ( $it['service'] ) : ?><span class="pindex__svc"><?php echo esc_html( $it['service'] ); ?></span><?php endif; ?></span>
							<span class="pindex__go" aria-hidden="true"><?php echo hd_icon( 'arrow-up-right' ); // phpcs:ignore ?></span>
						</a>
					</li>
				<?php endforeach; ?>
			</ol>
		</div>
		<?php
		echo '</div></section>';
	}
}
