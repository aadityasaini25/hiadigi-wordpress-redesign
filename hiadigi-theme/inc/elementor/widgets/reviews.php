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
		return __( 'HiaDigi · Testimonials (phone)', 'hiadigi' );
	}

	public function get_icon() {
		return 'eicon-testimonial';
	}

	protected function register_controls() {
		$this->head_controls();
		$this->start_controls_section( 'r', array( 'label' => __( 'Testimonials', 'hiadigi' ) ) );
		$this->help( 'r_help', __( 'Quotes come from wp-admin → Testimonials (title = name, content = quote, "Role / company" box).', 'hiadigi' ) );
		$this->number( 'count', __( 'How many', 'hiadigi' ), 8, 2, 20 );
		$this->text( 'big', __( 'Big figure (optional, verified only)', 'hiadigi' ), '' );
		$this->text( 'big_label', __( 'Big figure label', 'hiadigi' ), '' );
		$this->text( 'app', __( 'Notification app name', 'hiadigi' ), get_bloginfo( 'name' ) );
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

	private function note( WP_Post $p, string $app ): string {
		$name  = get_the_title( $p );
		$role  = get_post_meta( $p->ID, 'hd_role', true );
		$quote = trim( wp_strip_all_tags( $p->post_content ) );
		$thumb = get_the_post_thumbnail( $p, 'thumbnail', array( 'alt' => '', 'loading' => 'lazy' ) );
		return sprintf(
			'<article class="note"><p class="note__app"><span><i>%1$s</i>%2$s</span></p><div class="note__who"><span class="note__avatar">%3$s</span><span><strong>%4$s</strong>%5$s</span></div><p>“%6$s”</p></article>',
			esc_html( mb_substr( $app, 0, 1 ) ),
			esc_html( mb_strtoupper( $app ) ),
			$thumb ? $thumb : esc_html( $this->initials( $name ) ),
			esc_html( $name ),
			$role ? '<small>' . esc_html( $role ) . '</small>' : '',
			esc_html( $quote )
		);
	}

	protected function render() {
		$s     = $this->get_settings_for_display();
		$posts = get_posts( array( 'post_type' => 'cpt_testimonials', 'posts_per_page' => (int) $s['count'], 'orderby' => array( 'menu_order' => 'ASC', 'date' => 'DESC' ), 'no_found_rows' => true ) );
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
				<?php echo hd_el_button( $s['btn_label'], $s['btn_link'], 'ghost' ); // phpcs:ignore ?>
			</div>
			<div class="phone" data-reveal="fade">
				<div class="phone__frame"><div class="phone__screen">
					<span class="phone__island" aria-hidden="true"></span>
					<p class="phone__status" aria-hidden="true"><time data-clock>09:41</time><span class="phone__batt"></span></p>
					<p class="phone__date" data-date aria-hidden="true">&nbsp;</p>
					<p class="phone__time" data-clock aria-hidden="true">09:41</p>
					<?php if ( $posts ) : ?>
						<p class="phone__count mono"><b><?php echo (int) count( $posts ); ?></b><?php esc_html_e( 'Client reviews', 'hiadigi' ); ?></p>
						<div class="phone__feed">
							<div class="phone__track" style="--dur:<?php echo (int) max( 24, count( $posts ) * 6 ); ?>s">
								<?php
								foreach ( $posts as $p ) {
									echo $this->note( $p, $s['app'] ); // phpcs:ignore
								}
								echo '<div class="phone__dup" aria-hidden="true" style="display:contents">';
								foreach ( $posts as $p ) {
									echo $this->note( $p, $s['app'] ); // phpcs:ignore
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
