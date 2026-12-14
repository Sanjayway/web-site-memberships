<?php
/**
 * Template Name: Press
 *
 * "Way Advantage in the news". Each release is a "Press releases" item (dashboard), listed
 * in its Order; the intro and the media-inquiries banner are this page's own fields.
 */
get_header();
$id       = get_the_ID();
$releases = wa_items( 'wa_news' );
?>
<section class="wa-press-page">
	<div class="wa-press-page__inner">
		<header class="wa-press-page__head">
			<?php
			$eyebrow = wa_field( 'wa_pr_eyebrow', $id );
			if ( $eyebrow ) {
				printf( '<span class="wa-eyebrow">%s</span>', esc_html( $eyebrow ) );
			}
			$heading = wa_field( 'wa_pr_heading', $id, get_the_title() );
			if ( $heading ) {
				printf( '<h1 class="wa-press-page__title">%s</h1>', esc_html( $heading ) );
			}
			$body = wa_field( 'wa_pr_body', $id );
			if ( $body ) {
				printf( '<p class="wa-press-page__body">%s</p>', esc_html( $body ) );
			}
			?>
		</header>

		<?php foreach ( $releases as $release ) :
			$rid     = $release->ID;
			$compact = (bool) wa_field( 'wa_news_compact', $rid );
			$badge   = wa_field( 'wa_news_badge', $rid );
			$date    = wa_field( 'wa_news_date', $rid );
			$source  = wa_field( 'wa_news_source', $rid );
			$quote   = wa_field( 'wa_news_quote', $rid );
			$url     = wa_field( 'wa_news_url', $rid );
			$label   = wa_field( 'wa_news_cta_label', $rid );

			// No external Release link: the card opens the release's own page on this site.
			$external = '' !== trim( (string) $url );
			$href     = $external ? $url : get_permalink( $release );
			$label    = '' !== trim( (string) $label ) ? $label : __( 'Read more', 'wayadvantage' );

			// The Excerpt if set. Otherwise the body - in full for an external release (as
			// before), trimmed when the body is the release itself and lives on its own page.
			$summary = has_excerpt( $release ) ? $release->post_excerpt : trim( wp_strip_all_tags( $release->post_content ) );
			if ( ! $external && ! has_excerpt( $release ) ) {
				$summary = wp_trim_words( $summary, 40 );
			}
			?>
			<article class="wa-release<?php echo $compact ? ' wa-release--compact' : ''; ?>">
				<?php if ( $badge || $date || $source ) : ?>
					<div class="wa-release__meta">
						<?php if ( $badge ) : ?>
							<span class="wa-release__badge"><?php echo esc_html( $badge ); ?></span>
						<?php endif; ?>
						<?php echo esc_html( implode( ' · ', array_filter( array( $date, $source ) ) ) ); ?>
					</div>
				<?php endif; ?>
				<h2 class="wa-release__title"><?php echo esc_html( get_the_title( $release ) ); ?></h2>
				<?php if ( $summary ) : ?>
					<p class="wa-release__summary"><?php echo esc_html( $summary ); ?></p>
				<?php endif; ?>
				<?php if ( $quote ) : ?>
					<blockquote class="wa-release__quote">
						<p><?php echo esc_html( $quote ); ?></p>
						<?php
						$by = wa_field( 'wa_news_quote_by', $rid );
						if ( $by ) {
							printf( '<span>%s</span>', esc_html( $by ) );
						}
						?>
					</blockquote>
				<?php endif; ?>
				<?php if ( $href ) : ?>
					<div>
						<a class="<?php echo $compact ? 'wa-card__link' : 'wa-btn wa-btn--ink wa-release__cta'; ?>" href="<?php echo esc_url( $href ); ?>"<?php echo $external ? ' target="_blank" rel="noopener"' : ''; ?>><?php echo esc_html( $label ); ?></a>
					</div>
				<?php endif; ?>
			</article>
		<?php endforeach; ?>

		<?php
		$contact_title = wa_field( 'wa_pr_contact_title', $id );
		if ( $contact_title ) :
			?>
			<div class="wa-press-page__contact">
				<div>
					<strong><?php echo esc_html( $contact_title ); ?></strong>
					<?php
					$contact_body = wa_field( 'wa_pr_contact_body', $id );
					if ( $contact_body ) {
						printf( '<span>%s</span>', esc_html( $contact_body ) );
					}
					?>
				</div>
				<?php echo wa_cta( wa_field( 'wa_pr_contact_cta_label', $id ), wa_field( 'wa_pr_contact_cta_url', $id ), 'wa-btn wa-btn--aqua' ); ?>
			</div>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();
