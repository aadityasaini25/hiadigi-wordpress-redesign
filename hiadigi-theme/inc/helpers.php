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
		'header_cta_label' => __( 'Let\'s Talk', 'hiadigi' ),
		'header_cta_url'   => '/talk-with-us/',
		'footer_cta_label' => __( 'Book a Free Consultation', 'hiadigi' ),
		'footer_cta_url'   => '/free-consultation/',
		'timezone'         => 'Asia/Kolkata',
		'time_label'       => 'New Delhi',
		'availability'     => __( 'Available 24/7', 'hiadigi' ),
		'availability_note' => __( 'For clients in every time zone', 'hiadigi' ),
		'wordmark'         => get_bloginfo( 'name' ),
		'instagram'        => 'https://www.instagram.com/hiadigimarketing/',
		'facebook'         => 'https://www.facebook.com/Hiadigi/',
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
		'instagram' => '<rect x="3.5" y="3.5" width="17" height="17" rx="5"/><circle cx="12" cy="12" r="3.8"/><path d="M17.2 6.8h.01"/>',
		'facebook' => '<path d="M14.5 21v-7.6h2.6l.4-3h-3V8.5c0-.9.3-1.5 1.6-1.5h1.6V4.3c-.3 0-1.2-.1-2.3-.1-2.3 0-3.9 1.4-3.9 4v2.2H8.9v3h2.6V21"/>',
		'linkedin' => '<rect x="3.5" y="3.5" width="17" height="17" rx="3"/><path d="M8 10.5V16M8 7.9v.1M11.6 16v-3.1c0-1.5.9-2.4 2.1-2.4 1.2 0 1.9.8 1.9 2.4V16M11.6 10.5V16"/>',
		'youtube' => '<rect x="2.5" y="5.5" width="19" height="13" rx="4"/><path d="m10.4 9.4 4.4 2.6-4.4 2.6z"/>',
		'x' => '<path d="M4.5 4h4l11 16h-4zM19.5 4l-6.3 7.1M4.5 20l6.3-7.1"/>',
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
function hd_chip( ?string $text, string $class = '', bool $line = false ): string {
	if ( '' === trim( (string) $text ) ) {
		return '';
	}
	// Section markers typed as "(01) Why HiaDigi": the number is dropped (client request); a drawn rule + label remain.
	if ( preg_match( '/^\((\d{1,3})\)\s+(.+)$/u', trim( (string) $text ), $m ) ) {
		return sprintf( '<span class="chip chip--num %s"><span class="chip__label">%s</span></span>', esc_attr( $class ), esc_html( $m[2] ) );
	}
	// $line: same rule + label look as the other section headings, for plain labels.
	if ( $line ) {
		return sprintf( '<span class="chip chip--num %s"><span class="chip__label">%s</span></span>', esc_attr( $class ), esc_html( trim( (string) $text ) ) );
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
	<div class="pindex pindex--all">
		<ol class="pindex__list" data-grid>
			<?php
			foreach ( $posts as $i => $p ) :
				list( $name, $country ) = hd_split_country( get_the_title( $p ) );
				$pt                     = get_the_terms( $p, 'cpt_portfolio_group' );
				$pt                     = ( $pt && ! is_wp_error( $pt ) ) ? $pt : array();
				$link                   = hd_portfolio_link( $p->ID );
				$is_detail              = untrailingslashit( $link ) !== untrailingslashit( home_url( '/our-portfolio' ) );
				$tag                    = $is_detail ? 'a' : 'div';
				?>
				<li class="pindex__item" data-cats="<?php echo esc_attr( implode( ' ', wp_list_pluck( $pt, 'slug' ) ) ); ?>" data-reveal style="--d:<?php echo esc_attr( min( $i, 6 ) * 0.04 ); ?>s">
					<<?php echo $tag; // phpcs:ignore ?> class="pindex__row"<?php echo $is_detail ? ' href="' . esc_url( $link ) . '"' : ''; ?>>
						<span class="pindex__num mono" aria-hidden="true"></span>
						<h3 class="pindex__name"><?php echo esc_html( $name ); ?></h3>
						<span class="pindex__meta mono"><span class="pindex__country"><?php echo esc_html( $country ?: __( 'Client project', 'hiadigi' ) ); ?></span><?php if ( $pt ) : ?><span class="pindex__svc"><?php echo esc_html( $pt[0]->name ); ?></span><?php endif; ?></span>
						<?php if ( $is_detail ) : ?><span class="pindex__go" aria-hidden="true"><?php echo hd_icon( 'arrow-up-right' ); // phpcs:ignore ?></span><?php endif; ?>
					</<?php echo $tag; // phpcs:ignore ?>>
				</li>
			<?php endforeach; ?>
		</ol>
	</div>
	<?php
}

/** Google "G" mark, used to label reviews that were posted on Google. */
function hd_google_g(): string {
	return '<svg class="g-logo" viewBox="0 0 48 48" width="24" height="24" aria-hidden="true" focusable="false"><path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/><path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"/><path fill="#FBBC05" d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z"/><path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/></svg>';
}

/**
 * Caption for an image control value: the Media Library caption, else a known
 * caption for photos shipped with the site (matched by file name).
 */
function hd_image_caption( $image ): string {
	$id  = is_array( $image ) ? (int) ( $image['id'] ?? 0 ) : (int) $image;
	$url = is_array( $image ) ? (string) ( $image['url'] ?? '' ) : '';
	if ( $id ) {
		$cap = (string) wp_get_attachment_caption( $id );
		if ( '' !== trim( $cap ) ) {
			return $cap;
		}
		$url = $url ?: (string) wp_get_attachment_url( $id );
	}
	$known = array(
		'WhatsApp-Image-2026-03-26-at-1.34.05-PM' => 'Dr. (Maj) Sharad Shrivastava | Gouri Clinic, Dwarka',
		'WhatsApp-Image-2026-03-26-at-1.34.07-PM' => 'Dr. Inder Kasturia | Kasturia Medical Centre, Dwarka',
	);
	$stem = preg_replace( array( '/\.[a-z0-9]+$/i', '/-(\d+x\d+|scaled)$/' ), '', basename( (string) wp_parse_url( $url, PHP_URL_PATH ) ) );
	return $known[ $stem ] ?? '';
}

/** "Name | Place" -> figcaption over a photo. */
function hd_figcap( string $caption ): string {
	$caption = trim( $caption );
	if ( '' === $caption ) {
		return '';
	}
	$parts = array_map( 'trim', explode( '|', $caption, 2 ) );
	return '<figcaption class="imgcap"><span class="imgcap__name">' . esc_html( $parts[0] ) . '</span>'
		. ( ! empty( $parts[1] ) ? '<span class="imgcap__sub mono">' . esc_html( $parts[1] ) . '</span>' : '' )
		. '</figcaption>';
}

/** Plain background layers carried over from the old site (not real photos). */
function hd_is_decorative_image( $image ): bool {
	$url = is_array( $image ) ? (string) ( $image['url'] ?? '' ) : (string) $image;
	if ( '' === $url && is_array( $image ) && ! empty( $image['id'] ) ) {
		$url = (string) wp_get_attachment_url( (int) $image['id'] );
	}
	$name = preg_replace( array( '/\.[a-z0-9]+$/i', '/-(\d+x\d+|scaled)$/' ), '', basename( (string) wp_parse_url( $url, PHP_URL_PATH ) ) );
	return in_array( $name, (array) apply_filters( 'hd_decorative_images', array( 'home-about-sec-image-1' ) ), true );
}

/**
 * City photos for the "Our presence" pages (assets/img/places/{slug}.webp).
 * Wikimedia Commons; cropped. Credits are shown in the photo caption as the licences require.
 */
function hd_place_photo( string $slug ): ?array {
	$places = array(
		'india' => array( 'title' => 'Taj Mahal, Agra', 'by' => 'Yann, edited by Jim Carter', 'license' => 'CC BY-SA 4.0', 'source' => 'https://commons.wikimedia.org/wiki/File:Taj_Mahal_(Edited).jpeg' ),
		'delhi' => array( 'title' => 'India Gate, New Delhi', 'by' => 'Vinitsharma98', 'license' => 'CC BY-SA 4.0', 'source' => 'https://commons.wikimedia.org/wiki/File:India_Gate_Sunset.jpg' ),
		'singapore' => array( 'title' => 'Marina Bay, Singapore', 'by' => 'Zexsen Xie', 'license' => 'CC BY 2.0', 'source' => 'https://commons.wikimedia.org/wiki/File:20150512_night_MBS.jpg' ),
		'tampines' => array( 'title' => 'Tampines Boulevard Park', 'by' => 'DreamyBeluga', 'license' => 'CC BY-SA 4.0', 'source' => 'https://commons.wikimedia.org/wiki/File:Tampines_Boulevard_Park.jpg' ),
		'bukit-batoks' => array( 'title' => 'Little Guilin, Bukit Batok', 'by' => 'Honymand', 'license' => 'CC BY-SA 4.0', 'source' => 'https://commons.wikimedia.org/wiki/File:Bukit_Gombak_Quarry.jpg' ),
		'jurong-east' => array( 'title' => 'Chinese Garden, Jurong East', 'by' => 'Brhb25', 'license' => 'CC BY-SA 4.0', 'source' => 'https://commons.wikimedia.org/wiki/File:Chinese_Garden.JPG' ),
		'woodlands' => array( 'title' => 'Woodlands Waterfront Park', 'by' => 'LN9267', 'license' => 'CC BY-SA 4.0', 'source' => 'https://commons.wikimedia.org/wiki/File:Woodlands_Waterfront_Park_15-05-2024(12).jpg' ),
		'ang-mo-kio' => array( 'title' => 'Singapore skyline', 'by' => 'Zexsen Xie', 'license' => 'CC BY 2.0', 'source' => 'https://commons.wikimedia.org/wiki/File:20150514_Excelsior_hotel_rooftop_bar_copy.jpg' ),
		'dubai' => array( 'title' => 'Burj Khalifa, Dubai', 'by' => 'Robert Bock', 'license' => 'CC0', 'source' => 'https://commons.wikimedia.org/wiki/File:Long_exposure_photo_of_Burj_Khalifa_in_Dubai_at_night_by_Robert_Bock,_2016_(Unsplash).jpg' ),
		'abu-dhabi' => array( 'title' => 'Abu Dhabi skyline', 'by' => 'Wadiia', 'license' => 'CC BY-SA 4.0', 'source' => 'https://commons.wikimedia.org/wiki/File:Abu_dhabi_skylines_2014.jpg' ),
		'sharjah' => array( 'title' => 'Sharjah and the Eye of the Emirates', 'by' => 'Jayraj77', 'license' => 'CC BY-SA 4.0', 'source' => 'https://commons.wikimedia.org/wiki/File:Nature_on_sharjah.jpg' ),
		'ajman' => array( 'title' => 'Ajman Museum', 'by' => 'Bahnfrend', 'license' => 'CC BY-SA 4.0', 'source' => 'https://commons.wikimedia.org/wiki/File:Ajman_Museum,_2007_(03).jpg' ),
		'al-ain' => array( 'title' => 'Al Ain', 'by' => 'Xiaotong Gao', 'license' => 'CC BY-SA 3.0', 'source' => 'https://commons.wikimedia.org/wiki/File:AL_AIN_-_panoramio_-_Xiaotong_Gao_(1).jpg' ),
		'sydney' => array( 'title' => 'Sydney Opera House and Harbour Bridge', 'by' => 'Benh Lieu Song', 'license' => 'CC BY-SA 4.0', 'source' => 'https://commons.wikimedia.org/wiki/File:Sydney_Opera_House_and_Harbour_Bridge_Dusk_(2)_2019-06-21.jpg' ),
		'melbourne' => array( 'title' => 'Flinders Street Station, Melbourne', 'by' => 'Philip Mallis', 'license' => 'CC BY-SA 3.0', 'source' => 'https://commons.wikimedia.org/wiki/File:Flinders_Station_and_trams.jpg' ),
		'brisbane' => array( 'title' => 'Brisbane from Kangaroo Point', 'by' => 'Chris Olszewski', 'license' => 'CC BY-SA 4.0', 'source' => 'https://commons.wikimedia.org/wiki/File:Brisbane_CBD_seen_from_Kangaroo_Point,_2024,_01_(2).jpg' ),
		'adelaide' => array( 'title' => 'Adelaide and Adelaide Oval', 'by' => 'Normangerman', 'license' => 'CC BY-SA 4.0', 'source' => 'https://commons.wikimedia.org/wiki/File:Adelaide_city_centre_view_crop.jpg' ),
		'perth' => array( 'title' => 'Elizabeth Quay, Perth', 'by' => 'U.S. Consulate General Perth', 'license' => 'Public domain', 'source' => 'https://commons.wikimedia.org/wiki/File:Perth,_Western_Australia_2019_(49612055228).jpg' ),
	);
	if ( ! isset( $places[ $slug ] ) || ! file_exists( HD_DIR . '/assets/img/places/' . $slug . '.webp' ) ) {
		return null;
	}
	return $places[ $slug ] + array( 'url' => HD_URI . '/assets/img/places/' . $slug . '.webp' );
}

/** Hero figure for a place photo, with its caption and credit. */
function hd_place_figure( array $pl ): string {
	$credit = sprintf( /* translators: 1: photographer, 2: licence */ __( 'Photo: %1$s · %2$s', 'hiadigi' ), $pl['by'], $pl['license'] ) . ( 'CC0' === $pl['license'] || 'Public domain' === $pl['license'] ? '' : ' · ' . __( 'cropped', 'hiadigi' ) );
	return '<figure class="phero__visual phero__visual--place">'
		. '<img src="' . esc_url( $pl['url'] ) . '" alt="' . esc_attr( $pl['title'] ) . '" width="1300" height="1234" loading="eager" fetchpriority="high" decoding="async">'
		. '<figcaption class="imgcap"><span class="imgcap__name">' . esc_html( $pl['title'] ) . '</span>'
		. '<a class="imgcap__sub mono" href="' . esc_url( $pl['source'] ) . '" target="_blank" rel="noopener">' . esc_html( $credit ) . '</a></figcaption>'
		. '</figure>';
}

/** Strip editor notes such as "Meta Description (160 characters):" that leaked into page text. */
function hd_clean_desc( $text ) {
	return is_string( $text ) ? preg_replace( '/^\s*meta\s*description\s*(\([^)]*\))?\s*:\s*/i', '', $text ) : $text;
}
add_filter( 'wpseo_metadesc', 'hd_clean_desc' );
add_filter( 'wpseo_opengraph_desc', 'hd_clean_desc' );
add_filter( 'wpseo_twitter_description', 'hd_clean_desc' );
