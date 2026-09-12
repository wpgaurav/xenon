<?php
/**
 * Title: Project: image pair
 * Slug: xenon/project-image-pair
 * Categories: xenon-project
 * Keywords: project, images, pair, two photographs, captions
 * Viewport Width: 1400
 * Description: A landscape and a portrait photograph side by side, aligned along their bottom edge, each with a mono caption.
 *
 * @package Xenon
 * @since 0.1.0
 */

?>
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
