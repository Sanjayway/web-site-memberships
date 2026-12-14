<?php
/**
 * Reskin of "The consumer side" (consumer Figma): fills the 13 collage photos and moves the
 * heading to the design's wording, once, after a deploy. Photos only where the field is empty;
 * the heading only while it is still the seeded text, so anything an editor set is kept.
 * Undo: edit the Home page's consumer fields.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Apply the change. Returns report lines and a failed flag; $dry_run only reports. */
function wa_reskin_consumer_update( $dry_run = false ) {
	$home = (int) get_option( 'page_on_front' );
	if ( ! $home ) {
		return array( 'lines' => array( 'no front page yet, nothing to do' ), 'failed' => false );
	}
	$lines = array();
	for ( $n = 1; $n <= 13; $n++ ) {
		$key = 'wa_consumer_photo_' . $n;
		if ( '' !== (string) get_post_meta( $home, $key, true ) ) {
			$lines[] = "ok $key: already set, left as is";
			continue;
		}
		if ( $dry_run ) {
			$lines[] = "would fill $key";
			continue;
		}
		$file  = sprintf( 'consumer-%02d.webp', $n );
		$image = wa_seed_attachment( $file );
		if ( ! $image ) {
			return array( 'lines' => array_merge( $lines, array( "failed $key: could not import $file" ) ), 'failed' => true );
		}
		update_post_meta( $home, $key, $image );
		$lines[] = "filled $key";
	}

	$seeded  = '10 million drivers count on Way when the car lets them down';
	$current = (string) get_post_meta( $home, 'wa_drivers_heading', true );
	if ( '' === $current || $seeded === $current ) {
		if ( ! $dry_run ) {
			update_post_meta( $home, 'wa_drivers_heading', '11+ million drivers count on Way when the car lets them down' );
		}
		$lines[] = ( $dry_run ? 'would update ' : 'updated ' ) . 'wa_drivers_heading';
	} else {
		$lines[] = 'ok wa_drivers_heading: edited, left as is';
	}
	return array( 'lines' => $lines, 'failed' => false );
}

add_action(
	'init',
	static function () {
		wa_run_once( 'wa_reskin_consumer', 'reskin consumer side', 'wa_reskin_consumer_update' );
	},
	20
);

if ( defined( 'WP_CLI' ) && WP_CLI ) {
	WP_CLI::add_command(
		'wayadvantage reskin-consumer',
		function ( $args, $assoc ) {
			$dry    = ! empty( $assoc['dry-run'] );
			$result = wa_reskin_consumer_update( $dry );
			foreach ( $result['lines'] as $line ) {
				WP_CLI::log( $line );
			}
			if ( $result['failed'] ) {
				WP_CLI::error( 'Stopped.' );
			}
			if ( ! $dry ) {
				update_option( 'wa_reskin_consumer', gmdate( 'c' ), false );
			}
			WP_CLI::success( 'Done.' );
		},
		array( 'shortdesc' => 'Fill the consumer collage photos and update its heading where still seeded. --dry-run only reports.' )
	);
}
