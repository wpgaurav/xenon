<?php
/**
 * Title: Studio: about with portrait
 * Slug: xenon/about-portrait
 * Categories: xenon-studio
 * Keywords: about, studio, portrait, bio, facts
 * Viewport Width: 1400
 * Description: A portrait beside a short introduction to the studio, with the basics set as ruled mono rows.
 *
 * @package Xenon
 * @since 0.1.0
 */

?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:columns {"align":"wide","style":{"border":{"top":{"color":"var:preset|color|contrast-3","style":"solid","width":"1px"}},"spacing":{"padding":{"top":"var:preset|spacing|40"},"blockGap":{"top":"var:preset|spacing|50","left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns alignwide" style="border-top-color:var(--wp--preset--color--contrast-3);border-top-style:solid;border-top-width:1px;padding-top:var(--wp--preset--spacing--40)"><!-- wp:column {"width":"42%"} -->
<div class="wp-block-column" style="flex-basis:42%"><!-- wp:image {"aspectRatio":"4/5","scale":"cover","sizeSlug":"full","linkDestination":"none","className":"is-style-flash"} -->
<figure class="wp-block-image size-full is-style-flash"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/portrait-strobe.webp' ) ); ?>" alt="<?php esc_attr_e( 'Portrait of Mira Halden, a woman with short dark hair in a black turtleneck, lit by a single strobe', 'xenon' ); ?>" style="aspect-ratio:4/5;object-fit:cover"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"58%"} -->
<div class="wp-block-column" style="flex-basis:58%"><!-- wp:heading {"fontSize":"xx-large"} -->
<h2 class="wp-block-heading has-xx-large-font-size"><?php esc_html_e( 'Three people and a daylight room', 'xenon' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"contrast-2"} -->
<p class="has-contrast-2-color has-text-color"><?php esc_html_e( 'Studio Halden is Mira Halden, Tomas Berg, and Idris Kaya. We work from one room with north light, a paper backdrop, and space to build a set, and most commissions start or finish there.', 'xenon' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"textColor":"contrast-2"} -->
<p class="has-contrast-2-color has-text-color"><?php esc_html_e( 'Mira shoots every commission, Tomas produces it, and Idris finishes it. Nothing is handed to a junior, and nothing leaves the studio until all three of us would put our name to it.', 'xenon' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:table {"className":"is-style-spec"} -->
<figure class="wp-block-table is-style-spec"><table class="has-fixed-layout"><tbody><tr><td><?php esc_html_e( 'Based in', 'xenon' ); ?></td><td><?php esc_html_e( 'Bergen', 'xenon' ); ?></td></tr><tr><td><?php esc_html_e( 'Founded', 'xenon' ); ?></td><td>2016</td></tr><tr><td><?php esc_html_e( 'Team', 'xenon' ); ?></td><td><?php esc_html_e( 'Three, plus trusted freelancers', 'xenon' ); ?></td></tr><tr><td><?php esc_html_e( 'Travel', 'xenon' ); ?></td><td><?php esc_html_e( 'Across Europe, further on request', 'xenon' ); ?></td></tr></tbody></table></figure>
<!-- /wp:table --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
