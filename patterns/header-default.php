<?php
/**
 * Title: Header: logo, navigation and button
 * Slug: doruva-thema/header-default
 * Categories: header
 * Block Types: core/template-part/header
 * Viewport Width: 1400
 * Description: Sticky header with logo, site title, navigation and a call to action.
 *
 * @package Doruva_Thema
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"align":"full","className":"doruva-header doruva-header\u002d\u002dsticky","style":{"spacing":{"padding":{"top":"var:preset|spacing|30","bottom":"var:preset|spacing|30"}},"border":{"bottom":{"color":"var:preset|color|line","width":"1px"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull doruva-header doruva-header--sticky" style="border-bottom-color:var(--wp--preset--color--line);border-bottom-width:1px;padding-top:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--30)">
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
<!-- wp:button {"className":"is-style-doruva-arrow","fontSize":"x-small"} -->
<div class="wp-block-button is-style-doruva-arrow"><a class="wp-block-button__link has-x-small-font-size has-custom-font-size wp-element-button" href="#"><?php echo esc_html__( 'Get in touch', 'doruva-thema' ); ?></a></div>
<!-- /wp:button -->

</div>
<!-- /wp:buttons -->

</div>
<!-- /wp:group -->

</div>
<!-- /wp:group -->

</div>
<!-- /wp:group -->
