<?php
/**
 * Title: Studio: recognition
 * Slug: xenon/recognition-list
 * Categories: xenon-studio
 * Keywords: awards, exhibitions, shows, prizes, recognition
 * Viewport Width: 1400
 * Description: Shows, prizes, and shortlists in a simple table with the year, what it was, and the project it was for.
 *
 * @package Xenon
 * @since 0.1.0
 */

?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:columns {"align":"wide","style":{"border":{"top":{"color":"var:preset|color|contrast-3","style":"solid","width":"1px"}},"spacing":{"padding":{"top":"var:preset|spacing|40"},"blockGap":{"top":"var:preset|spacing|40","left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns alignwide" style="border-top-color:var(--wp--preset--color--contrast-3);border-top-style:solid;border-top-width:1px;padding-top:var(--wp--preset--spacing--40)"><!-- wp:column {"width":"33.33%"} -->
<div class="wp-block-column" style="flex-basis:33.33%"><!-- wp:heading {"fontSize":"x-large"} -->
<h2 class="wp-block-heading has-x-large-font-size"><?php esc_html_e( 'Recognition', 'xenon' ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"66.66%"} -->
<div class="wp-block-column" style="flex-basis:66.66%"><!-- wp:table {"hasFixedLayout":false} -->
<figure class="wp-block-table"><table><thead><tr><th><?php esc_html_e( 'Year', 'xenon' ); ?></th><th><?php esc_html_e( 'Recognition', 'xenon' ); ?></th><th><?php esc_html_e( 'Project', 'xenon' ); ?></th></tr></thead><tbody><tr><td>2026</td><td><?php esc_html_e( 'Group show, Salt Hall', 'xenon' ); ?></td><td>Kiln Hours</td></tr><tr><td>2025</td><td><?php esc_html_e( 'Shortlist, Fernhill Architecture Prize', 'xenon' ); ?></td><td>The Turning Stair</td></tr><tr><td>2024</td><td><?php esc_html_e( 'Solo show, Five Rooms', 'xenon' ); ?></td><td>Makers of the Harbor</td></tr><tr><td>2023</td><td><?php esc_html_e( 'Commended, Kestrel Food Awards', 'xenon' ); ?></td><td>Fig Season</td></tr></tbody></table></figure>
<!-- /wp:table --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
