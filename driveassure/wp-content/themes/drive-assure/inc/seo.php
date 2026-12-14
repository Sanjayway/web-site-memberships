<?php
/**
 * Search and social tags: meta description, Open Graph, Twitter card, Organization JSON-LD,
 * and a home page title that says what Drive Assure is (site audit, 2026-11-24).
 *
 * The site has no SEO plugin, so until now no page had a description or social tags, and
 * the home page title was just "Drive Assure". Links shared on LinkedIn, Slack or Teams
 * showed no summary or image.
 *
 * Editors stay in charge of the copy:
 * - Description: a page's or resource's Excerpt wins. Otherwise the built-in default for its
 *   template below, written from that page's own hero copy.
 * - Home title: Settings > General > Tagline wins. Otherwise the built-in tagline.
 * - Share image: the Featured image wins. Otherwise the Site Icon (Customizer > Site Identity).
 * Each is also a filter. An SEO plugin that prints its own tags can switch all of this off
 * with `add_filter( 'drive_assure_seo_tags', '__return_false' );`.
 *
 * @package drive-assure
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Pages get an Excerpt box, so each page's description can be edited in wp-admin. */
function drive_assure_seo_page_excerpts() {
	add_post_type_support( 'page', 'excerpt' );
}
add_action( 'init', 'drive_assure_seo_page_excerpts' );

/** Home page title "Drive Assure – <tagline>" when Settings > General has no tagline. */
function drive_assure_seo_title_parts( $parts ) {
	if ( is_front_page() && empty( $parts['tagline'] ) ) {
		$parts['tagline'] = apply_filters(
			'drive_assure_default_tagline',
			__( 'Car cashback and protection, under your brand', 'drive-assure' )
		);
	}
	return $parts;
}
add_filter( 'document_title_parts', 'drive_assure_seo_title_parts' );

/**
 * Built-in descriptions, by page template. Each is under 160 characters and is taken from
 * the page's own hero, so it matches what the visitor sees.
 *
 * @return array<string,string>
 */
function drive_assure_seo_default_descriptions() {
	return array(
		'front'                    => __( 'One white-label program for your members: cashback on gas, car wash, repair and maintenance, plus tire, glass, roadside and other protective services.', 'drive-assure' ),
		'page-partners.php'        => __( 'Lenders, VSC providers and their agents each get something different from the same repair and maintenance cashback program. See the pitch for your channel.', 'drive-assure' ),
		'page-company.php'         => __( 'Drive Assure newsroom, press coverage and open roles in network operations, dealer integrations and partnerships.', 'drive-assure' ),
		'page-legal.php'           => __( 'How Drive Assure handles member data: privacy policy, SOC 2 Type II security, compliance, your privacy choices, accessibility and legal contacts.', 'drive-assure' ),
		'page-resources.php'       => __( 'Blogs, case studies and white papers for banks, credit unions and VSC providers on car-service cashback, protective benefits and member engagement.', 'drive-assure' ),
		'page-developer-hub.php'   => __( 'APIs for offering Drive Assure memberships and Way services to your customers. Start in Sandbox, then go live in Production.', 'drive-assure' ),
		/* translators: %s: API name, for example "Car Wash". */
		'page-api-reference.php'   => __( '%s API reference for Drive Assure partners: endpoints, request and response examples, and Sandbox and Production setup.', 'drive-assure' ),
	);
}

/**
 * Trim text to a meta description: plain text, one line, at most $max characters, cut at a
 * word boundary.
 */
function drive_assure_seo_clip( $text, $max = 160 ) {
	$text = trim( preg_replace( '/\s+/u', ' ', wp_strip_all_tags( strip_shortcodes( (string) $text ) ) ) );
	if ( mb_strlen( $text ) <= $max ) {
		return $text;
	}
	$cut   = mb_substr( $text, 0, $max - 1 );
	$space = mb_strrpos( $cut, ' ' );
	if ( false !== $space && $space > $max * 0.6 ) {
		$cut = mb_substr( $cut, 0, $space );
	}
	return rtrim( $cut, " ,;:.-–—" ) . '…';
}

/** The meta description for the current request, or '' for none. */
function drive_assure_seo_description() {
	$defaults    = drive_assure_seo_default_descriptions();
	$description = '';

	if ( is_singular() ) {
		$post = get_queried_object();
		if ( $post instanceof WP_Post ) {
			if ( has_excerpt( $post ) ) {
				$description = $post->post_excerpt;
			} elseif ( is_front_page() ) {
				$description = $defaults['front'];
			} else {
				$template = (string) get_page_template_slug( $post );
				if ( isset( $defaults[ $template ] ) ) {
					$description = false !== strpos( $defaults[ $template ], '%s' )
						? sprintf( $defaults[ $template ], get_the_title( $post ) )
						: $defaults[ $template ];
				} elseif ( 'page' !== $post->post_type ) {
					// A resource with no Excerpt: the start of its body.
					$description = $post->post_content;
				}
			}
		}
	} elseif ( is_front_page() || is_home() ) {
		$description = $defaults['front'];
	} elseif ( is_tax() || is_category() || is_tag() ) {
		$description = term_description();
	}

	if ( '' === trim( wp_strip_all_tags( (string) $description ) ) ) {
		$description = get_bloginfo( 'description' );
	}

	return drive_assure_seo_clip( apply_filters( 'drive_assure_meta_description', $description ) );
}

/** The share image for the current request: [url, width, height], or null. */
function drive_assure_seo_image() {
	$image = null;
	if ( is_singular() && has_post_thumbnail() ) {
		$src = wp_get_attachment_image_src( get_post_thumbnail_id(), 'full' );
		if ( $src ) {
			$image = array( $src[0], (int) $src[1], (int) $src[2] );
		}
	}
	if ( ! $image ) {
		$icon = get_site_icon_url( 512 );
		if ( $icon ) {
			$image = array( $icon, 512, 512 );
		}
	}
	return apply_filters( 'drive_assure_share_image', $image );
}

/** The address search engines and social cards should use for this request. */
function drive_assure_seo_url() {
	if ( is_front_page() ) {
		return home_url( '/' );
	}
	if ( is_singular() ) {
		$canonical = wp_get_canonical_url();
		return $canonical ? $canonical : get_permalink();
	}
	if ( is_tax() || is_category() || is_tag() ) {
		$link = get_term_link( get_queried_object() );
		return is_wp_error( $link ) ? '' : $link;
	}
	return '';
}

/** Print the tags. Runs early in wp_head, after GTM's consent defaults. */
function drive_assure_seo_head() {
	if ( ! apply_filters( 'drive_assure_seo_tags', true ) || is_404() || is_search() ) {
		return;
	}

	$title       = wp_get_document_title();
	$description = drive_assure_seo_description();
	$url         = drive_assure_seo_url();
	$image       = drive_assure_seo_image();
	$is_article  = is_singular() && ! is_page();
	$large_image = $image && $image[1] >= 600 && $image[1] > $image[2];

	$tags = array();
	if ( '' !== $description ) {
		$tags[] = array( 'name', 'description', $description );
	}
	$tags[] = array( 'property', 'og:site_name', get_bloginfo( 'name' ) );
	$tags[] = array( 'property', 'og:locale', str_replace( '-', '_', get_bloginfo( 'language' ) ) );
	$tags[] = array( 'property', 'og:type', $is_article ? 'article' : 'website' );
	$tags[] = array( 'property', 'og:title', $title );
	if ( '' !== $description ) {
		$tags[] = array( 'property', 'og:description', $description );
	}
	if ( '' !== $url ) {
		$tags[] = array( 'property', 'og:url', $url );
	}
	if ( $image ) {
		$tags[] = array( 'property', 'og:image', $image[0] );
		if ( $image[1] && $image[2] ) {
			$tags[] = array( 'property', 'og:image:width', (string) $image[1] );
			$tags[] = array( 'property', 'og:image:height', (string) $image[2] );
		}
	}
	if ( $is_article ) {
		$tags[] = array( 'property', 'article:published_time', get_post_time( 'c', true ) );
		$tags[] = array( 'property', 'article:modified_time', get_post_modified_time( 'c', true ) );
	}
	$tags[] = array( 'name', 'twitter:card', $large_image ? 'summary_large_image' : 'summary' );
	$tags[] = array( 'name', 'twitter:title', $title );
	if ( '' !== $description ) {
		$tags[] = array( 'name', 'twitter:description', $description );
	}
	if ( $image ) {
		$tags[] = array( 'name', 'twitter:image', $image[0] );
	}

	echo "\n<!-- Drive Assure: search and social tags -->\n";
	foreach ( $tags as $tag ) {
		$value = 'og:url' === $tag[1] || 'og:image' === $tag[1] || 'twitter:image' === $tag[1]
			? esc_url( $tag[2] )
			: esc_attr( $tag[2] );
		printf( '<meta %s="%s" content="%s">' . "\n", $tag[0], esc_attr( $tag[1] ), $value ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- attribute name is one of two literals.
	}

	if ( is_front_page() ) {
		$org = array(
			'@context' => 'https://schema.org',
			'@type'    => 'Organization',
			'name'     => get_bloginfo( 'name' ),
			'url'      => home_url( '/' ),
			'logo'     => get_template_directory_uri() . '/assets/logo-drive-assure-dark.png',
		);
		$same_as = array_values( array_filter( (array) apply_filters( 'drive_assure_org_same_as', array() ) ) );
		if ( $same_as ) {
			$org['sameAs'] = $same_as;
		}
		echo '<script type="application/ld+json">' . wp_json_encode( $org, JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP ) . "</script>\n";
	}
}
add_action( 'wp_head', 'drive_assure_seo_head', 2 );
