<?php
/**
 * Title: Projects: index rows
 * Slug: doruva-thema/project-index
 * Categories: doruva-sections, gallery
 * Viewport Width: 1400
 * Keywords: projects, index, list, architecture
 * Description: Numbered project rows with title, type and a small image.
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
<p class="doruva-chip"><?php echo esc_html__( 'Index', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"className":"doruva-balance","style":{"spacing":{"margin":{"top":"var:preset|spacing|30"}}}} -->
<h2 class="wp-block-heading doruva-balance" style="margin-top:var(--wp--preset--spacing--30)"><?php echo esc_html__( 'Selected projects', 'doruva-thema' ); ?></h2>
<!-- /wp:heading -->

</div>
<!-- /wp:column -->
<!-- wp:column {"width":"44%"} -->
<div class="wp-block-column" style="flex-basis:44%">

</div>
<!-- /wp:column -->

</div>
<!-- /wp:columns -->
<!-- wp:group {"className":"doruva-cell doruva-lift","style":{"spacing":{"padding":{"bottom":"var:preset|spacing|30"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group doruva-cell doruva-lift" style="padding-bottom:var(--wp--preset--spacing--30)">
<!-- wp:columns {"verticalAlignment":"center","isStackedOnMobile":false,"style":{"spacing":{"blockGap":{"left":"var:preset|spacing|40"}}}} -->
<div class="wp-block-columns are-vertically-aligned-center is-not-stacked-on-mobile">
<!-- wp:column {"width":"8%","verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:8%">
<!-- wp:paragraph {"className":"doruva-index"} -->
<p class="doruva-index">001</p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:column -->
<!-- wp:column {"width":"44%","verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:44%">
<!-- wp:heading {"level":3,"fontSize":"x-large"} -->
<h3 class="wp-block-heading has-x-large-font-size"><?php echo esc_html__( 'Project name', 'doruva-thema' ); ?></h3>
<!-- /wp:heading -->

</div>
<!-- /wp:column -->
<!-- wp:column {"width":"30%","verticalAlignment":"center","className":"doruva-hide-mobile"} -->
<div class="wp-block-column doruva-hide-mobile is-vertically-aligned-center" style="flex-basis:30%">
<!-- wp:paragraph {"className":"doruva-index doruva-muted"} -->
<p class="doruva-index doruva-muted"><?php echo esc_html__( 'Residential — City, 2025', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:column -->
<!-- wp:column {"width":"18%","verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:18%">
<!-- wp:image {"sizeSlug":"large","linkDestination":"none","aspectRatio":"4/3","scale":"cover","className":"doruva-zoom"} -->
<figure class="wp-block-image size-large doruva-zoom"><img src="<?php echo esc_url( doruva_thema_image( 'art-landscape-2.webp' ) ); ?>" alt="<?php echo esc_attr__( 'Placeholder artwork', 'doruva-thema' ); ?>" style="aspect-ratio:4/3;object-fit:cover"/></figure>
<!-- /wp:image -->

</div>
<!-- /wp:column -->

</div>
<!-- /wp:columns -->

</div>
<!-- /wp:group -->
<!-- wp:group {"className":"doruva-cell doruva-lift","style":{"spacing":{"padding":{"bottom":"var:preset|spacing|30"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group doruva-cell doruva-lift" style="padding-bottom:var(--wp--preset--spacing--30)">
<!-- wp:columns {"verticalAlignment":"center","isStackedOnMobile":false,"style":{"spacing":{"blockGap":{"left":"var:preset|spacing|40"}}}} -->
<div class="wp-block-columns are-vertically-aligned-center is-not-stacked-on-mobile">
<!-- wp:column {"width":"8%","verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:8%">
<!-- wp:paragraph {"className":"doruva-index"} -->
<p class="doruva-index">002</p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:column -->
<!-- wp:column {"width":"44%","verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:44%">
<!-- wp:heading {"level":3,"fontSize":"x-large"} -->
<h3 class="wp-block-heading has-x-large-font-size"><?php echo esc_html__( 'Project name', 'doruva-thema' ); ?></h3>
<!-- /wp:heading -->

</div>
<!-- /wp:column -->
<!-- wp:column {"width":"30%","verticalAlignment":"center","className":"doruva-hide-mobile"} -->
<div class="wp-block-column doruva-hide-mobile is-vertically-aligned-center" style="flex-basis:30%">
<!-- wp:paragraph {"className":"doruva-index doruva-muted"} -->
<p class="doruva-index doruva-muted"><?php echo esc_html__( 'Interior — City, 2024', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:column -->
<!-- wp:column {"width":"18%","verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:18%">
<!-- wp:image {"sizeSlug":"large","linkDestination":"none","aspectRatio":"4/3","scale":"cover","className":"doruva-zoom"} -->
<figure class="wp-block-image size-large doruva-zoom"><img src="<?php echo esc_url( doruva_thema_image( 'art-landscape-1.webp' ) ); ?>" alt="<?php echo esc_attr__( 'Placeholder artwork', 'doruva-thema' ); ?>" style="aspect-ratio:4/3;object-fit:cover"/></figure>
<!-- /wp:image -->

</div>
<!-- /wp:column -->

</div>
<!-- /wp:columns -->

</div>
<!-- /wp:group -->
<!-- wp:group {"className":"doruva-cell doruva-lift","style":{"spacing":{"padding":{"bottom":"var:preset|spacing|30"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group doruva-cell doruva-lift" style="padding-bottom:var(--wp--preset--spacing--30)">
<!-- wp:columns {"verticalAlignment":"center","isStackedOnMobile":false,"style":{"spacing":{"blockGap":{"left":"var:preset|spacing|40"}}}} -->
<div class="wp-block-columns are-vertically-aligned-center is-not-stacked-on-mobile">
<!-- wp:column {"width":"8%","verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:8%">
<!-- wp:paragraph {"className":"doruva-index"} -->
<p class="doruva-index">003</p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:column -->
<!-- wp:column {"width":"44%","verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:44%">
<!-- wp:heading {"level":3,"fontSize":"x-large"} -->
<h3 class="wp-block-heading has-x-large-font-size"><?php echo esc_html__( 'Project name', 'doruva-thema' ); ?></h3>
<!-- /wp:heading -->

</div>
<!-- /wp:column -->
<!-- wp:column {"width":"30%","verticalAlignment":"center","className":"doruva-hide-mobile"} -->
<div class="wp-block-column doruva-hide-mobile is-vertically-aligned-center" style="flex-basis:30%">
<!-- wp:paragraph {"className":"doruva-index doruva-muted"} -->
<p class="doruva-index doruva-muted"><?php echo esc_html__( 'Cultural — City, 2023', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:column -->
<!-- wp:column {"width":"18%","verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:18%">
<!-- wp:image {"sizeSlug":"large","linkDestination":"none","aspectRatio":"4/3","scale":"cover","className":"doruva-zoom"} -->
<figure class="wp-block-image size-large doruva-zoom"><img src="<?php echo esc_url( doruva_thema_image( 'art-tall-1.webp' ) ); ?>" alt="<?php echo esc_attr__( 'Placeholder artwork', 'doruva-thema' ); ?>" style="aspect-ratio:4/3;object-fit:cover"/></figure>
<!-- /wp:image -->

</div>
<!-- /wp:column -->

</div>
<!-- /wp:columns -->

</div>
<!-- /wp:group -->

</div>
<!-- /wp:group -->

</section>
<!-- /wp:group -->
