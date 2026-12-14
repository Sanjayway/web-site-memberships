<?php
/**
 * Template Name: About us
 *
 * Who Way Advantage is and the team behind it (WB-1461). Each person is a "Team" item
 * (dashboard) - name, job title, short bio, photo - listed in its Order; the intro, the team
 * heading and the bottom banner are this page's own fields. A person with no photo yet shows
 * their initials.
 */
get_header();
$id   = get_the_ID();
$team = wa_items( 'wa_team' );
?>
<section class="wa-about-page">
	<div class="wa-about-page__inner">
		<header class="wa-about-page__head">
			<?php
			$eyebrow = wa_field( 'wa_ab_eyebrow', $id );
			if ( $eyebrow ) {
				printf( '<span class="wa-eyebrow">%s</span>', esc_html( $eyebrow ) );
			}
			$heading = wa_field( 'wa_ab_heading', $id, get_the_title() );
			if ( $heading ) {
				printf( '<h1 class="wa-about-page__title">%s</h1>', esc_html( $heading ) );
			}
			$body = trim( (string) wa_field( 'wa_ab_body', $id ) );
			if ( '' !== $body ) {
				echo '<div class="wa-about-page__body">';
				foreach ( preg_split( '/\R\s*\R/', $body ) as $paragraph ) {
					printf( '<p>%s</p>', esc_html( trim( $paragraph ) ) );
				}
				echo '</div>';
			}
			?>
		</header>

		<?php if ( $team ) : ?>
			<div class="wa-team">
				<?php
				$team_heading = wa_field( 'wa_ab_team_heading', $id );
				$team_body    = wa_field( 'wa_ab_team_body', $id );
				if ( $team_heading || $team_body ) :
					?>
					<div class="wa-team__head">
						<?php
						if ( $team_heading ) {
							printf( '<h2 class="wa-team__title">%s</h2>', esc_html( $team_heading ) );
						}
						if ( $team_body ) {
							printf( '<p class="wa-team__body">%s</p>', esc_html( $team_body ) );
						}
						?>
					</div>
				<?php endif; ?>
				<ul class="wa-team__grid">
					<?php foreach ( $team as $person ) :
						$name = get_the_title( $person );
						$role = wa_field( 'wa_team_role', $person->ID );
						?>
						<li class="wa-team__card">
							<?php
							if ( has_post_thumbnail( $person ) ) {
								echo get_the_post_thumbnail( $person, 'medium_large', array(
									'class'   => 'wa-team__photo',
									'alt'     => $name,
									'loading' => 'lazy',
									'sizes'   => '(max-width: 620px) 50vw, 260px',
								) );
							} else {
								$initials = '';
								foreach ( array_slice( preg_split( '/\s+/', trim( $name ) ), 0, 2 ) as $word ) {
									// WordPress polyfills mb_substr() but not mb_strtoupper().
									$letter    = mb_substr( $word, 0, 1 );
									$initials .= function_exists( 'mb_strtoupper' ) ? mb_strtoupper( $letter ) : strtoupper( $letter );
								}
								printf( '<span class="wa-team__initials" aria-hidden="true">%s</span>', esc_html( $initials ) );
							}
							?>
							<h3 class="wa-team__name"><?php echo esc_html( $name ); ?></h3>
							<?php if ( $role ) : ?>
								<p class="wa-team__role"><?php echo esc_html( $role ); ?></p>
							<?php endif; ?>
							<?php
							$bio = trim( wp_strip_all_tags( $person->post_content ) );
							if ( '' !== $bio ) {
								printf( '<p class="wa-team__bio">%s</p>', esc_html( $bio ) );
							}
							?>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
		<?php endif; ?>

		<?php
		$cta_title = wa_field( 'wa_ab_cta_title', $id );
		if ( $cta_title ) :
			?>
			<div class="wa-about-page__contact">
				<div>
					<strong><?php echo esc_html( $cta_title ); ?></strong>
					<?php
					$cta_body = wa_field( 'wa_ab_cta_body', $id );
					if ( $cta_body ) {
						printf( '<span>%s</span>', esc_html( $cta_body ) );
					}
					?>
				</div>
				<?php echo wa_cta( wa_field( 'wa_ab_cta_label', $id ), wa_field( 'wa_ab_cta_url', $id ), 'wa-btn wa-btn--aqua' ); ?>
			</div>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();
