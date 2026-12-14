<?php
/**
 * WB-1429: Drive Assure home page - the Gas row reads $245 avg. fuel spend / yr, not $2,450.
 *
 * The home page body lives in the database and has been edited since the WB-1311 swap
 * (WB-1413 added "How it ships"), so the body is not replaced with content/swap/home.html.
 * One time, only the Gas figure is changed, and only where it is still exactly as shipped:
 * one "$2,450" right above the "avg. fuel spend / yr" label. Anything else is skipped and
 * logged, to fix by hand. wp_update_post keeps a revision, so Pages > Revisions undoes it.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** The Gas figure as shipped; group 1 is the label below it, kept as it is. */
const DRIVE_ASSURE_WB1429_GAS = '~>\$2,450(</div>\s*<div[^>]*>avg\. fuel spend / yr</div>)~';

/** Apply the change. Returns report lines and a failed flag; $dry_run only reports. */
function drive_assure_wb1429_update( $dry_run = false ) {
	$page = drive_assure_dev_front_page();
	if ( ! $page ) {
		return array( 'lines' => array( 'ok home: no Home page yet - the content swap writes it from home.html, which says $245' ), 'failed' => false );
	}
	$content = (string) $page->post_content;
	$found   = preg_match_all( DRIVE_ASSURE_WB1429_GAS, $content );
	if ( 0 === $found ) {
		$line = false !== strpos( $content, '>$245</div>' )
			? "ok home (page {$page->ID}): up to date"
			: "skip home (page {$page->ID}): Gas figure edited since it shipped - check it by hand";
		return array( 'lines' => array( $line ), 'failed' => false );
	}
	if ( 1 !== $found ) {
		return array( 'lines' => array( "skip home (page {$page->ID}): {$found} Gas figures, expected one - update it by hand" ), 'failed' => false );
	}
	if ( $dry_run ) {
		return array( 'lines' => array( "would change home (page {$page->ID}): Gas \$2,450 -> \$245" ), 'failed' => false );
	}
	$body = preg_replace_callback(
		DRIVE_ASSURE_WB1429_GAS,
		function ( $m ) {
			return '>$245' . $m[1];
		},
		$content
	);
	// The body is the theme's own markup; on a visitor's request KSES would strip its inline
	// styles and form fields, so it is switched off for this one save (as in WB-1318).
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
	return array( 'lines' => array( "changed home (page {$page->ID}): Gas \$2,450 -> \$245 (revision kept)" ), 'failed' => false );
}

/**
 * Runs once on a web request's init, after the swap (40) and WB-1413 (41). Not under WP-CLI,
 * so `--dry-run` reports before anything changes. No claim: a second run finds nothing left
 * to change, so two first requests at once cost at most one extra, identical revision. A
 * failed save leaves the option unset, and the next request tries again.
 *
 * WB-1413 also edits the Home body (reads it, adds "How it ships", saves). A request still in
 * that could save the body it read before this change and put $2,450 back after the option
 * is set, so this waits until WB-1413 has finished - usually earlier on the same request.
 */
function drive_assure_wb1429_once() {
	if ( defined( 'WP_CLI' ) && WP_CLI ) {
		return;
	}
	if ( get_option( 'drive_assure_wb1429' ) ) {
		return;
	}
	$wb1413 = (string) get_option( 'drive_assure_developer_wb1413', '' );
	if ( '' === $wb1413 || 0 === strpos( $wb1413, 'running:' ) ) {
		return;
	}
	$result = drive_assure_wb1429_update();
	foreach ( $result['lines'] as $line ) {
		error_log( '[drive-assure] WB-1429 gas figure: ' . $line );
	}
	if ( ! $result['failed'] ) {
		update_option( 'drive_assure_wb1429', gmdate( 'c' ), false );
	}
}
add_action( 'init', 'drive_assure_wb1429_once', 42 );

if ( defined( 'WP_CLI' ) && WP_CLI ) {
	WP_CLI::add_command(
		'drive_assure wb1429-update',
		function ( $args, $assoc ) {
			$dry    = ! empty( $assoc['dry-run'] );
			$result = drive_assure_wb1429_update( $dry );
			foreach ( $result['lines'] as $line ) {
				WP_CLI::log( $line );
			}
			if ( ! $dry && ! $result['failed'] ) {
				update_option( 'drive_assure_wb1429', gmdate( 'c' ), false );
			}
			$result['failed'] ? WP_CLI::error( 'The home page could not be saved.' ) : WP_CLI::success( 'Done.' );
		},
		array( 'shortdesc' => 'Change the Home page Gas figure from $2,450 to $245 (WB-1429). --dry-run only reports.' )
	);
}
