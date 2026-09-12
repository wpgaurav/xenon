<?php
/**
 * Title: Post layout: photo story
 * Slug: xenon/post-photo-story
 * Categories: xenon-starter
 * Keywords: photo story, photographs, sequence, essay, starter
 * Viewport Width: 1400
 * Post Types: post
 * Block Types: core/post-content
 * Description: A short introduction, then photographs that alternate between wide and full bleed, with captions and a few lines of text between them.
 *
 * @package Xenon
 * @since 0.1.0
 */

?>
<!-- wp:paragraph {"className":"is-style-lead"} -->
<p class="is-style-lead"><?php esc_html_e( 'Vesper Arkitekter gave us one day at Low House, from first light to the last. These are the frames in the order we made them.', 'xenon' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:image {"aspectRatio":"3/2","scale":"cover","sizeSlug":"full","linkDestination":"none","align":"wide","style":{"spacing":{"margin":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}}} -->
<figure class="wp-block-image alignwide size-full" style="margin-top:var(--wp--preset--spacing--60);margin-bottom:var(--wp--preset--spacing--60)"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/architecture-house.webp' ) ); ?>" alt="<?php esc_attr_e( 'A low concrete house set into a grassy slope', 'xenon' ); ?>" style="aspect-ratio:3/2;object-fit:cover"/><figcaption class="wp-element-caption"><?php esc_html_e( 'Morning, from the lower field, before the sun cleared the ridge.', 'xenon' ); ?></figcaption></figure>
<!-- /wp:image -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'We started outside because the light would stay soft for about an hour. Tomas held a reflector on the far corner. Everything else is the sky doing its job.', 'xenon' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"align":"full","style":{"spacing":{"margin":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"blockGap":"var:preset|spacing|20"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="margin-top:var(--wp--preset--spacing--60);margin-bottom:var(--wp--preset--spacing--60)"><!-- wp:image {"aspectRatio":"16/9","scale":"cover","sizeSlug":"full","linkDestination":"none","align":"full"} -->
<figure class="wp-block-image alignfull size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/interior-chair.webp' ) ); ?>" alt="<?php esc_attr_e( 'An oak chair in a slice of sunlight against a plaster wall', 'xenon' ); ?>" style="aspect-ratio:16/9;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:group {"align":"wide","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide"><!-- wp:paragraph {"className":"is-style-meta"} -->
<p class="is-style-meta"><?php esc_html_e( 'Afternoon. The sun reaches the oak chair for about forty minutes.', 'xenon' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:paragraph -->
<p><?php esc_html_e( "Inside, we waited. The architects had placed one chair where the afternoon lands, and we moved it a hand's width toward the wall so the shadow would fall on plaster instead of floor.", 'xenon' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:image {"aspectRatio":"3/2","scale":"cover","sizeSlug":"full","linkDestination":"none","align":"wide","style":{"spacing":{"margin":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}}} -->
<figure class="wp-block-image alignwide size-full" style="margin-top:var(--wp--preset--spacing--60);margin-bottom:var(--wp--preset--spacing--60)"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/architecture-stair.webp' ) ); ?>" alt="<?php esc_attr_e( 'A concrete spiral stair seen from below', 'xenon' ); ?>" style="aspect-ratio:3/2;object-fit:cover"/><figcaption class="wp-element-caption"><?php esc_html_e( 'The stair to the roof, from the bottom step.', 'xenon' ); ?></figcaption></figure>
<!-- /wp:image -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'The last hour belonged to the roof. We carried one tripod up and left everything else in the van.', 'xenon' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"align":"full","style":{"spacing":{"margin":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"blockGap":"var:preset|spacing|20"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="margin-top:var(--wp--preset--spacing--60);margin-bottom:var(--wp--preset--spacing--60)"><!-- wp:image {"aspectRatio":"16/9","scale":"cover","sizeSlug":"full","linkDestination":"none","align":"full"} -->
<figure class="wp-block-image alignfull size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/landscape-coast.webp' ) ); ?>" alt="<?php esc_attr_e( 'Basalt rocks and a misty sea at blue hour', 'xenon' ); ?>" style="aspect-ratio:16/9;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:group {"align":"wide","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide"><!-- wp:paragraph {"className":"is-style-meta"} -->
<p class="is-style-meta"><?php esc_html_e( 'Blue hour from the roof terrace, the last frame of the day.', 'xenon' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
