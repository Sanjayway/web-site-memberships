<?php
/**
 * Reskin of the home hero: fills the new hero fields (photo, faces beside the stats, the
 * photo card's button) and moves two lines of copy to the new design, once, after a deploy.
 * A field is only filled while empty, and copy only changes while it still reads as seeded,
 * so anything an editor has set is kept. Undo: edit the fields on the Home page.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Apply the change. Returns report lines and a failed flag; $dry_run only reports. */
function wa_reskin_hero_update( $dry_run = false ) {
	$home = (int) get_option( 'page_on_front' );
	if ( ! $home ) {
		return array( 'lines' => array( 'no front page yet, nothing to do' ), 'failed' => false );
	}
	$lines = array();

	// Empty fields only: images from assets/seed, and the photo card's button.
	$fill = array(
		'wa_hero_b_image'           => array( 'file' => 'hero-companies.webp' ),
		'wa_hero_b_avatars'         => array( 'file' => 'hero-avatars.png' ),
		'wa_hero_b_media_cta_label' => array( 'text' => 'Learn more' ),
		'wa_hero_b_media_cta_url'   => array( 'text' => '#business' ),
	);
	foreach ( $fill as $key => $value ) {
		if ( '' !== (string) get_post_meta( $home, $key, true ) ) {
			$lines[] = "ok $key: already set, left as is";
			continue;
		}
		if ( $dry_run ) {
			$lines[] = "would fill $key";
			continue;
		}
		$new = isset( $value['file'] ) ? wa_seed_attachment( $value['file'] ) : $value['text'];
		if ( ! $new ) {
			return array( 'lines' => array_merge( $lines, array( "failed $key: could not import {$value['file']}" ) ), 'failed' => true );
		}
		update_post_meta( $home, $key, $new );
		$lines[] = "filled $key";
	}

	// Copy still as seeded: field => array( seeded value, new value ).
	$copy = array(
		'wa_hero_b_eyebrow' => array( 'For business', 'Way Advantage' ),
		'wa_hero_b_heading' => array( 'Embedded roadside that keeps policyholders renewing.', 'Embedded roadside that *keeps policyholders renewing*' ),
	);
	foreach ( $copy as $key => $pair ) {
		if ( (string) get_post_meta( $home, $key, true ) !== $pair[0] ) {
			$lines[] = "ok $key: edited since seeding, left as is";
			continue;
		}
		if ( ! $dry_run ) {
			update_post_meta( $home, $key, $pair[1] );
		}
		$lines[] = ( $dry_run ? 'would update ' : 'updated ' ) . $key;
	}

	return array( 'lines' => $lines, 'failed' => false );
}

add_action(
	'init',
	static function () {
		wa_run_once( 'wa_reskin_hero', 'reskin hero', 'wa_reskin_hero_update' );
	},
	20
);

if ( defined( 'WP_CLI' ) && WP_CLI ) {
	WP_CLI::add_command(
		'wayadvantage reskin-hero',
		function ( $args, $assoc ) {
			$dry    = ! empty( $assoc['dry-run'] );
			$result = wa_reskin_hero_update( $dry );
			foreach ( $result['lines'] as $line ) {
				WP_CLI::log( $line );
			}
			if ( $result['failed'] ) {
				WP_CLI::error( 'Stopped.' );
			}
			if ( ! $dry ) {
				update_option( 'wa_reskin_hero', gmdate( 'c' ), false );
			}
			WP_CLI::success( 'Done.' );
		},
		array( 'shortdesc' => 'Fill the reskinned hero\'s photo, faces and photo-card button where empty. --dry-run only reports.' )
	);
}
