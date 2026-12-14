<?php
/**
 * The header and footer lockup reads "Way Advantage": the Way mark, then "Way" in the logo
 * red and "Advantage", all in the wordmark font (wa_lockup()). "Way" is the Customizer
 * setting "Red word beside the mark" (wa_wordmark_lead). New installs get it from the seeder;
 * this sets it once on existing ones, after a deploy. It only fills a setting that was never
 * saved, so a value set in the Customizer - blank included - is kept. Undo: clear the field
 * in Customize > Header.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const WA_LOCKUP_LEAD = 'Way';

/** Apply the change. Returns report lines and a failed flag; $dry_run only reports. */
function wa_lockup_lead_update( $dry_run = false ) {
	$mods = (array) get_theme_mods();
	if ( array_key_exists( 'wa_wordmark_lead', $mods ) ) {
		return array( 'lines' => array( 'ok red word: already set to "' . $mods['wa_wordmark_lead'] . '", left as is' ), 'failed' => false );
	}
	if ( $dry_run ) {
		return array( 'lines' => array( 'would set the red word to "' . WA_LOCKUP_LEAD . '"' ), 'failed' => false );
	}
	set_theme_mod( 'wa_wordmark_lead', WA_LOCKUP_LEAD );
	return array( 'lines' => array( 'set the red word to "' . WA_LOCKUP_LEAD . '"' ), 'failed' => false );
}

/**
 * Runs once on a web request's init. Not under WP-CLI, so `--dry-run` reports before anything
 * changes. Two first requests at once both write the same value.
 */
function wa_lockup_lead_once() {
	if ( defined( 'WP_CLI' ) && WP_CLI ) {
		return;
	}
	if ( get_option( 'wa_lockup_lead' ) ) {
		return;
	}
	$result = wa_lockup_lead_update();
	foreach ( $result['lines'] as $line ) {
		error_log( '[wayadvantage] lockup red word: ' . $line );
	}
	if ( ! $result['failed'] ) {
		update_option( 'wa_lockup_lead', gmdate( 'c' ), false );
	}
}
add_action( 'init', 'wa_lockup_lead_once', 20 );

if ( defined( 'WP_CLI' ) && WP_CLI ) {
	WP_CLI::add_command(
		'wayadvantage lockup-lead',
		function ( $args, $assoc ) {
			$dry    = ! empty( $assoc['dry-run'] );
			$result = wa_lockup_lead_update( $dry );
			foreach ( $result['lines'] as $line ) {
				WP_CLI::log( $line );
			}
			if ( ! $dry ) {
				update_option( 'wa_lockup_lead', gmdate( 'c' ), false );
			}
			WP_CLI::success( 'Done.' );
		},
		array( 'shortdesc' => 'Set the red word before "Advantage" in the header and footer to "Way" if it was never set. --dry-run only reports.' )
	);
}
