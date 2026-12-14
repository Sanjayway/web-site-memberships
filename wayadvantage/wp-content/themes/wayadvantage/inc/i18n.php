<?php
/**
 * Bilingual support.
 *
 * Page and CPT content is translated natively by Polylang/WPML (each post gets a
 * translation). Customizer values are not posts, so they are registered as translatable
 * strings here - that keeps the header CTA, footer headings and cookie notice editable
 * per language from the dashboard instead of living in a JS dictionary.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function wa_translatable_options() {
	return array(
		'wa_wordmark_lead', 'wa_wordmark', 'wa_header_signin_label', 'wa_header_cta_label',
		'wa_footer_blurb', 'wa_footer_col1_title', 'wa_footer_col2_title', 'wa_footer_col3_title',
		'wa_footer_copyright', 'wa_cookie_prefs_label',
		'wa_cookie_notice_text', 'wa_cookie_accept_label', 'wa_cookie_decline_label',
		'wa_cookie_prefs_button_label', 'wa_cookie_modal_title', 'wa_cookie_modal_body',
		'wa_cookie_dns_label',
	);
}

add_action( 'init', function () {
	if ( ! function_exists( 'pll_register_string' ) ) {
		return;
	}
	foreach ( wa_translatable_options() as $key ) {
		$value = get_theme_mod( $key, '' );
		if ( is_string( $value ) && '' !== $value ) {
			pll_register_string( $key, $value, 'WayAdvantage', strlen( $value ) > 80 );
		}
	}
} );

/** Route Customizer strings through the active translation plugin. */
foreach ( wa_translatable_options() as $wa_key ) {
	add_filter( 'theme_mod_' . $wa_key, 'wa_translate_option' );
}
function wa_translate_option( $value ) {
	if ( ! is_string( $value ) || '' === $value ) {
		return $value;
	}
	if ( function_exists( 'pll__' ) ) {
		return pll__( $value );
	}
	if ( function_exists( 'icl_translate' ) ) {
		return icl_translate( 'WayAdvantage', $value, $value );
	}
	return $value;
}

/**
 * The header language switcher. Renders whatever languages the plugin knows about -
 * nothing about EN/ES is hardcoded, so adding a third language needs no deploy.
 */
function wa_language_switcher() {
	if ( ! get_theme_mod( 'wa_lang_toggle_enabled', true ) ) {
		return;
	}

	$links = array();

	if ( function_exists( 'pll_the_languages' ) ) {
		$langs = pll_the_languages( array( 'raw' => 1, 'hide_if_no_translation' => 0 ) );
		foreach ( (array) $langs as $lang ) {
			$links[] = array(
				'label'   => strtoupper( $lang['slug'] ),
				'url'     => $lang['url'],
				'current' => ! empty( $lang['current_lang'] ),
			);
		}
	} elseif ( function_exists( 'icl_get_languages' ) ) {
		foreach ( (array) icl_get_languages( 'skip_missing=0' ) as $lang ) {
			$links[] = array(
				'label'   => strtoupper( $lang['language_code'] ),
				'url'     => $lang['url'],
				'current' => ! empty( $lang['active'] ),
			);
		}
	}

	if ( count( $links ) < 2 ) {
		return;
	}

	echo '<div class="wa-lang" role="group" aria-label="' . esc_attr__( 'Language', 'wayadvantage' ) . '">';
	foreach ( $links as $link ) {
		printf(
			'<a class="wa-lang__pill%1$s" href="%2$s"%3$s>%4$s</a>',
			$link['current'] ? ' is-active' : '',
			esc_url( $link['url'] ),
			$link['current'] ? ' aria-current="true"' : '',
			esc_html( $link['label'] )
		);
	}
	echo '</div>';
}
