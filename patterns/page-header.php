<?php
/**
 * Title: Page header
 * Slug: doruva-thema/page-header
 * Categories: doruva-hero
 * Keywords: title, page, header
 * Viewport Width: 1400
 * Description: Title area for inner pages with a lead paragraph.
 *
 * @package Doruva_Thema
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"0"},"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--70);padding-bottom:0">
<!-- wp:group {"align":"wide","layout":{"type":"default"},"style":{"spacing":{"blockGap":"var:preset|spacing|40"}}} -->
<div class="wp-block-group alignwide">
<!-- wp:paragraph {"textColor":"accent","className":"is-style-doruva-eyebrow"} -->
<p class="is-style-doruva-eyebrow has-accent-color has-text-color"><?php echo esc_html__( 'About us', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:columns {"verticalAlignment":"bottom","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns are-vertically-aligned-bottom">
<!-- wp:column {"width":"60%"} -->
<div class="wp-block-column" style="flex-basis:60%">
<!-- wp:heading {"level":1,"fontSize":"xx-large","className":"doruva-balance"} -->
<h1 class="wp-block-heading doruva-balance has-xx-large-font-size"><?php echo esc_html__( 'A small team with a long memory.', 'doruva-thema' ); ?></h1>
<!-- /wp:heading -->

</div>
<!-- /wp:column -->
<!-- wp:column {"width":"40%"} -->
<div class="wp-block-column" style="flex-basis:40%">
<!-- wp:paragraph {"className":"doruva-muted doruva-pretty"} -->
<p class="doruva-muted doruva-pretty"><?php echo esc_html__( 'Two sentences that explain what this page is about and why the reader should keep going.', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:column -->

</div>
<!-- /wp:columns -->
<!-- wp:separator {"style":{"spacing":{"margin":{"top":"var:preset|spacing|60"}}}} -->
<hr class="wp-block-separator has-alpha-channel-opacity" style="margin-top:var(--wp--preset--spacing--60)"/>
<!-- /wp:separator -->

</div>
<!-- /wp:group -->

</section>
<!-- /wp:group -->
