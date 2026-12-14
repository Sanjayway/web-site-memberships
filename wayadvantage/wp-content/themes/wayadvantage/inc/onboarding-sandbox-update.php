<?php
/**
 * WB-1412: the Memberships Onboarding page drops its Sandbox server.
 *
 * The page was created from data/ before the public docs went Production-only (partners get
 * the Sandbox address with their credentials), so its stored spec still lists the staging
 * server and its guide still has the old step 3. Edits saved in wp-admin are not reaching
 * visitors (an ops issue), but a deploy does, so this runs once after one. Only what is still
 * exactly as shipped is changed: the staging server in the "OpenAPI spec" field, step 3's
 * wording and the paragraph after the list. Anything else is skipped and logged, to fix by
 * hand. The body keeps a revision (Pages > Revisions undoes it); the spec field has none, so
 * undoing that means adding the Sandbox server back in the field.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const WA_WB1412_PAGE     = 'developer/memberships/onboarding';
const WA_WB1412_HOST     = 'staging.way.com';
const WA_WB1412_STEP_OLD = 'The Way team generates Basic Auth credentials and shares them with the partner.</li>';
const WA_WB1412_STEP_NEW = 'The Way team generates Basic Auth credentials and shares them with the partner, together with the Sandbox address.</li>';
const WA_WB1412_NOTE     = '<p>The examples on this page use the Production address. While you test, use the Sandbox address you received in its place.</p>';

/** Apply the change. Returns report lines and a failed flag; $dry_run only reports. */
function wa_wb1412_sandbox_update( $dry_run = false ) {
	$id = wa_dev_sync_find( WA_WB1412_PAGE );
	if ( ! $id ) {
		return array( 'lines' => array( 'ok onboarding: no page yet - Create drafts writes it from data/, which has no Sandbox server' ), 'failed' => false );
	}
	$lines  = array();
	$failed = false;

	// The spec: drop the staging server and keep the rest as stored, decoded as objects so an
	// empty {} stays {}.
	$raw  = trim( (string) get_post_meta( $id, 'wa_api_spec', true ) );
	$spec = '' !== $raw ? json_decode( $raw ) : null;
	if ( ! is_object( $spec ) || ! isset( $spec->servers ) || ! is_array( $spec->servers ) ) {
		$lines[] = "skip spec (page {$id}): no servers list - check it by hand";
	} else {
		$keep = array_values( array_filter( $spec->servers, function ( $server ) {
			return ! ( is_object( $server ) && isset( $server->url ) && WA_WB1412_HOST === strtolower( (string) wp_parse_url( (string) $server->url, PHP_URL_HOST ) ) );
		} ) );
		if ( count( $keep ) === count( $spec->servers ) ) {
			$lines[] = "ok spec (page {$id}): no Sandbox server";
		} else {
			$spec->servers = $keep;
			$json          = wa_api_spec_json( wp_json_encode( $spec ) );
			$problem       = wa_api_spec_problem( json_decode( $json, true ) );
			if ( '' !== $problem ) {
				$lines[] = "skip spec (page {$id}): without the Sandbox server {$problem} - fix it by hand";
			} elseif ( $dry_run ) {
				$lines[] = "would change spec (page {$id}): remove the Sandbox server";
			} elseif ( ! update_post_meta( $id, 'wa_api_spec', wp_slash( $json ) ) ) {
				$lines[] = "FAILED spec (page {$id}): not saved";
				$failed  = true;
			} else {
				$lines[] = "changed spec (page {$id}): removed the Sandbox server";
			}
		}
	}

	// The guide: step 3's wording, then the note after the list.
	$content = (string) get_post_field( 'post_content', $id );
	$found   = substr_count( $content, WA_WB1412_STEP_OLD );
	$end     = 1 === $found ? strpos( $content, '</ol>', strpos( $content, WA_WB1412_STEP_OLD ) ) : false;
	if ( 0 === $found ) {
		$lines[] = false !== strpos( $content, WA_WB1412_NOTE )
			? "ok guide (page {$id}): up to date"
			: "skip guide (page {$id}): step 3 edited since it shipped - check it by hand";
	} elseif ( 1 !== $found ) {
		$lines[] = "skip guide (page {$id}): {$found} copies of step 3, expected one - update it by hand";
	} elseif ( false === $end ) {
		$lines[] = "skip guide (page {$id}): no end of list after step 3 - update it by hand";
	} elseif ( $dry_run ) {
		$lines[] = "would change guide (page {$id}): step 3 and the note after the list";
	} else {
		$body = false === strpos( $content, WA_WB1412_NOTE )
			? substr_replace( $content, "</ol>\n" . WA_WB1412_NOTE, $end, strlen( '</ol>' ) )
			: $content;
		$body = str_replace( WA_WB1412_STEP_OLD, WA_WB1412_STEP_NEW, $body );
		// The body is the theme's own markup; on a visitor's request KSES would filter it, so
		// it is switched off for this one save.
		$kses = false !== has_filter( 'content_save_pre', 'wp_filter_post_kses' );
		if ( $kses ) {
			kses_remove_filters();
		}
		$saved = wp_update_post( wp_slash( array( 'ID' => $id, 'post_content' => $body ) ), true );
		if ( $kses ) {
			kses_init_filters();
		}
		if ( is_wp_error( $saved ) || ! $saved ) {
			$lines[] = "FAILED guide (page {$id}): " . ( is_wp_error( $saved ) ? $saved->get_error_message() : 'unknown error' );
			$failed  = true;
		} else {
			$lines[] = "changed guide (page {$id}): step 3 and the note after the list (revision kept)";
		}
	}
	return array( 'lines' => $lines, 'failed' => $failed );
}

/**
 * Runs once on a web request's init. Not under WP-CLI, so `--dry-run` reports before anything
 * changes. No claim: a second run finds nothing left to change, so two first requests at once
 * cost at most one extra, identical revision. A failed save leaves the option unset, and the
 * next request tries again.
 */
function wa_wb1412_sandbox_once() {
	if ( defined( 'WP_CLI' ) && WP_CLI ) {
		return;
	}
	if ( get_option( 'wa_wb1412_sandbox' ) ) {
		return;
	}
	$result = wa_wb1412_sandbox_update();
	foreach ( $result['lines'] as $line ) {
		error_log( '[wayadvantage] WB-1412 onboarding sandbox: ' . $line );
	}
	if ( ! $result['failed'] ) {
		update_option( 'wa_wb1412_sandbox', gmdate( 'c' ), false );
	}
}
add_action( 'init', 'wa_wb1412_sandbox_once', 20 );

if ( defined( 'WP_CLI' ) && WP_CLI ) {
	WP_CLI::add_command(
		'wayadvantage wb1412-sandbox',
		function ( $args, $assoc ) {
			$dry    = ! empty( $assoc['dry-run'] );
			$result = wa_wb1412_sandbox_update( $dry );
			foreach ( $result['lines'] as $line ) {
				WP_CLI::log( $line );
			}
			if ( ! $dry && ! $result['failed'] ) {
				update_option( 'wa_wb1412_sandbox', gmdate( 'c' ), false );
			}
			$result['failed'] ? WP_CLI::error( 'The Onboarding page could not be saved.' ) : WP_CLI::success( 'Done.' );
		},
		array( 'shortdesc' => 'Remove the Sandbox server from the Memberships Onboarding page (WB-1412). --dry-run only reports.' )
	);
}
