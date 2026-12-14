<?php
/**
 * "How it ships" (reskin, Dec 2026). On desktop the section pins while the delivery cards
 * scroll up and stack; the visual beside them (phone image, browser or code mock-up) swaps to the active card's and its
 * bullet points pop in over it as pills (theme.js initShips). Phones, tablets and reduced
 * motion get the same cards stacked in plain flow, each with its own visual and its points listed.
 * Content: the Delivery cards (title, body, points with optional icons, image, launch
 * timing, CTA) and the section eyebrow and heading on the Home page.
 */
$home  = get_the_ID();
$cards = wa_items( 'wa_delivery' );
if ( ! $cards ) {
	return;
}
$eyebrow = wa_field( 'wa_deliver_eyebrow', $home );
$heading = wa_field( 'wa_deliver_heading', $home );
$images  = array();
foreach ( $cards as $i => $card ) {
	$images[ $i ] = wa_field_img( 'wa_ship_image', $card->ID, 'hiw-phone__img' . ( 0 === $i ? ' is-active' : '' ) );
}

/**
 * Each card's visual beside the cards: its phone image, or an HTML mock-up built from its
 * fields - a browser window with the partner's portal and the embedded frame (iFrame), or a
 * code panel with a request and its response (API). A card set to "image" with no image of
 * its own shows the first card's image.
 */
$visuals = array();
foreach ( $cards as $i => $card ) {
	$type  = wa_field( 'wa_ship_visual', $card->ID, 'image' );
	$state = 0 === $i ? ' is-active' : '';
	if ( 'browser' === $type ) {
		$rows = '';
		foreach ( wa_rows( 'wa_mock_rows', $card->ID ) as $row ) {
			$rows .= sprintf(
				'<li>%s<span>%s</span><b>%s</b></li>',
				wa_icon( $row['icon'] ?? '', 18 ),
				esc_html( $row['label'] ?? '' ),
				esc_html( $row['value'] ?? '' )
			);
		}
		$cta           = wa_field( 'wa_mock_cta', $card->ID );
		$visuals[ $i ] = sprintf(
			'<div class="hiw-phone__img hiw-mock hiw-mock--browser%1$s" data-wa-ship-img><div class="hiw-mock__bar"><i></i><i></i><i></i><span>%2$s</span></div><div class="hiw-mock__page"><div class="hiw-mock__site"><strong>%3$s</strong><em></em><em></em><em></em></div><div class="hiw-mock__frame"><p>%4$s</p><ul>%5$s</ul>%6$s</div></div></div>',
			$state,
			esc_html( wa_field( 'wa_mock_url', $card->ID ) ),
			esc_html( wa_field( 'wa_mock_brand', $card->ID ) ),
			esc_html( wa_field( 'wa_mock_title', $card->ID ) ),
			$rows,
			$cta ? '<span class="hiw-mock__cta">' . esc_html( $cta ) . '</span>' : ''
		);
	} elseif ( 'code' === $type ) {
		// Colour the JSON: keys, string values, numbers, and a status line like "200 OK".
		$code          = esc_html( wa_field( 'wa_mock_code', $card->ID ) );
		$code          = preg_replace( '/(&quot;[^&]*?&quot;)(\s*:)/', '<span class="k">$1</span>$2', $code );
		$code          = preg_replace( '/(:\s*)(&quot;[^&]*?&quot;)/', '$1<span class="s">$2</span>', $code );
		$code          = preg_replace( '/^(\d{3} [A-Za-z ]+)$/m', '<span class="ok">$1</span>', $code );
		$visuals[ $i ] = sprintf(
			'<div class="hiw-phone__img hiw-mock hiw-mock--code%1$s" data-wa-ship-img><div class="hiw-mock__bar"><i></i><i></i><i></i><span>%2$s</span></div><pre class="hiw-mock__code"><code>%3$s</code></pre></div>',
			$state,
			esc_html( wa_field( 'wa_mock_url', $card->ID ) ),
			$code
		);
	} else {
		$img           = $images[ $i ] ? $images[ $i ] : str_replace( ' is-active', '', (string) current( array_filter( $images ) ) );
		$img           = $img && 0 === $i && false === strpos( $img, 'is-active' ) ? str_replace( 'hiw-phone__img', 'hiw-phone__img is-active', $img ) : $img;
		$visuals[ $i ] = $img ? str_replace( '<img', '<img data-wa-ship-img', $img ) : '<div class="hiw-phone__img' . $state . '" data-wa-ship-img></div>';
	}
}
/*
 * The same visual inside each card, for the flow layout (phones, tablets, reduced motion),
 * where the shared slot is hidden. A copy: no data-wa-ship-img (theme.js leaves it alone) and
 * always shown. Cards with nothing to show get none.
 */
$card_visuals = array();
foreach ( $visuals as $i => $visual ) {
	$card_visuals[ $i ] = '';
	if ( false !== strpos( $visual, 'hiw-mock' ) || false !== strpos( $visual, '<img' ) ) {
		$copy               = str_replace( array( ' data-wa-ship-img', ' is-active' ), '', $visual );
		$card_visuals[ $i ] = preg_replace( '/\bhiw-phone__img\b/', 'hiw-card__img is-active', $copy, 1 );
	}
}
$has_phone = (bool) array_filter( $images ) || in_array( true, array_map( function ( $v ) { return false !== strpos( $v, 'hiw-mock' ); }, $visuals ), true );
?>
<section class="hiw<?php echo $has_phone ? '' : ' hiw--no-phone'; ?>" id="deliver" data-wa-ships<?php echo $heading ? ' aria-labelledby="hiw-title"' : ''; ?>>
	<div class="hiw-stage">
		<div class="hiw-inner">
			<header class="hiw-head">
				<?php
				if ( $eyebrow ) {
					printf( '<p class="hiw-eyebrow">%s</p>', esc_html( $eyebrow ) );
				}
				if ( $heading ) {
					// Words the editor wraps in *asterisks* show in the muted colour.
					printf( '<h2 class="hiw-title" id="hiw-title">%s</h2>', preg_replace( '/\*(.+?)\*/s', '<span class="hiw-title__muted">$1</span>', esc_html( $heading ) ) );
				}
				?>
			</header>

			<?php if ( $has_phone ) : ?>
				<div class="hiw-phone" aria-hidden="true">
					<?php echo implode( '', $visuals ); // Escaped above. ?>
					<?php foreach ( $cards as $i => $card ) : ?>
						<ul class="hiw-pills<?php echo 0 === $i ? ' is-active' : ''; ?>" data-wa-ship-pills>
							<?php foreach ( array_slice( wa_rows( 'wa_points', $card->ID ), 0, 3 ) as $point ) : ?>
								<li class="hiw-pill"><?php echo wa_icon( $point['icon'] ?? '', 22 ); ?><?php echo esc_html( $point['text'] ?? '' ); ?></li>
							<?php endforeach; ?>
						</ul>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>

			<ol class="hiw-cards">
				<?php foreach ( $cards as $i => $card ) :
					$points = wa_rows( 'wa_points', $card->ID );
					$live   = wa_field( 'wa_eyebrow', $card->ID );
					// A link to the Embedded API page moves to the developer portal once /developer/ is published (wa_dev_link()).
					$cta = wa_cta( wa_field( 'wa_cta_label', $card->ID ), wa_dev_link( wa_field( 'wa_cta_url', $card->ID ) ), 'hiw-card__link' );
					?>
					<li class="hiw-card<?php echo 0 === $i ? ' is-open' : ''; ?>" data-wa-ship-card<?php echo 0 === $i ? ' aria-current="step"' : ''; ?>>
						<h3 class="hiw-card__title"><span class="hiw-card__num"><?php echo (int) ( $i + 1 ); ?></span><?php echo esc_html( $card->post_title ); ?></h3>
						<div class="hiw-card__more">
							<div class="hiw-card__body"><?php echo wp_kses_post( wpautop( $card->post_content ) ); ?></div>
							<?php if ( $card_visuals[ $i ] ) : ?>
								<div class="hiw-card__visual" aria-hidden="true"><?php echo $card_visuals[ $i ]; // Escaped above. ?></div>
							<?php endif; ?>
							<?php if ( $points ) : ?>
								<ul class="hiw-card__points">
									<?php foreach ( $points as $point ) : ?>
										<li><?php echo wa_icon( $point['icon'] ?? 'check', 16 ); ?><?php echo esc_html( $point['text'] ?? '' ); ?></li>
									<?php endforeach; ?>
								</ul>
							<?php endif; ?>
							<?php if ( $live || $cta ) : ?>
								<p class="hiw-card__foot">
									<?php echo $live ? '<span class="hiw-card__live">' . esc_html( $live ) . '</span>' : ''; ?>
									<?php echo $cta; ?>
								</p>
							<?php endif; ?>
						</div>
					</li>
				<?php endforeach; ?>
			</ol>

			<div class="hiw-fade hiw-fade--1" aria-hidden="true"></div>
			<div class="hiw-fade hiw-fade--2" aria-hidden="true"></div>
		</div>
	</div>
</section>
