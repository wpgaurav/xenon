<?php
/**
 * Title: Next project
 * Slug: xenon/hidden-post-nav
 * Inserter: no
 * Description: The previous project in date order, set as one large link, with a way back to everything.
 *
 * @package Xenon
 * @since 0.1.0
 */

?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:group {"align":"wide","style":{"border":{"top":{"color":"var:preset|color|contrast-3","style":"solid","width":"1px"}},"spacing":{"padding":{"top":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|40"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide" style="border-top-color:var(--wp--preset--color--contrast-3);border-top-style:solid;border-top-width:1px;padding-top:var(--wp--preset--spacing--40)"><!-- wp:post-navigation-link {"type":"previous","label":"<?php echo esc_attr_x( 'Next:', 'Label before the title of the next project', 'xenon' ); ?>","showTitle":true,"linkLabel":true,"taxonomy":"category","className":"is-next-project","style":{"typography":{"fontSize":"clamp(2.5rem, 8vw, 7.5rem)","fontWeight":"700","letterSpacing":"-0.03em","lineHeight":"0.92"}},"fontFamily":"archivo-condensed"} /-->

<!-- wp:paragraph {"className":"is-style-meta"} -->
<p class="is-style-meta"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to all work', 'xenon' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
