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
get_template_part( 'template-parts/marquee' );
get_template_part( 'template-parts/industries' );
get_template_part( 'template-parts/membership' );
get_template_part( 'template-parts/delivery' );
get_template_part( 'template-parts/consumer' );
get_template_part( 'template-parts/voices' );
get_template_part( 'template-parts/press' );
get_template_part( 'template-parts/contact' );
echo '</div>';

get_footer();
