<?php
/**
 * Title: Studio: people
 * Slug: xenon/team-grid
 * Categories: xenon-studio
 * Keywords: team, people, about, portraits, staff
 * Viewport Width: 1400
 * Description: The people in the studio as three portraits with a name and role under each, and a link beside the heading for an open role.
 *
 * @package Xenon
 * @since 0.1.0
 */

?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide"><!-- wp:group {"style":{"border":{"top":{"color":"var:preset|color|contrast-3","style":"solid","width":"1px"}},"spacing":{"padding":{"top":"var:preset|spacing|30"}}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
<div class="wp-block-group" style="border-top-color:var(--wp--preset--color--contrast-3);border-top-style:solid;border-top-width:1px;padding-top:var(--wp--preset--spacing--30)"><!-- wp:heading {"fontSize":"xx-large"} -->
<h2 class="wp-block-heading has-xx-large-font-size"><?php esc_html_e( 'People', 'xenon' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-text"} -->
<div class="wp-block-button is-style-text"><a class="wp-block-button__link wp-element-button" href="#contact"><?php esc_html_e( 'We are hiring an assistant', 'xenon' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"16rem"}} -->
<div class="wp-block-group"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flow"}} -->
<div class="wp-block-group"><!-- wp:image {"aspectRatio":"4/5","scale":"cover","sizeSlug":"full","linkDestination":"none","className":"is-style-flash"} -->
<figure class="wp-block-image size-full is-style-flash"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/portrait-strobe.webp' ) ); ?>" alt="<?php esc_attr_e( 'Portrait of Mira Halden, a woman with short dark hair in a black turtleneck, lit by a single strobe', 'xenon' ); ?>" style="aspect-ratio:4/5;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flow"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":3,"style":{"typography":{"fontWeight":"500","letterSpacing":"0","lineHeight":"1.25"}},"fontSize":"large","fontFamily":"archivo"} -->
<h3 class="wp-block-heading has-archivo-font-family has-large-font-size" style="font-weight:500;letter-spacing:0;line-height:1.25">Mira Halden</h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"is-style-meta"} -->
<p class="is-style-meta"><?php esc_html_e( 'Founder and photographer', 'xenon' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flow"}} -->
<div class="wp-block-group"><!-- wp:image {"aspectRatio":"4/5","scale":"cover","sizeSlug":"full","linkDestination":"none","className":"is-style-flash"} -->
<figure class="wp-block-image size-full is-style-flash"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/portrait-window.webp' ) ); ?>" alt="<?php esc_attr_e( 'Portrait of Tomas Berg, an older man in a linen shirt standing by a window', 'xenon' ); ?>" style="aspect-ratio:4/5;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flow"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":3,"style":{"typography":{"fontWeight":"500","letterSpacing":"0","lineHeight":"1.25"}},"fontSize":"large","fontFamily":"archivo"} -->
<h3 class="wp-block-heading has-archivo-font-family has-large-font-size" style="font-weight:500;letter-spacing:0;line-height:1.25">Tomas Berg</h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"is-style-meta"} -->
<p class="is-style-meta"><?php esc_html_e( 'Producer', 'xenon' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flow"}} -->
<div class="wp-block-group"><!-- wp:image {"aspectRatio":"4/5","scale":"cover","sizeSlug":"full","linkDestination":"none","className":"is-style-flash"} -->
<figure class="wp-block-image size-full is-style-flash"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/portrait-paper.webp' ) ); ?>" alt="<?php esc_attr_e( 'Portrait of Idris Kaya, a young man with curly hair in a denim jacket against a paper backdrop', 'xenon' ); ?>" style="aspect-ratio:4/5;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flow"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":3,"style":{"typography":{"fontWeight":"500","letterSpacing":"0","lineHeight":"1.25"}},"fontSize":"large","fontFamily":"archivo"} -->
<h3 class="wp-block-heading has-archivo-font-family has-large-font-size" style="font-weight:500;letter-spacing:0;line-height:1.25">Idris Kaya</h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"is-style-meta"} -->
<p class="is-style-meta"><?php esc_html_e( 'Designer and retoucher', 'xenon' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
