<?php
/**
 * Homepage.
 *
 * @package autobenefits
 */

get_header();
?>
<div>

<!-- NAV -->
<div class="ab-header" style="position: sticky; top: 0; z-index: 50; background: rgba(255,255,255,0.94); backdrop-filter: blur(8px); box-shadow: inset 0px -1px 0px 0px #E5E7EB">
  <div class="ab-header-row" style="max-width: 1240px; margin: 0 auto; display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap; min-height: 76px; padding: 12px clamp(20px, 4vw, 40px)">
    <a href="#top" style="display: flex; align-items: center; gap: 11px; color: #101223">
      <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/logo-autobenefits.svg" alt="Auto Benefits" width="164" height="34" style="display: block; height: 34px; width: auto">
    </a>
    <div class="ab-header-links" style="display: flex; align-items: center; gap: clamp(14px, 2vw, 30px); flex-wrap: wrap">
      <?php autobenefits_menu_links( 'header_home', 'font-size: 14px; font-weight: 500; color: #555963' ); ?>
      <a class="ab-x1" href="#demo" style="display: inline-flex; align-items: center; height: 42px; padding: 0 22px; background: #101223; color: #FFFFFF; border-radius: 6px; font-size: 14px; font-weight: 600; transition: background 120ms ease-out">Book a demo</a>
    </div>
  </div>
</div>

<?php the_content(); ?>

<!-- FOOTER -->
<div style="background: #FFFFFF; box-shadow: inset 0px 1px 0px 0px #E5E7EB">
  <div style="max-width: 1240px; margin: 0 auto; padding: clamp(48px, 6vw, 76px) clamp(20px, 4vw, 40px) 32px">
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(158px, 1fr)); gap: clamp(28px, 4vw, 48px); padding-bottom: 52px; border-bottom: 1px solid #E5E7EB">
      <div>
        <div style="display: flex; align-items: center; gap: 11px; margin-bottom: 20px">
          <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/logo-autobenefits.svg" alt="Auto Benefits" width="145" height="30" style="display: block; height: 30px; width: auto">
        </div>
        <p style="font-size: 14px; line-height: 1.7; color: #6B7280; margin: 0 0 20px; max-width: 260px">Roadside replacement and member benefits for VSC providers, warranty groups, and franchise dealers.</p>
        <div style="font-size: 14px; line-height: 1.7; color: #6B7280">California, USA</div>
        <a class="ab-x8" href="#demo" style="display: inline-flex; align-items: center; height: 40px; padding: 0 20px; margin-top: 20px; background: #0CF0BB; color: #101223; border-radius: 6px; font-size: 14px; font-weight: 600; transition: background 120ms ease-out">Book a demo</a>
      </div>
      <div style="display: flex; flex-direction: column; gap: 13px">
        <div style="font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 800; font-size: 13px; letter-spacing: 0.14em; text-transform: uppercase; color: #101223; margin-bottom: 6px">Platform</div>
        <a class="ab-mf" href="#roadside" style="font-size: 14px; color: #6B7280">Roadside Replacement</a>
        <a class="ab-mf" href="#savings" style="font-size: 14px; color: #6B7280">Everyday Savings</a>
        <a class="ab-mf" href="#vault" style="font-size: 14px; color: #6B7280">Document Vault</a>
        <a class="ab-mf" href="#return" style="font-size: 14px; color: #6B7280">Return-to-Dealer</a>
        <a class="ab-mf" href="<?php echo esc_url( home_url( '/partners/' ) ); ?>#integrations" style="font-size: 14px; color: #6B7280">Dealer Integrations</a>
        <a class="ab-mf" href="<?php echo esc_url( home_url( '/partners/' ) ); ?>#claims" style="font-size: 14px; color: #6B7280">Claims Technology</a>
      </div>
      <div style="display: flex; flex-direction: column; gap: 13px">
        <div style="font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 800; font-size: 13px; letter-spacing: 0.14em; text-transform: uppercase; color: #101223; margin-bottom: 6px">Partners</div>
        <a class="ab-mf" href="<?php echo esc_url( home_url( '/partners/' ) ); ?>#providers" style="font-size: 14px; color: #6B7280">VSC Providers</a>
        <a class="ab-mf" href="<?php echo esc_url( home_url( '/partners/' ) ); ?>#warranty" style="font-size: 14px; color: #6B7280">Warranty Groups</a>
        <a class="ab-mf" href="<?php echo esc_url( home_url( '/partners/' ) ); ?>#dealers" style="font-size: 14px; color: #6B7280">Franchise Dealers</a>
        <a class="ab-mf" href="<?php echo esc_url( home_url( '/partners/' ) ); ?>#agents" style="font-size: 14px; color: #6B7280">Agents</a>
        <a class="ab-mf" href="<?php echo esc_url( home_url( '/partners/' ) ); ?>#cases" style="font-size: 14px; color: #6B7280">Case Studies</a>
        <a class="ab-mf" href="<?php echo esc_url( home_url( '/legal/' ) ); ?>#security" style="font-size: 14px; color: #6B7280">Partner Login</a>
      </div>
      <div style="display: flex; flex-direction: column; gap: 13px">
        <div style="font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 800; font-size: 13px; letter-spacing: 0.14em; text-transform: uppercase; color: #101223; margin-bottom: 6px">Company</div>
        <?php autobenefits_menu_links( 'footer_company', 'font-size: 14px; color: #6B7280', 'ab-mf' ); ?>
      </div>
      <div style="display: flex; flex-direction: column; gap: 13px">
        <div style="font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 800; font-size: 13px; letter-spacing: 0.14em; text-transform: uppercase; color: #101223; margin-bottom: 6px">Customer Help</div>
        <a class="ab-x32" href="<?php echo esc_url( home_url( '/legal/' ) ); ?>#security" style="font-size: 14px; color: #6B7280">Trust Portal</a>
        <a class="ab-x33" href="<?php echo esc_url( home_url( '/legal/' ) ); ?>#terms" style="font-size: 14px; color: #6B7280">Legal</a>
        <a class="ab-x34" href="<?php echo esc_url( home_url( '/legal/' ) ); ?>#privacy" style="font-size: 14px; color: #6B7280">Privacy Policy</a>
        <a class="ab-x35" href="<?php echo esc_url( home_url( '/legal/' ) ); ?>#security" style="font-size: 14px; color: #6B7280">Security</a>
        <a class="ab-x36" href="<?php echo esc_url( home_url( '/legal/' ) ); ?>#compliance" style="font-size: 14px; color: #6B7280">Compliance</a>
        <a class="ab-x37" href="<?php echo esc_url( home_url( '/legal/' ) ); ?>#dnsmi" style="font-size: 14px; color: #6B7280">Do Not Sell My Information</a>
        <a class="ab-x38" href="<?php echo esc_url( home_url( '/legal/' ) ); ?>#status" style="font-size: 14px; color: #6B7280">Status</a>
        <a class="ab-x39" href="<?php echo esc_url( home_url( '/legal/' ) ); ?>#slavery" style="font-size: 14px; color: #6B7280">Modern Slavery Act Transparency Statement</a>
      </div>
    </div>
    <?php get_template_part( 'template-parts/footer-signup' ); ?>
    <div style="display: flex; align-items: center; justify-content: space-between; padding-top: 26px; gap: 20px; flex-wrap: wrap">
      <div style="font-size: 13px; color: #A7ABB3">© 2026 Auto Benefits. All rights reserved.</div>
      <div style="display: flex; align-items: center; gap: 24px; flex-wrap: wrap">
        <a class="ab-x40" href="<?php echo esc_url( home_url( '/legal/' ) ); ?>#compliance" style="font-size: 12px; letter-spacing: 0.14em; text-transform: uppercase; color: #6B7280; font-weight: 600">SOC 2 Type II</a>
        <a class="ab-x41" href="<?php echo esc_url( home_url( '/legal/' ) ); ?>#privacy" style="font-size: 13px; color: #6B7280">Privacy</a>
        <?php autobenefits_cookie_prefs_link( 'font-size: 13px; color: #6B7280' ); ?>
        <a class="ab-x42" href="<?php echo esc_url( home_url( '/legal/' ) ); ?>#terms" style="font-size: 13px; color: #6B7280">Legal</a>
        <a class="ab-x43" href="<?php echo esc_url( home_url( '/legal/' ) ); ?>#security" style="font-size: 13px; color: #6B7280">Trust Portal</a>
        <a class="ab-mf" href="https://www.linkedin.com/in/steven-gordon-7b5372139/" target="_blank" rel="noopener" style="display: inline-flex; color: #6B7280">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"></path><rect width="4" height="12" x="2" y="9"></rect><circle cx="4" cy="4" r="2"></circle></svg>
        </a>
      </div>
    </div>
  </div>
</div>

</div>
<?php
get_footer();
