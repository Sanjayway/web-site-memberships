<?php
/**
 * Design content sync, part 2 (WB-1024, WB-1012, WB-1013).
 *
 * Two tools, both safe to run against the live, dashboard-edited site:
 *
 * 1. Drafts - folded into the existing `wp wayadvantage sync-design` / "Create drafts"
 *    button. Adds the Press page, the Join our network page, the press releases and the
 *    "Who's talking about us" names. Everything is created as a DRAFT and only when it
 *    does not exist yet (matched by slug/title, any status).
 *
 * 2. Fill empty fields - `wp wayadvantage fill-empty [--dry-run]` or the "Fill empty
 *    fields" button. Writes the design's value into a field on the published Home page or
 *    an existing industry ONLY when that field is empty. A field that has any value -
 *    including one an editor typed - is never touched. This is how the new consumer-side
 *    mock-up, contact phone and panel buttons get their content without retyping it.
 *
 * Like seed.php, this file is seed data, not template output.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Drafts introduced by this design pass. */
function wa_design_sync_v2_data() {
	return array(
		'pages' => array(
			array(
				'title'    => 'Press',
				'slug'     => 'press',
				'template' => 'page-templates/press.php',
				'meta'     => array(
					'wa_pr_eyebrow'           => 'Press & News',
					'wa_pr_heading'           => 'Way Advantage in the news',
					'wa_pr_body'              => 'Announcements about the Way Advantage membership and the partners who offer it. Way Advantage was previously called Way+, so earlier releases use that name.',
					'wa_pr_contact_title'     => 'Media and partnership inquiries',
					'wa_pr_contact_body'      => 'Interviews, partner stories and brand assets.',
					'wa_pr_contact_cta_label' => 'business@way.com',
					'wa_pr_contact_cta_url'   => 'mailto:business@way.com',
				),
			),
			array(
				'title'    => 'Join our network',
				'slug'     => 'join-our-network',
				'template' => 'page-templates/join-network.php',
				'media'    => array( 'wa_jn_hero_image' => 'network-tow-hero.webp' ),
				'meta'     => array(
					'wa_jn_eyebrow'          => 'For Service Providers',
					'wa_jn_heading'          => 'Grow your business with the Way network',
					'wa_jn_body'             => 'Tow operators, roadside technicians and repair shops: take on jobs from Way’s insurance, fleet and membership partners — dispatched to your phone, paid on time.',
					'wa_jn_cta1_label'       => 'Apply to join',
					'wa_jn_cta1_url'         => '#apply',
					'wa_jn_cta2_label'       => 'How it works',
					'wa_jn_cta2_url'         => '#how',
					'wa_jn_services_eyebrow' => 'Who We’re Looking For',
					'wa_jn_services_heading' => 'Providers who get drivers moving again',
					'wa_jn_services_body'    => 'Independent operators and multi-location businesses are both welcome. Choose the services you offer and the area you cover.',
					'wa_jn_services'         => array(
						array( 'icon' => 'truck', 'name' => 'Towing & Recovery', 'desc' => 'Light- and medium-duty towing, flatbed and winch-outs.' ),
						array( 'icon' => 'life-buoy', 'name' => 'Roadside Assistance', 'desc' => 'Jump starts, tire changes, lockouts and fuel delivery.' ),
						array( 'icon' => 'wrench', 'name' => 'Repair & Maintenance Shops', 'desc' => 'Tow-ins, diagnostics, scheduled service and warrantied repairs.' ),
						array( 'icon' => 'hammer', 'name' => 'Mobile Mechanics', 'desc' => 'On-site repairs that get a stranded driver back on the road.' ),
						array( 'icon' => 'disc-3', 'name' => 'Tire & Glass', 'desc' => 'Replacement and repair for members with protection plans.' ),
						array( 'icon' => 'zap', 'name' => 'EV Roadside', 'desc' => 'Mobile charging and EV-safe towing for electric vehicles.' ),
					),
					'wa_jn_why_eyebrow'      => 'Why Join Way',
					'wa_jn_why_heading'      => 'More jobs, less chasing',
					'wa_jn_why_body'         => 'Way connects 10M+ drivers to help through the insurers, fleets and employers they already trust. When one of them breaks down near you, the job comes to you.',
					'wa_jn_reasons'          => array(
						array( 'icon' => 'briefcase', 'title' => 'Steady job volume', 'desc' => 'Jobs from insurers, fleets and benefits programs — without spending on marketing to find them.' ),
						array( 'icon' => 'smartphone', 'title' => 'Digital dispatch', 'desc' => 'Accept jobs in the app with GPS, vehicle details and live status updates to the driver.' ),
						array( 'icon' => 'banknote', 'title' => 'Clear, reliable payment', 'desc' => 'Agreed rates and electronic payment for completed work.' ),
						array( 'icon' => 'headset', 'title' => 'Provider support, 24/7', 'desc' => 'A team to call about any job, any hour.' ),
					),
					'wa_jn_how_eyebrow'      => 'How It Works',
					'wa_jn_how_heading'      => 'From application to first job',
					'wa_jn_steps'            => array(
						array( 'title' => 'Apply', 'desc' => 'Tell us your services, coverage area and fleet or bay count.' ),
						array( 'title' => 'Get verified', 'desc' => 'We review licensing, insurance and equipment for your services.' ),
						array( 'title' => 'Onboard', 'desc' => 'Set up the provider app, rates and payment details.' ),
						array( 'title' => 'Take jobs', 'desc' => 'Accept dispatches in your area and start getting paid.' ),
					),
					'wa_jn_needs_title'      => 'What you’ll need',
					'wa_jn_needs_body'       => 'Have these ready and approval moves quickly. Requirements vary by service and state — we’ll confirm yours during review.',
					'wa_jn_needs'            => array(
						array( 'text' => 'Registered business with the licenses your services require' ),
						array( 'text' => 'Commercial auto and liability insurance' ),
						array( 'text' => 'Well-maintained trucks, equipment or shop facilities' ),
						array( 'text' => 'A smartphone for each technician or driver' ),
						array( 'text' => 'Background-checked technicians' ),
					),
					'wa_jn_apply_eyebrow'    => 'Apply',
					'wa_jn_apply_heading'    => 'Join the Way network',
					'wa_jn_apply_body'       => 'Tell us about your business. Our provider team reviews every application and will reach out about next steps.',
					'wa_jn_faqs'             => array(
						array( 'q' => 'Does it cost anything to join?', 'a' => 'No. There is no fee to apply or join the Way network.' ),
						array( 'q' => 'How do I receive jobs?', 'a' => 'Jobs are dispatched to the Way provider app with the driver’s location, vehicle and the service needed. Accept the jobs that fit your schedule and coverage area.' ),
						array( 'q' => 'How and when am I paid?', 'a' => 'Rates and payment terms are agreed during onboarding and paid electronically for completed jobs. Our provider team will walk you through the details.' ),
						array( 'q' => 'Can I choose my service area?', 'a' => 'Yes. You set the ZIP codes and services you cover, and can update them as your business grows.' ),
						array( 'q' => 'I run a repair shop, not a tow company. Can I join?', 'a' => 'Yes. Repair and maintenance shops join to receive tow-ins and service appointments from Way members nearby.' ),
					),
					// Where applications go is still open, so the application card stays hidden
					// (no link) until someone sets "Application button link" on this page.
					'wa_jn_apply_cta_label'  => 'Apply to join',
				),
			),
		),
		'news' => array(
			array(
				'title'   => 'For AMAC’s Two Million Members, There’s Now a Smarter Roadside Option: Liberty Lane Powered by Way Advantage',
				'order'   => 10,
				'content' => 'The Association of Mature American Citizens launched Liberty Lane Roadside, a member-exclusive program built on Way’s nationwide network and the Way Advantage app. Two tiers, priced by AMAC for its members - Basic at $72/year and Premier at $99/year - cover towing, flat tires, jump starts, fuel delivery and lockouts for every household resident, plus a car wash benefit.',
				'meta'    => array(
					'wa_news_badge'     => 'Latest',
					'wa_news_date'      => 'August 13, 2026',
					'wa_news_source'    => 'Business Wire',
					'wa_news_url'       => 'https://www.businesswire.com/news/home/20260813466252/en/For-AMACs-Two-Million-Members-Theres-Now-a-Smarter-Roadside-Option-Liberty-Lane-Powered-by-Way-Advantage-Is-More-Than-a-Tow.-Its-a-Retention-Engine.',
					'wa_news_cta_label' => 'Read the release',
				),
			),
			array(
				'title'   => 'Way Roadside Helps Harbor Insurance See Boosts in Revenue and Customer Satisfaction',
				'order'   => 20,
				'content' => 'Oklahoma non-standard carrier Harbor Insurance replaced its legacy roadside provider with Way. Since then, service complaints have dropped, policyholder satisfaction is up, and agents are attaching the membership to more policies.',
				'meta'    => array(
					'wa_news_date'      => 'August 14, 2025',
					'wa_news_source'    => 'PR Newswire',
					'wa_news_quote'     => '“Partnering with Way has boosted customer satisfaction and eliminated complaints we had with our previous Roadside provider.”',
					'wa_news_quote_by'  => 'Hayden McCalman, CEO, Harbor Insurance',
					'wa_news_url'       => 'https://www.prnewswire.com/news-releases/way-roadside-helps-harbor-insurance-see-boosts-in-revenue-and-customer-satisfaction-302529797.html',
					'wa_news_cta_label' => 'Read the release',
				),
			),
			array(
				'title'   => 'Auto Super App Way.com Gives Roadside Assistance the Full Digital Experience with Way+',
				'order'   => 30,
				'content' => 'The launch of the membership now called Way Advantage: parking, car washes and roadside assistance in one monthly plan, with tow trucks dispatched digitally and tracked live in the app.',
				'meta'    => array(
					'wa_news_date'      => 'February 15, 2022',
					'wa_news_source'    => 'GlobeNewswire',
					'wa_news_url'       => 'https://www.globenewswire.com/news-release/2022/02/15/2385376/0/en/Auto-Super-App-Way-com-Gives-Roadside-Assistance-the-Full-Digital-Experience-with-Way.html',
					'wa_news_cta_label' => 'Read the release',
					'wa_news_compact'   => '1',
				),
			),
		),
		// "Who's talking about us" strip. Drafts until marketing confirms each outlet.
		'press' => array( 'FOX', 'CNN', 'Business Insider', 'HuffPost', 'Engadget', 'USA Today', 'Inc.', 'Forbes', 'TechCrunch' ),
	);
}

/** An existing page with this slug or this template, in any status (trash excluded). */
function wa_sync_find_page( $slug, $template ) {
	$statuses = array( 'publish', 'draft', 'pending', 'private', 'future' );
	$found    = get_posts( array(
		'post_type'   => 'page',
		'name'        => $slug,
		'post_status' => $statuses,
		'numberposts' => 1,
		'fields'      => 'ids',
	) );
	if ( ! $found ) {
		$found = get_posts( array(
			'post_type'   => 'page',
			'meta_key'    => '_wp_page_template',
			'meta_value'  => $template,
			'post_status' => $statuses,
			'numberposts' => 1,
			'fields'      => 'ids',
		) );
	}
	return $found ? (int) $found[0] : 0;
}

/**
 * Create the pages, releases and press names that do not exist yet, as drafts. Called at
 * the end of wa_design_sync(), so it shares its report and its dry-run switch.
 */
function wa_design_sync_v2( $dry_run, &$report ) {
	$data = wa_design_sync_v2_data();

	foreach ( $data['pages'] as $page ) {
		if ( wa_sync_find_page( $page['slug'], $page['template'] ) ) {
			$report['skipped'][] = 'Page "' . $page['title'] . '" (already exists)';
			continue;
		}
		$report['created'][] = 'Page "' . $page['title'] . '" (draft)';
		if ( $dry_run ) {
			continue;
		}
		$id = wp_insert_post( array(
			'post_type'   => 'page',
			'post_status' => 'draft',
			'post_title'  => $page['title'],
			'post_name'   => $page['slug'],
		), true );
		if ( is_wp_error( $id ) || ! $id ) {
			continue;
		}
		update_post_meta( $id, '_wp_page_template', $page['template'] );
		foreach ( $page['meta'] as $key => $value ) {
			update_post_meta( $id, $key, $value );
		}
		foreach ( $page['media'] ?? array() as $key => $file ) {
			$media = wa_seed_attachment( $file );
			if ( $media ) {
				update_post_meta( $id, $key, $media );
			}
		}
	}

	foreach ( $data['news'] as $item ) {
		if ( wa_sync_find_by_title( 'wa_news', $item['title'] ) ) {
			$report['skipped'][] = 'Press release "' . $item['title'] . '" (already exists)';
			continue;
		}
		$report['created'][] = 'Press release "' . $item['title'] . '" (draft)';
		if ( $dry_run ) {
			continue;
		}
		$id = wa_sync_insert_draft( 'wa_news', $item['title'], $item['order'], $item['content'] );
		if ( $id ) {
			foreach ( $item['meta'] as $key => $value ) {
				update_post_meta( $id, $key, $value );
			}
		}
	}

	foreach ( $data['press'] as $i => $name ) {
		if ( wa_sync_find_by_title( 'wa_press', $name ) ) {
			$report['skipped'][] = 'Press mention "' . $name . '" (already exists)';
			continue;
		}
		$report['created'][] = 'Press mention "' . $name . '" (draft)';
		if ( ! $dry_run ) {
			wa_sync_insert_draft( 'wa_press', $name, ( $i + 1 ) * 10 );
		}
	}
}

/** Field values the design gives existing, published content. Applied only to empty fields. */
function wa_design_fill_data() {
	$ctas = array(
		'wa_cta_label'  => 'Talk to sales',
		'wa_cta_url'    => '#talk',
		'wa_cta2_label' => 'Read case study',
		'wa_cta2_url'   => '#talk',
	);
	return array(
		'home' => array(
			'wa_group_protection_icon' => 'shield-check',
			'wa_group_savings_icon'    => 'wallet',
			'wa_consumer_tiles'        => array(
				array( 'icon' => 'life-buoy', 'name' => 'Roadside Membership', 'desc' => '24/7 digital dispatch' ),
				array( 'icon' => 'calendar-check', 'name' => 'Maintenance', 'desc' => 'Scheduled service, on time' ),
				array( 'icon' => 'square-parking', 'name' => 'Parking', 'desc' => 'Airports, cities, events' ),
				array( 'icon' => 'droplets', 'name' => 'Car Wash', 'desc' => 'Member rates near you' ),
				array( 'icon' => 'fuel', 'name' => 'Gas', 'desc' => 'Cash back at the pump' ),
				array( 'icon' => 'zap', 'name' => 'EV Charging', 'desc' => '60k+ chargers' ),
			),
			'wa_mock_brand'            => 'Brand X',
			'wa_mock_time'             => '9:41',
			'wa_mock_stats'            => array(
				array( 'label' => 'Savings with your plan', 'value' => '$32.52' ),
				array( 'label' => 'Wallet balance', 'value' => '$13.20' ),
			),
			'wa_mock_plan_label'       => 'Primary plan',
			'wa_mock_plan_title'       => 'Way Advantage Roadside Membership 100',
			'wa_mock_plan_meta'        => array(
				array( 'label' => 'Member ID', 'value' => 'WA4352-352' ),
				array( 'label' => 'Valid through', 'value' => 'Mar 15, 2027' ),
				array( 'label' => 'Status', 'value' => 'Active' ),
			),
			'wa_mock_offers'           => array(
				array( 'text' => '8.3% off oil change', 'action' => 'Redeem' ),
				array( 'text' => '10% off parking', 'action' => 'Redeem' ),
			),
			'wa_mock_plan_cta'         => 'See all benefits',
			'wa_mock_services_label'   => 'Explore more services',
			'wa_mock_services'         => array(
				array( 'icon' => 'truck', 'label' => 'Roadside membership' ),
				array( 'icon' => 'calendar-check', 'label' => 'Maintenance' ),
				array( 'icon' => 'wrench', 'label' => 'Repair' ),
				array( 'icon' => 'square-parking', 'label' => 'Parking' ),
				array( 'icon' => 'droplets', 'label' => 'Car wash' ),
				array( 'icon' => 'fuel', 'label' => 'Gas cashback' ),
				array( 'icon' => 'zap', 'label' => 'EV charging' ),
				array( 'icon' => 'gauge', 'label' => 'Mileage tracker' ),
			),
			'wa_mock_partner_eyebrow'  => 'Partner space',
			'wa_mock_partner_title'    => 'Brand X offers',
			'wa_mock_partner_body'     => 'Your banner, promotions and messaging — renewals, cross-sell, member news.',
			'wa_mock_partner_cta'      => 'See Brand X offers',
			'wa_mock_nav'              => array(
				array( 'icon' => 'house', 'label' => 'Home' ),
				array( 'icon' => 'clipboard-list', 'label' => 'Orders' ),
				array( 'icon' => 'car-front', 'label' => 'Garage' ),
				array( 'icon' => 'message-circle', 'label' => 'Messages' ),
				array( 'icon' => 'user', 'label' => 'Account' ),
			),
			'wa_consumer_callouts'     => array(
				array( 'title' => 'Co-brand lockup', 'desc' => 'Your logo sits beside Way at the top of every screen.' ),
				array( 'title' => 'Partner space', 'desc' => 'A reserved banner slot for your offers, renewals and messaging.' ),
			),
			'wa_contact_phone'         => '+1 (408) 663-5478',
			'wa_voices_more_heading'   => 'And many more',
			'wa_voices_more_body'      => '500+ enterprise partnerships · zero customers lost in 10 years.',
			'wa_voices_more_cta_label' => 'Book a demo',
			'wa_voices_more_cta_url'   => '#talk',
			'wa_press_eyebrow'         => 'Who’s talking about us',
		),
		// Existing industries, matched by anchor. Media values are bundled seed files.
		'industries' => array(
			'carriers'           => $ctas + array( 'media:wa_billboard' => 'hurricane-losses-chart.webp', 'media:wa_quote_logo' => 'logo-travelers.png' ),
			'agencies-preferred' => $ctas + array( 'media:wa_billboard' => 'agency-office.webp' ),
			'mgas'               => $ctas + array( 'media:wa_billboard' => 'mga-billboard-en.webp' ),
			'agencies'           => $ctas + array( 'media:wa_billboard' => 'agency-office.webp' ),
		),
	);
}

/** True when a stored field has no value at all ('0' counts as a value). */
function wa_sync_field_is_empty( $post_id, $key ) {
	if ( ! metadata_exists( 'post', $post_id, $key ) ) {
		return true;
	}
	$value = get_post_meta( $post_id, $key, true );
	if ( is_array( $value ) ) {
		return ! $value;
	}
	return '' === trim( (string) $value );
}

/** Fill the empty fields of one post. Returns lines for the report. */
function wa_sync_fill_post( $post_id, $label, array $values, $dry_run ) {
	$lines = array( 'filled' => array(), 'kept' => array(), 'failed' => array() );
	foreach ( $values as $key => $value ) {
		$is_media = 0 === strpos( $key, 'media:' );
		$field    = $is_media ? substr( $key, 6 ) : $key;
		if ( ! wa_sync_field_is_empty( $post_id, $field ) ) {
			$lines['kept'][] = $label . ': ' . $field . ' (has a value - left as is)';
			continue;
		}
		if ( $dry_run ) {
			$lines['filled'][] = $label . ': ' . $field;
			continue;
		}
		if ( $is_media ) {
			$value = wa_seed_attachment( $value );
			if ( ! $value ) {
				// Leave the field empty so the next run retries, and say so.
				$lines['failed'][] = $label . ': ' . $field . ' (image could not be imported)';
				continue;
			}
		}
		// Reported as filled only once the write succeeded.
		if ( update_post_meta( $post_id, $field, $value ) ) {
			$lines['filled'][] = $label . ': ' . $field;
		} else {
			$lines['failed'][] = $label . ': ' . $field . ' (could not be saved)';
		}
	}
	return $lines;
}

/**
 * Write the design's values into EMPTY fields on the published Home page and the four
 * original industries. Never overwrites. Returns array( 'filled' => [...], 'kept' => [...] ).
 */
function wa_design_fill_empty( $dry_run = false ) {
	$data   = wa_design_fill_data();
	$report = array( 'filled' => array(), 'kept' => array(), 'failed' => array() );

	$home = (int) get_option( 'page_on_front' );
	if ( $home ) {
		$report = array_merge_recursive( $report, wa_sync_fill_post( $home, 'Home', $data['home'], $dry_run ) );
	}
	foreach ( $data['industries'] as $anchor => $values ) {
		$id = wa_sync_find_industry_by_anchor( $anchor );
		if ( $id ) {
			$report = array_merge_recursive( $report, wa_sync_fill_post( $id, 'Industry "' . get_the_title( $id ) . '"', $values, $dry_run ) );
		}
	}
	return $report;
}

// --- WP-CLI ----------------------------------------------------------------
if ( defined( 'WP_CLI' ) && WP_CLI ) {
	WP_CLI::add_command( 'wayadvantage fill-empty', function ( $args, $assoc ) {
		$dry    = ! empty( $assoc['dry-run'] );
		$report = wa_design_fill_empty( $dry );
		foreach ( $report['filled'] as $line ) {
			WP_CLI::log( ( $dry ? 'Would fill: ' : 'Filled: ' ) . $line );
		}
		foreach ( $report['kept'] as $line ) {
			WP_CLI::log( 'Kept: ' . $line );
		}
		foreach ( $report['failed'] as $line ) {
			WP_CLI::warning( 'Not filled: ' . $line . ' - still empty, run again to retry.' );
		}
		WP_CLI::success( $dry ? 'Dry run - nothing was changed.' : 'Done. Only empty fields were written.' );
	} );
}

// --- Dashboard trigger (Tools > Way Advantage content) ------------------------
add_action( 'wa_seed_screen_after', function () {
	echo '<hr><h2>' . esc_html__( 'Fill empty fields with the new design content', 'wayadvantage' ) . '</h2>';

	if ( isset( $_POST['wa_design_fill'] ) && check_admin_referer( 'wa_design_fill' ) ) {
		$done = wa_design_fill_empty( false );
		echo '<div class="notice notice-success"><p>' . esc_html( sprintf( __( 'Done - %d empty field(s) filled.', 'wayadvantage' ), count( $done['filled'] ) ) ) . '</p></div>';
		if ( $done['failed'] ) {
			echo '<div class="notice notice-warning"><p>' . esc_html__( 'These could not be filled and are still empty (run again to retry):', 'wayadvantage' ) . '</p><ul style="list-style:disc;margin-left:20px">';
			foreach ( $done['failed'] as $line ) {
				echo '<li>' . esc_html( $line ) . '</li>';
			}
			echo '</ul></div>';
		}
	}
	$report = wa_design_fill_empty( true );

	echo '<p>' . esc_html__( 'Writes the design\'s text and images into fields on the Home page and the original industries that are still EMPTY: the consumer-side app mock-up and tiles, the contact phone, the membership card icons and the panel buttons. Any field that already has a value is left exactly as it is.', 'wayadvantage' ) . '</p>';
	if ( $report['filled'] ) {
		echo '<p><strong>' . esc_html__( 'Will fill:', 'wayadvantage' ) . '</strong></p><ul style="list-style:disc;margin-left:20px">';
		foreach ( $report['filled'] as $line ) {
			echo '<li>' . esc_html( $line ) . '</li>';
		}
		echo '</ul>';
		echo '<form method="post">';
		wp_nonce_field( 'wa_design_fill' );
		submit_button( __( 'Fill empty fields', 'wayadvantage' ), 'secondary', 'wa_design_fill' );
		echo '</form>';
	} else {
		echo '<p><strong>' . esc_html__( 'Nothing to fill - every one of these fields already has a value.', 'wayadvantage' ) . '</strong></p>';
	}
}, 20 );
