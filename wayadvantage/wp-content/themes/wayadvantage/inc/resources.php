<?php
/**
 * Resources hub (WB-1207): blogs, case studies and white papers.
 *
 * Unlike the other wa_* types these are public pages, so they get their own permalinks:
 * /resources/<type>/<slug>/, where <type> is the post's Resource type term (blog,
 * case-studies, white-papers). The /resources/ landing page itself is an ordinary Page
 * using the "Resources" template, so its copy is edited on that page's own screen.
 *
 * The types are terms, not code: adding a term in Resources > Resource types adds a tab
 * to the landing page. Each term carries the label its cards show and its card link text.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Bump when the rewrite rules below change, so they are flushed once on the next load. */
define( 'WA_RESOURCES_REWRITE_VERSION', '1' );

add_action( 'init', function () {
	register_taxonomy( 'wa_resource_type', 'wa_resource', array(
		'labels'            => array(
			'name'          => __( 'Resource types', 'wayadvantage' ),
			'singular_name' => __( 'Resource type', 'wayadvantage' ),
			'add_new_item'  => __( 'Add resource type', 'wayadvantage' ),
			'edit_item'     => __( 'Edit resource type', 'wayadvantage' ),
			'menu_name'     => __( 'Resource types', 'wayadvantage' ),
		),
		'description'       => __( 'One tab per type on the Resources page. The name is the tab label.', 'wayadvantage' ),
		'public'            => false,
		'show_ui'           => true,
		'show_in_rest'      => true,
		'show_admin_column' => true,
		'hierarchical'      => true,
		'rewrite'           => false,
	) );

	register_taxonomy( 'wa_resource_industry', 'wa_resource', array(
		'labels'            => array(
			'name'          => __( 'Industries', 'wayadvantage' ),
			'singular_name' => __( 'Industry', 'wayadvantage' ),
			'add_new_item'  => __( 'Add industry', 'wayadvantage' ),
			'edit_item'     => __( 'Edit industry', 'wayadvantage' ),
			'menu_name'     => __( 'Industries', 'wayadvantage' ),
		),
		'description'       => __( 'The industry tag shown on each resource card.', 'wayadvantage' ),
		'public'            => false,
		'show_ui'           => true,
		'show_in_rest'      => true,
		'show_admin_column' => true,
		'hierarchical'      => true,
		'rewrite'           => false,
	) );

	register_post_type( 'wa_resource', array(
		'labels'              => array(
			'name'          => __( 'Resources', 'wayadvantage' ),
			'singular_name' => __( 'Resource', 'wayadvantage' ),
			'add_new_item'  => __( 'Add Resource', 'wayadvantage' ),
			'edit_item'     => __( 'Edit Resource', 'wayadvantage' ),
			'menu_name'     => __( 'Resources', 'wayadvantage' ),
		),
		'description'         => __( 'Blogs, case studies and white papers listed on the Resources page. The card summary is the Excerpt and the card image is the Featured image.', 'wayadvantage' ),
		'public'              => true,
		'show_ui'             => true,
		'show_in_menu'        => true,
		'show_in_rest'        => true,
		'menu_icon'           => 'dashicons-book-alt',
		'supports'            => array( 'title', 'editor', 'excerpt', 'thumbnail', 'author', 'revisions' ),
		'taxonomies'          => array( 'wa_resource_type', 'wa_resource_industry' ),
		'hierarchical'        => false,
		'has_archive'         => false,
		'exclude_from_search' => false,
		'rewrite'             => array(
			'slug'       => 'resources/%wa_resource_type%',
			'with_front' => false,
		),
	) );

	add_rewrite_tag( '%wa_resource_type%', '([^/]+)' );

	if ( get_option( 'wa_resources_rewrite_version' ) !== WA_RESOURCES_REWRITE_VERSION ) {
		flush_rewrite_rules( false );
		update_option( 'wa_resources_rewrite_version', WA_RESOURCES_REWRITE_VERSION, false );
	}
}, 20 );

/** The post's first Resource type term, or null. */
function wa_resource_type_term( $post_id ) {
	$terms = get_the_terms( $post_id, 'wa_resource_type' );
	if ( ! $terms || is_wp_error( $terms ) ) {
		return null;
	}
	return $terms[0];
}

/** Fill %wa_resource_type% in a resource's permalink with its type's slug. */
add_filter( 'post_type_link', function ( $link, $post ) {
	if ( 'wa_resource' !== $post->post_type || false === strpos( $link, '%wa_resource_type%' ) ) {
		return $link;
	}
	$term = wa_resource_type_term( $post->ID );
	return str_replace( '%wa_resource_type%', $term ? $term->slug : 'item', $link );
}, 10, 2 );

/**
 * Term fields for Resource types: the label on each card ("Blog") and the card link text
 * ("Read article"). The term name is the plural tab label ("Blogs").
 */
function wa_resource_type_fields() {
	return array(
		'wa_card_label' => array(
			'label' => __( 'Card label', 'wayadvantage' ),
			'help'  => __( 'Shown on each card, e.g. "Blog". The term name above is the tab label, e.g. "Blogs".', 'wayadvantage' ),
		),
		'wa_cta_label'  => array(
			'label' => __( 'Card link text', 'wayadvantage' ),
			'help'  => __( 'e.g. "Read article", "Read case study", "Download white paper".', 'wayadvantage' ),
		),
	);
}

add_action( 'wa_resource_type_add_form_fields', function () {
	foreach ( wa_resource_type_fields() as $key => $field ) {
		printf(
			'<div class="form-field"><label for="%1$s">%2$s</label><input type="text" id="%1$s" name="%1$s" value=""><p>%3$s</p></div>',
			esc_attr( $key ),
			esc_html( $field['label'] ),
			esc_html( $field['help'] )
		);
	}
	wp_nonce_field( 'wa_resource_type_meta', 'wa_resource_type_nonce' );
} );

add_action( 'wa_resource_type_edit_form_fields', function ( $term ) {
	foreach ( wa_resource_type_fields() as $key => $field ) {
		printf(
			'<tr class="form-field"><th scope="row"><label for="%1$s">%2$s</label></th><td><input type="text" id="%1$s" name="%1$s" value="%3$s"><p class="description">%4$s</p></td></tr>',
			esc_attr( $key ),
			esc_html( $field['label'] ),
			esc_attr( (string) get_term_meta( $term->term_id, $key, true ) ),
			esc_html( $field['help'] )
		);
	}
	wp_nonce_field( 'wa_resource_type_meta', 'wa_resource_type_nonce' );
} );

$wa_save_resource_type = function ( $term_id ) {
	if ( ! isset( $_POST['wa_resource_type_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['wa_resource_type_nonce'] ), 'wa_resource_type_meta' ) ) {
		return;
	}
	if ( ! current_user_can( 'manage_categories' ) ) {
		return;
	}
	foreach ( array_keys( wa_resource_type_fields() ) as $key ) {
		if ( isset( $_POST[ $key ] ) ) {
			update_term_meta( $term_id, $key, sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) );
		}
	}
};
add_action( 'created_wa_resource_type', $wa_save_resource_type );
add_action( 'edited_wa_resource_type', $wa_save_resource_type );

/**
 * Everything a card needs about one resource, read once. Labels come from the type term;
 * a blank term field simply leaves that piece out.
 */
function wa_resource_card( $post ) {
	$term     = wa_resource_type_term( $post->ID );
	$industry = get_the_terms( $post->ID, 'wa_resource_industry' );
	return array(
		'id'       => $post->ID,
		'title'    => get_the_title( $post ),
		'url'      => get_permalink( $post ),
		'summary'  => has_excerpt( $post ) ? get_the_excerpt( $post ) : '',
		// Original file, not a resized copy - see voices.php (WB-1041).
		'image'    => get_the_post_thumbnail_url( $post->ID, 'full' ),
		'alt'      => (string) get_post_meta( (int) get_post_thumbnail_id( $post->ID ), '_wp_attachment_image_alt', true ),
		'type'     => $term ? $term->slug : '',
		'label'    => $term ? (string) get_term_meta( $term->term_id, 'wa_card_label', true ) : '',
		'cta'      => $term ? (string) get_term_meta( $term->term_id, 'wa_cta_label', true ) : '',
		'industry' => ( $industry && ! is_wp_error( $industry ) ) ? $industry[0]->name : '',
	);
}

/** The published Resources landing page's ID, or 0. */
function wa_resources_page_id() {
	$pages = get_pages( array(
		'meta_key'   => '_wp_page_template',
		'meta_value' => 'page-templates/resources.php',
		'number'     => 1,
	) );
	return $pages ? (int) $pages[0]->ID : 0;
}

/**
 * /resources/<type>/ is not a page - a type is the ?type= filter on the Resources page - so
 * the address fell through to the blog index and showed "Hello world!" (WB-1801). A known
 * type now goes to its filtered list and anything else at that depth is a 404. A page
 * actually published at such an address is left alone.
 */
function wa_resources_type_redirect() {
	if ( is_singular() ) {
		return;
	}
	if ( ! preg_match( '~^resources/([^/]+)$~', wa_request_path(), $m ) ) {
		return;
	}
	$term = get_term_by( 'slug', sanitize_title( $m[1] ), 'wa_resource_type' );
	$hub  = wa_resources_page_id();
	if ( $term && $hub ) {
		wp_safe_redirect( add_query_arg( 'type', $term->slug, get_permalink( $hub ) ), 301 );
		exit;
	}
	global $wp_query;
	$wp_query->set_404();
	status_header( 404 );
	nocache_headers();
}
add_action( 'template_redirect', 'wa_resources_type_redirect', 1 );

/** True for the menu item linking to the Resources page while a single resource is shown. */
function wa_is_resources_ancestor( $item ) {
	return is_singular( 'wa_resource' ) && 'page' === $item->object && (int) $item->object_id === wa_resources_page_id();
}

/**
 * Keep the Resources menu item highlighted on a single resource. WordPress already marks
 * it current (and sets aria-current) on the landing page itself.
 */
add_filter( 'nav_menu_css_class', function ( $classes, $item ) {
	if ( wa_is_resources_ancestor( $item ) ) {
		$classes[] = 'current-menu-ancestor';
	}
	return $classes;
}, 10, 2 );

add_filter( 'nav_menu_link_attributes', function ( $atts, $item ) {
	if ( empty( $atts['aria-current'] ) && wa_is_resources_ancestor( $item ) ) {
		$atts['aria-current'] = 'page';
	}
	return $atts;
}, 10, 2 );

/** The Featured resource picker on the Resources page: every published resource. */
function wa_resource_options() {
	$options = array( '' => __( '- Newest resource -', 'wayadvantage' ) );
	foreach ( get_posts( array(
		'post_type'   => 'wa_resource',
		'post_status' => 'publish',
		'numberposts' => 200,
		'orderby'     => 'date',
		'order'       => 'DESC',
	) ) as $post ) {
		$options[ (string) $post->ID ] = get_the_title( $post );
	}
	return $options;
}
