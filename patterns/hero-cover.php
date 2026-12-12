<?php
/**
 * Title: Hero: full-bleed image
 * Slug: doruva-thema/hero-cover
 * Categories: doruva-hero, banner
 * Keywords: hero, cover, image
 * Viewport Width: 1400
 * Description: Full-screen image hero with text anchored bottom left.
 *
 * @package Doruva_Thema
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:cover {"url":"<?php echo esc_url( doruva_thema_image( 'art-wide.webp' ) ); ?>","dimRatio":60,"customOverlayColor":"#0b0d10","isUserOverlayColor":true,"minHeight":88,"minHeightUnit":"vh","contentPosition":"bottom left","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"},"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-cover alignfull has-custom-content-position is-position-bottom-left" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70);min-height:88vh"><span aria-hidden="true" class="wp-block-cover__background has-background-dim-60 has-background-dim" style="background-color:#0b0d10"></span><img class="wp-block-cover__image-background" alt="" src="<?php echo esc_url( doruva_thema_image( 'art-wide.webp' ) ); ?>" data-object-fit="cover"/><div class="wp-block-cover__inner-container">
<!-- wp:group {"align":"wide","layout":{"type":"default"},"style":{"spacing":{"blockGap":"0"}}} -->
<div class="wp-block-group alignwide">
<!-- wp:paragraph {"className":"is-style-doruva-eyebrow"} -->
<p class="is-style-doruva-eyebrow"><?php echo esc_html__( 'Engineering since 1998', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":1,"fontSize":"display","className":"doruva-balance","style":{"spacing":{"margin":{"top":"var:preset|spacing|30"}}}} -->
<h1 class="wp-block-heading doruva-balance has-display-font-size" style="margin-top:var(--wp--preset--spacing--30)"><?php echo esc_html__( 'Built for load. Designed for decades.', 'doruva-thema' ); ?></h1>
<!-- /wp:heading -->
<!-- wp:columns {"verticalAlignment":"bottom","style":{"spacing":{"margin":{"top":"var:preset|spacing|50"}}}} -->
<div class="wp-block-columns are-vertically-aligned-bottom" style="margin-top:var(--wp--preset--spacing--50)">
<!-- wp:column {"width":"55%"} -->
<div class="wp-block-column" style="flex-basis:55%">
<!-- wp:paragraph {"fontSize":"large","className":"doruva-pretty"} -->
<p class="doruva-pretty has-large-font-size"><?php echo esc_html__( 'Structural steel, process plants and automation — engineered, manufactured and commissioned by one accountable team.', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:column -->
<!-- wp:column {"width":"45%"} -->
<div class="wp-block-column" style="flex-basis:45%">
<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"right"}} -->
<div class="wp-block-buttons">
<!-- wp:button {"className":"is-style-doruva-arrow","backgroundColor":"base","textColor":"contrast"} -->
<div class="wp-block-button is-style-doruva-arrow"><a class="wp-block-button__link has-contrast-color has-text-color has-base-background-color has-background wp-element-button" href="#"><?php echo esc_html__( 'Our capabilities', 'doruva-thema' ); ?></a></div>
<!-- /wp:button -->
<!-- wp:button {"className":"is-style-doruva-text"} -->
<div class="wp-block-button is-style-doruva-text"><a class="wp-block-button__link wp-element-button" href="#"><?php echo esc_html__( 'Reference projects', 'doruva-thema' ); ?></a></div>
<!-- /wp:button -->

</div>
<!-- /wp:buttons -->

</div>
<!-- /wp:column -->

</div>
<!-- /wp:columns -->

</div>
<!-- /wp:group -->

</div></div>
<!-- /wp:cover -->
