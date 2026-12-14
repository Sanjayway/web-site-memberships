<?php
/**
 * Drive Assure <-> AutoBenefits content swap (WB-1311), this site's half.
 *
 * The Home, Partners and Company page bodies live in the database, so the new content
 * (content/swap/*.html, recoloured to this site's palette) is applied ONCE on the first
 * request after deploy:
 *
 * - a page is replaced only if it is unchanged since the snapshot the files were made
 *   from (its last-modified time below); an edited page is skipped and logged.
 *   wp_update_post() keeps a revision, so Pages > Revisions undoes it.
 * - menus that WB-1308 created and nobody has edited since are rebuilt with the links
 *   that follow the new content; edited menus are left alone and logged.
 * - the Resources page starter copy follows the content too, if still untouched.
 *
 * Staging has other timestamps: `wp autobenefits content-swap --force` applies it anyway,
 * `--dry-run` reports only. Legal pages are not part of the swap.
 *
 * @package autobenefits
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Last-modified time of each page in the snapshot the swap files were made from. */
function autobenefits_swap_snapshot() {
	return array(
		'home' => '2026-08-19 18:23:47',
		'partners' => '2026-08-19 18:30:13',
		'company' => '2026-08-19 18:26:31',
	);
}

/** The menus WB-1308 seeded (label, link, new tab) - to tell an untouched menu from an edited one. */
function autobenefits_swap_old_menus() {
	return array(
		'header_home' => array(
			array( 'Benefits', '#benefits', false ),
			array( 'Protection', '#protective', false ),
			array( 'Why it works', '#outcomes', false ),
			array( 'Who it\'s for', '/partners/#institutions', false ),
			array( 'Resources', '@resources', false ),
			array( 'About', '#about', false ),
		),
		'header_partners' => array(
			array( 'Benefits', '/#benefits', false ),
			array( 'Protection', '/#protective', false ),
			array( 'Who it\'s for', '#institutions', false ),
			array( 'Case studies', '#cases', false ),
			array( 'Resources', '@resources', false ),
			array( 'Company', '/company/#newsroom', false ),
		),
		'header_company' => array(
			array( 'Benefits', '/#benefits', false ),
			array( 'Protection', '/#protective', false ),
			array( 'Who it\'s for', '/partners/#institutions', false ),
			array( 'Newsroom', '#newsroom', false ),
			array( 'Careers', '#careers', false ),
			array( 'Resources', '@resources', false ),
		),
		'header_legal' => array(
			array( 'Resources', '@resources', false ),
			array( 'Trust Portal', '#security', false ),
		),
		'footer_company' => array(
			array( 'About AutoBenefits', '#about', false ),
			array( 'Careers', '/company/#careers', false ),
			array( 'Newsroom', '/company/#newsroom', false ),
			array( 'Resources', '@resources', false ),
			array( 'Contact', '/company/#contact', false ),
			array( 'Book a demo', '#demo', false ),
		),
		'header_resources' => array(
			array( 'Benefits', '/#benefits', false ),
			array( 'Protection', '/#protective', false ),
			array( 'Who it\'s for', '/partners/#institutions', false ),
			array( 'Resources', '@resources', false ),
			array( 'About', '/#about', false ),
		),
		'footer_inner' => array(
			array( 'Partners', '/partners/#institutions', false ),
			array( 'Newsroom', '/company/#newsroom', false ),
			array( 'Careers', '/company/#careers', false ),
			array( 'Resources', '@resources', false ),
			array( 'Privacy', '/legal/#privacy', false ),
			array( 'Legal', '/legal/#terms', false ),
			array( 'Trust Portal', '/legal/#security', false ),
		),
	);
}

/** The Resources page starter copy before the swap. */
function autobenefits_swap_old_starter() {
	return array(
		'eyebrow' => 'Resources',
		'heading' => 'Insights for banks, credit unions and VSC providers',
		'body' => 'Blogs, case studies and white papers on car-service cashback, protective benefits and member engagement.',
		'all_label' => 'All resources',
		'featured_label' => 'Featured',
		'per_page' => '9',
		'empty' => 'Nothing here yet - check back soon.',
		'back_label' => 'All resources',
		'related_title' => 'Related resources',
		'cta_heading' => 'See AutoBenefits in action',
		'cta_body' => 'Book a demo to see how cashback and protective benefits fit your members.',
		'cta_label' => 'Book a demo',
		'cta_url' => '/#demo',
	);
}

/** The page each content file replaces. */
function autobenefits_swap_page( $key ) {
	if ( 'home' === $key ) {
		$page = get_page_by_path( 'home' );
		if ( ! $page && get_option( 'page_on_front' ) ) {
			$page = get_post( (int) get_option( 'page_on_front' ) );
		}
		return $page;
	}
	$found = get_pages( array( 'meta_key' => '_wp_page_template', 'meta_value' => 'page-' . $key . '.php', 'number' => 1, 'post_status' => 'publish,draft,private' ) );
	return $found ? $found[0] : null;
}

/** A menu item as "label|link" ("@resources" for the Resources page item), for comparing menus. */
function autobenefits_swap_menu_key( $item ) {
	$link = 'post_type' === $item->type ? '@resources' : untrailingslashit( (string) $item->url );
	return $item->title . '|' . $link;
}

/** The same key for seed rows: array( label, href, new tab ). */
function autobenefits_swap_rows_key( $rows ) {
	return array_map(
		function ( $row ) {
			return $row[0] . '|' . ( '@resources' === $row[1] ? '@resources' : untrailingslashit( autobenefits_menu_url( $row[1] ) ) );
		},
		$rows
	);
}

/** The swapped body for one page, with theme asset paths pointed at this install. */
function autobenefits_swap_content( $key ) {
	$path = get_template_directory() . '/content/swap/' . $key . '.html';
	if ( ! is_readable( $path ) ) {
		return '';
	}
	return str_replace( '%%THEME%%', untrailingslashit( get_template_directory_uri() ), (string) file_get_contents( $path ) );
}

/**
 * Apply the swap. Returns a list of report lines. $force skips the snapshot check.
 */
function autobenefits_content_swap( $force = false, $dry_run = false ) {
	$report = array();
	$failed = false;

	foreach ( autobenefits_swap_snapshot() as $key => $modified ) {
		$page = autobenefits_swap_page( $key );
		$body = autobenefits_swap_content( $key );
		if ( ! $page || '' === $body ) {
			$report[] = "skip {$key}: page or content file missing";
			continue;
		}
		if ( trim( $page->post_content ) === trim( $body ) ) {
			$report[] = "ok {$key}: up to date";
			continue;
		}
		if ( ! $force && $page->post_modified !== $modified ) {
			$report[] = "skip {$key}: edited since the snapshot ({$page->post_modified}, expected {$modified}) - update it by hand or use --force";
			continue;
		}
		$report[] = ( $dry_run ? 'would replace ' : 'replace ' ) . $key . ' (page ' . $page->ID . ')';
		if ( $dry_run ) {
			continue;
		}
		$update = array( 'ID' => $page->ID, 'post_content' => $body );
		if ( 'partners' === $key ) {
			$update['post_title'] = 'Partners';
		}
		$saved = wp_update_post( wp_slash( $update ), true );
		if ( is_wp_error( $saved ) || ! $saved ) {
			$failed   = true;
			$report[] = "FAILED {$key}: " . ( is_wp_error( $saved ) ? $saved->get_error_message() : 'unknown error' );
		}
	}

	// Menus WB-1308 created: rebuild the untouched ones with the links that follow the content.
	$locations = get_nav_menu_locations();
	$seed      = function_exists( 'autobenefits_menu_seed' ) ? autobenefits_menu_seed() : array();
	foreach ( autobenefits_swap_old_menus() as $location => $old_rows ) {
		if ( empty( $locations[ $location ] ) || empty( $seed[ $location ] ) ) {
			continue; // Not seeded yet: the WB-1308 seed will use the new links.
		}
		$items = (array) wp_get_nav_menu_items( $locations[ $location ] );
		$now   = array_map( 'autobenefits_swap_menu_key', $items );
		if ( $now === autobenefits_swap_rows_key( $seed[ $location ] ) ) {
			continue; // Already the new menu.
		}
		if ( $now !== autobenefits_swap_rows_key( $old_rows ) ) {
			$report[] = "skip menu {$location}: edited since it was created - review it in Appearance > Menus";
			continue;
		}
		$report[] = ( $dry_run ? 'would rebuild' : 'rebuild' ) . " menu {$location}";
		if ( $dry_run ) {
			continue;
		}
		foreach ( $items as $item ) {
			wp_delete_post( $item->ID, true );
		}
		$page_id = autobenefits_resources_setup();
		foreach ( $seed[ $location ] as $position => $row ) {
			$args = array( 'menu-item-title' => $row[0], 'menu-item-status' => 'publish', 'menu-item-position' => $position + 1 );
			if ( '@resources' === $row[1] ) {
				if ( ! $page_id ) {
					continue;
				}
				$args += array( 'menu-item-object' => 'page', 'menu-item-object-id' => $page_id, 'menu-item-type' => 'post_type' );
			} else {
				$args += array( 'menu-item-url' => autobenefits_menu_url( $row[1] ), 'menu-item-type' => 'custom', 'menu-item-target' => empty( $row[2] ) ? '' : '_blank' );
			}
			wp_update_nav_menu_item( $locations[ $location ], 0, $args );
		}
	}

	// Resources page starter copy, where nobody has changed it.
	$rs_page = get_posts( array( 'post_type' => 'page', 'post_status' => array( 'publish', 'draft', 'private' ), 'meta_key' => '_wp_page_template', 'meta_value' => 'page-resources.php', 'numberposts' => 1, 'fields' => 'ids' ) );
	if ( $rs_page ) {
		$new_starter = array(
			'eyebrow' => 'Resources',
			'heading' => 'Insights for VSC providers, warranty groups and dealers',
			'body' => 'Blogs, case studies and white papers on roadside replacement, member benefits and dealer retention.',
			'all_label' => 'All resources',
			'featured_label' => 'Featured',
			'per_page' => '9',
			'empty' => 'Nothing here yet - check back soon.',
			'back_label' => 'All resources',
			'related_title' => 'Related resources',
			'cta_heading' => 'See AutoBenefits in action',
			'cta_body' => 'Book a demo to see how roadside replacement and member benefits fit your program.',
			'cta_label' => 'Book a demo',
			'cta_url' => '/#demo',
		);
		foreach ( autobenefits_swap_old_starter() as $field => $old_value ) {
			$current = (string) get_post_meta( $rs_page[0], 'autobenefits_rs_' . $field, true );
			if ( $current === $old_value && isset( $new_starter[ $field ] ) && $new_starter[ $field ] !== $old_value ) {
				$report[] = ( $dry_run ? 'would update' : 'update' ) . " Resources page field {$field}";
				if ( ! $dry_run ) {
					update_post_meta( $rs_page[0], 'autobenefits_rs_' . $field, $new_starter[ $field ] );
				}
			}
		}
	}

	return array( 'lines' => $report, 'failed' => $failed );
}

/** One-time run on the first request after deploy. Released for a retry if a save fails. */
function autobenefits_content_swap_wb1311() {
	if ( get_option( 'autobenefits_content_swap_wb1311' ) ) {
		return;
	}
	if ( ! add_option( 'autobenefits_content_swap_wb1311', gmdate( 'c' ), '', false ) ) {
		return;
	}
	$result = autobenefits_content_swap();
	foreach ( $result['lines'] as $line ) {
		error_log( '[autobenefits] WB-1311 content swap: ' . $line );
	}
	if ( $result['failed'] ) {
		delete_option( 'autobenefits_content_swap_wb1311' );
	}
}
add_action( 'init', 'autobenefits_content_swap_wb1311', 40 );

if ( defined( 'WP_CLI' ) && WP_CLI ) {
	WP_CLI::add_command(
		'autobenefits content-swap',
		function ( $args, $assoc ) {
			$result = autobenefits_content_swap( ! empty( $assoc['force'] ), ! empty( $assoc['dry-run'] ) );
			foreach ( $result['lines'] as $line ) {
				WP_CLI::log( $line );
			}
			if ( empty( $assoc['dry-run'] ) && ! $result['failed'] ) {
				update_option( 'autobenefits_content_swap_wb1311', gmdate( 'c' ), false );
			}
			$result['failed'] ? WP_CLI::error( 'Some pages failed to save.' ) : WP_CLI::success( 'Done.' );
		},
		array( 'shortdesc' => 'Apply the WB-1311 content swap. --force skips the snapshot check, --dry-run only reports.' )
	)
	;
}
