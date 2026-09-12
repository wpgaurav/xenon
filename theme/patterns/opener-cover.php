<?php
/**
 * Title: Opener: full-bleed cover
 * Slug: xenon/opener-cover
 * Categories: xenon-openers
 * Keywords: hero, cover, full width, photograph, image, home
 * Viewport Width: 1400
 * Description: A photograph filling the screen, with the page heading at display size over a dark fade and a caption row describing the picture.
 *
 * @package Xenon
 * @since 0.1.0
 */

?>
<!-- wp:cover {"url":"<?php echo esc_url( get_theme_file_uri( 'assets/images/landscape-coast.webp' ) ); ?>","alt":"<?php esc_attr_e( 'Dark basalt rocks at the edge of a misty sea at blue hour', 'xenon' ); ?>","minHeight":92,"minHeightUnit":"vh","customGradient":"linear-gradient(0deg,var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dcolor\u002d\u002dbase) 0%,rgba(0,0,0,0) 68%)","contentPosition":"bottom center","isDark":false,"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","right":"0","bottom":"var:preset|spacing|50","left":"0"}}},"textColor":"contrast","layout":{"type":"default"}} -->
<div class="wp-block-cover alignfull is-light has-custom-content-position is-position-bottom-center has-contrast-color has-text-color" style="padding-top:var(--wp--preset--spacing--70);padding-right:0;padding-bottom:var(--wp--preset--spacing--50);padding-left:0;min-height:92vh"><img class="wp-block-cover__image-background" alt="<?php esc_attr_e( 'Dark basalt rocks at the edge of a misty sea at blue hour', 'xenon' ); ?>" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/landscape-coast.webp' ) ); ?>" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-background-dim-100 has-background-dim wp-block-cover__gradient-background has-background-gradient" style="background:linear-gradient(0deg,var(--wp--preset--color--base) 0%,rgba(0,0,0,0) 68%)"></span><div class="wp-block-cover__inner-container"><!-- wp:group {"align":"full","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull"><!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide"><!-- wp:heading {"level":1,"className":"is-style-display","style":{"typography":{"fontSize":"clamp(2.75rem, 12vw, 11rem)","letterSpacing":"-0.03em","lineHeight":"0.86"}}} -->
<h1 class="wp-block-heading is-style-display" style="font-size:clamp(2.75rem, 12vw, 11rem);letter-spacing:-0.03em;line-height:0.86"><?php esc_html_e( 'We wait for the light', 'xenon' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:group {"style":{"border":{"top":{"color":"var:preset|color|contrast-3","style":"solid","width":"1px"}},"spacing":{"padding":{"top":"var:preset|spacing|30"},"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"top"}} -->
<div class="wp-block-group" style="border-top-color:var(--wp--preset--color--contrast-3);border-top-style:solid;border-top-width:1px;padding-top:var(--wp--preset--spacing--30)"><!-- wp:paragraph {"className":"is-style-meta"} -->
<p class="is-style-meta"><?php esc_html_e( 'Basalt coast in sea fog, twenty minutes before sunrise', 'xenon' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-meta"} -->
<p class="is-style-meta"><?php esc_html_e( 'Blue Hour, for Tidewater Books', 'xenon' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover -->
