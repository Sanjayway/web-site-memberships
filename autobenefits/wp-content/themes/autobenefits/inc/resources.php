<?php
/**
 * Resources hub (WB-1308): blogs, case studies and white papers, as on wayadvantage.com.
 *
 * Resources are their own post type with permalinks /resources/<type>/<slug>/, where
 * <type> is the post's Resource type term (blog, case-studies, white-papers). The
 * /resources/ landing page is an ordinary Page using the "Auto Benefits - Resources"
 * template; its copy is in the "Resources page" box on that page's edit screen.
 * Adding a Resource type adds a tab. Nothing on these pages is written in code.
 *
 * @package autobenefits
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Bump when the rewrite rules below change, so they are flushed once on the next load. */
define( 'AUTOBENEFITS_RESOURCES_REWRITE', '1' );

add_action(
	'after_setup_theme',
	function () {
		add_theme_support( 'post-thumbnails', array( 'ab_resource' ) );
	},
	11
);

add_action(
	'init',
	function () {
		register_taxonomy(
			'ab_resource_type',
			'ab_resource',
			array(
				'labels'            => array(
					'name'          => 'Resource types',
					'singular_name' => 'Resource type',
					'add_new_item'  => 'Add resource type',
					'edit_item'     => 'Edit resource type',
					'menu_name'     => 'Resource types',
				),
				'description'       => 'One tab per type on the Resources page. The name is the tab label.',
				'public'            => false,
				'show_ui'           => true,
				'show_in_rest'      => true,
				'show_admin_column' => true,
				'hierarchical'      => true,
				'rewrite'           => false,
			)
		);
		register_taxonomy(
			'ab_resource_industry',
			'ab_resource',
			array(
				'labels'            => array(
					'name'          => 'Industries',
					'singular_name' => 'Industry',
					'add_new_item'  => 'Add industry',
					'edit_item'     => 'Edit industry',
					'menu_name'     => 'Industries',
				),
				'description'       => 'The industry tag shown on each resource card.',
				'public'            => false,
				'show_ui'           => true,
				'show_in_rest'      => true,
				'show_admin_column' => true,
				'hierarchical'      => true,
				'rewrite'           => false,
			)
		);
		register_post_type(
			'ab_resource',
			array(
				'labels'              => array(
					'name'          => 'Resources',
					'singular_name' => 'Resource',
					'add_new_item'  => 'Add Resource',
					'edit_item'     => 'Edit Resource',
					'menu_name'     => 'Resources',
				),
				'description'         => 'Blogs, case studies and white papers on the Resources page. The card summary is the Excerpt and the card image is the Featured image.',
				'public'              => true,
				'show_in_rest'        => true,
				'menu_icon'           => 'dashicons-book-alt',
				'menu_position'       => 21,
				'supports'            => array( 'title', 'editor', 'excerpt', 'thumbnail', 'author', 'revisions' ),
				'taxonomies'          => array( 'ab_resource_type', 'ab_resource_industry' ),
				'has_archive'         => false,
				'exclude_from_search' => false,
				'rewrite'             => array(
					'slug'       => 'resources/%ab_resource_type%',
					'with_front' => false,
				),
			)
		);
		add_rewrite_tag( '%ab_resource_type%', '([^/]+)' );

		if ( get_option( 'autobenefits_resources_rewrite' ) !== AUTOBENEFITS_RESOURCES_REWRITE ) {
			flush_rewrite_rules( false );
			update_option( 'autobenefits_resources_rewrite', AUTOBENEFITS_RESOURCES_REWRITE, false );
		}
	},
	20
);

/** The post's first Resource type term, or null. */
function autobenefits_resource_type_term( $post_id ) {
	$terms = get_the_terms( $post_id, 'ab_resource_type' );
	return ( $terms && ! is_wp_error( $terms ) ) ? $terms[0] : null;
}

add_filter(
	'post_type_link',
	function ( $link, $post ) {
		if ( 'ab_resource' !== $post->post_type || false === strpos( $link, '%ab_resource_type%' ) ) {
			return $link;
		}
		$term = autobenefits_resource_type_term( $post->ID );
		return str_replace( '%ab_resource_type%', $term ? $term->slug : 'item', $link );
	},
	10,
	2
);

/** Resource type term fields: the card label ("Blog") and card link text ("Read article"). */
function autobenefits_resource_type_fields() {
	return array(
		'card_label' => array( 'Card label', 'Shown on each card, e.g. "Blog". The name above is the tab label, e.g. "Blogs".' ),
		'cta_label'  => array( 'Card link text', 'e.g. "Read article", "Read case study", "Download white paper".' ),
	);
}

add_action(
	'ab_resource_type_add_form_fields',
	function () {
		foreach ( autobenefits_resource_type_fields() as $key => $field ) {
			printf(
				'<div class="form-field"><label for="%1$s">%2$s</label><input type="text" id="%1$s" name="%1$s" value=""><p>%3$s</p></div>',
				esc_attr( $key ),
				esc_html( $field[0] ),
				esc_html( $field[1] )
			);
		}
		wp_nonce_field( 'autobenefits_type_meta', 'autobenefits_type_nonce' );
	}
);

add_action(
	'ab_resource_type_edit_form_fields',
	function ( $term ) {
		foreach ( autobenefits_resource_type_fields() as $key => $field ) {
			printf(
				'<tr class="form-field"><th scope="row"><label for="%1$s">%2$s</label></th><td><input type="text" id="%1$s" name="%1$s" value="%3$s"><p class="description">%4$s</p></td></tr>',
				esc_attr( $key ),
				esc_html( $field[0] ),
				esc_attr( (string) get_term_meta( $term->term_id, $key, true ) ),
				esc_html( $field[1] )
			);
		}
		wp_nonce_field( 'autobenefits_type_meta', 'autobenefits_type_nonce' );
	}
);

function autobenefits_save_resource_type( $term_id ) {
	if ( ! isset( $_POST['autobenefits_type_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['autobenefits_type_nonce'] ), 'autobenefits_type_meta' ) ) {
		return;
	}
	if ( ! current_user_can( 'manage_categories' ) ) {
		return;
	}
	foreach ( array_keys( autobenefits_resource_type_fields() ) as $key ) {
		if ( isset( $_POST[ $key ] ) ) {
			update_term_meta( $term_id, $key, sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) );
		}
	}
}
add_action( 'created_ab_resource_type', 'autobenefits_save_resource_type' );
add_action( 'edited_ab_resource_type', 'autobenefits_save_resource_type' );

/** The published Resources page's ID, or 0. */
function autobenefits_resources_page_id() {
	static $id = null;
	if ( null === $id ) {
		$pages = get_pages(
			array(
				'meta_key'   => '_wp_page_template',
				'meta_value' => 'page-resources.php',
				'number'     => 1,
			)
		);
		$id = $pages ? (int) $pages[0]->ID : 0;
	}
	return $id;
}

/** A field from the Resources page, or ''. */
function autobenefits_rs( $key, $page_id = 0 ) {
	$page_id = $page_id ? $page_id : autobenefits_resources_page_id();
	return $page_id ? trim( (string) get_post_meta( $page_id, 'autobenefits_rs_' . $key, true ) ) : '';
}

/** A resource's own field, or ''. */
function autobenefits_res( $key, $post_id ) {
	return trim( (string) get_post_meta( $post_id, 'autobenefits_res_' . $key, true ) );
}

/** Everything a card needs about one resource. */
function autobenefits_resource_card( $post ) {
	$term     = autobenefits_resource_type_term( $post->ID );
	$industry = get_the_terms( $post->ID, 'ab_resource_industry' );
	$thumb    = (int) get_post_thumbnail_id( $post->ID );
	return array(
		'title'    => get_the_title( $post ),
		'url'      => get_permalink( $post ),
		'summary'  => has_excerpt( $post ) ? get_the_excerpt( $post ) : '',
		'image'    => $thumb ? wp_get_attachment_image_url( $thumb, 'full' ) : '',
		'alt'      => $thumb ? (string) get_post_meta( $thumb, '_wp_attachment_image_alt', true ) : '',
		'type'     => $term ? $term->slug : '',
		'label'    => $term ? (string) get_term_meta( $term->term_id, 'card_label', true ) : '',
		'cta'      => $term ? (string) get_term_meta( $term->term_id, 'cta_label', true ) : '',
		'industry' => ( $industry && ! is_wp_error( $industry ) ) ? $industry[0]->name : '',
	);
}

/** The type / industry tags on a card or a resource page. */
function autobenefits_resource_tags( $card ) {
	if ( ! $card['label'] && ! $card['industry'] ) {
		return;
	}
	echo '<div class="rs-tags">';
	if ( $card['label'] ) {
		printf( '<span class="rs-tag rs-tag--%s">%s</span>', esc_attr( $card['type'] ), esc_html( $card['label'] ) );
	}
	if ( $card['industry'] ) {
		printf( '<span class="rs-tag">%s</span>', esc_html( $card['industry'] ) );
	}
	echo '</div>';
}

/** One card in the grid. */
function autobenefits_resource_card_html( $card ) {
	?>
	<a class="rs-card" href="<?php echo esc_url( $card['url'] ); ?>">
		<?php if ( $card['image'] ) : ?>
			<img class="rs-card__media" src="<?php echo esc_url( $card['image'] ); ?>" alt="<?php echo esc_attr( $card['alt'] ); ?>" loading="lazy">
		<?php else : ?>
			<span class="rs-card__media rs-card__media--empty" aria-hidden="true"><svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><path d="M14 2v6h6M8 13h8M8 17h5"></path></svg></span>
		<?php endif; ?>
		<span class="rs-card__body">
			<?php autobenefits_resource_tags( $card ); ?>
			<span class="rs-card__title"><?php echo esc_html( $card['title'] ); ?></span>
			<?php if ( $card['summary'] ) : ?>
				<span class="rs-card__summary"><?php echo esc_html( $card['summary'] ); ?></span>
			<?php endif; ?>
			<?php if ( $card['cta'] ) : ?>
				<span class="rs-link"><?php echo esc_html( $card['cta'] ); ?></span>
			<?php endif; ?>
		</span>
	</a>
	<?php
}

/** The bottom banner (Resources page fields). An empty heading hides it. */
function autobenefits_resource_banner() {
	$heading = autobenefits_rs( 'cta_heading' );
	if ( ! $heading ) {
		return;
	}
	$label = autobenefits_rs( 'cta_label' );
	$url   = autobenefits_rs( 'cta_url' );
	?>
	<section class="rs-banner">
		<div class="rs-banner__inner">
			<div>
				<h2 class="rs-banner__title"><?php echo esc_html( $heading ); ?></h2>
				<?php if ( autobenefits_rs( 'cta_body' ) ) : ?>
					<p class="rs-banner__body"><?php echo esc_html( autobenefits_rs( 'cta_body' ) ); ?></p>
				<?php endif; ?>
			</div>
			<?php if ( $label ) : ?>
				<a class="rs-btn" href="<?php echo esc_url( autobenefits_menu_url( $url ? $url : '/' ) ); ?>"><?php echo esc_html( $label ); ?></a>
			<?php endif; ?>
		</div>
	</section>
	<?php
}

/** The Resources page's fields, shown on its edit screen. */
function autobenefits_resources_page_fields() {
	$featured = array( '' => '- Newest resource -' );
	foreach ( get_posts( array( 'post_type' => 'ab_resource', 'post_status' => 'publish', 'numberposts' => 200 ) ) as $p ) {
		$featured[ (string) $p->ID ] = get_the_title( $p );
	}
	return array(
		array( 'eyebrow', 'Hero eyebrow', 'text' ),
		array( 'heading', 'Hero heading', 'textarea' ),
		array( 'body', 'Hero intro', 'textarea' ),
		array( 'all_label', '"All" tab label', 'text', 'e.g. "All resources". The other tabs are the Resource types (Resources > Resource types).' ),
		array( 'featured', 'Featured resource', $featured, 'Shown large above the grid on the "All" tab.' ),
		array( 'featured_label', 'Featured badge', 'text', 'e.g. "Featured". Leave empty to hide.' ),
		array( 'per_page', 'Cards per page', 'text', 'A number. Empty means 9.' ),
		array( 'empty', 'Empty tab message', 'text', 'Shown when a tab has nothing published yet.' ),
		array( 'back_label', 'Back link on resource pages', 'text', 'e.g. "All resources". Leave empty to hide.' ),
		array( 'related_title', 'Related heading on resource pages', 'text', 'e.g. "Related resources". Leave empty to hide the row.' ),
		array( 'cta_heading', 'Bottom banner heading', 'text', 'Also shown on resource pages. Leave empty to hide the banner.' ),
		array( 'cta_body', 'Bottom banner text', 'textarea' ),
		array( 'cta_label', 'Bottom banner button label', 'text' ),
		array( 'cta_url', 'Bottom banner button link', 'text', 'e.g. /#demo' ),
	);
}

/** A resource's own fields. */
function autobenefits_resource_fields() {
	return array(
		array( 'date', 'Date (as shown)', 'text', 'Optional, e.g. July 2026. Leave empty to hide.' ),
		array( 'industry', 'Case study panel: Industry', 'text', 'Fill the three panel fields on case studies only. The panel is hidden while all three are empty.' ),
		array( 'company_size', 'Case study panel: Company size', 'text' ),
		array( 'location', 'Case study panel: Location', 'text' ),
		array( 'download_url', 'Download link (white papers)', 'url', 'A PDF from the Media Library (copy its File URL) or a gated HubSpot landing page.' ),
		array( 'download_label', 'Download button label', 'text', 'The button shows once this and the link are set.' ),
	);
}

add_action(
	'add_meta_boxes',
	function ( $post_type, $post ) {
		if ( 'ab_resource' === $post_type ) {
			add_meta_box( 'autobenefits_res', 'Resource details', 'autobenefits_render_fields_box', 'ab_resource', 'normal', 'high', array( 'prefix' => 'autobenefits_res_', 'fields' => autobenefits_resource_fields() ) );
		}
		if ( 'page' === $post_type && $post && 'page-resources.php' === get_page_template_slug( $post->ID ) ) {
			add_meta_box( 'autobenefits_rs', 'Resources page', 'autobenefits_render_fields_box', 'page', 'normal', 'high', array( 'prefix' => 'autobenefits_rs_', 'fields' => autobenefits_resources_page_fields() ) );
		}
	},
	10,
	2
);

function autobenefits_render_fields_box( $post, $box ) {
	wp_nonce_field( 'autobenefits_fields', 'autobenefits_fields_nonce' );
	echo '<table class="form-table" role="presentation"><tbody>';
	foreach ( $box['args']['fields'] as $f ) {
		$name  = $box['args']['prefix'] . $f[0];
		$value = (string) get_post_meta( $post->ID, $name, true );
		echo '<tr><th scope="row"><label for="' . esc_attr( $name ) . '">' . esc_html( $f[1] ) . '</label></th><td>';
		if ( is_array( $f[2] ) ) {
			echo '<select id="' . esc_attr( $name ) . '" name="' . esc_attr( $name ) . '">';
			foreach ( $f[2] as $k => $label ) {
				printf( '<option value="%s"%s>%s</option>', esc_attr( $k ), selected( $value, (string) $k, false ), esc_html( $label ) );
			}
			echo '</select>';
		} elseif ( 'textarea' === $f[2] ) {
			printf( '<textarea class="large-text" rows="3" id="%1$s" name="%1$s">%2$s</textarea>', esc_attr( $name ), esc_textarea( $value ) );
		} else {
			printf( '<input class="large-text" type="%3$s" id="%1$s" name="%1$s" value="%2$s">', esc_attr( $name ), esc_attr( $value ), 'url' === $f[2] ? 'url' : 'text' );
		}
		if ( ! empty( $f[3] ) ) {
			echo '<p class="description">' . esc_html( $f[3] ) . '</p>';
		}
		echo '</td></tr>';
	}
	echo '</tbody></table>';
}

add_action(
	'save_post',
	function ( $post_id, $post ) {
		if ( ! isset( $_POST['autobenefits_fields_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['autobenefits_fields_nonce'] ), 'autobenefits_fields' ) ) {
			return;
		}
		if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}
		if ( 'ab_resource' === $post->post_type ) {
			list( $prefix, $fields ) = array( 'autobenefits_res_', autobenefits_resource_fields() );
		} elseif ( 'page' === $post->post_type && 'page-resources.php' === get_page_template_slug( $post_id ) ) {
			list( $prefix, $fields ) = array( 'autobenefits_rs_', autobenefits_resources_page_fields() );
		} else {
			return;
		}
		foreach ( $fields as $f ) {
			$name = $prefix . $f[0];
			$raw  = isset( $_POST[ $name ] ) ? wp_unslash( $_POST[ $name ] ) : '';
			if ( 'url' === $f[2] ) {
				$clean = esc_url_raw( $raw );
			} elseif ( 'textarea' === $f[2] ) {
				$clean = sanitize_textarea_field( $raw );
			} else {
				$clean = sanitize_text_field( $raw );
			}
			update_post_meta( $post_id, $name, $clean );
		}
	},
	10,
	2
);

/**
 * One-time setup, run by the menu seed: the three Resource types and a DRAFT Resources
 * page with starter copy. Returns the page ID (any status). Nothing existing is touched.
 */
function autobenefits_resources_setup() {
	$types = array(
		array( 'Blogs', 'blog', 'Blog', 'Read article' ),
		array( 'Case studies', 'case-studies', 'Case study', 'Read case study' ),
		array( 'White papers', 'white-papers', 'White paper', 'Download white paper' ),
	);
	foreach ( $types as $t ) {
		if ( term_exists( $t[1], 'ab_resource_type' ) ) {
			continue;
		}
		$made = wp_insert_term( $t[0], 'ab_resource_type', array( 'slug' => $t[1] ) );
		if ( ! is_wp_error( $made ) ) {
			update_term_meta( $made['term_id'], 'card_label', $t[2] );
			update_term_meta( $made['term_id'], 'cta_label', $t[3] );
		}
	}

	$found = get_posts(
		array(
			'post_type'   => 'page',
			'post_status' => array( 'publish', 'draft', 'pending', 'private', 'future' ),
			'meta_key'    => '_wp_page_template',
			'meta_value'  => 'page-resources.php',
			'numberposts' => 1,
			'fields'      => 'ids',
		)
	);
	if ( $found ) {
		return (int) $found[0];
	}
	$id = wp_insert_post(
		array(
			'post_type'   => 'page',
			'post_status' => 'draft',
			'post_title'  => 'Resources',
			'post_name'   => 'resources',
		),
		true
	);
	if ( is_wp_error( $id ) || ! $id ) {
		return 0;
	}
	update_post_meta( $id, '_wp_page_template', 'page-resources.php' );
	foreach ( array(
		'eyebrow' => 'Resources',
		'heading' => 'Insights for VSC providers, warranty groups and dealers',
		'body' => 'Blogs, case studies and white papers on roadside replacement, member benefits and dealer retention.',
		'all_label' => 'All resources',
		'featured_label' => 'Featured',
		'per_page' => '9',
		'empty' => 'Nothing here yet - check back soon.',
		'back_label' => 'All resources',
		'related_title' => 'Related resources',
		'cta_heading' => 'See Auto Benefits in action',
		'cta_body' => 'Book a demo to see how roadside replacement and member benefits fit your program.',
		'cta_label' => 'Book a demo',
		'cta_url' => '/#demo',
	) as $key => $value ) {
		update_post_meta( $id, 'autobenefits_rs_' . $key, $value );
	}
	return (int) $id;
}

/** Styles for the Resources templates, in this site's colours. Printed by those templates only. */
function autobenefits_resources_css() {
	?>
<style>
.rs-hero{background:#101223;color:#fff;padding:72px clamp(20px,4vw,32px) 96px}
.rs-hero__inner,.rs-main__inner,.rs-banner__inner{max-width:1200px;margin:0 auto}
.rs-hero__inner{display:flex;flex-direction:column;gap:16px}
.rs-eyebrow{font-size:12px;font-weight:700;letter-spacing:.16em;text-transform:uppercase;color:#0CF0BB}
.rs-hero__title{margin:0;font-family:'Plus Jakarta Sans',sans-serif;font-weight:800;font-size:clamp(34px,4vw,52px);line-height:1.08;letter-spacing:-.02em;max-width:20ch}
.rs-hero__body{margin:0;max-width:60ch;font-size:18px;line-height:1.6;color:rgba(255,255,255,.75)}
.rs-main{padding:0 clamp(20px,4vw,32px) 96px}
.rs-main__inner{display:flex;flex-direction:column;gap:40px}
.rs-main--related{padding-top:24px}
.rs-heading{margin:0;font-family:'Plus Jakarta Sans',sans-serif;font-weight:800;font-size:28px;color:#101223}
.rs-tabs{display:flex;flex-wrap:wrap;gap:10px;margin-top:-26px}
.rs-tab{display:inline-flex;align-items:center;gap:8px;min-height:52px;padding:0 20px;border:1px solid #E5E7EB;border-radius:12px;background:#fff;box-shadow:0 8px 24px -8px rgba(16,24,40,.14);font-size:15px;font-weight:600;color:#101223;text-decoration:none}
.rs-tab:hover{background:#F3F5F9}
.rs-tab.is-active{background:#0CF0BB;border-color:#0CF0BB;color:#101223}
.rs-tab:focus-visible,.rs-card:focus-visible,.rs-feature:focus-visible,.rs-btn:focus-visible{outline:2px solid #101223;outline-offset:2px}
.rs-tab__count{padding:2px 8px;border-radius:999px;background:#F3F5F9;font-size:12px;font-weight:700;color:#555963}
.rs-tab.is-active .rs-tab__count{background:rgba(255,255,255,.25);color:inherit}
.rs-tags{display:flex;flex-wrap:wrap;gap:8px}
.rs-tag{display:inline-flex;align-items:center;height:24px;padding:0 9px;border-radius:6px;background:#F3F5F9;font-size:11px;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:#555963}
.rs-tag--feature{background:#101223;color:#fff}
.rs-tag--blog{background:#E7FEF8;color:#07765D}
.rs-tag--case-studies{background:#FFF1E6;color:#A34A00}
.rs-tag--white-papers{background:#ECEBFF;color:#4B3BC4}
.rs-feature{display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,420px),1fr));border:1px solid #E5E7EB;border-radius:18px;overflow:hidden;background:#fff;color:#101223;text-decoration:none}
.rs-feature__media{display:block;width:100%;height:100%;min-height:260px;aspect-ratio:16/9;object-fit:cover}
.rs-feature__body{display:flex;flex-direction:column;justify-content:center;gap:16px;padding:44px}
.rs-feature__body>.rs-tag,.rs-feature__body>.rs-tags{align-self:flex-start}
.rs-feature__title{font-family:'Plus Jakarta Sans',sans-serif;font-weight:800;font-size:clamp(24px,2.6vw,32px);line-height:1.15}
.rs-feature__summary,.rs-card__summary{color:#555963;line-height:1.6}
.rs-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:24px}
.rs-card{display:flex;flex-direction:column;border:1px solid #E5E7EB;border-radius:16px;overflow:hidden;background:#fff;color:#101223;text-decoration:none;transition:box-shadow 180ms ease-in-out,transform 180ms ease-in-out}
.rs-card:hover,.rs-feature:hover{box-shadow:0 8px 24px -8px rgba(16,24,40,.18)}
.rs-card:hover{transform:translateY(-2px)}
.rs-card__media{display:block;width:100%;aspect-ratio:16/9;object-fit:cover}
.rs-card__media--empty{display:flex;align-items:center;justify-content:center;background:#101223;color:#0CF0BB}
.rs-card__body{flex:1;display:flex;flex-direction:column;gap:12px;padding:24px}
.rs-card__title{font-family:'Plus Jakarta Sans',sans-serif;font-weight:700;font-size:20px;line-height:1.3}
.rs-card__summary{font-size:14px}
.rs-link{margin-top:auto;font-size:14px;font-weight:700;color:#101223}
.rs-link::after{content:" \2192"}
.rs-pages ul{display:flex;flex-wrap:wrap;justify-content:center;gap:8px;margin:0;padding:0;list-style:none}
.rs-pages .page-numbers{display:inline-flex;align-items:center;justify-content:center;min-width:44px;height:44px;padding:0 12px;border:1px solid #E5E7EB;border-radius:10px;font-weight:600;color:#101223;text-decoration:none}
.rs-pages .page-numbers.current{background:#101223;border-color:#101223;color:#fff}
.rs-empty{margin:0;color:#555963;font-size:16px}
.rs-banner{background:#E7FEF8;padding:72px clamp(20px,4vw,32px)}
.rs-banner__inner{display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:24px 48px}
.rs-banner__title{margin:0;font-family:'Plus Jakarta Sans',sans-serif;font-weight:800;font-size:clamp(26px,3vw,36px);color:#101223}
.rs-banner__body{margin:10px 0 0;max-width:56ch;color:#555963;line-height:1.6}
.rs-btn{display:inline-flex;align-items:center;min-height:52px;padding:0 26px;border-radius:8px;background:#101223;color:#fff;font-size:15px;font-weight:700;text-decoration:none}
.rs-btn--accent{align-self:flex-start;background:#0CF0BB;color:#101223}
.rs-single{max-width:820px;margin:0 auto;padding:64px clamp(20px,4vw,32px) 72px;display:flex;flex-direction:column;gap:24px;color:#101223}
.rs-back{font-size:14px;font-weight:600;color:#555963;text-decoration:none}
.rs-single__title{margin:0;font-family:'Plus Jakarta Sans',sans-serif;font-weight:800;font-size:clamp(30px,3.6vw,44px);line-height:1.1}
.rs-single__summary{margin:0;font-size:18px;line-height:1.6;color:#555963}
.rs-single__date{margin:0;font-size:14px;color:#555963}
.rs-single__media{display:block;width:100%;aspect-ratio:16/9;object-fit:cover;border-radius:16px}
.rs-facts{display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:16px;margin:0;padding:20px 24px;border:1px solid #E5E7EB;border-radius:12px;background:#F3F5F9}
.rs-facts dt{font-size:12px;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:#555963}
.rs-facts dd{margin:4px 0 0;font-weight:600}
.rs-prose{font-size:16px;line-height:1.75}
.rs-prose h2{font-family:'Plus Jakarta Sans',sans-serif;font-size:24px;margin:40px 0 12px}
.rs-prose img{max-width:100%;height:auto}
@media (max-width:1100px){.rs-grid{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media (max-width:620px){.rs-grid{grid-template-columns:1fr}.rs-feature__body{padding:24px}.rs-hero{padding-top:48px;padding-bottom:72px}}
</style>
	<?php
}
