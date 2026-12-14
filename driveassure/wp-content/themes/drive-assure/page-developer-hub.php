<?php
/**
 * Template Name: Drive Assure - Developer hub
 *
 * The developer portal's front door (/developer) and each product line's page under it
 * (WB-1413, as on wayadvantage.com). Lists the child pages: product lines, each split into
 * its sections (the API pages' "Section" field, e.g. Membership onboarding / Vertical
 * access), as API cards. A map of those sections opens the page. Every word comes from the
 * pages and their fields ("Developer hub" box).
 *
 * @package drive-assure
 */

get_header();
$id   = get_the_ID();
$tree = drive_assure_dev_tree( $id );
?>
<div class="da-dev-page">
<?php get_template_part( 'template-parts/developer-header' ); ?>
<section class="da-section da-section--dark da-dev-hero">
	<div class="da-container">
		<?php
		echo drive_assure_dev_breadcrumb( $id );
		$eyebrow = drive_assure_dev_field( 'drive_assure_dev_eyebrow', $id );
		if ( $eyebrow ) {
			printf( '<span class="da-eyebrow da-eyebrow--light">%s</span>', esc_html( $eyebrow ) );
		}
		printf( '<h1 class="da-dev-hero__title">%s</h1>', esc_html( drive_assure_dev_field( 'drive_assure_dev_heading', $id, get_the_title() ) ) );
		$intro = drive_assure_dev_field( 'drive_assure_dev_intro', $id );
		if ( $intro ) {
			printf( '<p class="da-dev-hero__body">%s</p>', esc_html( $intro ) );
		}
		$cta1 = drive_assure_dev_cta( drive_assure_dev_field( 'drive_assure_dev_cta_label', $id ), drive_assure_dev_field( 'drive_assure_dev_cta_url', $id ), 'da-btn da-btn--accent' );
		$cta2 = drive_assure_dev_cta( drive_assure_dev_field( 'drive_assure_dev_cta2_label', $id ), drive_assure_dev_field( 'drive_assure_dev_cta2_url', $id ), 'da-btn da-btn--ghost-light' );
		if ( $cta1 || $cta2 ) {
			echo '<div class="da-hero__ctas">' . $cta1 . $cta2 . '</div>';
		}

		// The structure at a glance: one tile per product line (memberships, transactional),
		// listing its sections in order - e.g. Membership onboarding, then Vertical access with
		// its APIs by name.
		$section_count = array_sum( array_map( function ( $group ) {
			return count( $group['sections'] );
		}, $tree ) );
		if ( $section_count > 1 ) :
			?>
			<ol class="da-dev-map">
				<?php
				$n = 0;
				foreach ( $tree as $group ) :
					++$n;
					$first = reset( $group['sections'] );
					$href  = $group['page'] ? $group['page']->post_name : drive_assure_dev_section_anchor( $group, $first );
					?>
					<li class="da-dev-map__item">
						<span class="da-dev-map__n"><?php echo (int) $n; ?></span>
						<a class="da-dev-map__title" href="#<?php echo esc_attr( $href ); ?>"><?php echo esc_html( get_the_title( $group['page'] ? $group['page'] : $id ) ); ?></a>
						<ul class="da-dev-map__secs">
							<?php foreach ( $group['sections'] as $section ) : ?>
								<li>
									<a class="da-dev-map__sec" href="#<?php echo esc_attr( drive_assure_dev_section_anchor( $group, $section ) ); ?>"><?php echo esc_html( '' !== $section['title'] ? $section['title'] : __( 'APIs', 'drive-assure' ) ); ?></a>
									<span class="da-dev-map__meta"><?php echo drive_assure_dev_count_label( $section['apis'] ); ?></span>
									<?php if ( count( $section['apis'] ) > 1 ) : ?>
										<span class="da-dev-map__apis"><?php echo esc_html( implode( ' · ', array_map( 'get_the_title', $section['apis'] ) ) ); ?></span>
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
	<section class="da-section da-section--slim">
		<div class="da-container da-container--narrow da-prose">
			<?php echo apply_filters( 'the_content', $hub_body ); ?>
		</div>
	</section>
<?php endif; ?>

<?php if ( $tree ) : ?>
	<section class="da-section da-dev-lines">
		<div class="da-container">
			<?php foreach ( $tree as $group ) : ?>
				<div class="da-dev-line"<?php echo $group['page'] ? ' id="' . esc_attr( $group['page']->post_name ) . '"' : ''; ?>>
					<?php if ( $group['page'] ) : ?>
						<header class="da-dev-line__head">
							<h2 class="da-dev-line__title">
								<a href="<?php echo esc_url( get_permalink( $group['page'] ) ); ?>"><?php echo esc_html( get_the_title( $group['page'] ) ); ?></a>
							</h2>
							<?php
							$line_intro = drive_assure_dev_field( 'drive_assure_dev_intro', $group['page']->ID );
							if ( $line_intro ) {
								printf( '<p class="da-dev-line__body">%s</p>', esc_html( $line_intro ) );
							}
							?>
						</header>
					<?php endif; ?>
					<?php foreach ( $group['sections'] as $section ) : ?>
						<div class="da-dev-sec" id="<?php echo esc_attr( drive_assure_dev_section_anchor( $group, $section ) ); ?>">
							<?php if ( '' !== $section['title'] ) : ?>
								<h3 class="da-dev-sec__title">
									<?php echo esc_html( $section['title'] ); ?>
									<span><?php echo esc_html( sprintf( _n( '%d API', '%d APIs', count( $section['apis'] ), 'drive-assure' ), count( $section['apis'] ) ) ); ?></span>
								</h3>
							<?php endif; ?>
							<div class="da-dev-cards">
								<?php foreach ( $section['apis'] as $api ) :
									$link = drive_assure_dev_linkable( $api );
									$tag  = $link ? 'a' : 'div';
									?>
									<<?php echo $tag; ?> class="da-dev-card<?php echo $link ? '' : ' is-muted'; ?>"<?php echo $link ? ' href="' . esc_url( get_permalink( $api ) ) . '"' : ''; ?>>
										<span class="da-dev-card__top">
											<span class="da-dev-card__icon"><?php echo drive_assure_dev_icon( drive_assure_dev_field( 'drive_assure_api_icon', $api->ID, 'code' ), 20 ); ?></span>
											<span class="da-dev-card__pills"><?php echo drive_assure_dev_pills( $api ); ?></span>
										</span>
										<span class="da-dev-card__title"><?php echo esc_html( get_the_title( $api ) ); ?></span>
										<?php
										$summary = drive_assure_dev_field( 'drive_assure_api_summary', $api->ID );
										if ( $summary ) {
											printf( '<span class="da-dev-card__desc">%s</span>', esc_html( $summary ) );
										}
										if ( $link ) {
											printf( '<span class="da-dev-card__more">%s %s</span>', esc_html__( 'API reference', 'drive-assure' ), drive_assure_dev_icon( 'arrow-right', 16 ) );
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
