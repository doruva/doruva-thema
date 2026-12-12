<?php
/**
 * Title: Contact: details and image
 * Slug: doruva-thema/contact
 * Categories: doruva-sections, contact
 * Keywords: contact, address, map, phone
 * Viewport Width: 1400
 * Description: Contact details with icons beside an image.
 *
 * @package Doruva_Thema
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"},"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)">
<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|70"}}}} -->
<div class="wp-block-columns alignwide">
<!-- wp:column {"width":"50%"} -->
<div class="wp-block-column" style="flex-basis:50%">
<!-- wp:paragraph {"textColor":"accent","className":"is-style-doruva-eyebrow"} -->
<p class="is-style-doruva-eyebrow has-accent-color has-text-color"><?php echo esc_html__( 'Contact', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'Come and see us.', 'doruva-thema' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"doruva-muted"} -->
<p class="doruva-muted"><?php echo esc_html__( 'Drop by for a coffee or send us a note. We reply within one working day.', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30","margin":{"top":"var:preset|spacing|50"}}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group" style="margin-top:var(--wp--preset--spacing--50)">
<!-- wp:group {"className":"is-style-doruva-rule-top","layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"},"style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
<div class="wp-block-group is-style-doruva-rule-top">
<!-- wp:paragraph {"className":"doruva-icon doruva-icon\u002d\u002dmap-pin is-small"} -->
<p class="doruva-icon doruva-icon--map-pin is-small"></p>
<!-- /wp:paragraph -->
<!-- wp:group {"layout":{"type":"flex","orientation":"vertical"},"style":{"spacing":{"blockGap":"0.2rem"}}} -->
<div class="wp-block-group">
<!-- wp:paragraph {"className":"is-style-doruva-eyebrow doruva-muted"} -->
<p class="is-style-doruva-eyebrow doruva-muted"><?php echo esc_html__( 'Address', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p><?php echo esc_html__( 'Street and number, City', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->

</div>
<!-- /wp:group -->
<!-- wp:group {"className":"is-style-doruva-rule-top","layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"},"style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
<div class="wp-block-group is-style-doruva-rule-top">
<!-- wp:paragraph {"className":"doruva-icon doruva-icon\u002d\u002dphone is-small"} -->
<p class="doruva-icon doruva-icon--phone is-small"></p>
<!-- /wp:paragraph -->
<!-- wp:group {"layout":{"type":"flex","orientation":"vertical"},"style":{"spacing":{"blockGap":"0.2rem"}}} -->
<div class="wp-block-group">
<!-- wp:paragraph {"className":"is-style-doruva-eyebrow doruva-muted"} -->
<p class="is-style-doruva-eyebrow doruva-muted"><?php echo esc_html__( 'Phone', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p><?php echo esc_html__( '+90 212 000 00 00', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->

</div>
<!-- /wp:group -->
<!-- wp:group {"className":"is-style-doruva-rule-top","layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"},"style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
<div class="wp-block-group is-style-doruva-rule-top">
<!-- wp:paragraph {"className":"doruva-icon doruva-icon\u002d\u002dmail is-small"} -->
<p class="doruva-icon doruva-icon--mail is-small"></p>
<!-- /wp:paragraph -->
<!-- wp:group {"layout":{"type":"flex","orientation":"vertical"},"style":{"spacing":{"blockGap":"0.2rem"}}} -->
<div class="wp-block-group">
<!-- wp:paragraph {"className":"is-style-doruva-eyebrow doruva-muted"} -->
<p class="is-style-doruva-eyebrow doruva-muted"><?php echo esc_html__( 'Email', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p><?php echo esc_html__( 'hello@example.com', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->

</div>
<!-- /wp:group -->
<!-- wp:group {"className":"is-style-doruva-rule-top","layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"},"style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
<div class="wp-block-group is-style-doruva-rule-top">
<!-- wp:paragraph {"className":"doruva-icon doruva-icon\u002d\u002dclock is-small"} -->
<p class="doruva-icon doruva-icon--clock is-small"></p>
<!-- /wp:paragraph -->
<!-- wp:group {"layout":{"type":"flex","orientation":"vertical"},"style":{"spacing":{"blockGap":"0.2rem"}}} -->
<div class="wp-block-group">
<!-- wp:paragraph {"className":"is-style-doruva-eyebrow doruva-muted"} -->
<p class="is-style-doruva-eyebrow doruva-muted"><?php echo esc_html__( 'Hours', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p><?php echo esc_html__( 'Mon–Fri, 09:00–18:00', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->

</div>
<!-- /wp:group -->

</div>
<!-- /wp:group -->
<!-- wp:buttons {"style":{"spacing":{"margin":{"top":"var:preset|spacing|50"}}}} -->
<div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--50)">
<!-- wp:button {"className":"is-style-doruva-arrow"} -->
<div class="wp-block-button is-style-doruva-arrow"><a class="wp-block-button__link wp-element-button" href="mailto:hello@example.com"><?php echo esc_html__( 'Write to us', 'doruva-thema' ); ?></a></div>
<!-- /wp:button -->

</div>
<!-- /wp:buttons -->

</div>
<!-- /wp:column -->
<!-- wp:column {"width":"50%"} -->
<div class="wp-block-column" style="flex-basis:50%">
<!-- wp:image {"sizeSlug":"large","linkDestination":"none","aspectRatio":"4/5","scale":"cover"} -->
<figure class="wp-block-image size-large"><img src="<?php echo esc_url( doruva_thema_image( 'art-portrait-1.webp' ) ); ?>" alt="<?php echo esc_attr__( 'Placeholder artwork', 'doruva-thema' ); ?>" style="aspect-ratio:4/5;object-fit:cover"/></figure>
<!-- /wp:image -->

</div>
<!-- /wp:column -->

</div>
<!-- /wp:columns -->

</section>
<!-- /wp:group -->
