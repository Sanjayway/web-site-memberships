<?php
/**
 * Site footer (reskin, Dec 2026). Top: the email sign-up row. Then the tagline, logo and
 * blurb beside three link columns, and the copyright and legal links below. Headings and
 * copy are Customizer settings (Appearance > Customize > Footer); every link is a menu item.
 */
$columns = array(
	array( 'location' => 'footer_business', 'title' => wa_opt( 'wa_footer_col1_title' ) ),
	array( 'location' => 'footer_platform', 'title' => wa_opt( 'wa_footer_col2_title' ) ),
	array( 'location' => 'footer_company',  'title' => wa_opt( 'wa_footer_col3_title' ) ),
);
$tagline = wa_opt( 'wa_footer_tagline', wa_signup_default( 'wa_footer_tagline' ) );
?>
</main>

<footer class="wft">
	<div class="wft-main">
		<div class="wft-inner">
			<?php get_template_part( 'template-parts/footer-signup' ); ?>

			<div class="wft-top">
				<div class="wft-brand">
					<?php
					if ( $tagline ) {
						// One line per line in the setting, as the design breaks it.
						printf( '<p class="wft-title">%s</p>', nl2br( esc_html( $tagline ), false ) );
					}
					?>
					<div class="wft-about">
						<a class="wa-lockup wa-lockup--footer wft-lockup" href="<?php echo esc_url( wa_home_link( home_url( '/' ) ) ); ?>"><?php echo wa_lockup(); ?></a>
						<?php
						$blurb = wa_opt( 'wa_footer_blurb' );
						if ( $blurb ) {
							printf( '<p class="wft-blurb">%s</p>', esc_html( $blurb ) );
						}
						?>
					</div>
				</div>

				<div class="wft-cols">
					<?php foreach ( $columns as $column ) : ?>
						<?php if ( has_nav_menu( $column['location'] ) ) : ?>
							<nav class="wft-col" aria-label="<?php echo esc_attr( $column['title'] ? $column['title'] : $column['location'] ); ?>">
								<?php if ( $column['title'] ) : ?>
									<h3 class="wft-col-title"><?php echo esc_html( $column['title'] ); ?></h3>
								<?php endif; ?>
								<?php
								wp_nav_menu( array(
									'theme_location' => $column['location'],
									'container'      => false,
									'menu_class'     => 'wft-links',
									'depth'          => 1,
									'fallback_cb'    => false,
								) );
								?>
							</nav>
						<?php endif; ?>
					<?php endforeach; ?>
				</div>
			</div>
		</div>
	</div>

	<div class="wft-bar">
		<div class="wft-inner wft-bar-inner">
			<?php
			$copyright = wa_opt( 'wa_footer_copyright' );
			if ( $copyright ) {
				printf( '<p class="wft-copy">%s</p>', esc_html( $copyright ) );
			}
			?>
			<nav class="wft-legal" aria-label="<?php esc_attr_e( 'Legal', 'wayadvantage' ); ?>">
				<?php
				if ( has_nav_menu( 'footer_legal' ) ) {
					wp_nav_menu( array(
						'theme_location' => 'footer_legal',
						'container'      => false,
						'menu_class'     => 'wft-legal-links',
						'depth'          => 1,
						'fallback_cb'    => false,
					) );
				}
				$prefs = wa_opt( 'wa_cookie_prefs_label' );
				if ( $prefs && get_theme_mod( 'wa_cookie_notice_enabled', true ) ) {
					printf(
						'<button type="button" class="wft-prefs" data-wa-cookie-open>%s</button>',
						esc_html( $prefs )
					);
				}
				?>
			</nav>
		</div>
	</div>

	<?php // Decorative teal glow from the design: a flipped, blurred shape. ?>
	<svg class="wft-glow" width="883" height="399.5" viewBox="0 0 883 399.5" aria-hidden="true" focusable="false"><path d="M441.35 399.5C441.35 264.78 515.42 0 883 0L0 0C337.77 0 441.35 264.47 441.35 399.5Z" fill="#16e3c1"/></svg>
</footer>

<?php get_template_part( 'template-parts/cookie-notice' ); ?>
<?php wp_footer(); ?>
</body>
</html>
