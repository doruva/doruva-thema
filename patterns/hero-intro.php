<?php
/**
 * Title: Hero: personal introduction
 * Slug: doruva-thema/hero-intro
 * Categories: doruva-hero, banner
 * Keywords: hero, intro, personal, blog
 * Viewport Width: 1000
 * Description: Narrow, personal introduction with a round portrait.
 *
 * @package Doruva_Thema
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|50"},"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--50)">
<!-- wp:group {"layout":{"type":"constrained","contentSize":"640px"}} -->
<div class="wp-block-group">
<!-- wp:image {"sizeSlug":"large","linkDestination":"none","aspectRatio":"1","scale":"cover","className":"is-style-rounded doruva-avatar"} -->
<figure class="wp-block-image size-large is-style-rounded doruva-avatar"><img src="<?php echo esc_url( doruva_thema_image( 'art-portrait-3.webp' ) ); ?>" alt="<?php echo esc_attr__( 'Abstract portrait illustration', 'doruva-thema' ); ?>" style="aspect-ratio:1;object-fit:cover"/></figure>
<!-- /wp:image -->
<!-- wp:heading {"level":1,"fontSize":"x-large","style":{"typography":{"lineHeight":"1.25"}}} -->
<h1 class="wp-block-heading has-x-large-font-size" style="line-height:1.25"><?php echo esc_html__( 'Hi, I’m Ada. I write about slow living, small kitchens and long walks.', 'doruva-thema' ); ?></h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"doruva-muted doruva-pretty"} -->
<p class="doruva-muted doruva-pretty"><?php echo esc_html__( 'Notes from a quieter life, every other Sunday. No ads, no tracking — just essays and the occasional recipe.', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:buttons -->
<div class="wp-block-buttons">
<!-- wp:button {"className":"is-style-doruva-arrow"} -->
<div class="wp-block-button is-style-doruva-arrow"><a class="wp-block-button__link wp-element-button" href="#"><?php echo esc_html__( 'Read the latest', 'doruva-thema' ); ?></a></div>
<!-- /wp:button -->

</div>
<!-- /wp:buttons -->

</div>
<!-- /wp:group -->

</section>
<!-- /wp:group -->
