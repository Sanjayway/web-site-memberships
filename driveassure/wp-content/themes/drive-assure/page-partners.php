<?php
/**
 * Template Name: Drive Assure — Partners
 */
?>
<?php get_header(); ?>
<div>

<div style="position: sticky; top: 0; z-index: 50; background: rgba(255,255,255,0.92); backdrop-filter: blur(8px); box-shadow: inset 0px -1px 0px 0px #E7E5EE">
  <div style="max-width: 1200px; margin: 0 auto; display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap; min-height: 72px; padding: 12px clamp(20px, 4vw, 32px)">
    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" style="display: flex; align-items: center; gap: 10px; color: #16112E">
      <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/logo-drive-assure-dark.png' ); ?>" alt="Drive Assure" style="height: 26px; width: auto; display: block">
    </a>
    <div style="display: flex; align-items: center; gap: clamp(14px, 2vw, 32px); flex-wrap: wrap">
      <?php drive_assure_menu_links( 'header_partners', 'font-size: 14px; font-weight: 500; color: #56525F' ); ?>
      <a class="da-x41" href="<?php echo esc_url( home_url( '/' ) ); ?>#demo" style="display: inline-flex; align-items: center; height: 40px; padding: 0 20px; background: #613DE9; color: #FFFFFF; border-radius: 8px; font-size: 14px; font-weight: 600; transition: background 120ms ease-out">Book a demo</a>
    </div>
  </div>
</div>

<?php the_content(); ?>

<div style="background: #100C22; color: #FFFFFF">
  <?php get_template_part( 'template-parts/footer-signup', null, array( 'inner' => true ) ); ?>
  <div style="max-width: 1200px; margin: 0 auto; padding: 40px clamp(20px, 4vw, 32px); display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 24px">
    <a class="da-x47" href="<?php echo esc_url( home_url( '/' ) ); ?>" style="display: inline-flex; align-items: center; gap: 8px; font-size: 14px; font-weight: 600; color: #918AC8">
      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5"></path><path d="m12 19-7-7 7-7"></path></svg>
      Back to Drive Assure
    </a>
    <div style="display: flex; gap: 24px; flex-wrap: wrap">
      <?php drive_assure_menu_links( 'footer_inner', 'font-size: 13px; color: #918AC8', 'da-mf', 'footer_inner_partners' ); ?>
      <?php drive_assure_cookie_prefs_link( 'font-size: 13px; color: #918AC8' ); ?>
    </div>
    <div style="font-size: 13px; color: #56525F">© 2026 Drive Assure. All rights reserved.</div>
  </div>
</div>

</div>
<?php get_footer(); ?>
