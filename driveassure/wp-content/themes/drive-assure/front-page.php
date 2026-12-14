<?php get_header(); ?>
<div>

<!-- NAV -->
<div style="position: sticky; top: 0; z-index: 50; background: rgba(255,255,255,0.92); backdrop-filter: blur(8px); box-shadow: inset 0px -1px 0px 0px #E7E5EE">
  <div style="max-width: 1200px; margin: 0 auto; display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap; min-height: 72px; padding-top: 12px; padding-bottom: 12px; padding: 0 clamp(20px, 4vw, 32px)">
    <a href="#top" style="display: flex; align-items: center; gap: 10px; color: #16112E">
      <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/logo-drive-assure-dark.png' ); ?>" alt="Drive Assure" style="height: 26px; width: auto; display: block">
    </a>
    <div style="display: flex; align-items: center; gap: clamp(14px, 2vw, 32px); flex-wrap: wrap">
      <?php drive_assure_menu_links( 'header_home', 'font-size: 14px; font-weight: 500; color: #56525F' ); ?>
      <a class="da-x1" href="#demo" style="display: inline-flex; align-items: center; height: 40px; padding: 0 20px; background: #613DE9; color: #FFFFFF; border-radius: 8px; font-size: 14px; font-weight: 600; transition: background 120ms ease-out">Book a demo</a>
    </div>
  </div>
</div>

<?php the_content(); ?>

<!-- FOOTER -->
<div style="background: #100C22; color: #FFFFFF">
  <div style="max-width: 1200px; margin: 0 auto; padding: clamp(48px, 6vw, 72px) clamp(20px, 4vw, 32px) 32px">
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap: clamp(28px, 4vw, 48px); padding-bottom: 56px; border-bottom: 1px solid rgba(255,255,255,0.10)">
      <div>
        <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 20px">
          <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/logo-drive-assure-white.png' ); ?>" alt="Drive Assure" style="height: 26px; width: auto; display: block">
        </div>
        <p style="font-size: 14px; line-height: 1.7; color: #918AC8; margin: 0 0 24px; max-width: 280px">Car-service cashback and protective services for banks, credit unions, and VSC providers.</p>
        <div style="font-size: 14px; line-height: 1.7; color: #918AC8">California, USA</div>
        <a class="da-x9" href="#demo" style="display: inline-flex; align-items: center; height: 40px; padding: 0 20px; margin-top: 20px; background: #613DE9; color: #FFFFFF; border-radius: 8px; font-size: 14px; font-weight: 600; transition: background 120ms ease-out">Book a demo</a>
      </div>
      <div style="display: flex; flex-direction: column; gap: 14px">
        <div style="font-family: 'Manrope', sans-serif; font-weight: 800; font-size: 15px; color: #FFFFFF; margin-bottom: 4px">Benefits</div>
        <a class="da-mf" href="#benefits" style="font-size: 14px; color: #918AC8; transition: color 120ms ease-out">Repair Cashback</a>
        <a class="da-mf" href="#benefits" style="font-size: 14px; color: #918AC8; transition: color 120ms ease-out">Maintenance Cashback</a>
        <a class="da-mf" href="#benefits" style="font-size: 14px; color: #918AC8; transition: color 120ms ease-out">Gas</a>
        <a class="da-mf" href="#benefits" style="font-size: 14px; color: #918AC8; transition: color 120ms ease-out">Car Wash</a>
        <a class="da-mf" href="#benefits" style="font-size: 14px; color: #918AC8; transition: color 120ms ease-out">Parking</a>
        <a class="da-mf" href="#benefits" style="font-size: 14px; color: #918AC8; transition: color 120ms ease-out">EV Charging Locations</a>
        <a class="da-mf" href="#mileage" style="font-size: 14px; color: #918AC8; transition: color 120ms ease-out">Mileage &amp; Tax</a>
      </div>
      <div style="display: flex; flex-direction: column; gap: 14px">
        <div style="font-family: 'Manrope', sans-serif; font-weight: 800; font-size: 15px; color: #FFFFFF; margin-bottom: 4px">Protection</div>
        <a class="da-mf" href="#protective" style="font-size: 14px; color: #918AC8; transition: color 120ms ease-out">Tire Damage Cashback</a>
        <a class="da-mf" href="#protective" style="font-size: 14px; color: #918AC8; transition: color 120ms ease-out">Glass Cashback</a>
        <a class="da-mf" href="#protective" style="font-size: 14px; color: #918AC8; transition: color 120ms ease-out">Paint &amp; Upholstery</a>
        <a class="da-mf" href="#protective" style="font-size: 14px; color: #918AC8; transition: color 120ms ease-out">Deductible Reimbursement</a>
        <a class="da-mf" href="#protective" style="font-size: 14px; color: #918AC8; transition: color 120ms ease-out">AD&amp;D</a>
        <a class="da-mf" href="#protective" style="font-size: 14px; color: #918AC8; transition: color 120ms ease-out">Roadside Assistance</a>
        <a class="da-mf" href="#protective" style="font-size: 14px; color: #918AC8; transition: color 120ms ease-out">Document Vault</a>
        <a class="da-mf" href="#protective" style="font-size: 14px; color: #918AC8; transition: color 120ms ease-out">Telemedicine</a>
        <a class="da-mf" href="#protective" style="font-size: 14px; color: #918AC8; transition: color 120ms ease-out">Parking Insurance</a>
      </div>
      <div style="display: flex; flex-direction: column; gap: 14px">
        <div style="font-family: 'Manrope', sans-serif; font-weight: 800; font-size: 15px; color: #FFFFFF; margin-bottom: 4px">Who it's for</div>
        <a class="da-mf" href="<?php echo esc_url( home_url( '/partners/' ) ); ?>#institutions" style="font-size: 14px; color: #918AC8; transition: color 120ms ease-out">Banks &amp; Credit Unions</a>
        <a class="da-mf" href="<?php echo esc_url( home_url( '/partners/' ) ); ?>#vsc-cu" style="font-size: 14px; color: #918AC8; transition: color 120ms ease-out">VSC — Credit Union Channel</a>
        <a class="da-mf" href="<?php echo esc_url( home_url( '/partners/' ) ); ?>#vsc-dealer" style="font-size: 14px; color: #918AC8; transition: color 120ms ease-out">VSC — Independent Dealers</a>
        <a class="da-mf" href="<?php echo esc_url( home_url( '/partners/' ) ); ?>#vsc-dtc" style="font-size: 14px; color: #918AC8; transition: color 120ms ease-out">VSC — Direct to Consumer</a>
        <a class="da-mf" href="<?php echo esc_url( home_url( '/partners/' ) ); ?>#agents" style="font-size: 14px; color: #918AC8; transition: color 120ms ease-out">Agents</a>
        <a class="da-mf" href="<?php echo esc_url( home_url( '/partners/' ) ); ?>#cases" style="font-size: 14px; color: #918AC8; transition: color 120ms ease-out">Case Studies</a>
        <a class="da-mf" href="<?php echo esc_url( home_url( '/partners/' ) ); ?>#integrations" style="font-size: 14px; color: #918AC8; transition: color 120ms ease-out">Integrations</a>
      </div>
      <div style="display: flex; flex-direction: column; gap: 14px">
        <div style="font-family: 'Manrope', sans-serif; font-weight: 800; font-size: 15px; color: #FFFFFF; margin-bottom: 4px">Company</div>
        <?php drive_assure_menu_links( 'footer_company', 'font-size: 14px; color: #918AC8; transition: color 120ms ease-out', 'da-mf' ); ?>
      </div>
      <div style="display: flex; flex-direction: column; gap: 14px">
        <div style="font-family: 'Manrope', sans-serif; font-weight: 800; font-size: 15px; color: #FFFFFF; margin-bottom: 4px">Customer Help</div>
        <a class="da-x28" href="https://trust.driveassure.com/" target="_blank" rel="noopener" style="font-size: 14px; color: #918AC8; transition: color 120ms ease-out">Trust Portal</a>
        <a class="da-x29" href="<?php echo esc_url( home_url( '/legal/' ) ); ?>#terms" style="font-size: 14px; color: #918AC8; transition: color 120ms ease-out">Legal</a>
        <a class="da-x30" href="<?php echo esc_url( home_url( '/legal/' ) ); ?>#privacy" style="font-size: 14px; color: #918AC8; transition: color 120ms ease-out">Privacy Policy</a>
        <a class="da-x31" href="<?php echo esc_url( home_url( '/legal/' ) ); ?>#security" style="font-size: 14px; color: #918AC8; transition: color 120ms ease-out">Security</a>
        <a class="da-x32" href="<?php echo esc_url( home_url( '/legal/' ) ); ?>#compliance" style="font-size: 14px; color: #918AC8; transition: color 120ms ease-out">Compliance</a>
        <a class="da-x33" href="<?php echo esc_url( home_url( '/legal/' ) ); ?>#dnsmi" style="font-size: 14px; color: #918AC8; transition: color 120ms ease-out">Do Not Sell My Information</a>
        <a class="da-x34" href="<?php echo esc_url( home_url( '/legal/' ) ); ?>#status" style="font-size: 14px; color: #918AC8; transition: color 120ms ease-out">Status</a>
        <a class="da-x35" href="<?php echo esc_url( home_url( '/legal/' ) ); ?>#slavery" style="font-size: 14px; color: #918AC8; transition: color 120ms ease-out">Modern Slavery Act Transparency Statement</a>
      </div>
    </div>
    <?php get_template_part( 'template-parts/footer-signup' ); ?>
    <div style="display: flex; align-items: center; justify-content: space-between; padding-top: 28px">
      <div style="font-size: 13px; color: #56525F">© 2026 Drive Assure. All rights reserved.</div>
      <div style="display: flex; align-items: center; gap: 24px; flex-wrap: wrap">
        <a class="da-x36" href="<?php echo esc_url( home_url( '/legal/' ) ); ?>#compliance" style="font-size: 12px; letter-spacing: 0.16em; text-transform: uppercase; color: #918AC8; font-weight: 600">SOC 2 Type II</a>
        <a class="da-x37" href="<?php echo esc_url( home_url( '/legal/' ) ); ?>#privacy" style="font-size: 13px; color: #918AC8">Privacy</a>
        <?php drive_assure_cookie_prefs_link( 'font-size: 13px; color: #918AC8' ); ?>
        <a class="da-x38" href="<?php echo esc_url( home_url( '/legal/' ) ); ?>#terms" style="font-size: 13px; color: #918AC8">Legal</a>
        <a class="da-x39" href="https://trust.driveassure.com/" target="_blank" rel="noopener" style="font-size: 13px; color: #918AC8">Trust Portal</a>
      </div>
    </div>
  </div>
</div>

</div>
<?php get_footer(); ?>
