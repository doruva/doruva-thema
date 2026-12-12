<?php
/**
 * Title: Newsletter: rounded band
 * Slug: doruva-thema/newsletter-band
 * Categories: doruva-sections, call-to-action
 * Viewport Width: 1400
 * Keywords: newsletter, subscribe
 * Description: Centred newsletter invitation in a rounded, decorated band.
 *
 * @package Doruva_Thema
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|70"},"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--70)">
<!-- wp:group {"align":"wide","className":"doruva-deco is-rings doruva-on-dark","backgroundColor":"contrast","textColor":"base","style":{"border":{"radius":"24px"},"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70","left":"var:preset|spacing|60","right":"var:preset|spacing|60"}}},"layout":{"type":"constrained","contentSize":"760px"}} -->
<div class="wp-block-group alignwide doruva-deco is-rings doruva-on-dark has-base-color has-text-color has-contrast-background-color has-background" style="border-radius:24px;padding-top:var(--wp--preset--spacing--70);padding-right:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--70);padding-left:var(--wp--preset--spacing--60)">
<!-- wp:group {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-group">
<!-- wp:paragraph {"className":"doruva-chip"} -->
<p class="doruva-chip"><?php echo esc_html__( 'Newsletter', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->
<!-- wp:heading {"textAlign":"center","fontSize":"xx-large","className":"doruva-balance"} -->
<h2 class="wp-block-heading doruva-balance has-xx-large-font-size has-text-align-center"><?php echo esc_html__( 'Get the next essay by email.', 'doruva-thema' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"align":"center","className":"doruva-muted"} -->
<p class="doruva-muted has-text-align-center"><?php echo esc_html__( 'One email every other Sunday. Unsubscribe with a single click.', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"},"style":{"spacing":{"margin":{"top":"var:preset|spacing|40"}}}} -->
<div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--40)">
<!-- wp:button {"className":"is-style-doruva-arrow","backgroundColor":"base","textColor":"contrast"} -->
<div class="wp-block-button is-style-doruva-arrow"><a class="wp-block-button__link has-contrast-color has-text-color has-base-background-color has-background wp-element-button" href="#"><?php echo esc_html__( 'Subscribe', 'doruva-thema' ); ?></a></div>
<!-- /wp:button -->

</div>
<!-- /wp:buttons -->
<!-- wp:paragraph {"align":"center","fontSize":"x-small","className":"doruva-muted"} -->
<p class="doruva-muted has-x-small-font-size has-text-align-center"><?php echo esc_html__( 'Connect this button to your newsletter service.', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->

</section>
<!-- /wp:group -->
