<?php
/**
 * Site hygiene from the WB-1799 audit of autobenefits.com.
 *
 * - Usernames stay private. /wp-json/wp/v2/users listed every account to anyone (two are
 *   built from staff email addresses), /?author=1 redirected to /author/<username>/, and the
 *   sitemap and oEmbed responses carried the same names. The users routes now need a login,
 *   author archives are a 404, and the users sitemap and oEmbed author fields are gone.
 * - No WordPress version in the page head or feeds.
 * - Every page gets a meta description and Open Graph / Twitter tags (there is no SEO
 *   plugin), and the Home title gets a tagline when Settings > General leaves it empty.
 * - One time, WordPress's untouched "Hello world!" sample post goes to the Trash.
 *
 * xmlrpc.php, readme.html, license.txt and wp-config-sample.php are denied in .htaccess.
 *
 * @package autobenefits
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ---- Usernames ----------------------------------------------------------------------- */

add_filter(
	'rest_endpoints',
	function ( $endpoints ) {
		// The block editor still gets them: it only asks once someone is logged in.
		if ( ! is_user_logged_in() ) {
			unset( $endpoints['/wp/v2/users'], $endpoints['/wp/v2/users/(?P<id>[\d]+)'] );
		}
		return $endpoints;
	}
);

/** Author archives are a 404 - before redirect_canonical can send ?author=1 to /author/<username>/. */
function autobenefits_no_author_archives() {
	if ( is_author() || isset( $_GET['author'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		global $wp_query;
		$wp_query->set_404();
		status_header( 404 );
		nocache_headers();
	}
}
add_action( 'template_redirect', 'autobenefits_no_author_archives', 1 );

add_filter(
	'wp_sitemaps_add_provider',
	function ( $provider, $name ) {
		return 'users' === $name ? false : $provider;
	},
	10,
	2
);

add_filter(
	'oembed_response_data',
	function ( $data ) {
		unset( $data['author_name'], $data['author_url'] );
		return $data;
	}
);

/* ---- Version ------------------------------------------------------------------------- */

remove_action( 'wp_head', 'wp_generator' );
add_filter( 'the_generator', '__return_empty_string' );

/* ---- Description, Open Graph, title -------------------------------------------------- */

/** Home's subtitle until someone sets Settings > General > Tagline. Words from the Home hero. */
function autobenefits_default_tagline() {
	return __( 'Roadside and driver benefits for VSC providers and franchise dealers', 'autobenefits' );
}

add_filter(
	'option_blogdescription',
	function ( $tagline ) {
		// Not in wp-admin, where Settings > General would show it as if it had been saved.
		return '' === trim( (string) $tagline ) && ! is_admin() ? autobenefits_default_tagline() : $tagline;
	}
);

/**
 * A page's description: its excerpt, else the first sentence-like paragraph in it (the pages
 * are template HTML, so the first text is an eyebrow label, not a sentence), at most ~155
 * characters; the tagline when there is neither. '' on archives and other non-page views.
 */
function autobenefits_meta_description() {
	if ( is_singular() ) {
		$post = get_queried_object();
		$text = has_excerpt( $post ) ? $post->post_excerpt : '';
		if ( '' === $text && preg_match_all( '~<p[^>]*>(.*?)</p>~is', strip_shortcodes( $post->post_content ), $paras ) ) {
			foreach ( $paras[1] as $para ) {
				$para = trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( $para ) ) );
				// A sentence, not an eyebrow label or a "Version: 2.0" line.
				if ( strlen( $para ) >= 60 && preg_match( '/[.!?]/', $para ) ) {
					$text = $para;
					break;
				}
			}
		}
		if ( '' === $text ) {
			// Resources and other pages with no prose of their own.
			$text = get_bloginfo( 'description' );
		}
	} elseif ( is_front_page() || is_home() ) {
		$text = get_bloginfo( 'description' );
	} else {
		return '';
	}
	$text = html_entity_decode( trim( (string) $text ), ENT_QUOTES, 'UTF-8' );
	if ( strlen( $text ) > 155 ) {
		$text = preg_replace( '/\s+\S*$/', '', substr( $text, 0, 155 ) ) . '…';
	}
	return $text;
}

function autobenefits_social_meta() {
	if ( is_404() || is_search() ) {
		return;
	}
	$description = autobenefits_meta_description();
	$url         = is_singular() ? wp_get_canonical_url() : home_url( add_query_arg( array() ) );
	$image       = is_singular() && has_post_thumbnail() ? get_the_post_thumbnail_url( null, 'large' ) : get_site_icon_url( 512 );
	$type        = is_singular( array( 'post', 'ab_resource' ) ) ? 'article' : 'website';

	$tags = array(
		array( 'name', 'description', $description ),
		array( 'property', 'og:type', $type ),
		array( 'property', 'og:site_name', get_bloginfo( 'name' ) ),
		array( 'property', 'og:title', wp_get_document_title() ),
		array( 'property', 'og:description', $description ),
		array( 'property', 'og:url', $url ),
		array( 'property', 'og:image', $image ),
		array( 'name', 'twitter:card', is_singular() && has_post_thumbnail() ? 'summary_large_image' : 'summary' ),
	);
	foreach ( $tags as $tag ) {
		if ( '' !== (string) $tag[2] ) {
			printf( '<meta %s="%s" content="%s">' . "\n", $tag[0], esc_attr( $tag[1] ), esc_attr( $tag[2] ) );
		}
	}
}
add_action( 'wp_head', 'autobenefits_social_meta', 5 );

/* ---- One time: the sample post ------------------------------------------------------- */

/**
 * Trash "Hello world!" if it is still WordPress's own sample post (its comment goes with it).
 * A post someone has rewritten under that slug is left alone. Returns report lines.
 */
function autobenefits_wb1799_hello_world( $dry_run = false ) {
	$post = get_page_by_path( 'hello-world', OBJECT, 'post' );
	if ( ! $post || 'trash' === $post->post_status ) {
		return array( 'lines' => array( 'ok hello-world: not present' ), 'failed' => false );
	}
	if ( false === strpos( $post->post_content, 'Welcome to WordPress. This is your first post.' ) ) {
		return array( 'lines' => array( "skip hello-world (post {$post->ID}): content was edited - left alone" ), 'failed' => false );
	}
	if ( $dry_run ) {
		return array( 'lines' => array( "would trash hello-world (post {$post->ID})" ), 'failed' => false );
	}
	return wp_trash_post( $post->ID )
		? array( 'lines' => array( "trashed hello-world (post {$post->ID})" ), 'failed' => false )
		: array( 'lines' => array( "FAILED hello-world (post {$post->ID})" ), 'failed' => true );
}

/** Runs once on init. Claims the run first; releases it on failure, so it retries. */
function autobenefits_wb1799_hello_world_once() {
	if ( get_option( 'autobenefits_wb1799_hello_world' ) ) {
		return;
	}
	if ( ! add_option( 'autobenefits_wb1799_hello_world', 'running', '', false ) ) {
		return;
	}
	$result = autobenefits_wb1799_hello_world();
	foreach ( $result['lines'] as $line ) {
		error_log( '[autobenefits] WB-1799 cleanup: ' . $line );
	}
	if ( $result['failed'] ) {
		delete_option( 'autobenefits_wb1799_hello_world' );
		return;
	}
	update_option( 'autobenefits_wb1799_hello_world', gmdate( 'c' ), false );
}
add_action( 'init', 'autobenefits_wb1799_hello_world_once', 46 );

if ( defined( 'WP_CLI' ) && WP_CLI ) {
	WP_CLI::add_command(
		'autobenefits wb1799-hello-world',
		function ( $args, $assoc ) {
			$result = autobenefits_wb1799_hello_world( ! empty( $assoc['dry-run'] ) );
			foreach ( $result['lines'] as $line ) {
				WP_CLI::log( $line );
			}
			$result['failed'] ? WP_CLI::error( 'The sample post could not be trashed.' ) : WP_CLI::success( 'Done.' );
		},
		array( 'shortdesc' => 'Trash WordPress\'s untouched "Hello world!" sample post. --dry-run only reports.' )
	);
}
