<?php
/**
 * Title: Header: with info bar
 * Slug: doruva-thema/header-bar
 * Categories: header
 * Block Types: core/template-part/header
 * Viewport Width: 1400
 * Description: Two-row header with a contact bar above the navigation.
 *
 * @package Doruva_Thema
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"align":"full","className":"doruva-header doruva-header\u002d\u002dsticky","style":{"spacing":{"blockGap":"0"},"border":{"bottom":{"color":"var:preset|color|line","width":"1px"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignfull doruva-header doruva-header--sticky" style="border-bottom-color:var(--wp--preset--color--line);border-bottom-width:1px">
<!-- wp:group {"align":"full","className":"doruva-topbar","backgroundColor":"surface","fontSize":"x-small","style":{"spacing":{"padding":{"top":"0.55rem","bottom":"0.55rem"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull doruva-topbar has-surface-background-color has-background has-x-small-font-size" style="padding-top:0.55rem;padding-bottom:0.55rem">
<!-- wp:group {"align":"wide","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide">
<!-- wp:group {"layout":{"type":"flex"},"style":{"spacing":{"blockGap":"var:preset|spacing|50"}}} -->
<div class="wp-block-group">
<!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap"},"style":{"spacing":{"blockGap":"0.5rem"}}} -->
<div class="wp-block-group">
<!-- wp:paragraph {"className":"doruva-icon doruva-icon\u002d\u002dphone is-small"} -->
<p class="doruva-icon doruva-icon--phone is-small"></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p><?php echo esc_html__( '+90 212 000 00 00', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->
<!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap"},"style":{"spacing":{"blockGap":"0.5rem"}},"className":"doruva-hide-mobile"} -->
<div class="wp-block-group doruva-hide-mobile">
<!-- wp:paragraph {"className":"doruva-icon doruva-icon\u002d\u002dmail is-small"} -->
<p class="doruva-icon doruva-icon--mail is-small"></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p><?php echo esc_html__( 'hello@example.com', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->
<!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap"},"style":{"spacing":{"blockGap":"0.5rem"}},"className":"doruva-hide-mobile"} -->
<div class="wp-block-group doruva-hide-mobile">
<!-- wp:paragraph {"className":"doruva-icon doruva-icon\u002d\u002dclock is-small"} -->
<p class="doruva-icon doruva-icon--clock is-small"></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p><?php echo esc_html__( 'Mon–Fri 08:30–18:00', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->

</div>
<!-- /wp:group -->
<!-- wp:paragraph {"className":"doruva-hide-mobile"} -->
<p class="doruva-hide-mobile"><?php echo esc_html__( 'Istanbul · Ankara · Izmir', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->

</div>
<!-- /wp:group -->
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|30","bottom":"var:preset|spacing|30"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--30)">
<!-- wp:group {"align":"wide","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide">
<!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap"},"style":{"spacing":{"blockGap":"0.75rem"}}} -->
<div class="wp-block-group">
<!-- wp:site-logo {"width":36,"shouldSyncIcon":false} /-->
<!-- wp:site-title {"level":0} /-->

</div>
<!-- /wp:group -->
<!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"right"},"style":{"spacing":{"blockGap":"var:preset|spacing|50"}}} -->
<div class="wp-block-group">
<!-- wp:navigation {"overlayBackgroundColor":"base","overlayTextColor":"contrast","layout":{"type":"flex","justifyContent":"right","flexWrap":"wrap"}} /-->
<!-- wp:buttons {"className":"doruva-hide-mobile"} -->
<div class="wp-block-buttons doruva-hide-mobile">
<!-- wp:button {"className":"is-style-doruva-arrow","fontSize":"x-small","backgroundColor":"accent","textColor":"on-accent"} -->
<div class="wp-block-button is-style-doruva-arrow"><a class="wp-block-button__link has-on-accent-color has-text-color has-accent-background-color has-background has-x-small-font-size has-custom-font-size wp-element-button" href="#"><?php echo esc_html__( 'Request a quote', 'doruva-thema' ); ?></a></div>
<!-- /wp:button -->

</div>
<!-- /wp:buttons -->

</div>
<!-- /wp:group -->

</div>
<!-- /wp:group -->

</div>
<!-- /wp:group -->

</div>
<!-- /wp:group -->
