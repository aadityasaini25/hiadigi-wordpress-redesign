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
		$r->add_control( 'units', array( 'label' => __( 'Keywords in this plan (for the slider)', 'hiadigi' ), 'type' => Controls_Manager::NUMBER, 'description' => __( 'Leave empty to read it from the first feature line, e.g. "15 keywords".', 'hiadigi' ) ) );
		$r->add_control( 'features', array( 'label' => __( 'Features (one per line)', 'hiadigi' ), 'type' => Controls_Manager::TEXTAREA ) );
		$r->add_control( 'btn_label', array( 'label' => __( 'Button label', 'hiadigi' ), 'type' => Controls_Manager::TEXT ) );
		$r->add_control( 'btn_link', array( 'label' => __( 'Button link', 'hiadigi' ), 'type' => Controls_Manager::URL ) );
		$r->add_control( 'featured', array( 'label' => __( 'Highlight this plan', 'hiadigi' ), 'type' => Controls_Manager::SWITCHER, 'return_value' => 'yes' ) );
		$r->add_control( 'badge', array( 'label' => __( 'Badge text', 'hiadigi' ), 'type' => Controls_Manager::TEXT ) );
		$this->repeater( 'plans', __( 'Plans', 'hiadigi' ), $r, array(), '{{{ name }}}' );
		$this->text( 'question', __( 'Slider question', 'hiadigi' ), __( 'How many keywords do you need?', 'hiadigi' ) );
		$this->text( 'unit_label', __( 'Unit name (plural)', 'hiadigi' ), __( 'keywords', 'hiadigi' ) );
		$this->text( 'foot_note', __( 'Footnote', 'hiadigi' ), '' );
		$this->text( 'foot_btn_label', __( 'Footnote button', 'hiadigi' ), '' );
		$this->url( 'foot_btn_link', __( 'Footnote button link', 'hiadigi' ) );
		$this->end_controls_section();
		$this->anchor_control();
	}

	/** "16.67" style figure without trailing zeros. */
	private function money( float $v ): string {
		return rtrim( rtrim( number_format( $v, 2, '.', ',' ), '0' ), '.' );
	}

	protected function render() {
		$s     = $this->get_settings_for_display();
		$plans = array_values( (array) $s['plans'] );
		$this->open( 'sec sec--pricing', 'dark' );
		echo '<div class="container">';
		$this->render_head( $s, 'ghost' );
		if ( ! $plans ) {
			$this->editor_notice( __( 'Add plans in the widget settings.', 'hiadigi' ) );
			echo '</div></section>';
			return;
		}
		$unit  = trim( (string) ( $s['unit_label'] ?? '' ) );
		$items = array();
		$start = 0;
		foreach ( $plans as $i => $p ) {
			$feats = array_values( array_filter( array_map( 'trim', explode( "\n", (string) $p['features'] ) ) ) );
			$units = (int) ( $p['units'] ?? 0 );
			if ( ! $units && $feats && preg_match( '/^(\d+)\s+/u', $feats[0], $m ) ) {
				$units = (int) $m[1];
			}
			$price   = (float) preg_replace( '/[^0-9.]/', '', (string) $p['price'] );
			$items[] = array( 'p' => $p, 'feats' => $feats, 'units' => $units, 'price' => $price );
			if ( 'yes' === ( $p['featured'] ?? '' ) ) {
				$start = $i;
			}
		}
		$n    = count( $items );
		$max  = max( array_column( $items, 'units' ) );
		$viz  = $max > 0 && $max <= 120 && ! in_array( 0, array_column( $items, 'units' ), true );
		$last = max( 1, $n - 1 );
		$q    = trim( (string) ( $s['question'] ?? '' ) );
		$step = function ( int $num, string $label ): string {
			return '<p class="kslider__step mono"><b>' . esc_html( hd_num( $num ) ) . '</b>' . esc_html( $label ) . '</p>';
		};
		?>
		<div class="kslider<?php echo $viz ? '' : ' kslider--plain'; ?>" data-kslider style="--p:<?php echo esc_attr( $start / $last ); ?>" data-reveal>
			<div class="kslider__main">
				<?php echo $step( 1, $q ?: __( 'Choose your package', 'hiadigi' ) ); // phpcs:ignore ?>
				<div class="kslider__control">
					<input class="kslider__range" type="range" min="0" max="<?php echo (int) ( $n - 1 ); ?>" step="any" value="<?php echo (int) $start; ?>" aria-label="<?php echo esc_attr( $q ?: __( 'Choose a package', 'hiadigi' ) ); ?>">
					<div class="kslider__ticks">
						<?php foreach ( $items as $i => $it ) : ?>
							<button type="button" class="kslider__tick<?php echo $i === $start ? ' is-active' : ''; ?>" data-ktick style="--x:<?php echo esc_attr( round( $i / $last * 100, 3 ) ); ?>%"><b><?php echo esc_html( $it['p']['name'] ); ?></b><?php if ( $it['units'] && $unit ) : ?><span class="mono"><?php echo esc_html( $it['units'] . ' ' . $unit ); ?></span><?php endif; ?></button>
						<?php endforeach; ?>
					</div>
				</div>
				<p class="kslider__hint mono"><?php esc_html_e( 'Drag the slider or tap a pack', 'hiadigi' ); ?></p>
				<hr class="kslider__rule">
				<?php echo $step( 2, __( 'Your pack', 'hiadigi' ) ); // phpcs:ignore ?>
				<div class="kslider__plans">
					<?php
					foreach ( $items as $i => $it ) :
						$p = $it['p'];
						?>
						<div class="kslider__plan<?php echo $i === $start ? ' is-active' : ''; ?>" data-kplan data-units="<?php echo (int) $it['units']; ?>" data-label="<?php echo esc_attr( trim( $p['name'] . ( $it['units'] && $unit ? ', ' . $it['units'] . ' ' . $unit : '' ) ) ); ?>"<?php echo $i === $start ? '' : ' hidden'; ?>>
							<p class="kslider__name"><strong><?php echo esc_html( $p['name'] ); ?></strong><?php if ( $p['sub'] ) : ?><span><?php echo esc_html( $p['sub'] ); ?></span><?php endif; ?><?php if ( $p['badge'] ) : ?><em class="kslider__badge"><?php echo esc_html( $p['badge'] ); ?></em><?php endif; ?></p>
							<p class="kslider__price"><span class="kslider__cur"><?php echo esc_html( $p['currency'] ); ?></span><span class="kslider__amt"><?php echo esc_html( $p['price'] ); ?></span><span class="kslider__per mono"><?php echo esc_html( $p['period'] ); ?></span></p>
							<?php if ( $it['units'] && $it['price'] ) : ?>
								<p class="kslider__unit mono"><?php echo esc_html( sprintf( '%1$d %2$s · %3$s%4$s %5$s', $it['units'], $unit, $p['currency'], $this->money( $it['price'] / $it['units'] ), __( 'each', 'hiadigi' ) ) ); ?></p>
							<?php endif; ?>
							<?php if ( $p['billing'] ) : ?><p class="kslider__bill mono"><span class="dot" aria-hidden="true"></span><?php echo esc_html( $p['billing'] ); ?></p><?php endif; ?>
							<?php if ( $it['feats'] ) : ?>
								<ul class="checks">
									<?php foreach ( $it['feats'] as $f ) : ?>
										<li><?php echo esc_html( $f ); ?></li>
									<?php endforeach; ?>
								</ul>
							<?php endif; ?>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
			<div class="kslider__side">
				<?php echo $step( 3, __( 'Get started', 'hiadigi' ) ); // phpcs:ignore ?>
				<?php
				foreach ( $items as $i => $it ) :
					$p    = $it['p'];
					$next = $items[ $i + 1 ] ?? null;
					?>
					<div class="kslider__sidepack" data-kside<?php echo $i === $start ? '' : ' hidden'; ?>>
						<?php if ( $viz ) : ?>
							<p class="kslider__count"><b><?php echo (int) $it['units']; ?></b><span><?php echo esc_html( sprintf( /* translators: 1: max, 2: unit */ __( 'of %1$d %2$s', 'hiadigi' ), $max, $unit ) ); ?></span></p>
						<?php endif; ?>
						<?php if ( $viz ) : ?>
							<div class="kslider__tiles" aria-hidden="true">
								<?php for ( $j = 0; $j < $max; $j++ ) : ?>
									<i class="kslider__tile<?php echo $j < $it['units'] ? ' is-on' : ''; ?>" style="--j:<?php echo (int) $j; ?>"></i>
								<?php endfor; ?>
							</div>
							<p class="kslider__legend mono" aria-hidden="true"><i></i><?php echo esc_html( sprintf( /* translators: %s unit, singular */ __( '1 square = 1 %s', 'hiadigi' ), rtrim( $unit, 's' ) ) ); ?></p>
						<?php endif; ?>
						<?php if ( $next && $it['units'] && $next['units'] && $it['price'] && $next['price'] ) : ?>
							<p class="kslider__next"><?php echo esc_html( sprintf( /* translators: 1: next plan, 2: extra units, 3: unit, 4: currency, 5: extra price */ __( '%1$s: +%2$d %3$s for +%4$s%5$s a month.', 'hiadigi' ), $next['p']['name'], $next['units'] - $it['units'], $unit, $p['currency'], $this->money( $next['price'] - $it['price'] ) ) ); ?> <button type="button" data-kgo="<?php echo (int) ( $i + 1 ); ?>"><?php echo esc_html( sprintf( /* translators: %s plan */ __( 'See %s', 'hiadigi' ), $next['p']['name'] ) ); ?></button></p>
						<?php elseif ( ! $next && $n > 1 && $it['units'] ) : ?>
							<p class="kslider__next"><?php echo esc_html( sprintf( /* translators: %s unit */ __( 'Our biggest pack, with the lowest cost per %s.', 'hiadigi' ), rtrim( $unit, 's' ) ) ); ?></p>
						<?php endif; ?>
						<?php echo hd_el_button( $p['btn_label'], $p['btn_link'], 'accent', 'calendar' ); // phpcs:ignore ?>
					</div>
				<?php endforeach; ?>
			</div>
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
