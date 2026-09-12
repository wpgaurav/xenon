<?php
/**
 * Title: Project: next project
 * Slug: xenon/project-next
 * Categories: xenon-project
 * Keywords: project, next, navigation, link, continue
 * Viewport Width: 1400
 * Description: A hand-built link to the next project: its name set very large beside a linked photograph, under a hairline.
 *
 * @package Xenon
 * @since 0.1.0
 */

?>
<!-- wp:columns {"align":"wide","style":{"border":{"top":{"color":"var:preset|color|contrast-3","style":"solid","width":"1px"}},"spacing":{"padding":{"top":"var:preset|spacing|40"},"margin":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"blockGap":{"top":"var:preset|spacing|40","left":"var:preset|spacing|50"}}}} -->
<div class="wp-block-columns alignwide" style="border-top-color:var(--wp--preset--color--contrast-3);border-top-style:solid;border-top-width:1px;margin-top:var(--wp--preset--spacing--60);margin-bottom:var(--wp--preset--spacing--60);padding-top:var(--wp--preset--spacing--40)"><!-- wp:column {"width":"66.66%"} -->
<div class="wp-block-column" style="flex-basis:66.66%"><!-- wp:paragraph {"style":{"elements":{"link":{"color":{"text":"var:preset|color|contrast"},":hover":{"color":{"text":"var:preset|color|primary"}},"typography":{"textDecoration":"none"}}},"typography":{"fontSize":"clamp(2.5rem, 7vw, 7rem)","fontWeight":"700","letterSpacing":"-0.03em","lineHeight":"0.95"}},"fontFamily":"archivo-condensed"} -->
<p class="has-link-color has-archivo-condensed-font-family" style="font-size:clamp(2.5rem, 7vw, 7rem);font-weight:700;letter-spacing:-0.03em;line-height:0.95"><a href="#"><?php esc_html_e( 'Next: Low House →', 'xenon' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"33.33%"} -->
<div class="wp-block-column" style="flex-basis:33.33%"><!-- wp:image {"aspectRatio":"3/2","scale":"cover","sizeSlug":"full","linkDestination":"custom","className":"is-style-flash"} -->
<figure class="wp-block-image size-full is-style-flash"><a href="#"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/architecture-house.webp' ) ); ?>" alt="<?php esc_attr_e( 'Low House, a low concrete house set into a grassy slope', 'xenon' ); ?>" style="aspect-ratio:3/2;object-fit:cover"/></a></figure>
<!-- /wp:image --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->
