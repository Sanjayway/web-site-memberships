<?php
/**
 * WB-1806: follow-ups from the wayadvantage.com conversion brief, applied ONCE on the first
 * request after deploy (edits saved in wp-admin are not reaching visitors - WB-1457 - but a
 * deploy does). The same guards as WB-1801 (inc/audit-update.php): text changes only while
 * a field still holds the text the site shipped with, so an editor's own wording is kept.
 *
 * - Results read "up to", with the average where there is one: the homepage results strip
 *   and the MGA tab's stats ("Up to 55% roadside membership attachment (30% average)").
 * - The contact section promises a call within 1 business day to discuss the program, not
 *   pricing within 24 hours - pricing is never published. The theme form's footnote and
 *   thank-you message say the same. The HubSpot form itself is not touched.
 * - The AMAC press release says the Liberty Lane prices are AMAC's own member prices.
 * - The insurer tabs (Carriers, Agencies, MGAs) get "Talk to sales" and "Read case study"
 *   (the Harbor case study) where a button has neither a label nor a link. A button an
 *   editor set is left alone.
 * - Homepage images with no alt text in the Media Library get one.
 * - Typo: "in your customers' hands".
 *
 * The Travelers card is left as it is (product owner, 2026-11-25).
 *
 * Everything is logged. `wp wayadvantage brief-update --dry-run` reports what it would do.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Contact copy: field => array( the texts it shipped with, the new text ). */
function wa_wb1806_copy() {
	$talk_was = array(
		'We will connect within 24 hours to scope the integration and share pricing for your book of business.',
		'We will connect within 24 hours to scope the integration and share options for your book of business.',
	);
	$talk     = 'We’ll contact you within 1 business day to discuss your program and how it fits your book of business.';
	return array(
		'wa_contact_body'  => array( $talk_was, $talk ),
		'wa_rs_cta_body'   => array( $talk_was, $talk ),
		'wa_form_footnote' => array( array( 'We reply within 24 hours - no spam' ), 'We reply within 1 business day - no spam' ),
		'wa_form_success'  => array( array( 'Thanks - we will be in touch within 24 hours.' ), 'Thanks - our team will contact you within 1 business day to discuss your program.' ),
	);
}

/** Result rows: array( as shipped, "up to" ). Matched by their text wherever they appear. */
function wa_wb1806_rows() {
	return array(
		array( array( '55%', 'increase in roadside membership attachment' ), array( 'Up to 55%', 'roadside membership attachment (30% average)' ) ),
		array( array( '43%', 'attachment of other ancillary protection services' ), array( 'Up to 43%', 'attachment of other ancillary protection services' ) ),
		array( array( '32%', 'increase in retention' ), array( 'Up to 32%', 'retention lift' ) ),
	);
}

/** Homepage images with no alt text: file name => alt text. Seed images share wa_seed_alt(). */
function wa_wb1806_alts() {
	$alts = array(
		'benefits.webp' => 'A family loading groceries into their car beside a company "Car Care Program" stand advertising employee perks',
		'repair.webp'   => 'Illustration of a repair shop working with roadside assistance: a stranded driver books help in an app and a tow truck brings the car to the shop',
		'trade.webp'    => 'A roadside assistance technician helping a member beside her car on a country road at sunset',
	);
	foreach ( array( 'hurricane-parking-still', 'bridger-way-still' ) as $poster ) {
		// The PNG too, in case a field still points at it.
		$alts[ $poster . '.webp' ] = wa_seed_alt( $poster . '.webp' );
		$alts[ $poster . '.png' ]  = wa_seed_alt( $poster . '.webp' );
	}
	$alts['logo-travelers.png'] = wa_seed_alt( 'logo-travelers.png' );
	return $alts;
}

/** The posts a field lives on: Home, and the Resources page for its banner. */
function wa_wb1806_copy_posts( $key ) {
	$id = 'wa_rs_cta_body' === $key ? wa_resources_page_id() : (int) get_option( 'page_on_front' );
	return $id ? array( $id ) : array();
}

function wa_wb1806_update_copy( $dry_run, &$lines, &$failed ) {
	foreach ( wa_wb1806_copy() as $key => list( $was, $new ) ) {
		foreach ( wa_wb1806_copy_posts( $key ) as $id ) {
			$now   = (string) get_post_meta( $id, $key, true );
			$where = "{$key} on {$id}";
			if ( wa_wb1801_norm( $now ) === wa_wb1801_norm( $new ) ) {
				$lines[] = "ok {$where}: already the new text";
			} elseif ( '' === trim( $now ) ) {
				$lines[] = "ok {$where}: empty - left empty";
			} elseif ( ! in_array( wa_wb1801_norm( $now ), array_map( 'wa_wb1801_norm', $was ), true ) ) {
				$lines[] = "skip {$where}: edited (\"{$now}\") - left alone";
			} elseif ( $dry_run ) {
				$lines[] = "would set {$where} from \"{$now}\" to \"{$new}\"";
			} elseif ( wa_wb1801_set( $id, $key, $new ) ) {
				$lines[] = "set {$where} from \"{$now}\" to \"{$new}\"";
			} else {
				$lines[] = "FAILED {$where}";
				$failed  = true;
			}
		}
	}

	// The typo, wherever the rest of the sentence is.
	$home = (int) get_option( 'page_on_front' );
	$now  = $home ? (string) get_post_meta( $home, 'wa_business_body', true ) : '';
	$new  = preg_replace( '/\bcustomers\s+hands\b/u', 'customers’ hands', $now );
	if ( $new === $now ) {
		$lines[] = 'ok wa_business_body: no "customers hands" typo';
	} elseif ( $dry_run ) {
		$lines[] = "would fix \"customers hands\" in wa_business_body on {$home}";
	} elseif ( wa_wb1801_set( $home, 'wa_business_body', $new ) ) {
		$lines[] = "fixed \"customers hands\" in wa_business_body on {$home}; it was \"{$now}\"";
	} else {
		$lines[] = "FAILED wa_business_body on {$home}";
		$failed  = true;
	}
}

function wa_wb1806_update_rows( $dry_run, &$lines, &$failed ) {
	$home    = (int) get_option( 'page_on_front' );
	$targets = $home ? array( array( $home, 'wa_proof_items' ) ) : array();
	$tabs    = get_posts( array(
		'post_type'   => 'wa_industry',
		'post_status' => array( 'publish', 'draft', 'pending', 'private', 'future' ),
		'numberposts' => -1,
		'fields'      => 'ids',
	) );
	foreach ( $tabs as $tab ) {
		$targets[] = array( $tab, 'wa_stats' );
	}
	$touched = false;
	foreach ( $targets as list( $id, $key ) ) {
		$rows    = get_post_meta( $id, $key, true );
		$changed = array();
		foreach ( wa_wb1806_rows() as list( $old, $new ) ) {
			$swapped = wa_wb1801_swap_row( $rows, $old, $new );
			if ( null !== $swapped ) {
				$rows      = $swapped;
				$changed[] = "\"{$old[0]} {$old[1]}\" becomes \"{$new[0]} {$new[1]}\"";
			}
		}
		if ( ! $changed ) {
			continue;
		}
		$touched = true;
		$what    = "{$key} on {$id}: " . implode( '; ', $changed );
		if ( $dry_run ) {
			$lines[] = 'would change ' . $what;
		} elseif ( wa_wb1801_set( $id, $key, $rows ) ) {
			$lines[] = 'changed ' . $what;
		} else {
			$lines[] = 'FAILED ' . $what;
			$failed  = true;
		}
	}
	if ( ! $touched ) {
		$lines[] = 'ok results: no "55% / 43% / 32%" rows left as shipped';
	}
}

/**
 * The prices in the AMAC press release are AMAC's to its members, not Way's to partners;
 * the sentence now says so. The full release (as published) and the short synced summary
 * are both recognised; any other wording is reported and left alone. The post keeps a revision.
 */
function wa_wb1806_amac_text( $text ) {
	$text = (string) $text;
	if ( false !== stripos( $text, 'priced by AMAC' ) ) {
		return $text;
	}
	// The release: "Liberty Lane offers two membership tiers – a Basic Plan at $72/year ...".
	$text = preg_replace(
		'/(Liberty Lane offers two membership tiers)(?=\s*(?:–|—|&#821[12];|&[nm]dash;|-{1,2})\s*a Basic Plan)/u',
		'$1, priced by AMAC for its members',
		$text
	);
	// The synced summary: "Two tiers, Basic at $72/year and Premier at $99/year, cover ...".
	return preg_replace(
		'/Two tiers, (Basic at \$\d+\/year and Premier at \$\d+\/year), cover/u',
		'Two tiers, priced by AMAC for its members - $1 - cover',
		$text
	);
}

function wa_wb1806_update_amac( $dry_run, &$lines, &$failed ) {
	$posts = get_posts( array(
		'post_type'   => 'wa_news',
		'post_status' => array( 'publish', 'draft', 'pending', 'private', 'future' ),
		'numberposts' => -1,
		's'           => 'Liberty Lane',
	) );
	if ( ! $posts ) {
		$lines[] = 'ok AMAC: no Liberty Lane press item on this site';
	}
	foreach ( $posts as $post ) {
		$where   = "press item {$post->post_name} ({$post->ID})";
		$new     = array(
			'post_content' => wa_wb1806_amac_text( $post->post_content ),
			'post_excerpt' => wa_wb1806_amac_text( $post->post_excerpt ),
		);
		$changed = array_keys( array_filter( $new, function ( $value, $field ) use ( $post ) {
			return $value !== $post->$field;
		}, ARRAY_FILTER_USE_BOTH ) );
		if ( ! $changed ) {
			$priced = false !== stripos( $post->post_content . $post->post_excerpt, 'priced by AMAC' );
			if ( $priced ) {
				$lines[] = "ok {$where}: already says the prices are AMAC's";
			} elseif ( preg_match( '/\$\s?\d+\s*\/\s*year/i', $post->post_content . ' ' . $post->post_excerpt ) ) {
				$lines[] = "note {$where}: shows a price a year in wording this update does not know - left alone, check it by hand";
			} else {
				$lines[] = "ok {$where}: no membership prices";
			}
			continue;
		}
		$fields = str_replace( array( 'post_content', 'post_excerpt' ), array( 'text', 'summary' ), implode( ', ', $changed ) );
		if ( $dry_run ) {
			$lines[] = "would say the Liberty Lane prices are AMAC's in {$where}: {$fields}";
			continue;
		}
		$saved = wa_wb1458_save( array( 'ID' => $post->ID ) + array_intersect_key( $new, array_flip( $changed ) ) );
		if ( is_int( $saved ) ) {
			$lines[] = "said the Liberty Lane prices are AMAC's in {$where}: {$fields}";
		} else {
			$lines[] = "FAILED {$where}: {$saved}";
			$failed  = true;
		}
	}
}

/**
 * The insurer tabs showed no buttons: both were empty, so WB-1801 left them as an editor's
 * choice. The brief wants every audience tab to lead to the form, so an empty pair is filled;
 * one with a label or a link is left alone. "Read case study" needs the Harbor case study
 * published - without it only "Talk to sales" is added. A pair with this update's own label
 * and no link is finished, not left alone: the label is saved first, so a run whose link
 * failed to save would otherwise leave a button that goes nowhere, even after the retry.
 */
function wa_wb1806_update_insurer_ctas( $dry_run, &$lines, &$failed ) {
	$harbor = wa_wb1801_harbor();
	$pairs  = array(
		'wa_cta'  => array( 'Talk to sales', '#talk' ),
		'wa_cta2' => array( 'Read case study', $harbor ),
	);
	foreach ( array( 'carriers', 'agencies-preferred', 'mgas', 'agencies' ) as $anchor ) {
		$posts = get_posts( array(
			'post_type'   => 'wa_industry',
			'post_status' => array( 'publish', 'draft', 'pending', 'private', 'future' ),
			'numberposts' => -1,
			'meta_key'    => 'wa_anchor',
			'meta_value'  => $anchor,
		) );
		if ( ! $posts ) {
			$lines[] = "ok tab {$anchor}: not on this site";
			continue;
		}
		foreach ( $posts as $post ) {
			foreach ( $pairs as $prefix => list( $label, $url ) ) {
				$where   = "tab {$anchor} ({$post->ID}) {$prefix}";
				$now_l   = trim( (string) get_post_meta( $post->ID, $prefix . '_label', true ) );
				$now_u   = trim( (string) get_post_meta( $post->ID, $prefix . '_url', true ) );
				$half    = $label === $now_l && '' === $now_u;
				if ( ( '' !== $now_l || '' !== $now_u ) && ! $half ) {
					$lines[] = "ok {$where}: has \"{$now_l}\" -> {$now_u} - left alone";
					continue;
				}
				if ( '' === $url ) {
					$lines[] = "skip {$where}: the Harbor case study is not published - no \"{$label}\" button yet";
					continue;
				}
				$what = "add {$where}: \"{$label}\" -> {$url}" . ( $half ? ' (its label was already saved)' : '' );
				if ( $dry_run ) {
					$lines[] = 'would ' . $what;
				} elseif ( wa_wb1801_set( $post->ID, $prefix . '_label', $label ) && wa_wb1801_set( $post->ID, $prefix . '_url', $url ) ) {
					$lines[] = 'added ' . substr( $what, 4 );
				} else {
					$lines[] = 'FAILED ' . $what;
					$failed  = true;
				}
			}
		}
	}
}

/** Alt text for the homepage images that have none, found by file name. Set alt text stays. */
function wa_wb1806_update_alts( $dry_run, &$lines, &$failed ) {
	global $wpdb;
	foreach ( wa_wb1806_alts() as $file => $alt ) {
		$ids = $wpdb->get_col( $wpdb->prepare(
			"SELECT post_id FROM {$wpdb->postmeta} WHERE meta_key = '_wp_attached_file' AND ( meta_value = %s OR meta_value LIKE %s )",
			$file,
			'%/' . $wpdb->esc_like( $file )
		) );
		if ( ! $ids ) {
			$lines[] = "ok image {$file}: not in the Media Library";
			continue;
		}
		foreach ( $ids as $id ) {
			$now = trim( (string) get_post_meta( (int) $id, '_wp_attachment_image_alt', true ) );
			if ( '' !== $now ) {
				$lines[] = "ok image {$file} ({$id}): has alt text \"{$now}\" - left alone";
			} elseif ( $dry_run ) {
				$lines[] = "would set alt text on {$file} ({$id})";
			} elseif ( wa_wb1801_set( (int) $id, '_wp_attachment_image_alt', $alt ) ) {
				$lines[] = "set alt text on {$file} ({$id}): \"{$alt}\"";
			} else {
				$lines[] = "FAILED alt text on {$file} ({$id})";
				$failed  = true;
			}
		}
	}
}

/** Apply every change. Returns report lines and a failed flag; $dry_run only reports. */
function wa_wb1806_update( $dry_run = false ) {
	$lines  = array();
	$failed = false;
	wa_wb1806_update_copy( $dry_run, $lines, $failed );
	wa_wb1806_update_rows( $dry_run, $lines, $failed );
	wa_wb1806_update_amac( $dry_run, $lines, $failed );
	wa_wb1806_update_insurer_ctas( $dry_run, $lines, $failed );
	wa_wb1806_update_alts( $dry_run, $lines, $failed );
	return array( 'lines' => $lines, 'failed' => $failed );
}

/** Runs once on a web request's init, after WB-1801's; see wa_run_once() for the lock and retry. */
function wa_wb1806_once() {
	wa_run_once( 'wa_wb1806_brief', 'WB-1806 brief update', 'wa_wb1806_update' );
}
add_action( 'init', 'wa_wb1806_once', 22 );

if ( defined( 'WP_CLI' ) && WP_CLI ) {
	WP_CLI::add_command(
		'wayadvantage brief-update',
		function ( $args, $assoc ) {
			$dry = ! empty( $assoc['dry-run'] );
			if ( ! $dry && ! wa_sync_lock() ) {
				WP_CLI::error( 'Create drafts or another run is in progress - try again in a minute.' );
			}
			$token  = $dry ? '' : wa_company_lock_token();
			$result = wa_wb1806_update( $dry );
			foreach ( $result['lines'] as $line ) {
				WP_CLI::log( $line );
			}
			if ( ! $dry ) {
				if ( ! $result['failed'] ) {
					update_option( 'wa_wb1806_brief', gmdate( 'c' ), false );
				}
				wa_company_unlock( $token );
			}
			$result['failed'] ? WP_CLI::error( 'Something failed to save - see above.' ) : WP_CLI::success( $dry ? 'Dry run - nothing was changed.' : 'Done.' );
		},
		array( 'shortdesc' => 'WB-1806 brief follow-ups: "up to" results, 1-business-day contact promise, AMAC prices as AMAC\'s, insurer tab buttons, alt text, typo. --dry-run only reports.' )
	);
}
