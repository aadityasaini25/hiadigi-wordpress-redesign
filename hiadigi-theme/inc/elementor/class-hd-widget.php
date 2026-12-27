<?php
/**
 * Base class for HiaDigi widgets: shared controls and section-heading markup.
 *
 * @package HiaDigi
 */

defined( 'ABSPATH' ) || exit;

use Elementor\Controls_Manager;
use Elementor\Repeater;
use Elementor\Widget_Base;

abstract class HD_Widget extends Widget_Base {

	public function get_categories() {
		return array( 'hiadigi' );
	}

	public function get_keywords() {
		return array( 'hiadigi', 'section' );
	}

	/** Widgets render complete sections; no inner wrapper needed. */
	public function has_widget_inner_wrapper(): bool {
		return false;
	}

	protected function is_editor(): bool {
		return class_exists( '\Elementor\Plugin' ) && \Elementor\Plugin::$instance->editor->is_edit_mode();
	}

	/* ---------- control helpers ---------- */

	protected function text( string $id, string $label, string $default = '', array $extra = array() ): void {
		$this->add_control( $id, array_merge( array( 'label' => $label, 'type' => Controls_Manager::TEXT, 'default' => $default, 'label_block' => true, 'dynamic' => array( 'active' => true ) ), $extra ) );
	}

	protected function textarea( string $id, string $label, string $default = '', array $extra = array() ): void {
		$this->add_control( $id, array_merge( array( 'label' => $label, 'type' => Controls_Manager::TEXTAREA, 'default' => $default, 'rows' => 3, 'dynamic' => array( 'active' => true ) ), $extra ) );
	}

	protected function wysiwyg( string $id, string $label, string $default = '' ): void {
		$this->add_control( $id, array( 'label' => $label, 'type' => Controls_Manager::WYSIWYG, 'default' => $default, 'dynamic' => array( 'active' => true ) ) );
	}

	protected function url( string $id, string $label, string $default = '' ): void {
		$this->add_control( $id, array( 'label' => $label, 'type' => Controls_Manager::URL, 'default' => array( 'url' => $default ), 'dynamic' => array( 'active' => true ) ) );
	}

	protected function image( string $id, string $label ): void {
		$this->add_control( $id, array( 'label' => $label, 'type' => Controls_Manager::MEDIA, 'default' => array( 'url' => '' ), 'dynamic' => array( 'active' => true ) ) );
	}

	protected function select( string $id, string $label, array $options, string $default ): void {
		$this->add_control( $id, array( 'label' => $label, 'type' => Controls_Manager::SELECT, 'options' => $options, 'default' => $default ) );
	}

	protected function toggle( string $id, string $label, string $default = 'yes' ): void {
		$this->add_control( $id, array( 'label' => $label, 'type' => Controls_Manager::SWITCHER, 'default' => $default, 'return_value' => 'yes' ) );
	}

	protected function number( string $id, string $label, int $default, int $min = 1, int $max = 24 ): void {
		$this->add_control( $id, array( 'label' => $label, 'type' => Controls_Manager::NUMBER, 'default' => $default, 'min' => $min, 'max' => $max ) );
	}

	protected function repeater( string $id, string $label, Repeater $r, array $default, string $title_field ): void {
		$this->add_control( $id, array( 'label' => $label, 'type' => Controls_Manager::REPEATER, 'fields' => $r->get_controls(), 'default' => $default, 'title_field' => $title_field ) );
	}

	protected function help( string $id, string $html ): void {
		$this->add_control( $id, array( 'type' => Controls_Manager::RAW_HTML, 'raw' => $html, 'content_classes' => 'elementor-descriptor' ) );
	}

	/**
	 * Standard section heading controls: label chip, heading, intro, button.
	 */
	protected function head_controls( array $d = array() ): void {
		$this->start_controls_section( 'sec_head', array( 'label' => __( 'Section heading', 'hiadigi' ) ) );
		$this->text( 'chip', __( 'Label', 'hiadigi' ), $d['chip'] ?? '' );
		$this->textarea( 'title', __( 'Heading', 'hiadigi' ), $d['title'] ?? '', array( 'description' => __( 'Wrap words in {curly braces} to highlight them. New line = line break.', 'hiadigi' ) ) );
		$this->select( 'title_tag', __( 'Heading level', 'hiadigi' ), array( 'h1' => 'H1', 'h2' => 'H2', 'h3' => 'H3' ), $d['title_tag'] ?? 'h2' );
		$this->textarea( 'intro', __( 'Intro text', 'hiadigi' ), $d['intro'] ?? '' );
		$this->text( 'btn_label', __( 'Button label', 'hiadigi' ), $d['btn_label'] ?? '' );
		$this->url( 'btn_link', __( 'Button link', 'hiadigi' ), $d['btn_link'] ?? '' );
		$this->end_controls_section();
	}

	/** Render the standard section heading. */
	protected function render_head( array $s, string $btn_style = 'ghost', string $extra = '' ): void {
		$title = hd_hl( $s['title'] ?? '' );
		$tag   = in_array( $s['title_tag'] ?? 'h2', array( 'h1', 'h2', 'h3' ), true ) ? $s['title_tag'] : 'h2';
		$btn   = hd_el_button( $s['btn_label'] ?? '', $s['btn_link'] ?? '', $btn_style );
		$aside = trim( ( $s['intro'] ?? '' ) ) || $btn || $extra;
		if ( ! $title && ! $aside && empty( $s['chip'] ) ) {
			return;
		}
		echo '<div class="shead' . ( $aside ? ' shead--split' : '' ) . '">';
		echo '<div class="shead__main">' . hd_chip( $s['chip'] ?? '' );
		if ( $title ) {
			printf( '<%1$s class="h2 shead__title" data-reveal>%2$s</%1$s>', $tag, $title ); // phpcs:ignore
		}
		echo '</div>';
		if ( $aside ) {
			echo '<div class="shead__aside" data-reveal style="--d:.15s">';
			if ( ! empty( $s['intro'] ) ) {
				echo '<p class="lead">' . nl2br( esc_html( $s['intro'] ) ) . '</p>';
			}
			echo $btn . $extra; // phpcs:ignore
			echo '</div>';
		}
		echo '</div>';
	}

	/** Section open/close with theme + optional anchor id. */
	protected function open( string $class, string $theme = 'light', array $attrs = array() ): void {
		$s    = $this->get_settings_for_display();
		$id   = ! empty( $s['anchor'] ) ? ' id="' . esc_attr( $s['anchor'] ) . '"' : '';
		$attr = '';
		foreach ( $attrs as $k => $v ) {
			$attr .= ' ' . esc_attr( $k ) . '="' . esc_attr( $v ) . '"';
		}
		printf( '<section class="%s"%s data-theme="%s"%s>', esc_attr( $class ), $id, esc_attr( $theme ), $attr ); // phpcs:ignore
	}

	protected function anchor_control(): void {
		$this->start_controls_section( 'sec_adv', array( 'label' => __( 'Section options', 'hiadigi' ) ) );
		$this->text( 'anchor', __( 'Anchor ID (for #links)', 'hiadigi' ), '' );
		$this->end_controls_section();
	}

	/** Visible-in-editor notice for sections that hide themselves on the site. */
	protected function editor_notice( string $msg ): void {
		if ( $this->is_editor() ) {
			echo '<div style="padding:2rem;margin:1rem;border:2px dashed #0C1A4D;border-radius:16px;font:14px/1.4 sans-serif;background:#fff">' . esc_html( $msg ) . '</div>';
		}
	}
}
