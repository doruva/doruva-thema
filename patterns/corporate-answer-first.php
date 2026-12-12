<?php
/**
 * Title: Corporate: short answer first
 * Slug: doruva-thema/corporate-answer-first
 * Categories: doruva-sections, text
 * Keywords: answer, faq, summary, aeo, intro
 * Viewport Width: 1400
 * Description: A question as the heading and a one-sentence answer, then the detail. Written for readers and for search and AI answers that quote the first sentence.
 *
 * @package Doruva_Thema
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","align":"full","className":"doruva-section","layout":{"type":"constrained","contentSize":"1320px"}} -->
<section class="wp-block-group alignfull doruva-section">
<!-- wp:columns {"className":"alignwide"} -->
<div class="wp-block-columns alignwide">
<!-- wp:column {"width":"40%"} -->
<div class="wp-block-column" style="flex-basis:40%">
<!-- wp:paragraph {"className":"is-style-doruva-eyebrow"} -->
<p class="is-style-doruva-eyebrow"><?php echo esc_html__( 'Short answer', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo wp_kses_post( __( 'What does this service <em>change</em>?', 'doruva-thema' ) ); ?></h2>
<!-- /wp:heading -->
</div>
<!-- /wp:column -->
<!-- wp:column {"width":"60%"} -->
<div class="wp-block-column" style="flex-basis:60%">
<!-- wp:paragraph {"className":"doruva-kicker"} -->
<p class="doruva-kicker"><?php echo esc_html__( 'Answer the question in one sentence a reader could quote: what changes, for whom, and by how much.', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p><?php echo esc_html__( 'Then give the detail: how long it takes, what it costs or how it is priced, and how the result is measured. Numbers with a time frame and a source are more convincing than adjectives.', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
</section>
<!-- /wp:group -->
