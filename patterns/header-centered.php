<?php
/**
 * Title: Header: centered masthead
 * Slug: doruva-thema/header-centered
 * Categories: header
 * Block Types: core/template-part/header
 * Viewport Width: 1400
 * Description: Magazine masthead with a large centered title and navigation row.
 *
 * @package Doruva_Thema
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"align":"full","className":"doruva-header","style":{"spacing":{"padding":{"top":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|30"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull doruva-header" style="padding-top:var(--wp--preset--spacing--40)">
<!-- wp:group {"align":"wide","layout":{"type":"default"},"style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
<div class="wp-block-group alignwide">
<!-- wp:columns {"verticalAlignment":"center","isStackedOnMobile":false} -->
<div class="wp-block-columns are-vertically-aligned-center is-not-stacked-on-mobile">
<!-- wp:column {"verticalAlignment":"center","width":"25%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:25%">
<!-- wp:paragraph {"fontSize":"x-small","className":"doruva-muted doruva-hide-mobile"} -->
<p class="doruva-muted doruva-hide-mobile has-x-small-font-size"><?php echo esc_html__( 'Independent stories, published weekly', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:column -->
<!-- wp:column {"verticalAlignment":"center","width":"50%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:50%">
<!-- wp:site-title {"level":0,"textAlign":"center","fontSize":"xx-large"} /-->

</div>
<!-- /wp:column -->
<!-- wp:column {"verticalAlignment":"center","width":"25%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:25%">
<!-- wp:buttons {"className":"doruva-hide-mobile"} -->
<div class="wp-block-buttons doruva-hide-mobile">
<!-- wp:button {"className":"is-style-outline","fontSize":"x-small"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link has-x-small-font-size has-custom-font-size wp-element-button" href="#"><?php echo esc_html__( 'Subscribe', 'doruva-thema' ); ?></a></div>
<!-- /wp:button -->

</div>
<!-- /wp:buttons -->

</div>
<!-- /wp:column -->

</div>
<!-- /wp:columns -->
<!-- wp:group {"style":{"border":{"top":{"color":"var:preset|color|contrast","width":"1px"},"bottom":{"color":"var:preset|color|line","width":"1px"}},"spacing":{"padding":{"top":"0.6rem","bottom":"0.6rem"}}},"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-group" style="border-top-color:var(--wp--preset--color--contrast);border-top-width:1px;border-bottom-color:var(--wp--preset--color--line);border-bottom-width:1px;padding-top:0.6rem;padding-bottom:0.6rem">
<!-- wp:navigation {"overlayBackgroundColor":"base","overlayTextColor":"contrast","layout":{"type":"flex","justifyContent":"center","flexWrap":"wrap"},"style":{"spacing":{"blockGap":"var:preset|spacing|50"}}} /-->

</div>
<!-- /wp:group -->

</div>
<!-- /wp:group -->

</div>
<!-- /wp:group -->
