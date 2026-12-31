<?php
/**
 * HiaDigi setup tool (Appearance → HiaDigi setup, or `wp hiadigi setup`).
 *
 * Steps (each optional, each safe to re-run):
 *  - customizer : fills empty HiaDigi Customizer fields with the verified business details
 *  - forms      : finds the live Contact Form 7 form (#1324) or creates one; creates a booking form
 *  - menus      : creates the header and footer menus (skips menus that already exist)
 *  - layouts    : writes the redesigned Elementor layout to each managed page. The page's
 *                 previous Elementor data is saved first (meta `_hd_elementor_backup`) and
 *                 can be put back with "restore".
 *  - restore    : puts the saved Elementor data back on every page that has a backup
 *
 * @package HiaDigi
 */

defined( 'ABSPATH' ) || exit;

require_once __DIR__ . '/layouts.php';

final class HD_Setup {

	const BACKUP = '_hd_elementor_backup';

	public static function init(): void {
		add_action( 'admin_menu', array( __CLASS__, 'menu' ) );
		add_action( 'admin_post_hd_setup', array( __CLASS__, 'handle' ) );
		if ( defined( 'WP_CLI' ) && WP_CLI ) {
			WP_CLI::add_command( 'hiadigi', 'HD_Setup_CLI' );
		}
	}

	public static function steps(): array {
		return array(
			'customizer' => __( 'Business details (fills empty Customizer fields only)', 'hiadigi' ),
			'forms'      => __( 'Contact forms (uses the existing form #1324 when present)', 'hiadigi' ),
			'menus'      => __( 'Header and footer menus (existing HiaDigi menus are left alone)', 'hiadigi' ),
			'layouts'    => __( 'Page layouts (backs up each page first)', 'hiadigi' ),
			'images'     => __( 'Image sizes for existing project and team photos (adds resized copies, originals are untouched)', 'hiadigi' ),
		);
	}

	/* ------------------------------ admin UI ------------------------------ */

	public static function menu(): void {
		add_theme_page( __( 'HiaDigi setup', 'hiadigi' ), __( 'HiaDigi setup', 'hiadigi' ), 'manage_options', 'hd-setup', array( __CLASS__, 'page' ) );
	}

	public static function page(): void {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		$log = get_transient( 'hd_setup_log_' . get_current_user_id() );
		delete_transient( 'hd_setup_log_' . get_current_user_id() );
		$layouts = hd_layouts();
		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'HiaDigi setup', 'hiadigi' ); ?></h1>
			<?php if ( $log ) : ?>
				<div class="notice notice-success"><p><?php echo wp_kses_post( implode( '<br>', array_map( 'esc_html', $log ) ) ); ?></p></div>
			<?php endif; ?>
			<p><?php esc_html_e( 'Run this once after activating the theme. Take a full database backup first. Each page\'s current Elementor content is saved before it is replaced and can be restored below.', 'hiadigi' ); ?></p>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" onsubmit="return confirm('<?php echo esc_js( __( 'Run the selected steps?', 'hiadigi' ) ); ?>');">
				<input type="hidden" name="action" value="hd_setup">
				<input type="hidden" name="mode" value="run">
				<?php wp_nonce_field( 'hd_setup' ); ?>
				<table class="form-table" role="presentation"><tbody>
					<tr><th scope="row"><?php esc_html_e( 'Steps', 'hiadigi' ); ?></th><td>
						<?php foreach ( self::steps() as $k => $label ) : ?>
							<label style="display:block;margin-bottom:.4rem"><input type="checkbox" name="steps[]" value="<?php echo esc_attr( $k ); ?>" checked> <?php echo esc_html( $label ); ?></label>
						<?php endforeach; ?>
					</td></tr>
					<tr><th scope="row"><label for="hd-pages"><?php esc_html_e( 'Only these pages', 'hiadigi' ); ?></label></th><td>
						<input type="text" class="regular-text" id="hd-pages" name="pages" placeholder="home, about-us">
						<p class="description"><?php echo esc_html( sprintf( /* translators: %d: number of pages */ __( 'Page slugs, comma separated. Leave empty for all %d managed pages:', 'hiadigi' ), count( $layouts ) ) ); ?> <code><?php echo esc_html( implode( ', ', array_keys( $layouts ) ) ); ?></code></p>
					</td></tr>
				</tbody></table>
				<?php submit_button( __( 'Run setup', 'hiadigi' ) ); ?>
			</form>
			<hr>
			<h2><?php esc_html_e( 'Restore', 'hiadigi' ); ?></h2>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" onsubmit="return confirm('<?php echo esc_js( __( 'Put the previous Elementor content back on every page that has a backup?', 'hiadigi' ) ); ?>');">
				<input type="hidden" name="action" value="hd_setup">
				<input type="hidden" name="mode" value="restore">
				<?php wp_nonce_field( 'hd_setup' ); ?>
				<p><?php echo esc_html( sprintf( /* translators: %d: count */ __( 'Pages with a saved backup: %d', 'hiadigi' ), count( self::backed_up() ) ) ); ?></p>
				<?php submit_button( __( 'Restore previous layouts', 'hiadigi' ), 'secondary' ); ?>
			</form>
		</div>
		<?php
	}

	public static function handle(): void {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Not allowed.', 'hiadigi' ) );
		}
		check_admin_referer( 'hd_setup' );
		$mode = sanitize_key( wp_unslash( $_POST['mode'] ?? '' ) );
		if ( 'restore' === $mode ) {
			$log = self::restore();
		} else {
			$steps = array_intersect( array_map( 'sanitize_key', (array) wp_unslash( $_POST['steps'] ?? array() ) ), array_keys( self::steps() ) );
			$pages = array_filter( array_map( 'sanitize_title', explode( ',', (string) wp_unslash( $_POST['pages'] ?? '' ) ) ) );
			$log   = self::run( $steps, $pages );
		}
		set_transient( 'hd_setup_log_' . get_current_user_id(), $log, 300 );
		wp_safe_redirect( admin_url( 'themes.php?page=hd-setup' ) );
		exit;
	}

	/* ------------------------------ steps ------------------------------ */

	public static function run( array $steps, array $pages = array() ): array {
		$log = array();
		// Order matters: layouts read the form IDs and phone number.
		foreach ( array( 'customizer', 'forms', 'menus', 'layouts', 'images' ) as $step ) {
			if ( in_array( $step, $steps, true ) ) {
				$log = array_merge( $log, call_user_func( array( __CLASS__, 'step_' . $step ), $pages ) );
			}
		}
		return $log ?: array( __( 'Nothing selected.', 'hiadigi' ) );
	}

	/**
	 * Create the theme's image sizes for photos uploaded before the theme was
	 * active. Stops after 25 seconds in the browser; running it again continues.
	 */
	public static function step_images(): array {
		require_once ABSPATH . 'wp-admin/includes/image.php';
		$ids = array();
		foreach ( get_posts( array( 'post_type' => 'cpt_portfolio', 'post_status' => 'any', 'numberposts' => -1, 'fields' => 'ids' ) ) as $post_id ) {
			$ids[] = (int) get_post_thumbnail_id( $post_id );
		}
		// Team photos stored in Elementor widgets.
		foreach ( get_posts( array( 'post_type' => 'page', 'post_status' => 'any', 'numberposts' => -1, 'fields' => 'ids', 'meta_key' => '_elementor_data' ) ) as $post_id ) {
			$data = json_decode( (string) get_post_meta( $post_id, '_elementor_data', true ), true );
			if ( is_array( $data ) ) {
				self::collect_photos( $data, $ids );
			}
		}
		$start = time();
		$done  = 0;
		$left  = 0;
		foreach ( array_unique( array_filter( $ids ) ) as $id ) {
			$meta = wp_get_attachment_metadata( $id );
			if ( ! is_array( $meta ) || ! wp_attachment_is_image( $id ) ) {
				continue;
			}
			// Rebuild our own sizes if they were made as PNG before the WebP rule existed.
			$stale = false;
			foreach ( array( 'hd-card', 'hd-wide', 'hd-portrait' ) as $size ) {
				if ( 'image/png' === ( $meta['sizes'][ $size ]['mime-type'] ?? '' ) && wp_image_editor_supports( array( 'mime_type' => 'image/webp' ) ) ) {
					unset( $meta['sizes'][ $size ] );
					$stale = true;
				}
			}
			if ( ! $stale && ! array_intersect_key( wp_get_missing_image_subsizes( $id ), array_flip( array( 'hd-card', 'hd-wide', 'hd-portrait' ) ) ) ) {
				continue;
			}
			if ( ! ( defined( 'WP_CLI' ) && WP_CLI ) && time() - $start > 25 ) {
				++$left;
				continue;
			}
			if ( $stale ) {
				wp_update_attachment_metadata( $id, $meta );
			}
			wp_update_image_subsizes( $id );
			++$done;
		}
		/* translators: 1: images processed, 2: images left */
		return array( $left ? sprintf( __( 'Images: resized %1$d, %2$d left. Run this step again to finish.', 'hiadigi' ), $done, $left ) : sprintf( __( 'Images: resized %1$d. All sizes are ready.', 'hiadigi' ), $done ) );
	}

	/** Collect attachment IDs of "photo" fields from Elementor data. */
	private static function collect_photos( array $node, array &$ids ): void {
		foreach ( $node as $key => $value ) {
			if ( ! is_array( $value ) ) {
				continue;
			}
			if ( 'photo' === $key && ! empty( $value['id'] ) ) {
				$ids[] = (int) $value['id'];
			} else {
				self::collect_photos( $value, $ids );
			}
		}
	}

	/** Verified details from hiadigi.com. Only empty fields are filled. */
	public static function step_customizer(): array {
		$values = array(
			'email'         => 'info@hiadigi.com',
			'phone'         => '+91-8286147782',
			'address'       => "E-184, T-EXTN-II, near Solanki Road, Vishwas Park, Uttam Nagar,\nNew Delhi, Delhi 110059, India",
			'map_url'       => 'https://www.google.com/maps/search/?api=1&query=HiaDigi+Marketing+Uttam+Nagar+New+Delhi',
			'timezone'      => 'Asia/Kolkata',
			'time_label'    => 'New Delhi',
			'legal_name'    => 'HiaDigi Marketing Pvt. Ltd.',
			'facebook'      => 'https://www.facebook.com/Hiadigi/',
			'instagram'     => 'https://www.instagram.com/hiadigimarketing/',
			'footer_blurb'  => 'A digital marketing agency specialising in website design, website development and digital marketing.',
			'wordmark'      => 'HiaDigi',
			'bark_url'      => 'https://www.bark.com/en/au/company/hiadigi-marketing-private-limited/yRgeV/',
			'whatsapp'      => '918286147782',
			'ga4_id'        => 'G-D7MNWD2Y9H',
			'meta_pixel_id' => '455892820770522',
			'google_verify' => 'NbbPLyx6_B72y7AJlhhpJvF9Y838UB1KzaDhSpPyY4A',
		);
		$white = hd_media( '2023/12/Hiadigi-Logo-White.png' );
		if ( $white['id'] ) {
			$values['logo_light'] = $white['url'];
		}
		$set = array();
		foreach ( $values as $k => $v ) {
			if ( '' === (string) get_theme_mod( 'hd_' . $k, '' ) ) {
				set_theme_mod( 'hd_' . $k, $v );
				$set[] = $k;
			}
		}
		if ( ! get_theme_mod( 'custom_logo' ) ) {
			$logo = hd_media( '2021/09/logo.png' );
			if ( $logo['id'] ) {
				set_theme_mod( 'custom_logo', (int) $logo['id'] );
				$set[] = 'custom_logo';
			}
		}
		return array( $set ? 'Customizer: filled ' . implode( ', ', $set ) . '.' : 'Customizer: all fields already set, nothing changed.' );
	}

	public static function step_forms(): array {
		if ( ! class_exists( 'WPCF7_ContactForm' ) ) {
			return array( 'Forms: Contact Form 7 is not active, skipped.' );
		}
		$log  = array();
		$live = get_post( 1324 );
		if ( $live && 'wpcf7_contact_form' === $live->post_type ) {
			update_option( 'hd_form_contact', 1324 );
			$log[] = 'Forms: using the existing contact form #1324.';
		} elseif ( ! self::form_exists( 'contact' ) ) {
			$id    = self::create_form(
				'HiaDigi contact form',
				'<p><label>Name *[text* your-name autocomplete:name]</label></p>' . "\n" .
				'<p><label>Email address *[email* your-email autocomplete:email]</label></p>' . "\n" .
				'<p><label>Phone *[tel* phone autocomplete:tel]</label></p>' . "\n" .
				'<p><label>Subject *[text* subject]</label></p>' . "\n" .
				'<p><label>Message *[textarea* your-message placeholder "How can we help you? Feel free to get in touch!"]</label></p>' . "\n" .
				'<p>[acceptance acceptance] I agree that my data is collected and stored. [/acceptance]</p>' . "\n" .
				'<p>[submit "Send message"]</p>',
				"Name: [your-name]\nEmail: [your-email]\nPhone: [phone]\nSubject: [subject]\n\n[your-message]",
				'[_site_title] enquiry: [subject]'
			);
			update_option( 'hd_form_contact', $id );
			$log[] = "Forms: created contact form #$id.";
		}
		if ( ! self::form_exists( 'booking' ) ) {
			$id    = self::create_form(
				'HiaDigi book a call',
				'<p><label>Name *[text* your-name autocomplete:name]</label></p>' . "\n" .
				'<p><label>Email *[email* your-email autocomplete:email]</label></p>' . "\n" .
				'<p><label>Phone *[tel* phone autocomplete:tel]</label></p>' . "\n" .
				'<p><label>Subject [text subject]</label></p>' . "\n" .
				'<p><label>Preferred date *[date* call-date]</label></p>' . "\n" .
				'<p><label>Preferred time *[text* call-time placeholder "e.g. 11:30 AM IST"]</label></p>' . "\n" .
				'<p><label>Message *[textarea* your-message]</label></p>' . "\n" .
				'<p>[acceptance acceptance] I agree that my data is collected and stored. [/acceptance]</p>' . "\n" .
				'<p>[submit "Book my call"]</p>',
				"Name: [your-name]\nEmail: [your-email]\nPhone: [phone]\nSubject: [subject]\nPreferred date: [call-date]\nPreferred time: [call-time]\n\n[your-message]",
				'[_site_title] call booking: [your-name]'
			);
			update_option( 'hd_form_booking', $id );
			$log[] = "Forms: created booking form #$id (same fields as the live booking form on /talk-with-us/).";
		}
		return $log ?: array( 'Forms: already set up.' );
	}

	private static function form_exists( string $which ): bool {
		$id = (int) get_option( 'hd_form_' . $which );
		return $id && 'wpcf7_contact_form' === get_post_type( $id );
	}

	private static function create_form( string $title, string $form, string $body, string $subject ): int {
		$f    = WPCF7_ContactForm::get_template( array( 'title' => $title ) );
		$mail = $f->prop( 'mail' );
		$mail['subject']   = $subject;
		$mail['body']      = $body . "\n\n--\nSent from [_site_url]";
		$mail['recipient'] = (string) get_theme_mod( 'hd_email', '' ) ?: '[_site_admin_email]';
		$mail['additional_headers'] = 'Reply-To: [your-email]';
		$f->set_properties( array( 'form' => $form, 'mail' => $mail ) );
		return (int) $f->save();
	}

	public static function step_menus(): array {
		$p   = static function ( string $slug ) {
			$page = get_page_by_path( $slug );
			return $page ? (int) $page->ID : 0;
		};
		$log = array();

		$services = array();
		foreach ( hd_service_list() as $s ) {
			$services[] = array( 'page' => $p( $s['slug'] ), 'title' => $s['title'] );
		}
		$presence = array(
			array( 'page' => $p( 'india' ), 'children' => array( array( 'page' => $p( 'delhi' ) ) ) ),
			array( 'page' => $p( 'singapore' ), 'children' => array_map( static fn( $s ) => array( 'page' => $p( $s ) ), array( 'tampines', 'bukit-batoks', 'jurong-east', 'woodlands', 'ang-mo-kio' ) ) ),
			array( 'page' => $p( 'dubai' ), 'children' => array_map( static fn( $s ) => array( 'page' => $p( $s ) ), array( 'abu-dhabi', 'sharjah', 'ajman', 'al-ain' ) ) ),
		);
		$menus = array(
			'primary'         => array(
				'Main menu · HiaDigi',
				array(
					array( 'url' => '/#services', 'title' => 'Services', 'children' => $services ),
					array( 'url' => '#', 'title' => 'Our Presence', 'children' => $presence ),
					array( 'page' => $p( 'our-portfolio' ), 'title' => 'Portfolio' ),
					array( 'page' => $p( 'about-us' ), 'title' => 'About Us' ),
					array( 'page' => $p( 'contacts' ), 'title' => 'Contact Us' ),
				),
			),
			'footer_services' => array( 'Services · HiaDigi', $services ),
			'footer_company'  => array(
				'Company · HiaDigi',
				array(
					array( 'page' => $p( 'about-us' ), 'title' => 'About Us' ),
					array( 'page' => $p( 'our-portfolio' ), 'title' => 'Portfolio' ),
					array( 'page' => $p( 'flipbooks' ), 'title' => 'Flipbooks' ),
					array( 'page' => $p( 'faq' ), 'title' => 'FAQ' ),
					array( 'page' => $p( 'free-consultation' ), 'title' => 'Free Consultation' ),
					array( 'page' => $p( 'talk-with-us' ), 'title' => 'Talk With Us' ),
					array( 'page' => $p( 'contacts' ), 'title' => 'Contact Us' ),
				),
			),
			'footer_presence' => array(
				'Our presence · HiaDigi',
				array_map( static fn( $s ) => array( 'page' => $p( $s ) ), array( 'india', 'delhi', 'singapore', 'tampines', 'dubai', 'abu-dhabi', 'sharjah' ) ),
			),
			'footer_legal'    => array(
				'Legal · HiaDigi',
				array(
					array( 'page' => $p( 'privacy-policy' ) ),
					array( 'page' => $p( 'terms-condition' ) ),
					array( 'page' => $p( 'refund-cancellation-policy' ) ),
				),
			),
		);

		$locations = get_theme_mod( 'nav_menu_locations', array() );
		foreach ( $menus as $loc => $def ) {
			list( $name, $items ) = $def;
			$menu = wp_get_nav_menu_object( $name );
			if ( $menu ) {
				$log[] = "Menus: “{$name}” exists, left as is.";
			} else {
				$menu_id = wp_create_nav_menu( $name );
				if ( is_wp_error( $menu_id ) ) {
					continue;
				}
				self::add_items( $menu_id, $items, 0 );
				$menu  = wp_get_nav_menu_object( $menu_id );
				$log[] = "Menus: created “{$name}”.";
			}
			// WordPress carries the previous theme's menus over on activation, so a slot
			// holding a menu that is not one of ours ("… · HiaDigi") gets ours instead.
			$current = empty( $locations[ $loc ] ) ? null : wp_get_nav_menu_object( (int) $locations[ $loc ] );
			if ( ! $current || false === strpos( $current->name, '· HiaDigi' ) ) {
				$locations[ $loc ] = (int) $menu->term_id;
			}
		}
		set_theme_mod( 'nav_menu_locations', $locations );
		return $log;
	}

	private static function add_items( int $menu_id, array $items, int $parent ): void {
		foreach ( $items as $i => $it ) {
			if ( isset( $it['page'] ) && ! $it['page'] ) {
				continue; // Page not found on this site.
			}
			$args = array( 'menu-item-status' => 'publish', 'menu-item-parent-id' => $parent, 'menu-item-position' => $i + 1 );
			if ( ! empty( $it['page'] ) ) {
				$args += array( 'menu-item-type' => 'post_type', 'menu-item-object' => 'page', 'menu-item-object-id' => $it['page'] );
				if ( ! empty( $it['title'] ) ) {
					$args['menu-item-title'] = $it['title'];
				}
			} else {
				$url  = $it['url'];
				$args += array( 'menu-item-type' => 'custom', 'menu-item-title' => $it['title'], 'menu-item-url' => ( '/' === $url[0] ) ? home_url( $url ) : $url );
			}
			$id = wp_update_nav_menu_item( $menu_id, 0, $args );
			if ( ! is_wp_error( $id ) && ! empty( $it['children'] ) ) {
				self::add_items( $menu_id, $it['children'], (int) $id );
			}
		}
	}

	public static function step_layouts( array $only = array() ): array {
		if ( ! did_action( 'elementor/loaded' ) ) {
			return array( 'Layouts: Elementor is not active, skipped.' );
		}
		$log = array();
		$n   = 0;
		foreach ( hd_layouts() as $slug => $def ) {
			if ( $only && ! in_array( $slug, $only, true ) ) {
				continue;
			}
			$page = 'home' === $slug && get_option( 'page_on_front' ) ? get_post( (int) get_option( 'page_on_front' ) ) : get_page_by_path( $slug );
			if ( ! $page ) {
				$log[] = "Layouts: page “{$slug}” not found, skipped.";
				continue;
			}
			self::backup( $page->ID );
			$data = call_user_func( $def['build'], $def['data'] );
			if ( 'talk-with-us' === $slug ) {
				$data = self::keep_pro_form( $page->ID, $data );
			}
			self::write( $page->ID, $data, $def['header'] );
			++$n;
		}
		if ( class_exists( '\Elementor\Plugin' ) ) {
			\Elementor\Plugin::$instance->files_manager->clear_cache();
		}
		$log[] = "Layouts: wrote {$n} page(s). Previous content is saved and can be restored.";
		return $log;
	}

	/**
	 * If /talk-with-us/ used an Elementor Pro form and Pro is active, keep that form
	 * (same fields, same e-mail actions) instead of the Contact Form 7 booking form.
	 */
	private static function keep_pro_form( int $id, array $data ): array {
		if ( ! defined( 'ELEMENTOR_PRO_VERSION' ) ) {
			return $data;
		}
		$backup = get_post_meta( $id, self::BACKUP, true );
		$old    = is_array( $backup ) ? json_decode( (string) $backup['data'], true ) : null;
		$form   = $old ? self::find_widget( $old, 'form' ) : null;
		if ( ! $form ) {
			return $data;
		}
		$data[0]['elements'][0]['settings']['shortcode'] = '';
		array_splice(
			$data,
			1,
			0,
			array(
				array(
					'id'       => hd_eid(),
					'elType'   => 'container',
					'isInner'  => false,
					'settings' => array( 'content_width' => 'full', 'css_classes' => 'hd-proform' ),
					'elements' => array( $form ),
				),
			)
		);
		return $data;
	}

	private static function find_widget( array $els, string $type ): ?array {
		foreach ( $els as $el ) {
			if ( ( $el['widgetType'] ?? '' ) === $type ) {
				return $el;
			}
			if ( ! empty( $el['elements'] ) ) {
				$hit = self::find_widget( $el['elements'], $type );
				if ( $hit ) {
					return $hit;
				}
			}
		}
		return null;
	}

	private static function backup( int $id ): void {
		if ( metadata_exists( 'post', $id, self::BACKUP ) ) {
			return; // Keep the first (original) backup.
		}
		add_post_meta(
			$id,
			self::BACKUP,
			// add_post_meta() unslashes: without wp_slash() the escaped JSON would be corrupted.
			wp_slash( array(
				'data'          => (string) get_post_meta( $id, '_elementor_data', true ),
				'edit_mode'     => (string) get_post_meta( $id, '_elementor_edit_mode', true ),
				'page_settings' => get_post_meta( $id, '_elementor_page_settings', true ),
				'template'      => (string) get_post_meta( $id, '_wp_page_template', true ),
				'saved'         => gmdate( 'c' ),
			) ),
			true
		);
	}

	private static function write( int $id, array $data, string $header ): void {
		update_post_meta( $id, '_elementor_data', wp_slash( wp_json_encode( $data ) ) );
		update_post_meta( $id, '_elementor_edit_mode', 'builder' );
		update_post_meta( $id, '_elementor_template_type', 'wp-page' );
		if ( defined( 'ELEMENTOR_VERSION' ) ) {
			update_post_meta( $id, '_elementor_version', ELEMENTOR_VERSION );
		}
		$settings                    = get_post_meta( $id, '_elementor_page_settings', true );
		$settings                    = is_array( $settings ) ? $settings : array();
		$settings['hd_header_style'] = $header;
		update_post_meta( $id, '_elementor_page_settings', wp_slash( $settings ) );
		// The old theme's page templates do not exist in this theme.
		update_post_meta( $id, '_wp_page_template', 'default' );
		delete_post_meta( $id, '_elementor_css' );
		delete_post_meta( $id, '_elementor_element_cache' );
		delete_post_meta( $id, '_elementor_page_assets' );
	}

	public static function backed_up(): array {
		return get_posts( array( 'post_type' => 'page', 'post_status' => 'any', 'meta_key' => self::BACKUP, 'fields' => 'ids', 'numberposts' => -1 ) );
	}

	public static function restore(): array {
		$n = 0;
		foreach ( self::backed_up() as $id ) {
			$b = get_post_meta( $id, self::BACKUP, true );
			if ( ! is_array( $b ) ) {
				continue;
			}
			foreach ( array( 'data' => '_elementor_data', 'edit_mode' => '_elementor_edit_mode', 'page_settings' => '_elementor_page_settings', 'template' => '_wp_page_template' ) as $k => $meta ) {
				if ( '' === $b[ $k ] || null === $b[ $k ] ) {
					delete_post_meta( $id, $meta );
				} else {
					update_post_meta( $id, $meta, wp_slash( $b[ $k ] ) );
				}
			}
			delete_post_meta( $id, '_elementor_css' );
			delete_post_meta( $id, '_elementor_element_cache' );
			delete_post_meta( $id, self::BACKUP );
			++$n;
		}
		if ( class_exists( '\Elementor\Plugin' ) ) {
			\Elementor\Plugin::$instance->files_manager->clear_cache();
		}
		return array( "Restore: put back the previous content on {$n} page(s)." );
	}
}

if ( defined( 'WP_CLI' ) && WP_CLI ) {
	/**
	 * HiaDigi theme setup.
	 */
	class HD_Setup_CLI {
		/**
		 * Run setup steps.
		 *
		 * ## OPTIONS
		 * [--steps=<steps>]
		 * : Comma separated: customizer,forms,menus,layouts,images. Default: all.
		 * [--pages=<slugs>]
		 * : Only these page slugs (layouts step).
		 */
		public function setup( $args, $assoc ) {
			$steps = isset( $assoc['steps'] ) ? array_map( 'trim', explode( ',', $assoc['steps'] ) ) : array_keys( HD_Setup::steps() );
			$pages = isset( $assoc['pages'] ) ? array_map( 'trim', explode( ',', $assoc['pages'] ) ) : array();
			foreach ( HD_Setup::run( $steps, $pages ) as $line ) {
				WP_CLI::log( $line );
			}
			WP_CLI::success( 'Done.' );
		}

		/**
		 * Put the saved Elementor content back on every page that has a backup.
		 */
		public function restore() {
			foreach ( HD_Setup::restore() as $line ) {
				WP_CLI::log( $line );
			}
		}
	}
}

HD_Setup::init();
