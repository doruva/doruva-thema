<?php
/**
 * Title: Author box
 * Slug: doruva-thema/hidden-author-box
 * Inserter: no
 * Description: Author name and biography below a post.
 *
 * @package Doruva_Thema
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"className":"is-style-doruva-card doruva-author-box","backgroundColor":"surface","style":{"border":{"width":"0px","style":"none"},"spacing":{"margin":{"top":"var:preset|spacing|50"},"blockGap":"var:preset|spacing|20"}},"layout":{"type":"default"}} -->
<div class="wp-block-group is-style-doruva-card doruva-author-box has-surface-background-color has-background" style="border-style:none;border-width:0px;margin-top:var(--wp--preset--spacing--50)">
<!-- wp:paragraph {"textColor":"accent","className":"is-style-doruva-eyebrow"} -->
<p class="is-style-doruva-eyebrow has-accent-color has-text-color"><?php echo esc_html__( 'About the author', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:post-author-name {"fontSize":"large","isLink":true} /-->
<!-- wp:post-author-biography {"fontSize":"small","className":"doruva-muted"} /-->

</div>
<!-- /wp:group -->
