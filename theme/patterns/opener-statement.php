<?php
/**
 * Title: Opener: statement
 * Slug: xenon/opener-statement
 * Categories: xenon-openers
 * Keywords: hero, statement, headline, introduction, home
 * Viewport Width: 1400
 * Description: One sentence about the studio set large as the page heading, with a few words linked, and a status line and a link below it.
 *
 * @package Xenon
 * @since 0.1.0
 */

?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"},"blockGap":"var:preset|spacing|60"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:heading {"level":1,"align":"wide","style":{"typography":{"fontSize":"clamp(2.25rem, 5.2vw, 4.75rem)","fontWeight":"400","lineHeight":"1.08"}},"fontFamily":"archivo"} -->
<h1 class="wp-block-heading alignwide has-archivo-font-family" style="font-size:clamp(2.25rem, 5.2vw, 4.75rem);font-weight:400;line-height:1.08"><?php echo wp_kses_post( sprintf( /* translators: 1: linked word for architecture work, 2: linked word for still life work, 3: linked word for food work. */ __( 'A three-person studio making careful photographs of %1$s, %2$s, and %3$s for the architects, makers, and chefs behind them.', 'xenon' ), '<a href="#">' . esc_html__( 'buildings', 'xenon' ) . '</a>', '<a href="#">' . esc_html__( 'objects', 'xenon' ) . '</a>', '<a href="#">' . esc_html__( 'food', 'xenon' ) . '</a>' ) ); ?></h1>
<!-- /wp:heading -->

<!-- wp:group {"align":"wide","style":{"border":{"top":{"color":"var:preset|color|contrast-3","style":"solid","width":"1px"}},"spacing":{"padding":{"top":"var:preset|spacing|30"}}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"center"}} -->
<div class="wp-block-group alignwide" style="border-top-color:var(--wp--preset--color--contrast-3);border-top-style:solid;border-top-width:1px;padding-top:var(--wp--preset--spacing--30)"><!-- wp:paragraph {"className":"is-style-status"} -->
<p class="is-style-status"><?php esc_html_e( 'On set this week for Oria Kitchen', 'xenon' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-text"} -->
<div class="wp-block-button is-style-text"><a class="wp-block-button__link wp-element-button" href="#index"><?php esc_html_e( 'See the work', 'xenon' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
