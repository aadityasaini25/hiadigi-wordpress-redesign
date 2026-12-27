<?php
/* Plugin Name: Local mail catcher (LOCAL PREVIEW ONLY - never deploy) */
add_filter( 'pre_wp_mail', function ( $r, $atts ) {
	file_put_contents( WP_CONTENT_DIR . '/local-mail.log', wp_json_encode( $atts, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES ) . "\n---\n", FILE_APPEND );
	return true;
}, 10, 2 );
