<?php
/** "How it ships" cards. */
$home  = get_the_ID();
$cards = wa_items( 'wa_delivery' );
if ( ! $cards ) {
	return;
}
?>
<section class="wa-section" id="deliver">
	<div class="wa-container">
		<header class="wa-section__head">
			<?php
			$eyebrow = wa_field( 'wa_deliver_eyebrow', $home );
			if ( $eyebrow ) {
				printf( '<span class="wa-eyebrow">%s</span>', esc_html( $eyebrow ) );
			}
			$heading = wa_field( 'wa_deliver_heading', $home );
			if ( $heading ) {
				printf( '<h2 class="wa-section__title">%s</h2>', esc_html( $heading ) );
			}
			?>
		</header>

		<div class="wa-cards">
			<?php foreach ( $cards as $card ) :
				$points = wa_rows( 'wa_points', $card->ID );
				?>
				<article class="wa-card">
					<span class="wa-card__icon"><?php echo wa_icon( wa_field( 'wa_icon', $card->ID ), 22 ); ?></span>
					<h3 class="wa-card__title"><?php echo esc_html( $card->post_title ); ?></h3>
					<div class="wa-card__body"><?php echo wp_kses_post( wpautop( $card->post_content ) ); ?></div>
					<?php if ( $points ) : ?>
						<ul class="wa-card__points">
							<?php foreach ( $points as $point ) : ?>
								<li><?php echo wa_icon( 'check', 15 ); ?><?php echo esc_html( $point['text'] ?? '' ); ?></li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>
					<?php // A link to the Embedded API page moves to the developer portal once /developer/ is published (wa_dev_link()). ?>
					<?php echo wa_cta( wa_field( 'wa_cta_label', $card->ID ), wa_dev_link( wa_field( 'wa_cta_url', $card->ID ) ), 'wa-card__link' ); ?>
					<?php
					// Launch timing ("Live in ~60 days") sits at the foot of the card, as in the design.
					$eyebrow = wa_field( 'wa_eyebrow', $card->ID );
					if ( $eyebrow ) {
						printf( '<span class="wa-card__live">%s</span>', esc_html( $eyebrow ) );
					}
					?>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>
