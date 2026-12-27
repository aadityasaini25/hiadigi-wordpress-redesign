<?php
/**
 * LOCAL ONLY. Mirrors the live hiadigi.com content into the local WordPress so the
 * redesign can be built and tested against real data. Never run on production
 * (production already has this content).
 *
 * Usage: bin/wp eval-file migration/import_local.php
 *
 * Keeps live post IDs (import_id) and upload paths so URLs and references match.
 * Safe to re-run: existing items are updated, not duplicated.
 */

if ( ! defined( 'WP_CLI' ) ) {
	exit( "Run with WP-CLI.\n" );
}
if ( false === strpos( home_url(), 'localhost' ) ) {
	WP_CLI::error( 'Refusing to run: this script is for the local copy only.' );
}

require_once ABSPATH . 'wp-admin/includes/image.php';
require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/media.php';

$root = dirname( __DIR__ );
$src  = $root . '/migration/source/';
$json = static function ( $f ) use ( $src ) {
	return json_decode( file_get_contents( $src . $f ), true );
};

/* ---------- Site settings ---------- */
update_option( 'blogname', 'HiaDigi' );
update_option( 'blogdescription', 'Digital marketing agency' );
update_option( 'permalink_structure', '/%postname%/' );
update_option( 'timezone_string', 'Asia/Kolkata' );
update_option( 'blog_public', 0 ); // local copy: never indexable.

/* ---------- Media: register every original upload in place ---------- */
$uploads = wp_get_upload_dir();
$base    = trailingslashit( $uploads['basedir'] );
$by_file = array();
$it      = new RecursiveIteratorIterator( new RecursiveDirectoryIterator( $base, FilesystemIterator::SKIP_DOTS ) );
foreach ( $it as $f ) {
	$rel = str_replace( $base, '', $f->getPathname() );
	if ( ! preg_match( '#^\d{4}/\d{2}/[^/]+\.(jpe?g|png|webp|gif)$#i', $rel ) || preg_match( '/-\d+x\d+\.\w+$/', $rel ) ) {
		continue;
	}
	$found = get_posts( array( 'post_type' => 'attachment', 'post_status' => 'inherit', 'meta_key' => '_wp_attached_file', 'meta_value' => $rel, 'fields' => 'ids', 'numberposts' => 1 ) );
	if ( $found ) {
		$by_file[ $rel ] = $found[0];
		continue;
	}
	$type = wp_check_filetype( $rel );
	$id   = wp_insert_attachment(
		array(
			'post_mime_type' => $type['type'],
			'post_title'     => preg_replace( '/\.\w+$/', '', basename( $rel ) ),
			'post_status'    => 'inherit',
			'guid'           => $uploads['baseurl'] . '/' . $rel,
		),
		$base . $rel
	);
	if ( $id && ! is_wp_error( $id ) ) {
		wp_update_attachment_metadata( $id, wp_generate_attachment_metadata( $id, $base . $rel ) );
		$by_file[ $rel ] = $id;
	}
}
WP_CLI::log( 'Media registered: ' . count( $by_file ) );

/* ---------- Pages ---------- */
$inventory = array();
foreach ( $json( 'inventory.json' )['pages'] as $row ) {
	$inventory[ untrailingslashit( $row['url'] ) ] = $row;
}
$converted = array();
foreach ( json_decode( file_get_contents( $root . '/hiadigi-theme/setup/content/pages.json' ), true ) as $c ) {
	$converted[ $c['slug'] ] = $c;
}

$upsert = static function ( array $args ) {
	$existing = get_post( $args['import_id'] );
	if ( $existing && $existing->post_type === $args['post_type'] ) {
		$args['ID'] = $existing->ID;
		unset( $args['import_id'] );
		return wp_update_post( $args, true );
	}
	return wp_insert_post( $args, true );
};

foreach ( $json( 'api_pages.json' ) as $p ) {
	$slug = $p['slug'];
	$body = '';
	if ( isset( $converted[ $slug ] ) ) {
		foreach ( $converted[ $slug ]['sections'] as $s ) {
			$body .= ( $s['heading'] ? '<h2>' . esc_html( $s['heading'] ) . '</h2>' : '' ) . $s['html'];
		}
	}
	$id = $upsert(
		array(
			'import_id'    => (int) $p['id'],
			'post_type'    => 'page',
			'post_status'  => 'publish',
			'post_name'    => $slug,
			'post_title'   => html_entity_decode( $p['title']['rendered'], ENT_QUOTES ),
			'post_content' => $body,
			'menu_order'   => (int) $p['menu_order'],
		)
	);
	if ( is_wp_error( $id ) ) {
		WP_CLI::warning( "$slug: " . $id->get_error_message() );
		continue;
	}
	$url = untrailingslashit( 'home' === $slug ? 'https://hiadigi.com' : 'https://hiadigi.com/' . $slug );
	$seo = $inventory[ $url ] ?? null;
	if ( $seo ) {
		// Store the live titles/descriptions verbatim (Yoast fields), as production has them.
		if ( ! empty( $seo['title'] ) ) {
			update_post_meta( $id, '_yoast_wpseo_title', $seo['title'] );
		}
		if ( ! empty( $seo['description'] ) ) {
			update_post_meta( $id, '_yoast_wpseo_metadesc', $seo['description'] );
		}
	}
}
// Attachments registered above may hold a page's slug (e.g. Search-Engine-Optimization.png).
foreach ( $json( 'api_pages.json' ) as $p ) {
	$page = get_post( (int) $p['id'] );
	if ( $page && $page->post_name !== $p['slug'] ) {
		foreach ( get_posts( array( 'post_type' => 'attachment', 'post_status' => 'inherit', 'name' => $p['slug'], 'numberposts' => -1 ) ) as $clash ) {
			wp_update_post( array( 'ID' => $clash->ID, 'post_name' => $p['slug'] . '-image' ) );
		}
		wp_update_post( array( 'ID' => $page->ID, 'post_name' => $p['slug'] ) );
		WP_CLI::log( 'Fixed slug: ' . $p['slug'] );
	}
}
update_option( 'show_on_front', 'page' );
update_option( 'page_on_front', 5002 );
wp_delete_post( 2, true ); // "Sample page".
wp_delete_post( 1, true ); // "Hello world".
WP_CLI::log( 'Pages imported.' );

/* ---------- Portfolio groups + projects ---------- */
$term_map = array();
foreach ( $json( 'api_pgroup.json' ) as $g ) {
	$t = term_exists( $g['slug'], 'cpt_portfolio_group' );
	if ( ! $t ) {
		$t = wp_insert_term( html_entity_decode( $g['name'] ), 'cpt_portfolio_group', array( 'slug' => $g['slug'] ) );
	}
	if ( ! is_wp_error( $t ) ) {
		$term_map[ $g['id'] ] = (int) $t['term_id'];
	}
}
foreach ( $json( 'api_portfolio_full.json' ) as $i => $p ) {
	$id = $upsert(
		array(
			'import_id'    => (int) $p['id'],
			'post_type'    => 'cpt_portfolio',
			'post_status'  => 'publish',
			'post_name'    => $p['slug'],
			'post_title'   => html_entity_decode( $p['title']['rendered'], ENT_QUOTES ),
			'post_content' => $p['content']['rendered'],
			'post_excerpt' => wp_strip_all_tags( $p['excerpt']['rendered'] ),
			'post_date'    => str_replace( 'T', ' ', $p['date'] ),
			'menu_order'   => $i,
		)
	);
	if ( is_wp_error( $id ) ) {
		continue;
	}
	wp_set_object_terms( $id, array_values( array_filter( array_map( static fn( $t ) => $term_map[ $t ] ?? 0, $p['cpt_portfolio_group'] ) ) ), 'cpt_portfolio_group' );
	foreach ( array( '_links_to', '_links_to_target' ) as $k ) {
		if ( isset( $p['meta'][ $k ] ) && '' !== $p['meta'][ $k ] ) {
			update_post_meta( $id, $k, $p['meta'][ $k ] );
		}
	}
	$file = $p['_embedded']['wp:featuredmedia'][0]['media_details']['file'] ?? '';
	if ( $file && isset( $by_file[ $file ] ) ) {
		set_post_thumbnail( $id, $by_file[ $file ] );
	}
}
WP_CLI::log( 'Portfolio imported.' );

/* ---------- Testimonials ---------- */
foreach ( $json( 'api_cpt_testimonials.json' ) as $i => $t ) {
	$upsert(
		array(
			'import_id'    => (int) $t['id'],
			'post_type'    => 'cpt_testimonials',
			'post_status'  => 'publish',
			'post_title'   => html_entity_decode( $t['title']['rendered'], ENT_QUOTES ),
			'post_content' => trim( $t['content']['rendered'] ),
			'menu_order'   => $i,
		)
	);
}
WP_CLI::log( 'Testimonials imported.' );

/* ---------- Logo ---------- */
if ( isset( $by_file['2021/09/logo.png'] ) ) {
	set_theme_mod( 'custom_logo', $by_file['2021/09/logo.png'] );
}
WP_CLI::success( 'Local import complete.' );
