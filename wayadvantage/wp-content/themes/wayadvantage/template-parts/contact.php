<?php
/**
 * Contact section (reskin, Dec 2026 Figma). Left: heading, intro, the "connect with our team
 * to" list, and the email / phone tiles. Right: a white card with the form heading and intro,
 * then the form Appearance > Customize > Lead form picks:
 *
 *  theme     - this file's markup, posted to admin-ajax, forwarded to HubSpot server-side.
 *  hubspot   - HubSpot's own embed, rendered by their script from the portal/form GUID.
 *  shortcode - a form from a plugin.
 *
 * The theme form is also the fallback: it renders whenever the HubSpot embed cannot
 * (no IDs, or consent withheld), so the section is never a hole in the page.
 * Every label and placeholder is a Home page field; the defaults below only cover a fresh install.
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

/** A form label (with its required mark) and the field's placeholder, from the Home page. */
$label = static function ( $key, $default ) use ( $home ) {
	return esc_html( wa_field( 'wa_form_label_' . $key, $home, $default ) ) . '<span class="wtg-req" aria-hidden="true">*</span>';
};
$hint = static function ( $key, $default ) use ( $home ) {
	return esc_attr( wa_field( 'wa_form_hint_' . $key, $home, $default ) );
};
$states = array_filter( array_map( 'trim', preg_split( '/\R/', (string) wa_field( 'wa_form_states', $home, implode( "\n", wa_us_states() ) ) ) ) );
?>
<section class="wtg" id="talk">
	<div class="wtg-inner">
		<div class="wtg-copy">
			<?php
			$heading = wa_field( 'wa_contact_heading', $home );
			if ( $heading ) {
				printf( '<h2 class="wtg-title">%s</h2>', esc_html( $heading ) );
			}
			$body = wa_field( 'wa_contact_body', $home );
			if ( $body ) {
				printf( '<p class="wtg-body">%s</p>', esc_html( $body ) );
			}

			if ( $points ) :
				$points_intro = wa_field( 'wa_contact_points_intro', $home );
				?>
				<div class="wtg-points">
					<?php echo $points_intro ? '<p class="wtg-points__intro">' . esc_html( $points_intro ) . '</p>' : ''; ?>
					<ul>
						<?php foreach ( $points as $point ) : ?>
							<li><span class="wtg-tick" aria-hidden="true"><?php echo wa_icon( 'check', 10 ); ?></span><span><?php echo esc_html( $point['text'] ?? '' ); ?></span></li>
						<?php endforeach; ?>
					</ul>
				</div>
				<?php
			endif;

			// Email and phone tiles (design). Not part of any form.
			$phone = wa_field( 'wa_contact_phone', $home );
			$email = wa_opt( 'wa_contact_email' );
			if ( $phone || $email ) :
				?>
				<div class="wtg-methods">
					<?php if ( $email ) : ?>
						<a class="wtg-method" href="mailto:<?php echo esc_attr( $email ); ?>">
							<span class="wtg-method__icon" aria-hidden="true"><?php echo wa_icon( 'mail', 24 ); ?></span>
							<span><strong><?php echo esc_html( wa_field( 'wa_contact_email_label', $home, __( 'Email', 'wayadvantage' ) ) ); ?></strong><span><?php echo esc_html( $email ); ?></span></span>
						</a>
					<?php endif; ?>
					<?php if ( $phone ) : ?>
						<a class="wtg-method" href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $phone ) ); ?>">
							<span class="wtg-method__icon" aria-hidden="true"><?php echo wa_icon( 'phone', 24 ); ?></span>
							<span><strong><?php echo esc_html( wa_field( 'wa_contact_phone_label', $home, __( 'Phone', 'wayadvantage' ) ) ); ?></strong><span><?php echo esc_html( $phone ); ?></span></span>
						</a>
					<?php endif; ?>
				</div>
				<?php
			endif;
			?>
		</div>

		<div class="wtg-card">
			<?php
			// HubSpot's embed brings its own heading and intro, so ours would repeat them.
			$own_copy     = ! $hubspot || $theme_form;
			$form_heading = $own_copy ? wa_field( 'wa_form_heading', $home ) : '';
			if ( $form_heading ) {
				printf( '<h3 class="wtg-card__title">%s</h3>', esc_html( $form_heading ) );
			}
			$form_intro = $own_copy ? wa_field( 'wa_form_intro', $home ) : '';
			if ( $form_intro ) {
				printf( '<p class="wtg-card__intro">%s</p>', esc_html( $form_intro ) );
			}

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
				$select_icon = wa_icon( 'chevron-down', 20 );
				?>
				<form class="wa-form wtg-form" data-wa-lead-form>
					<div class="wtg-row">
						<label class="wtg-field">
							<span class="wtg-label"><?php echo $label( 'first', __( 'First name', 'wayadvantage' ) ); ?></span>
							<input class="wtg-input" type="text" name="first_name" required autocomplete="given-name" placeholder="<?php echo $hint( 'first', __( 'First Name', 'wayadvantage' ) ); ?>">
						</label>
						<label class="wtg-field">
							<span class="wtg-label"><?php echo $label( 'last', __( 'Last name', 'wayadvantage' ) ); ?></span>
							<input class="wtg-input" type="text" name="last_name" required autocomplete="family-name" placeholder="<?php echo $hint( 'last', __( 'Last Name', 'wayadvantage' ) ); ?>">
						</label>
					</div>
					<label class="wtg-field">
						<span class="wtg-label"><?php echo $label( 'company', __( 'Company name', 'wayadvantage' ) ); ?></span>
						<input class="wtg-input" type="text" name="company" required autocomplete="organization" placeholder="<?php echo $hint( 'company', __( 'Company Name', 'wayadvantage' ) ); ?>">
					</label>
					<div class="wtg-row">
						<label class="wtg-field">
							<span class="wtg-label"><?php echo $label( 'email', __( 'Work Email', 'wayadvantage' ) ); ?></span>
							<input class="wtg-input" type="email" name="email" required autocomplete="email" placeholder="<?php echo $hint( 'email', __( 'example@company.com', 'wayadvantage' ) ); ?>">
						</label>
						<label class="wtg-field">
							<span class="wtg-label"><?php echo $label( 'phone', __( 'Phone number', 'wayadvantage' ) ); ?></span>
							<span class="wtg-input wtg-input--phone">
								<span class="wtg-input__code" aria-hidden="true"><?php echo esc_html( wa_field( 'wa_form_phone_code', $home, '+1' ) ); ?><?php echo wa_icon( 'chevron-down', 20 ); ?></span>
								<input type="tel" name="phone" required autocomplete="tel-national" placeholder="<?php echo $hint( 'phone', __( '(555) 112-5635', 'wayadvantage' ) ); ?>">
							</span>
						</label>
					</div>
					<?php if ( $types ) : ?>
						<label class="wtg-field">
							<span class="wtg-label"><?php echo $label( 'biz', __( 'Which best describes you?', 'wayadvantage' ) ); ?></span>
							<span class="wtg-select">
								<select class="wtg-input" name="biz" required>
									<option value="" disabled selected><?php echo $hint( 'biz', __( 'Select', 'wayadvantage' ) ); ?></option>
									<?php foreach ( $types as $type ) : ?>
										<option value="<?php echo esc_attr( $type['text'] ?? '' ); ?>"><?php echo esc_html( $type['text'] ?? '' ); ?></option>
									<?php endforeach; ?>
								</select>
								<?php echo $select_icon; ?>
							</span>
						</label>
					<?php endif; ?>
					<?php if ( $states ) : ?>
						<label class="wtg-field">
							<span class="wtg-label"><?php echo $label( 'state', __( 'Your State', 'wayadvantage' ) ); ?></span>
							<span class="wtg-select">
								<select class="wtg-input" name="state" required autocomplete="address-level1">
									<option value="" disabled selected><?php echo $hint( 'state', __( 'Select', 'wayadvantage' ) ); ?></option>
									<?php foreach ( $states as $state ) : ?>
										<option value="<?php echo esc_attr( $state ); ?>"><?php echo esc_html( $state ); ?></option>
									<?php endforeach; ?>
								</select>
								<?php echo $select_icon; ?>
							</span>
						</label>
					<?php endif; ?>

					<?php
					$footnote = wa_field( 'wa_form_footnote', $home );
					if ( $footnote ) {
						printf( '<p class="wtg-note">%s</p>', esc_html( $footnote ) );
					}
					$cta = wa_field( 'wa_form_cta', $home );
					printf(
						'<button type="submit" class="wtg-submit">%s</button>',
						esc_html( $cta ? $cta : __( 'Send', 'wayadvantage' ) )
					);
					?>
					<p class="wa-form__status" data-wa-form-status role="status" hidden></p>
					<input type="hidden" data-wa-success-message value="<?php echo esc_attr( wa_field( 'wa_form_success', $home, __( 'Thanks - we will be in touch.', 'wayadvantage' ) ) ); ?>">
				</form>
			<?php endif; ?>
		</div>
	</div>
</section>
