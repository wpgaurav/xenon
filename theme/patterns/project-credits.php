<?php
/**
 * Title: Project: credits
 * Slug: xenon/project-credits
 * Categories: xenon-project
 * Keywords: project, credits, team, roles, collaborators
 * Viewport Width: 1400
 * Description: A heading beside a ruled table of who did what on the project.
 *
 * @package Xenon
 * @since 0.1.0
 */

?>
<!-- wp:columns {"align":"wide","style":{"spacing":{"margin":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"blockGap":{"top":"var:preset|spacing|40","left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns alignwide" style="margin-top:var(--wp--preset--spacing--60);margin-bottom:var(--wp--preset--spacing--60)"><!-- wp:column {"width":"33.33%"} -->
<div class="wp-block-column" style="flex-basis:33.33%"><!-- wp:heading {"fontSize":"x-large"} -->
<h2 class="wp-block-heading has-x-large-font-size"><?php esc_html_e( 'Credits', 'xenon' ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"66.66%"} -->
<div class="wp-block-column" style="flex-basis:66.66%"><!-- wp:table {"hasFixedLayout":false,"className":"is-style-spec"} -->
<figure class="wp-block-table is-style-spec"><table><tbody><tr><td><?php esc_html_e( 'Photography', 'xenon' ); ?></td><td>Mira Halden</td></tr><tr><td><?php esc_html_e( 'Production', 'xenon' ); ?></td><td>Tomas Berg</td></tr><tr><td><?php esc_html_e( 'Retouching', 'xenon' ); ?></td><td>Idris Kaya</td></tr><tr><td><?php esc_html_e( 'Ceramics', 'xenon' ); ?></td><td>Atelier Soma</td></tr><tr><td><?php esc_html_e( 'Printing', 'xenon' ); ?></td><td>Northfield Press</td></tr></tbody></table></figure>
<!-- /wp:table --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->
