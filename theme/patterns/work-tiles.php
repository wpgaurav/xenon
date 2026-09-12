<?php
/**
 * Title: Work: tiles
 * Slug: xenon/work-tiles
 * Categories: xenon-work
 * Keywords: projects, portfolio, grid, tiles, images, static
 * Viewport Width: 1400
 * Description: Four linked pictures in two columns, each with a title, discipline, and year typed in by hand, for sites that do not keep projects as posts.
 *
 * @package Xenon
 * @since 0.1.0
 */

?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide"><!-- wp:group {"style":{"border":{"top":{"color":"var:preset|color|contrast-3","style":"solid","width":"1px"}},"spacing":{"padding":{"top":"var:preset|spacing|30"}}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
<div class="wp-block-group" style="border-top-color:var(--wp--preset--color--contrast-3);border-top-style:solid;border-top-width:1px;padding-top:var(--wp--preset--spacing--30)"><!-- wp:heading {"fontSize":"xx-large"} -->
<h2 class="wp-block-heading has-xx-large-font-size"><?php esc_html_e( 'Selected projects', 'xenon' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"is-style-meta"} -->
<p class="is-style-meta"><?php esc_html_e( 'Commissions from 2024 to 2026', 'xenon' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"grid","columnCount":2,"minimumColumnWidth":"20rem"}} -->
<div class="wp-block-group"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flow"}} -->
<div class="wp-block-group"><!-- wp:image {"aspectRatio":"3/2","scale":"cover","sizeSlug":"full","linkDestination":"custom","className":"is-style-flash"} -->
<figure class="wp-block-image size-full is-style-flash"><a href="#"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/architecture-house.webp' ) ); ?>" alt="<?php esc_attr_e( 'Low House, a low concrete house set into a grassy slope', 'xenon' ); ?>" style="aspect-ratio:3/2;object-fit:cover"/></a></figure>
<!-- /wp:image -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"top"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":3,"style":{"typography":{"fontWeight":"500","letterSpacing":"0","lineHeight":"1.25"}},"fontSize":"large","fontFamily":"archivo"} -->
<h3 class="wp-block-heading has-archivo-font-family has-large-font-size" style="font-weight:500;letter-spacing:0;line-height:1.25">Low House</h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"is-style-meta"} -->
<p class="is-style-meta"><?php esc_html_e( 'Architecture', 'xenon' ); ?> · 2026</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flow"}} -->
<div class="wp-block-group"><!-- wp:image {"aspectRatio":"3/2","scale":"cover","sizeSlug":"full","linkDestination":"custom","className":"is-style-flash"} -->
<figure class="wp-block-image size-full is-style-flash"><a href="#"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/food-figs.webp' ) ); ?>" alt="<?php esc_attr_e( 'Fig Season, halved figs with honey and bread on slate', 'xenon' ); ?>" style="aspect-ratio:3/2;object-fit:cover"/></a></figure>
<!-- /wp:image -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"top"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":3,"style":{"typography":{"fontWeight":"500","letterSpacing":"0","lineHeight":"1.25"}},"fontSize":"large","fontFamily":"archivo"} -->
<h3 class="wp-block-heading has-archivo-font-family has-large-font-size" style="font-weight:500;letter-spacing:0;line-height:1.25">Fig Season</h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"is-style-meta"} -->
<p class="is-style-meta"><?php esc_html_e( 'Food', 'xenon' ); ?> · 2025</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flow"}} -->
<div class="wp-block-group"><!-- wp:image {"aspectRatio":"3/2","scale":"cover","sizeSlug":"full","linkDestination":"custom","className":"is-style-flash"} -->
<figure class="wp-block-image size-full is-style-flash"><a href="#"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/interior-chair.webp' ) ); ?>" alt="<?php esc_attr_e( 'Afternoon Room, an oak chair in a slice of sun against a plaster wall', 'xenon' ); ?>" style="aspect-ratio:3/2;object-fit:cover"/></a></figure>
<!-- /wp:image -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"top"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":3,"style":{"typography":{"fontWeight":"500","letterSpacing":"0","lineHeight":"1.25"}},"fontSize":"large","fontFamily":"archivo"} -->
<h3 class="wp-block-heading has-archivo-font-family has-large-font-size" style="font-weight:500;letter-spacing:0;line-height:1.25">Afternoon Room</h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"is-style-meta"} -->
<p class="is-style-meta"><?php esc_html_e( 'Interiors', 'xenon' ); ?> · 2025</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flow"}} -->
<div class="wp-block-group"><!-- wp:image {"aspectRatio":"3/2","scale":"cover","sizeSlug":"full","linkDestination":"custom","className":"is-style-flash"} -->
<figure class="wp-block-image size-full is-style-flash"><a href="#"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/landscape-coast.webp' ) ); ?>" alt="<?php esc_attr_e( 'Blue Hour, basalt rocks and a misty sea before sunrise', 'xenon' ); ?>" style="aspect-ratio:3/2;object-fit:cover"/></a></figure>
<!-- /wp:image -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"top"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":3,"style":{"typography":{"fontWeight":"500","letterSpacing":"0","lineHeight":"1.25"}},"fontSize":"large","fontFamily":"archivo"} -->
<h3 class="wp-block-heading has-archivo-font-family has-large-font-size" style="font-weight:500;letter-spacing:0;line-height:1.25">Blue Hour</h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"is-style-meta"} -->
<p class="is-style-meta"><?php esc_html_e( 'Landscape', 'xenon' ); ?> · 2024</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
