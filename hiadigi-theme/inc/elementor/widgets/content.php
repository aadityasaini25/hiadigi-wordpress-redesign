<?php
/**
 * Content section: sticky heading (+ optional image) on one side, rich text on the other.
 *
 * @package HiaDigi
 */

defined( 'ABSPATH' ) || exit;

class HD_Content extends HD_Widget {

	public function get_name() {
		return 'hd_content';
	}

	public function get_title() {
		return __( 'HiaDigi · Content section', 'hiadigi' );
	}

	public function get_icon() {
		return 'eicon-text';
	}

	protected function register_controls() {
		$this->start_controls_section( 'c', array( 'label' => __( 'Content', 'hiadigi' ) ) );
		$this->text( 'chip', __( 'Label', 'hiadigi' ), '' );
		$this->textarea( 'title', __( 'Heading (H2)', 'hiadigi' ), '' );
		$this->wysiwyg( 'body', __( 'Text', 'hiadigi' ), '' );
		$this->image( 'image', __( 'Image (under the heading)', 'hiadigi' ) );
		$this->text( 'image_caption', __( 'Image caption ("Name | Place", optional)', 'hiadigi' ), '' );
		$this->text( 'btn_label', __( 'Button', 'hiadigi' ), '' );
		$this->url( 'btn_link', __( 'Button link', 'hiadigi' ) );
		$this->select(
			'layout',
			__( 'Layout', 'hiadigi' ),
			array(
				'split'   => __( 'Heading left, text right', 'hiadigi' ),
				'reverse' => __( 'Text left, heading right', 'hiadigi' ),
				'single'  => __( 'Single column', 'hiadigi' ),
			),
			'split'
		);
		$this->select( 'theme', __( 'Background', 'hiadigi' ), array( 'light' => __( 'Light', 'hiadigi' ), 'paper2' => __( 'Light grey', 'hiadigi' ), 'dark' => __( 'Dark', 'hiadigi' ) ), 'light' );
		$this->toggle( 'tight', __( 'Reduced spacing', 'hiadigi' ), '' );
		$this->end_controls_section();
		$this->anchor_control();
	}

	protected function render() {
		$s      = $this->get_settings_for_display();
		$layout = $s['layout'];
		$img    = hd_img( $s['image'], 'large', array( 'sizes' => '(min-width: 1024px) 38vw, 92vw' ) );
		$body   = trim( wp_strip_all_tags( (string) $s['body'] ) );
		if ( ! $this->is_editor() && '' === $body && ! $img && empty( $s['btn_label'] ) && 0 === strcasecmp( trim( wp_strip_all_tags( hd_hl( (string) $s['title'] ) ) ), trim( get_the_title() ) ) ) {
			return; // A heading-only block that repeats the page title.
		}
		$cls    = 'content' . ( 'single' === $layout ? ' content--single' : '' ) . ( 'reverse' === $layout ? ' content--reverse' : '' );
		$this->open( 'sec sec--content' . ( 'yes' === $s['tight'] ? ' sec--tight' : '' ), $s['theme'] ?: 'light' );
		echo '<div class="container ' . esc_attr( $cls ) . '">';
		$has_head = $s['chip'] || trim( (string) $s['title'] ) || $img;
		if ( $has_head ) {
			echo '<div class="content__head">' . hd_chip( $s['chip'] ); // phpcs:ignore
			if ( trim( (string) $s['title'] ) ) {
				echo '<h2 class="h3" data-reveal>' . hd_hl( $s['title'] ) . '</h2>'; // phpcs:ignore
			}
			if ( $img ) {
				echo '<figure class="content__img" data-reveal="fade">' . $img . hd_figcap( trim( (string) ( $s['image_caption'] ?? '' ) ) ?: hd_image_caption( $s['image'] ) ) . '</figure>'; // phpcs:ignore
			}
			echo '</div>';
		}
		echo '<div class="content__body"><div class="prose" data-reveal style="--d:.08s">' . wp_kses( (string) $s['body'], hd_allowed_html() ) . '</div>';
		$btn = hd_el_button( $s['btn_label'], $s['btn_link'], 'dark' );
		if ( $btn ) {
			echo '<div class="btn-row" style="margin-top:2rem">' . $btn . '</div>'; // phpcs:ignore
		}
		echo '</div></div></section>';
	}
}

/** Post HTML plus iframes from known embed providers. */
function hd_allowed_html(): array {
	$allowed           = wp_kses_allowed_html( 'post' );
	$allowed['iframe'] = array( 'src' => true, 'title' => true, 'loading' => true, 'allowfullscreen' => true, 'allow' => true, 'width' => true, 'height' => true );
	return $allowed;
}
