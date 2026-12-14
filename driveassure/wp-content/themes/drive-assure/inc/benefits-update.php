<?php
/**
 * WB-1318: Drive Assure home page - EV charging becomes "Access to EV charging locations"
 * (no spend figure), three more protection items, and a new Mileage & tax section.
 *
 * The home page body lives in the database (written by the WB-1311 content swap from
 * content/swap/home.html). One time, this replaces it with the updated file - but only if
 * the page is still exactly what the swap wrote, so an edit someone made in WordPress is
 * never overwritten; that case is skipped and logged. wp_update_post keeps a revision.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** md5 of the trimmed home page body the WB-1311 swap wrote (live until WB-1318). */
const DRIVE_ASSURE_WB1318_PREVIOUS_MD5 = '4ef5a240e6dac77f8c4e2f9200e32006';

/**
 * Apply the update. Returns report lines and a failed flag. $force replaces the body even
 * if it has been edited since the swap; $dry_run only reports.
 */
function drive_assure_wb1318_update( $force = false, $dry_run = false ) {
	$page = drive_assure_swap_page( 'home' );
	$body = drive_assure_swap_content( 'home' );
	if ( ! $page || '' === $body ) {
		return array( 'lines' => array( 'wait home: page or content file missing - will retry' ), 'failed' => false, 'retry' => true );
	}
	$current = trim( $page->post_content );
	if ( trim( $body ) === $current ) {
		return array( 'lines' => array( 'ok home: up to date' ), 'failed' => false );
	}
	if ( ! $force && md5( $current ) !== DRIVE_ASSURE_WB1318_PREVIOUS_MD5 ) {
		return array( 'lines' => array( "skip home (page {$page->ID}): edited since the WB-1311 swap - update it by hand or use --force" ), 'failed' => false );
	}
	if ( $dry_run ) {
		return array( 'lines' => array( "would update home (page {$page->ID})" ), 'failed' => false );
	}
	// The body is our own reviewed file, not user input. On a web request with no logged-in
	// user, WordPress's KSES filter would strip its form fields, ids and inline styles (it
	// breaks the HubSpot form), so it is switched off for this one save and restored after.
	$kses = false !== has_filter( 'content_save_pre', 'wp_filter_post_kses' );
	if ( $kses ) {
		kses_remove_filters();
	}
	$saved = wp_update_post( wp_slash( array( 'ID' => $page->ID, 'post_content' => $body ) ), true );
	if ( $kses ) {
		kses_init_filters();
	}
	if ( is_wp_error( $saved ) || ! $saved ) {
		return array( 'lines' => array( 'FAILED home: ' . ( is_wp_error( $saved ) ? $saved->get_error_message() : 'unknown error' ) ), 'failed' => true );
	}
	return array( 'lines' => array( "updated home (page {$page->ID})" ), 'failed' => false );
}

/**
 * Runs once on a web request's init, after the swap (40). Not under WP-CLI: WP-CLI fires init
 * before its commands, so running here would make `wp drive_assure wb1318-update --dry-run`
 * change the page before it reports - the command does the work there instead.
 *
 * The run is claimed with a timestamp first. A claim older than ten minutes means the request
 * that took it died, so it is taken over. A failure releases the claim; a missing page or
 * content file releases it and waits an hour before trying again.
 */
function drive_assure_wb1318_once() {
	if ( defined( 'WP_CLI' ) && WP_CLI ) {
		return;
	}
	if ( get_transient( 'drive_assure_wb1318_wait' ) ) {
		return;
	}
	$state = (string) get_option( 'drive_assure_wb1318', '' );
	if ( '' !== $state ) {
		if ( 0 !== strpos( $state, 'running:' ) || time() - (int) substr( $state, 8 ) < 600 ) {
			return;
		}
		delete_option( 'drive_assure_wb1318' );
	}
	if ( ! add_option( 'drive_assure_wb1318', 'running:' . time(), '', false ) ) {
		return;
	}
	$result = drive_assure_wb1318_update();
	foreach ( $result['lines'] as $line ) {
		error_log( '[drive-assure] WB-1318 home update: ' . $line );
	}
	if ( $result['failed'] || ! empty( $result['retry'] ) ) {
		delete_option( 'drive_assure_wb1318' );
		if ( ! empty( $result['retry'] ) ) {
			set_transient( 'drive_assure_wb1318_wait', 1, HOUR_IN_SECONDS );
		}
		return;
	}
	update_option( 'drive_assure_wb1318', gmdate( 'c' ), false );
}
add_action( 'init', 'drive_assure_wb1318_once', 41 );

if ( defined( 'WP_CLI' ) && WP_CLI ) {
	WP_CLI::add_command(
		'drive_assure wb1318-update',
		function ( $args, $assoc ) {
			$result = drive_assure_wb1318_update( ! empty( $assoc['force'] ), ! empty( $assoc['dry-run'] ) );
			foreach ( $result['lines'] as $line ) {
				WP_CLI::log( $line );
			}
			if ( empty( $assoc['dry-run'] ) && ! $result['failed'] && empty( $result['retry'] ) ) {
				update_option( 'drive_assure_wb1318', gmdate( 'c' ), false );
			}
			$result['failed'] ? WP_CLI::error( 'The home page could not be saved.' ) : WP_CLI::success( 'Done.' );
		},
		array( 'shortdesc' => 'Apply the WB-1318 home page update. --force replaces an edited page, --dry-run only reports.' )
	);
}
