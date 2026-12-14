<?php
/**
 * One resource (WB-1308). The body is the block editor's content; the labels, back
 * link, related row and banner come from the post, its Resource type and the
 * Resources page.
 *
 * @package autobenefits
 */

get_header();
$page_id = autobenefits_resources_page_id();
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
<?php
while ( have_posts() ) :
	the_post();
	$id   = get_the_ID();
	$card = autobenefits_resource_card( get_post() );
	?>
	<article class="rs-single">
		<?php if ( $page_id && autobenefits_rs( 'back_label' ) ) : ?>
			<a class="rs-back" href="<?php echo esc_url( get_permalink( $page_id ) ); ?>">&larr; <?php echo esc_html( autobenefits_rs( 'back_label' ) ); ?></a>
		<?php endif; ?>
		<?php autobenefits_resource_tags( $card ); ?>
		<h1 class="rs-single__title"><?php the_title(); ?></h1>
		<?php if ( $card['summary'] ) : ?>
			<p class="rs-single__summary"><?php echo esc_html( $card['summary'] ); ?></p>
		<?php endif; ?>
		<?php if ( autobenefits_res( 'date', $id ) ) : ?>
			<p class="rs-single__date"><?php echo esc_html( autobenefits_res( 'date', $id ) ); ?></p>
		<?php endif; ?>
		<?php if ( $card['image'] ) : ?>
			<img class="rs-single__media" src="<?php echo esc_url( $card['image'] ); ?>" alt="<?php echo esc_attr( $card['alt'] ); ?>">
		<?php endif; ?>
		<?php
		$facts = array_filter(
			array(
				'Industry'     => autobenefits_res( 'industry', $id ),
				'Company size' => autobenefits_res( 'company_size', $id ),
				'Location'     => autobenefits_res( 'location', $id ),
			)
		);
		if ( $facts ) :
			?>
			<dl class="rs-facts">
				<?php foreach ( $facts as $label => $value ) : ?>
					<div><dt><?php echo esc_html( $label ); ?></dt><dd><?php echo esc_html( $value ); ?></dd></div>
				<?php endforeach; ?>
			</dl>
		<?php endif; ?>
		<?php if ( autobenefits_res( 'download_url', $id ) && autobenefits_res( 'download_label', $id ) ) : ?>
			<a class="rs-btn rs-btn--accent" href="<?php echo esc_url( autobenefits_res( 'download_url', $id ) ); ?>"><?php echo esc_html( autobenefits_res( 'download_label', $id ) ); ?></a>
		<?php endif; ?>
		<div class="rs-prose"><?php the_content(); ?></div>
	</article>
	<?php
	$related_title = autobenefits_rs( 'related_title' );
	$related       = $related_title ? get_posts(
		array(
			'post_type'    => 'ab_resource',
			'post_status'  => 'publish',
			'numberposts'  => 3,
			'post__not_in' => array( $id ),
			'tax_query'    => $card['type'] ? array( array( 'taxonomy' => 'ab_resource_type', 'field' => 'slug', 'terms' => $card['type'] ) ) : array(),
		)
	) : array();
	if ( $related ) :
		?>
		<section class="rs-main rs-main--related">
			<div class="rs-main__inner">
				<h2 class="rs-heading"><?php echo esc_html( $related_title ); ?></h2>
				<div class="rs-grid">
					<?php
					foreach ( $related as $item ) {
						autobenefits_resource_card_html( autobenefits_resource_card( $item ) );
					}
					?>
				</div>
			</div>
		</section>
	<?php endif; ?>
<?php endwhile; ?>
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
