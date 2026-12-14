<?php
/**
 * Navigation menus (WB-1308).
 *
 * The header nav on each template and the footer link rows used to be typed into
 * the templates. They are WordPress menus now (Appearance > Menus), one location
 * per place they appear, so marketing can add, rename or reorder links without a
 * deploy. Each page keeps its own header menu because the pages link to different
 * sections today.
 *
 * Until a menu is assigned to a location, the template's original links render
 * from autobenefits_menu_fallbacks(), so nothing changes on deploy. On the first request
 * after deploy, autobenefits_menus_wb1308_seed() creates the menus from those same links,
 * plus Resources, and assigns them. It runs once and never touches a location that
 * already has a menu.
 *
 * @package autobenefits
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Location => name shown in Appearance > Menus. */
function autobenefits_menu_locations() {
	return array(
		'header_home'      => 'Header - Home page',
		'header_partners'  => 'Header - Partners page',
		'header_company'   => 'Header - Company page',
		'header_legal'     => 'Header - Trust and Legal page',
		'header_resources' => 'Header - Resources pages',
		'header_developer' => 'Header - Developer pages',
		'footer_company'   => 'Footer - Home page, Company column',
		'footer_inner'     => 'Footer - Partners, Company, Legal, Resources and Developer pages',
	);
}

add_action(
	'after_setup_theme',
	function () {
		register_nav_menus( autobenefits_menu_locations() );
	}
);

/**
 * The links each place showed before menus existed: array( label, href, opens in a
 * new tab ). A leading "/" is relative to the site root, a leading "#" stays an
 * in-page anchor. Also the seed for the menus below.
 */
function autobenefits_menu_fallbacks() {
	return array(
		'header_home' => array(
			array( 'Platform', '#platform', false ),
			array( 'Return-to-Dealer', '#return', false ),
			array( 'Partners', '/partners/#providers', false ),
			array( 'Customers', '#customers', false ),
			array( 'About', '#about', false ),
		),
		'header_partners' => array(
			array( 'Platform', '/#platform', false ),
			array( 'Partners', '#providers', false ),
			array( 'Case studies', '#cases', false ),
			array( 'About', '/#about', false ),
		),
		'header_company' => array(
			array( 'Platform', '/#platform', false ),
			array( 'Partners', '/partners/#providers', false ),
			array( 'Newsroom', '#newsroom', false ),
			array( 'Careers', '#careers', false ),
		),
		'header_legal' => array(
			array( 'Trust Portal', '#security', false ),
		),
		'header_resources' => array(
			array( 'Platform', '/#platform', false ),
			array( 'Partners', '/partners/#providers', false ),
			array( 'Resources', '/resources/', false ),
			array( 'About', '/#about', false ),
		),
		'header_developer' => array(
			array( 'Platform', '/#platform', false ),
			array( 'Partners', '/partners/#providers', false ),
			array( 'Developers', '/developer/', false ),
			array( 'About', '/#about', false ),
		),
		'footer_company' => array(
			array( 'About Auto Benefits', '#about', false ),
			array( 'Leadership', '#about', false ),
			array( 'Careers', '/company/#careers', false ),
			array( 'Newsroom', '/company/#newsroom', false ),
			array( 'Contact', '/company/#contact', false ),
			array( 'Book a demo', '#demo', false ),
		),
		'footer_inner_partners' => array(
			array( 'Newsroom', '/company/#newsroom', false ),
			array( 'Privacy', '/legal/#privacy', false ),
			array( 'Legal', '/legal/#terms', false ),
			array( 'Trust Portal', '/legal/#security', false ),
		),
		'footer_inner_company' => array(
			array( 'Partners', '/partners/#providers', false ),
			array( 'Privacy', '/legal/#privacy', false ),
			array( 'Legal', '/legal/#terms', false ),
			array( 'Trust Portal', '/legal/#security', false ),
		),
		'footer_inner_legal' => array(
			array( 'Partners', '/partners/#providers', false ),
			array( 'Newsroom', '/company/#newsroom', false ),
			array( 'Careers', '/company/#careers', false ),
			array( 'Trust Portal', '#security', false ),
		),
		'footer_inner_developer' => array(
			array( 'Partners', '/partners/#providers', false ),
			array( 'Newsroom', '/company/#newsroom', false ),
			array( 'Privacy', '/legal/#privacy', false ),
			array( 'Legal', '/legal/#terms', false ),
			array( 'Trust Portal', '/legal/#security', false ),
		),
		'footer_inner_resources' => array(
			array( 'Partners', '/partners/#providers', false ),
			array( 'Newsroom', '/company/#newsroom', false ),
			array( 'Careers', '/company/#careers', false ),
			array( 'Privacy', '/legal/#privacy', false ),
			array( 'Legal', '/legal/#terms', false ),
			array( 'Trust Portal', '/legal/#security', false ),
		),
	);
}

/** What each menu is created with: the original links plus Resources ("@resources"). */
function autobenefits_menu_seed() {
	return array(
		'header_home' => array(
			array( 'Platform', '#platform', false ),
			array( 'Return-to-Dealer', '#return', false ),
			array( 'Partners', '/partners/#providers', false ),
			array( 'Customers', '#customers', false ),
			array( 'Resources', '@resources', false ),
			array( 'About', '#about', false ),
		),
		'header_partners' => array(
			array( 'Platform', '/#platform', false ),
			array( 'Partners', '#providers', false ),
			array( 'Case studies', '#cases', false ),
			array( 'Resources', '@resources', false ),
			array( 'About', '/#about', false ),
		),
		'header_company' => array(
			array( 'Platform', '/#platform', false ),
			array( 'Partners', '/partners/#providers', false ),
			array( 'Newsroom', '#newsroom', false ),
			array( 'Careers', '#careers', false ),
			array( 'Resources', '@resources', false ),
		),
		'header_legal' => array(
			array( 'Resources', '@resources', false ),
			array( 'Trust Portal', '#security', false ),
		),
		'footer_company' => array(
			array( 'About Auto Benefits', '#about', false ),
			array( 'Leadership', '#about', false ),
			array( 'Careers', '/company/#careers', false ),
			array( 'Newsroom', '/company/#newsroom', false ),
			array( 'Resources', '@resources', false ),
			array( 'Contact', '/company/#contact', false ),
			array( 'Book a demo', '#demo', false ),
		),
		'header_resources' => array(
			array( 'Platform', '/#platform', false ),
			array( 'Partners', '/partners/#providers', false ),
			array( 'Resources', '@resources', false ),
			array( 'About', '/#about', false ),
		),
		'footer_inner' => array(
			array( 'Partners', '/partners/#providers', false ),
			array( 'Newsroom', '/company/#newsroom', false ),
			array( 'Careers', '/company/#careers', false ),
			array( 'Resources', '@resources', false ),
			array( 'Privacy', '/legal/#privacy', false ),
			array( 'Legal', '/legal/#terms', false ),
			array( 'Trust Portal', '/legal/#security', false ),
		),
	);
}

/** An href from the lists above as a URL. */
function autobenefits_menu_url( $href ) {
	if ( '' === $href || '#' === $href[0] || preg_match( '#^[a-z][a-z0-9+.-]*:#i', $href ) ) {
		return $href;
	}
	return home_url( $href );
}

/**
 * Whether a custom link points at one of this site's pages that is not published - the header's
 * "Developers" link to /developer/ while the hub is still a draft (WB-1799). Only a page that
 * exists at that path counts; anchors, other sites and non-page URLs are never hidden.
 */
function autobenefits_menu_url_unpublished( $url ) {
	$home = wp_parse_url( home_url( '/' ) );
	$link = wp_parse_url( $url );
	if ( ! $link || ( ! empty( $link['fragment'] ) && empty( $link['path'] ) ) ) {
		return false;
	}
	if ( isset( $link['host'] ) && strtolower( $link['host'] ) !== strtolower( $home['host'] ?? '' ) ) {
		return false;
	}
	$path = trim( $link['path'] ?? '', '/' );
	if ( '' === $path ) {
		return false;
	}
	$page = get_page_by_path( $path );
	return $page && 'publish' !== $page->post_status;
}

/**
 * Print a location's links as plain <a> tags in the template's own inline style.
 *
 * Top-level items only (the templates have no dropdowns). A menu item that points at
 * an unpublished page or post - Resources while its page is a draft, or a custom link to
 * /developer/ while the hub is - is skipped.
 *
 * @param string $location Menu location.
 * @param string $style    Inline style each link gets, as the template had it.
 * @param string $class    Class for hover styling.
 * @param string $fallback Key in autobenefits_menu_fallbacks() when it differs from $location.
 */
function autobenefits_menu_links( $location, $style, $class = '', $fallback = '' ) {
	$links     = array();
	$locations = get_nav_menu_locations();

	if ( ! empty( $locations[ $location ] ) ) {
		foreach ( (array) wp_get_nav_menu_items( $locations[ $location ] ) as $item ) {
			if ( (int) $item->menu_item_parent ) {
				continue;
			}
			if ( 'post_type' === $item->type && 'publish' !== get_post_status( (int) $item->object_id ) ) {
				continue;
			}
			if ( 'custom' === $item->type && autobenefits_menu_url_unpublished( $item->url ) ) {
				continue;
			}
			$links[] = array(
				'label'  => $item->title,
				'url'    => $item->url,
				'newtab' => '_blank' === $item->target,
				'page'   => 'post_type' === $item->type ? (int) $item->object_id : 0,
			);
		}
	} else {
		$all = autobenefits_menu_fallbacks();
		foreach ( $all[ $fallback ? $fallback : $location ] ?? array() as $row ) {
			if ( autobenefits_menu_url_unpublished( autobenefits_menu_url( $row[1] ) ) ) {
				continue;
			}
			$links[] = array(
				'label'  => $row[0],
				'url'    => autobenefits_menu_url( $row[1] ),
				'newtab' => ! empty( $row[2] ),
				'page'   => 0,
			);
		}
	}

	$resources_page = function_exists( 'autobenefits_resources_page_id' ) ? autobenefits_resources_page_id() : 0;
	foreach ( $links as $link ) {
		$current = ( $link['page'] && is_page( $link['page'] ) )
			|| ( $link['page'] && $link['page'] === $resources_page && is_singular( 'ab_resource' ) );
		printf(
			'<a%s href="%s"%s%s style="%s">%s</a>' . "\n",
			$class ? ' class="' . esc_attr( $class ) . '"' : '',
			esc_url( $link['url'] ),
			$link['newtab'] ? ' target="_blank" rel="noopener"' : '',
			$current ? ' aria-current="page"' : '',
			esc_attr( $style . ( $current ? '; font-weight: 600' : '' ) ),
			esc_html( $link['label'] )
		);
	}
}

/**
 * One-time: create each location's menu from autobenefits_menu_seed() and assign it.
 * Skips a location that already has a menu, so a curated menu is never replaced.
 */
function autobenefits_menus_wb1308_seed() {
	if ( get_option( 'autobenefits_menus_wb1308' ) ) {
		return;
	}
	// Claim the run first, so two requests at once cannot both create menus.
	if ( ! add_option( 'autobenefits_menus_wb1308', gmdate( 'c' ), '', false ) ) {
		return;
	}

	$page_id   = autobenefits_resources_setup();
	$names     = autobenefits_menu_locations();
	$locations = get_nav_menu_locations();

	foreach ( autobenefits_menu_seed() as $location => $rows ) {
		if ( ! empty( $locations[ $location ] ) ) {
			continue;
		}
		$existing = wp_get_nav_menu_object( $names[ $location ] );
		$menu_id  = $existing ? (int) $existing->term_id : wp_create_nav_menu( $names[ $location ] );
		if ( is_wp_error( $menu_id ) || ! $menu_id ) {
			continue;
		}
		if ( ! $existing ) {
			foreach ( $rows as $position => $row ) {
				if ( '@resources' === $row[1] ) {
					if ( $page_id ) {
						wp_update_nav_menu_item(
							$menu_id,
							0,
							array(
								'menu-item-title'     => $row[0],
								'menu-item-object'    => 'page',
								'menu-item-object-id' => $page_id,
								'menu-item-type'      => 'post_type',
								'menu-item-status'    => 'publish',
								'menu-item-position'  => $position + 1,
							)
						);
					}
					continue;
				}
				wp_update_nav_menu_item(
					$menu_id,
					0,
					array(
						'menu-item-title'    => $row[0],
						'menu-item-url'      => autobenefits_menu_url( $row[1] ),
						'menu-item-type'     => 'custom',
						'menu-item-status'   => 'publish',
						'menu-item-target'   => empty( $row[2] ) ? '' : '_blank',
						'menu-item-position' => $position + 1,
					)
				);
			}
		}
		$locations[ $location ] = $menu_id;
	}
	set_theme_mod( 'nav_menu_locations', $locations );
}
add_action( 'init', 'autobenefits_menus_wb1308_seed', 30 );
