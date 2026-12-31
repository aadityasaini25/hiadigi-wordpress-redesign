<?php
/**
 * Elementor integration: widget category, widgets, page settings.
 *
 * @package HiaDigi
 */

defined( 'ABSPATH' ) || exit;

/** Widget class files, keyed by class name. */
function hd_widget_files(): array {
	return array(
		'HD_Hero'           => 'hero.php',
		'HD_Page_Hero'      => 'page-hero.php',
		'HD_Clients_Radar'  => 'clients-radar.php',
		'HD_Why_Crowd'      => 'why-crowd.php',
		'HD_Services'       => 'services.php',
		'HD_Work_Showcase'  => 'work-showcase.php',
		'HD_Process'        => 'process.php',
		'HD_Numbers'        => 'numbers.php',
		'HD_Reviews'        => 'reviews.php',
		'HD_Pricing'        => 'pricing.php',
		'HD_FAQ'            => 'faq.php',
		'HD_Posts'          => 'posts.php',
		'HD_CTA'            => 'cta.php',
		'HD_Content'        => 'content.php',
		'HD_Portfolio_Grid' => 'portfolio-grid.php',
		'HD_Contact'        => 'contact.php',
		'HD_Team'           => 'team.php',
		'HD_Embeds'         => 'embeds.php',
		'HD_About'          => 'about.php',
		'HD_Service_Page'   => 'service-page.php',
		'HD_Image_Row'      => 'image-row.php',
	);
}

add_action(
	'elementor/elements/categories_registered',
	function ( $manager ) {
		$manager->add_category( 'hiadigi', array( 'title' => __( 'HiaDigi', 'hiadigi' ), 'icon' => 'eicon-star' ) );
	}
);

add_action(
	'elementor/widgets/register',
	function ( $widgets_manager ) {
		require_once HD_DIR . '/inc/elementor/class-hd-widget.php';
		foreach ( hd_widget_files() as $class => $file ) {
			require_once HD_DIR . '/inc/elementor/widgets/' . $file;
			if ( class_exists( $class ) ) {
				$widgets_manager->register( new $class() );
			}
		}
	}
);

/* Page Settings → "HiaDigi header" (light/dark header over the first section). */
add_action(
	'elementor/documents/register_controls',
	function ( $document ) {
		if ( ! $document instanceof \Elementor\Core\DocumentTypes\PageBase ) {
			return;
		}
		$document->start_controls_section(
			'hd_page',
			array(
				'label' => __( 'HiaDigi', 'hiadigi' ),
				'tab'   => \Elementor\Controls_Manager::TAB_SETTINGS,
			)
		);
		$document->add_control(
			'hd_header_style',
			array(
				'label'       => __( 'Header style', 'hiadigi' ),
				'type'        => \Elementor\Controls_Manager::SELECT,
				'default'     => 'light',
				'options'     => array(
					'light' => __( 'Dark text (light first section)', 'hiadigi' ),
					'dark'  => __( 'White text (dark first section)', 'hiadigi' ),
				),
				'description' => __( 'Match the colour of the first section so the menu stays readable.', 'hiadigi' ),
			)
		);
		$document->end_controls_section();
	}
);

/* Use the canvas-like full width template for every Elementor page (header/footer still come from the theme). */
add_filter(
	'template_include',
	function ( $template ) {
		if ( is_singular( 'page' ) && class_exists( '\Elementor\Plugin' ) ) {
			$doc = \Elementor\Plugin::$instance->documents->get( get_the_ID() );
			if ( $doc && $doc->is_built_with_elementor() ) {
				$t = locate_template( 'templates/elementor-page.php' );
				if ( $t ) {
					return $t;
				}
			}
		}
		return $template;
	},
	99
);

/* Editor: show the theme's fonts and tokens inside Elementor's preview. */
add_action(
	'elementor/preview/enqueue_styles',
	function () {
		wp_enqueue_style( 'hiadigi' );
	}
);
