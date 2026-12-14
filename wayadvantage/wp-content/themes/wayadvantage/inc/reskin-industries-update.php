<?php
/**
 * Reskin of "Who we help grow": gives the Insurance Carriers tab the Figma's image and the
 * Travelers logo for its quote, and gives the tabs with the seeded videos (Carriers:
 * Hurricane Parking, MGAs: Bridger) a short silent loop of that same video for the video
 * button, once, after a deploy. Only empty fields are filled, and a loop is only added
 * while the tab still has its seeded video. The videos themselves are never changed.
 * Undo: edit the Industry posts.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Apply the change. Returns report lines and a failed flag; $dry_run only reports. */
function wa_reskin_industries_update( $dry_run = false ) {
	$lines = array();

	$fill = function ( $id, $key, $file, $title ) use ( $dry_run, &$lines ) {
		if ( '' !== (string) get_post_meta( $id, $key, true ) ) {
			return true;
		}
		if ( $dry_run ) {
			$lines[] = "would set $key on $title";
			return true;
		}
		$media = wa_seed_attachment( $file );
		if ( ! $media ) {
			$lines[] = "failed $key on $title: could not import $file";
			return false;
		}
		update_post_meta( $id, $key, $media );
		$lines[] = "set $key on $title";
		return true;
	};

	// anchor => images to add while empty, and the seeded video whose loop the button gets.
	$plan = array(
		'carriers' => array(
			'images' => array( 'wa_billboard' => 'carriers-billboard.webp', 'wa_quote_logo' => 'logo-travelers-light.png' ),
			'video'  => array( 'hurricane-parking.mp4', 'hurricane-parking-loop.mp4' ),
		),
		'mgas'     => array(
			'images' => array(),
			'video'  => array( 'bridger-way.mp4', 'bridger-way-loop.mp4' ),
		),
	);

	foreach ( $plan as $anchor => $todo ) {
		$posts = get_posts( array(
			'post_type'   => 'wa_industry',
			'post_status' => array( 'publish', 'draft', 'pending', 'private', 'future' ),
			'numberposts' => 1,
			'meta_key'    => 'wa_anchor',
			'meta_value'  => $anchor,
		) );
		if ( ! $posts ) {
			$lines[] = "no tab with anchor \"$anchor\", skipped";
			continue;
		}
		$id    = $posts[0]->ID;
		$title = $posts[0]->post_title;
		foreach ( $todo['images'] as $key => $file ) {
			if ( ! $fill( $id, $key, $file, $title ) ) {
				return array( 'lines' => $lines, 'failed' => true );
			}
		}
		$video = (int) get_post_meta( $id, 'wa_video', true );
		if ( $video && $todo['video'][0] === get_post_meta( $video, '_wa_seed_file', true ) ) {
			if ( ! $fill( $id, 'wa_video_preview', $todo['video'][1], $title ) ) {
				return array( 'lines' => $lines, 'failed' => true );
			}
		} else {
			$lines[] = "ok $title: video changed since seeding, no loop added";
		}
	}

	return array( 'lines' => $lines ? $lines : array( 'nothing to do' ), 'failed' => false );
}

add_action(
	'init',
	static function () {
		// _v2: the first version swapped the Carriers video; this one never touches videos.
		wa_run_once( 'wa_reskin_industries_v2', 'reskin who we help grow', 'wa_reskin_industries_update' );
	},
	20
);

if ( defined( 'WP_CLI' ) && WP_CLI ) {
	WP_CLI::add_command(
		'wayadvantage reskin-industries',
		function ( $args, $assoc ) {
			$dry    = ! empty( $assoc['dry-run'] );
			$result = wa_reskin_industries_update( $dry );
			foreach ( $result['lines'] as $line ) {
				WP_CLI::log( $line );
			}
			if ( $result['failed'] ) {
				WP_CLI::error( 'Stopped.' );
			}
			if ( ! $dry ) {
				update_option( 'wa_reskin_industries_v2', gmdate( 'c' ), false );
			}
			WP_CLI::success( 'Done.' );
		},
		array( 'shortdesc' => 'Add the Carriers image and logo, and the video-button loops, where empty. --dry-run only reports.' )
	);
}
