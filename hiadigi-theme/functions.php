<?php
/**
 * HiaDigi child theme bootstrap.
 *
 * @package HiaDigi
 */

defined( 'ABSPATH' ) || exit;

define( 'HD_VERSION', '1.0.0' );
define( 'HD_DIR', get_stylesheet_directory() );
define( 'HD_URI', get_stylesheet_directory_uri() );

require_once HD_DIR . '/inc/helpers.php';
require_once HD_DIR . '/inc/mocks.php';
require_once HD_DIR . '/inc/setup.php';
require_once HD_DIR . '/inc/customizer.php';
require_once HD_DIR . '/inc/post-types.php';
require_once HD_DIR . '/inc/menus.php';
require_once HD_DIR . '/inc/seo.php';
require_once HD_DIR . '/inc/elementor.php';

if ( is_admin() || ( defined( 'WP_CLI' ) && WP_CLI ) ) {
	require_once HD_DIR . '/setup/importer.php';
}
