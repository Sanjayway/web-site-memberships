<?php
/**
 * Developer portal one-time setup (WB-1413), applied ONCE on the first request after deploy,
 * like the WB-1311 content swap:
 *
 * - the /developer pages are created as DRAFTS, each only if no page exists at its path (any
 *   status): the hub, the two product lines and one page per API. Memberships Onboarding gets
 *   its guides (data/developer/) and OpenAPI spec (data/openapi/), and the car wash APIs their
 *   guides (WB-1458; inc/car-wash-update.php brings them to a portal made before); the rest
 *   start as "Coming soon". Nothing is public until an editor publishes them, top-down.
 * - the "How it ships" section (content/swap/home.html) is added to the live Home page as
 *   "08", after "07 / Getting live", unless it is already there; About and Book a demo move
 *   to 09 and 10. wp_update_post() keeps a revision, so Pages > Revisions undoes it. Its
 *   "See the endpoints" link stays hidden until /developer is published
 *   ([drive_assure_developer_link], developer.php).
 *
 * `wp drive_assure developer-setup --dry-run` reports what it would do; without --dry-run it
 * applies it (for re-runs, or before the first visitor).
 *
 * @package drive-assure
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** The portal's pages, parents before children. */
function drive_assure_dev_pages() {
	// The sections each product line is split into on the hub and in the sidebar.
	$onboarding    = 'Membership onboarding';
	$vertical      = 'Vertical access';
	$transactional = 'Per vertical, no membership';

	$soon = function ( $path, $title, $order, $icon, $summary, $section ) {
		return array(
			'path'     => $path,
			'title'    => $title,
			'template' => DRIVE_ASSURE_DEV_API,
			'order'    => $order,
			'meta'     => array(
				'drive_assure_api_status'  => 'soon',
				'drive_assure_api_section' => $section,
				'drive_assure_api_icon'    => $icon,
				'drive_assure_api_summary' => $summary,
			),
		);
	};

	// A live API whose page is its guide (data/developer/), with no OpenAPI spec yet (WB-1458).
	$guide = function ( $path, $title, $order, $summary, $section, $body ) {
		return array(
			'path'     => $path,
			'title'    => $title,
			'template' => DRIVE_ASSURE_DEV_API,
			'order'    => $order,
			'body'     => $body,
			'meta'     => array(
				'drive_assure_api_status'  => 'live',
				'drive_assure_api_section' => $section,
				'drive_assure_api_icon'    => 'droplets',
				'drive_assure_api_summary' => $summary,
			),
		);
	};

	return array(
		array(
			'path'     => 'developer',
			'title'    => 'Developers',
			'template' => DRIVE_ASSURE_DEV_HUB,
			'order'    => 0,
			'meta'     => array(
				'drive_assure_dev_eyebrow'   => 'Developers',
				'drive_assure_dev_heading'   => 'Build with Drive Assure',
				'drive_assure_dev_intro'     => 'APIs for offering Drive Assure memberships and Way services to your customers. Start in Sandbox, then go live in Production.',
				'drive_assure_dev_cta_label' => 'Talk to an engineer',
				'drive_assure_dev_cta_url'   => '/#demo',
			),
		),

		array(
			'path'     => 'developer/memberships',
			'title'    => 'Drive Assure Memberships',
			'template' => DRIVE_ASSURE_DEV_HUB,
			'order'    => 10,
			'meta'     => array(
				'drive_assure_dev_eyebrow' => 'Developers',
				'drive_assure_dev_intro'   => 'Enroll your customers in Drive Assure memberships, then give members access to Way services: car wash, repair and maintenance, parking, roadside assistance, EV charging and gas.',
			),
		),
		array(
			'path'     => 'developer/memberships/onboarding',
			'title'    => 'Memberships Onboarding',
			'template' => DRIVE_ASSURE_DEV_API,
			'order'    => 10,
			'body'     => 'developer/memberships-onboarding.html',
			'spec'     => 'openapi/memberships-onboarding.json',
			'meta'     => array(
				'drive_assure_api_status'  => 'live',
				'drive_assure_api_section' => $onboarding,
				'drive_assure_api_icon'    => 'id-card',
				'drive_assure_api_summary' => 'Create, update, renew, cancel and look up Drive Assure memberships for your customers.',
			),
		),
		$guide( 'developer/memberships/car-wash', 'Car Wash', 20, 'Let Drive Assure members find car washes and book a wash at their member price, in your own screens and checkout.', $vertical, 'developer/memberships-car-wash.html' ),
		$guide( 'developer/memberships/car-wash-iframe', 'Car Wash iFrame', 25, 'Embed the car wash frame in your web page or app for Drive Assure members. Search, checkout and payment happen in the frame.', $vertical, 'developer/memberships-car-wash-iframe.html' ),
		$soon( 'developer/memberships/repair-maintenance', 'Repair & Maintenance', 30, 'wrench', 'Give Drive Assure members access to repair and maintenance benefits.', $vertical ),
		$soon( 'developer/memberships/parking', 'Parking', 40, 'square-parking', 'Give Drive Assure members access to parking benefits.', $vertical ),
		$soon( 'developer/memberships/roadside', 'Roadside Assistance', 50, 'life-buoy', 'Give Drive Assure members access to roadside assistance.', $vertical ),
		$soon( 'developer/memberships/ev-charging', 'EV Charging Locations', 60, 'zap', 'Help Drive Assure members find EV charging locations.', $vertical ),
		$soon( 'developer/memberships/gas', 'Gas Locations', 70, 'fuel', 'Help Drive Assure members find gas locations.', $vertical ),

		array(
			'path'     => 'developer/transactional',
			'title'    => 'Drive Assure Transactional Services',
			'template' => DRIVE_ASSURE_DEV_HUB,
			'order'    => 20,
			'meta'     => array(
				'drive_assure_dev_eyebrow' => 'Developers',
				'drive_assure_dev_intro'   => 'Offer individual Way services to your customers without a membership: car wash, parking, repair and maintenance, EV charging and gas.',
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
function drive_assure_dev_find( $path ) {
	$parent = 0;
	foreach ( explode( '/', $path ) as $slug ) {
		$found = get_posts(
			array(
				'post_type'   => 'page',
				'name'        => $slug,
				'post_parent' => $parent,
				'post_status' => array( 'publish', 'draft', 'pending', 'private', 'future' ),
				'numberposts' => 1,
				'fields'      => 'ids',
			)
		);
		if ( ! $found ) {
			return 0;
		}
		$parent = (int) $found[0];
	}
	return $parent;
}

/** A bundled data/ file's contents, or ''. */
function drive_assure_dev_file( $relative ) {
	$file = get_template_directory() . '/data/' . $relative;
	return is_readable( $file ) ? (string) file_get_contents( $file ) : '';
}

/** Create the portal pages that do not exist yet, as drafts. Returns report lines. */
function drive_assure_dev_create_pages( $dry_run, &$failed ) {
	$report = array();
	foreach ( drive_assure_dev_pages() as $page ) {
		$label    = 'page /' . $page['path'] . '/';
		$existing = drive_assure_dev_find( $page['path'] );
		if ( $existing ) {
			// A draft an earlier run created but didn't finish (the request died after the
			// insert) gets what it is missing; anything already set is left alone.
			$filled   = 'draft' === get_post_status( $existing ) ? drive_assure_dev_fill( $existing, $page, $dry_run ) : array();
			$report[] = $filled ? ( $dry_run ? 'would complete' : 'complete' ) . " {$label} (" . implode( ', ', $filled ) . ')' : "skip {$label} (already exists)";
			continue;
		}
		if ( $dry_run ) {
			$report[] = "would create {$label} (draft)";
			continue;
		}

		// A child is only created under its parent. If the parent is missing (its own insert
		// failed), skip the child rather than let WordPress put it at the site root.
		$parent_path = dirname( $page['path'] );
		$parent      = '.' === $parent_path ? 0 : drive_assure_dev_find( $parent_path );
		if ( '.' !== $parent_path && ! $parent ) {
			$report[] = "skip {$label} (parent /{$parent_path}/ is missing)";
			$failed   = true;
			continue;
		}
		$id = wp_insert_post(
			array(
				'post_type'    => 'page',
				'post_status'  => 'draft',
				'post_title'   => $page['title'],
				'post_name'    => basename( $page['path'] ),
				'post_parent'  => $parent,
				'menu_order'   => $page['order'],
				'post_content' => wp_slash( ! empty( $page['body'] ) ? drive_assure_dev_file( $page['body'] ) : '' ),
			),
			true
		);
		if ( is_wp_error( $id ) || ! $id ) {
			$report[] = "FAILED to create {$label}";
			$failed   = true;
			continue;
		}
		$report[] = "create {$label} (draft)";
		drive_assure_dev_fill( $id, $page, false );
	}
	return $report;
}

/**
 * Give a page its template, fields and spec - each only where it has none yet. Returns what
 * was (or, in a dry run, would be) filled in.
 */
function drive_assure_dev_fill( $id, $page, $dry_run ) {
	$fill = array();
	if ( '' === (string) get_post_meta( $id, '_wp_page_template', true ) ) {
		$fill['_wp_page_template'] = $page['template'];
	}
	foreach ( $page['meta'] as $key => $value ) {
		if ( '' === (string) get_post_meta( $id, $key, true ) ) {
			$fill[ $key ] = $value;
		}
	}
	if ( ! empty( $page['spec'] ) && '' === (string) get_post_meta( $id, 'drive_assure_api_spec', true ) ) {
		// Stored the way the "OpenAPI spec" box saves it: parsed, then re-encoded.
		$spec = drive_assure_api_spec_json( drive_assure_dev_file( $page['spec'] ) );
		if ( '' !== $spec ) {
			$fill['drive_assure_api_spec'] = wp_slash( $spec );
		}
	}
	if ( ! $dry_run ) {
		foreach ( $fill as $key => $value ) {
			update_post_meta( $id, $key, $value );
		}
	}
	return array_keys( $fill );
}

/** The "How it ships" section from content/swap/home.html, between its two marker comments. */
function drive_assure_dev_home_section() {
	$home = drive_assure_swap_content( 'home' );
	if ( ! preg_match( '~<!-- HOW IT SHIPS -->.*?<!-- /HOW IT SHIPS -->~s', $home, $m ) ) {
		return '';
	}
	return $m[0];
}

/** The Home sections after "How it ships", renumbered: old text => new (higher numbers first). */
function drive_assure_dev_home_renumber() {
	return array(
		'<!-- 09 · DEMO -->'               => '<!-- 10 · DEMO -->',
		'>09 / Book a demo<'               => '>10 / Book a demo<',
		'<!-- 08 · ABOUT + LEADERSHIP -->' => '<!-- 09 · ABOUT + LEADERSHIP -->',
		'>08 / About<'                     => '>09 / About<',
	);
}

/**
 * The page front-page.php shows: the static front page in Settings > Reading, or failing
 * that, the "home" page the WB-1311 swap wrote. Not the "home" slug first - another page
 * could own it.
 */
function drive_assure_dev_front_page() {
	$front = 'page' === get_option( 'show_on_front' ) ? (int) get_option( 'page_on_front' ) : 0;
	return $front ? get_post( $front ) : drive_assure_swap_page( 'home' );
}

/**
 * Add the "How it ships" section to the live Home page, before About. Returns report lines;
 * sets $retry when there is no Home page or section to work with yet.
 */
function drive_assure_dev_add_home_section( $dry_run, &$failed, &$retry ) {
	$page    = drive_assure_dev_front_page();
	$section = drive_assure_dev_home_section();
	if ( ! $page || '' === $section ) {
		$retry = true;
		return array( 'wait Home "How it ships": no Home page or no section in home.html - will retry' );
	}
	$content = (string) $page->post_content;
	if ( false !== strpos( $content, 'id="how-it-ships"' ) ) {
		return array( 'skip Home "How it ships" (already there)' );
	}
	// Before the About section; failing that, before the demo form. The page may have been
	// edited since home.html was made, so look for either marker rather than replace it.
	foreach ( array( '<!-- 08 · ABOUT + LEADERSHIP -->', '<div id="about"', '<!-- 09 · DEMO -->', '<div id="demo"' ) as $marker ) {
		$at = strpos( $content, $marker );
		if ( false !== $at ) {
			break;
		}
	}
	if ( false === $at ) {
		return array( 'skip Home "How it ships" (no About or demo section to put it before)' );
	}
	// The sections after it move up a number, where their labels are still as shipped.
	$rest    = substr( $content, $at );
	$renamed = array();
	foreach ( drive_assure_dev_home_renumber() as $old => $new ) {
		if ( false !== strpos( $rest, $old ) ) {
			$rest      = str_replace( $old, $new, $rest );
			$renamed[] = $new;
		}
	}
	$note = $renamed ? ' and renumber ' . implode( ', ', $renamed ) : ' (sections after it not renumbered: labels changed)';
	if ( $dry_run ) {
		return array( 'would add Home "How it ships" before ' . $marker . $note );
	}
	$saved = wp_update_post(
		wp_slash(
			array(
				'ID'           => $page->ID,
				'post_content' => substr( $content, 0, $at ) . $section . "\n" . $rest,
			)
		),
		true
	);
	if ( is_wp_error( $saved ) || ! $saved ) {
		$failed = true;
		return array( 'FAILED to add Home "How it ships"' );
	}
	return array( 'add Home "How it ships" before ' . $marker . $note . ' (revision kept)' );
}

/** Run both steps. Returns [ 'lines' => report, 'failed' => bool, 'retry' => bool ]. */
function drive_assure_developer_setup( $dry_run = false ) {
	$failed = false;
	$retry  = false;
	// The pages and section are the theme's own markup (inline SVG icons, rgba() colours),
	// which the visitor-level HTML filter would strip on a front-end request.
	$kses = false !== has_filter( 'content_save_pre', 'wp_filter_post_kses' );
	if ( $kses ) {
		kses_remove_filters();
	}
	$lines = array_merge(
		drive_assure_dev_create_pages( $dry_run, $failed ),
		drive_assure_dev_add_home_section( $dry_run, $failed, $retry )
	);
	if ( $kses ) {
		kses_init_filters();
	}
	return array( 'lines' => $lines, 'failed' => $failed, 'retry' => $retry );
}

/**
 * Claim a one-time run - option $key, this setup's unless given (WB-1458's update uses it
 * too) - as "running:<time>". True for exactly one request, straight from
 * the database: a first claim is an INSERT IGNORE (add_option() would overwrite a row another
 * request had just added), and a claim older than ten minutes - its request died - is taken
 * over by an UPDATE that only matches the value read here, so of two requests that both saw
 * it, one gets it.
 */
function drive_assure_dev_claim( $key = 'drive_assure_developer_wb1413' ) {
	global $wpdb;
	$claim = 'running:' . time();
	$state = $wpdb->get_var( $wpdb->prepare( "SELECT option_value FROM {$wpdb->options} WHERE option_name = %s", $key ) );
	if ( null === $state ) {
		$took = $wpdb->query( $wpdb->prepare( "INSERT IGNORE INTO {$wpdb->options} (option_name, option_value, autoload) VALUES (%s, %s, 'off')", $key, $claim ) );
	} elseif ( 0 === strpos( $state, 'running:' ) && time() - (int) substr( $state, 8 ) >= 600 ) {
		$took = $wpdb->update( $wpdb->options, array( 'option_value' => $claim ), array( 'option_name' => $key, 'option_value' => $state ) );
	} else {
		return false;
	}
	wp_cache_delete( $key, 'options' );
	wp_cache_delete( 'notoptions', 'options' );
	return 1 === $took;
}

/**
 * Runs once on a web request's init, after the content swap (40). Not under WP-CLI: WP-CLI
 * fires init before its commands, so running here would make `wp drive_assure developer-setup
 * --dry-run` change the site before it reports - the command does the work there instead.
 *
 * The run is claimed first (drive_assure_dev_claim). A failed save releases the claim; no
 * Home page yet releases it and waits an hour before trying again. Pages already made are
 * skipped on retry.
 */
function drive_assure_developer_setup_wb1413() {
	if ( defined( 'WP_CLI' ) && WP_CLI ) {
		return;
	}
	if ( get_transient( 'drive_assure_developer_wb1413_wait' ) ) {
		return;
	}
	$state = (string) get_option( 'drive_assure_developer_wb1413', '' );
	if ( '' !== $state && 0 !== strpos( $state, 'running:' ) ) {
		return;
	}
	if ( ! drive_assure_dev_claim() ) {
		return;
	}
	$result = drive_assure_developer_setup();
	foreach ( $result['lines'] as $line ) {
		error_log( '[drive-assure] WB-1413 developer setup: ' . $line );
	}
	if ( $result['failed'] || $result['retry'] ) {
		delete_option( 'drive_assure_developer_wb1413' );
		if ( $result['retry'] ) {
			set_transient( 'drive_assure_developer_wb1413_wait', 1, HOUR_IN_SECONDS );
		}
		return;
	}
	update_option( 'drive_assure_developer_wb1413', gmdate( 'c' ), false );
}
add_action( 'init', 'drive_assure_developer_setup_wb1413', 41 );

if ( defined( 'WP_CLI' ) && WP_CLI ) {
	WP_CLI::add_command(
		'drive_assure developer-setup',
		function ( $args, $assoc ) {
			$dry    = ! empty( $assoc['dry-run'] );
			$result = drive_assure_developer_setup( $dry );
			foreach ( $result['lines'] as $line ) {
				WP_CLI::log( $line );
			}
			if ( ! $dry && ! $result['failed'] && ! $result['retry'] ) {
				update_option( 'drive_assure_developer_wb1413', gmdate( 'c' ), false );
			}
			if ( $result['failed'] ) {
				WP_CLI::error( 'Something failed to save - see above.' );
			}
			if ( $result['retry'] ) {
				WP_CLI::warning( 'The Home section was not added - run this again once there is a Home page.' );
			}
			WP_CLI::success( $dry ? 'Dry run - nothing was changed.' : 'Done. The /developer pages are drafts - review and publish them top-down.' );
		},
		array( 'shortdesc' => 'Create the /developer draft pages and add "How it ships" to the Home page (WB-1413). --dry-run only reports.' )
	);
}
