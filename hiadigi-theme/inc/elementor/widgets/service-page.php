<?php
/**
 * Service page body in one simple, repeating pattern: a text-only hero with an
 * "at a glance" card, then full-width rows (heading left, content right).
 * No illustrations — content is read straight down the page.
 *
 * @package HiaDigi
 */

defined( 'ABSPATH' ) || exit;

class HD_Service_Page extends HD_Widget {

	public function get_name() {
		return 'hd_service_page';
	}

	public function get_title() {
		return __( 'HiaDigi · Service page', 'hiadigi' );
	}

	public function get_icon() {
		return 'eicon-post-content';
	}

	protected function register_controls() {
		$this->start_controls_section( 'hero_s', array( 'label' => __( 'Hero', 'hiadigi' ) ) );
		$this->text( 'label', __( 'Breadcrumb / label', 'hiadigi' ), '' );
		$this->text( 'title', __( 'Title', 'hiadigi' ), '' );
		$this->textarea( 'intro', __( 'Intro', 'hiadigi' ), '' );
		$this->textarea( 'included', __( 'At a glance: included (one per line)', 'hiadigi' ), '' );
		$this->text( 'price', __( 'At a glance: price line (optional)', 'hiadigi' ), '' );
		$this->text( 'price_note', __( 'At a glance: price note', 'hiadigi' ), '' );
		$this->text( 'place', __( 'City photo (place slug, replaces the at-a-glance card)', 'hiadigi' ), '' );
		$this->text( 'crumb_parent', __( 'Breadcrumb parent', 'hiadigi' ), 'Services' );
		$this->text( 'crumb_parent_link', __( 'Breadcrumb parent link', 'hiadigi' ), '/#services' );
		$this->end_controls_section();
		$this->start_controls_section( 'rows_s', array( 'label' => __( 'Sections', 'hiadigi' ) ) );
		$this->help( 'rows_help', __( 'Each section: "## Heading" on its own line, then paragraphs. Lines starting with "- " become a checklist; "* Title | text" become cards; "+ value | label | colour" become big figures; "! img/path.webp | caption" adds an image; "@ video/desktop.mp4 | video/mobile.mp4 | desktop poster | mobile poster | caption" adds a playing website recording; "% img/screenshot.webp | caption" shows a tall screenshot scrolling inside a phone.', 'hiadigi' ) );
		$this->textarea( 'body', __( 'Sections', 'hiadigi' ), '' );
		$this->end_controls_section();
	}

	protected function render() {
		echo self::markup( (array) $this->get_settings_for_display() ); // phpcs:ignore WordPress.Security.EscapeOutput
	}

	/** Light inline formatting: **bold**. */
	private static function inline( string $t ): string {
		return preg_replace( '/\*\*(.+?)\*\*/', '<strong>$1</strong>', esc_html( $t ) );
	}

	private static function check(): string {
		return '<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5.5 12.5 4 4 9-9"/></svg>';
	}

	private static function btn( string $label, string $url, string $class, string $path ): string {
		return '<a class="btn ' . esc_attr( $class ) . '" href="' . esc_url( $url ) . '"><span class="btn__label">' . esc_html( $label ) . '</span><span class="btn__icon"><svg class="icon" viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $path . '</svg></span></a>';
	}

	/** Parse the sections text into rows of blocks. */
	private static function rows( string $raw ): array {
		$rows = array();
		$cur  = null;
		foreach ( preg_split( '/\R/', $raw ) as $line ) {
			$line = trim( $line );
			if ( '' === $line ) {
				continue;
			}
			if ( 0 === strpos( $line, '## ' ) ) {
				if ( $cur ) {
					$rows[] = $cur;
				}
				$cur = array( 'title' => substr( $line, 3 ), 'blocks' => array() );
				continue;
			}
			if ( ! $cur ) {
				$cur = array( 'title' => '', 'blocks' => array() );
			}
			$last = count( $cur['blocks'] ) - 1;
			if ( 0 === strpos( $line, '- ' ) ) {
				if ( $last < 0 || 'list' !== $cur['blocks'][ $last ]['type'] ) {
					$cur['blocks'][] = array( 'type' => 'list', 'items' => array() );
					$last++;
				}
				$cur['blocks'][ $last ]['items'][] = substr( $line, 2 );
			} elseif ( 0 === strpos( $line, '+ ' ) ) {
				if ( $last < 0 || 'stats' !== $cur['blocks'][ $last ]['type'] ) {
					$cur['blocks'][] = array( 'type' => 'stats', 'items' => array() );
					$last++;
				}
				$cur['blocks'][ $last ]['items'][] = array_map( 'trim', explode( '|', substr( $line, 2 ), 3 ) ) + array( '', '', '' );
			} elseif ( 0 === strpos( $line, '@ ' ) ) {
				$parts           = array_map( 'trim', explode( '|', substr( $line, 2 ), 5 ) ) + array( '', '', '', '', '' );
				$cur['blocks'][] = array( 'type' => 'demo', 'parts' => $parts );
			} elseif ( 0 === strpos( $line, '% ' ) ) {
				$parts           = array_map( 'trim', explode( '|', substr( $line, 2 ), 2 ) );
				$cur['blocks'][] = array( 'type' => 'phone', 'src' => $parts[0], 'caption' => $parts[1] ?? '' );
			} elseif ( 0 === strpos( $line, '! ' ) ) {
				$parts           = array_map( 'trim', explode( '|', substr( $line, 2 ), 2 ) );
				$cur['blocks'][] = array( 'type' => 'figure', 'src' => $parts[0], 'caption' => $parts[1] ?? '' );
			} elseif ( 0 === strpos( $line, '* ' ) ) {
				if ( $last < 0 || 'cards' !== $cur['blocks'][ $last ]['type'] ) {
					$cur['blocks'][] = array( 'type' => 'cards', 'items' => array() );
					$last++;
				}
				$parts                             = array_map( 'trim', explode( '|', substr( $line, 2 ), 2 ) );
				$cur['blocks'][ $last ]['items'][] = array( $parts[0], $parts[1] ?? '' );
			} else {
				$cur['blocks'][] = array( 'type' => 'p', 'text' => $line );
			}
		}
		if ( $cur ) {
			$rows[] = $cur;
		}
		return $rows;
	}

	public static function markup( array $s ): string {
		$s    = array_merge( array( 'label' => '', 'title' => '', 'intro' => '', 'included' => '', 'price' => '', 'price_note' => '', 'body' => '', 'place' => '', 'crumb_parent' => 'Services', 'crumb_parent_link' => '/#services' ), $s );
		$pl   = ( $s['place'] && function_exists( 'hd_place_photo' ) ) ? hd_place_photo( (string) $s['place'] ) : null;
		$inc  = array_filter( array_map( 'trim', explode( "\n", (string) $s['included'] ) ) );
		$o    = '';

		/* hero: text left, "at a glance" card right */
		$o .= '<section class="sp-hero' . ( $pl ? ' sp-hero--place' : '' ) . '" data-theme="' . ( $pl ? 'dark' : 'light' ) . '">';
		if ( $pl && function_exists( 'hd_place_figure' ) ) {
			// full-bleed city photo behind the hero text
			$o .= '<div class="sp-hero__photo">' . hd_place_figure( $pl ) . '</div>';
		}
		$o .= '<div class="container sp-hero__grid"><div class="sp-hero__text">';
		$o .= '<nav class="crumbs mono" aria-label="' . esc_attr__( 'Breadcrumb', 'hiadigi' ) . '"><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'hiadigi' ) . '</a><span aria-hidden="true">/</span>' . ( $s['crumb_parent'] ? '<a href="' . esc_url( home_url( (string) $s['crumb_parent_link'] ) ) . '">' . esc_html( $s['crumb_parent'] ) . '</a><span aria-hidden="true">/</span>' : '' ) . '<span aria-current="page">' . esc_html( $s['label'] ?: $s['title'] ) . '</span></nav>';
		if ( $pl ) {
			// the place name types in, then a line types through the services offered there
			$typed = array( 'SEO', 'Google Ads', 'Website development', 'Social media marketing' );
			$o    .= '<h1 class="sp-hero__title" data-type>' . esc_html( $s['title'] ) . '</h1>';
			$o    .= '<p class="sp-hero__typed" data-typed="' . esc_attr( implode( '|', $typed ) ) . '" aria-hidden="true"><span class="sp-hero__typed-txt">' . esc_html( $typed[0] ) . '</span><span class="tw-caret"></span><span class="sp-hero__typed-in"> ' . esc_html( sprintf( 'in %s', $s['title'] ) ) . '</span></p>';
		} else {
			$o .= '<h1 class="sp-hero__title" data-reveal>' . esc_html( $s['title'] ) . '</h1>';
		}
		if ( '' !== trim( (string) $s['intro'] ) ) {
			$o .= '<p class="sp-hero__intro" data-reveal style="--d:.08s">' . self::inline( (string) $s['intro'] ) . '</p>';
		}
		$o .= '<div class="sp-hero__actions" data-reveal style="--d:.14s">'
			. self::btn( __( 'Book a Free Consultation', 'hiadigi' ), home_url( '/free-consultation/' ), $pl ? 'btn--accent' : 'btn--dark', '<rect x="4" y="5" width="16" height="15" rx="2.5"/><path d="M4 10h16M9 3v4M15 3v4"/>' )
			. self::btn( __( 'Talk with us', 'hiadigi' ), home_url( '/talk-with-us/' ), $pl ? 'btn--glass' : 'btn--ghost', '<path d="M7 17 17 7M8 7h9v9"/>' )
			. '</div></div>';
		if ( ! $pl && ( $inc || $s['price'] ) ) {
			$o .= '<aside class="sp-glance" data-reveal style="--d:.18s"><p class="sp-glance__label mono">' . esc_html__( 'At a glance', 'hiadigi' ) . '</p>';
			if ( $inc ) {
				$o .= '<ul class="sp-glance__list">';
				foreach ( $inc as $it ) {
					$o .= '<li><span class="sp-tick">' . self::check() . '</span>' . esc_html( $it ) . '</li>';
				}
				$o .= '</ul>';
			}
			if ( $s['price'] ) {
				$o .= '<div class="sp-glance__price"><b>' . esc_html( $s['price'] ) . '</b>' . ( $s['price_note'] ? '<span class="mono">' . esc_html( $s['price_note'] ) . '</span>' : '' ) . '</div>';
			}
			$o .= '<p class="sp-glance__reply"><span class="dot dot--accent" aria-hidden="true"></span>' . esc_html__( 'Free consultation · reply within 24 hours', 'hiadigi' ) . '</p></aside>';
		}
		$o .= '</div></section>';

		/* rows: heading left, content right — the same pattern every time */
		$rows = self::rows( (string) $s['body'] );
		if ( $rows ) {
			$o .= '<section class="sp-body" data-theme="light"><div class="container">';
			foreach ( $rows as $r ) {
				$o .= '<div class="sp-row" data-reveal><h2 class="sp-row__title">' . esc_html( $r['title'] ) . '</h2><div class="sp-row__body">';
				foreach ( $r['blocks'] as $b ) {
					if ( 'p' === $b['type'] ) {
						$o .= '<p>' . self::inline( $b['text'] ) . '</p>';
					} elseif ( 'list' === $b['type'] ) {
						$o .= '<ul class="sp-checks">';
						foreach ( $b['items'] as $it ) {
							$o .= '<li><span class="sp-tick">' . self::check() . '</span>' . self::inline( $it ) . '</li>';
						}
						$o .= '</ul>';
					} elseif ( 'stats' === $b['type'] ) {
						$o .= '<div class="sp-stats">';
						foreach ( $b['items'] as $it ) {
							$o .= '<div class="sp-stat"' . ( $it[2] ? ' style="--c:' . esc_attr( $it[2] ) . '"' : '' ) . '><b>' . esc_html( $it[0] ) . '</b><span>' . esc_html( $it[1] ) . '</span></div>';
						}
						$o .= '</div>';
					} elseif ( 'demo' === $b['type'] ) {
						$u   = static fn( $x ) => esc_url( HD_URI . '/assets/' . ltrim( $x, '/' ) );
						$pt  = $b['parts'];
						$o  .= '<figure class="sp-demo" data-showcase><div class="sp-demo__stage">'
							. '<div class="sp-demo__browser"><div class="sp-demo__bar" aria-hidden="true"><i></i><i></i><i></i><span></span></div><video class="sp-demo__screen" muted loop playsinline preload="none" poster="' . $u( $pt[2] ) . '" data-src="' . $u( $pt[0] ) . '" aria-label="' . esc_attr__( 'Website recording, desktop', 'hiadigi' ) . '"></video></div>'
							. '<div class="sp-demo__phone"><video class="sp-demo__screen" muted loop playsinline preload="none" poster="' . $u( $pt[3] ) . '" data-src="' . $u( $pt[1] ) . '" aria-label="' . esc_attr__( 'Website recording, phone', 'hiadigi' ) . '"></video></div>'
							. '</div>' . ( $pt[4] ? '<figcaption class="mono"><span class="dot dot--accent dot--live" aria-hidden="true"></span>' . esc_html( $pt[4] ) . '</figcaption>' : '' ) . '</figure>';
					} elseif ( 'phone' === $b['type'] ) {
						$o .= '<figure class="sp-phonefig"><div class="sp-phonefig__phone"><span class="sp-phonefig__notch" aria-hidden="true"></span><div class="sp-phonefig__screen"><img src="' . esc_url( HD_URI . '/assets/' . ltrim( $b['src'], '/' ) ) . '" alt="' . esc_attr( $b['caption'] ) . '" loading="lazy" decoding="async"></div></div>' . ( $b['caption'] ? '<figcaption class="mono">' . esc_html( $b['caption'] ) . '</figcaption>' : '' ) . '</figure>';
					} elseif ( 'figure' === $b['type'] ) {
						$src = preg_match( '#^https?://#', $b['src'] ) ? $b['src'] : HD_URI . '/assets/' . ltrim( $b['src'], '/' );
						$o  .= '<figure class="sp-fig"><img src="' . esc_url( $src ) . '" alt="' . esc_attr( $b['caption'] ) . '" loading="lazy" decoding="async">' . ( $b['caption'] ? '<figcaption class="mono">' . esc_html( $b['caption'] ) . '</figcaption>' : '' ) . '</figure>';
					} else {
						$o .= '<div class="sp-cards">';
						foreach ( $b['items'] as $it ) {
							$o .= '<div class="sp-card"><h3>' . esc_html( $it[0] ) . '</h3><p>' . self::inline( $it[1] ) . '</p></div>';
						}
						$o .= '</div>';
					}
				}
				$o .= '</div></div>';
			}
			$o .= '</div></section>';
		}
		return $o;
	}
}
