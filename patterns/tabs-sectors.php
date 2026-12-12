<?php
/**
 * Title: Tabs: image and text panels
 * Slug: doruva-thema/tabs-sectors
 * Categories: doruva-sections
 * Viewport Width: 1400
 * Keywords: tabs, sectors, panels
 * Description: Accessible tabs; each panel has an image, a heading, text and a checklist. Without JavaScript the panels simply stack.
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
<p class="doruva-chip"><?php echo esc_html__( 'Sectors', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"className":"doruva-balance","style":{"spacing":{"margin":{"top":"var:preset|spacing|30"}}}} -->
<h2 class="wp-block-heading doruva-balance" style="margin-top:var(--wp--preset--spacing--30)"><?php echo esc_html__( 'We speak your industry’s language.', 'doruva-thema' ); ?></h2>
<!-- /wp:heading -->

</div>
<!-- /wp:column -->
<!-- wp:column {"width":"44%"} -->
<div class="wp-block-column" style="flex-basis:44%">

</div>
<!-- /wp:column -->

</div>
<!-- /wp:columns -->
<!-- wp:group {"className":"doruva-tabs","layout":{"type":"default"}} -->
<div class="wp-block-group doruva-tabs">
<!-- wp:group {"className":"doruva-tab","layout":{"type":"default"}} -->
<div class="wp-block-group doruva-tab">
<!-- wp:heading {"level":3,"className":"doruva-tab-label","fontSize":"large"} -->
<h3 class="wp-block-heading doruva-tab-label has-large-font-size"><?php echo esc_html__( 'Manufacturing', 'doruva-thema' ); ?></h3>
<!-- /wp:heading -->
<!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|70"}}}} -->
<div class="wp-block-columns are-vertically-aligned-center">
<!-- wp:column {"width":"50%"} -->
<div class="wp-block-column" style="flex-basis:50%">
<!-- wp:image {"sizeSlug":"large","linkDestination":"none","aspectRatio":"4/3","scale":"cover","className":"doruva-round doruva-zoom"} -->
<figure class="wp-block-image size-large doruva-round doruva-zoom"><img src="<?php echo esc_url( doruva_thema_image( 'art-landscape-2.webp' ) ); ?>" alt="" style="aspect-ratio:4/3;object-fit:cover"/></figure>
<!-- /wp:image -->

</div>
<!-- /wp:column -->
<!-- wp:column {"width":"50%"} -->
<div class="wp-block-column" style="flex-basis:50%">
<!-- wp:paragraph {"className":"is-style-doruva-eyebrow","textColor":"accent"} -->
<p class="is-style-doruva-eyebrow has-accent-color has-text-color"><?php echo esc_html__( 'Manufacturing', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"fontFamily":"heading","fontSize":"x-large","style":{"typography":{"lineHeight":"1.15"}}} -->
<p class="has-x-large-font-size has-heading-font-family" style="line-height:1.15"><?php echo esc_html__( 'From line efficiency to supply planning.', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"doruva-muted doruva-pretty"} -->
<p class="doruva-muted doruva-pretty"><?php echo esc_html__( 'A performance board that plant managers read in five minutes at the start of every shift.', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:list {"className":"is-style-doruva-checks"} -->
<ul class="wp-block-list is-style-doruva-checks">
<!-- wp:list-item -->
<li><?php echo esc_html__( 'OEE and loss analysis', 'doruva-thema' ); ?></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><?php echo esc_html__( 'S&OP process', 'doruva-thema' ); ?></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><?php echo esc_html__( 'Maintenance routines', 'doruva-thema' ); ?></li>
<!-- /wp:list-item -->
</ul>
<!-- /wp:list -->

</div>
<!-- /wp:column -->

</div>
<!-- /wp:columns -->

</div>
<!-- /wp:group -->
<!-- wp:group {"className":"doruva-tab","layout":{"type":"default"}} -->
<div class="wp-block-group doruva-tab">
<!-- wp:heading {"level":3,"className":"doruva-tab-label","fontSize":"large"} -->
<h3 class="wp-block-heading doruva-tab-label has-large-font-size"><?php echo esc_html__( 'Retail', 'doruva-thema' ); ?></h3>
<!-- /wp:heading -->
<!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|70"}}}} -->
<div class="wp-block-columns are-vertically-aligned-center">
<!-- wp:column {"width":"50%"} -->
<div class="wp-block-column" style="flex-basis:50%">
<!-- wp:image {"sizeSlug":"large","linkDestination":"none","aspectRatio":"4/3","scale":"cover","className":"doruva-round doruva-zoom"} -->
<figure class="wp-block-image size-large doruva-round doruva-zoom"><img src="<?php echo esc_url( doruva_thema_image( 'art-landscape-1.webp' ) ); ?>" alt="" style="aspect-ratio:4/3;object-fit:cover"/></figure>
<!-- /wp:image -->

</div>
<!-- /wp:column -->
<!-- wp:column {"width":"50%"} -->
<div class="wp-block-column" style="flex-basis:50%">
<!-- wp:paragraph {"className":"is-style-doruva-eyebrow","textColor":"accent"} -->
<p class="is-style-doruva-eyebrow has-accent-color has-text-color"><?php echo esc_html__( 'Retail', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"fontFamily":"heading","fontSize":"x-large","style":{"typography":{"lineHeight":"1.15"}}} -->
<p class="has-x-large-font-size has-heading-font-family" style="line-height:1.15"><?php echo esc_html__( 'Store, channel and category profitability.', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"doruva-muted doruva-pretty"} -->
<p class="doruva-muted doruva-pretty"><?php echo esc_html__( 'Price, promotion and stock decisions brought together in one weekly meeting.', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:list {"className":"is-style-doruva-checks"} -->
<ul class="wp-block-list is-style-doruva-checks">
<!-- wp:list-item -->
<li><?php echo esc_html__( 'Category management', 'doruva-thema' ); ?></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><?php echo esc_html__( 'Promotion effectiveness', 'doruva-thema' ); ?></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><?php echo esc_html__( 'Store performance model', 'doruva-thema' ); ?></li>
<!-- /wp:list-item -->
</ul>
<!-- /wp:list -->

</div>
<!-- /wp:column -->

</div>
<!-- /wp:columns -->

</div>
<!-- /wp:group -->
<!-- wp:group {"className":"doruva-tab","layout":{"type":"default"}} -->
<div class="wp-block-group doruva-tab">
<!-- wp:heading {"level":3,"className":"doruva-tab-label","fontSize":"large"} -->
<h3 class="wp-block-heading doruva-tab-label has-large-font-size"><?php echo esc_html__( 'Energy', 'doruva-thema' ); ?></h3>
<!-- /wp:heading -->
<!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|70"}}}} -->
<div class="wp-block-columns are-vertically-aligned-center">
<!-- wp:column {"width":"50%"} -->
<div class="wp-block-column" style="flex-basis:50%">
<!-- wp:image {"sizeSlug":"large","linkDestination":"none","aspectRatio":"4/3","scale":"cover","className":"doruva-round doruva-zoom"} -->
<figure class="wp-block-image size-large doruva-round doruva-zoom"><img src="<?php echo esc_url( doruva_thema_image( 'art-wide.webp' ) ); ?>" alt="" style="aspect-ratio:4/3;object-fit:cover"/></figure>
<!-- /wp:image -->

</div>
<!-- /wp:column -->
<!-- wp:column {"width":"50%"} -->
<div class="wp-block-column" style="flex-basis:50%">
<!-- wp:paragraph {"className":"is-style-doruva-eyebrow","textColor":"accent"} -->
<p class="is-style-doruva-eyebrow has-accent-color has-text-color"><?php echo esc_html__( 'Energy', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"fontFamily":"heading","fontSize":"x-large","style":{"typography":{"lineHeight":"1.15"}}} -->
<p class="has-x-large-font-size has-heading-font-family" style="line-height:1.15"><?php echo esc_html__( 'Clear governance for long-term investments.', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"doruva-muted doruva-pretty"} -->
<p class="doruva-muted doruva-pretty"><?php echo esc_html__( 'Project portfolios managed by schedule, risk and return in one table.', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:list {"className":"is-style-doruva-checks"} -->
<ul class="wp-block-list is-style-doruva-checks">
<!-- wp:list-item -->
<li><?php echo esc_html__( 'Portfolio prioritisation', 'doruva-thema' ); ?></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><?php echo esc_html__( 'Project management office', 'doruva-thema' ); ?></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><?php echo esc_html__( 'Investment committee', 'doruva-thema' ); ?></li>
<!-- /wp:list-item -->
</ul>
<!-- /wp:list -->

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
