<?php
/**
 * Portfolio showcase (dark): project tabs + large image panel. Pulls Portfolio entries.
 *
 * @package HiaDigi
 */

defined( 'ABSPATH' ) || exit;

class HD_Work_Showcase extends HD_Widget {

	public function get_name() {
		return 'hd_work_showcase';
	}

	public function get_title() {
		return __( 'HiaDigi · Portfolio showcase', 'hiadigi' );
	}

	public function get_icon() {
		return 'eicon-gallery-grid';
	}

	protected function register_controls() {
		$this->head_controls();
		$this->start_controls_section( 'q', array( 'label' => __( 'Projects', 'hiadigi' ) ) );
		$this->help( 'q_help', __( 'Projects come from Portfolio (wp-admin → Portfolio). Order follows the "Order" field, then newest first.', 'hiadigi' ) );
		$this->number( 'count', __( 'Number of projects', 'hiadigi' ), 6, 2, 8 );
		$this->text( 'ids', __( 'Specific project IDs (optional, comma separated)', 'hiadigi' ), '' );
		$this->text( 'view_label', __( 'Project button label', 'hiadigi' ), __( 'View project', 'hiadigi' ) );
		$this->end_controls_section();
		$this->anchor_control();
	}

	protected function render() {
		$s    = $this->get_settings_for_display();
		$args = array( 'post_type' => 'cpt_portfolio', 'posts_per_page' => (int) $s['count'], 'orderby' => array( 'menu_order' => 'ASC', 'date' => 'DESC' ), 'no_found_rows' => true );
		$ids  = array_filter( array_map( 'absint', explode( ',', (string) $s['ids'] ) ) );
		if ( $ids ) {
			$args['post__in'] = $ids;
			$args['orderby']  = 'post__in';
		}
		$posts = get_posts( $args );
		$this->open( 'sec sec--work', 'dark' );
		echo '<div class="container">';
		$this->render_head( $s, 'ghost' );
		if ( ! $posts ) {
			$this->editor_notice( __( 'No portfolio projects found.', 'hiadigi' ) );
			echo '</div></section>';
			return;
		}
		$uid = 'work-' . $this->get_id();
		?>
		<div class="work" data-tabs>
			<div class="work__tabs" role="tablist" style="--n:<?php echo (int) count( $posts ); ?>" data-reveal>
				<?php
				foreach ( $posts as $i => $p ) :
					list( $name, $country ) = hd_split_country( get_the_title( $p ) );
					$cats                   = get_the_terms( $p, 'cpt_portfolio_group' );
					$cat                    = $cats && ! is_wp_error( $cats ) ? $cats[0]->name : '';
					?>
					<button class="work__tab<?php echo 0 === $i ? ' is-active' : ''; ?>" type="button" role="tab" id="<?php echo esc_attr( $uid . '-t' . $i ); ?>" aria-selected="<?php echo 0 === $i ? 'true' : 'false'; ?>" aria-controls="<?php echo esc_attr( $uid . '-p' . $i ); ?>" tabindex="<?php echo 0 === $i ? '0' : '-1'; ?>">
						<span class="work__thumb"><?php echo get_the_post_thumbnail( $p, 'thumbnail', array( 'alt' => '', 'loading' => 'lazy' ) ); ?></span>
						<span class="work__tab-text"><strong><?php echo esc_html( $name ); ?></strong><span class="mono"><?php echo esc_html( $country ?: $cat ); ?></span></span>
					</button>
				<?php endforeach; ?>
			</div>
			<div class="work__panels">
				<?php
				foreach ( $posts as $i => $p ) :
					list( $name, $country ) = hd_split_country( get_the_title( $p ) );
					$cats                   = get_the_terms( $p, 'cpt_portfolio_group' );
					$cats                   = $cats && ! is_wp_error( $cats ) ? $cats : array();
					$cat                    = $cats ? $cats[0]->name : '';
					$link                   = hd_portfolio_link( $p->ID );
					$exc                    = has_excerpt( $p ) ? get_the_excerpt( $p ) : '';
					if ( hd_is_placeholder( $exc ) ) {
						$exc = ''; // Hide theme demo text still stored on some projects.
					}
					?>
					<div class="work__panel<?php echo 0 === $i ? ' is-active' : ''; ?>" role="tabpanel" id="<?php echo esc_attr( $uid . '-p' . $i ); ?>" aria-labelledby="<?php echo esc_attr( $uid . '-t' . $i ); ?>"<?php echo 0 === $i ? '' : ' hidden'; ?>>
						<div class="work__media">
							<?php echo get_the_post_thumbnail( $p, 'hd-wide', array( 'alt' => sprintf( /* translators: %s project */ __( '%s project artwork', 'hiadigi' ), $name ), 'loading' => 'lazy', 'sizes' => '(min-width: 1400px) 1324px, 92vw' ) ); ?>
							<span class="tag tag--light work__badge"><span class="tag__dot" aria-hidden="true"></span><?php echo esc_html( trim( $name . ( $country ? ' · ' . $country : '' ) ) ); ?></span>
						</div>
						<div class="work__meta">
							<div>
								<p class="mono"><?php echo esc_html( $country ?: __( 'Client project', 'hiadigi' ) ); ?></p>
								<h3 class="h4 work__title"><?php echo esc_html( $name ); ?></h3>
							</div>
							<div class="work__side">
								<?php if ( $exc ) : ?>
									<p><?php echo esc_html( $exc ); ?></p>
								<?php endif; ?>
								<div class="work__row">
									<?php if ( $cats ) : ?>
										<ul class="work__tags">
											<?php foreach ( $cats as $c ) : ?>
												<li class="tag"><?php echo esc_html( $c->name ); ?></li>
											<?php endforeach; ?>
										</ul>
									<?php endif; ?>
									<?php echo hd_button( array( 'label' => $s['view_label'], 'url' => $link, 'style' => 'accent', 'icon' => 'arrow-right' ) ); // phpcs:ignore ?>
								</div>
							</div>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
		<?php
		echo '</div></section>';
	}
}
