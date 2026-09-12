<?php
/**
 * Title: Post layout: journal entry
 * Slug: xenon/post-journal-entry
 * Categories: xenon-starter
 * Keywords: journal, blog, notes, shoot, starter
 * Viewport Width: 1400
 * Post Types: post
 * Block Types: core/post-content
 * Description: A journal entry about one shoot to start from: a lead, a heading, a few paragraphs, a wide photograph with a caption, a short list, and a closing line.
 *
 * @package Xenon
 * @since 0.1.0
 */

?>
<!-- wp:paragraph {"className":"is-style-lead"} -->
<p class="is-style-lead"><?php esc_html_e( 'We shot Fig Season for Oria Kitchen over two mornings at the end of August, when the figs were ripe enough to split if you looked at them the wrong way.', 'xenon' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Cut on set, never ahead', 'xenon' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'A halved fig looks its best for about ten minutes. After that the cut face dulls and the seeds lose their shine, so nothing was cut until the camera was ready. Tomas kept a crate of whole fruit on a cool shelf by the door and handed them over two at a time.', 'xenon' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( "Mira lit the slate with one strobe through a grid, low and from the left, with black card on the right to hold the shadows. The bread, the honey, and the knife all came from Oria's own kitchen, which is why they look used.", 'xenon' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:image {"aspectRatio":"3/2","scale":"cover","sizeSlug":"full","linkDestination":"none","align":"wide","style":{"spacing":{"margin":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50"}}}} -->
<figure class="wp-block-image alignwide size-full" style="margin-top:var(--wp--preset--spacing--50);margin-bottom:var(--wp--preset--spacing--50)"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/food-figs.webp' ) ); ?>" alt="<?php esc_attr_e( 'Halved figs, honey, and bread on dark slate', 'xenon' ); ?>" style="aspect-ratio:3/2;object-fit:cover"/><figcaption class="wp-element-caption"><?php esc_html_e( 'Halved figs, honey, and bread on slate. One light from the left, black card on the right.', 'xenon' ); ?></figcaption></figure>
<!-- /wp:image -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Three things we are keeping from those two mornings:', 'xenon' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item -->
<li><?php esc_html_e( 'Cut every fig on set, and only when the camera is ready.', 'xenon' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Move the one light before reaching for a second.', 'xenon' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Buy twice the fruit the shot list needs.', 'xenon' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'The menu goes to print in October. The figs, as far as we know, were all eaten by the crew before lunch.', 'xenon' ); ?></p>
<!-- /wp:paragraph -->
