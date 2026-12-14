<?php
/**
 * Way Advantage theme bootstrap.
 *
 * Hard rule for this theme: templates contain NO content. Every string, price, image,
 * URL, menu item and repeating row is read from the database (nav menus, Customizer,
 * post content, or a custom post type). If you find yourself typing marketing copy into
 * a .php file, it belongs in one of those four places instead.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// The style.css "Version:" header is the theme's only version number: bump it there.
define( 'WA_THEME_VERSION', wp_get_theme( get_template() )->get( 'Version' ) );
define( 'WA_THEME_DIR', get_template_directory() );

require_once WA_THEME_DIR . '/inc/helpers.php';
require_once WA_THEME_DIR . '/inc/setup.php';
require_once WA_THEME_DIR . '/inc/gtm.php';
require_once WA_THEME_DIR . '/inc/site-hygiene.php';
require_once WA_THEME_DIR . '/inc/post-types.php';
require_once WA_THEME_DIR . '/inc/resources.php';
require_once WA_THEME_DIR . '/inc/developer.php';
require_once WA_THEME_DIR . '/inc/openapi.php';
require_once WA_THEME_DIR . '/inc/meta.php';
require_once WA_THEME_DIR . '/inc/customizer.php';
require_once WA_THEME_DIR . '/inc/i18n.php';
require_once WA_THEME_DIR . '/inc/seed.php';
require_once WA_THEME_DIR . '/inc/company-pages-update.php';
require_once WA_THEME_DIR . '/inc/content-sync.php';
require_once WA_THEME_DIR . '/inc/content-sync-v2.php';
require_once WA_THEME_DIR . '/inc/content-sync-resources.php';
require_once WA_THEME_DIR . '/inc/content-sync-developer.php';
require_once WA_THEME_DIR . '/inc/onboarding-sandbox-update.php';
require_once WA_THEME_DIR . '/inc/brand-name.php';
require_once WA_THEME_DIR . '/inc/car-wash-update.php';
require_once WA_THEME_DIR . '/inc/lockup-lead-update.php';
require_once WA_THEME_DIR . '/inc/audit-update.php';
require_once WA_THEME_DIR . '/inc/brief-update.php';
require_once WA_THEME_DIR . '/inc/reskin-hero-update.php';
require_once WA_THEME_DIR . '/inc/reskin-hero-v2-update.php';
require_once WA_THEME_DIR . '/inc/reskin-ships-update.php';
require_once WA_THEME_DIR . '/inc/reskin-industries-update.php';
require_once WA_THEME_DIR . '/inc/reskin-contact-update.php';
require_once WA_THEME_DIR . '/inc/reskin-consumer-update.php';
