<?php
/**
 * Design content sync, part 3 (WB-1207): the Resources hub.
 *
 * Folded into `wp wayadvantage sync-design` / the "Create drafts" button, with the same
 * rules as parts 1 and 2: everything is created as a DRAFT, and only when it does not
 * exist yet (pages by slug/template, resources by title, terms by slug). Nothing that
 * already exists is touched, so it is safe on the live, dashboard-edited site.
 *
 * The resources are the insurance pieces on way.com/business. Each draft carries the
 * card summary, image and type; the article body is migrated by the content team (paste
 * or WordPress importer) - wa_res_source_url records where each one came from.
 *
 * Like seed.php, this file is seed data, not template output.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function wa_design_sync_resources_data() {
	return array(
		'page'       => array(
			'title'    => 'Resources',
			'slug'     => 'resources',
			'template' => 'page-templates/resources.php',
			'meta'     => array(
				'wa_rs_eyebrow'        => 'Resources',
				'wa_rs_heading'        => 'Ideas to protect policyholders and grow your book',
				'wa_rs_body'           => 'Blogs, case studies and white papers on retention, roadside, storm protection and embedded benefits for insurance carriers, MGAs and agencies.',
				'wa_rs_all_label'      => 'All resources',
				'wa_rs_featured_label' => 'Featured',
				'wa_rs_per_page'       => '9',
				'wa_rs_empty'          => 'Nothing here yet - check back soon.',
				'wa_rs_back_label'     => 'All resources',
				'wa_rs_related_title'  => 'Related resources',
				'wa_rs_cta_heading'    => 'Let’s talk growth',
				'wa_rs_cta_body'       => 'We’ll contact you within 1 business day to discuss your program and how it fits your book of business.',
				'wa_rs_cta_label'      => 'Book a demo',
				'wa_rs_cta_url'        => '/#talk',
			),
		),
		// Term name = tab label. Slug = the /resources/<slug>/ part of each permalink.
		'types'      => array(
			array( 'name' => 'Blogs', 'slug' => 'blog', 'card' => 'Blog', 'cta' => 'Read article' ),
			array( 'name' => 'Case studies', 'slug' => 'case-studies', 'card' => 'Case study', 'cta' => 'Read case study' ),
			array( 'name' => 'White papers', 'slug' => 'white-papers', 'card' => 'White paper', 'cta' => 'Download white paper' ),
		),
		'industries' => array( array( 'name' => 'Insurance', 'slug' => 'insurance' ) ),
		'resources'  => array(
			array(
				'title'   => 'The flood claim hiding in your policyholder’s driveway',
				'slug'    => 'the-flood-claim-hiding-in-your-policyholders-driveway',
				'type'    => 'blog',
				'excerpt' => 'Hurricane season floods hundreds of thousands of parked cars a year, and most of those claims were preventable. Here’s what carriers can do.',
				'image'   => 'resource-flood-claim.jpg',
				'source'  => 'https://www.way.com/business/insights/insurance/the-flood-claim-hiding-in-your-policyholders-driveway/',
			),
			array(
				'title'   => 'What advantages does embedded roadside assistance provide to auto insurance carriers?',
				'slug'    => 'advantages-embedded-roadside-assistance-auto-insurance',
				'type'    => 'blog',
				'excerpt' => 'Explore how embedded roadside assistance can help you provide value to your customers and build stronger relationships.',
				'image'   => 'resource-embedded-roadside.jpg',
				'source'  => 'https://www.way.com/business/insights/insurance/advantages-embedded-roadside-assistance-auto-insurance/',
			),
			array(
				'title'   => 'How AI is helping auto insurance claims with vehicle damage inspection',
				'slug'    => 'ai-in-vehicle-damage-inspection-auto-insurance-claims',
				'type'    => 'blog',
				'excerpt' => 'Manual vehicle inspections slow claims and create inconsistent estimates. Learn how AI-powered damage detection fixes both in hours.',
				'image'   => 'resource-ai-damage-inspection.jpg',
				'source'  => 'https://www.way.com/business/insights/insurance/ai-in-vehicle-damage-inspection-auto-insurance-claims/',
			),
			array(
				'title'   => 'How to win customer loyalty in auto insurance',
				'slug'    => 'how-to-win-customer-loyalty-in-auto-insurance',
				'type'    => 'blog',
				'excerpt' => 'To win customer loyalty in auto insurance, you must provide trust and value in ways the industry hasn’t done before.',
				'image'   => 'resource-customer-loyalty.jpg',
				'source'  => 'https://www.way.com/business/insights/insurance/how-to-win-customer-loyalty-in-auto-insurance/',
			),
			array(
				'title'   => 'How embedded benefits improve insurance NPS and CSAT scores',
				'slug'    => 'embedded-benefits-for-nps-csat-scores',
				'type'    => 'blog',
				'excerpt' => 'Beat low NPS/CSAT scoring by adding more embedded benefits. Learn how top insurance carriers are using them to reduce churn.',
				'image'   => 'resource-nps-csat.jpg',
				'source'  => 'https://www.way.com/business/insights/insurance/embedded-benefits-for-nps-csat-scores/',
			),
			array(
				'title'   => 'Storm-proofing cars before the claims hit: Payouts vs prevention',
				'slug'    => 'storm-proofing-cars-before-the-claims',
				'type'    => 'blog',
				'excerpt' => 'Payouts or prevention? Here’s why the auto insurance industry needs to stop paying for storm damage and start preventing it.',
				'image'   => 'resource-storm-proofing.jpg',
				'source'  => 'https://www.way.com/business/insights/insurance/storm-proofing-cars-before-the-claims/',
			),
			array(
				'title'   => 'Harbor Insurance Increases Policyholder Satisfaction',
				'slug'    => 'harbor-case-study',
				'type'    => 'case-studies',
				'excerpt' => 'Here’s how Harbor Insurance saw an uptick in revenue and policyholder satisfaction after switching to Way’s Roadside.',
				'image'   => 'resource-harbor-case-study.jpg',
				'source'  => 'https://www.way.com/business/case-studies/insurance-carriers-and-mgas/harbor-case-study/',
			),
		),
	);
}

/** Create the terms that do not exist yet. Terms have no draft state, so they are created live. */
function wa_sync_resource_terms( $taxonomy, array $terms, $dry_run, &$report ) {
	foreach ( $terms as $term ) {
		if ( term_exists( $term['slug'], $taxonomy ) ) {
			$report['skipped'][] = 'Term "' . $term['name'] . '" (already exists)';
			continue;
		}
		$report['created'][] = 'Term "' . $term['name'] . '"';
		if ( $dry_run ) {
			continue;
		}
		$made = wp_insert_term( $term['name'], $taxonomy, array( 'slug' => $term['slug'] ) );
		if ( is_wp_error( $made ) ) {
			continue;
		}
		if ( isset( $term['card'] ) ) {
			update_term_meta( $made['term_id'], 'wa_card_label', $term['card'] );
			update_term_meta( $made['term_id'], 'wa_cta_label', $term['cta'] );
		}
	}
}

/** Called at the end of wa_design_sync(), so it shares its report and dry-run switch. */
function wa_design_sync_resources( $dry_run, &$report ) {
	$data = wa_design_sync_resources_data();

	wa_sync_resource_terms( 'wa_resource_type', $data['types'], $dry_run, $report );
	wa_sync_resource_terms( 'wa_resource_industry', $data['industries'], $dry_run, $report );

	$page = $data['page'];
	if ( wa_sync_find_page( $page['slug'], $page['template'] ) ) {
		$report['skipped'][] = 'Page "' . $page['title'] . '" (already exists)';
	} else {
		$report['created'][] = 'Page "' . $page['title'] . '" (draft)';
		if ( ! $dry_run ) {
			$id = wp_insert_post( array(
				'post_type'   => 'page',
				'post_status' => 'draft',
				'post_title'  => $page['title'],
				'post_name'   => $page['slug'],
			), true );
			if ( ! is_wp_error( $id ) && $id ) {
				update_post_meta( $id, '_wp_page_template', $page['template'] );
				foreach ( $page['meta'] as $key => $value ) {
					update_post_meta( $id, $key, $value );
				}
			}
		}
	}

	foreach ( $data['resources'] as $item ) {
		if ( wa_sync_find_by_title( 'wa_resource', $item['title'] ) ) {
			$report['skipped'][] = 'Resource "' . $item['title'] . '" (already exists)';
			continue;
		}
		$report['created'][] = 'Resource "' . $item['title'] . '" (draft)';
		if ( $dry_run ) {
			continue;
		}
		$id = wp_insert_post( array(
			'post_type'    => 'wa_resource',
			'post_status'  => 'draft',
			'post_title'   => $item['title'],
			'post_name'    => $item['slug'],
			'post_excerpt' => $item['excerpt'],
		), true );
		if ( is_wp_error( $id ) || ! $id ) {
			continue;
		}
		wp_set_object_terms( $id, $item['type'], 'wa_resource_type' );
		wp_set_object_terms( $id, 'insurance', 'wa_resource_industry' );
		update_post_meta( $id, 'wa_res_source_url', $item['source'] );
		$media = wa_seed_attachment( $item['image'] );
		if ( $media ) {
			set_post_thumbnail( $id, $media );
		}
	}
}
