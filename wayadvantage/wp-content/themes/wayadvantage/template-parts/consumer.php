<?php
/**
 * The consumer side - intro, service tiles and a co-branded app mock-up.
 *
 * Every string in the mock-up is a Home page field ("The consumer side - app mock-up").
 * With the plan name empty the mock-up is skipped and the optional "Consumer app image"
 * is shown instead, so the section never renders a half-empty phone.
 */
$home     = get_the_ID();
$heading  = wa_field( 'wa_drivers_heading', $home );
$image    = wa_field_image( 'wa_drivers_image', $home );
$plan     = wa_field( 'wa_mock_plan_title', $home );
$tiles    = wa_rows( 'wa_consumer_tiles', $home );
$callouts = wa_rows( 'wa_consumer_callouts', $home );
if ( ! $heading && ! $image && ! $plan && ! $tiles && ! $callouts ) {
	return;
}
?>
<section class="wa-section wa-section--soft" id="consumer">
	<div class="wa-container wa-consumer">
		<div class="wa-consumer__copy">
			<?php
			$eyebrow = wa_field( 'wa_drivers_eyebrow', $home );
			if ( $eyebrow ) {
				printf( '<span class="wa-eyebrow">%s</span>', esc_html( $eyebrow ) );
			}
			if ( $heading ) {
				printf( '<h2 class="wa-section__title">%s</h2>', esc_html( $heading ) );
			}
			$body = wa_field( 'wa_drivers_body', $home );
			if ( $body ) {
				printf( '<p class="wa-section__body">%s</p>', esc_html( $body ) );
			}
			?>
			<?php if ( $tiles ) : ?>
				<ul class="wa-ctiles">
					<?php foreach ( $tiles as $tile ) : ?>
						<li class="wa-ctile">
							<?php echo wa_icon( $tile['icon'] ?? '', 20 ); ?>
							<span>
								<strong><?php echo esc_html( $tile['name'] ?? '' ); ?></strong>
								<span><?php echo esc_html( $tile['desc'] ?? '' ); ?></span>
							</span>
						</li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
		</div>

		<div class="wa-consumer__media">
			<?php
			if ( $plan ) :
				$logo_id  = (int) get_theme_mod( 'custom_logo' );
				$logo     = $logo_id ? wp_get_attachment_image_url( $logo_id, 'full' ) : '';
				$stats    = wa_rows( 'wa_mock_stats', $home );
				$meta     = wa_rows( 'wa_mock_plan_meta', $home );
				$offers   = wa_rows( 'wa_mock_offers', $home );
				$services = wa_rows( 'wa_mock_services', $home );
				$nav      = wa_rows( 'wa_mock_nav', $home );
				$brand    = wa_field( 'wa_mock_brand', $home );
				?>
				<div class="wa-phone-wrap">
					<div class="wa-phone" role="img" aria-label="<?php esc_attr_e( 'Co-branded Way Advantage app preview', 'wayadvantage' ); ?>">
						<div class="wa-phone__status">
							<span><?php echo esc_html( wa_field( 'wa_mock_time', $home ) ); ?></span>
							<span class="wa-phone__signal"><?php echo wa_icon( 'signal', 14 ) . wa_icon( 'wifi', 14 ) . wa_icon( 'battery-full', 14 ); ?></span>
						</div>
						<div class="wa-phone__brand">
							<?php if ( $logo ) : ?>
								<?php // Inside role="img", so screen readers use the phone's label; the alt is for completeness (WB-1806). ?>
								<img src="<?php echo esc_url( $logo ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
							<?php endif; ?>
							<?php if ( $brand ) : ?>
								<span class="wa-phone__divider"></span>
								<span class="wa-phone__partner"><?php echo esc_html( $brand ); ?></span>
							<?php endif; ?>
							<?php echo wa_icon( 'bell', 18 ); ?>
						</div>
						<div class="wa-phone__body">
							<?php if ( $stats ) : ?>
								<div class="wa-phone__stats">
									<?php foreach ( $stats as $stat ) : ?>
										<div>
											<span><?php echo esc_html( $stat['label'] ?? '' ); ?></span>
											<strong><?php echo esc_html( $stat['value'] ?? '' ); ?></strong>
										</div>
									<?php endforeach; ?>
								</div>
							<?php endif; ?>

							<div>
								<?php
								$plan_label = wa_field( 'wa_mock_plan_label', $home );
								if ( $plan_label ) {
									printf( '<div class="wa-phone__label">%s</div>', esc_html( $plan_label ) );
								}
								?>
								<div class="wa-phone__plan">
									<div class="wa-phone__plan-title"><?php echo esc_html( $plan ); ?></div>
									<?php if ( $meta ) : ?>
										<dl class="wa-phone__meta">
											<?php foreach ( $meta as $row ) : ?>
												<div>
													<dt><?php echo esc_html( $row['label'] ?? '' ); ?></dt>
													<dd><?php echo esc_html( $row['value'] ?? '' ); ?></dd>
												</div>
											<?php endforeach; ?>
										</dl>
									<?php endif; ?>
									<?php if ( $offers ) : ?>
										<div class="wa-phone__offers">
											<?php foreach ( $offers as $offer ) : ?>
												<div>
													<strong><?php echo esc_html( $offer['text'] ?? '' ); ?></strong>
													<span><?php echo esc_html( $offer['action'] ?? '' ); ?></span>
												</div>
											<?php endforeach; ?>
										</div>
									<?php endif; ?>
									<?php
									$plan_cta = wa_field( 'wa_mock_plan_cta', $home );
									if ( $plan_cta ) {
										printf( '<div class="wa-phone__cta">%s</div>', esc_html( $plan_cta ) );
									}
									?>
								</div>
							</div>

							<?php if ( $services ) : ?>
								<div>
									<?php
									$services_label = wa_field( 'wa_mock_services_label', $home );
									if ( $services_label ) {
										printf( '<div class="wa-phone__label">%s</div>', esc_html( $services_label ) );
									}
									?>
									<ul class="wa-phone__services">
										<?php foreach ( $services as $service ) : ?>
											<li>
												<span><?php echo wa_icon( $service['icon'] ?? '', 18 ); ?></span>
												<?php echo esc_html( $service['label'] ?? '' ); ?>
											</li>
										<?php endforeach; ?>
									</ul>
								</div>
							<?php endif; ?>

							<?php
							$partner_title = wa_field( 'wa_mock_partner_title', $home );
							if ( $partner_title ) :
								?>
								<div class="wa-phone__space">
									<?php
									$partner_eyebrow = wa_field( 'wa_mock_partner_eyebrow', $home );
									if ( $partner_eyebrow ) {
										printf( '<span class="wa-phone__space-eyebrow">%s</span>', esc_html( $partner_eyebrow ) );
									}
									printf( '<strong>%s</strong>', esc_html( $partner_title ) );
									$partner_body = wa_field( 'wa_mock_partner_body', $home );
									if ( $partner_body ) {
										printf( '<p>%s</p>', esc_html( $partner_body ) );
									}
									$partner_cta = wa_field( 'wa_mock_partner_cta', $home );
									if ( $partner_cta ) {
										printf( '<span class="wa-phone__space-cta">%s</span>', esc_html( $partner_cta ) );
									}
									?>
								</div>
							<?php endif; ?>

							<?php if ( $nav ) : ?>
								<div class="wa-phone__nav">
									<?php foreach ( $nav as $item ) : ?>
										<span><?php echo wa_icon( $item['icon'] ?? '', 17 ); ?><?php echo esc_html( $item['label'] ?? '' ); ?></span>
									<?php endforeach; ?>
								</div>
							<?php endif; ?>
						</div>
					</div>
				</div>
			<?php elseif ( $image ) : ?>
				<figure class="wa-consumer__image">
					<img src="<?php echo esc_url( $image ); ?>" alt="<?php echo esc_attr( wa_attachment_alt( (int) wa_field( 'wa_drivers_image', $home, 0 ) ) ); ?>">
				</figure>
			<?php endif; ?>

			<?php if ( $callouts ) : ?>
				<ol class="wa-callouts">
					<?php foreach ( $callouts as $i => $callout ) : ?>
						<li>
							<span class="wa-callouts__n"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></span>
							<span>
								<strong><?php echo esc_html( $callout['title'] ?? '' ); ?></strong>
								<span><?php echo esc_html( $callout['desc'] ?? '' ); ?></span>
							</span>
						</li>
					<?php endforeach; ?>
				</ol>
			<?php endif; ?>
		</div>
	</div>
</section>
