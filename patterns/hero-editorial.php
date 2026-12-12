<?php
/**
 * Title: Hero: editorial headline
 * Slug: doruva-thema/hero-editorial
 * Categories: doruva-hero, banner
 * Keywords: hero, intro, headline
 * Viewport Width: 1400
 * Description: Very large headline with a hairline meta row, lead text, buttons and a wide image.
 *
 * @package Doruva_Thema
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"},"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)">
<!-- wp:group {"align":"wide","layout":{"type":"default"},"style":{"spacing":{"blockGap":"0"}}} -->
<div class="wp-block-group alignwide">
<!-- wp:group {"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"},"style":{"border":{"bottom":{"color":"var:preset|color|line","width":"1px"}},"spacing":{"padding":{"bottom":"var:preset|spacing|30"}}}} -->
<div class="wp-block-group" style="border-bottom-color:var(--wp--preset--color--line);border-bottom-width:1px;padding-bottom:var(--wp--preset--spacing--30)">
<!-- wp:paragraph {"className":"is-style-doruva-eyebrow"} -->
<p class="is-style-doruva-eyebrow"><?php echo esc_html__( 'Strategy & operations studio', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"doruva-muted","fontSize":"small"} -->
<p class="doruva-muted has-small-font-size"><?php echo esc_html__( 'Est. 2012 — Istanbul', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->
<!-- wp:heading {"level":1,"fontSize":"display","style":{"spacing":{"margin":{"top":"var:preset|spacing|60"}}},"className":"doruva-balance"} -->
<h1 class="wp-block-heading doruva-balance has-display-font-size" style="margin-top:var(--wp--preset--spacing--60)"><?php echo wp_kses_post( __( 'Clear decisions for <em>complex</em> organisations.', 'doruva-thema' ) ); ?></h1>
<!-- /wp:heading -->
<!-- wp:columns {"verticalAlignment":"bottom","style":{"spacing":{"margin":{"top":"var:preset|spacing|50"},"blockGap":{"left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns are-vertically-aligned-bottom" style="margin-top:var(--wp--preset--spacing--50)">
<!-- wp:column {"verticalAlignment":"bottom","width":"58%"} -->
<div class="wp-block-column is-vertically-aligned-bottom" style="flex-basis:58%">
<!-- wp:paragraph {"className":"is-style-doruva-lead doruva-pretty"} -->
<p class="is-style-doruva-lead doruva-pretty"><?php echo esc_html__( 'We help leadership teams turn ambitious plans into routines people can actually follow — with fewer meetings and better numbers.', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:column -->
<!-- wp:column {"verticalAlignment":"bottom","width":"42%"} -->
<div class="wp-block-column is-vertically-aligned-bottom" style="flex-basis:42%">
<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"right"}} -->
<div class="wp-block-buttons">
<!-- wp:button {"className":"is-style-doruva-arrow"} -->
<div class="wp-block-button is-style-doruva-arrow"><a class="wp-block-button__link wp-element-button" href="#"><?php echo esc_html__( 'See how we work', 'doruva-thema' ); ?></a></div>
<!-- /wp:button -->
<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="#"><?php echo esc_html__( 'Selected cases', 'doruva-thema' ); ?></a></div>
<!-- /wp:button -->

</div>
<!-- /wp:buttons -->

</div>
<!-- /wp:column -->

</div>
<!-- /wp:columns -->

</div>
<!-- /wp:group -->
<!-- wp:spacer {"height":"var:preset|spacing|60"} -->
<div style="height:var(--wp--preset--spacing--60)" aria-hidden="true" class="wp-block-spacer"></div>
<!-- /wp:spacer -->
<!-- wp:image {"sizeSlug":"large","linkDestination":"none","align":"wide","aspectRatio":"21/9","scale":"cover"} -->
<figure class="wp-block-image alignwide size-large"><img src="<?php echo esc_url( doruva_thema_image( 'art-landscape-1.webp' ) ); ?>" alt="<?php echo esc_attr__( 'Abstract composition of arches and a sun', 'doruva-thema' ); ?>" style="aspect-ratio:21/9;object-fit:cover"/><figcaption class="wp-element-caption"><?php echo esc_html__( 'Fig. 1 — Placeholder artwork. Replace with your own image.', 'doruva-thema' ); ?></figcaption></figure>
<!-- /wp:image -->

</section>
<!-- /wp:group -->
