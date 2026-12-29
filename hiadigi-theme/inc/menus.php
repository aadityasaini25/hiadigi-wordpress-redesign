<?php
/**
 * Navigation markup.
 *
 * @package HiaDigi
 */

defined( 'ABSPATH' ) || exit;

/**
 * Walker for the header pill navigation: top-level links, dropdown panels for
 * children (and grouped columns for grandchildren, e.g. Our Presence → Singapore → Tampines).
 */
class HD_Nav_Walker extends Walker_Nav_Menu {

	public function start_lvl( &$output, $depth = 0, $args = null ) {
		$cls     = 0 === $depth ? 'nav__panel' : 'nav__group-list';
		$output .= '<ul class="' . $cls . '">';
	}

	public function end_lvl( &$output, $depth = 0, $args = null ) {
		$output .= '</ul>';
	}

	public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
		$classes      = empty( $item->classes ) ? array() : (array) $item->classes;
		$has_children = in_array( 'menu-item-has-children', $classes, true );
		$current      = array_intersect( array( 'current-menu-item', 'current-menu-ancestor', 'current-menu-parent', 'current_page_item', 'current_page_ancestor' ), $classes );
		$li           = array( 'nav__item', 'nav__item--d' . $depth );
		if ( $has_children ) {
			$li[] = 'has-children';
		}
		if ( $current ) {
			$li[] = 'is-current';
		}
		$output .= '<li class="' . esc_attr( implode( ' ', $li ) ) . '">';

		$url    = $item->url && '#' !== $item->url ? $item->url : '';
		$title  = apply_filters( 'the_title', $item->title, $item->ID );
		$aria   = in_array( 'current-menu-item', $classes, true ) ? ' aria-current="page"' : '';
		$target = $item->target ? ' target="' . esc_attr( $item->target ) . '" rel="noopener"' : '';

		if ( 0 === $depth && $has_children ) {
			$label = esc_html( $title ) . hd_icon( 'chevron-down', 'nav__chev' );
			if ( $url ) {
				$output .= '<a class="nav__link" href="' . esc_url( $url ) . '"' . $aria . $target . '>' . esc_html( $title ) . '</a>';
				$output .= '<button class="nav__toggle" type="button" aria-expanded="false" aria-label="' . esc_attr( sprintf( /* translators: %s menu item */ __( 'Open %s menu', 'hiadigi' ), $title ) ) . '">' . hd_icon( 'chevron-down', 'nav__chev' ) . '</button>';
			} else {
				$output .= '<button class="nav__link nav__toggle nav__toggle--label" type="button" aria-expanded="false">' . $label . '</button>';
			}
			return;
		}
		$cls = 0 === $depth ? 'nav__link' : ( $has_children ? 'nav__group-title' : 'nav__sublink' );
		if ( $url ) {
			$output .= '<a class="' . $cls . '" href="' . esc_url( $url ) . '"' . $aria . $target . '>' . esc_html( $title ) . '</a>';
		} else {
			$output .= '<span class="' . $cls . '">' . esc_html( $title ) . '</span>';
		}
	}

	public function end_el( &$output, $item, $depth = 0, $args = null ) {
		$output .= '</li>';
	}
}

/** Header navigation (desktop pill + mobile panel share the same menu). */
function hd_primary_nav( string $class = 'nav' ): void {
	if ( ! has_nav_menu( 'primary' ) ) {
		if ( current_user_can( 'edit_theme_options' ) ) {
			echo '<a class="nav__link" href="' . esc_url( admin_url( 'nav-menus.php' ) ) . '">' . esc_html__( 'Assign a Primary menu', 'hiadigi' ) . '</a>';
		}
		return;
	}
	wp_nav_menu(
		array(
			'theme_location' => 'primary',
			'container'      => false,
			'menu_class'     => $class,
			'items_wrap'     => '<ul class="%2$s">%3$s</ul>',
			'walker'         => new HD_Nav_Walker(),
			'depth'          => 3,
			'fallback_cb'    => false,
		)
	);
}

/** Simple list menu for the footer columns. */
function hd_footer_menu( string $location, string $class = 'footer__links' ): string {
	if ( ! has_nav_menu( $location ) ) {
		return '';
	}
	return (string) wp_nav_menu(
		array(
			'theme_location' => $location,
			'container'      => false,
			'menu_class'     => $class,
			'depth'          => 1,
			'echo'           => false,
			'fallback_cb'    => false,
		)
	);
}

/** Menu name for a location, used as the footer column heading. */
function hd_menu_name( string $location, string $fallback ): string {
	$locations = get_nav_menu_locations();
	if ( ! empty( $locations[ $location ] ) ) {
		$menu = wp_get_nav_menu_object( $locations[ $location ] );
		if ( $menu ) {
			// "Services · HiaDigi" → "Services" (the suffix keeps setup menus apart from older menus).
			return trim( preg_replace( '/\s*·\s*HiaDigi$/u', '', $menu->name ) );
		}
	}
	return $fallback;
}

/**
 * Menu items that point at an image (attachment) instead of its page — e.g. the
 * "search-engine-optimization-image" attachment — link to the matching page.
 */
function hd_fix_attachment_menu_items( array $items ): array {
	foreach ( $items as $item ) {
		if ( 'post_type' !== $item->type || 'attachment' !== $item->object ) {
			continue;
		}
		$att  = get_post( (int) $item->object_id );
		$page = $att ? get_page_by_path( preg_replace( '/-(image|img|png|jpg|jpeg|webp)$/', '', $att->post_name ) ) : null;
		if ( ! $page && '' !== trim( (string) $item->title ) ) {
			$found = get_posts( array( 'post_type' => 'page', 'post_status' => 'publish', 'title' => $item->title, 'numberposts' => 1 ) );
			$page  = $found ? $found[0] : null;
		}
		if ( $page ) {
			$item->url       = get_permalink( $page );
			$item->object    = 'page';
			$item->object_id = $page->ID;
		}
	}
	return $items;
}
add_filter( 'wp_nav_menu_objects', 'hd_fix_attachment_menu_items' );
