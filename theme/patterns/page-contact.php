<?php
/**
 * Title: Page: contact
 * Slug: xenon/page-contact
 * Categories: xenon-pages
 * Keywords: contact, email, booking, faq
 * Viewport Width: 1400
 * Post Types: page
 * Block Types: core/post-content
 * Description: A contact page: an invitation to start a project with the email, visiting details, and booking status, then answers to common questions. Built for the Page, no title template.
 *
 * @package Xenon
 * @since 0.1.0
 */

?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide"><!-- wp:heading {"level":1,"className":"is-style-display","style":{"typography":{"fontSize":"clamp(2.75rem, 11vw, 10rem)","letterSpacing":"-0.03em","lineHeight":"0.86"}}} -->
<h1 class="wp-block-heading is-style-display" style="font-size:clamp(2.75rem, 11vw, 10rem);letter-spacing:-0.03em;line-height:0.86"><?php esc_html_e( 'Start a project', 'xenon' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:group {"layout":{"type":"constrained","contentSize":"44rem","justifyContent":"left"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"style":{"typography":{"lineHeight":"1.32"}},"fontSize":"lead"} -->
<p class="has-lead-font-size" style="line-height:1.32"><?php echo wp_kses_post( sprintf( /* translators: %s: the studio's email address, as a link. */ __( 'Write to %s with what you are making, where it is, and when you need the pictures.', 'xenon' ), '<a href="mailto:hello@example.com">hello@example.com</a>' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:columns {"style":{"border":{"top":{"color":"var:preset|color|contrast-3","style":"solid","width":"1px"}},"spacing":{"padding":{"top":"var:preset|spacing|40"},"blockGap":{"top":"var:preset|spacing|50","left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns" style="border-top-color:var(--wp--preset--color--contrast-3);border-top-style:solid;border-top-width:1px;padding-top:var(--wp--preset--spacing--40)"><!-- wp:column {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
<div class="wp-block-column"><!-- wp:paragraph {"className":"is-style-meta"} -->
<p class="is-style-meta"><?php esc_html_e( 'Studio visits', 'xenon' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"fontSize":"large"} -->
<p class="has-large-font-size"><?php esc_html_e( 'By appointment on weekdays', 'xenon' ); ?><br><?php esc_html_e( 'Bergen', 'xenon' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
<div class="wp-block-column"><!-- wp:paragraph {"className":"is-style-meta"} -->
<p class="is-style-meta"><?php esc_html_e( 'Elsewhere', 'xenon' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"is-style-plain","fontSize":"large"} -->
<ul class="wp-block-list is-style-plain has-large-font-size"><!-- wp:list-item -->
<li><a href="https://www.instagram.com/">Instagram</a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="https://www.are.na/">Are.na</a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="https://vimeo.com/">Vimeo</a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="https://www.linkedin.com/">LinkedIn</a></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:column -->

<!-- wp:column {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
<div class="wp-block-column"><!-- wp:paragraph {"className":"is-style-status"} -->
<p class="is-style-status"><?php esc_html_e( 'Booking from October', 'xenon' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"fontSize":"large"} -->
<p class="has-large-font-size"><?php esc_html_e( 'We reply within two working days.', 'xenon' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:pattern {"slug":"xenon/faq-commissions"} /-->
