<?php
/**
 * Page layouts for the setup tool: which HiaDigi widgets each page gets, filled
 * with HiaDigi's own content (homepage copy from the live site, inner-page copy
 * from setup/content/pages.json, which is converted from the live pages).
 *
 * Every value here can be edited afterwards in Elementor.
 *
 * @package HiaDigi
 */

defined( 'ABSPATH' ) || exit;

/* ------------------------------------------------------------------ */
/* Elementor data helpers                                              */
/* ------------------------------------------------------------------ */

function hd_eid(): string {
	return substr( md5( uniqid( '', true ) . wp_rand() ), 0, 7 );
}

/** One widget inside its own full-width, zero-padding container. */
function hd_w( string $type, array $settings ): array {
	return array(
		'id'       => hd_eid(),
		'elType'   => 'container',
		'isInner'  => false,
		'settings' => array(
			'content_width' => 'full',
			'padding'       => array( 'unit' => 'px', 'top' => '0', 'right' => '0', 'bottom' => '0', 'left' => '0', 'isLinked' => true ),
			'flex_gap'      => array( 'size' => 0, 'unit' => 'px', 'column' => '0', 'row' => '0' ),
		),
		'elements' => array(
			array(
				'id'         => hd_eid(),
				'elType'     => 'widget',
				'widgetType' => $type,
				'settings'   => $settings,
				'elements'   => array(),
			),
		),
	);
}

/** Elementor URL control value for a site path or full URL. */
function hd_link( string $url ): array {
	if ( '' !== $url && '/' === $url[0] ) {
		$url = home_url( $url );
	}
	return array( 'url' => $url, 'is_external' => '', 'nofollow' => '' );
}

/** Elementor media control value for an upload path ("2026/05/2.jpg" or "/wp-content/uploads/…"). */
function hd_media( string $path ): array {
	if ( '' === $path ) {
		return array( 'url' => '', 'id' => '' );
	}
	$rel = preg_replace( '#^.*?/uploads/#', '', $path );
	$url = wp_get_upload_dir()['baseurl'] . '/' . ltrim( $rel, '/' );
	$id  = attachment_url_to_postid( $url );
	if ( ! $id ) { // Large originals are stored as "name-scaled.ext".
		$id = attachment_url_to_postid( preg_replace( '/(\.\w+)$/', '-scaled$1', $url ) );
	}
	return array( 'url' => $id ? wp_get_attachment_url( $id ) : $url, 'id' => $id ?: '', 'source' => 'library' );
}

/** Repeater rows need an _id each. */
function hd_rows( array $rows ): array {
	return array_map(
		static function ( $r ) {
			$r['_id'] = hd_eid();
			return $r;
		},
		$rows
	);
}

/* ------------------------------------------------------------------ */
/* Shared content                                                      */
/* ------------------------------------------------------------------ */

/** The eight services, with copy taken from each live service page. */
function hd_service_list(): array {
	return array(
		array(
			'slug'  => 'search-engine-optimization',
			'title' => 'Search Engine Optimization',
			'short' => 'SEO',
			'mock'  => 'seo',
			'desc'  => 'We use a well-planned method to top up the searches with the right keywords on your website, so your business is easy to find on Google, Bing and Yahoo.',
			'items' => "On-page optimization\nOff-page optimization\nLink building\nWorldwide promotion",
			'note'  => 'SEO packs from $250 / month',
		),
		array(
			'slug'  => 'google-ads',
			'title' => 'Google Ads',
			'short' => 'Google Ads',
			'mock'  => 'ads',
			'desc'  => 'Our PPC service provides a customised plan, precisely tailored to your business objectives and needs, with keywords chosen for conversions.',
			'items' => "Keyword selection for conversions\nPPC account management\nConstant campaign tracking",
			'note'  => '',
		),
		array(
			'slug'  => 'content-writing',
			'title' => 'Content Writing',
			'short' => 'Content',
			'mock'  => 'content',
			'desc'  => 'Compelling content for your visitors that follows SEO best practices, so it can be found and drives qualified visitors from search.',
			'items' => "Optimised web content\nSEO articles and blog posts\nLanding pages\nE-commerce product and category descriptions",
			'note'  => '',
		),
		array(
			'slug'  => 'graphic-design',
			'title' => 'Graphic Design',
			'short' => 'Design',
			'mock'  => 'design',
			'desc'  => 'Creative branding and design that improve your brand identity, marketing visuals and online presence.',
			'items' => "Logo design\nWebsite graphics\nBrochures, flyers and banners\nInfographics and social media images",
			'note'  => '',
		),
		array(
			'slug'  => 'website-development',
			'title' => 'Website Development',
			'short' => 'Websites',
			'mock'  => 'web',
			'desc'  => 'Websites that are pleasing to the eye and responsive enough to keep visitors interested, front end and back end.',
			'items' => "WordPress development\nE-commerce stores\nB2B and B2C portals\nCMS websites",
			'note'  => '',
		),
		array(
			'slug'  => 'social-media-marketing',
			'title' => 'Social Media Marketing',
			'short' => 'Social',
			'mock'  => 'social',
			'desc'  => 'We help you build and manage your business on the top-performing social media channels and fill your funnel with leads.',
			'items' => "Target audience definition\nCampaign optimisation\nProfile management",
			'note'  => '',
		),
		array(
			'slug'  => 'digital-flipbooks',
			'title' => 'Digital Flipbooks',
			'short' => 'Flipbooks',
			'mock'  => 'flipbook',
			'desc'  => 'Professional flipbook design for brochures, catalogues and marketing materials: an interactive way to showcase your products online.',
			'items' => "Brochures\nCatalogues\nMarketing materials",
			'note'  => '',
		),
		array(
			'slug'  => 'intelligent-automation-solutions',
			'title' => 'Intelligent Automation',
			'short' => 'Automation',
			'mock'  => 'automation',
			'desc'  => 'We integrate intelligent automation into the systems, websites and tools you already use, to reduce manual work and speed things up.',
			'items' => "Automation inside your existing software\nClear, responsible use of AI\nLess repetitive manual work\nSecure data handling",
			'note'  => '',
		),
	);
}

function hd_service_by_slug( string $slug ): ?array {
	foreach ( hd_service_list() as $s ) {
		if ( $s['slug'] === $slug ) {
			return $s;
		}
	}
	return null;
}

/** Contact Form 7 shortcode for the main contact form (created by the setup tool). */
function hd_form_shortcode( string $which = 'contact' ): string {
	$id = (int) get_option( 'hd_form_' . $which );
	return $id ? sprintf( '[contact-form-7 id="%d"]', $id ) : '';
}

/* --------------------------- blocks ------------------------------- */

function hd_block_services( array $over = array() ): array {
	$rows = array();
	foreach ( hd_service_list() as $s ) {
		$rows[] = array(
			'title' => $s['title'],
			'short' => $s['short'],
			'desc'  => $s['desc'],
			'items' => $s['items'],
			'note'  => $s['note'],
			'link'  => hd_link( '/' . $s['slug'] . '/' ),
			'mock'  => $s['mock'],
		);
	}
	return hd_w(
		'hd_services',
		array_merge(
			array(
				'chip'          => '(02) Services',
				'title'         => "Everything you need\nto {Grow} Online",
				'title_tag'     => 'h2',
				'intro'         => 'No two businesses are the same, and neither are our solutions. Pick a service to see what is included.',
				'services'      => hd_rows( $rows ),
				'active'        => 1,
				'included_label' => 'What is included',
				'explore_label' => 'Explore service',
				'hint'          => 'Click a card to open it',
				'anchor'        => 'services',
			),
			$over
		)
	);
}

function hd_block_reviews( array $over = array() ): array {
	return hd_w(
		'hd_reviews',
		array_merge(
			array(
				'chip'      => 'Reviews',
				'title'     => "What our\n{clients} say",
				'title_tag' => 'h2',
				'intro'     => 'Words from the people we work with, shared on our website with their permission.',
				'count'     => 8,
				'app'       => 'HiaDigi',
			),
			$over
		)
	);
}

function hd_block_process( array $over = array() ): array {
	return hd_w(
		'hd_process',
		array_merge(
			array(
				'chip'   => '(04) How we work',
				'title'  => "From First Call\nto {Growth}",
				'text'   => 'Our team recognises the challenges involved in delivering strategies for marketing, web design and development. This is how we work with every client.',
				'steps'  => hd_rows(
					array(
						array( 'title' => 'Free consultation', 'tag' => 'Week 1', 'text' => 'We learn about your business, your audience and your competitors, and answer your questions.', 'stage' => 'Listen', 'word' => 'Understand' ),
						array( 'title' => 'Plan', 'tag' => 'Strategy', 'text' => 'A plan built around your goals and budget, with the right mix of channels.', 'stage' => 'Plan', 'word' => 'Strategy' ),
						array( 'title' => 'Build and launch', 'tag' => 'In-house', 'text' => 'Design, content, website and campaigns, made by one team that talks to each other.', 'stage' => 'Build', 'word' => 'Launch' ),
						array( 'title' => 'Grow', 'tag' => 'Ongoing', 'text' => 'We track the work, report back to you and keep improving what performs.', 'stage' => 'Grow', 'word' => 'Results' ),
					)
				),
				'note'   => 'We are your partner, not your vendor.',
				'sticky' => 'yes',
			),
			$over
		)
	);
}

function hd_block_numbers( array $over = array() ): array {
	return hd_w(
		'hd_numbers',
		array_merge(
			array(
				'chip'       => '(05) Our journey',
				'title'      => "The Story\n{so far}",
				'title_tag'  => 'h2',
				'intro'      => 'Our passion for the work is fuelled by our care for each other.',
				'dash_left'  => 'HiaDigi · Our journey',
				'dash_right' => '2017 → today',
				'stats'      => hd_rows(
					array(
						array( 'label' => 'Founded', 'value' => '2017', 'pill' => 'Start', 'desc' => 'Embarked with a vision to learn, adapt and evolve.' ),
						array( 'label' => 'Office setup', 'value' => '2018', 'pill' => 'Office', 'desc' => 'HiaDigi officially launched its office in India.' ),
						array( 'label' => 'Workforce', 'value' => '21+', 'pill' => '2021', 'desc' => 'Our workforce grew to 21+ people.' ),
						array( 'label' => 'Clients', 'value' => '50+', 'pill' => '2022', 'desc' => 'We got 50+ clients on board.' ),
					)
				),
				'ticker'     => "SEO\nGoogle Ads\nContent Writing\nGraphic Design\nWebsite Development\nSocial Media Marketing\nDigital Flipbooks\nIntelligent Automation",
			),
			$over
		)
	);
}

function hd_faq_items(): array {
	$svc = array();
	foreach ( hd_service_list() as $s ) {
		$svc[] = '<a href="' . esc_url( home_url( '/' . $s['slug'] . '/' ) ) . '">' . esc_html( $s['title'] ) . '</a>';
	}
	return hd_rows(
		array(
			array( 'q' => 'What services does HiaDigi offer?', 'a' => '<p>We offer ' . implode( ', ', $svc ) . '.</p>', 'tag' => 'Services' ),
			array( 'q' => 'Where are you based, and where do you work?', 'a' => '<p>Our office is in New Delhi, India. We work with businesses in India, Singapore, the UAE and Australia, and with clients in other countries too.</p>', 'tag' => 'Locations' ),
			array( 'q' => 'How much do your SEO packages cost?', 'a' => '<p>Our SEO packs are $250 per month for 15 keywords (Silver), $300 per month for 30 keywords (Gold) and $350 per month for 50 keywords (Platinum).</p>', 'tag' => 'Pricing' ),
			array( 'q' => 'How do I get started?', 'a' => '<p><a href="' . esc_url( home_url( '/free-consultation/' ) ) . '">Book a free consultation</a> or <a href="' . esc_url( home_url( '/talk-with-us/' ) ) . '">book a call</a>. We will learn about your business and suggest where to start.</p>', 'tag' => 'Start' ),
			array( 'q' => 'How quickly will you reply?', 'a' => '<p>Send us some information about your project and we will get back to you within 24 hours.</p>', 'tag' => 'Contact' ),
			array( 'q' => 'Do you offer refunds?', 'a' => '<p>Please read our <a href="' . esc_url( home_url( '/refund-cancellation-policy/' ) ) . '">Refund &amp; Cancellation Policy</a>.</p>', 'tag' => 'Policy' ),
			array( 'q' => 'Are you hiring?', 'a' => '<p>If you wish to join us, send your resume to <a href="mailto:info@hiadigi.com">info@hiadigi.com</a>.</p>', 'tag' => 'Careers' ),
		)
	);
}

function hd_block_faq( array $over = array() ): array {
	return hd_w(
		'hd_faq',
		array_merge(
			array(
				'chip'      => '(09) FAQ',
				'title'     => "Questions,\n{Answered}",
				'title_tag' => 'h2',
				'show_ask'  => 'yes',
				'ask_label' => 'Still unsure?',
				'ask_title' => 'Ask us directly',
				'ask_text'  => 'Send us your question and we will reply within 24 hours.',
				'ask_btn'   => 'Talk with us',
				'ask_link'  => hd_link( '/talk-with-us/' ),
				'ask_note'  => '',
				'items'     => hd_faq_items(),
				'schema'    => '',
			),
			$over
		)
	);
}

function hd_block_cta( array $over = array() ): array {
	return hd_w(
		'hd_cta',
		array_merge(
			array(
				'chip'       => '(11) Free consultation',
				'title'      => "Let's grow\nyour {brand}",
				'text'       => 'Send us some information about your next project, and ask questions about how we work. We will get back to you within 24 hours.',
				'shortcode'  => '',
				'btn1_label' => 'Book a Free Consultation',
				'btn1_link'  => hd_link( '/free-consultation/' ),
				'btn2_label' => 'Contact us',
				'btn2_link'  => hd_link( '/contacts/' ),
				'note'       => '',
				'show_card'  => 'yes',
				'card_title' => 'Talk to the team',
				'avatar1'    => hd_media( '2023/12/KD-Website.png' ),
				'avatar2'    => hd_media( '2025/01/Rohit-Jaiswar.png' ),
				'people'     => 'Kirandeep & Rohit',
			),
			$over
		)
	);
}

function hd_block_radar( array $over = array() ): array {
	// Upper-right quadrant is left free for the ring labels.
	$pts = array( // name, country, ring (2 India · 3 Asia & Gulf · 4 worldwide), angle, mono (country-only point)
		array( 'Ozcoolers', 'Australia', 4, 105, '' ),
		array( 'Digiwiz', 'India', 2, 128, '' ),
		array( 'Traditional Wellness', 'Malaysia', 3, 150, '' ),
		array( 'United States', '', 4, 168, 'yes' ),
		array( 'Printouts', 'Dubai', 3, 192, '' ),
		array( 'Moore Plumbing', 'Australia', 4, 218, '' ),
		array( 'Gaeevents', 'Dubai', 3, 238, '' ),
		array( 'Sariska Courtyard', 'India', 2, 258, '' ),
		array( 'Pciservices', 'Canada', 4, 278, '' ),
		array( 'China', '', 3, 298, 'yes' ),
		array( 'Thethinktank', 'Dubai', 3, 320, '' ),
		array( 'Hotelonlinegroup', 'Norway', 4, 342, '' ),
	);
	$rows = array();
	foreach ( $pts as $p ) {
		$rows[] = array( 'name' => $p[0], 'tag' => $p[1], 'ring' => $p[2], 'angle' => $p[3], 'mono' => $p[4] ?? '' );
	}
	return hd_w(
		'hd_clients_radar',
		array_merge(
			array(
				'chip'       => '(00) Clients',
				'title'      => "50+ Brands,\n{One} Team.",
				'text'       => 'We plan, design, build and promote brands for businesses in India and abroad.',
				'meta'       => "50+ clients on board\nProjects in India, the UAE, Malaysia, Australia, Canada, Norway, the USA and China",
				'ping_label' => 'On the radar:',
				'rings'      => 'Delhi NCR, India, Asia & Gulf, Worldwide',
				'points'     => hd_rows( $rows ),
			),
			$over
		)
	);
}

function hd_block_pricing( array $over = array() ): array {
	$plan = static function ( $name, $price, $kw, $feat = '' ) {
		return array(
			'name'      => $name,
			'sub'       => 'SEO Pack',
			'currency'  => '$',
			'price'     => $price,
			'period'    => '/ month',
			'billing'   => 'Billed monthly',
			'features'  => $kw . " keywords\nSearch engine optimisation",
			'btn_label' => 'Get started',
			'btn_link'  => hd_link( '/talk-with-us/' ),
			'featured'  => $feat,
			'badge'     => '',
		);
	};
	return hd_w(
		'hd_pricing',
		array_merge(
			array(
				'chip'           => '(08) Pricing',
				'title'          => "Choose the\nBest {Package}",
				'title_tag'      => 'h2',
				'intro'          => 'Unlock your online potential with our comprehensive SEO packages.',
				'plans'          => hd_rows( array( $plan( 'Silver', '250', 15 ), $plan( 'Gold', '300', 30, 'yes' ), $plan( 'Platinum', '350', 50 ) ) ),
				'foot_note'      => 'Prices in US dollars. Not sure which pack fits? We will help you choose.',
				'foot_btn_label' => 'Book a Free Consultation',
				'foot_btn_link'  => hd_link( '/free-consultation/' ),
			),
			$over
		)
	);
}

/* ------------------------------------------------------------------ */
/* Homepage                                                            */
/* ------------------------------------------------------------------ */

function hd_layout_home(): array {
	$chips = array();
	foreach ( array_slice( hd_service_list(), 0, 4 ) as $s ) {
		$chips[] = array( 'label' => $s['short'], 'link' => hd_link( '/' . $s['slug'] . '/' ) );
	}
	return array(
		hd_w(
			'hd_hero',
			array(
				'eyebrow'     => 'Digital marketing agency · since 2017',
				'title'       => "Beyond the {Screen},\nBuilding Digital {Legacies}",
				'text'        => 'We are a digital marketing agency specialising in website design, website development and digital marketing. Our result-driven team takes each task as its first.',
				'btn1_label'  => 'Book a Free Consultation',
				'btn1_link'   => hd_link( '/free-consultation/' ),
				'btn2_label'  => 'Our Services',
				'btn2_link'   => hd_link( '#services' ),
				'bg'          => hd_media( '2026/05/2.jpg' ),
				'hint'        => 'Move to explore · click to send a ripple',
				'stat_label'  => 'Clients on board',
				'stat_value'  => '50',
				'stat_suffix' => '+',
				'chips'       => hd_rows( $chips ),
				'note'        => "India · Singapore\nUAE · Australia",
			)
		),
		hd_block_radar(),
		hd_w(
			'hd_why_crowd',
			array(
				'chip'        => '(01) Why HiaDigi',
				'title'       => "Your partner,\n{not} your vendor",
				'title_tag'   => 'h2',
				'intro'       => 'Our digital marketing campaigns are designed around the business needs of each client and their target audience. We treat every customer as an individual and aim to provide the best solutions at reasonable rates.',
				'btn_label'   => 'About us',
				'btn_link'    => hd_link( '/about-us/' ),
				'facts'       => "Campaigns planned around your audience\nStrategy, design and build under one roof\nA reply within 24 hours",
				'show_panel'  => 'yes',
			)
		),
		hd_block_services(),
		hd_w(
			'hd_work_showcase',
			array(
				'chip'       => '(03) Work',
				'title'      => "Selected\n{Projects}",
				'title_tag'  => 'h2',
				'intro'      => 'A few of the brands we have designed, built and promoted.',
				'btn_label'  => 'All projects',
				'btn_link'   => hd_link( '/our-portfolio/' ),
				'count'      => 6,
				'ids'        => '',
				'view_label' => 'View project',
				'show_index' => '',
			)
		),
		hd_block_process(),
		hd_block_numbers(),
		hd_block_reviews(),
		hd_block_pricing(),
		hd_block_faq(),
		hd_w( 'hd_posts', array( 'chip' => '(10) Insights', 'title' => "Latest\n{articles}", 'title_tag' => 'h2', 'btn_label' => '', 'btn_link' => hd_link( '' ) ) ),
		hd_block_cta(),
	);
}

/* ------------------------------------------------------------------ */
/* Inner pages built from pages.json                                   */
/* ------------------------------------------------------------------ */

function hd_page_data(): array {
	static $data = null;
	if ( null === $data ) {
		$data = array();
		$file = HD_DIR . '/setup/content/pages.json';
		foreach ( (array) json_decode( (string) file_get_contents( $file ), true ) as $p ) {
			$data[ $p['slug'] ] = $p;
		}
	}
	return $data;
}

/** Content sections for a converted page. Returns [widgets, leftover images]. */
function hd_content_blocks( array $page, int $skip_images = 0 ): array {
	$out   = array();
	$extra = array();
	$n     = 0;
	foreach ( $page['sections'] as $sec ) {
		$imgs = $sec['images'];
		if ( $skip_images > 0 && $imgs ) {
			$take         = min( $skip_images, count( $imgs ) );
			$imgs         = array_slice( $imgs, $take );
			$skip_images -= $take;
		}
		$imgs = array_values( array_filter( $imgs, static fn( $i ) => ! hd_is_decorative_image( $i['src'] ?? '' ) ) );
		if ( ! $imgs && '' === trim( wp_strip_all_tags( $sec['html'] ) ) && 0 === strcasecmp( trim( $sec['heading'] ), trim( $page['h1'] ?: $page['title'] ) ) ) {
			continue; // Heading-only block that repeats the page title.
		}
		if ( '' === trim( $sec['heading'] ) && '' === trim( wp_strip_all_tags( $sec['html'] ) ) ) {
			$extra = array_merge( $extra, $imgs );
			continue;
		}
		$img = $imgs ? array_shift( $imgs ) : null;
		$extra = array_merge( $extra, $imgs );
		$out[] = hd_w(
			'hd_content',
			array(
				'chip'      => '',
				'title'     => $sec['heading'],
				'body'      => $sec['html'],
				'image'     => $img ? hd_media( $img['src'] ) : array( 'url' => '', 'id' => '' ),
				'btn_label' => '',
				'btn_link'  => hd_link( '' ),
				'layout'    => trim( wp_strip_all_tags( $sec['html'] ) ) ? ( 0 === $n % 2 ? 'split' : 'reverse' ) : 'single',
				'theme'     => 'light',
				'tight'     => $n ? 'yes' : '',
			)
		);
		++$n;
	}
	return array( $out, $extra );
}

function hd_image_row( array $images ): array {
	$images = array_values( array_slice( $images, 0, 3 ) );
	if ( count( $images ) < 2 ) {
		return array();
	}
	return array(
		hd_w(
			'hd_image_row',
			array(
				'img1' => hd_media( $images[0]['src'] ?? '' ),
				'img2' => hd_media( $images[1]['src'] ?? '' ),
				'img3' => hd_media( $images[2]['src'] ?? '' ),
			)
		),
	);
}

function hd_first_image( array $page ): string {
	foreach ( $page['sections'] as $s ) {
		if ( $s['images'] ) {
			return $s['images'][0]['src'];
		}
	}
	return '';
}

/** Location parents, for breadcrumbs. */
function hd_location_parent( string $slug ): array {
	$map = array(
		'delhi'        => array( 'India', '/india/' ),
		'tampines'     => array( 'Singapore', '/singapore/' ),
		'bukit-batoks' => array( 'Singapore', '/singapore/' ),
		'jurong-east'  => array( 'Singapore', '/singapore/' ),
		'woodlands'    => array( 'Singapore', '/singapore/' ),
		'ang-mo-kio'   => array( 'Singapore', '/singapore/' ),
		'abu-dhabi'    => array( 'Dubai', '/dubai/' ),
		'sharjah'      => array( 'Dubai', '/dubai/' ),
		'ajman'        => array( 'Dubai', '/dubai/' ),
		'al-ain'       => array( 'Dubai', '/dubai/' ),
	);
	return $map[ $slug ] ?? array( '', '' );
}

function hd_location_country( string $slug, string $fallback ): string {
	$groups = array(
		'India'     => array( 'india', 'delhi' ),
		'Singapore' => array( 'singapore', 'tampines', 'bukit-batoks', 'jurong-east', 'woodlands', 'ang-mo-kio' ),
		'UAE'       => array( 'dubai', 'abu-dhabi', 'sharjah', 'ajman', 'al-ain' ),
		'Australia' => array( 'sydney', 'brisbane', 'adelaide', 'perth', 'melbourne' ),
	);
	foreach ( $groups as $country => $slugs ) {
		if ( in_array( $slug, $slugs, true ) ) {
			return $country;
		}
	}
	return $fallback;
}

function hd_hero_buttons(): array {
	return array(
		'btn1_label' => 'Book a Free Consultation',
		'btn1_link'  => hd_link( '/free-consultation/' ),
		'btn2_label' => 'Talk with us',
		'btn2_link'  => hd_link( '/talk-with-us/' ),
	);
}

function hd_layout_location( array $p ): array {
	list( $parent, $parent_url ) = hd_location_parent( $p['slug'] );
	$img                         = hd_first_image( $p );
	$hero                        = hd_w(
		'hd_page_hero',
		array_merge(
			array(
				'layout'            => 'visual',
				'theme'             => 'light',
				'crumbs'            => 'yes',
				'crumb_parent'      => $parent,
				'crumb_parent_link' => hd_link( $parent_url ),
				'chip'              => 'Our presence · ' . hd_location_country( $p['slug'], $p['country'] ),
				'title'             => $p['h1'] ?: $p['title'],
				'xl'                => '',
				'subtitle'          => '',
				'text'              => (string) ( $p['seo']['description'] ?? '' ),
				'facts'             => "SEO\nGoogle Ads\nWebsite development\nSocial media marketing",
				'visual_type'       => $img ? 'image' : 'seo',
				'image'             => hd_media( $img ),
				'mock_query'        => '',
			),
			hd_hero_buttons()
		)
	);
	list( $blocks, $extra ) = hd_content_blocks( $p, $img ? 1 : 0 );
	return array_merge( array( $hero ), $blocks, hd_image_row( $extra ), array( hd_block_reviews(), hd_block_cta( array( 'chip' => 'Free consultation' ) ) ) );
}

function hd_layout_service( array $p ): array {
	$svc  = hd_service_by_slug( $p['slug'] );
	$img  = hd_first_image( $p );
	$hero = hd_w(
		'hd_page_hero',
		array_merge(
			array(
				'layout'            => 'visual',
				'theme'             => 'light',
				'crumbs'            => 'yes',
				'crumb_parent'      => 'Services',
				'crumb_parent_link' => hd_link( '/#services' ),
				'chip'              => 'Services · ' . ( $svc['short'] ?? '' ),
				'title'             => $p['h1'] ?: $p['title'],
				'xl'                => '',
				'subtitle'          => '',
				'text'              => $svc['desc'] ?? (string) ( $p['seo']['description'] ?? '' ),
				'facts'             => $svc['items'] ?? '',
				'visual_type'       => $img ? 'image' : ( $svc['mock'] ?? 'seo' ),
				'image'             => hd_media( $img ),
				'mock_query'        => '',
			),
			hd_hero_buttons()
		)
	);
	list( $blocks, $extra ) = hd_content_blocks( $p, $img ? 1 : 0 );
	$out                    = array_merge( array( $hero ), $blocks, hd_image_row( $extra ) );

	if ( $p['embeds'] ) {
		$out[] = hd_w( 'hd_embeds', array( 'chip' => 'Examples', 'title' => 'See our {flipbooks}', 'title_tag' => 'h2', 'intro' => '', 'urls' => implode( "\n", $p['embeds'] ), 'iframe_title' => 'Digital flipbook example' ) );
	}
	if ( 'search-engine-optimization' === $p['slug'] ) {
		$out[] = hd_block_pricing( array( 'chip' => 'Pricing' ) );
	}
	$out[] = hd_block_process( array( 'chip' => 'How we work', 'sticky' => '' ) );
	$out[] = hd_block_reviews();
	if ( $p['has_form'] && hd_form_shortcode() ) {
		$out[] = hd_contact_block( array( 'title_tag' => 'h2', 'crumbs' => '', 'chip' => 'Contact', 'title' => 'Have questions? {Get in touch}', 'anchor' => 'contact-form' ) );
	} else {
		$out[] = hd_block_cta( array( 'chip' => 'Free consultation' ) );
	}
	return $out;
}

function hd_layout_legal( array $p ): array {
	$body = '';
	foreach ( $p['sections'] as $s ) {
		$body .= ( $s['heading'] && $s['heading'] !== $p['title'] ? '<h2>' . esc_html( $s['heading'] ) . '</h2>' : '' ) . $s['html'];
	}
	return array(
		hd_w( 'hd_page_hero', array( 'layout' => 'center', 'theme' => 'light', 'crumbs' => 'yes', 'chip' => 'Legal', 'title' => $p['h1'] ?: $p['title'], 'visual_type' => 'none', 'text' => '', 'facts' => '' ) ),
		hd_w( 'hd_content', array( 'title' => '', 'body' => $body, 'layout' => 'single', 'theme' => 'light', 'tight' => 'yes' ) ),
	);
}

function hd_contact_block( array $over = array() ): array {
	return hd_w(
		'hd_contact',
		array_merge(
			array(
				'crumbs'      => 'yes',
				'chip'        => 'Contact',
				'title'       => 'Contact {us}',
				'title_tag'   => 'h1',
				'anchor'      => '',
				'text'        => 'Send us some information about your next project, and ask questions about how we work. We will get back to you within 24 hours.',
				'form_title'  => 'Send a message',
				'form_note'   => '* Required',
				'shortcode'   => hd_form_shortcode(),
				'talk_title'  => 'Book a free call',
				'talk_text'   => 'Many questions running through your mind? Book a free call and we will answer them.',
				'talk_btn'    => 'Book a call',
				'talk_link'   => hd_link( '/talk-with-us/' ),
				'email_note'  => 'We reply within 24 hours',
			),
			$over
		)
	);
}

/* ------------------------------------------------------------------ */
/* Pages with their own layout                                         */
/* ------------------------------------------------------------------ */

function hd_layout_about( array $p ): array {
	$out = array(
		hd_w(
			'hd_page_hero',
			array_merge(
				array(
					'layout'      => 'split',
					'theme'       => 'light',
					'crumbs'      => 'yes',
					'chip'        => 'About HiaDigi',
					'title'       => 'About {us}',
					'xl'          => 'yes',
					'subtitle'    => 'Your partner, not your vendor.',
					'text'        => 'HiaDigi stands as a testament to the fusion of experience and innovation, driven by leaders Kirandeep Bhullar and Rohit Jaiswar.',
					'facts'       => "Founded in 2017\nOffice in New Delhi\n21+ people\n50+ clients",
					'visual_type' => 'none',
				),
				hd_hero_buttons()
			)
		),
		hd_w(
			'hd_team',
			array(
				'chip'      => 'Leadership',
				'title'     => 'The people {behind} HiaDigi',
				'title_tag' => 'h2',
				'intro'     => '',
				'people'    => hd_rows(
					array(
						array( 'name' => 'Kirandeep Bhullar', 'role' => 'Founder', 'bio' => 'In digital marketing since 2012; founded HiaDigi in 2017.', 'photo' => hd_media( '2023/12/KD-Website.png' ), 'tag' => 'Since 2012' ),
						array( 'name' => 'Rohit Jaiswar', 'role' => 'COO', 'bio' => 'A decade of experience in digital marketing.', 'photo' => hd_media( '2025/01/Rohit-Jaiswar.png' ), 'tag' => '10+ years' ),
					)
				),
			)
		),
	);
	// Full bios and the closing section, as on the live page (photos are shown in the team cards).
	foreach ( $p['sections'] as $i => $s ) {
		if ( '' === trim( wp_strip_all_tags( $s['html'] ) ) ) {
			continue;
		}
		$out[] = hd_w( 'hd_content', array( 'title' => $s['heading'], 'body' => $s['html'], 'layout' => 0 === $i % 2 ? 'split' : 'reverse', 'theme' => 'light', 'tight' => 'yes' ) );
	}
	return array_merge( $out, array( hd_block_numbers(), hd_block_process( array( 'sticky' => '' ) ), hd_block_reviews(), hd_block_cta() ) );
}

function hd_layout_contacts( array $p ): array {
	$out = array( hd_contact_block( array( 'title' => 'Contact {us}' ) ) );
	if ( $p['embeds'] ) {
		$out[] = hd_w( 'hd_embeds', array( 'chip' => 'Find us', 'title' => 'Our {office}', 'title_tag' => 'h2', 'intro' => '', 'urls' => implode( "\n", $p['embeds'] ), 'iframe_title' => 'Map: HiaDigi office', 'anchor' => 'map' ) );
	}
	$out[] = hd_block_radar( array( 'chip' => 'Clients' ) );
	return $out;
}

function hd_layout_talk( array $p ): array {
	return array(
		hd_contact_block(
			array(
				'chip'       => 'Book a call',
				'title'      => 'Talk with {us}',
				'text'       => 'We understand how hard it is to trust a marketing company. Many questions will be running through your mind, so book a free call now and let us answer them.',
				'form_title' => 'Book a call',
				'shortcode'  => hd_form_shortcode( 'booking' ),
				'talk_title' => 'Prefer to write?',
				'talk_text'  => 'Use our contact form and we will reply within 24 hours.',
				'talk_btn'   => 'Contact form',
				'talk_link'  => hd_link( '/contacts/' ),
				'email_note' => 'Want to join us? Send your resume to this address.',
			)
		),
		hd_block_faq( array( 'chip' => 'FAQ' ) ),
	);
}

function hd_layout_free_consultation( array $p ): array {
	$rows = array(
		array( 'SEO', 'Search to success', '/search-engine-optimization/', 'seo' ),
		array( 'PPC', 'Immediate results', '/google-ads/', 'ads' ),
		array( 'Meta Ads', 'Reach beyond', '/social-media-marketing/', 'social' ),
		array( 'Website Development', 'Your digital foundation', '/website-development/', 'web' ),
		array( 'SMM', 'Socially powered', '/social-media-marketing/', 'social' ),
		array( 'Lead Generation', 'Interest into action', '', 'automation' ),
	);
	$svc = array();
	foreach ( $rows as $r ) {
		$svc[] = array( 'title' => $r[0], 'short' => $r[0], 'desc' => $r[1], 'items' => '', 'note' => '', 'link' => hd_link( $r[2] ), 'mock' => $r[3] );
	}
	$phone = (string) get_theme_mod( 'hd_phone', '' );
	return array(
		hd_w(
			'hd_page_hero',
			array(
				'layout'      => 'visual',
				'theme'       => 'light',
				'crumbs'      => 'yes',
				'chip'        => 'Free consultation',
				'title'       => 'Book a free {consultation}',
				'text'        => 'Reach out on WhatsApp or give us a call for the best digital marketing solutions.',
				'facts'       => '',
				'btn1_label'  => 'Book now',
				'btn1_link'   => hd_link( '#contact-form' ),
				'btn2_label'  => $phone ? 'Call ' . $phone : 'Talk with us',
				'btn2_link'   => hd_link( $phone ? hd_tel( $phone ) : '/talk-with-us/' ),
				'visual_type' => 'seo',
			)
		),
		hd_block_services( array( 'chip' => 'Our services', 'title' => 'What we can {help} with', 'intro' => '', 'services' => hd_rows( $svc ), 'anchor' => '' ) ),
		hd_block_radar( array( 'chip' => 'Our trusted partners' ) ),
		hd_block_reviews(),
		hd_block_faq( array( 'chip' => 'Have questions?' ) ),
		hd_contact_block( array( 'title_tag' => 'h2', 'crumbs' => '', 'chip' => 'Free consultation', 'title' => 'Book a free consultation with our {experts}', 'anchor' => 'contact-form' ) ),
	);
}

function hd_layout_faq( array $p ): array {
	return array(
		hd_block_faq(
			array(
				'chip'      => 'FAQ',
				'title'     => "Frequently asked\n{questions}",
				'title_tag' => 'h1',
				'schema'    => 'yes',
			)
		),
		hd_block_cta(),
	);
}

function hd_layout_portfolio( array $p ): array {
	return array(
		hd_w( 'hd_page_hero', array( 'layout' => 'center', 'theme' => 'dark', 'crumbs' => 'yes', 'chip' => 'Portfolio', 'title' => 'Our {portfolio}', 'xl' => 'yes', 'text' => 'A few of the brands we have designed, built and promoted, in India and abroad.', 'visual_type' => 'none', 'facts' => '' ) ),
		hd_w( 'hd_portfolio_grid', array( 'filter_label' => 'Filter by service', 'all_label' => 'All', 'count' => 0, 'theme' => 'dark' ) ),
		hd_block_reviews(),
		hd_block_cta(),
	);
}

function hd_layout_flipbooks( array $p ): array {
	return array(
		hd_w( 'hd_page_hero', array( 'layout' => 'center', 'theme' => 'light', 'crumbs' => 'yes', 'chip' => 'Flipbooks', 'title' => $p['title'], 'text' => '', 'visual_type' => 'none', 'facts' => '' ) ),
		hd_w( 'hd_embeds', array( 'chip' => '', 'title' => '', 'urls' => implode( "\n", $p['embeds'] ), 'iframe_title' => 'Digital flipbook' ) ),
		hd_block_cta(),
	);
}

/* ------------------------------------------------------------------ */
/* Registry                                                            */
/* ------------------------------------------------------------------ */

/**
 * All managed pages: slug => [ 'header' => light|dark, 'build' => callable ].
 */
function hd_layouts(): array {
	$out = array( 'home' => array( 'header' => 'dark', 'build' => 'hd_layout_home', 'data' => array() ) );
	$own = array(
		'about-us'          => 'hd_layout_about',
		'contacts'          => 'hd_layout_contacts',
		'talk-with-us'      => 'hd_layout_talk',
		'free-consultation' => 'hd_layout_free_consultation',
		'faq'               => 'hd_layout_faq',
		'our-portfolio'     => 'hd_layout_portfolio',
		'flipbooks'         => 'hd_layout_flipbooks',
	);
	foreach ( hd_page_data() as $slug => $p ) {
		if ( isset( $own[ $slug ] ) ) {
			$build = $own[ $slug ];
		} elseif ( 'service' === $p['type'] ) {
			$build = 'hd_layout_service';
		} elseif ( 'location' === $p['type'] ) {
			$build = 'hd_layout_location';
		} elseif ( 'legal' === $p['type'] ) {
			$build = 'hd_layout_legal';
		} else {
			continue;
		}
		$out[ $slug ] = array(
			'header' => 'our-portfolio' === $slug ? 'dark' : 'light',
			'build'  => $build,
			'data'   => $p,
		);
	}
	return $out;
}
