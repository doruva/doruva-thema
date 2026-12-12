<?php
/**
 * Title: Comments
 * Slug: doruva-thema/hidden-comments
 * Inserter: no
 * Description: Comments area.
 *
 * @package Doruva_Thema
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:comments {"className":"wp-block-comments-query-loop","style":{"spacing":{"margin":{"top":"var:preset|spacing|60"}}}} -->
<div class="wp-block-comments wp-block-comments-query-loop" style="margin-top:var(--wp--preset--spacing--60)">
<!-- wp:heading {"fontSize":"large"} -->
<h2 class="wp-block-heading has-large-font-size"><?php echo esc_html__( 'Comments', 'doruva-thema' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:comment-template -->
<!-- wp:group {"style":{"spacing":{"margin":{"top":"0","bottom":"var:preset|spacing|40"}}},"className":"is-style-doruva-rule-top","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-doruva-rule-top" style="margin-top:0;margin-bottom:var(--wp--preset--spacing--40)">
<!-- wp:group {"layout":{"type":"flex"},"style":{"spacing":{"blockGap":"0.75rem"}}} -->
<div class="wp-block-group">
<!-- wp:avatar {"size":40} /-->
<!-- wp:group {"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group">
<!-- wp:comment-author-name {"fontSize":"small"} /-->
<!-- wp:comment-date {"fontSize":"x-small"} /-->

</div>
<!-- /wp:group -->

</div>
<!-- /wp:group -->
<!-- wp:comment-content /-->
<!-- wp:comment-reply-link {"fontSize":"x-small"} /-->

</div>
<!-- /wp:group -->
<!-- /wp:comment-template -->
<!-- wp:comments-pagination /-->
<!-- wp:post-comments-form /-->
</div>
<!-- /wp:comments -->
