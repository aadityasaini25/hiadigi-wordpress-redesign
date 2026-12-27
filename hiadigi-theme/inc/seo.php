<?php
/**
 * SEO safeguards. Yoast SEO stays in charge of titles, descriptions, canonicals,
 * schema and sitemaps; these hooks only fix structural issues found in the audit.
 *
 * @package HiaDigi
 */

defined( 'ABSPATH' ) || exit;

/*
 * Theme layout posts (header/footer builder entries of the old theme) were
 * indexable and listed in the sitemap. Keep them out of the index.
 */
add_filter(
	'wpseo_sitemap_exclude_post_type',
	function ( $excluded, $post_type ) {
		return in_array( $post_type, array( 'cpt_layouts', 'elementor_library', 'elementskit_template', 'elementskit_content' ), true ) ? true : $excluded;
	},
	10,
	2
);

add_filter(
	'wp_robots',
	function ( $robots ) {
		if ( is_singular( array( 'cpt_layouts', 'elementor_library' ) ) ) {
			$robots['noindex']  = true;
			$robots['nofollow'] = true;
		}
		return $robots;
	}
);

/*
 * Safety net for production: a staging "Discourage search engines" setting must
 * never travel to the live domain unnoticed. Shows an admin notice when the
 * site is not local/staging but blog_public is off.
 */
add_action(
	'admin_notices',
	function () {
		if ( '0' !== (string) get_option( 'blog_public' ) ) {
			return;
		}
		if ( in_array( wp_get_environment_type(), array( 'local', 'development', 'staging' ), true ) ) {
			return;
		}
		echo '<div class="notice notice-error"><p><strong>HiaDigi:</strong> ' . esc_html__( 'Search engines are blocked (Settings → Reading). Untick "Discourage search engines" on the live site.', 'hiadigi' ) . '</p></div>';
	}
);

/* Schema: Yoast outputs Organization/WebPage; add LocalBusiness details from Customizer. */
add_filter(
	'wpseo_schema_organization',
	function ( $data ) {
		$phone   = hd_opt( 'phone' );
		$address = hd_opt( 'address' );
		if ( $phone ) {
			$data['telephone'] = $phone;
		}
		if ( hd_opt( 'email' ) ) {
			$data['email'] = hd_opt( 'email' );
		}
		if ( $address ) {
			$data['address'] = array( '@type' => 'PostalAddress', 'streetAddress' => $address );
		}
		$same = array_values( wp_list_pluck( hd_socials(), 'url' ) );
		if ( $same ) {
			$data['sameAs'] = array_values( array_unique( array_merge( $data['sameAs'] ?? array(), $same ) ) );
		}
		return $data;
	}
);
