<?php
/**
 * Title: Image wipe with text
 * Slug: doruva-thema/wipe-split
 * Categories: doruva-sections, about
 * Viewport Width: 1400
 * Keywords: image, reveal, wipe, parallax
 * Description: A large image that wipes open beside a heading, text and a fact list.
 *
 * @package Doruva_Thema
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"},"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)">
<!-- wp:columns {"align":"wide","verticalAlignment":"center","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|80"}}}} -->
<div class="wp-block-columns alignwide are-vertically-aligned-center">
<!-- wp:column {"verticalAlignment":"center","width":"45%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:45%">
<!-- wp:group {"className":"doruva-clip doruva-parallax","layout":{"type":"default"}} -->
<div class="wp-block-group doruva-clip doruva-parallax">
<!-- wp:image {"sizeSlug":"large","linkDestination":"none","aspectRatio":"2/3","scale":"cover"} -->
<figure class="wp-block-image size-large"><img src="<?php echo esc_url( doruva_thema_image( 'art-tall-1.webp' ) ); ?>" alt="<?php echo esc_attr__( 'Placeholder artwork', 'doruva-thema' ); ?>" style="aspect-ratio:2/3;object-fit:cover"/></figure>
<!-- /wp:image -->

</div>
<!-- /wp:group -->

</div>
<!-- /wp:column -->
<!-- wp:column {"verticalAlignment":"center","width":"55%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:55%">
<!-- wp:paragraph {"textColor":"accent","className":"doruva-index"} -->
<p class="doruva-index has-accent-color has-text-color"><?php echo esc_html__( 'Featured — 001', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"fontSize":"xx-large","className":"doruva-split doruva-balance","style":{"spacing":{"margin":{"top":"var:preset|spacing|30"}}}} -->
<h2 class="wp-block-heading doruva-split doruva-balance has-xx-large-font-size" style="margin-top:var(--wp--preset--spacing--30)"><?php echo esc_html__( 'Project name, City', 'doruva-thema' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"doruva-pretty"} -->
<p class="doruva-pretty"><?php echo esc_html__( 'Two short sentences about the idea, the site and the materials.', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:list {"className":"is-style-doruva-hairline","fontSize":"small"} -->
<ul class="wp-block-list is-style-doruva-hairline has-small-font-size">
<!-- wp:list-item -->
<li><?php echo esc_html__( 'Year — 2025', 'doruva-thema' ); ?></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><?php echo esc_html__( 'Area — 240 m²', 'doruva-thema' ); ?></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><?php echo esc_html__( 'Material — Stone, lime, chestnut', 'doruva-thema' ); ?></li>
<!-- /wp:list-item -->
</ul>
<!-- /wp:list -->
<!-- wp:buttons {"style":{"spacing":{"margin":{"top":"var:preset|spacing|40"}}}} -->
<div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--40)">
<!-- wp:button {"className":"is-style-doruva-arrow"} -->
<div class="wp-block-button is-style-doruva-arrow"><a class="wp-block-button__link wp-element-button" href="#"><?php echo esc_html__( 'View project', 'doruva-thema' ); ?></a></div>
<!-- /wp:button -->

</div>
<!-- /wp:buttons -->

</div>
<!-- /wp:column -->

</div>
<!-- /wp:columns -->

</section>
<!-- /wp:group -->
