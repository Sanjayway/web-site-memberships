<?php
/**
 * Drive Assure theme functions.
 *
 * @package drive-assure
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'DRIVE_ASSURE_VERSION', '1.1.4' );

/**
 * Theme supports and assets.
 */
function drive_assure_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'html5', array( 'style', 'script', 'navigation-widgets' ) );
	add_theme_support( 'responsive-embeds' );
}
add_action( 'after_setup_theme', 'drive_assure_setup' );

/**
 * Don't run wpautop over the inline-styled page bodies (WB-1311). The swapped-in home,
 * Partners and Company content is hand-written HTML; wpautop would sprinkle <br> and
 * empty <p> between flex/grid children and break those layouts. Prose still gets autop.
 */
function drive_assure_maybe_autop( $content ) {
	return false !== strpos( $content, 'style="' ) ? $content : wpautop( $content );
}
remove_filter( 'the_content', 'wpautop' );
add_filter( 'the_content', 'drive_assure_maybe_autop' );

/**
 * Site icon (Customizer > Site Identity): serve the original 512x512 crop for every size
 * (ITENG-226). With the R2 offload plugin in its default "full_only" upload mode, the
 * -32x32 / -180x180 / -192x192 / -270x270 copies are never uploaded to R2, but their URLs
 * are still rewritten there, so every favicon link 404s. Browsers scale the original.
 * Same fix as wayadvantage's inc/setup.php.
 */
function drive_assure_full_site_icon_url( $url ) {
	$icon_id = (int) get_option( 'site_icon' );
	if ( ! $icon_id ) {
		return $url;
	}
	$full = wp_get_attachment_image_url( $icon_id, 'full' );
	return $full ? $full : $url;
}
add_filter( 'get_site_icon_url', 'drive_assure_full_site_icon_url' );

// WB-1308: WordPress menus for the nav and footers, and the Resources hub.
require_once get_template_directory() . '/inc/navigation.php';
require_once get_template_directory() . '/inc/resources.php';
// WB-1311: Drive Assure <-> Auto Benefits content swap (one-time, on deploy).
require_once get_template_directory() . '/inc/content-swap.php';
require_once get_template_directory() . '/inc/benefits-update.php';
require_once get_template_directory() . '/inc/brand-name.php';
// WB-1413: developer portal at /developer, and the Home page's "How it ships" section.
require_once get_template_directory() . '/inc/developer-tree.php';
require_once get_template_directory() . '/inc/openapi.php';
require_once get_template_directory() . '/inc/developer.php';
require_once get_template_directory() . '/inc/developer-setup.php';
// WB-1429: Home page Gas figure $2,450 -> $245 in the live page (one-time, on deploy).
require_once get_template_directory() . '/inc/gas-spend-update.php';
// WB-1458: the car wash guides in a portal made before them (one-time, on deploy).
require_once get_template_directory() . '/inc/car-wash-update.php';
// Site audit (2026-11-24): search and social tags, user-enumeration and header hardening,
// and the Trust & Legal "Book a demo" link that still had PHP in its address.
require_once get_template_directory() . '/inc/seo.php';
require_once get_template_directory() . '/inc/hardening.php';
require_once get_template_directory() . '/inc/legal-link-update.php';

function drive_assure_assets() {
	wp_enqueue_style(
		'drive-assure-fonts',
		'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap',
		array(),
		null
	);

	$style_path = get_template_directory() . '/style.css';

	wp_enqueue_style(
		'drive-assure',
		get_stylesheet_uri(),
		array( 'drive-assure-fonts' ),
		// File mtime rather than the theme version: a stylesheet edit has to
		// invalidate the browser cache even when nobody bumps the constant.
		file_exists( $style_path ) ? (string) filemtime( $style_path ) : DRIVE_ASSURE_VERSION
	);

	if ( is_front_page() ) {
		wp_enqueue_script(
			'drive-assure-form',
			get_template_directory_uri() . '/js/demo-form.js',
			array(),
			DRIVE_ASSURE_VERSION,
			true
		);

		wp_localize_script(
			'drive-assure-form',
			'DriveAssureForm',
			array(
				'endpoint' => esc_url_raw( rest_url( 'drive-assure/v1/demo' ) ),
				'nonce'    => wp_create_nonce( 'wp_rest' ),
			)
		);

		/**
		 * With the HubSpot embed selected, this replaces the theme form in the browser.
		 * Both scripts load: demo-form.js stays harmless once its form is hidden, and
		 * it takes over again if HubSpot's script turns out to be blocked.
		 */
		if ( 'hubspot' === drive_assure_form_mode() ) {
			$ids = drive_assure_hubspot_ids();

			wp_enqueue_script(
				'drive-assure-hubspot',
				get_template_directory_uri() . '/js/hubspot-embed.js',
				array(),
				DRIVE_ASSURE_VERSION,
				true
			);

			wp_localize_script(
				'drive-assure-hubspot',
				'DriveAssureHubSpot',
				array(
					'script'   => drive_assure_hubspot_embed_script(),
					'portalId' => (string) $ids['portal_id'],
					'formId'   => (string) $ids['form_id'],
					'region'   => (string) $ids['region'],
				)
			);
		}
	}
}
add_action( 'wp_enqueue_scripts', 'drive_assure_assets' );

/**
 * HubSpot credentials.
 *
 * Preferred: define in wp-config.php so they never live in the database.
 *
 *   define( 'DRIVE_ASSURE_HUBSPOT_PORTAL_ID', '244193529' );
 *   define( 'DRIVE_ASSURE_HUBSPOT_FORM_ID',   'd5b444a0-2484-43ed-962d-96b5d500c4f8' );
 *   define( 'DRIVE_ASSURE_HUBSPOT_REGION',    'na2' );
 *
 * The values above are the live Drive Assure portal and "Book a demo" form, and
 * are also the built-in defaults — the form works out of the box. Override per
 * environment to point QA at a test form.
 *
 * Fallback: Settings -> Drive Assure in wp-admin.
 *
 * The region matters: portal 244193529 is an na2 portal, per the embed snippet
 * HubSpot generates for it (js-na2.hsforms.net, data-region="na2"). This used to
 * post to api.hsforms.com, which is na1, and HubSpot rejected every submission.
 */
function drive_assure_hubspot_ids() {
	return array(
		'portal_id' => defined( 'DRIVE_ASSURE_HUBSPOT_PORTAL_ID' )
			? DRIVE_ASSURE_HUBSPOT_PORTAL_ID
			: get_option( 'drive_assure_hubspot_portal_id', '244193529' ),
		'form_id'   => defined( 'DRIVE_ASSURE_HUBSPOT_FORM_ID' )
			? DRIVE_ASSURE_HUBSPOT_FORM_ID
			: get_option( 'drive_assure_hubspot_form_id', 'd5b444a0-2484-43ed-962d-96b5d500c4f8' ),
		'region'    => defined( 'DRIVE_ASSURE_HUBSPOT_REGION' )
			? DRIVE_ASSURE_HUBSPOT_REGION
			: get_option( 'drive_assure_hubspot_region', 'na2' ),
	);
}

/**
 * A HubSpot host for the configured region: na1 is served from the unprefixed
 * host, every other region from <prefix>-<region>. The region is stripped to
 * [a-z0-9] so a mistyped setting cannot point leads at an arbitrary host.
 */
function drive_assure_hubspot_host( $prefix, $domain ) {
	$ids    = drive_assure_hubspot_ids();
	$region = preg_replace( '/[^a-z0-9]/', '', strtolower( (string) $ids['region'] ) );
	$base   = ( '' === $region || 'na1' === $region ) ? $prefix : $prefix . '-' . $region;

	return $base . '.' . $domain;
}

/**
 * Which form the front page shows: 'theme' (this theme's own markup, posted to the
 * REST endpoint and forwarded server-side) or 'hubspot' (HubSpot's embed script
 * renders their form). Falls back to the theme form when the IDs are missing, so
 * the page never ends up with an empty space where the form should be.
 */
function drive_assure_form_mode() {
	$mode = get_option( 'drive_assure_form_mode', 'theme' );
	if ( 'hubspot' !== $mode ) {
		return 'theme';
	}

	$ids = drive_assure_hubspot_ids();
	if ( '' === trim( (string) $ids['portal_id'] ) || '' === trim( (string) $ids['form_id'] ) ) {
		return 'theme';
	}

	return 'hubspot';
}

/** URL of HubSpot's per-portal embed script, or '' when there is no portal set. */
function drive_assure_hubspot_embed_script() {
	$ids    = drive_assure_hubspot_ids();
	$portal = trim( (string) $ids['portal_id'] );
	if ( '' === $portal ) {
		return '';
	}

	return 'https://' . drive_assure_hubspot_host( 'js', 'hsforms.net' )
		. '/forms/embed/' . rawurlencode( $portal ) . '.js';
}

// WB-1430: the email sign-up in every page's footer, which uses the HubSpot settings above.
require_once get_template_directory() . '/inc/footer-signup.php';

/**
 * REST endpoint: browser posts here, WordPress forwards to HubSpot.
 * Keeps credentials server-side and avoids CORS / ad-blocker issues.
 */
function drive_assure_register_routes() {
	register_rest_route(
		'drive-assure/v1',
		'/demo',
		array(
			'methods'             => 'POST',
			'permission_callback' => '__return_true',
			'callback'            => 'drive_assure_handle_demo',
		)
	);
}
add_action( 'rest_api_init', 'drive_assure_register_routes' );

function drive_assure_handle_demo( WP_REST_Request $request ) {
	$name    = sanitize_text_field( (string) $request->get_param( 'firstname' ) );
	$company = sanitize_text_field( (string) $request->get_param( 'company' ) );
	$email   = sanitize_email( (string) $request->get_param( 'email' ) );
	$role    = sanitize_text_field( (string) $request->get_param( 'jobtitle' ) );

	if ( '' === $name || '' === $company || ! is_email( $email ) ) {
		return new WP_REST_Response(
			array( 'message' => 'Please fill in your name, company, and a valid work email.' ),
			422
		);
	}

	/**
	 * Always keep a local copy of the lead, so a HubSpot outage never loses one.
	 */
	do_action( 'drive_assure_lead_captured', compact( 'name', 'company', 'email', 'role' ) );

	$ids = drive_assure_hubspot_ids();

	if ( empty( $ids['portal_id'] ) || empty( $ids['form_id'] ) ) {
		/**
		 * Not configured yet: accept the lead and let QA pass. The lead itself is not
		 * written to the log - drive_assure_lead_captured has already emailed it, and
		 * the log is the wrong place for a name and an email address.
		 */
		error_log( '[Drive Assure] HubSpot IDs not configured; lead emailed but not forwarded.' );
		return new WP_REST_Response( array( 'ok' => true, 'forwarded' => false ), 200 );
	}

	$endpoint = sprintf(
		'https://%s/submissions/v3/integration/submit/%s/%s',
		drive_assure_hubspot_host( 'api', 'hsforms.com' ),
		rawurlencode( $ids['portal_id'] ),
		rawurlencode( $ids['form_id'] )
	);

	$payload = array(
		'fields'  => array(
			array( 'objectTypeId' => '0-1', 'name' => 'firstname', 'value' => $name ),
			array( 'objectTypeId' => '0-1', 'name' => 'company',   'value' => $company ),
			array( 'objectTypeId' => '0-1', 'name' => 'email',     'value' => $email ),
			array( 'objectTypeId' => '0-1', 'name' => 'jobtitle',  'value' => $role ),
		),
		'context' => array(
			'pageUri'  => home_url( '/' ),
			'pageName' => 'Drive Assure — Book a demo',
			'ipAddress' => isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '',
		),
	);

	$response = wp_remote_post(
		$endpoint,
		array(
			'timeout' => 12,
			'headers' => array( 'Content-Type' => 'application/json' ),
			'body'    => wp_json_encode( $payload ),
		)
	);

	if ( is_wp_error( $response ) ) {
		error_log( '[Drive Assure] HubSpot request failed: ' . $response->get_error_message() );
		return new WP_REST_Response( array( 'message' => 'Something went wrong sending your request. Please try again.' ), 502 );
	}

	$code = wp_remote_retrieve_response_code( $response );

	if ( $code < 200 || $code >= 300 ) {
		/**
		 * Log why HubSpot refused it, not the body it echoed back: that repeats the
		 * submitted values, and a rejected free/blocklisted domain names the lead.
		 */
		error_log(
			'[Drive Assure] HubSpot rejected submission (' . $code . '): '
			. drive_assure_hubspot_error_reason( wp_remote_retrieve_body( $response ) )
		);
		return new WP_REST_Response( array( 'message' => 'Something went wrong sending your request. Please try again.' ), 502 );
	}

	return new WP_REST_Response( array( 'ok' => true, 'forwarded' => true ), 200 );
}

/**
 * The readable reason out of a HubSpot error body, with the echoed values left out.
 *
 * Typical causes here: a field name that is not on the form (INVALID_FORM_FIELDS,
 * which rejects the whole submission), a required field left out, or a free email
 * domain HubSpot blocklists. Any email address in the message is masked, because
 * this goes to a shared log.
 */
function drive_assure_hubspot_error_reason( $body ) {
	$data = json_decode( (string) $body, true );
	if ( ! is_array( $data ) ) {
		return 'unreadable response from HubSpot';
	}

	$parts = array();
	foreach ( (array) ( $data['errors'] ?? array() ) as $error ) {
		$type    = $error['errorType'] ?? '';
		$message = $error['message'] ?? '';
		$parts[] = trim( $message . ( $type ? ' [' . $type . ']' : '' ) );
	}
	if ( ! $parts && ! empty( $data['message'] ) ) {
		$parts[] = (string) $data['message'];
	}

	$reason = trim( implode( '; ', array_filter( $parts ) ) );
	$reason = '' !== $reason ? $reason : 'HubSpot rejected the submission';

	return preg_replace( '/[^\s@]+@[^\s@]+/', '[email]', $reason );
}

/**
 * Email a copy of every lead to the partnerships team.
 * Filter the address with the 'drive_assure_lead_notification_email' filter.
 */
function drive_assure_notify_lead( $lead ) {
	$to = apply_filters( 'drive_assure_lead_notification_email', get_option( 'admin_email' ) );

	if ( ! $to ) {
		return;
	}

	wp_mail(
		$to,
		'Drive Assure — new demo request',
		sprintf(
			"Name: %s\nCompany: %s\nEmail: %s\nRole: %s\n",
			$lead['name'],
			$lead['company'],
			$lead['email'],
			$lead['role']
		)
	);
}
add_action( 'drive_assure_lead_captured', 'drive_assure_notify_lead' );

/**
 * Settings screen (fallback when the wp-config constants are not used).
 */
function drive_assure_settings_menu() {
	add_options_page( 'Drive Assure', 'Drive Assure', 'manage_options', 'drive-assure', 'drive_assure_settings_page' );
}
add_action( 'admin_menu', 'drive_assure_settings_menu' );

function drive_assure_register_settings() {
	register_setting( 'drive_assure', 'drive_assure_hubspot_portal_id', array( 'sanitize_callback' => 'sanitize_text_field' ) );
	register_setting( 'drive_assure', 'drive_assure_hubspot_form_id', array( 'sanitize_callback' => 'sanitize_text_field' ) );
	register_setting( 'drive_assure', 'drive_assure_hubspot_region', array( 'sanitize_callback' => 'sanitize_text_field' ) );
	register_setting(
		'drive_assure',
		'drive_assure_form_mode',
		array(
			// Only the two known modes are storable; anything else means the theme form.
			'sanitize_callback' => function ( $value ) {
				return 'hubspot' === $value ? 'hubspot' : 'theme';
			},
		)
	);
}
add_action( 'admin_init', 'drive_assure_register_settings' );

/**
 * [drive_assure_hubspot_form] - HubSpot's embedded form, for placing it somewhere
 * other than beside the theme form on the front page. Renders nothing when the IDs
 * are not set, rather than an empty box.
 */
function drive_assure_hubspot_form_shortcode() {
	$ids    = drive_assure_hubspot_ids();
	$portal = trim( (string) $ids['portal_id'] );
	$form   = trim( (string) $ids['form_id'] );
	$script = drive_assure_hubspot_embed_script();

	if ( '' === $portal || '' === $form || '' === $script ) {
		return '';
	}

	wp_enqueue_script( 'drive-assure-hubspot-shortcode', $script, array(), null, true );

	return sprintf(
		'<div class="hs-form-frame" data-region="%s" data-portal-id="%s" data-form-id="%s"></div>',
		esc_attr( $ids['region'] ),
		esc_attr( $portal ),
		esc_attr( $form )
	);
}
add_shortcode( 'drive_assure_hubspot_form', 'drive_assure_hubspot_form_shortcode' );

/**
 * The same HubSpot settings in Appearance > Customize.
 *
 * Settings -> Drive Assure is the full screen, with the "in use now" summary; this
 * is here because that is where people look first, and because the Way Advantage
 * theme keeps its HubSpot settings in the Customizer. Both screens write the same
 * wp_options rows - 'type' => 'option' rather than 'theme_mod' - so there is one
 * source of truth and no chance of the two drifting.
 */
function drive_assure_customize_register( $wp_customize ) {
	$wp_customize->add_section(
		'drive_assure_hubspot',
		array(
			'title'       => 'Lead form (HubSpot)',
			'priority'    => 120,
			'description' => 'The same settings as Settings &rarr; Drive Assure, which also shows which values are in use. Constants in wp-config.php override both.',
		)
	);

	$fields = array(
		'drive_assure_form_mode'         => array(
			'label'    => 'Form type',
			'type'     => 'select',
			'default'  => 'theme',
			'choices'  => array(
				'theme'   => 'Theme form - posts through WordPress',
				'hubspot' => "HubSpot embed - HubSpot's own form",
			),
			'sanitize' => function ( $value ) {
				return 'hubspot' === $value ? 'hubspot' : 'theme';
			},
		),
		'drive_assure_hubspot_portal_id' => array(
			'label'       => 'HubSpot portal ID',
			'description' => 'Leave blank to use the built-in default (244193529).',
		),
		'drive_assure_hubspot_form_id'   => array(
			'label'       => 'HubSpot form GUID',
			'description' => 'Leave blank to use the built-in Drive Assure "Book a demo" form.',
		),
		'drive_assure_hubspot_region'    => array(
			'label'       => 'HubSpot data region',
			'description' => 'na1, na2 or eu1 - must match the portal. Portal 244193529 is na2.',
		),
	);

	foreach ( $fields as $id => $field ) {
		$wp_customize->add_setting(
			$id,
			array(
				// Option, not theme_mod: the settings screen reads these same rows.
				'type'              => 'option',
				'capability'        => 'manage_options',
				'default'           => $field['default'] ?? '',
				'sanitize_callback' => $field['sanitize'] ?? 'sanitize_text_field',
				'transport'         => 'refresh',
			)
		);

		$control = array(
			'label'       => $field['label'],
			'section'     => 'drive_assure_hubspot',
			'type'        => $field['type'] ?? 'text',
			'description' => $field['description'] ?? '',
		);
		if ( isset( $field['choices'] ) ) {
			$control['choices'] = $field['choices'];
		}
		$wp_customize->add_control( $id, $control );
	}
}
add_action( 'customize_register', 'drive_assure_customize_register' );

function drive_assure_settings_page() {
	?>
	<?php
	$ids       = drive_assure_hubspot_ids();
	$mode      = get_option( 'drive_assure_form_mode', 'theme' );
	$effective = drive_assure_form_mode();
	?>
	<div class="wrap">
		<h1>Drive Assure</h1>
		<p>HubSpot settings for the "Book a demo" form. Constants in <code>wp-config.php</code> take precedence over these fields; a field left blank falls back to the built-in default shown as its placeholder.</p>

		<?php if ( 'hubspot' === $mode && 'hubspot' !== $effective ) : ?>
			<div class="notice notice-error"><p>The HubSpot embed is selected but the portal ID or form GUID is empty, so the front page is showing the theme form instead.</p></div>
		<?php endif; ?>

		<form method="post" action="options.php">
			<?php settings_fields( 'drive_assure' ); ?>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row">Form on the front page</th>
					<td>
						<fieldset>
							<label style="display:block;margin-bottom:6px">
								<input type="radio" name="drive_assure_form_mode" value="theme" <?php checked( 'theme', $mode ); ?>>
								<strong>Theme form</strong> — this theme's own form, posted through WordPress, which forwards it to HubSpot and emails the partnerships team. Nothing is lost if HubSpot rejects it.
							</label>
							<label style="display:block">
								<input type="radio" name="drive_assure_form_mode" value="hubspot" <?php checked( 'hubspot', $mode ); ?>>
								<strong>HubSpot embed</strong> — HubSpot's own form and script. Submissions go straight to HubSpot: no local copy, no email, and no rate limiting, so turn on spam protection for the form in HubSpot.
							</label>
						</fieldset>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="da_portal">HubSpot Portal ID</label></th>
					<td>
						<input type="text" id="da_portal" name="drive_assure_hubspot_portal_id" class="regular-text" placeholder="244193529" value="<?php echo esc_attr( get_option( 'drive_assure_hubspot_portal_id', '' ) ); ?>">
						<p class="description">Used by both form types.</p>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="da_form">HubSpot Form GUID</label></th>
					<td>
						<input type="text" id="da_form" name="drive_assure_hubspot_form_id" class="regular-text" placeholder="d5b444a0-2484-43ed-962d-96b5d500c4f8" value="<?php echo esc_attr( get_option( 'drive_assure_hubspot_form_id', '' ) ); ?>">
						<p class="description">From the form's <em>Share</em> dialog in HubSpot (<code>data-form-id</code> in the embed snippet).</p>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="da_region">HubSpot data region</label></th>
					<td>
						<input type="text" id="da_region" name="drive_assure_hubspot_region" class="small-text" placeholder="na2" value="<?php echo esc_attr( get_option( 'drive_assure_hubspot_region', '' ) ); ?>">
						<p class="description">
							<code>na1</code>, <code>na2</code> or <code>eu1</code> — it has to match the portal, or HubSpot rejects every submission.
							Portal <code>244193529</code> is <code>na2</code>.
						</p>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="da_signup">Footer email sign-up form GUID</label></th>
					<td>
						<input type="text" id="da_signup" name="drive_assure_hubspot_signup_form_id" class="regular-text" value="<?php echo esc_attr( get_option( 'drive_assure_hubspot_signup_form_id', DRIVE_ASSURE_SIGNUP_FORM_ID ) ); ?>">
						<p class="description">
							The email sign-up in every page's footer (WB-1430), shared with Auto Benefits and Way Advantage, in the portal and region above.
							Unlike the fields above, leaving this one blank hides the sign-up.
						</p>
					</td>
				</tr>
			</table>
			<?php submit_button(); ?>
		</form>

		<h2>In use now</h2>
		<table class="widefat striped" style="max-width:52em">
			<tbody>
				<tr><td>Front-page form</td><td><code><?php echo esc_html( 'hubspot' === $effective ? 'HubSpot embed' : 'Theme form' ); ?></code></td></tr>
				<tr><td>Portal ID</td><td><code><?php echo esc_html( $ids['portal_id'] ); ?></code></td></tr>
				<tr><td>Form GUID</td><td><code><?php echo esc_html( $ids['form_id'] ); ?></code></td></tr>
				<tr><td>Region</td><td><code><?php echo esc_html( $ids['region'] ); ?></code></td></tr>
				<tr><td>Submissions are sent to</td><td><code><?php echo esc_html( drive_assure_hubspot_host( 'api', 'hsforms.com' ) ); ?></code></td></tr>
				<tr><td>Embed script</td><td><code><?php echo esc_html( drive_assure_hubspot_embed_script() ); ?></code></td></tr>
				<?php $signup = drive_assure_signup_ids(); ?>
				<tr><td>Footer email sign-up</td><td><code><?php echo esc_html( '' !== $signup['form_id'] ? $signup['form_id'] . ' in portal ' . $signup['portal_id'] . ' (' . $signup['region'] . ')' : 'off' ); ?></code></td></tr>
			</tbody>
		</table>
		<p class="description">To place HubSpot's form on another page, use the <code>[drive_assure_hubspot_form]</code> shortcode.</p>
	</div>
	<?php
}

/**
 * Split the Trust & Legal page content into the pieces page-legal.php places.
 *
 * The template owns the layout; every word of copy lives in the page content and
 * is edited from wp-admin. Two conventions drive the split:
 *
 *   - Everything above the first H2 becomes the dark hero band.
 *   - Each H2 starts a section and is listed automatically in the section nav,
 *     using its "HTML anchor" (Block settings -> Advanced) as the link target.
 *
 * Blocks are rendered with render_block() rather than the_content(), so wpautop
 * never runs and the editor's markup reaches the page untouched.
 *
 * @param string $content Raw post_content.
 * @return array{hero:string,body:string,nav:array<string,string>}
 */
function drive_assure_legal_parts( $content ) {
	$hero         = '';
	$body         = '';
	$nav          = array();
	$in_body      = false;
	$used_anchors = array();

	foreach ( parse_blocks( $content ) as $block ) {
		$html = render_block( $block );

		if ( '' === trim( $html ) ) {
			continue;
		}

		$level = isset( $block['attrs']['level'] ) ? (int) $block['attrs']['level'] : 2;

		if ( 'core/heading' === $block['blockName'] && 2 === $level ) {
			$in_body = true;
			$label   = trim( wp_strip_all_tags( $html ) );
			$anchor  = isset( $block['attrs']['anchor'] ) ? $block['attrs']['anchor'] : '';

			// No anchor set in the editor: derive one and inject it, so the nav
			// link always has something to jump to.
			if ( '' === $anchor ) {
				$anchor = sanitize_title( $label );
				$anchor = $anchor ? $anchor : 'section-' . ( count( $nav ) + 1 );
			}

			// Two sections sharing an anchor would give the page duplicate ids
			// and a nav link that only ever reaches the first one.
			$base  = $anchor;
			$suffix = 2;

			while ( isset( $used_anchors[ $anchor ] ) ) {
				$anchor = $base . '-' . $suffix++;
			}

			$used_anchors[ $anchor ] = true;

			// Render the id we actually linked to, whatever the block carried.
			$html = preg_replace( '/\s+id="[^"]*"/', '', $html, 1 );
			$html = preg_replace( '/<h2\b/', '<h2 id="' . esc_attr( $anchor ) . '"', $html, 1 );

			$nav[ $anchor ] = $label;
		}

		if ( $in_body ) {
			$body .= $html;
		} else {
			$hero .= $html;
		}
	}

	// No H2 to split on (e.g. legacy classic-editor content): render it as one
	// body block rather than stretching it across the hero band.
	if ( ! $nav && '' !== $hero ) {
		$body = $hero;
		$hero = '';
	}

	// Keeps seeded copy portable across domains and subdirectory installs.
	$home = esc_url( home_url( '/' ) );

	return array(
		'hero' => str_replace( '%%HOME%%', $home, $hero ),
		'body' => str_replace( '%%HOME%%', $home, $body ),
		'nav'  => $nav,
	);
}

/**
 * The Trust & Legal page copy, as shipped with the theme.
 *
 * The page body lives in the database so wp-admin can edit it, which would
 * otherwise leave it out of version control entirely. content/legal-page.html
 * is the tracked copy used to seed a new install and to diff against a live
 * page; wp-admin is authoritative once the page exists.
 *
 * @return string Block markup, or '' if the file is missing.
 */
function drive_assure_legal_seed_content() {
	$path = get_template_directory() . '/content/legal-page.html';

	if ( ! is_readable( $path ) ) {
		return '';
	}

	$content = (string) file_get_contents( $path );

	return str_replace( '%%HOME%%', esc_url( home_url( '/' ) ), $content );
}

/**
 * One-time scaffold: create the Partners / Company / Legal pages and assign
 * their templates, plus a static front page. Runs on theme activation.
 */
function drive_assure_scaffold_pages() {
	$pages = array(
		'partners' => array( 'Partners', 'page-partners.php' ),
		'company'  => array( 'Company', 'page-company.php' ),
		'legal'    => array( 'Trust & Legal', 'page-legal.php' ),
		'home'     => array( 'Home', '' ),
	);

	foreach ( $pages as $slug => $data ) {
		$existing = get_page_by_path( $slug );

		if ( ! $existing ) {
			$id = wp_insert_post(
				array(
					'post_title'  => $data[0],
					'post_name'   => $slug,
					'post_type'   => 'page',
					'post_status' => 'publish',
				)
			);
		} else {
			$id = $existing->ID;
		}

		if ( ! $id || is_wp_error( $id ) ) {
			continue;
		}

		if ( $data[1] ) {
			update_post_meta( $id, '_wp_page_template', $data[1] );
		}

		// Seed the Trust & Legal copy, but only into a genuinely empty page —
		// never overwrite what someone has already edited in wp-admin.
		if ( 'legal' === $slug && '' === trim( (string) get_post_field( 'post_content', $id ) ) ) {
			$seed = drive_assure_legal_seed_content();

			if ( '' !== $seed ) {
				wp_update_post(
					array(
						'ID'           => $id,
						'post_content' => $seed,
					)
				);
			}
		}
	}

	$home = get_page_by_path( 'home' );

	if ( $home ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $home->ID );
	}
}
add_action( 'after_switch_theme', 'drive_assure_scaffold_pages' );

/**
 * Google Tag Manager (WB-1307).
 *
 * The container ID resolves from a DRIVE_ASSURE_GTM_ID constant in wp-config.php, then an
 * environment variable of the same name, then Appearance > Customize > Google Tag
 * Manager, then the built-in default (GTM-KVJ4XFXB). A container ID is public - it is in
 * every page's source - so it is safe as a default. Set any of them to "none" to
 * switch GTM off without a deploy.
 *
 * Tags wait for consent: the cookie notice below sets Google Consent Mode v2
 * defaults (all denied) before this snippet, and the visitor's choice updates them.
 */
function drive_assure_gtm_id() {
	if ( defined( 'DRIVE_ASSURE_GTM_ID' ) ) {
		$id = (string) constant( 'DRIVE_ASSURE_GTM_ID' );
	} elseif ( is_string( getenv( 'DRIVE_ASSURE_GTM_ID' ) ) ) {
		$id = (string) getenv( 'DRIVE_ASSURE_GTM_ID' );
	} else {
		$id = (string) get_option( 'drive_assure_gtm_id', 'GTM-KVJ4XFXB' );
	}
	$id = strtoupper( trim( $id ) );
	return preg_match( '/^GTM-[A-Z0-9]{4,12}$/', $id ) ? $id : '';
}

/** GTM's head snippet, as high in <head> as WordPress allows. */
function drive_assure_gtm_head() {
	$id = drive_assure_gtm_id();
	if ( ! $id ) {
		return;
	}
	?>
<!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer',<?php echo wp_json_encode( $id ); ?>);</script>
<!-- End Google Tag Manager -->
	<?php
}
add_action( 'wp_head', 'drive_assure_gtm_head', 1 );

/** GTM's noscript fallback, immediately after the opening <body> tag (only without the cookie notice). */
function drive_assure_gtm_body() {
	$id = drive_assure_gtm_id();
	// Visitors without JavaScript cannot use the cookie notice, so they can never
	// consent: while the notice is on, the noscript fallback is left out.
	if ( ! $id || drive_assure_consent_on() ) {
		return;
	}
	printf(
		'<!-- Google Tag Manager (noscript) --><noscript><iframe src="%s" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript><!-- End Google Tag Manager (noscript) -->' . "\n",
		esc_url( 'https://www.googletagmanager.com/ns.html?id=' . $id )
	);
}
add_action( 'wp_body_open', 'drive_assure_gtm_body', 1 );

/** The container ID in Appearance > Customize. Stored as an option, like the HubSpot IDs. */
function drive_assure_gtm_customize_register( $wp_customize ) {
	$wp_customize->add_section(
		'drive_assure_gtm',
		array(
			'title'       => 'Google Tag Manager',
			'priority'    => 121,
			'description' => 'A DRIVE_ASSURE_GTM_ID constant in wp-config.php or environment variable overrides this.',
		)
	);
	$wp_customize->add_setting(
		'drive_assure_gtm_id',
		array(
			'type'              => 'option',
			'capability'        => 'manage_options',
			'default'           => 'GTM-KVJ4XFXB',
			'sanitize_callback' => 'sanitize_text_field',
			'transport'         => 'refresh',
		)
	);
	$wp_customize->add_control(
		'drive_assure_gtm_id',
		array(
			'label'       => 'Container ID',
			'section'     => 'drive_assure_gtm',
			'type'        => 'text',
			'description' => 'e.g. GTM-KVJ4XFXB (driveassure.com). Type "none" to switch GTM off.',
		)
	);
}
add_action( 'customize_register', 'drive_assure_gtm_customize_register' );

/**
 * Cookie notice + Google Consent Mode v2 (WB-1307).
 *
 * GTM (above) loads on every page. In opt-in regions (drive_assure_consent_opt_in_regions()) every
 * consent signal starts denied until the visitor accepts; elsewhere it starts granted
 * until the visitor rejects (WB-1317). Non-Google tags must be given a consent check in GTM. Analytics and Advertising are the two
 * choices; essential and functional storage are always on. The browser's Global
 * Privacy Control keeps advertising denied whatever is chosen. The choice lives in
 * localStorage (drive_assure_cookie_consent) for a year, then the notice asks again.
 *
 * All wording is in Appearance > Customize > Cookie notice.
 */
function drive_assure_consent_defaults() {
	return array(
		'enabled'      => 1,
		'text'         => 'We use cookies to run this site and, depending on where you are and the choices you make here, to understand how it is used and to measure our advertising. You can change your choice at any time from "Cookie preferences" in the footer.',
		'accept'       => 'Accept all',
		'reject'       => 'Reject all',
		'manage'       => 'Manage',
		'title'        => 'Cookie preferences',
		'essential'    => 'Essential (always on): needed for the site to work, such as remembering this choice.',
		'analytics'    => 'Analytics: helps us understand how visitors use the site.',
		'advertising'  => 'Advertising: lets us measure and personalise our advertising.',
		'save'         => 'Save choices',
		'footer_link'  => 'Cookie preferences',
	);
}

/**
 * WB-1317: the banner text promised tracking only "with your permission", but outside the
 * opt-in regions Consent Mode now starts granted. One time, swap the stored text for the new
 * default - only if it is still exactly the old default, so wording someone wrote in the
 * Customizer is never overwritten.
 */
function drive_assure_consent_text_wb1317() {
	if ( get_option( 'drive_assure_consent_text_wb1317' ) ) {
		return;
	}
	$old = 'We use cookies to run this site and, with your permission, to understand how it is used and to measure our advertising. You can change your choice at any time from "Cookie preferences" in the footer.';
	if ( get_option( 'drive_assure_consent_text' ) === $old ) {
		$defaults = drive_assure_consent_defaults();
		update_option( 'drive_assure_consent_text', $defaults['text'] );
	}
	update_option( 'drive_assure_consent_text_wb1317', gmdate( 'c' ), false );
}
add_action( 'init', 'drive_assure_consent_text_wb1317', 46 );

/** One notice setting: the Customizer value, else the default above. */
function drive_assure_consent_opt( $key ) {
	$defaults = drive_assure_consent_defaults();
	$value    = get_option( 'drive_assure_consent_' . $key, $defaults[ $key ] ?? '' );
	return is_string( $value ) ? trim( $value ) : $value;
}

function drive_assure_consent_on() {
	return (bool) drive_assure_consent_opt( 'enabled' );
}

/**
 * Regions where Consent Mode starts denied until the visitor accepts (WB-1317): the EEA,
 * the UK and Switzerland - opt-in privacy laws. Everywhere else (India included, by
 * decision on WB-1317) the defaults start
 * granted and the notice is how a visitor turns them off; Global Privacy Control still keeps
 * advertising off. ISO 3166-1 alpha-2 codes (Google also accepts "US-CA"-style subdivisions).
 * The list is Legal's call: change it here, or filter it with drive_assure_consent_opt_in_regions.
 */
function drive_assure_consent_opt_in_regions() {
	$regions = array(
		// EEA (EU 27 + Iceland, Liechtenstein, Norway).
		'AT', 'BE', 'BG', 'HR', 'CY', 'CZ', 'DK', 'EE', 'FI', 'FR', 'DE', 'GR', 'HU', 'IE', 'IT',
		'LV', 'LT', 'LU', 'MT', 'NL', 'PL', 'PT', 'RO', 'SK', 'SI', 'ES', 'SE', 'IS', 'LI', 'NO',
		// UK, Switzerland.
		'GB', 'CH',
	);
	return array_values( array_filter( array_map( 'strtoupper', (array) apply_filters( 'drive_assure_consent_opt_in_regions', $regions ) ) ) );
}

/** Consent defaults, before GTM (priority 0 < GTM's 1). Applies a saved choice straight away. */
function drive_assure_consent_head() {
	if ( ! drive_assure_consent_on() || ! drive_assure_gtm_id() ) {
		return;
	}
	?>
<script>
window.dataLayer = window.dataLayer || [];
function gtag(){dataLayer.push(arguments);}
(function () {
	function toConsent(c) {
		var a = c && c.analytics ? 'granted' : 'denied';
		var d = c && c.advertising && navigator.globalPrivacyControl !== true ? 'granted' : 'denied';
		return { analytics_storage: a, ad_storage: d, ad_user_data: d, ad_personalization: d, personalization_storage: d };
	}
	function defaults(c, regions) {
		var d = toConsent(c);
		d.functionality_storage = 'granted';
		d.security_storage = 'granted';
		d.wait_for_update = 500;
		if (regions) { d.region = regions; }
		return d;
	}
	// Opt-in regions start denied; everywhere else starts granted (WB-1317). Google applies
	// the region-specific default over the general one, and a saved choice overrides both.
	var optIn = <?php echo wp_json_encode( drive_assure_consent_opt_in_regions() ); ?>;
	if (optIn.length) { gtag('consent', 'default', defaults(null, optIn)); }
	gtag('consent', 'default', defaults({ analytics: true, advertising: true }));
	try {
		var saved = JSON.parse(localStorage.getItem('drive_assure_cookie_consent') || 'null');
		if (saved && saved.ts && Date.now() - saved.ts < 31536000000) { gtag('consent', 'update', toConsent(saved)); }
	} catch (e) {}
	window.drive_assure_toConsent = toConsent;
})();
</script>
	<?php
}
add_action( 'wp_head', 'drive_assure_consent_head', 0 );

/** The notice and the preferences dialog. Hidden until js/cookie-consent.js decides to show them. */
function drive_assure_consent_markup() {
	if ( ! drive_assure_consent_on() ) {
		return;
	}
	?>
<style>
.ccn-bar{position:fixed;left:16px;right:16px;bottom:16px;z-index:9999;max-width:960px;margin:0 auto;display:flex;flex-wrap:wrap;align-items:center;gap:16px 24px;padding:20px 24px;background:#16112E;color:#fff;border-radius:12px;box-shadow:0 12px 32px -8px rgba(0,0,0,.35);font:14px/1.55 'Inter',system-ui,sans-serif}
.ccn-bar[hidden],.ccn-modal[hidden]{display:none}
.ccn-bar p{flex:1 1 360px;margin:0;color:rgba(255,255,255,.86)}
.ccn-actions{display:flex;flex-wrap:wrap;gap:10px}
.ccn-btn{min-height:44px;padding:0 18px;border-radius:8px;border:1px solid transparent;font:600 14px 'Inter',system-ui,sans-serif;cursor:pointer}
.ccn-btn--primary{background:#613DE9;color:#FFFFFF}
.ccn-btn--ghost{background:transparent;color:#fff;border-color:rgba(255,255,255,.4)}
.ccn-btn:focus-visible,.ccn-link:focus-visible{outline:2px solid #613DE9;outline-offset:2px}
.ccn-modal{position:fixed;inset:0;z-index:10000;display:flex;align-items:center;justify-content:center;padding:16px;background:rgba(0,0,0,.5);font:14px/1.55 'Inter',system-ui,sans-serif}
.ccn-panel{width:100%;max-width:520px;max-height:90vh;overflow:auto;padding:28px;background:#fff;color:#1F2133;border-radius:14px}
.ccn-panel h2{margin:0 0 16px;font-size:20px}
.ccn-row{display:flex;gap:12px;align-items:flex-start;padding:14px 0;border-top:1px solid #E7E5EE}
.ccn-row input{width:20px;height:20px;margin-top:2px;flex:none;accent-color:#16112E}
.ccn-panel .ccn-actions{margin-top:20px;justify-content:flex-end}
.ccn-panel .ccn-btn--ghost{color:#1F2133;border-color:#C9C7D1}
.ccn-link{padding:0;border:0;background:none;font:inherit;color:inherit;cursor:pointer;text-decoration:underline}
</style>
<div class="ccn-bar" data-ccn-bar hidden role="region" aria-label="<?php echo esc_attr( drive_assure_consent_opt( 'title' ) ); ?>">
	<p><?php echo esc_html( drive_assure_consent_opt( 'text' ) ); ?></p>
	<div class="ccn-actions">
		<button type="button" class="ccn-btn ccn-btn--ghost" data-ccn-open><?php echo esc_html( drive_assure_consent_opt( 'manage' ) ); ?></button>
		<button type="button" class="ccn-btn ccn-btn--ghost" data-ccn-reject><?php echo esc_html( drive_assure_consent_opt( 'reject' ) ); ?></button>
		<button type="button" class="ccn-btn ccn-btn--primary" data-ccn-accept><?php echo esc_html( drive_assure_consent_opt( 'accept' ) ); ?></button>
	</div>
</div>
<div class="ccn-modal" data-ccn-modal hidden>
	<div class="ccn-panel" role="dialog" aria-modal="true" aria-labelledby="ccn-title">
		<h2 id="ccn-title"><?php echo esc_html( drive_assure_consent_opt( 'title' ) ); ?></h2>
		<label class="ccn-row"><input type="checkbox" checked disabled><span><?php echo esc_html( drive_assure_consent_opt( 'essential' ) ); ?></span></label>
		<label class="ccn-row"><input type="checkbox" data-ccn-cat="analytics"><span><?php echo esc_html( drive_assure_consent_opt( 'analytics' ) ); ?></span></label>
		<label class="ccn-row"><input type="checkbox" data-ccn-cat="advertising"><span><?php echo esc_html( drive_assure_consent_opt( 'advertising' ) ); ?></span></label>
		<div class="ccn-actions">
			<button type="button" class="ccn-btn ccn-btn--ghost" data-ccn-reject><?php echo esc_html( drive_assure_consent_opt( 'reject' ) ); ?></button>
			<button type="button" class="ccn-btn ccn-btn--primary" data-ccn-save><?php echo esc_html( drive_assure_consent_opt( 'save' ) ); ?></button>
		</div>
	</div>
</div>
	<?php
}
add_action( 'wp_footer', 'drive_assure_consent_markup', 5 );

/** The "Cookie preferences" footer link. Templates call this in their footer's bottom row. */
function drive_assure_cookie_prefs_link( $style = '' ) {
	if ( ! drive_assure_consent_on() ) {
		return;
	}
	printf(
		'<button type="button" class="ccn-link" data-ccn-open style="%s">%s</button>',
		esc_attr( $style ),
		esc_html( drive_assure_consent_opt( 'footer_link' ) )
	);
}

function drive_assure_consent_assets() {
	if ( ! drive_assure_consent_on() ) {
		return;
	}
	wp_enqueue_script( 'drive_assure-cookie-consent', get_template_directory_uri() . '/js/cookie-consent.js', array(), DRIVE_ASSURE_VERSION, true );
	wp_localize_script( 'drive_assure-cookie-consent', 'CCN_CONFIG', array( 'key' => 'drive_assure_cookie_consent' ) );
}
add_action( 'wp_enqueue_scripts', 'drive_assure_consent_assets' );

/** Appearance > Customize > Cookie notice. Options, like the HubSpot and GTM settings. */
function drive_assure_consent_customize_register( $wp_customize ) {
	$wp_customize->add_section(
		'drive_assure_consent',
		array(
			'title'       => 'Cookie notice',
			'priority'    => 122,
			'description' => 'The cookie banner and preferences dialog. Have legal review any wording change. Turning the notice off also removes consent gating, so GTM tags then fire without consent.',
		)
	);
	$labels = array(
		'enabled'     => 'Show the cookie notice',
		'text'        => 'Banner text',
		'accept'      => 'Accept button',
		'reject'      => 'Reject button',
		'manage'      => 'Manage button',
		'title'       => 'Preferences dialog title',
		'essential'   => 'Essential row',
		'analytics'   => 'Analytics row',
		'advertising' => 'Advertising row',
		'save'        => 'Save button',
		'footer_link' => 'Footer link',
	);
	foreach ( drive_assure_consent_defaults() as $key => $default ) {
		$id       = 'drive_assure_consent_' . $key;
		$checkbox = 'enabled' === $key;
		$wp_customize->add_setting(
			$id,
			array(
				'type'              => 'option',
				'capability'        => 'manage_options',
				'default'           => $default,
				'sanitize_callback' => $checkbox ? function ( $v ) { return $v ? 1 : 0; } : ( in_array( $key, array( 'text', 'essential', 'analytics', 'advertising' ), true ) ? 'sanitize_textarea_field' : 'sanitize_text_field' ),
				'transport'         => 'refresh',
			)
		);
		$wp_customize->add_control(
			$id,
			array(
				'label'   => $labels[ $key ],
				'section' => 'drive_assure_consent',
				'type'    => $checkbox ? 'checkbox' : ( in_array( $key, array( 'text', 'essential', 'analytics', 'advertising' ), true ) ? 'textarea' : 'text' ),
			)
		);
	}
}
add_action( 'customize_register', 'drive_assure_consent_customize_register' );

/**
 * Privacy policy update for advertising tags (WB-1307).
 *
 * The Trust & Legal page said Drive Assure does not share personal information
 * for cross-context behavioral advertising, which advertising pixels in GTM would
 * contradict. content/legal-page.html carries the new wording for new installs;
 * this applies it once to the live page, which wp-admin owns.
 *
 * Only these exact sentences are replaced. One an editor has already reworded is
 * left alone and listed in the PHP log. wp_update_post() keeps a revision, so the
 * page's revision history undoes it.
 */
function drive_assure_legal_wb1307_pairs() {
	return array(
		array(
			'We do not sell personal information, and we do not share it for cross-context behavioral advertising. Data is shared only with subprocessors',
			'We do not sell personal information. If you allow advertising cookies in our cookie notice, driveassure.com uses cookies and pixels from advertising partners that share personal information, such as your browsing activity on this site, for cross-context behavioral advertising. You can opt out at any time, as described under Do Not Sell or Share My Personal Information below. Otherwise, personal information is shared only with subprocessors',
		),
		array(
			'California consumer rights handling, no sale or sharing of personal information.',
			'California consumer rights handling; no sale of personal information; opt-out of sharing for cross-context behavioral advertising, including Global Privacy Control.',
		),
		array(
			'Drive Assure does not sell personal information, and does not share it for cross-context behavioral advertising as those terms are defined under the California Consumer Privacy Act and comparable state laws.',
			'Drive Assure does not sell personal information. With your consent, driveassure.com shares personal information for cross-context behavioral advertising through advertising cookies and pixels, as those terms are defined under the California Consumer Privacy Act and comparable state laws. To opt out of this sharing, choose "Reject all" in the cookie notice or turn off Advertising under "Cookie preferences" in the site footer. Browsers that send a Global Privacy Control signal are opted out automatically.',
		),
		array(
			'Last updated: August 1, 2026',
			'Last updated: October 17, 2026',
		)
	);
}

function drive_assure_legal_wb1307_update() {
	if ( get_option( 'drive_assure_legal_wb1307' ) ) {
		return;
	}
	$pages = get_pages(
		array(
			'meta_key'    => '_wp_page_template',
			'meta_value'  => 'page-legal.php',
			'number'      => 1,
			'post_status' => 'publish,draft,private',
		)
	);
	if ( ! $pages ) {
		return; // No Legal page yet - the scaffold seeds it from the updated file.
	}
	// Claim the run first, so two requests at once cannot both apply it.
	if ( ! add_option( 'drive_assure_legal_wb1307', gmdate( 'c' ), '', false ) ) {
		return;
	}
	$content = $pages[0]->post_content;
	$missed  = array();
	foreach ( drive_assure_legal_wb1307_pairs() as $pair ) {
		if ( 1 === substr_count( $content, $pair[0] ) ) {
			$content = str_replace( $pair[0], $pair[1], $content );
		} elseif ( false === strpos( $content, $pair[1] ) ) {
			$missed[] = substr( $pair[0], 0, 60 );
		}
	}
	if ( $content !== $pages[0]->post_content ) {
		$saved = wp_update_post( array( 'ID' => $pages[0]->ID, 'post_content' => $content ), true );
		if ( is_wp_error( $saved ) || ! $saved ) {
			// Release the claim so the next request tries again.
			delete_option( 'drive_assure_legal_wb1307' );
			error_log( '[drive-assure] WB-1307 privacy update: saving the Legal page failed, will retry: ' . ( is_wp_error( $saved ) ? $saved->get_error_message() : 'unknown error' ) );
			return;
		}
	}
	if ( $missed ) {
		error_log( '[drive-assure] WB-1307 privacy update: not found, update by hand in wp-admin: ' . implode( ' | ', $missed ) );
	}
}
add_action( 'init', 'drive_assure_legal_wb1307_update', 20 );
