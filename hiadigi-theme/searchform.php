<?php
/**
 * Search form.
 *
 * @package HiaDigi
 */

defined( 'ABSPATH' ) || exit;
$hd_id = wp_unique_id( 'search-' );
?>
<form role="search" method="get" class="searchform" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="screen-reader-text" for="<?php echo esc_attr( $hd_id ); ?>"><?php esc_html_e( 'Search for:', 'hiadigi' ); ?></label>
	<input type="search" id="<?php echo esc_attr( $hd_id ); ?>" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Search the site…', 'hiadigi' ); ?>">
	<button type="submit" class="btn btn--dark"><span class="btn__label"><?php esc_html_e( 'Search', 'hiadigi' ); ?></span><span class="btn__icon"><?php echo hd_icon( 'arrow-right' ); // phpcs:ignore ?></span></button>
</form>
