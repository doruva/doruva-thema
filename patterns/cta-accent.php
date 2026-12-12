<?php
/**
 * Title: Call to action: accent band
 * Slug: doruva-thema/cta-accent
 * Categories: doruva-sections, call-to-action
 * Keywords: cta, appointment, banner, accent
 * Viewport Width: 1400
 * Description: Call to action on the accent colour.
 *
 * @package Doruva_Thema
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"},"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained"},"backgroundColor":"accent","textColor":"on-accent","className":"doruva-on-dark"} -->
<section class="wp-block-group alignfull doruva-on-dark has-on-accent-color has-text-color has-accent-background-color has-background" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)">
<!-- wp:columns {"align":"wide","verticalAlignment":"bottom","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns alignwide are-vertically-aligned-bottom">
<!-- wp:column {"width":"62%"} -->
<div class="wp-block-column" style="flex-basis:62%">
<!-- wp:paragraph {"className":"is-style-doruva-eyebrow"} -->
<p class="is-style-doruva-eyebrow"><?php echo esc_html__( 'Appointments', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"fontSize":"xx-large","className":"doruva-balance"} -->
<h2 class="wp-block-heading doruva-balance has-xx-large-font-size"><?php echo esc_html__( 'Book your visit in under a minute.', 'doruva-thema' ); ?></h2>
<!-- /wp:heading -->

</div>
<!-- /wp:column -->
<!-- wp:column {"width":"38%"} -->
<div class="wp-block-column" style="flex-basis:38%">
<!-- wp:paragraph {"className":"doruva-pretty"} -->
<p class="doruva-pretty"><?php echo esc_html__( 'Choose a department and a time that suits you. We will confirm by text message.', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:buttons {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}}} -->
<div class="wp-block-buttons">
<!-- wp:button {"className":"is-style-doruva-arrow","backgroundColor":"base","textColor":"contrast"} -->
<div class="wp-block-button is-style-doruva-arrow"><a class="wp-block-button__link has-contrast-color has-text-color has-base-background-color has-background wp-element-button" href="#"><?php echo esc_html__( 'Book an appointment', 'doruva-thema' ); ?></a></div>
<!-- /wp:button -->
<!-- wp:button {"className":"is-style-doruva-text"} -->
<div class="wp-block-button is-style-doruva-text"><a class="wp-block-button__link wp-element-button" href="#"><?php echo esc_html__( 'Call us', 'doruva-thema' ); ?></a></div>
<!-- /wp:button -->

</div>
<!-- /wp:buttons -->

</div>
<!-- /wp:column -->

</div>
<!-- /wp:columns -->

</section>
<!-- /wp:group -->
