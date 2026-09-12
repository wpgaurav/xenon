<?php
/**
 * Title: Footer, say hello
 * Slug: xenon/footer-default
 * Categories: footer, xenon-footers
 * Block Types: core/template-part/footer
 * Description: An inverted band with your email set large, then a thin line with the copyright and a way back to the top.
 * Viewport Width: 1400
 *
 * @package Xenon
 * @since 0.1.0
 */

?>
<!-- wp:group {"anchor":"contact","align":"full","className":"is-style-section-flash","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|50"}}},"layout":{"type":"constrained"}} -->
<div id="contact" class="wp-block-group alignfull is-style-section-flash" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--50)"><!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide"><!-- wp:heading {"style":{"typography":{"fontSize":"clamp(2rem, 8.2vw, 7.5rem)","fontWeight":"700","letterSpacing":"-0.03em","lineHeight":"0.95","textTransform":"none"}},"fontFamily":"archivo-condensed"} -->
<h2 class="wp-block-heading has-archivo-condensed-font-family" style="font-size:clamp(2rem, 8.2vw, 7.5rem);font-weight:700;letter-spacing:-0.03em;line-height:0.95;text-transform:none"><a href="mailto:hello@example.com">hello@example.com</a></h2>
<!-- /wp:heading -->

<!-- wp:group {"style":{"border":{"top":{"color":"var:preset|color|contrast-3","style":"solid","width":"1px"}},"spacing":{"padding":{"top":"var:preset|spacing|40"},"margin":{"top":"var:preset|spacing|50"}}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"center"}} -->
<div class="wp-block-group" style="border-top-color:var(--wp--preset--color--contrast-3);border-top-style:solid;border-top-width:1px;margin-top:var(--wp--preset--spacing--50);padding-top:var(--wp--preset--spacing--40)"><!-- wp:paragraph {"className":"is-style-meta"} -->
<p class="is-style-meta"><?php esc_html_e( 'Say hello. Studio visits by appointment.', 'xenon' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"fontSize":"small","fontFamily":"fragment-mono"} -->
<p class="has-fragment-mono-font-family has-small-font-size"><a href="https://www.instagram.com/">Instagram</a>   <a href="https://www.are.na/">Are.na</a>   <a href="https://vimeo.com/">Vimeo</a></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="mailto:hello@example.com"><?php esc_html_e( 'Start a project', 'xenon' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40)"><!-- wp:group {"align":"wide","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide"><!-- wp:paragraph {"className":"is-style-meta"} -->
<p class="is-style-meta"><?php echo esc_html( sprintf( /* translators: 1: current year, 2: site name. */ __( '© %1$s %2$s', 'xenon' ), gmdate( 'Y' ), get_bloginfo( 'name' ) ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-meta"} -->
<p class="is-style-meta"><a href="#"><?php esc_html_e( 'Back to top ↑', 'xenon' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
