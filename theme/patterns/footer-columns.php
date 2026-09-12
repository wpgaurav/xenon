<?php
/**
 * Title: Footer, columns
 * Slug: xenon/footer-columns
 * Categories: footer, xenon-footers
 * Block Types: core/template-part/footer
 * Description: Four columns for the studio, the work, contact details, and elsewhere, over a copyright line.
 * Viewport Width: 1400
 *
 * @package Xenon
 * @since 0.1.0
 */

?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|60"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--40)"><!-- wp:columns {"align":"wide","style":{"border":{"top":{"color":"var:preset|color|contrast-3","style":"solid","width":"1px"}},"spacing":{"padding":{"top":"var:preset|spacing|40"},"blockGap":{"left":"var:preset|spacing|50"}}}} -->
<div class="wp-block-columns alignwide" style="border-top-color:var(--wp--preset--color--contrast-3);border-top-style:solid;border-top-width:1px;padding-top:var(--wp--preset--spacing--40)"><!-- wp:column {"width":"40%"} -->
<div class="wp-block-column" style="flex-basis:40%"><!-- wp:site-title {"level":0,"fontSize":"x-large"} /-->

<!-- wp:site-tagline /--></div>
<!-- /wp:column -->

<!-- wp:column {"width":"20%"} -->
<div class="wp-block-column" style="flex-basis:20%"><!-- wp:heading {"level":2,"fontSize":"small","fontFamily":"fragment-mono"} -->
<h2 class="wp-block-heading has-fragment-mono-font-family has-small-font-size"><?php esc_html_e( 'Studio', 'xenon' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:list {"className":"is-style-plain","style":{"spacing":{"padding":{"left":"0"}}}} -->
<ul style="padding-left:0" class="wp-block-list is-style-plain"><!-- wp:list-item -->
<li><a href="#"><?php esc_html_e( 'Work', 'xenon' ); ?></a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="#"><?php esc_html_e( 'About', 'xenon' ); ?></a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="#"><?php esc_html_e( 'Journal', 'xenon' ); ?></a></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"20%"} -->
<div class="wp-block-column" style="flex-basis:20%"><!-- wp:heading {"level":2,"fontSize":"small","fontFamily":"fragment-mono"} -->
<h2 class="wp-block-heading has-fragment-mono-font-family has-small-font-size"><?php esc_html_e( 'Contact', 'xenon' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><a href="mailto:hello@example.com">hello@example.com</a><br><?php esc_html_e( 'Studio visits by appointment', 'xenon' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"20%"} -->
<div class="wp-block-column" style="flex-basis:20%"><!-- wp:heading {"level":2,"fontSize":"small","fontFamily":"fragment-mono"} -->
<h2 class="wp-block-heading has-fragment-mono-font-family has-small-font-size"><?php esc_html_e( 'Elsewhere', 'xenon' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:list {"className":"is-style-plain","style":{"spacing":{"padding":{"left":"0"}}}} -->
<ul style="padding-left:0" class="wp-block-list is-style-plain"><!-- wp:list-item -->
<li><a href="https://www.instagram.com/">Instagram</a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="https://www.are.na/">Are.na</a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="https://vimeo.com/">Vimeo</a></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:group {"align":"wide","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide"><!-- wp:paragraph {"className":"is-style-meta"} -->
<p class="is-style-meta"><?php echo esc_html( sprintf( /* translators: 1: current year, 2: site name. */ __( '© %1$s %2$s', 'xenon' ), gmdate( 'Y' ), get_bloginfo( 'name' ) ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-meta"} -->
<p class="is-style-meta"><a href="#"><?php esc_html_e( 'Back to top ↑', 'xenon' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
