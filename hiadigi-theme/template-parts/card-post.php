<?php
/**
 * Post card (archives, search results).
 *
 * @package HiaDigi
 */

defined( 'ABSPATH' ) || exit;
$hd_cats = get_the_category();
?>
<article <?php post_class( has_post_thumbnail() ? 'post post--row' : 'post post--row post--noimg' ); ?> data-reveal>
	<?php if ( has_post_thumbnail() ) : ?>
		<a class="post__media" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true"><?php the_post_thumbnail( 'hd-card', array( 'alt' => '' ) ); ?></a>
	<?php endif; ?>
	<div class="post__body">
		<p class="post__meta mono">
			<?php if ( 'post' === get_post_type() && $hd_cats ) : ?><span class="tag"><?php echo esc_html( $hd_cats[0]->name ); ?></span><?php endif; ?>
			<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
		</p>
		<h2 class="post__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
		<?php if ( has_excerpt() || 'post' === get_post_type() ) : ?>
			<p class="post__excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 24 ) ); ?></p>
		<?php endif; ?>
		<span class="icon-btn post__arrow" aria-hidden="true"><?php echo hd_icon( 'arrow-up-right' ); // phpcs:ignore ?></span>
	</div>
</article>
