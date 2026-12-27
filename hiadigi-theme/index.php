<?php
/**
 * Fallback for blog, archives and search.
 *
 * @package HiaDigi
 */

defined( 'ABSPATH' ) || exit;
get_header();

if ( is_search() ) {
	/* translators: %s: search query */
	$hd_title = sprintf( __( 'Results for {%s}', 'hiadigi' ), get_search_query() );
	$hd_chip  = __( 'Search', 'hiadigi' );
} elseif ( is_home() ) {
	$hd_title = get_the_title( (int) get_option( 'page_for_posts' ) ) ?: __( 'Insights', 'hiadigi' );
	$hd_chip  = __( 'Blog', 'hiadigi' );
} else {
	$hd_title = is_post_type_archive() ? post_type_archive_title( '', false ) : wp_strip_all_tags( get_the_archive_title() );
	$hd_chip  = __( 'Archive', 'hiadigi' );
}

get_template_part(
	'template-parts/page-head',
	null,
	array(
		'title' => $hd_title,
		'chip'  => $hd_chip,
		'text'  => is_archive() ? wp_strip_all_tags( get_the_archive_description() ) : '',
		'after' => is_search() ? get_search_form( array( 'echo' => false ) ) : '',
	)
);
?>
<section class="sec sec--flush-top" data-theme="light">
	<div class="container">
		<?php if ( have_posts() ) : ?>
			<div class="posts__side">
				<?php
				while ( have_posts() ) :
					the_post();
					get_template_part( 'template-parts/card-post' );
				endwhile;
				?>
			</div>
			<?php
			the_posts_pagination(
				array(
					'mid_size'  => 1,
					'prev_text' => '←<span class="screen-reader-text">' . esc_html__( 'Previous', 'hiadigi' ) . '</span>',
					'next_text' => '<span class="screen-reader-text">' . esc_html__( 'Next', 'hiadigi' ) . '</span>→',
				)
			);
			?>
		<?php else : ?>
			<div class="prose">
				<p><?php esc_html_e( 'Nothing here yet. Try a search, or head back to the homepage.', 'hiadigi' ); ?></p>
			</div>
			<p style="margin-top:2rem"><?php echo hd_button( array( 'label' => __( 'Back to home', 'hiadigi' ), 'url' => home_url( '/' ), 'style' => 'dark', 'icon' => 'arrow-right' ) ); // phpcs:ignore ?></p>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();
