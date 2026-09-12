<?php
/**
 * Title: Opener: name set large
 * Slug: xenon/opener-name
 * Categories: xenon-openers
 * Keywords: hero, site title, name, introduction, home
 * Viewport Width: 1400
 * Description: The site name set across the full width, with a short statement, the disciplines, and a booking line with a link to get in touch.
 *
 * @package Xenon
 * @since 0.1.0
 */

?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|70"},"blockGap":"var:preset|spacing|60"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:site-title {"level":1,"isLink":false,"align":"wide","className":"is-style-display","style":{"typography":{"fontSize":"clamp(3.5rem, 16.4vw, 15rem)","letterSpacing":"-0.03em","lineHeight":"0.82","textTransform":"none"}}} /-->

<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|50"}}}} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"width":"50%"} -->
<div class="wp-block-column" style="flex-basis:50%"><!-- wp:paragraph {"style":{"typography":{"lineHeight":"1.32"}},"fontSize":"lead"} -->
<p class="has-lead-font-size" style="line-height:1.32"><?php esc_html_e( 'We photograph buildings, objects, and food for the people who make them. A small studio, with commissions anywhere a van can reach.', 'xenon' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"20%"} -->
<div class="wp-block-column" style="flex-basis:20%"><!-- wp:paragraph {"className":"is-style-meta"} -->
<p class="is-style-meta"><?php esc_html_e( 'Architecture', 'xenon' ); ?><br><?php esc_html_e( 'Still life', 'xenon' ); ?><br><?php esc_html_e( 'Food', 'xenon' ); ?><br><?php esc_html_e( 'Portraits', 'xenon' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"30%"} -->
<div class="wp-block-column" style="flex-basis:30%"><!-- wp:paragraph {"className":"is-style-status"} -->
<p class="is-style-status"><?php esc_html_e( 'Booking from October', 'xenon' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-text"} -->
<div class="wp-block-button is-style-text"><a class="wp-block-button__link wp-element-button" href="#contact"><?php esc_html_e( 'Start a project', 'xenon' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
