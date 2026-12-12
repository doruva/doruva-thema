<?php
/**
 * Title: FAQ: questions and answers
 * Slug: doruva-thema/faq
 * Categories: doruva-sections, text
 * Keywords: faq, questions, accordion, details
 * Viewport Width: 1400
 * Description: Accordion-style questions beside a sticky introduction.
 *
 * @package Doruva_Thema
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"},"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)">
<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|70"}}}} -->
<div class="wp-block-columns alignwide">
<!-- wp:column {"width":"36%"} -->
<div class="wp-block-column" style="flex-basis:36%">
<!-- wp:group {"className":"is-style-doruva-sticky","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-doruva-sticky">
<!-- wp:paragraph {"textColor":"accent","className":"is-style-doruva-eyebrow"} -->
<p class="is-style-doruva-eyebrow has-accent-color has-text-color"><?php echo esc_html__( 'FAQ', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'Questions we hear every week.', 'doruva-thema' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"doruva-muted"} -->
<p class="doruva-muted"><?php echo esc_html__( 'Cannot find your answer? Write to us — a real person replies within one working day.', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:buttons -->
<div class="wp-block-buttons">
<!-- wp:button {"className":"is-style-doruva-text"} -->
<div class="wp-block-button is-style-doruva-text"><a class="wp-block-button__link wp-element-button" href="#"><?php echo esc_html__( 'Contact us', 'doruva-thema' ); ?></a></div>
<!-- /wp:button -->

</div>
<!-- /wp:buttons -->

</div>
<!-- /wp:group -->

</div>
<!-- /wp:column -->
<!-- wp:column {"width":"64%"} -->
<div class="wp-block-column" style="flex-basis:64%">
<!-- wp:group {"style":{"spacing":{"blockGap":"0"},"border":{"top":{"color":"var:preset|color|line","width":"1px"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group" style="border-top-color:var(--wp--preset--color--line);border-top-width:1px">
<!-- wp:details -->
<details class="wp-block-details"><summary><?php echo esc_html__( 'How long does a typical project take?', 'doruva-thema' ); ?></summary>
<!-- wp:paragraph -->
<p><?php echo esc_html__( 'Most projects run between six and twelve weeks. We agree the scope and the end date before we start.', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->
</details>
<!-- /wp:details -->
<!-- wp:details -->
<details class="wp-block-details"><summary><?php echo esc_html__( 'Do you work with small companies?', 'doruva-thema' ); ?></summary>
<!-- wp:paragraph -->
<p><?php echo esc_html__( 'Yes. About a third of our clients have fewer than fifty employees.', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->
</details>
<!-- /wp:details -->
<!-- wp:details -->
<details class="wp-block-details"><summary><?php echo esc_html__( 'How are your fees calculated?', 'doruva-thema' ); ?></summary>
<!-- wp:paragraph -->
<p><?php echo esc_html__( 'We work with fixed fees per phase, so you always know the cost in advance.', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->
</details>
<!-- /wp:details -->
<!-- wp:details -->
<details class="wp-block-details"><summary><?php echo esc_html__( 'Can we start with a small engagement?', 'doruva-thema' ); ?></summary>
<!-- wp:paragraph -->
<p><?php echo esc_html__( 'Our two-week diagnosis is designed exactly for that.', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->
</details>
<!-- /wp:details -->

</div>
<!-- /wp:group -->

</div>
<!-- /wp:column -->

</div>
<!-- /wp:columns -->

</section>
<!-- /wp:group -->
