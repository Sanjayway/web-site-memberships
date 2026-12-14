<?php
/**
 * The developer portal's footer bar (WB-1413), as on the other inner pages.
 *
 * @package autobenefits
 */
?>
<div style="background: #FFFFFF; box-shadow: inset 0px 1px 0px 0px #E5E7EB">
  <?php get_template_part( 'template-parts/footer-signup', null, array( 'inner' => true ) ); ?>
  <div style="max-width: 1200px; margin: 0 auto; padding: 40px clamp(20px, 4vw, 32px); display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 24px">
    <a class="ab-x58" href="<?php echo esc_url( home_url( '/' ) ); ?>" style="display: inline-flex; align-items: center; gap: 8px; font-size: 14px; font-weight: 600; color: #6B7280">
      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5"></path><path d="m12 19-7-7 7-7"></path></svg>
      Back to Auto Benefits
    </a>
    <div style="display: flex; gap: 24px; flex-wrap: wrap">
      <?php autobenefits_menu_links( 'footer_inner', 'font-size: 13px; color: #6B7280', 'ab-mf', 'footer_inner_developer' ); ?>
      <?php autobenefits_cookie_prefs_link( 'font-size: 13px; color: #6B7280' ); ?>
    </div>
    <div style="font-size: 13px; color: #A7ABB3">© 2026 Auto Benefits. All rights reserved.</div>
  </div>
</div>
