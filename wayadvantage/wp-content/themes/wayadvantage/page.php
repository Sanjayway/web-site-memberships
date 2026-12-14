<?php
/**
 * Standard page - used by Terms, Privacy and the Cookie policy. The whole body is the
 * block editor's content, so legal can paste updated policy text without a deploy.
 */
get_header();
?>
<section class="wa-section wa-section--legal">
	<div class="wa-container wa-container--narrow">
		<?php while ( have_posts() ) : the_post(); ?>
			<header class="wa-legal__head">
				<h1 class="wa-legal__title"><?php the_title(); ?></h1>
				<?php
				$updated = get_the_modified_date();
				if ( $updated ) {
					printf(
						'<p class="wa-legal__updated">%s</p>',
						esc_html( sprintf( __( 'Last updated %s', 'wayadvantage' ), $updated ) )
					);
				}
				?>
			</header>
			<div class="wa-prose">
				<?php the_content(); ?>
			</div>
		<?php endwhile; ?>
	</div>
</section>
<?php
get_footer();
