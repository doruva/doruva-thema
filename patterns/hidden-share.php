<?php
/**
 * Title: Share links
 * Slug: doruva-thema/hidden-share
 * Inserter: no
 * Description: Share links (completed by the theme script).
 *
 * @package Doruva_Thema
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"layout":{"type":"flex","flexWrap":"wrap","verticalAlignment":"center"},"className":"doruva-share","style":{"spacing":{"blockGap":"0.5rem","margin":{"top":"var:preset|spacing|40"}}}} -->
<div class="wp-block-group doruva-share" style="margin-top:var(--wp--preset--spacing--40)">
<!-- wp:paragraph {"className":"is-style-doruva-eyebrow doruva-muted"} -->
<p class="is-style-doruva-eyebrow doruva-muted"><?php echo esc_html__( 'Share', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p><a href="#">X</a></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p><a href="#">LinkedIn</a></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p><a href="#">WhatsApp</a></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p><a href="#"><?php echo esc_html__( 'Email', 'doruva-thema' ); ?></a></p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->
