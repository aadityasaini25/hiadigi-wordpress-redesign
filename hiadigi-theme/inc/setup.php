<?php
/**
 * Theme setup, assets and global markup hooks.
 *
 * @package HiaDigi
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'after_setup_theme',
	function () {
		load_child_theme_textdomain( 'hiadigi', HD_DIR . '/languages' );
		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'custom-logo', array( 'height' => 80, 'width' => 260, 'flex-width' => true, 'flex-height' => true ) );
		add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
		add_theme_support( 'responsive-embeds' );
		add_image_size( 'hd-card', 900, 640, true );
		add_image_size( 'hd-wide', 1600, 900, true );
		add_image_size( 'hd-portrait', 640, 800, true );

		register_nav_menus(
			array(
				'primary'        => __( 'Primary (header)', 'hiadigi' ),
				'footer_services' => __( 'Footer: Services', 'hiadigi' ),
				'footer_company'  => __( 'Footer: Company', 'hiadigi' ),
				'footer_presence' => __( 'Footer: Our Presence', 'hiadigi' ),
				'footer_legal'    => __( 'Footer: Legal (bottom bar)', 'hiadigi' ),
			)
		);
	},
	20
);

/* Hello Elementor ships its own reset/theme CSS; the design system replaces it. */
add_filter( 'hello_elementor_enqueue_style', '__return_false' );
add_filter( 'hello_elementor_enqueue_theme_style', '__return_false' );
add_filter( 'hello_elementor_header_footer', '__return_false' );
add_filter( 'hello_elementor_description_meta_tag', '__return_false' );
add_filter( 'hello_elementor_page_title', '__return_false' );

add_action(
	'wp_enqueue_scripts',
	function () {
		$css = HD_DIR . '/assets/css/main.css';
		$js  = HD_DIR . '/assets/js/main.js';
		wp_enqueue_style( 'hiadigi', HD_URI . '/assets/css/main.css', array(), HD_VERSION . '.' . filemtime( $css ) );
		wp_enqueue_script( 'hiadigi', HD_URI . '/assets/js/main.js', array(), HD_VERSION . '.' . filemtime( $js ), array( 'in_footer' => true, 'strategy' => 'defer' ) );
		wp_localize_script(
			'hiadigi',
			'HD',
			array(
				'tz'   => hd_opt( 'timezone' ),
				'open' => hd_opt( 'open_hours', 'Mon-Fri 09:00-18:00' ),
			)
		);
		// No comments UI on this site.
		wp_dequeue_script( 'comment-reply' );
	},
	20
);

/* Preload the two fonts used above the fold. */
add_action(
	'wp_head',
	function () {
		foreach ( array( 'funnel-display-latin', 'funnel-sans-latin' ) as $f ) {
			printf( '<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n", esc_url( HD_URI . '/assets/fonts/' . $f . '.woff2' ) );
		}
	},
	1
);

/* Strip WordPress emoji scripts (unused, saves a request). */
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );

/**
 * Header style per page: "dark" (white text over a dark hero) or "light".
 * Set in Elementor → Page Settings → HiaDigi header, or by template defaults.
 */
function hd_header_style(): string {
	if ( is_singular() ) {
		$settings = get_post_meta( get_queried_object_id(), '_elementor_page_settings', true );
		if ( is_array( $settings ) && ! empty( $settings['hd_header_style'] ) ) {
			return 'dark' === $settings['hd_header_style'] ? 'dark' : 'light';
		}
	}
	if ( is_post_type_archive( 'cpt_portfolio' ) || is_tax( 'cpt_portfolio_group' ) || is_404() ) {
		return 'dark';
	}
	return 'light';
}

add_filter(
	'body_class',
	function ( $classes ) {
		$classes[] = 'hd';
		$classes[] = 'hd-header-' . hd_header_style();
		return $classes;
	}
);

/**
 * True only on the public live site. Keeps local, staging and noindexed copies
 * from sending page views to the real Analytics and Pixel accounts.
 */
function hd_is_public_site(): bool {
	$host = (string) wp_parse_url( home_url(), PHP_URL_HOST );
	return 'production' === wp_get_environment_type()
		&& '0' !== (string) get_option( 'blog_public' )
		&& ! preg_match( '/(^localhost$|^127\.|\.(local|test|localhost)$)/', $host );
}

/* Search Console ownership tag (was hard-coded in the old theme's header). */
add_action(
	'wp_head',
	function () {
		$code = trim( (string) hd_opt( 'google_verify' ) );
		if ( $code ) {
			printf( "<meta name=\"google-site-verification\" content=\"%s\">\n", esc_attr( $code ) );
		}
	},
	2
);

/* Analytics: GA4 + Meta Pixel, IDs from Customizer (preserves live tracking). */
add_action(
	'wp_head',
	function () {
		if ( ! hd_is_public_site() ) {
			return;
		}
		if ( is_user_logged_in() && current_user_can( 'edit_posts' ) && ! hd_opt( 'track_admins' ) ) {
			return;
		}
		$ga = trim( (string) hd_opt( 'ga4_id' ) );
		if ( $ga && preg_match( '/^G-[A-Z0-9]+$/', $ga ) ) {
			printf(
				"<script async src=\"https://www.googletagmanager.com/gtag/js?id=%1\$s\"></script>\n<script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag('js',new Date());gtag('config','%1\$s');</script>\n",
				esc_attr( $ga )
			);
		}
	},
	5
);

/* Meta Pixel. Runs last and only if no plugin has already loaded a Pixel, so visits are never counted twice. */
add_action(
	'wp_head',
	function () {
		if ( ! hd_is_public_site() || ( is_user_logged_in() && current_user_can( 'edit_posts' ) && ! hd_opt( 'track_admins' ) ) ) {
			return;
		}
		$px = trim( (string) hd_opt( 'meta_pixel_id' ) );
		if ( $px && ctype_digit( $px ) ) {
			printf(
				"<script>if(!window.fbq){!function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';n.queue=[];t=b.createElement(e);t.async=!0;t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window,document,'script','https://connect.facebook.net/en_US/fbevents.js');fbq('init','%1\$s');fbq('track','PageView');}</script>\n<noscript><img height=\"1\" width=\"1\" style=\"display:none\" alt=\"\" src=\"https://www.facebook.com/tr?id=%1\$s&ev=PageView&noscript=1\"></noscript>\n",
				esc_attr( $px )
			);
		}
	},
	99
);

/* Contact Form 7: keep its own CSS out; the theme styles forms. */
add_filter( 'wpcf7_load_css', '__return_false' );

/* Elementor: let the theme own colours and fonts. */
add_action(
	'after_switch_theme',
	function () {
		update_option( 'elementor_disable_color_schemes', 'yes' );
		update_option( 'elementor_disable_typography_schemes', 'yes' );
		update_option( 'elementor_load_fa4_shim', '' );
	}
);

/* Resized copies of PNG uploads are saved as WebP (about a tenth of the weight). Originals are untouched. */
add_filter(
	'image_editor_output_format',
	function ( $formats ) {
		if ( wp_image_editor_supports( array( 'mime_type' => 'image/webp' ) ) ) {
			$formats['image/png'] = 'image/webp';
		}
		return $formats;
	}
);
