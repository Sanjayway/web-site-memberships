<?php
/**
 * Theme supports, nav menu locations, and asset loading.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'after_setup_theme', function () {
	load_theme_textdomain( 'wayadvantage', WA_THEME_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'custom-logo', array(
		'height'      => 120,
		'width'       => 401,
		'flex-height' => true,
		'flex-width'  => true,
	) );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'align-wide' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/theme.css' );

	/**
	 * Every menu on the site is a real WordPress menu. There is no hardcoded <ul> anywhere
	 * in this theme - Appearance > Menus is the only place nav items are defined.
	 */
	register_nav_menus( array(
		'primary'        => __( 'Header - primary navigation', 'wayadvantage' ),
		'footer_business'=> __( 'Footer column 1 (Business)', 'wayadvantage' ),
		'footer_platform'=> __( 'Footer column 2 (Platform)', 'wayadvantage' ),
		'footer_company' => __( 'Footer column 3 (Company)', 'wayadvantage' ),
		'footer_legal'   => __( 'Footer - legal bar', 'wayadvantage' ),
	) );
} );

/** A menu link to a home page section ("#press") works from every page (WB-1801). */
add_filter( 'nav_menu_link_attributes', function ( $atts ) {
	if ( ! empty( $atts['href'] ) ) {
		$atts['href'] = wa_home_link( $atts['href'] );
	}
	return $atts;
} );

/**
 * Scroll animations: flag the page in <head>, before first paint, so sections start hidden
 * instead of flashing in and then disappearing. Only when motion is welcome and the browser
 * can watch the scroll; theme.css shows everything anyway if theme.js never runs.
 */
add_action( 'wp_head', function () {
	wp_print_inline_script_tag( "if(window.IntersectionObserver&&window.matchMedia&&matchMedia('(prefers-reduced-motion: no-preference)').matches){document.documentElement.classList.add('wa-anim')}" );
}, 1 );

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style(
		'wayadvantage-fonts',
		'https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;600;700;800&family=Inter:wght@400;500;600;700&family=Lexend:wght@600&display=swap',
		array(),
		null
	);
	wp_enqueue_style( 'wayadvantage', get_theme_file_uri( 'assets/css/theme.css' ), array(), WA_THEME_VERSION );

	// A pinned release: "@latest" ran whatever Lucide published next, unreviewed (WB-1801).
	wp_enqueue_script( 'lucide', 'https://unpkg.com/lucide@1.79.0/dist/umd/lucide.min.js', array(), null, true );
	wp_enqueue_script( 'wayadvantage', get_theme_file_uri( 'assets/js/theme.js' ), array( 'lucide' ), WA_THEME_VERSION, true );

	/**
	 * Runtime config the front end needs. All of it is dashboard-editable - the HubSpot
	 * portal/form GUID and the Amplitude key are Customizer settings, not literals.
	 */
	$config = array(
		'ajaxUrl'         => admin_url( 'admin-ajax.php' ),
		'nonce'           => wp_create_nonce( 'wa_lead' ),
		'amplitudeKey'    => wa_opt( 'wa_amplitude_key' ),
		'cookieNoticeOn'  => (bool) get_theme_mod( 'wa_cookie_notice_enabled', true ),
		'i18n'            => array(
			'sending' => __( 'Sending...', 'wayadvantage' ),
		),
	);

	/**
	 * The embed's IDs are in the markup that contact.php renders, the way HubSpot's own
	 * snippet has them, so only the script URL is needed here. That is the trade for the
	 * embed: the IDs are public, and there is no nonce, no rate limit and no local copy
	 * of the lead.
	 */
	if ( 'hubspot' === wa_form_mode() ) {
		$config['hubspot'] = array(
			'script'      => wa_hubspot_embed_script(),
			'consentGate' => (bool) wa_opt( 'wa_hubspot_consent_gate' ),
		);
	}

	/**
	 * The footer's email sign-up (WB-1430): the same script, with its own form GUID in the
	 * markup footer-signup.php renders. formId lets theme.js tell its submissions apart
	 * from leads.
	 */
	if ( wa_signup_enabled() && ! wa_signup_native() ) {
		$config['signup'] = array(
			'script'      => wa_hubspot_embed_script(),
			'formId'      => wa_hubspot_setting( 'signup_form_id' ),
			'consentGate' => (bool) wa_opt( 'wa_hubspot_consent_gate' ),
		);
	}

	wp_localize_script( 'wayadvantage', 'WA_CONFIG', $config );
} );

/** Front-end body classes used by the stylesheet for page-level layout switches. */
add_filter( 'body_class', function ( $classes ) {
	$classes[] = 'wa';
	if ( is_front_page() ) {
		$classes[] = 'wa--home';
	}
	return $classes;
} );

/**
 * Site icon (Customizer > Site Identity): serve the original 512x512 crop for every size.
 * With the R2 offload plugin in its default "full_only" upload mode the -32x32 / -180x180 /
 * -192x192 / -270x270 copies are never uploaded to R2 but their URLs are still rewritten
 * there, so every favicon link 404s - same cause as WB-1041. Browsers scale the original.
 */
add_filter( 'get_site_icon_url', function ( $url, $size, $blog_id ) {
	$icon_id = (int) get_option( 'site_icon' );
	if ( ! $icon_id ) {
		return $url;
	}
	$full = wp_get_attachment_image_url( $icon_id, 'full' );
	return $full ? $full : $url;
}, 10, 3 );

/**
 * Server-side HubSpot lead submission.
 *
 * The static prototype posted to HubSpot straight from the browser, which exposed the
 * portal + form GUID and could not be rate limited. Here the browser posts to WordPress
 * and WordPress posts to HubSpot, so the credentials stay server-side.
 */
add_action( 'wp_ajax_nopriv_wa_lead', 'wa_handle_lead' );
add_action( 'wp_ajax_wa_lead', 'wa_handle_lead' );
function wa_handle_lead() {
	check_ajax_referer( 'wa_lead', 'nonce' );

	$portal = wa_hubspot_setting( 'portal_id' );
	$form   = wa_hubspot_setting( 'form_id' );

	// The reskinned form sends first_name + last_name; an older cached page may still send name.
	$first   = sanitize_text_field( wp_unslash( $_POST['first_name'] ?? '' ) );
	$last    = sanitize_text_field( wp_unslash( $_POST['last_name'] ?? '' ) );
	$name    = trim( $first . ' ' . $last );
	if ( '' === $name ) {
		$name  = sanitize_text_field( wp_unslash( $_POST['name'] ?? '' ) );
		$parts = preg_split( '/\s+/', $name );
		$first = $parts[0];
		$last  = count( $parts ) > 1 ? implode( ' ', array_slice( $parts, 1 ) ) : '';
	}
	$state   = sanitize_text_field( wp_unslash( $_POST['state'] ?? '' ) );
	$company = sanitize_text_field( wp_unslash( $_POST['company'] ?? '' ) );
	$email   = sanitize_email( wp_unslash( $_POST['email'] ?? '' ) );
	$phone   = sanitize_text_field( wp_unslash( $_POST['phone'] ?? '' ) );
	$biz     = sanitize_text_field( wp_unslash( $_POST['biz'] ?? '' ) );
	$notes   = sanitize_textarea_field( wp_unslash( $_POST['notes'] ?? '' ) );

	if ( '' === $name || '' === $company || ! is_email( $email ) ) {
		wp_send_json_error( array( 'message' => __( 'Add your name, company and a valid work email.', 'wayadvantage' ) ), 422 );
	}

	// Always keep a copy in WordPress, so a HubSpot outage never loses a lead.
	$lead_id = wp_insert_post( array(
		'post_type'   => 'wa_lead',
		'post_status' => 'publish',
		'post_title'  => sprintf( '%s - %s', $name, $company ),
		'meta_input'  => array(
			'wa_lead_email'   => $email,
			'wa_lead_phone'   => $phone,
			'wa_lead_company' => $company,
			'wa_lead_biz'     => $biz,
			'wa_lead_notes'   => $notes,
			'wa_lead_state'   => $state,
		),
	) );

	if ( ! $portal || ! $form ) {
		// Not configured yet - the lead is still captured in WordPress.
		wa_record_crm_result( $lead_id, 0, __( 'HubSpot portal ID / form GUID are blank in Appearance > Customize > Lead form.', 'wayadvantage' ) );
		wp_send_json_success( array( 'stored' => (bool) $lead_id, 'forwarded' => false ) );
	}

	/**
	 * Every name below has to exist on the target HubSpot form: the v3 endpoint rejects the
	 * whole submission with 400 INVALID_FORM_FIELDS if one does not, so an unused field here
	 * loses the lead rather than just that value. objectTypeId 0-1 is the contact object.
	 * Use the wa_hubspot_fields filter to match a form with a different field set.
	 */
	$fields = array(
		array( 'objectTypeId' => '0-1', 'name' => 'firstname', 'value' => $first ),
		array( 'objectTypeId' => '0-1', 'name' => 'lastname',  'value' => '' !== $last ? $last : $first ),
		array( 'objectTypeId' => '0-1', 'name' => 'email',     'value' => $email ),
		array( 'objectTypeId' => '0-1', 'name' => 'company',   'value' => $company ),
		array( 'objectTypeId' => '0-1', 'name' => 'jobtitle',  'value' => $biz ),
		array( 'objectTypeId' => '0-1', 'name' => 'phone',     'value' => $phone ),
		array( 'objectTypeId' => '0-1', 'name' => 'message',   'value' => $notes ),
	);
	// State goes to HubSpot only once its property is named: an unknown field fails the whole submission.
	$state_field = trim( (string) get_theme_mod( 'wa_hubspot_state_field', '' ) );
	if ( '' !== $state_field ) {
		$fields[] = array( 'objectTypeId' => '0-1', 'name' => $state_field, 'value' => $state );
	}
	$extra = wa_rows_option( 'wa_hubspot_extra_fields' );
	foreach ( $extra as $row ) {
		if ( ! empty( $row['name'] ) ) {
			$fields[] = array( 'objectTypeId' => '0-1', 'name' => $row['name'], 'value' => $row['value'] ?? '' );
		}
	}
	$fields = array_values( array_filter( $fields, function ( $f ) {
		return '' !== trim( (string) $f['value'] );
	} ) );
	$fields = apply_filters( 'wa_hubspot_fields', $fields, compact( 'name', 'company', 'email', 'phone', 'biz', 'notes', 'state' ) );

	// na1 is served from api.hsforms.com, every other region from api-<region>.
	$url = sprintf(
		'https://%s/submissions/v3/integration/submit/%s/%s',
		wa_hubspot_host( 'api', 'hsforms.com' ),
		rawurlencode( $portal ),
		rawurlencode( $form )
	);

	$response = wp_remote_post( $url, array(
		'timeout' => 15,
		'headers' => array( 'Content-Type' => 'application/json' ),
		'body'    => wp_json_encode( array(
			'fields'  => $fields,
			'context' => array(
				'pageUri'  => wp_get_referer() ? wp_get_referer() : home_url( '/' ),
				'pageName' => get_bloginfo( 'name' ),
			),
		) ),
	) );

	if ( is_wp_error( $response ) ) {
		// Stored locally, so report success to the visitor but record why it never arrived.
		wa_record_crm_result( $lead_id, 0, $response->get_error_message() );
		error_log( '[wayadvantage] HubSpot request failed: ' . $response->get_error_message() );
		wp_send_json_success( array( 'stored' => true, 'forwarded' => false ) );
	}

	$code = (int) wp_remote_retrieve_response_code( $response );
	if ( $code >= 400 ) {
		$reason = wa_hubspot_error_reason( wp_remote_retrieve_body( $response ) );
		wa_record_crm_result( $lead_id, $code, $reason );
		/**
		 * The reason goes in the log without the address HubSpot echoed back - a rejected
		 * free/blocklisted domain names the lead. The lead record keeps the full reason,
		 * next to the email it belongs to.
		 */
		error_log( '[wayadvantage] HubSpot ' . $code . ': ' . preg_replace( '/[^\s@]+@[^\s@]+/', '[email]', $reason ) );
		wp_send_json_success( array( 'stored' => true, 'forwarded' => false, 'status' => $code ) );
	}

	wa_record_crm_result( $lead_id, $code, '' );
	wp_send_json_success( array( 'stored' => true, 'forwarded' => true ) );
}

/**
 * Footer email sign-up, theme form (WB-1430 reskin). Same route as leads: the browser posts
 * here and WordPress posts to HubSpot, so nothing about the form is exposed to the browser.
 * No copy is kept in WordPress - if HubSpot refuses, the visitor is told to try again.
 */
add_action( 'wp_ajax_nopriv_wa_signup', 'wa_handle_signup' );
add_action( 'wp_ajax_wa_signup', 'wa_handle_signup' );
function wa_handle_signup() {
	check_ajax_referer( 'wa_lead', 'nonce' );

	if ( ! wa_signup_enabled() ) {
		wp_send_json_error( array( 'message' => __( 'Sign-up is not available right now.', 'wayadvantage' ) ), 404 );
	}
	$email = sanitize_email( wp_unslash( $_POST['email'] ?? '' ) );
	if ( ! is_email( $email ) ) {
		wp_send_json_error( array( 'message' => __( 'Add a valid email address.', 'wayadvantage' ) ), 422 );
	}

	$response = wp_remote_post(
		sprintf(
			'https://%s/submissions/v3/integration/submit/%s/%s',
			wa_hubspot_host( 'api', 'hsforms.com' ),
			rawurlencode( wa_hubspot_setting( 'portal_id' ) ),
			rawurlencode( wa_hubspot_setting( 'signup_form_id' ) )
		),
		array(
			'timeout' => 15,
			'headers' => array( 'Content-Type' => 'application/json' ),
			'body'    => wp_json_encode( array(
				'fields'  => array( array( 'objectTypeId' => '0-1', 'name' => 'email', 'value' => $email ) ),
				'context' => array(
					'pageUri'  => wp_get_referer() ? wp_get_referer() : home_url( '/' ),
					'pageName' => get_bloginfo( 'name' ),
				),
			) ),
		)
	);

	$code = is_wp_error( $response ) ? 0 : (int) wp_remote_retrieve_response_code( $response );
	if ( $code < 200 || $code >= 300 ) {
		$reason = is_wp_error( $response ) ? $response->get_error_message() : wa_hubspot_error_reason( wp_remote_retrieve_body( $response ) );
		// Logged without the address, as for leads.
		error_log( '[wayadvantage] HubSpot sign-up ' . $code . ': ' . preg_replace( '/[^\s@]+@[^\s@]+/', '[email]', $reason ) );
		wp_send_json_error( array( 'message' => __( 'We could not sign you up just now. Please try again.', 'wayadvantage' ) ), 502 );
	}
	wp_send_json_success();
}

/**
 * Record on the lead itself whether HubSpot accepted it. The Leads list shows this, so a
 * form that quietly stops reaching the CRM is visible in the dashboard instead of only in
 * the PHP error log - the visitor still gets a thank-you, because the lead is never lost.
 */
function wa_record_crm_result( $lead_id, $status, $error ) {
	if ( ! $lead_id ) {
		return;
	}
	update_post_meta( $lead_id, 'wa_crm_status', (int) $status );
	if ( '' === (string) $error ) {
		delete_post_meta( $lead_id, 'wa_crm_error' );
		return;
	}
	update_post_meta( $lead_id, 'wa_crm_error', sanitize_text_field( (string) $error ) );
}

/** The human-readable reason out of a HubSpot error body, without the echoed field values. */
function wa_hubspot_error_reason( $body ) {
	$data = json_decode( (string) $body, true );
	if ( ! is_array( $data ) ) {
		return __( 'Unreadable response from HubSpot.', 'wayadvantage' );
	}

	$parts = array();
	foreach ( (array) ( $data['errors'] ?? array() ) as $err ) {
		$type    = $err['errorType'] ?? '';
		$message = $err['message'] ?? '';
		$parts[] = trim( $message . ( $type ? ' [' . $type . ']' : '' ) );
	}
	if ( ! $parts && ! empty( $data['message'] ) ) {
		$parts[] = (string) $data['message'];
	}

	$reason = trim( implode( '; ', array_filter( $parts ) ) );
	return '' !== $reason ? $reason : __( 'HubSpot rejected the submission.', 'wayadvantage' );
}

/** Repeater stored as a theme_mod (JSON) rather than post meta. */
function wa_rows_option( $key ) {
	$raw = get_theme_mod( $key, '' );
	if ( ! $raw ) {
		return array();
	}
	$decoded = json_decode( $raw, true );
	return is_array( $decoded ) ? $decoded : array();
}
