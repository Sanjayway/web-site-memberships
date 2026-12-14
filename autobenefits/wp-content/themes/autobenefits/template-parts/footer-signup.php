<?php
/**
 * Footer email sign-up (WB-1430): a heading and a line of text beside HubSpot's form.
 *
 * The home page puts it between the link columns and the copyright row; the inner pages
 * pass 'inner', which gives it its own width and padding above their footer bar. It
 * starts hidden and js/footer-signup.js shows it, so without JavaScript there is no
 * empty space where the form should be.
 *
 * @package autobenefits
 */

$ids = autobenefits_signup_ids();
if ( '' === $ids['form_id'] ) {
	return;
}
?>
<div class="ab-signup<?php echo empty( $args['inner'] ) ? '' : ' ab-signup--inner'; ?>" data-autobenefits-signup hidden>
  <div class="ab-signup__copy">
    <div style="font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 800; font-size: 13px; letter-spacing: 0.14em; text-transform: uppercase; color: #101223">Get Auto Benefits updates</div>
    <p style="font-size: 14px; line-height: 1.7; color: #6B7280; margin: 0">News and product updates from Auto Benefits, by email. Unsubscribe at any time.</p>
  </div>
  <?php
  // HubSpot's embed script looks for .hs-form-frame and reads these attributes.
  printf(
    '<div class="hs-form-frame ab-signup__form" data-region="%s" data-portal-id="%s" data-form-id="%s"></div>',
    esc_attr( $ids['region'] ),
    esc_attr( $ids['portal_id'] ),
    esc_attr( $ids['form_id'] )
  );
  ?>
</div>
