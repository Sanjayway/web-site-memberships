<?php
/**
 * Required by WordPress. Drive Assure is a static marketing site, so this
 * simply defers to the page template.
 *
 * @package drive-assure
 */

get_header();
?>
<div style="max-width: 760px; margin: 0 auto; padding: clamp(56px, 8vw, 96px) clamp(20px, 4vw, 32px)">
	<h1 style="font-family: 'Manrope', sans-serif; font-weight: 800; font-size: clamp(28px, 4vw, 40px); line-height: 1.15; letter-spacing: -0.02em; color: #16112E; margin: 0 0 24px"><?php echo esc_html( get_the_archive_title() ? get_the_archive_title() : 'Drive Assure' ); ?></h1>
	<?php
	if ( have_posts() ) :
		while ( have_posts() ) :
			the_post();
			?>
			<article style="padding: 24px 0; border-bottom: 1px solid #E7E5EE">
				<a href="<?php the_permalink(); ?>" style="font-family: 'Manrope', sans-serif; font-weight: 800; font-size: 20px"><?php the_title(); ?></a>
				<div style="font-size: 15px; line-height: 1.7; color: #56525F; margin-top: 8px"><?php the_excerpt(); ?></div>
			</article>
			<?php
		endwhile;
	else :
		?>
		<p style="font-size: 16px; color: #56525F">Nothing here yet.</p>
	<?php endif; ?>
</div>
<?php
get_footer();
