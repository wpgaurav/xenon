<?php
/**
 * Title: Project: three portraits
 * Slug: xenon/project-image-trio
 * Categories: xenon-project
 * Keywords: project, images, three, portrait crops, captions
 * Viewport Width: 1400
 * Description: Three upright photographs in a row, cropped to the same shape, each with a mono caption.
 *
 * @package Xenon
 * @since 0.1.0
 */

?>
<!-- wp:columns {"align":"wide","style":{"spacing":{"margin":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"blockGap":{"top":"var:preset|spacing|50","left":"var:preset|spacing|40"}}}} -->
<div class="wp-block-columns alignwide" style="margin-top:var(--wp--preset--spacing--60);margin-bottom:var(--wp--preset--spacing--60)"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:image {"aspectRatio":"4/5","scale":"cover","sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/architecture-stair.webp' ) ); ?>" alt="<?php esc_attr_e( 'A concrete spiral stair seen from below', 'xenon' ); ?>" style="aspect-ratio:4/5;object-fit:cover"/><figcaption class="wp-element-caption"><?php esc_html_e( 'The stair core, looking up from the bottom step.', 'xenon' ); ?></figcaption></figure>
<!-- /wp:image --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:image {"aspectRatio":"4/5","scale":"cover","sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/fashion-silk.webp' ) ); ?>" alt="<?php esc_attr_e( 'Burnt orange silk frozen in the air against black', 'xenon' ); ?>" style="aspect-ratio:4/5;object-fit:cover"/><figcaption class="wp-element-caption"><?php esc_html_e( 'Silk, thrown by hand and caught on the third try.', 'xenon' ); ?></figcaption></figure>
<!-- /wp:image --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:image {"aspectRatio":"4/5","scale":"cover","sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/portrait-paper.webp' ) ); ?>" alt="<?php esc_attr_e( 'Portrait of a young man with curly hair in a denim jacket against pale paper', 'xenon' ); ?>" style="aspect-ratio:4/5;object-fit:cover"/><figcaption class="wp-element-caption"><?php esc_html_e( 'Idris, between setups.', 'xenon' ); ?></figcaption></figure>
<!-- /wp:image --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->
