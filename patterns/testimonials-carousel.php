<?php
/**
 * Title: Testimonials: carousel
 * Slug: doruva-thema/testimonials-carousel
 * Categories: doruva-social, testimonials
 * Viewport Width: 1400
 * Keywords: testimonials, carousel, slider, reviews
 * Description: Swipeable testimonial cards with keyboard-accessible arrows and autoplay that pauses on hover.
 *
 * @package Doruva_Thema
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"},"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)">
<!-- wp:group {"align":"wide","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide">
<!-- wp:columns {"verticalAlignment":"bottom","style":{"spacing":{"margin":{"bottom":"var:preset|spacing|60"},"blockGap":{"left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns are-vertically-aligned-bottom" style="margin-bottom:var(--wp--preset--spacing--60)">
<!-- wp:column {"width":"56%"} -->
<div class="wp-block-column" style="flex-basis:56%">
<!-- wp:paragraph {"className":"doruva-chip"} -->
<p class="doruva-chip"><?php echo esc_html__( 'Reviews', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"className":"doruva-balance","style":{"spacing":{"margin":{"top":"var:preset|spacing|30"}}}} -->
<h2 class="wp-block-heading doruva-balance" style="margin-top:var(--wp--preset--spacing--30)"><?php echo esc_html__( 'What clients say after the invoice.', 'doruva-thema' ); ?></h2>
<!-- /wp:heading -->

</div>
<!-- /wp:column -->
<!-- wp:column {"width":"44%"} -->
<div class="wp-block-column" style="flex-basis:44%">

</div>
<!-- /wp:column -->

</div>
<!-- /wp:columns -->
<!-- wp:group {"className":"doruva-carousel","layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group doruva-carousel">
<!-- wp:group {"className":"is-style-doruva-card doruva-quote-card","layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"},"style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
<div class="wp-block-group is-style-doruva-card doruva-quote-card">
<!-- wp:group {"layout":{"type":"flex","justifyContent":"space-between","flexWrap":"nowrap"}} -->
<div class="wp-block-group">
<!-- wp:paragraph {"className":"doruva-quote-mark"} -->
<p class="doruva-quote-mark">“</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"doruva-stars"} -->
<p class="doruva-stars">★★★★★</p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->
<!-- wp:paragraph {"fontSize":"medium","className":"doruva-pretty"} -->
<p class="doruva-pretty has-medium-font-size"><?php echo esc_html__( 'Clear, calm and remarkably practical. The plan is still on our wall a year later.', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:group {"className":"is-style-doruva-rule-top","style":{"spacing":{"margin":{"top":"auto"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group is-style-doruva-rule-top" style="margin-top:auto">
<!-- wp:group {"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group">
<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><strong><?php echo esc_html__( 'Name Surname', 'doruva-thema' ); ?></strong></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"fontSize":"x-small","className":"doruva-muted"} -->
<p class="doruva-muted has-x-small-font-size"><?php echo esc_html__( 'CEO, Company', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->

</div>
<!-- /wp:group -->

</div>
<!-- /wp:group -->
<!-- wp:group {"className":"is-style-doruva-card doruva-quote-card","layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"},"style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
<div class="wp-block-group is-style-doruva-card doruva-quote-card">
<!-- wp:group {"layout":{"type":"flex","justifyContent":"space-between","flexWrap":"nowrap"}} -->
<div class="wp-block-group">
<!-- wp:paragraph {"className":"doruva-quote-mark"} -->
<p class="doruva-quote-mark">“</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"doruva-stars"} -->
<p class="doruva-stars">★★★★★</p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->
<!-- wp:paragraph {"fontSize":"medium","className":"doruva-pretty"} -->
<p class="doruva-pretty has-medium-font-size"><?php echo esc_html__( 'They challenged our assumptions without ever making it personal.', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:group {"className":"is-style-doruva-rule-top","style":{"spacing":{"margin":{"top":"auto"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group is-style-doruva-rule-top" style="margin-top:auto">
<!-- wp:group {"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group">
<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><strong><?php echo esc_html__( 'Name Surname', 'doruva-thema' ); ?></strong></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"fontSize":"x-small","className":"doruva-muted"} -->
<p class="doruva-muted has-x-small-font-size"><?php echo esc_html__( 'Founder, Company', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->

</div>
<!-- /wp:group -->

</div>
<!-- /wp:group -->
<!-- wp:group {"className":"is-style-doruva-card doruva-quote-card","layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"},"style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
<div class="wp-block-group is-style-doruva-card doruva-quote-card">
<!-- wp:group {"layout":{"type":"flex","justifyContent":"space-between","flexWrap":"nowrap"}} -->
<div class="wp-block-group">
<!-- wp:paragraph {"className":"doruva-quote-mark"} -->
<p class="doruva-quote-mark">“</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"doruva-stars"} -->
<p class="doruva-stars">★★★★★</p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->
<!-- wp:paragraph {"fontSize":"medium","className":"doruva-pretty"} -->
<p class="doruva-pretty has-medium-font-size"><?php echo esc_html__( 'The first consultants our plant managers asked to keep.', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:group {"className":"is-style-doruva-rule-top","style":{"spacing":{"margin":{"top":"auto"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group is-style-doruva-rule-top" style="margin-top:auto">
<!-- wp:group {"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group">
<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><strong><?php echo esc_html__( 'Name Surname', 'doruva-thema' ); ?></strong></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"fontSize":"x-small","className":"doruva-muted"} -->
<p class="doruva-muted has-x-small-font-size"><?php echo esc_html__( 'Operations director, Company', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->

</div>
<!-- /wp:group -->

</div>
<!-- /wp:group -->
<!-- wp:group {"className":"is-style-doruva-card doruva-quote-card","layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"},"style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
<div class="wp-block-group is-style-doruva-card doruva-quote-card">
<!-- wp:group {"layout":{"type":"flex","justifyContent":"space-between","flexWrap":"nowrap"}} -->
<div class="wp-block-group">
<!-- wp:paragraph {"className":"doruva-quote-mark"} -->
<p class="doruva-quote-mark">“</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"doruva-stars"} -->
<p class="doruva-stars">★★★★★</p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->
<!-- wp:paragraph {"fontSize":"medium","className":"doruva-pretty"} -->
<p class="doruva-pretty has-medium-font-size"><?php echo esc_html__( 'They spent the first two weeks listening. By the end of the quarter our planning meeting took forty minutes instead of a day.', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:group {"className":"is-style-doruva-rule-top","style":{"spacing":{"margin":{"top":"auto"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group is-style-doruva-rule-top" style="margin-top:auto">
<!-- wp:group {"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group">
<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><strong><?php echo esc_html__( 'Name Surname', 'doruva-thema' ); ?></strong></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"fontSize":"x-small","className":"doruva-muted"} -->
<p class="doruva-muted has-x-small-font-size"><?php echo esc_html__( 'COO, Company', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->

</div>
<!-- /wp:group -->

</div>
<!-- /wp:group -->

</div>
<!-- /wp:group -->

</div>
<!-- /wp:group -->

</section>
<!-- /wp:group -->
