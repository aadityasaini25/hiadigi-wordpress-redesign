<?php
/**
 * Site header.
 *
 * @package HiaDigi
 */

defined( 'ABSPATH' ) || exit;

$hd_style    = hd_header_style();
$hd_logo_id  = get_theme_mod( 'custom_logo' );
$hd_logo_lt  = hd_opt( 'logo_light' );
$hd_cta      = hd_button(
	array(
		'label' => hd_opt( 'header_cta_label' ),
		'url'   => hd_opt( 'header_cta_url' ),
		'style' => 'accent',
		'icon'  => 'calendar',
		'class' => 'btn--sm header__cta',
	)
);
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#0C1A4D">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#content"><?php esc_html_e( 'Skip to content', 'hiadigi' ); ?></a>

<header class="header header--<?php echo esc_attr( $hd_style ); ?>" data-header>
	<div class="header__inner">
		<a class="header__logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
			<?php
			if ( $hd_logo_id ) {
				echo wp_get_attachment_image( $hd_logo_id, 'medium', false, array( 'class' => 'logo logo--default', 'alt' => get_bloginfo( 'name' ), 'loading' => 'eager', 'fetchpriority' => 'high' ) );
			}
			if ( $hd_logo_lt ) {
				$lt_id = attachment_url_to_postid( $hd_logo_lt );
				echo $lt_id
					? wp_get_attachment_image( $lt_id, 'medium', false, array( 'class' => 'logo logo--light', 'alt' => get_bloginfo( 'name' ), 'loading' => 'eager' ) )
					: '<img class="logo logo--light" src="' . esc_url( $hd_logo_lt ) . '" alt="' . esc_attr( get_bloginfo( 'name' ) ) . '" width="180" height="56">';
			}
			if ( ! $hd_logo_id && ! $hd_logo_lt ) {
				echo '<span class="logo-text">' . esc_html( get_bloginfo( 'name' ) ) . '</span>';
			}
			?>
		</a>

		<nav class="header__nav" aria-label="<?php esc_attr_e( 'Main', 'hiadigi' ); ?>">
			<?php hd_primary_nav( 'nav' ); ?>
		</nav>

		<div class="header__actions">
			<?php echo $hd_cta; // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in hd_button(). ?>
			<button class="header__burger" type="button" aria-expanded="false" aria-controls="mobile-menu" data-menu-toggle>
				<span class="screen-reader-text"><?php esc_html_e( 'Menu', 'hiadigi' ); ?></span>
				<span class="burger" aria-hidden="true"><span></span><span></span></span>
			</button>
		</div>
	</div>
</header>

<div class="mobile-menu" id="mobile-menu" hidden data-mobile-menu>
	<div class="mobile-menu__inner">
		<nav aria-label="<?php esc_attr_e( 'Mobile', 'hiadigi' ); ?>">
			<?php hd_primary_nav( 'mnav' ); ?>
		</nav>
		<div class="mobile-menu__foot">
			<?php
			echo hd_button( array( 'label' => hd_opt( 'header_cta_label' ), 'url' => hd_opt( 'header_cta_url' ), 'style' => 'accent', 'icon' => 'calendar' ) ); // phpcs:ignore
			$hd_email = hd_opt( 'email' );
			$hd_phone = hd_opt( 'phone' );
			if ( $hd_email ) {
				echo '<a class="mobile-menu__contact" href="mailto:' . esc_attr( $hd_email ) . '">' . esc_html( $hd_email ) . '</a>';
			}
			if ( $hd_phone ) {
				echo '<a class="mobile-menu__contact" href="' . esc_attr( hd_tel( $hd_phone ) ) . '">' . esc_html( $hd_phone ) . '</a>';
			}
			?>
		</div>
	</div>
</div>

<main id="content" class="site-main">
