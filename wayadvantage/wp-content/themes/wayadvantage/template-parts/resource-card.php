<?php
/**
 * One resource card. $args['card'] comes from wa_resource_card(), so every string on it is
 * the post's own content or its Resource type's labels.
 */
$card = $args['card'] ?? null;
if ( ! $card ) {
	return;
}
?>
<a class="wa-res-card" href="<?php echo esc_url( $card['url'] ); ?>">
	<?php if ( $card['image'] ) : ?>
		<img class="wa-res-card__media" src="<?php echo esc_url( $card['image'] ); ?>" alt="<?php echo esc_attr( $card['alt'] ); ?>" loading="lazy">
	<?php else : ?>
		<span class="wa-res-card__media wa-res-card__media--empty" aria-hidden="true"><?php echo wa_icon( 'file-text', 40 ); ?></span>
	<?php endif; ?>
	<span class="wa-res-card__body">
		<?php if ( $card['label'] || $card['industry'] ) : ?>
			<span class="wa-res-card__tags">
				<?php if ( $card['label'] ) : ?>
					<span class="wa-res-tag wa-res-tag--<?php echo esc_attr( $card['type'] ); ?>"><?php echo esc_html( $card['label'] ); ?></span>
				<?php endif; ?>
				<?php if ( $card['industry'] ) : ?>
					<span class="wa-res-tag"><?php echo esc_html( $card['industry'] ); ?></span>
				<?php endif; ?>
			</span>
		<?php endif; ?>
		<span class="wa-res-card__title"><?php echo esc_html( $card['title'] ); ?></span>
		<?php if ( $card['summary'] ) : ?>
			<span class="wa-res-card__summary"><?php echo esc_html( $card['summary'] ); ?></span>
		<?php endif; ?>
		<?php if ( $card['cta'] ) : ?>
			<span class="wa-card__link wa-res-card__link"><?php echo esc_html( $card['cta'] ); ?></span>
		<?php endif; ?>
	</span>
</a>
