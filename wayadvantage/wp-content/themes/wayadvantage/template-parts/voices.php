<?php
/** On-record partner quotes. */
$home   = get_the_ID();
$quotes = wa_items( 'wa_quote' );
if ( ! $quotes ) {
	return;
}
?>
<section class="wa-section" id="voices">
	<div class="wa-container">
		<header class="wa-section__head">
			<?php
			$eyebrow = wa_field( 'wa_voices_eyebrow', $home );
			if ( $eyebrow ) {
				printf( '<span class="wa-eyebrow">%s</span>', esc_html( $eyebrow ) );
			}
			$heading = wa_field( 'wa_voices_heading', $home );
			if ( $heading ) {
				printf( '<h2 class="wa-section__title">%s</h2>', esc_html( $heading ) );
			}
			$body = wa_field( 'wa_voices_body', $home );
			if ( $body ) {
				printf( '<p class="wa-section__body">%s</p>', esc_html( $body ) );
			}
			?>
		</header>

		<div class="wa-voices">
			<?php foreach ( $quotes as $quote ) :
				$logo  = wa_field_image( 'wa_logo', $quote->ID );
				// Original file, not a resized copy: with the R2 offload plugin in its default
				// "full_only" upload mode, resized copies are never uploaded to R2 but their URLs are
				// still rewritten there, so they 404 (WB-1041). The display size is set in CSS.
				$photo  = get_the_post_thumbnail_url( $quote->ID, 'full' );
				$text   = trim( wp_strip_all_tags( $quote->post_content ) );
				$person = wa_field( 'wa_person', $quote->ID, $quote->post_title );
				// Alt text (WB-1806): the Media Library's, else the company and person named here.
				$company   = wa_company_from_role( wa_field( 'wa_role', $quote->ID ) );
				$logo_alt  = wa_attachment_alt( (int) wa_field( 'wa_logo', $quote->ID, 0 ), '' !== $company ? $company : $quote->post_title );
				$photo_alt = wa_attachment_alt( (int) get_post_thumbnail_id( $quote->ID ), $person );
				?>
				<figure class="wa-voice">
					<?php if ( $logo ) : ?>
						<img class="wa-voice__logo" src="<?php echo esc_url( $logo ); ?>" alt="<?php echo esc_attr( $logo_alt ); ?>">
					<?php endif; ?>
					<blockquote><?php echo esc_html( $text ); ?></blockquote>
					<figcaption class="wa-voice__by">
						<?php if ( $photo ) : ?>
							<img class="wa-voice__photo" src="<?php echo esc_url( $photo ); ?>" alt="<?php echo esc_attr( $photo_alt ); ?>" width="78" height="78" loading="lazy" decoding="async">
						<?php endif; ?>
						<span class="wa-voice__who">
							<strong><?php echo esc_html( $person ); ?></strong>
							<span><?php echo esc_html( wa_field( 'wa_role', $quote->ID ) ); ?></span>
							<?php
							// Design: the source sits under the name and role.
							$source_url   = wa_field( 'wa_source_url', $quote->ID );
							$source_label = wa_field( 'wa_source_label', $quote->ID );
							if ( $source_url && $source_label ) {
								printf(
									'<a class="wa-voice__source" href="%s" rel="noopener">%s</a>',
									esc_url( $source_url ),
									esc_html( $source_label )
								);
							} elseif ( $source_label ) {
								printf( '<span class="wa-voice__source">%s</span>', esc_html( $source_label ) );
							}
							?>
						</span>
					</figcaption>
				</figure>
			<?php endforeach; ?>

			<?php
			$more = wa_field( 'wa_voices_more_heading', $home );
			if ( $more ) :
				?>
				<div class="wa-voice wa-voice--more">
					<strong class="wa-voice--more__title"><?php echo esc_html( $more ); ?></strong>
					<span class="wa-voice--more__bar" aria-hidden="true"></span>
					<?php
					$more_body = wa_field( 'wa_voices_more_body', $home );
					if ( $more_body ) {
						printf( '<p>%s</p>', esc_html( $more_body ) );
					}
					echo wa_cta( wa_field( 'wa_voices_more_cta_label', $home ), wa_field( 'wa_voices_more_cta_url', $home ), 'wa-btn wa-btn--aqua' );
					?>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>
