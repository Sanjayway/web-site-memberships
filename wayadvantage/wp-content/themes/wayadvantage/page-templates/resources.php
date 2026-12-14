<?php
/**
 * Template Name: Resources
 *
 * The Resources hub (WB-1207). Hero, tabs and banner are this page's own fields; the tabs
 * are the Resource type terms and the cards are published Resources, newest first. Tabs
 * are plain links (?type=<slug>) so filtering works without JavaScript.
 */
get_header();
$id       = get_the_ID();
$types    = get_terms( array( 'taxonomy' => 'wa_resource_type', 'hide_empty' => false, 'orderby' => 'name' ) );
$types    = is_wp_error( $types ) ? array() : $types;
$current  = isset( $_GET['type'] ) ? sanitize_key( wp_unslash( $_GET['type'] ) ) : '';
$current  = in_array( $current, wp_list_pluck( $types, 'slug' ), true ) ? $current : '';
$paged    = max( 1, isset( $_GET['pg'] ) ? absint( $_GET['pg'] ) : 1 );
$per_page = (int) wa_field( 'wa_rs_per_page', $id );
$per_page = $per_page > 0 ? min( $per_page, 48 ) : 9;
$base     = get_permalink( $id );

// The featured card shows on the first page of "All" only, and is left out of the grid there.
$featured_id = 0;
if ( '' === $current && 1 === $paged ) {
	$featured_id = (int) wa_field( 'wa_rs_featured', $id );
	if ( ! $featured_id || 'publish' !== get_post_status( $featured_id ) || 'wa_resource' !== get_post_type( $featured_id ) ) {
		$newest      = get_posts( array( 'post_type' => 'wa_resource', 'post_status' => 'publish', 'numberposts' => 1, 'fields' => 'ids' ) );
		$featured_id = $newest ? (int) $newest[0] : 0;
	}
}

$args = array(
	'post_type'      => 'wa_resource',
	'post_status'    => 'publish',
	'posts_per_page' => $per_page,
	'paged'          => $paged,
	'orderby'        => 'date',
	'order'          => 'DESC',
	'post__not_in'   => $featured_id ? array( $featured_id ) : array(),
);
if ( $current ) {
	$args['tax_query'] = array( array( 'taxonomy' => 'wa_resource_type', 'field' => 'slug', 'terms' => $current ) );
}
$query = new WP_Query( $args );

$counts = array( '' => (int) wp_count_posts( 'wa_resource' )->publish );
foreach ( $types as $type ) {
	$counts[ $type->slug ] = (int) ( new WP_Query( array(
		'post_type'      => 'wa_resource',
		'post_status'    => 'publish',
		'posts_per_page' => 1,
		'fields'         => 'ids',
		'no_found_rows'  => false,
		'tax_query'      => array( array( 'taxonomy' => 'wa_resource_type', 'field' => 'slug', 'terms' => $type->slug ) ),
	) ) )->found_posts;
}
?>
<section class="wa-res-hero">
	<div class="wa-res-hero__inner">
		<?php
		$eyebrow = wa_field( 'wa_rs_eyebrow', $id );
		if ( $eyebrow ) {
			printf( '<span class="wa-eyebrow wa-eyebrow--light">%s</span>', esc_html( $eyebrow ) );
		}
		$heading = wa_field( 'wa_rs_heading', $id, get_the_title() );
		if ( $heading ) {
			printf( '<h1 class="wa-res-hero__title">%s</h1>', esc_html( $heading ) );
		}
		$body = wa_field( 'wa_rs_body', $id );
		if ( $body ) {
			printf( '<p class="wa-res-hero__body">%s</p>', esc_html( $body ) );
		}
		?>
	</div>
</section>

<section class="wa-res">
	<div class="wa-res__inner">
		<?php if ( $types ) : ?>
			<nav class="wa-res-tabs" aria-label="<?php esc_attr_e( 'Resource types', 'wayadvantage' ); ?>">
				<?php
				$tabs = array_merge(
					array( array( 'slug' => '', 'label' => wa_field( 'wa_rs_all_label', $id ) ) ),
					array_map( function ( $t ) {
						return array( 'slug' => $t->slug, 'label' => $t->name );
					}, $types )
				);
				foreach ( $tabs as $tab ) :
					if ( '' === $tab['label'] ) {
						continue;
					}
					$is_current = $tab['slug'] === $current;
					$url        = $tab['slug'] ? add_query_arg( 'type', $tab['slug'], $base ) : $base;
					?>
					<a class="wa-res-tabs__tab<?php echo $is_current ? ' is-active' : ''; ?>" href="<?php echo esc_url( $url ); ?>"<?php echo $is_current ? ' aria-current="page"' : ''; ?>>
						<?php echo esc_html( $tab['label'] ); ?>
						<span class="wa-res-tabs__count"><?php echo esc_html( number_format_i18n( $counts[ $tab['slug'] ] ?? 0 ) ); ?></span>
					</a>
				<?php endforeach; ?>
			</nav>
		<?php endif; ?>

		<?php
		if ( $featured_id ) :
			$card  = wa_resource_card( get_post( $featured_id ) );
			$badge = wa_field( 'wa_rs_featured_label', $id );
			?>
			<a class="wa-res-feature" href="<?php echo esc_url( $card['url'] ); ?>">
				<?php if ( $card['image'] ) : ?>
					<img class="wa-res-feature__media" src="<?php echo esc_url( $card['image'] ); ?>" alt="<?php echo esc_attr( $card['alt'] ); ?>">
				<?php endif; ?>
				<div class="wa-res-feature__body">
					<div class="wa-res-card__tags">
						<?php if ( $badge ) : ?>
							<span class="wa-res-tag wa-res-tag--feature"><?php echo esc_html( $badge ); ?></span>
						<?php endif; ?>
						<?php if ( $card['label'] ) : ?>
							<span class="wa-res-tag wa-res-tag--<?php echo esc_attr( $card['type'] ); ?>"><?php echo esc_html( $card['label'] ); ?></span>
						<?php endif; ?>
						<?php if ( $card['industry'] ) : ?>
							<span class="wa-res-tag"><?php echo esc_html( $card['industry'] ); ?></span>
						<?php endif; ?>
					</div>
					<h2 class="wa-res-feature__title"><?php echo esc_html( $card['title'] ); ?></h2>
					<?php if ( $card['summary'] ) : ?>
						<p class="wa-res-feature__summary"><?php echo esc_html( $card['summary'] ); ?></p>
					<?php endif; ?>
					<?php if ( $card['cta'] ) : ?>
						<span class="wa-card__link"><?php echo esc_html( $card['cta'] ); ?></span>
					<?php endif; ?>
				</div>
			</a>
		<?php endif; ?>

		<?php if ( $query->have_posts() ) : ?>
			<div class="wa-res-grid">
				<?php
				foreach ( $query->posts as $post_item ) {
					get_template_part( 'template-parts/resource-card', null, array( 'card' => wa_resource_card( $post_item ) ) );
				}
				?>
			</div>
			<?php
			$links = paginate_links( array(
				'base'      => add_query_arg( 'pg', '%#%', $current ? add_query_arg( 'type', $current, $base ) : $base ),
				'format'    => '',
				'current'   => $paged,
				'total'     => (int) $query->max_num_pages,
				'type'      => 'list',
				'prev_text' => '&larr;',
				'next_text' => '&rarr;',
			) );
			if ( $links ) {
				printf( '<nav class="wa-res-pages">%s</nav>', wp_kses_post( $links ) );
			}
			?>
		<?php elseif ( ! $featured_id ) : ?>
			<?php
			$empty = wa_field( 'wa_rs_empty', $id );
			if ( $empty ) {
				printf( '<p class="wa-res__empty">%s</p>', esc_html( $empty ) );
			}
			?>
		<?php endif; ?>
		<?php wp_reset_postdata(); ?>
	</div>
</section>

<?php
get_template_part( 'template-parts/resource-banner', null, array( 'page_id' => $id ) );
get_footer();
