<?php
/**
 * 404.
 *
 * @package autobenefits
 */

get_header();
?>
<main style="max-width: 780px; margin: 0 auto; padding: clamp(72px, 9vw, 140px) clamp(20px, 4vw, 40px)">
	<div style="font-size: 12px; letter-spacing: 0.16em; text-transform: uppercase; color: #A7ABB3; font-weight: 700; margin-bottom: 20px">404</div>
	<h1 style="font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 800; font-size: clamp(30px, 4.2vw, 48px); line-height: 1.08; letter-spacing: -0.03em; color: #101223; margin: 0 0 16px">That page isn&rsquo;t here</h1>
	<p style="font-size: 17px; line-height: 1.7; color: #555963; margin: 0 0 32px; max-width: 520px">The link may be out of date. Everything lives off the homepage.</p>
	<a href="<?php echo esc_url( home_url( '/' ) ); ?>" style="display: inline-flex; align-items: center; height: 48px; padding: 0 26px; background: #101223; color: #FFFFFF; border-radius: 6px; font-size: 15px; font-weight: 600">Back to Auto Benefits</a>
</main>
<?php
get_footer();
