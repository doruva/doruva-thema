<?php
/**
 * Title: Numbers: counters over an image
 * Slug: doruva-thema/counters-image
 * Categories: doruva-social
 * Viewport Width: 1400
 * Keywords: numbers, counters, stats
 * Description: Animated counters on a darkened, grainy image band.
 *
 * @package Doruva_Thema
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:cover {"url":"<?php echo esc_url( doruva_thema_image( 'art-wide.webp' ) ); ?>","dimRatio":74,"customOverlayColor":"#111316","isUserOverlayColor":true,"align":"full","className":"doruva-on-dark doruva-grain","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"},"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-cover alignfull doruva-on-dark doruva-grain" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)"><span aria-hidden="true" class="wp-block-cover__background has-background-dim-70 has-background-dim" style="background-color:#111316"></span><img class="wp-block-cover__image-background" alt="" src="<?php echo esc_url( doruva_thema_image( 'art-wide.webp' ) ); ?>" data-object-fit="cover"/><div class="wp-block-cover__inner-container">
<!-- wp:group {"align":"wide","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide">
<!-- wp:columns {"verticalAlignment":"bottom","style":{"spacing":{"margin":{"bottom":"var:preset|spacing|60"},"blockGap":{"left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns are-vertically-aligned-bottom" style="margin-bottom:var(--wp--preset--spacing--60)">
<!-- wp:column {"width":"56%"} -->
<div class="wp-block-column" style="flex-basis:56%">
<!-- wp:paragraph {"className":"doruva-chip"} -->
<p class="doruva-chip"><?php echo esc_html__( 'In numbers', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"className":"doruva-balance","style":{"spacing":{"margin":{"top":"var:preset|spacing|30"}}}} -->
<h2 class="wp-block-heading doruva-balance" style="margin-top:var(--wp--preset--spacing--30)"><?php echo esc_html__( 'Twelve years of measurable work.', 'doruva-thema' ); ?></h2>
<!-- /wp:heading -->

</div>
<!-- /wp:column -->
<!-- wp:column {"width":"44%"} -->
<div class="wp-block-column" style="flex-basis:44%">

</div>
<!-- /wp:column -->

</div>
<!-- /wp:columns -->
<!-- wp:group {"layout":{"type":"grid","columnCount":4,"minimumColumnWidth":"12rem"},"style":{"spacing":{"blockGap":"var:preset|spacing|50"}}} -->
<div class="wp-block-group">
<!-- wp:group {"className":"is-style-doruva-rule-top","layout":{"type":"flex","orientation":"vertical"},"style":{"spacing":{"blockGap":"var:preset|spacing|10"}}} -->
<div class="wp-block-group is-style-doruva-rule-top">
<!-- wp:paragraph {"className":"doruva-big-num doruva-counter","fontSize":"xx-large"} -->
<p class="doruva-big-num doruva-counter has-xx-large-font-size">140+</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"fontSize":"small","className":"doruva-muted"} -->
<p class="doruva-muted has-small-font-size"><?php echo esc_html__( 'completed projects', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->
<!-- wp:group {"className":"is-style-doruva-rule-top","layout":{"type":"flex","orientation":"vertical"},"style":{"spacing":{"blockGap":"var:preset|spacing|10"}}} -->
<div class="wp-block-group is-style-doruva-rule-top">
<!-- wp:paragraph {"className":"doruva-big-num doruva-counter","fontSize":"xx-large"} -->
<p class="doruva-big-num doruva-counter has-xx-large-font-size">92%</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"fontSize":"small","className":"doruva-muted"} -->
<p class="doruva-muted has-small-font-size"><?php echo esc_html__( 'clients who return', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->
<!-- wp:group {"className":"is-style-doruva-rule-top","layout":{"type":"flex","orientation":"vertical"},"style":{"spacing":{"blockGap":"var:preset|spacing|10"}}} -->
<div class="wp-block-group is-style-doruva-rule-top">
<!-- wp:paragraph {"className":"doruva-big-num doruva-counter","fontSize":"xx-large"} -->
<p class="doruva-big-num doruva-counter has-xx-large-font-size">18</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"fontSize":"small","className":"doruva-muted"} -->
<p class="doruva-muted has-small-font-size"><?php echo esc_html__( 'sectors served', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->
<!-- wp:group {"className":"is-style-doruva-rule-top","layout":{"type":"flex","orientation":"vertical"},"style":{"spacing":{"blockGap":"var:preset|spacing|10"}}} -->
<div class="wp-block-group is-style-doruva-rule-top">
<!-- wp:paragraph {"className":"doruva-big-num doruva-counter","fontSize":"xx-large"} -->
<p class="doruva-big-num doruva-counter has-xx-large-font-size">4.8/5</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"fontSize":"small","className":"doruva-muted"} -->
<p class="doruva-muted has-small-font-size"><?php echo esc_html__( 'average project rating', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->

</div>
<!-- /wp:group -->

</div>
<!-- /wp:group -->

</div></div>
<!-- /wp:cover -->
