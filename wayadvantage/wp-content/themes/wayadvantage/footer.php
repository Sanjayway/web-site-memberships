<?php
/**
 * Site footer. Column headings are Customizer settings; every link is a menu item.
 */
$columns = array(
	array( 'location' => 'footer_business', 'title' => wa_opt( 'wa_footer_col1_title' ) ),
	array( 'location' => 'footer_platform', 'title' => wa_opt( 'wa_footer_col2_title' ) ),
	array( 'location' => 'footer_company',  'title' => wa_opt( 'wa_footer_col3_title' ) ),
);
?>
</main>

<footer class="wa-footer">
	<div class="wa-footer__top">
		<div class="wa-footer__brand">
			<a class="wa-lockup wa-lockup--footer" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo wa_lockup(); ?></a>
			<?php
			$blurb = wa_opt( 'wa_footer_blurb' );
			if ( $blurb ) {
				printf( '<p class="wa-footer__blurb">%s</p>', esc_html( $blurb ) );
			}
			?>
		</div>

		<?php foreach ( $columns as $column ) : ?>
			<?php if ( has_nav_menu( $column['location'] ) ) : ?>
				<div class="wa-footer__col">
					<?php if ( $column['title'] ) : ?>
						<div class="wa-footer__col-title"><?php echo esc_html( $column['title'] ); ?></div>
					<?php endif; ?>
					<?php
					wp_nav_menu( array(
						'theme_location' => $column['location'],
						'container'      => false,
						'menu_class'     => 'wa-footer__links',
						'depth'          => 1,
						'fallback_cb'    => false,
					) );
					?>
				</div>
			<?php endif; ?>
		<?php endforeach; ?>
	</div>

	<?php get_template_part( 'template-parts/footer-signup' ); ?>

	<div class="wa-footer__bottom">
		<?php
		$copyright = wa_opt( 'wa_footer_copyright' );
		if ( $copyright ) {
			printf( '<div class="wa-footer__copy">%s</div>', esc_html( $copyright ) );
		}
		?>
		<div class="wa-footer__legal">
			<?php
			if ( has_nav_menu( 'footer_legal' ) ) {
				wp_nav_menu( array(
					'theme_location' => 'footer_legal',
					'container'      => false,
					'menu_class'     => 'wa-footer__legal-links',
					'depth'          => 1,
					'fallback_cb'    => false,
				) );
			}
			$prefs = wa_opt( 'wa_cookie_prefs_label' );
			if ( $prefs && get_theme_mod( 'wa_cookie_notice_enabled', true ) ) {
				printf(
					'<button type="button" class="wa-footer__prefs" data-wa-cookie-open>%s</button>',
					esc_html( $prefs )
				);
			}
			?>
		</div>
	</div>
</footer>

<?php get_template_part( 'template-parts/cookie-notice' ); ?>
<?php wp_footer(); ?>
</body>
</html>
