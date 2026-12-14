<?php
/**
 * Fallback template for any page without a Drive Assure template assigned.
 *
 * @package drive-assure
 */

get_header();
?>
<div style="max-width: 760px; margin: 0 auto; padding: clamp(56px, 8vw, 96px) clamp(20px, 4vw, 32px)">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<h1 style="font-family: 'Manrope', sans-serif; font-weight: 800; font-size: clamp(28px, 4vw, 40px); line-height: 1.15; letter-spacing: -0.02em; color: #16112E; margin: 0 0 24px"><?php the_title(); ?></h1>
		<div style="font-size: 16px; line-height: 1.75; color: #56525F"><?php the_content(); ?></div>
		<?php
	endwhile;
	?>
</div>
<?php
get_footer();
