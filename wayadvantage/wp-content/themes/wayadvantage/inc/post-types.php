<?php
/**
 * Content types for the repeating, structured parts of the site.
 *
 * These exist so marketing can add an industry tab, a membership benefit, a partner quote
 * or an API endpoint from the dashboard - without a developer editing a PHP array.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Bump when a type below becomes public or changes slug, so rewrite rules flush once. */
define( 'WA_POST_TYPES_REWRITE_VERSION', '1' );

add_action( 'init', function () {

	$types = array(
		'wa_industry' => array(
			'labels'   => array( __( 'Industry', 'wayadvantage' ), __( 'Industries', 'wayadvantage' ) ),
			'icon'     => 'dashicons-building',
			'supports' => array( 'title', 'page-attributes', 'thumbnail' ),
			'help'     => __( 'One per tab in "Who we help grow". Drag to reorder with the Order field.', 'wayadvantage' ),
		),
		'wa_benefit' => array(
			'labels'   => array( __( 'Membership benefit', 'wayadvantage' ), __( 'Membership benefits', 'wayadvantage' ) ),
			'icon'     => 'dashicons-shield',
			'supports' => array( 'title', 'page-attributes' ),
			'help'     => __( 'The Way Advantage membership catalog. Each benefit belongs to a group (Peace of Mind / Everyday Savings).', 'wayadvantage' ),
		),
		'wa_delivery' => array(
			'labels'   => array( __( 'Delivery option', 'wayadvantage' ), __( 'Delivery options', 'wayadvantage' ) ),
			'icon'     => 'dashicons-share-alt',
			'supports' => array( 'title', 'editor', 'page-attributes' ),
			'help'     => __( 'The "How it ships" cards - iFrame embed, embedded API, Way Advantage app.', 'wayadvantage' ),
		),
		'wa_quote' => array(
			'labels'   => array( __( 'Partner quote', 'wayadvantage' ), __( 'Partner quotes', 'wayadvantage' ) ),
			'icon'     => 'dashicons-format-quote',
			'supports' => array( 'title', 'editor', 'page-attributes', 'thumbnail' ),
			'help'     => __( 'Public, on-record partner quotes. The quote text goes in the main editor.', 'wayadvantage' ),
		),
		'wa_partner' => array(
			'labels'   => array( __( 'Partner', 'wayadvantage' ), __( 'Partners', 'wayadvantage' ) ),
			'icon'     => 'dashicons-groups',
			'supports' => array( 'title', 'page-attributes', 'thumbnail' ),
			'help'     => __( 'Names in the partner marquee. Add a logo as the featured image once legal clears it.', 'wayadvantage' ),
		),
		'wa_endpoint' => array(
			'labels'   => array( __( 'API vertical', 'wayadvantage' ), __( 'API verticals', 'wayadvantage' ) ),
			'icon'     => 'dashicons-rest-api',
			'supports' => array( 'title', 'editor', 'page-attributes' ),
			'help'     => __( 'One card per vertical on the Embedded API page, with its endpoint list.', 'wayadvantage' ),
		),
		'wa_news' => array(
			'labels'   => array( __( 'Press release', 'wayadvantage' ), __( 'Press releases', 'wayadvantage' ) ),
			'icon'     => 'dashicons-media-document',
			'supports' => array( 'title', 'editor', 'excerpt', 'page-attributes' ),
			'help'     => __( 'Releases listed on the Press page, in their Order. The full release goes in the main editor and the Press page card shows the Excerpt. With no Release link set, the card opens the release\'s own page on this site.', 'wayadvantage' ),
			// Releases have their own page (/press/<slug>/, single-wa_news.php) for the ones
			// with no external Release link, so this type is public, unlike the others.
			'public'   => array( 'slug' => 'press' ),
		),
		'wa_press' => array(
			'labels'   => array( __( 'Press mention', 'wayadvantage' ), __( 'Press mentions', 'wayadvantage' ) ),
			'icon'     => 'dashicons-megaphone',
			'supports' => array( 'title', 'page-attributes', 'thumbnail' ),
			'help'     => __( 'Publication names/logos for "Who is talking about us".', 'wayadvantage' ),
		),
		'wa_team' => array(
			'labels'   => array( __( 'Team member', 'wayadvantage' ), __( 'Team', 'wayadvantage' ) ),
			'icon'     => 'dashicons-id',
			'supports' => array( 'title', 'editor', 'page-attributes', 'thumbnail' ),
			'help'     => __( 'People on the About us page, in their Order. The name is the title, the short bio goes in the main editor, and the photo is the featured image (square, at least 480 px).', 'wayadvantage' ),
		),
		'wa_job' => array(
			'labels'   => array( __( 'Job opening', 'wayadvantage' ), __( 'Job openings', 'wayadvantage' ) ),
			'icon'     => 'dashicons-businessperson',
			'supports' => array( 'title', 'editor', 'page-attributes' ),
			'help'     => __( 'Open roles on the Careers page, in their Order. The full description goes in the main editor. Draft or trash a role to take it down.', 'wayadvantage' ),
		),
	);

	foreach ( $types as $slug => $config ) {
		$public = ! empty( $config['public'] );
		register_post_type( $slug, array(
			'labels' => array(
				'name'          => $config['labels'][1],
				'singular_name' => $config['labels'][0],
				'add_new_item'  => sprintf( __( 'Add %s', 'wayadvantage' ), $config['labels'][0] ),
				'edit_item'     => sprintf( __( 'Edit %s', 'wayadvantage' ), $config['labels'][0] ),
				'menu_name'     => $config['labels'][1],
			),
			'description'         => $config['help'],
			'public'              => $public,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'show_in_rest'        => true,
			'show_in_nav_menus'   => false,
			'menu_icon'           => $config['icon'],
			'supports'            => $config['supports'],
			'hierarchical'        => false,
			'exclude_from_search' => true,
			'publicly_queryable'  => $public,
			'has_archive'         => false,
			'rewrite'             => $public ? array( 'slug' => $config['public']['slug'], 'with_front' => false ) : false,
		) );
	}

	// Leads captured by the contact form. Read-only in the dashboard.
	register_post_type( 'wa_lead', array(
		'labels' => array(
			'name'          => __( 'Leads', 'wayadvantage' ),
			'singular_name' => __( 'Lead', 'wayadvantage' ),
			'menu_name'     => __( 'Leads', 'wayadvantage' ),
		),
		'description'  => __( 'Every contact-form submission, kept in WordPress as well as HubSpot.', 'wayadvantage' ),
		'public'       => false,
		'show_ui'      => true,
		'show_in_menu' => true,
		'menu_icon'    => 'dashicons-email',
		'supports'     => array( 'title' ),
		'capabilities' => array( 'create_posts' => 'do_not_allow' ),
		'map_meta_cap' => true,
	) );
} );

/**
 * Flush once when a public type above changes, so its permalinks resolve. Late on init so
 * every type (including wa_resource, registered at priority 20) is in the rebuilt rules.
 */
add_action( 'init', function () {
	if ( get_option( 'wa_post_types_rewrite_version' ) !== WA_POST_TYPES_REWRITE_VERSION ) {
		flush_rewrite_rules( false );
		update_option( 'wa_post_types_rewrite_version', WA_POST_TYPES_REWRITE_VERSION, false );
	}
}, 99 );

/** Sort the dashboard lists by the editor's chosen order, not by date. */
add_action( 'pre_get_posts', function ( $query ) {
	if ( ! is_admin() || ! $query->is_main_query() ) {
		return;
	}
	$pt = $query->get( 'post_type' );
	// Leads and resources are dated content, so they keep the default newest-first order.
	if ( is_string( $pt ) && 0 === strpos( $pt, 'wa_' ) && ! in_array( $pt, array( 'wa_lead', 'wa_resource' ), true ) && ! $query->get( 'orderby' ) ) {
		$query->set( 'orderby', 'menu_order' );
		$query->set( 'order', 'ASC' );
	}
} );

/** Lead list columns, so the team can scan submissions without opening each one. */
add_filter( 'manage_wa_lead_posts_columns', function ( $cols ) {
	return array(
		'cb'         => $cols['cb'],
		'title'      => __( 'Name / company', 'wayadvantage' ),
		'wa_email'   => __( 'Email', 'wayadvantage' ),
		'wa_phone'   => __( 'Phone', 'wayadvantage' ),
		'wa_biz'     => __( 'Business type', 'wayadvantage' ),
		'wa_crm'     => __( 'HubSpot', 'wayadvantage' ),
		'date'       => $cols['date'],
	);
} );
add_action( 'manage_wa_lead_posts_custom_column', function ( $col, $post_id ) {
	$map = array( 'wa_email' => 'wa_lead_email', 'wa_phone' => 'wa_lead_phone', 'wa_biz' => 'wa_lead_biz' );
	if ( isset( $map[ $col ] ) ) {
		echo esc_html( get_post_meta( $post_id, $map[ $col ], true ) );
		return;
	}

	/**
	 * Whether the CRM took the lead. Leads captured before this column existed have no
	 * status meta at all, so they read as unknown rather than as a failure.
	 */
	if ( 'wa_crm' === $col ) {
		$error  = (string) get_post_meta( $post_id, 'wa_crm_error', true );
		$status = get_post_meta( $post_id, 'wa_crm_status', true );
		if ( '' !== $error ) {
			printf(
				'<span style="color:#b32d2e">%s</span><br><small>%s</small>',
				esc_html__( 'Not forwarded', 'wayadvantage' ),
				esc_html( $error )
			);
		} elseif ( '' === $status ) {
			echo '<span style="color:#787c82">' . esc_html__( 'Unknown', 'wayadvantage' ) . '</span>';
		} else {
			echo '<span style="color:#008a20">' . esc_html__( 'Forwarded', 'wayadvantage' ) . '</span>';
		}
	}
}, 10, 2 );

/**
 * What this screen holds depends on the form type, and each type has a way of going wrong
 * quietly: the theme form stores leads whether or not HubSpot answers, and the HubSpot
 * embed stores none at all. Neither is visible from a list of leads, so say which it is.
 */
add_action( 'admin_notices', function () {
	$screen = get_current_screen();
	if ( ! $screen || 'edit-wa_lead' !== $screen->id ) {
		return;
	}

	$settings  = admin_url( 'customize.php?autofocus[section]=wa_forms' );
	$requested = get_theme_mod( 'wa_form_mode', 'theme' );
	$effective = wa_form_mode();

	if ( 'hubspot' === $requested && 'hubspot' !== $effective ) {
		printf(
			'<div class="notice notice-error"><p>%s <a href="%s">%s</a></p></div>',
			esc_html__( 'The form type is set to the HubSpot embed, but the portal ID or form GUID is blank, so the site is showing the theme form instead.', 'wayadvantage' ),
			esc_url( $settings ),
			esc_html__( 'Add the IDs', 'wayadvantage' )
		);
		return;
	}

	if ( 'hubspot' === $effective ) {
		printf(
			'<div class="notice notice-warning"><p>%s</p></div>',
			esc_html__( 'The contact section is showing the HubSpot embed, so new submissions go straight to HubSpot and are not recorded here. This list holds only leads captured while the theme form was in use.', 'wayadvantage' )
		);
		return;
	}

	if ( ! wa_opt( 'wa_hubspot_portal_id' ) || ! wa_opt( 'wa_hubspot_form_id' ) ) {
		printf(
			'<div class="notice notice-warning"><p>%s <a href="%s">%s</a></p></div>',
			esc_html__( 'Leads are being stored here but not forwarded to HubSpot: the portal ID or form GUID is blank.', 'wayadvantage' ),
			esc_url( $settings ),
			esc_html__( 'Add them in the Customizer', 'wayadvantage' )
		);
	}
} );
