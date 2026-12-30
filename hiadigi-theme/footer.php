<?php
/**
 * Site footer: brand + live office status, link columns, contact cards, bottom bar.
 *
 * @package HiaDigi
 */

defined( 'ABSPATH' ) || exit;

$hd_logo_lt = hd_opt( 'logo_light' );
$hd_email   = hd_opt( 'email' );
$hd_phone   = hd_opt( 'phone' );
$hd_legal   = hd_opt( 'legal_name', get_bloginfo( 'name' ) );
$hd_cols    = array(
	'footer_services' => __( 'Services', 'hiadigi' ),
	'footer_company'  => __( 'Company', 'hiadigi' ),
	'footer_presence' => __( 'Our presence', 'hiadigi' ),
);
$hd_cards   = array();
if ( $hd_email ) {
	$hd_cards[] = array( 'icon' => 'mail', 'label' => __( 'Email us', 'hiadigi' ), 'value' => esc_html( $hd_email ), 'url' => 'mailto:' . $hd_email, 'class' => '' );
}
if ( $hd_phone ) {
	$hd_cards[] = array( 'icon' => 'phone', 'label' => __( 'Call us', 'hiadigi' ), 'value' => esc_html( $hd_phone ), 'url' => hd_tel( $hd_phone ), 'class' => '' );
}
?>
</main>

<footer class="footer" data-theme="dark">
	<div class="container">
		<div class="footer__top">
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
				<p class="footer__status"><span class="dot dot--accent dot--live" aria-hidden="true"></span><span><?php echo esc_html( hd_opt( 'availability' ) ); ?></span><?php if ( hd_opt( 'availability_note' ) ) : ?><span class="footer__hours"><?php echo esc_html( hd_opt( 'availability_note' ) ); ?></span><?php endif; ?></p>
				<?php echo hd_button( array( 'label' => hd_opt( 'footer_cta_label' ), 'url' => hd_opt( 'footer_cta_url' ), 'style' => 'accent', 'icon' => 'calendar', 'class' => 'btn--sm' ) ); // phpcs:ignore ?>
			</div>

			<nav class="footer__cols" aria-label="<?php esc_attr_e( 'Footer', 'hiadigi' ); ?>">
				<?php foreach ( $hd_cols as $hd_loc => $hd_label ) : ?>
					<?php $hd_menu = hd_footer_menu( $hd_loc ); ?>
					<?php if ( $hd_menu ) : ?>
						<div class="footer__col footer__col--<?php echo esc_attr( $hd_loc ); ?>">
							<p class="footer__label"><?php echo esc_html( hd_menu_name( $hd_loc, $hd_label ) ); ?></p>
							<?php echo $hd_menu; // phpcs:ignore ?>
						</div>
					<?php endif; ?>
				<?php endforeach; ?>
			</nav>
		</div>

		<?php if ( $hd_cards ) : ?>
			<ul class="footer__contact">
				<?php foreach ( $hd_cards as $hd_c ) : ?>
					<li>
						<a class="fcard" href="<?php echo esc_url( $hd_c['url'] ); ?>"<?php echo ! empty( $hd_c['ext'] ) ? ' target="_blank" rel="noopener"' : ''; ?>>
							<span class="fcard__icon"><?php echo hd_icon( $hd_c['icon'] ); // phpcs:ignore ?></span>
							<span class="fcard__text"><span class="fcard__label mono"><?php echo esc_html( $hd_c['label'] ); ?></span><span class="fcard__value<?php echo esc_attr( $hd_c['class'] ); ?>"><?php echo $hd_c['value']; // phpcs:ignore -- escaped above. ?></span></span>
							<span class="fcard__go" aria-hidden="true"><?php echo hd_icon( 'arrow-up-right' ); // phpcs:ignore ?></span>
						</a>
					</li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>

		<div class="footer__bottom">
			<p class="footer__copy mono">&copy; <?php echo esc_html( max( 2027, (int) gmdate( 'Y' ) ) . ' ' . $hd_legal ); ?></p>
			<?php echo hd_footer_menu( 'footer_legal', 'footer__legal' ); // phpcs:ignore ?>
			<div class="footer__end">
				<?php if ( hd_socials() ) : ?>
					<ul class="footer__social">
						<?php foreach ( hd_socials() as $hd_key => $hd_s ) : ?>
							<li><a href="<?php echo esc_url( $hd_s['url'] ); ?>" target="_blank" rel="noopener" aria-label="<?php echo esc_attr( $hd_s['label'] ); ?>"><?php echo hd_icon( $hd_key ); // phpcs:ignore ?></a></li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
				<a class="footer__totop" href="#"><?php esc_html_e( 'Back to top', 'hiadigi' ); ?><span aria-hidden="true"><?php echo hd_icon( 'arrow-right' ); // phpcs:ignore ?></span></a>
			</div>
		</div>
	</div>
	<div class="footer__mark" aria-hidden="true"><p class="footer__wordmark"><?php echo esc_html( hd_opt( 'wordmark' ) ); ?></p></div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
