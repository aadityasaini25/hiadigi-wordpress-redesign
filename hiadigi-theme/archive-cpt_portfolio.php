<?php
/**
 * Portfolio archive (/portfolio/) and portfolio group archives.
 *
 * @package HiaDigi
 */

defined( 'ABSPATH' ) || exit;
get_header();
$hd_term  = is_tax( 'cpt_portfolio_group' ) ? get_queried_object() : null;
$hd_posts = get_posts(
	array(
		'post_type'      => 'cpt_portfolio',
		'posts_per_page' => -1,
		'orderby'        => array( 'menu_order' => 'ASC', 'date' => 'DESC' ),
		'tax_query'      => $hd_term ? array( array( 'taxonomy' => 'cpt_portfolio_group', 'terms' => $hd_term->term_id ) ) : array(), // phpcs:ignore
		'no_found_rows'  => true,
	)
);
get_template_part(
	'template-parts/page-head',
	null,
	array(
		'title' => $hd_term ? $hd_term->name : __( 'Selected {work}', 'hiadigi' ),
		'chip'  => __( 'Portfolio', 'hiadigi' ),
		'theme' => 'dark',
	)
);
?>
<section class="sec sec--pgrid sec--flush-top" data-theme="dark">
	<div class="container">
		<?php
		if ( $hd_posts ) {
			hd_render_pgrid( $hd_posts );
		}
		?>
	</div>
</section>
<?php
get_footer();
