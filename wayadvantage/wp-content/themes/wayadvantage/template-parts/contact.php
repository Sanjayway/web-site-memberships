<?php
/**
 * Contact section. Appearance > Customize > Lead form picks one of three forms:
 *
 *  theme     - this file's markup, posted to admin-ajax, forwarded to HubSpot server-side.
 *  hubspot   - HubSpot's own embed, rendered by their script from the portal/form GUID.
 *  shortcode - a form from a plugin.
 *
 * The theme form is also the fallback: it renders whenever the HubSpot embed cannot
 * (no IDs, or consent withheld), so the section is never a hole in the page.
 */
$home   = get_the_ID();
$points = wa_rows( 'wa_contact_points', $home );
$types  = wa_rows( 'wa_form_biz_types', $home );

$mode      = wa_form_mode();
$hubspot   = 'hubspot' === $mode;
$shortcode = 'shortcode' === $mode ? trim( (string) get_theme_mod( 'wa_form_shortcode', '' ) ) : '';
// With the gate on, the embed appears only once consent exists, so the theme form has to
// be in the markup for the front end to swap out. Without it, nothing else is needed.
$theme_form = 'theme' === $mode || ( $hubspot && wa_opt( 'wa_hubspot_consent_gate' ) );
?>
<section class="wa-section wa-section--dark wa-talk" id="talk">
	<div class="wa-container wa-contact">
		<div class="wa-contact__copy">
			<?php
			$heading = wa_field( 'wa_contact_heading', $home );
			if ( $heading ) {
				printf( '<h2 class="wa-section__title">%s</h2>', esc_html( $heading ) );
			}
			$body = wa_field( 'wa_contact_body', $home );
			if ( $body ) {
				printf( '<p class="wa-section__body">%s</p>', esc_html( $body ) );
			}

			if ( $points ) :
				?>
				<ul class="wa-contact__points">
					<?php foreach ( $points as $point ) : ?>
						<li><?php echo wa_icon( 'check', 17 ); ?><?php echo esc_html( $point['text'] ?? '' ); ?></li>
					<?php endforeach; ?>
				</ul>
				<?php
			endif;

			// Phone and email row under the bullets (design). Not part of any form.
			$phone = wa_field( 'wa_contact_phone', $home );
			$email = wa_opt( 'wa_contact_email' );
			if ( $phone || $email ) :
				?>
				<div class="wa-contact__meta">
					<?php if ( $phone ) : ?>
						<a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $phone ) ); ?>"><?php echo wa_icon( 'phone', 16 ); ?><?php echo esc_html( $phone ); ?></a>
					<?php endif; ?>
					<?php if ( $email ) : ?>
						<a href="mailto:<?php echo esc_attr( $email ); ?>"><?php echo wa_icon( 'mail', 16 ); ?><?php echo esc_html( $email ); ?></a>
					<?php endif; ?>
				</div>
				<?php
			endif;
			?>
		</div>

		<?php
		if ( $hubspot ) {
			/**
			 * hs-form-frame and the three data attributes are what HubSpot's embed script
			 * looks for - this is their generated snippet, with the theme's own classes and
			 * hook attribute alongside. theme.js loads the script that fills it.
			 */
			printf(
				'<div class="wa-form wa-form--hubspot hs-form-frame" data-wa-hubspot-form data-region="%s" data-portal-id="%s" data-form-id="%s"%s></div>',
				esc_attr( wa_hubspot_setting( 'region' ) ),
				esc_attr( wa_hubspot_setting( 'portal_id' ) ),
				esc_attr( wa_hubspot_setting( 'form_id' ) ),
				$theme_form ? ' hidden' : ''
			);
			if ( $theme_form ) {
				printf(
					'<p class="wa-form__gate" data-wa-hubspot-gate hidden>%s <button type="button" class="wa-form__gate-btn" data-wa-hubspot-load>%s</button></p>',
					esc_html__( 'This form is hosted by HubSpot and sets cookies.', 'wayadvantage' ),
					esc_html__( 'Load it', 'wayadvantage' )
				);
			}
		}

		if ( $shortcode ) {
			printf( '<div class="wa-form wa-form--shortcode">%s</div>', do_shortcode( $shortcode ) );
		}

		if ( $theme_form ) :
		?>
		<form class="wa-form" data-wa-lead-form>
			<?php
			$form_heading = wa_field( 'wa_form_heading', $home );
			if ( $form_heading ) {
				printf( '<h3 class="wa-form__title">%s</h3>', esc_html( $form_heading ) );
			}
			?>
			<div class="wa-form__grid">
				<label class="wa-field">
					<span><?php esc_html_e( 'Full name', 'wayadvantage' ); ?></span>
					<input type="text" name="name" required autocomplete="name">
				</label>
				<label class="wa-field">
					<span><?php esc_html_e( 'Company', 'wayadvantage' ); ?></span>
					<input type="text" name="company" required autocomplete="organization">
				</label>
				<label class="wa-field">
					<span><?php esc_html_e( 'Work email', 'wayadvantage' ); ?></span>
					<input type="email" name="email" required autocomplete="email">
				</label>
				<label class="wa-field">
					<span><?php esc_html_e( 'Phone', 'wayadvantage' ); ?></span>
					<input type="tel" name="phone" autocomplete="tel">
				</label>
			</div>

			<?php if ( $types ) : ?>
				<fieldset class="wa-form__types">
					<legend><?php esc_html_e( 'Business type', 'wayadvantage' ); ?></legend>
					<div class="wa-form__chips">
						<?php foreach ( $types as $i => $type ) : ?>
							<label class="wa-form__chip">
								<input type="radio" name="biz" value="<?php echo esc_attr( $type['text'] ?? '' ); ?>" <?php checked( 0, $i ); ?>>
								<span><?php echo esc_html( $type['text'] ?? '' ); ?></span>
							</label>
						<?php endforeach; ?>
					</div>
				</fieldset>
			<?php endif; ?>

			<label class="wa-field">
				<span><?php esc_html_e( 'What are you looking to launch?', 'wayadvantage' ); ?></span>
				<textarea name="notes" rows="3"></textarea>
			</label>

			<?php
			$cta = wa_field( 'wa_form_cta', $home );
			printf(
				'<button type="submit" class="wa-btn wa-btn--aqua wa-btn--block">%s</button>',
				esc_html( $cta ? $cta : __( 'Send', 'wayadvantage' ) )
			);
			?>

			<p class="wa-form__status" data-wa-form-status role="status" hidden></p>
			<?php
			$footnote = wa_field( 'wa_form_footnote', $home );
			if ( $footnote ) {
				printf( '<p class="wa-form__foot">%s</p>', esc_html( $footnote ) );
			}
			?>
			<input type="hidden" data-wa-success-message value="<?php echo esc_attr( wa_field( 'wa_form_success', $home, __( 'Thanks - we will be in touch.', 'wayadvantage' ) ) ); ?>">
		</form>
		<?php endif; ?>
	</div>
</section>
