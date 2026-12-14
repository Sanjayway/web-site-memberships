<?php
/**
 * Site header. The logo comes from Site Identity, the word beside it and both CTAs from
 * the Customizer, and the nav from the "Header - primary navigation" menu. Nothing here
 * is a literal.
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="wa-skip" href="#wa-main"><?php esc_html_e( 'Skip to content', 'wayadvantage' ); ?></a>
<?php
// On the home page with the Companies / Consumers toggle on, the primary menu is rendered
// in the hero bar under the toggle instead (template-parts/hero.php), so the header keeps
// only the logo, language switch and CTAs. The burger and its panel render on every page
// (WB-1207), so phones get the same menu on the home page too; CSS hides the hero bar's
// copy of the menu at the widths where the burger shows.
$wa_header_nav = has_nav_menu( 'primary' ) && ! wa_hero_toggle_on();
$wa_mobile_nav = has_nav_menu( 'primary' );
?>

<header class="wa-header">
	<div class="wa-header__inner">
		<a class="wa-lockup" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo wa_lockup(); ?></a>

		<?php if ( $wa_header_nav ) : ?>
			<nav class="wa-nav" aria-label="<?php esc_attr_e( 'Primary', 'wayadvantage' ); ?>">
				<?php
				wp_nav_menu( array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'wa-nav__list',
					'depth'          => 1,
					'fallback_cb'    => false,
				) );
				?>
			</nav>
		<?php endif; ?>

		<div class="wa-header__actions">
			<?php
			wa_language_switcher();

			$signin = wa_opt( 'wa_header_signin_label' );
			if ( $signin ) {
				printf(
					'<a class="wa-header__signin" href="%s">%s</a>',
					esc_url( wa_home_link( wa_opt( 'wa_header_signin_url', '#' ) ) ),
					esc_html( $signin )
				);
			}
			echo wa_cta( wa_opt( 'wa_header_cta_label' ), wa_opt( 'wa_header_cta_url' ), 'wa-btn wa-btn--aqua wa-btn--sm' );
			?>
			<?php if ( $wa_mobile_nav ) : ?>
			<button class="wa-burger" type="button" aria-expanded="false" aria-controls="wa-mobile-nav" aria-label="<?php esc_attr_e( 'Menu', 'wayadvantage' ); ?>" data-wa-burger>
				<span></span><span></span><span></span>
			</button>
			<?php endif; ?>
		</div>
	</div>

	<?php if ( $wa_mobile_nav ) : ?>
		<div class="wa-mobile-nav" id="wa-mobile-nav" hidden>
			<?php
			// Depth 2: a menu item's children (e.g. Blogs / Case studies under Resources)
			// show here as quick links. The desktop nav stays one level.
			wp_nav_menu( array(
				'theme_location' => 'primary',
				'container'      => false,
				'menu_class'     => 'wa-mobile-nav__list',
				'depth'          => 2,
				'fallback_cb'    => false,
			) );
			$signin = wa_opt( 'wa_header_signin_label' );
			if ( $signin ) {
				printf(
					'<a class="wa-mobile-nav__signin" href="%s">%s</a>',
					esc_url( wa_home_link( wa_opt( 'wa_header_signin_url', '#' ) ) ),
					esc_html( $signin )
				);
			}
			?>
		</div>
	<?php endif; ?>
</header>

<main id="wa-main">
