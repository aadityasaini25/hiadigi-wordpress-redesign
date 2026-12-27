<?php
/**
 * 404.
 *
 * @package HiaDigi
 */

defined( 'ABSPATH' ) || exit;
get_header();
?>
<section class="notfound" data-theme="dark">
	<div class="container">
		<p class="notfound__code" aria-hidden="true">404</p>
		<div class="notfound__grid">
			<div>
				<?php echo hd_chip( __( 'Page not found', 'hiadigi' ) ); // phpcs:ignore ?>
				<h1 class="h2" style="margin-top:1.25rem"><?php echo hd_hl( __( 'This page has {moved on}.', 'hiadigi' ) ); // phpcs:ignore ?></h1>
				<p class="lead" style="margin-top:1rem;max-width:34rem"><?php esc_html_e( 'The link may be old or mistyped. Try the homepage, our services, or get in touch.', 'hiadigi' ); ?></p>
			</div>
			<div class="btn-row">
				<?php
				echo hd_button( array( 'label' => __( 'Back to home', 'hiadigi' ), 'url' => home_url( '/' ), 'style' => 'accent', 'icon' => 'arrow-right' ) ); // phpcs:ignore
				echo hd_button( array( 'label' => hd_opt( 'header_cta_label' ), 'url' => hd_opt( 'header_cta_url' ), 'style' => 'glass' ) ); // phpcs:ignore
				?>
			</div>
		</div>
	</div>
</section>
<?php
get_footer();
