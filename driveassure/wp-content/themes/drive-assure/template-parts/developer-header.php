<?php
/**
 * The developer portal's header bar (WB-1413), as on the other inner pages. Its links are
 * the "Header - Developer pages" menu.
 *
 * @package drive-assure
 */
?>
<div style="position: sticky; top: 0; z-index: 50; background: rgba(255,255,255,0.92); backdrop-filter: blur(8px); box-shadow: inset 0px -1px 0px 0px #E7E5EE">
  <div style="max-width: 1200px; margin: 0 auto; display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap; min-height: 72px; padding: 12px clamp(20px, 4vw, 32px)">
    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" style="display: flex; align-items: center; gap: 10px; color: #16112E">
      <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/logo-drive-assure-dark.png' ); ?>" alt="Drive Assure" style="height: 26px; width: auto; display: block">
    </a>
    <div style="display: flex; align-items: center; gap: clamp(14px, 2vw, 32px); flex-wrap: wrap">
      <?php drive_assure_menu_links( 'header_developer', 'font-size: 14px; font-weight: 500; color: #56525F' ); ?>
      <a class="da-x52" href="<?php echo esc_url( home_url( '/' ) ); ?>#demo" style="display: inline-flex; align-items: center; height: 40px; padding: 0 20px; background: #613DE9; color: #FFFFFF; border-radius: 8px; font-size: 14px; font-weight: 600; transition: background 120ms ease-out">Book a demo</a>
    </div>
  </div>
</div>
