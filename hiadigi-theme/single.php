<?php
/**
 * Single blog post.
 *
 * @package HiaDigi
 */

defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	$hd_cats = get_the_category();
	?>
	<article <?php post_class( 'entry' ); ?> data-theme="light">
		<div class="container">
			<header class="entry__head">
				<nav class="crumbs mono" aria-label="<?php esc_attr_e( 'Breadcrumb', 'hiadigi' ); ?>">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'hiadigi' ); ?></a><span aria-hidden="true">/</span>
					<?php if ( get_option( 'page_for_posts' ) ) : ?>
						<a href="<?php echo esc_url( get_permalink( (int) get_option( 'page_for_posts' ) ) ); ?>"><?php echo esc_html( get_the_title( (int) get_option( 'page_for_posts' ) ) ); ?></a><span aria-hidden="true">/</span>
					<?php endif; ?>
					<span aria-current="page"><?php the_title(); ?></span>
				</nav>
				<?php if ( $hd_cats ) : ?><?php echo hd_chip( $hd_cats[0]->name ); // phpcs:ignore ?><?php endif; ?>
				<h1 class="phero__title h-display"><?php the_title(); ?></h1>
			</header>
			<?php if ( has_post_thumbnail() ) : ?>
				<figure class="entry__media"><?php the_post_thumbnail( 'hd-wide', array( 'fetchpriority' => 'high' ) ); ?></figure>
			<?php endif; ?>
			<div class="entry__layout">
				<aside class="entry__aside mono">
					<p><time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time></p>
					<p><?php the_author(); ?></p>
				</aside>
				<div class="prose"><?php the_content(); ?></div>
			</div>
		</div>
	</article>
	<?php
endwhile;
get_footer();
