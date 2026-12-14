<?php
/**
 * Home page. Every section is a template part reading dashboard content; this file only
 * decides the order sections appear in.
 */
get_header();

get_template_part( 'template-parts/hero' );

// Everything below the hero belongs to the Companies view; theme.js hides this wrapper
// when the hero toggle is switched to Consumers. Without the toggle it is never hidden.
echo '<div class="wa-companies-only" data-wa-companies-only>';
get_template_part( 'template-parts/proof' );
// With the toggle on, the partner logos sit inside the hero (reskin).
if ( ! wa_hero_toggle_on() ) {
	get_template_part( 'template-parts/marquee' );
}
get_template_part( 'template-parts/industries' );
get_template_part( 'template-parts/membership' );
get_template_part( 'template-parts/delivery' );
get_template_part( 'template-parts/consumer' );
get_template_part( 'template-parts/voices' );
// The press strip (template-parts/press.php) is not on the live site, so the reskin leaves it out too.
get_template_part( 'template-parts/contact' );
echo '</div>';

get_footer();
