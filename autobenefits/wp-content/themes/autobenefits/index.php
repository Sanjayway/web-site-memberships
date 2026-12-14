<?php
/**
 * Required fallback template.
 *
 * @package autobenefits
 */

get_header();
?>
<main style="max-width: 780px; margin: 0 auto; padding: clamp(56px, 7vw, 100px) clamp(20px, 4vw, 40px)">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<h1 style="font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 800; font-size: clamp(30px, 4.2vw, 48px); line-height: 1.08; letter-spacing: -0.03em; color: #101223; margin: 0 0 20px"><?php the_title(); ?></h1>
		<div style="font-size: 17px; line-height: 1.7; color: #555963"><?php the_content(); ?></div>
		<?php
	endwhile;
	?>
</main>
<?php
get_footer();
