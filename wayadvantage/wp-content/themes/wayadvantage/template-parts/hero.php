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
				<button type="button" role="tab" class="wa-audience__tab" id="wa-audience-companies" aria-controls="business-intro" data-wa-audience="companies" aria-selected="true" data-amp="WA Audience Switched"><?php echo esc_html( $tab_biz ); ?></button>
				<button type="button" role="tab" class="wa-audience__tab" id="wa-audience-consumers" aria-controls="drivers" data-wa-audience="consumers" aria-selected="false" data-amp="WA Audience Switched"><?php echo esc_html( $tab_drivers ); ?></button>
			</div>
			<?php
			// Phones hide the header's demo button, so a small copy sits at the end of this bar
			// (same label and link: Header CTA label/URL in Appearance > Customize).
			echo wa_cta( wa_opt( 'wa_header_cta_label' ), wa_opt( 'wa_header_cta_url' ), 'wa-btn wa-btn--sm wa-audience__cta' ); // phpcs:ignore WordPress.Security.EscapeOutput -- wa_cta escapes.

			// Member sign-in as an underlined text link at the right end of the bar, 640px and up
			// (phones keep it in the menu). Same Customizer fields the header used.
			$signin = wa_opt( 'wa_header_signin_label' );
			if ( $signin ) {
				printf(
					'<a class="wa-audience__signin" href="%s">%s</a>',
					esc_url( wa_home_link( wa_opt( 'wa_header_signin_url', '#' ) ) ),
					esc_html( $signin )
				);
			}
			?>
		</div>
	<?php endif; ?>

	<div class="wa-hero__half wa-hero__half--business" id="business-intro"<?php echo $toggle ? ' data-wa-panel="companies" role="tabpanel" aria-labelledby="wa-audience-companies"' : ''; ?>>
		<?php if ( $toggle ) : ?><span class="wa-hero__glow" aria-hidden="true"></span><?php endif; ?>
		<div class="wa-hero__row">
		<div class="wa-hero__col">
		<?php
		// The reskinned (toggle) hero has no eyebrow; the field keeps its text for the split hero.
		$eyebrow = $toggle ? '' : wa_field( 'wa_hero_b_eyebrow', $home );
		if ( $eyebrow ) {
			printf( '<span class="wa-eyebrow wa-eyebrow--light wa-hero__eyebrow">%s</span>', esc_html( $eyebrow ) );
		}
		$heading = wa_field( 'wa_hero_b_heading', $home );
		if ( $heading ) {
			// Words the editor wraps in *asterisks* show in the accent colour; line breaks are kept.
			printf( '<h1 class="wa-hero__title">%s</h1>', nl2br( preg_replace( '/\*(.+?)\*/s', '<span class="wa-hero__accent">$1</span>', esc_html( $heading ) ), false ) );
		}
		$body = wa_field( 'wa_hero_b_body', $home );
		if ( $body ) {
			printf( '<p class="wa-hero__body">%s</p>', esc_html( $body ) );
		}

		// The reskinned (toggle) hero has no chips; the field keeps its content for the split hero.
		$chips = $toggle ? array() : wa_rows( 'wa_hero_b_chips', $home );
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
			echo wa_cta( wa_field( 'wa_hero_b_cta1_label', $home ), wa_field( 'wa_hero_b_cta1_url', $home ), $toggle ? 'wa-btn wa-btn--ink' : 'wa-btn wa-btn--aqua' );
			echo wa_cta( wa_field( 'wa_hero_b_cta2_label', $home ), wa_field( 'wa_hero_b_cta2_url', $home ), $toggle ? 'wa-btn wa-btn--grey' : 'wa-btn wa-btn--ghost-light' );
			?>
		</div>
		</div>

		<?php
		$stats = wa_rows( 'wa_hero_b_stats', $home );
		if ( $toggle ) :
			/**
			 * Reskin: a photo carousel on the right (theme.js initHeroCarousel). The slides are
			 * "Hero slide 1-3"; empty ones are skipped, and with none set the hero photo is the
			 * only slide. The next slide peeks in from the right; the first two are repeated at
			 * the end (hidden from screen readers) so the loop wraps without a jump.
			 */
			// Each slide: its photo, and an optional stat that replaces the "Trusted by" badge on it.
			$slides = array();
			for ( $n = 1; $n <= 3; $n++ ) {
				$img = wa_field_img( 'wa_hero_b_slide_' . $n, $home, 'wa-hero__slide-img', 1 !== $n );
				if ( $img ) {
					$slides[] = array(
						'img'   => $img,
						'value' => wa_field( 'wa_hero_b_slide_' . $n . '_value', $home ),
						'label' => wa_field( 'wa_hero_b_slide_' . $n . '_label', $home ),
					);
				}
			}
			if ( ! $slides ) {
				$img = wa_field_img( 'wa_hero_b_image', $home, 'wa-hero__slide-img', false );
				$slides = $img ? array( array( 'img' => $img, 'value' => '', 'label' => '' ) ) : array();
			}
			$count = count( $slides );
			if ( $count > 1 ) {
				$slides[] = $slides[0];
				$slides[] = $slides[1];
			}
			$faces       = wa_field_img( 'wa_hero_b_avatars', $home, 'wa-hero__faces', false );
			$trust_label = wa_field( 'wa_hero_b_trust_label', $home );
			$trust_value = wa_field( 'wa_hero_b_trust_value', $home );
			// The badge sits on every slide, so it travels with the photo.
			$trust = '';
			if ( $trust_label || $trust_value ) {
				$trust = '<div class="wa-hero__trust">'
					. ( $faces ? str_replace( '<img', '<img aria-hidden="true"', $faces ) : '' )
					// Like the other slides' stats: the figure, then what it counts under it ("11M+" / "active drivers").
					. '<p>' . ( $trust_value ? '<strong>' . esc_html( $trust_value ) . '</strong>' : '' ) . ( $trust_label ? '<span>' . esc_html( $trust_label ) . '</span>' : '' ) . '</p>'
					. '</div>';
			}
			?>
			<div class="wa-hero__carousel" role="region" aria-roledescription="<?php esc_attr_e( 'carousel', 'wayadvantage' ); ?>" aria-label="<?php echo esc_attr( wa_field( 'wa_hero_b_slides_label', $home, __( 'Way Advantage in use', 'wayadvantage' ) ) ); ?>"<?php echo $count > 1 ? ' data-wa-hero-carousel' : ''; ?>>
				<div class="wa-hero__track">
					<?php foreach ( $slides as $i => $slide ) : ?>
						<?php $clone = $i >= $count; ?>
						<div class="wa-hero__slide<?php echo $clone ? ' is-clone' : ''; ?>"<?php echo $clone ? ' aria-hidden="true"' : ''; ?>>
							<?php echo $clone ? preg_replace( '/ alt="[^"]*"/', ' alt=""', $slide['img'] ) : $slide['img']; ?>
							<span class="wa-hero__shade" aria-hidden="true"></span>
							<?php
							if ( $slide['value'] || $slide['label'] ) {
								printf(
									'<p class="wa-hero__stat-badge">%s%s</p>',
									$slide['value'] ? '<strong>' . esc_html( $slide['value'] ) . '</strong>' : '',
									$slide['label'] ? '<span>' . esc_html( $slide['label'] ) . '</span>' : ''
								);
							} else {
								echo $trust;
							}
							?>
						</div>
					<?php endforeach; ?>
				</div>
				<div class="wa-hero__overlay">
					<?php if ( $count > 1 ) : ?>
						<div class="wa-hero__dots" role="group" aria-label="<?php esc_attr_e( 'Choose slide', 'wayadvantage' ); ?>">
							<?php for ( $n = 1; $n <= $count; $n++ ) : ?>
								<?php /* translators: %d: slide number */ ?>
								<button class="wa-hero__dot" type="button" aria-label="<?php echo esc_attr( sprintf( __( 'Show slide %d', 'wayadvantage' ), $n ) ); ?>"<?php echo 1 === $n ? ' aria-current="true"' : ''; ?>></button>
							<?php endfor; ?>
						</div>
					<?php endif; ?>
				</div>
			</div>
		</div>
			<?php
			get_template_part( 'template-parts/marquee' );
		else :
			echo '</div>';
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
