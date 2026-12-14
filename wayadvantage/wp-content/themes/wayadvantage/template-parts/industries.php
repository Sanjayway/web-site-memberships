<?php
/**
 * "Who we help grow" (reskin, Dec 2026) - one tab per Industry post, in the editor's order.
 * Desktop: the industry list sticks under the header while the active industry's card scrolls
 * beside it; the bar under the active name fills as the card is read (theme.js initIndustries).
 * Below 1100px the list becomes a row of tabs above the card. Tabs, arrow keys and /#anchor
 * links are theme.js initTabs.
 */
$home       = get_the_ID();
$industries = wa_items( 'wa_industry' );
if ( ! $industries ) {
	return;
}
?>
<section class="wgg" id="business" data-wa-industries>
	<div class="wgg-inner wa-tabs" data-wa-tabs>
		<div class="wgg-side">
			<header class="wgg-head">
				<?php
				$eyebrow = wa_field( 'wa_business_eyebrow', $home );
				if ( $eyebrow ) {
					printf( '<p class="wgg-eyebrow">%s</p>', esc_html( $eyebrow ) );
				}
				$heading = wa_field( 'wa_business_heading', $home );
				if ( $heading ) {
					printf( '<h2 class="wgg-title">%s</h2>', esc_html( $heading ) );
				}
				// The intro (wa_business_body) is kept in the dashboard but not shown in the reskin.
				?>
			</header>

			<div class="wgg-list">
				<?php // The inner row is what wraps; the outer list is the sticky strip that scrolls sideways on smaller screens. ?>
				<div class="wgg-list__inner" role="tablist" aria-orientation="vertical">
				<?php foreach ( $industries as $i => $industry ) :
					$anchor = wa_field( 'wa_anchor', $industry->ID, 'industry-' . $industry->ID );
					$label  = wa_field( 'wa_tab_label', $industry->ID, $industry->post_title );
					?>
					<button
						class="wgg-tab<?php echo 0 === $i ? ' is-active' : ''; ?>"
						role="tab"
						type="button"
						id="tab-<?php echo esc_attr( $anchor ); ?>"
						aria-controls="panel-<?php echo esc_attr( $anchor ); ?>"
						aria-selected="<?php echo 0 === $i ? 'true' : 'false'; ?>"
						data-wa-tab="<?php echo esc_attr( $anchor ); ?>"
					>
						<span class="wgg-tab__label" title="<?php echo esc_attr( $label ); ?>"><?php echo esc_html( $label ); ?></span>
						<span class="wgg-tab__num" aria-hidden="true"><?php echo esc_html( str_pad( (string) ( $i + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></span>
						<span class="wgg-tab__bar" aria-hidden="true"></span>
					</button>
				<?php endforeach; ?>
				</div>
			</div>
		</div>

		<div class="wgg-main">
			<?php foreach ( $industries as $i => $industry ) :
				$id        = $industry->ID;
				$anchor    = wa_field( 'wa_anchor', $id, 'industry-' . $id );
				$packages  = wa_rows( 'wa_packages', $id );
				$stats     = wa_rows( 'wa_stats', $id );
				$stat_big  = wa_field( 'wa_stat_big', $id );
				$stat_head = wa_field( 'wa_stat_headline', $id );
				$quote     = wa_field( 'wa_quote', $id );
				$video     = wa_field_file( 'wa_video', $id );
				$preview   = wa_field_file( 'wa_video_preview', $id );
				$poster    = wa_field_image( 'wa_video_poster', $id );
				$title     = wa_field( 'wa_video_title', $id );
				// Shown second-field first: the second CTA (e.g. "Read case study") is the solid button,
				// the main CTA (e.g. "Talk to sales") the outlined one beside it.
				$cta1      = wa_cta( wa_field( 'wa_cta_label', $id ), wa_field( 'wa_cta_url', $id ), 'wgg-link wgg-link--line' );
				$cta2      = wa_cta( wa_field( 'wa_cta2_label', $id ), wa_field( 'wa_cta2_url', $id ), 'wgg-link wgg-link--solid' );
				// The video button: a muted loop of the clip that opens the full video with sound.
				$video_btn = '';
				if ( $video ) {
					$label     = $title ? sprintf( /* translators: %s: video title */ __( 'Play video: %s', 'wayadvantage' ), $title ) : __( 'Play video', 'wayadvantage' );
					$video_btn = sprintf(
						'<a class="wgg-video" href="%1$s" data-wa-video-open data-title="%2$s" aria-label="%3$s"><video class="wgg-video__loop" data-src="%4$s"%5$s muted loop playsinline preload="none" aria-hidden="true"></video><span class="wgg-video__play" aria-hidden="true">%6$s</span><span class="wgg-video__hover" aria-hidden="true">%7$s</span></a>',
						esc_url( $video ),
						esc_attr( $title ),
						esc_attr( $label ),
						esc_url( $preview ? $preview : $video ),
						$poster ? ' poster="' . esc_url( $poster ) . '"' : '',
						wa_icon( 'play', 14 ),
						esc_html__( 'Play video', 'wayadvantage' )
					);
				}
				?>
				<article
					class="wa-panel wgg-card<?php echo 0 === $i ? ' is-active' : ''; ?>"
					id="panel-<?php echo esc_attr( $anchor ); ?>"
					role="tabpanel"
					aria-labelledby="tab-<?php echo esc_attr( $anchor ); ?>"
					<?php echo 0 === $i ? '' : 'hidden'; ?>
				>
					<span class="wa-panel__anchor" id="<?php echo esc_attr( $anchor ); ?>"></span>

					<div class="wgg-card__top">
						<?php
						$billboard = wa_field_img( 'wa_billboard', $id, 'wgg-card__img' );
						if ( $billboard ) {
							echo '<figure class="wgg-card__media">' . $billboard . '</figure>';
						}
						$heading = wa_field( 'wa_heading', $id );
						if ( $heading ) {
							printf( '<h3 class="wgg-card__title">%s</h3>', esc_html( $heading ) );
						}
						$blurb = wa_field( 'wa_blurb', $id );
						if ( $blurb ) {
							printf( '<p class="wgg-card__body">%s</p>', esc_html( $blurb ) );
						}
						?>
					</div>

					<?php if ( $packages ) : ?>
						<ul class="wgg-packages">
							<?php foreach ( $packages as $package ) : ?>
								<li class="wgg-package">
									<?php echo wa_icon( $package['icon'] ?? '', 24 ); ?>
									<strong><?php echo esc_html( $package['name'] ?? '' ); ?></strong>
									<span><?php echo esc_html( $package['desc'] ?? '' ); ?></span>
								</li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>

					<?php if ( $stat_big || $stat_head || $stats || $quote || $video_btn ) : ?>
						<div class="wgg-proof">
							<?php if ( $stat_head && ! $stat_big ) : ?>
								<?php // A headline with no big figure is an outcome line: on its own above the metrics, with an eyebrow and a divider. With a big figure it stays that figure's label (below). ?>
								<div class="wgg-outcome">
									<p class="wgg-outcome__label"><?php echo esc_html( wa_field( 'wa_business_outcome_label', $home, __( 'Outcome', 'wayadvantage' ) ) ); ?></p>
									<p class="wgg-outcome__text"><?php echo esc_html( $stat_head ); ?></p>
								</div>
							<?php endif; ?>
							<?php if ( $stat_big || $stats ) : ?>
								<dl class="wgg-stats">
									<?php if ( $stat_big ) : ?>
										<div>
											<dt><?php echo wa_stat_html( $stat_big ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped inside. ?></dt>
											<?php echo $stat_head ? '<dd>' . esc_html( $stat_head ) . '</dd>' : ''; ?>
										</div>
									<?php endif; ?>
									<?php foreach ( $stats as $stat ) : ?>
										<div>
											<dt><?php echo wa_stat_html( $stat['v'] ?? '' ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped inside. ?></dt>
											<dd><?php echo esc_html( $stat['k'] ?? '' ); ?></dd>
										</div>
									<?php endforeach; ?>
								</dl>
							<?php endif; ?>

							<?php if ( $quote || $video_btn || $cta1 || $cta2 ) : ?>
								<figure class="wgg-quote">
									<?php
									$by = wa_field( 'wa_quote_by', $id );
									// Alt text: the Media Library's, else the company in "Name, Role, Company".
									echo wa_field_img( 'wa_quote_logo', $id, 'wgg-quote__logo', true, wa_company_from_role( $by ) );
									if ( $quote ) {
										echo '<blockquote>' . esc_html( $quote ) . '</blockquote>';
										echo $by ? '<figcaption>' . esc_html( $by ) . '</figcaption>' : '';
									}
									?>
									<div class="wgg-quote__foot">
										<span class="wgg-quote__links"><?php echo $cta2 . $cta1; ?></span>
										<?php echo $video_btn; // Escaped above. ?>
									</div>
								</figure>
							<?php endif; ?>
						</div>
					<?php endif; ?>

					<?php
					$member_heading = wa_field( 'wa_member_heading', $id );
					if ( $member_heading ) :
						$member_items = wa_rows( 'wa_member_items', $id );
						?>
						<div class="wa-member">
							<div class="wa-member__copy">
								<?php
								$member_eyebrow = wa_field( 'wa_member_eyebrow', $id );
								if ( $member_eyebrow ) {
									printf( '<span class="wa-eyebrow wa-eyebrow--light">%s</span>', esc_html( $member_eyebrow ) );
								}
								printf( '<h3 class="wa-member__title">%s</h3>', esc_html( $member_heading ) );
								$member_body = wa_field( 'wa_member_body', $id );
								if ( $member_body ) {
									printf( '<p class="wa-member__body">%s</p>', esc_html( $member_body ) );
								}
								$note = wa_field( 'wa_member_note', $id );
								if ( $note ) {
									$note_title = wa_field( 'wa_member_note_title', $id );
									printf(
										'<div class="wa-member__note">%s<p>%s%s</p></div>',
										wa_icon( 'triangle-alert', 18 ),
										$note_title ? '<strong>' . esc_html( $note_title ) . '</strong> ' : '',
										esc_html( $note )
									);
								}
								echo wa_cta( wa_field( 'wa_member_cta_label', $id ), wa_field( 'wa_member_cta_url', $id ), 'wa-btn wa-btn--aqua' );
								?>
							</div>
							<?php if ( $member_items ) : ?>
								<ul class="wa-member__items">
									<?php foreach ( $member_items as $item ) : ?>
										<li>
											<span class="wa-member__icon"><?php echo wa_icon( $item['icon'] ?? '', 18 ); ?></span>
											<span>
												<strong><?php echo esc_html( $item['title'] ?? '' ); ?></strong>
												<span><?php echo esc_html( $item['desc'] ?? '' ); ?></span>
											</span>
										</li>
									<?php endforeach; ?>
								</ul>
							<?php endif; ?>
						</div>
					<?php endif; ?>
				</article>
			<?php endforeach; ?>
		</div>
	</div>

	<dialog class="wgg-modal" data-wa-video-modal aria-label="<?php esc_attr_e( 'Video', 'wayadvantage' ); ?>">
		<button type="button" class="wgg-modal__close" data-wa-video-close aria-label="<?php esc_attr_e( 'Close video', 'wayadvantage' ); ?>"><?php echo wa_icon( 'x', 22 ); ?></button>
		<video class="wgg-modal__video" controls playsinline preload="none"></video>
	</dialog>
</section>
