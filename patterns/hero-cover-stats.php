<?php
/**
 * Title: Hero: full screen with stat cards
 * Slug: doruva-thema/hero-cover-stats
 * Categories: doruva-hero, banner
 * Viewport Width: 1400
 * Keywords: hero, cover, stats, counters
 * Description: Full-screen image hero with a gradient, grain and four animated number cards. Pair it with the overlay header.
 *
 * @package Doruva_Thema
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:cover {"url":"<?php echo esc_url( doruva_thema_image( 'art-wide.webp' ) ); ?>","dimRatio":100,"customOverlayColor":"#0b0d10","isUserOverlayColor":true,"minHeight":100,"minHeightUnit":"vh","contentPosition":"bottom left","align":"full","className":"doruva-gradient-bottom doruva-grain","style":{"spacing":{"padding":{"top":"9rem","bottom":"var:preset|spacing|70"},"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-cover alignfull doruva-gradient-bottom doruva-grain has-custom-content-position is-position-bottom-left" style="margin-top:0;margin-bottom:0;padding-top:9rem;padding-bottom:var(--wp--preset--spacing--70);min-height:100vh"><span aria-hidden="true" class="wp-block-cover__background has-background-dim-100 has-background-dim" style="background-color:#0b0d10"></span><img class="wp-block-cover__image-background" alt="" src="<?php echo esc_url( doruva_thema_image( 'art-wide.webp' ) ); ?>" data-object-fit="cover"/><div class="wp-block-cover__inner-container">
<!-- wp:group {"align":"wide","layout":{"type":"default"},"style":{"spacing":{"blockGap":"0"}}} -->
<div class="wp-block-group alignwide">
<!-- wp:group {"className":"doruva-hero-in","layout":{"type":"constrained","contentSize":"980px","justifyContent":"left"},"style":{"spacing":{"blockGap":"var:preset|spacing|40"}}} -->
<div class="wp-block-group doruva-hero-in">
<!-- wp:paragraph {"className":"doruva-chip"} -->
<p class="doruva-chip"><?php echo esc_html__( 'Engineering since 1998', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":1,"fontSize":"display","className":"doruva-balance doruva-text-shadow"} -->
<h1 class="wp-block-heading doruva-balance doruva-text-shadow has-display-font-size"><?php echo esc_html__( 'Built for load. Designed for decades.', 'doruva-thema' ); ?></h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"fontSize":"large","className":"doruva-pretty","style":{"typography":{"lineHeight":"1.5"}}} -->
<p class="doruva-pretty has-large-font-size" style="line-height:1.5"><?php echo esc_html__( 'Structural steel, process plants and automation — engineered, manufactured and commissioned by one accountable team.', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:buttons -->
<div class="wp-block-buttons">
<!-- wp:button {"className":"is-style-doruva-arrow","backgroundColor":"accent","textColor":"on-accent"} -->
<div class="wp-block-button is-style-doruva-arrow"><a class="wp-block-button__link has-on-accent-color has-text-color has-accent-background-color has-background wp-element-button" href="#"><?php echo esc_html__( 'Our capabilities', 'doruva-thema' ); ?></a></div>
<!-- /wp:button -->
<!-- wp:button {"className":"is-style-doruva-text"} -->
<div class="wp-block-button is-style-doruva-text"><a class="wp-block-button__link wp-element-button" href="#"><?php echo esc_html__( 'Reference projects', 'doruva-thema' ); ?></a></div>
<!-- /wp:button -->

</div>
<!-- /wp:buttons -->

</div>
<!-- /wp:group -->
<!-- wp:group {"layout":{"type":"grid","columnCount":4,"minimumColumnWidth":"8rem"},"style":{"spacing":{"margin":{"top":"var:preset|spacing|70"},"blockGap":"var:preset|spacing|30"}}} -->
<div class="wp-block-group" style="margin-top:var(--wp--preset--spacing--70)">
<!-- wp:group {"className":"is-style-doruva-card doruva-glass","style":{"spacing":{"blockGap":"0.2rem","padding":{"top":"var:preset|spacing|30","bottom":"var:preset|spacing|30","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group is-style-doruva-card doruva-glass" style="padding-top:var(--wp--preset--spacing--30);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--30);padding-left:var(--wp--preset--spacing--40)">
<!-- wp:paragraph {"className":"doruva-big-num doruva-counter","fontSize":"x-large","textColor":"accent"} -->
<p class="doruva-big-num doruva-counter has-accent-color has-text-color has-x-large-font-size">26</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"fontSize":"x-small"} -->
<p class="has-x-small-font-size"><?php echo esc_html__( 'years in operation', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->
<!-- wp:group {"className":"is-style-doruva-card doruva-glass","style":{"spacing":{"blockGap":"0.2rem","padding":{"top":"var:preset|spacing|30","bottom":"var:preset|spacing|30","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group is-style-doruva-card doruva-glass" style="padding-top:var(--wp--preset--spacing--30);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--30);padding-left:var(--wp--preset--spacing--40)">
<!-- wp:paragraph {"className":"doruva-big-num doruva-counter","fontSize":"x-large","textColor":"accent"} -->
<p class="doruva-big-num doruva-counter has-accent-color has-text-color has-x-large-font-size">310</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"fontSize":"x-small"} -->
<p class="has-x-small-font-size"><?php echo esc_html__( 'engineers and technicians', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->
<!-- wp:group {"className":"is-style-doruva-card doruva-glass","style":{"spacing":{"blockGap":"0.2rem","padding":{"top":"var:preset|spacing|30","bottom":"var:preset|spacing|30","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group is-style-doruva-card doruva-glass" style="padding-top:var(--wp--preset--spacing--30);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--30);padding-left:var(--wp--preset--spacing--40)">
<!-- wp:paragraph {"className":"doruva-big-num doruva-counter","fontSize":"x-large","textColor":"accent"} -->
<p class="doruva-big-num doruva-counter has-accent-color has-text-color has-x-large-font-size">140</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"fontSize":"x-small"} -->
<p class="has-x-small-font-size"><?php echo esc_html__( 'completed projects', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->
<!-- wp:group {"className":"is-style-doruva-card doruva-glass","style":{"spacing":{"blockGap":"0.2rem","padding":{"top":"var:preset|spacing|30","bottom":"var:preset|spacing|30","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group is-style-doruva-card doruva-glass" style="padding-top:var(--wp--preset--spacing--30);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--30);padding-left:var(--wp--preset--spacing--40)">
<!-- wp:paragraph {"className":"doruva-big-num doruva-counter","fontSize":"x-large","textColor":"accent"} -->
<p class="doruva-big-num doruva-counter has-accent-color has-text-color has-x-large-font-size">14</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"fontSize":"x-small"} -->
<p class="has-x-small-font-size"><?php echo esc_html__( 'countries', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->

</div>
<!-- /wp:group -->

</div>
<!-- /wp:group -->

</div></div>
<!-- /wp:cover -->
