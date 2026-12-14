<?php
/**
 * Developer portal structure (WB-1412).
 *
 * The portal is a tree of pages. The hub (Developer hub template) is /developer; under it
 * sit product lines (also Developer hub, e.g. /developer/memberships), and under those one
 * page per API (API reference template, e.g. /developer/memberships/onboarding). Adding
 * an API is adding a page in the right place - nothing here names a product or an API.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const WA_DEV_HUB = 'page-templates/developer-hub.php';
const WA_DEV_API = 'page-templates/api-reference.php';

/**
 * An API page's status choices. "Coming soon" comes first so a new page's dropdown starts
 * on it - the same thing an unsaved status means (wa_dev_status()), so saving a new page
 * never makes it live by accident.
 */
function wa_dev_statuses() {
	return array(
		'soon' => __( 'Coming soon', 'wayadvantage' ),
		'beta' => __( 'Beta', 'wayadvantage' ),
		'live' => __( 'Live', 'wayadvantage' ),
	);
}

/** An API page's status key; unset reads as "soon" so an empty page never looks live. */
function wa_dev_status( $post_id ) {
	$status = (string) get_post_meta( $post_id, 'wa_api_status', true );
	return array_key_exists( $status, wa_dev_statuses() ) ? $status : 'soon';
}

/** The status pill, plus a Draft pill an editor sees on unpublished pages. */
function wa_dev_pills( $post ) {
	$status = wa_dev_status( $post->ID );
	$html   = sprintf( '<span class="wa-dev-pill wa-dev-pill--%s">%s</span>', esc_attr( $status ), esc_html( wa_dev_statuses()[ $status ] ) );
	if ( 'publish' !== $post->post_status ) {
		$html .= sprintf( '<span class="wa-dev-pill wa-dev-pill--draft">%s</span>', esc_html__( 'Draft', 'wayadvantage' ) );
	}
	return $html;
}

/** "6 APIs · 1 live · 1 in beta", or "6 APIs · Coming soon" when none is out yet. Escaped. */
function wa_dev_count_label( $apis ) {
	$counts = array_count_values( array_map( function ( $api ) {
		return wa_dev_status( $api->ID );
	}, $apis ) );
	/* translators: %d: number of APIs */
	$parts = array( sprintf( _n( '%d API', '%d APIs', count( $apis ), 'wayadvantage' ), count( $apis ) ) );
	if ( ! empty( $counts['live'] ) ) {
		/* translators: %d: number of live APIs */
		$parts[] = sprintf( __( '%d live', 'wayadvantage' ), $counts['live'] );
	}
	if ( ! empty( $counts['beta'] ) ) {
		/* translators: %d: number of APIs in beta */
		$parts[] = sprintf( __( '%d in beta', 'wayadvantage' ), $counts['beta'] );
	}
	if ( 1 === count( $parts ) ) {
		$parts[] = wa_dev_statuses()['soon'];
	}
	return implode( ' &middot; ', array_map( 'esc_html', $parts ) );
}

/** Whether an API card links to its page: not "coming soon", and visible to this visitor. */
function wa_dev_linkable( $post ) {
	return 'soon' !== wa_dev_status( $post->ID ) && ( 'publish' === $post->post_status || current_user_can( 'edit_post', $post->ID ) );
}

/** The portal root: the top-most Developer hub page at or above this page (0 if none). */
function wa_dev_root( $post_id ) {
	$root = 0;
	foreach ( array_merge( array( (int) $post_id ), get_post_ancestors( $post_id ) ) as $id ) {
		if ( WA_DEV_HUB === get_page_template_slug( $id ) ) {
			$root = (int) $id;
		}
	}
	return $root;
}

/**
 * Child pages this visitor may see: published, plus the unpublished ones an editor previewing
 * may edit (not, say, another author's drafts they can't open).
 */
function wa_dev_children( $parent_id ) {
	$preview = current_user_can( 'edit_pages' );
	$pages   = get_posts( array(
		'post_type'   => 'page',
		'post_parent' => (int) $parent_id,
		'post_status' => $preview ? array( 'publish', 'draft', 'pending', 'private', 'future' ) : array( 'publish' ),
		'orderby'     => array( 'menu_order' => 'ASC', 'title' => 'ASC' ),
		'numberposts' => -1,
	) );
	if ( ! $preview ) {
		return $pages;
	}
	return array_values( array_filter( $pages, function ( $page ) {
		return 'publish' === $page->post_status || current_user_can( 'edit_post', $page->ID );
	} ) );
}

/** The hub section an API page sits in, e.g. "Vertical access"; '' when unset. */
function wa_dev_section( $post_id ) {
	return trim( (string) get_post_meta( $post_id, 'wa_api_section', true ) );
}

/** APIs grouped by hub section, in page order: [ [ 'title' => ..., 'apis' => [ pages ] ], ... ]. */
function wa_dev_sections( $apis ) {
	$sections = array();
	foreach ( $apis as $api ) {
		$title = wa_dev_section( $api->ID );
		if ( ! isset( $sections[ $title ] ) ) {
			$sections[ $title ] = array( 'title' => $title, 'apis' => array() );
		}
		$sections[ $title ]['apis'][] = $api;
	}
	return array_values( $sections );
}

/**
 * The portal under a hub: [ [ 'page' => product line or null, 'apis' => [ pages ],
 * 'sections' => [ [ 'title', 'apis' ], ... ] ], ... ]. API pages directly under the hub
 * form a group with no product line.
 */
function wa_dev_tree( $hub_id ) {
	$is_api = function ( $page ) {
		return WA_DEV_API === get_page_template_slug( $page->ID );
	};
	$groups = array();
	$loose  = array();
	foreach ( wa_dev_children( $hub_id ) as $child ) {
		if ( $is_api( $child ) ) {
			$loose[] = $child;
		} elseif ( WA_DEV_HUB === get_page_template_slug( $child->ID ) ) {
			$groups[] = array( 'page' => $child, 'apis' => array_values( array_filter( wa_dev_children( $child->ID ), $is_api ) ) );
		}
	}
	if ( $loose ) {
		array_unshift( $groups, array( 'page' => null, 'apis' => $loose ) );
	}
	foreach ( $groups as $i => $group ) {
		$groups[ $i ]['sections'] = wa_dev_sections( $group['apis'] );
	}
	return $groups;
}

/** An id for a hub section's heading, e.g. "memberships-vertical-access". */
function wa_dev_section_anchor( $group, $section ) {
	return sanitize_title( ( $group['page'] ? $group['page']->post_name . '-' : '' ) . ( '' !== $section['title'] ? $section['title'] : 'apis' ) );
}

/**
 * Give every <h2> in the page body an id and list them for the sidebar. Ids are unique: the
 * editor's own id is kept unless it is already used, a repeated one gets "-2", "-3"..., and
 * the ids the template uses for its own sections are never reused. A heading with nothing
 * to make an id from gets "section". Returns [ html, [ [ 'id' => ..., 'text' => ... ], ... ] ].
 */
function wa_dev_headings( $html, $reserved = array( 'endpoints', 'models', 'errors' ) ) {
	$found = array();
	$used  = array_fill_keys( $reserved, true );
	$html  = preg_replace_callback( '~<h2([^>]*)>(.*?)</h2>~is', function ( $m ) use ( &$found, &$used ) {
		$text  = trim( wp_strip_all_tags( $m[2] ) );
		$attrs = $m[1];
		$own   = preg_match( '~\bid=(["\'])(.*?)\1~i', $attrs, $id ) ? $id[2] : '';
		$base  = '' !== $own ? $own : sanitize_title( $text );
		$base  = '' !== $base ? $base : 'section';

		$anchor = $base;
		for ( $n = 2; isset( $used[ $anchor ] ); $n++ ) {
			$anchor = $base . '-' . $n;
		}
		if ( '' === $own ) {
			$attrs .= ' id="' . esc_attr( $anchor ) . '"';
		} elseif ( $anchor !== $own ) {
			$attrs = str_replace( $id[0], 'id="' . esc_attr( $anchor ) . '"', $attrs );
		}
		$used[ $anchor ] = true;
		$found[]         = array( 'id' => $anchor, 'text' => $text );
		return '<h2' . $attrs . '>' . $m[2] . '</h2>';
	}, (string) $html );
	return array( $html, $found );
}

/**
 * The portal hub (/developer) once it is published with the Developer hub template, or 0.
 * Links into the portal wait for it, so they never lead visitors to a draft (a 404).
 */
function wa_dev_hub_id() {
	$hub = get_page_by_path( 'developer' );
	return $hub && 'publish' === $hub->post_status && WA_DEV_HUB === get_page_template_slug( $hub ) ? (int) $hub->ID : 0;
}

/**
 * A "see the endpoints" link, e.g. the home page's Embedded API card. Once the hub is
 * published, an empty link or one still pointing at the Embedded API page (the seeded
 * default) goes to the hub instead; any other link an editor set is kept. Until then the
 * link is left as it is.
 */
function wa_dev_link( $url ) {
	$url = trim( (string) $url );
	$hub = wa_dev_hub_id();
	if ( ! $hub ) {
		return $url;
	}
	$target = '' !== $url ? url_to_postid( $url ) : 0;
	if ( '' === $url || ( $target && 'page-templates/embedded-api.php' === get_page_template_slug( $target ) ) ) {
		return get_permalink( $hub );
	}
	return $url;
}

/** "Developers / Way Advantage Memberships" links above a portal page's title. */
function wa_dev_breadcrumb( $post_id ) {
	$crumbs = array();
	$root   = wa_dev_root( $post_id );
	foreach ( array_reverse( get_post_ancestors( $post_id ) ) as $id ) {
		if ( $root && ( (int) $id === $root || in_array( $root, get_post_ancestors( $id ), true ) ) ) {
			$crumbs[] = sprintf( '<a href="%s">%s</a>', esc_url( get_permalink( $id ) ), esc_html( get_the_title( $id ) ) );
		}
	}
	return $crumbs ? '<nav class="wa-dev-crumbs" aria-label="' . esc_attr__( 'Breadcrumb', 'wayadvantage' ) . '">' . implode( '<span aria-hidden="true">/</span>', $crumbs ) . '</nav>' : '';
}
