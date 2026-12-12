<?php
/**
 * Title: Hero: layered composition
 * Slug: doruva-thema/hero-layered
 * Categories: doruva-hero, banner
 * Viewport Width: 1400
 * Keywords: hero, layered, badge, avatars
 * Description: Headline with avatars beside a framed image, an inset photo, a floating number card and a rotating badge.
 *
 * @package Doruva_Thema
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|80"},"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained"},"className":"doruva-deco"} -->
<section class="wp-block-group alignfull doruva-deco" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--80)">
<!-- wp:columns {"align":"wide","verticalAlignment":"center","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|80"}}}} -->
<div class="wp-block-columns alignwide are-vertically-aligned-center">
<!-- wp:column {"verticalAlignment":"center","width":"55%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:55%">
<!-- wp:group {"className":"doruva-hero-in","layout":{"type":"flex","orientation":"vertical"},"style":{"spacing":{"blockGap":"var:preset|spacing|40"}}} -->
<div class="wp-block-group doruva-hero-in">
<!-- wp:paragraph {"className":"doruva-chip is-filled"} -->
<p class="doruva-chip is-filled"><?php echo esc_html__( 'Strategy & operations studio', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":1,"fontSize":"display","className":"doruva-balance"} -->
<h1 class="wp-block-heading doruva-balance has-display-font-size"><?php echo wp_kses_post( __( 'Clear decisions for <em>complex</em> organisations.', 'doruva-thema' ) ); ?></h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"is-style-doruva-lead doruva-pretty"} -->
<p class="is-style-doruva-lead doruva-pretty"><?php echo esc_html__( 'We help leadership teams turn ambitious plans into routines people can actually follow — with fewer meetings and better numbers.', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:buttons -->
<div class="wp-block-buttons">
<!-- wp:button {"className":"is-style-doruva-arrow"} -->
<div class="wp-block-button is-style-doruva-arrow"><a class="wp-block-button__link wp-element-button" href="#"><?php echo esc_html__( 'See how we work', 'doruva-thema' ); ?></a></div>
<!-- /wp:button -->
<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="#"><?php echo esc_html__( 'Meet the team', 'doruva-thema' ); ?></a></div>
<!-- /wp:button -->

</div>
<!-- /wp:buttons -->
<!-- wp:group {"layout":{"type":"flex","flexWrap":"wrap","verticalAlignment":"center"},"style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
<div class="wp-block-group">
<!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap"},"className":"doruva-avatars"} -->
<div class="wp-block-group doruva-avatars">
<!-- wp:image {"sizeSlug":"thumbnail","linkDestination":"none","aspectRatio":"1","scale":"cover"} -->
<figure class="wp-block-image size-thumbnail"><img src="<?php echo esc_url( doruva_thema_image( 'art-portrait-1.webp' ) ); ?>" alt="" style="aspect-ratio:1;object-fit:cover"/></figure>
<!-- /wp:image -->
<!-- wp:image {"sizeSlug":"thumbnail","linkDestination":"none","aspectRatio":"1","scale":"cover"} -->
<figure class="wp-block-image size-thumbnail"><img src="<?php echo esc_url( doruva_thema_image( 'art-portrait-2.webp' ) ); ?>" alt="" style="aspect-ratio:1;object-fit:cover"/></figure>
<!-- /wp:image -->
<!-- wp:image {"sizeSlug":"thumbnail","linkDestination":"none","aspectRatio":"1","scale":"cover"} -->
<figure class="wp-block-image size-thumbnail"><img src="<?php echo esc_url( doruva_thema_image( 'art-portrait-3.webp' ) ); ?>" alt="" style="aspect-ratio:1;object-fit:cover"/></figure>
<!-- /wp:image -->

</div>
<!-- /wp:group -->
<!-- wp:group {"layout":{"type":"flex","orientation":"vertical"},"style":{"spacing":{"blockGap":"0.1rem"}}} -->
<div class="wp-block-group">
<!-- wp:paragraph {"className":"doruva-stars","fontSize":"small"} -->
<p class="doruva-stars has-small-font-size">★★★★★</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"fontSize":"x-small","className":"doruva-muted"} -->
<p class="doruva-muted has-x-small-font-size"><?php echo esc_html__( 'Trusted by 140+ leadership teams', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->

</div>
<!-- /wp:group -->

</div>
<!-- /wp:group -->

</div>
<!-- /wp:column -->
<!-- wp:column {"verticalAlignment":"center","width":"45%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:45%">
<!-- wp:group {"className":"doruva-stack","layout":{"type":"default"}} -->
<div class="wp-block-group doruva-stack">
<!-- wp:image {"sizeSlug":"large","linkDestination":"none","aspectRatio":"4/5","scale":"cover","className":"doruva-round doruva-frame"} -->
<figure class="wp-block-image size-large doruva-round doruva-frame"><img src="<?php echo esc_url( doruva_thema_image( 'art-tall-1.webp' ) ); ?>" alt="<?php echo esc_attr__( 'Abstract composition of stacked shapes', 'doruva-thema' ); ?>" style="aspect-ratio:4/5;object-fit:cover"/></figure>
<!-- /wp:image -->
<!-- wp:image {"sizeSlug":"medium","linkDestination":"none","aspectRatio":"1","scale":"cover","className":"doruva-inset-img doruva-round doruva-pos-bl doruva-nudge-out"} -->
<figure class="wp-block-image size-medium doruva-inset-img doruva-round doruva-pos-bl doruva-nudge-out"><img src="<?php echo esc_url( doruva_thema_image( 'art-square-1.webp' ) ); ?>" alt="" style="aspect-ratio:1;object-fit:cover"/></figure>
<!-- /wp:image -->
<!-- wp:group {"className":"doruva-pos-tr doruva-nudge-up","layout":{"type":"default"}} -->
<div class="wp-block-group doruva-pos-tr doruva-nudge-up">
<!-- wp:group {"className":"doruva-float-card","layout":{"type":"flex","orientation":"vertical"},"style":{"spacing":{"blockGap":"0.15rem"}}} -->
<div class="wp-block-group doruva-float-card">
<!-- wp:paragraph {"className":"doruva-big-num doruva-counter","fontSize":"x-large"} -->
<p class="doruva-big-num doruva-counter has-x-large-font-size">92%</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"fontSize":"x-small","className":"doruva-muted"} -->
<p class="doruva-muted has-x-small-font-size"><?php echo esc_html__( 'clients who return', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->

</div>
<!-- /wp:group -->
<!-- wp:group {"className":"doruva-pos-br doruva-nudge-out-r","layout":{"type":"default"}} -->
<div class="wp-block-group doruva-pos-br doruva-nudge-out-r">
<!-- wp:html -->
<div class="doruva-badge-spin " aria-hidden="true"><svg viewBox="0 0 120 120"><circle class="doruva-badge-bg" cx="60" cy="60" r="58"/><g class="doruva-badge-ring"><path id="doruva-bp-1" d="M60,60 m-44,0 a44,44 0 1,1 88,0 a44,44 0 1,1 -88,0" fill="none"/><text><textPath href="#doruva-bp-1"><?php echo esc_html__( 'Strategy • Operations • Since 2012 • ', 'doruva-thema' ); ?></textPath></text></g><circle class="doruva-badge-core" cx="60" cy="60" r="24"/><path class="doruva-badge-icon" d="M53 66.5 66.5 53M56 53h10.5v10.5" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" style="stroke:var(--wp--preset--color--on-accent)"/></svg></div>
<!-- /wp:html -->

</div>
<!-- /wp:group -->

</div>
<!-- /wp:group -->

</div>
<!-- /wp:column -->

</div>
<!-- /wp:columns -->

</section>
<!-- /wp:group -->
