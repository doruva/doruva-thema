<?php
/**
 * Title: Hero: full-bleed photograph
 * Slug: doruva-thema/hero-fullbleed
 * Categories: doruva-hero, banner
 * Viewport Width: 1400
 * Keywords: hero, photography, full screen, portfolio
 * Description: Full-screen photograph with a giant name and a gentle parallax.
 *
 * @package Doruva_Thema
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:cover {"url":"<?php echo esc_url( doruva_thema_image( 'art-wide.webp' ) ); ?>","dimRatio":40,"customOverlayColor":"#000000","isUserOverlayColor":true,"minHeight":100,"minHeightUnit":"vh","contentPosition":"bottom left","align":"full","className":"doruva-gradient-bottom doruva-parallax doruva-no-reveal","style":{"spacing":{"padding":{"top":"8rem","bottom":"var:preset|spacing|60"},"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-cover alignfull doruva-gradient-bottom doruva-parallax doruva-no-reveal has-custom-content-position is-position-bottom-left" style="margin-top:0;margin-bottom:0;padding-top:8rem;padding-bottom:var(--wp--preset--spacing--60);min-height:100vh"><span aria-hidden="true" class="wp-block-cover__background has-background-dim-40 has-background-dim" style="background-color:#000000"></span><img class="wp-block-cover__image-background" alt="" src="<?php echo esc_url( doruva_thema_image( 'art-wide.webp' ) ); ?>" data-object-fit="cover"/><div class="wp-block-cover__inner-container">
<!-- wp:group {"align":"wide","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide">
<!-- wp:group {"className":"doruva-hero-in","layout":{"type":"flex","orientation":"vertical"},"style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
<div class="wp-block-group doruva-hero-in">
<!-- wp:paragraph {"className":"doruva-index"} -->
<p class="doruva-index"><?php echo esc_html__( 'Name Surname — Photography', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":1,"className":"doruva-mega"} -->
<h1 class="wp-block-heading doruva-mega"><?php echo wp_kses_post( __( 'Waiting for the <em>light</em>.', 'doruva-thema' ) ); ?></h1>
<!-- /wp:heading -->
<!-- wp:columns {"verticalAlignment":"bottom","style":{"spacing":{"margin":{"top":"var:preset|spacing|40"}}}} -->
<div class="wp-block-columns are-vertically-aligned-bottom" style="margin-top:var(--wp--preset--spacing--40)">
<!-- wp:column {"width":"50%"} -->
<div class="wp-block-column" style="flex-basis:50%">
<!-- wp:paragraph {"fontSize":"large","className":"doruva-pretty"} -->
<p class="doruva-pretty has-large-font-size"><?php echo esc_html__( 'Editorial, brand and documentary photography.', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:column -->
<!-- wp:column {"width":"50%"} -->
<div class="wp-block-column" style="flex-basis:50%">
<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"right"}} -->
<div class="wp-block-buttons">
<!-- wp:button {"className":"is-style-doruva-arrow","backgroundColor":"base","textColor":"contrast"} -->
<div class="wp-block-button is-style-doruva-arrow"><a class="wp-block-button__link has-contrast-color has-text-color has-base-background-color has-background wp-element-button" href="#"><?php echo esc_html__( 'Open the gallery', 'doruva-thema' ); ?></a></div>
<!-- /wp:button -->
<!-- wp:button {"className":"is-style-doruva-text"} -->
<div class="wp-block-button is-style-doruva-text"><a class="wp-block-button__link wp-element-button" href="#"><?php echo esc_html__( 'About', 'doruva-thema' ); ?></a></div>
<!-- /wp:button -->

</div>
<!-- /wp:buttons -->

</div>
<!-- /wp:column -->

</div>
<!-- /wp:columns -->

</div>
<!-- /wp:group -->

</div>
<!-- /wp:group -->

</div></div>
<!-- /wp:cover -->
