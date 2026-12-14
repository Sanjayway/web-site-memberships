<?php
/**
 * Template Name: Embedded API
 *
 * Verticals and their endpoint lists come from the "API verticals" content type, so
 * engineering can publish a new endpoint from the dashboard.
 */
get_header();
$id        = get_the_ID();
$verticals = wa_items( 'wa_endpoint' );
?>
<section class="wa-section wa-section--dark wa-api-hero">
	<div class="wa-container wa-container--narrow">
		<?php
		$eyebrow = wa_field( 'wa_api_eyebrow', $id );
		if ( $eyebrow ) {
			printf( '<span class="wa-eyebrow wa-eyebrow--light">%s</span>', esc_html( $eyebrow ) );
		}
		$heading = wa_field( 'wa_api_heading', $id, get_the_title() );
		if ( $heading ) {
			printf( '<h1 class="wa-section__title wa-section__title--light">%s</h1>', esc_html( $heading ) );
		}
		$body = wa_field( 'wa_api_body', $id );
		if ( $body ) {
			printf( '<p class="wa-section__body wa-section__body--light">%s</p>', esc_html( $body ) );
		}
		$notice = wa_field( 'wa_api_notice', $id );
		if ( $notice ) {
			printf( '<p class="wa-api__notice">%s</p>', esc_html( $notice ) );
		}
		// The second button points developers to the portal. It stays hidden until /developer/ is
		// published, so it never leads to a 404; then it shows even with no label set.
		$cta1 = wa_cta( wa_field( 'wa_api_cta_label', $id ), wa_field( 'wa_api_cta_url', $id ), 'wa-btn wa-btn--aqua' );
		$hub  = wa_dev_hub_id();
		$cta2 = $hub ? wa_cta( wa_field( 'wa_api_cta2_label', $id, __( 'Developer docs', 'wayadvantage' ) ), wa_field( 'wa_api_cta2_url', $id, get_permalink( $hub ) ), 'wa-btn wa-btn--ghost-light' ) : '';
		if ( $cta1 || $cta2 ) {
			echo '<div class="wa-hero__ctas">' . $cta1 . $cta2 . '</div>';
		}
		?>
	</div>
</section>

<?php $api_body = trim( (string) get_post_field( 'post_content', $id ) ); ?>
<?php if ( $api_body ) : ?>
	<section class="wa-section wa-section--slim">
		<div class="wa-container wa-container--narrow wa-prose">
			<?php echo apply_filters( 'the_content', $api_body ); ?>
		</div>
	</section>
<?php endif; ?>

<?php if ( $verticals ) : ?>
	<section class="wa-section">
		<div class="wa-container">
			<div class="wa-verticals">
				<?php foreach ( $verticals as $vertical ) :
					$routes = wa_rows( 'wa_routes', $vertical->ID );
					?>
					<article class="wa-vertical">
						<header class="wa-vertical__head">
							<span class="wa-vertical__icon"><?php echo wa_icon( wa_field( 'wa_icon', $vertical->ID ), 20 ); ?></span>
							<h2 class="wa-vertical__title"><?php echo esc_html( $vertical->post_title ); ?></h2>
							<?php
							$status = wa_field( 'wa_status', $vertical->ID );
							if ( $status ) {
								printf( '<span class="wa-pill">%s</span>', esc_html( $status ) );
							}
							?>
						</header>
						<?php if ( trim( $vertical->post_content ) ) : ?>
							<div class="wa-vertical__body"><?php echo wp_kses_post( wpautop( $vertical->post_content ) ); ?></div>
						<?php endif; ?>
						<?php if ( $routes ) : ?>
							<ul class="wa-routes">
								<?php foreach ( $routes as $route ) : ?>
									<li class="wa-route">
										<code class="wa-route__method"><?php echo esc_html( $route['method'] ?? '' ); ?></code>
										<code class="wa-route__path"><?php echo esc_html( $route['path'] ?? '' ); ?></code>
										<span class="wa-route__desc"><?php echo esc_html( $route['desc'] ?? '' ); ?></span>
									</li>
								<?php endforeach; ?>
							</ul>
						<?php endif; ?>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
<?php endif; ?>

<?php
get_footer();
