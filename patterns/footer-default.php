<?php
/**
 * Title: Footer: columns
 * Slug: doruva-thema/footer-default
 * Categories: footer
 * Block Types: core/template-part/footer
 * Viewport Width: 1400
 * Description: Footer with brand, link columns and a bottom bar.
 *
 * @package Doruva_Thema
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"div","align":"full","className":"doruva-footer","backgroundColor":"surface","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|50"},"margin":{"top":"0"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull doruva-footer has-surface-background-color has-background" style="margin-top:0;padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--50)">
<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|50"}}}} -->
<div class="wp-block-columns alignwide">
<!-- wp:column {"width":"34%"} -->
<div class="wp-block-column" style="flex-basis:34%">
<!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap"},"style":{"spacing":{"blockGap":"0.75rem"}}} -->
<div class="wp-block-group">
<!-- wp:site-logo {"width":36,"shouldSyncIcon":false} /-->
<!-- wp:site-title {"level":0} /-->

</div>
<!-- /wp:group -->
<!-- wp:paragraph {"fontSize":"small","className":"doruva-muted","style":{"spacing":{"margin":{"top":"var:preset|spacing|30"}}}} -->
<p class="doruva-muted has-small-font-size" style="margin-top:var(--wp--preset--spacing--30)"><?php echo esc_html__( 'A short sentence about who you are, what you do and where you do it.', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:column -->
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:heading {"className":"is-style-doruva-eyebrow","fontSize":"x-small","style":{"spacing":{"margin":{"bottom":"var:preset|spacing|30"}}}} -->
<h2 class="wp-block-heading is-style-doruva-eyebrow has-x-small-font-size" style="margin-bottom:var(--wp--preset--spacing--30)"><?php echo esc_html__( 'Explore', 'doruva-thema' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:list {"className":"doruva-links","fontSize":"small"} -->
<ul class="wp-block-list doruva-links has-small-font-size">
<!-- wp:list-item -->
<li><a href="#"><?php echo esc_html__( 'About', 'doruva-thema' ); ?></a></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><a href="#"><?php echo esc_html__( 'Services', 'doruva-thema' ); ?></a></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><a href="#"><?php echo esc_html__( 'Journal', 'doruva-thema' ); ?></a></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><a href="#"><?php echo esc_html__( 'Contact', 'doruva-thema' ); ?></a></li>
<!-- /wp:list-item -->
</ul>
<!-- /wp:list -->

</div>
<!-- /wp:column -->
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:heading {"className":"is-style-doruva-eyebrow","fontSize":"x-small","style":{"spacing":{"margin":{"bottom":"var:preset|spacing|30"}}}} -->
<h2 class="wp-block-heading is-style-doruva-eyebrow has-x-small-font-size" style="margin-bottom:var(--wp--preset--spacing--30)"><?php echo esc_html__( 'Visit', 'doruva-thema' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><?php echo wp_kses_post( __( 'Office address, street and number<br>Postal code and city', 'doruva-thema' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><?php echo esc_html__( 'Mon–Fri, 09:00–18:00', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:column -->
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:heading {"className":"is-style-doruva-eyebrow","fontSize":"x-small","style":{"spacing":{"margin":{"bottom":"var:preset|spacing|30"}}}} -->
<h2 class="wp-block-heading is-style-doruva-eyebrow has-x-small-font-size" style="margin-bottom:var(--wp--preset--spacing--30)"><?php echo esc_html__( 'Contact', 'doruva-thema' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><?php echo esc_html__( 'hello@example.com', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><?php echo esc_html__( '+90 212 000 00 00', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:column -->

</div>
<!-- /wp:columns -->
<!-- wp:group {"align":"wide","style":{"border":{"top":{"color":"var:preset|color|line","width":"1px"}},"spacing":{"padding":{"top":"var:preset|spacing|40"},"margin":{"top":"var:preset|spacing|60"}}},"fontSize":"x-small","textColor":"muted","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide has-muted-color has-text-color has-x-small-font-size" style="border-top-color:var(--wp--preset--color--line);border-top-width:1px;margin-top:var(--wp--preset--spacing--60);padding-top:var(--wp--preset--spacing--40)">
<!-- wp:paragraph -->
<p>© <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php echo esc_html__( 'Your Company. All rights reserved.', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p><?php echo wp_kses_post( __( 'Built with <a href="https://doruva.com/en/products/wordpress-themes/doruva-thema/">Doruva Thema</a>', 'doruva-thema' ) ); ?></p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->

</div>
<!-- /wp:group -->
