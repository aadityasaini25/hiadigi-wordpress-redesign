<?php
/**
 * Team: portrait cards (greyscale, colour on hover).
 *
 * @package HiaDigi
 */

defined( 'ABSPATH' ) || exit;

use Elementor\Controls_Manager;
use Elementor\Repeater;

class HD_Team extends HD_Widget {

	public function get_name() {
		return 'hd_team';
	}

	public function get_title() {
		return __( 'HiaDigi · Team', 'hiadigi' );
	}

	public function get_icon() {
		return 'eicon-person';
	}

	protected function register_controls() {
		$this->head_controls();
		$this->start_controls_section( 'm', array( 'label' => __( 'People', 'hiadigi' ) ) );
		$r = new Repeater();
		$r->add_control( 'name', array( 'label' => __( 'Name', 'hiadigi' ), 'type' => Controls_Manager::TEXT ) );
		$r->add_control( 'role', array( 'label' => __( 'Role', 'hiadigi' ), 'type' => Controls_Manager::TEXT ) );
		$r->add_control( 'bio', array( 'label' => __( 'Short bio', 'hiadigi' ), 'type' => Controls_Manager::TEXTAREA ) );
		$r->add_control( 'photo', array( 'label' => __( 'Photo', 'hiadigi' ), 'type' => Controls_Manager::MEDIA ) );
		$r->add_control( 'tag', array( 'label' => __( 'Tag on photo', 'hiadigi' ), 'type' => Controls_Manager::TEXT ) );
		$this->repeater( 'people', __( 'People', 'hiadigi' ), $r, array(), '{{{ name }}}' );
		$this->end_controls_section();
		$this->anchor_control();
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		if ( empty( $s['people'] ) ) {
			$this->editor_notice( __( 'Team: hidden until people are added.', 'hiadigi' ) );
			return;
		}
		$this->open( 'sec sec--team', 'light' );
		echo '<div class="container">';
		$this->render_head( $s );
		echo '<ul class="team">';
		foreach ( $s['people'] as $i => $m ) {
			echo '<li class="member" data-reveal style="--d:' . esc_attr( $i * 0.08 ) . 's"><figure class="member__photo">' . hd_img( $m['photo'], 'hd-portrait', array( 'alt' => $m['name'] ) ); // phpcs:ignore
			echo $m['tag'] ? '<span class="tag tag--light">' . esc_html( $m['tag'] ) . '</span>' : '';
			echo '</figure><div><h3 class="member__name">' . esc_html( $m['name'] ) . '</h3><p class="member__role">' . esc_html( $m['role'] ) . '</p></div>';
			echo $m['bio'] ? '<p class="member__bio">' . esc_html( $m['bio'] ) . '</p>' : '';
			echo '</li>';
		}
		echo '</ul></div></section>';
	}
}
