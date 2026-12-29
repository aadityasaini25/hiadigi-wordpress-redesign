<?php
/**
 * Content types.
 *
 * The live site's portfolio, testimonials and journey entries are stored as
 * ThemeREX Addons post types (cpt_portfolio, cpt_testimonials, cpt_services).
 * The theme registers the same post types with the same URLs, but only when
 * ThemeREX Addons is not active, so existing entries and URLs keep working
 * either way.
 *
 * @package HiaDigi
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'init',
	function () {
		if ( ! post_type_exists( 'cpt_portfolio' ) ) {
			register_post_type(
				'cpt_portfolio',
				array(
					'labels'       => array(
						'name'          => __( 'Portfolio', 'hiadigi' ),
						'singular_name' => __( 'Project', 'hiadigi' ),
						'add_new_item'  => __( 'Add project', 'hiadigi' ),
						'edit_item'     => __( 'Edit project', 'hiadigi' ),
					),
					'public'       => true,
					'has_archive'  => 'portfolio',
					'rewrite'      => array( 'slug' => 'portfolio', 'with_front' => false ),
					'menu_icon'    => 'dashicons-portfolio',
					'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt', 'page-attributes' ),
					'show_in_rest' => true,
				)
			);
		}
		if ( ! taxonomy_exists( 'cpt_portfolio_group' ) ) {
			register_taxonomy(
				'cpt_portfolio_group',
				'cpt_portfolio',
				array(
					'labels'            => array( 'name' => __( 'Project categories', 'hiadigi' ), 'singular_name' => __( 'Project category', 'hiadigi' ) ),
					'hierarchical'      => true,
					'public'            => true,
					'rewrite'           => array( 'slug' => 'portfolio_group', 'with_front' => false ),
					'show_admin_column' => true,
					'show_in_rest'      => true,
				)
			);
		}
		if ( ! post_type_exists( 'cpt_testimonials' ) ) {
			register_post_type(
				'cpt_testimonials',
				array(
					'labels'       => array( 'name' => __( 'Testimonials', 'hiadigi' ), 'singular_name' => __( 'Testimonial', 'hiadigi' ), 'add_new_item' => __( 'Add testimonial', 'hiadigi' ) ),
					'public'       => false,
					'show_ui'      => true,
					'menu_icon'    => 'dashicons-format-quote',
					'supports'     => array( 'title', 'editor', 'thumbnail', 'page-attributes' ),
					'show_in_rest' => true,
				)
			);
		}
		if ( ! post_type_exists( 'cpt_services' ) ) {
			// Used on the live site for the "Our Journey" milestones (Founded 2017 …).
			register_post_type(
				'cpt_services',
				array(
					'labels'       => array( 'name' => __( 'Services', 'hiadigi' ), 'menu_name' => __( 'Journey milestones', 'hiadigi' ), 'singular_name' => __( 'Milestone', 'hiadigi' ), 'add_new_item' => __( 'Add milestone', 'hiadigi' ) ),
					'public'       => true,
					'has_archive'  => 'services',
					'rewrite'      => array( 'slug' => 'services', 'with_front' => false ),
					'menu_icon'    => 'dashicons-flag',
					'supports'     => array( 'title', 'editor', 'thumbnail', 'page-attributes' ),
					'show_in_rest' => true,
				)
			);
		}
		if ( ! post_type_exists( 'cpt_team' ) ) {
			register_post_type(
				'cpt_team',
				array(
					'labels'       => array( 'name' => __( 'Team', 'hiadigi' ), 'singular_name' => __( 'Team member', 'hiadigi' ), 'add_new_item' => __( 'Add team member', 'hiadigi' ) ),
					'public'       => false,
					'show_ui'      => true,
					'menu_icon'    => 'dashicons-groups',
					'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt', 'page-attributes' ),
					'show_in_rest' => true,
				)
			);
		}
	},
	20
);

/* "Role / company" field for testimonials and team members. */
add_action(
	'add_meta_boxes',
	function () {
		foreach ( array( 'cpt_testimonials', 'cpt_team' ) as $pt ) {
			add_meta_box(
				'hd_role',
				__( 'Role / company', 'hiadigi' ),
				function ( $post ) {
					wp_nonce_field( 'hd_role', 'hd_role_nonce' );
					printf(
						'<input type="text" class="widefat" name="hd_role" value="%s" placeholder="%s">',
						esc_attr( get_post_meta( $post->ID, 'hd_role', true ) ),
						esc_attr__( 'e.g. Founder, Company name', 'hiadigi' )
					);
				},
				$pt,
				'side'
			);
		}
	}
);

add_action(
	'save_post',
	function ( $post_id ) {
		if ( ! isset( $_POST['hd_role_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['hd_role_nonce'] ), 'hd_role' ) ) {
			return;
		}
		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}
		update_post_meta( $post_id, 'hd_role', sanitize_text_field( wp_unslash( $_POST['hd_role'] ?? '' ) ) );
	}
);

/* Google star rating for testimonials copied from Google (1-5). Stars only show when this is set. */
add_action(
	'add_meta_boxes',
	function () {
		add_meta_box(
			'hd_rating',
			__( 'Google rating', 'hiadigi' ),
			function ( $post ) {
				wp_nonce_field( 'hd_rating', 'hd_rating_nonce' );
				$v = (int) get_post_meta( $post->ID, 'hd_rating', true );
				echo '<select name="hd_rating" class="widefat"><option value="0">' . esc_html__( 'Not set (no stars shown)', 'hiadigi' ) . '</option>';
				for ( $i = 5; $i >= 1; $i-- ) {
					printf( '<option value="%1$d"%2$s>%1$d ★</option>', (int) $i, selected( $v, $i, false ) );
				}
				echo '</select><p class="description">' . esc_html__( 'The star rating this review has on Google.', 'hiadigi' ) . '</p>';
			},
			'cpt_testimonials',
			'side'
		);
	}
);

add_action(
	'save_post_cpt_testimonials',
	function ( $post_id ) {
		if ( ! isset( $_POST['hd_rating_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['hd_rating_nonce'] ), 'hd_rating' ) ) {
			return;
		}
		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}
		$r = max( 0, min( 5, absint( $_POST['hd_rating'] ?? 0 ) ) );
		update_post_meta( $post_id, 'hd_rating', $r );
	}
);
