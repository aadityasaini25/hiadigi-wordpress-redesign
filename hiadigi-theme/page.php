<?php
/**
 * Pages not built with Elementor.
 *
 * @package HiaDigi
 */

defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	get_template_part( 'template-parts/page-head', null, array( 'title' => get_the_title() ) );
	?>
	<section class="sec sec--flush-top" data-theme="light">
		<div class="container">
			<div class="prose" style="max-width:48rem"><?php the_content(); ?></div>
		</div>
	</section>
	<?php
endwhile;
get_footer();
