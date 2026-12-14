<?php
/** Cookie notice + preferences modal. All copy and the category list are Customizer settings. */
if ( ! get_theme_mod( 'wa_cookie_notice_enabled', true ) ) {
	return;
}

$categories = json_decode( (string) get_theme_mod( 'wa_cookie_categories', '' ), true );
$categories = is_array( $categories ) ? $categories : array();
$notice     = wa_opt( 'wa_cookie_notice_text' );
?>
<div class="wa-cookiebar" data-wa-cookiebar hidden>
	<?php if ( $notice ) : ?>
		<p class="wa-cookiebar__text"><?php echo esc_html( $notice ); ?></p>
	<?php endif; ?>
	<div class="wa-cookiebar__actions">
		<?php
		$prefs   = wa_opt( 'wa_cookie_prefs_button_label' );
		$decline = wa_opt( 'wa_cookie_decline_label' );
		$accept  = wa_opt( 'wa_cookie_accept_label' );
		if ( $prefs ) {
			printf( '<button type="button" class="wa-btn wa-btn--ghost wa-btn--sm" data-wa-cookie-open>%s</button>', esc_html( $prefs ) );
		}
		if ( $decline ) {
			printf( '<button type="button" class="wa-btn wa-btn--red wa-btn--sm" data-wa-cookie-decline>%s</button>', esc_html( $decline ) );
		}
		if ( $accept ) {
			printf( '<button type="button" class="wa-btn wa-btn--red wa-btn--sm" data-wa-cookie-accept>%s</button>', esc_html( $accept ) );
		}
		?>
	</div>
</div>

<div class="wa-modal" data-wa-cookie-modal hidden>
	<div class="wa-modal__scrim" data-wa-cookie-close></div>
	<div class="wa-modal__panel" role="dialog" aria-modal="true" aria-label="<?php echo esc_attr( wa_opt( 'wa_cookie_modal_title', __( 'Preferences', 'wayadvantage' ) ) ); ?>">
		<header class="wa-modal__head">
			<h2><?php echo esc_html( wa_opt( 'wa_cookie_modal_title' ) ); ?></h2>
			<button type="button" class="wa-modal__close" data-wa-cookie-close aria-label="<?php esc_attr_e( 'Close', 'wayadvantage' ); ?>"><?php echo wa_icon( 'x', 20 ); ?></button>
		</header>
		<div class="wa-modal__body">
			<?php
			$modal_body = wa_opt( 'wa_cookie_modal_body' );
			if ( $modal_body ) {
				printf( '<p class="wa-modal__intro">%s</p>', esc_html( $modal_body ) );
			}
			$dns = wa_opt( 'wa_cookie_dns_label' );
			if ( $dns ) :
				?>
				<label class="wa-consent__dns">
					<input type="checkbox" data-wa-consent="do_not_sell">
					<span><?php echo esc_html( $dns ); ?></span>
				</label>
			<?php endif; ?>

			<?php foreach ( $categories as $category ) : ?>
				<div class="wa-consent__cat">
					<label class="wa-consent__row">
						<input
							type="checkbox"
							data-wa-consent="<?php echo esc_attr( $category['id'] ?? '' ); ?>"
							<?php echo ! empty( $category['locked'] ) ? 'checked disabled' : ''; ?>
						>
						<span class="wa-consent__label"><?php echo esc_html( $category['label'] ?? '' ); ?></span>
						<?php if ( ! empty( $category['count'] ) ) : ?>
							<span class="wa-consent__count"><?php echo esc_html( $category['count'] ); ?></span>
						<?php endif; ?>
					</label>
					<?php if ( ! empty( $category['desc'] ) ) : ?>
						<p class="wa-consent__desc"><?php echo esc_html( $category['desc'] ); ?></p>
					<?php endif; ?>
				</div>
			<?php endforeach; ?>
		</div>
		<footer class="wa-modal__foot">
			<?php
			if ( $decline ) {
				printf( '<button type="button" class="wa-btn wa-btn--red" data-wa-cookie-decline>%s</button>', esc_html( $decline ) );
			}
			if ( $accept ) {
				printf( '<button type="button" class="wa-btn wa-btn--red" data-wa-cookie-accept>%s</button>', esc_html( $accept ) );
			}
			?>
		</footer>
	</div>
</div>
