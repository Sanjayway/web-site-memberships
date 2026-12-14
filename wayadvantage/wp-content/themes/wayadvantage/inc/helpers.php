<?php
/**
 * Small read helpers. Everything a template renders goes through one of these, so there is
 * exactly one place to look when a field turns up empty in the dashboard.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * A global (site-wide) setting from the Customizer.
 *
 * $fallback is a LAST-RESORT render guard only - never marketing copy. If a fallback is
 * ever visible on the live site it means the option was left blank in the dashboard.
 */
function wa_opt( $key, $fallback = '' ) {
	$value = get_theme_mod( $key, $fallback );
	return is_string( $value ) ? trim( $value ) : $value;
}

/** A Customizer setting that holds an attachment ID, resolved to a URL. */
function wa_opt_image( $key ) {
	$id = (int) get_theme_mod( $key, 0 );
	if ( ! $id ) {
		return '';
	}
	$src = wp_get_attachment_image_url( $id, 'full' );
	return $src ? $src : '';
}

/** A single post-meta value. */
function wa_field( $key, $post_id = null, $fallback = '' ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	if ( ! $post_id ) {
		return $fallback;
	}
	$value = get_post_meta( $post_id, $key, true );
	if ( '' === $value || null === $value ) {
		return $fallback;
	}
	return is_string( $value ) ? trim( $value ) : $value;
}

/** A repeater meta value, always returned as a list of rows. */
function wa_rows( $key, $post_id = null ) {
	$rows = wa_field( $key, $post_id, array() );
	if ( ! is_array( $rows ) ) {
		return array();
	}
	// Drop rows the editor left completely blank.
	return array_values( array_filter( $rows, function ( $row ) {
		if ( ! is_array( $row ) ) {
			return false;
		}
		foreach ( $row as $cell ) {
			if ( is_string( $cell ) && '' !== trim( $cell ) ) {
				return true;
			}
			if ( ! is_string( $cell ) && ! empty( $cell ) ) {
				return true;
			}
		}
		return false;
	} ) );
}

/** An attachment-ID meta value resolved to a URL. */
function wa_field_image( $key, $post_id = null, $size = 'full' ) {
	$id = (int) wa_field( $key, $post_id, 0 );
	if ( ! $id ) {
		return '';
	}
	$src = wp_get_attachment_image_url( $id, $size );
	return $src ? $src : '';
}

/**
 * An attachment-ID meta value as an <img>: the full-size file (production serves only
 * originals from R2, so no srcset of resized copies), its width and height so the page
 * does not jump as it loads, its Media Library alt text, and lazy loading - an image in a
 * hidden industry tab is then not downloaded until that tab opens (WB-1801). Pass $lazy
 * false for an image at the top of a page, which should load straight away. $alt is used
 * when the Media Library has no alt text for the image (WB-1806).
 */
function wa_field_img( $key, $post_id = null, $class = '', $lazy = true, $alt = '' ) {
	$id  = (int) wa_field( $key, $post_id, 0 );
	$src = $id ? wp_get_attachment_image_src( $id, 'full' ) : false;
	if ( ! $src ) {
		return '';
	}
	return sprintf(
		'<img%1$s src="%2$s"%3$s alt="%4$s"%5$s decoding="async">',
		$class ? ' class="' . esc_attr( $class ) . '"' : '',
		esc_url( $src[0] ),
		$src[1] && $src[2] ? sprintf( ' width="%d" height="%d"', (int) $src[1], (int) $src[2] ) : '',
		esc_attr( wa_attachment_alt( $id, $alt ) ),
		$lazy ? ' loading="lazy"' : ''
	);
}

/** An image's Media Library alt text, or $fallback when it has none. */
function wa_attachment_alt( $id, $fallback = '' ) {
	$alt = $id ? trim( (string) get_post_meta( (int) $id, '_wp_attachment_image_alt', true ) ) : '';
	return '' !== $alt ? $alt : trim( (string) $fallback );
}

/** The company in a "Role, Company" line ("CEO, Harbor Insurance" gives "Harbor Insurance"), or ''. */
function wa_company_from_role( $role ) {
	$role = trim( (string) $role );
	$at   = strrpos( $role, ',' );
	return false === $at ? '' : trim( substr( $role, $at + 1 ) );
}

/** An attachment-ID meta value resolved to a URL, for any file type (video, PDF). */
function wa_field_file( $key, $post_id = null ) {
	$id = (int) wa_field( $key, $post_id, 0 );
	if ( ! $id ) {
		return '';
	}
	$src = wp_get_attachment_url( $id );
	return $src ? $src : '';
}

/**
 * Published posts of one of the theme's content types, in the editor's chosen menu_order.
 */
function wa_items( $post_type, $limit = -1 ) {
	$posts = get_posts( array(
		'post_type'        => $post_type,
		'post_status'      => 'publish',
		'numberposts'      => $limit,
		'orderby'          => array( 'menu_order' => 'ASC', 'date' => 'ASC' ),
		'suppress_filters' => false,
	) );
	return $posts ? $posts : array();
}

/**
 * Renders a Lucide icon placeholder. The icon NAME is editor-supplied (a text field on
 * each row) so marketing can change an icon without a deploy.
 */
function wa_icon( $name, $size = 20 ) {
	$name = sanitize_key( str_replace( '_', '-', (string) $name ) );
	if ( ! $name ) {
		return '';
	}
	return sprintf(
		'<i data-lucide="%1$s" style="width:%2$dpx;height:%2$dpx" aria-hidden="true"></i>',
		esc_attr( $name ),
		(int) $size
	);
}

/**
 * A CTA pair (label + url) stored as two Customizer settings or two meta fields.
 * Returns null when the editor cleared the label, so the whole button disappears
 * rather than rendering an empty box.
 */
function wa_cta( $label, $url, $classes = 'wa-btn wa-btn--ink' ) {
	$label = trim( (string) $label );
	if ( '' === $label ) {
		return '';
	}
	return sprintf(
		'<a class="%1$s" href="%2$s">%3$s</a>',
		esc_attr( $classes ),
		esc_url( $url ? wa_home_link( $url ) : '#' ),
		esc_html( $label )
	);
}

/**
 * The requested path relative to the site's home, no slashes at either end ("resources/blog"),
 * so it matches whether the site is at the domain root or in a folder (WB-1801).
 */
function wa_request_path() {
	$path = trim( (string) wp_parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH ), '/' );
	$base = trim( (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH ), '/' );
	if ( '' !== $base && ( $path === $base || 0 === strpos( $path, $base . '/' ) ) ) {
		$path = ltrim( substr( $path, strlen( $base ) ), '/' );
	}
	return $path;
}

/**
 * Run a one-time content update on a web request (not under WP-CLI, so `--dry-run` can report
 * first), under the content-sync lock so two first requests cannot both run it. While it keeps
 * failing, or after a run that died part-way, it is tried again at most once an hour, so a
 * failure does not cost every page view (WB-1801). $update returns array( 'lines' => [...],
 * 'failed' => bool ); $option records when it succeeded.
 */
function wa_run_once( $option, $label, $update ) {
	if ( ( defined( 'WP_CLI' ) && WP_CLI ) || get_option( $option ) ) {
		return;
	}
	if ( (int) get_option( $option . '_tried' ) > time() - HOUR_IN_SECONDS || ! wa_sync_lock() ) {
		return;
	}
	// Before running, so a run that dies part-way also waits its hour.
	update_option( $option . '_tried', time(), false );
	$token  = wa_company_lock_token();
	$result = call_user_func( $update );
	foreach ( $result['lines'] as $line ) {
		error_log( '[wayadvantage] ' . $label . ': ' . $line );
	}
	if ( ! $result['failed'] ) {
		update_option( $option, gmdate( 'c' ), false );
		delete_option( $option . '_tried' );
	}
	wa_company_unlock( $token );
}

/** Section anchors only the home page has: the contact form (#talk), drivers' sign-in (#drivers) and the rest. */
function wa_home_anchors() {
	return array( 'talk', 'drivers', 'business', 'catalog', 'deliver', 'consumer', 'voices', 'press' );
}

/**
 * A link to a home page section, made to work on every page: on home it is "#talk", so the
 * page scrolls instead of reloading; anywhere else "/#talk" (WB-1801). Also catches the same
 * link saved as a full address ("http://old-host/#talk", as menu seeding stored them), so a
 * site moved to another address never sends readers to the old one. Any other link to this
 * site is made root-relative ("/about"), so it works at whatever address the page was opened
 * from (localhost, a Wi-Fi IP on another device, the live domain). Other sites' links are untouched.
 */
function wa_home_link( $url ) {
	$url    = trim( (string) $url );
	$anchor = wa_home_anchor( $url );
	if ( null === $anchor ) {
		$parts = wp_parse_url( $url );
		if ( $parts && ! empty( $parts['host'] ) && wa_is_own_url( $parts ) ) {
			return ( $parts['path'] ?? '/' ) . ( isset( $parts['query'] ) ? '?' . $parts['query'] : '' ) . ( isset( $parts['fragment'] ) ? '#' . $parts['fragment'] : '' );
		}
		return $url;
	}
	return ( is_front_page() ? '' : (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH ) ) . '#' . $anchor;
}

/** The home section a link points at ("talk"), or null when it is not such a link. */
function wa_home_anchor( $url ) {
	if ( preg_match( '/^#([A-Za-z0-9_-]+)$/', $url, $m ) ) {
		$anchor = $m[1];
	} else {
		$parts = wp_parse_url( $url );
		if ( ! $parts || empty( $parts['fragment'] ) || ! empty( $parts['query'] ) ) {
			return null;
		}
		$home = wp_parse_url( home_url( '/' ) );
		if ( trim( $parts['path'] ?? '', '/' ) !== trim( $home['path'] ?? '', '/' ) ) {
			return null;
		}
		if ( ! empty( $parts['host'] ) && ! wa_is_own_url( $parts ) ) {
			return null;
		}
		$anchor = $parts['fragment'];
	}
	return in_array( $anchor, wa_home_anchors(), true ) ? $anchor : null;
}

/**
 * Whether a parsed http(s) link points at this site: its own host, or a local/private address
 * (only ever a leftover from a dev or Docker setup) on the same port.
 */
function wa_is_own_url( $parts ) {
	$scheme = strtolower( $parts['scheme'] ?? 'http' );
	if ( 'http' !== $scheme && 'https' !== $scheme ) {
		return false;
	}
	$home = wp_parse_url( home_url( '/' ) );
	$port = function ( $p ) {
		return (int) ( $p['port'] ?? ( 'https' === strtolower( $p['scheme'] ?? 'http' ) ? 443 : 80 ) );
	};
	if ( $port( $parts ) !== $port( $home ) ) {
		return false;
	}
	$host = strtolower( $parts['host'] );
	return strtolower( $home['host'] ?? '' ) === $host || wa_is_local_host( $host );
}

/** localhost, *.local / *.test / *.localhost, or a private or reserved IP address. */
function wa_is_local_host( $host ) {
	if ( 'localhost' === $host || preg_match( '/\.(local|test|localhost)$/', $host ) ) {
		return true;
	}
	return false !== filter_var( $host, FILTER_VALIDATE_IP )
		&& false === filter_var( $host, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE );
}

/**
 * The header and footer lockup: the Way mark, then "Way" in the logo red and the word beside
 * it, all live text in one font. The mark is the Site Identity logo cropped to its icon by
 * CSS, so the logo's own "way" lettering is never followed by another word. With no logo and
 * no words, the site name stands in.
 */
function wa_lockup() {
	$logo_id = (int) get_theme_mod( 'custom_logo' );
	$src     = $logo_id ? wp_get_attachment_image_src( $logo_id, 'full' ) : false;
	$logo    = $src ? $src[0] : '';
	// The crop fits the Way logo art: the mark at the left of a 401x120 image. A logo of another
	// known shape, such as a mark-only icon, is shown whole rather than clipped.
	$whole   = $src && $src[1] > 0 && $src[2] > 0 && abs( $src[1] / $src[2] - 401 / 120 ) > 0.3;
	// Blank words are skipped; "0" is a word, so not a plain truthiness check.
	$words   = array_filter(
		array(
			'lead' => wa_opt( 'wa_wordmark_lead' ),
			'word' => wa_opt( 'wa_wordmark' ),
		),
		static function ( $text ) {
			return '' !== (string) $text;
		}
	);
	$html = '';
	if ( $logo ) {
		// The mark carries the name as its alt text (WB-1806: every image has alt text), and
		// the words beside it are hidden from screen readers so the name is read once.
		$html .= sprintf(
			'<span class="wa-lockup__mark%s"><img class="wa-lockup__logo" src="%s" alt="%s"></span>',
			$whole ? ' wa-lockup__mark--whole' : '',
			esc_url( $logo ),
			esc_attr( $words ? implode( ' ', $words ) : get_bloginfo( 'name' ) )
		);
	} elseif ( ! $words ) {
		$html .= sprintf( '<span class="wa-lockup__name">%s</span>', esc_html( get_bloginfo( 'name' ) ) );
	}
	$spans = array();
	foreach ( $words as $class => $text ) {
		$spans[] = sprintf( '<span class="wa-lockup__%s"%s>%s</span>', $class, $logo ? ' aria-hidden="true"' : '', esc_html( $text ) );
	}
	return $html . implode( ' ', $spans );
}

/**
 * True on the home page when both hero toggle labels are set - the Companies / Consumers
 * hero is on and the primary menu lives in the hero bar rather than the header.
 */
function wa_hero_toggle_on() {
	if ( ! is_front_page() ) {
		return false;
	}
	$home = (int) get_option( 'page_on_front' );
	return '' !== trim( (string) wa_field( 'wa_hero_toggle_b_label', $home ) )
		&& '' !== trim( (string) wa_field( 'wa_hero_toggle_d_label', $home ) );
}

/** Page URL by template slug, so cross-links are never hardcoded filenames. */
function wa_page_url( $template ) {
	$pages = get_pages( array(
		'meta_key'   => '_wp_page_template',
		'meta_value' => $template,
		'number'     => 1,
	) );
	if ( empty( $pages ) ) {
		return '';
	}
	return get_permalink( $pages[0]->ID );
}

/**
 * The form type a fresh install renders.
 *
 * get_theme_mod() falls back to whatever the caller passes, not to the default registered
 * on the Customizer control, so both sides read this one function - otherwise the shipped
 * default and the dashboard's idea of it drift apart silently.
 */
function wa_default_form_mode() {
	return 'hubspot';
}

/**
 * Which form the contact section renders: theme, hubspot or shortcode.
 *
 * Resolves to the effective mode rather than the stored one - a HubSpot embed with no
 * portal/form GUID, or a shortcode setting left empty, would render an empty box, so
 * both fall back to the theme form. The Leads screen warns when that happens.
 */
function wa_form_mode() {
	$mode = get_theme_mod( 'wa_form_mode', wa_default_form_mode() );
	if ( ! in_array( $mode, array( 'theme', 'hubspot', 'shortcode' ), true ) ) {
		return 'theme';
	}
	if ( 'hubspot' === $mode && ( '' === wa_hubspot_setting( 'portal_id' ) || '' === wa_hubspot_setting( 'form_id' ) ) ) {
		return 'theme';
	}
	if ( 'shortcode' === $mode && '' === trim( (string) get_theme_mod( 'wa_form_shortcode', '' ) ) ) {
		return 'theme';
	}
	return $mode;
}

/**
 * A HubSpot connection value: portal_id, form_id, signup_form_id or region.
 *
 * Resolution order is a wp-config.php constant, then an environment variable, then the
 * Customizer, then the shipped default - so QA can point at a test form without a
 * database write, the way the sibling Drive Assure theme does it:
 *
 *   define( 'WA_HUBSPOT_FORM_ID', '...' );   // or the same name in the environment
 *
 * None of these are secrets: HubSpot's embed snippet puts all of them in the page
 * source, so they are safe as defaults. A private-app token would not be, and does not
 * belong here. signup_form_id is the footer's email sign-up form (WB-1430).
 */
function wa_hubspot_setting( $key ) {
	$defaults = array(
		'portal_id'      => '244193529',
		'form_id'        => 'd5b444a0-2484-43ed-962d-96b5d500c4f8',
		'signup_form_id' => '5342fa91-5626-483f-9582-935882c69820',
		'region'         => 'na2',
	);
	if ( ! isset( $defaults[ $key ] ) ) {
		return '';
	}

	$name = 'WA_HUBSPOT_' . strtoupper( $key );
	if ( defined( $name ) && '' !== trim( (string) constant( $name ) ) ) {
		return trim( (string) constant( $name ) );
	}
	$env = getenv( $name );
	if ( is_string( $env ) && '' !== trim( $env ) ) {
		return trim( $env );
	}

	return wa_opt( 'wa_hubspot_' . $key, $defaults[ $key ] );
}

/** The region's HubSpot host, e.g. api-na2.hsforms.com or js-na2.hsforms.net. */
function wa_hubspot_host( $prefix, $domain ) {
	$region = preg_replace( '/[^a-z0-9]/', '', strtolower( wa_hubspot_setting( 'region' ) ) );
	$base   = ( '' === $region || 'na1' === $region ) ? $prefix : $prefix . '-' . $region;
	return $base . '.' . $domain;
}

/** URL of HubSpot's per-portal embed script, or '' when there is no portal to embed. */
function wa_hubspot_embed_script() {
	$portal = wa_hubspot_setting( 'portal_id' );
	if ( '' === $portal ) {
		return '';
	}
	return 'https://' . wa_hubspot_host( 'js', 'hsforms.net' ) . '/forms/embed/' . rawurlencode( $portal ) . '.js';
}

/**
 * Shipped copy for the footer email sign-up (WB-1430). The footer and the Customizer
 * both read it, for the same reason as wa_default_form_mode().
 */
function wa_signup_default( $key ) {
	$defaults = array(
		'wa_footer_signup_title' => __( 'Get Way Advantage updates', 'wayadvantage' ),
		'wa_footer_signup_text'  => __( 'News and product updates from Way Advantage, by email. Unsubscribe at any time.', 'wayadvantage' ),
		'wa_footer_tagline'            => __( "Let’s get you\nset up for success.", 'wayadvantage' ),
		'wa_footer_signup_label'       => __( 'Email', 'wayadvantage' ),
		'wa_footer_signup_placeholder' => '',
		'wa_footer_signup_button'      => __( 'Submit', 'wayadvantage' ),
		'wa_footer_signup_success'     => __( 'Thanks - you’re subscribed.', 'wayadvantage' ),
	);
	return $defaults[ $key ] ?? '';
}

/**
 * Whether the footer shows the email sign-up. The embed needs the portal and the sign-up
 * form GUID, so clearing the GUID in the Customizer takes the block off every page.
 */
function wa_signup_enabled() {
	return '' !== wa_hubspot_setting( 'portal_id' ) && '' !== wa_hubspot_setting( 'signup_form_id' );
}

/**
 * Whether the footer sign-up is the theme's own field (posted through WordPress) rather than
 * HubSpot's embed. It follows the Lead form type, so one setting decides both forms.
 */
function wa_signup_native() {
	return wa_signup_enabled() && 'theme' === wa_form_mode();
}

/** Default options for the contact form's State select. */
function wa_us_states() {
	return array( 'Alabama', 'Alaska', 'Arizona', 'Arkansas', 'California', 'Colorado', 'Connecticut', 'Delaware', 'District of Columbia', 'Florida', 'Georgia', 'Hawaii', 'Idaho', 'Illinois', 'Indiana', 'Iowa', 'Kansas', 'Kentucky', 'Louisiana', 'Maine', 'Maryland', 'Massachusetts', 'Michigan', 'Minnesota', 'Mississippi', 'Missouri', 'Montana', 'Nebraska', 'Nevada', 'New Hampshire', 'New Jersey', 'New Mexico', 'New York', 'North Carolina', 'North Dakota', 'Ohio', 'Oklahoma', 'Oregon', 'Pennsylvania', 'Rhode Island', 'South Carolina', 'South Dakota', 'Tennessee', 'Texas', 'Utah', 'Vermont', 'Virginia', 'Washington', 'West Virginia', 'Wisconsin', 'Wyoming' );
}

/**
 * A stat value ("Up to 55%", "30 days") as escaped HTML with its words in a smaller span, so
 * the number leads. Values without a digit ("Millions") stay as plain text, full size.
 */
function wa_stat_html( $value ) {
	$value = (string) $value;
	if ( ! preg_match( '/\d/', $value ) ) {
		return esc_html( $value );
	}
	// Word runs not glued to a digit, so a unit like the M in "11M+" stays full size.
	$parts = preg_split( '/((?<![\d\p{L}])\p{L}+(?:\s+\p{L}+)*)/u', $value, -1, PREG_SPLIT_DELIM_CAPTURE );
	$html  = '';
	foreach ( $parts as $i => $part ) {
		$html .= $i % 2 ? '<span class="wa-stat-word">' . esc_html( $part ) . '</span>' : esc_html( $part );
	}
	return $html;
}
