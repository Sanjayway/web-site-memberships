<?php
/** "Who we help grow" - one tab per Industry post, in the editor's chosen order. */
$home       = get_the_ID();
$industries = wa_items( 'wa_industry' );
if ( ! $industries ) {
	return;
}
?>
<section class="wa-section" id="business">
	<div class="wa-container">
		<header class="wa-section__head wa-section__head--split">
			<?php
			$eyebrow = wa_field( 'wa_business_eyebrow', $home );
			if ( $eyebrow ) {
				printf( '<span class="wa-eyebrow">%s</span>', esc_html( $eyebrow ) );
			}
			$heading = wa_field( 'wa_business_heading', $home );
			if ( $heading ) {
				printf( '<h2 class="wa-section__title">%s</h2>', esc_html( $heading ) );
			}
			$body = wa_field( 'wa_business_body', $home );
			if ( $body ) {
				printf( '<p class="wa-section__body">%s</p>', esc_html( $body ) );
			}
			?>
		</header>

		<div class="wa-tabs" data-wa-tabs>
			<div class="wa-tabs__list" role="tablist">
				<?php foreach ( $industries as $i => $industry ) :
					$anchor = wa_field( 'wa_anchor', $industry->ID, 'industry-' . $industry->ID );
					$label  = wa_field( 'wa_tab_label', $industry->ID, $industry->post_title );
					?>
					<button
						class="wa-tabs__tab<?php echo 0 === $i ? ' is-active' : ''; ?>"
						role="tab"
						type="button"
						id="tab-<?php echo esc_attr( $anchor ); ?>"
						aria-controls="panel-<?php echo esc_attr( $anchor ); ?>"
						aria-selected="<?php echo 0 === $i ? 'true' : 'false'; ?>"
						data-wa-tab="<?php echo esc_attr( $anchor ); ?>"
					><?php echo esc_html( $label ); ?></button>
				<?php endforeach; ?>
			</div>

			<?php foreach ( $industries as $i => $industry ) :
				$id       = $industry->ID;
				$anchor   = wa_field( 'wa_anchor', $id, 'industry-' . $id );
				$packages = wa_rows( 'wa_packages', $id );
				$stats    = wa_rows( 'wa_stats', $id );
				$quote    = wa_field( 'wa_quote', $id );
				$billboard= wa_field_img( 'wa_billboard', $id );
				$video    = wa_field_file( 'wa_video', $id );
				$poster   = wa_field_image( 'wa_video_poster', $id );
				$poster_img = wa_field_img( 'wa_video_poster', $id );
				?>
				<div
					class="wa-panel<?php echo 0 === $i ? ' is-active' : ''; ?>"
					id="panel-<?php echo esc_attr( $anchor ); ?>"
					role="tabpanel"
					aria-labelledby="tab-<?php echo esc_attr( $anchor ); ?>"
					<?php echo 0 === $i ? '' : 'hidden'; ?>
				>
					<span class="wa-panel__anchor" id="<?php echo esc_attr( $anchor ); ?>"></span>

					<div class="wa-panel__grid">
						<div class="wa-panel__main">
							<?php
							$heading = wa_field( 'wa_heading', $id );
							if ( $heading ) {
								printf( '<h3 class="wa-panel__title">%s</h3>', esc_html( $heading ) );
							}
							$blurb = wa_field( 'wa_blurb', $id );
							if ( $blurb ) {
								printf( '<p class="wa-panel__body">%s</p>', esc_html( $blurb ) );
							}

							if ( $packages ) :
								?>
								<ul class="wa-packages">
									<?php foreach ( $packages as $package ) : ?>
										<li class="wa-package">
											<span class="wa-package__icon"><?php echo wa_icon( $package['icon'] ?? '', 20 ); ?></span>
											<span class="wa-package__text">
												<strong><?php echo esc_html( $package['name'] ?? '' ); ?></strong>
												<span><?php echo esc_html( $package['desc'] ?? '' ); ?></span>
											</span>
										</li>
									<?php endforeach; ?>
								</ul>
								<?php
							endif;

							$cta1 = wa_cta( wa_field( 'wa_cta_label', $id ), wa_field( 'wa_cta_url', $id ), 'wa-btn wa-btn--ink' );
							$cta2 = wa_cta( wa_field( 'wa_cta2_label', $id ), wa_field( 'wa_cta2_url', $id ), 'wa-btn wa-btn--ghost' );
							if ( $cta1 || $cta2 ) {
								echo '<div class="wa-panel__ctas">' . $cta1 . $cta2 . '</div>';
							}
							?>
						</div>

						<aside class="wa-panel__side">
							<?php
							// Design order: media first, then the outcome box with the quote inside it, then the video.
							if ( $billboard ) :
								?>
								<figure class="wa-billboard">
									<?php echo $billboard; ?>
								</figure>
								<?php
							endif;

							$quote_html = '';
							if ( $quote ) {
								$by         = wa_field( 'wa_quote_by', $id );
								// Alt text: the Media Library's, else the company in "Name, Role, Company".
								$logo       = wa_field_img( 'wa_quote_logo', $id, 'wa-quotecard__logo', true, wa_company_from_role( $by ) );
								$quote_html = '<figure class="wa-quotecard">'
									. $logo
									. '<blockquote>' . esc_html( $quote ) . '</blockquote>'
									. ( $by ? '<figcaption>' . esc_html( $by ) . '</figcaption>' : '' )
									. '</figure>';
							}

							$stat_big      = wa_field( 'wa_stat_big', $id );
							$stat_headline = wa_field( 'wa_stat_headline', $id );
							if ( $stat_big || $stat_headline || $stats ) :
								?>
								<div class="wa-outcome">
									<span class="wa-eyebrow"><?php esc_html_e( 'Outcome', 'wayadvantage' ); ?></span>
									<?php if ( $stat_big ) : ?>
										<div class="wa-outcome__big"><?php echo esc_html( $stat_big ); ?></div>
									<?php endif; ?>
									<?php if ( $stat_headline ) : ?>
										<p class="wa-outcome__headline"><?php echo esc_html( $stat_headline ); ?></p>
									<?php endif; ?>
									<?php if ( $stats ) : ?>
										<dl class="wa-outcome__stats">
											<?php foreach ( $stats as $stat ) : ?>
												<div>
													<dt><?php echo esc_html( $stat['v'] ?? '' ); ?></dt>
													<dd><?php echo esc_html( $stat['k'] ?? '' ); ?></dd>
												</div>
											<?php endforeach; ?>
										</dl>
									<?php endif; ?>
									<?php echo $quote_html; // Escaped above. ?>
								</div>
								<?php
							else :
								echo $quote_html; // Escaped above.
							endif;

							if ( $video ) :
								$title = wa_field( 'wa_video_title', $id );
								$note  = wa_field( 'wa_video_note', $id );
								?>
								<figure class="wa-videocard" data-wa-video>
									<div class="wa-videocard__frame">
										<button type="button" class="wa-videocard__play" data-wa-video-play aria-label="<?php echo esc_attr( $title ? $title : __( 'Play video', 'wayadvantage' ) ); ?>">
											<?php echo $poster_img; ?>
											<span class="wa-videocard__badge"><?php echo wa_icon( 'play', 22 ); ?></span>
										</button>
										<video
											class="wa-videocard__video"
											src="<?php echo esc_url( $video ); ?>"
											<?php // The poster is set on play (theme.js): a poster attribute would download now, hidden tab or not. ?>
											<?php echo $poster ? 'data-poster="' . esc_url( $poster ) . '"' : ''; ?>
											controls
											playsinline
											preload="none"
											hidden
										></video>
									</div>
									<?php if ( $title || $note ) : ?>
										<figcaption>
											<?php if ( $title ) : ?>
												<strong><?php echo esc_html( $title ); ?></strong>
											<?php endif; ?>
											<?php if ( $note ) : ?>
												<span><?php echo esc_html( $note ); ?></span>
											<?php endif; ?>
											<button type="button" class="wa-videocard__text-play" data-wa-video-play><?php esc_html_e( 'Play video', 'wayadvantage' ); ?></button>
										</figcaption>
									<?php endif; ?>
								</figure>
								<?php
							endif;
							?>
						</aside>
					</div>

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
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
