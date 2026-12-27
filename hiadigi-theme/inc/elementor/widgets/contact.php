<?php
/**
 * Contact page: heading + form card on the left, contact cards on the right.
 * Contact details come from Appearance → Customize → HiaDigi.
 *
 * @package HiaDigi
 */

defined( 'ABSPATH' ) || exit;

class HD_Contact extends HD_Widget {

	public function get_name() {
		return 'hd_contact';
	}

	public function get_title() {
		return __( 'HiaDigi · Contact', 'hiadigi' );
	}

	public function get_icon() {
		return 'eicon-envelope';
	}

	protected function register_controls() {
		$this->start_controls_section( 'c', array( 'label' => __( 'Heading', 'hiadigi' ) ) );
		$this->toggle( 'crumbs', __( 'Show breadcrumb', 'hiadigi' ) );
		$this->text( 'chip', __( 'Label', 'hiadigi' ), '' );
		$this->textarea( 'title', __( 'Heading', 'hiadigi' ), '' );
		$this->select( 'title_tag', __( 'Heading level', 'hiadigi' ), array( 'h1' => 'H1', 'h2' => __( 'H2 (when the page already has an H1)', 'hiadigi' ) ), 'h1' );
		$this->text( 'anchor', __( 'Anchor ID (for #links)', 'hiadigi' ), '' );
		$this->textarea( 'text', __( 'Text', 'hiadigi' ), '' );
		$this->end_controls_section();

		$this->start_controls_section( 'f', array( 'label' => __( 'Form', 'hiadigi' ) ) );
		$this->text( 'form_title', __( 'Form title', 'hiadigi' ), __( 'Start a project', 'hiadigi' ) );
		$this->text( 'form_note', __( 'Form note', 'hiadigi' ), __( '* Required', 'hiadigi' ) );
		$this->text( 'shortcode', __( 'Form shortcode (Contact Form 7)', 'hiadigi' ), '' );
		$this->end_controls_section();

		$this->start_controls_section( 't', array( 'label' => __( 'Cards', 'hiadigi' ) ) );
		$this->text( 'talk_title', __( 'Dark card title', 'hiadigi' ), '' );
		$this->textarea( 'talk_text', __( 'Dark card text', 'hiadigi' ), '' );
		$this->text( 'talk_btn', __( 'Dark card button', 'hiadigi' ), '' );
		$this->url( 'talk_link', __( 'Dark card link', 'hiadigi' ) );
		$this->text( 'email_note', __( 'E-mail card note', 'hiadigi' ), '' );
		$this->toggle( 'show_map', __( 'Show map link card', 'hiadigi' ) );
		$this->end_controls_section();
	}

	protected function render() {
		$s     = $this->get_settings_for_display();
		$email = hd_opt( 'email' );
		$phone = hd_opt( 'phone' );
		$wa    = preg_replace( '/\D/', '', (string) hd_opt( 'whatsapp' ) );
		$app   = '<span class="ccard__app" aria-hidden="true">' . hd_icon( 'bolt' ) . '</span>';
		$tag    = 'h2' === $s['title_tag'] ? 'h2' : 'h1';
		$is_sub = 'h2' === $tag;
		?>
		<section class="<?php echo $is_sub ? 'sec' : 'phero'; ?> sec--contact" data-theme="light"<?php echo $s['anchor'] ? ' id="' . esc_attr( $s['anchor'] ) . '"' : ''; ?>>
			<div class="container contact">
				<div class="contact__main">
					<?php if ( 'yes' === $s['crumbs'] ) : ?>
						<nav class="crumbs mono" aria-label="<?php esc_attr_e( 'Breadcrumb', 'hiadigi' ); ?>"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'hiadigi' ); ?></a><span aria-hidden="true">/</span><span aria-current="page"><?php echo esc_html( get_the_title() ); ?></span></nav>
					<?php endif; ?>
					<?php echo hd_chip( $s['chip'] ); // phpcs:ignore ?>
					<<?php echo $tag; ?> class="h-display phero__title" data-reveal><?php echo hd_hl( $s['title'] ?: get_the_title() ); // phpcs:ignore ?></<?php echo $tag; ?>>
					<?php if ( $s['text'] ) : ?><p class="lead"><?php echo esc_html( $s['text'] ); ?></p><?php endif; ?>
					<?php if ( trim( (string) $s['shortcode'] ) ) : ?>
						<div class="formcard" id="contact-form">
							<div class="formcard__head"><h2><?php echo esc_html( $s['form_title'] ); ?></h2><p class="mono"><?php echo esc_html( $s['form_note'] ); ?></p></div>
							<?php echo do_shortcode( wp_kses_post( $s['shortcode'] ) ); ?>
						</div>
					<?php endif; ?>
				</div>
				<aside class="contact__cards">
					<?php if ( $s['talk_title'] ) : ?>
						<div class="ccard ccard--dark" data-theme="dark" data-reveal>
							<p class="ccard__head"><span><?php echo $app . esc_html( get_bloginfo( 'name' ) ); // phpcs:ignore ?></span><span class="dot dot--signal" aria-hidden="true"></span></p>
							<h3><?php echo esc_html( $s['talk_title'] ); ?></h3>
							<?php if ( $s['talk_text'] ) : ?><p><?php echo esc_html( $s['talk_text'] ); ?></p><?php endif; ?>
							<?php if ( hd_opt( 'open_hours' ) ) : ?><div class="tags"><span class="tag"><span class="dot dot--accent" aria-hidden="true"></span><?php echo esc_html( hd_opt( 'open_hours' ) ); ?></span></div><?php endif; ?>
							<div class="btn-row">
								<?php
								echo hd_el_button( $s['talk_btn'], $s['talk_link'], 'accent', 'calendar' ); // phpcs:ignore
								if ( $wa ) {
									echo hd_button( array( 'label' => 'WhatsApp', 'url' => 'https://wa.me/' . $wa, 'style' => 'glass', 'icon' => 'whatsapp', 'new_tab' => true ) ); // phpcs:ignore
								}
								?>
							</div>
						</div>
					<?php endif; ?>
					<?php if ( $email ) : ?>
						<div class="ccard" data-reveal style="--d:.05s">
							<p class="ccard__head"><span><?php echo $app; // phpcs:ignore ?><?php esc_html_e( 'E-mail us', 'hiadigi' ); ?></span></p>
							<a class="ccard__big" href="mailto:<?php echo esc_attr( $email ); ?>"><?php echo esc_html( $email ); ?></a>
							<?php if ( $s['email_note'] ) : ?><p class="mono"><?php echo esc_html( $s['email_note'] ); ?></p><?php endif; ?>
						</div>
					<?php endif; ?>
					<div class="ccard" data-reveal style="--d:.1s" data-hours="<?php echo esc_attr( hd_opt( 'open_hours' ) ); ?>">
						<p class="ccard__head"><span><?php echo $app; // phpcs:ignore ?><?php esc_html_e( 'Office', 'hiadigi' ); ?></span><span data-open-status></span></p>
						<p class="ccard__clock"><time data-clock>--:--</time><span class="mono"><?php echo esc_html( hd_opt( 'time_label' ) ); ?></span></p>
						<?php if ( $phone ) : ?><a class="ccard__big" href="<?php echo esc_attr( hd_tel( $phone ) ); ?>"><?php echo esc_html( $phone ); ?></a><?php endif; ?>
					</div>
					<?php if ( 'yes' === $s['show_map'] && hd_opt( 'address' ) ) : ?>
						<div class="ccard" data-reveal style="--d:.15s">
							<p class="ccard__head"><span><?php echo $app; // phpcs:ignore ?><?php esc_html_e( 'Visit', 'hiadigi' ); ?></span></p>
							<p><?php echo nl2br( esc_html( hd_opt( 'address' ) ) ); ?></p>
							<?php
							$map = hd_opt( 'map_url' ) ?: 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode( hd_opt( 'address' ) );
							echo hd_button( array( 'label' => __( 'Open in Maps', 'hiadigi' ), 'url' => $map, 'style' => 'ghost', 'icon' => 'pin', 'new_tab' => true, 'class' => 'btn--sm' ) ); // phpcs:ignore
							?>
						</div>
					<?php endif; ?>
					<?php if ( hd_socials() ) : ?>
						<div class="ccard" data-reveal style="--d:.2s">
							<p class="ccard__head"><span><?php echo $app; // phpcs:ignore ?><?php esc_html_e( 'Follow the work', 'hiadigi' ); ?></span></p>
							<div class="tags">
								<?php foreach ( hd_socials() as $so ) : ?>
									<a class="tag" href="<?php echo esc_url( $so['url'] ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $so['label'] ); ?></a>
								<?php endforeach; ?>
							</div>
						</div>
					<?php endif; ?>
				</aside>
			</div>
		</section>
		<?php
	}
}
