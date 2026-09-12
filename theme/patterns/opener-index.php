<?php
/**
 * Title: Opener: name and index
 * Slug: xenon/opener-index
 * Categories: xenon-openers
 * Keywords: hero, site title, name, disciplines, services, index, home
 * Viewport Width: 1400
 * Description: The site name and a status line beside a ruled list of disciplines, each one a link, with a way to get in touch below.
 *
 * @package Xenon
 * @since 0.1.0
 */

?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|50","left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"width":"50%"} -->
<div class="wp-block-column" style="flex-basis:50%"><!-- wp:site-title {"level":1,"isLink":false,"style":{"typography":{"letterSpacing":"-0.02em","lineHeight":"0.95","textTransform":"none"}},"fontSize":"xxx-large"} /-->

<!-- wp:paragraph {"className":"is-style-status"} -->
<p class="is-style-status"><?php esc_html_e( 'Booking from October', 'xenon' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"50%"} -->
<div class="wp-block-column" style="flex-basis:50%"><!-- wp:list {"className":"is-style-index","fontSize":"large"} -->
<ul class="wp-block-list is-style-index has-large-font-size"><!-- wp:list-item -->
<li><a href="#"><?php esc_html_e( 'Architecture and interiors', 'xenon' ); ?></a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="#"><?php esc_html_e( 'Still life and product', 'xenon' ); ?></a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="#"><?php esc_html_e( 'Food and hospitality', 'xenon' ); ?></a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="#"><?php esc_html_e( 'Portraits and editorial', 'xenon' ); ?></a></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-text"} -->
<div class="wp-block-button is-style-text"><a class="wp-block-button__link wp-element-button" href="#contact"><?php esc_html_e( 'Start a project', 'xenon' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
