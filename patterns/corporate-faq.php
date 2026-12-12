<?php
/**
 * Title: Corporate: questions with a side heading
 * Slug: doruva-thema/corporate-faq
 * Categories: doruva-sections, text
 * Keywords: faq, questions, details, accordion
 * Viewport Width: 1400
 * Description: Expandable questions (core Details blocks) next to a heading.
 *
 * @package Doruva_Thema
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","align":"full","className":"doruva-section","backgroundColor":"surface","layout":{"type":"constrained","contentSize":"1320px"}} -->
<section class="wp-block-group alignfull doruva-section has-surface-background-color has-background">
<!-- wp:columns {"className":"alignwide"} -->
<div class="wp-block-columns alignwide">
<!-- wp:column {"width":"38%"} -->
<div class="wp-block-column" style="flex-basis:38%">
<!-- wp:paragraph {"className":"is-style-doruva-eyebrow"} -->
<p class="is-style-doruva-eyebrow"><?php echo esc_html__( 'Questions', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo wp_kses_post( __( 'What clients ask <em>before</em> the first meeting', 'doruva-thema' ) ); ?></h2>
<!-- /wp:heading -->
</div>
<!-- /wp:column -->
<!-- wp:column {"width":"62%"} -->
<div class="wp-block-column" style="flex-basis:62%">
<!-- wp:group {"className":"doruva-faq","layout":{"type":"default"}} -->
<div class="wp-block-group doruva-faq">
<!-- wp:details -->
<details class="wp-block-details"><summary><?php echo esc_html__( 'How long does a project take?', 'doruva-thema' ); ?></summary>
<!-- wp:paragraph -->
<p><?php echo esc_html__( 'Give a range and what it depends on, in two or three sentences.', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->
</details>
<!-- /wp:details -->
<!-- wp:details -->
<details class="wp-block-details"><summary><?php echo esc_html__( 'How is the work priced?', 'doruva-thema' ); ?></summary>
<!-- wp:paragraph -->
<p><?php echo esc_html__( 'Explain the fee model plainly. Readers trust a price range more than “contact us”.', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->
</details>
<!-- /wp:details -->
<!-- wp:details -->
<details class="wp-block-details"><summary><?php echo esc_html__( 'Who will we work with?', 'doruva-thema' ); ?></summary>
<!-- wp:paragraph -->
<p><?php echo esc_html__( 'Name the roles on the team and how much of their time the client gets.', 'doruva-thema' ); ?></p>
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
