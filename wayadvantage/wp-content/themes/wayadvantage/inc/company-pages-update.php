<?php
/**
 * WB-1461 / WB-1462: the About us and Careers pages, applied ONCE on the first request after
 * deploy.
 *
 * Edits saved in wp-admin are not reaching visitors on wayadvantage.com (WB-1457), but a
 * deploy does, so these pages arrive here rather than through the dashboard:
 *
 * - /about/ and /careers/ are created and published with their templates and fields, unless a
 *   page already exists at that path (any status) - that one is left alone and logged.
 * - Each person in wa_about_team() becomes a published "Team" item, and each role in
 *   wa_careers_jobs() a published "Job opening", unless one with that name exists (any
 *   status). A team photo bundled in assets/seed/ goes into the Media Library the way the
 *   launch images do (so `wp wayadvantage restore-media` brings the file back after a
 *   redeploy) and becomes the featured image; a person without one shows initials.
 * - "About us" and then "Careers" go at the top of the footer's Company menu, unless the menu
 *   already links to that page.
 *
 * Afterwards it is all ordinary dashboard content. `wp wayadvantage company-pages --dry-run`
 * reports what it would do.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** The pages, in footer order: path, title, template, footer link label and fields. */
function wa_company_pages_data() {
	return array(
		array(
			'slug'     => 'about',
			'title'    => 'About us',
			'template' => 'page-templates/about.php',
			'footer'   => 'About us',
			'meta'     => array(
				'wa_ab_eyebrow'      => 'About us',
				'wa_ab_heading'      => 'The team behind Way Advantage',
				'wa_ab_body'         => "Way Advantage helps businesses protect the drivers they serve: 24/7 roadside help the moment a car breaks down, and everyday car savings on parking, washes, gas and charging. Insurance carriers, MGAs and agencies use it, and so do fleets, benefits companies, repair and maintenance shops, car washes, and trade associations and non-profits. Partners offer it as an iFrame, an embedded API or the Way Advantage app.\n\nIt is built and run by Way. The people below look after our partners' programs, roadside operations, marketing and the product itself.",
				'wa_ab_team_heading' => 'Meet the team',
				'wa_ab_team_body'    => '',
				'wa_ab_cta_title'    => 'Talk to our team',
				'wa_ab_cta_body'     => 'Partnerships, integrations and roadside programs.',
				'wa_ab_cta_label'    => 'Book a demo',
				'wa_ab_cta_url'      => '/#talk',
			),
		),
		array(
			'slug'     => 'careers',
			'title'    => 'Careers',
			'template' => 'page-templates/careers.php',
			'footer'   => 'Careers',
			'meta'     => array(
				'wa_cr_eyebrow'       => 'Careers',
				'wa_cr_heading'       => 'Work on Way Advantage',
				'wa_cr_body'          => "Way Advantage brings roadside help and everyday car savings to the customers of insurance carriers, agencies, fleets, benefits companies and other partners. We're part of Way, and we're looking for people who like owning outcomes for our partners and their members.",
				'wa_cr_roles_heading' => 'Open roles',
				'wa_cr_empty'         => "There are no open roles right now, but we'd still like to hear from you.",
				'wa_cr_email'         => 'careers@wayadvantage.com',
				'wa_cr_cta_title'     => "Don't see your role?",
				'wa_cr_cta_body'      => "Send your résumé to careers@wayadvantage.com and tell us what you'd like to work on.",
				'wa_cr_cta_label'     => 'Email us',
			),
		),
	);
}

function wa_about_team() {
	return array(
		array(
			'name'  => 'Adam Hardt',
			'role'  => 'VP, Way Benefits',
			'photo' => 'team-adam-hardt.jpg',
			'bio'   => 'Adam has led Way Benefits, including Way Advantage and Way Roadside, since 2022. Before Way, he was GM of Membership Programs and Compliance at Urgent.ly Roadside Assistance, and spent more than ten years at AAA Mid-Atlantic as Managing Director of Program Development and Management. He holds an MBA in finance from the University of Wisconsin-Madison.',
		),
		array(
			'name'  => 'Amanda Wagoner',
			'role'  => 'Senior Director, Operations, Way Benefits',
			'photo' => 'team-amanda-wagoner.jpg',
			'bio'   => 'Amanda runs operations for Way Benefits: getting partner programs live and keeping them running smoothly for members, day to day.',
		),
		array(
			'name'  => 'Keith Reinbolt',
			'role'  => 'Senior Director, Product Marketing, Way Benefits',
			'photo' => 'team-keith-reinbolt.jpg',
			'bio'   => "Keith leads product marketing for Way Benefits and brings more than a decade in mobility and insurance. He was a founding product manager for Audi on demand, led partner marketing for Ford's Canvas car-subscription service, ran product marketing for Hippo Insurance's agent channel and led Uber's global marketing intelligence team. He has also led growth at the car-subscription company Upshift.",
		),
		array(
			'name'  => 'Dan Miklos',
			'role'  => 'Senior Director, Way Advantage Roadside',
			'photo' => 'team-dan-miklos.jpg',
			'bio'   => 'Dan has led business development for Way since 2024 and brings more than 20 years in roadside, auto and insurance services. He was Vice President of Sales at Agero, and led sales and business development at Nation Safe Drivers and Urgently. Earlier, he held sales leadership roles at Manheim, ADESA and Insurance Auto Auctions.',
		),
		array(
			'name'  => 'Alex Herrera',
			'role'  => 'Director, Way Advantage Roadside',
			'photo' => 'team-alex-herrera.jpg',
			'bio'   => 'Alex has led carrier partnerships and Way Advantage Roadside at Way since 2020. Before that, he spent nearly six years as a marketing representative for Western General Insurance Company across California, and nearly nine years as a regional director at Access in California and Arizona.',
		),
		array(
			'name'  => 'Sajin Basheer',
			'role'  => 'Operations Manager',
			'photo' => 'team-sajin-basheer.jpg',
			'bio'   => 'Sajin manages day-to-day operations for Way Advantage programs, so partners and their members are looked after.',
		),
		array(
			'name'  => 'Archit Daga',
			'role'  => 'Business Analyst',
			'photo' => 'team-archit-daga.jpg',
			'bio'   => 'Archit turns program data into insight for the Way Benefits team and its partners.',
		),
		array(
			'name'  => 'Jawahar MJ',
			'role'  => 'Senior Product Manager',
			'photo' => 'team-jawahar-mj.jpg',
			'bio'   => 'Jawahar manages the Way Advantage product, from the member experience to the iFrame, embedded API and app that partners use.',
		),
	);
}

/**
 * The open roles, in page order. The description is the role's full text (simple HTML); a
 * role with no 'apply' URL applies by email to the Careers page's address.
 */
function wa_careers_jobs() {
	return array(
		array(
			'title'       => 'Senior Manager, Account Management',
			'team'        => 'Way Advantage',
			'location'    => 'Remote',
			'type'        => 'Full time',
			'summary'     => "Own the full post-sale customer lifecycle for Way Advantage: onboarding new customers, keeping them satisfied, deepening their usage and growing revenue across Way's product portfolio.",
			'apply'       => '',
			'description' => <<<'HTML'
<h3>About the role</h3>
<p>Way Advantage is Way.com's membership program, bringing together parking, car wash, and automotive services into a single subscription. The Senior Manager of Account Management owns the full post-sale customer lifecycle for Way Advantage - onboarding new customers, keeping them satisfied, deepening their usage, and growing revenue through the expansion of Way's product portfolio.</p>
<p>This is a senior leadership role responsible for both the day-to-day health of the customer base and the long-term growth that comes from customers who are engaged, successful, and continually finding new value in Way's offerings.</p>
<h3>Key responsibilities</h3>
<h4>Customer onboarding</h4>
<ul>
<li>Own the onboarding of all new Way Advantage customers, delivering a smooth, timely transition from sale to active use.</li>
<li>Establish a repeatable onboarding process that gets customers to first value quickly and sets clear expectations from day one.</li>
<li>Partner with sales and product teams to ensure a seamless handoff and a consistent customer experience.</li>
</ul>
<h4>Account management &amp; customer satisfaction</h4>
<ul>
<li>Serve as the senior owner of customer relationships, ensuring customers are satisfied and well supported throughout their lifecycle.</li>
<li>Proactively monitor account health, address issues before they escalate, and act as the escalation point for high-priority customers.</li>
<li>Build trusted, long-term relationships that drive retention and renewals.</li>
</ul>
<h4>Driving Way Advantage usage</h4>
<ul>
<li>Work directly with customers to increase their adoption and usage of Way Advantage.</li>
<li>Identify barriers to usage and develop strategies, programs, and touchpoints that drive deeper engagement.</li>
<li>Track usage and adoption metrics, and use them to guide account strategy and intervention.</li>
</ul>
<h4>Upsell &amp; cross-sell</h4>
<ul>
<li>Identify opportunities to upsell new Way products to existing customers and grow account value.</li>
<li>Lead expansion conversations that align Way's portfolio to each customer's needs and goals.</li>
<li>Hit and exceed expansion and revenue-growth targets across the customer base.</li>
</ul>
<h4>Leadership</h4>
<ul>
<li>Build, lead, and develop a high-performing account management team to deliver on the responsibilities above.</li>
<li>Set strategy, goals, and operating cadence for the account management function.</li>
<li>Report on customer health, retention, usage, and expansion performance to senior leadership.</li>
</ul>
<h3>Additional job duties</h3>
<h4>Program manager</h4>
<ul>
<li>Own end-to-end execution of cross-functional programs, from scoping through completion.</li>
<li>Define program scope, timelines, and milestones, and keep all of them on track.</li>
<li>Coordinate cross-functional stakeholders across teams, ensuring alignment and clear ownership.</li>
<li>Identify, track, and mitigate dependencies and risks before they become blockers.</li>
<li>Drive programs to a defined outcome, delivered on time, on budget, and to spec.</li>
<li>Report progress to leadership and stakeholders, surfacing issues and decisions as needed.</li>
</ul>
<h4>Partner training &amp; onsites</h4>
<ul>
<li>Develop and deliver partner onboarding and training materials, tailored to each partner's systems and workflows.</li>
<li>Conduct training sessions (virtual or in-person) to ensure partner teams understand program processes, tools, and expectations.</li>
<li>Travel to partner sites as needed for kickoffs, training, or relationship-building.</li>
<li>Serve as on-site point of contact during launches or critical milestones to support smooth execution.</li>
<li>Gather partner feedback during sessions and relay it to internal teams for program improvements.</li>
</ul>
<h3>Qualifications</h3>
<ul>
<li>8+ years in account management, customer success, or a related field, with several years in a leadership role.</li>
<li>Proven track record of driving retention, adoption, and revenue expansion within an existing customer base.</li>
<li>Experience leading and scaling account management or customer success teams.</li>
<li>Strong relationship-building skills and a customer-first mindset.</li>
<li>Data-driven approach to managing account health and identifying growth opportunities.</li>
<li>Excellent communication and cross-functional collaboration skills.</li>
<li>Experience in SaaS, subscription, or membership-based businesses preferred.</li>
</ul>
<h3>What success looks like</h3>
<ul>
<li>New customers onboarded smoothly and reaching value quickly.</li>
<li>High customer satisfaction and strong retention/renewal rates.</li>
<li>Measurable growth in Way Advantage usage across the customer base.</li>
<li>Consistent achievement of upsell and cross-sell targets.</li>
</ul>
HTML
			,
		),
	);
}

/** Every dashboard item to create: the team, then the roles. */
function wa_company_items() {
	$items = array();
	foreach ( wa_about_team() as $i => $person ) {
		$items[] = array(
			'type'    => 'wa_team',
			'label'   => 'team',
			'title'   => $person['name'],
			'content' => $person['bio'],
			'order'   => ( $i + 1 ) * 10,
			'meta'    => array( 'wa_team_role' => $person['role'] ),
			'photo'   => $person['photo'],
		);
	}
	foreach ( wa_careers_jobs() as $i => $job ) {
		$items[] = array(
			'type'    => 'wa_job',
			'label'   => 'role',
			'title'   => $job['title'],
			'content' => $job['description'],
			'order'   => ( $i + 1 ) * 10,
			'meta'    => array_filter( array(
				'wa_job_team'      => $job['team'],
				'wa_job_location'  => $job['location'],
				'wa_job_type'      => $job['type'],
				'wa_job_summary'   => $job['summary'],
				'wa_job_apply_url' => $job['apply'],
			) ),
			'photo'   => '',
		);
	}
	return $items;
}

/** Set a post field and read it back: false when it did not save. */
function wa_company_set_meta( $id, $key, $value ) {
	update_post_meta( $id, $key, $value );
	return (string) get_post_meta( $id, $key, true ) === (string) $value;
}

/**
 * One page: create it published, unless something already lives at its path. A page with
 * this template is ours: an earlier run that created it but didn't save every field gets the
 * empty ones filled in. Returns its ID or 0.
 */
function wa_company_page( $page, $dry_run, &$lines, &$failed ) {
	$id = wa_dev_sync_find( $page['slug'] );
	if ( $id && $page['template'] !== get_page_template_slug( $id ) ) {
		$lines[] = "skip page /{$page['slug']}/ (page {$id}, " . get_post_status( $id ) . '): already exists - left as it is';
		return $id;
	}
	if ( $id ) {
		$empty = array_keys( array_filter( $page['meta'], function ( $value, $key ) use ( $id ) {
			return '' !== (string) $value && '' === (string) get_post_meta( $id, $key, true );
		}, ARRAY_FILTER_USE_BOTH ) );
		if ( ! $empty ) {
			$lines[] = "ok page /{$page['slug']}/ (page {$id}): already there";
		} elseif ( $dry_run ) {
			$lines[] = "would complete page /{$page['slug']}/ (page {$id}): " . implode( ', ', $empty );
		} else {
			$missing = array_filter( $empty, function ( $key ) use ( $id, $page ) {
				return ! wa_company_set_meta( $id, $key, $page['meta'][ $key ] );
			} );
			if ( $missing ) {
				$lines[] = "FAILED page /{$page['slug']}/ (page {$id}): not saved: " . implode( ', ', $missing );
				$failed  = true;
			} else {
				$lines[] = "complete page /{$page['slug']}/ (page {$id}): " . implode( ', ', $empty );
			}
		}
		return $id;
	}
	if ( $dry_run ) {
		$lines[] = "would create page /{$page['slug']}/ (published, {$page['title']} template)";
		return 0;
	}
	$id = wp_insert_post( array(
		'post_type'     => 'page',
		'post_status'   => 'publish',
		'post_title'    => $page['title'],
		'post_name'     => $page['slug'],
		'page_template' => $page['template'],
	), true );
	if ( is_wp_error( $id ) || ! $id || $page['template'] !== get_page_template_slug( $id ) ) {
		$lines[] = "FAILED to create page /{$page['slug']}/: " . ( is_wp_error( $id ) ? $id->get_error_message() : 'not saved with its template' );
		$failed  = true;
		return is_wp_error( $id ) ? 0 : (int) $id;
	}
	$missing = array();
	foreach ( $page['meta'] as $key => $value ) {
		if ( ! wa_company_set_meta( $id, $key, $value ) ) {
			$missing[] = $key;
		}
	}
	if ( $missing ) {
		$lines[] = "FAILED page /{$page['slug']}/ (page {$id}): created, but not saved: " . implode( ', ', $missing );
		$failed  = true;
		return $id;
	}
	$lines[] = "create page /{$page['slug']}/ (page {$id}, published)";
	return (int) $id;
}

/** The team and the roles: one published item each, for those not there yet. */
function wa_company_items_update( $dry_run, &$lines, &$failed ) {
	foreach ( wa_company_items() as $item ) {
		$name  = "{$item['label']} {$item['title']}";
		$found = get_posts( array(
			'post_type'   => $item['type'],
			'title'       => $item['title'],
			'post_status' => array( 'publish', 'draft', 'pending', 'private', 'future' ),
			'numberposts' => 1,
			'fields'      => 'ids',
		) );
		if ( $found ) {
			// An earlier run that added the item but not its photo adds the photo now.
			if ( ! $item['photo'] || has_post_thumbnail( $found[0] ) ) {
				$lines[] = "skip {$name} (item {$found[0]}): already there";
			} elseif ( $dry_run ) {
				$lines[] = "would add the photo to {$name} (item {$found[0]})";
			} elseif ( set_post_thumbnail( $found[0], wa_seed_attachment( $item['photo'] ) ) ) {
				$lines[] = "complete {$name} (item {$found[0]}): photo added";
			} else {
				$lines[] = "FAILED {$name} (item {$found[0]}): photo {$item['photo']} not added";
				$failed  = true;
			}
			continue;
		}
		if ( $dry_run ) {
			$lines[] = "would add {$name}" . ( $item['photo'] ? ' with photo' : '' );
			continue;
		}
		$id = wp_insert_post( array(
			'post_type'    => $item['type'],
			'post_status'  => 'publish',
			'post_title'   => $item['title'],
			'post_content' => $item['content'],
			'menu_order'   => $item['order'],
		), true );
		if ( is_wp_error( $id ) || ! $id ) {
			$lines[] = "FAILED to add {$name}: " . ( is_wp_error( $id ) ? $id->get_error_message() : 'not saved' );
			$failed  = true;
			continue;
		}
		$missing = array();
		foreach ( $item['meta'] as $key => $value ) {
			if ( ! wa_company_set_meta( $id, $key, $value ) ) {
				$missing[] = $key;
			}
		}
		if ( $missing ) {
			$lines[] = "FAILED {$name} (item {$id}): not saved: " . implode( ', ', $missing );
			$failed  = true;
			continue;
		}
		if ( $item['photo'] ) {
			$attachment = wa_seed_attachment( $item['photo'] );
			if ( ! $attachment || ! set_post_thumbnail( $id, $attachment ) ) {
				// The page shows initials meanwhile; the next run adds the photo.
				$lines[] = "FAILED {$name} (item {$id}): photo {$item['photo']} not added";
				$failed  = true;
				continue;
			}
		}
		$lines[] = "add {$name} (item {$id})" . ( $item['photo'] ? ' with photo' : '' );
	}
}

/**
 * The footer's Company menu: each page's link at the top, in page order ("About us" first,
 * then "Careers"), unless the menu already links to that page.
 */
function wa_company_footer( $page_ids, $dry_run, &$lines, &$failed ) {
	$locations = get_nav_menu_locations();
	$menu      = isset( $locations['footer_company'] ) ? (int) $locations['footer_company'] : 0;
	if ( ! $menu || ! wp_get_nav_menu_object( $menu ) ) {
		$lines[] = 'skip footer: no menu in "Footer column 3 (Company)" - add the links there by hand';
		return;
	}
	foreach ( wa_company_pages_data() as $position => $page ) {
		$page_id = isset( $page_ids[ $page['slug'] ] ) ? (int) $page_ids[ $page['slug'] ] : 0;
		$items   = wp_get_nav_menu_items( $menu );
		$items   = $items ? $items : array();
		$linked  = false;
		foreach ( $items as $item ) {
			$to_page = 'post_type' === $item->type && $page_id && (int) $item->object_id === $page_id;
			$to_path = "/{$page['slug']}/" === trailingslashit( (string) wp_parse_url( (string) $item->url, PHP_URL_PATH ) );
			if ( $to_page || $to_path ) {
				$lines[] = "ok footer: \"{$item->title}\" already links to /{$page['slug']}/";
				$linked  = true;
				break;
			}
		}
		if ( $linked ) {
			continue;
		}
		if ( $page_id && 'publish' !== get_post_status( $page_id ) ) {
			$lines[] = "skip footer: /{$page['slug']}/ (page {$page_id}) is not published";
			continue;
		}
		if ( $dry_run || ! $page_id ) {
			$lines[] = ( $dry_run ? 'would add' : 'skip' ) . " footer: \"{$page['footer']}\" in the Company menu" . ( $dry_run ? '' : ' - no page to link to' );
			continue;
		}
		// Make room at this page's position, then add its link there.
		$at = $position + 1;
		foreach ( $items as $item ) {
			if ( (int) $item->menu_order >= $at ) {
				wp_update_post( array( 'ID' => $item->ID, 'menu_order' => (int) $item->menu_order + 1 ) );
			}
		}
		$added = wp_update_nav_menu_item( $menu, 0, array(
			'menu-item-title'     => $page['footer'],
			'menu-item-object'    => 'page',
			'menu-item-object-id' => $page_id,
			'menu-item-type'      => 'post_type',
			'menu-item-status'    => 'publish',
			'menu-item-position'  => $at,
		) );
		if ( is_wp_error( $added ) || ! $added ) {
			$lines[] = "FAILED footer: \"{$page['footer']}\" not added to the Company menu";
			$failed  = true;
			continue;
		}
		$lines[] = "add footer: \"{$page['footer']}\" in the Company menu, position {$at}";
	}
}

/** Apply the change. Returns [ 'lines' => report, 'failed' => bool ]; $dry_run only reports. */
function wa_company_pages_update( $dry_run = false ) {
	$lines    = array();
	$failed   = false;
	$page_ids = array();
	foreach ( wa_company_pages_data() as $page ) {
		$page_ids[ $page['slug'] ] = wa_company_page( $page, $dry_run, $lines, $failed );
	}
	wa_company_items_update( $dry_run, $lines, $failed );
	wa_company_footer( $page_ids, $dry_run, $lines, $failed );
	return array( 'lines' => $lines, 'failed' => $failed );
}

/**
 * Release the Create drafts lock - but only while it is still the one this run took. A lock
 * older than ten minutes can be taken over by another request, and that one's must stay.
 */
function wa_company_unlock( $token ) {
	global $wpdb;
	$wpdb->delete( $wpdb->options, array( 'option_name' => 'wa_design_sync_lock', 'option_value' => $token ) );
	wp_cache_delete( 'wa_design_sync_lock', 'options' );
	wp_cache_delete( 'notoptions', 'options' );
}

/** The value of the Create drafts lock just taken (wa_sync_lock() stores the time it took it). */
function wa_company_lock_token() {
	global $wpdb;
	return (string) $wpdb->get_var( $wpdb->prepare( "SELECT option_value FROM {$wpdb->options} WHERE option_name = %s", 'wa_design_sync_lock' ) );
}

/**
 * Runs once on a web request's init, after the post types are registered. It takes the
 * Create drafts lock (wa_sync_lock()), so two first requests can't both add a page or an
 * item; while the lock is taken, a later request tries again. Not under WP-CLI, so
 * `--dry-run` reports before anything changes. A failed save leaves the option unset and the
 * next request tries again, skipping whatever already exists.
 */
function wa_company_pages_once() {
	if ( defined( 'WP_CLI' ) && WP_CLI ) {
		return;
	}
	if ( get_option( 'wa_company_pages' ) ) {
		return;
	}
	if ( ! wa_sync_lock() ) {
		return;
	}
	$token  = wa_company_lock_token();
	$result = wa_company_pages_update();
	foreach ( $result['lines'] as $line ) {
		error_log( '[wayadvantage] WB-1461/1462 company pages: ' . $line );
	}
	if ( ! $result['failed'] ) {
		update_option( 'wa_company_pages', gmdate( 'c' ), false );
	}
	wa_company_unlock( $token );
}
add_action( 'init', 'wa_company_pages_once', 20 );

if ( defined( 'WP_CLI' ) && WP_CLI ) {
	WP_CLI::add_command(
		'wayadvantage company-pages',
		function ( $args, $assoc ) {
			$dry = ! empty( $assoc['dry-run'] );
			if ( ! $dry && ! wa_sync_lock() ) {
				WP_CLI::error( 'Create drafts or another run is in progress - try again in a minute.' );
			}
			$token  = $dry ? '' : wa_company_lock_token();
			$result = wa_company_pages_update( $dry );
			foreach ( $result['lines'] as $line ) {
				WP_CLI::log( $line );
			}
			if ( ! $dry ) {
				if ( ! $result['failed'] ) {
					update_option( 'wa_company_pages', gmdate( 'c' ), false );
				}
				wa_company_unlock( $token );
			}
			$result['failed'] ? WP_CLI::error( 'Something failed to save - see above.' ) : WP_CLI::success( $dry ? 'Dry run - nothing was changed.' : 'Done.' );
		},
		array( 'shortdesc' => 'Create the About us and Careers pages, their team and roles, and the footer links (WB-1461, WB-1462). --dry-run only reports.' )
	);
}
