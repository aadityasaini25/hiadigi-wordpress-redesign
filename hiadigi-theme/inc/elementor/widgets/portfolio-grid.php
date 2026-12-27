<?php
/**
 * Portfolio grid with category filters. Pulls all Portfolio entries.
 *
 * @package HiaDigi
 */

defined( 'ABSPATH' ) || exit;

class HD_Portfolio_Grid extends HD_Widget {

	public function get_name() {
		return 'hd_portfolio_grid';
	}

	public function get_title() {
		return __( 'HiaDigi · Portfolio grid', 'hiadigi' );
	}

	public function get_icon() {
		return 'eicon-posts-grid';
	}

	protected function register_controls() {
		$this->start_controls_section( 'c', array( 'label' => __( 'Grid', 'hiadigi' ) ) );
		$this->text( 'filter_label', __( 'Filter label', 'hiadigi' ), __( 'Filter by service', 'hiadigi' ) );
		$this->text( 'all_label', __( '"All" label', 'hiadigi' ), __( 'All', 'hiadigi' ) );
		$this->number( 'count', __( 'Max projects (0 = all)', 'hiadigi' ), 0, 0, 100 );
		$this->select( 'theme', __( 'Background', 'hiadigi' ), array( 'dark' => __( 'Dark', 'hiadigi' ), 'light' => __( 'Light', 'hiadigi' ) ), 'dark' );
		$this->end_controls_section();
		$this->anchor_control();
	}

	protected function render() {
		$s     = $this->get_settings_for_display();
		$posts = get_posts( array( 'post_type' => 'cpt_portfolio', 'posts_per_page' => (int) $s['count'] ?: -1, 'orderby' => array( 'menu_order' => 'ASC', 'date' => 'DESC' ), 'no_found_rows' => true ) );
		$this->open( 'sec sec--pgrid sec--flush-top', $s['theme'] );
		echo '<div class="container">';
		if ( ! $posts ) {
			$this->editor_notice( __( 'No portfolio projects yet.', 'hiadigi' ) );
			echo '</div></section>';
			return;
		}
		hd_render_pgrid( $posts, array( 'filter_label' => $s['filter_label'], 'all_label' => $s['all_label'] ) );
		echo '</div></section>';
	}
}
