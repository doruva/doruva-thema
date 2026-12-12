<?php
/**
 * Title: About: layered images and points
 * Slug: doruva-thema/about-layered
 * Categories: doruva-sections, about
 * Viewport Width: 1400
 * Keywords: about, layered, images, icons
 * Description: Two overlapping images with a floating badge beside a heading and icon points.
 *
 * @package Doruva_Thema
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"},"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)">
<!-- wp:columns {"align":"wide","verticalAlignment":"center","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|80"}}}} -->
<div class="wp-block-columns alignwide are-vertically-aligned-center">
<!-- wp:column {"verticalAlignment":"center","width":"46%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:46%">
<!-- wp:group {"className":"doruva-stack","layout":{"type":"default"}} -->
<div class="wp-block-group doruva-stack">
<!-- wp:image {"sizeSlug":"large","linkDestination":"none","aspectRatio":"4/5","scale":"cover","className":"doruva-round"} -->
<figure class="wp-block-image size-large doruva-round"><img src="<?php echo esc_url( doruva_thema_image( 'art-portrait-4.webp' ) ); ?>" alt="" style="aspect-ratio:4/5;object-fit:cover"/></figure>
<!-- /wp:image -->
<!-- wp:image {"sizeSlug":"large","linkDestination":"none","aspectRatio":"1","scale":"cover","className":"doruva-inset-img doruva-round doruva-pos-br doruva-nudge-out-r"} -->
<figure class="wp-block-image size-large doruva-inset-img doruva-round doruva-pos-br doruva-nudge-out-r"><img src="<?php echo esc_url( doruva_thema_image( 'art-square-1.webp' ) ); ?>" alt="" style="aspect-ratio:1;object-fit:cover"/></figure>
<!-- /wp:image -->
<!-- wp:group {"className":"doruva-pos-tl doruva-nudge-out","layout":{"type":"default"}} -->
<div class="wp-block-group doruva-pos-tl doruva-nudge-out">
<!-- wp:group {"className":"doruva-float-card is-accent","layout":{"type":"flex","orientation":"vertical"},"style":{"spacing":{"blockGap":"0.15rem"}}} -->
<div class="wp-block-group doruva-float-card is-accent">
<!-- wp:paragraph {"className":"doruva-big-num doruva-counter","fontSize":"x-large"} -->
<p class="doruva-big-num doruva-counter has-x-large-font-size"><?php echo esc_html__( '12 years', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"fontSize":"x-small","className":"doruva-muted"} -->
<p class="doruva-muted has-x-small-font-size"><?php echo esc_html__( 'of measurable work', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->

</div>
<!-- /wp:group -->

</div>
<!-- /wp:group -->

</div>
<!-- /wp:column -->
<!-- wp:column {"verticalAlignment":"center","width":"54%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:54%">
<!-- wp:paragraph {"className":"doruva-chip"} -->
<p class="doruva-chip"><?php echo esc_html__( 'About us', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"className":"doruva-balance","style":{"spacing":{"margin":{"top":"var:preset|spacing|30"}}}} -->
<h2 class="wp-block-heading doruva-balance" style="margin-top:var(--wp--preset--spacing--30)"><?php echo esc_html__( 'Small enough to care, senior enough to matter.', 'doruva-thema' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"doruva-pretty doruva-muted"} -->
<p class="doruva-pretty doruva-muted"><?php echo esc_html__( 'Write two or three sentences here about the way you work. Keep it concrete: who the reader will talk to, how long it takes and what changes afterwards.', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|40","margin":{"top":"var:preset|spacing|50"}}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group" style="margin-top:var(--wp--preset--spacing--50)">
<!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"},"style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
<div class="wp-block-group">
<!-- wp:paragraph {"className":"doruva-icon doruva-icon\u002d\u002dtarget doruva-icon-badge"} -->
<p class="doruva-icon doruva-icon--target doruva-icon-badge"></p>
<!-- /wp:paragraph -->
<!-- wp:group {"layout":{"type":"flex","orientation":"vertical"},"style":{"spacing":{"blockGap":"0.25rem"}}} -->
<div class="wp-block-group">
<!-- wp:heading {"level":3,"fontSize":"medium","fontFamily":"body","style":{"typography":{"fontWeight":"600"}}} -->
<h3 class="wp-block-heading has-medium-font-size has-body-font-family" style="font-weight:600"><?php echo esc_html__( 'Start with the numbers', 'doruva-thema' ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"fontSize":"small","className":"doruva-muted"} -->
<p class="doruva-muted has-small-font-size"><?php echo esc_html__( 'Before a workshop, we read the data.', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->

</div>
<!-- /wp:group -->
<!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"},"style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
<div class="wp-block-group">
<!-- wp:paragraph {"className":"doruva-icon doruva-icon\u002d\u002dusers-round doruva-icon-badge"} -->
<p class="doruva-icon doruva-icon--users-round doruva-icon-badge"></p>
<!-- /wp:paragraph -->
<!-- wp:group {"layout":{"type":"flex","orientation":"vertical"},"style":{"spacing":{"blockGap":"0.25rem"}}} -->
<div class="wp-block-group">
<!-- wp:heading {"level":3,"fontSize":"medium","fontFamily":"body","style":{"typography":{"fontWeight":"600"}}} -->
<h3 class="wp-block-heading has-medium-font-size has-body-font-family" style="font-weight:600"><?php echo esc_html__( 'Design with the people who do the work', 'doruva-thema' ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"fontSize":"small","className":"doruva-muted"} -->
<p class="doruva-muted has-small-font-size"><?php echo esc_html__( 'Plans written far from the front line rarely survive Monday morning.', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->

</div>
<!-- /wp:group -->
<!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"},"style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
<div class="wp-block-group">
<!-- wp:paragraph {"className":"doruva-icon doruva-icon\u002d\u002dbadge-check doruva-icon-badge"} -->
<p class="doruva-icon doruva-icon--badge-check doruva-icon-badge"></p>
<!-- /wp:paragraph -->
<!-- wp:group {"layout":{"type":"flex","orientation":"vertical"},"style":{"spacing":{"blockGap":"0.25rem"}}} -->
<div class="wp-block-group">
<!-- wp:heading {"level":3,"fontSize":"medium","fontFamily":"body","style":{"typography":{"fontWeight":"600"}}} -->
<h3 class="wp-block-heading has-medium-font-size has-body-font-family" style="font-weight:600"><?php echo esc_html__( 'Leave capability behind', 'doruva-thema' ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"fontSize":"small","className":"doruva-muted"} -->
<p class="doruva-muted has-small-font-size"><?php echo esc_html__( 'Every project ends with a team that can run the new routine without us.', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->

</div>
<!-- /wp:group -->

</div>
<!-- /wp:group -->
<!-- wp:buttons {"style":{"spacing":{"margin":{"top":"var:preset|spacing|50"}}}} -->
<div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--50)">
<!-- wp:button {"className":"is-style-doruva-arrow"} -->
<div class="wp-block-button is-style-doruva-arrow"><a class="wp-block-button__link wp-element-button" href="#"><?php echo esc_html__( 'Our story', 'doruva-thema' ); ?></a></div>
<!-- /wp:button -->

</div>
<!-- /wp:buttons -->

</div>
<!-- /wp:column -->

</div>
<!-- /wp:columns -->

</section>
<!-- /wp:group -->
