<?php
/**
 * Title: Numbers: giant figures on grid lines
 * Slug: doruva-thema/numbers-gridlines
 * Categories: doruva-social
 * Viewport Width: 1400
 * Keywords: numbers, grid, architecture, counters
 * Description: Three giant counting numbers on a background of visible grid lines.
 *
 * @package Doruva_Thema
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"},"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained"},"className":"doruva-gridlines"} -->
<section class="wp-block-group alignfull doruva-gridlines" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)">
<!-- wp:group {"align":"wide","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide">
<!-- wp:group {"layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"14rem"},"style":{"spacing":{"blockGap":"var:preset|spacing|40"}}} -->
<div class="wp-block-group">
<!-- wp:group {"className":"doruva-cell","layout":{"type":"flex","orientation":"vertical"},"style":{"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
<div class="wp-block-group doruva-cell">
<!-- wp:paragraph {"className":"doruva-index doruva-muted"} -->
<p class="doruva-index doruva-muted"><?php echo esc_html__( 'Completed projects', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"doruva-big-num doruva-counter doruva-giant"} -->
<p class="doruva-big-num doruva-counter doruva-giant">64</p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->
<!-- wp:group {"className":"doruva-cell","layout":{"type":"flex","orientation":"vertical"},"style":{"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
<div class="wp-block-group doruva-cell">
<!-- wp:paragraph {"className":"doruva-index doruva-muted"} -->
<p class="doruva-index doruva-muted"><?php echo esc_html__( 'Awards', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"doruva-big-num doruva-counter doruva-giant"} -->
<p class="doruva-big-num doruva-counter doruva-giant">11</p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->
<!-- wp:group {"className":"doruva-cell","layout":{"type":"flex","orientation":"vertical"},"style":{"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
<div class="wp-block-group doruva-cell">
<!-- wp:paragraph {"className":"doruva-index doruva-muted"} -->
<p class="doruva-index doruva-muted"><?php echo esc_html__( 'Years', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"doruva-big-num doruva-counter doruva-giant"} -->
<p class="doruva-big-num doruva-counter doruva-giant">17</p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->

</div>
<!-- /wp:group -->

</div>
<!-- /wp:group -->

</section>
<!-- /wp:group -->
