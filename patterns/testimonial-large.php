<?php
/**
 * Title: Testimonial: large statement
 * Slug: doruva-thema/testimonial-large
 * Categories: doruva-social, testimonials
 * Keywords: testimonial, quote, review
 * Viewport Width: 1400
 * Description: One large quote with attribution.
 *
 * @package Doruva_Thema
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"},"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained"},"backgroundColor":"surface"} -->
<section class="wp-block-group alignfull has-surface-background-color has-background" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)">
<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns alignwide">
<!-- wp:column {"width":"28%"} -->
<div class="wp-block-column" style="flex-basis:28%">
<!-- wp:paragraph {"className":"is-style-doruva-eyebrow"} -->
<p class="is-style-doruva-eyebrow"><?php echo esc_html__( 'Client voice', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"doruva-icon doruva-icon\u002d\u002dquote is-large"} -->
<p class="doruva-icon doruva-icon--quote is-large"></p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:column -->
<!-- wp:column {"width":"72%"} -->
<div class="wp-block-column" style="flex-basis:72%">
<!-- wp:quote {"className":"is-style-doruva-statement"} -->
<blockquote class="wp-block-quote is-style-doruva-statement">
<!-- wp:paragraph -->
<p><?php echo esc_html__( 'They spent the first two weeks listening. By the end of the quarter our planning meeting took forty minutes instead of a day.', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->
<cite><?php echo esc_html__( 'Name Surname, COO — Company name', 'doruva-thema' ); ?></cite></blockquote>
<!-- /wp:quote -->

</div>
<!-- /wp:column -->

</div>
<!-- /wp:columns -->

</section>
<!-- /wp:group -->
