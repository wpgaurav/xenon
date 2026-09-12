<?php
/**
 * Title: Project: offset images
 * Slug: xenon/project-image-offset
 * Categories: xenon-project
 * Keywords: project, images, offset, asymmetric, caption
 * Viewport Width: 1400
 * Description: A large photograph beside a smaller one set lower on the right, with a caption and a short note under the smaller image.
 *
 * @package Xenon
 * @since 0.1.0
 */

?>
<!-- wp:columns {"align":"wide","style":{"spacing":{"margin":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"blockGap":{"top":"var:preset|spacing|50","left":"var:preset|spacing|50"}}}} -->
<div class="wp-block-columns alignwide" style="margin-top:var(--wp--preset--spacing--60);margin-bottom:var(--wp--preset--spacing--60)"><!-- wp:column {"width":"66.66%"} -->
<div class="wp-block-column" style="flex-basis:66.66%"><!-- wp:image {"aspectRatio":"3/2","scale":"cover","sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/architecture-house.webp' ) ); ?>" alt="<?php esc_attr_e( 'A low concrete house set into a grassy slope', 'xenon' ); ?>" style="aspect-ratio:3/2;object-fit:cover"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"33.33%","style":{"spacing":{"padding":{"top":"var:preset|spacing|70"}}}} -->
<div class="wp-block-column" style="padding-top:var(--wp--preset--spacing--70);flex-basis:33.33%"><!-- wp:image {"aspectRatio":"4/5","scale":"cover","sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/interior-chair.webp' ) ); ?>" alt="<?php esc_attr_e( 'An oak chair in a slice of sunlight against a plaster wall', 'xenon' ); ?>" style="aspect-ratio:4/5;object-fit:cover"/><figcaption class="wp-element-caption"><?php esc_html_e( 'The living room, at four in the afternoon.', 'xenon' ); ?></figcaption></figure>
<!-- /wp:image -->

<!-- wp:paragraph {"textColor":"contrast-2"} -->
<p class="has-contrast-2-color has-text-color"><?php esc_html_e( "We shot the house from the field first and came inside when the sun came round. The chair was already there. We only moved it a hand's width into the light.", 'xenon' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->
