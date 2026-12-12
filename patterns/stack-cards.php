<?php
/**
 * Title: Services: sticky stacking cards
 * Slug: doruva-thema/stack-cards
 * Categories: doruva-sections, services
 * Viewport Width: 1400
 * Keywords: sticky, stacking, cards, services
 * Description: Large cards that stack on top of each other while scrolling.
 *
 * @package Doruva_Thema
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"},"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)">
<!-- wp:group {"align":"wide","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide">
<!-- wp:columns {"verticalAlignment":"bottom","style":{"spacing":{"margin":{"bottom":"var:preset|spacing|60"},"blockGap":{"left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns are-vertically-aligned-bottom" style="margin-bottom:var(--wp--preset--spacing--60)">
<!-- wp:column {"width":"56%"} -->
<div class="wp-block-column" style="flex-basis:56%">
<!-- wp:paragraph {"className":"doruva-chip"} -->
<p class="doruva-chip"><?php echo esc_html__( 'Services', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"className":"doruva-balance","style":{"spacing":{"margin":{"top":"var:preset|spacing|30"}}}} -->
<h2 class="wp-block-heading doruva-balance" style="margin-top:var(--wp--preset--spacing--30)"><?php echo esc_html__( 'Four disciplines, one table.', 'doruva-thema' ); ?></h2>
<!-- /wp:heading -->

</div>
<!-- /wp:column -->
<!-- wp:column {"width":"44%"} -->
<div class="wp-block-column" style="flex-basis:44%">
<!-- wp:paragraph {"className":"doruva-muted doruva-pretty"} -->
<p class="doruva-muted doruva-pretty"><?php echo esc_html__( 'Strategy, design and technology in one team.', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:column -->

</div>
<!-- /wp:columns -->
<!-- wp:group {"className":"doruva-stack-cards","layout":{"type":"default"}} -->
<div class="wp-block-group doruva-stack-cards">
<!-- wp:group {"className":"doruva-tile","backgroundColor":"surface","style":{"border":{"radius":"var(--wp--custom--radius--large)"},"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|50","right":"var:preset|spacing|50"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group doruva-tile has-surface-background-color has-background" style="border-radius:var(--wp--custom--radius--large);padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--50)">
<!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns are-vertically-aligned-center">
<!-- wp:column {"width":"50%"} -->
<div class="wp-block-column" style="flex-basis:50%">
<!-- wp:paragraph {"className":"doruva-index"} -->
<p class="doruva-index">01 / 03</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":3,"fontSize":"xx-large","style":{"spacing":{"margin":{"top":"var:preset|spacing|40"}},"typography":{"lineHeight":"1"}}} -->
<h3 class="wp-block-heading has-xx-large-font-size" style="margin-top:var(--wp--preset--spacing--40);line-height:1"><?php echo esc_html__( 'Brand identity', 'doruva-thema' ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"doruva-pretty"} -->
<p class="doruva-pretty"><?php echo esc_html__( 'From name to logo, from typeface to tone of voice.', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:group {"layout":{"type":"flex","flexWrap":"wrap"},"style":{"spacing":{"blockGap":"0.4rem"}}} -->
<div class="wp-block-group">
<!-- wp:paragraph {"className":"doruva-chip"} -->
<p class="doruva-chip"><?php echo esc_html__( 'Strategy', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"doruva-chip"} -->
<p class="doruva-chip"><?php echo esc_html__( 'Logo', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"doruva-chip"} -->
<p class="doruva-chip"><?php echo esc_html__( 'Typography', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->

</div>
<!-- /wp:column -->
<!-- wp:column {"width":"50%"} -->
<div class="wp-block-column" style="flex-basis:50%">
<!-- wp:image {"sizeSlug":"large","linkDestination":"none","aspectRatio":"4/3","scale":"cover","className":"doruva-round"} -->
<figure class="wp-block-image size-large doruva-round"><img src="<?php echo esc_url( doruva_thema_image( 'art-landscape-1.webp' ) ); ?>" alt="<?php echo esc_attr__( 'Placeholder artwork', 'doruva-thema' ); ?>" style="aspect-ratio:4/3;object-fit:cover"/></figure>
<!-- /wp:image -->

</div>
<!-- /wp:column -->

</div>
<!-- /wp:columns -->

</div>
<!-- /wp:group -->
<!-- wp:group {"className":"doruva-tile doruva-on-dark","backgroundColor":"contrast","textColor":"base","style":{"border":{"radius":"var(--wp--custom--radius--large)"},"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|50","right":"var:preset|spacing|50"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group doruva-tile doruva-on-dark has-base-color has-text-color has-contrast-background-color has-background" style="border-radius:var(--wp--custom--radius--large);padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--50)">
<!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns are-vertically-aligned-center">
<!-- wp:column {"width":"50%"} -->
<div class="wp-block-column" style="flex-basis:50%">
<!-- wp:paragraph {"className":"doruva-index"} -->
<p class="doruva-index">02 / 03</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":3,"fontSize":"xx-large","style":{"spacing":{"margin":{"top":"var:preset|spacing|40"}},"typography":{"lineHeight":"1"}}} -->
<h3 class="wp-block-heading has-xx-large-font-size" style="margin-top:var(--wp--preset--spacing--40);line-height:1"><?php echo esc_html__( 'Digital experience', 'doruva-thema' ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"doruva-pretty"} -->
<p class="doruva-pretty"><?php echo esc_html__( 'Websites, product interfaces and campaign pages.', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:group {"layout":{"type":"flex","flexWrap":"wrap"},"style":{"spacing":{"blockGap":"0.4rem"}}} -->
<div class="wp-block-group">
<!-- wp:paragraph {"className":"doruva-chip"} -->
<p class="doruva-chip"><?php echo esc_html__( 'UX', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"doruva-chip"} -->
<p class="doruva-chip"><?php echo esc_html__( 'Web', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"doruva-chip"} -->
<p class="doruva-chip"><?php echo esc_html__( 'App', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->

</div>
<!-- /wp:column -->
<!-- wp:column {"width":"50%"} -->
<div class="wp-block-column" style="flex-basis:50%">
<!-- wp:image {"sizeSlug":"large","linkDestination":"none","aspectRatio":"4/3","scale":"cover","className":"doruva-round"} -->
<figure class="wp-block-image size-large doruva-round"><img src="<?php echo esc_url( doruva_thema_image( 'art-landscape-2.webp' ) ); ?>" alt="<?php echo esc_attr__( 'Placeholder artwork', 'doruva-thema' ); ?>" style="aspect-ratio:4/3;object-fit:cover"/></figure>
<!-- /wp:image -->

</div>
<!-- /wp:column -->

</div>
<!-- /wp:columns -->

</div>
<!-- /wp:group -->
<!-- wp:group {"className":"doruva-tile doruva-on-dark","backgroundColor":"accent","textColor":"on-accent","style":{"border":{"radius":"var(--wp--custom--radius--large)"},"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|50","right":"var:preset|spacing|50"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group doruva-tile doruva-on-dark has-on-accent-color has-text-color has-accent-background-color has-background" style="border-radius:var(--wp--custom--radius--large);padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--50)">
<!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns are-vertically-aligned-center">
<!-- wp:column {"width":"50%"} -->
<div class="wp-block-column" style="flex-basis:50%">
<!-- wp:paragraph {"className":"doruva-index"} -->
<p class="doruva-index">03 / 03</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":3,"fontSize":"xx-large","style":{"spacing":{"margin":{"top":"var:preset|spacing|40"}},"typography":{"lineHeight":"1"}}} -->
<h3 class="wp-block-heading has-xx-large-font-size" style="margin-top:var(--wp--preset--spacing--40);line-height:1"><?php echo esc_html__( 'Packaging', 'doruva-thema' ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"doruva-pretty"} -->
<p class="doruva-pretty"><?php echo esc_html__( 'Packaging that stands out on the shelf and feels good in the hand.', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:group {"layout":{"type":"flex","flexWrap":"wrap"},"style":{"spacing":{"blockGap":"0.4rem"}}} -->
<div class="wp-block-group">
<!-- wp:paragraph {"className":"doruva-chip"} -->
<p class="doruva-chip"><?php echo esc_html__( 'Packaging', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"doruva-chip"} -->
<p class="doruva-chip"><?php echo esc_html__( 'Label', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->

</div>
<!-- /wp:column -->
<!-- wp:column {"width":"50%"} -->
<div class="wp-block-column" style="flex-basis:50%">
<!-- wp:image {"sizeSlug":"large","linkDestination":"none","aspectRatio":"4/3","scale":"cover","className":"doruva-round"} -->
<figure class="wp-block-image size-large doruva-round"><img src="<?php echo esc_url( doruva_thema_image( 'art-wide.webp' ) ); ?>" alt="<?php echo esc_attr__( 'Placeholder artwork', 'doruva-thema' ); ?>" style="aspect-ratio:4/3;object-fit:cover"/></figure>
<!-- /wp:image -->

</div>
<!-- /wp:column -->

</div>
<!-- /wp:columns -->

</div>
<!-- /wp:group -->

</div>
<!-- /wp:group -->

</div>
<!-- /wp:group -->

</section>
<!-- /wp:group -->
