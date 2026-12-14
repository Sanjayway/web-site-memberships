<?php
/**
 * Trust & Legal page: the "Book a demo" card in Contact pointed nowhere (site audit, 2026-11-24).
 *
 * When the page body moved from page-legal.php into the database, that card's link was copied
 * with its PHP still in it: href="<?php echo esc_url( home_url( '/' ) ); ?>#demo". PHP does not
 * run inside post content, so browsers got that text as the address and the link went to
 * /%3C (404).
 *
 * One time, every href that is exactly that kind of leftover (PHP echoing esc_url( home_url(
 * '<path>' ) ), followed by an optional #fragment or path) is replaced with the real address.
 * Nothing else in the body changes. wp_update_post keeps a revision, so Pages > Revisions
 * undoes it. `wp drive_assure legal-link-update --dry-run` reports without saving.
 *
 * @package drive-assure
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * A leftover href. Group 1 is the path passed to home_url(), group 2 whatever followed the PHP
 * (for example "#demo"). Matches the raw text and the entity-encoded form the editor may save.
 */
const DRIVE_ASSURE_LEGAL_PHP_HREF = '~href="(?:<|&lt;)\?php\s+echo\s+esc_url\(\s*home_url\(\s*(?:\'|&#0?39;)([^\'"&<>]*)(?:\'|&#0?39;)\s*\)\s*\)\s*;?\s*\?(?:>|&gt;)([^"<>]*)"~';

/** The Trust & Legal page, or null. */
function drive_assure_legal_page() {
	$pages = get_pages(
		array(
			'meta_key'    => '_wp_page_template',
			'meta_value'  => 'page-legal.php',
			'number'      => 1,
			'post_status' => 'publish,draft,private',
		)
	);
	return $pages ? $pages[0] : null;
}

/** Rewrite the leftover hrefs in $content. Returns [new content, number replaced]. */
function drive_assure_legal_fix_php_hrefs( $content ) {
	$count = 0;
	$fixed = preg_replace_callback(
		DRIVE_ASSURE_LEGAL_PHP_HREF,
		function ( $m ) {
			$path = '' === $m[1] ? '/' : $m[1];
			return 'href="' . esc_url( home_url( $path ) . $m[2] ) . '"';
		},
		(string) $content,
		-1,
		$count
	);
	return array( null === $fixed ? (string) $content : $fixed, (int) $count );
}

/** Apply the change. Returns report lines and a failed flag; $dry_run only reports. */
function drive_assure_legal_link_update( $dry_run = false ) {
	$page = drive_assure_legal_page();
	if ( ! $page ) {
		return array( 'lines' => array( 'ok legal: no Trust & Legal page yet - the seed (content/legal-page.html) has a working link' ), 'failed' => false );
	}
	list( $body, $count ) = drive_assure_legal_fix_php_hrefs( $page->post_content );
	if ( 0 === $count ) {
		return array( 'lines' => array( "ok legal (page {$page->ID}): no PHP left in any link" ), 'failed' => false );
	}
	if ( $dry_run ) {
		return array( 'lines' => array( "would change legal (page {$page->ID}): {$count} link(s) with PHP in the address" ), 'failed' => false );
	}
	// The body is the theme's own inline-styled markup; on a visitor's request KSES would strip
	// some of its styles, so it is switched off for this one save (as in WB-1318 and WB-1429).
	$kses = false !== has_filter( 'content_save_pre', 'wp_filter_post_kses' );
	if ( $kses ) {
		kses_remove_filters();
	}
	$saved = wp_update_post( wp_slash( array( 'ID' => $page->ID, 'post_content' => $body ) ), true );
	if ( $kses ) {
		kses_init_filters();
	}
	if ( is_wp_error( $saved ) || ! $saved ) {
		return array( 'lines' => array( 'FAILED legal: ' . ( is_wp_error( $saved ) ? $saved->get_error_message() : 'unknown error' ) ), 'failed' => true );
	}
	return array( 'lines' => array( "changed legal (page {$page->ID}): fixed {$count} link(s) with PHP in the address (revision kept)" ), 'failed' => false );
}

/**
 * Runs once on a web request's init, after WB-1307's Legal update (20). Not under WP-CLI, so
 * `--dry-run` reports first. No claim is needed: a second run finds nothing left to change. A
 * failed save leaves the option unset, and the next request tries again.
 */
function drive_assure_legal_link_once() {
	if ( defined( 'WP_CLI' ) && WP_CLI ) {
		return;
	}
	if ( get_option( 'drive_assure_legal_link_fix' ) ) {
		return;
	}
	$result = drive_assure_legal_link_update();
	foreach ( $result['lines'] as $line ) {
		error_log( '[drive-assure] Legal link fix: ' . $line );
	}
	if ( ! $result['failed'] ) {
		update_option( 'drive_assure_legal_link_fix', gmdate( 'c' ), false );
	}
}
add_action( 'init', 'drive_assure_legal_link_once', 21 );

if ( defined( 'WP_CLI' ) && WP_CLI ) {
	WP_CLI::add_command(
		'drive_assure legal-link-update',
		function ( $args, $assoc ) {
			$dry    = ! empty( $assoc['dry-run'] );
			$result = drive_assure_legal_link_update( $dry );
			foreach ( $result['lines'] as $line ) {
				WP_CLI::log( $line );
			}
			if ( ! $dry && ! $result['failed'] ) {
				update_option( 'drive_assure_legal_link_fix', gmdate( 'c' ), false );
			}
			$result['failed'] ? WP_CLI::error( 'The Trust & Legal page could not be saved.' ) : WP_CLI::success( 'Done.' );
		},
		array( 'shortdesc' => 'Fix Trust & Legal links whose address still holds PHP (site audit 2026-11-24). --dry-run only reports.' )
	);
}
