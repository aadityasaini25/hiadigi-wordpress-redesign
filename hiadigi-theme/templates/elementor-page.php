<?php
/**
 * Elementor page: full-width content between the theme header and footer.
 *
 * @package HiaDigi
 */

defined( 'ABSPATH' ) || exit;

get_header();
while ( have_posts() ) {
	the_post();
	the_content();
}
get_footer();
