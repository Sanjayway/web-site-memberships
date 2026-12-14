<?php
/**
 * Footer email sign-up (WB-1430): a heading and a line of text beside HubSpot's form.
 *
 * The home page puts it between the link columns and the copyright row; the inner pages
 * pass 'inner', which gives it its own width and padding above their footer bar. It
 * starts hidden and js/footer-signup.js shows it, so without JavaScript there is no
 * empty space where the form should be. HubSpot's form is dark text on a transparent
 * frame, so it sits on a white card against the dark footer.
 *
 * @package drive-assure
 */

$ids = drive_assure_signup_ids();
if ( '' === $ids['form_id'] ) {
	return;
}
?>
<div class="da-signup<?php echo empty( $args['inner'] ) ? '' : ' da-signup--inner'; ?>" data-drive-assure-signup hidden>
  <div class="da-signup__copy">
    <div style="font-family: 'Manrope', sans-serif; font-weight: 800; font-size: 15px; color: #FFFFFF">Get Drive Assure updates</div>
    <p style="font-size: 14px; line-height: 1.7; color: #918AC8; margin: 0">News and product updates from Drive Assure, by email. Unsubscribe at any time.</p>
  </div>
  <?php
  // HubSpot's embed script looks for .hs-form-frame and reads these attributes.
  printf(
    '<div class="hs-form-frame da-signup__form" data-region="%s" data-portal-id="%s" data-form-id="%s"></div>',
    esc_attr( $ids['region'] ),
    esc_attr( $ids['portal_id'] ),
    esc_attr( $ids['form_id'] )
  );
  ?>
</div>
