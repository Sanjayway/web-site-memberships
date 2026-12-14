<?php
/**
 * Reskin of the home hero, second pass (Dec 2026 hero build): fills the photo carousel and
 * the "Trusted by" badge, and moves the copy to the new wording, once, after a deploy.
 * Empty fields only for the slides and badge; copy only while it still reads as seeded or as
 * the first reskin left it, so anything an editor has written is kept.
 * Undo: edit the fields on the Home page.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Apply the change. Returns report lines and a failed flag; $dry_run only reports. */
function wa_reskin_hero_v2_update( $dry_run = false ) {
	$home = (int) get_option( 'page_on_front' );
	if ( ! $home ) {
		return array( 'lines' => array( 'no front page yet, nothing to do' ), 'failed' => false );
	}
	$lines = array();

	// Empty fields only. Three slides: the Way / Brand X app in hand, the dealership, the tow truck.
	$fill = array(
		'wa_hero_b_slide_1'     => array( 'file' => 'hero-slide-brandx.webp' ),
		'wa_hero_b_slide_2'     => array( 'file' => 'hero-slide-driver.webp' ),
		'wa_hero_b_slide_3'     => array( 'file' => 'network-tow-hero.webp' ),
		'wa_hero_b_trust_label' => array( 'text' => 'active drivers' ),
		'wa_hero_b_trust_value' => array( 'text' => '11M+' ),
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

	// field => array( values it may replace (seeded, first reskin), new value ).
	$copy = array(
		'wa_hero_b_eyebrow'    => array( array( 'For business', 'Way Advantage' ), 'Way advantage' ),
		'wa_hero_b_heading'    => array( array( 'Embedded roadside that keeps policyholders renewing.', 'Embedded roadside that *keeps policyholders renewing*' ), "Roadside benefits\nthat drive policy\nrenewals." ),
		'wa_hero_b_body'       => array( array( 'Carriers, non-standard MGAs and agencies add 24/7 roadside and everyday car savings to their policies, under their own brand. As an iFrame, an embedded API, or the Way Advantage app, pre-integrated with leading policy and agency systems.' ), 'Carriers, non-standard MGAs and agencies offer branded 24/7 roadside assistance and everyday car savings through iFrame, API or Way Advantage app integrations with leading policy systems.' ),
		'wa_hero_b_cta1_label' => array( array( 'Schedule a demo' ), 'Get in Touch' ),
	);
	foreach ( $copy as $key => $pair ) {
		if ( ! in_array( (string) get_post_meta( $home, $key, true ), $pair[0], true ) ) {
			$lines[] = "ok $key: edited, left as is";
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
		wa_run_once( 'wa_reskin_hero_v2', 'reskin hero v2', 'wa_reskin_hero_v2_update' );
	},
	20
);

if ( defined( 'WP_CLI' ) && WP_CLI ) {
	WP_CLI::add_command(
		'wayadvantage reskin-hero-v2',
		function ( $args, $assoc ) {
			$dry    = ! empty( $assoc['dry-run'] );
			$result = wa_reskin_hero_v2_update( $dry );
			foreach ( $result['lines'] as $line ) {
				WP_CLI::log( $line );
			}
			if ( $result['failed'] ) {
				WP_CLI::error( 'Stopped.' );
			}
			if ( ! $dry ) {
				update_option( 'wa_reskin_hero_v2', gmdate( 'c' ), false );
			}
			WP_CLI::success( 'Done.' );
		},
		array( 'shortdesc' => 'Fill the hero carousel and badge, and move the hero copy to the second reskin. --dry-run only reports.' )
	);
}

/**
 * Third pass (Dec 2026): stats on slides 2 and 3 in place of the "Trusted by" badge.
 * Empty fields only, so an editor's own stat is kept. Undo: clear the slide stat fields.
 */
function wa_reskin_hero_stats_update( $dry_run = false ) {
	$home = (int) get_option( 'page_on_front' );
	if ( ! $home ) {
		return array( 'lines' => array( 'no front page yet, nothing to do' ), 'failed' => false );
	}
	$fill  = array(
		'wa_hero_b_slide_2_value' => '500+',
		'wa_hero_b_slide_2_label' => 'enterprise partners',
		'wa_hero_b_slide_3_value' => '24 hours',
		'wa_hero_b_slide_3_label' => 'for Save Money to go live',
	);
	$lines = array();
	foreach ( $fill as $key => $value ) {
		if ( '' !== (string) get_post_meta( $home, $key, true ) ) {
			$lines[] = "ok $key: already set, left as is";
			continue;
		}
		if ( ! $dry_run ) {
			update_post_meta( $home, $key, $value );
		}
		$lines[] = ( $dry_run ? 'would fill ' : 'filled ' ) . $key;
	}
	return array( 'lines' => $lines, 'failed' => false );
}

add_action(
	'init',
	static function () {
		wa_run_once( 'wa_reskin_hero_stats', 'reskin hero slide stats', 'wa_reskin_hero_stats_update' );
	},
	21
);

/**
 * Slide 1 becomes the Way / Brand X app in hand (Dec 2026), replacing the build's stock phone
 * photo - only while slide 1 is still that seeded photo or empty. Undo: pick another Hero slide 1.
 */
function wa_reskin_hero_slide1_update( $dry_run = false ) {
	$home = (int) get_option( 'page_on_front' );
	if ( ! $home ) {
		return array( 'lines' => array( 'no front page yet, nothing to do' ), 'failed' => false );
	}
	$current = (int) get_post_meta( $home, 'wa_hero_b_slide_1', true );
	if ( $current && 'hero-slide-phone.webp' !== get_post_meta( $current, '_wa_seed_file', true ) ) {
		return array( 'lines' => array( 'ok wa_hero_b_slide_1: changed since, left as is' ), 'failed' => false );
	}
	if ( $dry_run ) {
		return array( 'lines' => array( 'would set wa_hero_b_slide_1 to the Brand X app photo' ), 'failed' => false );
	}
	$image = wa_seed_attachment( 'hero-slide-brandx.webp' );
	if ( ! $image ) {
		return array( 'lines' => array( 'failed: could not import hero-slide-brandx.webp' ), 'failed' => true );
	}
	update_post_meta( $home, 'wa_hero_b_slide_1', $image );
	return array( 'lines' => array( 'set wa_hero_b_slide_1 to the Brand X app photo' ), 'failed' => false );
}

add_action(
	'init',
	static function () {
		wa_run_once( 'wa_reskin_hero_slide1', 'reskin hero slide 1 photo', 'wa_reskin_hero_slide1_update' );
	},
	22
);

/**
 * Slide 3 ("24 hours") becomes the roadside tow-truck photo (Dec 2026), replacing the build's
 * stock phone photo - only while slide 3 is still that seeded photo or empty. Undo: pick
 * another Hero slide 3.
 */
function wa_reskin_hero_slide3_update( $dry_run = false ) {
	$home = (int) get_option( 'page_on_front' );
	if ( ! $home ) {
		return array( 'lines' => array( 'no front page yet, nothing to do' ), 'failed' => false );
	}
	$current = (int) get_post_meta( $home, 'wa_hero_b_slide_3', true );
	if ( $current && 'hero-slide-phone.webp' !== get_post_meta( $current, '_wa_seed_file', true ) ) {
		return array( 'lines' => array( 'ok wa_hero_b_slide_3: changed since, left as is' ), 'failed' => false );
	}
	if ( $dry_run ) {
		return array( 'lines' => array( 'would set wa_hero_b_slide_3 to the tow-truck photo' ), 'failed' => false );
	}
	$image = wa_seed_attachment( 'network-tow-hero.webp' );
	if ( ! $image ) {
		return array( 'lines' => array( 'failed: could not import network-tow-hero.webp' ), 'failed' => true );
	}
	update_post_meta( $home, 'wa_hero_b_slide_3', $image );
	return array( 'lines' => array( 'set wa_hero_b_slide_3 to the tow-truck photo' ), 'failed' => false );
}

add_action(
	'init',
	static function () {
		wa_run_once( 'wa_reskin_hero_slide3', 'reskin hero slide 3 photo', 'wa_reskin_hero_slide3_update' );
	},
	23
);

/**
 * Hero heading (Dec 2026): "policy renewals" takes the accent (its *asterisks*; the violet-to-
 * blue gradient lives in theme.css) and the closing period goes. Only while the heading is
 * still a seeded version (line endings aside) - the original, or the accented one with the
 * period from an earlier build of this update - so an edited heading is left alone.
 * Undo: edit the Hero (business) heading field.
 */
function wa_reskin_hero_accent_update( $dry_run = false ) {
	$home = (int) get_option( 'page_on_front' );
	if ( ! $home ) {
		return array( 'lines' => array( 'no front page yet, nothing to do' ), 'failed' => false );
	}
	$current = str_replace( "\r\n", "\n", (string) get_post_meta( $home, 'wa_hero_b_heading', true ) );
	$seeded = array( "Roadside benefits\nthat drive policy\nrenewals.", "Roadside benefits\nthat drive *policy\nrenewals*." );
	if ( ! in_array( $current, $seeded, true ) ) {
		return array( 'lines' => array( 'ok wa_hero_b_heading: edited or already accented, left as is' ), 'failed' => false );
	}
	if ( ! $dry_run ) {
		update_post_meta( $home, 'wa_hero_b_heading', "Roadside benefits\nthat drive *policy\nrenewals*" );
	}
	return array( 'lines' => array( ( $dry_run ? 'would update' : 'updated' ) . ' wa_hero_b_heading' ), 'failed' => false );
}

add_action(
	'init',
	static function () {
		wa_run_once( 'wa_reskin_hero_heading_v2', 'reskin hero heading accent, no period', 'wa_reskin_hero_accent_update' );
	},
	24
);

/**
 * Hero badge wording (Dec 2026): "Trusted by / 11M+ drivers" becomes "11M+ / active drivers", the
 * same figure-then-label form as the other slides' stats. Only while both lines are still the
 * seeded text; an edited badge is left alone. Undo: edit the two Badge fields on the Home page.
 */
function wa_reskin_hero_badge_update( $dry_run = false ) {
	$home = (int) get_option( 'page_on_front' );
	if ( ! $home ) {
		return array( 'lines' => array( 'no front page yet, nothing to do' ), 'failed' => false );
	}
	$label = (string) get_post_meta( $home, 'wa_hero_b_trust_label', true );
	$value = (string) get_post_meta( $home, 'wa_hero_b_trust_value', true );
	if ( 'Trusted by' !== $label || '11M+ drivers' !== $value ) {
		return array( 'lines' => array( 'ok hero badge: edited, left as is' ), 'failed' => false );
	}
	if ( ! $dry_run ) {
		update_post_meta( $home, 'wa_hero_b_trust_label', 'active drivers' );
		update_post_meta( $home, 'wa_hero_b_trust_value', '11M+' );
	}
	return array( 'lines' => array( ( $dry_run ? 'would update' : 'updated' ) . ' hero badge' ), 'failed' => false );
}

add_action(
	'init',
	static function () {
		wa_run_once( 'wa_reskin_hero_badge', 'reskin hero badge wording', 'wa_reskin_hero_badge_update' );
	},
	25
);
