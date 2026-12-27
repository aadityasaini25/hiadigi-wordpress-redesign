<?php
/**
 * Latest articles: one large + two row cards. Hides itself when there are no posts.
 *
 * @package HiaDigi
 */

defined( 'ABSPATH' ) || exit;

class HD_Posts extends HD_Widget {

	public function get_name() {
		return 'hd_posts';
	}

	public function get_title() {
		return __( 'HiaDigi · Latest articles', 'hiadigi' );
	}

	public function get_icon() {
		return 'eicon-post-list';
	}

	protected function register_controls() {
		$this->head_controls();
		$this->anchor_control();
	}

	/** Rough reading time. */
	private function minutes( WP_Post $p ): int {
		return max( 1, (int) round( str_word_count( wp_strip_all_tags( $p->post_content ) ) / 220 ) );
	}

	private function meta( WP_Post $p ): string {
		$cats = get_the_category( $p->ID );
		$out  = $cats ? '<span class="tag tag--ink">' . esc_html( $cats[0]->name ) . '</span>' : '';
		$out .= '<time class="mono" datetime="' . esc_attr( get_the_date( 'c', $p ) ) . '">' . esc_html( get_the_date( 'M j, Y', $p ) ) . '</time>';
		/* translators: %d minutes */
		$out .= '<span class="tag">' . esc_html( sprintf( __( '%d min read', 'hiadigi' ), $this->minutes( $p ) ) ) . '</span>';
		return '<div class="post__meta">' . $out . '</div>';
	}

	protected function render() {
		$s     = $this->get_settings_for_display();
		$posts = get_posts( array( 'post_type' => 'post', 'posts_per_page' => 3, 'no_found_rows' => true ) );
		if ( ! $posts ) {
			$this->editor_notice( __( 'Latest articles: hidden on the site until the first blog post is published.', 'hiadigi' ) );
			return;
		}
		$lead = array_shift( $posts );
		$this->open( 'sec sec--posts', 'light' );
		echo '<div class="container">';
		$this->render_head( $s );
		?>
		<div class="posts">
			<article class="post post--lead" data-reveal>
				<a class="post__media" href="<?php echo esc_url( get_permalink( $lead ) ); ?>" tabindex="-1" aria-hidden="true"><?php echo get_the_post_thumbnail( $lead, 'hd-card', array( 'alt' => '' ) ); ?></a>
				<?php echo $this->meta( $lead ); // phpcs:ignore ?>
				<h3 class="post__title"><a href="<?php echo esc_url( get_permalink( $lead ) ); ?>"><?php echo esc_html( get_the_title( $lead ) ); ?></a></h3>
				<p class="post__excerpt"><?php echo esc_html( get_the_excerpt( $lead ) ); ?></p>
			</article>
			<div class="posts__side">
				<?php foreach ( $posts as $i => $p ) : ?>
					<article class="post post--row" data-reveal style="--d:<?php echo esc_attr( ( $i + 1 ) * 0.1 ); ?>s">
						<a class="post__media" href="<?php echo esc_url( get_permalink( $p ) ); ?>" tabindex="-1" aria-hidden="true"><?php echo get_the_post_thumbnail( $p, 'hd-card', array( 'alt' => '' ) ); ?></a>
						<div class="post__body">
							<?php echo $this->meta( $p ); // phpcs:ignore ?>
							<h3 class="post__title"><a href="<?php echo esc_url( get_permalink( $p ) ); ?>"><?php echo esc_html( get_the_title( $p ) ); ?></a></h3>
							<p class="post__excerpt"><?php echo esc_html( get_the_excerpt( $p ) ); ?></p>
							<span class="icon-btn post__arrow" aria-hidden="true"><?php echo hd_icon( 'arrow-up-right' ); // phpcs:ignore ?></span>
						</div>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
		<?php
		echo '</div></section>';
	}
}
