<?php
/**
 * One-time content seeder.
 *
 * The templates hold no copy, so a fresh install renders an empty shell. This seeder
 * writes the approved launch content into the database ONCE, giving the marketing team a
 * populated dashboard to edit rather than a blank one.
 *
 * Run it with:   wp wayadvantage seed
 * Or from the dashboard: Tools > Way Advantage content.
 *
 * It is idempotent by option flag - re-running does nothing unless you pass --force,
 * which is destructive to edits made in the dashboard. This file is the ONLY place in the
 * theme that contains marketing copy, and it is seed data, not template output.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const WA_SEED_FLAG = 'wa_content_seeded';

function wa_seed_content( $force = false ) {
	if ( get_option( WA_SEED_FLAG ) && ! $force ) {
		return array( 'skipped' => true );
	}

	$log = array();

	// --- Pages -------------------------------------------------------------
	// Legal pages carry a starter body from data/legal-*.html; the home and Embedded API
	// pages get their copy from ACF-style meta below, so their body stays empty.
	$pages = array(
		'home'         => array( 'title' => 'Home', 'template' => '' ),
		'embedded-api' => array( 'title' => 'Embedded API', 'template' => 'page-templates/embedded-api.php' ),
		'terms'        => array( 'title' => 'Terms of service', 'template' => '', 'body' => 'legal-terms.html' ),
		'privacy'      => array( 'title' => 'Privacy policy', 'template' => '', 'body' => 'legal-privacy.html' ),
		'cookies'      => array( 'title' => 'Cookie policy', 'template' => '', 'body' => 'legal-cookies.html' ),
	);
	$page_ids = array();
	foreach ( $pages as $slug => $config ) {
		$existing = get_page_by_path( $slug );

		$body = '';
		if ( ! empty( $config['body'] ) ) {
			$file = WA_THEME_DIR . '/data/' . $config['body'];
			if ( is_readable( $file ) ) {
				$body = (string) file_get_contents( $file );
			}
		}

		$id = $existing ? $existing->ID : wp_insert_post( array(
			'post_type'    => 'page',
			'post_status'  => 'publish',
			'post_title'   => $config['title'],
			'post_name'    => $slug,
			'post_content' => wp_slash( $body ),
		) );

		// Fill a legal body on an existing page ONLY when it is still empty. A revised
		// policy pasted into the dashboard is never overwritten - not even by --force.
		if ( $existing && '' !== $body && '' === trim( (string) $existing->post_content ) ) {
			wp_update_post( array( 'ID' => $id, 'post_content' => wp_slash( $body ) ) );
		}

		if ( $config['template'] ) {
			update_post_meta( $id, '_wp_page_template', $config['template'] );
		}
		$page_ids[ $slug ] = $id;
	}
	update_option( 'show_on_front', 'page' );
	update_option( 'page_on_front', $page_ids['home'] );
	$log[] = 'pages';

	// --- Home page section copy -------------------------------------------
	$home = $page_ids['home'];
	$home_meta = array(
		'wa_hero_toggle_b_label' => 'Companies',
		'wa_hero_toggle_d_label' => 'Consumers',
		'wa_hero_b_eyebrow' => 'Way advantage',
		'wa_hero_b_heading' => "Roadside benefits\nthat drive *policy\nrenewals*",
		'wa_hero_b_body'    => 'Carriers, non-standard MGAs and agencies offer branded 24/7 roadside assistance and everyday car savings through iFrame, API or Way Advantage app integrations with leading policy systems.',
		'wa_hero_b_trust_label' => 'active drivers',
		'wa_hero_b_trust_value' => '11M+',
		'wa_hero_b_chips'   => array(
			array( 'text' => 'iFrame embed', 'icon' => 'code-xml' ),
			array( 'text' => 'Embedded API', 'icon' => 'plug' ),
			array( 'text' => 'Way Advantage app', 'icon' => 'smartphone' ),
		),
		'wa_hero_b_cta1_label' => 'Get in Touch',
		'wa_hero_b_cta1_url'   => '#talk',
		'wa_hero_b_cta2_label' => 'See solutions',
		'wa_hero_b_cta2_url'   => '#business',
		'wa_hero_b_stats' => array(
			array( 'v' => '10M+', 'k' => 'active drivers' ),
			array( 'v' => '500+', 'k' => 'enterprise partners' ),
			array( 'v' => '24 hours', 'k' => 'for Save Money to go live' ),
		),
		'wa_hero_d_eyebrow' => 'For drivers',
		'wa_hero_d_heading' => 'When the car lets you down, your family is not stranded.',
		'wa_hero_d_body'    => '24/7 help the moment you break down, and cash back when nothing is wrong - parking, washes, gas and charging. Sign in with your partner plan to see what is included for you.',
		'wa_signin_heading' => 'Sign in to see your benefits',
		'wa_signin_body'    => 'Your plan comes from your insurer, employer, dealer or shop. Sign in and we will load exactly what they have included.',
		'wa_signin_cta'     => 'Sign in to Way Advantage',
		'wa_signin_footnote'=> 'No code? Your partner sends one at enrollment.',
		'wa_signin_tiles'   => array(
			array( 'icon' => 'life-buoy', 'text' => 'Roadside membership' ),
			array( 'icon' => 'wrench', 'text' => 'Maintenance' ),
			array( 'icon' => 'hammer', 'text' => 'Repair' ),
			array( 'icon' => 'gauge', 'text' => 'Mileage tracker' ),
			array( 'icon' => 'square-parking', 'text' => 'Parking' ),
			array( 'icon' => 'droplets', 'text' => 'Car wash' ),
			array( 'icon' => 'fuel', 'text' => 'Gas cashback' ),
			array( 'icon' => 'zap', 'text' => 'EV charging' ),
		),
		'wa_marquee_label'    => '500+ enterprise partnerships',
		'wa_business_eyebrow' => 'Who We Help Grow',
		'wa_business_heading' => 'Built for the businesses drivers already trust',
		'wa_business_body'    => 'Same catalog, three ways to ship it: an iFrame in your portal, the API in your own product, or the Way Advantage app in your customers’ hands.',
		'wa_catalog_eyebrow'  => 'Way Advantage Membership Features',
		'wa_catalog_heading'  => 'Peace of mind for the family first. Everyday savings right behind it.',
		'wa_catalog_body'     => 'The full Way Advantage membership, attachable to your program: help that reaches a stranded family fast and pays out without a claim filing, plus cashback on the car expenses they already have.',
		'wa_group_protection_title' => 'Peace of Mind',
		'wa_group_protection_body'  => 'The moments that decide whether a customer stays with you - a family on the shoulder at night, a cracked windshield, a repair they did not plan for. Most benefits pay out with no claim filing.',
		'wa_group_savings_title'    => 'Everyday Savings',
		'wa_group_savings_body'     => 'Cashback and member rates on the car expenses 10M+ drivers already have - the reason the app stays on the home screen between events.',
		'wa_deliver_eyebrow'  => 'How It Ships',
		'wa_deliver_heading'  => 'Three ways to put Way Advantage in front of your customers',
		'wa_drivers_eyebrow'  => 'The Consumer Side',
		'wa_drivers_heading'  => '11+ million drivers count on Way when the car lets them down',
		'wa_drivers_body'     => 'That is the network your customers plug into: 24/7 roadside dispatch and vetted repair when a family needs it, plus covered airport lots from $6.99/day, washes, cash back at the pump and EV charging - all in the Way Advantage app, under your brand.',
		'wa_voices_eyebrow'   => 'In Their Words',
		'wa_voices_heading'   => 'Way partners on record',
		'wa_voices_body'      => 'Verified quotes from public partnership announcements and press releases.',
		'wa_press_eyebrow'    => 'Who Is Talking About Us',
		'wa_contact_heading'  => 'Let’s Talk Growth',
		'wa_contact_points_intro' => 'Simply fill out the form and connect with our team to:',
		'wa_contact_email_label'  => 'Email',
		'wa_contact_phone_label'  => 'Phone',
		'wa_contact_body'     => 'We’ll connect within 24 hours to explore how Way can drive more revenue for your business.',
		'wa_contact_points'   => array(
			array( 'text' => 'See how Way Advantage fits your book of business' ),
			array( 'text' => 'Walk the iFrame, API and app options with an engineer' ),
			array( 'text' => 'Get a program quote tailored to your volume' ),
		),
		'wa_form_heading'  => 'Add roadside value to every policy.',
		'wa_form_intro'    => 'Tell us about your business. Our insurance partnerships team will reply for an introduction.',
		'wa_form_cta'      => 'Get in Touch',
		'wa_form_footnote' => 'By submitting this contact form, you consent to Way processing your personal data to respond to your inquiry.',
		'wa_form_success'  => 'Thanks - our team will contact you within 1 business day to discuss your program.',
		'wa_form_biz_types' => array(
			array( 'text' => 'Insurance carrier' ),
			array( 'text' => 'Insurance MGA' ),
			array( 'text' => 'Preferred insurance agency' ),
			array( 'text' => 'Non-standard insurance agency' ),
		),
	);
	// The results strip under the hero, the same as an existing site gets it (WB-1801).
	$home_meta += wa_wb1801_proof();
	foreach ( $home_meta as $key => $value ) {
		update_post_meta( $home, $key, $value );
	}
	$log[] = 'home sections';

	// --- Embedded API page -------------------------------------------------
	$api_meta = array(
		'wa_api_eyebrow'   => 'Embedded API',
		'wa_api_heading'   => 'Every Way vertical, as REST endpoints you own',
		'wa_api_body'      => 'Build the interface yourself and call Way for the supply. Sandbox keys on day one, webhooks and reporting included.',
		'wa_api_notice'    => 'The embedded API is launching in approximately 90 days. Sandbox access is available now for partners in scoping.',
		'wa_api_cta_label' => 'Talk to an engineer',
		'wa_api_cta_url'   => 'mailto:wayadvantagetechsupport@way.com',
	);
	foreach ( $api_meta as $key => $value ) {
		update_post_meta( $page_ids['embedded-api'], $key, $value );
	}

	// --- Industries --------------------------------------------------------
	$industries = array(
		array(
			'title'  => 'Insurance Carriers',
			'anchor' => 'carriers',
			'heading'=> 'Protection-led auto services for carriers',
			'blurb'  => 'Keep policyholders covered between claims with roadside, storm protection and vehicle care - then add the savings that make renewal easy.',
			'packages' => array(
				array( 'icon' => 'life-buoy', 'name' => 'Way Advantage Roadside Membership', 'desc' => 'Digital dispatch with live tow tracking, 24/7' ),
				array( 'icon' => 'cloud-lightning', 'name' => 'Hurricane Parking', 'desc' => 'Move insured vehicles out of harm before landfall' ),
				array( 'icon' => 'wrench', 'name' => 'Repair Network', 'desc' => 'Vetted shops and warrantied work after a claim' ),
				array( 'icon' => 'gauge', 'name' => 'Mileage Tracker', 'desc' => 'Automatic trip logs for usage-based programs' ),
				array( 'icon' => 'wallet', 'name' => 'Car Savings', 'desc' => 'Gas, parking and wash rates that offset the premium' ),
			),
			'stat_big' => '$14.3B',
			'stat_headline' => 'Auto catastrophe losses over the last 10 years',
			'stats' => array(
				array( 'v' => 'Millions', 'k' => 'saved by Travelers with Way NDPP' ),
				array( 'v' => 'Higher', 'k' => 'policyholder retention' ),
			),
			'quote' => 'Travelers saves millions with the Way Natural Disaster Parking Program (NDPP) - and sees an increase in retention.',
			'quote_by' => 'Way Natural Disaster Parking Program',
			'video' => 'hurricane-parking.mp4',
			'video_poster' => 'hurricane-parking-still.webp',
			'video_title' => 'Move your vehicle to higher ground',
			'video_note' => 'Hurricane Parking in action - how carriers move insured vehicles before landfall.',
		),
		array(
			'title'  => 'Preferred Insurance Agencies',
			'anchor' => 'agencies-preferred',
			'heading'=> 'Retention tools for preferred agencies',
			'blurb'  => 'Give every household a reason to stay past renewal: help on the roadside tonight, savings on the car all year.',
			'packages' => array(
				array( 'icon' => 'life-buoy', 'name' => 'Way Advantage Roadside Membership', 'desc' => 'Sign and Drive dispatch your producers can offer on any policy' ),
				array( 'icon' => 'shield-check', 'name' => 'Enhanced Protection', 'desc' => 'Glass, tire and deductible benefits with no claim filing' ),
				array( 'icon' => 'wrench', 'name' => 'Repair Network', 'desc' => 'Vetted shops with transparent, warrantied pricing' ),
				array( 'icon' => 'wallet', 'name' => 'Car Savings', 'desc' => 'Gas, parking and wash rates as a retention perk' ),
				array( 'icon' => 'gauge', 'name' => 'Mileage Tracker', 'desc' => 'Trip logs for deductions and reimbursements' ),
			),
			'stat_headline' => 'Pre-integrated with Momentum, Salesforce and proprietary agency systems',
			'stats' => array(
				array( 'v' => '60%+', 'k' => 'membership attachment' ),
				array( 'v' => 'NPS 89', 'k' => 'member satisfaction' ),
				array( 'v' => '30 days', 'k' => 'to launch on the app' ),
			),
		),
		array(
			'title'  => 'Non-Standard MGAs',
			'anchor' => 'mgas',
			'heading'=> 'Program protection for non-standard MGAs',
			'blurb'  => 'Differentiate a program with embedded protection and loss-avoidance - many ancillary products to choose from, and nothing new for your partners to build.',
			'packages' => array(
				array( 'icon' => 'shield-check', 'name' => 'Enhanced Protection', 'desc' => 'Roadside and vehicle-care riders on every program' ),
				array( 'icon' => 'cloud-lightning', 'name' => 'Hurricane Parking', 'desc' => 'Turnkey loss-avoidance program for cat season' ),
				array( 'icon' => 'wrench', 'name' => 'Repair Network', 'desc' => 'Vetted shops with transparent, warrantied pricing' ),
				array( 'icon' => 'bar-chart-3', 'name' => 'Program Reporting', 'desc' => 'Attach, usage and loss-avoidance by cohort' ),
				array( 'icon' => 'wallet', 'name' => 'Car Savings', 'desc' => 'Everyday value that keeps the policy sticky' ),
			),
			'stat_headline' => 'Pre-integrated with Insuresoft, Informins and other policy administration systems',
			'stats' => array(
				// Results are "up to", with the average where we have one (WB-1806).
				array( 'v' => 'Up to 55%', 'k' => 'roadside membership attachment (30% average)' ),
				array( 'v' => 'Up to 43%', 'k' => 'attachment of other ancillary protection services' ),
				array( 'v' => 'Up to 32%', 'k' => 'retention lift' ),
				array( 'v' => '30 days', 'k' => 'to launch on the app' ),
			),
			'billboard' => 'mga-billboard.webp',
			'quote' => 'Partnering with Way has boosted customer satisfaction and eliminated complaints we had with our previous roadside provider. Attachment rates are up - better retention, strong conversion, and a seamless experience for our team and customers.',
			'quote_by' => 'Hayden McCalman, CEO, Harbor Insurance',
			'video' => 'bridger-way.mp4',
			'video_poster' => 'bridger-way-still.webp',
			'video_title' => 'Why Bridger partnered with Way',
			'video_note' => 'Kimo Winterbottom, CEO of Bridger Insurance, on what changed after embedding Way roadside into the program.',
		),
		array(
			'title'  => 'Non-Standard Insurance Agencies',
			'anchor' => 'agencies',
			'heading'=> 'Retention tools for non-standard agencies',
			'blurb'  => 'Give every household a reason to stay past renewal: help on the roadside tonight, savings on the car all year.',
			'packages' => array(
				array( 'icon' => 'life-buoy', 'name' => 'Way Advantage Roadside Membership', 'desc' => 'Sign and Drive dispatch your producers can offer on any policy' ),
				array( 'icon' => 'shield-check', 'name' => 'Enhanced Protection', 'desc' => 'Glass, tire and deductible benefits with no claim filing' ),
				array( 'icon' => 'wrench', 'name' => 'Repair Network', 'desc' => 'Vetted shops with transparent, warrantied pricing' ),
				array( 'icon' => 'wallet', 'name' => 'Car Savings', 'desc' => 'Gas, parking and wash rates as a retention perk' ),
				array( 'icon' => 'gauge', 'name' => 'Mileage Tracker', 'desc' => 'Trip logs for deductions and reimbursements' ),
			),
			'stat_headline' => 'Pre-integrated with Momentum, Salesforce and proprietary agency systems',
			'stats' => array(
				array( 'v' => '60%+', 'k' => 'membership attachment' ),
				array( 'v' => 'NPS 89', 'k' => 'member satisfaction' ),
				array( 'v' => '30 days', 'k' => 'to launch on the app' ),
			),
		),
	);

	$order = 0;
	foreach ( $industries as $item ) {
		$id = wa_seed_post( 'wa_industry', $item['title'], $order );
		$order += 10;
		update_post_meta( $id, 'wa_tab_label', $item['title'] );
		update_post_meta( $id, 'wa_anchor', $item['anchor'] );
		update_post_meta( $id, 'wa_heading', $item['heading'] );
		update_post_meta( $id, 'wa_blurb', $item['blurb'] );
		update_post_meta( $id, 'wa_packages', $item['packages'] );
		update_post_meta( $id, 'wa_stats', $item['stats'] );
		update_post_meta( $id, 'wa_stat_big', $item['stat_big'] ?? '' );
		update_post_meta( $id, 'wa_stat_headline', $item['stat_headline'] ?? '' );
		update_post_meta( $id, 'wa_quote', $item['quote'] ?? '' );
		update_post_meta( $id, 'wa_quote_by', $item['quote_by'] ?? '' );
		update_post_meta( $id, 'wa_video_title', $item['video_title'] ?? '' );
		update_post_meta( $id, 'wa_video_note', $item['video_note'] ?? '' );
		foreach ( array( 'billboard' => 'wa_billboard', 'video' => 'wa_video', 'video_poster' => 'wa_video_poster' ) as $src => $meta ) {
			if ( ! empty( $item[ $src ] ) ) {
				$attachment = wa_seed_attachment( $item[ $src ] );
				if ( $attachment ) {
					update_post_meta( $id, $meta, $attachment );
				}
			}
		}
	}
	$log[] = count( $industries ) . ' industries';

	// --- Membership benefits ----------------------------------------------
	$benefits = array(
		array( 'protection', 'life-buoy', 'Towing and Roadside Membership', 'Full Sign and Drive benefit, digital dispatch, live ETA' ),
		array( 'protection', 'shield-check', 'Glass and Windshield Breakage', '$100-$500 cash payout, no claim filing' ),
		array( 'protection', 'circle-dot', 'Tire Damage', '$50-$250 cash payout, no claim filing' ),
		array( 'protection', 'receipt', 'Auto Deductible Reimbursement', 'Deductible covered back to the member after a claim' ),
		array( 'protection', 'car', 'Rental Reimbursement', 'Keeps them moving while the car is in the shop' ),
		array( 'protection', 'heart-pulse', 'AD&D Coverage', 'Accidental death and dismemberment protection' ),
		array( 'protection', 'briefcase', 'Job Loss Coverage', 'Membership and payments protected between jobs' ),
		array( 'protection', 'stethoscope', 'Telemedicine', '24/7 virtual care for the whole household' ),
		array( 'protection', 'cloud-lightning', 'Storm and Hurricane Parking', 'Move vehicles to covered structures before landfall' ),
		array( 'savings', 'fuel', 'Gas', 'Cash back at the pump nationwide' ),
		array( 'savings', 'square-parking', 'Parking', 'Airport, city and event lots from $6.99/day' ),
		array( 'savings', 'droplets', 'Car Wash', 'Member rates at washes nationwide' ),
		array( 'savings', 'zap', 'EV Charging', 'Member pricing across 60k+ chargers' ),
		array( 'savings', 'wrench', 'Oil Change', 'Discounted service at partner shops' ),
		array( 'savings', 'clipboard-check', '100-Point Annual Inspection', 'Free yearly health check on the vehicle' ),
		array( 'savings', 'phone-call', 'Free Mechanics Hotline', 'Talk to a real mechanic before paying for anything' ),
		array( 'savings', 'hammer', 'Maintenance and Repair', 'Vetted shops, transparent pricing, warrantied work' ),
	);
	$order = 0;
	foreach ( $benefits as $b ) {
		$id = wa_seed_post( 'wa_benefit', $b[2], $order );
		$order += 10;
		update_post_meta( $id, 'wa_group', $b[0] );
		update_post_meta( $id, 'wa_icon', $b[1] );
		update_post_meta( $id, 'wa_desc', $b[3] );
	}
	$log[] = count( $benefits ) . ' benefits';

	// --- Delivery options --------------------------------------------------
	$delivery = array(
		array(
			'title' => 'iFrame embed', 'icon' => 'code', 'eyebrow' => 'Live in ~60 days',
			'body' => 'Drop a single script tag into your customer portal. Protection and savings render inside your page, styled to your palette.',
			'points' => array( 'No backend work', 'SSO handoff supported', 'Your domain, your colors' ),
		),
		array(
			'title' => 'Embedded API', 'icon' => 'plug', 'eyebrow' => 'Live in ~90 days',
			'body' => 'REST endpoints for roadside dispatch, repair booking, parking, wash and charging - you own the interface end to end.',
			'points' => array( 'Roadside membership dispatch and status', 'Webhooks and reporting', 'Sandbox keys on day one' ),
			'cta_label' => 'See the endpoints',
		),
		array(
			'title' => 'Way Advantage app', 'icon' => 'smartphone', 'eyebrow' => 'Live in ~30 days',
			'body' => 'Give customers the full app with your program attached - nothing to build, activation links and reporting included.',
			'points' => array( 'iOS and Android', 'Co-branded onboarding', 'Usage and savings reporting' ),
		),
	);
	$order = 0;
	foreach ( $delivery as $d ) {
		$id = wa_seed_post( 'wa_delivery', $d['title'], $order, $d['body'] );
		$order += 10;
		update_post_meta( $id, 'wa_icon', $d['icon'] );
		update_post_meta( $id, 'wa_eyebrow', $d['eyebrow'] );
		update_post_meta( $id, 'wa_points', array_map( function ( $p ) {
			return array( 'text' => $p );
		}, $d['points'] ) );
		if ( ! empty( $d['cta_label'] ) ) {
			update_post_meta( $id, 'wa_cta_label', $d['cta_label'] );
			update_post_meta( $id, 'wa_cta_url', get_permalink( get_page_by_path( 'embedded-api' ) ) );
		}
	}
	$log[] = count( $delivery ) . ' delivery options';

	// --- Partner quotes ----------------------------------------------------
	$quotes = array(
		array(
			'person' => 'Hayden McCalman', 'role' => 'CEO, Harbor Insurance', 'logo' => 'logo-harbor.png', 'photo' => 'person-harbor.png',
			'text' => 'Partnering with Way has boosted customer satisfaction and eliminated complaints we had with our previous roadside provider. Attachment rates are up - better retention, strong conversion, and a seamless experience for our team and customers.',
		),
		array(
			'person' => 'Eric Poe', 'role' => 'COO, CURE Auto Insurance', 'logo' => 'logo-cure.png', 'photo' => 'person-cure.png',
			'text' => 'We are in the business of risk management, and every day you would take a loss avoided over a loss incurred. This initiative is a no-brainer for the customer and all sides involved - everyone wins.',
		),
		array(
			'person' => 'Fred Turcotte', 'role' => 'President of Insurance, Hagerty', 'logo' => 'logo-hagerty.png', 'photo' => 'person-hagerty.png',
			'text' => 'After they take care of their families and homes, the next big thing people want to protect during severe weather is the special vehicle that means so much to them. Hagerty is excited to have a solution for our members.',
		),
		array(
			'person' => 'Kimo Winterbottom', 'role' => 'CEO, Bridger', 'logo' => 'logo-bridger.png', 'photo' => 'person-bridger.png',
			'was'    => array( 'Kemo Winterbottom' ), // Misspelt in earlier seeds (WB-1041).
			'text' => 'The Way Advantage roadside assistance was the only company I have seen with digital dispatch, not just tracking. As customers are less likely to download an app that is rarely used, the advantage of the Way app was that it is used many times a month.',
		),
	);
	$order = 0;
	foreach ( $quotes as $q ) {
		// A person whose name was corrected keeps their quote: rename the existing post in
		// place, so a forced reseed does not add a second card (WB-1041).
		foreach ( $q['was'] ?? array() as $old_title ) {
			$lookup = array( 'post_type' => 'wa_quote', 'numberposts' => 1, 'post_status' => 'any', 'fields' => 'ids' );
			$old    = get_posts( $lookup + array( 'title' => $old_title ) );
			$new    = get_posts( $lookup + array( 'title' => $q['person'] ) );
			if ( $old && ! $new ) {
				wp_update_post( array( 'ID' => $old[0], 'post_title' => $q['person'] ) );
			}
		}
		$id = wa_seed_post( 'wa_quote', $q['person'], $order, $q['text'] );
		$order += 10;
		update_post_meta( $id, 'wa_person', $q['person'] );
		update_post_meta( $id, 'wa_role', $q['role'] );
		$logo = wa_seed_attachment( $q['logo'] );
		if ( $logo ) {
			update_post_meta( $id, 'wa_logo', $logo );
		}
		$photo = wa_seed_attachment( $q['photo'] );
		if ( $photo ) {
			set_post_thumbnail( $id, $photo );
		}
	}
	$log[] = count( $quotes ) . ' quotes';

	// --- Partner marquee ---------------------------------------------------
	$partners = array(
		'Allstate', 'Travelers', 'Chubb', 'CURE Auto Insurance', 'Hagerty', 'Auto-Owners', 'PURE Insurance',
		'Commonwealth', 'Harbor Insurance', 'Avibra', 'AMAC', 'Bridger', 'Magnum Insurance', 'Alinsco',
		'Producers National', 'United Equitable Group', 'American Property and Casualty', 'Hallmark Financial',
		'Onward Insurance', 'Hyundai', 'BMW', 'Amazon', 'Google', 'Cars.com', 'BenefitHub', 'Wrench',
		'GigWorker Solutions', 'Westlake Financial', 'EarnIn',
	);
	$order = 0;
	foreach ( $partners as $name ) {
		wa_seed_post( 'wa_partner', $name, $order );
		$order += 10;
	}
	$log[] = count( $partners ) . ' partners';

	// --- API verticals -----------------------------------------------------
	$verticals = array(
		array( 'Roadside assistance', 'life-buoy', 'Live', array(
			array( 'POST', '/v1/roadside/dispatch', 'Create a dispatch with location and service type' ),
			array( 'GET', '/v1/roadside/dispatch/{id}', 'Live status, ETA and provider details' ),
		) ),
		array( 'Repair and maintenance', 'wrench', 'Live', array(
			array( 'GET', '/v1/repair/shops', 'Vetted shops near a location with pricing' ),
			array( 'POST', '/v1/repair/bookings', 'Book a service appointment' ),
		) ),
		array( 'Parking', 'square-parking', 'Live', array(
			array( 'GET', '/v1/parking/search', 'Airport, city and event lots with rates' ),
			array( 'POST', '/v1/parking/reservations', 'Reserve a space' ),
		) ),
		array( 'Car wash', 'droplets', 'Live', array(
			array( 'GET', '/v1/wash/locations', 'Wash locations and member rates' ),
		) ),
		array( 'Gas', 'fuel', 'Live', array(
			array( 'GET', '/v1/gas/stations', 'Station prices and cashback eligibility' ),
		) ),
		array( 'EV charging', 'zap', 'Live', array(
			array( 'GET', '/v1/ev/chargers', 'Charger availability and member pricing' ),
		) ),
		array( 'Insurance', 'shield-check', 'Launching in ~90 days', array(
			array( 'GET', '/v1/insurance/programs', 'Programs attached to a partner account' ),
		) ),
		array( 'Membership', 'id-card', 'Live', array(
			array( 'POST', '/v1/members', 'Enroll a member into a partner program' ),
			array( 'GET', '/v1/members/{id}/benefits', 'What is included for this member' ),
		) ),
	);
	$order = 0;
	foreach ( $verticals as $v ) {
		$id = wa_seed_post( 'wa_endpoint', $v[0], $order );
		$order += 10;
		update_post_meta( $id, 'wa_icon', $v[1] );
		update_post_meta( $id, 'wa_status', $v[2] );
		update_post_meta( $id, 'wa_routes', array_map( function ( $r ) {
			return array( 'method' => $r[0], 'path' => $r[1], 'desc' => $r[2] );
		}, $v[3] ) );
	}
	$log[] = count( $verticals ) . ' API verticals';

	// --- Global settings ---------------------------------------------------
	$mods = array(
		'wa_wordmark_lead'        => 'Way',
		'wa_wordmark'             => 'Advantage',
		'wa_header_signin_label'  => 'Member sign in',
		'wa_header_signin_url'    => '#drivers',
		'wa_header_cta_label'     => 'Book a demo',
		'wa_header_cta_url'       => '#talk',
		'wa_footer_blurb'         => 'Protection first, savings second - embedded for business, in one app for drivers.',
		'wa_footer_col1_title'    => 'Business',
		'wa_footer_col2_title'    => 'Platform',
		'wa_footer_col3_title'    => 'Company',
		'wa_footer_copyright'     => 'Copyright ' . gmdate( 'Y' ) . ' Way.com. All rights reserved.',
		'wa_cookie_prefs_label'   => 'Cookie preferences',
		'wa_contact_email'        => 'business@way.com',
		'wa_support_email'        => 'wayadvantagetechsupport@way.com',
		/**
		 * The portal ID and form GUID are deliberately absent: seeding them as empty
		 * strings would achieve nothing on a first run and would wipe a working CRM
		 * connection on a --force re-run. The region is a real default, so it stays.
		 */
		'wa_hubspot_region'       => 'na2',
		'wa_cookie_notice_enabled'=> 1,
		'wa_cookie_notice_text'   => 'We use cookies to optimize your experience on this site. You may choose which types of cookies to allow and can change your preferences at any time.',
		'wa_cookie_accept_label'  => 'Allow All',
		'wa_cookie_decline_label' => 'Decline All',
		'wa_cookie_prefs_button_label' => 'Preferences',
		'wa_cookie_modal_title'   => 'Preferences',
		'wa_cookie_modal_body'    => 'We use different types of cookies to optimize your experience on our website. You may choose which types of cookies to allow and can change your preferences at any time. Remember that disabling cookies may affect your experience on the website.',
		'wa_cookie_dns_label'     => 'Do not sell or share my personal information',
		'wa_cookie_categories'    => wp_json_encode( array(
			array( 'id' => 'essential', 'label' => 'Essential Cookies', 'count' => '(5)', 'locked' => true, 'desc' => 'These cookies are necessary to the core functionality of our website and some of its features, such as access to secure areas.' ),
			array( 'id' => 'performance', 'label' => 'Performance and Functionality Cookies', 'count' => '(7)', 'desc' => 'These cookies are used to enhance the performance and functionality of our websites but are nonessential to their use.' ),
			array( 'id' => 'analytics', 'label' => 'Analytics and Customization Cookies', 'count' => '(9)', 'desc' => 'These cookies collect information that is used either in aggregate form to help us understand how our website is being used, or to help us customize our website for you.' ),
			array( 'id' => 'advertising', 'label' => 'Advertising Cookies', 'count' => '(12)', 'desc' => 'These cookies are used to make advertising messages more relevant to you, and to select advertisements that are based on your interests.' ),
			array( 'id' => 'social', 'label' => 'Social Networking Cookies', 'count' => '(4)', 'desc' => 'These cookies enable you to share our site content with social networks and other third parties.' ),
		) ),
	);
	foreach ( $mods as $key => $value ) {
		set_theme_mod( $key, $value );
	}

	$logo = wa_seed_attachment( 'way-logo.png' );
	if ( $logo ) {
		set_theme_mod( 'custom_logo', $logo );
	}
	$log[] = 'global settings';

	// --- Menus -------------------------------------------------------------
	wa_seed_menus( $page_ids );
	$log[] = 'menus';

	update_option( WA_SEED_FLAG, gmdate( 'c' ) );
	return array( 'seeded' => $log );
}

/** Create or fetch a seed post by title within a type. */
function wa_seed_post( $post_type, $title, $order = 0, $content = '' ) {
	$found = get_posts( array(
		'post_type'   => $post_type,
		'title'       => $title,
		'numberposts' => 1,
		'post_status' => 'any',
	) );
	if ( $found ) {
		$id = $found[0]->ID;
		wp_update_post( array( 'ID' => $id, 'menu_order' => $order, 'post_content' => $content ) );
		return $id;
	}
	return wp_insert_post( array(
		'post_type'    => $post_type,
		'post_status'  => 'publish',
		'post_title'   => $title,
		'post_content' => $content,
		'menu_order'   => $order,
	) );
}

/**
 * Side-load one of the theme's bundled launch images into the Media Library, so every
 * image on the site is a real Media Library item the team can replace from the dashboard.
 */
function wa_seed_attachment( $filename ) {
	$source = WA_THEME_DIR . '/assets/seed/' . $filename;
	if ( ! file_exists( $source ) ) {
		return 0;
	}

	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';

	$existing = get_posts( array(
		'post_type'   => 'attachment',
		'post_status' => 'inherit',
		'numberposts' => 1,
		'meta_key'    => '_wa_seed_file',
		'meta_value'  => $filename,
	) );
	if ( $existing ) {
		// The Media Library row lives in the external DB and survives a redeploy, but
		// wp-content/uploads does not on every environment - put the file back if it
		// has gone missing, so the attachment never 404s.
		wa_restore_attachment_file( $existing[0]->ID, $source );
		return $existing[0]->ID;
	}

	$upload = wp_upload_bits( $filename, null, file_get_contents( $source ) );
	if ( ! empty( $upload['error'] ) ) {
		return 0;
	}

	$type = wp_check_filetype( $filename );
	$id   = wp_insert_attachment( array(
		'post_mime_type' => $type['type'],
		'post_title'     => sanitize_file_name( pathinfo( $filename, PATHINFO_FILENAME ) ),
		'post_status'    => 'inherit',
	), $upload['file'] );

	if ( ! $id ) {
		return 0;
	}
	wp_update_attachment_metadata( $id, wp_generate_attachment_metadata( $id, $upload['file'] ) );
	update_post_meta( $id, '_wa_seed_file', $filename );
	$alt = wa_seed_alt( $filename );
	if ( '' !== $alt ) {
		update_post_meta( $id, '_wp_attachment_image_alt', $alt );
	}
	return $id;
}

/**
 * Alt text for the seed images (WB-1801). Since WB-1806 every homepage image has some,
 * video posters and the quote-card logo included. Editors can change it in the Media Library.
 */
function wa_seed_alt( $filename ) {
	$alts = array(
		'hurricane-parking-still.webp' => 'Aerial view of cars driving through a flooded street after a hurricane, captioned "Move your vehicle to higher ground."',
		'bridger-way-still.webp'       => 'Kimo Winterbottom, CEO of Bridger Insurance, interviewed on video',
		'logo-travelers.png'           => 'Travelers',
		'network-tow-hero.webp'       => 'A tow operator loading an SUV onto a flatbed truck on a city street',
		'carwash-accelerator-v2.webp' => 'Car wash membership program: training, software integration and marketing assets, with more revenue and member loyalty',
		'fleets-amazon-van-v6.webp'   => 'An Amazon Prime electric delivery van',
		'mga-billboard-en.webp'       => 'A partner-branded roadside billboard: "We save you on the road. Your peace of mind, our promise."',
		'mga-billboard.webp'          => 'A partner-branded roadside billboard in Spanish: "Te salvamos en el camino. Su tranquilidad, nuestra promesa."',
		'agency-office.webp'          => 'An insurance agent going over a policy with two customers at the agency',
		'hero-companies.webp'         => 'A dealership advisor showing a driver something on his phone, seated in the car',
		'hero-slide-phone.webp'       => 'A driver using a car-services app on their phone',
		'consumer-01.webp'              => 'A man in white standing beside a white sedan outside a corner store',
		'consumer-02.webp'              => 'A woman in a green sweater laughing beside a silver car',
		'consumer-03.webp'              => 'A woman in an orange jacket smiling in a car under a panoramic roof',
		'consumer-04.webp'              => 'A man in an orange coat beside a classic car in a parking garage',
		'consumer-05.webp'              => 'A woman in a car smiling at her phone',
		'consumer-06.webp'              => 'A couple laughing together in the front seats of a car',
		'consumer-07.webp'              => 'A woman stepping out of an SUV on a city street',
		'consumer-08.webp'              => 'A woman leaning out of a green car window holding a phone',
		'consumer-09.webp'              => 'A woman looking down into a car through its window',
		'consumer-10.webp'              => 'Two men talking beside sports cars at sunset',
		'consumer-11.webp'              => 'A woman walking to a white car on a rooftop car park',
		'consumer-12.webp'              => 'Two women standing beside an SUV at the beach',
		'consumer-13.webp'              => 'A couple beside a blue hatchback in town',
		'hero-slide-brandx.webp'      => 'A driver holding a phone showing the Way app co-branded with a partner, with savings, wallet balance and car services',
		'hero-slide-driver.webp'      => 'A dealership advisor showing a driver something on a tablet, seated in the car',
		'ship-phone.webp'             => 'Way Advantage shown inside a partner\'s app',
		'ship-app-phone.webp'         => 'The Way Advantage app home screen, co-branded with a partner',
		'carriers-billboard.webp'     => 'A driver smiling as she steps out of her car on a city street',
		'logo-travelers-light.png'    => 'Travelers',
		'hurricane-losses-chart.webp' => 'Bar chart of auto insurance losses from major US hurricanes over the last 10 years, $14.35 billion in total',
		// The two flowcharts in the "advantages of embedded roadside" blog post.
		'resource-roadside-old-way.webp' => 'The customer searches Google, finds a towing company, waits on hold, explains their location repeatedly, collects receipts and files reimbursement paperwork',
		'resource-roadside-new-way.webp' => 'Customer opens your app or website, enters the details, and help is on the way',
	);
	return $alts[ $filename ] ?? '';
}

/**
 * Re-materialise a seed image (and its generated sizes) at the exact path the Media
 * Library already records, when that file is missing on disk. Returns true if it restored
 * something. A no-op when the file is present.
 */
function wa_restore_attachment_file( $id, $source ) {
	$path = get_attached_file( $id );
	if ( ! $path || file_exists( $path ) ) {
		return false;
	}

	require_once ABSPATH . 'wp-admin/includes/image.php';

	wp_mkdir_p( dirname( $path ) );
	if ( ! @copy( $source, $path ) ) {
		return false;
	}
	// Regenerate the resized files (e.g. -300x284.png) too.
	wp_update_attachment_metadata( $id, wp_generate_attachment_metadata( $id, $path ) );
	return true;
}

/**
 * Restore every bundled seed image whose file has disappeared from wp-content/uploads.
 * Decoupled from the WA_SEED_FLAG guard on purpose: it must run on every boot, because a
 * redeployed container has the seeded attachment rows (external DB) but an empty uploads
 * directory. Cheap and idempotent - does nothing once the files are in place.
 */
function wa_restore_seed_media() {
	require_once ABSPATH . 'wp-admin/includes/image.php';

	$attachments = get_posts( array(
		'post_type'   => 'attachment',
		'post_status' => 'inherit',
		'numberposts' => -1,
		'meta_key'    => '_wa_seed_file',
	) );

	$restored = 0;
	foreach ( $attachments as $attachment ) {
		$filename = get_post_meta( $attachment->ID, '_wa_seed_file', true );
		$source   = WA_THEME_DIR . '/assets/seed/' . $filename;
		if ( $filename && file_exists( $source ) && wa_restore_attachment_file( $attachment->ID, $source ) ) {
			$restored++;
		}
	}
	return $restored;
}

/** Build the header/footer menus and assign them to their locations. */
function wa_seed_menus( $page_ids ) {
	$industries = wa_items( 'wa_industry' );
	$anchors    = array();
	foreach ( $industries as $industry ) {
		$anchors[] = array(
			'label' => get_post_meta( $industry->ID, 'wa_tab_label', true ),
			'url'   => '#' . get_post_meta( $industry->ID, 'wa_anchor', true ),
		);
	}

	$menus = array(
		'primary' => array(
			'name'  => 'Header',
			'items' => array(
				array( 'label' => 'For business', 'url' => '#business' ),
				array( 'label' => 'Catalog', 'url' => '#catalog' ),
				array( 'label' => 'How it ships', 'url' => '#deliver' ),
				array( 'label' => 'For drivers', 'url' => '#drivers' ),
			),
		),
		'footer_business' => array( 'name' => 'Footer - Business', 'items' => $anchors ),
		'footer_platform' => array(
			'name'  => 'Footer - Platform',
			'items' => array(
				array( 'label' => 'Way Advantage membership', 'url' => '#catalog' ),
				array( 'label' => 'How it ships', 'url' => '#deliver' ),
				array( 'label' => 'Embedded API', 'page' => $page_ids['embedded-api'] ),
				array( 'label' => 'For drivers', 'url' => '#drivers' ),
			),
		),
		'footer_company' => array(
			'name'  => 'Footer - Company',
			'items' => array(
				array( 'label' => 'Case studies', 'url' => '#voices' ),
				array( 'label' => 'In the press', 'url' => '#press' ),
				array( 'label' => 'Contact us', 'url' => '#talk' ),
			),
		),
		'footer_legal' => array(
			'name'  => 'Footer - Legal',
			'items' => array(
				array( 'label' => 'Terms of service', 'page' => $page_ids['terms'] ),
				array( 'label' => 'Privacy policy', 'page' => $page_ids['privacy'] ),
				array( 'label' => 'Cookie policy', 'page' => $page_ids['cookies'] ),
			),
		),
	);

	$locations = get_theme_mod( 'nav_menu_locations', array() );
	foreach ( $menus as $location => $config ) {
		$menu = wp_get_nav_menu_object( $config['name'] );
		$menu_id = $menu ? $menu->term_id : wp_create_nav_menu( $config['name'] );
		if ( is_wp_error( $menu_id ) ) {
			continue;
		}
		// Only populate an empty menu, so re-seeding never duplicates a curated menu.
		if ( ! wp_get_nav_menu_items( $menu_id ) ) {
			foreach ( $config['items'] as $item ) {
				if ( ! empty( $item['page'] ) ) {
					wp_update_nav_menu_item( $menu_id, 0, array(
						'menu-item-title'     => $item['label'],
						'menu-item-object'    => 'page',
						'menu-item-object-id' => $item['page'],
						'menu-item-type'      => 'post_type',
						'menu-item-status'    => 'publish',
					) );
				} else {
					wp_update_nav_menu_item( $menu_id, 0, array(
						'menu-item-title'  => $item['label'],
						// Section links stay "#catalog" (wa_home_link adds "/" off home), so they never carry this host.
						'menu-item-url'    => '#' === substr( $item['url'], 0, 1 ) ? $item['url'] : home_url( '/' ) . ltrim( $item['url'], '/' ),
						'menu-item-status' => 'publish',
					) );
				}
			}
		}
		$locations[ $location ] = $menu_id;
	}
	set_theme_mod( 'nav_menu_locations', $locations );
}

// --- WP-CLI ----------------------------------------------------------------
if ( defined( 'WP_CLI' ) && WP_CLI ) {
	WP_CLI::add_command( 'wayadvantage seed', function ( $args, $assoc ) {
		$result = wa_seed_content( ! empty( $assoc['force'] ) );
		if ( ! empty( $result['skipped'] ) ) {
			WP_CLI::warning( 'Content already seeded. Pass --force to re-run (overwrites dashboard edits).' );
			return;
		}
		WP_CLI::success( 'Seeded: ' . implode( ', ', $result['seeded'] ) );
	} );

	// Put back any bundled launch image that has gone missing from wp-content/uploads
	// (redeployed container, non-persistent uploads dir). Run from the entrypoint on
	// every boot; safe to run any time.
	WP_CLI::add_command( 'wayadvantage restore-media', function () {
		$n = wa_restore_seed_media();
		WP_CLI::success( $n ? "Restored {$n} missing seed image(s)." : 'All seed images present - nothing to restore.' );
	} );
}

// --- Dashboard trigger ------------------------------------------------------
add_action( 'admin_menu', function () {
	add_management_page(
		__( 'Way Advantage content', 'wayadvantage' ),
		__( 'Way Advantage content', 'wayadvantage' ),
		'manage_options',
		'wa-seed',
		'wa_seed_screen'
	);
} );

function wa_seed_screen() {
	$seeded = get_option( WA_SEED_FLAG );

	if ( isset( $_POST['wa_seed'] ) && check_admin_referer( 'wa_seed' ) ) {
		$result = wa_seed_content( isset( $_POST['wa_force'] ) );
		echo '<div class="notice notice-success"><p>';
		echo empty( $result['seeded'] )
			? esc_html__( 'Already seeded - nothing changed.', 'wayadvantage' )
			: esc_html( sprintf( __( 'Seeded: %s', 'wayadvantage' ), implode( ', ', $result['seeded'] ) ) );
		echo '</p></div>';
		$seeded = get_option( WA_SEED_FLAG );
	}

	echo '<div class="wrap"><h1>' . esc_html__( 'Way Advantage content', 'wayadvantage' ) . '</h1>';
	echo '<p>' . esc_html__( 'Writes the approved launch content into the dashboard: pages, industries, membership benefits, delivery options, partner quotes, API verticals, menus and global settings. Run this once on a fresh install.', 'wayadvantage' ) . '</p>';
	if ( $seeded ) {
		echo '<p><strong>' . esc_html( sprintf( __( 'Already seeded on %s.', 'wayadvantage' ), $seeded ) ) . '</strong></p>';
	}
	echo '<form method="post">';
	wp_nonce_field( 'wa_seed' );
	if ( $seeded ) {
		echo '<p><label><input type="checkbox" name="wa_force" value="1"> ' . esc_html__( 'Re-run and overwrite - this replaces dashboard edits to the seeded fields.', 'wayadvantage' ) . '</label></p>';
	}
	submit_button( $seeded ? __( 'Re-run seeder', 'wayadvantage' ) : __( 'Seed content', 'wayadvantage' ), 'primary', 'wa_seed' );
	echo '</form>';
	do_action( 'wa_seed_screen_after' );
	echo '</div>';
}
