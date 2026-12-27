<?php
/**
 * Single portfolio project. Placeholder body copy (Lorem Ipsum) is never shown.
 *
 * @package HiaDigi
 */

defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	list( $hd_name, $hd_country ) = hd_split_country( get_the_title() );
	$hd_terms                     = get_the_terms( get_the_ID(), 'cpt_portfolio_group' );
	$hd_terms                     = ( $hd_terms && ! is_wp_error( $hd_terms ) ) ? $hd_terms : array();
	$hd_body                      = get_the_content();
	$hd_real                      = trim( wp_strip_all_tags( $hd_body ) ) && ! hd_is_placeholder( $hd_body );
	$hd_archive                   = home_url( '/our-portfolio/' );
	?>
	<article class="entry" data-theme="light">
		<div class="container">
			<header class="entry__head">
				<nav class="crumbs mono" aria-label="<?php esc_attr_e( 'Breadcrumb', 'hiadigi' ); ?>">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'hiadigi' ); ?></a><span aria-hidden="true">/</span>
					<a href="<?php echo esc_url( $hd_archive ); ?>"><?php esc_html_e( 'Portfolio', 'hiadigi' ); ?></a><span aria-hidden="true">/</span>
					<span aria-current="page"><?php echo esc_html( $hd_name ); ?></span>
				</nav>
				<?php echo hd_chip( $hd_terms ? $hd_terms[0]->name : __( 'Project', 'hiadigi' ) ); // phpcs:ignore ?>
				<h1 class="phero__title h-display"><?php echo esc_html( $hd_name ); ?></h1>
				<?php if ( $hd_country ) : ?><p class="mono"><?php echo esc_html( $hd_country ); ?></p><?php endif; ?>
			</header>
			<?php if ( has_post_thumbnail() ) : ?>
				<figure class="entry__media"><?php the_post_thumbnail( 'hd-wide', array( 'fetchpriority' => 'high', 'alt' => sprintf( /* translators: %s: project */ __( '%s project artwork', 'hiadigi' ), $hd_name ) ) ); ?></figure>
			<?php endif; ?>
			<div class="entry__layout">
				<aside class="entry__aside">
					<?php if ( $hd_terms ) : ?>
						<div class="tags"><?php foreach ( $hd_terms as $hd_t ) : ?><a class="tag" href="<?php echo esc_url( get_term_link( $hd_t ) ); ?>"><?php echo esc_html( $hd_t->name ); ?></a><?php endforeach; ?></div>
					<?php endif; ?>
					<?php echo hd_button( array( 'label' => __( 'All projects', 'hiadigi' ), 'url' => $hd_archive, 'style' => 'ghost', 'icon' => 'arrow-right', 'class' => 'btn--sm' ) ); // phpcs:ignore ?>
				</aside>
				<div class="prose">
					<?php
					if ( $hd_real ) {
						the_content();
					} else {
						echo '<p>' . esc_html__( 'Want results like this for your brand? Tell us about your goals and we will share how we would approach them.', 'hiadigi' ) . '</p>';
					}
					?>
					<p><?php echo hd_button( array( 'label' => hd_opt( 'footer_cta_label' ), 'url' => hd_opt( 'footer_cta_url' ), 'style' => 'dark' ) ); // phpcs:ignore ?></p>
				</div>
			</div>
		</div>
	</article>
	<?php
endwhile;
get_footer();
