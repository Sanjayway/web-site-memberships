<?php
/**
 * On-record partner quotes (reskin: tesii Figma). Dark green section: heading, intro and
 * prev/next buttons on the left; white quote cards in a row that scrolls sideways on the right
 * and runs off the page edge. Each card: photo, name and role; an optional headline; the
 * quote; the company logo and the source.
 * The eyebrow and the "And many more" card fields are kept but not shown in this design.
 */
$home   = get_the_ID();
$quotes = wa_items( 'wa_quote' );
if ( ! $quotes ) {
	return;
}
$heading = wa_field( 'wa_voices_heading', $home );
?>
<section class="wvt" id="voices">
	<div class="wvt-inner">
		<div class="wvt-intro">
			<?php
			if ( $heading ) {
				printf( '<h2 class="wvt-title">%s</h2>', esc_html( $heading ) );
			}
			$body = wa_field( 'wa_voices_body', $home );
			if ( $body ) {
				printf( '<p class="wvt-body">%s</p>', esc_html( $body ) );
			}
			?>
			<div class="wvt-nav" hidden>
				<button class="wvt-btn" type="button" data-wvt-prev aria-label="<?php esc_attr_e( 'Previous quotes', 'wayadvantage' ); ?>"><?php echo wa_icon( 'arrow-left', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput -- wa_icon escapes. ?></button>
				<button class="wvt-btn" type="button" data-wvt-next aria-label="<?php esc_attr_e( 'Next quotes', 'wayadvantage' ); ?>"><?php echo wa_icon( 'arrow-right', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput -- wa_icon escapes. ?></button>
			</div>
		</div>

		<div class="wvt-track" data-wvt-track tabindex="0" role="region" aria-label="<?php echo esc_attr( $heading ? $heading : __( 'Partner quotes', 'wayadvantage' ) ); ?>">
			<?php foreach ( $quotes as $quote ) :
				// Original file, not a resized copy: with the R2 offload plugin in its default
				// "full_only" upload mode, resized copies are never uploaded to R2 but their URLs are
				// still rewritten there, so they 404 (WB-1041). The display size is set in CSS.
				$photo  = get_the_post_thumbnail_url( $quote->ID, 'full' );
				$text   = trim( wp_strip_all_tags( $quote->post_content ) );
				$person = wa_field( 'wa_person', $quote->ID, $quote->post_title );
				$role   = wa_field( 'wa_role', $quote->ID );
				$title  = wa_field( 'wa_quote_title', $quote->ID );
				// Alt text (WB-1806): the Media Library's, else the company or person named here.
				$photo_alt = wa_attachment_alt( (int) get_post_thumbnail_id( $quote->ID ), $person );
				$logo      = wa_field_image( 'wa_logo', $quote->ID );
				$company   = wa_company_from_role( $role );
				$logo_alt  = wa_attachment_alt( (int) wa_field( 'wa_logo', $quote->ID, 0 ), '' !== $company ? $company : $quote->post_title );
				?>
				<figure class="wvt-card">
					<figcaption class="wvt-by">
						<?php if ( $photo ) : ?>
							<img class="wvt-photo" src="<?php echo esc_url( $photo ); ?>" alt="<?php echo esc_attr( $photo_alt ); ?>" width="48" height="48" loading="lazy" decoding="async">
						<?php endif; ?>
						<span class="wvt-who">
							<strong><?php echo esc_html( $person ); ?></strong>
							<?php if ( $role ) : ?>
								<span><?php echo esc_html( $role ); ?></span>
							<?php endif; ?>
						</span>
					</figcaption>

					<div class="wvt-main">
						<?php if ( $title ) : ?>
							<p class="wvt-headline"><?php echo esc_html( $title ); ?></p>
						<?php endif; ?>
						<blockquote class="wvt-quote"><?php echo esc_html( $text ); ?></blockquote>
					</div>

					<?php
					// The source backs up "verified quotes".
					$source_url   = wa_field( 'wa_source_url', $quote->ID );
					$source_label = wa_field( 'wa_source_label', $quote->ID );
					if ( $logo || $source_url || $source_label ) :
						?>
						<div class="wvt-foot">
							<?php if ( $logo ) : ?>
								<img class="wvt-logo" src="<?php echo esc_url( $logo ); ?>" alt="<?php echo esc_attr( $logo_alt ); ?>" loading="lazy" decoding="async">
							<?php endif; ?>
							<?php
							if ( $source_url ) {
								printf( '<a class="wvt-source" href="%s" rel="noopener">%s</a>', esc_url( $source_url ), esc_html( $source_label ? $source_label : __( 'Source', 'wayadvantage' ) ) );
							} elseif ( $source_label ) {
								printf( '<span class="wvt-source">%s</span>', esc_html( $source_label ) );
							}
							?>
						</div>
					<?php endif; ?>
				</figure>
			<?php endforeach; ?>
		</div>
	</div>
</section>
