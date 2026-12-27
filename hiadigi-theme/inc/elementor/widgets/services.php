<?php
/**
 * Services: horizontal accordion of vertical cards (stacks on mobile).
 *
 * @package HiaDigi
 */

defined( 'ABSPATH' ) || exit;

use Elementor\Controls_Manager;
use Elementor\Repeater;

class HD_Services extends HD_Widget {

	public function get_name() {
		return 'hd_services';
	}

	public function get_title() {
		return __( 'HiaDigi · Services accordion', 'hiadigi' );
	}

	public function get_icon() {
		return 'eicon-accordion';
	}

	protected function register_controls() {
		$this->head_controls();
		$this->start_controls_section( 'svc', array( 'label' => __( 'Services', 'hiadigi' ) ) );
		$r = new Repeater();
		$r->add_control( 'title', array( 'label' => __( 'Title', 'hiadigi' ), 'type' => Controls_Manager::TEXT ) );
		$r->add_control( 'short', array( 'label' => __( 'Short title (vertical label)', 'hiadigi' ), 'type' => Controls_Manager::TEXT ) );
		$r->add_control( 'desc', array( 'label' => __( 'Description', 'hiadigi' ), 'type' => Controls_Manager::TEXTAREA ) );
		$r->add_control( 'items', array( 'label' => __( 'What\'s included (one per line)', 'hiadigi' ), 'type' => Controls_Manager::TEXTAREA ) );
		$r->add_control( 'note', array( 'label' => __( 'Highlight tag', 'hiadigi' ), 'type' => Controls_Manager::TEXT ) );
		$r->add_control( 'link', array( 'label' => __( 'Service page', 'hiadigi' ), 'type' => Controls_Manager::URL ) );
		$r->add_control( 'mock', array( 'label' => __( 'Illustration', 'hiadigi' ), 'type' => Controls_Manager::SELECT, 'options' => hd_mock_types(), 'default' => 'seo' ) );
		$this->repeater( 'services', __( 'Services', 'hiadigi' ), $r, array(), '{{{ title }}}' );
		$this->number( 'active', __( 'Open card on load', 'hiadigi' ), 1, 1, 12 );
		$this->text( 'included_label', __( '"Included" label', 'hiadigi' ), __( 'What\'s included', 'hiadigi' ) );
		$this->text( 'explore_label', __( 'Card button label', 'hiadigi' ), __( 'Explore', 'hiadigi' ) );
		$this->text( 'hint', __( 'Hint under cards', 'hiadigi' ), __( 'Click a channel to open it', 'hiadigi' ) );
		$this->end_controls_section();
		$this->anchor_control();
	}

	protected function render() {
		$s      = $this->get_settings_for_display();
		$list   = (array) $s['services'];
		$n      = count( $list );
		$active = max( 0, min( $n - 1, (int) $s['active'] - 1 ) );
		$uid    = 'svc-' . $this->get_id();
		$this->open( 'sec sec--services', 'light' );
		echo '<div class="container">';
		$this->render_head( $s );
		if ( ! $n ) {
			$this->editor_notice( __( 'Add services in the widget settings.', 'hiadigi' ) );
			echo '</div></section>';
			return;
		}
		?>
		<div class="svc" data-svc data-reveal="fade">
			<?php
			foreach ( $list as $i => $it ) :
				$is    = $i === $active;
				$short = $it['short'] ? $it['short'] : $it['title'];
				$items = array_filter( array_map( 'trim', explode( "\n", (string) $it['items'] ) ) );
				$pid   = $uid . '-' . $i;
				?>
				<article class="svc__card svc__card--v<?php echo (int) ( $i % 8 ) + 1; ?><?php echo $is ? ' is-active' : ''; ?>" data-svc-card data-name="<?php echo esc_attr( $short ); ?>">
					<button class="svc__rail" type="button" aria-expanded="<?php echo $is ? 'true' : 'false'; ?>" aria-controls="<?php echo esc_attr( $pid ); ?>">
						<span class="svc__num"><?php echo esc_html( hd_num( $i + 1 ) ); ?></span>
						<span class="svc__vtitle"><?php echo esc_html( $short ); ?></span>
						<span class="svc__plus" aria-hidden="true"><?php echo hd_icon( $is ? 'minus' : 'plus' ); // phpcs:ignore ?></span>
						<span class="screen-reader-text"><?php echo esc_html( $it['title'] ); ?></span>
					</button>
					<div class="svc__panel" id="<?php echo esc_attr( $pid ); ?>" role="region" aria-label="<?php echo esc_attr( $it['title'] ); ?>">
						<div class="svc__visual"><?php echo hd_mock( $it['mock'] ?: 'seo', array( 'tinted' => true ) ); // phpcs:ignore ?></div>
						<div class="svc__body">
							<h3 class="h3 svc__title"><?php echo esc_html( $it['title'] ); ?></h3>
							<?php if ( $it['desc'] ) : ?>
								<p class="svc__desc"><?php echo esc_html( $it['desc'] ); ?></p>
							<?php endif; ?>
							<?php if ( $items ) : ?>
								<p class="label mono"><?php echo esc_html( $s['included_label'] ); ?></p>
								<ul class="checks">
									<?php foreach ( $items as $li ) : ?>
										<li><?php echo esc_html( $li ); ?></li>
									<?php endforeach; ?>
								</ul>
							<?php endif; ?>
							<div class="svc__foot">
								<?php if ( $it['note'] ) : ?>
									<p class="tag tag--accent"><span class="tag__dot" aria-hidden="true"></span><?php echo esc_html( $it['note'] ); ?></p>
								<?php endif; ?>
								<?php echo hd_el_button( $s['explore_label'], $it['link'], 'dark' ); // phpcs:ignore ?>
							</div>
						</div>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
		<div class="svc__progress" aria-hidden="true">
			<span class="svc__bars"><?php echo str_repeat( '<i></i>', $n ); // phpcs:ignore ?></span>
			<span class="tag tag--accent" data-svc-count><?php echo esc_html( hd_num( $active + 1 ) . ' / ' . hd_num( $n ) ); ?></span>
			<span class="mono" data-svc-name><?php echo esc_html( $list[ $active ]['short'] ?: $list[ $active ]['title'] ); ?></span>
			<?php if ( $s['hint'] ) : ?>
				<span class="mono svc__hint"><span class="dot dot--signal"></span><?php echo esc_html( $s['hint'] ); ?></span>
			<?php endif; ?>
		</div>
		<?php
		echo '</div></section>';
	}
}
