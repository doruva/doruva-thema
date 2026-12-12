<?php
/**
 * Title: Posts: minimal list
 * Slug: doruva-thema/posts-list
 * Categories: doruva-posts, posts
 * Keywords: posts, list, minimal, query
 * Viewport Width: 1000
 * Description: A quiet list of posts with dates and excerpts.
 *
 * @package Doruva_Thema
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|70"},"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--70)">
<!-- wp:group {"layout":{"type":"constrained","contentSize":"640px"}} -->
<div class="wp-block-group">
<!-- wp:paragraph {"textColor":"accent","style":{"spacing":{"margin":{"bottom":"var:preset|spacing|40"}}},"className":"is-style-doruva-eyebrow"} -->
<p class="is-style-doruva-eyebrow has-accent-color has-text-color" style="margin-bottom:var(--wp--preset--spacing--40)"><?php echo esc_html__( 'Recent notes', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:query {"queryId":21,"query":{"perPage":5,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false}} -->
<div class="wp-block-query">
<!-- wp:post-template -->
<!-- wp:group {"className":"is-style-doruva-rule-top","style":{"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|10"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group is-style-doruva-rule-top" style="padding-top:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40)">
<!-- wp:post-date {"format":"j F Y"} /-->
<!-- wp:post-title {"isLink":true,"level":2,"fontSize":"large"} /-->
<!-- wp:post-excerpt {"excerptLength":26} /-->

</div>
<!-- /wp:group -->
<!-- /wp:post-template -->
<!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p><?php echo esc_html__( 'No posts yet.', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results -->
</div>
<!-- /wp:query -->

</div>
<!-- /wp:group -->

</section>
<!-- /wp:group -->
