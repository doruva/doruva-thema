<?php
/**
 * Title: Pricing: three plans
 * Slug: doruva-thema/pricing
 * Categories: doruva-sections
 * Keywords: pricing, plans, prices
 * Viewport Width: 1400
 * Description: Three pricing cards with a highlighted plan.
 *
 * @package Doruva_Thema
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"},"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)">
<!-- wp:group {"align":"wide","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide">
<!-- wp:group {"layout":{"type":"constrained","contentSize":"720px","justifyContent":"left"},"style":{"spacing":{"margin":{"bottom":"var:preset|spacing|60"}}}} -->
<div class="wp-block-group" style="margin-bottom:var(--wp--preset--spacing--60)">
<!-- wp:paragraph {"textColor":"accent","className":"is-style-doruva-eyebrow"} -->
<p class="is-style-doruva-eyebrow has-accent-color has-text-color"><?php echo esc_html__( 'Pricing', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'Simple, fixed fees.', 'doruva-thema' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"doruva-muted"} -->
<p class="doruva-muted"><?php echo esc_html__( 'Every plan starts with a free thirty-minute call. Prices exclude VAT.', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->
<!-- wp:group {"layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"16rem"}} -->
<div class="wp-block-group">
<!-- wp:group {"className":"is-style-doruva-card","layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"},"style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
<div class="wp-block-group is-style-doruva-card">
<!-- wp:paragraph {"textColor":"accent","className":"is-style-doruva-eyebrow"} -->
<p class="is-style-doruva-eyebrow has-accent-color has-text-color"><?php echo esc_html__( 'Diagnosis', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"doruva-price"} -->
<p class="doruva-price"><?php echo esc_html__( '$2,400', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"fontSize":"small","className":"doruva-muted"} -->
<p class="doruva-muted has-small-font-size"><?php echo esc_html__( 'one-off, two weeks', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:separator -->
<hr class="wp-block-separator has-alpha-channel-opacity"/>
<!-- /wp:separator -->
<!-- wp:list {"className":"is-style-doruva-checks","fontSize":"small"} -->
<ul class="wp-block-list is-style-doruva-checks has-small-font-size">
<!-- wp:list-item -->
<li><?php echo esc_html__( 'Data review and interviews', 'doruva-thema' ); ?></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><?php echo esc_html__( 'Findings report', 'doruva-thema' ); ?></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><?php echo esc_html__( 'Prioritised action list', 'doruva-thema' ); ?></li>
<!-- /wp:list-item -->
</ul>
<!-- /wp:list -->
<!-- wp:buttons {"style":{"spacing":{"margin":{"top":"auto"}}}} -->
<div class="wp-block-buttons" style="margin-top:auto">
<!-- wp:button {"className":"is-style-outline","width":100} -->
<div class="wp-block-button is-style-outline has-custom-width wp-block-button__width-100"><a class="wp-block-button__link wp-element-button" href="#"><?php echo esc_html__( 'Book a call', 'doruva-thema' ); ?></a></div>
<!-- /wp:button -->

</div>
<!-- /wp:buttons -->

</div>
<!-- /wp:group -->
<!-- wp:group {"className":"is-style-doruva-card doruva-featured-plan","layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"},"style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
<div class="wp-block-group is-style-doruva-card doruva-featured-plan">
<!-- wp:paragraph {"textColor":"accent","className":"is-style-doruva-eyebrow"} -->
<p class="is-style-doruva-eyebrow has-accent-color has-text-color"><?php echo esc_html__( 'Programme', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"doruva-price"} -->
<p class="doruva-price"><?php echo esc_html__( '$9,800', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"fontSize":"small","className":"doruva-muted"} -->
<p class="doruva-muted has-small-font-size"><?php echo esc_html__( 'per month, 3 months minimum', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:separator -->
<hr class="wp-block-separator has-alpha-channel-opacity"/>
<!-- /wp:separator -->
<!-- wp:list {"className":"is-style-doruva-checks","fontSize":"small"} -->
<ul class="wp-block-list is-style-doruva-checks has-small-font-size">
<!-- wp:list-item -->
<li><?php echo esc_html__( 'Everything in Diagnosis', 'doruva-thema' ); ?></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><?php echo esc_html__( 'Weekly working sessions', 'doruva-thema' ); ?></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><?php echo esc_html__( 'KPI dashboard and routines', 'doruva-thema' ); ?></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><?php echo esc_html__( 'Partner-led delivery', 'doruva-thema' ); ?></li>
<!-- /wp:list-item -->
</ul>
<!-- /wp:list -->
<!-- wp:buttons {"style":{"spacing":{"margin":{"top":"auto"}}}} -->
<div class="wp-block-buttons" style="margin-top:auto">
<!-- wp:button {"width":100} -->
<div class="wp-block-button has-custom-width wp-block-button__width-100"><a class="wp-block-button__link wp-element-button" href="#"><?php echo esc_html__( 'Start a programme', 'doruva-thema' ); ?></a></div>
<!-- /wp:button -->

</div>
<!-- /wp:buttons -->

</div>
<!-- /wp:group -->
<!-- wp:group {"className":"is-style-doruva-card","layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"},"style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
<div class="wp-block-group is-style-doruva-card">
<!-- wp:paragraph {"textColor":"accent","className":"is-style-doruva-eyebrow"} -->
<p class="is-style-doruva-eyebrow has-accent-color has-text-color"><?php echo esc_html__( 'Advisory', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"doruva-price"} -->
<p class="doruva-price"><?php echo esc_html__( '$1,600', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"fontSize":"small","className":"doruva-muted"} -->
<p class="doruva-muted has-small-font-size"><?php echo esc_html__( 'per month', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:separator -->
<hr class="wp-block-separator has-alpha-channel-opacity"/>
<!-- /wp:separator -->
<!-- wp:list {"className":"is-style-doruva-checks","fontSize":"small"} -->
<ul class="wp-block-list is-style-doruva-checks has-small-font-size">
<!-- wp:list-item -->
<li><?php echo esc_html__( 'Monthly board preparation', 'doruva-thema' ); ?></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><?php echo esc_html__( 'On-call senior advice', 'doruva-thema' ); ?></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><?php echo esc_html__( 'Quarterly review', 'doruva-thema' ); ?></li>
<!-- /wp:list-item -->
</ul>
<!-- /wp:list -->
<!-- wp:buttons {"style":{"spacing":{"margin":{"top":"auto"}}}} -->
<div class="wp-block-buttons" style="margin-top:auto">
<!-- wp:button {"className":"is-style-outline","width":100} -->
<div class="wp-block-button is-style-outline has-custom-width wp-block-button__width-100"><a class="wp-block-button__link wp-element-button" href="#"><?php echo esc_html__( 'Ask about advisory', 'doruva-thema' ); ?></a></div>
<!-- /wp:button -->

</div>
<!-- /wp:buttons -->

</div>
<!-- /wp:group -->

</div>
<!-- /wp:group -->

</div>
<!-- /wp:group -->

</section>
<!-- /wp:group -->
