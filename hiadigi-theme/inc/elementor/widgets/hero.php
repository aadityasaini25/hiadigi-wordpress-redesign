<?php
/**
 * Home hero: full-bleed greyscale image, giant heading, two CTAs, stat + channel chips.
 *
 * @package HiaDigi
 */

defined( 'ABSPATH' ) || exit;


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
		$this->toggle( 'video_on', __( 'Background video', 'hiadigi' ) );
		$this->add_control( 'video', array( 'label' => __( 'Video (MP4, muted loop)', 'hiadigi' ), 'type' => \Elementor\Controls_Manager::MEDIA, 'media_types' => array( 'video' ), 'default' => array( 'url' => HD_URI . '/assets/video/hero-1440.mp4' ), 'condition' => array( 'video_on' => 'yes' ) ) );
		$this->add_control( 'video_mobile', array( 'label' => __( 'Smaller version for phones and regular screens (optional MP4)', 'hiadigi' ), 'type' => \Elementor\Controls_Manager::MEDIA, 'media_types' => array( 'video' ), 'default' => array( 'url' => HD_URI . '/assets/video/hero-1080.mp4' ), 'condition' => array( 'video_on' => 'yes' ) ) );
		$this->add_control( 'video_poster', array( 'label' => __( 'Still frame shown while it loads', 'hiadigi' ), 'type' => \Elementor\Controls_Manager::MEDIA, 'default' => array( 'url' => HD_URI . '/assets/video/hero-poster.webp' ), 'condition' => array( 'video_on' => 'yes' ) ) );
		$this->text( 'hint', __( 'Interaction hint (desktop)', 'hiadigi' ), __( 'Move to explore · click to send a ripple', 'hiadigi' ) );
		$this->end_controls_section();

		$this->start_controls_section( 'f', array( 'label' => __( 'Bottom bar', 'hiadigi' ) ) );
		$this->text( 'stat_label', __( 'Stat label', 'hiadigi' ), '' );
		$this->text( 'stat_value', __( 'Stat value (number)', 'hiadigi' ), '' );
		$this->text( 'stat_suffix', __( 'Stat suffix', 'hiadigi' ), '+' );
		$this->end_controls_section();
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		?>
		<section class="hero" data-theme="dark" data-hero>
			<?php
			$hd_vid = 'yes' === ( $s['video_on'] ?? 'yes' ) ? (string) ( $s['video']['url'] ?? '' ) : '';
			?>
			<div class="hero__bg<?php echo $hd_vid ? ' hero__bg--video' : ''; ?>">
				<?php if ( $hd_vid ) : ?>
					<?php
					$hd_vid_m  = (string) ( $s['video_mobile']['url'] ?? '' );
					$hd_poster = (string) ( $s['video_poster']['url'] ?? '' );
					// Phones get a 720p copy of the theme's own hero video (same footage, about 40% lighter).
					$hd_vid_s = ( false !== strpos( $hd_vid, '/assets/video/hero-' ) && file_exists( HD_DIR . '/assets/video/hero-720.mp4' ) ) ? HD_URI . '/assets/video/hero-720.mp4' : '';
					?>
					<?php // Source is set by main.js (phone or desktop file; skipped for reduced motion / data saver), so the still frame shows first. ?>
					<video class="hero__video" muted loop playsinline preload="none" aria-hidden="true" data-hero-video data-src="<?php echo esc_url( $hd_vid ); ?>"<?php echo $hd_vid_m ? ' data-src-mobile="' . esc_url( $hd_vid_m ) . '"' : ''; ?><?php echo $hd_vid_s ? ' data-src-small="' . esc_url( $hd_vid_s ) . '"' : ''; ?><?php echo $hd_poster ? ' poster="' . esc_url( $hd_poster ) . '"' : ''; ?>></video>
				<?php else : ?>
					<?php echo hd_img( $s['bg'] ?? '', 'full', array( 'loading' => 'eager', 'fetchpriority' => 'high', 'alt' => '', 'sizes' => '100vw' ) ); // phpcs:ignore ?>
				<?php endif; ?>
				<div class="hero__shade"></div>
			</div>
			<div class="hero__ripples" aria-hidden="true"></div>
			<span class="hero__cursor" aria-hidden="true"></span>
			<?php if ( ! empty( $s['hint'] ) ) : ?>
				<p class="hero__hint mono" aria-hidden="true"><span class="ring"></span><?php echo esc_html( $s['hint'] ); ?></p>
			<?php endif; ?>

			<div class="container hero__content">
				<?php
				if ( ! empty( $s['eyebrow'] ) ) :
					// "Main · stamp": the part after the last " · " becomes the orange stamp, like the headline highlights.
					$hd_eb    = (string) $s['eyebrow'];
					$hd_eb_at = mb_strrpos( $hd_eb, ' · ' );
					$hd_main  = false === $hd_eb_at ? $hd_eb : mb_substr( $hd_eb, 0, $hd_eb_at );
					$hd_stamp = false === $hd_eb_at ? '' : mb_substr( $hd_eb, $hd_eb_at + 3 );
					?>
					<p class="tag tag--glass-dark hero__eyebrow" data-reveal><span class="hero__eyebrow-main"><span class="tag__dot" aria-hidden="true"></span><?php echo esc_html( $hd_main ); ?></span><?php if ( '' !== $hd_stamp ) : ?><span class="screen-reader-text"> · </span><span class="hero__eyebrow-stamp"><?php echo esc_html( $hd_stamp ); ?></span><?php endif; ?></p>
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

			<?php if ( ! empty( $s['stat_label'] ) || '' !== (string) $s['stat_value'] ) : ?>
			<div class="container hero__foot">
				<div class="hero__stat" data-reveal style="--d:.35s">
					<?php if ( ! empty( $s['stat_label'] ) ) : ?>
						<p class="mono hero__stat-label"><span class="dot dot--accent" aria-hidden="true"></span><?php echo esc_html( $s['stat_label'] ); ?></p>
					<?php endif; ?>
					<?php if ( '' !== (string) $s['stat_value'] ) : ?>
						<p class="hero__stat-value" data-count="<?php echo esc_attr( preg_replace( '/[^0-9.]/', '', $s['stat_value'] ) ); ?>" data-suffix="<?php echo esc_attr( $s['stat_suffix'] ); ?>"><?php echo esc_html( $s['stat_value'] . $s['stat_suffix'] ); ?></p>
					<?php endif; ?>
				</div>
			</div>
			<?php endif; ?>
		</section>
		<?php
	}
}
