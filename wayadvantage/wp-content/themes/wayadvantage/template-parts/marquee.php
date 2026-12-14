<?php
/** Partner marquee. Names (and logos, once cleared) come from the Partners content type. */
$partners = wa_items( 'wa_partner' );
if ( ! $partners ) {
	return;
}
$label = wa_field( 'wa_marquee_label', get_the_ID() );
?>
<section class="wa-marquee" aria-label="<?php echo esc_attr( $label ? $label : __( 'Partners', 'wayadvantage' ) ); ?>">
	<div class="wa-marquee__inner">
	<?php if ( $label ) : ?>
		<div class="wa-marquee__label"><?php echo esc_html( $label ); ?></div>
	<?php endif; ?>
	<div class="wa-marquee__track">
		<?php for ( $pass = 0; $pass < 2; $pass++ ) : ?>
			<ul class="wa-marquee__row" <?php echo $pass ? 'aria-hidden="true"' : ''; ?>>
				<?php foreach ( $partners as $partner ) : ?>
					<li class="wa-marquee__item">
						<?php
						// Original file, not a resized copy - see voices.php (WB-1041).
						$logo = get_the_post_thumbnail_url( $partner->ID, 'full' );
						if ( $logo ) {
							printf( '<img src="%s" alt="%s" decoding="async">', esc_url( $logo ), esc_attr( $partner->post_title ) );
						} else {
							echo esc_html( $partner->post_title );
						}
						?>
					</li>
				<?php endforeach; ?>
			</ul>
		<?php endfor; ?>
	</div>
	</div>
</section>
