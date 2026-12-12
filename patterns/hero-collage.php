<?php
/**
 * Title: Hero: editorial collage
 * Slug: doruva-thema/hero-collage
 * Categories: doruva-hero, banner
 * Viewport Width: 1400
 * Keywords: hero, collage, fashion, editorial
 * Description: Big serif headline beside an asymmetric two-image collage with vertical text.
 *
 * @package Doruva_Thema
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|70"},"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained"},"className":"doruva-no-reveal"} -->
<section class="wp-block-group alignfull doruva-no-reveal" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--70)">
<!-- wp:columns {"align":"wide","verticalAlignment":"center","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|70"}}}} -->
<div class="wp-block-columns alignwide are-vertically-aligned-center">
<!-- wp:column {"width":"45%"} -->
<div class="wp-block-column" style="flex-basis:45%">
<!-- wp:group {"className":"doruva-hero-in","layout":{"type":"flex","orientation":"vertical"},"style":{"spacing":{"blockGap":"var:preset|spacing|40"}}} -->
<div class="wp-block-group doruva-hero-in">
<!-- wp:paragraph {"className":"doruva-index"} -->
<p class="doruva-index"><?php echo esc_html__( 'Autumn — Winter 2026', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":1,"className":"doruva-giant doruva-balance"} -->
<h1 class="wp-block-heading doruva-giant doruva-balance"><?php echo wp_kses_post( __( 'Quiet <em>luxury</em>, handmade.', 'doruva-thema' ) ); ?></h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"doruva-pretty","fontSize":"medium"} -->
<p class="doruva-pretty has-medium-font-size"><?php echo esc_html__( 'A timeless label designed and sewn in small series.', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:buttons -->
<div class="wp-block-buttons">
<!-- wp:button {"className":"is-style-doruva-arrow"} -->
<div class="wp-block-button is-style-doruva-arrow"><a class="wp-block-button__link wp-element-button" href="#"><?php echo esc_html__( 'Explore the collection', 'doruva-thema' ); ?></a></div>
<!-- /wp:button -->
<!-- wp:button {"className":"is-style-doruva-text"} -->
<div class="wp-block-button is-style-doruva-text"><a class="wp-block-button__link wp-element-button" href="#"><?php echo esc_html__( 'Lookbook', 'doruva-thema' ); ?></a></div>
<!-- /wp:button -->

</div>
<!-- /wp:buttons -->

</div>
<!-- /wp:group -->

</div>
<!-- /wp:column -->
<!-- wp:column {"width":"55%"} -->
<div class="wp-block-column" style="flex-basis:55%">
<!-- wp:columns {"isStackedOnMobile":false,"style":{"spacing":{"blockGap":{"left":"var:preset|spacing|30"}}}} -->
<div class="wp-block-columns is-not-stacked-on-mobile">
<!-- wp:column {"width":"12%","verticalAlignment":"bottom"} -->
<div class="wp-block-column is-vertically-aligned-bottom" style="flex-basis:12%">
<!-- wp:paragraph {"className":"doruva-vertical doruva-index"} -->
<p class="doruva-vertical doruva-index"><?php echo esc_html__( 'Atelier — City', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:column -->
<!-- wp:column {"width":"58%"} -->
<div class="wp-block-column" style="flex-basis:58%">
<!-- wp:group {"className":"doruva-clip","layout":{"type":"default"}} -->
<div class="wp-block-group doruva-clip">
<!-- wp:image {"sizeSlug":"large","linkDestination":"none","aspectRatio":"2/3","scale":"cover"} -->
<figure class="wp-block-image size-large"><img src="<?php echo esc_url( doruva_thema_image( 'art-portrait-1.webp' ) ); ?>" alt="<?php echo esc_attr__( 'Placeholder artwork', 'doruva-thema' ); ?>" style="aspect-ratio:2/3;object-fit:cover"/></figure>
<!-- /wp:image -->

</div>
<!-- /wp:group -->

</div>
<!-- /wp:column -->
<!-- wp:column {"width":"30%","verticalAlignment":"bottom"} -->
<div class="wp-block-column is-vertically-aligned-bottom" style="flex-basis:30%">
<!-- wp:image {"sizeSlug":"large","linkDestination":"none","aspectRatio":"2/3","scale":"cover"} -->
<figure class="wp-block-image size-large"><img src="<?php echo esc_url( doruva_thema_image( 'art-portrait-2.webp' ) ); ?>" alt="" style="aspect-ratio:2/3;object-fit:cover"/><figcaption class="wp-element-caption"><?php echo esc_html__( 'Look 02', 'doruva-thema' ); ?></figcaption></figure>
<!-- /wp:image -->

</div>
<!-- /wp:column -->

</div>
<!-- /wp:columns -->

</div>
<!-- /wp:column -->

</div>
<!-- /wp:columns -->

</section>
<!-- /wp:group -->
