<?php
/**
 * Fallback template. The marketing site is page-driven, so this only ever renders if
 * someone creates a post or hits an archive.
 */
get_header();
?>
<section class="wa-section">
	<div class="wa-container wa-prose">
		<?php if ( have_posts() ) : ?>
			<?php while ( have_posts() ) : the_post(); ?>
				<article class="wa-prose__article">
					<h1><?php the_title(); ?></h1>
					<?php the_content(); ?>
				</article>
			<?php endwhile; ?>
			<?php the_posts_pagination(); ?>
		<?php else : ?>
			<h1><?php esc_html_e( 'Nothing here yet', 'wayadvantage' ); ?></h1>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();
