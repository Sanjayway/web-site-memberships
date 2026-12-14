<?php
/**
 * One press release, at /press/<slug>/. The Press page links here for releases with no
 * external Release link; the body is the main editor's content, the rest is the release's
 * "Press release details" fields. Layout reuses the single-resource styles.
 */
get_header();

$press_pages = get_pages( array(
	'meta_key'   => '_wp_page_template',
	'meta_value' => 'page-templates/press.php',
	'number'     => 1,
) );
$press_page = $press_pages ? $press_pages[0] : null;

while ( have_posts() ) :
	the_post();
	$id     = get_the_ID();
	$badge  = wa_field( 'wa_news_badge', $id );
	$date   = wa_field( 'wa_news_date', $id );
	$source = wa_field( 'wa_news_source', $id );
	$quote  = wa_field( 'wa_news_quote', $id );
	$url    = wa_field( 'wa_news_url', $id );
	?>
	<article class="wa-res-single wa-release-single">
		<header class="wa-res-single__head">
			<?php if ( $press_page ) : ?>
				<a class="wa-res-single__back" href="<?php echo esc_url( get_permalink( $press_page ) ); ?>">&larr; <?php echo esc_html( sprintf( __( 'Back to %s', 'wayadvantage' ), get_the_title( $press_page ) ) ); ?></a>
			<?php endif; ?>
			<?php if ( $badge || $date || $source ) : ?>
				<div class="wa-release__meta">
					<?php if ( $badge ) : ?>
						<span class="wa-release__badge"><?php echo esc_html( $badge ); ?></span>
					<?php endif; ?>
					<?php echo esc_html( implode( ' · ', array_filter( array( $date, $source ) ) ) ); ?>
				</div>
			<?php endif; ?>
			<h1 class="wa-res-single__title"><?php the_title(); ?></h1>
			<?php if ( has_excerpt() ) : ?>
				<p class="wa-res-single__summary"><?php echo esc_html( get_the_excerpt() ); ?></p>
			<?php endif; ?>
		</header>

		<?php if ( $quote ) : ?>
			<blockquote class="wa-release__quote">
				<p><?php echo esc_html( $quote ); ?></p>
				<?php
				$by = wa_field( 'wa_news_quote_by', $id );
				if ( $by ) {
					printf( '<span>%s</span>', esc_html( $by ) );
				}
				?>
			</blockquote>
		<?php endif; ?>

		<div class="wa-prose wa-res-single__body">
			<?php the_content(); ?>
		</div>

		<?php
		// Reached directly (e.g. View in the dashboard) for a release that also has an
		// external link: offer it, so the page is never a dead end.
		if ( $url ) :
			$label = wa_field( 'wa_news_cta_label', $id );
			?>
			<div>
				<a class="wa-btn wa-btn--ink wa-release__cta" href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $label ? $label : __( 'Read the release', 'wayadvantage' ) ); ?></a>
			</div>
		<?php endif; ?>
	</article>
	<?php
endwhile;

get_footer();
