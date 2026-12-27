<?php
/**
 * Final call to action (dark): huge heading, form or buttons, office card.
 *
 * @package HiaDigi
 */

defined( 'ABSPATH' ) || exit;

class HD_CTA extends HD_Widget {

	public function get_name() {
		return 'hd_cta';
	}

	public function get_title() {
		return __( 'HiaDigi · Final call to action', 'hiadigi' );
	}

	public function get_icon() {
		return 'eicon-call-to-action';
	}

	protected function register_controls() {
		$this->start_controls_section( 'c', array( 'label' => __( 'Content', 'hiadigi' ) ) );
		$this->text( 'chip', __( 'Label', 'hiadigi' ), '' );
		$this->textarea( 'title', __( 'Heading', 'hiadigi' ), '' );
		$this->textarea( 'text', __( 'Text', 'hiadigi' ), '' );
		$this->text( 'shortcode', __( 'Form shortcode (Contact Form 7)', 'hiadigi' ), '', array( 'description' => __( 'Optional. Without a form, the two buttons below are shown.', 'hiadigi' ) ) );
		$this->text( 'btn1_label', __( 'Primary button', 'hiadigi' ), '' );
		$this->url( 'btn1_link', __( 'Primary link', 'hiadigi' ) );
		$this->text( 'btn2_label', __( 'Secondary button', 'hiadigi' ), '' );
		$this->url( 'btn2_link', __( 'Secondary link', 'hiadigi' ) );
		$this->text( 'note', __( 'Small note', 'hiadigi' ), '' );
		$this->end_controls_section();

		$this->start_controls_section( 'o', array( 'label' => __( 'Office card', 'hiadigi' ) ) );
		$this->toggle( 'show_card', __( 'Show card', 'hiadigi' ) );
		$this->text( 'card_title', __( 'Card title', 'hiadigi' ), '' );
		$this->image( 'avatar1', __( 'Avatar 1', 'hiadigi' ) );
		$this->image( 'avatar2', __( 'Avatar 2', 'hiadigi' ) );
		$this->text( 'people', __( 'Team line', 'hiadigi' ), '' );
		$this->help( 'o_help', __( 'Phone, e-mail, hours and time zone come from Appearance → Customize → HiaDigi.', 'hiadigi' ) );
		$this->end_controls_section();
		$this->anchor_control();
	}

	protected function render() {
		$s     = $this->get_settings_for_display();
		$email = hd_opt( 'email' );
		$phone = hd_opt( 'phone' );
		$this->open( 'sec sec--cta', 'dark' );
		?>
		<div class="cta__rings" aria-hidden="true"><i style="--i:0"></i><i style="--i:1"></i><i style="--i:2"></i><i style="--i:3"></i></div>
		<div class="container cta">
			<div class="cta__main">
				<?php echo hd_chip( $s['chip'] ); // phpcs:ignore ?>
				<h2 class="cta__title h-hero" data-reveal><?php echo hd_hl( $s['title'] ); // phpcs:ignore ?></h2>
				<?php if ( $s['text'] ) : ?><p class="lead"><?php echo esc_html( $s['text'] ); ?></p><?php endif; ?>
				<?php if ( trim( (string) $s['shortcode'] ) ) : ?>
					<div class="form-pill"><?php echo do_shortcode( wp_kses_post( $s['shortcode'] ) ); ?></div>
				<?php else : ?>
					<div class="btn-row">
						<?php
						echo hd_el_button( $s['btn1_label'], $s['btn1_link'], 'accent', 'calendar' ); // phpcs:ignore
						echo hd_el_button( $s['btn2_label'], $s['btn2_link'], 'ghost' ); // phpcs:ignore
						?>
					</div>
				<?php endif; ?>
				<?php if ( $s['note'] ) : ?><p class="mono"><?php echo esc_html( $s['note'] ); ?></p><?php endif; ?>
			</div>
			<?php if ( 'yes' === $s['show_card'] ) : ?>
				<aside class="avail" data-reveal style="--d:.15s" data-hours="<?php echo esc_attr( hd_opt( 'open_hours' ) ); ?>">
					<p class="mono"><span class="dot dot--off" aria-hidden="true"></span><span data-open-status><?php echo esc_html( hd_opt( 'open_hours' ) ); ?></span></p>
					<?php if ( $s['card_title'] ) : ?><h3><?php echo esc_html( $s['card_title'] ); ?></h3><?php endif; ?>
					<div class="avail__row">
						<p class="mono"><?php echo esc_html( sprintf( /* translators: %s city */ __( 'Our time · %s', 'hiadigi' ), hd_opt( 'time_label' ) ) ); ?></p>
						<p class="avail__clock" data-clock data-seconds>--:--:--</p>
					</div>
					<?php if ( $email || $phone ) : ?>
						<div class="avail__links">
							<?php if ( $phone ) : ?><a href="<?php echo esc_attr( hd_tel( $phone ) ); ?>"><?php echo hd_icon( 'phone' ) . esc_html( $phone ); // phpcs:ignore ?></a><?php endif; ?>
							<?php if ( $email ) : ?><a href="mailto:<?php echo esc_attr( $email ); ?>"><?php echo hd_icon( 'mail' ) . esc_html( $email ); // phpcs:ignore ?></a><?php endif; ?>
						</div>
					<?php endif; ?>
					<?php if ( $s['people'] ) : ?>
						<div class="avail__people">
							<span class="avatars">
								<?php
								foreach ( array( 'avatar1', 'avatar2' ) as $a ) {
									echo hd_img( $s[ $a ], 'thumbnail', array( 'alt' => '' ) ); // phpcs:ignore
								}
								?>
							</span>
							<span><?php echo esc_html( $s['people'] ); ?></span>
						</div>
					<?php endif; ?>
				</aside>
			<?php endif; ?>
		</div>
		</section>
		<?php
	}
}
