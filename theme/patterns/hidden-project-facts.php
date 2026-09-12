<?php
/**
 * Title: Project facts
 * Slug: xenon/hidden-project-facts
 * Inserter: no
 * Description: The year and discipline of the current project as ruled mono rows. The discipline comes from the post's tags.
 *
 * @package Xenon
 * @since 0.1.0
 */

?>
<!-- wp:group {"style":{"border":{"top":{"color":"var:preset|color|contrast-3","style":"solid","width":"1px"}},"spacing":{"blockGap":"0"}},"fontSize":"small","fontFamily":"fragment-mono","layout":{"type":"default"}} -->
<div class="wp-block-group has-fragment-mono-font-family has-small-font-size" style="border-top-color:var(--wp--preset--color--contrast-3);border-top-style:solid;border-top-width:1px"><!-- wp:group {"style":{"border":{"bottom":{"color":"var:preset|color|contrast-3","style":"solid","width":"1px"}},"spacing":{"padding":{"top":"0.625rem","bottom":"0.625rem"}}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group" style="border-bottom-color:var(--wp--preset--color--contrast-3);border-bottom-style:solid;border-bottom-width:1px;padding-top:0.625rem;padding-bottom:0.625rem"><!-- wp:paragraph {"textColor":"contrast-2"} -->
<p class="has-contrast-2-color has-text-color"><?php esc_html_e( 'Year', 'xenon' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:post-date {"format":"Y","textColor":"contrast"} /--></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"border":{"bottom":{"color":"var:preset|color|contrast-3","style":"solid","width":"1px"}},"spacing":{"padding":{"top":"0.625rem","bottom":"0.625rem"}}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group" style="border-bottom-color:var(--wp--preset--color--contrast-3);border-bottom-style:solid;border-bottom-width:1px;padding-top:0.625rem;padding-bottom:0.625rem"><!-- wp:paragraph {"textColor":"contrast-2"} -->
<p class="has-contrast-2-color has-text-color"><?php esc_html_e( 'Discipline', 'xenon' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:post-terms {"term":"post_tag","textAlign":"right","style":{"elements":{"link":{"color":{"text":"var:preset|color|contrast"}}}}} /--></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"border":{"bottom":{"color":"var:preset|color|contrast-3","style":"solid","width":"1px"}},"spacing":{"padding":{"top":"0.625rem","bottom":"0.625rem"}}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group" style="border-bottom-color:var(--wp--preset--color--contrast-3);border-bottom-style:solid;border-bottom-width:1px;padding-top:0.625rem;padding-bottom:0.625rem"><!-- wp:paragraph {"textColor":"contrast-2"} -->
<p class="has-contrast-2-color has-text-color"><?php esc_html_e( 'Filed under', 'xenon' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:post-terms {"term":"category","textAlign":"right","style":{"elements":{"link":{"color":{"text":"var:preset|color|contrast"}}}}} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
