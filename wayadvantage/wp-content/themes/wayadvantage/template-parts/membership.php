<?php
/**
 * Membership catalog (reskin): dark section, centred heading, two tabs - Peace of Mind first,
 * Everyday Savings second - each opening a four-column grid of benefits with round icons.
 * Content: Membership eyebrow/heading/intro and the two group titles and icons on the Home
 * page; the benefits are Benefit items (group, icon, description). The group descriptions
 * are kept but not shown in this design.
 */
$home     = get_the_ID();
$benefits = wa_items( 'wa_benefit' );
if ( ! $benefits ) {
	return;
}

$groups = array(
	'protection' => array(
		'title' => wa_field( 'wa_group_protection_title', $home ),
		'icon'  => wa_field( 'wa_group_protection_icon', $home ),
		'items' => array(),
	),
	'savings'    => array(
		'title' => wa_field( 'wa_group_savings_title', $home ),
		'icon'  => wa_field( 'wa_group_savings_icon', $home ),
		'items' => array(),
	),
);
foreach ( $benefits as $benefit ) {
	$group = wa_field( 'wa_group', $benefit->ID, 'protection' );
	if ( ! isset( $groups[ $group ] ) ) {
		$group = 'protection';
	}
	$groups[ $group ]['items'][] = $benefit;
}
$groups = array_filter(
	$groups,
	static function ( $group ) {
		return (bool) $group['items'];
	}
);
$first  = key( $groups );
?>
<section class="wmf" id="catalog">
	<div class="wmf-inner">
		<header class="wmf-head">
			<?php
			$eyebrow = wa_field( 'wa_catalog_eyebrow', $home );
			if ( $eyebrow ) {
				printf( '<span class="wmf-eyebrow">%s</span>', esc_html( $eyebrow ) );
			}
			$heading = wa_field( 'wa_catalog_heading', $home );
			if ( $heading ) {
				printf( '<h2 class="wmf-title">%s</h2>', nl2br( esc_html( $heading ) ) );
			}
			$body = wa_field( 'wa_catalog_body', $home );
			if ( $body ) {
				printf( '<p class="wmf-body">%s</p>', esc_html( $body ) );
			}
			?>
		</header>

		<div class="wmf-tabs" data-wa-mtabs>
			<?php if ( count( $groups ) > 1 ) : ?>
				<div class="wmf-tablist" role="tablist">
					<?php foreach ( $groups as $key => $group ) : ?>
						<button
							class="wmf-tab<?php echo $key === $first ? ' is-active' : ''; ?>"
							role="tab"
							type="button"
							id="wmf-tab-<?php echo esc_attr( $key ); ?>"
							aria-controls="wmf-panel-<?php echo esc_attr( $key ); ?>"
							aria-selected="<?php echo $key === $first ? 'true' : 'false'; ?>"
							tabindex="<?php echo $key === $first ? '0' : '-1'; ?>"
						>
							<?php echo wa_icon( $group['icon'], 22 ); // phpcs:ignore WordPress.Security.EscapeOutput -- wa_icon escapes. ?>
							<span><?php echo esc_html( $group['title'] ); ?></span>
						</button>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>

			<?php foreach ( $groups as $key => $group ) : ?>
				<div
					class="wmf-panel"
					id="wmf-panel-<?php echo esc_attr( $key ); ?>"
					<?php if ( count( $groups ) > 1 ) : ?>
						role="tabpanel" aria-labelledby="wmf-tab-<?php echo esc_attr( $key ); ?>"
					<?php else : ?>
						aria-label="<?php echo esc_attr( $group['title'] ); ?>"
					<?php endif; ?>
					<?php echo $key === $first ? '' : 'hidden'; ?>
				>
					<ul class="wmf-grid">
						<?php foreach ( $group['items'] as $n => $benefit ) : ?>
							<li style="--i:<?php echo (int) min( $n, 11 ); ?>">
								<span class="wmf-icon"><?php echo wa_icon( wa_field( 'wa_icon', $benefit->ID ), 24 ); // phpcs:ignore WordPress.Security.EscapeOutput -- wa_icon escapes. ?></span>
								<h3 class="wmf-name"><?php echo esc_html( $benefit->post_title ); ?></h3>
								<?php
								$desc = wa_field( 'wa_desc', $benefit->ID );
								if ( $desc ) {
									printf( '<p class="wmf-desc">%s</p>', esc_html( $desc ) );
								}
								?>
							</li>
						<?php endforeach; ?>
					</ul>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
