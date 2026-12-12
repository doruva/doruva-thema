<?php
/**
 * Title: Call to action: image with badge
 * Slug: doruva-thema/cta-cover
 * Categories: doruva-sections, call-to-action
 * Viewport Width: 1400
 * Keywords: cta, call to action, cover, badge
 * Description: Large call to action over an image with a rotating badge.
 *
 * @package Doruva_Thema
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:cover {"url":"<?php echo esc_url( doruva_thema_image( 'art-wide.webp' ) ); ?>","dimRatio":70,"customOverlayColor":"#0d0f12","isUserOverlayColor":true,"align":"full","minHeight":520,"className":"doruva-grain","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"},"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-cover alignfull doruva-grain" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80);min-height:520px"><span aria-hidden="true" class="wp-block-cover__background has-background-dim-70 has-background-dim" style="background-color:#0d0f12"></span><img class="wp-block-cover__image-background" alt="" src="<?php echo esc_url( doruva_thema_image( 'art-wide.webp' ) ); ?>" data-object-fit="cover"/><div class="wp-block-cover__inner-container">
<!-- wp:group {"align":"wide","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide">
<!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns are-vertically-aligned-center">
<!-- wp:column {"width":"66%"} -->
<div class="wp-block-column" style="flex-basis:66%">
<!-- wp:paragraph {"className":"doruva-chip"} -->
<p class="doruva-chip"><?php echo esc_html__( 'Next step', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"fontSize":"xx-large","className":"doruva-balance","style":{"spacing":{"margin":{"top":"var:preset|spacing|30"}}}} -->
<h2 class="wp-block-heading doruva-balance has-xx-large-font-size" style="margin-top:var(--wp--preset--spacing--30)"><?php echo esc_html__( 'Tell us where it hurts. We will tell you honestly if we can help.', 'doruva-thema' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"fontSize":"medium","className":"doruva-pretty"} -->
<p class="doruva-pretty has-medium-font-size"><?php echo esc_html__( 'A thirty-minute call, no slides, no obligation.', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:buttons {"style":{"spacing":{"margin":{"top":"var:preset|spacing|40"}}}} -->
<div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--40)">
<!-- wp:button {"className":"is-style-doruva-arrow","backgroundColor":"base","textColor":"contrast"} -->
<div class="wp-block-button is-style-doruva-arrow"><a class="wp-block-button__link has-contrast-color has-text-color has-base-background-color has-background wp-element-button" href="#"><?php echo esc_html__( 'Book a call', 'doruva-thema' ); ?></a></div>
<!-- /wp:button -->
<!-- wp:button {"className":"is-style-doruva-text"} -->
<div class="wp-block-button is-style-doruva-text"><a class="wp-block-button__link wp-element-button" href="#"><?php echo esc_html__( 'Send an email', 'doruva-thema' ); ?></a></div>
<!-- /wp:button -->

</div>
<!-- /wp:buttons -->

</div>
<!-- /wp:column -->
<!-- wp:column {"width":"34%"} -->
<div class="wp-block-column" style="flex-basis:34%">
<!-- wp:group {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-group">
<!-- wp:html -->
<div class="doruva-badge-spin doruva-badge-light" aria-hidden="true"><svg viewBox="0 0 120 120"><circle class="doruva-badge-bg" cx="60" cy="60" r="58"/><g class="doruva-badge-ring"><path id="doruva-bp-2" d="M60,60 m-44,0 a44,44 0 1,1 88,0 a44,44 0 1,1 -88,0" fill="none"/><text><textPath href="#doruva-bp-2"><?php echo esc_html__( 'Free first call • 30 minutes • ', 'doruva-thema' ); ?></textPath></text></g><circle class="doruva-badge-core" cx="60" cy="60" r="24"/><path class="doruva-badge-icon" d="M53 66.5 66.5 53M56 53h10.5v10.5" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" style="stroke:var(--wp--preset--color--on-accent)"/></svg></div>
<!-- /wp:html -->

</div>
<!-- /wp:group -->

</div>
<!-- /wp:column -->

</div>
<!-- /wp:columns -->

</div>
<!-- /wp:group -->

</div></div>
<!-- /wp:cover -->
