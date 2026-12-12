<?php
/**
 * Title: Footer: minimal
 * Slug: doruva-thema/footer-minimal
 * Categories: footer
 * Block Types: core/template-part/footer
 * Viewport Width: 1000
 * Description: One-line footer with copyright and a few links.
 *
 * @package Doruva_Thema
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"align":"full","className":"doruva-footer","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|50"},"margin":{"top":"0"}}},"layout":{"type":"constrained","contentSize":"760px"}} -->
<div class="wp-block-group alignfull doruva-footer" style="margin-top:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--50)">
<!-- wp:group {"style":{"border":{"top":{"color":"var:preset|color|line","width":"1px"}},"spacing":{"padding":{"top":"var:preset|spacing|40"}}},"fontSize":"x-small","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group has-x-small-font-size" style="border-top-color:var(--wp--preset--color--line);border-top-width:1px;padding-top:var(--wp--preset--spacing--40)">
<!-- wp:paragraph {"className":"doruva-muted"} -->
<p class="doruva-muted">© <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php echo esc_html__( 'Your Name', 'doruva-thema' ); ?> · <?php echo wp_kses_post( __( 'Built with <a href="https://doruva.com/en/products/wordpress-themes/doruva-thema/">Doruva Thema</a>', 'doruva-thema' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:group {"layout":{"type":"flex"},"style":{"spacing":{"blockGap":"var:preset|spacing|40"}}} -->
<div class="wp-block-group">
<!-- wp:paragraph -->
<p><a href="#"><?php echo esc_html__( 'About', 'doruva-thema' ); ?></a></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p><a href="#"><?php echo esc_html__( 'Newsletter', 'doruva-thema' ); ?></a></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p><a href="#"><?php echo esc_html__( 'RSS', 'doruva-thema' ); ?></a></p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->

</div>
<!-- /wp:group -->

</div>
<!-- /wp:group -->
