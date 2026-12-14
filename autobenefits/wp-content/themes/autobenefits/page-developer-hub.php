<?php
/**
 * Template Name: Auto Benefits - Developer hub
 *
 * The developer portal's front door (/developer) and each product line's page under it
 * (WB-1413, as on wayadvantage.com). Lists the child pages: product lines, each split into
 * its sections (the API pages' "Section" field, e.g. Membership onboarding / Vertical
 * access), as API cards. A map of those sections opens the page. Every word comes from the
 * pages and their fields ("Developer hub" box).
 *
 * @package autobenefits
 */

get_header();
$id   = get_the_ID();
$tree = autobenefits_dev_tree( $id );
?>
<div class="ab-dev-page">
<?php get_template_part( 'template-parts/developer-header' ); ?>
<section class="ab-section ab-section--dark ab-dev-hero">
	<div class="ab-container">
		<?php
		echo autobenefits_dev_breadcrumb( $id );
		$eyebrow = autobenefits_dev_field( 'autobenefits_dev_eyebrow', $id );
		if ( $eyebrow ) {
			printf( '<span class="ab-eyebrow ab-eyebrow--light">%s</span>', esc_html( $eyebrow ) );
		}
		printf( '<h1 class="ab-dev-hero__title">%s</h1>', esc_html( autobenefits_dev_field( 'autobenefits_dev_heading', $id, get_the_title() ) ) );
		$intro = autobenefits_dev_field( 'autobenefits_dev_intro', $id );
		if ( $intro ) {
			printf( '<p class="ab-dev-hero__body">%s</p>', esc_html( $intro ) );
		}
		$cta1 = autobenefits_dev_cta( autobenefits_dev_field( 'autobenefits_dev_cta_label', $id ), autobenefits_dev_field( 'autobenefits_dev_cta_url', $id ), 'ab-btn ab-btn--aqua' );
		$cta2 = autobenefits_dev_cta( autobenefits_dev_field( 'autobenefits_dev_cta2_label', $id ), autobenefits_dev_field( 'autobenefits_dev_cta2_url', $id ), 'ab-btn ab-btn--ghost-light' );
		if ( $cta1 || $cta2 ) {
			echo '<div class="ab-hero__ctas">' . $cta1 . $cta2 . '</div>';
		}

		// The structure at a glance: one tile per product line (memberships, transactional),
		// listing its sections in order - e.g. Membership onboarding, then Vertical access with
		// its APIs by name.
		$section_count = array_sum( array_map( function ( $group ) {
			return count( $group['sections'] );
		}, $tree ) );
		if ( $section_count > 1 ) :
			?>
			<ol class="ab-dev-map">
				<?php
				$n = 0;
				foreach ( $tree as $group ) :
					++$n;
					$first = reset( $group['sections'] );
					$href  = $group['page'] ? $group['page']->post_name : autobenefits_dev_section_anchor( $group, $first );
					?>
					<li class="ab-dev-map__item">
						<span class="ab-dev-map__n"><?php echo (int) $n; ?></span>
						<a class="ab-dev-map__title" href="#<?php echo esc_attr( $href ); ?>"><?php echo esc_html( get_the_title( $group['page'] ? $group['page'] : $id ) ); ?></a>
						<ul class="ab-dev-map__secs">
							<?php foreach ( $group['sections'] as $section ) : ?>
								<li>
									<a class="ab-dev-map__sec" href="#<?php echo esc_attr( autobenefits_dev_section_anchor( $group, $section ) ); ?>"><?php echo esc_html( '' !== $section['title'] ? $section['title'] : __( 'APIs', 'autobenefits' ) ); ?></a>
									<span class="ab-dev-map__meta"><?php echo autobenefits_dev_count_label( $section['apis'] ); ?></span>
									<?php if ( count( $section['apis'] ) > 1 ) : ?>
										<span class="ab-dev-map__apis"><?php echo esc_html( implode( ' · ', array_map( 'get_the_title', $section['apis'] ) ) ); ?></span>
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
	<section class="ab-section ab-section--slim">
		<div class="ab-container ab-container--narrow ab-prose">
			<?php echo apply_filters( 'the_content', $hub_body ); ?>
		</div>
	</section>
<?php endif; ?>

<?php if ( $tree ) : ?>
	<section class="ab-section ab-dev-lines">
		<div class="ab-container">
			<?php foreach ( $tree as $group ) : ?>
				<div class="ab-dev-line"<?php echo $group['page'] ? ' id="' . esc_attr( $group['page']->post_name ) . '"' : ''; ?>>
					<?php if ( $group['page'] ) : ?>
						<header class="ab-dev-line__head">
							<h2 class="ab-dev-line__title">
								<?php if ( autobenefits_dev_visible( $group['page']->ID ) ) : ?>
									<a href="<?php echo esc_url( get_permalink( $group['page'] ) ); ?>"><?php echo esc_html( get_the_title( $group['page'] ) ); ?></a>
								<?php else : ?>
									<?php echo esc_html( get_the_title( $group['page'] ) ); ?>
								<?php endif; ?>
							</h2>
							<?php
							$line_intro = autobenefits_dev_field( 'autobenefits_dev_intro', $group['page']->ID );
							if ( $line_intro ) {
								printf( '<p class="ab-dev-line__body">%s</p>', esc_html( $line_intro ) );
							}
							?>
						</header>
					<?php endif; ?>
					<?php foreach ( $group['sections'] as $section ) : ?>
						<div class="ab-dev-sec" id="<?php echo esc_attr( autobenefits_dev_section_anchor( $group, $section ) ); ?>">
							<?php if ( '' !== $section['title'] ) : ?>
								<h3 class="ab-dev-sec__title">
									<?php echo esc_html( $section['title'] ); ?>
									<span><?php echo esc_html( sprintf( _n( '%d API', '%d APIs', count( $section['apis'] ), 'autobenefits' ), count( $section['apis'] ) ) ); ?></span>
								</h3>
							<?php endif; ?>
							<div class="ab-dev-cards">
								<?php foreach ( $section['apis'] as $api ) :
									$link = autobenefits_dev_linkable( $api );
									$tag  = $link ? 'a' : 'div';
									?>
									<<?php echo $tag; ?> class="ab-dev-card<?php echo $link ? '' : ' is-muted'; ?>"<?php echo $link ? ' href="' . esc_url( get_permalink( $api ) ) . '"' : ''; ?>>
										<span class="ab-dev-card__top">
											<span class="ab-dev-card__icon"><?php echo autobenefits_dev_icon( autobenefits_dev_field( 'autobenefits_api_icon', $api->ID, 'code' ), 20 ); ?></span>
											<span class="ab-dev-card__pills"><?php echo autobenefits_dev_pills( $api ); ?></span>
										</span>
										<span class="ab-dev-card__title"><?php echo esc_html( get_the_title( $api ) ); ?></span>
										<?php
										$summary = autobenefits_dev_field( 'autobenefits_api_summary', $api->ID );
										if ( $summary ) {
											printf( '<span class="ab-dev-card__desc">%s</span>', esc_html( $summary ) );
										}
										if ( $link ) {
											printf( '<span class="ab-dev-card__more">%s %s</span>', esc_html__( 'API reference', 'autobenefits' ), autobenefits_dev_icon( 'arrow-right', 16 ) );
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

<?php get_template_part( 'template-parts/developer-footer' ); ?>
</div>
<?php
get_footer();
