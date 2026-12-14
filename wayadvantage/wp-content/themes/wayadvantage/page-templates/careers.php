<?php
/**
 * Template Name: Careers
 *
 * Open roles at Way Advantage (WB-1462). Each role is a "Job opening" item (dashboard) -
 * title, team, location, type, summary and full description - listed in its Order; the full
 * description opens under "Role details". "Apply" emails the page's careers address with the
 * role in the subject, unless the role has its own apply link. The intro, the "no open
 * roles" message and the bottom banner are this page's own fields.
 */
get_header();
$id    = get_the_ID();
$jobs  = wa_items( 'wa_job' );
$email = sanitize_email( (string) wa_field( 'wa_cr_email', $id ) );
?>
<section class="wa-careers-page">
	<div class="wa-careers-page__inner">
		<header class="wa-careers-page__head">
			<?php
			$eyebrow = wa_field( 'wa_cr_eyebrow', $id );
			if ( $eyebrow ) {
				printf( '<span class="wa-eyebrow">%s</span>', esc_html( $eyebrow ) );
			}
			$heading = wa_field( 'wa_cr_heading', $id, get_the_title() );
			if ( $heading ) {
				printf( '<h1 class="wa-careers-page__title">%s</h1>', esc_html( $heading ) );
			}
			$body = trim( (string) wa_field( 'wa_cr_body', $id ) );
			if ( '' !== $body ) {
				echo '<div class="wa-careers-page__body">';
				foreach ( preg_split( '/\R\s*\R/', $body ) as $paragraph ) {
					printf( '<p>%s</p>', esc_html( trim( $paragraph ) ) );
				}
				echo '</div>';
			}
			?>
		</header>

		<div class="wa-jobs">
			<?php
			$roles_heading = wa_field( 'wa_cr_roles_heading', $id );
			if ( $roles_heading ) {
				printf( '<h2 class="wa-jobs__title">%s</h2>', esc_html( $roles_heading ) );
			}
			?>
			<?php if ( $jobs ) : ?>
				<ul class="wa-jobs__list">
					<?php foreach ( $jobs as $job ) :
						$title = get_the_title( $job );
						$meta  = array_filter( array(
							wa_field( 'wa_job_team', $job->ID ),
							wa_field( 'wa_job_location', $job->ID ),
							wa_field( 'wa_job_type', $job->ID ),
						) );
						$apply = trim( (string) wa_field( 'wa_job_apply_url', $job->ID ) );
						if ( '' === $apply && $email ) {
							$apply = 'mailto:' . $email . '?subject=' . rawurlencode( 'Application: ' . $title );
						}
						$summary     = wa_field( 'wa_job_summary', $job->ID );
						$description = trim( (string) $job->post_content );
						?>
						<li class="wa-job">
							<div class="wa-job__head">
								<div>
									<h3 class="wa-job__title"><?php echo esc_html( $title ); ?></h3>
									<?php if ( $meta ) : ?>
										<p class="wa-job__meta"><?php echo esc_html( implode( ' · ', $meta ) ); ?></p>
									<?php endif; ?>
								</div>
								<?php echo $apply ? wa_cta( __( 'Apply', 'wayadvantage' ), $apply, 'wa-btn wa-btn--ink wa-job__apply' ) : ''; ?>
							</div>
							<?php if ( $summary ) : ?>
								<p class="wa-job__summary"><?php echo esc_html( $summary ); ?></p>
							<?php endif; ?>
							<?php if ( '' !== $description ) : ?>
								<details class="wa-job__details">
									<summary><?php esc_html_e( 'Role details', 'wayadvantage' ); ?></summary>
									<div class="wa-job__body wa-prose"><?php echo wpautop( wp_kses_post( $description ) ); ?></div>
								</details>
							<?php endif; ?>
						</li>
					<?php endforeach; ?>
				</ul>
			<?php else : ?>
				<p class="wa-jobs__empty">
					<?php
					echo esc_html( wa_field( 'wa_cr_empty', $id ) );
					if ( $email ) {
						printf( ' <a href="%s">%s</a>', esc_url( 'mailto:' . $email ), esc_html( $email ) );
					}
					?>
				</p>
			<?php endif; ?>
		</div>

		<?php
		$cta_title = wa_field( 'wa_cr_cta_title', $id );
		if ( $cta_title && $email ) :
			?>
			<div class="wa-careers-page__contact">
				<div>
					<strong><?php echo esc_html( $cta_title ); ?></strong>
					<?php
					$cta_body = wa_field( 'wa_cr_cta_body', $id );
					if ( $cta_body ) {
						printf( '<span>%s</span>', esc_html( $cta_body ) );
					}
					?>
				</div>
				<?php echo wa_cta( wa_field( 'wa_cr_cta_label', $id, $email ), 'mailto:' . $email, 'wa-btn wa-btn--aqua' ); ?>
			</div>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();
