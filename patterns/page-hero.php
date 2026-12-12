<?php
/**
 * Title: Page hero with image
 * Slug: doruva-thema/page-hero
 * Categories: doruva-hero
 * Viewport Width: 1400
 * Keywords: page, title, hero
 * Description: Inner page title with a chip, lead text and a wide rounded image on a soft gradient.
 *
 * @package Doruva_Thema
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|60"},"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained"},"className":"doruva-mesh"} -->
<section class="wp-block-group alignfull doruva-mesh" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--60)">
<!-- wp:group {"align":"wide","layout":{"type":"default"},"style":{"spacing":{"blockGap":"var:preset|spacing|60"}}} -->
<div class="wp-block-group alignwide">
<!-- wp:columns {"verticalAlignment":"bottom","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|70"}}}} -->
<div class="wp-block-columns are-vertically-aligned-bottom">
<!-- wp:column {"width":"62%"} -->
<div class="wp-block-column" style="flex-basis:62%">
<!-- wp:group {"className":"doruva-hero-in","layout":{"type":"flex","orientation":"vertical"},"style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
<div class="wp-block-group doruva-hero-in">
<!-- wp:paragraph {"className":"doruva-chip is-filled"} -->
<p class="doruva-chip is-filled"><?php echo esc_html__( 'About us', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":1,"fontSize":"xx-large","className":"doruva-balance"} -->
<h1 class="wp-block-heading doruva-balance has-xx-large-font-size"><?php echo esc_html__( 'A small team with a long memory.', 'doruva-thema' ); ?></h1>
<!-- /wp:heading -->

</div>
<!-- /wp:group -->

</div>
<!-- /wp:column -->
<!-- wp:column {"width":"38%"} -->
<div class="wp-block-column" style="flex-basis:38%">
<!-- wp:paragraph {"className":"doruva-muted doruva-pretty"} -->
<p class="doruva-muted doruva-pretty"><?php echo esc_html__( 'Two sentences that explain what this page is about and why the reader should keep going.', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:column -->

</div>
<!-- /wp:columns -->
<!-- wp:image {"sizeSlug":"large","linkDestination":"none","aspectRatio":"21/8","scale":"cover","className":"doruva-round"} -->
<figure class="wp-block-image size-large doruva-round"><img src="<?php echo esc_url( doruva_thema_image( 'art-landscape-1.webp' ) ); ?>" alt="<?php echo esc_attr__( 'Abstract composition of arches and a sun', 'doruva-thema' ); ?>" style="aspect-ratio:21/8;object-fit:cover"/></figure>
<!-- /wp:image -->

</div>
<!-- /wp:group -->

</section>
<!-- /wp:group -->
