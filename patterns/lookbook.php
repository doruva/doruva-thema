<?php
/**
 * Title: Lookbook: tall image carousel
 * Slug: doruva-thema/lookbook
 * Categories: doruva-sections, gallery
 * Viewport Width: 1400
 * Keywords: lookbook, carousel, fashion, editorial
 * Description: Tall editorial images in an accessible carousel.
 *
 * @package Doruva_Thema
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"},"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)">
<!-- wp:group {"align":"wide","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide">
<!-- wp:columns {"verticalAlignment":"bottom","style":{"spacing":{"margin":{"bottom":"var:preset|spacing|60"},"blockGap":{"left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns are-vertically-aligned-bottom" style="margin-bottom:var(--wp--preset--spacing--60)">
<!-- wp:column {"width":"56%"} -->
<div class="wp-block-column" style="flex-basis:56%">
<!-- wp:paragraph {"className":"doruva-chip"} -->
<p class="doruva-chip"><?php echo esc_html__( 'Lookbook', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"className":"doruva-balance","style":{"spacing":{"margin":{"top":"var:preset|spacing|30"}}}} -->
<h2 class="wp-block-heading doruva-balance" style="margin-top:var(--wp--preset--spacing--30)"><?php echo wp_kses_post( __( 'Six notes on <em>autumn</em>', 'doruva-thema' ) ); ?></h2>
<!-- /wp:heading -->

</div>
<!-- /wp:column -->
<!-- wp:column {"width":"44%"} -->
<div class="wp-block-column" style="flex-basis:44%">
<!-- wp:paragraph {"className":"doruva-muted doruva-pretty"} -->
<p class="doruva-muted doruva-pretty"><?php echo esc_html__( 'Swipe or use the arrows.', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:column -->

</div>
<!-- /wp:columns -->
<!-- wp:group {"className":"doruva-carousel doruva-lookbook","layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group doruva-carousel doruva-lookbook">
<!-- wp:group {"layout":{"type":"flex","orientation":"vertical"},"style":{"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
<div class="wp-block-group">
<!-- wp:image {"sizeSlug":"large","linkDestination":"none","aspectRatio":"2/3","scale":"cover","className":"doruva-zoom"} -->
<figure class="wp-block-image size-large doruva-zoom"><img src="<?php echo esc_url( doruva_thema_image( 'art-portrait-1.webp' ) ); ?>" alt="<?php echo esc_attr__( 'Placeholder artwork', 'doruva-thema' ); ?>" style="aspect-ratio:2/3;object-fit:cover"/></figure>
<!-- /wp:image -->
<!-- wp:group {"layout":{"type":"flex","justifyContent":"space-between"}} -->
<div class="wp-block-group">
<!-- wp:paragraph {"className":"doruva-index"} -->
<p class="doruva-index">Look 01</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"doruva-index doruva-muted"} -->
<p class="doruva-index doruva-muted"><?php echo esc_html__( 'Look description', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->

</div>
<!-- /wp:group -->
<!-- wp:group {"layout":{"type":"flex","orientation":"vertical"},"style":{"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
<div class="wp-block-group">
<!-- wp:image {"sizeSlug":"large","linkDestination":"none","aspectRatio":"2/3","scale":"cover","className":"doruva-zoom"} -->
<figure class="wp-block-image size-large doruva-zoom"><img src="<?php echo esc_url( doruva_thema_image( 'art-portrait-2.webp' ) ); ?>" alt="" style="aspect-ratio:2/3;object-fit:cover"/></figure>
<!-- /wp:image -->
<!-- wp:group {"layout":{"type":"flex","justifyContent":"space-between"}} -->
<div class="wp-block-group">
<!-- wp:paragraph {"className":"doruva-index"} -->
<p class="doruva-index">Look 02</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"doruva-index doruva-muted"} -->
<p class="doruva-index doruva-muted"><?php echo esc_html__( 'Look description', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->

</div>
<!-- /wp:group -->
<!-- wp:group {"layout":{"type":"flex","orientation":"vertical"},"style":{"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
<div class="wp-block-group">
<!-- wp:image {"sizeSlug":"large","linkDestination":"none","aspectRatio":"2/3","scale":"cover","className":"doruva-zoom"} -->
<figure class="wp-block-image size-large doruva-zoom"><img src="<?php echo esc_url( doruva_thema_image( 'art-portrait-3.webp' ) ); ?>" alt="" style="aspect-ratio:2/3;object-fit:cover"/></figure>
<!-- /wp:image -->
<!-- wp:group {"layout":{"type":"flex","justifyContent":"space-between"}} -->
<div class="wp-block-group">
<!-- wp:paragraph {"className":"doruva-index"} -->
<p class="doruva-index">Look 03</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"doruva-index doruva-muted"} -->
<p class="doruva-index doruva-muted"><?php echo esc_html__( 'Look description', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->

</div>
<!-- /wp:group -->
<!-- wp:group {"layout":{"type":"flex","orientation":"vertical"},"style":{"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
<div class="wp-block-group">
<!-- wp:image {"sizeSlug":"large","linkDestination":"none","aspectRatio":"2/3","scale":"cover","className":"doruva-zoom"} -->
<figure class="wp-block-image size-large doruva-zoom"><img src="<?php echo esc_url( doruva_thema_image( 'art-portrait-4.webp' ) ); ?>" alt="" style="aspect-ratio:2/3;object-fit:cover"/></figure>
<!-- /wp:image -->
<!-- wp:group {"layout":{"type":"flex","justifyContent":"space-between"}} -->
<div class="wp-block-group">
<!-- wp:paragraph {"className":"doruva-index"} -->
<p class="doruva-index">Look 04</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"doruva-index doruva-muted"} -->
<p class="doruva-index doruva-muted"><?php echo esc_html__( 'Look description', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->

</div>
<!-- /wp:group -->

</div>
<!-- /wp:group -->

</div>
<!-- /wp:group -->

</section>
<!-- /wp:group -->
