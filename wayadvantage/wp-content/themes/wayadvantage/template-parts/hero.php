<?php
/**
 * Home hero. With both toggle labels set, the two halves become a Companies / Consumers
 * toggle (theme.js initAudience) and the eyebrows are hidden. With either label empty it
 * is the original split hero - both halves equal weight and equal width.
 */
$home        = get_the_ID();
$tab_biz     = wa_field( 'wa_hero_toggle_b_label', $home );
$tab_drivers = wa_field( 'wa_hero_toggle_d_label', $home );
$toggle      = wa_hero_toggle_on();
?>
<section class="wa-hero<?php echo $toggle ? ' wa-hero--toggle' : ''; ?>" id="top"<?php echo $toggle ? ' data-wa-audience-root data-audience="companies"' : ''; ?>>
	<?php if ( $toggle ) : ?>
		<div class="wa-audience">
			<div class="wa-audience__track" role="tablist" aria-label="<?php esc_attr_e( 'Choose your view', 'wayadvantage' ); ?>">
				<button type="button" role="tab" class="wa-audience__tab" id="wa-audience-companies" aria-controls="business-intro" data-wa-audience="companies" aria-selected="true" data-amp="WA Audience Switched"><?php echo wa_icon( 'building-2', 16 ); ?><?php echo esc_html( $tab_biz ); ?></button>
				<button type="button" role="tab" class="wa-audience__tab" id="wa-audience-consumers" aria-controls="drivers" data-wa-audience="consumers" aria-selected="false" data-amp="WA Audience Switched"><?php echo wa_icon( 'car', 16 ); ?><?php echo esc_html( $tab_drivers ); ?></button>
			</div>
			<?php if ( has_nav_menu( 'primary' ) ) : ?>
				<nav class="wa-audience__nav" aria-label="<?php esc_attr_e( 'Primary', 'wayadvantage' ); ?>">
					<?php
					// The header's primary menu, moved here while the toggle is on (see header.php).
					// Add the CSS class "wa-nav-accent" to a menu item to show it in the accent colour.
					wp_nav_menu( array(
						'theme_location' => 'primary',
						'container'      => false,
						'menu_class'     => 'wa-audience__list',
						'depth'          => 1,
						'fallback_cb'    => false,
					) );
					?>
				</nav>
			<?php endif; ?>
		</div>
	<?php endif; ?>

	<div class="wa-hero__half wa-hero__half--business" id="business-intro"<?php echo $toggle ? ' data-wa-panel="companies" role="tabpanel" aria-labelledby="wa-audience-companies"' : ''; ?>>
		<?php if ( $toggle ) : ?><span class="wa-hero__glow" aria-hidden="true"></span><?php endif; ?>
		<div class="wa-hero__col">
		<?php
		$eyebrow = $toggle ? '' : wa_field( 'wa_hero_b_eyebrow', $home );
		if ( $eyebrow ) {
			printf( '<span class="wa-eyebrow wa-eyebrow--light">%s</span>', esc_html( $eyebrow ) );
		}
		$heading = wa_field( 'wa_hero_b_heading', $home );
		if ( $heading ) {
			printf( '<h1 class="wa-hero__title">%s</h1>', esc_html( $heading ) );
		}
		$body = wa_field( 'wa_hero_b_body', $home );
		if ( $body ) {
			printf( '<p class="wa-hero__body">%s</p>', esc_html( $body ) );
		}

		$chips = wa_rows( 'wa_hero_b_chips', $home );
		if ( $chips ) :
			?>
			<ul class="wa-chips">
				<?php foreach ( $chips as $chip ) : ?>
					<li class="wa-chip"><?php echo wa_icon( $chip['icon'] ?? '', 15 ); ?><?php echo esc_html( $chip['text'] ); ?></li>
				<?php endforeach; ?>
			</ul>
			<?php
		endif;
		?>

		<div class="wa-hero__ctas">
			<?php
			echo wa_cta( wa_field( 'wa_hero_b_cta1_label', $home ), wa_field( 'wa_hero_b_cta1_url', $home ), 'wa-btn wa-btn--aqua' );
			echo wa_cta( wa_field( 'wa_hero_b_cta2_label', $home ), wa_field( 'wa_hero_b_cta2_url', $home ), 'wa-btn wa-btn--ghost-light' );
			?>
		</div>
		</div>

		<?php
		$stats = wa_rows( 'wa_hero_b_stats', $home );
		if ( $stats ) :
			?>
			<dl class="wa-hero__stats">
				<?php foreach ( $stats as $stat ) : ?>
					<div class="wa-hero__stat">
						<dt><?php echo esc_html( $stat['v'] ); ?></dt>
						<dd><?php echo esc_html( $stat['k'] ); ?></dd>
					</div>
				<?php endforeach; ?>
			</dl>
			<?php
		endif;
		?>
	</div>

	<div class="wa-hero__half wa-hero__half--drivers" id="drivers"<?php echo $toggle ? ' data-wa-panel="consumers" role="tabpanel" aria-labelledby="wa-audience-consumers" hidden' : ''; ?>>
		<div class="wa-hero__col">
		<?php
		$eyebrow = $toggle ? '' : wa_field( 'wa_hero_d_eyebrow', $home );
		if ( $eyebrow ) {
			printf( '<span class="wa-eyebrow">%s</span>', esc_html( $eyebrow ) );
		}
		$heading = wa_field( 'wa_hero_d_heading', $home );
		if ( $heading ) {
			printf( '<h2 class="wa-hero__title wa-hero__title--dark">%s</h2>', esc_html( $heading ) );
		}
		$body = wa_field( 'wa_hero_d_body', $home );
		if ( $body ) {
			printf( '<p class="wa-hero__body wa-hero__body--dark">%s</p>', esc_html( $body ) );
		}
		?>
		</div>

		<div class="wa-hero__col">
		<div class="wa-signin">
			<?php
			$signin_heading = wa_field( 'wa_signin_heading', $home );
			if ( $signin_heading ) {
				printf( '<h3 class="wa-signin__title">%s</h3>', esc_html( $signin_heading ) );
			}
			$signin_body = wa_field( 'wa_signin_body', $home );
			if ( $signin_body ) {
				printf( '<p class="wa-signin__body">%s</p>', esc_html( $signin_body ) );
			}
			?>
			<form class="wa-signin__form" data-wa-signin>
				<label class="wa-field">
					<span><?php esc_html_e( 'Email or mobile number', 'wayadvantage' ); ?></span>
					<input type="text" name="wa_signin_id" autocomplete="username">
				</label>
				<label class="wa-field">
					<span><?php esc_html_e( 'Partner or membership code', 'wayadvantage' ); ?></span>
					<input type="text" name="wa_signin_code">
				</label>
				<?php
				$cta = wa_field( 'wa_signin_cta', $home );
				if ( $cta ) {
					printf( '<button type="submit" class="wa-btn wa-btn--ink wa-btn--block">%s</button>', esc_html( $cta ) );
				}
				$footnote = wa_field( 'wa_signin_footnote', $home );
				if ( $footnote ) {
					printf( '<p class="wa-signin__foot">%s</p>', esc_html( $footnote ) );
				}
				?>
			</form>
		</div>

		<?php
		$tiles = wa_rows( 'wa_signin_tiles', $home );
		if ( $tiles ) :
			?>
			<ul class="wa-tiles" aria-label="<?php esc_attr_e( 'Benefits, available after sign-in', 'wayadvantage' ); ?>">
				<?php foreach ( $tiles as $tile ) : ?>
					<li class="wa-tile">
						<?php echo wa_icon( $tile['icon'] ?? '', 18 ); ?>
						<span><?php echo esc_html( $tile['text'] ?? '' ); ?></span>
					</li>
				<?php endforeach; ?>
			</ul>
			<p class="wa-tiles__note"><?php esc_html_e( 'Benefits unlock after sign-in', 'wayadvantage' ); ?></p>
			<?php
		endif;
		?>
		</div>
	</div>
</section>
