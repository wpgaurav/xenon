<?php
/**
 * Title: Project: full-bleed image
 * Slug: xenon/project-image-full
 * Categories: xenon-project
 * Keywords: project, image, full width, photograph, caption
 * Viewport Width: 1400
 * Description: One photograph running edge to edge at a wide crop, with a mono caption held inside the page margins.
 *
 * @package Xenon
 * @since 0.1.0
 */

?>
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
