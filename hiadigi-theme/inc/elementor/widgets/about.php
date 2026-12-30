<?php
/**
 * About page: editorial hero with the founders, story + timeline, leadership,
 * what clients can expect, and the service index. Every fact comes from the
 * live site (founded 2017, Kirandeep since 2012, office 2018, 21+ people, 50+ clients).
 *
 * @package HiaDigi
 */

defined( 'ABSPATH' ) || exit;

class HD_About extends HD_Widget {

	public function get_name() {
		return 'hd_about';
	}

	public function get_title() {
		return __( 'HiaDigi · About page', 'hiadigi' );
	}

	public function get_icon() {
		return 'eicon-person';
	}

	/** Default content, taken from the live About page and the rest of the site. */
	public static function defaults(): array {
		return array(
			'eyebrow'     => __( 'About HiaDigi', 'hiadigi' ),
			'title'       => __( "Your partner,\n{not your vendor.}", 'hiadigi' ),
			'lead'        => __( 'HiaDigi is a digital marketing agency in New Delhi. Since 2017 we have planned, designed, built and promoted brands for businesses in India and abroad, as one team that talks to each other.', 'hiadigi' ),
			'facts'       => "2017 | Founded\nNew Delhi | Head office\n21+ | People\n50+ | Clients\n7 | Countries",
			'story_label' => __( 'Our story', 'hiadigi' ),
			'story_title' => __( "Built on more than\na decade of {digital marketing}", 'hiadigi' ),
			'story_text'  => __( "HiaDigi stands as a testament to the fusion of experience and innovation, driven by leaders Kirandeep Bhullar and Rohit Jaiswar.\nKirandeep began a digital journey in 2012 and founded HiaDigi in 2017, with a vision to redefine the standards of digital marketing services. Today the team plans, designs, builds and promotes brands under one roof, for clients in India, Singapore, the UAE, Australia, Malaysia, the USA and Canada.", 'hiadigi' ),
			'quote'       => __( 'Our passion for the work is fuelled by our care for each other.', 'hiadigi' ),
			'timeline'    => "2012 | Kirandeep Bhullar starts out in digital marketing.\n2017 | HiaDigi is founded, to raise the standard of digital marketing services.\n2018 | HiaDigi opens its office in New Delhi.\n2021 | The team grows to 21+ people.\n2022 | 50+ clients on board.\nToday | Eight services, one team, clients in seven countries.",
		);
	}

	/** The two leaders, with the full bios from the live About page. */
	public static function people(): array {
		return array(
			array(
				'name'   => 'Kirandeep Bhullar',
				'role'   => __( 'Founder', 'hiadigi' ),
				'since'  => __( 'In digital marketing since 2012', 'hiadigi' ),
				'photo'  => 'kirandeep.webp',
				'bio'    => __( 'Kirandeep Bhullar is a visionary trailblazer in the realm of digital marketing. With an unwavering commitment to excellence and a passion for innovation, Kirandeep founded HiaDigi in 2017, driven by a vision to redefine the standards of digital marketing services.', 'hiadigi' ),
				'points' => array(
					array( __( 'Professional experience', 'hiadigi' ), __( 'A wealth of professional expertise, honed over years of dedicated involvement in the industry.', 'hiadigi' ) ),
					array( __( 'Visionary leadership', 'hiadigi' ), __( 'At the helm of HiaDigi, Kirandeep fosters an environment of creativity, proficiency and client-centric solutions.', 'hiadigi' ) ),
				),
			),
			array(
				'name'   => 'Rohit Jaiswar',
				'role'   => __( 'COO', 'hiadigi' ),
				'since'  => __( 'A decade in digital marketing', 'hiadigi' ),
				'photo'  => 'rohit.webp',
				'bio'    => __( 'A seasoned professional in digital marketing, celebrating a decade in this dynamic field. Over the years, Rohit Jaiswar has honed the skills to navigate the ever-evolving landscape of online marketing.', 'hiadigi' ),
				'points' => array(
					array( __( 'Pioneering digital growth', 'hiadigi' ), __( 'A deep understanding of digital channels, strategies and tools, used to contribute to the success of businesses.', 'hiadigi' ) ),
					array( __( 'Crafting success', 'hiadigi' ), __( 'Passionate about leveraging innovative approaches to drive growth and achieve impactful results.', 'hiadigi' ) ),
				),
			),
		);
	}

	/** What clients can expect: lines already used elsewhere on the site. */
	public static function values(): array {
		return array(
			array( 'target', __( 'Planned around your audience', 'hiadigi' ), __( 'Our campaigns are designed around the business needs of each client and their target audience.', 'hiadigi' ) ),
			array( 'team', __( 'One team, under one roof', 'hiadigi' ), __( 'Strategy, design, content and development, made by one team that talks to each other.', 'hiadigi' ) ),
			array( 'clock', __( 'A reply within 24 hours', 'hiadigi' ), __( 'Send us your question and we will get back to you within 24 hours, in any time zone.', 'hiadigi' ) ),
			array( 'scale', __( 'Fair, reasonable rates', 'hiadigi' ), __( 'We treat every customer as an individual and aim to provide the best solutions at reasonable rates.', 'hiadigi' ) ),
		);
	}

	protected function register_controls() {
		$d = self::defaults();
		$this->start_controls_section( 'hero_s', array( 'label' => __( 'Hero', 'hiadigi' ) ) );
		$this->text( 'eyebrow', __( 'Label', 'hiadigi' ), $d['eyebrow'] );
		$this->textarea( 'title', __( 'Title ({word} = highlight)', 'hiadigi' ), $d['title'] );
		$this->textarea( 'lead', __( 'Intro', 'hiadigi' ), $d['lead'] );
		$this->textarea( 'facts', __( 'Facts ("Value | Label", one per line)', 'hiadigi' ), $d['facts'] );
		$this->end_controls_section();
		$this->start_controls_section( 'story_s', array( 'label' => __( 'Story', 'hiadigi' ) ) );
		$this->text( 'story_label', __( 'Label', 'hiadigi' ), $d['story_label'] );
		$this->textarea( 'story_title', __( 'Title ({word} = highlight)', 'hiadigi' ), $d['story_title'] );
		$this->textarea( 'story_text', __( 'Text (one paragraph per line)', 'hiadigi' ), $d['story_text'] );
		$this->textarea( 'quote', __( 'Quote', 'hiadigi' ), $d['quote'] );
		$this->textarea( 'timeline', __( 'Timeline ("Year | Text", one per line)', 'hiadigi' ), $d['timeline'] );
		$this->end_controls_section();
	}

	protected function render() {
		$s = array_merge( self::defaults(), array_filter( (array) $this->get_settings_for_display(), static fn( $v ) => is_string( $v ) && '' !== trim( $v ) ) );
		echo self::markup( $s ); // phpcs:ignore WordPress.Security.EscapeOutput
	}

	/** "Value | Label" lines to pairs. */
	private static function pairs( string $raw ): array {
		$out = array();
		foreach ( array_filter( array_map( 'trim', explode( "\n", $raw ) ) ) as $line ) {
			$p     = array_map( 'trim', explode( '|', $line, 2 ) );
			$out[] = array( $p[0], $p[1] ?? '' );
		}
		return $out;
	}

	/** {word} highlight + line breaks for the big titles. */
	private static function title( string $t ): string {
		$t = esc_html( $t );
		$t = preg_replace( '/\{(.+?)\}/s', '<span class="ab-hl">$1</span>', $t );
		return nl2br( $t, false );
	}

	private static function icon( string $name ): string {
		$p = array(
			'target' => '<circle cx="12" cy="12" r="8"/><circle cx="12" cy="12" r="4"/><circle cx="12" cy="12" r=".8" fill="currentColor"/>',
			'team'   => '<circle cx="9" cy="9" r="3"/><circle cx="16.5" cy="10" r="2.5"/><path d="M3.5 19c.6-3 3-4.8 5.5-4.8s4.9 1.8 5.5 4.8M14.5 15.2c.6-.3 1.3-.4 2-.4 2 0 3.6 1.3 4 4.2"/>',
			'clock'  => '<circle cx="12" cy="12" r="8"/><path d="M12 7.5V12l3 2"/>',
			'scale'  => '<path d="M12 4v16M7 20h10M5 8h14"/><path d="M5 8l-2.5 5.5a2.6 2.6 0 0 0 5 0L5 8zM19 8l-2.5 5.5a2.6 2.6 0 0 0 5 0L19 8z"/>',
			'arrow'  => '<path d="M7 17 17 7M8 7h9v9"/>',
			'cal'    => '<rect x="4" y="5" width="16" height="15" rx="2.5"/><path d="M4 10h16M9 3v4M15 3v4"/>',
			'down'   => '<path d="M12 5v14M6 13l6 6 6-6"/>',
		);
		return '<svg class="icon" viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . ( $p[ $name ] ?? '' ) . '</svg>';
	}

	private static function btn( string $label, string $url, string $class, string $icon ): string {
		return '<a class="btn ' . esc_attr( $class ) . '" href="' . esc_url( $url ) . '"><span class="btn__label">' . esc_html( $label ) . '</span><span class="btn__icon">' . self::icon( $icon ) . '</span></a>';
	}

	public static function markup( array $s ): string {
		$img   = HD_URI . '/assets/img/about/';
		$home  = home_url( '/' );
		$facts = self::pairs( (string) $s['facts'] );
		$tl    = self::pairs( (string) $s['timeline'] );
		$ppl   = self::people();
		$o     = '';

		/* ---------- hero ---------- */
		$o .= '<section class="ab-hero" data-theme="dark"><div class="container">';
		$o .= '<div class="ab-hero__grid"><div class="ab-hero__text">';
		$o .= '<nav class="crumbs mono" aria-label="' . esc_attr__( 'Breadcrumb', 'hiadigi' ) . '"><a href="' . esc_url( $home ) . '">' . esc_html__( 'Home', 'hiadigi' ) . '</a><span aria-hidden="true">/</span><span aria-current="page">' . esc_html__( 'About Us', 'hiadigi' ) . '</span></nav>';
		$o .= '<p class="ab-label"><span class="chip chip--num"><span class="chip__label">' . esc_html( $s['eyebrow'] ) . '</span></span></p>';
		$o .= '<h1 class="ab-hero__title" data-reveal>' . self::title( (string) $s['title'] ) . '</h1>';
		$o .= '<p class="ab-hero__lead" data-reveal style="--d:.1s">' . esc_html( $s['lead'] ) . '</p>';
		$o .= '<div class="ab-hero__actions" data-reveal style="--d:.18s">' . self::btn( __( 'Book a Free Consultation', 'hiadigi' ), home_url( '/free-consultation/' ), 'btn--accent', 'cal' ) . self::btn( __( 'Meet the team', 'hiadigi' ), '#leadership', 'btn--glass', 'down' ) . '</div>';
		$o .= '</div>';
		$o .= '<div class="ab-hero__people" data-reveal="fade" style="--d:.2s">';
		foreach ( $ppl as $i => $p ) {
			$o .= '<figure class="ab-portrait ab-portrait--' . ( $i + 1 ) . '"><img src="' . esc_url( $img . $p['photo'] ) . '" alt="' . esc_attr( $p['name'] ) . '" width="800" height="1000" loading="eager" decoding="async"><figcaption><b>' . esc_html( $p['name'] ) . '</b><span class="mono">' . esc_html( $p['role'] ) . '</span></figcaption></figure>';
		}
		$o .= '</div></div>';
		if ( $facts ) {
			$o .= '<dl class="ab-facts" data-reveal style="--n:' . count( $facts ) . '">';
			foreach ( $facts as $f ) {
				$o .= '<div class="ab-facts__item"><dt class="mono">' . esc_html( $f[1] ) . '</dt><dd>' . esc_html( $f[0] ) . '</dd></div>';
			}
			$o .= '</dl>';
		}
		$o .= '</div></section>';

		/* ---------- story + timeline ---------- */
		$o .= '<section class="ab-story" data-theme="light"><div class="container ab-story__grid">';
		$o .= '<div class="ab-story__head"><p class="ab-label"><span class="chip chip--num"><span class="chip__label">' . esc_html( $s['story_label'] ) . '</span></span></p>';
		$o .= '<h2 class="ab-h2" data-reveal>' . self::title( (string) $s['story_title'] ) . '</h2>';
		if ( '' !== trim( (string) $s['quote'] ) ) {
			$o .= '<blockquote class="ab-quote" data-reveal style="--d:.1s"><p>' . esc_html( $s['quote'] ) . '</p><footer class="mono">' . esc_html__( 'The HiaDigi team', 'hiadigi' ) . '</footer></blockquote>';
		}
		$o .= '</div><div class="ab-story__body">';
		foreach ( array_filter( array_map( 'trim', explode( "\n", (string) $s['story_text'] ) ) ) as $k => $para ) {
			$o .= '<p class="' . ( 0 === $k ? 'ab-story__lead' : 'ab-story__p' ) . '" data-reveal>' . esc_html( $para ) . '</p>';
		}
		if ( $tl ) {
			$o .= '<ol class="ab-tl" data-reveal>';
			foreach ( $tl as $k => $t ) {
				$o .= '<li class="ab-tl__item' . ( count( $tl ) - 1 === $k ? ' ab-tl__item--now' : '' ) . '"><span class="ab-tl__year">' . esc_html( $t[0] ) . '</span><p>' . esc_html( $t[1] ) . '</p></li>';
			}
			$o .= '</ol>';
		}
		$o .= '</div></div></section>';

		/* ---------- leadership ---------- */
		$o .= '<section class="ab-team" id="leadership" data-theme="light"><div class="container">';
		$o .= '<div class="ab-team__head"><p class="ab-label"><span class="chip chip--num"><span class="chip__label">' . esc_html__( 'Leadership', 'hiadigi' ) . '</span></span></p><h2 class="ab-h2" data-reveal>' . self::title( __( 'The people {behind} HiaDigi', 'hiadigi' ) ) . '</h2></div>';
		foreach ( $ppl as $i => $p ) {
			$o .= '<article class="ab-person' . ( 1 === $i % 2 ? ' ab-person--flip' : '' ) . '" data-reveal>';
			$o .= '<figure class="ab-person__photo"><img src="' . esc_url( $img . $p['photo'] ) . '" alt="' . esc_attr( $p['name'] ) . '" width="800" height="1000" loading="lazy" decoding="async"></figure>';
			$o .= '<div class="ab-person__body"><p class="ab-person__role mono"><span class="dot dot--accent" aria-hidden="true"></span>' . esc_html( $p['role'] ) . '</p>';
			$o .= '<h3 class="ab-person__name">' . esc_html( $p['name'] ) . '</h3><p class="ab-person__since mono">' . esc_html( $p['since'] ) . '</p>';
			$o .= '<p class="ab-person__bio">' . esc_html( $p['bio'] ) . '</p><div class="ab-person__points">';
			foreach ( $p['points'] as $pt ) {
				$o .= '<div><h4>' . esc_html( $pt[0] ) . '</h4><p>' . esc_html( $pt[1] ) . '</p></div>';
			}
			$o .= '</div></div></article>';
		}
		$o .= '</div></section>';

		/* ---------- what you can expect ---------- */
		$o .= '<section class="ab-values" data-theme="dark"><div class="container">';
		$o .= '<div class="ab-values__head"><p class="ab-label"><span class="chip chip--num"><span class="chip__label">' . esc_html__( 'Working with us', 'hiadigi' ) . '</span></span></p><h2 class="ab-h2" data-reveal>' . self::title( __( 'What you can {expect} from us', 'hiadigi' ) ) . '</h2></div>';
		$o .= '<ul class="ab-values__grid">';
		foreach ( self::values() as $k => $v ) {
			$o .= '<li class="ab-value" data-reveal style="--d:' . ( $k * 0.06 ) . 's"><span class="ab-value__icon">' . self::icon( $v[0] ) . '</span><h3>' . esc_html( $v[1] ) . '</h3><p>' . esc_html( $v[2] ) . '</p></li>';
		}
		$o .= '</ul></div></section>';

		/* ---------- service index ---------- */
		if ( ! function_exists( 'hd_service_list' ) && file_exists( HD_DIR . '/setup/layouts.php' ) ) {
			require_once HD_DIR . '/setup/layouts.php';
		}
		$svc = function_exists( 'hd_service_list' ) ? hd_service_list() : array();
		if ( $svc ) {
			$o .= '<section class="ab-svc" data-theme="light"><div class="container">';
			$o .= '<div class="ab-svc__head"><div><p class="ab-label"><span class="chip chip--num"><span class="chip__label">' . esc_html__( 'What we do', 'hiadigi' ) . '</span></span></p><h2 class="ab-h2" data-reveal>' . self::title( __( 'Eight services, {one team}', 'hiadigi' ) ) . '</h2></div>';
			$o .= '<p class="ab-svc__aside" data-reveal style="--d:.1s">' . esc_html__( 'Everything a brand needs to grow online, planned and delivered by the same people.', 'hiadigi' ) . '</p></div>';
			$o .= '<ul class="ab-svc__list" data-reveal>';
			foreach ( $svc as $sv ) {
				$o .= '<li><a class="ab-svc__row" href="' . esc_url( home_url( '/' . $sv['slug'] . '/' ) ) . '"><span class="ab-svc__name">' . esc_html( $sv['title'] ) . '</span><span class="ab-svc__go">' . self::icon( 'arrow' ) . '</span></a></li>';
			}
			$o .= '</ul></div></section>';
		}
		return $o;
	}
}
