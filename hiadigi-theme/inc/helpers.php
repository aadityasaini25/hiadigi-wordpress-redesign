<?php
/**
 * Template helpers shared by templates and Elementor widgets.
 *
 * @package HiaDigi
 */

defined( 'ABSPATH' ) || exit;

/**
 * Read a HiaDigi Customizer setting (Appearance → Customize → HiaDigi).
 */
function hd_opt( string $key, $default = '' ) {
	$value = get_theme_mod( 'hd_' . $key, null );
	if ( null === $value || '' === $value ) {
		$defaults = hd_opt_defaults();
		return $defaults[ $key ] ?? $default;
	}
	return $value;
}

/**
 * Defaults are structural only (labels, links to existing pages). Business
 * details (phone, e-mail, address, social URLs, tracking IDs) are stored in the
 * database by the setup tool, never hard-coded here.
 */
function hd_opt_defaults(): array {
	return array(
		'header_cta_label' => __( 'Let\'s talk', 'hiadigi' ),
		'header_cta_url'   => '/talk-with-us/',
		'footer_cta_label' => __( 'Book a free consultation', 'hiadigi' ),
		'footer_cta_url'   => '/free-consultation/',
		'timezone'         => 'Asia/Kolkata',
		'time_label'       => 'New Delhi',
		'wordmark'         => get_bloginfo( 'name' ),
	);
}

/**
 * Turn editor text into heading markup.
 * {word}  → highlighted word (accent box on light, accent text on dark)
 * newline or " | " → line break
 */
function hd_hl( ?string $text ): string {
	$text = (string) $text;
	if ( '' === trim( $text ) ) {
		return '';
	}
	$text = esc_html( $text );
	$text = preg_replace( '/\{([^}]+)\}/u', '<mark class="hl">$1</mark>', $text );
	$text = preg_replace( '/\s*(\r\n|\n|\s\|\s)\s*/u', '<br>', $text );
	return $text;
}

/** Strip highlight syntax, for attributes and plain-text contexts. */
function hd_plain( ?string $text ): string {
	return trim( preg_replace( '/\s+/', ' ', str_replace( array( '{', '}', ' | ' ), array( '', '', ' ' ), (string) $text ) ) );
}

/**
 * Inline SVG icon set (stroke icons, 24px grid, currentColor).
 */
function hd_icon( string $name, string $class = '' ): string {
	$paths = array(
		'arrow-up-right' => '<path d="M7 17 17 7M8 7h9v9"/>',
		'arrow-right'    => '<path d="M5 12h14M13 6l6 6-6 6"/>',
		'arrow-left'     => '<path d="M19 12H5M11 18l-6-6 6-6"/>',
		'calendar'       => '<rect x="4" y="5" width="16" height="15" rx="2.5"/><path d="M4 10h16M9 3v4M15 3v4"/>',
		'plus'           => '<path d="M12 5v14M5 12h14"/>',
		'minus'          => '<path d="M5 12h14"/>',
		'close'          => '<path d="M6 6l12 12M18 6 6 18"/>',
		'check'          => '<path d="m5 12.5 4.2 4.2L19 7"/>',
		'menu'           => '<path d="M4 8h16M4 16h10"/>',
		'chevron-down'   => '<path d="m6 9 6 6 6-6"/>',
		'mail'           => '<rect x="3.5" y="5.5" width="17" height="13" rx="2.5"/><path d="m4 7 8 6 8-6"/>',
		'phone'          => '<path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a1 1 0 0 1-1 1A16 16 0 0 1 4 5a1 1 0 0 1 1-1z"/>',
		'pin'            => '<path d="M12 21s7-6.2 7-11.5A7 7 0 0 0 5 9.5C5 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/>',
		'clock'          => '<circle cx="12" cy="12" r="8.5"/><path d="M12 7.5V12l3 2"/>',
		'search'         => '<circle cx="11" cy="11" r="6.5"/><path d="m20 20-4.2-4.2"/>',
		'star'           => '<path d="m12 3.5 2.6 5.3 5.9.9-4.3 4.1 1 5.8L12 16.9l-5.2 2.7 1-5.8L3.5 9.7l5.9-.9z"/>',
		'heart'          => '<path d="M12 20s-7.5-4.6-7.5-10A4.3 4.3 0 0 1 12 7.4 4.3 4.3 0 0 1 19.5 10c0 5.4-7.5 10-7.5 10z"/>',
		'bolt'           => '<path d="M13 3 5 14h6l-1 7 8-11h-6z"/>',
		'link'           => '<path d="M10 14a4 4 0 0 0 5.7 0l3-3a4 4 0 0 0-5.7-5.7l-1 1M14 10a4 4 0 0 0-5.7 0l-3 3a4 4 0 0 0 5.7 5.7l1-1"/>',
		'whatsapp'       => '<path d="M4 20l1.3-4A8 8 0 1 1 8 18.7z"/><path d="M9 9.5c.3 2.2 2.3 4.2 4.5 4.6l1-1.1 1.8.8c-.2 1.2-1.1 1.9-2.3 1.9A6 6 0 0 1 8 9.7c0-1.2.7-2.1 1.9-2.3l.8 1.8z"/>',
	);
	if ( ! isset( $paths[ $name ] ) ) {
		return '';
	}
	return sprintf(
		'<svg class="icon icon--%1$s %2$s" viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">%3$s</svg>',
		esc_attr( $name ),
		esc_attr( $class ),
		$paths[ $name ]
	);
}

/**
 * Pill button with a round icon, as used throughout the design.
 *
 * @param array $args label, url, style (dark|accent|ghost|glass), icon, new_tab, class.
 */
function hd_button( array $args ): string {
	$a = wp_parse_args(
		$args,
		array(
			'label'   => '',
			'url'     => '',
			'style'   => 'dark',
			'icon'    => 'arrow-up-right',
			'new_tab' => false,
			'class'   => '',
			'nofollow' => false,
		)
	);
	if ( '' === trim( (string) $a['label'] ) || '' === trim( (string) $a['url'] ) ) {
		return '';
	}
	$rel = array();
	if ( $a['new_tab'] ) {
		$rel[] = 'noopener';
	}
	if ( $a['nofollow'] ) {
		$rel[] = 'nofollow';
	}
	return sprintf(
		'<a class="btn btn--%1$s %2$s" href="%3$s"%4$s%5$s><span class="btn__label">%6$s</span><span class="btn__icon">%7$s</span></a>',
		esc_attr( $a['style'] ),
		esc_attr( $a['class'] ),
		esc_url( $a['url'] ),
		$a['new_tab'] ? ' target="_blank"' : '',
		$rel ? ' rel="' . esc_attr( implode( ' ', $rel ) ) . '"' : '',
		esc_html( $a['label'] ),
		hd_icon( $a['icon'] )
	);
}

/** Build a button from an Elementor URL control + label. */
function hd_el_button( string $label, $link, string $style = 'dark', string $icon = 'arrow-up-right', string $class = '' ): string {
	$link = is_array( $link ) ? $link : array( 'url' => (string) $link );
	return hd_button(
		array(
			'label'    => $label,
			'url'      => $link['url'] ?? '',
			'new_tab'  => ! empty( $link['is_external'] ),
			'nofollow' => ! empty( $link['nofollow'] ),
			'style'    => $style,
			'icon'     => $icon,
			'class'    => $class,
		)
	);
}

/** Section label chip: "(01) Services". */
function hd_chip( ?string $text, string $class = '' ): string {
	if ( '' === trim( (string) $text ) ) {
		return '';
	}
	return sprintf( '<span class="chip %s"><span class="chip__dot" aria-hidden="true"></span>%s</span>', esc_attr( $class ), esc_html( $text ) );
}

/**
 * Responsive image from an attachment ID, or a plain URL as fallback.
 * Always outputs width/height to prevent layout shift.
 */
function hd_img( $image, string $size = 'large', array $attr = array() ): string {
	$id  = 0;
	$url = '';
	$alt = $attr['alt'] ?? null;
	if ( is_array( $image ) ) {
		$id  = (int) ( $image['id'] ?? 0 );
		$url = (string) ( $image['url'] ?? '' );
		if ( null === $alt && ! empty( $image['alt'] ) ) {
			$alt = $image['alt'];
		}
	} elseif ( is_numeric( $image ) ) {
		$id = (int) $image;
	} else {
		$url = (string) $image;
	}
	if ( ! $id && $url ) {
		$id = attachment_url_to_postid( $url );
	}
	$defaults = array( 'loading' => 'lazy', 'decoding' => 'async' );
	$attr     = array_merge( $defaults, $attr );
	if ( null !== $alt ) {
		$attr['alt'] = $alt;
	}
	if ( $id && wp_attachment_is_image( $id ) ) {
		return wp_get_attachment_image( $id, $size, false, $attr );
	}
	if ( ! $url ) {
		return '';
	}
	$html = '<img src="' . esc_url( $url ) . '"';
	foreach ( $attr as $k => $v ) {
		$html .= ' ' . esc_attr( $k ) . '="' . esc_attr( (string) $v ) . '"';
	}
	return $html . '>';
}

/** Country suffix in HiaDigi's portfolio titles ("Ozcoolers Australia"). */
function hd_split_country( string $title ): array {
	$countries = array( 'United Arab Emirates', 'Australia', 'India', 'Dubai', 'Canada', 'Malaysia', 'Norway', 'Singapore', 'UAE', 'Abu Dhabi', 'Sharjah' );
	foreach ( $countries as $c ) {
		if ( preg_match( '/^(.*?)\s+' . preg_quote( $c, '/' ) . '$/i', $title, $m ) ) {
			return array( trim( $m[1] ), $c );
		}
	}
	return array( $title, '' );
}

/** Two-digit index: 1 → "01". */
function hd_num( int $n ): string {
	return str_pad( (string) $n, 2, '0', STR_PAD_LEFT );
}

/** Link of a portfolio item, or the portfolio page when it has no detail page. */
function hd_portfolio_link( int $post_id ): string {
	$link = get_permalink( $post_id );
	$ext  = get_post_meta( $post_id, '_links_to', true ); // "Page Links To" plugin.
	if ( '#' === $ext || '' === trim( (string) $ext ) && get_post_meta( $post_id, '_links_to_target', true ) ) {
		return home_url( '/our-portfolio/' );
	}
	if ( $ext && '#' !== $ext ) {
		return $ext;
	}
	return $link ?: home_url( '/our-portfolio/' );
}

/**
 * True when a string is template placeholder text (Lorem Ipsum and similar).
 */
function hd_is_placeholder( ?string $text ): bool {
	return (bool) preg_match( '/(lorem ipsum|dolor sit amet|dicta sunt explicabo|consectetur adipiscing)/i', (string) $text );
}

/**
 * Portfolio grid with filter buttons. Shared by the Elementor widget and the
 * portfolio archive templates.
 *
 * @param WP_Post[] $posts Portfolio posts.
 * @param array     $o     filter_label, all_label.
 */
function hd_render_pgrid( array $posts, array $o = array() ): void {
	$o     = wp_parse_args( $o, array( 'filter_label' => __( 'Filter by service', 'hiadigi' ), 'all_label' => __( 'All', 'hiadigi' ) ) );
	$terms = array();
	foreach ( $posts as $p ) {
		$pt = get_the_terms( $p, 'cpt_portfolio_group' );
		foreach ( ( $pt && ! is_wp_error( $pt ) ) ? $pt : array() as $t ) {
			$terms[ $t->slug ] = $terms[ $t->slug ] ?? array( 'name' => $t->name, 'n' => 0 );
			++$terms[ $t->slug ]['n'];
		}
	}
	?>
	<div class="filters" role="toolbar" aria-label="<?php echo esc_attr( $o['filter_label'] ); ?>" data-filters>
		<p class="filters__label mono"><span class="ring" aria-hidden="true"></span><?php echo esc_html( $o['filter_label'] ); ?></p>
		<button type="button" class="filter is-active" data-filter="*" aria-pressed="true"><?php echo esc_html( $o['all_label'] ); ?><span class="filter__count"><?php echo (int) count( $posts ); ?></span></button>
		<?php foreach ( $terms as $slug => $t ) : ?>
			<button type="button" class="filter" data-filter="<?php echo esc_attr( $slug ); ?>" aria-pressed="false"><?php echo esc_html( $t['name'] ); ?><span class="filter__count"><?php echo (int) $t['n']; ?></span></button>
		<?php endforeach; ?>
	</div>
	<ul class="pgrid" data-grid>
		<?php
		foreach ( $posts as $i => $p ) :
			list( $name, $country ) = hd_split_country( get_the_title( $p ) );
			$pt                     = get_the_terms( $p, 'cpt_portfolio_group' );
			$pt                     = ( $pt && ! is_wp_error( $pt ) ) ? $pt : array();
			$link                   = hd_portfolio_link( $p->ID );
			$is_detail              = untrailingslashit( $link ) !== untrailingslashit( home_url( '/our-portfolio' ) );
			$open                   = $is_detail ? '<a class="pcard__link" href="' . esc_url( $link ) . '">' : '<div class="pcard__link">';
			?>
			<li class="pcard" data-cats="<?php echo esc_attr( implode( ' ', wp_list_pluck( $pt, 'slug' ) ) ); ?>" data-reveal style="--d:<?php echo esc_attr( ( $i % 3 ) * 0.07 ); ?>s">
				<?php echo $open; // phpcs:ignore WordPress.Security.EscapeOutput ?>
					<div class="pcard__media">
						<?php echo get_the_post_thumbnail( $p, 'hd-card', array( 'alt' => sprintf( /* translators: %s: project name */ __( '%s project artwork', 'hiadigi' ), $name ), 'sizes' => '(min-width: 1024px) 30vw, (min-width: 768px) 46vw, 92vw' ) ); ?>
						<?php if ( $pt ) : ?><span class="tag tag--light"><?php echo esc_html( $pt[0]->name ); ?></span><?php endif; ?>
						<?php if ( $is_detail ) : ?><span class="pcard__arrow" aria-hidden="true"><?php echo hd_icon( 'arrow-up-right' ); // phpcs:ignore ?></span><?php endif; ?>
					</div>
					<div class="pcard__body">
						<h3 class="pcard__title"><?php echo esc_html( $name ); ?></h3>
						<?php if ( $country ) : ?><p class="mono"><?php echo esc_html( $country ); ?></p><?php endif; ?>
					</div>
				<?php echo $is_detail ? '</a>' : '</div>'; ?>
			</li>
		<?php endforeach; ?>
	</ul>
	<?php
}
