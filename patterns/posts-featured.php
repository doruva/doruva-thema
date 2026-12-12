<?php
/**
 * Title: Posts: featured story with list
 * Slug: doruva-thema/posts-featured
 * Categories: doruva-posts, posts
 * Keywords: posts, magazine, featured, query
 * Viewport Width: 1400
 * Description: Magazine layout with one featured story and a list of recent posts.
 *
 * @package Doruva_Thema
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|70"},"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--70)">
<!-- wp:group {"align":"wide","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide">
<!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns">
<!-- wp:column {"width":"64%"} -->
<div class="wp-block-column" style="flex-basis:64%">
<!-- wp:query {"queryId":11,"query":{"perPage":1,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false}} -->
<div class="wp-block-query">
<!-- wp:post-template -->
<!-- wp:group {"className":"doruva-post-card","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group doruva-post-card">
<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"16/10","sizeSlug":"full"} /-->
<!-- wp:post-terms {"term":"category"} /-->
<!-- wp:post-title {"isLink":true,"level":2,"fontSize":"xx-large","className":"doruva-balance"} /-->
<!-- wp:post-excerpt {"excerptLength":34,"fontSize":"medium"} /-->
<!-- wp:post-date /-->

</div>
<!-- /wp:group -->
<!-- /wp:post-template -->
</div>
<!-- /wp:query -->

</div>
<!-- /wp:column -->
<!-- wp:column {"width":"36%"} -->
<div class="wp-block-column" style="flex-basis:36%">
<!-- wp:paragraph {"style":{"spacing":{"margin":{"bottom":"var:preset|spacing|30"}}},"className":"is-style-doruva-eyebrow"} -->
<p class="is-style-doruva-eyebrow" style="margin-bottom:var(--wp--preset--spacing--30)"><?php echo esc_html__( 'Also new', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:query {"queryId":12,"query":{"perPage":4,"pages":0,"offset":1,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false}} -->
<div class="wp-block-query">
<!-- wp:post-template -->
<!-- wp:group {"className":"doruva-post-card is-style-doruva-rule-top","style":{"spacing":{"blockGap":"var:preset|spacing|30","padding":{"bottom":"var:preset|spacing|40"}}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"}} -->
<div class="wp-block-group doruva-post-card is-style-doruva-rule-top" style="padding-bottom:var(--wp--preset--spacing--40)">
<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"1","width":"88px","sizeSlug":"thumbnail","style":{"layout":{"selfStretch":"fixed","flexSize":"88px"}}} /-->
<!-- wp:group {"layout":{"type":"flex","orientation":"vertical"},"style":{"spacing":{"blockGap":"0.35rem"}}} -->
<div class="wp-block-group">
<!-- wp:post-terms {"term":"category"} /-->
<!-- wp:post-title {"isLink":true,"level":3,"fontSize":"medium","style":{"typography":{"lineHeight":"1.25"}}} /-->
<!-- wp:post-date /-->

</div>
<!-- /wp:group -->

</div>
<!-- /wp:group -->
<!-- /wp:post-template -->
</div>
<!-- /wp:query -->

</div>
<!-- /wp:column -->

</div>
<!-- /wp:columns -->

</div>
<!-- /wp:group -->

</section>
<!-- /wp:group -->
