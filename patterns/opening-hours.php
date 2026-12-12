<?php
/**
 * Title: Opening hours
 * Slug: doruva-thema/opening-hours
 * Categories: doruva-sections, contact
 * Keywords: hours, opening, schedule
 * Viewport Width: 900
 * Description: Card with a table of opening hours.
 *
 * @package Doruva_Thema
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">
<!-- wp:group {"layout":{"type":"constrained","contentSize":"520px"}} -->
<div class="wp-block-group">
<!-- wp:group {"className":"is-style-doruva-card doruva-hours","style":{"spacing":{"margin":{"top":"var:preset|spacing|40"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group is-style-doruva-card doruva-hours" style="margin-top:var(--wp--preset--spacing--40)">
<!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><?php echo esc_html__( 'Opening hours', 'doruva-thema' ); ?></h3>
<!-- /wp:heading -->
<!-- wp:table -->
<figure class="wp-block-table"><table class="has-fixed-layout"><tbody><tr><td><?php echo esc_html__( 'Monday – Friday', 'doruva-thema' ); ?></td><td><?php echo esc_html__( '08:30 – 20:00', 'doruva-thema' ); ?></td></tr><tr><td><?php echo esc_html__( 'Saturday', 'doruva-thema' ); ?></td><td><?php echo esc_html__( '09:00 – 16:00', 'doruva-thema' ); ?></td></tr><tr><td><?php echo esc_html__( 'Sunday', 'doruva-thema' ); ?></td><td><?php echo esc_html__( 'Closed', 'doruva-thema' ); ?></td></tr></tbody></table></figure>
<!-- /wp:table -->
<!-- wp:paragraph {"fontSize":"x-small","className":"doruva-muted"} -->
<p class="doruva-muted has-x-small-font-size"><?php echo esc_html__( 'Emergency line open 24/7.', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->

</div>
<!-- /wp:group -->

</section>
<!-- /wp:group -->
