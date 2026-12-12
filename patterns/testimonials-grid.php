<?php
/**
 * Title: Testimonials: three cards
 * Slug: doruva-thema/testimonials-grid
 * Categories: doruva-social, testimonials
 * Keywords: testimonials, reviews, quotes
 * Viewport Width: 1400
 * Description: Three testimonial cards.
 *
 * @package Doruva_Thema
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"},"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)">
<!-- wp:group {"align":"wide","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide">
<!-- wp:paragraph {"textColor":"accent","className":"is-style-doruva-eyebrow"} -->
<p class="is-style-doruva-eyebrow has-accent-color has-text-color"><?php echo esc_html__( 'Reviews', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"style":{"spacing":{"margin":{"bottom":"var:preset|spacing|60"}}}} -->
<h2 class="wp-block-heading" style="margin-bottom:var(--wp--preset--spacing--60)"><?php echo esc_html__( 'What clients say after the invoice.', 'doruva-thema' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:group {"layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"17rem"}} -->
<div class="wp-block-group">
<!-- wp:group {"className":"is-style-doruva-card","layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"},"style":{"spacing":{"blockGap":"var:preset|spacing|40"}}} -->
<div class="wp-block-group is-style-doruva-card">
<!-- wp:paragraph {"fontSize":"medium","className":"doruva-pretty"} -->
<p class="doruva-pretty has-medium-font-size">“<?php echo esc_html__( 'Clear, calm and remarkably practical. The plan is still on our wall a year later.', 'doruva-thema' ); ?>”</p>
<!-- /wp:paragraph -->
<!-- wp:group {"className":"is-style-doruva-rule-top","style":{"spacing":{"blockGap":"0.15rem","margin":{"top":"auto"}}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group is-style-doruva-rule-top" style="margin-top:auto">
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
<!-- wp:group {"className":"is-style-doruva-card","layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"},"style":{"spacing":{"blockGap":"var:preset|spacing|40"}}} -->
<div class="wp-block-group is-style-doruva-card">
<!-- wp:paragraph {"fontSize":"medium","className":"doruva-pretty"} -->
<p class="doruva-pretty has-medium-font-size">“<?php echo esc_html__( 'They challenged our assumptions without ever making it personal.', 'doruva-thema' ); ?>”</p>
<!-- /wp:paragraph -->
<!-- wp:group {"className":"is-style-doruva-rule-top","style":{"spacing":{"blockGap":"0.15rem","margin":{"top":"auto"}}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group is-style-doruva-rule-top" style="margin-top:auto">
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
<!-- wp:group {"className":"is-style-doruva-card","layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"},"style":{"spacing":{"blockGap":"var:preset|spacing|40"}}} -->
<div class="wp-block-group is-style-doruva-card">
<!-- wp:paragraph {"fontSize":"medium","className":"doruva-pretty"} -->
<p class="doruva-pretty has-medium-font-size">“<?php echo esc_html__( 'The first consultants our plant managers asked to keep.', 'doruva-thema' ); ?>”</p>
<!-- /wp:paragraph -->
<!-- wp:group {"className":"is-style-doruva-rule-top","style":{"spacing":{"blockGap":"0.15rem","margin":{"top":"auto"}}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group is-style-doruva-rule-top" style="margin-top:auto">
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

</div>
<!-- /wp:group -->

</section>
<!-- /wp:group -->
