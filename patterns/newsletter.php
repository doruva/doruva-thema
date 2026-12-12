<?php
/**
 * Title: Newsletter invitation
 * Slug: doruva-thema/newsletter
 * Categories: doruva-sections, call-to-action
 * Keywords: newsletter, subscribe, email
 * Viewport Width: 1000
 * Description: Card inviting readers to subscribe.
 *
 * @package Doruva_Thema
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained","contentSize":"760px"}} -->
<section class="wp-block-group alignfull" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">
<!-- wp:group {"className":"is-style-doruva-card","backgroundColor":"surface","style":{"border":{"width":"0px","style":"none"}},"layout":{"type":"constrained","contentSize":"560px"}} -->
<div class="wp-block-group is-style-doruva-card has-surface-background-color has-background" style="border-style:none;border-width:0px">
<!-- wp:paragraph {"className":"doruva-icon doruva-icon\u002d\u002dmail"} -->
<p class="doruva-icon doruva-icon--mail"></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"fontSize":"x-large"} -->
<h2 class="wp-block-heading has-x-large-font-size"><?php echo esc_html__( 'Get the next essay by email.', 'doruva-thema' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"doruva-muted"} -->
<p class="doruva-muted"><?php echo esc_html__( 'One email every other Sunday. Unsubscribe with a single click.', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:buttons -->
<div class="wp-block-buttons">
<!-- wp:button {"className":"is-style-doruva-arrow"} -->
<div class="wp-block-button is-style-doruva-arrow"><a class="wp-block-button__link wp-element-button" href="#"><?php echo esc_html__( 'Subscribe', 'doruva-thema' ); ?></a></div>
<!-- /wp:button -->

</div>
<!-- /wp:buttons -->
<!-- wp:paragraph {"fontSize":"x-small","className":"doruva-muted"} -->
<p class="doruva-muted has-x-small-font-size"><?php echo esc_html__( 'Connect this button to your newsletter service.', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->

</section>
<!-- /wp:group -->
