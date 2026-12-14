<?php
/**
 * WB-1458: the car wash APIs reach a developer portal made before them.
 *
 * The WB-1413 setup makes the portal's pages once and never touches a page that exists, so on
 * a site where it has already run, the car wash guides (data/developer/) arrive here, ONCE, on
 * the first request after deploy:
 *
 * - The two Car Wash pages (Memberships and Transactional Services) get their Partner API guide
 *   and go Live - only while they are as WB-1413 made them: no body, "Coming soon". Their hub
 *   card summary changes too, while it is the one WB-1413 gave them.
 * - A "Car Wash iFrame" page is added next to each, with its guide, Live, and the post status
 *   of the Car Wash page beside it: published where the portal is published, else a draft.
 *
 * Anything else (an edited page, a missing one) is skipped and logged, to look at by hand.
 * Bodies keep revisions (Pages > Revisions undoes them). The pages, titles and guides are the
 * ones in autobenefits_dev_pages(), so a fresh portal and an updated one end up the same.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** The Car Wash pages' summaries as WB-1413 made them; only these are replaced. */
function autobenefits_wb1458_old_summaries() {
	return array(
		'developer/memberships/car-wash'   => 'Give Auto Benefits members access to car wash benefits.',
		'developer/transactional/car-wash' => 'Sell car washes to your customers, no membership needed.',
	);
}

/** A page of autobenefits_dev_pages() by path, or null. */
function autobenefits_wb1458_page( $path ) {
	foreach ( autobenefits_dev_pages() as $page ) {
		if ( $path === $page['path'] ) {
			return $page;
		}
	}
	return null;
}

/**
 * Insert or update a page with KSES off for this one save: the guides are the theme's own
 * markup, which the visitor-level filter would change on a front-end request.
 */
function autobenefits_wb1458_save( $postarr ) {
	$kses = false !== has_filter( 'content_save_pre', 'wp_filter_post_kses' );
	if ( $kses ) {
		kses_remove_filters();
	}
	$id = isset( $postarr['ID'] ) ? wp_update_post( wp_slash( $postarr ), true ) : wp_insert_post( wp_slash( $postarr ), true );
	if ( $kses ) {
		kses_init_filters();
	}
	return is_wp_error( $id ) ? $id->get_error_message() : (int) $id;
}

/** Set a page field and read it back: false when it did not save. */
function autobenefits_wb1458_set_meta( $id, $key, $value ) {
	update_post_meta( $id, $key, $value );
	return (string) get_post_meta( $id, $key, true ) === (string) $value;
}

/**
 * Give a page the template and fields it has none of yet, as the portal setup does (an
 * earlier run may have died between creating a page and filling it in). Returns
 * [ fields filled, fields still empty after saving ].
 */
function autobenefits_wb1458_fill( $id, $page, $dry_run ) {
	$filled = autobenefits_dev_fill( $id, $page, $dry_run );
	if ( $dry_run ) {
		return array( $filled, array() );
	}
	$missing = array_filter( array_merge( array( '_wp_page_template' ), array_keys( $page['meta'] ) ), function ( $key ) use ( $id ) {
		return '' === (string) get_post_meta( $id, $key, true );
	} );
	return array( $filled, array_values( $missing ) );
}

/** Apply the change. Returns [ 'lines' => report, 'failed' => bool ]; $dry_run only reports. */
function autobenefits_wb1458_update( $dry_run = false ) {
	$lines  = array();
	$failed = false;
	foreach ( array( 'developer/memberships', 'developer/transactional' ) as $parent_path ) {
		$api    = autobenefits_wb1458_page( $parent_path . '/car-wash' );
		$iframe = autobenefits_wb1458_page( $parent_path . '/car-wash-iframe' );
		$guides = array(
			'api'    => autobenefits_dev_file( $api['body'] ),
			'iframe' => autobenefits_dev_file( $iframe['body'] ),
		);
		if ( '' === trim( $guides['api'] ) || '' === trim( $guides['iframe'] ) ) {
			$lines[] = "FAILED /{$parent_path}/: a car wash guide in data/developer/ is missing or empty";
			$failed  = true;
			continue;
		}

		// The Car Wash page: its guide and Live, while it is still the "Coming soon" stub.
		$id = autobenefits_dev_find( $api['path'] );
		if ( ! $id ) {
			$lines[] = "skip /{$api['path']}/: no page - the portal setup makes it, with its guide, where the portal is new";
			continue;
		}
		$label   = "/{$api['path']}/ (page {$id})";
		$content = trim( (string) get_post_field( 'post_content', $id ) );
		$status  = (string) get_post_meta( $id, 'autobenefits_api_status', true );
		$soon    = in_array( $status, array( '', 'soon' ), true );
		$stub    = '' === $content && $soon;
		$edited  = ! $stub && $content !== trim( $guides['api'] );
		if ( $edited ) {
			$lines[] = "skip {$label}: edited since WB-1413 made it - add the guide by hand";
		} elseif ( ! $soon ) {
			$lines[] = "ok {$label}: guide in place, status {$status}";
		} elseif ( $dry_run ) {
			$lines[] = "would change {$label}: " . ( $stub ? 'add the guide, ' : '' ) . 'set Live';
		} else {
			$saved = $stub ? autobenefits_wb1458_save( array( 'ID' => $id, 'post_content' => $guides['api'] ) ) : $id;
			if ( ! is_int( $saved ) || ! $saved ) {
				$lines[] = "FAILED {$label}: " . ( is_string( $saved ) ? $saved : 'not saved' );
				$failed  = true;
				continue;
			}
			if ( ! autobenefits_wb1458_set_meta( $id, 'autobenefits_api_status', 'live' ) ) {
				$lines[] = "FAILED {$label}: " . ( $stub ? 'guide added (revision kept), but ' : '' ) . 'status not saved - the next run sets it';
				$failed  = true;
				continue;
			}
			$lines[] = "changed {$label}: " . ( $stub ? 'guide added (revision kept), ' : '' ) . 'Live';
		}

		// An edited page's summary is left to whoever edited it, like its body.
		$summary = (string) get_post_meta( $id, 'autobenefits_api_summary', true );
		if ( ! $edited && autobenefits_wb1458_old_summaries()[ $api['path'] ] === $summary ) {
			if ( $dry_run ) {
				$lines[] = "would change {$label}: hub card summary";
			} elseif ( autobenefits_wb1458_set_meta( $id, 'autobenefits_api_summary', $api['meta']['autobenefits_api_summary'] ) ) {
				$lines[] = "changed {$label}: hub card summary";
			} else {
				$lines[] = "FAILED {$label}: hub card summary not saved - the next run sets it";
				$failed  = true;
			}
		}

		// The Car Wash iFrame page beside it, in the same post status.
		$iframe_id = autobenefits_dev_find( $iframe['path'] );
		if ( $iframe_id ) {
			$where = "/{$iframe['path']}/ (page {$iframe_id})";
			if ( trim( (string) get_post_field( 'post_content', $iframe_id ) ) !== trim( $guides['iframe'] ) ) {
				$lines[] = "skip {$where}: exists with another body - check it by hand";
				continue;
			}
			list( $filled, $missing ) = autobenefits_wb1458_fill( $iframe_id, $iframe, $dry_run );
			if ( $missing ) {
				$lines[] = "FAILED {$where}: not saved: " . implode( ', ', $missing );
				$failed  = true;
			} elseif ( $filled ) {
				$lines[] = ( $dry_run ? 'would complete' : 'complete' ) . " {$where}: " . implode( ', ', $filled );
			} else {
				$lines[] = "ok {$where}: already there";
			}
			continue;
		}
		$post_status = 'publish' === get_post_status( $id ) ? 'publish' : 'draft';
		if ( $dry_run ) {
			$lines[] = "would create /{$iframe['path']}/ ({$post_status}), Live";
			continue;
		}
		$new = autobenefits_wb1458_save(
			array(
				'post_type'    => 'page',
				'post_status'  => $post_status,
				'post_title'   => $iframe['title'],
				'post_name'    => basename( $iframe['path'] ),
				'post_parent'  => (int) wp_get_post_parent_id( $id ),
				'menu_order'   => $iframe['order'],
				'post_content' => $guides['iframe'],
			)
		);
		if ( ! is_int( $new ) || ! $new ) {
			$lines[] = "FAILED to create /{$iframe['path']}/: " . ( is_string( $new ) ? $new : 'not saved' );
			$failed  = true;
			continue;
		}
		// Template and fields, as the portal setup gives a page it creates.
		list( , $missing ) = autobenefits_wb1458_fill( $new, $iframe, false );
		if ( $missing ) {
			$lines[] = "FAILED /{$iframe['path']}/ (page {$new}): created, but not saved: " . implode( ', ', $missing ) . ' - the next run fills them in';
			$failed  = true;
			continue;
		}
		$lines[] = "create /{$iframe['path']}/ (page {$new}, {$post_status}), Live";
	}
	return array( 'lines' => $lines, 'failed' => $failed );
}

/**
 * Runs once on a web request's init, after WB-1413 (41), and only once WB-1413 has finished:
 * on a new site its setup makes these pages itself. Claimed first, so two first requests
 * can't both add an iFrame page. Not under WP-CLI, so `--dry-run` reports before anything
 * changes. A failed save releases the claim, and the next request tries again.
 */
function autobenefits_wb1458_once() {
	if ( defined( 'WP_CLI' ) && WP_CLI ) {
		return;
	}
	$state = (string) get_option( 'autobenefits_wb1458_car_wash', '' );
	if ( '' !== $state && 0 !== strpos( $state, 'running:' ) ) {
		return;
	}
	$wb1413 = (string) get_option( 'autobenefits_developer_wb1413', '' );
	if ( '' === $wb1413 || 0 === strpos( $wb1413, 'running:' ) ) {
		return;
	}
	if ( ! autobenefits_dev_claim( 'autobenefits_wb1458_car_wash' ) ) {
		return;
	}
	$result = autobenefits_wb1458_update();
	foreach ( $result['lines'] as $line ) {
		error_log( '[autobenefits] WB-1458 car wash: ' . $line );
	}
	if ( $result['failed'] ) {
		delete_option( 'autobenefits_wb1458_car_wash' );
		return;
	}
	update_option( 'autobenefits_wb1458_car_wash', gmdate( 'c' ), false );
}
add_action( 'init', 'autobenefits_wb1458_once', 42 );

if ( defined( 'WP_CLI' ) && WP_CLI ) {
	WP_CLI::add_command(
		'autobenefits wb1458-car-wash',
		function ( $args, $assoc ) {
			$dry = ! empty( $assoc['dry-run'] );
			if ( ! $dry ) {
				// Claimed like a web run, so the two can't both add a page. A finished run is run
				// again under a new claim; one a web request holds right now is not.
				$state = (string) get_option( 'autobenefits_wb1458_car_wash', '' );
				if ( '' !== $state && 0 !== strpos( $state, 'running:' ) ) {
					delete_option( 'autobenefits_wb1458_car_wash' );
				}
				if ( ! autobenefits_dev_claim( 'autobenefits_wb1458_car_wash' ) ) {
					WP_CLI::error( 'A web request is applying this update right now - try again in a minute.' );
				}
			}
			$result = autobenefits_wb1458_update( $dry );
			foreach ( $result['lines'] as $line ) {
				WP_CLI::log( $line );
			}
			if ( ! $dry ) {
				if ( $result['failed'] ) {
					delete_option( 'autobenefits_wb1458_car_wash' );
				} else {
					update_option( 'autobenefits_wb1458_car_wash', gmdate( 'c' ), false );
				}
			}
			$result['failed'] ? WP_CLI::error( 'Something failed to save - see above.' ) : WP_CLI::success( $dry ? 'Dry run - nothing was changed.' : 'Done.' );
		},
		array( 'shortdesc' => 'Add the car wash guides and iFrame pages to the developer portal (WB-1458). --dry-run only reports.' )
	);
}
