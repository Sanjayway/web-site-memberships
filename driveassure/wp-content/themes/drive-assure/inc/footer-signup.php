<?php
/**
 * Footer email sign-up (WB-1430, ITENG-228).
 *
 * HubSpot's email sign-up form, in every page's footer, embedded the way the "Book a
 * demo" form's HubSpot option is: template-parts/footer-signup.php renders the
 * hs-form-frame div from HubSpot's snippet, and js/footer-signup.js fetches their script
 * once the footer is near the viewport. The form is in the Way.com portal and is Drive
 * Assure's own (ITENG-228); until then it was a form shared with Auto Benefits and
 * Way Advantage (5342fa91-5626-483f-9582-935882c69820).
 *
 * @package drive-assure
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Drive Assure's email sign-up form in HubSpot (portal 244193529, region na2).
 *
 * Only the default: a value saved in Settings -> Drive Assure wins over it, and that
 * page saves whatever its field shows, so saving it before this form existed stored the
 * old shared form's GUID. Check the field after deploying a change here.
 */
define( 'DRIVE_ASSURE_SIGNUP_FORM_ID', 'b2c7868e-1331-43aa-b977-1409f8996bbb' );

/**
 * The sign-up's portal, form and region.
 *
 * The form is a DRIVE_ASSURE_HUBSPOT_SIGNUP_FORM_ID constant, then Settings ->
 * Drive Assure, then the form above; clearing the setting takes the sign-up off every
 * page. The portal and region are the demo form's (244193529 and na2 out of the box),
 * and the Way.com portal the form is in if that portal setting is ever saved blank.
 */
function drive_assure_signup_ids() {
	$ids    = drive_assure_hubspot_ids();
	$portal = trim( (string) $ids['portal_id'] );
	$form   = defined( 'DRIVE_ASSURE_HUBSPOT_SIGNUP_FORM_ID' )
		? DRIVE_ASSURE_HUBSPOT_SIGNUP_FORM_ID
		: get_option( 'drive_assure_hubspot_signup_form_id', DRIVE_ASSURE_SIGNUP_FORM_ID );

	return array(
		'portal_id' => '' !== $portal ? $portal : '244193529',
		'form_id'   => trim( (string) $form ),
		'region'    => '' !== $portal ? (string) $ids['region'] : 'na2',
	);
}

/**
 * HubSpot's per-portal embed script for the sign-up, or '' while the sign-up is off.
 * With the demo form's portal set, this is the same URL as drive_assure_hubspot_embed_script(),
 * so the two forms share one copy of the script.
 */
function drive_assure_signup_script() {
	$ids = drive_assure_signup_ids();
	if ( '' === $ids['form_id'] ) {
		return '';
	}

	$region = preg_replace( '/[^a-z0-9]/', '', strtolower( $ids['region'] ) );
	$host   = ( '' === $region || 'na1' === $region ) ? 'js' : 'js-' . $region;

	return 'https://' . $host . '.hsforms.net/forms/embed/' . rawurlencode( $ids['portal_id'] ) . '.js';
}

/** After drive_assure_assets(), so the demo form's embed adds HubSpot's script first. */
function drive_assure_signup_assets() {
	$script = drive_assure_signup_script();
	if ( '' === $script ) {
		return;
	}

	wp_enqueue_script(
		'drive-assure-signup',
		get_template_directory_uri() . '/js/footer-signup.js',
		array(),
		DRIVE_ASSURE_VERSION,
		true
	);
	wp_localize_script( 'drive-assure-signup', 'DriveAssureSignup', array( 'script' => $script ) );
}
add_action( 'wp_enqueue_scripts', 'drive_assure_signup_assets', 30 );

function drive_assure_signup_register_setting() {
	register_setting( 'drive_assure', 'drive_assure_hubspot_signup_form_id', array( 'sanitize_callback' => 'sanitize_text_field' ) );
}
add_action( 'admin_init', 'drive_assure_signup_register_setting' );

/** The same setting in Appearance > Customize, in the theme's HubSpot section. */
function drive_assure_signup_customize_register( $wp_customize ) {
	$wp_customize->add_setting(
		'drive_assure_hubspot_signup_form_id',
		array(
			// Option, not theme_mod: Settings -> Drive Assure reads this same row.
			'type'              => 'option',
			'capability'        => 'manage_options',
			'default'           => DRIVE_ASSURE_SIGNUP_FORM_ID,
			'sanitize_callback' => 'sanitize_text_field',
			'transport'         => 'refresh',
		)
	);
	$wp_customize->add_control(
		'drive_assure_hubspot_signup_form_id',
		array(
			'label'       => 'Footer email sign-up: HubSpot form GUID',
			'section'     => 'drive_assure_hubspot',
			'type'        => 'text',
			'description' => 'The sign-up form in every page\'s footer. Leave blank to hide the sign-up.',
		)
	);
}
add_action( 'customize_register', 'drive_assure_signup_customize_register', 20 );
