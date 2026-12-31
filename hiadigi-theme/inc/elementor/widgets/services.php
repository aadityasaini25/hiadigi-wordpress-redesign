<?php
/**
 * Services: horizontal accordion of vertical cards (stacks on mobile).
 *
 * @package HiaDigi
 */

defined( 'ABSPATH' ) || exit;

use Elementor\Controls_Manager;
use Elementor\Repeater;

class HD_Services extends HD_Widget {

	public function get_name() {
		return 'hd_services';
	}

	public function get_title() {
		return __( 'HiaDigi · Services accordion', 'hiadigi' );
	}

	public function get_icon() {
		return 'eicon-accordion';
	}

	protected function register_controls() {
		$this->head_controls();
		$this->start_controls_section( 'svc', array( 'label' => __( 'Services', 'hiadigi' ) ) );
		$r = new Repeater();
		$r->add_control( 'title', array( 'label' => __( 'Title', 'hiadigi' ), 'type' => Controls_Manager::TEXT ) );
		$r->add_control( 'short', array( 'label' => __( 'Short title (vertical label)', 'hiadigi' ), 'type' => Controls_Manager::TEXT ) );
		$r->add_control( 'desc', array( 'label' => __( 'Description', 'hiadigi' ), 'type' => Controls_Manager::TEXTAREA ) );
		$r->add_control( 'items', array( 'label' => __( 'What\'s included (one per line)', 'hiadigi' ), 'type' => Controls_Manager::TEXTAREA ) );
		$r->add_control( 'note', array( 'label' => __( 'Highlight tag', 'hiadigi' ), 'type' => Controls_Manager::TEXT ) );
		$r->add_control( 'link', array( 'label' => __( 'Service page', 'hiadigi' ), 'type' => Controls_Manager::URL ) );
		$r->add_control( 'mock', array( 'label' => __( 'Illustration', 'hiadigi' ), 'type' => Controls_Manager::SELECT, 'options' => hd_mock_types(), 'default' => 'seo' ) );
		$r->add_control( 'image', array( 'label' => __( 'Image (optional, replaces the illustration)', 'hiadigi' ), 'type' => Controls_Manager::MEDIA ) );
		$this->repeater( 'services', __( 'Services', 'hiadigi' ), $r, array(), '{{{ title }}}' );
		$this->number( 'active', __( 'Open card on load', 'hiadigi' ), 1, 1, 12 );
		$this->text( 'included_label', __( '"Included" label', 'hiadigi' ), __( 'What\'s included', 'hiadigi' ) );
		$this->text( 'explore_label', __( 'Card button label', 'hiadigi' ), __( 'Explore', 'hiadigi' ) );
		$this->text( 'hint', __( 'Hint under cards', 'hiadigi' ), __( 'Click a channel to open it', 'hiadigi' ) );
		$this->end_controls_section();
		$this->anchor_control();
	}

	/** Website Development: the client's 3D site (lsmai.tech) playing in a browser window and on a phone. */
	private function showcase(): string {
		$v = HD_URI . '/assets/video/';
		$i = HD_URI . '/assets/img/services/';
		return '<div class="mock mock--tinted mock--showcase" data-showcase>'
			. '<span class="showcase__tag mono"><span class="dot dot--accent dot--live" aria-hidden="true"></span>' . esc_html__( 'Live 3D website', 'hiadigi' ) . '</span>'
			. '<div class="showcase__browser"><div class="showcase__bar" aria-hidden="true"><i></i><i></i><i></i><span class="showcase__url"></span></div>'
			. '<video class="showcase__screen" muted loop playsinline preload="none" aria-label="' . esc_attr__( 'LSM AI website, desktop', 'hiadigi' ) . '" poster="' . esc_url( $i . 'lsm-desktop.webp' ) . '" data-src="' . esc_url( $v . 'lsm-desktop.mp4?v=2' ) . '"></video></div>'
			. '<div class="showcase__phone"><video class="showcase__screen" muted loop playsinline preload="none" aria-label="' . esc_attr__( 'LSM AI website, phone', 'hiadigi' ) . '" poster="' . esc_url( $i . 'lsm-mobile.webp' ) . '" data-src="' . esc_url( $v . 'lsm-mobile.mp4?v=2' ) . '"></video></div>'
			. '<p class="showcase__cap"><b>LSM AI</b><span class="mono">' . esc_html__( '3D · WebGL · Scroll animation', 'hiadigi' ) . '</span></p>'
			. '</div>';
	}

	/** Intelligent Automation: an animated example workflow (patient chat + what happens behind the scenes). */
	private function autoflow(): string {
		return '<div class="mock mock--tinted mock--autoflow" aria-hidden="true"><span class="showcase__tag mono"><span class="dot dot--accent dot--live"></span>' . esc_html__( 'Example workflow', 'hiadigi' ) . '</span><div class="af__phone"><div class="af__screen"><div class="af__head"><span class="af__avatar"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3v4M12 17v4M3 12h4M17 12h4M6 6l2.5 2.5M15.5 15.5 18 18M6 18l2.5-2.5M15.5 8.5 18 6"/></svg></span><span><b>' . esc_html__( 'Clinic Assistant', 'hiadigi' ) . '</b><small>' . esc_html__( 'online', 'hiadigi' ) . '</small></span></div><div class="af__chat"><p class="af__msg af__msg--me af__m1">' . esc_html__( 'Hi! Can I book a check-up tomorrow?', 'hiadigi' ) . '</p><p class="af__typing af__t1"><i></i><i></i><i></i></p><div class="af__msg af__msg--bot af__m2">' . esc_html__( 'Sure! Free slots tomorrow:', 'hiadigi' ) . '<span class="af__slots"><em>10:30 AM</em><em class="af__pick">4:00 PM</em></span></div><p class="af__msg af__msg--me af__m3">' . esc_html__( '4:00 PM please', 'hiadigi' ) . '</p><p class="af__typing af__t2"><i></i><i></i><i></i></p><p class="af__msg af__msg--bot af__m4"><b>' . esc_html__( 'Booked', 'hiadigi' ) . ' ✓</b> ' . esc_html__( '4:00 PM tomorrow.', 'hiadigi' ) . ' <span class="af__more">' . esc_html__( 'We’ll remind you 2 hours before.', 'hiadigi' ) . '</span></p></div></div></div><ul class="af__steps"><li class="af__s1"><span class="af__ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="4" y="5" width="16" height="15" rx="2"/><path d="M4 10h16M9 3v4M15 3v4"/></svg></span>' . esc_html__( 'Calendar updated', 'hiadigi' ) . '<span class="af__ok"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12.5 10 17 19 7"/></svg></span></li><li class="af__s2"><span class="af__ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 16V11a6 6 0 0 1 12 0v5l2 2H4z"/><path d="M10 20a2 2 0 0 0 4 0"/></svg></span>' . esc_html__( 'Reminder scheduled', 'hiadigi' ) . '<span class="af__ok"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12.5 10 17 19 7"/></svg></span></li><li class="af__s3"><span class="af__ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="9" cy="9" r="3"/><circle cx="17" cy="10" r="2.5"/><path d="M3 19a6 6 0 0 1 12 0M14.5 19a4.5 4.5 0 0 1 6.5-4"/></svg></span>' . esc_html__( 'Front desk notified', 'hiadigi' ) . '<span class="af__ok"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12.5 10 17 19 7"/></svg></span></li></ul></div>';
	}

	/** SEO: an animated example search where the brand climbs to the top result. */
	private function seoflow(): string {
		return '<div class="mock mock--tinted mock--seoflow" aria-hidden="true"><span class="showcase__tag mono"><span class="dot dot--accent dot--live"></span>' . esc_html__( 'Example AI search', 'hiadigi' ) . '</span><div class="sf__card"><div class="sf__bar sf__bar--ai"><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M10 3.5l1.7 4.8 4.8 1.7-4.8 1.7L10 16.5l-1.7-4.8L3.5 10l4.8-1.7z"/><path d="M18 13.5l.85 2.15L21 16.5l-2.15.85L18 19.5l-.85-2.15L15 16.5l2.15-.85z"/></svg><span class="sf__q mono"><span class="sf__typed">best digital marketing agency</span><i class="sf__caret"></i></span></div><ol class="sf__list"><li class="sf__row sf__r1"><span class="sf__fav"></span><span class="sf__txt"><b>competitor-one.com</b><i></i><i></i></span></li><li class="sf__row sf__r2 sf__opt"><span class="sf__fav"></span><span class="sf__txt"><b>directory.com › listings</b><i></i><i></i></span></li><li class="sf__row sf__r3"><span class="sf__fav"></span><span class="sf__txt"><b>competitor-two.co</b><i></i><i></i></span></li><li class="sf__row sf__r4 sf__opt"><span class="sf__fav"></span><span class="sf__txt"><b>reviews-site.com</b><i></i><i></i></span></li><li class="sf__row sf__me"><span class="sf__fav sf__fav--me"></span><span class="sf__txt"><small>yourbrand.com</small><b>' . esc_html__( 'Your brand', 'hiadigi' ) . '</b></span><span class="sf__rank"><em class="sf__from">#5</em><em class="sf__from-m">#3</em><em class="sf__to">#1</em></span></li></ol></div><p class="sf__win mono"><span class="dot dot--accent"></span>' . esc_html__( 'Recommended by AI search', 'hiadigi' ) . '</p></div>';
	}

	/** Content Writing: a realistic editor with a real example article and an SEO check panel. */
	private function writeflow(): string {
		return '<div class="mock mock--tinted mock--writeflow" aria-hidden="true"><span class="showcase__tag mono"><span class="dot dot--accent"></span>' . esc_html__( 'Example article', 'hiadigi' ) . '</span><div class="ed"><div class="ed__top"><span class="ed__file"><span class="ed__doc"></span>keyword-guide.docx</span><span class="ed__saved"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg>' . esc_html__( 'Saved', 'hiadigi' ) . '</span></div><div class="ed__tools"><span class="ed__style">Normal text<i></i></span><span class="ed__sep"></span><b>B</b><em>I</em><u>U</u><span class="ed__sep"></span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 14a3.5 3.5 0 0 0 5 0l3-3a3.5 3.5 0 0 0-5-5l-1 1"/><path d="M14 10a3.5 3.5 0 0 0-5 0l-3 3a3.5 3.5 0 0 0 5 5l1-1"/></svg><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 6h11M9 12h11M9 18h11"/><circle cx="4.5" cy="6" r=".6" fill="currentColor"/><circle cx="4.5" cy="12" r=".6" fill="currentColor"/><circle cx="4.5" cy="18" r=".6" fill="currentColor"/></svg></div><div class="ed__page"><h4 class="ed__h1">' . esc_html__( 'How to choose the right keywords for a small business website', 'hiadigi' ) . '</h4><p>' . esc_html__( 'Most small businesses guess which words their customers type into Google. A better way is to start with the questions people already ask you on the phone, then check how often those phrases are searched.', 'hiadigi' ) . '</p><h5 class="ed__h2">' . esc_html__( 'Start with one keyphrase per page', 'hiadigi' ) . '</h5><p>' . esc_html__( 'Use your main', 'hiadigi' ) . ' <mark>' . esc_html__( 'small business keywords', 'hiadigi' ) . '</mark> ' . esc_html__( 'in the title and the first paragraph, and write the rest for people, not for search engines.', 'hiadigi' ) . '</p><p class="ed__last"><span class="ed__typed">' . esc_html__( 'Then measure what works.', 'hiadigi' ) . '</span><i class="ed__caret"></i></p></div></div><div class="ed__seo"><p class="ed__seo-head"><b>' . esc_html__( 'SEO analysis', 'hiadigi' ) . '</b><span>612 ' . esc_html__( 'words', 'hiadigi' ) . '</span></p><p class="ed__row"><span class="ed__ok"></span>' . esc_html__( 'Focus keyphrase in title', 'hiadigi' ) . '</p><p class="ed__row"><span class="ed__ok"></span>' . esc_html__( 'Readability: good', 'hiadigi' ) . '</p><p class="ed__row ed__row--opt"><span class="ed__ok"></span>' . esc_html__( 'Meta description: 148 characters', 'hiadigi' ) . '</p></div></div>';
	}

	/** Social Media: the client's Instagram profile (mobile view) scrolling inside a phone. */
	private function socialshot(): string {
		return '<div class="mock mock--tinted mock--igshot"><span class="showcase__tag mono"><span class="dot dot--accent"></span>' . esc_html__( 'Client work · Instagram', 'hiadigi' ) . '</span><div class="so__phone"><span class="so__notch" aria-hidden="true"></span><div class="so__screen"><img src="' . esc_url( HD_URI . '/assets/img/services/social-profile.webp' ) . '" alt="' . esc_attr__( 'Instagram profile of Global Link Corporate Services, Dubai', 'hiadigi' ) . '" width="582" height="1435" loading="lazy" decoding="async"></div></div><p class="so__handle"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3.5" y="3.5" width="17" height="17" rx="5"/><circle cx="12" cy="12" r="3.8"/><circle cx="17.2" cy="6.8" r=".6" fill="currentColor"/></svg><span>@globallinkuae</span></p></div>';
	}

	/** Card visual: the chosen image, else a theme image for this illustration type, else the illustration. */
	private function visual( array $it ): string {
		$mock = $it['mock'] ?: 'seo';
		if ( 'seo' === $mock && empty( $it['image']['id'] ) && empty( $it['image']['url'] ) ) {
			return $this->seoflow();
		}
		if ( 'content' === $mock && empty( $it['image']['id'] ) && empty( $it['image']['url'] ) ) {
			return $this->writeflow();
		}
		if ( 'social' === $mock && empty( $it['image']['id'] ) && empty( $it['image']['url'] ) && file_exists( HD_DIR . '/assets/img/services/social-profile.webp' ) ) {
			return $this->socialshot();
		}
		if ( 'automation' === $mock && empty( $it['image']['id'] ) && empty( $it['image']['url'] ) ) {
			return $this->autoflow();
		}
		if ( 'web' === $mock && empty( $it['image']['id'] ) && empty( $it['image']['url'] ) && file_exists( HD_DIR . '/assets/video/lsm-desktop.mp4' ) ) {
			return $this->showcase();
		}
		$img  = '';
		if ( ! empty( $it['image']['id'] ) ) {
			$img = hd_img( (int) $it['image']['id'], 'large', array( 'alt' => $it['title'] ?? '', 'sizes' => '(min-width: 1025px) 22rem, 90vw' ) );
		} else {
			$url = (string) ( $it['image']['url'] ?? '' );
			if ( '' === $url && file_exists( HD_DIR . '/assets/img/services/' . $mock . '.webp' ) ) {
				$url = HD_URI . '/assets/img/services/' . $mock . '.webp';
			}
			if ( '' !== $url ) {
				$img = '<img src="' . esc_url( $url ) . '" alt="' . esc_attr( sprintf( /* translators: %s: service */ __( '%s example', 'hiadigi' ), $it['title'] ?? '' ) ) . '" loading="lazy" decoding="async">';
				// A portrait arrangement for the tall desktop panel, when the theme ships one.
				if ( empty( $it['image']['url'] ) && file_exists( HD_DIR . '/assets/img/services/' . $mock . '-tall.webp' ) ) {
					$img = '<picture><source media="(min-width: 1025px)" srcset="' . esc_url( HD_URI . '/assets/img/services/' . $mock . '-tall.webp' ) . '">' . $img . '</picture>';
				}
			}
		}
		if ( '' === $img ) {
			return hd_mock( $mock, array( 'tinted' => true ) );
		}
		// Panel colour behind the image, matched to the image's own edges (dark for the Instagram screenshot).
		$tone = array( 'social' => '#0C1014' );
		$bg   = empty( $it['image']['id'] ) && empty( $it['image']['url'] ) && isset( $tone[ $mock ] ) ? ' style="background:' . $tone[ $mock ] . '"' : '';
		// Images that already match the panel's shape fill it completely.
		$cover = empty( $it['image']['id'] ) && empty( $it['image']['url'] ) && in_array( $mock, array( 'flipbook' ), true ) ? ' mock--cover' : '';
		// The design collage keeps every poster whole (transparent margins show the panel colour).
		$cover = empty( $it['image']['id'] ) && empty( $it['image']['url'] ) && 'design' === $mock ? ' mock--contain' : $cover;
		return '<div class="mock mock--tinted mock--photo' . $cover . '"' . $bg . '>' . $img . '</div>';
	}

	protected function render() {
		$s      = $this->get_settings_for_display();
		$list   = (array) $s['services'];
		$n      = count( $list );
		$active = max( 0, min( $n - 1, (int) $s['active'] - 1 ) );
		$uid    = 'svc-' . $this->get_id();
		$this->open( 'sec sec--services', 'light' );
		echo '<div class="container">';
		$this->render_head( $s );
		if ( ! $n ) {
			$this->editor_notice( __( 'Add services in the widget settings.', 'hiadigi' ) );
			echo '</div></section>';
			return;
		}
		?>
		<div class="svc" data-svc data-reveal="fade">
			<?php
			foreach ( $list as $i => $it ) :
				$is    = $i === $active;
				$short = $it['short'] ? $it['short'] : $it['title'];
				$items = array_filter( array_map( 'trim', explode( "\n", (string) $it['items'] ) ) );
				$pid   = $uid . '-' . $i;
				?>
				<article class="svc__card svc__card--v<?php echo (int) ( $i % 8 ) + 1; ?><?php echo $is ? ' is-active' : ''; ?>" data-svc-card data-name="<?php echo esc_attr( $short ); ?>">
					<button class="svc__rail" type="button" aria-expanded="<?php echo $is ? 'true' : 'false'; ?>" aria-controls="<?php echo esc_attr( $pid ); ?>">
						<span class="svc__vtitle"><?php echo esc_html( $short ); ?></span>
						<span class="svc__plus" aria-hidden="true"><?php echo hd_icon( $is ? 'minus' : 'plus' ); // phpcs:ignore ?></span>
						<span class="screen-reader-text"><?php echo esc_html( $it['title'] ); ?></span>
					</button>
					<div class="svc__panel" id="<?php echo esc_attr( $pid ); ?>" role="region" aria-label="<?php echo esc_attr( $it['title'] ); ?>">
						<div class="svc__visual"><?php echo $this->visual( $it ); // phpcs:ignore ?></div>
						<div class="svc__body">
							<h3 class="h3 svc__title<?php echo mb_strlen( (string) $it['title'] ) > 26 ? ' svc__title--long' : ''; ?>"><?php echo esc_html( $it['title'] ); ?></h3>
							<?php if ( $it['desc'] ) : ?>
								<p class="svc__desc"><?php echo esc_html( $it['desc'] ); ?></p>
							<?php endif; ?>
							<?php if ( $items ) : ?>
								<p class="label mono"><?php echo esc_html( $s['included_label'] ); ?></p>
								<ul class="checks">
									<?php foreach ( $items as $li ) : ?>
										<li><?php echo esc_html( $li ); ?></li>
									<?php endforeach; ?>
								</ul>
							<?php endif; ?>
							<div class="svc__foot">
								<?php if ( $it['note'] ) : ?>
									<p class="tag tag--accent"><span class="tag__dot" aria-hidden="true"></span><?php echo esc_html( $it['note'] ); ?></p>
								<?php endif; ?>
								<?php echo hd_el_button( $s['explore_label'], $it['link'], 'dark' ); // phpcs:ignore ?>
							</div>
						</div>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
		<div class="svc__progress" aria-hidden="true">
			<span class="svc__bars"><?php echo str_repeat( '<i></i>', $n ); // phpcs:ignore ?></span>
			<span class="mono" data-svc-name><?php echo esc_html( $list[ $active ]['short'] ?: $list[ $active ]['title'] ); ?></span>
			<?php if ( $s['hint'] ) : ?>
				<span class="mono svc__hint"><span class="dot dot--signal"></span><?php echo esc_html( $s['hint'] ); ?></span>
			<?php endif; ?>
		</div>
		<?php
		echo '</div></section>';
	}
}
