<?php
/**
 * Template Name: Auto Benefits - Resources
 *
 * The Resources hub (WB-1308). Hero, tabs, featured item and banner are this page's
 * own fields ("Resources page" box); the tabs are the Resource types and the cards are
 * published Resources, newest first. Tabs are plain ?type= links, so filtering works
 * without JavaScript.
 *
 * @package autobenefits
 */

get_header();
$id       = get_the_ID();
$types    = get_terms( array( 'taxonomy' => 'ab_resource_type', 'hide_empty' => false, 'orderby' => 'name' ) );
$types    = is_wp_error( $types ) ? array() : $types;
$current  = isset( $_GET['type'] ) ? sanitize_key( wp_unslash( $_GET['type'] ) ) : '';
$current  = in_array( $current, wp_list_pluck( $types, 'slug' ), true ) ? $current : '';
$paged    = max( 1, isset( $_GET['pg'] ) ? absint( $_GET['pg'] ) : 1 );
$per_page = (int) autobenefits_rs( 'per_page', $id );
$per_page = $per_page > 0 ? min( $per_page, 48 ) : 9;
$base     = get_permalink( $id );

// The featured card shows on the first page of "All" only, and is left out of the grid there.
$featured_id = 0;
if ( '' === $current && 1 === $paged ) {
	$featured_id = (int) autobenefits_rs( 'featured', $id );
	if ( ! $featured_id || 'publish' !== get_post_status( $featured_id ) || 'ab_resource' !== get_post_type( $featured_id ) ) {
		$newest      = get_posts( array( 'post_type' => 'ab_resource', 'post_status' => 'publish', 'numberposts' => 1, 'fields' => 'ids' ) );
		$featured_id = $newest ? (int) $newest[0] : 0;
	}
}

$args = array(
	'post_type'      => 'ab_resource',
	'post_status'    => 'publish',
	'posts_per_page' => $per_page,
	'paged'          => $paged,
	'post__not_in'   => $featured_id ? array( $featured_id ) : array(),
);
if ( $current ) {
	$args['tax_query'] = array( array( 'taxonomy' => 'ab_resource_type', 'field' => 'slug', 'terms' => $current ) );
}
$query  = new WP_Query( $args );
$counts = array( '' => (int) wp_count_posts( 'ab_resource' )->publish );
foreach ( $types as $type ) {
	$counts[ $type->slug ] = (int) ( new WP_Query(
		array(
			'post_type'      => 'ab_resource',
			'post_status'    => 'publish',
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'tax_query'      => array( array( 'taxonomy' => 'ab_resource_type', 'field' => 'slug', 'terms' => $type->slug ) ),
		)
	) )->found_posts;
}
?>
<div>
<?php autobenefits_resources_css(); ?>
<div class="ab-header" style="position: sticky; top: 0; z-index: 50; background: rgba(255,255,255,0.92); backdrop-filter: blur(8px); box-shadow: inset 0px -1px 0px 0px #E5E7EB">
  <div class="ab-header-row" style="max-width: 1200px; margin: 0 auto; display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap; min-height: 72px; padding: 12px clamp(20px, 4vw, 32px)">
    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" style="display: flex; align-items: center; gap: 10px; color: #101223">
      <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/logo-autobenefits.svg" alt="Auto Benefits" width="164" height="34" style="display: block; height: 34px; width: auto">
    </a>
    <div class="ab-header-links" style="display: flex; align-items: center; gap: clamp(14px, 2vw, 32px); flex-wrap: wrap">
      <?php autobenefits_menu_links( 'header_resources', 'font-size: 14px; font-weight: 500; color: #555963' ); ?>
      <a class="ab-x56" href="<?php echo esc_url( home_url( '/' ) ); ?>#demo" style="display: inline-flex; align-items: center; height: 40px; padding: 0 20px; background: #101223; color: #FFFFFF; border-radius: 6px; font-size: 14px; font-weight: 600; transition: background 120ms ease-out">Book a demo</a>
    </div>
  </div>
</div>
<section class="rs-hero">
	<div class="rs-hero__inner">
		<?php if ( autobenefits_rs( 'eyebrow', $id ) ) : ?>
			<span class="rs-eyebrow"><?php echo esc_html( autobenefits_rs( 'eyebrow', $id ) ); ?></span>
		<?php endif; ?>
		<h1 class="rs-hero__title"><?php echo esc_html( autobenefits_rs( 'heading', $id ) ? autobenefits_rs( 'heading', $id ) : get_the_title() ); ?></h1>
		<?php if ( autobenefits_rs( 'body', $id ) ) : ?>
			<p class="rs-hero__body"><?php echo esc_html( autobenefits_rs( 'body', $id ) ); ?></p>
		<?php endif; ?>
	</div>
</section>

<section class="rs-main">
	<div class="rs-main__inner">
		<?php if ( $types ) : ?>
			<nav class="rs-tabs" aria-label="Resource types">
				<?php
				$tabs = array( array( '', autobenefits_rs( 'all_label', $id ) ) );
				foreach ( $types as $t ) {
					$tabs[] = array( $t->slug, $t->name );
				}
				foreach ( $tabs as $tab ) :
					if ( '' === $tab[1] ) {
						continue;
					}
					$on = $tab[0] === $current;
					?>
					<a class="rs-tab<?php echo $on ? ' is-active' : ''; ?>" href="<?php echo esc_url( $tab[0] ? add_query_arg( 'type', $tab[0], $base ) : $base ); ?>"<?php echo $on ? ' aria-current="page"' : ''; ?>>
						<?php echo esc_html( $tab[1] ); ?>
						<span class="rs-tab__count"><?php echo esc_html( number_format_i18n( $counts[ $tab[0] ] ?? 0 ) ); ?></span>
					</a>
				<?php endforeach; ?>
			</nav>
		<?php endif; ?>

		<?php
		if ( $featured_id ) :
			$card  = autobenefits_resource_card( get_post( $featured_id ) );
			$badge = autobenefits_rs( 'featured_label', $id );
			?>
			<a class="rs-feature" href="<?php echo esc_url( $card['url'] ); ?>">
				<?php if ( $card['image'] ) : ?>
					<img class="rs-feature__media" src="<?php echo esc_url( $card['image'] ); ?>" alt="<?php echo esc_attr( $card['alt'] ); ?>">
				<?php endif; ?>
				<span class="rs-feature__body">
					<?php if ( $badge ) : ?>
						<span class="rs-tag rs-tag--feature"><?php echo esc_html( $badge ); ?></span>
					<?php endif; ?>
					<?php autobenefits_resource_tags( $card ); ?>
					<span class="rs-feature__title"><?php echo esc_html( $card['title'] ); ?></span>
					<?php if ( $card['summary'] ) : ?>
						<span class="rs-feature__summary"><?php echo esc_html( $card['summary'] ); ?></span>
					<?php endif; ?>
					<?php if ( $card['cta'] ) : ?>
						<span class="rs-link"><?php echo esc_html( $card['cta'] ); ?></span>
					<?php endif; ?>
				</span>
			</a>
		<?php endif; ?>

		<?php if ( $query->have_posts() ) : ?>
			<div class="rs-grid">
				<?php
				foreach ( $query->posts as $item ) {
					autobenefits_resource_card_html( autobenefits_resource_card( $item ) );
				}
				?>
			</div>
			<?php
			$links = paginate_links(
				array(
					'base'      => add_query_arg( 'pg', '%#%', $current ? add_query_arg( 'type', $current, $base ) : $base ),
					'format'    => '',
					'current'   => $paged,
					'total'     => (int) $query->max_num_pages,
					'type'      => 'list',
					'prev_text' => '&larr;',
					'next_text' => '&rarr;',
				)
			);
			if ( $links ) {
				echo '<nav class="rs-pages">' . wp_kses_post( $links ) . '</nav>';
			}
			?>
		<?php elseif ( ! $featured_id && autobenefits_rs( 'empty', $id ) ) : ?>
			<p class="rs-empty"><?php echo esc_html( autobenefits_rs( 'empty', $id ) ); ?></p>
		<?php endif; ?>
	</div>
</section>

<?php autobenefits_resource_banner(); ?>
<div style="background: #FFFFFF; box-shadow: inset 0px 1px 0px 0px #E5E7EB">
  <?php get_template_part( 'template-parts/footer-signup', null, array( 'inner' => true ) ); ?>
  <div style="max-width: 1200px; margin: 0 auto; padding: 40px clamp(20px, 4vw, 32px); display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 24px">
    <a class="ab-x58" href="<?php echo esc_url( home_url( '/' ) ); ?>" style="display: inline-flex; align-items: center; gap: 8px; font-size: 14px; font-weight: 600; color: #6B7280">
      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5"></path><path d="m12 19-7-7 7-7"></path></svg>
      Back to Auto Benefits
    </a>
    <div style="display: flex; gap: 24px; flex-wrap: wrap">
      <?php autobenefits_menu_links( 'footer_inner', 'font-size: 13px; color: #6B7280', 'ab-mf', 'footer_inner_resources' ); ?>
      <?php autobenefits_cookie_prefs_link( 'font-size: 13px; color: #6B7280' ); ?>
    </div>
    <div style="font-size: 13px; color: #A7ABB3">© 2026 Auto Benefits. All rights reserved.</div>
  </div>
</div>
<?php
get_footer();
