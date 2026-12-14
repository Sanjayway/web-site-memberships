<?php
/**
 * Site hygiene from the WB-1801 audit of wayadvantage.com (the same fixes as WB-1799 on
 * autobenefits.com).
 *
 * - Usernames stay private. /wp-json/wp/v2/users listed the staff accounts (wayadmin among
 *   them) to anyone, /?author=1 redirected to /author/<username>/, and the sitemap and oEmbed
 *   responses carried the same names. The users routes now need a login, author archives are
 *   a 404, and the users sitemap and oEmbed author fields are gone.
 * - No WordPress version in the page head or feeds. Category, tag and date archives are
 *   noindex (WB-1806).
 * - Every page gets a meta description and Open Graph / Twitter tags (there is no SEO
 *   plugin), and the Home title gets a tagline when Settings > General leaves it empty.
 * - /contact, /demo, /book-a-demo and /pricing go to the contact form on Home while no page
 *   exists at that address, instead of "Page not found".
 * - One time, WordPress's untouched "Hello world!" post and "Sample Page" go to the Trash.
 *
 * xmlrpc.php, readme.html, license.txt and wp-config-sample.php are denied in .htaccess.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ---- Usernames ----------------------------------------------------------------------- */

add_filter(
	'rest_endpoints',
	function ( $endpoints ) {
		// wp-admin still gets them: it only asks once someone is logged in.
		if ( ! is_user_logged_in() ) {
			unset( $endpoints['/wp/v2/users'], $endpoints['/wp/v2/users/(?P<id>[\d]+)'] );
		}
		return $endpoints;
	}
);

/** Author archives are a 404 - before redirect_canonical can send ?author=1 to /author/<username>/. */
function wa_no_author_archives() {
	if ( is_author() || isset( $_GET['author'] ) ) {
		global $wp_query;
		$wp_query->set_404();
		status_header( 404 );
		nocache_headers();
	}
}
add_action( 'template_redirect', 'wa_no_author_archives', 1 );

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

/**
 * Category, tag and date archives are kept out of search results (WB-1806). The site
 * publishes no blog posts of its own - its blog is the Resources hub - so these pages are
 * empty or near-empty: /category/uncategorized/ was still indexed after "Hello world!" went.
 */
add_filter(
	'wp_robots',
	function ( $robots ) {
		if ( is_category() || is_tag() || is_date() ) {
			$robots['noindex'] = true;
			$robots['follow']  = true;
		}
		return $robots;
	}
);

/* ---- Version ------------------------------------------------------------------------- */

remove_action( 'wp_head', 'wp_generator' );
add_filter( 'the_generator', '__return_empty_string' );

/* ---- Contact addresses --------------------------------------------------------------- */

/**
 * Addresses a visitor types or a link guesses for the contact form. Each goes to the form on
 * Home (302, so a page published there later takes over at once) while it would be a 404.
 */
function wa_contact_paths() {
	return array( 'contact', 'contact-us', 'demo', 'book-a-demo', 'pricing' );
}

function wa_contact_redirect() {
	if ( ! is_404() ) {
		return;
	}
	if ( in_array( strtolower( wa_request_path() ), wa_contact_paths(), true ) ) {
		wp_safe_redirect( home_url( '/#talk' ), 302 );
		exit;
	}
}
// Before redirect_canonical (priority 10), which would otherwise guess a similar post.
add_action( 'template_redirect', 'wa_contact_redirect', 2 );

/* ---- Description, Open Graph, title -------------------------------------------------- */

/** Home's subtitle until someone sets Settings > General > Tagline. */
function wa_default_tagline() {
	return __( 'Embedded roadside and car savings for insurers, MGAs and agencies', 'wayadvantage' );
}

add_filter(
	'option_blogdescription',
	function ( $tagline ) {
		$tagline = trim( (string) $tagline );
		// Not in wp-admin, where Settings > General would show it as if it had been saved.
		if ( is_admin() || ( '' !== $tagline && 'Just another WordPress site' !== $tagline ) ) {
			return $tagline;
		}
		return wa_default_tagline();
	}
);

/** First paragraph-like text of at least $min characters that reads as a sentence, or ''. */
function wa_first_sentence( $texts, $min = 60 ) {
	foreach ( $texts as $text ) {
		$text = trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( (string) $text ) ) );
		// A sentence, not an eyebrow label or a "Version: 2.0" line.
		if ( strlen( $text ) >= $min && preg_match( '/[.!?]/', $text ) ) {
			return $text;
		}
	}
	return '';
}

/**
 * A page's description: its excerpt, else the first sentence in its content, else the first
 * intro field of its template (most pages here are built from fields, not content), else its
 * one-sentence summary field - an API page's hub-card summary, which a "Coming soon" API page
 * has instead of a guide (WB-1806) - at most ~155 characters; the tagline when there is none.
 * '' on archives and other non-page views.
 */
function wa_meta_description() {
	if ( is_singular() ) {
		$post = get_queried_object();
		$text = has_excerpt( $post ) ? $post->post_excerpt : '';
		if ( '' === $text && preg_match_all( '~<p[^>]*>(.*?)</p>~is', strip_shortcodes( $post->post_content ), $paras ) ) {
			$text = wa_first_sentence( $paras[1] );
		}
		if ( '' === $text && 'page' === $post->post_type ) {
			$template = get_page_template_slug( $post );
			if ( ! $template && (int) get_option( 'page_on_front' ) === (int) $post->ID ) {
				$template = 'front-page';
			}
			$schema    = wa_page_schema();
			$intros    = array();
			$summaries = array();
			foreach ( $schema[ $template ]['fields'] ?? array() as $field ) {
				if ( 'textarea' === $field['type'] && preg_match( '/_(body|intro|summary)$/', $field['key'], $m ) ) {
					if ( 'summary' === $m[1] ) {
						$summaries[] = wa_field( $field['key'], $post->ID );
					} else {
						$intros[] = wa_field( $field['key'], $post->ID );
					}
				}
			}
			$text = wa_first_sentence( $intros );
			if ( '' === $text ) {
				// A summary is written as one short sentence, so a shorter one counts.
				$text = wa_first_sentence( $summaries, 20 );
			}
		}
		if ( '' === $text ) {
			$text = get_bloginfo( 'description' );
		}
	} elseif ( is_front_page() || is_home() ) {
		$text = get_bloginfo( 'description' );
	} else {
		return '';
	}
	$text = html_entity_decode( trim( (string) $text ), ENT_QUOTES, 'UTF-8' );
	if ( mb_strlen( $text ) > 155 ) {
		$text = preg_replace( '/\s+\S*$/u', '', mb_substr( $text, 0, 155 ) ) . '…';
	}
	return $text;
}

function wa_social_meta() {
	if ( is_404() || is_search() ) {
		return;
	}
	$description = wa_meta_description();
	$path        = wa_request_path();
	$url         = is_singular() ? wp_get_canonical_url() : home_url( '' === $path ? '/' : '/' . $path . '/' );
	// Full size: production keeps only original images on R2 (see voices.php, WB-1041).
	$image       = is_singular() && has_post_thumbnail() ? get_the_post_thumbnail_url( null, 'full' ) : get_site_icon_url( 512 );
	$type        = is_singular( array( 'wa_news', 'wa_resource' ) ) ? 'article' : 'website';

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
add_action( 'wp_head', 'wa_social_meta', 5 );

/* ---- One time: the sample content ---------------------------------------------------- */

/** WordPress's sample content: path, post type, and a sentence only the untouched original has. */
function wa_sample_content() {
	return array(
		array( 'hello-world', 'post', 'Welcome to WordPress. This is your first post.' ),
		array( 'sample-page', 'page', 'This is an example page.' ),
	);
}

/**
 * Trash each sample item that is still WordPress's own (a post's comment goes with it): its
 * stock sentence is there and it was never saved again - WordPress creates it with the same
 * modified and created time. One an editor has touched, even only to add to it, is left alone.
 * Returns report lines.
 */
function wa_wb1801_sample_content( $dry_run = false ) {
	$lines  = array();
	$failed = false;
	foreach ( wa_sample_content() as list( $path, $type, $marker ) ) {
		$post = get_page_by_path( $path, OBJECT, $type );
		if ( ! $post || 'trash' === $post->post_status ) {
			$lines[] = "ok {$path}: not present";
		} elseif ( false === strpos( $post->post_content, $marker ) || $post->post_modified_gmt !== $post->post_date_gmt ) {
			$lines[] = "skip {$path} ({$type} {$post->ID}): edited since WordPress made it - left alone";
		} elseif ( $dry_run ) {
			$lines[] = "would trash {$path} ({$type} {$post->ID})";
		} elseif ( wp_trash_post( $post->ID ) ) {
			$lines[] = "trashed {$path} ({$type} {$post->ID})";
		} else {
			$lines[] = "FAILED {$path} ({$type} {$post->ID})";
			$failed  = true;
		}
	}
	return array( 'lines' => $lines, 'failed' => $failed );
}

/** Runs once on init; see wa_run_once() for the lock and the hourly retry. */
function wa_wb1801_sample_content_once() {
	wa_run_once( 'wa_wb1801_sample_content', 'WB-1801 sample content', 'wa_wb1801_sample_content' );
}
add_action( 'init', 'wa_wb1801_sample_content_once', 46 );

if ( defined( 'WP_CLI' ) && WP_CLI ) {
	WP_CLI::add_command(
		'wayadvantage sample-content',
		function ( $args, $assoc ) {
			$dry    = ! empty( $assoc['dry-run'] );
			$result = wa_wb1801_sample_content( $dry );
			foreach ( $result['lines'] as $line ) {
				WP_CLI::log( $line );
			}
			if ( $result['failed'] ) {
				WP_CLI::error( 'Some sample content could not be trashed.' );
			}
			if ( ! $dry ) {
				update_option( 'wa_wb1801_sample_content', gmdate( 'c' ), false );
			}
			WP_CLI::success( 'Done.' );
		},
		array( 'shortdesc' => 'Trash WordPress\'s untouched "Hello world!" post and "Sample Page". --dry-run only reports.' )
	);
}
