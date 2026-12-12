<?php
/**
 * Title: Hero: kinetic headline
 * Slug: doruva-thema/hero-kinetic
 * Categories: doruva-hero, banner
 * Viewport Width: 1400
 * Keywords: hero, kinetic, typography, agency
 * Description: Giant headline whose words rise one by one, with magnetic buttons, a rotating badge and an image that wipes open.
 *
 * @package Doruva_Thema
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|70"},"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained"},"className":"doruva-no-reveal"} -->
<section class="wp-block-group alignfull doruva-no-reveal" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--70)">
<!-- wp:group {"align":"wide","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide">
<!-- wp:group {"layout":{"type":"flex","justifyContent":"space-between","flexWrap":"wrap"}} -->
<div class="wp-block-group">
<!-- wp:paragraph {"className":"doruva-index"} -->
<p class="doruva-index"><?php echo esc_html__( '(01) Studio name — since 2014', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"doruva-index"} -->
<p class="doruva-index"><?php echo esc_html__( 'Brand · Digital · Motion', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->
<!-- wp:heading {"level":1,"className":"doruva-split doruva-giant","style":{"spacing":{"margin":{"top":"var:preset|spacing|50"}}}} -->
<h1 class="wp-block-heading doruva-split doruva-giant" style="margin-top:var(--wp--preset--spacing--50)"><?php echo wp_kses_post( __( 'We give brands a <em>rhythm</em>.', 'doruva-thema' ) ); ?></h1>
<!-- /wp:heading -->
<!-- wp:columns {"verticalAlignment":"bottom","style":{"spacing":{"margin":{"top":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns are-vertically-aligned-bottom" style="margin-top:var(--wp--preset--spacing--60)">
<!-- wp:column {"width":"42%"} -->
<div class="wp-block-column" style="flex-basis:42%">
<!-- wp:paragraph {"fontSize":"large","className":"doruva-pretty","style":{"typography":{"lineHeight":"1.4"}}} -->
<p class="doruva-pretty has-large-font-size" style="line-height:1.4"><?php echo esc_html__( 'An independent design studio. Identities, digital experiences and campaigns — memorable and useful.', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:column -->
<!-- wp:column {"width":"33%"} -->
<div class="wp-block-column" style="flex-basis:33%">
<!-- wp:buttons {"className":"doruva-magnetic"} -->
<div class="wp-block-buttons doruva-magnetic">
<!-- wp:button {"className":"is-style-doruva-arrow"} -->
<div class="wp-block-button is-style-doruva-arrow"><a class="wp-block-button__link wp-element-button" href="#"><?php echo esc_html__( 'See our work', 'doruva-thema' ); ?></a></div>
<!-- /wp:button -->
<!-- wp:button {"className":"is-style-doruva-text"} -->
<div class="wp-block-button is-style-doruva-text"><a class="wp-block-button__link wp-element-button" href="#"><?php echo esc_html__( 'Studio', 'doruva-thema' ); ?></a></div>
<!-- /wp:button -->

</div>
<!-- /wp:buttons -->

</div>
<!-- /wp:column -->
<!-- wp:column {"width":"25%"} -->
<div class="wp-block-column" style="flex-basis:25%">
<!-- wp:group {"layout":{"type":"flex","justifyContent":"right"}} -->
<div class="wp-block-group">
<!-- wp:html -->
<div class="doruva-badge-spin " aria-hidden="true"><svg viewBox="0 0 120 120"><circle class="doruva-badge-bg" cx="60" cy="60" r="58"/><g class="doruva-badge-ring"><path id="doruva-bp-3" d="M60,60 m-44,0 a44,44 0 1,1 88,0 a44,44 0 1,1 -88,0" fill="none"/><text><textPath href="#doruva-bp-3"><?php echo esc_html__( 'Taking new projects • 2026 • ', 'doruva-thema' ); ?></textPath></text></g><circle class="doruva-badge-core" cx="60" cy="60" r="24"/><path class="doruva-badge-icon" d="M53 66.5 66.5 53M56 53h10.5v10.5" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" style="stroke:var(--wp--preset--color--on-accent)"/></svg></div>
<!-- /wp:html -->

</div>
<!-- /wp:group -->

</div>
<!-- /wp:column -->

</div>
<!-- /wp:columns -->

</div>
<!-- /wp:group -->
<!-- wp:group {"align":"wide","className":"doruva-clip doruva-parallax doruva-round","style":{"spacing":{"margin":{"top":"var:preset|spacing|60"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide doruva-clip doruva-parallax doruva-round" style="margin-top:var(--wp--preset--spacing--60)">
<!-- wp:image {"sizeSlug":"large","linkDestination":"none","aspectRatio":"21/9","scale":"cover"} -->
<figure class="wp-block-image size-large"><img src="<?php echo esc_url( doruva_thema_image( 'art-wide.webp' ) ); ?>" alt="<?php echo esc_attr__( 'Placeholder artwork', 'doruva-thema' ); ?>" style="aspect-ratio:21/9;object-fit:cover"/></figure>
<!-- /wp:image -->

</div>
<!-- /wp:group -->

</section>
<!-- /wp:group -->
