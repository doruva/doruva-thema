<?php
/**
 * Title: Corporate: latest insights
 * Slug: doruva-thema/corporate-insights
 * Categories: doruva-posts, query
 * Keywords: posts, blog, insights, articles, latest
 * Block Types: core/query
 * Viewport Width: 1400
 * Description: The three latest posts with image, category, date and excerpt under a section heading.
 *
 * @package Doruva_Thema
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","align":"full","className":"doruva-section","layout":{"type":"constrained","contentSize":"1320px"}} -->
<section class="wp-block-group alignfull doruva-section">
<!-- wp:group {"align":"wide","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide">
<!-- wp:paragraph {"className":"is-style-doruva-eyebrow"} -->
<p class="is-style-doruva-eyebrow"><?php echo esc_html__( 'Insights', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo wp_kses_post( __( 'Notes from the <em>field</em>', 'doruva-thema' ) ); ?></h2>
<!-- /wp:heading -->
</div>
<!-- /wp:group -->
<!-- wp:query {"queryId":31,"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false},"align":"wide","className":"doruva-posts"} -->
<div class="wp-block-query alignwide doruva-posts">
<!-- wp:post-template {"layout":{"type":"grid","columnCount":3}} -->
<!-- wp:post-featured-image {"isLink":true,"sizeSlug":"large"} /-->
<!-- wp:group {"className":"doruva-meta","layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group doruva-meta">
<!-- wp:post-terms {"term":"category"} /-->
<!-- wp:post-date /-->
</div>
<!-- /wp:group -->
<!-- wp:post-title {"level":3,"isLink":true} /-->
<!-- wp:post-excerpt {"excerptLength":24} /-->
<!-- /wp:post-template -->
</div>
<!-- /wp:query -->
</section>
<!-- /wp:group -->
