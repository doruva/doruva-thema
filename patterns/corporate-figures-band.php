<?php
/**
 * Title: Corporate: dark band with sourced figures
 * Slug: doruva-thema/corporate-figures-band
 * Categories: doruva-social, doruva-sections
 * Keywords: stats, numbers, dark, figures, proof
 * Viewport Width: 1400
 * Description: A deep-tone section with contour artwork and a warm glow, a heading and four figures, each with the context that makes it credible.
 *
 * @package Doruva_Thema
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","align":"full","className":"doruva-section doruva-dusk doruva-contours","backgroundColor":"contrast","layout":{"type":"constrained","contentSize":"1320px"}} -->
<section class="wp-block-group alignfull doruva-section doruva-dusk doruva-contours has-contrast-background-color has-background">
<!-- wp:group {"align":"wide","className":"doruva-tone-dark","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide doruva-tone-dark">
<!-- wp:paragraph {"className":"is-style-doruva-eyebrow"} -->
<p class="is-style-doruva-eyebrow"><?php echo esc_html__( 'In numbers', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo wp_kses_post( __( 'We do not claim what we <em>have not measured.</em>', 'doruva-thema' ) ); ?></h2>
<!-- /wp:heading -->
<!-- wp:columns -->
<div class="wp-block-columns">
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:paragraph {"className":"doruva-kicker"} -->
<p class="doruva-kicker">160+</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p><?php echo esc_html__( 'Projects completed, with the period they cover.', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:paragraph {"className":"doruva-kicker"} -->
<p class="doruva-kicker">71%</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p><?php echo esc_html__( 'Clients who came back, and how that is counted.', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:paragraph {"className":"doruva-kicker"} -->
<p class="doruva-kicker">3.6</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p><?php echo esc_html__( 'The average result, the sample and when it was measured.', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:paragraph {"className":"doruva-kicker"} -->
<p class="doruva-kicker">11</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p><?php echo esc_html__( 'Weeks from first call to decision, on average.', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
