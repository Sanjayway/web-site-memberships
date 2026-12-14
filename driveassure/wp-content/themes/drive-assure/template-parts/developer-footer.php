<?php
/**
 * The developer portal's footer bar (WB-1413), as on the other inner pages.
 *
 * @package drive-assure
 */
?>
<div style="background: #100C22; color: #FFFFFF">
  <?php get_template_part( 'template-parts/footer-signup', null, array( 'inner' => true ) ); ?>
  <div style="max-width: 1200px; margin: 0 auto; padding: 40px clamp(20px, 4vw, 32px); display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 24px">
    <a class="da-x54" href="<?php echo esc_url( home_url( '/' ) ); ?>" style="display: inline-flex; align-items: center; gap: 8px; font-size: 14px; font-weight: 600; color: #918AC8">
      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5"></path><path d="m12 19-7-7 7-7"></path></svg>
      Back to Drive Assure
    </a>
    <div style="display: flex; gap: 24px; flex-wrap: wrap">
      <?php drive_assure_menu_links( 'footer_inner', 'font-size: 13px; color: #918AC8', 'da-mf', 'footer_inner_developer' ); ?>
      <?php drive_assure_cookie_prefs_link( 'font-size: 13px; color: #918AC8' ); ?>
    </div>
    <div style="font-size: 13px; color: #56525F">© 2026 Drive Assure. All rights reserved.</div>
  </div>
</div>
