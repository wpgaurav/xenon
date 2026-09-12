<?php
/**
 * Title: Project: lead and facts
 * Slug: xenon/project-facts
 * Categories: xenon-project
 * Keywords: project, facts, client, details, summary
 * Viewport Width: 1400
 * Description: A lead paragraph on the project beside a table of facts: client, year, discipline, role, and location.
 *
 * @package Xenon
 * @since 0.1.0
 */

?>
<!-- wp:columns {"align":"wide","style":{"spacing":{"margin":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"blockGap":{"top":"var:preset|spacing|40","left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns alignwide" style="margin-top:var(--wp--preset--spacing--60);margin-bottom:var(--wp--preset--spacing--60)"><!-- wp:column {"width":"62%"} -->
<div class="wp-block-column" style="flex-basis:62%"><!-- wp:paragraph {"className":"is-style-lead"} -->
<p class="is-style-lead"><?php esc_html_e( 'Atelier Soma fired its first collection over one winter: twelve stoneware pieces in three glazes. We photographed every piece on the same travertine plinth, with one light moved by hand between frames, so each glaze reads the way it does in the hand.', 'xenon' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"38%"} -->
<div class="wp-block-column" style="flex-basis:38%"><!-- wp:table {"hasFixedLayout":false,"className":"is-style-spec"} -->
<figure class="wp-block-table is-style-spec"><table><tbody><tr><td><?php esc_html_e( 'Client', 'xenon' ); ?></td><td>Atelier Soma</td></tr><tr><td><?php esc_html_e( 'Year', 'xenon' ); ?></td><td>2026</td></tr><tr><td><?php esc_html_e( 'Discipline', 'xenon' ); ?></td><td><?php esc_html_e( 'Still life', 'xenon' ); ?></td></tr><tr><td><?php esc_html_e( 'Role', 'xenon' ); ?></td><td><?php esc_html_e( 'Photography', 'xenon' ); ?></td></tr><tr><td><?php esc_html_e( 'Location', 'xenon' ); ?></td><td><?php esc_html_e( 'Bergen, in the studio', 'xenon' ); ?></td></tr></tbody></table></figure>
<!-- /wp:table --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->
