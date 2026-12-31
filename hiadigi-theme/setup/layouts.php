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
			// Home services card only (menu, FAQ and page titles keep the full name).
			'card'  => array(
				'title' => 'AI Search Engine Optimization',
				'short' => 'AI SEO',
				'desc'  => 'We optimise your website for Google and for AI search, like ChatGPT, Gemini and Google\'s AI Overviews, so your business is found and recommended wherever people search.',
				'items' => "On-page and technical SEO\nContent that AI answers can cite\nLink building and brand mentions\nWorldwide promotion",
			),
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
		$s      = array_merge( $s, $s['card'] ?? array() );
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
				'scroll_steps' => 'yes',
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
	$pts = array( // name, country tag (shown once per country group), ring (2 India · 3 Asia & Gulf · 4 worldwide), angle, mono (country-only point)
		array( 'Pciservices', 'Canada', 4, 40.9, '' ),
		array( 'Think Teach Academy', 'Singapore', 3, 49.3, '' ),
		array( 'LaundryLounge', 'India', 2, 80.1, '' ),
		array( 'Digiwiz', '', 2, 102.9, '' ),
		array( 'Sariska Courtyard', '', 2, 128.3, '' ),
		array( 'Ganapathy Industries', '', 2, 165.3, '' ),
		array( 'Traditional Wellness', 'Malaysia', 3, 165.3, '' ),
		array( 'Hotelonlinegroup', 'Norway', 4, 340, '' ),
		array( 'Globallink', 'Dubai', 3, 330.5, '' ),
		array( 'Printouts', '', 3, 309, '' ),
		array( 'Gaeevents', '', 3, 292.9, '' ),
		array( 'Thethinktank', '', 3, 278.5, '' ),
		array( 'Ozcoolers', 'Australia', 4, 230.8, '' ),
		array( 'Moore Plumbing', '', 4, 216.4, '' ),
		array( 'United States', '', 4, 192.1, 'yes' ),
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
				'meta'       => "50+ clients on board\nProjects in India, the UAE, Singapore, Malaysia, Australia, Canada, Norway and the USA",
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
				'stat_label'  => '',
				'stat_value'  => '',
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

/** Turn imported page sections into the simple row format used by hd_service_page. */
function hd_sections_to_rows( array $page ): string {
	$title = trim( (string) ( $page['h1'] ?: $page['title'] ) );
	$lines = array();
	foreach ( $page['sections'] as $sec ) {
		$head = trim( html_entity_decode( (string) $sec['heading'], ENT_QUOTES ) );
		$html = (string) $sec['html'];
		if ( '' === trim( strip_tags( $html ) ) || 0 === strcasecmp( $head, $title ) ) {
			continue;
		}
		// a heading that ends in ":" introduces a list, so it stays inside the previous row
		$lines[] = ( $lines && ':' === substr( $head, -1 ) ? '' : '## ' ) . preg_replace( '/\bHiadigi\b|\bHIADIGI\b/', 'HiaDigi', '' !== $head ? $head : $title );
		// links out, bold kept as **…**, list items and paragraphs split onto their own lines
		$html = preg_replace( '#<a\b[^>]*>(.*?)</a>#is', '$1', $html );
		$html = preg_replace( '#</strong>\s*<strong>#i', '', $html );
		$html = preg_replace( '#<(strong|b)>\s*(.*?)\s*</\1>#is', ' **$2** ', $html );
		$html = preg_replace( '#<li[^>]*>#i', "\n- ", $html );
		$html = preg_replace( '#</(p|li|ul|ol|h\d)>|<br\s*/?>#i', "\n", $html );
		$text = html_entity_decode( strip_tags( $html ), ENT_QUOTES );
		foreach ( preg_split( '/\R/', $text ) as $ln ) {
			$ln = trim( preg_replace( '/\s+/', ' ', $ln ) );
			$ln = preg_replace( '/\s+([,.;:!?])/', '$1', $ln );
			if ( '' === $ln || '-' === $ln ) {
				continue;
			}
			$ln = preg_replace( '/\bHiadigi\b|\bHIADIGI\b/', 'HiaDigi', $ln );
			// "**Title** – text" becomes a card
			if ( preg_match( '/^\*\*(.+?)\*\*\s*[–—:-]\s*(.+)$/u', $ln, $m ) && mb_strlen( $m[1] ) < 60 ) {
				$lines[] = '* ' . trim( $m[1], ' :' ) . ' | ' . $m[2];
				continue;
			}
			$lines[] = $ln;
		}
	}
	return implode( "\n", $lines );
}

/** Location pages in the simple pattern: text hero with the city photo, then rows. */
function hd_location_simple( array $p ): array {
	list( $parent, $parent_url ) = hd_location_parent( $p['slug'] );
	$place = $p['h1'] ?: $p['title'];
	$intro = trim( (string) ( $p['seo']['description'] ?? '' ) );
	// imported descriptions are sometimes empty or written for another city
	if ( '' === $intro || false === stripos( $intro, preg_replace( '/’s$/u', '', $place ) ) ) {
		$intro = sprintf( 'SEO, Google Ads, websites and social media marketing for businesses in %s, from our team in New Delhi.', $place );
	}
	return array(
		'label'             => $p['h1'] ?: $p['title'],
		'title'             => $p['h1'] ?: $p['title'],
		'intro'             => $intro,
		'place'             => $p['slug'],
		'crumb_parent'      => $parent,
		'crumb_parent_link' => $parent_url,
		'body'              => hd_sections_to_rows( $p ),
	);
}

function hd_layout_location( array $p ): array {
	if ( function_exists( 'hd_place_photo' ) && hd_place_photo( $p['slug'] ) ) {
		return array( hd_w( 'hd_service_page', hd_location_simple( $p ) ), hd_block_reviews(), hd_block_cta( array( 'chip' => 'Free consultation' ) ) );
	}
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

/** Simple service pages: text-only hero + one repeating row pattern (heading left, content right). */
function hd_service_simple( string $slug ): array {
	$data = array(
		'search-engine-optimization' => array(
			'label'      => 'SEO',
			'title'      => 'Search Engine Optimization',
			'intro'      => 'We use a well-planned method to top up the searches with the right keywords on your website, so your business is easy to find on Google, Bing and Yahoo.',
			'included'   => "On-page optimization\nOff-page optimization\nLink building\nWorldwide promotion",
			'price'      => 'SEO packs from $250 / month',
			'price_note' => 'Prices in US dollars',
			'body'       => implode(
				"\n",
				array(
					'## Trusted SEO company',
					'Designing an amazing website is one thing; generating leads from it is another. HiaDigi is one of the leading **search engine optimisation agencies**. We boost the ranking of your website and its visibility, using a well-planned method to top up the searches with the right keywords on your website.',
					'As **search engine optimisation consultants**, we understand how to promote your business at the top of Google, Bing and Yahoo searches. To boost your visibility we use advanced link building techniques, including blogging, article submission, press releases and SEO content writing.',
					'## How SEO helps your business',
					'- Get found easily by your customers, ahead of your competitors',
					'- Increase your brand awareness',
					'- Increase the number of customers',
					'- Boost your sales and profits',
					'- Build your reputation',
					'- Promote your business worldwide',
					'- Strengthen your link building',
					'## What our SEO service includes',
					'* On-page optimization | We pay special attention to keywords, meta tags and content descriptions to improve your visibility.',
					'* Off-page optimization | Submission of articles, press releases, blogs and the other promotional content your site needs.',
					'* Local and global promotion | Local, global and location-targeted promotion to attract more visitors.',
					'* Content and social promotion | Content marketing builds your credibility, and social media promotion keeps your customers involved.',
					'## Our approach',
					'Your first step online is a beautiful, professional website. Making it visible to your customers is the next, and that needs a website search engines understand. Our SEO team has the knowledge and experience to make your site SEO-friendly, with strategies that fit Google\'s algorithm and deliver organic results.',
					'We believe leads are created through your website, so our trusted SEO services are offered on affordable packages. If you have a question, let\'s talk.',
				)
			),
		),
		'google-ads'                 => array(
			'label'    => 'Google Ads',
			'title'    => 'Google Ads',
			'intro'    => 'Our PPC service provides a customised plan, precisely tailored to your business objectives and needs, with keywords chosen for conversions.',
			'included' => "Keyword selection for conversions\nPPC account management\nConstant campaign tracking\nA plan tailored to your goals",
			'body'     => implode(
				"\n",
				array(
					'## Google pay‑per‑click advertising',
					'PPC, or pay‑per‑click, is online advertising aimed at search engines: you pay only when someone clicks your ad. That makes it important to have an experienced **Google Ads** team handling every part of the programme.',
					'At HiaDigi, our professionals help you run your PPC account efficiently. We build a customised plan, precisely tailored to your business objectives and needs.',
					'## What our Google Ads service includes',
					'* Keyword selection for conversions | We choose the keywords that bring excellent conversion rates, depending on your budget.',
					'* PPC account management | Our experienced team sets up and runs your campaigns efficiently, from ads to bids.',
					'* Constant campaign tracking | We watch your campaigns all the time, finding areas to improve and opportunities that cut costs and raise conversion rates.',
					'* A plan tailored to you | Every account starts with a plan built around your business objectives, audience and budget.',
					'## Results from a real campaign',
					'One of the Google Ads accounts we manage, from 30 March to 28 December 2026.',
					'+ 25.7k | Clicks | #D93025',
					'+ 2.64k | Conversions | #F9AB00',
					'+ AED 18.17 | Cost per conversion | #1A73E8',
					'+ AED 47.9k | Ad spend | #188038',
					'! img/services/google-ads-results.webp | Google Ads performance chart · 30 Mar – 28 Dec 2026',
					'## Our approach',
					'Our strategy is to give your business an instant impact. We manage your campaigns effectively, keep improving them, and help you get full returns on your investment. If you have a question, let\'s talk.',
				)
			),
		),
		'content-writing'            => array(
			'label'    => 'Content Writing',
			'title'    => 'Content Writing',
			'intro'    => 'Compelling content for your visitors that follows SEO best practices, so it can be found and drives qualified visitors from search.',
			'included' => "Optimised web content\nSEO articles and blog posts\nLanding pages\nE-commerce product and category descriptions",
			'body'     => implode(
				"\n",
				array(
					'## SEO content writing',
					'SEO content writing is the art of creating compelling content for your visitors while following SEO best practices, so your content can be found and drives qualified visitors from search. It is a critical part of any digital marketing programme.',
					'From your website to your sales pitch to your call to action, content is now everything. If your content is not optimised for search engines and does not rank, your customers will soon go to your competitors.',
					'## What we write',
					'- Optimised web content',
					'- SEO articles',
					'- Blog posts',
					'- Guest posts',
					'- Landing pages',
					'- E-books',
					'- News',
					'- E-commerce product and category descriptions',
					'- Product reviews',
					'- Guides',
					'## Why you will love our content',
					'* High quality | Content that catches your readers\' attention and keeps it.',
					'* Guaranteed originality | Everything is written from scratch and is unique.',
					'* Value added | After a professional consultation, the content is refined to add value.',
					'* SEO friendly | Written to SEO requirements, to boost your SEO score.',
					'## Our approach',
					'HiaDigi offers specialised **SEO content writing** that improves a website\'s rankings and brand identity. Our network of professional writers is skilled at creating copy that sells, and our process is simple: you talk to the writers clearly and directly.',
					'We focus on **SEO copywriting**: optimised, keyword-specific content that helps secure top rankings, written simply, concisely and crisply. Our services are available worldwide, and we can also help if you need a resume written or a product rebranded.',
					'Send us your website and we will review your current content quickly, and show you where better writing can help.',
				)
			),
		),
		'graphic-design'             => array(
			'label'    => 'Graphic Design',
			'title'    => 'Graphic Design',
			'intro'    => 'Creative branding and design that improve your brand identity, marketing visuals and online presence.',
			'included' => "Logo design\nWebsite graphics\nBrochures, flyers and banners\nInfographics and social media images",
			'body'     => implode(
				"\n",
				array(
					'## Design that builds your brand',
					'Stunning graphics are among the first things your prospective and current customers notice about your brand, offline or online. Good **web graphic design** attracts prospects immediately and creates a strong brand picture.',
					'Whether you are building a brand identity for your company or developing the one you already have, HiaDigi can help. Our design team is known for first-rate graphics that reflect your brand the right way.',
					'## What we design',
					'- Logos',
					'- Website graphics',
					'- Brochures',
					'- Banners',
					'- Flyers',
					'- Infographics',
					'- Social media images',
					'- Mobile app graphics',
					'## Recent work',
					'A campaign we designed for Statement Suits, a modern tailoring brand: six posters, one consistent look.',
					'! img/services/graphic-design-work.webp | Statement Suits · modern tailoring campaign',
					'## Why work with us',
					'* Innovative and eye-catching | Imaginative concepts that catch your customers\' attention quickly.',
					'* Made for your audience | Every design keeps your target audience in mind, because each one appeals to different people.',
					'* One clear message | Text, icons, pictures, colours and logos combined into a design that works at a single glance.',
					'* Fair prices | Innovative, catchy logos and graphics at a very fair price.',
					'## Our approach',
					'As people say, a picture is worth a thousand words. Our designers create graphics that connect with your business goals and deliver your message visually, for your ads, your website, your social media and much more.',
					'All we need is a brief. Our team will work on it until the design suits your needs.',
				)
			),
		),
		'website-development'        => array(
			'label'    => 'Website Development',
			'title'    => 'Website Development',
			'intro'    => 'Websites that are pleasing to the eye and responsive enough to keep visitors interested, front end and back end.',
			'included' => "WordPress development\nE-commerce stores\nB2B and B2C portals\nCMS websites",
			'body'     => implode(
				"\n",
				array(
					'## A website that represents your brand',
					'Your business is judged by its website. It needs to be pleasing to the eye and responsive enough to keep visitors interested, and we build websites that do exactly that.',
					'HiaDigi is a **web development company** working with clients in many countries, with deep experience building websites and web applications on different CMS platforms, always with digital marketing at their heart.',
					'## What we build',
					'* WordPress development | Ready-made themes or full customisation, built and looked after by our developers.',
					'* E-commerce stores | User-friendly, versatile stores on all major e-commerce platforms, for small, medium and large businesses.',
					'* B2B and B2C portals | Fully functional portals that help you streamline your supply chain processes.',
					'* CMS websites | A custom CMS, so you can update and improve your website yourself.',
					'* Web applications | Web apps that work well and get the right results, from simple tools to complex platforms.',
					'* Front end and back end | From the pages your visitors see to a full back-end portal built around your requirements.',
					'## Recent work',
					'A 3D website for LSM AI, built with WebGL and scroll animation. The recordings below show the real site in motion: the camera flies through a 3D scene as you scroll, with animated text and interactive sections, on desktop and on mobile.',
					'@ video/lsm-desktop.mp4?v=2 | video/lsm-mobile.mp4?v=2 | img/services/lsm-desktop.webp | img/services/lsm-mobile.webp | LSM AI · live 3D website, recorded on desktop and mobile',
					'## Why a good website pays off',
					'- Consistent brand building',
					'- Clear statistics on how your website performs',
					'- Stand out from competitors with engaging design',
					'- Advertise across multiple pages',
					'- Visible to customers 24/7',
					'- A fast, robust website that improves your ROI',
					'## Our approach',
					'We combine proven project methods with clear project management to deliver end-to-end web development, from clean, efficient code to intuitive design.',
					'Our team works with PHP, HTML5, CSS, ASP.NET, JSP, Joomla, Drupal, CodeIgniter, Ruby on Rails and Angular, with MS SQL, MySQL and Oracle databases.',
				)
			),
		),
		'social-media-marketing'     => array(
			'label'    => 'Social Media Marketing',
			'title'    => 'Social Media Marketing',
			'intro'    => 'We help you build and manage your business on the top-performing social media channels and fill your funnel with leads.',
			'included' => "Target audience definition\nCampaign optimisation\nProfile management",
			'body'     => implode(
				"\n",
				array(
					'## Social media that brings leads',
					'Social networks keep people glued to their phones, tablets and computers, and they create huge opportunities to sell. Platforms like Facebook, Instagram, LinkedIn, X, Pinterest and Quora can bring a steady flow of traffic to your website and fill your sales funnel with leads.',
					'HiaDigi is a **social media optimisation (SMO) agency** that helps you build and manage your business on the top-performing channels. Our in-house specialists look after your brand\'s presence and turn followers into prospective customers.',
					'## Channels we manage',
					'- Facebook',
					'- Instagram',
					'- LinkedIn',
					'- X (Twitter)',
					'- Pinterest',
					'- Quora',
					'## How we optimise your social media',
					'* Define your target audience | We study your products and services, then define your audience by age, gender, location, interests and, where it matters, income.',
					'* Reach the right people | Your promotions are shown to potential customers, not to everyone browsing the internet.',
					'* Optimise every campaign | We review your past posts and campaigns and improve the next ones, post after post and campaign after campaign.',
					'* Test what works | For new accounts we create several ad variations and test them early, so we quickly learn what works best for you.',
					'## Recent work',
					'Client work: the Instagram profile of Global Link Corporate Services, a business consultancy in Dubai.',
					'% img/services/social-profile.webp | Global Link Corporate Services · Instagram',
					'## Our approach',
					'Social media users can be unpredictable, so we read the patterns in your results and focus on what works best for you. We adapt your profiles to the way each network works, to boost your visibility and bring you active leads that are easy to convert.',
				)
			),
		),
		'digital-flipbooks'          => array(
			'label'    => 'Digital Flipbooks',
			'title'    => 'Digital Flipbooks',
			'intro'    => 'Professional flipbook design for brochures, catalogues and marketing materials: an interactive way to showcase your products online.',
			'included' => "Brochures\nCatalogues\nMarketing materials\nInteractive, page-turning design",
			'body'     => implode(
				"\n",
				array(
					'## Interactive flipbooks for your business',
					'We turn your brochures, catalogues and marketing materials into **interactive digital flipbooks**: an engaging way to showcase your products online.',
					'Readers turn the pages just like a printed book, on any device, and your flipbook can be shared with a single link.',
					'## What we design',
					'- Brochures',
					'- Catalogues',
					'- Marketing materials',
					'- Company and property presentations',
					'## Why a flipbook',
					'* Interactive | Page-turning that feels like a printed book and keeps readers looking longer.',
					'* Rich content | Pages can include photos, icons, maps and video, not just text.',
					'* Works everywhere | Readable on phones, tablets and computers, with no app to install.',
					'* Easy to share | One link for email, WhatsApp, social media or your website.',
					'## Recent work',
					'A property flipbook we designed: a real-estate summary with key facts, icons, location highlights and an embedded video from the investment officer.',
					'! img/services/flipbook-work.webp | Carlyle at Waters · property flipbook spread',
					'Flip through three live examples below.',
				)
			),
		),
		'intelligent-automation-solutions' => array(
			'label'    => 'Intelligent Automation',
			'title'    => 'Intelligent Automation Solutions',
			'intro'    => 'We integrate intelligent automation into the systems, websites and tools you already use, to reduce manual work and speed things up.',
			'included' => "Automation inside your existing software\nClear, responsible use of AI\nLess repetitive manual work\nSecure data handling",
			'body'     => implode(
				"\n",
				array(
					'## Your partner in intelligent digital transformation',
					'At HiaDigi, we help businesses improve how they operate by integrating **intelligent automation** into their existing systems, websites and tools.',
					'We don\'t just build new solutions: we enhance what you already use with smart, AI-driven automation that reduces manual work, improves speed and increases overall efficiency.',
					'## Clinics already using it',
					'We have implemented AI systems for clinics in Delhi, including Gouri Clinic and Dr. Kasturia\'s Medical Centre, helping them streamline workflows, automate routine processes and improve both patient experience and internal productivity.',
					'! img/services/automation-clients.webp | Dr. (Maj) Sharad Shrivastava, Gouri Clinic · Dr. Inder Kasturia, Kasturia Medical Centre',
					'## What makes our automation different',
					'- We make your current systems smarter and more efficient',
					'- We integrate automation into your existing software and workflows',
					'- We use AI in a clear and responsible way',
					'- We focus on real business results, not just technology',
					'- Our solutions fit your current setup',
					'- We reduce repetitive manual work for your team',
					'- We keep your data secure and protected',
					'- We simplify complex processes so they are easier to manage',
					'## How we automate your work',
					'* Find the repetitive work | We identify the repetitive and time-consuming tasks in your workflow.',
					'* Build into what you use | We add automation to your current systems, websites or platforms.',
					'* Connect your tools | Different tools are connected so they work together automatically.',
					'* Use AI where it helps | AI improves accuracy and decisions, from customer queries to data processing and operations.',
					'## Our approach',
					'We believe automation should be easy to adopt and clearly beneficial. Our team learns about your systems, then implements solutions that become part of your business, and supports you through planning, setup and maintenance.',
					'Our aim is simple: **to help you save time, reduce manual effort and improve efficiency by making your existing systems smarter.**',
				)
			),
		),
	);
	return $data[ $slug ] ?? array();
}

function hd_layout_service( array $p ): array {
	$simple = hd_service_simple( $p['slug'] );
	if ( $simple ) {
		$out = array( hd_w( 'hd_service_page', $simple ) );
		if ( $p['embeds'] ) {
			$out[] = hd_w( 'hd_embeds', array( 'chip' => 'Live examples', 'title' => 'See our {flipbooks}', 'title_tag' => 'h2', 'intro' => '', 'urls' => implode( "\n", $p['embeds'] ), 'iframe_title' => 'Digital flipbook example' ) );
		}
		if ( 'search-engine-optimization' === $p['slug'] ) {
			$out[] = hd_block_pricing( array( 'chip' => 'Pricing' ) );
		}
		$out[] = hd_block_process( array( 'chip' => 'How we work', 'scroll_steps' => '' ) );
		$out[] = hd_block_reviews();
		$out[] = hd_block_cta( array( 'chip' => 'Free consultation' ) );
		return $out;
	}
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
	$out[] = hd_block_process( array( 'chip' => 'How we work', 'scroll_steps' => '' ) );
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
	// One widget holds the hero, story + timeline, leadership, values and service index (content from the live page).
	return array( hd_w( 'hd_about', array() ), hd_block_reviews(), hd_block_cta() );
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
			'header' => in_array( $slug, array( 'our-portfolio', 'about-us' ), true ) || ( 'location' === $p['type'] && function_exists( 'hd_place_photo' ) && hd_place_photo( $slug ) ) ? 'dark' : 'light',
			'build'  => $build,
			'data'   => $p,
		);
	}
	return $out;
}
