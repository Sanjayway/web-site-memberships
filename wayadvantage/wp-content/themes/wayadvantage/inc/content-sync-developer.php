<?php
/**
 * Developer portal content sync (WB-1412).
 *
 * Folded into `wp wayadvantage sync-design` / the "Create drafts" button, with the same
 * rules: everything is created as a DRAFT, and only when no page exists at that path (any
 * status). Builds the /developer tree - the hub, the two product lines and one page per
 * API. The Memberships Onboarding API gets its guides (data/developer/) and OpenAPI spec
 * (data/openapi/), and the car wash APIs their guides (WB-1458; inc/car-wash-update.php
 * brings them to a portal made before); the rest start as "Coming soon" pages, ready for
 * engineering's specs.
 *
 * Publish top-down (hub, then product lines, then APIs) so every URL resolves.
 * Like seed.php, this file is seed data, not template output.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** The portal's pages, parents before children. */
function wa_design_sync_developer_data() {
	// The sections each product line is split into on the hub and in the sidebar.
	$onboarding    = 'Membership onboarding';
	$vertical      = 'Vertical access';
	$transactional = 'Per vertical, no membership';

	$soon = function ( $path, $title, $order, $icon, $summary, $section ) {
		return array(
			'path'     => $path,
			'title'    => $title,
			'template' => WA_DEV_API,
			'order'    => $order,
			'meta'     => array(
				'wa_api_status'  => 'soon',
				'wa_api_section' => $section,
				'wa_api_icon'    => $icon,
				'wa_api_summary' => $summary,
			),
		);
	};

	// A live API whose page is its guide (data/developer/), with no OpenAPI spec yet (WB-1458).
	$guide = function ( $path, $title, $order, $summary, $section, $body ) {
		return array(
			'path'     => $path,
			'title'    => $title,
			'template' => WA_DEV_API,
			'order'    => $order,
			'body'     => $body,
			'meta'     => array(
				'wa_api_status'  => 'live',
				'wa_api_section' => $section,
				'wa_api_icon'    => 'droplets',
				'wa_api_summary' => $summary,
			),
		);
	};

	return array(
		array(
			'path'     => 'developer',
			'title'    => 'Developers',
			'template' => WA_DEV_HUB,
			'order'    => 0,
			'meta'     => array(
				'wa_dev_eyebrow'   => 'Developers',
				'wa_dev_heading'   => 'Build with Way Advantage',
				'wa_dev_intro'     => 'APIs for offering Way Advantage memberships and Way services to your customers. Start in Sandbox, then go live in Production.',
				'wa_dev_cta_label' => 'Talk to an engineer',
				'wa_dev_cta_url'   => 'mailto:wayadvantagetechsupport@way.com',
			),
		),

		array(
			'path'     => 'developer/memberships',
			'title'    => 'Way Advantage Memberships',
			'template' => WA_DEV_HUB,
			'order'    => 10,
			'meta'     => array(
				'wa_dev_eyebrow' => 'Developers',
				'wa_dev_intro'   => 'Enroll your customers in Way Advantage memberships, then give members access to Way services: car wash, repair and maintenance, parking, roadside assistance, EV charging and gas.',
			),
		),
		array(
			'path'     => 'developer/memberships/onboarding',
			'title'    => 'Memberships Onboarding',
			'template' => WA_DEV_API,
			'order'    => 10,
			'body'     => 'developer/memberships-onboarding.html',
			'spec'     => 'openapi/memberships-onboarding.json',
			'meta'     => array(
				'wa_api_status'  => 'live',
				'wa_api_section' => $onboarding,
				'wa_api_icon'    => 'id-card',
				'wa_api_summary' => 'Create, update, renew, cancel and look up Way Advantage memberships for your customers.',
			),
		),
		$guide( 'developer/memberships/car-wash', 'Car Wash', 20, 'Let Way Advantage members find car washes and book a wash at their member price, in your own screens and checkout.', $vertical, 'developer/memberships-car-wash.html' ),
		$guide( 'developer/memberships/car-wash-iframe', 'Car Wash iFrame', 25, 'Embed the car wash frame in your web page or app for Way Advantage members. Search, checkout and payment happen in the frame.', $vertical, 'developer/memberships-car-wash-iframe.html' ),
		$soon( 'developer/memberships/repair-maintenance', 'Repair & Maintenance', 30, 'wrench', 'Give Way Advantage members access to repair and maintenance benefits.', $vertical ),
		$soon( 'developer/memberships/parking', 'Parking', 40, 'square-parking', 'Give Way Advantage members access to parking benefits.', $vertical ),
		$soon( 'developer/memberships/roadside', 'Roadside Assistance', 50, 'life-buoy', 'Give Way Advantage members access to roadside assistance.', $vertical ),
		$soon( 'developer/memberships/ev-charging', 'EV Charging Locations', 60, 'zap', 'Help Way Advantage members find EV charging locations.', $vertical ),
		$soon( 'developer/memberships/gas', 'Gas Locations', 70, 'fuel', 'Help Way Advantage members find gas locations.', $vertical ),

		array(
			'path'     => 'developer/transactional',
			'title'    => 'Way Advantage Transactional Services',
			'template' => WA_DEV_HUB,
			'order'    => 20,
			'meta'     => array(
				'wa_dev_eyebrow' => 'Developers',
				'wa_dev_intro'   => 'Offer individual Way services to your customers without a membership: car wash, parking, repair and maintenance, EV charging and gas.',
			),
		),
		$guide( 'developer/transactional/car-wash', 'Car Wash', 10, 'Let your customers find car washes and book a wash in your own screens and checkout, no membership needed.', $transactional, 'developer/transactional-car-wash.html' ),
		$guide( 'developer/transactional/car-wash-iframe', 'Car Wash iFrame', 15, 'Embed the car wash frame in your web page or app, no membership needed. Search, checkout and payment happen in the frame.', $transactional, 'developer/transactional-car-wash-iframe.html' ),
		$soon( 'developer/transactional/parking', 'Parking', 20, 'square-parking', 'Sell parking to your customers, no membership needed.', $transactional ),
		$soon( 'developer/transactional/repair-maintenance', 'Repair & Maintenance', 30, 'wrench', 'Sell repair and maintenance services to your customers, no membership needed.', $transactional ),
		$soon( 'developer/transactional/ev-charging', 'EV Charging Locations', 40, 'zap', 'Help your customers find EV charging locations.', $transactional ),
		$soon( 'developer/transactional/gas', 'Gas Locations', 50, 'fuel', 'Help your customers find gas locations.', $transactional ),
	);
}

/** The page at a slug path like "developer/memberships", in any status but trash; 0 if none. */
function wa_dev_sync_find( $path ) {
	$parent = 0;
	foreach ( explode( '/', $path ) as $slug ) {
		$found = get_posts( array(
			'post_type'   => 'page',
			'name'        => $slug,
			'post_parent' => $parent,
			'post_status' => array( 'publish', 'draft', 'pending', 'private', 'future' ),
			'numberposts' => 1,
			'fields'      => 'ids',
		) );
		if ( ! $found ) {
			return 0;
		}
		$parent = (int) $found[0];
	}
	return $parent;
}

/** A bundled data/ file's contents, or ''. */
function wa_dev_sync_file( $relative ) {
	$file = WA_THEME_DIR . '/data/' . $relative;
	return is_readable( $file ) ? (string) file_get_contents( $file ) : '';
}

/** Create the portal pages that do not exist yet, as drafts. Shares wa_design_sync()'s report. */
function wa_design_sync_developer( $dry_run, &$report ) {
	foreach ( wa_design_sync_developer_data() as $page ) {
		$label = 'Page "/' . $page['path'] . '/"';
		if ( wa_dev_sync_find( $page['path'] ) ) {
			$report['skipped'][] = $label . ' (already exists)';
			continue;
		}
		if ( $dry_run ) {
			$report['created'][] = $label . ' (draft)';
			continue;
		}

		// A child is only created under its parent. If the parent is missing (its own insert
		// failed), skip the child rather than let WordPress put it at the site root.
		$parent_path = dirname( $page['path'] );
		$parent      = '.' === $parent_path ? 0 : wa_dev_sync_find( $parent_path );
		if ( '.' !== $parent_path && ! $parent ) {
			$report['skipped'][] = $label . ' (parent /' . $parent_path . '/ is missing)';
			continue;
		}
		$id = wp_insert_post( array(
			'post_type'    => 'page',
			'post_status'  => 'draft',
			'post_title'   => $page['title'],
			'post_name'    => basename( $page['path'] ),
			'post_parent'  => $parent,
			'menu_order'   => $page['order'],
			'post_content' => wp_slash( ! empty( $page['body'] ) ? wa_dev_sync_file( $page['body'] ) : '' ),
		), true );
		if ( is_wp_error( $id ) || ! $id ) {
			$report['skipped'][] = $label . ' (could not be created)';
			continue;
		}
		$report['created'][] = $label . ' (draft)';
		update_post_meta( $id, '_wp_page_template', $page['template'] );
		foreach ( $page['meta'] as $key => $value ) {
			update_post_meta( $id, $key, $value );
		}
		if ( ! empty( $page['spec'] ) ) {
			// Stored the way the "OpenAPI spec" field saves it: only a spec the page can render,
			// re-encoded from objects so an empty {} stays {}.
			$json = wa_dev_sync_file( $page['spec'] );
			if ( '' === wa_api_spec_problem( json_decode( $json, true ) ) ) {
				update_post_meta( $id, 'wa_api_spec', wp_slash( wa_api_spec_json( $json ) ) );
			}
		}
	}
}
