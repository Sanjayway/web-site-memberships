<?php
/**
 * WB-1458: the car wash APIs reach a developer portal made before them.
 *
 * "Create drafts" (inc/content-sync-developer.php) only creates pages that are missing, and
 * edits saved in wp-admin are not reaching visitors (an ops issue), but a deploy does - so on
 * a site whose portal exists, the car wash guides (data/developer/) arrive here, ONCE, on the
 * first request after deploy:
 *
 * - The two Car Wash pages (Memberships and Transactional Services) get their Partner API guide
 *   and go Live - only while they are as the sync made them: no body, "Coming soon". Their hub
 *   card summary changes too, while it is the one the sync gave them.
 * - A "Car Wash iFrame" page is added next to each, with its guide, Live, and the post status
 *   of the Car Wash page beside it: published where the portal is published, else a draft.
 *
 * Anything else (an edited page, a missing one) is skipped and logged, to look at by hand.
 * Bodies keep revisions (Pages > Revisions undoes them). The pages, titles and guides are the
 * ones in wa_design_sync_developer_data(), so a fresh portal and an updated one end up the same.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** The Car Wash pages' summaries as the sync made them; only these are replaced. */
function wa_wb1458_old_summaries() {
	return array(
		'developer/memberships/car-wash'   => 'Give Way Advantage members access to car wash benefits.',
		'developer/transactional/car-wash' => 'Sell car washes to your customers, no membership needed.',
	);
}

/** A page of wa_design_sync_developer_data() by path, or null. */
function wa_wb1458_page( $path ) {
	foreach ( wa_design_sync_developer_data() as $page ) {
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
function wa_wb1458_save( $postarr ) {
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
function wa_wb1458_set_meta( $id, $key, $value ) {
	update_post_meta( $id, $key, $value );
	return (string) get_post_meta( $id, $key, true ) === (string) $value;
}

/**
 * Give a page the template and fields it has none of yet, as Create drafts gives a page it
 * makes (an earlier run may have died between creating a page and filling it in). Returns
 * [ fields filled, fields still empty after saving ].
 */
function wa_wb1458_fill( $id, $page, $dry_run ) {
	$want   = array_merge( array( '_wp_page_template' => $page['template'] ), $page['meta'] );
	$filled = array();
	foreach ( $want as $key => $value ) {
		if ( '' === (string) get_post_meta( $id, $key, true ) ) {
			$filled[] = $key;
			if ( ! $dry_run ) {
				update_post_meta( $id, $key, $value );
			}
		}
	}
	if ( $dry_run ) {
		return array( $filled, array() );
	}
	$missing = array_filter( array_keys( $want ), function ( $key ) use ( $id ) {
		return '' === (string) get_post_meta( $id, $key, true );
	} );
	return array( $filled, array_values( $missing ) );
}

/** Apply the change. Returns [ 'lines' => report, 'failed' => bool ]; $dry_run only reports. */
function wa_wb1458_update( $dry_run = false ) {
	$lines  = array();
	$failed = false;
	foreach ( array( 'developer/memberships', 'developer/transactional' ) as $parent_path ) {
		$api    = wa_wb1458_page( $parent_path . '/car-wash' );
		$iframe = wa_wb1458_page( $parent_path . '/car-wash-iframe' );
		$guides = array(
			'api'    => wa_dev_sync_file( $api['body'] ),
			'iframe' => wa_dev_sync_file( $iframe['body'] ),
		);
		if ( '' === trim( $guides['api'] ) || '' === trim( $guides['iframe'] ) ) {
			$lines[] = "FAILED /{$parent_path}/: a car wash guide in data/developer/ is missing or empty";
			$failed  = true;
			continue;
		}

		// The Car Wash page: its guide and Live, while it is still the "Coming soon" stub.
		$id = wa_dev_sync_find( $api['path'] );
		if ( ! $id ) {
			$lines[] = "skip /{$api['path']}/: no page - Create drafts makes it, with its guide";
			continue;
		}
		$label   = "/{$api['path']}/ (page {$id})";
		$content = trim( (string) get_post_field( 'post_content', $id ) );
		$status  = (string) get_post_meta( $id, 'wa_api_status', true );
		$soon    = in_array( $status, array( '', 'soon' ), true );
		$stub    = '' === $content && $soon;
		$edited  = ! $stub && $content !== trim( $guides['api'] );
		if ( $edited ) {
			$lines[] = "skip {$label}: edited since the sync made it - add the guide by hand";
		} elseif ( ! $soon ) {
			$lines[] = "ok {$label}: guide in place, status {$status}";
		} elseif ( $dry_run ) {
			$lines[] = "would change {$label}: " . ( $stub ? 'add the guide, ' : '' ) . 'set Live';
		} else {
			$saved = $stub ? wa_wb1458_save( array( 'ID' => $id, 'post_content' => $guides['api'] ) ) : $id;
			if ( ! is_int( $saved ) || ! $saved ) {
				$lines[] = "FAILED {$label}: " . ( is_string( $saved ) ? $saved : 'not saved' );
				$failed  = true;
				continue;
			}
			if ( ! wa_wb1458_set_meta( $id, 'wa_api_status', 'live' ) ) {
				$lines[] = "FAILED {$label}: " . ( $stub ? 'guide added (revision kept), but ' : '' ) . 'status not saved - the next run sets it';
				$failed  = true;
				continue;
			}
			$lines[] = "changed {$label}: " . ( $stub ? 'guide added (revision kept), ' : '' ) . 'Live';
		}

		// An edited page's summary is left to whoever edited it, like its body.
		$summary = (string) get_post_meta( $id, 'wa_api_summary', true );
		if ( ! $edited && wa_wb1458_old_summaries()[ $api['path'] ] === $summary ) {
			if ( $dry_run ) {
				$lines[] = "would change {$label}: hub card summary";
			} elseif ( wa_wb1458_set_meta( $id, 'wa_api_summary', $api['meta']['wa_api_summary'] ) ) {
				$lines[] = "changed {$label}: hub card summary";
			} else {
				$lines[] = "FAILED {$label}: hub card summary not saved - the next run sets it";
				$failed  = true;
			}
		}

		// The Car Wash iFrame page beside it, in the same post status.
		$iframe_id = wa_dev_sync_find( $iframe['path'] );
		if ( $iframe_id ) {
			$where = "/{$iframe['path']}/ (page {$iframe_id})";
			if ( trim( (string) get_post_field( 'post_content', $iframe_id ) ) !== trim( $guides['iframe'] ) ) {
				$lines[] = "skip {$where}: exists with another body - check it by hand";
				continue;
			}
			list( $filled, $missing ) = wa_wb1458_fill( $iframe_id, $iframe, $dry_run );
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
		$new = wa_wb1458_save(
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
		// Template and fields, as Create drafts gives a page it creates.
		list( , $missing ) = wa_wb1458_fill( $new, $iframe, false );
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
 * Runs once on a web request's init. Not under WP-CLI, so `--dry-run` reports before anything
 * changes. It takes the Create drafts lock (wa_sync_lock()), so neither two first requests
 * nor a sync running at the same time can add an iFrame page twice; while the lock is taken,
 * a later request tries again. A failed save leaves the option unset, and the next request
 * tries again.
 */
function wa_wb1458_once() {
	if ( defined( 'WP_CLI' ) && WP_CLI ) {
		return;
	}
	if ( get_option( 'wa_wb1458_car_wash' ) ) {
		return;
	}
	if ( ! wa_sync_lock() ) {
		return;
	}
	$result = wa_wb1458_update();
	foreach ( $result['lines'] as $line ) {
		error_log( '[wayadvantage] WB-1458 car wash: ' . $line );
	}
	if ( ! $result['failed'] ) {
		update_option( 'wa_wb1458_car_wash', gmdate( 'c' ), false );
	}
	wa_sync_unlock();
}
add_action( 'init', 'wa_wb1458_once', 20 );

if ( defined( 'WP_CLI' ) && WP_CLI ) {
	WP_CLI::add_command(
		'wayadvantage wb1458-car-wash',
		function ( $args, $assoc ) {
			$dry = ! empty( $assoc['dry-run'] );
			if ( ! $dry && ! wa_sync_lock() ) {
				WP_CLI::error( 'Create drafts or another run is in progress - try again in a minute.' );
			}
			$result = wa_wb1458_update( $dry );
			foreach ( $result['lines'] as $line ) {
				WP_CLI::log( $line );
			}
			if ( ! $dry ) {
				if ( ! $result['failed'] ) {
					update_option( 'wa_wb1458_car_wash', gmdate( 'c' ), false );
				}
				wa_sync_unlock();
			}
			$result['failed'] ? WP_CLI::error( 'Something failed to save - see above.' ) : WP_CLI::success( $dry ? 'Dry run - nothing was changed.' : 'Done.' );
		},
		array( 'shortdesc' => 'Add the car wash guides and iFrame pages to the developer portal (WB-1458). --dry-run only reports.' )
	);
}
