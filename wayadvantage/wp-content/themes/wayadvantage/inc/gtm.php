<?php
/**
 * Google Tag Manager (WB-1307), behind Google Consent Mode v2.
 *
 * In opt-in regions (wa_gtm_opt_in_regions()) every consent signal starts denied (except
 * security) before GTM loads and is granted per category when the visitor accepts in the
 * theme's cookie notice; everywhere else it starts granted until the visitor rejects (WB-1317). Tags in
 * the container must be consent-aware - Google tags are built in; others need a consent
 * check in GTM. "Do not sell or share" and Global Privacy Control keep the ad signals off.
 *
 * With the cookie notice switched off (Customize > Analytics and cookie notice) there is no
 * way to give consent, so no defaults are set and GTM behaves as it would without them.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The container ID. Resolution order is a wp-config.php constant, then an environment
 * variable (both WA_GTM_ID), then the Customizer, then the shipped default - the same as
 * the HubSpot IDs in helpers.php. A container ID is public (it is in every page's source),
 * so it is safe as a default. Set any of them to "none" to switch GTM off.
 */
function wa_gtm_id() {
	$id = '';
	if ( defined( 'WA_GTM_ID' ) ) {
		$id = (string) constant( 'WA_GTM_ID' );
	} elseif ( is_string( getenv( 'WA_GTM_ID' ) ) ) {
		$id = (string) getenv( 'WA_GTM_ID' );
	} else {
		$id = (string) wa_opt( 'wa_gtm_id', 'GTM-538CVXV5' );
	}
	$id = strtoupper( trim( $id ) );
	return preg_match( '/^GTM-[A-Z0-9]{4,12}$/', $id ) ? $id : '';
}

/**
 * Cookie-notice category => Consent Mode signals. The category IDs are the "id" values in
 * the Customizer's cookie categories JSON; essential is always on.
 */
function wa_gtm_consent_map() {
	return array(
		'analytics'   => array( 'analytics_storage' ),
		'advertising' => array( 'ad_storage', 'ad_user_data', 'ad_personalization' ),
		'performance' => array( 'functionality_storage', 'personalization_storage' ),
	);
}

/**
 * Regions where Consent Mode starts denied until the visitor accepts (WB-1317): the EEA,
 * the UK and Switzerland - opt-in privacy laws. Everywhere else (India included, by
 * decision on WB-1317) the defaults start
 * granted and the notice is how a visitor turns them off; Global Privacy Control still keeps
 * advertising off. ISO 3166-1 alpha-2 codes (Google also accepts "US-CA"-style subdivisions).
 * The list is Legal's call: change it here, or filter it with wa_gtm_opt_in_regions.
 */
function wa_gtm_opt_in_regions() {
	$regions = array(
		// EEA (EU 27 + Iceland, Liechtenstein, Norway).
		'AT', 'BE', 'BG', 'HR', 'CY', 'CZ', 'DK', 'EE', 'FI', 'FR', 'DE', 'GR', 'HU', 'IE', 'IT',
		'LV', 'LT', 'LU', 'MT', 'NL', 'PL', 'PT', 'RO', 'SK', 'SI', 'ES', 'SE', 'IS', 'LI', 'NO',
		// UK, Switzerland.
		'GB', 'CH',
	);
	return array_values( array_filter( array_map( 'strtoupper', (array) apply_filters( 'wa_gtm_opt_in_regions', $regions ) ) ) );
}

add_action( 'wp_head', function () {
	$id = wa_gtm_id();
	if ( ! $id || is_admin() ) {
		return;
	}

	if ( get_theme_mod( 'wa_cookie_notice_enabled', true ) ) :
		?>
<script>
window.dataLayer = window.dataLayer || [];
function gtag(){dataLayer.push(arguments);}
(function () {
	var map = <?php echo wp_json_encode( wa_gtm_consent_map() ); ?>;
	function toConsent(choice) {
		var out = {};
		Object.keys(map).forEach(function (cat) {
			map[cat].forEach(function (signal) { out[signal] = choice && choice[cat] ? 'granted' : 'denied'; });
		});
		if ((choice && choice.do_not_sell) || navigator.globalPrivacyControl === true) {
			out.ad_storage = out.ad_user_data = out.ad_personalization = 'denied';
		}
		return out;
	}
	function defaults(choice, regions) {
		var d = toConsent(choice);
		d.security_storage = 'granted';
		d.wait_for_update = 500;
		if (regions) { d.region = regions; }
		return d;
	}
	// Opt-in regions start denied; everywhere else starts granted (WB-1317). Google applies
	// the region-specific default over the general one, and a saved choice overrides both.
	var optIn = <?php echo wp_json_encode( wa_gtm_opt_in_regions() ); ?>;
	if (optIn.length) { gtag('consent', 'default', defaults(null, optIn)); }
	var all = {};
	Object.keys(map).forEach(function (cat) { all[cat] = true; });
	gtag('consent', 'default', defaults(all));
	try {
		var saved = JSON.parse(localStorage.getItem('wa_cookie_consent') || 'null');
		if (saved) { gtag('consent', 'update', toConsent(saved)); }
	} catch (e) {}
	// theme.js fires wa:consent when the visitor saves a choice in the cookie notice.
	document.addEventListener('wa:consent', function (e) {
		gtag('consent', 'update', toConsent(e.detail));
		dataLayer.push({ event: 'wa_consent_update' });
	});
})();
</script>
		<?php
	endif;
	?>
<!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer',<?php echo wp_json_encode( $id ); ?>);</script>
<!-- End Google Tag Manager -->
	<?php
}, 1 );

add_action( 'wp_body_open', function () {
	$id = wa_gtm_id();
	// The noscript fallback is for visitors without JavaScript, who cannot use the cookie
	// notice and so can never consent. While consent gating is on, leave it out.
	if ( ! $id || get_theme_mod( 'wa_cookie_notice_enabled', true ) ) {
		return;
	}
	printf(
		'<!-- Google Tag Manager (noscript) --><noscript><iframe src="%s" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript><!-- End Google Tag Manager (noscript) -->' . "\n",
		esc_url( 'https://www.googletagmanager.com/ns.html?id=' . $id )
	);
}, 1 );
