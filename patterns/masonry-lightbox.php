<?php
/**
 * Title: Gallery: masonry with lightbox
 * Slug: doruva-thema/masonry-lightbox
 * Categories: doruva-sections, gallery
 * Viewport Width: 1400
 * Keywords: gallery, masonry, lightbox, photography
 * Description: Masonry gallery; images open in an accessible lightbox with arrow-key navigation.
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
<p class="doruva-chip"><?php echo esc_html__( 'Selection', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"className":"doruva-balance","style":{"spacing":{"margin":{"top":"var:preset|spacing|30"}}}} -->
<h2 class="wp-block-heading doruva-balance" style="margin-top:var(--wp--preset--spacing--30)"><?php echo esc_html__( 'Recent work', 'doruva-thema' ); ?></h2>
<!-- /wp:heading -->

</div>
<!-- /wp:column -->
<!-- wp:column {"width":"44%"} -->
<div class="wp-block-column" style="flex-basis:44%">
<!-- wp:paragraph {"className":"doruva-muted doruva-pretty"} -->
<p class="doruva-muted doruva-pretty"><?php echo esc_html__( 'Click a photo to view it large.', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:column -->

</div>
<!-- /wp:columns -->
<!-- wp:group {"className":"doruva-masonry doruva-lightbox","layout":{"type":"default"}} -->
<div class="wp-block-group doruva-masonry doruva-lightbox">
<!-- wp:image {"sizeSlug":"large","linkDestination":"none","className":"doruva-overlay"} -->
<figure class="wp-block-image size-large doruva-overlay"><img src="<?php echo esc_url( doruva_thema_image( 'art-tall-1.webp' ) ); ?>" alt="<?php echo esc_attr__( 'Placeholder artwork', 'doruva-thema' ); ?>"/><figcaption class="wp-element-caption"><?php echo esc_html__( 'Caption', 'doruva-thema' ); ?></figcaption></figure>
<!-- /wp:image -->
<!-- wp:image {"sizeSlug":"large","linkDestination":"none","className":"doruva-overlay"} -->
<figure class="wp-block-image size-large doruva-overlay"><img src="<?php echo esc_url( doruva_thema_image( 'art-landscape-1.webp' ) ); ?>" alt="<?php echo esc_attr__( 'Placeholder artwork', 'doruva-thema' ); ?>"/><figcaption class="wp-element-caption"><?php echo esc_html__( 'Caption', 'doruva-thema' ); ?></figcaption></figure>
<!-- /wp:image -->
<!-- wp:image {"sizeSlug":"large","linkDestination":"none","className":"doruva-overlay"} -->
<figure class="wp-block-image size-large doruva-overlay"><img src="<?php echo esc_url( doruva_thema_image( 'art-portrait-1.webp' ) ); ?>" alt="<?php echo esc_attr__( 'Placeholder artwork', 'doruva-thema' ); ?>"/><figcaption class="wp-element-caption"><?php echo esc_html__( 'Caption', 'doruva-thema' ); ?></figcaption></figure>
<!-- /wp:image -->
<!-- wp:image {"sizeSlug":"large","linkDestination":"none","className":"doruva-overlay"} -->
<figure class="wp-block-image size-large doruva-overlay"><img src="<?php echo esc_url( doruva_thema_image( 'art-wide.webp' ) ); ?>" alt="<?php echo esc_attr__( 'Placeholder artwork', 'doruva-thema' ); ?>"/><figcaption class="wp-element-caption"><?php echo esc_html__( 'Caption', 'doruva-thema' ); ?></figcaption></figure>
<!-- /wp:image -->
<!-- wp:image {"sizeSlug":"large","linkDestination":"none","className":"doruva-overlay"} -->
<figure class="wp-block-image size-large doruva-overlay"><img src="<?php echo esc_url( doruva_thema_image( 'art-square-1.webp' ) ); ?>" alt="<?php echo esc_attr__( 'Placeholder artwork', 'doruva-thema' ); ?>"/><figcaption class="wp-element-caption"><?php echo esc_html__( 'Caption', 'doruva-thema' ); ?></figcaption></figure>
<!-- /wp:image -->
<!-- wp:image {"sizeSlug":"large","linkDestination":"none","className":"doruva-overlay"} -->
<figure class="wp-block-image size-large doruva-overlay"><img src="<?php echo esc_url( doruva_thema_image( 'art-landscape-2.webp' ) ); ?>" alt="<?php echo esc_attr__( 'Placeholder artwork', 'doruva-thema' ); ?>"/><figcaption class="wp-element-caption"><?php echo esc_html__( 'Caption', 'doruva-thema' ); ?></figcaption></figure>
<!-- /wp:image -->

</div>
<!-- /wp:group -->

</div>
<!-- /wp:group -->

</section>
<!-- /wp:group -->
