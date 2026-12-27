<?php
/**
 * Home hero: full-bleed greyscale image, giant heading, two CTAs, stat + channel chips.
 *
 * @package HiaDigi
 */

defined( 'ABSPATH' ) || exit;

use Elementor\Repeater;

class HD_Hero extends HD_Widget {

	public function get_name() {
		return 'hd_hero';
	}

	public function get_title() {
		return __( 'HiaDigi · Home hero', 'hiadigi' );
	}

	public function get_icon() {
		return 'eicon-banner';
	}

	protected function register_controls() {
		$this->start_controls_section( 'c', array( 'label' => __( 'Content', 'hiadigi' ) ) );
		$this->text( 'eyebrow', __( 'Eyebrow', 'hiadigi' ), '' );
		$this->textarea( 'title', __( 'Heading (H1)', 'hiadigi' ), 'Your {headline}', array( 'description' => __( '{word} = highlight, new line = line break', 'hiadigi' ) ) );
		$this->textarea( 'text', __( 'Text', 'hiadigi' ), '' );
		$this->text( 'btn1_label', __( 'Primary button', 'hiadigi' ), '' );
		$this->url( 'btn1_link', __( 'Primary link', 'hiadigi' ) );
		$this->text( 'btn2_label', __( 'Secondary button', 'hiadigi' ), '' );
		$this->url( 'btn2_link', __( 'Secondary link', 'hiadigi' ) );
		$this->image( 'bg', __( 'Background image (shown in greyscale)', 'hiadigi' ) );
		$this->text( 'hint', __( 'Interaction hint (desktop)', 'hiadigi' ), __( 'Move to explore · click to send a ripple', 'hiadigi' ) );
		$this->end_controls_section();

		$this->start_controls_section( 'f', array( 'label' => __( 'Bottom bar', 'hiadigi' ) ) );
		$this->text( 'stat_label', __( 'Stat label', 'hiadigi' ), '' );
		$this->text( 'stat_value', __( 'Stat value (number)', 'hiadigi' ), '' );
		$this->text( 'stat_suffix', __( 'Stat suffix', 'hiadigi' ), '+' );
		$r = new Repeater();
		$r->add_control( 'label', array( 'label' => __( 'Label', 'hiadigi' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => '' ) );
		$r->add_control( 'link', array( 'label' => __( 'Link', 'hiadigi' ), 'type' => \Elementor\Controls_Manager::URL ) );
		$this->repeater( 'chips', __( 'Channel chips', 'hiadigi' ), $r, array(), '{{{ label }}}' );
		$this->textarea( 'note', __( 'Right note', 'hiadigi' ), '' );
		$this->end_controls_section();
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		?>
		<section class="hero" data-theme="dark" data-hero>
			<div class="hero__bg">
				<?php echo hd_img( $s['bg'] ?? '', 'full', array( 'loading' => 'eager', 'fetchpriority' => 'high', 'alt' => '', 'sizes' => '100vw' ) ); // phpcs:ignore ?>
				<div class="hero__shade"></div>
			</div>
			<div class="hero__ripples" aria-hidden="true"></div>
			<span class="hero__cursor" aria-hidden="true"></span>
			<?php if ( ! empty( $s['hint'] ) ) : ?>
				<p class="hero__hint mono" aria-hidden="true"><span class="ring"></span><?php echo esc_html( $s['hint'] ); ?></p>
			<?php endif; ?>

			<div class="container hero__content">
				<?php if ( ! empty( $s['eyebrow'] ) ) : ?>
					<p class="tag tag--glass-dark" data-reveal><span class="tag__dot" aria-hidden="true"></span><?php echo esc_html( $s['eyebrow'] ); ?></p>
				<?php endif; ?>
				<?php
				$longest = max( array_map( 'mb_strlen', preg_split( '/\n|\s\|\s/', str_replace( array( '{', '}' ), '', (string) $s['title'] ) ) ?: array( '' ) ) );
				?>
				<h1 class="h-hero hero__title<?php echo $longest > 17 ? ' hero__title--long' : ''; ?>" data-reveal style="--d:.08s"><?php echo hd_hl( $s['title'] ); // phpcs:ignore ?></h1>
				<?php if ( ! empty( $s['text'] ) ) : ?>
					<p class="hero__text" data-reveal style="--d:.18s"><?php echo esc_html( $s['text'] ); ?></p>
				<?php endif; ?>
				<div class="hero__actions" data-reveal style="--d:.26s">
					<?php
					echo hd_el_button( $s['btn1_label'], $s['btn1_link'], 'accent', 'calendar' ); // phpcs:ignore
					echo hd_el_button( $s['btn2_label'], $s['btn2_link'], 'glass' ); // phpcs:ignore
					?>
				</div>
			</div>

			<div class="container hero__foot">
				<div class="hero__stat" data-reveal style="--d:.35s">
					<?php if ( ! empty( $s['stat_label'] ) ) : ?>
						<p class="mono hero__stat-label"><span class="dot dot--accent" aria-hidden="true"></span><?php echo esc_html( $s['stat_label'] ); ?></p>
					<?php endif; ?>
					<?php if ( '' !== (string) $s['stat_value'] ) : ?>
						<p class="hero__stat-value" data-count="<?php echo esc_attr( preg_replace( '/[^0-9.]/', '', $s['stat_value'] ) ); ?>" data-suffix="<?php echo esc_attr( $s['stat_suffix'] ); ?>"><?php echo esc_html( $s['stat_value'] . $s['stat_suffix'] ); ?></p>
					<?php endif; ?>
				</div>
				<?php if ( ! empty( $s['chips'] ) ) : ?>
					<ul class="hero__chips" data-reveal style="--d:.4s">
						<?php
						foreach ( $s['chips'] as $i => $c ) {
							$url = $c['link']['url'] ?? '';
							$in  = '<span class="tag__num">' . esc_html( hd_num( $i + 1 ) ) . '</span>' . esc_html( $c['label'] );
							echo '<li>' . ( $url ? '<a class="tag tag--glass-dark" href="' . esc_url( $url ) . '">' . $in . '</a>' : '<span class="tag tag--glass-dark">' . $in . '</span>' ) . '</li>'; // phpcs:ignore
						}
						?>
					</ul>
				<?php else : ?>
					<span></span>
				<?php endif; ?>
				<?php if ( ! empty( $s['note'] ) ) : ?>
					<p class="mono hero__note" data-reveal style="--d:.45s"><?php echo nl2br( esc_html( $s['note'] ) ); ?></p>
				<?php endif; ?>
			</div>
		</section>
		<?php
	}
}
