<?php
/**
 * Illustrative mini-interfaces for each service (no data, no claims).
 *
 * @package HiaDigi
 */

defined( 'ABSPATH' ) || exit;

/** Available mock types for Elementor select controls. */
function hd_mock_types(): array {
	return array(
		'seo'        => __( 'Search results (SEO)', 'hiadigi' ),
		'ads'        => __( 'Sponsored ad (Google Ads)', 'hiadigi' ),
		'content'    => __( 'Article (Content)', 'hiadigi' ),
		'design'     => __( 'Artboard (Graphic design)', 'hiadigi' ),
		'web'        => __( 'Browser (Website development)', 'hiadigi' ),
		'social'     => __( 'Social post (Social media)', 'hiadigi' ),
		'flipbook'   => __( 'Flipbook', 'hiadigi' ),
		'automation' => __( 'Workflow (Automation)', 'hiadigi' ),
	);
}

/**
 * Render a mock.
 *
 * @param string $type  One of hd_mock_types().
 * @param array  $args  query (SEO search text), tinted (bool).
 */
function hd_mock( string $type, array $args = array() ): string {
	$query  = $args['query'] ?? __( 'digital marketing agency near me', 'hiadigi' );
	$tinted = ! empty( $args['tinted'] ) ? ' mock--tinted' : '';
	ob_start();
	switch ( $type ) {
		case 'seo':
			?>
			<div class="mock mock--seo<?php echo esc_attr( $tinted ); ?>" aria-hidden="true">
				<div class="mock__bar"><?php echo hd_icon( 'search' ); // phpcs:ignore ?><span><?php echo esc_html( $query ); ?></span><i class="mock__caret"></i></div>
				<div class="mock__result mock__result--you"><i></i><div class="mock__lines"><b>yourbrand.com</b><strong><?php esc_html_e( 'Your brand', 'hiadigi' ); ?></strong></div><span class="mock__rank">#1</span></div>
				<?php foreach ( array( 'competitor-one.com', 'directory.com › listings', 'competitor-two.co', 'reviews-site.com' ) as $d ) : ?>
					<div class="mock__result"><i></i><div class="mock__lines"><b><?php echo esc_html( $d ); ?></b><span></span><span></span></div></div>
				<?php endforeach; ?>
			</div>
			<?php
			break;

		case 'ads':
			?>
			<div class="mock mock--ads<?php echo esc_attr( $tinted ); ?>" aria-hidden="true">
				<div class="mock__ad"><div><small><?php esc_html_e( 'Sponsored', 'hiadigi' ); ?></small><strong><?php esc_html_e( 'Get a free quote for your project today', 'hiadigi' ); ?></strong><em><?php esc_html_e( 'Book now', 'hiadigi' ); ?></em></div><span class="mock__ad-img"></span></div>
				<?php if ( file_exists( HD_DIR . '/assets/img/services/ads-chart.webp' ) ) : ?>
					<?php // A real campaign dashboard (tiles + chart cropped from a Google Ads screenshot). ?>
					<div class="mock__dash">
						<p class="mock__dash-head"><b><?php esc_html_e( 'Google Ads', 'hiadigi' ); ?></b><span><?php esc_html_e( 'Campaign overview', 'hiadigi' ); ?></span></p>
						<div class="mock__dash-tiles">
							<?php for ( $t = 1; $t <= 4; $t++ ) : ?>
								<img src="<?php echo esc_url( HD_URI . '/assets/img/services/ads-tile-' . $t . '.webp' ); ?>" alt="" width="178" height="102" loading="lazy" decoding="async">
							<?php endfor; ?>
						</div>
						<img class="mock__dash-chart" src="<?php echo esc_url( HD_URI . '/assets/img/services/ads-chart.webp' ); ?>" alt="" width="860" height="212" loading="lazy" decoding="async">
					</div>
				<?php else : ?>
					<div class="mock__gauges">
					<?php foreach ( array( 'CTR', 'CPC' ) as $i => $g ) : ?>
						<div class="mock__gauge"><svg viewBox="0 0 100 56"><path d="M8 52a42 42 0 0 1 84 0" fill="none" stroke="#E5E8F2" stroke-width="10" stroke-linecap="round"/><path d="M8 52a42 42 0 0 1 <?php echo 0 === $i ? '70 -32' : '58 -38'; ?>" fill="none" stroke="#F74D0B" stroke-width="10" stroke-linecap="round"/></svg><b><?php echo esc_html( $g ); ?></b></div>
					<?php endforeach; ?>
				</div>
				<div class="mock__bars"><?php foreach ( array( 30, 38, 34, 52, 58, 70, 92 ) as $h ) { echo '<span style="--h:' . (int) $h . '%"></span>'; } ?></div>
				<?php endif; ?>
			</div>
			<?php
			break;

		case 'content':
			?>
			<div class="mock mock--content<?php echo esc_attr( $tinted ); ?>" aria-hidden="true">
				<div class="mock__doc"><small><?php esc_html_e( 'Blog · Article', 'hiadigi' ); ?></small><strong><?php esc_html_e( 'A clear headline written for people and search', 'hiadigi' ); ?></strong><span></span><span class="hl"></span><span></span><span></span><span></span><span class="hl"></span><span></span></div>
				<div class="mock__chips"><em>keyword</em><em>meta title</em><em>headings</em><em>internal links</em></div>
			</div>
			<?php
			break;

		case 'design':
			?>
			<div class="mock mock--design<?php echo esc_attr( $tinted ); ?>" aria-hidden="true">
				<div class="mock__board"><span class="mock__aa">Aa</span><span class="mock__shapes"><i></i><i></i><i></i></span><span class="mock__swatches"><span style="--c:#F74D0B"></span><span style="--c:#0C1A4D"></span><span style="--c:#8C9FE0"></span><span style="--c:#F1F3F9"></span></span></div>
			</div>
			<?php
			break;

		case 'web':
			?>
			<div class="mock mock--web<?php echo esc_attr( $tinted ); ?>" aria-hidden="true">
				<div class="mock__browser"><div class="mock__chrome"><i></i><i></i><i></i><b></b></div><div class="mock__page"><div class="mock__page-hero"><span></span><span></span><em></em></div><div class="mock__page-cards"><i></i><i></i><i></i></div><div class="mock__lines"><span></span><span></span></div></div></div>
			</div>
			<?php
			break;

		case 'social':
			?>
			<div class="mock mock--social<?php echo esc_attr( $tinted ); ?>" aria-hidden="true">
				<div class="mock__stories"><i></i><i></i><i></i><i></i><i></i></div>
				<div class="mock__post"><div class="mock__who"><i></i>@yourbrand</div><div class="mock__img"></div><div class="mock__actions"><?php echo hd_icon( 'heart' ) . hd_icon( 'arrow-up-right' ) . hd_icon( 'link' ); // phpcs:ignore ?></div></div>
			</div>
			<?php
			break;

		case 'flipbook':
			?>
			<div class="mock mock--flipbook<?php echo esc_attr( $tinted ); ?>" aria-hidden="true">
				<div class="mock__book"><span><b class="hl"></b><b></b><b></b><b></b></span><span><b></b><b></b><b class="hl"></b><b></b></span><i class="mock__leaf"></i></div>
			</div>
			<?php
			break;

		case 'automation':
		default:
			?>
			<div class="mock mock--automation<?php echo esc_attr( $tinted ); ?>" aria-hidden="true">
				<div class="mock__flow">
					<div class="mock__node is-on"><i><?php echo hd_icon( 'mail' ); // phpcs:ignore ?></i><div><small><?php esc_html_e( 'Trigger', 'hiadigi' ); ?></small><strong><?php esc_html_e( 'New enquiry arrives', 'hiadigi' ); ?></strong></div><em></em></div>
					<div class="mock__node is-on"><i><?php echo hd_icon( 'bolt' ); // phpcs:ignore ?></i><div><small><?php esc_html_e( 'Action', 'hiadigi' ); ?></small><strong><?php esc_html_e( 'Sort, reply and assign', 'hiadigi' ); ?></strong></div><em></em></div>
					<div class="mock__node"><i><?php echo hd_icon( 'check' ); // phpcs:ignore ?></i><div><small><?php esc_html_e( 'Result', 'hiadigi' ); ?></small><strong><?php esc_html_e( 'Team follows up faster', 'hiadigi' ); ?></strong></div><em></em></div>
				</div>
				<p class="mock__pill"><i><?php echo hd_icon( 'check' ); // phpcs:ignore ?></i><?php esc_html_e( 'Workflow running', 'hiadigi' ); ?></p>
			</div>
			<?php
			break;
	}
	return (string) ob_get_clean();
}
