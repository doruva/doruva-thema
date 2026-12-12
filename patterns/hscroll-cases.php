<?php
/**
 * Title: Work: horizontal scroll strip
 * Slug: doruva-thema/hscroll-cases
 * Categories: doruva-sections, gallery
 * Viewport Width: 1400
 * Keywords: horizontal, scroll, cases, portfolio
 * Description: Case cards that scroll sideways while the page scrolls down (desktop); a swipeable row on phones.
 *
 * @package Doruva_Thema
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"},"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained"},"backgroundColor":"surface","className":"doruva-hscroll"} -->
<section class="wp-block-group alignfull doruva-hscroll has-surface-background-color has-background" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)">
<!-- wp:group {"align":"full","className":"doruva-hscroll__sticky","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull doruva-hscroll__sticky">
<!-- wp:group {"align":"wide","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide">
<!-- wp:group {"layout":{"type":"flex","justifyContent":"space-between","verticalAlignment":"bottom","flexWrap":"wrap"},"style":{"spacing":{"margin":{"bottom":"var:preset|spacing|50"}}}} -->
<div class="wp-block-group" style="margin-bottom:var(--wp--preset--spacing--50)">
<!-- wp:group {"layout":{"type":"flex","orientation":"vertical"},"style":{"spacing":{"blockGap":"0.6rem"}}} -->
<div class="wp-block-group">
<!-- wp:paragraph {"textColor":"accent","className":"doruva-index"} -->
<p class="doruva-index has-accent-color has-text-color"><?php echo esc_html__( '(02) Selected work', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"fontSize":"xx-large","className":"doruva-split doruva-balance"} -->
<h2 class="wp-block-heading doruva-split doruva-balance has-xx-large-font-size"><?php echo esc_html__( 'Recent projects', 'doruva-thema' ); ?></h2>
<!-- /wp:heading -->

</div>
<!-- /wp:group -->
<!-- wp:paragraph {"fontSize":"small","className":"doruva-muted"} -->
<p class="doruva-muted has-small-font-size"><?php echo esc_html__( 'Keep scrolling →', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->
<!-- wp:group {"className":"doruva-hscroll__track","layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"}} -->
<div class="wp-block-group doruva-hscroll__track">
<!-- wp:group {"className":"doruva-case","layout":{"type":"flex","orientation":"vertical"},"style":{"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
<div class="wp-block-group doruva-case">
<!-- wp:image {"sizeSlug":"large","linkDestination":"none","aspectRatio":"1","scale":"cover","className":"doruva-zoom doruva-round"} -->
<figure class="wp-block-image size-large doruva-zoom doruva-round"><img src="<?php echo esc_url( doruva_thema_image( 'art-square-1.webp' ) ); ?>" alt="<?php echo esc_attr__( 'Placeholder artwork', 'doruva-thema' ); ?>" style="aspect-ratio:1;object-fit:cover"/></figure>
<!-- /wp:image -->
<!-- wp:group {"layout":{"type":"flex","justifyContent":"space-between","flexWrap":"wrap"}} -->
<div class="wp-block-group">
<!-- wp:paragraph {"className":"doruva-index"} -->
<p class="doruva-index">01 — <?php echo esc_html__( 'Packaging', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"doruva-index doruva-muted"} -->
<p class="doruva-index doruva-muted">2026</p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->
<!-- wp:heading {"level":3,"fontSize":"x-large","style":{"typography":{"lineHeight":"1.05"}}} -->
<h3 class="wp-block-heading has-x-large-font-size" style="line-height:1.05"><?php echo esc_html__( 'Project name', 'doruva-thema' ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"fontSize":"small","className":"doruva-muted"} -->
<p class="doruva-muted has-small-font-size"><?php echo esc_html__( 'One sentence about the problem and the idea that solved it.', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->
<!-- wp:group {"className":"doruva-case","layout":{"type":"flex","orientation":"vertical"},"style":{"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
<div class="wp-block-group doruva-case">
<!-- wp:image {"sizeSlug":"large","linkDestination":"none","aspectRatio":"1","scale":"cover","className":"doruva-zoom doruva-round"} -->
<figure class="wp-block-image size-large doruva-zoom doruva-round"><img src="<?php echo esc_url( doruva_thema_image( 'art-landscape-1.webp' ) ); ?>" alt="<?php echo esc_attr__( 'Placeholder artwork', 'doruva-thema' ); ?>" style="aspect-ratio:1;object-fit:cover"/></figure>
<!-- /wp:image -->
<!-- wp:group {"layout":{"type":"flex","justifyContent":"space-between","flexWrap":"wrap"}} -->
<div class="wp-block-group">
<!-- wp:paragraph {"className":"doruva-index"} -->
<p class="doruva-index">02 — <?php echo esc_html__( 'Campaign', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"doruva-index doruva-muted"} -->
<p class="doruva-index doruva-muted">2025</p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->
<!-- wp:heading {"level":3,"fontSize":"x-large","style":{"typography":{"lineHeight":"1.05"}}} -->
<h3 class="wp-block-heading has-x-large-font-size" style="line-height:1.05"><?php echo esc_html__( 'Project name', 'doruva-thema' ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"fontSize":"small","className":"doruva-muted"} -->
<p class="doruva-muted has-small-font-size"><?php echo esc_html__( 'One sentence about the problem and the idea that solved it.', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->
<!-- wp:group {"className":"doruva-case","layout":{"type":"flex","orientation":"vertical"},"style":{"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
<div class="wp-block-group doruva-case">
<!-- wp:image {"sizeSlug":"large","linkDestination":"none","aspectRatio":"1","scale":"cover","className":"doruva-zoom doruva-round"} -->
<figure class="wp-block-image size-large doruva-zoom doruva-round"><img src="<?php echo esc_url( doruva_thema_image( 'art-landscape-2.webp' ) ); ?>" alt="<?php echo esc_attr__( 'Placeholder artwork', 'doruva-thema' ); ?>" style="aspect-ratio:1;object-fit:cover"/></figure>
<!-- /wp:image -->
<!-- wp:group {"layout":{"type":"flex","justifyContent":"space-between","flexWrap":"wrap"}} -->
<div class="wp-block-group">
<!-- wp:paragraph {"className":"doruva-index"} -->
<p class="doruva-index">03 — <?php echo esc_html__( 'Identity', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"doruva-index doruva-muted"} -->
<p class="doruva-index doruva-muted">2025</p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->
<!-- wp:heading {"level":3,"fontSize":"x-large","style":{"typography":{"lineHeight":"1.05"}}} -->
<h3 class="wp-block-heading has-x-large-font-size" style="line-height:1.05"><?php echo esc_html__( 'Project name', 'doruva-thema' ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"fontSize":"small","className":"doruva-muted"} -->
<p class="doruva-muted has-small-font-size"><?php echo esc_html__( 'One sentence about the problem and the idea that solved it.', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->
<!-- wp:group {"className":"doruva-case","layout":{"type":"flex","orientation":"vertical"},"style":{"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
<div class="wp-block-group doruva-case">
<!-- wp:image {"sizeSlug":"large","linkDestination":"none","aspectRatio":"1","scale":"cover","className":"doruva-zoom doruva-round"} -->
<figure class="wp-block-image size-large doruva-zoom doruva-round"><img src="<?php echo esc_url( doruva_thema_image( 'art-tall-1.webp' ) ); ?>" alt="<?php echo esc_attr__( 'Placeholder artwork', 'doruva-thema' ); ?>" style="aspect-ratio:1;object-fit:cover"/></figure>
<!-- /wp:image -->
<!-- wp:group {"layout":{"type":"flex","justifyContent":"space-between","flexWrap":"wrap"}} -->
<div class="wp-block-group">
<!-- wp:paragraph {"className":"doruva-index"} -->
<p class="doruva-index">04 — <?php echo esc_html__( 'Digital', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"doruva-index doruva-muted"} -->
<p class="doruva-index doruva-muted">2024</p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->
<!-- wp:heading {"level":3,"fontSize":"x-large","style":{"typography":{"lineHeight":"1.05"}}} -->
<h3 class="wp-block-heading has-x-large-font-size" style="line-height:1.05"><?php echo esc_html__( 'Project name', 'doruva-thema' ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"fontSize":"small","className":"doruva-muted"} -->
<p class="doruva-muted has-small-font-size"><?php echo esc_html__( 'One sentence about the problem and the idea that solved it.', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->

</div>
<!-- /wp:group -->

</div>
<!-- /wp:group -->

</div>
<!-- /wp:group -->

</section>
<!-- /wp:group -->
