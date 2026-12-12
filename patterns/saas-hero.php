<?php
/**
 * Title: Hero: product with interface mock-up
 * Slug: doruva-thema/saas-hero
 * Categories: doruva-hero, banner
 * Viewport Width: 1400
 * Keywords: saas, product, dashboard, mockup, hero
 * Description: Centred headline above an interface mock-up built from HTML and CSS, with a floating notification and stat card.
 *
 * @package Doruva_Thema
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"},"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained"},"className":"doruva-mesh doruva-no-reveal"} -->
<section class="wp-block-group alignfull doruva-mesh doruva-no-reveal" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)">
<!-- wp:group {"className":"doruva-hero-in","layout":{"type":"constrained","contentSize":"900px"},"style":{"spacing":{"blockGap":"var:preset|spacing|40"}}} -->
<div class="wp-block-group doruva-hero-in">
<!-- wp:group {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-group">
<!-- wp:paragraph {"className":"doruva-chip is-filled"} -->
<p class="doruva-chip is-filled"><?php echo esc_html__( 'New: 90-day forecast', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->
<!-- wp:heading {"level":1,"textAlign":"center","fontSize":"display","className":"doruva-balance"} -->
<h1 class="wp-block-heading doruva-balance has-display-font-size has-text-align-center"><?php echo wp_kses_post( __( 'Your cash flow, <em>on one screen</em>.', 'doruva-thema' ) ); ?></h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"align":"center","fontSize":"large","className":"doruva-muted doruva-pretty"} -->
<p class="doruva-muted doruva-pretty has-large-font-size has-text-align-center"><?php echo esc_html__( 'Connect banks, invoices and collections. Know your balance before the month ends.', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:buttons {"className":"doruva-magnetic","layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons doruva-magnetic">
<!-- wp:button {"className":"is-style-doruva-arrow"} -->
<div class="wp-block-button is-style-doruva-arrow"><a class="wp-block-button__link wp-element-button" href="#"><?php echo esc_html__( 'Start free trial', 'doruva-thema' ); ?></a></div>
<!-- /wp:button -->
<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="#"><?php echo esc_html__( 'Watch demo', 'doruva-thema' ); ?></a></div>
<!-- /wp:button -->

</div>
<!-- /wp:buttons -->
<!-- wp:paragraph {"align":"center","fontSize":"x-small","className":"doruva-muted"} -->
<p class="doruva-muted has-x-small-font-size has-text-align-center"><?php echo esc_html__( '14 days free · No credit card', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->
<!-- wp:group {"align":"wide","className":"doruva-stack","style":{"spacing":{"margin":{"top":"var:preset|spacing|70"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide doruva-stack" style="margin-top:var(--wp--preset--spacing--70)">
<!-- wp:html -->
<div class="doruva-ui" role="img" aria-label="<?php echo esc_attr__( 'Example dashboard', 'doruva-thema' ); ?>"><div class="doruva-ui__bar"><i></i><i></i><i></i><b>app.example.com</b></div><div class="doruva-ui__body"><div class="doruva-ui__side"><span class="on"><?php echo esc_html__( 'Overview', 'doruva-thema' ); ?></span><span><?php echo esc_html__( 'Cash flow', 'doruva-thema' ); ?></span><span><?php echo esc_html__( 'Invoices', 'doruva-thema' ); ?></span><span><?php echo esc_html__( 'Reports', 'doruva-thema' ); ?></span></div><div class="doruva-ui__main"><div class="doruva-ui__kpis"><div class="doruva-ui__kpi"><?php echo esc_html__( 'Balance', 'doruva-thema' ); ?><strong>$482k</strong><em>+12%</em></div><div class="doruva-ui__kpi"><?php echo esc_html__( 'Receivables', 'doruva-thema' ); ?><strong>$136k</strong><em>-8%</em></div><div class="doruva-ui__kpi"><?php echo esc_html__( 'Avg. days', 'doruva-thema' ); ?><strong>23</strong><em>-4</em></div></div><div class="doruva-ui__chart"><svg viewBox="0 0 300 90" preserveAspectRatio="none" style="color:var(--wp--preset--color--accent)"><defs><linearGradient id="doruva-g<?php echo esc_html__( 'Reports', 'doruva-thema' ); ?>" x1="0" x2="0" y1="0" y2="1"><stop offset="0" stop-color="currentColor" stop-opacity=".25"/><stop offset="1" stop-color="currentColor" stop-opacity="0"/></linearGradient></defs><path d="M0 70 C30 64 45 40 75 46 S120 66 150 40 S205 18 230 26 S270 8 300 12 V90 H0Z" fill="url(#doruva-g<?php echo esc_html__( 'Reports', 'doruva-thema' ); ?>)" style="color:var(--wp--preset--color--accent)"/><path d="M0 70 C30 64 45 40 75 46 S120 66 150 40 S205 18 230 26 S270 8 300 12" fill="none" stroke="var(--wp--preset--color--accent)" stroke-width="2.5"/></svg></div><div class="doruva-ui__rows"><div class="doruva-ui__row"><i></i><u style="--w:78%"></u><b><?php echo esc_html__( 'Customer A', 'doruva-thema' ); ?></b></div><div class="doruva-ui__row"><i></i><u style="--w:52%"></u><b><?php echo esc_html__( 'Customer B', 'doruva-thema' ); ?></b></div><div class="doruva-ui__row"><i></i><u style="--w:34%"></u><b><?php echo esc_html__( 'Customer C', 'doruva-thema' ); ?></b></div></div></div></div></div>
<!-- /wp:html -->
<!-- wp:group {"className":"doruva-pos-bl doruva-nudge-out","layout":{"type":"default"}} -->
<div class="wp-block-group doruva-pos-bl doruva-nudge-out">
<!-- wp:html -->
<div class="doruva-ui-toast"><i></i><?php echo esc_html__( 'Invoice paid — $18,450', 'doruva-thema' ); ?></div>
<!-- /wp:html -->

</div>
<!-- /wp:group -->
<!-- wp:group {"className":"doruva-pos-tr doruva-nudge-up","layout":{"type":"default"}} -->
<div class="wp-block-group doruva-pos-tr doruva-nudge-up">
<!-- wp:group {"className":"doruva-float-card","layout":{"type":"flex","orientation":"vertical"},"style":{"spacing":{"blockGap":"0.15rem"}}} -->
<div class="wp-block-group doruva-float-card">
<!-- wp:paragraph {"className":"doruva-big-num doruva-counter","fontSize":"x-large"} -->
<p class="doruva-big-num doruva-counter has-x-large-font-size">-18</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"fontSize":"x-small","className":"doruva-muted"} -->
<p class="doruva-muted has-x-small-font-size"><?php echo esc_html__( 'days to get paid', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->

</div>
<!-- /wp:group -->

</div>
<!-- /wp:group -->

</section>
<!-- /wp:group -->
