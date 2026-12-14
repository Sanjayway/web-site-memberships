<?php
/**
 * Footer email sign-up (WB-1430): the top row of the footer on every page - heading and
 * text on the left, the form on the right, a rule under it.
 *
 * The form follows the Lead form type (Appearance > Customize > Lead form):
 *
 *  theme   - the theme's own email field. It posts to WordPress (wa_signup in inc/setup.php),
 *            which forwards the address to the HubSpot sign-up form server-side.
 *  hubspot - HubSpot's own embed: the hs-form-frame div and its three data attributes are
 *            HubSpot's generated snippet, and theme.js fetches their script once the footer
 *            comes close to the viewport. That block starts hidden, so a visitor without
 *            JavaScript, or with HubSpot's host blocked, never sees an empty box.
 */
if ( ! wa_signup_enabled() ) {
	return;
}

$title = wa_opt( 'wa_footer_signup_title', wa_signup_default( 'wa_footer_signup_title' ) );
$text  = wa_opt( 'wa_footer_signup_text', wa_signup_default( 'wa_footer_signup_text' ) );
?>
<div class="wft-updates">
	<div class="wft-updates__copy">
		<?php
		if ( $title ) {
			printf( '<h2 class="wft-updates__title">%s</h2>', esc_html( $title ) );
		}
		if ( $text ) {
			printf( '<p class="wft-updates__text">%s</p>', esc_html( $text ) );
		}
		?>
	</div>

	<?php if ( wa_signup_native() ) : ?>
		<form class="wft-form" data-wa-signup-native>
			<label class="wft-form-label" for="wft-email"><?php echo esc_html( wa_opt( 'wa_footer_signup_label', wa_signup_default( 'wa_footer_signup_label' ) ) ); ?><span class="wft-req" aria-hidden="true">*</span></label>
			<input class="wft-input" id="wft-email" type="email" name="email" required autocomplete="email"
				placeholder="<?php echo esc_attr( wa_opt( 'wa_footer_signup_placeholder', wa_signup_default( 'wa_footer_signup_placeholder' ) ) ); ?>">
			<button class="wft-btn" type="submit"><?php echo esc_html( wa_opt( 'wa_footer_signup_button', wa_signup_default( 'wa_footer_signup_button' ) ) ); ?></button>
			<p class="wft-status" data-wa-form-status role="status" hidden></p>
			<input type="hidden" data-wa-success-message value="<?php echo esc_attr( wa_opt( 'wa_footer_signup_success', wa_signup_default( 'wa_footer_signup_success' ) ) ); ?>">
		</form>
	<?php else : ?>
		<div class="wft-form wft-form--hubspot" data-wa-signup hidden>
			<div class="wa-form wa-form--hubspot wft-embed">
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
	<?php endif; ?>
</div>
<hr class="wft-rule">
