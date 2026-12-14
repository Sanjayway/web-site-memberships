<?php
/**
 * Global, site-wide settings. Anything that appears on more than one page - the header
 * lockup and CTA, the footer blurb and copyright, the cookie notice, the HubSpot and
 * Amplitude IDs - lives here, in Appearance > Customize.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'customize_register', function ( $wp_customize ) {

	$panel = 'wa_panel';
	$wp_customize->add_panel( $panel, array(
		'title'       => __( 'Way Advantage site settings', 'wayadvantage' ),
		'description' => __( 'Everything that is shared across pages. Page-specific copy is edited on each page.', 'wayadvantage' ),
		'priority'    => 20,
	) );

	$add = function ( $id, $label, $section, $type = 'text', $args = array() ) use ( $wp_customize ) {
		$sanitize = 'sanitize_text_field';
		if ( 'url' === $type ) {
			$sanitize = 'esc_url_raw';
		} elseif ( 'textarea' === $type ) {
			$sanitize = 'sanitize_textarea_field';
		} elseif ( 'checkbox' === $type ) {
			$sanitize = function ( $v ) { return $v ? 1 : 0; };
		} elseif ( 'select' === $type ) {
			// Anything outside the offered choices falls back to the default.
			$choices  = array_keys( $args['choices'] ?? array() );
			$fallback = $args['default'] ?? ( $choices[0] ?? '' );
			$sanitize = function ( $v ) use ( $choices, $fallback ) {
				return in_array( $v, $choices, true ) ? $v : $fallback;
			};
		}

		$wp_customize->add_setting( $id, array(
			'default'           => $args['default'] ?? '',
			'sanitize_callback' => $sanitize,
			'transport'         => 'refresh',
		) );

		if ( 'image' === $type ) {
			$wp_customize->add_setting( $id, array( 'sanitize_callback' => 'absint' ) );
			$wp_customize->add_control( new WP_Customize_Media_Control( $wp_customize, $id, array(
				'label'       => $label,
				'section'     => $section,
				'mime_type'   => 'image',
				'description' => $args['description'] ?? '',
			) ) );
			return;
		}

		$control = array(
			'label'       => $label,
			'section'     => $section,
			'type'        => in_array( $type, array( 'checkbox', 'textarea', 'url', 'select' ), true ) ? $type : 'text',
			'description' => $args['description'] ?? '',
		);
		if ( 'select' === $type ) {
			$control['choices'] = $args['choices'] ?? array();
		}
		$wp_customize->add_control( $id, $control );
	};

	// --- Header ------------------------------------------------------------
	$wp_customize->add_section( 'wa_header', array(
		'title' => __( 'Header', 'wayadvantage' ),
		'panel' => $panel,
		'description' => __( 'The logo is set under Site Identity; the header and footer show only its mark (the icon at its left), then the two words below; a logo of another shape, such as a mark-only icon, is shown whole. Nav items are in Appearance > Menus (Header - primary navigation).', 'wayadvantage' ),
	) );
	$add( 'wa_wordmark_lead', __( 'Red word beside the mark', 'wayadvantage' ), 'wa_header', 'text', array( 'description' => __( 'In the logo red, e.g. "Way". Leave blank to hide it.', 'wayadvantage' ) ) );
	$add( 'wa_wordmark', __( 'Word beside the logo', 'wayadvantage' ), 'wa_header', 'text', array( 'description' => __( 'In white after the red word, e.g. "Advantage". Leave blank to hide it.', 'wayadvantage' ) ) );
	$add( 'wa_header_signin_label', __( 'Sign-in link label', 'wayadvantage' ), 'wa_header' );
	$add( 'wa_header_signin_url', __( 'Sign-in link URL', 'wayadvantage' ), 'wa_header', 'url' );
	$add( 'wa_header_cta_label', __( 'Header CTA label', 'wayadvantage' ), 'wa_header' );
	$add( 'wa_header_cta_url', __( 'Header CTA link', 'wayadvantage' ), 'wa_header', 'url' );
	$add( 'wa_lang_toggle_enabled', __( 'Show the language switcher', 'wayadvantage' ), 'wa_header', 'checkbox', array( 'default' => 1, 'description' => __( 'Renders Polylang or WPML languages when one of those plugins is active.', 'wayadvantage' ) ) );

	// --- Footer ------------------------------------------------------------
	$wp_customize->add_section( 'wa_footer', array(
		'title' => __( 'Footer', 'wayadvantage' ),
		'panel' => $panel,
		'description' => __( 'Column headings here; the links themselves are menus (Appearance > Menus).', 'wayadvantage' ),
	) );
	$add( 'wa_footer_tagline', __( 'Footer tagline', 'wayadvantage' ), 'wa_footer', 'textarea', array(
		'default'     => wa_signup_default( 'wa_footer_tagline' ),
		'description' => __( 'The large line above the email sign-up. Each line here is a line on the page.', 'wayadvantage' ),
	) );
	$add( 'wa_footer_blurb', __( 'Footer blurb', 'wayadvantage' ), 'wa_footer', 'textarea' );
	$add( 'wa_footer_col1_title', __( 'Column 1 heading', 'wayadvantage' ), 'wa_footer' );
	$add( 'wa_footer_col2_title', __( 'Column 2 heading', 'wayadvantage' ), 'wa_footer' );
	$add( 'wa_footer_col3_title', __( 'Column 3 heading', 'wayadvantage' ), 'wa_footer' );
	$add( 'wa_footer_copyright', __( 'Copyright line', 'wayadvantage' ), 'wa_footer' );
	$add( 'wa_cookie_prefs_label', __( 'Cookie preferences link label', 'wayadvantage' ), 'wa_footer' );
	// Email sign-up (WB-1430): HubSpot's embed, above the copyright row on every page.
	$add( 'wa_hubspot_signup_form_id', __( 'Email sign-up: HubSpot form GUID', 'wayadvantage' ), 'wa_footer', 'text', array(
		'default'     => '5342fa91-5626-483f-9582-935882c69820',
		'description' => __( 'The footer sign-up form, in the portal and region set under Lead form (HubSpot). Leave blank to hide the sign-up on every page.', 'wayadvantage' ),
	) );
	$add( 'wa_footer_signup_title', __( 'Email sign-up heading', 'wayadvantage' ), 'wa_footer', 'text', array( 'default' => wa_signup_default( 'wa_footer_signup_title' ) ) );
	$add( 'wa_footer_signup_text', __( 'Email sign-up text', 'wayadvantage' ), 'wa_footer', 'textarea', array( 'default' => wa_signup_default( 'wa_footer_signup_text' ) ) );
	// The next four are for the theme's own sign-up field (Lead form type: Theme form).
	$add( 'wa_footer_signup_label', __( 'Email sign-up field label', 'wayadvantage' ), 'wa_footer', 'text', array( 'default' => wa_signup_default( 'wa_footer_signup_label' ) ) );
	$add( 'wa_footer_signup_placeholder', __( 'Email sign-up placeholder', 'wayadvantage' ), 'wa_footer', 'text', array( 'default' => wa_signup_default( 'wa_footer_signup_placeholder' ) ) );
	$add( 'wa_footer_signup_button', __( 'Email sign-up button label', 'wayadvantage' ), 'wa_footer', 'text', array( 'default' => wa_signup_default( 'wa_footer_signup_button' ) ) );
	$add( 'wa_footer_signup_success', __( 'Email sign-up thank-you message', 'wayadvantage' ), 'wa_footer', 'text', array( 'default' => wa_signup_default( 'wa_footer_signup_success' ) ) );

	// --- Contact details ---------------------------------------------------
	$wp_customize->add_section( 'wa_contact', array(
		'title' => __( 'Contact details', 'wayadvantage' ),
		'panel' => $panel,
	) );
	$add( 'wa_contact_email', __( 'Sales email', 'wayadvantage' ), 'wa_contact' );
	$add( 'wa_support_email', __( 'Engineering/support email', 'wayadvantage' ), 'wa_contact' );
	$add( 'wa_contact_phone', __( 'Phone', 'wayadvantage' ), 'wa_contact' );

	// --- Lead form ---------------------------------------------------------
	$wp_customize->add_section( 'wa_forms', array(
		'title'       => __( 'Lead form (HubSpot)', 'wayadvantage' ),
		'panel'       => $panel,
		'description' => __( 'Pick the form type first - the fields below say which type uses them. The portal ID, form GUID and region are already filled in and are all the HubSpot embed needs.', 'wayadvantage' ),
	) );

	// Ordered the way it is filled in: the type first, then the connection, then the
	// per-type extras, so nothing in between looks required when it is not.
	$add( 'wa_form_mode', __( 'Form type', 'wayadvantage' ), 'wa_forms', 'select', array(
		'default'     => wa_default_form_mode(),
		'choices'     => array(
			'theme'     => __( 'Theme form - styled, posts through WordPress, keeps a copy under Leads', 'wayadvantage' ),
			'hubspot'   => __( "HubSpot embed - HubSpot's own form and script", 'wayadvantage' ),
			'shortcode' => __( 'Shortcode - a form from a plugin', 'wayadvantage' ),
		),
		'description' => __( 'The theme form keeps a copy of every lead in WordPress; the HubSpot embed does not, so a HubSpot outage loses those leads.', 'wayadvantage' ),
	) );
	$add( 'wa_hubspot_state_field', __( 'HubSpot property for State (theme form)', 'wayadvantage' ), 'wa_forms', 'text', array(
		'description' => __( 'Internal name of the HubSpot property the State answer goes to, e.g. state. Leave blank to keep State under Leads only - HubSpot rejects a submission with a field its form does not have.', 'wayadvantage' ),
	) );
	$add( 'wa_hubspot_portal_id', __( 'HubSpot portal ID', 'wayadvantage' ), 'wa_forms', 'text', array(
		'default'     => '244193529',
		'description' => __( 'Used by the theme form and the HubSpot embed.', 'wayadvantage' ),
	) );
	$add( 'wa_hubspot_form_id', __( 'HubSpot form GUID', 'wayadvantage' ), 'wa_forms', 'text', array(
		'default'     => 'd5b444a0-2484-43ed-962d-96b5d500c4f8',
		'description' => __( 'Currently the Drive Assure "Book a demo" form - Way Advantage leads land in that form until a dedicated one exists.', 'wayadvantage' ),
	) );
	$add( 'wa_hubspot_region', __( 'HubSpot data region', 'wayadvantage' ), 'wa_forms', 'text', array(
		'default'     => 'na2',
		'description' => __( 'na1, na2 or eu1 - must match the portal. Portal 244193529 is na2, per its embed snippet.', 'wayadvantage' ),
	) );
	$add( 'wa_hubspot_consent_gate', __( 'Load the HubSpot embed only after cookie consent', 'wayadvantage' ), 'wa_forms', 'checkbox', array(
		'default'     => 0,
		'description' => __( "HubSpot embed only. Their script sets tracking cookies; with this on, visitors who have not accepted analytics cookies get the theme form instead, so a lead is still captured, and the footer's email sign-up offers a button to load it. Confirm the choice with legal.", 'wayadvantage' ),
	) );
	$add( 'wa_hubspot_extra_fields', __( 'Extra HubSpot fields (JSON)', 'wayadvantage' ), 'wa_forms', 'textarea', array(
		'description' => __( 'Theme form only - the embed collects whatever the HubSpot form declares. A JSON list of extra fields that form requires, e.g. [{"name":"address","value":"Not provided"}]', 'wayadvantage' ),
	) );
	$add( 'wa_form_shortcode', __( 'Form shortcode', 'wayadvantage' ), 'wa_forms', 'textarea', array(
		'description' => __( 'Shortcode form type only, e.g. [gravityform id="3"]. Leave empty otherwise.', 'wayadvantage' ),
	) );

	// --- Analytics + consent ----------------------------------------------
	$wp_customize->add_section( 'wa_analytics', array(
		'title' => __( 'Analytics and cookie notice', 'wayadvantage' ),
		'panel' => $panel,
	) );
	$add( 'wa_amplitude_key', __( 'Amplitude API key', 'wayadvantage' ), 'wa_analytics' );
	$add( 'wa_gtm_id', __( 'Google Tag Manager container ID', 'wayadvantage' ), 'wa_analytics', 'text', array(
		'default'     => 'GTM-538CVXV5',
		'description' => __( 'e.g. GTM-538CVXV5. Type "none" to switch GTM off. A WA_GTM_ID constant in wp-config.php or environment variable overrides this. Tags wait for consent from the cookie notice below.', 'wayadvantage' ),
	) );
	$add( 'wa_cookie_notice_enabled', __( 'Show the cookie notice', 'wayadvantage' ), 'wa_analytics', 'checkbox', array( 'default' => 1 ) );
	$add( 'wa_cookie_notice_text', __( 'Cookie notice text', 'wayadvantage' ), 'wa_analytics', 'textarea' );
	$add( 'wa_cookie_accept_label', __( 'Accept button label', 'wayadvantage' ), 'wa_analytics' );
	$add( 'wa_cookie_decline_label', __( 'Decline button label', 'wayadvantage' ), 'wa_analytics' );
	$add( 'wa_cookie_prefs_button_label', __( 'Preferences button label', 'wayadvantage' ), 'wa_analytics' );
	$add( 'wa_cookie_modal_title', __( 'Preferences modal title', 'wayadvantage' ), 'wa_analytics' );
	$add( 'wa_cookie_modal_body', __( 'Preferences modal body', 'wayadvantage' ), 'wa_analytics', 'textarea' );
	$add( 'wa_cookie_dns_label', __( 'Do-not-sell toggle label', 'wayadvantage' ), 'wa_analytics' );
	$add( 'wa_cookie_categories', __( 'Cookie categories (JSON)', 'wayadvantage' ), 'wa_analytics', 'textarea', array(
		'description' => __( 'A JSON list: [{"id":"essential","label":"Essential Cookies","count":"(5)","locked":true,"desc":"..."}]', 'wayadvantage' ),
	) );
} );
