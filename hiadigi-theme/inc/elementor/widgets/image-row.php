<?php
/**
 * Row of three images (wide · arch · landscape), as on the About page.
 *
 * @package HiaDigi
 */

defined( 'ABSPATH' ) || exit;

class HD_Image_Row extends HD_Widget {

	public function get_name() {
		return 'hd_image_row';
	}

	public function get_title() {
		return __( 'HiaDigi · Image row', 'hiadigi' );
	}

	public function get_icon() {
		return 'eicon-gallery-justified';
	}

	protected function register_controls() {
		$this->start_controls_section( 'i', array( 'label' => __( 'Images', 'hiadigi' ) ) );
		$this->image( 'img1', __( 'Image 1 (wide)', 'hiadigi' ) );
		$this->image( 'img2', __( 'Image 2 (arch)', 'hiadigi' ) );
		$this->image( 'img3', __( 'Image 3', 'hiadigi' ) );
		$this->end_controls_section();
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		echo '<section class="sec sec--imgrow sec--flush-top" data-theme="light"><div class="container imgrow">';
		foreach ( array( 'img1', 'img2', 'img3' ) as $i => $k ) {
			$img = hd_is_decorative_image( $s[ $k ] ) ? '' : hd_img( $s[ $k ], 'large', array( 'sizes' => '(min-width: 1024px) 40vw, 92vw' ) );
			if ( $img ) {
				echo '<figure data-reveal style="--d:' . esc_attr( $i * 0.1 ) . 's">' . $img . '</figure>'; // phpcs:ignore
			}
		}
		echo '</div></section>';
	}
}
