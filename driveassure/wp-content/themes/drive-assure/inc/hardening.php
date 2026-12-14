<?php
/**
 * Hardening found in the site audit (2026-11-24).
 *
 * 1. Usernames were public. /wp-json/wp/v2/users listed every account to anyone, and
 *    /wp-sitemap-users-1.xml published author slugs, including "admin" and one made from a
 *    staff email address. Attackers use these lists for password guessing.
 *    - The users sitemap is switched off.
 *    - The REST users routes answer only to signed-in users who can edit posts (the block
 *      editor still works).
 *    - Author archives (/author/<slug>/ and ?author=N) return 404. The theme never links
 *      to them.
 * 2. Version disclosure. The page head said "WordPress 7.0.8", and responses carried
 *    "X-Powered-By: PHP/8.3.x". Both are removed.
 * 3. Missing browser security headers. These are added on every front-end, admin and REST
 *    response:
 *    - X-Content-Type-Options: nosniff
 *    - X-Frame-Options: SAMEORIGIN (stops other sites framing the site; the Customizer
 *      preview is same-origin and keeps working)
 *    - Referrer-Policy: strict-origin-when-cross-origin
 *    - Permissions-Policy: camera, microphone and geolocation off
 *    HSTS is left to Cloudflare. It is cached by browsers for its whole max-age, so it
 *    belongs at the edge, under change control.
 *
 * Every part has a filter so it can be switched off without a code change being reverted:
 * drive_assure_hide_users, drive_assure_security_headers (return array() to send none).
 *
 * @package drive-assure
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Whether user enumeration is blocked. On by default. */
function drive_assure_hide_users() {
	return (bool) apply_filters( 'drive_assure_hide_users', true );
}

/** No users sitemap. */
function drive_assure_no_users_sitemap( $provider, $name ) {
	return ( 'users' === $name && drive_assure_hide_users() ) ? false : $provider;
}
add_filter( 'wp_sitemaps_add_provider', 'drive_assure_no_users_sitemap', 10, 2 );

/** REST /wp/v2/users only for signed-in editors. */
function drive_assure_rest_users_guard( $result, $server, $request ) {
	if ( null !== $result || ! drive_assure_hide_users() ) {
		return $result;
	}
	$route = (string) $request->get_route();
	if ( preg_match( '#^/wp/v2/users(?:/|$)#', $route ) && ! current_user_can( 'edit_posts' ) ) {
		return new WP_Error(
			'rest_user_cannot_view',
			__( 'Sorry, you are not allowed to list users.', 'drive-assure' ),
			array( 'status' => rest_authorization_required_code() )
		);
	}
	return $result;
}
add_filter( 'rest_pre_dispatch', 'drive_assure_rest_users_guard', 10, 3 );

/** Author archives and ?author=N return 404 instead of revealing the username. */
function drive_assure_no_author_archives() {
	if ( ! drive_assure_hide_users() || is_admin() ) {
		return;
	}
	if ( is_author() || isset( $_GET['author'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only check.
		global $wp_query;
		$wp_query->set_404();
		status_header( 404 );
		nocache_headers();
	}
}
add_action( 'template_redirect', 'drive_assure_no_author_archives', 1 );

/** Stop ?author=N redirecting to /author/<slug>/ before template_redirect runs. */
function drive_assure_no_author_redirect( $redirect_url, $requested_url ) {
	if ( drive_assure_hide_users() && preg_match( '/[?&]author=/', (string) $requested_url ) ) {
		return false;
	}
	return $redirect_url;
}
add_filter( 'redirect_canonical', 'drive_assure_no_author_redirect', 10, 2 );

/** Author links render as the home page, so no template can leak a slug. */
function drive_assure_author_link( $link ) {
	return drive_assure_hide_users() ? home_url( '/' ) : $link;
}
add_filter( 'author_link', 'drive_assure_author_link' );

/** No "WordPress x.y.z" generator tag in the page head or feeds. */
remove_action( 'wp_head', 'wp_generator' );
add_filter( 'the_generator', '__return_empty_string' );

/** Security headers, filterable. */
function drive_assure_security_header_list() {
	return (array) apply_filters(
		'drive_assure_security_headers',
		array(
			'X-Content-Type-Options' => 'nosniff',
			'X-Frame-Options'        => 'SAMEORIGIN',
			'Referrer-Policy'        => 'strict-origin-when-cross-origin',
			'Permissions-Policy'     => 'camera=(), microphone=(), geolocation=()',
		)
	);
}

function drive_assure_send_security_headers() {
	if ( headers_sent() ) {
		return;
	}
	header_remove( 'X-Powered-By' );
	foreach ( drive_assure_security_header_list() as $name => $value ) {
		if ( is_string( $name ) && '' !== $name && is_string( $value ) && '' !== $value ) {
			header( $name . ': ' . $value );
		}
	}
}
add_action( 'send_headers', 'drive_assure_send_security_headers' );
add_action( 'admin_init', 'drive_assure_send_security_headers' );
add_action( 'login_init', 'drive_assure_send_security_headers' );
add_action( 'rest_api_init', 'drive_assure_send_security_headers' );
