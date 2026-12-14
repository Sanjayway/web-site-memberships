<?php
/**
 * One resource (WB-1207). The body is the block editor's content; the labels, back link,
 * related row and banner come from the post, its Resource type and the Resources page.
 */
get_header();
$page_id = wa_resources_page_id();

while ( have_posts() ) :
	the_post();
	$id   = get_the_ID();
	$card = wa_resource_card( get_post() );
	?>
	<article class="wa-res-single">
		<header class="wa-res-single__head">
			<?php
			$back = $page_id ? wa_field( 'wa_rs_back_label', $page_id ) : '';
			if ( $back ) {
				printf( '<a class="wa-res-single__back" href="%s">&larr; %s</a>', esc_url( get_permalink( $page_id ) ), esc_html( $back ) );
			}
			?>
			<?php if ( $card['label'] || $card['industry'] ) : ?>
				<div class="wa-res-card__tags">
					<?php if ( $card['label'] ) : ?>
						<span class="wa-res-tag wa-res-tag--<?php echo esc_attr( $card['type'] ); ?>"><?php echo esc_html( $card['label'] ); ?></span>
					<?php endif; ?>
					<?php if ( $card['industry'] ) : ?>
						<span class="wa-res-tag"><?php echo esc_html( $card['industry'] ); ?></span>
					<?php endif; ?>
				</div>
			<?php endif; ?>
			<h1 class="wa-res-single__title"><?php the_title(); ?></h1>
			<?php if ( $card['summary'] ) : ?>
				<p class="wa-res-single__summary"><?php echo esc_html( $card['summary'] ); ?></p>
			<?php endif; ?>
			<?php
			$date = wa_field( 'wa_res_date', $id );
			if ( $date ) {
				printf( '<p class="wa-res-single__date">%s</p>', esc_html( $date ) );
			}
			?>
		</header>

		<?php if ( $card['image'] ) : ?>
			<img class="wa-res-single__media" src="<?php echo esc_url( $card['image'] ); ?>" alt="<?php echo esc_attr( $card['alt'] ); ?>">
		<?php endif; ?>

		<?php
		$facts = array_filter( array(
			__( 'Industry', 'wayadvantage' )     => wa_field( 'wa_res_industry', $id ),
			__( 'Company size', 'wayadvantage' ) => wa_field( 'wa_res_company_size', $id ),
			__( 'Location', 'wayadvantage' )     => wa_field( 'wa_res_location', $id ),
		) );
		if ( $facts ) :
			?>
			<dl class="wa-res-single__facts">
				<?php foreach ( $facts as $label => $value ) : ?>
					<div><dt><?php echo esc_html( $label ); ?></dt><dd><?php echo esc_html( $value ); ?></dd></div>
				<?php endforeach; ?>
			</dl>
		<?php endif; ?>

		<?php
		$download = wa_field_file( 'wa_res_file', $id );
		$download = $download ? $download : wa_field( 'wa_res_download_url', $id );
		echo $download ? wa_cta( wa_field( 'wa_res_download_label', $id ), $download, 'wa-btn wa-btn--aqua wa-res-single__download' ) : '';
		?>

		<div class="wa-prose wa-res-single__body">
			<?php the_content(); ?>
		</div>
	</article>

	<?php
	$related_title = $page_id ? wa_field( 'wa_rs_related_title', $page_id ) : '';
	$related       = $related_title ? get_posts( array(
		'post_type'    => 'wa_resource',
		'post_status'  => 'publish',
		'numberposts'  => 3,
		'post__not_in' => array( $id ),
		'tax_query'    => $card['type'] ? array( array( 'taxonomy' => 'wa_resource_type', 'field' => 'slug', 'terms' => $card['type'] ) ) : array(),
	) ) : array();
	if ( $related ) :
		?>
		<section class="wa-res wa-res--related">
			<div class="wa-res__inner">
				<h2 class="wa-res__heading"><?php echo esc_html( $related_title ); ?></h2>
				<div class="wa-res-grid">
					<?php
					foreach ( $related as $item ) {
						get_template_part( 'template-parts/resource-card', null, array( 'card' => wa_resource_card( $item ) ) );
					}
					?>
				</div>
			</div>
		</section>
	<?php endif; ?>
	<?php
endwhile;

get_template_part( 'template-parts/resource-banner', null, array( 'page_id' => $page_id ) );
get_footer();
