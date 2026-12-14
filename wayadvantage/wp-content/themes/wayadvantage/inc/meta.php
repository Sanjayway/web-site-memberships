<?php
/**
 * Meta boxes - including a generic repeater - so structured content is editable without
 * a plugin dependency. (Neither driveassure nor autobenefits ships ACF, so this theme
 * stays on WordPress core only.)
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The field schema for every content type. Types: text, textarea, url, email, image,
 * select, checkbox, repeater (with 'fields').
 */
function wa_meta_schema() {
	return array(
		'wa_industry' => array(
			'title'  => __( 'Industry panel', 'wayadvantage' ),
			'fields' => array(
				array( 'key' => 'wa_tab_label', 'label' => __( 'Tab label', 'wayadvantage' ), 'type' => 'text', 'help' => __( 'Shown on the tab itself, e.g. "Insurance Carriers".', 'wayadvantage' ) ),
				array( 'key' => 'wa_anchor', 'label' => __( 'Anchor slug', 'wayadvantage' ), 'type' => 'text', 'help' => __( 'Used by footer links, e.g. "carriers". Lowercase, no spaces.', 'wayadvantage' ) ),
				array( 'key' => 'wa_heading', 'label' => __( 'Panel heading', 'wayadvantage' ), 'type' => 'text' ),
				array( 'key' => 'wa_blurb', 'label' => __( 'Panel intro', 'wayadvantage' ), 'type' => 'textarea' ),
				array( 'key' => 'wa_packages', 'label' => __( 'Packages', 'wayadvantage' ), 'type' => 'repeater', 'fields' => array(
					array( 'key' => 'icon', 'label' => __( 'Icon name', 'wayadvantage' ), 'type' => 'text', 'help' => __( 'A Lucide icon name, e.g. life-buoy, shield-check, wrench, wallet, gauge.', 'wayadvantage' ) ),
					array( 'key' => 'name', 'label' => __( 'Package name', 'wayadvantage' ), 'type' => 'text' ),
					array( 'key' => 'desc', 'label' => __( 'Description', 'wayadvantage' ), 'type' => 'text' ),
				) ),
				array( 'key' => 'wa_stat_big', 'label' => __( 'Headline figure', 'wayadvantage' ), 'type' => 'text', 'help' => __( 'Optional oversized number, e.g. $14.3B. Leave blank to hide.', 'wayadvantage' ) ),
				array( 'key' => 'wa_stat_headline', 'label' => __( 'Outcome headline', 'wayadvantage' ), 'type' => 'textarea' ),
				array( 'key' => 'wa_stats', 'label' => __( 'Outcome stats', 'wayadvantage' ), 'type' => 'repeater', 'fields' => array(
					array( 'key' => 'v', 'label' => __( 'Value', 'wayadvantage' ), 'type' => 'text' ),
					array( 'key' => 'k', 'label' => __( 'Label', 'wayadvantage' ), 'type' => 'text' ),
				) ),
				array( 'key' => 'wa_quote', 'label' => __( 'Pull quote', 'wayadvantage' ), 'type' => 'textarea' ),
				array( 'key' => 'wa_quote_by', 'label' => __( 'Quote attribution', 'wayadvantage' ), 'type' => 'text' ),
				array( 'key' => 'wa_quote_logo', 'label' => __( 'Quote logo', 'wayadvantage' ), 'type' => 'image' ),
				array( 'key' => 'wa_billboard', 'label' => __( 'Billboard image', 'wayadvantage' ), 'type' => 'image', 'help' => __( 'Large visual above the video. Leave empty to hide.', 'wayadvantage' ) ),
				array( 'key' => 'wa_video', 'label' => __( 'Video file', 'wayadvantage' ), 'type' => 'image', 'help' => __( 'Pick an MP4 from the Media Library. Leave empty to hide the video card.', 'wayadvantage' ) ),
				array( 'key' => 'wa_video_preview', 'label' => __( 'Video button loop', 'wayadvantage' ), 'type' => 'image', 'help' => __( 'Optional short, silent MP4 that plays inside the round video button. Empty uses the video file itself (heavier).', 'wayadvantage' ) ),
				array( 'key' => 'wa_video_poster', 'label' => __( 'Video poster image', 'wayadvantage' ), 'type' => 'image' ),
				array( 'key' => 'wa_video_title', 'label' => __( 'Video title', 'wayadvantage' ), 'type' => 'text' ),
				array( 'key' => 'wa_video_note', 'label' => __( 'Video caption', 'wayadvantage' ), 'type' => 'textarea' ),
				array( 'key' => 'wa_cta_label', 'label' => __( 'Panel CTA label', 'wayadvantage' ), 'type' => 'text' ),
				array( 'key' => 'wa_cta_url', 'label' => __( 'Panel CTA link', 'wayadvantage' ), 'type' => 'url' ),
				array( 'key' => 'wa_cta2_label', 'label' => __( 'Second CTA label', 'wayadvantage' ), 'type' => 'text', 'help' => __( 'Optional outline button beside the first, e.g. "Read case study".', 'wayadvantage' ) ),
				array( 'key' => 'wa_cta2_url', 'label' => __( 'Second CTA link', 'wayadvantage' ), 'type' => 'url' ),
				array( 'key' => 'wa_member_heading', 'label' => __( 'Membership block heading', 'wayadvantage' ), 'type' => 'text', 'help' => __( 'Optional dark block under the panel, e.g. for repair shops selling their own membership. Leave the heading empty to hide the block.', 'wayadvantage' ) ),
				array( 'key' => 'wa_member_eyebrow', 'label' => __( 'Membership block eyebrow', 'wayadvantage' ), 'type' => 'text' ),
				array( 'key' => 'wa_member_body', 'label' => __( 'Membership block intro', 'wayadvantage' ), 'type' => 'textarea' ),
				array( 'key' => 'wa_member_note_title', 'label' => __( 'Membership block callout title', 'wayadvantage' ), 'type' => 'text', 'help' => __( 'e.g. "The risk of doing nothing:"', 'wayadvantage' ) ),
				array( 'key' => 'wa_member_note', 'label' => __( 'Membership block callout text', 'wayadvantage' ), 'type' => 'textarea' ),
				array( 'key' => 'wa_member_cta_label', 'label' => __( 'Membership block CTA label', 'wayadvantage' ), 'type' => 'text' ),
				array( 'key' => 'wa_member_cta_url', 'label' => __( 'Membership block CTA link', 'wayadvantage' ), 'type' => 'url' ),
				array( 'key' => 'wa_member_items', 'label' => __( 'Membership block points', 'wayadvantage' ), 'type' => 'repeater', 'fields' => array(
					array( 'key' => 'icon', 'label' => __( 'Icon name', 'wayadvantage' ), 'type' => 'text' ),
					array( 'key' => 'title', 'label' => __( 'Title', 'wayadvantage' ), 'type' => 'text' ),
					array( 'key' => 'desc', 'label' => __( 'Description', 'wayadvantage' ), 'type' => 'text' ),
				) ),
			),
		),
		'wa_benefit' => array(
			'title'  => __( 'Benefit', 'wayadvantage' ),
			'fields' => array(
				array( 'key' => 'wa_group', 'label' => __( 'Group', 'wayadvantage' ), 'type' => 'select', 'options' => array(
					'protection' => __( 'Peace of Mind (protection)', 'wayadvantage' ),
					'savings'    => __( 'Everyday Savings', 'wayadvantage' ),
				) ),
				array( 'key' => 'wa_icon', 'label' => __( 'Icon name', 'wayadvantage' ), 'type' => 'text' ),
				array( 'key' => 'wa_desc', 'label' => __( 'Description', 'wayadvantage' ), 'type' => 'textarea' ),
			),
		),
		'wa_delivery' => array(
			'title'  => __( 'Delivery card', 'wayadvantage' ),
			'fields' => array(
				array( 'key' => 'wa_icon', 'label' => __( 'Icon name', 'wayadvantage' ), 'type' => 'text' ),
				array( 'key' => 'wa_eyebrow', 'label' => __( 'Eyebrow', 'wayadvantage' ), 'type' => 'text', 'help' => __( 'Launch timing, e.g. "Live in ~60 days". Shown at the foot of the card.', 'wayadvantage' ) ),
				array( 'key' => 'wa_points', 'label' => __( 'Bullet points', 'wayadvantage' ), 'type' => 'repeater', 'help' => __( 'On desktop the first three show as pills over the phone image while this card is active.', 'wayadvantage' ), 'fields' => array(
					array( 'key' => 'text', 'label' => __( 'Point', 'wayadvantage' ), 'type' => 'text' ),
					array( 'key' => 'icon', 'label' => __( 'Icon name (Lucide, optional)', 'wayadvantage' ), 'type' => 'text' ),
				) ),
				array( 'key' => 'wa_ship_image', 'label' => __( 'Phone image', 'wayadvantage' ), 'type' => 'image', 'help' => __( 'Shown beside the cards while this one is active. Portrait, about 1000 x 1540px. Empty uses the first card\'s image.', 'wayadvantage' ) ),
				array( 'key' => 'wa_ship_visual', 'label' => __( 'Visual beside the cards', 'wayadvantage' ), 'type' => 'select', 'options' => array(
					'image'   => __( 'Phone image (above)', 'wayadvantage' ),
					'browser' => __( 'Browser mock-up (iFrame)', 'wayadvantage' ),
					'code'    => __( 'Code mock-up (API)', 'wayadvantage' ),
				), 'help' => __( 'The mock-ups are drawn from the fields below; the image is used when "Phone image" is picked.', 'wayadvantage' ) ),
				array( 'key' => 'wa_mock_url', 'label' => __( 'Mock-up title bar', 'wayadvantage' ), 'type' => 'text', 'help' => __( 'Browser: the address, e.g. brandx.com/members/benefits. Code: the call, e.g. POST /v1/... ', 'wayadvantage' ) ),
				array( 'key' => 'wa_mock_brand', 'label' => __( 'Browser mock-up: partner name', 'wayadvantage' ), 'type' => 'text' ),
				array( 'key' => 'wa_mock_title', 'label' => __( 'Browser mock-up: frame heading', 'wayadvantage' ), 'type' => 'text' ),
				array( 'key' => 'wa_mock_rows', 'label' => __( 'Browser mock-up: rows', 'wayadvantage' ), 'type' => 'repeater', 'fields' => array(
					array( 'key' => 'icon', 'label' => __( 'Icon name (Lucide)', 'wayadvantage' ), 'type' => 'text' ),
					array( 'key' => 'label', 'label' => __( 'Label', 'wayadvantage' ), 'type' => 'text' ),
					array( 'key' => 'value', 'label' => __( 'Value', 'wayadvantage' ), 'type' => 'text' ),
				) ),
				array( 'key' => 'wa_mock_cta', 'label' => __( 'Browser mock-up: button', 'wayadvantage' ), 'type' => 'text' ),
				array( 'key' => 'wa_mock_code', 'label' => __( 'Code mock-up: request and response', 'wayadvantage' ), 'type' => 'textarea', 'help' => __( 'Shown as typed. JSON keys and strings are coloured; a line like "200 OK" is shown as the status.', 'wayadvantage' ) ),
				array( 'key' => 'wa_cta_label', 'label' => __( 'CTA label', 'wayadvantage' ), 'type' => 'text' ),
				array( 'key' => 'wa_cta_url', 'label' => __( 'CTA link', 'wayadvantage' ), 'type' => 'url', 'help' => __( 'Once the /developer/ hub is published, a link to the Embedded API page (or none) goes to the hub instead. Any other link is kept.', 'wayadvantage' ) ),
			),
		),
		'wa_quote' => array(
			'title'  => __( 'Quote details', 'wayadvantage' ),
			'fields' => array(
				array( 'key' => 'wa_person', 'label' => __( 'Person', 'wayadvantage' ), 'type' => 'text' ),
				array( 'key' => 'wa_role', 'label' => __( 'Role and company', 'wayadvantage' ), 'type' => 'text' ),
				array( 'key' => 'wa_quote_title', 'label' => __( 'Quote headline', 'wayadvantage' ), 'type' => 'text', 'help' => __( 'Optional. A short line in bold above the quote. Leave empty to show the quote alone.', 'wayadvantage' ) ),
				array( 'key' => 'wa_logo', 'label' => __( 'Company logo', 'wayadvantage' ), 'type' => 'image' ),
				array( 'key' => 'wa_source_label', 'label' => __( 'Source label', 'wayadvantage' ), 'type' => 'text' ),
				array( 'key' => 'wa_source_url', 'label' => __( 'Source link', 'wayadvantage' ), 'type' => 'url' ),
			),
		),
		'wa_endpoint' => array(
			'title'  => __( 'Vertical', 'wayadvantage' ),
			'fields' => array(
				array( 'key' => 'wa_icon', 'label' => __( 'Icon name', 'wayadvantage' ), 'type' => 'text' ),
				array( 'key' => 'wa_status', 'label' => __( 'Status pill', 'wayadvantage' ), 'type' => 'text', 'help' => __( 'e.g. "Live", "Launching in ~90 days".', 'wayadvantage' ) ),
				array( 'key' => 'wa_routes', 'label' => __( 'Endpoints', 'wayadvantage' ), 'type' => 'repeater', 'fields' => array(
					array( 'key' => 'method', 'label' => __( 'Method', 'wayadvantage' ), 'type' => 'text' ),
					array( 'key' => 'path', 'label' => __( 'Path', 'wayadvantage' ), 'type' => 'text' ),
					array( 'key' => 'desc', 'label' => __( 'What it does', 'wayadvantage' ), 'type' => 'text' ),
				) ),
			),
		),
		'wa_news' => array(
			'title'  => __( 'Press release details', 'wayadvantage' ),
			'fields' => array(
				array( 'key' => 'wa_news_date', 'label' => __( 'Date (as shown)', 'wayadvantage' ), 'type' => 'text', 'help' => __( 'e.g. August 13, 2026', 'wayadvantage' ) ),
				array( 'key' => 'wa_news_source', 'label' => __( 'Source', 'wayadvantage' ), 'type' => 'text', 'help' => __( 'e.g. Business Wire', 'wayadvantage' ) ),
				array( 'key' => 'wa_news_badge', 'label' => __( 'Badge', 'wayadvantage' ), 'type' => 'text', 'help' => __( 'Optional pill before the date, e.g. "Latest". Leave empty to hide.', 'wayadvantage' ) ),
				array( 'key' => 'wa_news_quote', 'label' => __( 'Pull quote', 'wayadvantage' ), 'type' => 'textarea' ),
				array( 'key' => 'wa_news_quote_by', 'label' => __( 'Pull quote attribution', 'wayadvantage' ), 'type' => 'text' ),
				array( 'key' => 'wa_news_url', 'label' => __( 'Release link', 'wayadvantage' ), 'type' => 'url' ),
				array( 'key' => 'wa_news_cta_label', 'label' => __( 'Link label', 'wayadvantage' ), 'type' => 'text', 'help' => __( 'e.g. Read the release', 'wayadvantage' ) ),
				array( 'key' => 'wa_news_compact', 'label' => __( 'Show as a compact card (older release)', 'wayadvantage' ), 'type' => 'checkbox' ),
			),
		),
		'wa_press' => array(
			'title'  => __( 'Press mention', 'wayadvantage' ),
			'fields' => array(
				array( 'key' => 'wa_source_url', 'label' => __( 'Link', 'wayadvantage' ), 'type' => 'url' ),
			),
		),
		'wa_team' => array(
			'title'  => __( 'Team member', 'wayadvantage' ),
			'fields' => array(
				array( 'key' => 'wa_team_role', 'label' => __( 'Job title', 'wayadvantage' ), 'type' => 'text', 'help' => __( 'Shown under the name, e.g. "VP, Way Benefits".', 'wayadvantage' ) ),
			),
		),
		'wa_job' => array(
			'title'  => __( 'Job opening', 'wayadvantage' ),
			'fields' => array(
				array( 'key' => 'wa_job_team', 'label' => __( 'Team', 'wayadvantage' ), 'type' => 'text', 'help' => __( 'e.g. "Way Advantage".', 'wayadvantage' ) ),
				array( 'key' => 'wa_job_location', 'label' => __( 'Location', 'wayadvantage' ), 'type' => 'text', 'help' => __( 'e.g. "Remote" or "Fremont, CA".', 'wayadvantage' ) ),
				array( 'key' => 'wa_job_type', 'label' => __( 'Type', 'wayadvantage' ), 'type' => 'text', 'help' => __( 'e.g. "Full time".', 'wayadvantage' ) ),
				array( 'key' => 'wa_job_summary', 'label' => __( 'Summary', 'wayadvantage' ), 'type' => 'textarea', 'help' => __( 'One or two sentences shown on the card; the full description is the main editor, behind "Role details".', 'wayadvantage' ) ),
				array( 'key' => 'wa_job_apply_url', 'label' => __( 'Apply link', 'wayadvantage' ), 'type' => 'text', 'help' => __( 'Optional, e.g. a job board URL. Empty means "Apply" emails the Careers page\'s address with the role in the subject.', 'wayadvantage' ) ),
			),
		),
		'wa_partner' => array(
			'title'  => __( 'Partner', 'wayadvantage' ),
			'fields' => array(
				array( 'key' => 'wa_source_url', 'label' => __( 'Link (optional)', 'wayadvantage' ), 'type' => 'url' ),
			),
		),
		'wa_resource' => array(
			'title'  => __( 'Resource details', 'wayadvantage' ),
			'fields' => array(
				array( 'key' => 'wa_res_date', 'label' => __( 'Date (as shown)', 'wayadvantage' ), 'type' => 'text', 'help' => __( 'Optional, e.g. July 2026. Leave empty to hide.', 'wayadvantage' ) ),
				array( 'key' => 'wa_res_industry', 'label' => __( 'Industry', 'wayadvantage' ), 'type' => 'text', 'section' => __( 'Case study summary panel', 'wayadvantage' ), 'help' => __( 'Fill these on case studies only. The panel is hidden while all three are empty.', 'wayadvantage' ) ),
				array( 'key' => 'wa_res_company_size', 'label' => __( 'Company size', 'wayadvantage' ), 'type' => 'text' ),
				array( 'key' => 'wa_res_location', 'label' => __( 'Location', 'wayadvantage' ), 'type' => 'text' ),
				array( 'key' => 'wa_res_file', 'label' => __( 'Download file', 'wayadvantage' ), 'type' => 'image', 'section' => __( 'Download (white papers)', 'wayadvantage' ), 'help' => __( 'Pick a PDF from the Media Library.', 'wayadvantage' ) ),
				array( 'key' => 'wa_res_download_url', 'label' => __( 'Or a download link', 'wayadvantage' ), 'type' => 'url', 'help' => __( 'Use instead of a file when the download is gated behind a HubSpot landing page.', 'wayadvantage' ) ),
				array( 'key' => 'wa_res_download_label', 'label' => __( 'Download button label', 'wayadvantage' ), 'type' => 'text', 'help' => __( 'The button is hidden until this and a file or link are set.', 'wayadvantage' ) ),
				array( 'key' => 'wa_res_source_url', 'label' => __( 'Original URL (way.com/business)', 'wayadvantage' ), 'type' => 'url', 'section' => __( 'Migration', 'wayadvantage' ), 'help' => __( 'Not shown on the site. Records where this piece came from, for the redirect list.', 'wayadvantage' ) ),
			),
		),
	);
}

/**
 * Per-page section fields. Attached by page template, so each page's sections are edited
 * on that page's own screen rather than in a global settings blob.
 */
function wa_page_schema() {
	return array(
		'front-page' => array(
			'title'  => __( 'Home page sections', 'wayadvantage' ),
			'fields' => array(
				array( 'key' => 'wa_hero_toggle_b_label', 'label' => __( 'Companies tab label', 'wayadvantage' ), 'type' => 'text', 'section' => __( 'Hero - toggle (fill both to switch the hero to the Companies / Consumers toggle)', 'wayadvantage' ) ),
				array( 'key' => 'wa_hero_toggle_d_label', 'label' => __( 'Consumers tab label', 'wayadvantage' ), 'type' => 'text' ),

				array( 'key' => 'wa_hero_b_eyebrow', 'label' => __( 'Hero (business) eyebrow (not shown in the current hero)', 'wayadvantage' ), 'type' => 'text', 'section' => __( 'Hero - for business', 'wayadvantage' ) ),
				array( 'key' => 'wa_hero_b_heading', 'label' => __( 'Hero (business) heading', 'wayadvantage' ), 'type' => 'textarea', 'help' => __( 'Each line here is a line on the page (phones wrap freely). Wrap words in *asterisks* to show them in the accent colour, e.g. "Embedded roadside that *keeps policyholders renewing*".', 'wayadvantage' ) ),
				array( 'key' => 'wa_hero_b_body', 'label' => __( 'Hero (business) body', 'wayadvantage' ), 'type' => 'textarea' ),
				array( 'key' => 'wa_hero_b_chips', 'label' => __( 'Hero (business) chips', 'wayadvantage' ), 'type' => 'repeater', 'fields' => array(
					array( 'key' => 'text', 'label' => __( 'Chip', 'wayadvantage' ), 'type' => 'text' ),
					array( 'key' => 'icon', 'label' => __( 'Icon name (Lucide, optional)', 'wayadvantage' ), 'type' => 'text' ),
				) ),
				array( 'key' => 'wa_hero_b_cta1_label', 'label' => __( 'Primary CTA label', 'wayadvantage' ), 'type' => 'text' ),
				array( 'key' => 'wa_hero_b_cta1_url', 'label' => __( 'Primary CTA link', 'wayadvantage' ), 'type' => 'url' ),
				array( 'key' => 'wa_hero_b_cta2_label', 'label' => __( 'Secondary CTA label', 'wayadvantage' ), 'type' => 'text' ),
				array( 'key' => 'wa_hero_b_cta2_url', 'label' => __( 'Secondary CTA link', 'wayadvantage' ), 'type' => 'url' ),
				array( 'key' => 'wa_hero_b_stats', 'label' => __( 'Hero stat row', 'wayadvantage' ), 'type' => 'repeater', 'help' => __( 'Shown only in the split hero (toggle labels empty). The toggle hero shows the "Trusted by" badge instead.', 'wayadvantage' ), 'fields' => array(
					array( 'key' => 'v', 'label' => __( 'Value', 'wayadvantage' ), 'type' => 'text' ),
					array( 'key' => 'k', 'label' => __( 'Label', 'wayadvantage' ), 'type' => 'text' ),
				) ),
				array( 'key' => 'wa_hero_b_slide_1', 'label' => __( 'Hero slide 1', 'wayadvantage' ), 'type' => 'image', 'help' => __( 'The photo carousel on the right of the hero, in order. Portrait or square, at least 1100px wide; the image alt text is read out. Empty slides are skipped.', 'wayadvantage' ) ),
				array( 'key' => 'wa_hero_b_slide_1_value', 'label' => __( 'Hero slide 1 stat', 'wayadvantage' ), 'type' => 'text', 'help' => __( 'Optional, e.g. "500+". With a stat or its label set, this slide shows them in place of the Trusted by badge.', 'wayadvantage' ) ),
				array( 'key' => 'wa_hero_b_slide_1_label', 'label' => __( 'Hero slide 1 stat label', 'wayadvantage' ), 'type' => 'text', 'help' => __( 'e.g. "enterprise partners".', 'wayadvantage' ) ),
				array( 'key' => 'wa_hero_b_slide_2', 'label' => __( 'Hero slide 2', 'wayadvantage' ), 'type' => 'image' ),
				array( 'key' => 'wa_hero_b_slide_2_value', 'label' => __( 'Hero slide 2 stat', 'wayadvantage' ), 'type' => 'text' ),
				array( 'key' => 'wa_hero_b_slide_2_label', 'label' => __( 'Hero slide 2 stat label', 'wayadvantage' ), 'type' => 'text' ),
				array( 'key' => 'wa_hero_b_slide_3', 'label' => __( 'Hero slide 3', 'wayadvantage' ), 'type' => 'image' ),
				array( 'key' => 'wa_hero_b_slide_3_value', 'label' => __( 'Hero slide 3 stat', 'wayadvantage' ), 'type' => 'text' ),
				array( 'key' => 'wa_hero_b_slide_3_label', 'label' => __( 'Hero slide 3 stat label', 'wayadvantage' ), 'type' => 'text' ),
				array( 'key' => 'wa_hero_b_image', 'label' => __( 'Hero photo (fallback)', 'wayadvantage' ), 'type' => 'image', 'help' => __( 'Shown alone when no hero slide is set.', 'wayadvantage' ) ),
				array( 'key' => 'wa_hero_b_trust_label', 'label' => __( 'Badge small line', 'wayadvantage' ), 'type' => 'text', 'help' => __( 'Under the large line on the carousel badge, e.g. "active drivers". Leave both badge lines empty to hide the badge.', 'wayadvantage' ) ),
				array( 'key' => 'wa_hero_b_trust_value', 'label' => __( 'Badge large line', 'wayadvantage' ), 'type' => 'text', 'help' => __( 'The figure on the carousel badge, e.g. "11M+".', 'wayadvantage' ) ),
				array( 'key' => 'wa_hero_b_avatars', 'label' => __( 'Faces in the badge', 'wayadvantage' ), 'type' => 'image', 'help' => __( 'One image of overlapping faces. Leave empty to hide.', 'wayadvantage' ) ),
				array( 'key' => 'wa_hero_b_media_cta_label', 'label' => __( 'Photo card button label (not used by the current hero)', 'wayadvantage' ), 'type' => 'text' ),
				array( 'key' => 'wa_hero_b_media_cta_url', 'label' => __( 'Photo card button link (not used by the current hero)', 'wayadvantage' ), 'type' => 'url' ),

				array( 'key' => 'wa_proof_eyebrow', 'label' => __( 'Results strip label', 'wayadvantage' ), 'type' => 'text', 'section' => __( 'Results strip (under the hero, Companies view)', 'wayadvantage' ), 'help' => __( 'Whose results these are, e.g. "Non-standard MGA partner results".', 'wayadvantage' ) ),
				array( 'key' => 'wa_proof_items', 'label' => __( 'Results', 'wayadvantage' ), 'type' => 'repeater', 'help' => __( 'Leave empty to hide the strip.', 'wayadvantage' ), 'fields' => array(
					array( 'key' => 'v', 'label' => __( 'Value', 'wayadvantage' ), 'type' => 'text' ),
					array( 'key' => 'k', 'label' => __( 'Label', 'wayadvantage' ), 'type' => 'text' ),
				) ),
				array( 'key' => 'wa_proof_note', 'label' => __( 'Results strip footnote (not shown in the current design)', 'wayadvantage' ), 'type' => 'text' ),

				array( 'key' => 'wa_hero_d_eyebrow', 'label' => __( 'Hero (drivers) eyebrow - hidden while the toggle is on', 'wayadvantage' ), 'type' => 'text', 'section' => __( 'Hero - for drivers', 'wayadvantage' ) ),
				array( 'key' => 'wa_hero_d_heading', 'label' => __( 'Hero (drivers) heading', 'wayadvantage' ), 'type' => 'textarea' ),
				array( 'key' => 'wa_hero_d_body', 'label' => __( 'Hero (drivers) body', 'wayadvantage' ), 'type' => 'textarea' ),
				array( 'key' => 'wa_signin_heading', 'label' => __( 'Sign-in card heading', 'wayadvantage' ), 'type' => 'text' ),
				array( 'key' => 'wa_signin_body', 'label' => __( 'Sign-in card body', 'wayadvantage' ), 'type' => 'textarea' ),
				array( 'key' => 'wa_signin_cta', 'label' => __( 'Sign-in button label', 'wayadvantage' ), 'type' => 'text' ),
				array( 'key' => 'wa_signin_footnote', 'label' => __( 'Sign-in footnote', 'wayadvantage' ), 'type' => 'text' ),
				array( 'key' => 'wa_signin_tiles', 'label' => __( 'Locked benefit tiles', 'wayadvantage' ), 'type' => 'repeater', 'fields' => array(
					array( 'key' => 'icon', 'label' => __( 'Icon name', 'wayadvantage' ), 'type' => 'text' ),
					array( 'key' => 'text', 'label' => __( 'Label', 'wayadvantage' ), 'type' => 'text' ),
				) ),

				array( 'key' => 'wa_marquee_label', 'label' => __( 'Partner marquee label', 'wayadvantage' ), 'type' => 'text', 'section' => __( 'Section headers', 'wayadvantage' ) ),
				array( 'key' => 'wa_business_eyebrow', 'label' => __( 'Industries eyebrow', 'wayadvantage' ), 'type' => 'text' ),
				array( 'key' => 'wa_business_heading', 'label' => __( 'Industries heading', 'wayadvantage' ), 'type' => 'textarea' ),
				array( 'key' => 'wa_business_outcome_label', 'label' => __( 'Industry results label', 'wayadvantage' ), 'type' => 'text', 'help' => __( 'Small label over each industry\'s results headline in the black panel. Empty shows "Outcome".', 'wayadvantage' ) ),
				array( 'key' => 'wa_business_body', 'label' => __( 'Industries intro (not shown in the current design)', 'wayadvantage' ), 'type' => 'textarea' ),
				array( 'key' => 'wa_catalog_eyebrow', 'label' => __( 'Membership eyebrow', 'wayadvantage' ), 'type' => 'text' ),
				array( 'key' => 'wa_catalog_heading', 'label' => __( 'Membership heading', 'wayadvantage' ), 'type' => 'textarea' ),
				array( 'key' => 'wa_catalog_body', 'label' => __( 'Membership intro', 'wayadvantage' ), 'type' => 'textarea' ),
				array( 'key' => 'wa_group_protection_title', 'label' => __( 'Protection group title', 'wayadvantage' ), 'type' => 'text' ),
				array( 'key' => 'wa_group_protection_body', 'label' => __( 'Protection group intro (not shown in the current design)', 'wayadvantage' ), 'type' => 'textarea' ),
				array( 'key' => 'wa_group_savings_title', 'label' => __( 'Savings group title', 'wayadvantage' ), 'type' => 'text' ),
				array( 'key' => 'wa_group_savings_body', 'label' => __( 'Savings group intro (not shown in the current design)', 'wayadvantage' ), 'type' => 'textarea' ),
				array( 'key' => 'wa_group_protection_icon', 'label' => __( 'Protection card icon (Lucide name)', 'wayadvantage' ), 'type' => 'text', 'help' => __( 'e.g. shield-check', 'wayadvantage' ) ),
				array( 'key' => 'wa_group_savings_icon', 'label' => __( 'Savings card icon (Lucide name)', 'wayadvantage' ), 'type' => 'text', 'help' => __( 'e.g. wallet', 'wayadvantage' ) ),
				array( 'key' => 'wa_deliver_eyebrow', 'label' => __( 'How it ships eyebrow', 'wayadvantage' ), 'type' => 'text' ),
				array( 'key' => 'wa_deliver_heading', 'label' => __( 'How it ships heading', 'wayadvantage' ), 'type' => 'textarea', 'help' => __( 'Wrap words in *asterisks* to show them in the muted grey, e.g. "3 ways to put Way Advantage *in front of your customers*".', 'wayadvantage' ) ),
				array( 'key' => 'wa_drivers_eyebrow', 'label' => __( 'Consumer eyebrow', 'wayadvantage' ), 'type' => 'text' ),
				array( 'key' => 'wa_drivers_heading', 'label' => __( 'Consumer heading', 'wayadvantage' ), 'type' => 'textarea' ),
				array( 'key' => 'wa_drivers_body', 'label' => __( 'Consumer intro', 'wayadvantage' ), 'type' => 'textarea' ),
				array( 'key' => 'wa_drivers_image', 'label' => __( 'Consumer app image (not shown in the current design)', 'wayadvantage' ), 'type' => 'image' ),
				array( 'key' => 'wa_consumer_photo_1', 'label' => __( 'Consumer photo 1', 'wayadvantage' ), 'type' => 'image', 'help' => __( 'The photo collage above the consumer heading, 13 tiles in collage order: 1-6 the left cluster (outer columns first, shown blurred), 7 the middle, 8-13 the right cluster (10-13 blurred). Any photo works; it is cropped to a small portrait tile. Empty tiles are skipped.', 'wayadvantage' ) ),
				array( 'key' => 'wa_consumer_photo_2', 'label' => __( 'Consumer photo 2', 'wayadvantage' ), 'type' => 'image' ),
				array( 'key' => 'wa_consumer_photo_3', 'label' => __( 'Consumer photo 3', 'wayadvantage' ), 'type' => 'image' ),
				array( 'key' => 'wa_consumer_photo_4', 'label' => __( 'Consumer photo 4', 'wayadvantage' ), 'type' => 'image' ),
				array( 'key' => 'wa_consumer_photo_5', 'label' => __( 'Consumer photo 5', 'wayadvantage' ), 'type' => 'image' ),
				array( 'key' => 'wa_consumer_photo_6', 'label' => __( 'Consumer photo 6', 'wayadvantage' ), 'type' => 'image' ),
				array( 'key' => 'wa_consumer_photo_7', 'label' => __( 'Consumer photo 7', 'wayadvantage' ), 'type' => 'image' ),
				array( 'key' => 'wa_consumer_photo_8', 'label' => __( 'Consumer photo 8', 'wayadvantage' ), 'type' => 'image' ),
				array( 'key' => 'wa_consumer_photo_9', 'label' => __( 'Consumer photo 9', 'wayadvantage' ), 'type' => 'image' ),
				array( 'key' => 'wa_consumer_photo_10', 'label' => __( 'Consumer photo 10', 'wayadvantage' ), 'type' => 'image' ),
				array( 'key' => 'wa_consumer_photo_11', 'label' => __( 'Consumer photo 11', 'wayadvantage' ), 'type' => 'image' ),
				array( 'key' => 'wa_consumer_photo_12', 'label' => __( 'Consumer photo 12', 'wayadvantage' ), 'type' => 'image' ),
				array( 'key' => 'wa_consumer_photo_13', 'label' => __( 'Consumer photo 13', 'wayadvantage' ), 'type' => 'image' ),
				array( 'key' => 'wa_consumer_tiles', 'label' => __( 'Consumer services', 'wayadvantage' ), 'type' => 'repeater', 'help' => __( 'Cards under the consumer intro, three to a row: name, one-line description and an icon (a Lucide icon name, e.g. car, fuel, zap).', 'wayadvantage' ), 'fields' => array(
					array( 'key' => 'icon', 'label' => __( 'Icon name', 'wayadvantage' ), 'type' => 'text' ),
					array( 'key' => 'name', 'label' => __( 'Name', 'wayadvantage' ), 'type' => 'text' ),
					array( 'key' => 'desc', 'label' => __( 'Description', 'wayadvantage' ), 'type' => 'text' ),
				) ),
				array( 'key' => 'wa_mock_brand', 'label' => __( 'Partner brand name', 'wayadvantage' ), 'type' => 'text', 'section' => __( 'The consumer side - app mock-up (not shown in the current design)', 'wayadvantage' ), 'help' => __( 'Shown beside the Way logo, e.g. "Brand X".', 'wayadvantage' ) ),
				array( 'key' => 'wa_mock_time', 'label' => __( 'Status-bar time', 'wayadvantage' ), 'type' => 'text' ),
				array( 'key' => 'wa_mock_stats', 'label' => __( 'Top stat cards', 'wayadvantage' ), 'type' => 'repeater', 'fields' => array(
					array( 'key' => 'label', 'label' => __( 'Label', 'wayadvantage' ), 'type' => 'text' ),
					array( 'key' => 'value', 'label' => __( 'Value', 'wayadvantage' ), 'type' => 'text' ),
				) ),
				array( 'key' => 'wa_mock_plan_label', 'label' => __( 'Plan heading', 'wayadvantage' ), 'type' => 'text' ),
				array( 'key' => 'wa_mock_plan_title', 'label' => __( 'Plan name', 'wayadvantage' ), 'type' => 'text' ),
				array( 'key' => 'wa_mock_plan_meta', 'label' => __( 'Plan details', 'wayadvantage' ), 'type' => 'repeater', 'help' => __( 'The last value is shown in green (status).', 'wayadvantage' ), 'fields' => array(
					array( 'key' => 'label', 'label' => __( 'Label', 'wayadvantage' ), 'type' => 'text' ),
					array( 'key' => 'value', 'label' => __( 'Value', 'wayadvantage' ), 'type' => 'text' ),
				) ),
				array( 'key' => 'wa_mock_offers', 'label' => __( 'Plan offers', 'wayadvantage' ), 'type' => 'repeater', 'fields' => array(
					array( 'key' => 'text', 'label' => __( 'Offer', 'wayadvantage' ), 'type' => 'text' ),
					array( 'key' => 'action', 'label' => __( 'Action label', 'wayadvantage' ), 'type' => 'text' ),
				) ),
				array( 'key' => 'wa_mock_plan_cta', 'label' => __( 'Plan button label', 'wayadvantage' ), 'type' => 'text' ),
				array( 'key' => 'wa_mock_services_label', 'label' => __( 'Services heading', 'wayadvantage' ), 'type' => 'text' ),
				array( 'key' => 'wa_mock_services', 'label' => __( 'Services grid', 'wayadvantage' ), 'type' => 'repeater', 'fields' => array(
					array( 'key' => 'icon', 'label' => __( 'Icon name', 'wayadvantage' ), 'type' => 'text' ),
					array( 'key' => 'label', 'label' => __( 'Label', 'wayadvantage' ), 'type' => 'text' ),
				) ),
				array( 'key' => 'wa_mock_partner_eyebrow', 'label' => __( 'Partner space eyebrow', 'wayadvantage' ), 'type' => 'text' ),
				array( 'key' => 'wa_mock_partner_title', 'label' => __( 'Partner space title', 'wayadvantage' ), 'type' => 'text' ),
				array( 'key' => 'wa_mock_partner_body', 'label' => __( 'Partner space text', 'wayadvantage' ), 'type' => 'textarea' ),
				array( 'key' => 'wa_mock_partner_cta', 'label' => __( 'Partner space button label', 'wayadvantage' ), 'type' => 'text' ),
				array( 'key' => 'wa_mock_nav', 'label' => __( 'Bottom navigation', 'wayadvantage' ), 'type' => 'repeater', 'fields' => array(
					array( 'key' => 'icon', 'label' => __( 'Icon name', 'wayadvantage' ), 'type' => 'text' ),
					array( 'key' => 'label', 'label' => __( 'Label', 'wayadvantage' ), 'type' => 'text' ),
				) ),
				array( 'key' => 'wa_consumer_callouts', 'label' => __( 'Numbered callouts under the phone (not shown in the current design)', 'wayadvantage' ), 'type' => 'repeater', 'fields' => array(
					array( 'key' => 'title', 'label' => __( 'Title', 'wayadvantage' ), 'type' => 'text' ),
					array( 'key' => 'desc', 'label' => __( 'Description', 'wayadvantage' ), 'type' => 'text' ),
				) ),
				array( 'key' => 'wa_voices_eyebrow', 'label' => __( 'Quotes eyebrow (not shown in the current design)', 'wayadvantage' ), 'type' => 'text' ),
				array( 'key' => 'wa_voices_heading', 'label' => __( 'Quotes heading', 'wayadvantage' ), 'type' => 'textarea' ),
				array( 'key' => 'wa_voices_body', 'label' => __( 'Quotes intro', 'wayadvantage' ), 'type' => 'textarea' ),
				array( 'key' => 'wa_voices_more_heading', 'label' => __( '"And many more" card heading (not shown in the current design)', 'wayadvantage' ), 'type' => 'text', 'help' => __( 'Dark card after the last quote. Leave empty to hide it.', 'wayadvantage' ) ),
				array( 'key' => 'wa_voices_more_body', 'label' => __( '"And many more" card text', 'wayadvantage' ), 'type' => 'text' ),
				array( 'key' => 'wa_voices_more_cta_label', 'label' => __( '"And many more" card CTA label', 'wayadvantage' ), 'type' => 'text' ),
				array( 'key' => 'wa_voices_more_cta_url', 'label' => __( '"And many more" card CTA link', 'wayadvantage' ), 'type' => 'url' ),
				array( 'key' => 'wa_press_eyebrow', 'label' => __( 'Press eyebrow', 'wayadvantage' ), 'type' => 'text' ),

				array( 'key' => 'wa_contact_heading', 'label' => __( 'Contact heading', 'wayadvantage' ), 'type' => 'text', 'section' => __( 'Contact', 'wayadvantage' ) ),
				array( 'key' => 'wa_contact_body', 'label' => __( 'Contact intro', 'wayadvantage' ), 'type' => 'textarea' ),
				array( 'key' => 'wa_contact_phone', 'label' => __( 'Contact phone', 'wayadvantage' ), 'type' => 'text', 'help' => __( 'Shown beside the email address, e.g. +1 (408) 663-5478. Leave empty to hide.', 'wayadvantage' ) ),
				array( 'key' => 'wa_contact_points', 'label' => __( 'Contact bullets', 'wayadvantage' ), 'type' => 'repeater', 'fields' => array(
					array( 'key' => 'text', 'label' => __( 'Bullet', 'wayadvantage' ), 'type' => 'text' ),
				) ),
				array( 'key' => 'wa_contact_points_intro', 'label' => __( 'Line above the bullets', 'wayadvantage' ), 'type' => 'text', 'help' => __( 'e.g. "Simply fill out the form and connect with our team to:". Leave empty to hide.', 'wayadvantage' ) ),
				array( 'key' => 'wa_contact_email_label', 'label' => __( 'Email tile label', 'wayadvantage' ), 'type' => 'text', 'help' => __( 'The address itself is the Sales email under Appearance > Customize > Contact details.', 'wayadvantage' ) ),
				array( 'key' => 'wa_contact_phone_label', 'label' => __( 'Phone tile label', 'wayadvantage' ), 'type' => 'text' ),
				array( 'key' => 'wa_form_heading', 'label' => __( 'Form heading', 'wayadvantage' ), 'type' => 'text' ),
				array( 'key' => 'wa_form_intro', 'label' => __( 'Form intro', 'wayadvantage' ), 'type' => 'textarea' ),
				array( 'key' => 'wa_form_label_first', 'label' => __( 'Form label: first name', 'wayadvantage' ), 'type' => 'text' ),
				array( 'key' => 'wa_form_hint_first', 'label' => __( 'Form placeholder: first name', 'wayadvantage' ), 'type' => 'text' ),
				array( 'key' => 'wa_form_label_last', 'label' => __( 'Form label: last name', 'wayadvantage' ), 'type' => 'text' ),
				array( 'key' => 'wa_form_hint_last', 'label' => __( 'Form placeholder: last name', 'wayadvantage' ), 'type' => 'text' ),
				array( 'key' => 'wa_form_label_company', 'label' => __( 'Form label: company', 'wayadvantage' ), 'type' => 'text' ),
				array( 'key' => 'wa_form_hint_company', 'label' => __( 'Form placeholder: company', 'wayadvantage' ), 'type' => 'text' ),
				array( 'key' => 'wa_form_label_email', 'label' => __( 'Form label: work email', 'wayadvantage' ), 'type' => 'text' ),
				array( 'key' => 'wa_form_hint_email', 'label' => __( 'Form placeholder: work email', 'wayadvantage' ), 'type' => 'text' ),
				array( 'key' => 'wa_form_label_phone', 'label' => __( 'Form label: phone', 'wayadvantage' ), 'type' => 'text' ),
				array( 'key' => 'wa_form_hint_phone', 'label' => __( 'Form placeholder: phone', 'wayadvantage' ), 'type' => 'text' ),
				array( 'key' => 'wa_form_label_biz', 'label' => __( 'Form label: business type', 'wayadvantage' ), 'type' => 'text' ),
				array( 'key' => 'wa_form_hint_biz', 'label' => __( 'Form placeholder: business type', 'wayadvantage' ), 'type' => 'text' ),
				array( 'key' => 'wa_form_label_state', 'label' => __( 'Form label: state', 'wayadvantage' ), 'type' => 'text' ),
				array( 'key' => 'wa_form_hint_state', 'label' => __( 'Form placeholder: state', 'wayadvantage' ), 'type' => 'text' ),
				array( 'key' => 'wa_form_phone_code', 'label' => __( 'Phone country code shown in the field', 'wayadvantage' ), 'type' => 'text' ),
				array( 'key' => 'wa_form_states', 'label' => __( 'State options', 'wayadvantage' ), 'type' => 'textarea', 'help' => __( 'One per line. Leave empty for all US states and DC.', 'wayadvantage' ) ),
				array( 'key' => 'wa_form_cta', 'label' => __( 'Form button label', 'wayadvantage' ), 'type' => 'text' ),
				array( 'key' => 'wa_form_footnote', 'label' => __( 'Form footnote', 'wayadvantage' ), 'type' => 'textarea', 'help' => __( 'Consent line above the button.', 'wayadvantage' ) ),
				array( 'key' => 'wa_form_success', 'label' => __( 'Success message', 'wayadvantage' ), 'type' => 'text' ),
				array( 'key' => 'wa_form_biz_types', 'label' => __( 'Business type options', 'wayadvantage' ), 'type' => 'repeater', 'fields' => array(
					array( 'key' => 'text', 'label' => __( 'Option', 'wayadvantage' ), 'type' => 'text' ),
				) ),
			),
		),
		'page-templates/press.php' => array(
			'title'  => __( 'Press page', 'wayadvantage' ),
			'fields' => array(
				array( 'key' => 'wa_pr_eyebrow', 'label' => __( 'Eyebrow', 'wayadvantage' ), 'type' => 'text' ),
				array( 'key' => 'wa_pr_heading', 'label' => __( 'Heading', 'wayadvantage' ), 'type' => 'textarea' ),
				array( 'key' => 'wa_pr_body', 'label' => __( 'Intro', 'wayadvantage' ), 'type' => 'textarea', 'help' => __( 'The releases themselves are the "Press releases" items, in their Order.', 'wayadvantage' ) ),
				array( 'key' => 'wa_pr_contact_title', 'label' => __( 'Inquiries banner title', 'wayadvantage' ), 'type' => 'text', 'section' => __( 'Media inquiries banner', 'wayadvantage' ) ),
				array( 'key' => 'wa_pr_contact_body', 'label' => __( 'Inquiries banner text', 'wayadvantage' ), 'type' => 'text' ),
				array( 'key' => 'wa_pr_contact_cta_label', 'label' => __( 'Inquiries button label', 'wayadvantage' ), 'type' => 'text' ),
				array( 'key' => 'wa_pr_contact_cta_url', 'label' => __( 'Inquiries button link', 'wayadvantage' ), 'type' => 'text', 'help' => __( 'A URL, or a mailto: address.', 'wayadvantage' ) ),
			),
		),
		'page-templates/about.php' => array(
			'title'  => __( 'About us page', 'wayadvantage' ),
			'fields' => array(
				array( 'key' => 'wa_ab_eyebrow', 'label' => __( 'Eyebrow', 'wayadvantage' ), 'type' => 'text', 'section' => __( 'Intro', 'wayadvantage' ) ),
				array( 'key' => 'wa_ab_heading', 'label' => __( 'Heading', 'wayadvantage' ), 'type' => 'textarea' ),
				array( 'key' => 'wa_ab_body', 'label' => __( 'Intro', 'wayadvantage' ), 'type' => 'textarea', 'help' => __( 'A blank line starts a new paragraph.', 'wayadvantage' ) ),
				array( 'key' => 'wa_ab_team_heading', 'label' => __( 'Team heading', 'wayadvantage' ), 'type' => 'text', 'section' => __( 'Team', 'wayadvantage' ), 'help' => __( 'The people are the "Team" items, in their Order.', 'wayadvantage' ) ),
				array( 'key' => 'wa_ab_team_body', 'label' => __( 'Team intro', 'wayadvantage' ), 'type' => 'textarea', 'help' => __( 'Optional line under the heading.', 'wayadvantage' ) ),
				array( 'key' => 'wa_ab_cta_title', 'label' => __( 'Banner title', 'wayadvantage' ), 'type' => 'text', 'section' => __( 'Bottom banner', 'wayadvantage' ), 'help' => __( 'Leave empty to hide the banner.', 'wayadvantage' ) ),
				array( 'key' => 'wa_ab_cta_body', 'label' => __( 'Banner text', 'wayadvantage' ), 'type' => 'text' ),
				array( 'key' => 'wa_ab_cta_label', 'label' => __( 'Button label', 'wayadvantage' ), 'type' => 'text' ),
				array( 'key' => 'wa_ab_cta_url', 'label' => __( 'Button link', 'wayadvantage' ), 'type' => 'text', 'help' => __( 'e.g. /#talk for the contact section on the home page.', 'wayadvantage' ) ),
			),
		),
		'page-templates/careers.php' => array(
			'title'  => __( 'Careers page', 'wayadvantage' ),
			'fields' => array(
				array( 'key' => 'wa_cr_eyebrow', 'label' => __( 'Eyebrow', 'wayadvantage' ), 'type' => 'text', 'section' => __( 'Intro', 'wayadvantage' ) ),
				array( 'key' => 'wa_cr_heading', 'label' => __( 'Heading', 'wayadvantage' ), 'type' => 'textarea' ),
				array( 'key' => 'wa_cr_body', 'label' => __( 'Intro', 'wayadvantage' ), 'type' => 'textarea', 'help' => __( 'A blank line starts a new paragraph.', 'wayadvantage' ) ),
				array( 'key' => 'wa_cr_roles_heading', 'label' => __( 'Roles heading', 'wayadvantage' ), 'type' => 'text', 'section' => __( 'Open roles', 'wayadvantage' ), 'help' => __( 'The roles are the "Job openings" items, in their Order.', 'wayadvantage' ) ),
				array( 'key' => 'wa_cr_empty', 'label' => __( 'No open roles message', 'wayadvantage' ), 'type' => 'textarea', 'help' => __( 'Shown when no role is published; the careers email follows it.', 'wayadvantage' ) ),
				array( 'key' => 'wa_cr_email', 'label' => __( 'Careers email', 'wayadvantage' ), 'type' => 'text', 'help' => __( 'Where "Apply" and the banner send applicants, e.g. careers@wayadvantage.com.', 'wayadvantage' ) ),
				array( 'key' => 'wa_cr_cta_title', 'label' => __( 'Banner title', 'wayadvantage' ), 'type' => 'text', 'section' => __( 'Bottom banner', 'wayadvantage' ), 'help' => __( 'Leave empty to hide the banner. Its button emails the careers address.', 'wayadvantage' ) ),
				array( 'key' => 'wa_cr_cta_body', 'label' => __( 'Banner text', 'wayadvantage' ), 'type' => 'text' ),
				array( 'key' => 'wa_cr_cta_label', 'label' => __( 'Button label', 'wayadvantage' ), 'type' => 'text' ),
			),
		),
		'page-templates/resources.php' => array(
			'title'  => __( 'Resources page', 'wayadvantage' ),
			'fields' => array(
				array( 'key' => 'wa_rs_eyebrow', 'label' => __( 'Eyebrow', 'wayadvantage' ), 'type' => 'text', 'section' => __( 'Hero', 'wayadvantage' ) ),
				array( 'key' => 'wa_rs_heading', 'label' => __( 'Heading', 'wayadvantage' ), 'type' => 'textarea' ),
				array( 'key' => 'wa_rs_body', 'label' => __( 'Intro', 'wayadvantage' ), 'type' => 'textarea' ),
				array( 'key' => 'wa_rs_all_label', 'label' => __( '"All" tab label', 'wayadvantage' ), 'type' => 'text', 'section' => __( 'Listing', 'wayadvantage' ), 'help' => __( 'e.g. "All resources". The other tabs are the Resource types (Resources > Resource types).', 'wayadvantage' ) ),
				array( 'key' => 'wa_rs_featured', 'label' => __( 'Featured resource', 'wayadvantage' ), 'type' => 'select', 'options' => wa_resource_options(), 'help' => __( 'Shown large above the grid on the "All" tab.', 'wayadvantage' ) ),
				array( 'key' => 'wa_rs_featured_label', 'label' => __( 'Featured badge', 'wayadvantage' ), 'type' => 'text', 'help' => __( 'e.g. "Featured". Leave empty to hide the badge.', 'wayadvantage' ) ),
				array( 'key' => 'wa_rs_per_page', 'label' => __( 'Cards per page', 'wayadvantage' ), 'type' => 'text', 'help' => __( 'A number. Empty means 9.', 'wayadvantage' ) ),
				array( 'key' => 'wa_rs_empty', 'label' => __( 'Empty tab message', 'wayadvantage' ), 'type' => 'text', 'help' => __( 'Shown when a tab has nothing published yet.', 'wayadvantage' ) ),
				array( 'key' => 'wa_rs_back_label', 'label' => __( 'Back link on resource pages', 'wayadvantage' ), 'type' => 'text', 'help' => __( 'e.g. "All resources". Leave empty to hide.', 'wayadvantage' ) ),
				array( 'key' => 'wa_rs_related_title', 'label' => __( 'Related heading on resource pages', 'wayadvantage' ), 'type' => 'text', 'help' => __( 'e.g. "Related resources". Leave empty to hide the row.', 'wayadvantage' ) ),
				array( 'key' => 'wa_rs_cta_heading', 'label' => __( 'Heading', 'wayadvantage' ), 'type' => 'text', 'section' => __( 'Bottom banner (also on resource pages)', 'wayadvantage' ), 'help' => __( 'Leave empty to hide the banner.', 'wayadvantage' ) ),
				array( 'key' => 'wa_rs_cta_body', 'label' => __( 'Text', 'wayadvantage' ), 'type' => 'textarea' ),
				array( 'key' => 'wa_rs_cta_label', 'label' => __( 'Button label', 'wayadvantage' ), 'type' => 'text' ),
				array( 'key' => 'wa_rs_cta_url', 'label' => __( 'Button link', 'wayadvantage' ), 'type' => 'text', 'help' => __( 'e.g. /#talk for the contact section on the home page.', 'wayadvantage' ) ),
			),
		),
		'page-templates/join-network.php' => array(
			'title'  => __( 'Join our network page', 'wayadvantage' ),
			'fields' => array(
				array( 'key' => 'wa_jn_eyebrow', 'label' => __( 'Hero eyebrow', 'wayadvantage' ), 'type' => 'text', 'section' => __( 'Hero', 'wayadvantage' ) ),
				array( 'key' => 'wa_jn_heading', 'label' => __( 'Hero heading', 'wayadvantage' ), 'type' => 'textarea' ),
				array( 'key' => 'wa_jn_body', 'label' => __( 'Hero intro', 'wayadvantage' ), 'type' => 'textarea' ),
				array( 'key' => 'wa_jn_cta1_label', 'label' => __( 'Primary button label', 'wayadvantage' ), 'type' => 'text' ),
				array( 'key' => 'wa_jn_cta1_url', 'label' => __( 'Primary button link', 'wayadvantage' ), 'type' => 'text', 'help' => __( 'e.g. #apply', 'wayadvantage' ) ),
				array( 'key' => 'wa_jn_cta2_label', 'label' => __( 'Secondary button label', 'wayadvantage' ), 'type' => 'text' ),
				array( 'key' => 'wa_jn_cta2_url', 'label' => __( 'Secondary button link', 'wayadvantage' ), 'type' => 'text', 'help' => __( 'e.g. #how', 'wayadvantage' ) ),
				array( 'key' => 'wa_jn_hero_image', 'label' => __( 'Hero image', 'wayadvantage' ), 'type' => 'image' ),
				array( 'key' => 'wa_jn_services_eyebrow', 'label' => __( 'Eyebrow', 'wayadvantage' ), 'type' => 'text', 'section' => __( 'Who we are looking for', 'wayadvantage' ) ),
				array( 'key' => 'wa_jn_services_heading', 'label' => __( 'Heading', 'wayadvantage' ), 'type' => 'textarea' ),
				array( 'key' => 'wa_jn_services_body', 'label' => __( 'Intro', 'wayadvantage' ), 'type' => 'textarea' ),
				array( 'key' => 'wa_jn_services', 'label' => __( 'Provider types', 'wayadvantage' ), 'type' => 'repeater', 'fields' => array(
					array( 'key' => 'icon', 'label' => __( 'Icon name', 'wayadvantage' ), 'type' => 'text' ),
					array( 'key' => 'name', 'label' => __( 'Name', 'wayadvantage' ), 'type' => 'text' ),
					array( 'key' => 'desc', 'label' => __( 'Description', 'wayadvantage' ), 'type' => 'text' ),
				) ),
				array( 'key' => 'wa_jn_why_eyebrow', 'label' => __( 'Eyebrow', 'wayadvantage' ), 'type' => 'text', 'section' => __( 'Why join', 'wayadvantage' ) ),
				array( 'key' => 'wa_jn_why_heading', 'label' => __( 'Heading', 'wayadvantage' ), 'type' => 'textarea' ),
				array( 'key' => 'wa_jn_why_body', 'label' => __( 'Intro', 'wayadvantage' ), 'type' => 'textarea' ),
				array( 'key' => 'wa_jn_reasons', 'label' => __( 'Reasons', 'wayadvantage' ), 'type' => 'repeater', 'fields' => array(
					array( 'key' => 'icon', 'label' => __( 'Icon name', 'wayadvantage' ), 'type' => 'text' ),
					array( 'key' => 'title', 'label' => __( 'Title', 'wayadvantage' ), 'type' => 'text' ),
					array( 'key' => 'desc', 'label' => __( 'Description', 'wayadvantage' ), 'type' => 'text' ),
				) ),
				array( 'key' => 'wa_jn_how_eyebrow', 'label' => __( 'Eyebrow', 'wayadvantage' ), 'type' => 'text', 'section' => __( 'How it works', 'wayadvantage' ) ),
				array( 'key' => 'wa_jn_how_heading', 'label' => __( 'Heading', 'wayadvantage' ), 'type' => 'textarea' ),
				array( 'key' => 'wa_jn_steps', 'label' => __( 'Steps (numbered automatically)', 'wayadvantage' ), 'type' => 'repeater', 'fields' => array(
					array( 'key' => 'title', 'label' => __( 'Title', 'wayadvantage' ), 'type' => 'text' ),
					array( 'key' => 'desc', 'label' => __( 'Description', 'wayadvantage' ), 'type' => 'text' ),
				) ),
				array( 'key' => 'wa_jn_needs_title', 'label' => __( 'Requirements card title', 'wayadvantage' ), 'type' => 'text' ),
				array( 'key' => 'wa_jn_needs_body', 'label' => __( 'Requirements card intro', 'wayadvantage' ), 'type' => 'textarea' ),
				array( 'key' => 'wa_jn_needs', 'label' => __( 'Requirements', 'wayadvantage' ), 'type' => 'repeater', 'fields' => array(
					array( 'key' => 'text', 'label' => __( 'Requirement', 'wayadvantage' ), 'type' => 'text' ),
				) ),
				array( 'key' => 'wa_jn_apply_eyebrow', 'label' => __( 'Eyebrow', 'wayadvantage' ), 'type' => 'text', 'section' => __( 'Apply', 'wayadvantage' ) ),
				array( 'key' => 'wa_jn_apply_heading', 'label' => __( 'Heading', 'wayadvantage' ), 'type' => 'textarea' ),
				array( 'key' => 'wa_jn_apply_body', 'label' => __( 'Intro', 'wayadvantage' ), 'type' => 'textarea' ),
				array( 'key' => 'wa_jn_faqs', 'label' => __( 'Questions', 'wayadvantage' ), 'type' => 'repeater', 'fields' => array(
					array( 'key' => 'q', 'label' => __( 'Question', 'wayadvantage' ), 'type' => 'text' ),
					array( 'key' => 'a', 'label' => __( 'Answer', 'wayadvantage' ), 'type' => 'text' ),
				) ),
				array( 'key' => 'wa_jn_apply_card_title', 'label' => __( 'Application card title', 'wayadvantage' ), 'type' => 'text' ),
				array( 'key' => 'wa_jn_apply_card_body', 'label' => __( 'Application card text', 'wayadvantage' ), 'type' => 'textarea' ),
				array( 'key' => 'wa_jn_apply_cta_label', 'label' => __( 'Application button label', 'wayadvantage' ), 'type' => 'text' ),
				array( 'key' => 'wa_jn_apply_cta_url', 'label' => __( 'Application button link', 'wayadvantage' ), 'type' => 'text', 'help' => __( 'Where provider applications go - a hosted form page or a mailto: address. The card is hidden until this is set.', 'wayadvantage' ) ),
			),
		),
		'page-templates/embedded-api.php' => array(
			'title'  => __( 'Embedded API page', 'wayadvantage' ),
			'fields' => array(
				array( 'key' => 'wa_api_eyebrow', 'label' => __( 'Eyebrow', 'wayadvantage' ), 'type' => 'text' ),
				array( 'key' => 'wa_api_heading', 'label' => __( 'Heading', 'wayadvantage' ), 'type' => 'textarea' ),
				array( 'key' => 'wa_api_body', 'label' => __( 'Intro', 'wayadvantage' ), 'type' => 'textarea' ),
				array( 'key' => 'wa_api_notice', 'label' => __( 'Availability notice', 'wayadvantage' ), 'type' => 'textarea' ),
				array( 'key' => 'wa_api_cta_label', 'label' => __( 'CTA label', 'wayadvantage' ), 'type' => 'text' ),
				array( 'key' => 'wa_api_cta_url', 'label' => __( 'CTA link', 'wayadvantage' ), 'type' => 'text', 'help' => __( 'A URL, or a mailto: address.', 'wayadvantage' ) ),
				array( 'key' => 'wa_api_cta2_label', 'label' => __( 'Second button label', 'wayadvantage' ), 'type' => 'text', 'help' => __( 'The button to the developer portal. It shows by itself once the /developer/ hub is published, and stays hidden until then. Leave blank for "Developer docs".', 'wayadvantage' ) ),
				array( 'key' => 'wa_api_cta2_url', 'label' => __( 'Second button link', 'wayadvantage' ), 'type' => 'text', 'help' => __( 'Leave blank to link to the /developer/ hub, or enter another URL (e.g. one API\'s page).', 'wayadvantage' ) ),
			),
		),
		// WB-1412 developer portal: the hub and product-line pages, then one page per API.
		'page-templates/developer-hub.php' => array(
			'title'  => __( 'Developer hub', 'wayadvantage' ),
			'fields' => array(
				array( 'key' => 'wa_dev_eyebrow', 'label' => __( 'Eyebrow', 'wayadvantage' ), 'type' => 'text' ),
				array( 'key' => 'wa_dev_heading', 'label' => __( 'Heading', 'wayadvantage' ), 'type' => 'textarea', 'help' => __( 'Leave blank to use the page title.', 'wayadvantage' ) ),
				array( 'key' => 'wa_dev_intro', 'label' => __( 'Intro', 'wayadvantage' ), 'type' => 'textarea', 'help' => __( 'On a product-line page this also shows under its heading on the main hub.', 'wayadvantage' ) ),
				array( 'key' => 'wa_dev_cta_label', 'label' => __( 'CTA label', 'wayadvantage' ), 'type' => 'text', 'help' => __( 'The main hub\'s CTA is also offered on "coming soon" API pages.', 'wayadvantage' ) ),
				array( 'key' => 'wa_dev_cta_url', 'label' => __( 'CTA link', 'wayadvantage' ), 'type' => 'text', 'help' => __( 'A URL, or a mailto: address.', 'wayadvantage' ) ),
				array( 'key' => 'wa_dev_cta2_label', 'label' => __( 'Second button label', 'wayadvantage' ), 'type' => 'text' ),
				array( 'key' => 'wa_dev_cta2_url', 'label' => __( 'Second button link', 'wayadvantage' ), 'type' => 'text' ),
			),
		),
		'page-templates/api-reference.php' => array(
			'title'  => __( 'API reference', 'wayadvantage' ),
			'fields' => array(
				array( 'key' => 'wa_api_status', 'label' => __( 'Status', 'wayadvantage' ), 'type' => 'select', 'options' => wa_dev_statuses(), 'help' => __( '"Coming soon" APIs are listed on the hub but not linked.', 'wayadvantage' ) ),
				array( 'key' => 'wa_api_section', 'label' => __( 'Section', 'wayadvantage' ), 'type' => 'text', 'help' => __( 'The heading this API sits under within its product line, e.g. "Membership onboarding", "Vertical access" or "Per vertical, no membership". APIs with the same text are grouped together; type a new one to start a section.', 'wayadvantage' ) ),
				array( 'key' => 'wa_api_summary', 'label' => __( 'Summary', 'wayadvantage' ), 'type' => 'textarea', 'help' => __( 'One sentence, shown on the hub card and under the page title.', 'wayadvantage' ) ),
				array( 'key' => 'wa_api_icon', 'label' => __( 'Icon name', 'wayadvantage' ), 'type' => 'text', 'help' => __( 'A Lucide icon name for the hub card, e.g. id-card, droplets, wrench, square-parking, life-buoy, zap, fuel.', 'wayadvantage' ) ),
				array( 'key' => 'wa_api_spec', 'label' => __( 'OpenAPI spec (JSON)', 'wayadvantage' ), 'type' => 'json', 'check' => 'wa_api_spec_problem', 'help' => __( 'Paste the OpenAPI 3 spec from engineering, as JSON. The endpoints, data models and errors are built from it; the page body above holds the guides. It needs an "openapi" version, at least one path and a server with a full https:// URL. Invalid JSON, or a spec missing any of those, is not saved - the previous spec is kept.', 'wayadvantage' ) ),
			),
		),
	);
}

add_action( 'add_meta_boxes', function ( $post_type, $post ) {
	$schema = wa_meta_schema();
	if ( isset( $schema[ $post_type ] ) ) {
		add_meta_box( 'wa_fields', $schema[ $post_type ]['title'], 'wa_render_meta_box', $post_type, 'normal', 'high', array( 'fields' => $schema[ $post_type ]['fields'] ) );
	}

	if ( 'page' === $post_type && $post ) {
		$template = get_page_template_slug( $post->ID );
		if ( ! $template && (int) get_option( 'page_on_front' ) === (int) $post->ID ) {
			$template = 'front-page';
		}
		$pages = wa_page_schema();
		if ( isset( $pages[ $template ] ) ) {
			add_meta_box( 'wa_page_fields', $pages[ $template ]['title'], 'wa_render_meta_box', 'page', 'normal', 'high', array( 'fields' => $pages[ $template ]['fields'] ) );
		}
	}

	if ( 'wa_lead' === $post_type ) {
		add_meta_box( 'wa_lead_fields', __( 'Submission', 'wayadvantage' ), 'wa_render_lead_box', 'wa_lead', 'normal', 'high' );
	}
}, 10, 2 );

function wa_render_lead_box( $post ) {
	$rows = array(
		__( 'Email', 'wayadvantage' )         => 'wa_lead_email',
		__( 'Phone', 'wayadvantage' )         => 'wa_lead_phone',
		__( 'Company', 'wayadvantage' )       => 'wa_lead_company',
		__( 'Business type', 'wayadvantage' ) => 'wa_lead_biz',
		__( 'State', 'wayadvantage' )         => 'wa_lead_state',
		__( 'Notes', 'wayadvantage' )         => 'wa_lead_notes',
	);
	echo '<table class="widefat striped"><tbody>';
	foreach ( $rows as $label => $key ) {
		printf(
			'<tr><th style="width:180px">%s</th><td>%s</td></tr>',
			esc_html( $label ),
			esc_html( get_post_meta( $post->ID, $key, true ) )
		);
	}
	echo '</tbody></table>';
}

function wa_render_meta_box( $post, $box ) {
	wp_nonce_field( 'wa_save_meta', 'wa_meta_nonce' );
	echo '<div class="wa-meta">';
	foreach ( $box['args']['fields'] as $field ) {
		if ( ! empty( $field['section'] ) ) {
			printf( '<h2 class="wa-meta__section">%s</h2>', esc_html( $field['section'] ) );
		}
		wa_render_field( $field, get_post_meta( $post->ID, $field['key'], true ) );
	}
	echo '</div>';
}

function wa_render_field( $field, $value ) {
	$id   = esc_attr( $field['key'] );
	$name = 'wa_meta[' . $id . ']';

	echo '<div class="wa-meta__row">';
	printf( '<label class="wa-meta__label" for="%s">%s</label>', $id, esc_html( $field['label'] ) );

	switch ( $field['type'] ) {
		case 'textarea':
			printf( '<textarea class="wa-meta__input" id="%s" name="%s" rows="3">%s</textarea>', $id, esc_attr( $name ), esc_textarea( (string) $value ) );
			break;

		case 'json':
			// The last save's rejection, if any, so the editor sees why nothing changed.
			$error = get_post_meta( get_the_ID(), '_' . $field['key'] . '_error', true );
			if ( $error ) {
				printf( '<p class="wa-meta__error">%s</p>', esc_html( $error ) );
			}
			printf( '<textarea class="wa-meta__input wa-meta__code" id="%s" name="%s" rows="18" spellcheck="false">%s</textarea>', $id, esc_attr( $name ), esc_textarea( (string) $value ) );
			break;

		case 'select':
			printf( '<select class="wa-meta__input" id="%s" name="%s">', $id, esc_attr( $name ) );
			foreach ( $field['options'] as $key => $label ) {
				printf( '<option value="%s"%s>%s</option>', esc_attr( $key ), selected( $value, $key, false ), esc_html( $label ) );
			}
			echo '</select>';
			break;

		case 'checkbox':
			printf(
				'<label class="wa-meta__check"><input type="checkbox" id="%s" name="%s" value="1"%s> %s</label>',
				$id, esc_attr( $name ), checked( $value, '1', false ), esc_html( $field['help'] ?? '' )
			);
			break;

		case 'image':
			$src = $value ? wp_get_attachment_url( (int) $value ) : '';
			$is_img = $src && preg_match( '/\.(png|jpe?g|gif|webp|svg)$/i', $src );
			printf( '<div class="wa-meta__media" data-wa-media>' );
			printf( '<input type="hidden" name="%s" value="%s" data-wa-media-value>', esc_attr( $name ), esc_attr( (string) $value ) );
			echo '<div class="wa-meta__media-preview" data-wa-media-preview>';
			if ( $is_img ) {
				printf( '<img src="%s" alt="">', esc_url( $src ) );
			} elseif ( $src ) {
				printf( '<code>%s</code>', esc_html( wp_basename( $src ) ) );
			}
			echo '</div>';
			printf( '<button type="button" class="button" data-wa-media-pick>%s</button> ', esc_html__( 'Choose from Media Library', 'wayadvantage' ) );
			printf( '<button type="button" class="button-link" data-wa-media-clear>%s</button>', esc_html__( 'Remove', 'wayadvantage' ) );
			echo '</div>';
			break;

		case 'repeater':
			$rows = is_array( $value ) ? $value : array();
			printf( '<div class="wa-rep" data-wa-rep data-key="%s">', $id );
			echo '<div class="wa-rep__rows" data-wa-rep-rows>';
			$i = 0;
			foreach ( $rows as $row ) {
				wa_render_repeater_row( $field, $i, $row );
				$i++;
			}
			echo '</div>';
			echo '<template data-wa-rep-template>';
			wa_render_repeater_row( $field, '__i__', array() );
			echo '</template>';
			printf( '<button type="button" class="button" data-wa-rep-add>%s</button>', esc_html__( 'Add row', 'wayadvantage' ) );
			echo '</div>';
			break;

		default:
			// Link fields are text inputs: the browser refuses "#talk" or "/press/" in a
			// type="url" input, which blocked saving the post or made the editor clear the
			// link (WB-1801). The value is still cleaned with esc_url_raw() on save.
			$type = 'email' === $field['type'] ? 'email' : 'text';
			printf(
				'<input class="wa-meta__input" type="%s" id="%s" name="%s" value="%s"%s>',
				esc_attr( $type ), $id, esc_attr( $name ), esc_attr( (string) $value ),
				'url' === $field['type'] ? ' inputmode="url" spellcheck="false" autocomplete="off"' : ''
			);
	}

	if ( ! empty( $field['help'] ) && 'checkbox' !== $field['type'] ) {
		printf( '<p class="wa-meta__help">%s</p>', esc_html( $field['help'] ) );
	}
	echo '</div>';
}

function wa_render_repeater_row( $field, $index, $row ) {
	echo '<div class="wa-rep__row" data-wa-rep-row>';
	echo '<span class="wa-rep__handle" data-wa-rep-handle title="' . esc_attr__( 'Drag to reorder', 'wayadvantage' ) . '">&#9776;</span>';
	echo '<div class="wa-rep__cells">';
	foreach ( $field['fields'] as $sub ) {
		$name = sprintf( 'wa_meta[%s][%s][%s]', $field['key'], $index, $sub['key'] );
		$val  = isset( $row[ $sub['key'] ] ) ? $row[ $sub['key'] ] : '';
		echo '<label class="wa-rep__cell">';
		printf( '<span>%s</span>', esc_html( $sub['label'] ) );
		printf( '<input type="text" name="%s" value="%s">', esc_attr( $name ), esc_attr( (string) $val ) );
		echo '</label>';
	}
	echo '</div>';
	printf( '<button type="button" class="button-link wa-rep__remove" data-wa-rep-remove>%s</button>', esc_html__( 'Remove', 'wayadvantage' ) );
	echo '</div>';
}

add_action( 'save_post', function ( $post_id ) {
	if ( ! isset( $_POST['wa_meta_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['wa_meta_nonce'] ), 'wa_save_meta' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$submitted = isset( $_POST['wa_meta'] ) && is_array( $_POST['wa_meta'] ) ? wp_unslash( $_POST['wa_meta'] ) : array();

	// Build a type map for the fields actually on this screen.
	$post_type = get_post_type( $post_id );
	$fields    = array();
	$schema    = wa_meta_schema();
	if ( isset( $schema[ $post_type ] ) ) {
		$fields = $schema[ $post_type ]['fields'];
	}
	if ( 'page' === $post_type ) {
		$template = get_page_template_slug( $post_id );
		if ( ! $template && (int) get_option( 'page_on_front' ) === (int) $post_id ) {
			$template = 'front-page';
		}
		$pages = wa_page_schema();
		if ( isset( $pages[ $template ] ) ) {
			$fields = $pages[ $template ]['fields'];
		}
	}

	foreach ( $fields as $field ) {
		$key = $field['key'];
		$raw = $submitted[ $key ] ?? '';

		switch ( $field['type'] ) {
			case 'repeater':
				$rows = array();
				if ( is_array( $raw ) ) {
					foreach ( $raw as $row ) {
						if ( ! is_array( $row ) ) {
							continue;
						}
						$clean = array();
						foreach ( $field['fields'] as $sub ) {
							$clean[ $sub['key'] ] = sanitize_text_field( (string) ( $row[ $sub['key'] ] ?? '' ) );
						}
						if ( implode( '', $clean ) !== '' ) {
							$rows[] = $clean;
						}
					}
				}
				update_post_meta( $post_id, $key, $rows );
				break;

			case 'textarea':
				update_post_meta( $post_id, $key, sanitize_textarea_field( (string) $raw ) );
				break;

			case 'json':
				// Stored re-encoded from the parsed value, never as typed. It is only ever
				// printed escaped (inc/openapi.php). Invalid JSON, or a value the field's own
				// check refuses (the OpenAPI spec: one the page can't render), keeps the last
				// good value.
				$raw = trim( (string) $raw );
				if ( '' === $raw ) {
					delete_post_meta( $post_id, $key );
					delete_post_meta( $post_id, '_' . $key . '_error' );
					break;
				}
				$decoded = json_decode( $raw, true );
				if ( JSON_ERROR_NONE !== json_last_error() ) {
					/* translators: %s: the JSON parser's error message */
					$problem = sprintf( __( 'this is not valid JSON (%s)', 'wayadvantage' ), json_last_error_msg() );
				} elseif ( isset( $field['check'] ) ) {
					$problem = (string) call_user_func( $field['check'], $decoded );
				} else {
					$problem = is_array( $decoded ) ? '' : __( 'this is not a JSON object', 'wayadvantage' );
				}
				if ( '' !== $problem ) {
					/* translators: %s: why the value was not saved */
					update_post_meta( $post_id, '_' . $key . '_error', sprintf( __( 'Not saved - %s. The previous version is shown.', 'wayadvantage' ), $problem ) );
					break;
				}
				update_post_meta( $post_id, $key, wp_slash( wa_api_spec_json( $raw ) ) );
				delete_post_meta( $post_id, '_' . $key . '_error' );
				break;

			case 'url':
				update_post_meta( $post_id, $key, esc_url_raw( (string) $raw ) );
				break;

			case 'image':
				update_post_meta( $post_id, $key, (int) $raw );
				break;

			case 'checkbox':
				update_post_meta( $post_id, $key, $raw ? '1' : '' );
				break;

			default:
				update_post_meta( $post_id, $key, sanitize_text_field( (string) $raw ) );
		}
	}
} );

/** Admin CSS/JS for the meta boxes. */
add_action( 'admin_enqueue_scripts', function ( $hook ) {
	if ( ! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) ) {
		return;
	}
	wp_enqueue_media();
	wp_enqueue_style( 'wa-admin', get_theme_file_uri( 'assets/css/admin.css' ), array(), WA_THEME_VERSION );
	wp_enqueue_script( 'wa-admin', get_theme_file_uri( 'assets/js/admin.js' ), array( 'jquery', 'jquery-ui-sortable' ), WA_THEME_VERSION, true );
} );
