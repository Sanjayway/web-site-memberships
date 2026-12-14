<?php
/**
 * Footer email sign-up (WB-1430), on every page above the copyright row.
 *
 * HubSpot's own form, embedded the way the contact section's HubSpot option is: the
 * hs-form-frame div and its three data attributes are HubSpot's generated snippet, with
 * the theme's classes and hook attributes alongside, and theme.js fetches their script
 * once the footer comes close to the viewport. The block starts hidden, so a visitor
 * without JavaScript, or with HubSpot's host blocked, never sees an empty card.
 */
if ( ! wa_signup_enabled() ) {
	return;
}

$title = wa_opt( 'wa_footer_signup_title', wa_signup_default( 'wa_footer_signup_title' ) );
$text  = wa_opt( 'wa_footer_signup_text', wa_signup_default( 'wa_footer_signup_text' ) );
?>
<div class="wa-footer__signup" data-wa-signup hidden>
	<div class="wa-footer__signup-copy">
		<?php
		if ( $title ) {
			printf( '<div class="wa-footer__col-title">%s</div>', esc_html( $title ) );
		}
		if ( $text ) {
			printf( '<p class="wa-footer__blurb">%s</p>', esc_html( $text ) );
		}
		?>
	</div>
	<div class="wa-form wa-form--hubspot wa-footer__signup-form">
		<?php
		printf(
			'<div class="hs-form-frame" data-wa-signup-form data-region="%s" data-portal-id="%s" data-form-id="%s"></div>',
			esc_attr( wa_hubspot_setting( 'region' ) ),
			esc_attr( wa_hubspot_setting( 'portal_id' ) ),
			esc_attr( wa_hubspot_setting( 'signup_form_id' ) )
		);
		// Same gate as the contact form: no HubSpot script before analytics consent.
		if ( wa_opt( 'wa_hubspot_consent_gate' ) ) {
			printf(
				'<p class="wa-form__gate" data-wa-signup-gate hidden>%s <button type="button" class="wa-form__gate-btn" data-wa-signup-load>%s</button></p>',
				esc_html__( 'This form is hosted by HubSpot and sets cookies.', 'wayadvantage' ),
				esc_html__( 'Load it', 'wayadvantage' )
			);
		}
		?>
	</div>
</div>
