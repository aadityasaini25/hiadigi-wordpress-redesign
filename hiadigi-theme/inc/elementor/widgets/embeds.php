<?php
/**
 * Embeds grid (e.g. Heyzine flipbooks). One https URL per line.
 *
 * @package HiaDigi
 */

defined( 'ABSPATH' ) || exit;

class HD_Embeds extends HD_Widget {

	public function get_name() {
		return 'hd_embeds';
	}

	public function get_title() {
		return __( 'HiaDigi · Embeds (flipbooks)', 'hiadigi' );
	}

	public function get_icon() {
		return 'eicon-code';
	}

	protected function register_controls() {
		$this->head_controls();
		$this->start_controls_section( 'e', array( 'label' => __( 'Embeds', 'hiadigi' ) ) );
		$this->textarea( 'urls', __( 'Embed URLs (https, one per line)', 'hiadigi' ), '', array( 'rows' => 6 ) );
		$this->text( 'iframe_title', __( 'Accessible title', 'hiadigi' ), __( 'Digital flipbook', 'hiadigi' ) );
		$this->end_controls_section();
		$this->anchor_control();
	}

	protected function render() {
		$s    = $this->get_settings_for_display();
		$urls = array_filter( array_map( 'trim', explode( "\n", (string) $s['urls'] ) ), fn( $u ) => str_starts_with( $u, 'https://' ) );
		$this->open( 'sec sec--embeds sec--tight', 'light' );
		echo '<div class="container">';
		$this->render_head( $s );
		echo '<div class="embeds">';
		foreach ( array_unique( $urls ) as $i => $u ) {
			printf( '<div class="embed" data-reveal><iframe src="%s" title="%s" loading="lazy" allowfullscreen></iframe></div>', esc_url( $u ), esc_attr( $s['iframe_title'] . ' ' . ( $i + 1 ) ) );
		}
		echo '</div></div></section>';
	}
}
