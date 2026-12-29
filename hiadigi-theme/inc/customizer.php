<?php
/**
 * Site-wide settings: Appearance → Customize → HiaDigi.
 *
 * @package HiaDigi
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'customize_register',
	function ( WP_Customize_Manager $wp ) {
		$wp->add_panel( 'hd_panel', array( 'title' => __( 'HiaDigi', 'hiadigi' ), 'priority' => 20 ) );

		$sections = array(
			'hd_brand'    => __( 'Brand & header', 'hiadigi' ),
			'hd_contact'  => __( 'Contact details', 'hiadigi' ),
			'hd_social'   => __( 'Social profiles', 'hiadigi' ),
			'hd_footer'   => __( 'Footer', 'hiadigi' ),
			'hd_tracking' => __( 'Analytics & tracking', 'hiadigi' ),
		);
		foreach ( $sections as $id => $title ) {
			$wp->add_section( $id, array( 'title' => $title, 'panel' => 'hd_panel' ) );
		}

		$fields = array(
			// key => [section, label, type, sanitize]
			'logo_light'       => array( 'hd_brand', __( 'Logo for dark backgrounds', 'hiadigi' ), 'image', 'esc_url_raw' ),
			'header_cta_label' => array( 'hd_brand', __( 'Header button label', 'hiadigi' ), 'text', 'sanitize_text_field' ),
			'header_cta_url'   => array( 'hd_brand', __( 'Header button link', 'hiadigi' ), 'url', 'esc_url_raw' ),

			'email'            => array( 'hd_contact', __( 'E-mail', 'hiadigi' ), 'email', 'sanitize_email' ),
			'phone'            => array( 'hd_contact', __( 'Phone (as displayed)', 'hiadigi' ), 'text', 'sanitize_text_field' ),
			'whatsapp'         => array( 'hd_contact', __( 'WhatsApp number (digits, with country code)', 'hiadigi' ), 'text', 'sanitize_text_field' ),
			'address'          => array( 'hd_contact', __( 'Office address', 'hiadigi' ), 'textarea', 'sanitize_textarea_field' ),
			'map_url'          => array( 'hd_contact', __( 'Map link (Google Maps URL)', 'hiadigi' ), 'url', 'esc_url_raw' ),
			'google_reviews_url' => array( 'hd_contact', __( 'Google reviews link (Google Business Profile)', 'hiadigi' ), 'url', 'esc_url_raw' ),
			'availability'     => array( 'hd_contact', __( 'Availability (e.g. Available 24/7)', 'hiadigi' ), 'text', 'sanitize_text_field' ),
			'availability_note' => array( 'hd_contact', __( 'Availability note (footer, second line)', 'hiadigi' ), 'text', 'sanitize_text_field' ),
			'timezone'         => array( 'hd_contact', __( 'Office time zone (e.g. Asia/Kolkata)', 'hiadigi' ), 'text', 'sanitize_text_field' ),
			'time_label'       => array( 'hd_contact', __( 'Office city label', 'hiadigi' ), 'text', 'sanitize_text_field' ),
			'legal_name'       => array( 'hd_contact', __( 'Legal company name', 'hiadigi' ), 'text', 'sanitize_text_field' ),

			'facebook'         => array( 'hd_social', 'Facebook', 'url', 'esc_url_raw' ),
			'instagram'        => array( 'hd_social', 'Instagram', 'url', 'esc_url_raw' ),
			'linkedin'         => array( 'hd_social', 'LinkedIn', 'url', 'esc_url_raw' ),
			'youtube'          => array( 'hd_social', 'YouTube', 'url', 'esc_url_raw' ),
			'x'                => array( 'hd_social', 'X (Twitter)', 'url', 'esc_url_raw' ),

			'footer_blurb'     => array( 'hd_footer', __( 'Footer intro text', 'hiadigi' ), 'textarea', 'sanitize_textarea_field' ),
			'footer_cta_label' => array( 'hd_footer', __( 'Footer button label', 'hiadigi' ), 'text', 'sanitize_text_field' ),
			'footer_cta_url'   => array( 'hd_footer', __( 'Footer button link', 'hiadigi' ), 'url', 'esc_url_raw' ),
			'wordmark'         => array( 'hd_footer', __( 'Large footer wordmark', 'hiadigi' ), 'text', 'sanitize_text_field' ),
			'bark_url'         => array( 'hd_footer', __( 'Directory listing link (bottom bar)', 'hiadigi' ), 'url', 'esc_url_raw' ),

			'ga4_id'           => array( 'hd_tracking', __( 'Google Analytics 4 measurement ID (G-…)', 'hiadigi' ), 'text', 'sanitize_text_field' ),
			'meta_pixel_id'    => array( 'hd_tracking', __( 'Meta Pixel ID', 'hiadigi' ), 'text', 'sanitize_text_field' ),
			'google_verify'    => array( 'hd_tracking', __( 'Google Search Console verification code', 'hiadigi' ), 'text', 'sanitize_text_field' ),
			'track_admins'     => array( 'hd_tracking', __( 'Also track logged-in editors', 'hiadigi' ), 'checkbox', 'absint' ),
		);

		foreach ( $fields as $key => $f ) {
			list( $section, $label, $type, $sanitize ) = $f;
			$wp->add_setting( 'hd_' . $key, array( 'default' => '', 'sanitize_callback' => $sanitize, 'transport' => 'refresh' ) );
			if ( 'image' === $type ) {
				$wp->add_control( new WP_Customize_Image_Control( $wp, 'hd_' . $key, array( 'label' => $label, 'section' => $section ) ) );
			} else {
				$wp->add_control( 'hd_' . $key, array( 'label' => $label, 'section' => $section, 'type' => $type ) );
			}
		}
	}
);

/** Social profiles that have a URL, in display order. */
function hd_socials(): array {
	$out = array();
	foreach ( array( 'instagram' => 'Instagram', 'facebook' => 'Facebook', 'linkedin' => 'LinkedIn', 'youtube' => 'YouTube', 'x' => 'X' ) as $k => $label ) {
		$url = hd_opt( $k );
		if ( $url ) {
			$out[ $k ] = array( 'label' => $label, 'url' => $url );
		}
	}
	return $out;
}

/** tel: link for the displayed phone. */
function hd_tel( string $phone ): string {
	return 'tel:' . preg_replace( '/[^0-9+]/', '', $phone );
}
