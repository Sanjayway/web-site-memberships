<?php
/**
 * WB-1801: content fixes from the wayadvantage.com audit, applied ONCE on the first request
 * after deploy (edits saved in wp-admin are not reaching visitors - WB-1457 - but a deploy
 * does). Every change is guarded, so nothing an editor chose is overwritten:
 *
 * - Industry tab buttons. A button is repaired when it is broken - its link is empty or "#",
 *   or a link was typed into its label - or changed while it is still as the sync made it:
 *   "Read case study" went to the contact form; it now opens the Harbor case study on the
 *   insurer tabs and "How it ships" on the others, which have no case study.
 * - Home, insurer-first: the hero heading and body change while they are the seeded text;
 *   the hero's "30 days to launch" becomes Save Money's 24-hour launch; the results strip
 *   is filled while empty; each tab's "30 days to launch" says it means the app.
 * - Images: nine seed images are added again as WebP (13.5 MB down to 0.7 MB) with alt text,
 *   and every field still pointing at the old file is moved to the new one. The old files
 *   stay in the Media Library.
 * - The "advantages of embedded roadside" blog post hotlinked two flowcharts from way.com,
 *   which do not load here; they are added to the Media Library and swapped in, with alt text.
 *   The post keeps a revision.
 * - Blog posts say "Way Advantage" where they said "Way+" (press releases keep the old name).
 * - The empty second Harbor case study goes back to draft while it is still empty.
 *
 * Everything is logged. `wp wayadvantage audit-update --dry-run` reports what it would do.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Industry tab buttons by tab anchor: field pair => array( as the sync made it, the fix ). */
function wa_wb1801_ctas() {
	$talk    = array( 'Talk to sales', '#talk' );
	$insurer = array(
		'wa_cta'  => array( $talk, $talk ),
		'wa_cta2' => array( array( 'Read case study', '#talk' ), array( 'Read case study', 'harbor' ) ),
	);
	$other   = array(
		'wa_cta'  => array( $talk, $talk ),
		'wa_cta2' => array( array( 'Read case study', '#talk' ), array( 'See how it ships', '#deliver' ) ),
	);
	return array(
		'carriers'           => $insurer,
		'agencies-preferred' => $insurer,
		'mgas'               => $insurer,
		'agencies'           => $insurer,
		'fleets'             => $other,
		'benefits'           => $other,
		'repair'             => $other + array( 'wa_member_cta' => array( array( 'Launch your membership', '#talk' ), array( 'Launch your membership', '#talk' ) ) ),
		'carwash'            => $other,
		'associations'       => $other,
	);
}

/** Home page text: field => array( seeded value, new value ). */
function wa_wb1801_home_text() {
	return array(
		'wa_hero_b_heading' => array(
			'Protect the families behind the wheel. Then save them money.',
			'Embedded roadside that keeps policyholders renewing.',
		),
		'wa_hero_b_body'    => array(
			'Insurance carriers, non-standard MGAs and agencies give their customers help the moment a car strands a family - plus everyday car savings behind it. As an iFrame, an embedded API, or the Way Advantage app.',
			'Carriers, non-standard MGAs and agencies add 24/7 roadside and everyday car savings to their policies, under their own brand. As an iFrame, an embedded API, or the Way Advantage app, pre-integrated with leading policy and agency systems.',
		),
	);
}

/** Stat rows replaced wherever they appear: array( old row, new row ), by field. */
function wa_wb1801_stat_rows() {
	return array(
		'wa_hero_b_stats' => array( array( '30 days', 'to launch' ), array( '24 hours', 'for Save Money to go live' ) ),
		'wa_stats'        => array( array( '30 days', 'to launch' ), array( '30 days', 'to launch on the app' ) ),
	);
}

/** The results strip, filled only while empty. Also in the seeder, for new installs. */
function wa_wb1801_proof() {
	return array(
		'wa_proof_eyebrow' => 'Non-standard MGA partner results',
		// "Up to", with the average where we have one (WB-1806, which also updates live sites).
		'wa_proof_items'   => array(
			array( 'v' => 'Up to 55%', 'k' => 'roadside membership attachment (30% average)' ),
			array( 'v' => 'Up to 43%', 'k' => 'attachment of other ancillary protection services' ),
			array( 'v' => 'Up to 32%', 'k' => 'retention lift' ),
		),
		'wa_proof_note'    => 'Typical launch: about 30 days on the Way Advantage app, 60 days as an iFrame, 90 days through the embedded API.',
	);
}

/** Seed image => its WebP. Their alt text is wa_seed_alt(), as for new installs. */
function wa_wb1801_images() {
	return array(
		'hurricane-parking-still.png' => 'hurricane-parking-still.webp',
		'bridger-way-still.png'       => 'bridger-way-still.webp',
		'network-tow-hero.jpg'        => 'network-tow-hero.webp',
		'carwash-accelerator-v2.png'  => 'carwash-accelerator-v2.webp',
		'fleets-amazon-van-v6.png'    => 'fleets-amazon-van-v6.webp',
		'mga-billboard-en.png'        => 'mga-billboard-en.webp',
		'mga-billboard.png'           => 'mga-billboard.webp',
		'agency-office.png'           => 'agency-office.webp',
		'hurricane-losses-chart.png'  => 'hurricane-losses-chart.webp',
	);
}

/** Text compared the way an editor would read it: dashes, quotes and spacing aside. */
function wa_wb1801_norm( $text ) {
	$text = str_replace( array( '–', '—', '’', '‘', '“', '”' ), array( '-', '-', "'", "'", '"', '"' ), (string) $text );
	return trim( preg_replace( '/\s+/u', ' ', $text ) );
}

/** A button nobody can use: no link, a bare "#", or a link typed into the label. */
function wa_wb1801_broken( $label, $url ) {
	$label = trim( (string) $label );
	$url   = trim( (string) $url );
	if ( '' === $label ) {
		// No label and no link: the editor removed the button. A link with no label is broken.
		return '' !== $url;
	}
	// "#talk", "/press/" or "https://..." with no spaces - not a label like "#1 in roadside".
	return '' === $url || '#' === $url || (bool) preg_match( '~^(#[\w-]*|/\S*|https?:\S*)$~i', $label );
}

/** Set a meta value and read it back: false when it did not save. */
function wa_wb1801_set( $id, $key, $value ) {
	update_post_meta( $id, $key, $value );
	// Loose on purpose: an attachment ID is saved as an int and read back as a string.
	return get_post_meta( $id, $key, true ) == $value;
}

/** The published Harbor case study's path, or '' while it is not published. */
function wa_wb1801_harbor() {
	$post = get_page_by_path( 'harbor-case-study', OBJECT, 'wa_resource' );
	return $post && 'publish' === $post->post_status ? wp_make_link_relative( get_permalink( $post ) ) : '';
}

function wa_wb1801_update_ctas( $dry_run, &$lines, &$failed, $harbor_only = false ) {
	$harbor = wa_wb1801_harbor();
	foreach ( wa_wb1801_ctas() as $anchor => $pairs ) {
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
			foreach ( $pairs as $prefix => list( $synced, $fix ) ) {
				if ( $harbor_only && 'harbor' !== $fix[1] ) {
					continue;
				}
				$label  = (string) get_post_meta( $post->ID, $prefix . '_label', true );
				$url    = (string) get_post_meta( $post->ID, $prefix . '_url', true );
				$where  = "tab {$anchor} ({$post->ID}) {$prefix}";
				$broken = wa_wb1801_broken( $label, $url );
				if ( 'harbor' === $fix[1] ) {
					if ( '' === $harbor && ! $broken ) {
						// Changed by wa_wb1801_harbor_published() once the case study is live.
						$lines[] = "skip {$where}: the Harbor case study is not published yet - this button follows when it is";
						continue;
					}
					// A broken button works again now, with the contact form until Harbor is live.
					$fix[1] = '' !== $harbor ? $harbor : '#talk';
				}
				if ( $label === $fix[0] && $url === $fix[1] ) {
					$lines[] = "ok {$where}: already \"{$label}\" -> {$url}";
					continue;
				}
				$as_synced = wa_wb1801_norm( $label ) === $synced[0] && trim( $url ) === $synced[1];
				if ( ! $broken && ! $as_synced ) {
					$lines[] = "skip {$where}: \"{$label}\" -> {$url} was set by an editor - left alone";
					continue;
				}
				$what = ( $broken ? 'repair' : 'update' ) . " {$where}: \"{$label}\" -> " . ( '' === $url ? '(no link)' : $url ) . " becomes \"{$fix[0]}\" -> {$fix[1]}";
				if ( $dry_run ) {
					$lines[] = 'would ' . $what;
					continue;
				}
				if ( wa_wb1801_set( $post->ID, $prefix . '_label', $fix[0] ) && wa_wb1801_set( $post->ID, $prefix . '_url', $fix[1] ) ) {
					$lines[] = $what;
				} else {
					$lines[] = 'FAILED ' . $what;
					$failed  = true;
				}
			}
		}
	}
}

/**
 * When the Harbor case study is published after the one-time update ran, the insurer tabs'
 * "Read case study" buttons still on the contact form follow it - only those buttons. The
 * same guards apply, so a button an editor set is left alone.
 */
function wa_wb1801_harbor_published( $new_status, $old_status, $post ) {
	if ( 'publish' !== $new_status || 'publish' === $old_status || 'wa_resource' !== $post->post_type || 'harbor-case-study' !== $post->post_name ) {
		return;
	}
	$lines  = array();
	$failed = false;
	wa_wb1801_update_ctas( false, $lines, $failed, true );
	foreach ( $lines as $line ) {
		if ( 0 !== strpos( $line, 'ok ' ) ) {
			error_log( '[wayadvantage] WB-1801 audit (Harbor published): ' . $line );
		}
	}
}
add_action( 'transition_post_status', 'wa_wb1801_harbor_published', 10, 3 );

/** Replace one stat row, matched by its text, in a repeater. Returns the new rows or null. */
function wa_wb1801_swap_row( $rows, $old, $new ) {
	if ( ! is_array( $rows ) ) {
		return null;
	}
	$hit = false;
	foreach ( $rows as $i => $row ) {
		if ( is_array( $row ) && wa_wb1801_norm( $row['v'] ?? '' ) === $old[0] && wa_wb1801_norm( $row['k'] ?? '' ) === $old[1] ) {
			$rows[ $i ] = array( 'v' => $new[0], 'k' => $new[1] ) + $row;
			$hit        = true;
		}
	}
	return $hit ? $rows : null;
}

function wa_wb1801_update_home( $dry_run, &$lines, &$failed ) {
	$home = (int) get_option( 'page_on_front' );
	if ( ! $home ) {
		$lines[] = 'skip home: no static front page';
		return;
	}
	foreach ( wa_wb1801_home_text() as $key => list( $seeded, $new ) ) {
		$now = (string) get_post_meta( $home, $key, true );
		if ( wa_wb1801_norm( $now ) === wa_wb1801_norm( $new ) ) {
			$lines[] = "ok home {$key}: already the new text";
		} elseif ( wa_wb1801_norm( $now ) !== wa_wb1801_norm( $seeded ) ) {
			$lines[] = "skip home {$key}: edited (\"{$now}\") - left alone";
		} elseif ( $dry_run ) {
			$lines[] = "would set home {$key} to \"{$new}\"";
		} elseif ( wa_wb1801_set( $home, $key, $new ) ) {
			$lines[] = "set home {$key} to \"{$new}\"";
		} else {
			$lines[] = "FAILED home {$key}";
			$failed  = true;
		}
	}

	foreach ( wa_wb1801_proof() as $key => $value ) {
		$now = get_post_meta( $home, $key, true );
		if ( ! empty( $now ) ) {
			$lines[] = "ok home {$key}: already filled - left as is";
		} elseif ( $dry_run ) {
			$lines[] = "would fill home {$key}";
		} elseif ( wa_wb1801_set( $home, $key, $value ) ) {
			$lines[] = "filled home {$key}";
		} else {
			$lines[] = "FAILED home {$key}";
			$failed  = true;
		}
	}
}

function wa_wb1801_update_stats( $dry_run, &$lines, &$failed ) {
	$home    = (int) get_option( 'page_on_front' );
	$targets = array( array( 'wa_hero_b_stats', $home ? array( $home ) : array() ) );
	$tabs    = get_posts( array(
		'post_type'   => 'wa_industry',
		'post_status' => array( 'publish', 'draft', 'pending', 'private', 'future' ),
		'numberposts' => -1,
		'fields'      => 'ids',
	) );
	$targets[] = array( 'wa_stats', $tabs );
	$swaps     = wa_wb1801_stat_rows();
	foreach ( $targets as list( $key, $ids ) ) {
		list( $old, $new ) = $swaps[ $key ];
		foreach ( $ids as $id ) {
			$rows = wa_wb1801_swap_row( get_post_meta( $id, $key, true ), $old, $new );
			$what = "{$key} on {$id}: \"{$old[0]} {$old[1]}\" becomes \"{$new[0]} {$new[1]}\"";
			if ( null === $rows ) {
				continue;
			}
			if ( $dry_run ) {
				$lines[] = 'would change ' . $what;
			} elseif ( wa_wb1801_set( $id, $key, $rows ) ) {
				$lines[] = 'changed ' . $what;
			} else {
				$lines[] = 'FAILED ' . $what;
				$failed  = true;
			}
		}
	}
}

/** Every meta key that holds an image: the schemas' image fields and featured images. */
function wa_wb1801_image_keys() {
	$keys = array( '_thumbnail_id' );
	foreach ( array( wa_meta_schema(), wa_page_schema() ) as $schema ) {
		foreach ( $schema as $box ) {
			foreach ( $box['fields'] ?? array() as $field ) {
				if ( 'image' === $field['type'] ) {
					$keys[] = $field['key'];
				}
			}
		}
	}
	return array_values( array_unique( $keys ) );
}

function wa_wb1801_update_images( $dry_run, &$lines, &$failed ) {
	global $wpdb;
	$keys = wa_wb1801_image_keys();
	$in   = implode( ',', array_fill( 0, count( $keys ), '%s' ) );
	foreach ( wa_wb1801_images() as $old_file => $new_file ) {
		$old_ids = get_posts( array(
			'post_type'   => 'attachment',
			'post_status' => 'inherit',
			'numberposts' => -1,
			'fields'      => 'ids',
			'meta_key'    => '_wa_seed_file',
			'meta_value'  => $old_file,
		) );
		$uses = array();
		foreach ( $old_ids as $old_id ) {
			$found = $wpdb->get_results( $wpdb->prepare( "SELECT post_id, meta_key FROM {$wpdb->postmeta} WHERE meta_value = %s AND meta_key IN ($in)", array_merge( array( (string) $old_id ), $keys ) ) );
			foreach ( $found as $row ) {
				$uses[] = array( (int) $row->post_id, $row->meta_key, (int) $old_id );
			}
		}
		if ( ! $uses ) {
			$lines[] = "ok image {$old_file}: not in use";
			continue;
		}
		if ( $dry_run ) {
			$lines[] = "would add {$new_file} and move " . count( $uses ) . " field(s) to it from {$old_file}";
			continue;
		}
		$new_id = wa_seed_attachment( $new_file );
		if ( ! $new_id ) {
			$lines[] = "FAILED image {$new_file}: could not add it to the Media Library";
			$failed  = true;
			continue;
		}
		// A new attachment got its alt text from wa_seed_attachment(); one added earlier may not have.
		$alt = wa_seed_alt( $new_file );
		if ( '' !== $alt && '' === (string) get_post_meta( $new_id, '_wp_attachment_image_alt', true ) ) {
			update_post_meta( $new_id, '_wp_attachment_image_alt', $alt );
		}
		foreach ( $uses as list( $post_id, $key, $old_id ) ) {
			$what = "{$key} on {$post_id}: {$old_file} ({$old_id}) becomes {$new_file} ({$new_id})";
			if ( wa_wb1801_set( $post_id, $key, $new_id ) ) {
				$lines[] = 'moved ' . $what;
			} else {
				$lines[] = 'FAILED ' . $what;
				$failed  = true;
			}
		}
	}
}

/**
 * Images a blog post hotlinks from way.com, which refuses to serve them to another site, so
 * they showed as blank gaps: file name on way.com (any size of it) => the seed copy.
 */
function wa_wb1801_hotlinks() {
	return array(
		'advantages-embedded-roadside-assistance-auto-insurance' => array(
			'embedded-roadside-assistance' => 'resource-roadside-old-way.webp',
			'embeddedrsa'                  => 'resource-roadside-new-way.webp',
		),
	);
}

function wa_wb1801_update_hotlinks( $dry_run, &$lines, &$failed ) {
	foreach ( wa_wb1801_hotlinks() as $slug => $files ) {
		$post = get_page_by_path( $slug, OBJECT, 'wa_resource' );
		if ( ! $post ) {
			$lines[] = "ok post {$slug}: not on this site";
			continue;
		}
		$html  = new WP_HTML_Tag_Processor( $post->post_content );
		$swaps = 0;
		while ( $html->next_tag( 'img' ) ) {
			$src = (string) $html->get_attribute( 'src' );
			if ( ! preg_match( '~^https?://(?:www\.)?way\.com/.*/([a-z0-9-]+?)(?:-scaled|-\d+x\d+)?\.(?:png|jpe?g|webp)$~i', $src, $m ) || ! isset( $files[ strtolower( $m[1] ) ] ) ) {
				continue;
			}
			$file = $files[ strtolower( $m[1] ) ];
			$id   = $dry_run ? 0 : wa_seed_attachment( $file );
			$img  = $id ? wp_get_attachment_image_src( $id, 'full' ) : false;
			if ( $dry_run ) {
				$lines[] = "would replace {$src} in post {$slug} ({$post->ID}) with {$file}";
				continue;
			}
			if ( ! $img ) {
				$lines[] = "FAILED post {$slug} ({$post->ID}): could not add {$file} to the Media Library";
				$failed  = true;
				continue;
			}
			// Full size only (R2 holds originals), so no srcset of way.com sizes either.
			$html->set_attribute( 'src', $img[0] );
			$html->set_attribute( 'alt', wa_seed_alt( $file ) );
			$html->set_attribute( 'width', (string) $img[1] );
			$html->set_attribute( 'height', (string) $img[2] );
			$html->remove_attribute( 'srcset' );
			$html->remove_attribute( 'sizes' );
			$lines[] = "replaced {$src} in post {$slug} ({$post->ID}) with {$file} ({$id})";
			++$swaps;
		}
		if ( ! $swaps ) {
			if ( ! $dry_run ) {
				$lines[] = "ok post {$slug}: no way.com images left";
			}
			continue;
		}
		// KSES off for this save, as for the car wash guides: the post is editor markup.
		$saved = wa_wb1458_save( array( 'ID' => $post->ID, 'post_content' => $html->get_updated_html() ) );
		if ( ! is_int( $saved ) ) {
			$lines[] = "FAILED saving post {$slug} ({$post->ID}): {$saved}";
			$failed  = true;
		}
	}
}

/**
 * The product's old name in plain text: "Way+" (also "Way&#43;" and the like) becomes "Way
 * Advantage", "WAY+" becomes "WAY ADVANTAGE", and "Way+ Way Advantage" does not double up.
 * Never inside a path, domain or email address.
 */
function wa_wb1801_way_plus_text( $text ) {
	return preg_replace_callback(
		'/(?<![\w\/.@-])(Way|WAY)(?:\+|&#0*43;|&#[xX]0*2[bB];|&plus;)(?:\s+Way Advantage\b)?/u',
		function ( $m ) {
			return 'WAY' === $m[1] ? 'WAY ADVANTAGE' : 'Way Advantage';
		},
		(string) $text
	);
}

/**
 * The same in post HTML: text, and alt/title/aria-label values - never a tag, link, block
 * comment, or what is inside a <script> or <style>.
 */
function wa_wb1801_way_plus_html( $html ) {
	$parts = preg_split( '/(<[^>]*>)/', (string) $html, -1, PREG_SPLIT_DELIM_CAPTURE );
	$raw   = '';
	foreach ( $parts as $i => $part ) {
		if ( '' !== $raw ) {
			if ( preg_match( '~^</' . $raw . '\b~i', $part ) ) {
				$raw = '';
			}
			continue;
		}
		if ( '' === $part || 0 === strpos( $part, '<!--' ) ) {
			continue;
		}
		if ( preg_match( '~^<(script|style)\b~i', $part, $m ) ) {
			$raw = strtolower( $m[1] );
			continue;
		}
		if ( '<' === $part[0] ) {
			$parts[ $i ] = preg_replace_callback(
				'/(\s(?:alt|title|aria-label)\s*=\s*")([^"]*)(")/i',
				function ( $m ) {
					return $m[1] . wa_wb1801_way_plus_text( $m[2] ) . $m[3];
				},
				$part
			);
		} else {
			$parts[ $i ] = wa_wb1801_way_plus_text( $part );
		}
	}
	return implode( '', $parts );
}

/**
 * Blog posts call the product by its old name, "Way+"; they now say "Way Advantage" in the
 * title, summary and text (the post keeps a revision). Press releases keep the old name on
 * purpose - the Press page says Way Advantage was previously called Way+ - and a case study
 * or white paper that mentions it is only reported.
 */
function wa_wb1801_update_way_plus( $dry_run, &$lines, &$failed ) {
	$posts = get_posts( array(
		'post_type'   => 'wa_resource',
		'post_status' => array( 'publish', 'draft', 'pending', 'private', 'future' ),
		'numberposts' => -1,
	) );
	$renamed = 0;
	foreach ( $posts as $post ) {
		$new     = array(
			'post_title'   => wa_wb1801_way_plus_text( $post->post_title ),
			'post_excerpt' => wa_wb1801_way_plus_text( $post->post_excerpt ),
			'post_content' => wa_wb1801_way_plus_html( $post->post_content ),
		);
		$changed = array_keys( array_filter( $new, function ( $value, $field ) use ( $post ) {
			return $value !== $post->$field;
		}, ARRAY_FILTER_USE_BOTH ) );
		if ( ! $changed ) {
			continue;
		}
		$where  = "resource {$post->post_name} ({$post->ID})";
		$fields = str_replace( array( 'post_title', 'post_excerpt', 'post_content' ), array( 'title', 'summary', 'text' ), implode( ', ', $changed ) );
		if ( ! has_term( 'blog', 'wa_resource_type', $post ) ) {
			$lines[] = "note {$where} says Way+ in its {$fields} - not a blog post, left alone";
			continue;
		}
		if ( $dry_run ) {
			$lines[] = "would change Way+ to Way Advantage in blog post {$where}: {$fields}";
			continue;
		}
		$saved = wa_wb1458_save( array( 'ID' => $post->ID ) + array_intersect_key( $new, array_flip( $changed ) ) );
		if ( is_int( $saved ) ) {
			$lines[] = "changed Way+ to Way Advantage in blog post {$where}: {$fields}";
			++$renamed;
		} else {
			$lines[] = "FAILED blog post {$where}: {$saved}";
			$failed  = true;
		}
	}
	if ( ! $renamed && ! $dry_run ) {
		$lines[] = 'ok blog posts: none say Way+';
	}
}

/**
 * The Harbor case study twice in the Case studies tab: Create drafts added an empty
 * placeholder under the seed title when the written case study already had the slug. The
 * placeholder goes back to draft while it is still empty; the Featured pick moves with it.
 */
function wa_wb1801_update_harbor( $dry_run, &$lines, &$failed ) {
	$real = get_page_by_path( 'harbor-case-study', OBJECT, 'wa_resource' );
	if ( ! $real || 'publish' !== $real->post_status ) {
		$lines[] = 'ok harbor: no published case study at harbor-case-study - nothing changed';
		return;
	}
	$hub    = wa_resources_page_id();
	$copies = get_posts( array(
		'post_type'   => 'wa_resource',
		'post_status' => 'publish',
		'numberposts' => -1,
		'title'       => 'Harbor Insurance Increases Policyholder Satisfaction',
		'exclude'     => array( $real->ID ),
	) );
	if ( ! $copies ) {
		$lines[] = 'ok harbor: no second copy';
	}
	foreach ( $copies as $copy ) {
		$where = "harbor copy {$copy->post_name} ({$copy->ID})";
		if ( '' !== trim( wp_strip_all_tags( $copy->post_content ) ) ) {
			$lines[] = "skip {$where}: it has its own text - left alone";
			continue;
		}
		if ( $dry_run ) {
			$lines[] = "would move {$where} to draft";
			continue;
		}
		$done = wp_update_post( array( 'ID' => $copy->ID, 'post_status' => 'draft' ), true );
		if ( is_wp_error( $done ) ) {
			$lines[] = "FAILED {$where}: " . $done->get_error_message();
			$failed  = true;
			continue;
		}
		$lines[] = "moved {$where} to draft; {$real->post_name} ({$real->ID}) stays";
		if ( $hub && (int) get_post_meta( $hub, 'wa_rs_featured', true ) === (int) $copy->ID ) {
			update_post_meta( $hub, 'wa_rs_featured', $real->ID );
			$lines[] = "the Resources page's Featured pick moves to {$real->post_name} ({$real->ID})";
		}
	}
}

/** Apply every change. Returns report lines and a failed flag; $dry_run only reports. */
function wa_wb1801_update( $dry_run = false ) {
	$lines  = array();
	$failed = false;
	wa_wb1801_update_ctas( $dry_run, $lines, $failed );
	wa_wb1801_update_home( $dry_run, $lines, $failed );
	wa_wb1801_update_stats( $dry_run, $lines, $failed );
	wa_wb1801_update_images( $dry_run, $lines, $failed );
	wa_wb1801_update_hotlinks( $dry_run, $lines, $failed );
	wa_wb1801_update_way_plus( $dry_run, $lines, $failed );
	wa_wb1801_update_harbor( $dry_run, $lines, $failed );
	return array( 'lines' => $lines, 'failed' => $failed );
}

/** Runs once on a web request's init; see wa_run_once() for the lock and the hourly retry. */
function wa_wb1801_once() {
	wa_run_once( 'wa_wb1801_audit', 'WB-1801 audit', 'wa_wb1801_update' );
}
add_action( 'init', 'wa_wb1801_once', 21 );

if ( defined( 'WP_CLI' ) && WP_CLI ) {
	WP_CLI::add_command(
		'wayadvantage audit-update',
		function ( $args, $assoc ) {
			$dry = ! empty( $assoc['dry-run'] );
			if ( ! $dry && ! wa_sync_lock() ) {
				WP_CLI::error( 'Create drafts or another run is in progress - try again in a minute.' );
			}
			$token  = $dry ? '' : wa_company_lock_token();
			$result = wa_wb1801_update( $dry );
			foreach ( $result['lines'] as $line ) {
				WP_CLI::log( $line );
			}
			if ( ! $dry ) {
				if ( ! $result['failed'] ) {
					update_option( 'wa_wb1801_audit', gmdate( 'c' ), false );
				}
				wa_company_unlock( $token );
			}
			$result['failed'] ? WP_CLI::error( 'Something failed to save - see above.' ) : WP_CLI::success( $dry ? 'Dry run - nothing was changed.' : 'Done.' );
		},
		array( 'shortdesc' => 'WB-1801 audit fixes: repair the industry tab buttons, insurer-first home copy and results strip, launch-time labels, lighter images. --dry-run only reports.' )
	);
}
