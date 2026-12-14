<?php
/** Membership catalog. Protection always leads; savings follow. */
$home     = get_the_ID();
$benefits = wa_items( 'wa_benefit' );
if ( ! $benefits ) {
	return;
}

$groups = array(
	'protection' => array(
		'title' => wa_field( 'wa_group_protection_title', $home ),
		'body'  => wa_field( 'wa_group_protection_body', $home ),
		'icon'  => wa_field( 'wa_group_protection_icon', $home ),
		'items' => array(),
	),
	'savings' => array(
		'title' => wa_field( 'wa_group_savings_title', $home ),
		'body'  => wa_field( 'wa_group_savings_body', $home ),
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
?>
<section class="wa-section wa-section--mint" id="catalog">
	<div class="wa-container">
		<header class="wa-section__head wa-section__head--split">
			<?php
			$eyebrow = wa_field( 'wa_catalog_eyebrow', $home );
			if ( $eyebrow ) {
				printf( '<span class="wa-eyebrow">%s</span>', esc_html( $eyebrow ) );
			}
			$heading = wa_field( 'wa_catalog_heading', $home );
			if ( $heading ) {
				printf( '<h2 class="wa-section__title">%s</h2>', esc_html( $heading ) );
			}
			$body = wa_field( 'wa_catalog_body', $home );
			if ( $body ) {
				printf( '<p class="wa-section__body">%s</p>', esc_html( $body ) );
			}
			?>
		</header>

		<?php // Design: protection (dark card) and savings (light card) side by side. ?>
		<div class="wa-groups">
			<?php foreach ( $groups as $key => $group ) : ?>
				<?php if ( ! $group['items'] ) { continue; } ?>
				<div class="wa-group wa-group--<?php echo esc_attr( $key ); ?>">
					<div class="wa-group__head">
						<?php if ( $group['icon'] || $group['title'] ) : ?>
							<div class="wa-group__heading">
								<?php if ( $group['icon'] ) : ?>
									<span class="wa-group__icon"><?php echo wa_icon( $group['icon'], 20 ); ?></span>
								<?php endif; ?>
								<?php if ( $group['title'] ) : ?>
									<h3 class="wa-group__title"><?php echo esc_html( $group['title'] ); ?></h3>
								<?php endif; ?>
							</div>
						<?php endif; ?>
						<?php if ( $group['body'] ) : ?>
							<p class="wa-group__body"><?php echo esc_html( $group['body'] ); ?></p>
						<?php endif; ?>
					</div>
					<ul class="wa-benefits">
						<?php foreach ( $group['items'] as $benefit ) : ?>
							<li class="wa-benefit">
								<span class="wa-benefit__icon"><?php echo wa_icon( wa_field( 'wa_icon', $benefit->ID ), 19 ); ?></span>
								<span class="wa-benefit__text">
									<strong><?php echo esc_html( $benefit->post_title ); ?></strong>
									<span><?php echo esc_html( wa_field( 'wa_desc', $benefit->ID ) ); ?></span>
								</span>
							</li>
						<?php endforeach; ?>
					</ul>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
