<?php
/**
 * Results strip under the hero (WB-1801): the partner outcomes an insurer or MGA asks about
 * first, and one line on launch times, so they are not buried in a tab further down.
 * Hidden when it has no rows.
 */
$home  = get_the_ID();
$items = wa_rows( 'wa_proof_items', $home );
if ( ! $items ) {
	return;
}
$eyebrow = wa_field( 'wa_proof_eyebrow', $home );
$note    = wa_field( 'wa_proof_note', $home );
?>
<section class="wa-proof" aria-label="<?php echo esc_attr( $eyebrow ? $eyebrow : __( 'Partner results', 'wayadvantage' ) ); ?>">
	<div class="wa-container wa-container--1200">
		<?php if ( $eyebrow ) : ?>
			<p class="wa-proof__eyebrow"><?php echo esc_html( $eyebrow ); ?></p>
		<?php endif; ?>
		<dl class="wa-proof__list">
			<?php foreach ( $items as $item ) : ?>
				<div class="wa-proof__item">
					<dt><?php echo esc_html( $item['v'] ?? '' ); ?></dt>
					<dd><?php echo esc_html( $item['k'] ?? '' ); ?></dd>
				</div>
			<?php endforeach; ?>
		</dl>
		<?php if ( $note ) : ?>
			<p class="wa-proof__note"><?php echo esc_html( $note ); ?></p>
		<?php endif; ?>
	</div>
</section>
