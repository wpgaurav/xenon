<?php
/**
 * Title: Project: gallery
 * Slug: xenon/project-gallery
 * Categories: xenon-project
 * Keywords: project, gallery, grid, photographs, contact sheet
 * Viewport Width: 1400
 * Description: Six photographs in a cropped three column gallery with one caption underneath.
 *
 * @package Xenon
 * @since 0.1.0
 */

?>
<!-- wp:gallery {"columns":3,"linkTo":"none","align":"wide","style":{"spacing":{"margin":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"blockGap":{"top":"var:preset|spacing|30","left":"var:preset|spacing|30"}}}} -->
<figure class="wp-block-gallery alignwide has-nested-images columns-3 is-cropped" style="margin-top:var(--wp--preset--spacing--60);margin-bottom:var(--wp--preset--spacing--60)"><!-- wp:image {"sizeSlug":"large","linkDestination":"none"} -->
<figure class="wp-block-image size-large"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/still-ceramics.webp' ) ); ?>" alt="<?php esc_attr_e( 'Three ceramic vessels on a travertine plinth against a dark wall', 'xenon' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug":"large","linkDestination":"none"} -->
<figure class="wp-block-image size-large"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/studio-backdrop.webp' ) ); ?>" alt="<?php esc_attr_e( 'An empty studio with a paper backdrop and a softbox', 'xenon' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug":"large","linkDestination":"none"} -->
<figure class="wp-block-image size-large"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/glass-prism.webp' ) ); ?>" alt="<?php esc_attr_e( 'A glass prism splitting white light into a spectrum', 'xenon' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug":"large","linkDestination":"none"} -->
<figure class="wp-block-image size-large"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/interior-chair.webp' ) ); ?>" alt="<?php esc_attr_e( 'An oak chair in a slice of sunlight against a plaster wall', 'xenon' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug":"large","linkDestination":"none"} -->
<figure class="wp-block-image size-large"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/food-figs.webp' ) ); ?>" alt="<?php esc_attr_e( 'Halved figs, honey, and bread on dark slate', 'xenon' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug":"large","linkDestination":"none"} -->
<figure class="wp-block-image size-large"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/hands-clay.webp' ) ); ?>" alt="<?php esc_attr_e( "Hands shaping a clay bowl on a potter's wheel", 'xenon' ); ?>"/></figure>
<!-- /wp:image --><figcaption class="blocks-gallery-caption wp-element-caption"><?php esc_html_e( 'The rest of the week in the studio, one frame from each set.', 'xenon' ); ?></figcaption></figure>
<!-- /wp:gallery -->
