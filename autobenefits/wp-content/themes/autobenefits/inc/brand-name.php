<?php
/**
 * WB-1367: brand names as two words - Drive Assure, Auto Benefits, Way Advantage.
 *
 * Theme files carry the new spelling; most visible text lives in the database, so this
 * rewrites it there once: post, page, menu item and attachment titles, content and excerpts
 * (wp_update_post, so pages keep a revision), text in post meta, theme and site options (the
 * site name included) and term names. Only whole words change - never a domain
 * (driveassure.com), path, email address or identifier (drive_assure_..., AutoBenefitsForm).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** One-word spelling => two words. */
function autobenefits_wb1367_map() {
	return array(
		'DriveAssure'  => 'Drive Assure',
		'Driveassure'  => 'Drive Assure',
		'DRIVEASSURE'  => 'DRIVE ASSURE',
		'AutoBenefits' => 'Auto Benefits',
		'Autobenefits' => 'Auto Benefits',
		'AUTOBENEFITS' => 'AUTO BENEFITS',
		'WayAdvantage' => 'Way Advantage',
		'Wayadvantage' => 'Way Advantage',
		'WAYADVANTAGE' => 'WAY ADVANTAGE',
	);
}

/** Whole words only: not after / @ . \ - or a word character, not before one, never before ".com". */
function autobenefits_wb1367_rename( $text ) {
	if ( ! is_string( $text ) || '' === $text ) {
		return $text;
	}
	$map = autobenefits_wb1367_map();
	return preg_replace_callback(
		'/(?<![\w$@\/.\\\\-])(' . implode( '|', array_keys( $map ) ) . ')(?![\w$\\\\-])(?!\.(?:com|COM|net|org|io)\b)/u',
		function ( $m ) use ( $map ) {
			return $map[ $m[1] ];
		},
		$text
	);
}

/** The same through arrays and objects (serialized meta and options). */
function autobenefits_wb1367_rename_deep( $value ) {
	if ( is_string( $value ) ) {
		return autobenefits_wb1367_rename( $value );
	}
	if ( is_array( $value ) ) {
		foreach ( $value as $k => $v ) {
			$value[ $k ] = autobenefits_wb1367_rename_deep( $v );
		}
		return $value;
	}
	if ( is_object( $value ) && ! ( $value instanceof __PHP_Incomplete_Class ) ) {
		foreach ( get_object_vars( $value ) as $k => $v ) {
			$value->$k = autobenefits_wb1367_rename_deep( $v );
		}
	}
	return $value;
}

/** A SQL condition: the column mentions any brand, in any case (the PHP pattern decides). */
function autobenefits_wb1367_like( $column ) {
	global $wpdb;
	$parts = array();
	foreach ( array( 'driveassure', 'autobenefits', 'wayadvantage' ) as $word ) {
		$parts[] = $wpdb->prepare( "{$column} LIKE %s", '%' . $wpdb->esc_like( $word ) . '%' );
	}
	return '(' . implode( ' OR ', $parts ) . ')';
}

/**
 * Rewrite the database. Returns report lines (a count per kind and the first examples) and a
 * failed flag. $dry_run only reports.
 */
function autobenefits_wb1367_run( $dry_run = false ) {
	global $wpdb;
	$counts  = array( 'posts' => 0, 'meta' => 0, 'options' => 0, 'terms' => 0 );
	$samples = array();
	$failed  = false;

	// Posts, pages, menu items, custom types and attachments (not revisions, drafts-in-progress or trash).
	$where = autobenefits_wb1367_like( 'post_title' ) . ' OR ' . autobenefits_wb1367_like( 'post_content' ) . ' OR ' . autobenefits_wb1367_like( 'post_excerpt' );
	$ids   = $wpdb->get_col( "SELECT ID FROM {$wpdb->posts} WHERE post_type NOT IN ('revision','customize_changeset','oembed_cache') AND post_status NOT IN ('auto-draft','trash') AND ( post_type = 'attachment' OR post_status <> 'inherit' ) AND ( {$where} )" );
	$kses  = false !== has_filter( 'content_save_pre', 'wp_filter_post_kses' );
	if ( $kses && ! $dry_run ) {
		// Our own text, not user input: KSES would strip the inline-styled page bodies.
		kses_remove_filters();
	}
	foreach ( $ids as $id ) {
		$post   = get_post( (int) $id );
		$update = array( 'ID' => $post->ID );
		foreach ( array( 'post_title', 'post_content', 'post_excerpt' ) as $field ) {
			$new = autobenefits_wb1367_rename( $post->$field );
			if ( $new !== $post->$field ) {
				$update[ $field ] = $new;
			}
		}
		if ( count( $update ) === 1 ) {
			continue;
		}
		$counts['posts']++;
		if ( count( $samples ) < 8 ) {
			$samples[] = "{$post->post_type} {$post->ID} (" . implode( ', ', array_keys( array_diff_key( $update, array( 'ID' => 0 ) ) ) ) . ')';
		}
		if ( ! $dry_run ) {
			$saved = wp_update_post( wp_slash( $update ), true );
			if ( is_wp_error( $saved ) || ! $saved ) {
				$failed    = true;
				$samples[] = "FAILED {$post->post_type} {$post->ID}";
			}
		}
	}
	if ( $kses && ! $dry_run ) {
		kses_init_filters();
	}

	// Post meta text (serialized values included). Keys that hold paths, URLs or ids are skipped.
	$skip_keys = "'_wp_attached_file','_wp_attachment_metadata','_menu_item_url','_wp_page_template','_wp_old_slug','_edit_lock','_edit_last','_thumbnail_id'";
	$rows      = $wpdb->get_results( "SELECT meta_id, meta_value FROM {$wpdb->postmeta} WHERE meta_key NOT IN ({$skip_keys}) AND " . autobenefits_wb1367_like( 'meta_value' ) );
	foreach ( $rows as $row ) {
		$value = maybe_unserialize( $row->meta_value );
		$new   = autobenefits_wb1367_rename_deep( $value );
		if ( $new === $value ) {
			continue;
		}
		$counts['meta']++;
		if ( ! $dry_run && false === update_metadata_by_mid( 'post', (int) $row->meta_id, $new ) ) {
			$failed    = true;
			$samples[] = "FAILED meta {$row->meta_id}";
		}
	}

	// Options: the site name, theme mods, the theme's own settings. Never URLs, rewrite rules,
	// transients, plugin lists or translation-plugin data.
	$names = $wpdb->get_col(
		"SELECT option_name FROM {$wpdb->options} WHERE option_name NOT IN ('siteurl','home','rewrite_rules','cron','active_plugins','template','stylesheet','recently_activated','uninstall_plugins','upload_path','upload_url_path','autobenefits_wb1367')"
		. " AND option_name NOT LIKE '\\_transient%' AND option_name NOT LIKE '\\_site\\_transient%' AND option_name NOT LIKE 'polylang%' AND option_name NOT LIKE 'icl\\_%' AND option_name NOT LIKE 'wpml%'"
		. ' AND ' . autobenefits_wb1367_like( 'option_value' )
	);
	foreach ( $names as $name ) {
		$value = get_option( $name );
		$new   = autobenefits_wb1367_rename_deep( $value );
		if ( $new === $value ) {
			continue;
		}
		$counts['options']++;
		if ( count( $samples ) < 12 ) {
			$samples[] = "option {$name}";
		}
		// update_option() is also false when the value is already ours; only a stored value that differs is a failure.
		if ( ! $dry_run && ! update_option( $name, $new ) && maybe_serialize( get_option( $name ) ) !== maybe_serialize( $new ) ) {
			$failed    = true;
			$samples[] = "FAILED option {$name}";
		}
	}

	// Term names and descriptions (menus, categories, resource types). Slugs stay.
	$terms = $wpdb->get_results( "SELECT t.term_id, tt.taxonomy FROM {$wpdb->terms} t JOIN {$wpdb->term_taxonomy} tt ON tt.term_id = t.term_id WHERE " . autobenefits_wb1367_like( 't.name' ) . ' OR ' . autobenefits_wb1367_like( 'tt.description' ) );
	foreach ( $terms as $row ) {
		$term = get_term( (int) $row->term_id, $row->taxonomy );
		if ( ! $term || is_wp_error( $term ) ) {
			continue;
		}
		$name = autobenefits_wb1367_rename( $term->name );
		$desc = autobenefits_wb1367_rename( $term->description );
		if ( $name === $term->name && $desc === $term->description ) {
			continue;
		}
		$counts['terms']++;
		if ( ! $dry_run ) {
			$saved = wp_update_term( $term->term_id, $term->taxonomy, array( 'name' => $name, 'description' => $desc ) );
			if ( is_wp_error( $saved ) ) {
				$failed    = true;
				$samples[] = "FAILED term {$term->term_id}";
			}
		}
	}

	$lines   = array( ( $dry_run ? 'would update' : 'updated' ) . " posts={$counts['posts']} meta={$counts['meta']} options={$counts['options']} terms={$counts['terms']}" );
	foreach ( $samples as $sample ) {
		$lines[] = '  ' . $sample;
	}
	return array( 'lines' => $lines, 'failed' => $failed );
}

/**
 * Runs once on a web request's init. Not under WP-CLI, which fires init before its commands -
 * `wp autobenefits wb1367-brand --dry-run` must report before anything changes. Claimed with a
 * timestamp; a claim older than ten minutes (a request that died) is taken over; a failure
 * releases it so the next request retries.
 */
function autobenefits_wb1367_once() {
	if ( defined( 'WP_CLI' ) && WP_CLI ) {
		return;
	}
	$state = (string) get_option( 'autobenefits_wb1367', '' );
	if ( '' !== $state ) {
		if ( 0 !== strpos( $state, 'running:' ) || time() - (int) substr( $state, 8 ) < 600 ) {
			return;
		}
		delete_option( 'autobenefits_wb1367' );
	}
	if ( ! add_option( 'autobenefits_wb1367', 'running:' . time(), '', false ) ) {
		return;
	}
	$result = autobenefits_wb1367_run();
	foreach ( $result['lines'] as $line ) {
		error_log( '[autobenefits] WB-1367 brand names: ' . $line );
	}
	if ( $result['failed'] ) {
		delete_option( 'autobenefits_wb1367' );
		return;
	}
	update_option( 'autobenefits_wb1367', gmdate( 'c' ), false );
}
add_action( 'init', 'autobenefits_wb1367_once', 50 );

if ( defined( 'WP_CLI' ) && WP_CLI ) {
	WP_CLI::add_command(
		'autobenefits wb1367-brand',
		function ( $args, $assoc ) {
			$dry    = ! empty( $assoc['dry-run'] );
			$result = autobenefits_wb1367_run( $dry );
			foreach ( $result['lines'] as $line ) {
				WP_CLI::log( $line );
			}
			if ( ! $dry && ! $result['failed'] ) {
				update_option( 'autobenefits_wb1367', gmdate( 'c' ), false );
			}
			$result['failed'] ? WP_CLI::error( 'Some items could not be saved.' ) : WP_CLI::success( 'Done.' );
		},
		array( 'shortdesc' => 'WB-1367: write the brand names as two words in the database. --dry-run only reports.' )
	);
}
