<?php
/**
 * Design content sync (WB-1011) - adds the content introduced by the September 2026 design
 * to an install that was seeded before it existed.
 *
 * Deliberately conservative, because it runs against a live, dashboard-edited site:
 *   - It only CREATES posts that do not exist yet (matched by title or anchor, any status).
 *   - Everything it creates is a DRAFT. Nothing appears on the site until someone reviews
 *     it in the dashboard and clicks Publish (several stats need marketing/legal sign-off).
 *   - It never edits, reorders, publishes or deletes an existing post or field.
 *   - Images come from the theme's bundled assets/seed/ folder and are tagged as seed media,
 *     so `wp wayadvantage restore-media` puts them back after a redeploy.
 *
 * Run it with:   wp wayadvantage sync-design --dry-run   (list what would be created)
 *                wp wayadvantage sync-design             (create the drafts)
 * Or from the dashboard: Tools > Way Advantage content.
 *
 * Like seed.php, this file is seed data, not template output.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** The content added by the September 2026 design. */
function wa_design_sync_data() {
	$talk = '#talk';
	return array(
		'industries' => array(
			array(
				'title'  => 'Fleets',
				'anchor' => 'fleets',
				'order'  => 40,
				'heading'=> 'Roadside built into the fleet',
				'blurb'  => 'Keep delivery vans, service trucks and last-mile vehicles moving: dispatch that reaches a stopped driver fast, and the vehicle care and savings that hold cost per mile down.',
				'packages' => array(
					array( 'icon' => 'life-buoy', 'name' => 'Fleet Roadside Dispatch', 'desc' => 'Tow, jump, tire and lockout for every vehicle, 24/7' ),
					array( 'icon' => 'wrench', 'name' => 'Repair Network', 'desc' => 'Vetted shops with warrantied work and fleet rates' ),
					array( 'icon' => 'calendar-check', 'name' => 'Preventive Maintenance', 'desc' => 'Scheduled service that keeps vans in service' ),
					array( 'icon' => 'fuel', 'name' => 'Fuel & Wash Savings', 'desc' => 'Cash back at the pump and member wash rates' ),
					array( 'icon' => 'gauge', 'name' => 'Mileage Tracker', 'desc' => 'Automatic trip logs for reporting and reimbursement' ),
				),
				'stat_big'      => '100s of 1000s',
				'stat_headline' => "Amazon delivery drivers have access to Way's roadside product, embedded within their vehicles",
				'stats' => array(
					array( 'v' => '24/7', 'k' => 'dispatch for every vehicle in the fleet' ),
					array( 'v' => 'Embedded', 'k' => 'in the tools drivers already use' ),
					array( 'v' => '30 days', 'k' => 'to launch on the app' ),
				),
				'billboard' => 'fleets-amazon-van-v6.webp',
			),
			array(
				'title'  => 'Benefits Companies',
				'anchor' => 'benefits',
				'order'  => 50,
				'heading'=> 'A car benefit employees actually use',
				'blurb'  => 'Add roadside help and everyday car savings to your benefits marketplace or perks platform — a benefit members feel the first time the car won’t start, and every time they fill up.',
				'packages' => array(
					array( 'icon' => 'life-buoy', 'name' => 'Way Advantage Roadside Membership', 'desc' => 'Tow, jump, tire and lockout, 24/7, for the member and their household' ),
					array( 'icon' => 'wallet', 'name' => 'Car Savings', 'desc' => 'Gas, parking, wash and EV charging rates in one place' ),
					array( 'icon' => 'shield-check', 'name' => 'Enhanced Protection', 'desc' => 'Glass, tire and deductible benefits with no claim filing' ),
					array( 'icon' => 'wrench', 'name' => 'Repair Network', 'desc' => 'Vetted shops with transparent, warrantied pricing' ),
					array( 'icon' => 'gauge', 'name' => 'Mileage Tracker', 'desc' => 'Automatic trip logs for deductions and reimbursements' ),
				),
				'stat_headline' => 'Delivered inside your existing benefits portal, or through the Way Advantage app',
				'stats' => array(
					array( 'v' => '24/7', 'k' => 'roadside help for every member' ),
					array( 'v' => 'Embedded', 'k' => 'in the portal members already use' ),
					array( 'v' => '30 days', 'k' => 'to launch on the app' ),
				),
			),
			array(
				'title'  => 'Repair & Maintenance Shops',
				'anchor' => 'repair',
				'order'  => 60,
				'heading'=> 'Keep customers coming back to your bay',
				'blurb'  => 'Offer roadside, protection and savings under your shop’s name, so the next tow, the next service and the next repair come to you instead of the shop down the road.',
				'packages' => array(
					array( 'icon' => 'life-buoy', 'name' => 'Way Advantage Roadside Membership', 'desc' => 'Branded roadside that tows your customers back to your shop' ),
					array( 'icon' => 'calendar-check', 'name' => 'Service Reminders', 'desc' => 'Maintenance prompts that bring cars back on schedule' ),
					array( 'icon' => 'shield-check', 'name' => 'Enhanced Protection', 'desc' => 'Tire, glass and repair coverage you can sell at the counter' ),
					array( 'icon' => 'car-taxi-front', 'name' => 'Onward Mobility', 'desc' => 'Rideshare credit so customers get home while the car is in the bay' ),
					array( 'icon' => 'wallet', 'name' => 'Car Savings', 'desc' => 'Gas, parking and wash rates that keep your name in their pocket' ),
				),
				'stat_headline' => 'Sell it at the counter, on your website, or through the Way Advantage app',
				'stats' => array(
					array( 'v' => '24/7', 'k' => 'dispatch under your brand' ),
					array( 'v' => 'Tow-to-shop', 'k' => 'routing to your location' ),
					array( 'v' => '30 days', 'k' => 'to launch on the app' ),
				),
				'member' => array(
					'eyebrow'    => 'New Revenue Stream',
					'heading'    => 'Sell your own roadside membership and compete with AAA',
					'body'       => 'Launch a monthly or annual membership under your shop’s name. Customers get 24/7 roadside help and car-care perks; you earn recurring revenue, and every tow comes back to your bay instead of someone else’s.',
					'note_title' => 'The risk of doing nothing:',
					'note'       => 'when your customer breaks down with AAA, the tow goes to a AAA-approved repair shop. Once their car is in another bay, you may lose that customer for good.',
					'cta_label'  => 'Launch your membership',
					'cta_url'    => $talk,
					'items'      => array(
						array( 'icon' => 'repeat', 'title' => 'Recurring revenue', 'desc' => 'Monthly or annual plans you price and keep the margin on.' ),
						array( 'icon' => 'badge-check', 'title' => 'Your brand, not a motor club’s', 'desc' => 'Membership cards, app and dispatch all carry your shop’s name.' ),
						array( 'icon' => 'truck', 'title' => 'Tows come to your bay', 'desc' => 'Breakdowns are routed to your location, not the nearest competitor.' ),
						array( 'icon' => 'gift', 'title' => 'Perks that bring them back', 'desc' => 'Member pricing on oil changes, inspections and repairs keeps customers loyal.' ),
					),
				),
			),
			array(
				'title'  => 'Car Washes',
				'anchor' => 'carwash',
				'order'  => 70,
				'heading'=> 'Turn wash members into protected members',
				'blurb'  => 'Add roadside help and car-care protection to your wash club, so members have one more reason to keep their plan — and to keep coming back to your tunnel.',
				'packages' => array(
					array( 'icon' => 'paintbrush', 'name' => 'Paint & Upholstery Coverage', 'desc' => 'Repairs for paint chips, scratches, stains and tears, so a wash member’s car stays looking new' ),
					array( 'icon' => 'life-buoy', 'name' => 'Way Advantage Roadside Membership', 'desc' => 'Tow, jump, tire and lockout, 24/7, bundled into your wash club' ),
					array( 'icon' => 'shield-check', 'name' => 'Enhanced Protection', 'desc' => 'Glass, tire and wheel benefits with no claim filing' ),
					array( 'icon' => 'wallet', 'name' => 'Car Savings', 'desc' => 'Gas, parking and EV charging rates alongside the wash plan' ),
					array( 'icon' => 'scan-eye', 'name' => 'Clean Sensor Reminders', 'desc' => 'Cameras, radar and lidar on driver-assist and self-driving cars need to stay clean — the more advanced the car, the more often it needs a wash' ),
				),
				'stat_headline' => 'Offer it at the pay station, in your app, or through the Way Advantage app',
				'stats' => array(
					array( 'v' => '24/7', 'k' => 'roadside help for every member' ),
					array( 'v' => 'Bundled', 'k' => 'into your existing wash club' ),
					array( 'v' => '30 days', 'k' => 'to launch on the app' ),
				),
				'billboard' => 'carwash-accelerator-v2.webp',
			),
			array(
				'title'  => 'Trade Associations & Non-Profits',
				'anchor' => 'associations',
				'order'  => 80,
				'heading'=> 'A member benefit that funds your mission',
				'blurb'  => 'Your members already trust you. Add a roadside and car-care benefit under your name, and every enrollment becomes recurring, non-dues revenue — while members get help on the road and savings they use every week.',
				'packages' => array(
					array( 'icon' => 'life-buoy', 'name' => 'Way Advantage Roadside Membership', 'desc' => 'Towing, jump starts, flat tires, fuel and lockouts, 24/7, for every household resident' ),
					array( 'icon' => 'badge-check', 'name' => 'Your Brand, Your Program', 'desc' => 'Launch under your association’s name, with plan tiers and pricing you set' ),
					array( 'icon' => 'hand-coins', 'name' => 'Non-Dues Revenue', 'desc' => 'Earn on every enrollment and renewal, without adding staff or claims to manage' ),
					array( 'icon' => 'wallet', 'name' => 'Everyday Car Savings', 'desc' => 'Gas, parking, car wash and repair discounts members feel all year, not just on the roadside' ),
					array( 'icon' => 'shield-check', 'name' => 'Enhanced Protection', 'desc' => 'Auto glass and tire coverage options for premium tiers' ),
				),
				'stat_headline' => 'Offer it in your member portal, at renewal, or through the Way Advantage app',
				'stats' => array(
					array( 'v' => '35,000+', 'k' => 'local service providers' ),
					array( 'v' => 'Every ZIP', 'k' => 'code in the U.S. covered' ),
					array( 'v' => '4.7/5', 'k' => 'customer satisfaction' ),
				),
			),
		),
		'quotes' => array(
			array(
				'person' => 'David Weber',
				'role'   => 'President, AMAC',
				'logo'   => 'logo-amac.png',
				'photo'  => 'person-amac-v4.png',
				'source' => 'Source: Business Wire · Aug 2026',
				'order'  => 100,
				'text'   => 'AMAC members expect more than a toll-free tow number. Liberty Lane gives them a simple experience, a trusted team when they need it most on the road, plus everyday savings they can use whether they’re at the pump, in a parking garage, or planning a road trip.',
			),
		),
		'benefits' => array(
			array( 'group' => 'protection', 'icon' => 'car-taxi-front', 'title' => 'Onward Mobility', 'desc' => 'Rideshare credit to their phone so they still reach their destination', 'after' => 'Rental Reimbursement' ),
			array( 'group' => 'savings', 'icon' => 'gauge', 'title' => 'Mileage Tracker', 'desc' => 'Trip logs for deductions and reimbursements', 'after' => 'Maintenance and Repair' ),
		),
		// Registered as seed media (restored on every boot) so editors can pick them in the
		// dashboard for existing panels: the carriers chart, the English MGA billboard and the
		// Travelers logo for the carriers NDPP callout.
		'media' => array( 'hurricane-losses-chart.webp', 'mga-billboard-en.webp', 'logo-travelers.png' ),
	);
}

/** An existing post of this type with this title, in any status (trash excluded). */
function wa_sync_find_by_title( $post_type, $title ) {
	$found = get_posts( array(
		'post_type'   => $post_type,
		'title'       => $title,
		'numberposts' => 1,
		'post_status' => array( 'publish', 'draft', 'pending', 'private', 'future' ),
		'fields'      => 'ids',
	) );
	return $found ? (int) $found[0] : 0;
}

/** An existing industry using this anchor slug, in any status. */
function wa_sync_find_industry_by_anchor( $anchor ) {
	$found = get_posts( array(
		'post_type'   => 'wa_industry',
		'numberposts' => 1,
		'post_status' => array( 'publish', 'draft', 'pending', 'private', 'future' ),
		'meta_key'    => 'wa_anchor',
		'meta_value'  => $anchor,
		'fields'      => 'ids',
	) );
	return $found ? (int) $found[0] : 0;
}

/** Insert a new draft. Never touches an existing post. */
function wa_sync_insert_draft( $post_type, $title, $order, $content = '' ) {
	$id = wp_insert_post( array(
		'post_type'    => $post_type,
		'post_status'  => 'draft',
		'post_title'   => $title,
		'post_content' => $content,
		'menu_order'   => (int) $order,
	), true );
	return is_wp_error( $id ) ? 0 : (int) $id;
}

/**
 * Take the single-run lock for a real sync. INSERT IGNORE on the unique option_name key is
 * atomic, so two runs started at the same moment cannot both get it (add_option() is not
 * usable as a lock - it upserts). A lock older than 10 minutes belongs to a run that died
 * and is taken over, again atomically.
 */
function wa_sync_lock() {
	global $wpdb;
	$name = 'wa_design_sync_lock';
	$got  = $wpdb->query( $wpdb->prepare( "INSERT IGNORE INTO {$wpdb->options} (option_name, option_value, autoload) VALUES (%s, %s, 'no')", $name, (string) time() ) );
	if ( ! $got ) {
		$since = (string) $wpdb->get_var( $wpdb->prepare( "SELECT option_value FROM {$wpdb->options} WHERE option_name = %s", $name ) );
		if ( '' !== $since && time() - (int) $since > 600 ) {
			$got = $wpdb->query( $wpdb->prepare( "UPDATE {$wpdb->options} SET option_value = %s WHERE option_name = %s AND option_value = %s", (string) time(), $name, $since ) );
		}
	}
	wp_cache_delete( $name, 'options' );
	wp_cache_delete( 'notoptions', 'options' );
	return (bool) $got;
}

/** Release the single-run lock. */
function wa_sync_unlock() {
	delete_option( 'wa_design_sync_lock' );
}

/**
 * Create whatever the design added and this install does not have yet, as drafts.
 * With $dry_run, only report. Returns array( 'created' => [...], 'skipped' => [...] ).
 */
function wa_design_sync( $dry_run = false ) {
	$data   = wa_design_sync_data();
	$report = array( 'created' => array(), 'skipped' => array(), 'busy' => false );

	// One real run at a time, so two runs started together cannot both pass the
	// "does it already exist" checks below and create the same draft twice.
	if ( ! $dry_run && ! wa_sync_lock() ) {
		$report['busy'] = true;
		return $report;
	}

	foreach ( $data['industries'] as $item ) {
		if ( wa_sync_find_industry_by_anchor( $item['anchor'] ) || wa_sync_find_by_title( 'wa_industry', $item['title'] ) ) {
			$report['skipped'][] = 'Industry "' . $item['title'] . '" (already exists)';
			continue;
		}
		$report['created'][] = 'Industry "' . $item['title'] . '" (draft)';
		if ( $dry_run ) {
			continue;
		}
		$id = wa_sync_insert_draft( 'wa_industry', $item['title'], $item['order'] );
		if ( ! $id ) {
			continue;
		}
		update_post_meta( $id, 'wa_tab_label', $item['title'] );
		update_post_meta( $id, 'wa_anchor', $item['anchor'] );
		update_post_meta( $id, 'wa_heading', $item['heading'] );
		update_post_meta( $id, 'wa_blurb', $item['blurb'] );
		update_post_meta( $id, 'wa_packages', $item['packages'] );
		update_post_meta( $id, 'wa_stats', $item['stats'] );
		update_post_meta( $id, 'wa_stat_big', $item['stat_big'] ?? '' );
		update_post_meta( $id, 'wa_stat_headline', $item['stat_headline'] ?? '' );
		update_post_meta( $id, 'wa_cta_label', 'Talk to sales' );
		update_post_meta( $id, 'wa_cta_url', '#talk' );
		update_post_meta( $id, 'wa_cta2_label', 'See how it ships' );
		update_post_meta( $id, 'wa_cta2_url', '#deliver' );
		if ( ! empty( $item['billboard'] ) ) {
			$media = wa_seed_attachment( $item['billboard'] );
			if ( $media ) {
				update_post_meta( $id, 'wa_billboard', $media );
			}
		}
		if ( ! empty( $item['member'] ) ) {
			$m = $item['member'];
			update_post_meta( $id, 'wa_member_eyebrow', $m['eyebrow'] );
			update_post_meta( $id, 'wa_member_heading', $m['heading'] );
			update_post_meta( $id, 'wa_member_body', $m['body'] );
			update_post_meta( $id, 'wa_member_note_title', $m['note_title'] );
			update_post_meta( $id, 'wa_member_note', $m['note'] );
			update_post_meta( $id, 'wa_member_cta_label', $m['cta_label'] );
			update_post_meta( $id, 'wa_member_cta_url', $m['cta_url'] );
			update_post_meta( $id, 'wa_member_items', $m['items'] );
		}
	}

	foreach ( $data['quotes'] as $q ) {
		$exists = wa_sync_find_by_title( 'wa_quote', $q['person'] );
		if ( ! $exists ) {
			$by_person = get_posts( array(
				'post_type'   => 'wa_quote',
				'numberposts' => 1,
				'post_status' => array( 'publish', 'draft', 'pending', 'private', 'future' ),
				'meta_key'    => 'wa_person',
				'meta_value'  => $q['person'],
				'fields'      => 'ids',
			) );
			$exists = $by_person ? (int) $by_person[0] : 0;
		}
		if ( $exists ) {
			$report['skipped'][] = 'Quote "' . $q['person'] . '" (already exists)';
			continue;
		}
		$report['created'][] = 'Quote "' . $q['person'] . '" (draft)';
		if ( $dry_run ) {
			continue;
		}
		$id = wa_sync_insert_draft( 'wa_quote', $q['person'], $q['order'], $q['text'] );
		if ( ! $id ) {
			continue;
		}
		update_post_meta( $id, 'wa_person', $q['person'] );
		update_post_meta( $id, 'wa_role', $q['role'] );
		update_post_meta( $id, 'wa_source_label', $q['source'] );
		$logo = wa_seed_attachment( $q['logo'] );
		if ( $logo ) {
			update_post_meta( $id, 'wa_logo', $logo );
		}
		$photo = wa_seed_attachment( $q['photo'] );
		if ( $photo ) {
			set_post_thumbnail( $id, $photo );
		}
	}

	foreach ( $data['benefits'] as $b ) {
		if ( wa_sync_find_by_title( 'wa_benefit', $b['title'] ) ) {
			$report['skipped'][] = 'Benefit "' . $b['title'] . '" (already exists)';
			continue;
		}
		$report['created'][] = 'Benefit "' . $b['title'] . '" (draft)';
		if ( $dry_run ) {
			continue;
		}
		// Slot it straight after its neighbour in the design, without renumbering anything.
		$after = wa_sync_find_by_title( 'wa_benefit', $b['after'] );
		$order = $after ? (int) get_post_field( 'menu_order', $after ) + 1 : 999;
		$id    = wa_sync_insert_draft( 'wa_benefit', $b['title'], $order );
		if ( $id ) {
			update_post_meta( $id, 'wa_group', $b['group'] );
			update_post_meta( $id, 'wa_icon', $b['icon'] );
			update_post_meta( $id, 'wa_desc', $b['desc'] );
		}
	}

	foreach ( $data['media'] as $file ) {
		$existing = get_posts( array(
			'post_type'   => 'attachment',
			'post_status' => 'inherit',
			'numberposts' => 1,
			'meta_key'    => '_wa_seed_file',
			'meta_value'  => $file,
			'fields'      => 'ids',
		) );
		if ( $existing ) {
			$report['skipped'][] = 'Media "' . $file . '" (already in the Media Library)';
			continue;
		}
		$report['created'][] = 'Media "' . $file . '" (Media Library)';
		if ( ! $dry_run ) {
			wa_seed_attachment( $file );
		}
	}

	// WB-1024 / WB-1012 / WB-1013: Press and Join our network pages, press releases and
	// press names (inc/content-sync-v2.php). Same rules - drafts only, missing items only.
	if ( function_exists( 'wa_design_sync_v2' ) ) {
		wa_design_sync_v2( $dry_run, $report );
	}

	// WB-1207: Resources page, resource types and the insurance resources
	// (inc/content-sync-resources.php). Same rules - drafts only, missing items only.
	if ( function_exists( 'wa_design_sync_resources' ) ) {
		wa_design_sync_resources( $dry_run, $report );
	}

	// WB-1412: developer portal - the /developer hub, product lines and API pages
	// (inc/content-sync-developer.php). Same rules - drafts only, missing items only.
	if ( function_exists( 'wa_design_sync_developer' ) ) {
		wa_design_sync_developer( $dry_run, $report );
	}

	if ( ! $dry_run ) {
		wa_sync_unlock();
	}
	return $report;
}

// --- WP-CLI ----------------------------------------------------------------
if ( defined( 'WP_CLI' ) && WP_CLI ) {
	WP_CLI::add_command( 'wayadvantage sync-design', function ( $args, $assoc ) {
		$dry    = ! empty( $assoc['dry-run'] );
		$report = wa_design_sync( $dry );
		if ( ! empty( $report['busy'] ) ) {
			WP_CLI::error( 'Another sync-design run is in progress - try again in a minute. Nothing was changed.' );
		}
		foreach ( $report['created'] as $line ) {
			WP_CLI::log( ( $dry ? 'Would create: ' : 'Created: ' ) . $line );
		}
		foreach ( $report['skipped'] as $line ) {
			WP_CLI::log( 'Skipped: ' . $line );
		}
		WP_CLI::success( $dry ? 'Dry run - nothing was changed.' : 'Done. New items are drafts - review and publish them in the dashboard.' );
	} );
}

// --- Dashboard trigger (Tools > Way Advantage content) ------------------------
add_action( 'wa_seed_screen_after', function () {
	echo '<hr><h2>' . esc_html__( 'Add new design content (September 2026)', 'wayadvantage' ) . '</h2>';

	if ( isset( $_POST['wa_design_sync'] ) && check_admin_referer( 'wa_design_sync' ) ) {
		$done = wa_design_sync( false );
		if ( ! empty( $done['busy'] ) ) {
			echo '<div class="notice notice-warning"><p>' . esc_html__( 'Another run is already in progress - nothing was changed. Try again in a minute.', 'wayadvantage' ) . '</p></div>';
		} else {
			echo '<div class="notice notice-success"><p>' . esc_html__( 'Done. New items are drafts - review and publish them:', 'wayadvantage' ) . '</p><ul style="list-style:disc;margin-left:20px">';
			foreach ( $done['created'] as $line ) {
				echo '<li>' . esc_html( $line ) . '</li>';
			}
			echo '</ul></div>';
		}
	}
	// Always show what is still missing (a dry run - changes nothing).
	$report = wa_design_sync( true );

	echo '<p>' . esc_html__( 'Adds the industries, partner quote, benefits, images, press releases, press names and the Press and Join our network pages introduced by the new design. Everything is created as a draft; nothing existing is changed.', 'wayadvantage' ) . '</p>';
	if ( $report['created'] ) {
		echo '<p><strong>' . esc_html__( 'Will create:', 'wayadvantage' ) . '</strong></p><ul style="list-style:disc;margin-left:20px">';
		foreach ( $report['created'] as $line ) {
			echo '<li>' . esc_html( $line ) . '</li>';
		}
		echo '</ul>';
		echo '<form method="post">';
		wp_nonce_field( 'wa_design_sync' );
		submit_button( __( 'Create drafts', 'wayadvantage' ), 'secondary', 'wa_design_sync' );
		echo '</form>';
	} else {
		echo '<p><strong>' . esc_html__( 'Nothing to add - this site already has all of it.', 'wayadvantage' ) . '</strong></p>';
	}
} );
