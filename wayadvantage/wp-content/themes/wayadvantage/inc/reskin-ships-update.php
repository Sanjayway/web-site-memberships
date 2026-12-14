<?php
/**
 * Reskin of "How it ships": gives each delivery card the phone image and its bullet points
 * the build's icons, and moves the heading to the new two-tone wording, once, after a deploy.
 * Only fills empty fields and only rewrites the heading while it still reads as seeded, so
 * anything an editor has set is kept. Undo: edit the Delivery cards and the Home page.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Bullet point text (as seeded) => Lucide icon name. */
function wa_reskin_ships_icons() {
	return array(
		'No backend work'                         => 'server',
		'SSO handoff supported'                   => 'key-round',
		'Your domain, your colors'                => 'palette',
		'Roadside membership dispatch and status' => 'truck',
		'Webhooks and reporting'                  => 'webhook',
		'Sandbox keys on day one'                 => 'key',
		'iOS and Android'                         => 'smartphone',
		'Co-branded onboarding'                   => 'handshake',
		'Usage and savings reporting'             => 'chart-column',
	);
}

/** Apply the change. Returns report lines and a failed flag; $dry_run only reports. */
function wa_reskin_ships_update( $dry_run = false ) {
	$lines = array();
	$cards = get_posts( array(
		'post_type'   => 'wa_delivery',
		'post_status' => array( 'publish', 'draft', 'pending', 'private', 'future' ),
		'numberposts' => -1,
	) );
	$icons = wa_reskin_ships_icons();

	foreach ( $cards as $card ) {
		if ( '' === (string) get_post_meta( $card->ID, 'wa_ship_image', true ) ) {
			if ( ! $dry_run ) {
				$image = wa_seed_attachment( 'ship-phone.webp' );
				if ( ! $image ) {
					return array( 'lines' => array_merge( $lines, array( "failed {$card->post_title}: could not import ship-phone.webp" ) ), 'failed' => true );
				}
				update_post_meta( $card->ID, 'wa_ship_image', $image );
			}
			$lines[] = ( $dry_run ? 'would set' : 'set' ) . " the phone image on {$card->post_title}";
		}

		$points  = get_post_meta( $card->ID, 'wa_points', true );
		$changed = false;
		if ( is_array( $points ) ) {
			foreach ( $points as &$point ) {
				$text = is_array( $point ) ? trim( (string) ( $point['text'] ?? '' ) ) : '';
				if ( isset( $icons[ $text ] ) && '' === trim( (string) ( $point['icon'] ?? '' ) ) ) {
					$point['icon'] = $icons[ $text ];
					$changed       = true;
				}
			}
			unset( $point );
		}
		if ( $changed ) {
			if ( ! $dry_run ) {
				update_post_meta( $card->ID, 'wa_points', $points );
			}
			$lines[] = ( $dry_run ? 'would add' : 'added' ) . " point icons on {$card->post_title}";
		}
	}

	$home = (int) get_option( 'page_on_front' );
	if ( $home && 'Three ways to put Way Advantage in front of your customers' === (string) get_post_meta( $home, 'wa_deliver_heading', true ) ) {
		if ( ! $dry_run ) {
			update_post_meta( $home, 'wa_deliver_heading', '3 ways to put Way Advantage *in front of your customers*' );
		}
		$lines[] = ( $dry_run ? 'would update' : 'updated' ) . ' the How it ships heading';
	}

	if ( ! $lines ) {
		$lines[] = 'nothing to do';
	}
	return array( 'lines' => $lines, 'failed' => false );
}

add_action(
	'init',
	static function () {
		wa_run_once( 'wa_reskin_ships', 'reskin how it ships', 'wa_reskin_ships_update' );
	},
	20
);

/**
 * The How it ships mock-ups: the iFrame card gets a browser window (a partner portal with the
 * frame inside it, under the partner's brand - the frame never shows Way), the Embedded API
 * card a code panel with a Memberships Onboarding call from data/openapi. Only cards whose
 * visual has not been chosen yet, matched by their seeded titles. Undo: set "Visual beside the
 * cards" back to "Phone image" on the card.
 */
function wa_reskin_ship_mocks_update( $dry_run = false ) {
	$plan = array(
		'iFrame embed' => array(
			'wa_ship_visual' => 'browser',
			'wa_mock_url'    => 'brandx.com/members/benefits',
			'wa_mock_brand'  => 'Brand X',
			'wa_mock_title'  => 'Your member benefits',
			'wa_mock_rows'   => array(
				array( 'icon' => 'life-buoy', 'label' => 'Roadside membership', 'value' => 'Active' ),
				array( 'icon' => 'droplets', 'label' => 'Car wash', 'value' => '2 free / month' ),
				array( 'icon' => 'fuel', 'label' => 'Gas', 'value' => 'Cash back' ),
				array( 'icon' => 'square-parking', 'label' => 'Parking', 'value' => '10% off' ),
			),
			'wa_mock_cta'    => 'Request roadside help',
		),
		'Embedded API' => array(
			'wa_ship_visual' => 'code',
			'wa_mock_url'    => 'Memberships Onboarding API',
			'wa_mock_code'   => 'POST /way-orders/v1/public/wayplus/vendors/subscriptions

{
  "partnerMembershipId": "COMMWAY432TR",
  "planId": "<plan-id>",
  "subscriptionStartDate": "2022-07-10 00:00:59",
  "contactInfo": {
    "firstName": "Rovan",
    "lastName": "Williams",
    "state": "CA"
  }
}

200 OK
{
  "message": "Subscription Created Successfully"
}',
		),
	);
	$lines = array();
	foreach ( $plan as $title => $meta ) {
		$card = get_posts( array(
			'post_type'   => 'wa_delivery',
			'post_status' => array( 'publish', 'draft', 'pending', 'private', 'future' ),
			'numberposts' => 1,
			'title'       => $title,
		) );
		if ( ! $card ) {
			$lines[] = "no card titled \"$title\", skipped";
			continue;
		}
		if ( '' !== (string) get_post_meta( $card[0]->ID, 'wa_ship_visual', true ) ) {
			$lines[] = "ok $title: visual already chosen, left as is";
			continue;
		}
		if ( ! $dry_run ) {
			foreach ( $meta as $key => $value ) {
				update_post_meta( $card[0]->ID, $key, $value );
			}
		}
		$lines[] = ( $dry_run ? 'would add' : 'added' ) . " the {$meta['wa_ship_visual']} mock-up to $title";
	}
	return array( 'lines' => $lines, 'failed' => false );
}

add_action(
	'init',
	static function () {
		wa_run_once( 'wa_reskin_ship_mocks', 'how it ships mock-ups', 'wa_reskin_ship_mocks_update' );
	},
	20
);

if ( defined( 'WP_CLI' ) && WP_CLI ) {
	WP_CLI::add_command(
		'wayadvantage reskin-ships',
		function ( $args, $assoc ) {
			$dry    = ! empty( $assoc['dry-run'] );
			$result = wa_reskin_ships_update( $dry );
			foreach ( $result['lines'] as $line ) {
				WP_CLI::log( $line );
			}
			if ( $result['failed'] ) {
				WP_CLI::error( 'Stopped.' );
			}
			if ( ! $dry ) {
				update_option( 'wa_reskin_ships', gmdate( 'c' ), false );
			}
			WP_CLI::success( 'Done.' );
		},
		array( 'shortdesc' => 'Fill the How it ships phone images and point icons where empty. --dry-run only reports.' )
	);
}
/**
 * The app card's phone: the co-branded app home screen replaces the build's placeholder phone,
 * only while the card still shows that placeholder (or nothing). Undo: pick another Phone image.
 */
function wa_reskin_ship_app_update( $dry_run = false ) {
	$card = get_posts( array(
		'post_type'   => 'wa_delivery',
		'post_status' => array( 'publish', 'draft', 'pending', 'private', 'future' ),
		'numberposts' => 1,
		'title'       => 'Way Advantage app',
	) );
	if ( ! $card ) {
		return array( 'lines' => array( 'no card titled "Way Advantage app", skipped' ), 'failed' => false );
	}
	$current = (int) get_post_meta( $card[0]->ID, 'wa_ship_image', true );
	if ( $current && 'ship-phone.webp' !== get_post_meta( $current, '_wa_seed_file', true ) ) {
		return array( 'lines' => array( 'ok Way Advantage app: phone image changed since, left as is' ), 'failed' => false );
	}
	if ( $dry_run ) {
		return array( 'lines' => array( 'would set the app screen on Way Advantage app' ), 'failed' => false );
	}
	$image = wa_seed_attachment( 'ship-app-phone.webp' );
	if ( ! $image ) {
		return array( 'lines' => array( 'failed: could not import ship-app-phone.webp' ), 'failed' => true );
	}
	update_post_meta( $card[0]->ID, 'wa_ship_image', $image );
	return array( 'lines' => array( 'set the app screen on Way Advantage app' ), 'failed' => false );
}

add_action(
	'init',
	static function () {
		wa_run_once( 'wa_reskin_ship_app', 'how it ships app screen', 'wa_reskin_ship_app_update' );
	},
	20
);
