<?php
/**
 * Services archive (/services/). The post type only holds the "Our Journey"
 * milestones, so this URL lists the service pages from the Services menu
 * (Appearance → Menus) instead of an empty or unrelated archive.
 *
 * @package HiaDigi
 */

defined( 'ABSPATH' ) || exit;
get_header();

$hd_locations = get_nav_menu_locations();
$hd_items     = ! empty( $hd_locations['footer_services'] ) ? wp_get_nav_menu_items( $hd_locations['footer_services'] ) : array();

get_template_part(
	'template-parts/page-head',
	null,
	array(
		'title' => __( 'All {services}', 'hiadigi' ),
		'chip'  => __( 'Services', 'hiadigi' ),
	)
);
?>
<section class="sec sec--flush-top" data-theme="light">
	<div class="container">
		<?php if ( $hd_items ) : ?>
			<ol class="rows">
				<?php foreach ( array_values( $hd_items ) as $hd_i => $hd_item ) : ?>
					<li data-reveal>
						<a class="rows__link" href="<?php echo esc_url( $hd_item->url ); ?>">
							<span class="mono rows__num" aria-hidden="true"><?php echo esc_html( hd_num( $hd_i + 1 ) ); ?></span>
							<span class="h3 rows__title"><?php echo esc_html( $hd_item->title ); ?></span>
							<span class="rows__icon"><?php echo hd_icon( 'arrow-up-right' ); // phpcs:ignore ?></span>
						</a>
					</li>
				<?php endforeach; ?>
			</ol>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();
