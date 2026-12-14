<?php
/**
 * Developer portal at /developer (WB-1413), the same portal as wayadvantage.com's (WB-1412).
 *
 * The portal is a tree of ordinary Pages. The hub is /developer ("Auto Benefits - Developer
 * hub" template); product lines sit under it with the same template, and each API is a page
 * under its product line ("Auto Benefits - API reference"). developer-tree.php reads the
 * tree, openapi.php renders an API page's OpenAPI spec and developer-setup.php creates the
 * draft pages once. This file has the pages' fields, the icons, the assets and the
 * [autobenefits_developer_link] shortcode the home page uses.
 *
 * @package autobenefits
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** A page field, trimmed; $fallback when it is empty. */
function autobenefits_dev_field( $key, $post_id = 0, $fallback = '' ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	$value   = $post_id ? trim( (string) get_post_meta( $post_id, $key, true ) ) : '';
	return '' === $value ? $fallback : $value;
}

/** A button link, or '' when its label is empty - clearing the label hides the button. */
function autobenefits_dev_cta( $label, $url, $classes ) {
	$label = trim( (string) $label );
	if ( '' === $label ) {
		return '';
	}
	return sprintf( '<a class="%s" href="%s">%s</a>', esc_attr( $classes ), esc_url( autobenefits_menu_url( $url ? $url : '#' ) ), esc_html( $label ) );
}

/** The icons the portal draws (Lucide, ISC licence), inline - no icon font or script. */
function autobenefits_dev_icons() {
	return array(
		'arrow-right'    => '<path d="M5 12h14"/><path d="m12 5 7 7-7 7"/>',
		'check'          => '<path d="M20 6 9 17l-5-5"/>',
		'clock'          => '<circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/>',
		'code'           => '<path d="m16 18 6-6-6-6"/><path d="m8 6-6 6 6 6"/>',
		'copy'           => '<rect width="14" height="14" x="8" y="8" rx="2" ry="2"/><path d="M4 16c-1.1 0-2-.9-2-2V4c0-1.1.9-2 2-2h10c1.1 0 2 .9 2 2"/>',
		'download'       => '<path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><path d="m7 10 5 5 5-5"/><path d="M12 15V3"/>',
		'droplets'       => '<path d="M7 16.3c2.2 0 4-1.83 4-4.05 0-1.16-.57-2.26-1.71-3.19S7.29 6.75 7 5.3c-.29 1.45-1.14 2.84-2.29 3.76S3 11.1 3 12.25c0 2.22 1.8 4.05 4 4.05z"/><path d="M12.56 6.6A10.97 10.97 0 0 0 14 3.02c.5 2.5 2 4.9 4 6.5s3 3.5 3 5.5a6.98 6.98 0 0 1-11.91 4.97"/>',
		'fuel'           => '<path d="M3 22h12"/><path d="M4 9h10"/><path d="M14 22V4a2 2 0 0 0-2-2H6a2 2 0 0 0-2 2v18"/><path d="M14 13h2a2 2 0 0 1 2 2v2a2 2 0 0 0 2 2a2 2 0 0 0 2-2V9.83a2 2 0 0 0-.59-1.42L18 5"/>',
		'id-card'        => '<path d="M16 10h2"/><path d="M16 14h2"/><path d="M6.17 15a3 3 0 0 1 5.66 0"/><circle cx="9" cy="11" r="2"/><rect x="2" y="5" width="20" height="14" rx="2"/>',
		'layout-grid'    => '<rect width="7" height="7" x="3" y="3" rx="1"/><rect width="7" height="7" x="14" y="3" rx="1"/><rect width="7" height="7" x="14" y="14" rx="1"/><rect width="7" height="7" x="3" y="14" rx="1"/>',
		'life-buoy'      => '<circle cx="12" cy="12" r="10"/><path d="m4.93 4.93 4.24 4.24"/><path d="m14.83 9.17 4.24-4.24"/><path d="m14.83 14.83 4.24 4.24"/><path d="m9.17 14.83-4.24 4.24"/><circle cx="12" cy="12" r="4"/>',
		'link'           => '<path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/>',
		'menu'           => '<path d="M4 12h16"/><path d="M4 6h16"/><path d="M4 18h16"/>',
		'moon'           => '<path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/>',
		'search'         => '<circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>',
		'square-parking' => '<rect width="18" height="18" x="3" y="3" rx="2"/><path d="M9 17V7h4a3 3 0 0 1 0 6H9"/>',
		'sun'            => '<circle cx="12" cy="12" r="4"/><path d="M12 2v2"/><path d="M12 20v2"/><path d="m4.93 4.93 1.41 1.41"/><path d="m17.66 17.66 1.41 1.41"/><path d="M2 12h2"/><path d="M20 12h2"/><path d="m6.34 17.66-1.41 1.41"/><path d="m19.07 4.93-1.41 1.41"/>',
		'wrench'         => '<path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/>',
		'zap'            => '<path d="M4 14a1 1 0 0 1-.78-1.63l9.9-10.2a.5.5 0 0 1 .86.46l-1.92 6.02A1 1 0 0 0 13 10h7a1 1 0 0 1 .78 1.63l-9.9 10.2a.5.5 0 0 1-.86-.46l1.92-6.02A1 1 0 0 0 11 14z"/>',
	);
}

/** An inline SVG icon; an unknown name draws "code". */
function autobenefits_dev_icon( $name, $size = 20 ) {
	$icons = autobenefits_dev_icons();
	$name  = sanitize_key( str_replace( '_', '-', (string) $name ) );
	return sprintf(
		'<svg class="ab-icon" width="%1$d" height="%1$d" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">%2$s</svg>',
		(int) $size,
		$icons[ $name ] ?? $icons['code']
	);
}

/** Whether this request shows a portal page. */
function autobenefits_dev_is_portal() {
	return is_page() && in_array( get_page_template_slug( get_queried_object_id() ), array( AUTOBENEFITS_DEV_HUB, AUTOBENEFITS_DEV_API ), true );
}

/** The portal's stylesheet and script, on its pages only. */
function autobenefits_dev_assets() {
	if ( ! autobenefits_dev_is_portal() ) {
		return;
	}
	wp_enqueue_style( 'autobenefits-developer', get_template_directory_uri() . '/css/developer.css', array( 'autobenefits' ), AUTOBENEFITS_VERSION );
	wp_enqueue_script( 'autobenefits-developer', get_template_directory_uri() . '/js/developer.js', array(), AUTOBENEFITS_VERSION, true );
}
add_action( 'wp_enqueue_scripts', 'autobenefits_dev_assets', 20 );

/** A hub page's fields: the hero copy and its buttons. Product lines use the intro only. */
function autobenefits_dev_hub_fields() {
	return array(
		array( 'eyebrow', 'Eyebrow', 'text' ),
		array( 'heading', 'Heading', 'textarea', 'Leave empty to use the page title.' ),
		array( 'intro', 'Intro', 'textarea', 'On a product-line page this also shows under its heading on the main hub.' ),
		array( 'cta_label', 'Button label', 'text', 'The main hub\'s button is also offered on "coming soon" API pages.' ),
		array( 'cta_url', 'Button link', 'text', 'e.g. /#demo, a full URL or a mailto: address.' ),
		array( 'cta2_label', 'Second button label', 'text', 'Leave empty to hide the button.' ),
		array( 'cta2_url', 'Second button link', 'text' ),
	);
}

/** An API page's fields. The OpenAPI spec has its own box (autobenefits_dev_spec_box()). */
function autobenefits_dev_api_fields() {
	return array(
		array( 'status', 'Status', autobenefits_dev_statuses(), '"Coming soon" APIs are listed on the hub but not linked.' ),
		array( 'section', 'Section', 'text', 'The heading this API sits under within its product line, e.g. "Membership onboarding", "Vertical access" or "Per vertical, no membership". APIs with the same text are grouped together; type a new one to start a section.' ),
		array( 'summary', 'Summary', 'textarea', 'One sentence, shown on the hub card and under the page title.' ),
		array( 'icon', 'Icon', 'text', 'For the hub card: ' . implode( ', ', array_keys( autobenefits_dev_icons() ) ) . '.' ),
	);
}

add_action(
	'add_meta_boxes',
	function ( $post_type, $post ) {
		if ( 'page' !== $post_type || ! $post ) {
			return;
		}
		$template = get_page_template_slug( $post->ID );
		if ( AUTOBENEFITS_DEV_HUB === $template ) {
			add_meta_box( 'autobenefits_dev', 'Developer hub', 'autobenefits_render_fields_box', 'page', 'normal', 'high', array( 'prefix' => 'autobenefits_dev_', 'fields' => autobenefits_dev_hub_fields() ) );
		}
		if ( AUTOBENEFITS_DEV_API === $template ) {
			add_meta_box( 'autobenefits_api', 'API page', 'autobenefits_render_fields_box', 'page', 'normal', 'high', array( 'prefix' => 'autobenefits_api_', 'fields' => autobenefits_dev_api_fields() ) );
			add_meta_box( 'autobenefits_api_spec', 'OpenAPI spec (JSON)', 'autobenefits_dev_spec_box', 'page', 'normal', 'high' );
		}
	},
	10,
	2
);

/** The spec box: a code field, with the last save's rejection above it. */
function autobenefits_dev_spec_box( $post ) {
	$error = (string) get_post_meta( $post->ID, '_autobenefits_api_spec_error', true );
	if ( $error ) {
		printf( '<p style="margin: 0 0 6px; color: #b32d2e; font-weight: 600">%s</p>', esc_html( $error ) );
	}
	printf(
		'<textarea class="large-text" id="autobenefits_api_spec" name="autobenefits_api_spec" rows="18" spellcheck="false" style="font-family: Menlo, Consolas, monospace; font-size: 12px; line-height: 1.5; tab-size: 2">%s</textarea>',
		esc_textarea( (string) get_post_meta( $post->ID, 'autobenefits_api_spec', true ) )
	);
	echo '<p class="description">Paste the OpenAPI 3 spec from engineering, as JSON. The endpoints, data models and errors are built from it; the page body holds the guides. Invalid JSON is not saved - the previous spec is kept.</p>';
}

add_action(
	'save_post_page',
	function ( $post_id ) {
		if ( ! isset( $_POST['autobenefits_fields_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['autobenefits_fields_nonce'] ), 'autobenefits_fields' ) ) {
			return;
		}
		if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}
		$template = get_page_template_slug( $post_id );
		if ( AUTOBENEFITS_DEV_HUB === $template ) {
			list( $prefix, $fields ) = array( 'autobenefits_dev_', autobenefits_dev_hub_fields() );
		} elseif ( AUTOBENEFITS_DEV_API === $template ) {
			list( $prefix, $fields ) = array( 'autobenefits_api_', autobenefits_dev_api_fields() );
		} else {
			return;
		}
		foreach ( $fields as $f ) {
			$name = $prefix . $f[0];
			$raw  = isset( $_POST[ $name ] ) ? wp_unslash( $_POST[ $name ] ) : '';
			if ( is_array( $f[2] ) ) {
				$clean = array_key_exists( $raw, $f[2] ) ? $raw : (string) array_key_first( $f[2] );
			} elseif ( 'textarea' === $f[2] ) {
				$clean = sanitize_textarea_field( $raw );
			} elseif ( str_ends_with( $f[0], '_url' ) ) {
				$clean = esc_url_raw( $raw, array( 'http', 'https', 'mailto' ) );
			} else {
				$clean = sanitize_text_field( $raw );
			}
			update_post_meta( $post_id, $name, $clean );
		}

		if ( AUTOBENEFITS_DEV_API !== $template || ! isset( $_POST['autobenefits_api_spec'] ) ) {
			return;
		}
		// Stored re-encoded from the parsed value, never as typed, and only ever printed
		// escaped (openapi.php). Invalid JSON, or a spec the page can't render, keeps the
		// last good spec.
		$raw = trim( (string) wp_unslash( $_POST['autobenefits_api_spec'] ) );
		if ( '' === $raw ) {
			delete_post_meta( $post_id, 'autobenefits_api_spec' );
			delete_post_meta( $post_id, '_autobenefits_api_spec_error' );
			return;
		}
		$spec    = json_decode( $raw, true );
		$problem = JSON_ERROR_NONE !== json_last_error() ? sprintf( 'this is not valid JSON (%s)', json_last_error_msg() ) : autobenefits_api_spec_problem( $spec );
		if ( '' !== $problem ) {
			update_post_meta( $post_id, '_autobenefits_api_spec_error', 'Not saved - ' . $problem . '. The previous version is shown.' );
			return;
		}
		update_post_meta( $post_id, 'autobenefits_api_spec', wp_slash( autobenefits_api_spec_json( $raw ) ) );
		delete_post_meta( $post_id, '_autobenefits_api_spec_error' );
	}
);

/** The published hub (/developer), or 0. */
function autobenefits_dev_hub_id() {
	$id = autobenefits_dev_find( 'developer' );
	return $id && 'publish' === get_post_status( $id ) && AUTOBENEFITS_DEV_HUB === get_page_template_slug( $id ) ? $id : 0;
}

/**
 * [autobenefits_developer_link]See the endpoints[/autobenefits_developer_link] - a link to
 * the portal that only appears once the hub is published, so the home page never links to
 * a draft (a 404 for visitors).
 */
add_shortcode(
	'autobenefits_developer_link',
	function ( $atts, $content = '' ) {
		$hub   = autobenefits_dev_hub_id();
		$label = trim( wp_strip_all_tags( (string) $content ) );
		if ( ! $hub || '' === $label ) {
			return '';
		}
		return sprintf(
			'<a class="ab-x70" href="%s" style="display: inline-flex; align-items: center; gap: 6px; margin-top: 18px; font-size: 14px; font-weight: 600; color: #101223">%s %s</a>',
			esc_url( get_permalink( $hub ) ),
			esc_html( $label ),
			autobenefits_dev_icon( 'arrow-right', 15 )
		);
	}
);
