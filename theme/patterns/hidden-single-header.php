<?php
/**
 * Title: Project header
 * Slug: xenon/hidden-single-header
 * Inserter: no
 * Description: The top of a project: the title set large, the excerpt as a lead, and the project facts beside it.
 *
 * @package Xenon
 * @since 0.1.0
 */

?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"blockGap":"var:preset|spacing|50"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:post-title {"level":1,"align":"wide","className":"is-style-display","style":{"typography":{"fontSize":"clamp(3rem, 13vw, 12.5rem)","letterSpacing":"-0.03em","lineHeight":"0.86"}}} /-->

<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|40","left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"width":"62%"} -->
<div class="wp-block-column" style="flex-basis:62%"><!-- wp:post-excerpt {"excerptLength":45,"style":{"typography":{"fontSize":"clamp(1.25rem, 2vw, 1.75rem)","lineHeight":"1.32"}}} /--></div>
<!-- /wp:column -->

<!-- wp:column {"width":"38%"} -->
<div class="wp-block-column" style="flex-basis:38%"><!-- wp:pattern {"slug":"xenon/hidden-project-facts"} /--></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
