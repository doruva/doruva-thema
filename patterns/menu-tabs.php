<?php
/**
 * Title: Menu: tabs with prices
 * Slug: doruva-thema/menu-tabs
 * Categories: doruva-sections
 * Viewport Width: 1400
 * Keywords: menu, restaurant, tabs, prices
 * Description: Restaurant menu in tabs with dotted rows, prices and an image per tab.
 *
 * @package Doruva_Thema
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"},"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)">
<!-- wp:group {"align":"wide","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide">
<!-- wp:group {"layout":{"type":"constrained","contentSize":"720px"},"style":{"spacing":{"margin":{"bottom":"var:preset|spacing|60"},"blockGap":"var:preset|spacing|30"}}} -->
<div class="wp-block-group" style="margin-bottom:var(--wp--preset--spacing--60)">
<!-- wp:group {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-group">
<!-- wp:paragraph {"className":"doruva-chip"} -->
<p class="doruva-chip"><?php echo esc_html__( 'Menu', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->
<!-- wp:heading {"textAlign":"center","className":"doruva-balance"} -->
<h2 class="wp-block-heading doruva-balance has-text-align-center"><?php echo esc_html__( 'A menu that changes with the season', 'doruva-thema' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"align":"center","className":"doruva-muted doruva-pretty"} -->
<p class="doruva-muted doruva-pretty has-text-align-center"><?php echo esc_html__( 'Our menu is renewed every month.', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->
<!-- wp:group {"className":"doruva-tabs doruva-tabs-center","layout":{"type":"default"}} -->
<div class="wp-block-group doruva-tabs doruva-tabs-center">
<!-- wp:group {"className":"doruva-tab","layout":{"type":"default"}} -->
<div class="wp-block-group doruva-tab">
<!-- wp:heading {"level":3,"className":"doruva-tab-label","fontSize":"x-large"} -->
<h3 class="wp-block-heading doruva-tab-label has-x-large-font-size"><?php echo esc_html__( 'Starters', 'doruva-thema' ); ?></h3>
<!-- /wp:heading -->
<!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"var:preset|spacing|70"}}}} -->
<div class="wp-block-columns">
<!-- wp:column {"width":"58%"} -->
<div class="wp-block-column" style="flex-basis:58%">
<!-- wp:group {"className":"doruva-menu-item","layout":{"type":"default"}} -->
<div class="wp-block-group doruva-menu-item">
<!-- wp:heading {"level":4,"fontSize":"large","fontFamily":"heading"} -->
<h4 class="wp-block-heading has-large-font-size has-heading-font-family"><?php echo esc_html__( 'Dish name', 'doruva-thema' ); ?></h4>
<!-- /wp:heading -->
<!-- wp:paragraph {"fontFamily":"heading","fontSize":"large","textColor":"accent"} -->
<p class="has-accent-color has-text-color has-large-font-size has-heading-font-family"><?php echo esc_html__( '$12', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"fontSize":"small","className":"doruva-muted"} -->
<p class="doruva-muted has-small-font-size"><?php echo esc_html__( 'Three ingredients, briefly', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->
<!-- wp:group {"className":"doruva-menu-item","layout":{"type":"default"}} -->
<div class="wp-block-group doruva-menu-item">
<!-- wp:heading {"level":4,"fontSize":"large","fontFamily":"heading"} -->
<h4 class="wp-block-heading has-large-font-size has-heading-font-family"><?php echo esc_html__( 'Dish name', 'doruva-thema' ); ?></h4>
<!-- /wp:heading -->
<!-- wp:paragraph {"fontFamily":"heading","fontSize":"large","textColor":"accent"} -->
<p class="has-accent-color has-text-color has-large-font-size has-heading-font-family"><?php echo esc_html__( '$14', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"fontSize":"small","className":"doruva-muted"} -->
<p class="doruva-muted has-small-font-size"><?php echo esc_html__( 'Three ingredients, briefly', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->

</div>
<!-- /wp:column -->
<!-- wp:column {"width":"42%"} -->
<div class="wp-block-column" style="flex-basis:42%">
<!-- wp:image {"sizeSlug":"large","linkDestination":"none","aspectRatio":"4/5","scale":"cover","className":"doruva-zoom"} -->
<figure class="wp-block-image size-large doruva-zoom"><img src="<?php echo esc_url( doruva_thema_image( 'art-square-1.webp' ) ); ?>" alt="<?php echo esc_attr__( 'Placeholder artwork', 'doruva-thema' ); ?>" style="aspect-ratio:4/5;object-fit:cover"/></figure>
<!-- /wp:image -->

</div>
<!-- /wp:column -->

</div>
<!-- /wp:columns -->

</div>
<!-- /wp:group -->
<!-- wp:group {"className":"doruva-tab","layout":{"type":"default"}} -->
<div class="wp-block-group doruva-tab">
<!-- wp:heading {"level":3,"className":"doruva-tab-label","fontSize":"x-large"} -->
<h3 class="wp-block-heading doruva-tab-label has-x-large-font-size"><?php echo esc_html__( 'Mains', 'doruva-thema' ); ?></h3>
<!-- /wp:heading -->
<!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"var:preset|spacing|70"}}}} -->
<div class="wp-block-columns">
<!-- wp:column {"width":"58%"} -->
<div class="wp-block-column" style="flex-basis:58%">
<!-- wp:group {"className":"doruva-menu-item","layout":{"type":"default"}} -->
<div class="wp-block-group doruva-menu-item">
<!-- wp:heading {"level":4,"fontSize":"large","fontFamily":"heading"} -->
<h4 class="wp-block-heading has-large-font-size has-heading-font-family"><?php echo esc_html__( 'Dish name', 'doruva-thema' ); ?></h4>
<!-- /wp:heading -->
<!-- wp:paragraph {"fontFamily":"heading","fontSize":"large","textColor":"accent"} -->
<p class="has-accent-color has-text-color has-large-font-size has-heading-font-family"><?php echo esc_html__( '$28', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"fontSize":"small","className":"doruva-muted"} -->
<p class="doruva-muted has-small-font-size"><?php echo esc_html__( 'Three ingredients, briefly', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->
<!-- wp:group {"className":"doruva-menu-item","layout":{"type":"default"}} -->
<div class="wp-block-group doruva-menu-item">
<!-- wp:heading {"level":4,"fontSize":"large","fontFamily":"heading"} -->
<h4 class="wp-block-heading has-large-font-size has-heading-font-family"><?php echo esc_html__( 'Dish name', 'doruva-thema' ); ?></h4>
<!-- /wp:heading -->
<!-- wp:paragraph {"fontFamily":"heading","fontSize":"large","textColor":"accent"} -->
<p class="has-accent-color has-text-color has-large-font-size has-heading-font-family"><?php echo esc_html__( '$32', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"fontSize":"small","className":"doruva-muted"} -->
<p class="doruva-muted has-small-font-size"><?php echo esc_html__( 'Three ingredients, briefly', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->

</div>
<!-- /wp:column -->
<!-- wp:column {"width":"42%"} -->
<div class="wp-block-column" style="flex-basis:42%">
<!-- wp:image {"sizeSlug":"large","linkDestination":"none","aspectRatio":"4/5","scale":"cover","className":"doruva-zoom"} -->
<figure class="wp-block-image size-large doruva-zoom"><img src="<?php echo esc_url( doruva_thema_image( 'art-landscape-2.webp' ) ); ?>" alt="<?php echo esc_attr__( 'Placeholder artwork', 'doruva-thema' ); ?>" style="aspect-ratio:4/5;object-fit:cover"/></figure>
<!-- /wp:image -->

</div>
<!-- /wp:column -->

</div>
<!-- /wp:columns -->

</div>
<!-- /wp:group -->
<!-- wp:group {"className":"doruva-tab","layout":{"type":"default"}} -->
<div class="wp-block-group doruva-tab">
<!-- wp:heading {"level":3,"className":"doruva-tab-label","fontSize":"x-large"} -->
<h3 class="wp-block-heading doruva-tab-label has-x-large-font-size"><?php echo esc_html__( 'Desserts', 'doruva-thema' ); ?></h3>
<!-- /wp:heading -->
<!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"var:preset|spacing|70"}}}} -->
<div class="wp-block-columns">
<!-- wp:column {"width":"58%"} -->
<div class="wp-block-column" style="flex-basis:58%">
<!-- wp:group {"className":"doruva-menu-item","layout":{"type":"default"}} -->
<div class="wp-block-group doruva-menu-item">
<!-- wp:heading {"level":4,"fontSize":"large","fontFamily":"heading"} -->
<h4 class="wp-block-heading has-large-font-size has-heading-font-family"><?php echo esc_html__( 'Dish name', 'doruva-thema' ); ?></h4>
<!-- /wp:heading -->
<!-- wp:paragraph {"fontFamily":"heading","fontSize":"large","textColor":"accent"} -->
<p class="has-accent-color has-text-color has-large-font-size has-heading-font-family"><?php echo esc_html__( '$9', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"fontSize":"small","className":"doruva-muted"} -->
<p class="doruva-muted has-small-font-size"><?php echo esc_html__( 'Three ingredients, briefly', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->

</div>
<!-- /wp:column -->
<!-- wp:column {"width":"42%"} -->
<div class="wp-block-column" style="flex-basis:42%">
<!-- wp:image {"sizeSlug":"large","linkDestination":"none","aspectRatio":"4/5","scale":"cover","className":"doruva-zoom"} -->
<figure class="wp-block-image size-large doruva-zoom"><img src="<?php echo esc_url( doruva_thema_image( 'art-landscape-1.webp' ) ); ?>" alt="<?php echo esc_attr__( 'Placeholder artwork', 'doruva-thema' ); ?>" style="aspect-ratio:4/5;object-fit:cover"/></figure>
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
