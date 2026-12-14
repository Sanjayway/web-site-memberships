<?php
/**
 * Template Name: Developer hub
 *
 * The developer portal's front door (/developer) and each product line's page under it
 * (WB-1412). Lists the child pages: product lines, each split into its sections (the API
 * pages' "Section" field, e.g. Membership onboarding / Vertical access), as API cards. A
 * map of those sections opens the page. Every word comes from the pages and their fields.
 */
get_header();
$id   = get_the_ID();
$tree = wa_dev_tree( $id );
?>
<section class="wa-section wa-section--dark wa-dev-hero">
	<div class="wa-container">
		<?php
		echo wa_dev_breadcrumb( $id );
		$eyebrow = wa_field( 'wa_dev_eyebrow', $id );
		if ( $eyebrow ) {
			printf( '<span class="wa-eyebrow wa-eyebrow--light">%s</span>', esc_html( $eyebrow ) );
		}
		printf( '<h1 class="wa-dev-hero__title">%s</h1>', esc_html( wa_field( 'wa_dev_heading', $id, get_the_title() ) ) );
		$intro = wa_field( 'wa_dev_intro', $id );
		if ( $intro ) {
			printf( '<p class="wa-dev-hero__body">%s</p>', esc_html( $intro ) );
		}
		$cta1 = wa_cta( wa_field( 'wa_dev_cta_label', $id ), wa_field( 'wa_dev_cta_url', $id ), 'wa-btn wa-btn--aqua' );
		$cta2 = wa_cta( wa_field( 'wa_dev_cta2_label', $id ), wa_field( 'wa_dev_cta2_url', $id ), 'wa-btn wa-btn--ghost-light' );
		if ( $cta1 || $cta2 ) {
			echo '<div class="wa-hero__ctas">' . $cta1 . $cta2 . '</div>';
		}

		// The structure at a glance: one tile per product line (memberships, transactional),
		// listing its sections in order - e.g. Membership onboarding, then Vertical access with
		// its APIs by name.
		$section_count = array_sum( array_map( function ( $group ) {
			return count( $group['sections'] );
		}, $tree ) );
		if ( $section_count > 1 ) :
			?>
			<ol class="wa-dev-map">
				<?php
				$n = 0;
				foreach ( $tree as $group ) :
					++$n;
					$first = reset( $group['sections'] );
					$href  = $group['page'] ? $group['page']->post_name : wa_dev_section_anchor( $group, $first );
					?>
					<li class="wa-dev-map__item">
						<span class="wa-dev-map__n"><?php echo (int) $n; ?></span>
						<a class="wa-dev-map__title" href="#<?php echo esc_attr( $href ); ?>"><?php echo esc_html( get_the_title( $group['page'] ? $group['page'] : $id ) ); ?></a>
						<ul class="wa-dev-map__secs">
							<?php foreach ( $group['sections'] as $section ) : ?>
								<li>
									<a class="wa-dev-map__sec" href="#<?php echo esc_attr( wa_dev_section_anchor( $group, $section ) ); ?>"><?php echo esc_html( '' !== $section['title'] ? $section['title'] : __( 'APIs', 'wayadvantage' ) ); ?></a>
									<span class="wa-dev-map__meta"><?php echo wa_dev_count_label( $section['apis'] ); ?></span>
									<?php if ( count( $section['apis'] ) > 1 ) : ?>
										<span class="wa-dev-map__apis"><?php echo esc_html( implode( ' · ', array_map( 'get_the_title', $section['apis'] ) ) ); ?></span>
									<?php endif; ?>
								</li>
							<?php endforeach; ?>
						</ul>
					</li>
				<?php endforeach; ?>
			</ol>
		<?php endif; ?>
	</div>
</section>

<?php $hub_body = trim( (string) get_post_field( 'post_content', $id ) ); ?>
<?php if ( $hub_body ) : ?>
	<section class="wa-section wa-section--slim">
		<div class="wa-container wa-container--narrow wa-prose">
			<?php echo apply_filters( 'the_content', $hub_body ); ?>
		</div>
	</section>
<?php endif; ?>

<?php if ( $tree ) : ?>
	<section class="wa-section wa-dev-lines">
		<div class="wa-container">
			<?php foreach ( $tree as $group ) : ?>
				<div class="wa-dev-line"<?php echo $group['page'] ? ' id="' . esc_attr( $group['page']->post_name ) . '"' : ''; ?>>
					<?php if ( $group['page'] ) : ?>
						<header class="wa-dev-line__head">
							<h2 class="wa-dev-line__title">
								<a href="<?php echo esc_url( get_permalink( $group['page'] ) ); ?>"><?php echo esc_html( get_the_title( $group['page'] ) ); ?></a>
							</h2>
							<?php
							$line_intro = wa_field( 'wa_dev_intro', $group['page']->ID );
							if ( $line_intro ) {
								printf( '<p class="wa-dev-line__body">%s</p>', esc_html( $line_intro ) );
							}
							?>
						</header>
					<?php endif; ?>
					<?php foreach ( $group['sections'] as $section ) : ?>
						<div class="wa-dev-sec" id="<?php echo esc_attr( wa_dev_section_anchor( $group, $section ) ); ?>">
							<?php if ( '' !== $section['title'] ) : ?>
								<h3 class="wa-dev-sec__title">
									<?php echo esc_html( $section['title'] ); ?>
									<span><?php echo esc_html( sprintf( _n( '%d API', '%d APIs', count( $section['apis'] ), 'wayadvantage' ), count( $section['apis'] ) ) ); ?></span>
								</h3>
							<?php endif; ?>
							<div class="wa-dev-cards">
								<?php foreach ( $section['apis'] as $api ) :
									$link = wa_dev_linkable( $api );
									$tag  = $link ? 'a' : 'div';
									?>
									<<?php echo $tag; ?> class="wa-dev-card<?php echo $link ? '' : ' is-muted'; ?>"<?php echo $link ? ' href="' . esc_url( get_permalink( $api ) ) . '"' : ''; ?>>
										<span class="wa-dev-card__top">
											<span class="wa-dev-card__icon"><?php echo wa_icon( wa_field( 'wa_api_icon', $api->ID, 'code' ), 20 ); ?></span>
											<span class="wa-dev-card__pills"><?php echo wa_dev_pills( $api ); ?></span>
										</span>
										<span class="wa-dev-card__title"><?php echo esc_html( get_the_title( $api ) ); ?></span>
										<?php
										$summary = wa_field( 'wa_api_summary', $api->ID );
										if ( $summary ) {
											printf( '<span class="wa-dev-card__desc">%s</span>', esc_html( $summary ) );
										}
										if ( $link ) {
											printf( '<span class="wa-dev-card__more">%s %s</span>', esc_html__( 'API reference', 'wayadvantage' ), wa_icon( 'arrow-right', 16 ) );
										}
										?>
									</<?php echo $tag; ?>>
								<?php endforeach; ?>
							</div>
						</div>
					<?php endforeach; ?>
				</div>
			<?php endforeach; ?>
		</div>
	</section>
<?php endif; ?>

<?php
get_footer();
