<?php
/**
 * The consumer side (reskin, consumer Figma): a collage of photo tiles across the top, the
 * heading and intro centred over its lower edge, and a row of services under them.
 *
 * Photos are "Consumer photo 1-13" on the Home page, in collage order (left cluster outer
 * columns first, then towards the middle, then the right cluster). Empty ones are skipped.
 * The collage is decoration, so its images carry no alt text and screen readers skip it.
 * The services are "Consumer services" (name, description and a Lucide icon), as cards.
 * The co-branded app mock-up fields are kept but not shown by this design.
 */
$home     = get_the_ID();
$heading  = wa_field( 'wa_drivers_heading', $home );
$services = wa_rows( 'wa_consumer_tiles', $home );

// Tile slots from the 1400 x 436 Figma group: x, y, blurred (the outer columns), crop focus.
$slots = array(
	array( 0, 66, true, '56% 62%' ),
	array( 0, 258, true, '90% 50%' ),
	array( 157, 0, true, '100% 40%' ),
	array( 157, 192, true, '58% 47%' ),
	array( 314, 78, false, '86% 0%' ),
	array( 471, 0, false, '68% 54%' ),
	array( 628, 51, false, '40% 69%' ),
	array( 785, 0, false, '50% 50%' ),
	array( 942, 78, false, '50% 50%' ),
	array( 1099, 0, true, '49% 89%' ),
	array( 1100, 192, true, '18% 73%' ),
	array( 1256, 66, true, '24% 50%' ),
	array( 1257, 258, true, '80% 33%' ),
);
$tiles = array();
foreach ( $slots as $n => $slot ) {
	$id  = (int) wa_field( 'wa_consumer_photo_' . ( $n + 1 ), $home, 0 );
	$src = $id ? wp_get_attachment_image_url( $id, 'full' ) : '';
	if ( $src ) {
		$tiles[] = array( $src, $slot );
	}
}

if ( ! $heading && ! $services && ! $tiles ) {
	return;
}
?>
<section class="wcs" id="consumer">
	<?php if ( $tiles ) : ?>
		<div class="wcs-collage" aria-hidden="true">
			<?php foreach ( $tiles as $tile ) : ?>
				<?php list( $src, $slot ) = $tile; ?>
				<span class="wcs-tile<?php echo $slot[2] ? ' is-far' : ''; ?>" style="--x:<?php echo (int) $slot[0]; ?>;--y:<?php echo (int) $slot[1]; ?>">
					<img src="<?php echo esc_url( $src ); ?>" alt="" loading="lazy" decoding="async" style="object-position:<?php echo esc_attr( $slot[3] ); ?>">
				</span>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>

	<div class="wcs-inner<?php echo $tiles ? ' has-collage' : ''; ?>">
		<div class="wcs-head">
			<?php
			$eyebrow = wa_field( 'wa_drivers_eyebrow', $home );
			if ( $eyebrow ) {
				printf( '<span class="wcs-eyebrow">%s</span>', esc_html( $eyebrow ) );
			}
			if ( $heading ) {
				printf( '<h2 class="wcs-title">%s</h2>', esc_html( $heading ) );
			}
			$body = wa_field( 'wa_drivers_body', $home );
			if ( $body ) {
				printf( '<p class="wcs-body">%s</p>', esc_html( $body ) );
			}
			?>
		</div>

		<?php if ( $services ) : ?>
			<ul class="wcs-services">
				<?php foreach ( $services as $service ) : ?>
					<li>
						<div>
							<strong><?php echo esc_html( $service['name'] ?? '' ); ?></strong>
							<?php if ( ! empty( $service['desc'] ) ) : ?>
								<span><?php echo esc_html( $service['desc'] ); ?></span>
							<?php endif; ?>
						</div>
						<?php echo wa_icon( $service['icon'] ?? '', 24 ); // phpcs:ignore WordPress.Security.EscapeOutput -- wa_icon escapes. ?>
					</li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
	</div>
</section>
