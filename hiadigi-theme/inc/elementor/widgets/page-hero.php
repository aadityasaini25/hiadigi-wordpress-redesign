<?php
/**
 * Inner-page hero: breadcrumb, label, H1, subtitle, text, buttons + visual or split text.
 *
 * @package HiaDigi
 */

defined( 'ABSPATH' ) || exit;

class HD_Page_Hero extends HD_Widget {

	public function get_name() {
		return 'hd_page_hero';
	}

	public function get_title() {
		return __( 'HiaDigi · Page hero', 'hiadigi' );
	}

	public function get_icon() {
		return 'eicon-header';
	}

	protected function register_controls() {
		$this->start_controls_section( 'c', array( 'label' => __( 'Content', 'hiadigi' ) ) );
		$this->select(
			'layout',
			__( 'Layout', 'hiadigi' ),
			array(
				'visual' => __( 'Text + visual', 'hiadigi' ),
				'split'  => __( 'Big title left, text right', 'hiadigi' ),
				'center' => __( 'Title only', 'hiadigi' ),
			),
			'visual'
		);
		$this->select( 'theme', __( 'Colour', 'hiadigi' ), array( 'light' => __( 'Light', 'hiadigi' ), 'dark' => __( 'Dark', 'hiadigi' ) ), 'light' );
		$this->toggle( 'crumbs', __( 'Show breadcrumb', 'hiadigi' ) );
		$this->text( 'crumb_parent', __( 'Breadcrumb parent label (optional)', 'hiadigi' ), '' );
		$this->url( 'crumb_parent_link', __( 'Breadcrumb parent link', 'hiadigi' ) );
		$this->text( 'chip', __( 'Label', 'hiadigi' ), '' );
		$this->textarea( 'title', __( 'Heading (H1)', 'hiadigi' ), '', array( 'description' => __( '{word} = highlight', 'hiadigi' ) ) );
		$this->toggle( 'xl', __( 'Extra-large title', 'hiadigi' ), '' );
		$this->textarea( 'subtitle', __( 'Subtitle', 'hiadigi' ), '' );
		$this->textarea( 'text', __( 'Text', 'hiadigi' ), '' );
		$this->textarea( 'facts', __( 'Fact chips (one per line)', 'hiadigi' ), '' );
		$this->text( 'btn1_label', __( 'Primary button', 'hiadigi' ), '' );
		$this->url( 'btn1_link', __( 'Primary link', 'hiadigi' ) );
		$this->text( 'btn2_label', __( 'Secondary button', 'hiadigi' ), '' );
		$this->url( 'btn2_link', __( 'Secondary link', 'hiadigi' ) );
		$this->end_controls_section();

		$this->start_controls_section( 'v', array( 'label' => __( 'Visual (Text + visual layout)', 'hiadigi' ) ) );
		$this->select( 'visual_type', __( 'Visual', 'hiadigi' ), array_merge( array( 'image' => __( 'Image', 'hiadigi' ), 'none' => __( 'None', 'hiadigi' ) ), hd_mock_types() ), 'image' );
		$this->image( 'image', __( 'Image', 'hiadigi' ) );
		$this->text( 'image_caption', __( 'Image caption ("Name | Place", optional)', 'hiadigi' ), '' );
		$this->toggle( 'place_photo', __( 'Use the built-in city photo (Our presence pages)', 'hiadigi' ) );
		$this->text( 'mock_query', __( 'Search text (SEO visual)', 'hiadigi' ), '' );
		$this->end_controls_section();
	}

	protected function render() {
		$s      = $this->get_settings_for_display();
		$layout = in_array( $s['layout'], array( 'visual', 'split', 'center' ), true ) ? $s['layout'] : 'visual';
		$facts  = array_filter( array_map( 'trim', explode( "\n", (string) $s['facts'] ) ) );
		$btns   = hd_el_button( $s['btn1_label'], $s['btn1_link'], 'dark' === $s['theme'] ? 'accent' : 'dark', 'calendar' ) . hd_el_button( $s['btn2_label'], $s['btn2_link'], 'dark' === $s['theme'] ? 'glass' : 'ghost' );
		$title  = trim( (string) $s['title'] ) ? $s['title'] : get_the_title();
		$visual = '';
		$place  = 'visual' === $layout && 'yes' === ( $s['place_photo'] ?? 'yes' ) ? hd_place_photo( (string) get_post_field( 'post_name', get_the_ID() ) ) : null;
		if ( $place ) {
			$visual = hd_place_figure( $place );
		} elseif ( 'visual' === $layout ) {
			if ( 'image' === $s['visual_type'] ) {
				$img    = hd_img( $s['image'], 'large', array( 'loading' => 'eager', 'fetchpriority' => 'high', 'sizes' => '(min-width: 1024px) 46vw, 92vw' ) );
				$cap    = trim( (string) ( $s['image_caption'] ?? '' ) ) ?: hd_image_caption( $s['image'] );
				$visual = $img ? '<figure class="phero__visual">' . $img . hd_figcap( $cap ) . '</figure>' : '';
			} elseif ( 'none' !== $s['visual_type'] ) {
				$args   = $s['mock_query'] ? array( 'query' => $s['mock_query'], 'tinted' => true ) : array( 'tinted' => true );
				$visual = '<div class="phero__visual">' . hd_mock( $s['visual_type'], $args ) . '</div>';
			}
		}
		$cls = 'phero phero--' . $layout . ( $visual || 'visual' !== $layout ? '' : ' phero--center' );
		if ( 'dark' === $s['theme'] ) {
			$cls .= ' sec';
		}
		printf( '<section class="%s" data-theme="%s">', esc_attr( $cls ), esc_attr( 'dark' === $s['theme'] ? 'dark' : 'light' ) );
		echo '<div class="container phero__grid"><div class="phero__main">';
		if ( 'yes' === $s['crumbs'] ) {
			echo '<nav class="crumbs mono" aria-label="' . esc_attr__( 'Breadcrumb', 'hiadigi' ) . '"><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'hiadigi' ) . '</a><span aria-hidden="true">/</span>';
			if ( $s['crumb_parent'] ) {
				$pl = $s['crumb_parent_link']['url'] ?? '';
				echo $pl ? '<a href="' . esc_url( $pl ) . '">' . esc_html( $s['crumb_parent'] ) . '</a>' : '<span>' . esc_html( $s['crumb_parent'] ) . '</span>';
				echo '<span aria-hidden="true">/</span>';
			}
			echo '<span aria-current="page">' . esc_html( get_the_title() ) . '</span></nav>';
		}
		echo hd_chip( $s['chip'] ); // phpcs:ignore
		printf( '<h1 class="h-display phero__title%s" data-reveal>%s</h1>', 'yes' === $s['xl'] ? ' phero__title--xl' : '', hd_hl( $title ) ); // phpcs:ignore

		$text_block = '';
		if ( $s['subtitle'] ) {
			$text_block .= '<p class="phero__sub" data-reveal style="--d:.08s">' . hd_hl( $s['subtitle'] ) . '</p>';
		}
		if ( $s['text'] ) {
			$text_block .= '<p class="lead phero__text" data-reveal style="--d:.14s">' . nl2br( esc_html( hd_clean_desc( (string) $s['text'] ) ) ) . '</p>';
		}
		if ( $facts ) {
			$text_block .= '<ul class="phero__facts">';
			foreach ( $facts as $f ) {
				$text_block .= '<li class="tag">' . esc_html( $f ) . '</li>';
			}
			$text_block .= '</ul>';
		}
		if ( trim( $btns ) ) {
			$text_block .= '<div class="btn-row" data-reveal style="--d:.2s">' . $btns . '</div>';
		}

		if ( 'split' === $layout ) {
			echo '</div><div class="phero__aside">' . $text_block . '</div>'; // phpcs:ignore
		} else {
			echo $text_block . '</div>'; // phpcs:ignore
			if ( $visual ) {
				echo '<div class="phero__aside" data-reveal="fade" style="--d:.15s">' . $visual . '</div>'; // phpcs:ignore
			}
		}
		echo '</div></section>';
	}
}
