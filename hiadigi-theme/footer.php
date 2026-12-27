<?php
/**
 * Site footer.
 *
 * @package HiaDigi
 */

defined( 'ABSPATH' ) || exit;

$hd_logo_lt = hd_opt( 'logo_light' );
$hd_email   = hd_opt( 'email' );
$hd_phone   = hd_opt( 'phone' );
$hd_address = hd_opt( 'address' );
$hd_legal   = hd_opt( 'legal_name', get_bloginfo( 'name' ) );
$hd_cols    = array(
	'footer_services' => __( 'Services', 'hiadigi' ),
	'footer_company'  => __( 'Company', 'hiadigi' ),
	'footer_presence' => __( 'Our presence', 'hiadigi' ),
);
?>
</main>

<footer class="footer" data-theme="dark">
	<div class="container footer__top">
		<div class="footer__brand">
			<a class="footer__logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
				<?php
				if ( $hd_logo_lt ) {
					echo hd_img( $hd_logo_lt, 'medium', array( 'alt' => get_bloginfo( 'name' ), 'class' => 'logo' ) ); // phpcs:ignore
				} else {
					echo '<span class="logo-text">' . esc_html( get_bloginfo( 'name' ) ) . '</span>';
				}
				?>
			</a>
			<?php if ( hd_opt( 'footer_blurb' ) ) : ?>
				<p class="footer__blurb"><?php echo esc_html( hd_opt( 'footer_blurb' ) ); ?></p>
			<?php endif; ?>
			<?php if ( hd_opt( 'footer_note' ) ) : ?>
				<p class="tag tag--status"><span class="tag__dot" aria-hidden="true"></span><?php echo esc_html( hd_opt( 'footer_note' ) ); ?></p>
			<?php endif; ?>
			<?php echo hd_button( array( 'label' => hd_opt( 'footer_cta_label' ), 'url' => hd_opt( 'footer_cta_url' ), 'style' => 'accent', 'icon' => 'calendar', 'class' => 'btn--sm' ) ); // phpcs:ignore ?>
		</div>

		<div class="footer__cols">
			<?php foreach ( $hd_cols as $hd_loc => $hd_label ) : ?>
				<?php $hd_menu = hd_footer_menu( $hd_loc ); ?>
				<?php if ( $hd_menu ) : ?>
					<div class="footer__col footer__col--<?php echo esc_attr( $hd_loc ); ?>">
						<p class="footer__label"><?php echo esc_html( hd_menu_name( $hd_loc, $hd_label ) ); ?></p>
						<?php echo $hd_menu; // phpcs:ignore ?>
					</div>
				<?php endif; ?>
			<?php endforeach; ?>

			<div class="footer__col footer__col--contact">
				<p class="footer__label"><?php esc_html_e( 'Contact', 'hiadigi' ); ?></p>
				<ul class="footer__links footer__links--contact">
					<?php if ( $hd_email ) : ?>
						<li><a href="mailto:<?php echo esc_attr( $hd_email ); ?>"><?php echo esc_html( $hd_email ); ?></a></li>
					<?php endif; ?>
					<?php if ( $hd_phone ) : ?>
						<li><a href="<?php echo esc_attr( hd_tel( $hd_phone ) ); ?>"><?php echo esc_html( $hd_phone ); ?></a></li>
					<?php endif; ?>
					<?php if ( $hd_address ) : ?>
						<li class="footer__address"><?php echo nl2br( esc_html( $hd_address ) ); ?></li>
					<?php endif; ?>
				</ul>
				<?php if ( hd_socials() ) : ?>
					<ul class="footer__social">
						<?php foreach ( hd_socials() as $hd_s ) : ?>
							<li><a class="tag" href="<?php echo esc_url( $hd_s['url'] ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $hd_s['label'] ); ?></a></li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</div>
		</div>
	</div>

	<div class="footer__mark" data-wordmark>
		<div class="container">
			<p class="footer__hint mono" aria-hidden="true"><?php esc_html_e( 'Move over the name', 'hiadigi' ); ?></p>
			<p class="footer__wordmark" aria-hidden="true"><?php echo esc_html( hd_opt( 'wordmark' ) ); ?></p>
		</div>
	</div>

	<div class="container footer__bottom">
		<p class="mono">&copy; <?php echo esc_html( gmdate( 'Y' ) . ' ' . $hd_legal ); ?></p>
		<?php
		$hd_legal_menu = hd_footer_menu( 'footer_legal', 'footer__legal' );
		echo $hd_legal_menu; // phpcs:ignore
		?>
		<p class="mono footer__clock"><span class="dot dot--accent" aria-hidden="true"></span><?php echo esc_html( sprintf( /* translators: %s city */ __( 'Local time · %s', 'hiadigi' ), hd_opt( 'time_label' ) ) ); ?> <time data-clock>--:--</time></p>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
