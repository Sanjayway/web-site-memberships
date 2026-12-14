<?php
/** Press mentions. */
$home  = get_the_ID();
$press = wa_items( 'wa_press' );
if ( ! $press ) {
	return;
}
?>
<section class="wa-section wa-section--slim" id="press">
	<div class="wa-container">
		<?php
		$eyebrow = wa_field( 'wa_press_eyebrow', $home );
		if ( $eyebrow ) {
			printf( '<span class="wa-eyebrow wa-eyebrow--center">%s</span>', esc_html( $eyebrow ) );
		}
		?>
		<ul class="wa-press">
			<?php foreach ( $press as $item ) :
				// Original file, not a resized copy - see voices.php (WB-1041).
				$logo = get_the_post_thumbnail_url( $item->ID, 'full' );
				$url  = wa_field( 'wa_source_url', $item->ID );
				?>
				<li class="wa-press__item">
					<?php if ( $url ) : ?>
						<a href="<?php echo esc_url( $url ); ?>" rel="noopener">
					<?php endif; ?>
					<?php
					if ( $logo ) {
						printf( '<img src="%s" alt="%s" loading="lazy" decoding="async">', esc_url( $logo ), esc_attr( $item->post_title ) );
					} else {
						echo esc_html( $item->post_title );
					}
					?>
					<?php if ( $url ) : ?>
						</a>
					<?php endif; ?>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
