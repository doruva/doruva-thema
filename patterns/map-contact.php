<?php
/**
 * Title: Contact: cards, map and hours
 * Slug: doruva-thema/map-contact
 * Categories: doruva-sections, contact
 * Viewport Width: 1400
 * Keywords: contact, map, hours, address
 * Description: Four contact cards, a stylised map placeholder with a pin and an opening-hours card.
 *
 * @package Doruva_Thema
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"},"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)">
<!-- wp:group {"align":"wide","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide">
<!-- wp:group {"layout":{"type":"grid","columnCount":4,"minimumColumnWidth":"13rem"},"style":{"spacing":{"blockGap":"var:preset|spacing|30","margin":{"bottom":"var:preset|spacing|60"}}}} -->
<div class="wp-block-group" style="margin-bottom:var(--wp--preset--spacing--60)">
<!-- wp:group {"className":"is-style-doruva-card doruva-lift","layout":{"type":"flex","orientation":"vertical"},"style":{"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
<div class="wp-block-group is-style-doruva-card doruva-lift">
<!-- wp:paragraph {"className":"doruva-icon doruva-icon\u002d\u002dphone doruva-icon-badge"} -->
<p class="doruva-icon doruva-icon--phone doruva-icon-badge"></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"is-style-doruva-eyebrow doruva-muted","style":{"spacing":{"margin":{"top":"var:preset|spacing|20"}}}} -->
<p class="is-style-doruva-eyebrow doruva-muted" style="margin-top:var(--wp--preset--spacing--20)"><?php echo esc_html__( 'Phone', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"fontSize":"medium"} -->
<p class="has-medium-font-size"><?php echo esc_html__( '+90 212 000 00 00', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->
<!-- wp:group {"className":"is-style-doruva-card doruva-lift","layout":{"type":"flex","orientation":"vertical"},"style":{"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
<div class="wp-block-group is-style-doruva-card doruva-lift">
<!-- wp:paragraph {"className":"doruva-icon doruva-icon\u002d\u002dmail doruva-icon-badge"} -->
<p class="doruva-icon doruva-icon--mail doruva-icon-badge"></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"is-style-doruva-eyebrow doruva-muted","style":{"spacing":{"margin":{"top":"var:preset|spacing|20"}}}} -->
<p class="is-style-doruva-eyebrow doruva-muted" style="margin-top:var(--wp--preset--spacing--20)"><?php echo esc_html__( 'Email', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"fontSize":"medium"} -->
<p class="has-medium-font-size"><?php echo esc_html__( 'hello@example.com', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->
<!-- wp:group {"className":"is-style-doruva-card doruva-lift","layout":{"type":"flex","orientation":"vertical"},"style":{"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
<div class="wp-block-group is-style-doruva-card doruva-lift">
<!-- wp:paragraph {"className":"doruva-icon doruva-icon\u002d\u002dmap-pin doruva-icon-badge"} -->
<p class="doruva-icon doruva-icon--map-pin doruva-icon-badge"></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"is-style-doruva-eyebrow doruva-muted","style":{"spacing":{"margin":{"top":"var:preset|spacing|20"}}}} -->
<p class="is-style-doruva-eyebrow doruva-muted" style="margin-top:var(--wp--preset--spacing--20)"><?php echo esc_html__( 'Address', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"fontSize":"medium"} -->
<p class="has-medium-font-size"><?php echo esc_html__( 'Street and number, City', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->
<!-- wp:group {"className":"is-style-doruva-card doruva-lift","layout":{"type":"flex","orientation":"vertical"},"style":{"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
<div class="wp-block-group is-style-doruva-card doruva-lift">
<!-- wp:paragraph {"className":"doruva-icon doruva-icon\u002d\u002dclock doruva-icon-badge"} -->
<p class="doruva-icon doruva-icon--clock doruva-icon-badge"></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"is-style-doruva-eyebrow doruva-muted","style":{"spacing":{"margin":{"top":"var:preset|spacing|20"}}}} -->
<p class="is-style-doruva-eyebrow doruva-muted" style="margin-top:var(--wp--preset--spacing--20)"><?php echo esc_html__( 'Hours', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"fontSize":"medium"} -->
<p class="has-medium-font-size"><?php echo esc_html__( 'Mon–Fri, 09:00–18:00', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->

</div>
<!-- /wp:group -->
<!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"var:preset|spacing|50"}}}} -->
<div class="wp-block-columns">
<!-- wp:column {"width":"62%"} -->
<div class="wp-block-column" style="flex-basis:62%">
<!-- wp:group {"className":"doruva-stack doruva-map","layout":{"type":"default"}} -->
<div class="wp-block-group doruva-stack doruva-map">
<!-- wp:image {"sizeSlug":"large","linkDestination":"none","aspectRatio":"16/10","scale":"cover"} -->
<figure class="wp-block-image size-large"><img src="<?php echo esc_url( doruva_thema_image( 'art-map.webp' ) ); ?>" alt="<?php echo esc_attr__( 'Stylised map placeholder', 'doruva-thema' ); ?>" style="aspect-ratio:16/10;object-fit:cover"/></figure>
<!-- /wp:image -->
<!-- wp:group {"className":"doruva-pos-c","layout":{"type":"flex","orientation":"vertical","justifyContent":"center"},"style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
<div class="wp-block-group doruva-pos-c">
<!-- wp:paragraph {"className":"doruva-pin"} -->
<p class="doruva-pin"></p>
<!-- /wp:paragraph -->
<!-- wp:group {"className":"doruva-float-card","layout":{"type":"default"}} -->
<div class="wp-block-group doruva-float-card">
<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><strong><?php echo esc_html__( 'Your Company', 'doruva-thema' ); ?></strong></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"fontSize":"x-small","className":"doruva-muted"} -->
<p class="doruva-muted has-x-small-font-size"><?php echo esc_html__( 'Street and number, City', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->

</div>
<!-- /wp:group -->

</div>
<!-- /wp:group -->

</div>
<!-- /wp:column -->
<!-- wp:column {"width":"38%"} -->
<div class="wp-block-column" style="flex-basis:38%">
<!-- wp:group {"className":"is-style-doruva-card doruva-hours","style":{"spacing":{"margin":{"top":"0"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group is-style-doruva-card doruva-hours" style="margin-top:0">
<!-- wp:heading {"fontSize":"large"} -->
<h2 class="wp-block-heading has-large-font-size"><?php echo esc_html__( 'Opening hours', 'doruva-thema' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:table -->
<figure class="wp-block-table"><table class="has-fixed-layout"><tbody><tr><td><?php echo esc_html__( 'Monday – Friday', 'doruva-thema' ); ?></td><td><?php echo esc_html__( '08:30 – 20:00', 'doruva-thema' ); ?></td></tr><tr><td><?php echo esc_html__( 'Saturday', 'doruva-thema' ); ?></td><td><?php echo esc_html__( '09:00 – 16:00', 'doruva-thema' ); ?></td></tr><tr><td><?php echo esc_html__( 'Sunday', 'doruva-thema' ); ?></td><td><?php echo esc_html__( 'Closed', 'doruva-thema' ); ?></td></tr></tbody></table></figure>
<!-- /wp:table -->

</div>
<!-- /wp:group -->
<!-- wp:buttons {"style":{"spacing":{"margin":{"top":"var:preset|spacing|40"}}}} -->
<div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--40)">
<!-- wp:button {"className":"is-style-doruva-arrow"} -->
<div class="wp-block-button is-style-doruva-arrow"><a class="wp-block-button__link wp-element-button" href="mailto:hello@example.com"><?php echo esc_html__( 'Write to us', 'doruva-thema' ); ?></a></div>
<!-- /wp:button -->

</div>
<!-- /wp:buttons -->

</div>
<!-- /wp:column -->

</div>
<!-- /wp:columns -->

</div>
<!-- /wp:group -->

</section>
<!-- /wp:group -->
