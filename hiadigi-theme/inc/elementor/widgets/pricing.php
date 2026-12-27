<?php
/**
 * Pricing (dark): plan cards.
 *
 * @package HiaDigi
 */

defined( 'ABSPATH' ) || exit;

use Elementor\Controls_Manager;
use Elementor\Repeater;

class HD_Pricing extends HD_Widget {

	public function get_name() {
		return 'hd_pricing';
	}

	public function get_title() {
		return __( 'HiaDigi · Pricing', 'hiadigi' );
	}

	public function get_icon() {
		return 'eicon-price-table';
	}

	protected function register_controls() {
		$this->head_controls();
		$this->start_controls_section( 'p', array( 'label' => __( 'Plans', 'hiadigi' ) ) );
		$r = new Repeater();
		$r->add_control( 'name', array( 'label' => __( 'Plan name', 'hiadigi' ), 'type' => Controls_Manager::TEXT ) );
		$r->add_control( 'sub', array( 'label' => __( 'Subtitle', 'hiadigi' ), 'type' => Controls_Manager::TEXT ) );
		$r->add_control( 'currency', array( 'label' => __( 'Currency symbol', 'hiadigi' ), 'type' => Controls_Manager::TEXT, 'default' => '$' ) );
		$r->add_control( 'price', array( 'label' => __( 'Price', 'hiadigi' ), 'type' => Controls_Manager::TEXT ) );
		$r->add_control( 'period', array( 'label' => __( 'Period', 'hiadigi' ), 'type' => Controls_Manager::TEXT, 'default' => '/mo' ) );
		$r->add_control( 'billing', array( 'label' => __( 'Billing line', 'hiadigi' ), 'type' => Controls_Manager::TEXT ) );
		$r->add_control( 'features', array( 'label' => __( 'Features (one per line)', 'hiadigi' ), 'type' => Controls_Manager::TEXTAREA ) );
		$r->add_control( 'btn_label', array( 'label' => __( 'Button label', 'hiadigi' ), 'type' => Controls_Manager::TEXT ) );
		$r->add_control( 'btn_link', array( 'label' => __( 'Button link', 'hiadigi' ), 'type' => Controls_Manager::URL ) );
		$r->add_control( 'featured', array( 'label' => __( 'Highlight this plan', 'hiadigi' ), 'type' => Controls_Manager::SWITCHER, 'return_value' => 'yes' ) );
		$r->add_control( 'badge', array( 'label' => __( 'Badge text', 'hiadigi' ), 'type' => Controls_Manager::TEXT ) );
		$this->repeater( 'plans', __( 'Plans', 'hiadigi' ), $r, array(), '{{{ name }}}' );
		$this->text( 'foot_note', __( 'Footnote', 'hiadigi' ), '' );
		$this->text( 'foot_btn_label', __( 'Footnote button', 'hiadigi' ), '' );
		$this->url( 'foot_btn_link', __( 'Footnote button link', 'hiadigi' ) );
		$this->end_controls_section();
		$this->anchor_control();
	}

	protected function render() {
		$s     = $this->get_settings_for_display();
		$plans = (array) $s['plans'];
		$this->open( 'sec sec--pricing', 'dark' );
		echo '<div class="container">';
		$this->render_head( $s, 'ghost' );
		?>
		<div class="plans" style="--n:<?php echo (int) max( 1, min( 4, count( $plans ) ) ); ?>">
			<?php foreach ( $plans as $i => $p ) : ?>
				<?php $feat = 'yes' === ( $p['featured'] ?? '' ); ?>
				<article class="plan<?php echo $feat ? ' plan--featured' : ''; ?>" data-reveal style="--d:<?php echo esc_attr( $i * 0.08 ); ?>s">
					<div class="plan__top"><span class="mono"><?php echo esc_html( hd_num( $i + 1 ) ); ?></span><?php echo $p['badge'] ? '<span class="plan__badge"><i aria-hidden="true">★</i>' . esc_html( $p['badge'] ) . '</span>' : ''; ?></div>
					<h3 class="h4 plan__name"><?php echo esc_html( $p['name'] ); ?></h3>
					<?php if ( $p['sub'] ) : ?><p class="plan__sub"><?php echo esc_html( $p['sub'] ); ?></p><?php endif; ?>
					<p class="plan__price"><span class="plan__cur"><?php echo esc_html( $p['currency'] ); ?></span><span class="plan__amt"><?php echo esc_html( $p['price'] ); ?></span><span class="plan__per mono"><?php echo esc_html( $p['period'] ); ?></span></p>
					<?php if ( $p['billing'] ) : ?><p class="plan__bill mono"><span class="dot" aria-hidden="true"></span><?php echo esc_html( $p['billing'] ); ?></p><?php endif; ?>
					<hr class="rule">
					<ul class="checks">
						<?php foreach ( array_filter( array_map( 'trim', explode( "\n", (string) $p['features'] ) ) ) as $f ) : ?>
							<li><?php echo esc_html( $f ); ?></li>
						<?php endforeach; ?>
					</ul>
					<?php echo hd_el_button( $p['btn_label'], $p['btn_link'], $feat ? 'accent' : 'glass', 'calendar' ); // phpcs:ignore ?>
				</article>
			<?php endforeach; ?>
		</div>
		<?php if ( $s['foot_note'] || $s['foot_btn_label'] ) : ?>
			<div class="plans__foot">
				<p class="mono"><span class="dot dot--signal" aria-hidden="true"></span><?php echo esc_html( $s['foot_note'] ); ?></p>
				<?php echo hd_el_button( $s['foot_btn_label'], $s['foot_btn_link'], 'ghost' ); // phpcs:ignore ?>
			</div>
		<?php endif; ?>
		<?php
		echo '</div></section>';
	}
}
