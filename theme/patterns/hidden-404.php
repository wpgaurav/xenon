<?php
/**
 * Title: Page not found
 * Slug: xenon/hidden-404
 * Inserter: no
 * Description: A large 404, a line about what happened, a search field, and a way back to the work.
 *
 * @package Xenon
 * @since 0.1.0
 */

?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|80"},"blockGap":"var:preset|spacing|50"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--80)"><!-- wp:heading {"level":1,"align":"wide","className":"is-style-display","style":{"typography":{"fontSize":"clamp(6rem, 30vw, 26rem)","letterSpacing":"-0.04em","lineHeight":"0.8"}}} -->
<h1 class="wp-block-heading alignwide is-style-display" style="font-size:clamp(6rem, 30vw, 26rem);letter-spacing:-0.04em;line-height:0.8"><?php esc_html_e( '404', 'xenon' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"constrained","contentSize":"40rem","justifyContent":"left"}} -->
<div class="wp-block-group alignwide"><!-- wp:paragraph {"className":"is-style-lead"} -->
<p class="is-style-lead"><?php esc_html_e( 'Nothing developed at this address. The page may have moved, or it was never here.', 'xenon' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:search {"label":"<?php echo esc_attr_x( 'Search', 'Search form label', 'xenon' ); ?>","showLabel":false,"placeholder":"<?php echo esc_attr_x( 'Search the work and the journal', 'Search field placeholder', 'xenon' ); ?>","buttonText":"<?php echo esc_attr_x( 'Search', 'Search button text', 'xenon' ); ?>"} /-->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-text"} -->
<div class="wp-block-button is-style-text"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to the work', 'xenon' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
