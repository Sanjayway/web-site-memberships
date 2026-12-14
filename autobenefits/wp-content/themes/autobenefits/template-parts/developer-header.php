<?php
/**
 * The developer portal's header bar (WB-1413), as on the other inner pages. Its links are
 * the "Header - Developer pages" menu.
 *
 * @package autobenefits
 */
?>
<div class="ab-header" style="position: sticky; top: 0; z-index: 50; background: rgba(255,255,255,0.92); backdrop-filter: blur(8px); box-shadow: inset 0px -1px 0px 0px #E5E7EB">
  <div class="ab-header-row" style="max-width: 1200px; margin: 0 auto; display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap; min-height: 72px; padding: 12px clamp(20px, 4vw, 32px)">
    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" style="display: flex; align-items: center; gap: 10px; color: #101223">
      <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/logo-autobenefits.svg" alt="Auto Benefits" width="164" height="34" style="display: block; height: 34px; width: auto">
    </a>
    <div class="ab-header-links" style="display: flex; align-items: center; gap: clamp(14px, 2vw, 32px); flex-wrap: wrap">
      <?php autobenefits_menu_links( 'header_developer', 'font-size: 14px; font-weight: 500; color: #555963' ); ?>
      <a class="ab-x56" href="<?php echo esc_url( home_url( '/' ) ); ?>#demo" style="display: inline-flex; align-items: center; height: 40px; padding: 0 20px; background: #101223; color: #FFFFFF; border-radius: 6px; font-size: 14px; font-weight: 600; transition: background 120ms ease-out">Book a demo</a>
    </div>
  </div>
</div>
