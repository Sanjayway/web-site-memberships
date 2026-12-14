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
 * from drive_assure_menu_fallbacks(), so nothing changes on deploy. On the first request
 * after deploy, drive_assure_menus_wb1308_seed() creates the menus from those same links,
 * plus Resources, and assigns them. It runs once and never touches a location that
 * already has a menu.
 *
 * @package drive-assure
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Location => name shown in Appearance > Menus. */
function drive_assure_menu_locations() {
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
		register_nav_menus( drive_assure_menu_locations() );
	}
);

/**
 * The links each place showed before menus existed: array( label, href, opens in a
 * new tab ). A leading "/" is relative to the site root, a leading "#" stays an
 * in-page anchor. Also the seed for the menus below.
 */
function drive_assure_menu_fallbacks() {
	return array(
		'header_home' => array(
			array( 'Benefits', '#benefits', false ),
			array( 'Protection', '#protective', false ),
			array( 'Why it works', '#outcomes', false ),
			array( 'Who it\'s for', '/partners/#institutions', false ),
			array( 'About', '#about', false ),
		),
		'header_partners' => array(
			array( 'Benefits', '/#benefits', false ),
			array( 'Protection', '/#protective', false ),
			array( 'Who it\'s for', '#institutions', false ),
			array( 'Case studies', '#cases', false ),
			array( 'Company', '/company/#newsroom', false ),
		),
		'header_company' => array(
			array( 'Benefits', '/#benefits', false ),
			array( 'Protection', '/#protective', false ),
			array( 'Who it\'s for', '/partners/#institutions', false ),
			array( 'Newsroom', '#newsroom', false ),
			array( 'Careers', '#careers', false ),
		),
		'header_legal' => array(
			array( 'Trust Portal', 'https://trust.driveassure.com/', true ),
		),
		'header_resources' => array(
			array( 'Benefits', '/#benefits', false ),
			array( 'Protection', '/#protective', false ),
			array( 'Who it\'s for', '/partners/#institutions', false ),
			array( 'Resources', '/resources/', false ),
			array( 'About', '/#about', false ),
		),
		'header_developer' => array(
			array( 'Benefits', '/#benefits', false ),
			array( 'Protection', '/#protective', false ),
			array( 'Who it\'s for', '/partners/#institutions', false ),
			array( 'Developers', '/developer/', false ),
			array( 'About', '/#about', false ),
		),
		'footer_company' => array(
			array( 'About Drive Assure', '#about', false ),
			array( 'Careers', '/company/#careers', false ),
			array( 'Newsroom', '/company/#newsroom', false ),
			array( 'Contact', '/company/#contact', false ),
			array( 'Book a demo', '#demo', false ),
		),
		'footer_inner_partners' => array(
			array( 'Newsroom', '/company/#newsroom', false ),
			array( 'Privacy', '/legal/#privacy', false ),
			array( 'Legal', '/legal/#terms', false ),
			array( 'Trust Portal', 'https://trust.driveassure.com/', true ),
		),
		'footer_inner_company' => array(
			array( 'Partners', '/partners/#institutions', false ),
			array( 'Privacy', '/legal/#privacy', false ),
			array( 'Legal', '/legal/#terms', false ),
			array( 'Trust Portal', 'https://trust.driveassure.com/', true ),
		),
		'footer_inner_legal' => array(
			array( 'Partners', '/partners/#institutions', false ),
			array( 'Newsroom', '/company/#newsroom', false ),
			array( 'Careers', '/company/#careers', false ),
			array( 'Trust Portal', 'https://trust.driveassure.com/', true ),
		),
		'footer_inner_developer' => array(
			array( 'Partners', '/partners/#institutions', false ),
			array( 'Newsroom', '/company/#newsroom', false ),
			array( 'Privacy', '/legal/#privacy', false ),
			array( 'Legal', '/legal/#terms', false ),
			array( 'Trust Portal', 'https://trust.driveassure.com/', true ),
		),
		'footer_inner_resources' => array(
			array( 'Partners', '/partners/#institutions', false ),
			array( 'Newsroom', '/company/#newsroom', false ),
			array( 'Careers', '/company/#careers', false ),
			array( 'Privacy', '/legal/#privacy', false ),
			array( 'Legal', '/legal/#terms', false ),
			array( 'Trust Portal', 'https://trust.driveassure.com/', true ),
		),
	);
}

/** What each menu is created with: the original links plus Resources ("@resources"). */
function drive_assure_menu_seed() {
	return array(
		'header_home' => array(
			array( 'Benefits', '#benefits', false ),
			array( 'Protection', '#protective', false ),
			array( 'Why it works', '#outcomes', false ),
			array( 'Who it\'s for', '/partners/#institutions', false ),
			array( 'Resources', '@resources', false ),
			array( 'About', '#about', false ),
		),
		'header_partners' => array(
			array( 'Benefits', '/#benefits', false ),
			array( 'Protection', '/#protective', false ),
			array( 'Who it\'s for', '#institutions', false ),
			array( 'Case studies', '#cases', false ),
			array( 'Resources', '@resources', false ),
			array( 'Company', '/company/#newsroom', false ),
		),
		'header_company' => array(
			array( 'Benefits', '/#benefits', false ),
			array( 'Protection', '/#protective', false ),
			array( 'Who it\'s for', '/partners/#institutions', false ),
			array( 'Newsroom', '#newsroom', false ),
			array( 'Careers', '#careers', false ),
			array( 'Resources', '@resources', false ),
		),
		'header_legal' => array(
			array( 'Resources', '@resources', false ),
			array( 'Trust Portal', 'https://trust.driveassure.com/', true ),
		),
		'footer_company' => array(
			array( 'About Drive Assure', '#about', false ),
			array( 'Careers', '/company/#careers', false ),
			array( 'Newsroom', '/company/#newsroom', false ),
			array( 'Resources', '@resources', false ),
			array( 'Contact', '/company/#contact', false ),
			array( 'Book a demo', '#demo', false ),
		),
		'header_resources' => array(
			array( 'Benefits', '/#benefits', false ),
			array( 'Protection', '/#protective', false ),
			array( 'Who it\'s for', '/partners/#institutions', false ),
			array( 'Resources', '@resources', false ),
			array( 'About', '/#about', false ),
		),
		'footer_inner' => array(
			array( 'Partners', '/partners/#institutions', false ),
			array( 'Newsroom', '/company/#newsroom', false ),
			array( 'Careers', '/company/#careers', false ),
			array( 'Resources', '@resources', false ),
			array( 'Privacy', '/legal/#privacy', false ),
			array( 'Legal', '/legal/#terms', false ),
			array( 'Trust Portal', 'https://trust.driveassure.com/', true ),
		),
	);
}

/** An href from the lists above as a URL. */
function drive_assure_menu_url( $href ) {
	if ( '' === $href || '#' === $href[0] || preg_match( '#^[a-z][a-z0-9+.-]*:#i', $href ) ) {
		return $href;
	}
	return home_url( $href );
}

/**
 * Print a location's links as plain <a> tags in the template's own inline style.
 *
 * Top-level items only (the templates have no dropdowns). A menu item that points at
 * an unpublished page or post - Resources while its page is a draft - is skipped.
 *
 * @param string $location Menu location.
 * @param string $style    Inline style each link gets, as the template had it.
 * @param string $class    Class for hover styling.
 * @param string $fallback Key in drive_assure_menu_fallbacks() when it differs from $location.
 */
function drive_assure_menu_links( $location, $style, $class = '', $fallback = '' ) {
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
			$links[] = array(
				'label'  => $item->title,
				'url'    => $item->url,
				'newtab' => '_blank' === $item->target,
				'page'   => 'post_type' === $item->type ? (int) $item->object_id : 0,
			);
		}
	} else {
		$all = drive_assure_menu_fallbacks();
		foreach ( $all[ $fallback ? $fallback : $location ] ?? array() as $row ) {
			$links[] = array(
				'label'  => $row[0],
				'url'    => drive_assure_menu_url( $row[1] ),
				'newtab' => ! empty( $row[2] ),
				'page'   => 0,
			);
		}
	}

	$resources_page = function_exists( 'drive_assure_resources_page_id' ) ? drive_assure_resources_page_id() : 0;
	foreach ( $links as $link ) {
		$current = ( $link['page'] && is_page( $link['page'] ) )
			|| ( $link['page'] && $link['page'] === $resources_page && is_singular( 'da_resource' ) );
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
 * One-time: create each location's menu from drive_assure_menu_seed() and assign it.
 * Skips a location that already has a menu, so a curated menu is never replaced.
 */
function drive_assure_menus_wb1308_seed() {
	if ( get_option( 'drive_assure_menus_wb1308' ) ) {
		return;
	}
	// Claim the run first, so two requests at once cannot both create menus.
	if ( ! add_option( 'drive_assure_menus_wb1308', gmdate( 'c' ), '', false ) ) {
		return;
	}

	$page_id   = drive_assure_resources_setup();
	$names     = drive_assure_menu_locations();
	$locations = get_nav_menu_locations();

	foreach ( drive_assure_menu_seed() as $location => $rows ) {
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
						'menu-item-url'      => drive_assure_menu_url( $row[1] ),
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
add_action( 'init', 'drive_assure_menus_wb1308_seed', 30 );
