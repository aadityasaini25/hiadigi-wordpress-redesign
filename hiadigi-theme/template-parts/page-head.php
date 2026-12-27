<?php
/**
 * Simple page heading for theme templates (breadcrumb, chip, H1, intro).
 *
 * @package HiaDigi
 *
 * @var array $args title, chip, text, theme, crumbs (bool).
 */

defined( 'ABSPATH' ) || exit;
$args = wp_parse_args( $args ?? array(), array( 'title' => '', 'chip' => '', 'text' => '', 'theme' => 'light', 'crumbs' => true, 'after' => '' ) );
?>
<section class="phero phero--center" data-theme="<?php echo esc_attr( $args['theme'] ); ?>">
	<div class="container phero__grid">
		<div class="phero__main">
			<?php if ( $args['crumbs'] ) : ?>
				<nav class="crumbs mono" aria-label="<?php esc_attr_e( 'Breadcrumb', 'hiadigi' ); ?>"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'hiadigi' ); ?></a><span aria-hidden="true">/</span><span aria-current="page"><?php echo esc_html( hd_plain( $args['title'] ) ); ?></span></nav>
			<?php endif; ?>
			<?php echo hd_chip( $args['chip'] ); // phpcs:ignore ?>
			<h1 class="phero__title h-display" data-reveal><?php echo hd_hl( $args['title'] ); // phpcs:ignore ?></h1>
			<?php if ( $args['text'] ) : ?><p class="lead phero__text"><?php echo esc_html( $args['text'] ); ?></p><?php endif; ?>
			<?php echo $args['after']; // phpcs:ignore -- trusted template markup. ?>
		</div>
	</div>
</section>
