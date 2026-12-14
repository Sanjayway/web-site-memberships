<?php
/**
 * 404.
 *
 * @package drive-assure
 */

get_header();
?>
<div style="max-width: 760px; margin: 0 auto; padding: clamp(72px, 10vw, 140px) clamp(20px, 4vw, 32px); text-align: center">
	<div style="font-size: 13px; letter-spacing: 0.16em; text-transform: uppercase; color: #613DE9; font-weight: 600; margin-bottom: 16px">404</div>
	<h1 style="font-family: 'Manrope', sans-serif; font-weight: 800; font-size: clamp(28px, 4vw, 40px); line-height: 1.15; letter-spacing: -0.02em; color: #16112E; margin: 0 0 16px">That page took a different exit</h1>
	<p style="font-size: 17px; line-height: 1.7; color: #56525F; margin: 0 0 32px">The link may be out of date. Head back to the homepage, or talk to our partnerships team.</p>
	<a href="<?php echo esc_url( home_url( '/' ) ); ?>" style="display: inline-flex; align-items: center; height: 48px; padding: 0 26px; background: #613DE9; color: #FFFFFF; border-radius: 8px; font-size: 15px; font-weight: 600">Back to Drive Assure</a>
</div>
<?php
get_footer();
