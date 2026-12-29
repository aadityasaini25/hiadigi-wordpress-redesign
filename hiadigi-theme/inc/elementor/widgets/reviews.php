<?php
/**
 * Client reviews: heading + phone lock-screen with testimonials as notifications.
 * Testimonials come from the Testimonials post type.
 *
 * @package HiaDigi
 */

defined( 'ABSPATH' ) || exit;

class HD_Reviews extends HD_Widget {

	public function get_name() {
		return 'hd_reviews';
	}

	public function get_title() {
		return __( 'HiaDigi · Google reviews (phone)', 'hiadigi' );
	}

	public function get_icon() {
		return 'eicon-testimonial';
	}

	protected function register_controls() {
		$this->head_controls();
		$this->start_controls_section( 'r', array( 'label' => __( 'Testimonials', 'hiadigi' ) ) );
		$this->help( 'r_help', __( 'Reviews come from wp-admin → Testimonials (title = name, content = review, "Google rating" box for stars). The "Read all on Google" button uses Appearance → Customize → HiaDigi → Google reviews link.', 'hiadigi' ) );
		$this->number( 'count', __( 'How many', 'hiadigi' ), 8, 2, 20 );
		$this->text( 'big', __( 'Big figure (optional, verified only)', 'hiadigi' ), '' );
		$this->text( 'big_label', __( 'Big figure label', 'hiadigi' ), '' );
		$this->end_controls_section();
		$this->anchor_control();
	}

	private function initials( string $name ): string {
		$parts = preg_split( '/\s+/', trim( $name ) );
		$out   = '';
		foreach ( array_slice( $parts, 0, 2 ) as $p ) {
			$out .= mb_strtoupper( mb_substr( $p, 0, 1 ) );
		}
		return $out;
	}

	/** Five stars; $r of them filled. */
	private function stars( float $r ): string {
		$out = '<span class="gstars" role="img" aria-label="' . esc_attr( sprintf( /* translators: %s rating */ __( 'Rated %s out of 5 on Google', 'hiadigi' ), rtrim( rtrim( number_format( $r, 1 ), '0' ), '.' ) ) ) . '">';
		for ( $i = 1; $i <= 5; $i++ ) {
			$out .= '<i' . ( $i <= round( $r ) ? ' class="is-on"' : '' ) . '></i>';
		}
		return $out . '</span>';
	}

	private function note( WP_Post $p, int $i ): string {
		$name   = get_the_title( $p );
		$role   = get_post_meta( $p->ID, 'hd_role', true );
		$rating = (int) get_post_meta( $p->ID, 'hd_rating', true );
		$text   = trim( wp_strip_all_tags( $p->post_content ) );
		$thumb  = get_the_post_thumbnail( $p, 'thumbnail', array( 'alt' => '', 'loading' => 'lazy' ) );
		return sprintf(
			'<article class="note note--google"><p class="note__app"><span>%1$s%2$s</span>%3$s</p><div class="note__who"><span class="note__avatar note__avatar--a%4$d">%5$s</span><span><strong>%6$s</strong>%7$s</span></div><p>%8$s</p></article>',
			hd_google_g(),
			esc_html__( 'Google review', 'hiadigi' ),
			$rating ? $this->stars( $rating ) : '',
			$i % 4,
			$thumb ? $thumb : esc_html( $this->initials( $name ) ),
			esc_html( $name ),
			$role ? '<small>' . esc_html( $role ) . '</small>' : '',
			esc_html( $text )
		);
	}

	protected function render() {
		$s     = $this->get_settings_for_display();
		$posts = get_posts( array( 'post_type' => 'cpt_testimonials', 'posts_per_page' => (int) $s['count'], 'orderby' => array( 'menu_order' => 'ASC', 'date' => 'DESC' ), 'no_found_rows' => true ) );
		$url   = hd_opt( 'google_reviews_url' );
		// Average only when every shown review has a rating, so the figure is never partly made up.
		$ratings = array_map( function ( $p ) { return (int) get_post_meta( $p->ID, 'hd_rating', true ); }, $posts );
		$avg     = $posts && ! in_array( 0, $ratings, true ) ? array_sum( $ratings ) / count( $ratings ) : 0;
		$this->open( 'sec sec--reviews', 'light' );
		?>
		<div class="container"><div class="reviews">
			<div class="reviews__text">
				<?php echo hd_chip( $s['chip'] ); // phpcs:ignore ?>
				<?php if ( $s['big'] ) : ?>
					<div class="reviews__count"><span class="reviews__big"><?php echo esc_html( $s['big'] ); ?></span><span class="mono"><?php echo esc_html( $s['big_label'] ); ?></span></div>
				<?php endif; ?>
				<h2 class="h2" data-reveal><?php echo hd_hl( $s['title'] ); // phpcs:ignore ?></h2>
				<?php if ( $s['intro'] ) : ?>
					<p class="body"><?php echo esc_html( $s['intro'] ); ?></p>
				<?php endif; ?>
				<?php if ( $posts ) : ?>
					<div class="greviews__badge">
						<span class="greviews__g"><?php echo hd_google_g(); // phpcs:ignore ?></span>
						<span class="greviews__sum">
							<strong><?php esc_html_e( 'Google reviews', 'hiadigi' ); ?></strong>
							<?php if ( $avg ) : ?>
								<span class="greviews__avg"><b><?php echo esc_html( number_format( $avg, 1 ) ); ?></b><?php echo $this->stars( $avg ); // phpcs:ignore ?></span>
							<?php endif; ?>
							<span class="mono"><?php esc_html_e( 'Reviews from our clients', 'hiadigi' ); ?></span>
						</span>
						<?php echo hd_button( array( 'label' => __( 'Read all on Google', 'hiadigi' ), 'url' => $url, 'style' => 'dark', 'new_tab' => true, 'class' => 'btn--sm' ) ); // phpcs:ignore ?>
					</div>
				<?php endif; ?>
				<?php echo hd_el_button( $s['btn_label'], $s['btn_link'], 'ghost' ); // phpcs:ignore ?>
			</div>
			<div class="phone" data-reveal="fade">
				<div class="phone__frame"><div class="phone__screen">
					<span class="phone__island" aria-hidden="true"></span>
					<p class="phone__status" aria-hidden="true"><time data-clock data-local>09:41</time><span class="phone__batt"></span></p>
					<p class="phone__date" data-date data-local aria-hidden="true">&nbsp;</p>
					<p class="phone__time" data-clock data-local aria-hidden="true">09:41</p>
					<?php if ( $posts ) : ?>
						<p class="phone__count mono"><b><?php echo (int) count( $posts ); ?></b><?php esc_html_e( 'Google reviews', 'hiadigi' ); ?></p>
						<div class="phone__feed">
							<div class="phone__track" style="--dur:<?php echo (int) max( 24, count( $posts ) * 6 ); ?>s">
								<?php
								foreach ( $posts as $i => $p ) {
									echo $this->note( $p, $i ); // phpcs:ignore
								}
								echo '<div class="phone__dup" aria-hidden="true" style="display:contents">';
								foreach ( $posts as $i => $p ) {
									echo $this->note( $p, $i ); // phpcs:ignore
								}
								echo '</div>';
								?>
							</div>
						</div>
					<?php else : ?>
						<?php $this->editor_notice( __( 'Add testimonials in wp-admin → Testimonials.', 'hiadigi' ) ); ?>
					<?php endif; ?>
				</div></div>
			</div>
		</div></div>
		</section>
		<?php
	}
}
