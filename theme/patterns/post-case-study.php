<?php
/**
 * Title: Post layout: case study
 * Slug: xenon/post-case-study
 * Categories: xenon-starter
 * Keywords: case study, project, brief, credits, starter
 * Viewport Width: 1400
 * Post Types: post
 * Block Types: core/post-content
 * Description: A full project write-up to start from: the brief and approach, facts, a full-bleed photograph, an image pair, a client quote, and credits.
 *
 * @package Xenon
 * @since 0.1.0
 */

?>
<!-- wp:group {"align":"wide","style":{"spacing":{"margin":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"blockGap":"var:preset|spacing|50"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide" style="margin-top:var(--wp--preset--spacing--60);margin-bottom:var(--wp--preset--spacing--60)"><!-- wp:columns {"style":{"spacing":{"blockGap":{"top":"var:preset|spacing|30","left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns"><!-- wp:column {"width":"33.33%"} -->
<div class="wp-block-column" style="flex-basis:33.33%"><!-- wp:heading {"fontSize":"x-large"} -->
<h2 class="wp-block-heading has-x-large-font-size"><?php esc_html_e( 'The brief', 'xenon' ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"66.66%"} -->
<div class="wp-block-column" style="flex-basis:66.66%"><!-- wp:paragraph {"textColor":"contrast-2","fontSize":"large"} -->
<p class="has-contrast-2-color has-text-color has-large-font-size"><?php esc_html_e( 'Atelier Soma wanted pictures made the way the work is made: few tools, patient light, and nothing added in post that was not there on the day. The same frames had to carry a printed catalog, the shop, and the showroom wall.', 'xenon' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:columns {"style":{"border":{"top":{"color":"var:preset|color|contrast-3","style":"solid","width":"1px"}},"spacing":{"padding":{"top":"var:preset|spacing|50"},"blockGap":{"top":"var:preset|spacing|30","left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns" style="border-top-color:var(--wp--preset--color--contrast-3);border-top-style:solid;border-top-width:1px;padding-top:var(--wp--preset--spacing--50)"><!-- wp:column {"width":"33.33%"} -->
<div class="wp-block-column" style="flex-basis:33.33%"><!-- wp:heading {"fontSize":"x-large"} -->
<h2 class="wp-block-heading has-x-large-font-size"><?php esc_html_e( 'What we did', 'xenon' ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"66.66%"} -->
<div class="wp-block-column" style="flex-basis:66.66%"><!-- wp:paragraph {"textColor":"contrast-2","fontSize":"large"} -->
<p class="has-contrast-2-color has-text-color has-large-font-size"><?php esc_html_e( 'We scouted the kiln room at the hour we would shoot, then built one set in the studio and moved the pieces instead of the light. A first edit went to Soma within the week, and retouching stopped at dust and the odd cable.', 'xenon' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:columns {"align":"wide","style":{"spacing":{"margin":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"blockGap":{"top":"var:preset|spacing|40","left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns alignwide" style="margin-top:var(--wp--preset--spacing--60);margin-bottom:var(--wp--preset--spacing--60)"><!-- wp:column {"width":"62%"} -->
<div class="wp-block-column" style="flex-basis:62%"><!-- wp:paragraph {"className":"is-style-lead"} -->
<p class="is-style-lead"><?php esc_html_e( 'The result is one set seen twelve ways. Every piece sits on the same plinth in the same light, so the catalog reads like a slow walk around a single room.', 'xenon' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"38%"} -->
<div class="wp-block-column" style="flex-basis:38%"><!-- wp:table {"hasFixedLayout":false,"className":"is-style-spec"} -->
<figure class="wp-block-table is-style-spec"><table><tbody><tr><td><?php esc_html_e( 'Client', 'xenon' ); ?></td><td>Atelier Soma</td></tr><tr><td><?php esc_html_e( 'Year', 'xenon' ); ?></td><td>2026</td></tr><tr><td><?php esc_html_e( 'Discipline', 'xenon' ); ?></td><td><?php esc_html_e( 'Still life', 'xenon' ); ?></td></tr><tr><td><?php esc_html_e( 'Role', 'xenon' ); ?></td><td><?php esc_html_e( 'Photography', 'xenon' ); ?></td></tr><tr><td><?php esc_html_e( 'Location', 'xenon' ); ?></td><td><?php esc_html_e( 'Bergen, in the studio', 'xenon' ); ?></td></tr></tbody></table></figure>
<!-- /wp:table --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:group {"align":"full","style":{"spacing":{"margin":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"blockGap":"var:preset|spacing|20"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="margin-top:var(--wp--preset--spacing--60);margin-bottom:var(--wp--preset--spacing--60)"><!-- wp:image {"aspectRatio":"16/9","scale":"cover","sizeSlug":"full","linkDestination":"none","align":"full"} -->
<figure class="wp-block-image alignfull size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/still-ceramics.webp' ) ); ?>" alt="<?php esc_attr_e( 'Three ceramic vessels on a travertine plinth against a dark wall', 'xenon' ); ?>" style="aspect-ratio:16/9;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:group {"align":"wide","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide"><!-- wp:paragraph {"className":"is-style-meta"} -->
<p class="is-style-meta"><?php esc_html_e( 'The first three pieces out of the kiln, on the travertine plinth. One light, from the left.', 'xenon' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:columns {"verticalAlignment":"bottom","align":"wide","style":{"spacing":{"margin":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"blockGap":{"top":"var:preset|spacing|50","left":"var:preset|spacing|50"}}}} -->
<div class="wp-block-columns alignwide are-vertically-aligned-bottom" style="margin-top:var(--wp--preset--spacing--60);margin-bottom:var(--wp--preset--spacing--60)"><!-- wp:column {"verticalAlignment":"bottom","width":"58%"} -->
<div class="wp-block-column is-vertically-aligned-bottom" style="flex-basis:58%"><!-- wp:image {"aspectRatio":"3/2","scale":"cover","sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/hands-clay.webp' ) ); ?>" alt="<?php esc_attr_e( "Hands shaping a clay bowl on a potter's wheel", 'xenon' ); ?>" style="aspect-ratio:3/2;object-fit:cover"/><figcaption class="wp-element-caption"><?php esc_html_e( 'The last bowl of the collection, on the wheel.', 'xenon' ); ?></figcaption></figure>
<!-- /wp:image --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"bottom","width":"42%"} -->
<div class="wp-block-column is-vertically-aligned-bottom" style="flex-basis:42%"><!-- wp:image {"aspectRatio":"2/3","scale":"cover","sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/plant-bottle.webp' ) ); ?>" alt="<?php esc_attr_e( 'A dried grass stem in a glass bottle casting a long shadow on a pale wall', 'xenon' ); ?>" style="aspect-ratio:2/3;object-fit:cover"/><figcaption class="wp-element-caption"><?php esc_html_e( 'A stem from the kiln yard, our only prop.', 'xenon' ); ?></figcaption></figure>
<!-- /wp:image --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:pullquote {"align":"wide"} -->
<figure class="wp-block-pullquote alignwide"><blockquote><p><?php esc_html_e( 'Mira photographed the pieces the way we see them at the wheel: slowly, and in one light.', 'xenon' ); ?></p><cite><?php esc_html_e( 'Founder, Atelier Soma', 'xenon' ); ?></cite></blockquote></figure>
<!-- /wp:pullquote -->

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
