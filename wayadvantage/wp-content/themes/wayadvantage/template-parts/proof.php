<?php
/**
 * Results strip under the hero (WB-1801): the partner outcomes an insurer or MGA asks about
 * first, so they are not buried in a tab further down. Hidden when it has no rows.
 * The reskin drops the launch-times footnote; its field keeps the text (launch times also
 * show on each How It Ships card).
 */
$home  = get_the_ID();
$items = wa_rows( 'wa_proof_items', $home );
if ( ! $items ) {
	return;
}
$eyebrow = wa_field( 'wa_proof_eyebrow', $home );
?>
<section class="wa-proof" aria-label="<?php echo esc_attr( $eyebrow ? $eyebrow : __( 'Partner results', 'wayadvantage' ) ); ?>">
	<div class="wa-container wa-container--1200">
		<?php if ( $eyebrow ) : ?>
			<h2 class="wa-proof__eyebrow"><?php echo esc_html( $eyebrow ); ?></h2>
		<?php endif; ?>
		<dl class="wa-proof__list">
			<?php foreach ( $items as $item ) : ?>
				<div class="wa-proof__item">
					<dt><?php echo wa_stat_html( $item['v'] ?? '' ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped inside. ?></dt>
					<dd><?php echo esc_html( $item['k'] ?? '' ); ?></dd>
				</div>
			<?php endforeach; ?>
		</dl>
	</div>
</section>
