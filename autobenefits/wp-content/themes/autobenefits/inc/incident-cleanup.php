<?php
/**
 * WB-1310 cleanup. On Oct 17 the AutoBenefits service ran the WayAdvantage image (a Docker
 * image name collision), and WayAdvantage's start-up published its own Cookies, Privacy,
 * Terms and Embedded API pages into this database. They are WayAdvantage's legal text under
 * the AutoBenefits header, and nothing on this site links to them.
 *
 * One time, this moves them to the Trash (recoverable from Pages > Trash). A page is only
 * touched if it still has the exact timestamp the incident gave it, so a page someone has
 * since edited - or a real AutoBenefits page that reuses a slug - is left alone and logged.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Slugs WayAdvantage created, and the post_modified_gmt every one of them was given. */
function autobenefits_wb1310_stray_pages() {
	return array(
		'slugs'    => array( 'cookies', 'privacy', 'terms', 'embedded-api' ),
		'modified' => '2026-10-17 17:00:38',
	);
}

/**
 * Trash the stray pages. Returns report lines. $dry_run only reports.
 */
function autobenefits_wb1310_cleanup( $dry_run = false ) {
	$spec   = autobenefits_wb1310_stray_pages();
	$report = array();
	$failed = false;

	foreach ( $spec['slugs'] as $slug ) {
		$page = get_page_by_path( $slug, OBJECT, 'page' );
		if ( ! $page ) {
			$report[] = "ok {$slug}: not present";
			continue;
		}
		if ( $page->post_modified_gmt !== $spec['modified'] ) {
			$report[] = "skip {$slug} (page {$page->ID}): modified {$page->post_modified_gmt}, not the incident's {$spec['modified']} - left alone";
			continue;
		}
		if ( $dry_run ) {
			$report[] = "would trash {$slug} (page {$page->ID})";
			continue;
		}
		if ( wp_trash_post( $page->ID ) ) {
			$report[] = "trashed {$slug} (page {$page->ID})";
		} else {
			$failed   = true;
			$report[] = "FAILED {$slug} (page {$page->ID})";
		}
	}
	return array( 'lines' => $report, 'failed' => $failed );
}

/** Runs once on init. Claims the run first; releases it if a page failed, so it retries. */
function autobenefits_wb1310_cleanup_once() {
	if ( get_option( 'autobenefits_wb1310_cleanup' ) ) {
		return;
	}
	if ( ! add_option( 'autobenefits_wb1310_cleanup', 'running', '', false ) ) {
		return;
	}
	$result = autobenefits_wb1310_cleanup();
	foreach ( $result['lines'] as $line ) {
		error_log( '[autobenefits] WB-1310 cleanup: ' . $line );
	}
	if ( $result['failed'] ) {
		delete_option( 'autobenefits_wb1310_cleanup' );
		return;
	}
	update_option( 'autobenefits_wb1310_cleanup', gmdate( 'c' ), false );
}
add_action( 'init', 'autobenefits_wb1310_cleanup_once', 45 );

if ( defined( 'WP_CLI' ) && WP_CLI ) {
	WP_CLI::add_command(
		'autobenefits wb1310-cleanup',
		function ( $args, $assoc ) {
			$result = autobenefits_wb1310_cleanup( ! empty( $assoc['dry-run'] ) );
			foreach ( $result['lines'] as $line ) {
				WP_CLI::log( $line );
			}
			$result['failed'] ? WP_CLI::error( 'Some pages could not be trashed.' ) : WP_CLI::success( 'Done.' );
		},
		array( 'shortdesc' => 'Trash the WayAdvantage pages the Oct 17 incident published here. --dry-run only reports.' )
	);
}
