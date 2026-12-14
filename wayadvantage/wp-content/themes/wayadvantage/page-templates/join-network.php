<?php
/**
 * Template Name: Join our network
 *
 * Provider recruitment page (tow operators, roadside technicians, repair shops). Every
 * string, list and image is a field on this page.
 *
 * The design's application form is deliberately not built here: where provider
 * applications should go (a HubSpot form, a hosted form page, an inbox) is still open.
 * The Apply section shows a card with a button instead, hidden until "Application
 * button link" is set.
 */
get_header();
$id = get_the_ID();

/** Section heading block: eyebrow, h2 and optional intro. */
$wa_jn_head = function ( $prefix, $split = false ) use ( $id ) {
	$eyebrow = wa_field( $prefix . '_eyebrow', $id );
	$heading = wa_field( $prefix . '_heading', $id );
	$body    = wa_field( $prefix . '_body', $id );
	if ( ! $eyebrow && ! $heading && ! $body ) {
		return;
	}
	echo '<header class="wa-section__head' . ( $split ? ' wa-section__head--split' : '' ) . '">';
	if ( $eyebrow ) {
		printf( '<span class="wa-eyebrow">%s</span>', esc_html( $eyebrow ) );
	}
	if ( $heading ) {
		printf( '<h2 class="wa-section__title">%s</h2>', esc_html( $heading ) );
	}
	if ( $body ) {
		printf( '<p class="wa-section__body">%s</p>', esc_html( $body ) );
	}
	echo '</header>';
};
?>
<section class="wa-jn-hero" id="top">
	<span class="wa-hero__glow" aria-hidden="true"></span>
	<div class="wa-jn-hero__copy">
		<?php
		$eyebrow = wa_field( 'wa_jn_eyebrow', $id );
		if ( $eyebrow ) {
			printf( '<span class="wa-eyebrow wa-eyebrow--light">%s</span>', esc_html( $eyebrow ) );
		}
		$heading = wa_field( 'wa_jn_heading', $id, get_the_title() );
		if ( $heading ) {
			printf( '<h1 class="wa-jn-hero__title">%s</h1>', esc_html( $heading ) );
		}
		$body = wa_field( 'wa_jn_body', $id );
		if ( $body ) {
			printf( '<p class="wa-jn-hero__body">%s</p>', esc_html( $body ) );
		}
		$cta1 = wa_cta( wa_field( 'wa_jn_cta1_label', $id ), wa_field( 'wa_jn_cta1_url', $id ), 'wa-btn wa-btn--aqua' );
		$cta2 = wa_cta( wa_field( 'wa_jn_cta2_label', $id ), wa_field( 'wa_jn_cta2_url', $id ), 'wa-btn wa-btn--ghost-light' );
		if ( $cta1 || $cta2 ) {
			echo '<div class="wa-hero__ctas wa-jn-hero__ctas">' . $cta1 . $cta2 . '</div>';
		}
		?>
	</div>
	<?php
	$hero_image = wa_field_img( 'wa_jn_hero_image', $id, '', false );
	if ( $hero_image ) :
		?>
		<figure class="wa-jn-hero__media">
			<?php echo $hero_image; ?>
		</figure>
	<?php endif; ?>
</section>

<?php $services = wa_rows( 'wa_jn_services', $id ); ?>
<?php if ( $services ) : ?>
	<section class="wa-section" id="services">
		<div class="wa-container wa-container--1200">
			<?php $wa_jn_head( 'wa_jn_services', true ); ?>
			<ul class="wa-jn-services">
				<?php foreach ( $services as $service ) : ?>
					<li class="wa-jn-service">
						<span class="wa-jn-service__icon"><?php echo wa_icon( $service['icon'] ?? '', 22 ); ?></span>
						<strong><?php echo esc_html( $service['name'] ?? '' ); ?></strong>
						<span><?php echo esc_html( $service['desc'] ?? '' ); ?></span>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
	</section>
<?php endif; ?>

<?php $reasons = wa_rows( 'wa_jn_reasons', $id ); ?>
<?php if ( $reasons ) : ?>
	<section class="wa-section wa-section--soft" id="why">
		<div class="wa-container wa-container--1200 wa-jn-why">
			<div class="wa-jn-why__intro"><?php $wa_jn_head( 'wa_jn_why' ); ?></div>
			<ul class="wa-jn-reasons">
				<?php foreach ( $reasons as $reason ) : ?>
					<li>
						<span class="wa-jn-reasons__icon"><?php echo wa_icon( $reason['icon'] ?? '', 20 ); ?></span>
						<span>
							<strong><?php echo esc_html( $reason['title'] ?? '' ); ?></strong>
							<span><?php echo esc_html( $reason['desc'] ?? '' ); ?></span>
						</span>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
	</section>
<?php endif; ?>

<?php
$steps = wa_rows( 'wa_jn_steps', $id );
$needs = wa_rows( 'wa_jn_needs', $id );
if ( $steps || $needs ) :
	?>
	<section class="wa-section" id="how">
		<div class="wa-container wa-container--1200">
			<?php $wa_jn_head( 'wa_jn_how' ); ?>
			<?php if ( $steps ) : ?>
				<ol class="wa-jn-steps">
					<?php foreach ( $steps as $i => $step ) : ?>
						<li>
							<span class="wa-jn-steps__n"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></span>
							<strong><?php echo esc_html( $step['title'] ?? '' ); ?></strong>
							<span><?php echo esc_html( $step['desc'] ?? '' ); ?></span>
						</li>
					<?php endforeach; ?>
				</ol>
			<?php endif; ?>
			<?php if ( $needs ) : ?>
				<div class="wa-jn-needs">
					<div>
						<?php
						$needs_title = wa_field( 'wa_jn_needs_title', $id );
						if ( $needs_title ) {
							printf( '<h3>%s</h3>', esc_html( $needs_title ) );
						}
						$needs_body = wa_field( 'wa_jn_needs_body', $id );
						if ( $needs_body ) {
							printf( '<p>%s</p>', esc_html( $needs_body ) );
						}
						?>
					</div>
					<ul>
						<?php foreach ( $needs as $need ) : ?>
							<li><?php echo wa_icon( 'check', 18 ); ?><?php echo esc_html( $need['text'] ?? '' ); ?></li>
						<?php endforeach; ?>
					</ul>
				</div>
			<?php endif; ?>
		</div>
	</section>
<?php endif; ?>

<section class="wa-section wa-section--soft" id="apply">
	<div class="wa-container wa-container--1200 wa-jn-apply">
		<div class="wa-jn-apply__intro">
			<?php $wa_jn_head( 'wa_jn_apply' ); ?>
			<?php $faqs = wa_rows( 'wa_jn_faqs', $id ); ?>
			<?php if ( $faqs ) : ?>
				<div class="wa-faq">
					<?php foreach ( $faqs as $i => $faq ) : ?>
						<details<?php echo 0 === $i ? ' open' : ''; ?>>
							<summary><?php echo esc_html( $faq['q'] ?? '' ); ?></summary>
							<p><?php echo esc_html( $faq['a'] ?? '' ); ?></p>
						</details>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>
		<?php
		$apply_url   = wa_field( 'wa_jn_apply_cta_url', $id );
		$apply_label = wa_field( 'wa_jn_apply_cta_label', $id );
		if ( $apply_url && $apply_label ) :
			?>
			<div class="wa-jn-apply__card">
				<?php
				$card_title = wa_field( 'wa_jn_apply_card_title', $id );
				if ( $card_title ) {
					printf( '<h3>%s</h3>', esc_html( $card_title ) );
				}
				$card_body = wa_field( 'wa_jn_apply_card_body', $id );
				if ( $card_body ) {
					printf( '<p>%s</p>', esc_html( $card_body ) );
				}
				echo wa_cta( $apply_label, $apply_url, 'wa-btn wa-btn--aqua wa-btn--block' );
				?>
			</div>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();
