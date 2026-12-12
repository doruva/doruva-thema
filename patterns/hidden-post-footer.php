<?php
/**
 * Title: Post footer
 * Slug: doruva-thema/hidden-post-footer
 * Inserter: no
 * Description: Tags and author below a post.
 *
 * @package Doruva_Thema
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"className":"is-style-doruva-rule-top","style":{"spacing":{"margin":{"top":"var:preset|spacing|60"}}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group is-style-doruva-rule-top" style="margin-top:var(--wp--preset--spacing--60)">
<!-- wp:post-terms {"term":"post_tag","className":"is-style-doruva-pill"} /-->
<!-- wp:group {"layout":{"type":"flex"},"style":{"spacing":{"blockGap":"0.35rem"}}} -->
<div class="wp-block-group">
<!-- wp:paragraph {"fontSize":"x-small","className":"doruva-muted"} -->
<p class="doruva-muted has-x-small-font-size"><?php echo esc_html__( 'Written by', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:post-author-name {"isLink":true,"fontSize":"x-small"} /-->

</div>
<!-- /wp:group -->

</div>
<!-- /wp:group -->
