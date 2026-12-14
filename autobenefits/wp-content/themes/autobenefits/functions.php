<?php
/**
 * Auto Benefits theme functions.
 *
 * @package autobenefits
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'AUTOBENEFITS_VERSION', '1.0.6' );

/**
 * Theme supports and assets.
 */
function autobenefits_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'html5', array( 'style', 'script', 'navigation-widgets' ) );
	add_theme_support( 'responsive-embeds' );
}
add_action( 'after_setup_theme', 'autobenefits_setup' );

// WB-1308: WordPress menus for the nav and footers, and the Resources hub.
require_once get_template_directory() . '/inc/navigation.php';
require_once get_template_directory() . '/inc/resources.php';
// WB-1311: Drive Assure <-> Auto Benefits content swap (one-time, on deploy).
require_once get_template_directory() . '/inc/content-swap.php';
require_once get_template_directory() . '/inc/incident-cleanup.php';
require_once get_template_directory() . '/inc/brand-name.php';
// WB-1413: developer portal at /developer, and the Home page's "How it ships" section.
require_once get_template_directory() . '/inc/developer-tree.php';
require_once get_template_directory() . '/inc/openapi.php';
require_once get_template_directory() . '/inc/developer.php';
require_once get_template_directory() . '/inc/developer-setup.php';
// WB-1458: the car wash guides in a portal made before them (one-time, on deploy).
require_once get_template_directory() . '/inc/car-wash-update.php';
// WB-1430: email sign-up in every page's footer.
require_once get_template_directory() . '/inc/footer-signup.php';
require_once get_template_directory() . '/inc/site-hygiene.php';

function autobenefits_assets() {
	wp_enqueue_style(
		'autobenefits-fonts',
		'https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;600;700;800&family=Inter:wght@400;500;600;700&display=swap',
		array(),
		null
	);

	wp_enqueue_style(
		'autobenefits',
		get_stylesheet_uri(),
		array( 'autobenefits-fonts' ),
		AUTOBENEFITS_VERSION
	);

	if ( is_front_page() ) {
		wp_enqueue_script(
			'autobenefits-form',
			get_template_directory_uri() . '/js/demo-form.js',
			array(),
			AUTOBENEFITS_VERSION,
			true
		);

		wp_localize_script(
			'autobenefits-form',
			'AutoBenefitsForm',
			array(
				'endpoint' => esc_url_raw( rest_url( 'autobenefits/v1/demo' ) ),
				'nonce'    => wp_create_nonce( 'wp_rest' ),
			)
		);

		/**
		 * With the HubSpot embed selected, this replaces the theme form in the browser.
		 * Both scripts load: demo-form.js stays harmless once its form is hidden, and
		 * it takes over again if HubSpot's script turns out to be blocked.
		 */
		if ( 'hubspot' === autobenefits_form_mode() ) {
			$ids = autobenefits_hubspot_ids();

			wp_enqueue_script(
				'autobenefits-hubspot',
				get_template_directory_uri() . '/js/hubspot-embed.js',
				array(),
				AUTOBENEFITS_VERSION,
				true
			);

			wp_localize_script(
				'autobenefits-hubspot',
				'AutoBenefitsHubSpot',
				array(
					'script'   => autobenefits_hubspot_embed_script(),
					'portalId' => (string) $ids['portal_id'],
					'formId'   => (string) $ids['form_id'],
					'region'   => (string) $ids['region'],
				)
			);
		}
	}
}
add_action( 'wp_enqueue_scripts', 'autobenefits_assets' );

/**
 * Repair links in page content that was pasted in from the PHP templates.
 *
 * The page bodies were copied out of the old templates into the editor, so a
 * few hrefs still hold literal template tags (<?php echo esc_url( home_url(
 * '/partners/' ) ); ?>), which WordPress prints verbatim, and "Trust Portal"
 * links point at trust.autobenefits.com, which does not exist. Runs before
 * wptexturize so the quotes inside the tags are still plain. Safe to remove
 * once the page content itself has been cleaned up (WB-1094).
 */
function autobenefits_repair_content_links( $content ) {
	$content = preg_replace_callback(
		"#<\?php\s+echo\s+esc_url\(\s*home_url\(\s*'([^']*)'\s*\)\s*\);\s*\?>#",
		function ( $m ) {
			return esc_url( home_url( $m[1] ) );
		},
		$content
	);

	return preg_replace(
		'#href="https://trust\.autobenefits\.com/?"(\s+target="_blank")?(\s+rel="noopener")?#',
		'href="' . esc_url( home_url( '/legal/' ) ) . '#security"',
		$content
	);
}
add_filter( 'the_content', 'autobenefits_repair_content_links', 1 );

/**
 * Don't run wpautop over the page bodies that were pasted in from the templates.
 *
 * They are hand-written inline-styled HTML; wpautop sprinkles <br> and empty <p>
 * between flex/grid children (lender names, hero buttons, audience tabs, form
 * labels), which breaks those layouts. Ordinary prose content still gets autop.
 */
function autobenefits_maybe_autop( $content ) {
	return false !== strpos( $content, 'style="' ) ? $content : wpautop( $content );
}
remove_filter( 'the_content', 'wpautop' );
add_filter( 'the_content', 'autobenefits_maybe_autop' );

/**
 * "Trusted by lenders" row: hooks for the mobile marquee (see style.css).
 *
 * The names are wrapped in a track and the track is repeated once (aria-hidden)
 * so the loop is seamless; on desktop the copy is hidden and the row looks as
 * before. Matches the row by its inline styles, so it is a no-op if the content
 * changes shape.
 */
function autobenefits_lenders_marquee( $content ) {
	return preg_replace_callback(
		'#<div style="([^"]*gap: clamp\(20px, 4vw, 52px\)[^"]*)">(.*?)</div>#s',
		function ( $m ) {
			$items = trim( preg_replace( '#<br\s*/?>|<p>\s*</p>#i', '', $m[2] ) );
			if ( '' === $items || false !== strpos( $items, '<div' ) ) {
				return $m[0];
			}
			return '<div class="ab-lenders" style="' . $m[1] . '">'
				. '<div class="ab-lenders-track">' . $items . '</div>'
				. '<div class="ab-lenders-track" aria-hidden="true">' . $items . '</div>'
				. '</div>';
		},
		$content,
		1
	);
}
add_filter( 'the_content', 'autobenefits_lenders_marquee', 2 );

/**
 * HubSpot credentials.
 *
 * Preferred: define in wp-config.php so they never live in the database.
 *
 *   define( 'AUTOBENEFITS_HUBSPOT_PORTAL_ID', 'xxxxxxxx' );
 *   define( 'AUTOBENEFITS_HUBSPOT_FORM_ID',   'xxxxxxxx-xxxx-xxxx-xxxx-xxxxxxxxxxxx' );
 *   define( 'AUTOBENEFITS_HUBSPOT_REGION',    'na2' );
 *
 * Fallback: Settings -> Auto Benefits in wp-admin.
 *
 * NOTE: unlike the Drive Assure theme, no production IDs ship as defaults —
 * marketing needs to create the Auto Benefits "Book a demo" form in HubSpot and
 * supply the portal + form GUID. Until then the endpoint accepts, logs and
 * emails the lead without forwarding.
 *
 * The region has to match whichever portal they supply, or HubSpot rejects every
 * submission. It defaults to na2 because that is the region of the Way.com portal
 * the sibling sites use (244193529); change it if the form is built elsewhere.
 * Read it off the form's embed snippet - the data-region attribute.
 */
function autobenefits_hubspot_ids() {
	return array(
		'portal_id' => defined( 'AUTOBENEFITS_HUBSPOT_PORTAL_ID' )
			? AUTOBENEFITS_HUBSPOT_PORTAL_ID
			: get_option( 'autobenefits_hubspot_portal_id', '' ),
		'form_id'   => defined( 'AUTOBENEFITS_HUBSPOT_FORM_ID' )
			? AUTOBENEFITS_HUBSPOT_FORM_ID
			: get_option( 'autobenefits_hubspot_form_id', '' ),
		'region'    => defined( 'AUTOBENEFITS_HUBSPOT_REGION' )
			? AUTOBENEFITS_HUBSPOT_REGION
			: get_option( 'autobenefits_hubspot_region', 'na2' ),
	);
}

/**
 * A HubSpot host for the configured region: na1 is served from the unprefixed
 * host, every other region from <prefix>-<region>. The region is stripped to
 * [a-z0-9] so a mistyped setting cannot point leads at an arbitrary host.
 */
function autobenefits_hubspot_host( $prefix, $domain ) {
	$ids    = autobenefits_hubspot_ids();
	$region = preg_replace( '/[^a-z0-9]/', '', strtolower( (string) $ids['region'] ) );
	$base   = ( '' === $region || 'na1' === $region ) ? $prefix : $prefix . '-' . $region;

	return $base . '.' . $domain;
}

/**
 * Which form the front page shows: 'theme' (this theme's own markup, posted to the
 * REST endpoint and forwarded server-side) or 'hubspot' (HubSpot's embed script
 * renders their form). Falls back to the theme form while the IDs are empty, which
 * they are until marketing supplies them - so the page is never left without a form.
 */
function autobenefits_form_mode() {
	$mode = get_option( 'autobenefits_form_mode', 'theme' );
	if ( 'hubspot' !== $mode ) {
		return 'theme';
	}

	$ids = autobenefits_hubspot_ids();
	if ( '' === trim( (string) $ids['portal_id'] ) || '' === trim( (string) $ids['form_id'] ) ) {
		return 'theme';
	}

	return 'hubspot';
}

/** URL of HubSpot's per-portal embed script, or '' when there is no portal set. */
function autobenefits_hubspot_embed_script() {
	$ids    = autobenefits_hubspot_ids();
	$portal = trim( (string) $ids['portal_id'] );
	if ( '' === $portal ) {
		return '';
	}

	return 'https://' . autobenefits_hubspot_host( 'js', 'hsforms.net' )
		. '/forms/embed/' . rawurlencode( $portal ) . '.js';
}

/**
 * The readable reason out of a HubSpot error body, with the echoed values left out.
 *
 * Typical causes: a field name that is not on the form (INVALID_FORM_FIELDS, which
 * rejects the whole submission), a required field left out, or a free email domain
 * HubSpot blocklists. Any address in the message is masked, because this goes to a
 * shared log.
 */
function autobenefits_hubspot_error_reason( $body ) {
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
 * REST endpoint: browser posts here, WordPress forwards to HubSpot.
 * Keeps credentials server-side and avoids CORS / ad-blocker issues.
 */
function autobenefits_register_routes() {
	register_rest_route(
		'autobenefits/v1',
		'/demo',
		array(
			'methods'             => 'POST',
			'permission_callback' => '__return_true',
			'callback'            => 'autobenefits_handle_demo',
		)
	);
}
add_action( 'rest_api_init', 'autobenefits_register_routes' );

function autobenefits_handle_demo( WP_REST_Request $request ) {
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
	do_action( 'autobenefits_lead_captured', compact( 'name', 'company', 'email', 'role' ) );

	$ids = autobenefits_hubspot_ids();

	if ( empty( $ids['portal_id'] ) || empty( $ids['form_id'] ) ) {
		/**
		 * Not configured yet: accept the lead and let QA pass. The lead itself is not
		 * written to the log - autobenefits_lead_captured has already emailed it, and
		 * the log is the wrong place for a name and an email address.
		 */
		error_log( '[Auto Benefits] HubSpot IDs not configured; lead emailed but not forwarded.' );
		return new WP_REST_Response( array( 'ok' => true, 'forwarded' => false ), 200 );
	}

	$endpoint = sprintf(
		'https://%s/submissions/v3/integration/submit/%s/%s',
		autobenefits_hubspot_host( 'api', 'hsforms.com' ),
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
			'pageUri'   => home_url( '/' ),
			'pageName'  => 'Auto Benefits — Book a demo',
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
		error_log( '[Auto Benefits] HubSpot request failed: ' . $response->get_error_message() );
		return new WP_REST_Response( array( 'message' => 'Something went wrong sending your request. Please try again.' ), 502 );
	}

	$code = wp_remote_retrieve_response_code( $response );

	if ( $code < 200 || $code >= 300 ) {
		/**
		 * Log why HubSpot refused it, not the body it echoed back: that repeats the
		 * submitted values, and a rejected free/blocklisted domain names the lead.
		 */
		error_log(
			'[Auto Benefits] HubSpot rejected submission (' . $code . '): '
			. autobenefits_hubspot_error_reason( wp_remote_retrieve_body( $response ) )
		);
		return new WP_REST_Response( array( 'message' => 'Something went wrong sending your request. Please try again.' ), 502 );
	}

	return new WP_REST_Response( array( 'ok' => true, 'forwarded' => true ), 200 );
}

/**
 * Email a copy of every lead to the partnerships team.
 * Filter the address with the 'autobenefits_lead_notification_email' filter.
 */
function autobenefits_notify_lead( $lead ) {
	$to = apply_filters( 'autobenefits_lead_notification_email', get_option( 'admin_email' ) );

	if ( ! $to ) {
		return;
	}

	wp_mail(
		$to,
		'Auto Benefits — new demo request',
		sprintf(
			"Name: %s\nCompany: %s\nEmail: %s\nRole: %s\n",
			$lead['name'],
			$lead['company'],
			$lead['email'],
			$lead['role']
		)
	);
}
add_action( 'autobenefits_lead_captured', 'autobenefits_notify_lead' );

/**
 * Settings screen (fallback when the wp-config constants are not used).
 */
function autobenefits_settings_menu() {
	add_options_page( 'Auto Benefits', 'Auto Benefits', 'manage_options', 'autobenefits', 'autobenefits_settings_page' );
}
add_action( 'admin_menu', 'autobenefits_settings_menu' );

function autobenefits_register_settings() {
	register_setting( 'autobenefits', 'autobenefits_hubspot_portal_id', array( 'sanitize_callback' => 'sanitize_text_field' ) );
	register_setting( 'autobenefits', 'autobenefits_hubspot_form_id', array( 'sanitize_callback' => 'sanitize_text_field' ) );
	register_setting( 'autobenefits', 'autobenefits_hubspot_region', array( 'sanitize_callback' => 'sanitize_text_field' ) );
	register_setting(
		'autobenefits',
		'autobenefits_form_mode',
		array(
			// Only the two known modes are storable; anything else means the theme form.
			'sanitize_callback' => function ( $value ) {
				return 'hubspot' === $value ? 'hubspot' : 'theme';
			},
		)
	);
}
add_action( 'admin_init', 'autobenefits_register_settings' );

/**
 * [autobenefits_hubspot_form] - HubSpot's embedded form, for placing it somewhere
 * other than beside the theme form on the front page. Renders nothing while the IDs
 * are unset, rather than an empty box.
 */
function autobenefits_hubspot_form_shortcode() {
	$ids    = autobenefits_hubspot_ids();
	$portal = trim( (string) $ids['portal_id'] );
	$form   = trim( (string) $ids['form_id'] );
	$script = autobenefits_hubspot_embed_script();

	if ( '' === $portal || '' === $form || '' === $script ) {
		return '';
	}

	wp_enqueue_script( 'autobenefits-hubspot-shortcode', $script, array(), null, true );

	return sprintf(
		'<div class="hs-form-frame" data-region="%s" data-portal-id="%s" data-form-id="%s"></div>',
		esc_attr( $ids['region'] ),
		esc_attr( $portal ),
		esc_attr( $form )
	);
}
add_shortcode( 'autobenefits_hubspot_form', 'autobenefits_hubspot_form_shortcode' );

/**
 * The same HubSpot settings in Appearance > Customize.
 *
 * Settings -> Auto Benefits is the full screen, with the "in use now" summary; this
 * is here because that is where people look first, and because the Way Advantage
 * theme keeps its HubSpot settings in the Customizer. Both screens write the same
 * wp_options rows - 'type' => 'option' rather than 'theme_mod' - so there is one
 * source of truth and no chance of the two drifting.
 */
function autobenefits_customize_register( $wp_customize ) {
	$wp_customize->add_section(
		'autobenefits_hubspot',
		array(
			'title'       => 'Lead form (HubSpot)',
			'priority'    => 120,
			'description' => 'The same settings as Settings &rarr; Auto Benefits, which also shows which values are in use. Constants in wp-config.php override both.',
		)
	);

	$fields = array(
		'autobenefits_form_mode'         => array(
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
		'autobenefits_hubspot_portal_id' => array(
			'label'       => 'HubSpot portal ID',
			'description' => 'data-portal-id in the embed snippet. No default ships for this site.',
		),
		'autobenefits_hubspot_form_id'   => array(
			'label'       => 'HubSpot form GUID',
			'description' => 'data-form-id in the embed snippet.',
		),
		'autobenefits_hubspot_region'    => array(
			'label'       => 'HubSpot data region',
			'description' => 'data-region in the embed snippet - na1, na2 or eu1. Must match the portal. Defaults to na2.',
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
			'section'     => 'autobenefits_hubspot',
			'type'        => $field['type'] ?? 'text',
			'description' => $field['description'] ?? '',
		);
		if ( isset( $field['choices'] ) ) {
			$control['choices'] = $field['choices'];
		}
		$wp_customize->add_control( $id, $control );
	}
}
add_action( 'customize_register', 'autobenefits_customize_register' );

function autobenefits_settings_page() {
	?>
	<?php
	$ids       = autobenefits_hubspot_ids();
	$mode      = get_option( 'autobenefits_form_mode', 'theme' );
	$effective = autobenefits_form_mode();
	$script    = autobenefits_hubspot_embed_script();
	?>
	<div class="wrap">
		<h1>Auto Benefits</h1>
		<p>HubSpot settings for the &ldquo;Book a demo&rdquo; form. Constants in <code>wp-config.php</code> take precedence over these fields.</p>

		<?php if ( '' === trim( (string) $ids['portal_id'] ) || '' === trim( (string) $ids['form_id'] ) ) : ?>
			<div class="notice notice-warning">
				<p>
					No HubSpot form is connected yet, so the theme form is emailing leads to the partnerships team without forwarding them.
					Ask marketing for an Auto Benefits &ldquo;Book a demo&rdquo; form and paste its portal ID, form GUID and region below &mdash; all three are in the embed snippet HubSpot generates from the form&rsquo;s <em>Share</em> dialog.
				</p>
			</div>
		<?php elseif ( 'hubspot' === $mode && 'hubspot' !== $effective ) : ?>
			<div class="notice notice-error"><p>The HubSpot embed is selected but an ID is empty, so the front page is showing the theme form instead.</p></div>
		<?php endif; ?>

		<form method="post" action="options.php">
			<?php settings_fields( 'autobenefits' ); ?>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row">Form on the front page</th>
					<td>
						<fieldset>
							<label style="display:block;margin-bottom:6px">
								<input type="radio" name="autobenefits_form_mode" value="theme" <?php checked( 'theme', $mode ); ?>>
								<strong>Theme form</strong> &mdash; this theme&rsquo;s own form, posted through WordPress, which forwards it to HubSpot and emails the partnerships team. Nothing is lost if HubSpot rejects it.
							</label>
							<label style="display:block">
								<input type="radio" name="autobenefits_form_mode" value="hubspot" <?php checked( 'hubspot', $mode ); ?>>
								<strong>HubSpot embed</strong> &mdash; HubSpot&rsquo;s own form and script. Submissions go straight to HubSpot: no local copy, no email, and no rate limiting, so turn on spam protection for the form in HubSpot.
							</label>
						</fieldset>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="ab_portal">HubSpot Portal ID</label></th>
					<td>
						<input type="text" id="ab_portal" name="autobenefits_hubspot_portal_id" class="regular-text" value="<?php echo esc_attr( get_option( 'autobenefits_hubspot_portal_id', '' ) ); ?>">
						<p class="description">Used by both form types. <code>data-portal-id</code> in the embed snippet.</p>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="ab_form">HubSpot Form GUID</label></th>
					<td>
						<input type="text" id="ab_form" name="autobenefits_hubspot_form_id" class="regular-text" value="<?php echo esc_attr( get_option( 'autobenefits_hubspot_form_id', '' ) ); ?>">
						<p class="description"><code>data-form-id</code> in the embed snippet.</p>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="ab_region">HubSpot data region</label></th>
					<td>
						<input type="text" id="ab_region" name="autobenefits_hubspot_region" class="small-text" placeholder="na2" value="<?php echo esc_attr( get_option( 'autobenefits_hubspot_region', '' ) ); ?>">
						<p class="description">
							<code>na1</code>, <code>na2</code> or <code>eu1</code> &mdash; <code>data-region</code> in the embed snippet.
							It has to match the portal, or HubSpot rejects every submission. Defaults to <code>na2</code>, the region of the Way.com portal the sibling sites use.
						</p>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="ab_signup">Footer email sign-up form GUID</label></th>
					<td>
						<input type="text" id="ab_signup" name="autobenefits_hubspot_signup_form_id" class="regular-text" value="<?php echo esc_attr( get_option( 'autobenefits_hubspot_signup_form_id', AUTOBENEFITS_SIGNUP_FORM_ID ) ); ?>">
						<p class="description">
							The email sign-up in every page&rsquo;s footer (WB-1430), shared with Drive Assure and Way Advantage. Leave blank to hide it.
							It uses the portal and region above once a portal is set, and until then the Way.com portal (<code>244193529</code>, <code>na2</code>).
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
				<tr><td>Portal ID</td><td><code><?php echo esc_html( '' !== trim( (string) $ids['portal_id'] ) ? $ids['portal_id'] : 'not set' ); ?></code></td></tr>
				<tr><td>Form GUID</td><td><code><?php echo esc_html( '' !== trim( (string) $ids['form_id'] ) ? $ids['form_id'] : 'not set' ); ?></code></td></tr>
				<tr><td>Region</td><td><code><?php echo esc_html( $ids['region'] ); ?></code></td></tr>
				<tr><td>Submissions are sent to</td><td><code><?php echo esc_html( autobenefits_hubspot_host( 'api', 'hsforms.com' ) ); ?></code></td></tr>
				<tr><td>Embed script</td><td><code><?php echo esc_html( '' !== $script ? $script : 'not available until the portal ID is set' ); ?></code></td></tr>
				<?php $signup = autobenefits_signup_ids(); ?>
				<tr><td>Footer email sign-up</td><td><code><?php echo esc_html( '' !== $signup['form_id'] ? $signup['form_id'] . ' in portal ' . $signup['portal_id'] . ' (' . $signup['region'] . ')' : 'off' ); ?></code></td></tr>
			</tbody>
		</table>
		<p class="description">To place HubSpot&rsquo;s form on another page, use the <code>[autobenefits_hubspot_form]</code> shortcode.</p>
	</div>
	<?php
}

/**
 * One-time scaffold: create the Who it's for / Company / Legal pages and assign
 * their templates, plus a static front page. Runs on theme activation.
 */
function autobenefits_scaffold_pages() {
	$pages = array(
		'partners' => array( 'Who it\'s for', 'page-partners.php' ),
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

		if ( $id && ! is_wp_error( $id ) && $data[1] ) {
			update_post_meta( $id, '_wp_page_template', $data[1] );
		}
	}

	$home = get_page_by_path( 'home' );

	if ( $home ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $home->ID );
	}
}
add_action( 'after_switch_theme', 'autobenefits_scaffold_pages' );

/**
 * Google Tag Manager (WB-1307).
 *
 * The container ID resolves from a AUTOBENEFITS_GTM_ID constant in wp-config.php, then an
 * environment variable of the same name, then Appearance > Customize > Google Tag
 * Manager, then the built-in default (GTM-KJLNNH3J). A container ID is public - it is in
 * every page's source - so it is safe as a default. Set any of them to "none" to
 * switch GTM off without a deploy.
 *
 * Tags wait for consent: the cookie notice below sets Google Consent Mode v2
 * defaults (all denied) before this snippet, and the visitor's choice updates them.
 */
function autobenefits_gtm_id() {
	if ( defined( 'AUTOBENEFITS_GTM_ID' ) ) {
		$id = (string) constant( 'AUTOBENEFITS_GTM_ID' );
	} elseif ( is_string( getenv( 'AUTOBENEFITS_GTM_ID' ) ) ) {
		$id = (string) getenv( 'AUTOBENEFITS_GTM_ID' );
	} else {
		$id = (string) get_option( 'autobenefits_gtm_id', 'GTM-KJLNNH3J' );
	}
	$id = strtoupper( trim( $id ) );
	return preg_match( '/^GTM-[A-Z0-9]{4,12}$/', $id ) ? $id : '';
}

/** GTM's head snippet, as high in <head> as WordPress allows. */
function autobenefits_gtm_head() {
	$id = autobenefits_gtm_id();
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
add_action( 'wp_head', 'autobenefits_gtm_head', 1 );

/** GTM's noscript fallback, immediately after the opening <body> tag (only without the cookie notice). */
function autobenefits_gtm_body() {
	$id = autobenefits_gtm_id();
	// Visitors without JavaScript cannot use the cookie notice, so they can never
	// consent: while the notice is on, the noscript fallback is left out.
	if ( ! $id || autobenefits_consent_on() ) {
		return;
	}
	printf(
		'<!-- Google Tag Manager (noscript) --><noscript><iframe src="%s" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript><!-- End Google Tag Manager (noscript) -->' . "\n",
		esc_url( 'https://www.googletagmanager.com/ns.html?id=' . $id )
	);
}
add_action( 'wp_body_open', 'autobenefits_gtm_body', 1 );

/** The container ID in Appearance > Customize. Stored as an option, like the HubSpot IDs. */
function autobenefits_gtm_customize_register( $wp_customize ) {
	$wp_customize->add_section(
		'autobenefits_gtm',
		array(
			'title'       => 'Google Tag Manager',
			'priority'    => 121,
			'description' => 'A AUTOBENEFITS_GTM_ID constant in wp-config.php or environment variable overrides this.',
		)
	);
	$wp_customize->add_setting(
		'autobenefits_gtm_id',
		array(
			'type'              => 'option',
			'capability'        => 'manage_options',
			'default'           => 'GTM-KJLNNH3J',
			'sanitize_callback' => 'sanitize_text_field',
			'transport'         => 'refresh',
		)
	);
	$wp_customize->add_control(
		'autobenefits_gtm_id',
		array(
			'label'       => 'Container ID',
			'section'     => 'autobenefits_gtm',
			'type'        => 'text',
			'description' => 'e.g. GTM-KJLNNH3J (autobenefits.com). Type "none" to switch GTM off.',
		)
	);
}
add_action( 'customize_register', 'autobenefits_gtm_customize_register' );

/**
 * Cookie notice + Google Consent Mode v2 (WB-1307).
 *
 * GTM (above) loads on every page. In opt-in regions (autobenefits_consent_opt_in_regions()) every
 * consent signal starts denied until the visitor accepts; elsewhere it starts granted
 * until the visitor rejects (WB-1317). Non-Google tags must be given a consent check in GTM. Analytics and Advertising are the two
 * choices; essential and functional storage are always on. The browser's Global
 * Privacy Control keeps advertising denied whatever is chosen. The choice lives in
 * localStorage (autobenefits_cookie_consent) for a year, then the notice asks again.
 *
 * All wording is in Appearance > Customize > Cookie notice.
 */
function autobenefits_consent_defaults() {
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
function autobenefits_consent_text_wb1317() {
	if ( get_option( 'autobenefits_consent_text_wb1317' ) ) {
		return;
	}
	$old = 'We use cookies to run this site and, with your permission, to understand how it is used and to measure our advertising. You can change your choice at any time from "Cookie preferences" in the footer.';
	if ( get_option( 'autobenefits_consent_text' ) === $old ) {
		$defaults = autobenefits_consent_defaults();
		update_option( 'autobenefits_consent_text', $defaults['text'] );
	}
	update_option( 'autobenefits_consent_text_wb1317', gmdate( 'c' ), false );
}
add_action( 'init', 'autobenefits_consent_text_wb1317', 46 );

/** One notice setting: the Customizer value, else the default above. */
function autobenefits_consent_opt( $key ) {
	$defaults = autobenefits_consent_defaults();
	$value    = get_option( 'autobenefits_consent_' . $key, $defaults[ $key ] ?? '' );
	return is_string( $value ) ? trim( $value ) : $value;
}

function autobenefits_consent_on() {
	return (bool) autobenefits_consent_opt( 'enabled' );
}

/**
 * Regions where Consent Mode starts denied until the visitor accepts (WB-1317): the EEA,
 * the UK and Switzerland - opt-in privacy laws. Everywhere else (India included, by
 * decision on WB-1317) the defaults start
 * granted and the notice is how a visitor turns them off; Global Privacy Control still keeps
 * advertising off. ISO 3166-1 alpha-2 codes (Google also accepts "US-CA"-style subdivisions).
 * The list is Legal's call: change it here, or filter it with autobenefits_consent_opt_in_regions.
 */
function autobenefits_consent_opt_in_regions() {
	$regions = array(
		// EEA (EU 27 + Iceland, Liechtenstein, Norway).
		'AT', 'BE', 'BG', 'HR', 'CY', 'CZ', 'DK', 'EE', 'FI', 'FR', 'DE', 'GR', 'HU', 'IE', 'IT',
		'LV', 'LT', 'LU', 'MT', 'NL', 'PL', 'PT', 'RO', 'SK', 'SI', 'ES', 'SE', 'IS', 'LI', 'NO',
		// UK, Switzerland.
		'GB', 'CH',
	);
	return array_values( array_filter( array_map( 'strtoupper', (array) apply_filters( 'autobenefits_consent_opt_in_regions', $regions ) ) ) );
}

/** Consent defaults, before GTM (priority 0 < GTM's 1). Applies a saved choice straight away. */
function autobenefits_consent_head() {
	if ( ! autobenefits_consent_on() || ! autobenefits_gtm_id() ) {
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
	var optIn = <?php echo wp_json_encode( autobenefits_consent_opt_in_regions() ); ?>;
	if (optIn.length) { gtag('consent', 'default', defaults(null, optIn)); }
	gtag('consent', 'default', defaults({ analytics: true, advertising: true }));
	try {
		var saved = JSON.parse(localStorage.getItem('autobenefits_cookie_consent') || 'null');
		if (saved && saved.ts && Date.now() - saved.ts < 31536000000) { gtag('consent', 'update', toConsent(saved)); }
	} catch (e) {}
	window.autobenefits_toConsent = toConsent;
})();
</script>
	<?php
}
add_action( 'wp_head', 'autobenefits_consent_head', 0 );

/** The notice and the preferences dialog. Hidden until js/cookie-consent.js decides to show them. */
function autobenefits_consent_markup() {
	if ( ! autobenefits_consent_on() ) {
		return;
	}
	?>
<style>
.ccn-bar{position:fixed;left:16px;right:16px;bottom:16px;z-index:9999;max-width:960px;margin:0 auto;display:flex;flex-wrap:wrap;align-items:center;gap:16px 24px;padding:20px 24px;background:#101223;color:#fff;border-radius:12px;box-shadow:0 12px 32px -8px rgba(0,0,0,.35);font:14px/1.55 'Inter',system-ui,sans-serif}
.ccn-bar[hidden],.ccn-modal[hidden]{display:none}
.ccn-bar p{flex:1 1 360px;margin:0;color:rgba(255,255,255,.86)}
.ccn-actions{display:flex;flex-wrap:wrap;gap:10px}
.ccn-btn{min-height:44px;padding:0 18px;border-radius:8px;border:1px solid transparent;font:600 14px 'Inter',system-ui,sans-serif;cursor:pointer}
.ccn-btn--primary{background:#0CF0BB;color:#101223}
.ccn-btn--ghost{background:transparent;color:#fff;border-color:rgba(255,255,255,.4)}
.ccn-btn:focus-visible,.ccn-link:focus-visible{outline:2px solid #0CF0BB;outline-offset:2px}
.ccn-modal{position:fixed;inset:0;z-index:10000;display:flex;align-items:center;justify-content:center;padding:16px;background:rgba(0,0,0,.5);font:14px/1.55 'Inter',system-ui,sans-serif}
.ccn-panel{width:100%;max-width:520px;max-height:90vh;overflow:auto;padding:28px;background:#fff;color:#1F2133;border-radius:14px}
.ccn-panel h2{margin:0 0 16px;font-size:20px}
.ccn-row{display:flex;gap:12px;align-items:flex-start;padding:14px 0;border-top:1px solid #E7E5EE}
.ccn-row input{width:20px;height:20px;margin-top:2px;flex:none;accent-color:#101223}
.ccn-panel .ccn-actions{margin-top:20px;justify-content:flex-end}
.ccn-panel .ccn-btn--ghost{color:#1F2133;border-color:#C9C7D1}
.ccn-link{padding:0;border:0;background:none;font:inherit;color:inherit;cursor:pointer;text-decoration:underline}
</style>
<div class="ccn-bar" data-ccn-bar hidden role="region" aria-label="<?php echo esc_attr( autobenefits_consent_opt( 'title' ) ); ?>">
	<p><?php echo esc_html( autobenefits_consent_opt( 'text' ) ); ?></p>
	<div class="ccn-actions">
		<button type="button" class="ccn-btn ccn-btn--ghost" data-ccn-open><?php echo esc_html( autobenefits_consent_opt( 'manage' ) ); ?></button>
		<button type="button" class="ccn-btn ccn-btn--ghost" data-ccn-reject><?php echo esc_html( autobenefits_consent_opt( 'reject' ) ); ?></button>
		<button type="button" class="ccn-btn ccn-btn--primary" data-ccn-accept><?php echo esc_html( autobenefits_consent_opt( 'accept' ) ); ?></button>
	</div>
</div>
<div class="ccn-modal" data-ccn-modal hidden>
	<div class="ccn-panel" role="dialog" aria-modal="true" aria-labelledby="ccn-title">
		<h2 id="ccn-title"><?php echo esc_html( autobenefits_consent_opt( 'title' ) ); ?></h2>
		<label class="ccn-row"><input type="checkbox" checked disabled><span><?php echo esc_html( autobenefits_consent_opt( 'essential' ) ); ?></span></label>
		<label class="ccn-row"><input type="checkbox" data-ccn-cat="analytics"><span><?php echo esc_html( autobenefits_consent_opt( 'analytics' ) ); ?></span></label>
		<label class="ccn-row"><input type="checkbox" data-ccn-cat="advertising"><span><?php echo esc_html( autobenefits_consent_opt( 'advertising' ) ); ?></span></label>
		<div class="ccn-actions">
			<button type="button" class="ccn-btn ccn-btn--ghost" data-ccn-reject><?php echo esc_html( autobenefits_consent_opt( 'reject' ) ); ?></button>
			<button type="button" class="ccn-btn ccn-btn--primary" data-ccn-save><?php echo esc_html( autobenefits_consent_opt( 'save' ) ); ?></button>
		</div>
	</div>
</div>
	<?php
}
add_action( 'wp_footer', 'autobenefits_consent_markup', 5 );

/** The "Cookie preferences" footer link. Templates call this in their footer's bottom row. */
function autobenefits_cookie_prefs_link( $style = '' ) {
	if ( ! autobenefits_consent_on() ) {
		return;
	}
	printf(
		'<button type="button" class="ccn-link" data-ccn-open style="%s">%s</button>',
		esc_attr( $style ),
		esc_html( autobenefits_consent_opt( 'footer_link' ) )
	);
}

function autobenefits_consent_assets() {
	if ( ! autobenefits_consent_on() ) {
		return;
	}
	wp_enqueue_script( 'autobenefits-cookie-consent', get_template_directory_uri() . '/js/cookie-consent.js', array(), AUTOBENEFITS_VERSION, true );
	wp_localize_script( 'autobenefits-cookie-consent', 'CCN_CONFIG', array( 'key' => 'autobenefits_cookie_consent' ) );
}
add_action( 'wp_enqueue_scripts', 'autobenefits_consent_assets' );

/** Appearance > Customize > Cookie notice. Options, like the HubSpot and GTM settings. */
function autobenefits_consent_customize_register( $wp_customize ) {
	$wp_customize->add_section(
		'autobenefits_consent',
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
	foreach ( autobenefits_consent_defaults() as $key => $default ) {
		$id       = 'autobenefits_consent_' . $key;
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
				'section' => 'autobenefits_consent',
				'type'    => $checkbox ? 'checkbox' : ( in_array( $key, array( 'text', 'essential', 'analytics', 'advertising' ), true ) ? 'textarea' : 'text' ),
			)
		);
	}
}
add_action( 'customize_register', 'autobenefits_consent_customize_register' );
