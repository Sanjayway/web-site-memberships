<?php
/**
 * The bottom banner on the Resources page and on every resource. Its copy lives on the
 * Resources page (one place to edit); an empty heading hides it.
 */
$page_id = (int) ( $args['page_id'] ?? 0 );
if ( ! $page_id ) {
	return;
}
$heading = wa_field( 'wa_rs_cta_heading', $page_id );
if ( ! $heading ) {
	return;
}
?>
<section class="wa-res-banner">
	<div class="wa-res-banner__inner">
		<div>
			<h2 class="wa-res-banner__title"><?php echo esc_html( $heading ); ?></h2>
			<?php
			$body = wa_field( 'wa_rs_cta_body', $page_id );
			if ( $body ) {
				printf( '<p class="wa-res-banner__body">%s</p>', esc_html( $body ) );
			}
			?>
		</div>
		<?php echo wa_cta( wa_field( 'wa_rs_cta_label', $page_id ), wa_field( 'wa_rs_cta_url', $page_id ), 'wa-btn wa-btn--ink' ); ?>
	</div>
</section>
