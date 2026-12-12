<?php
/**
 * Title: Team: portrait grid
 * Slug: doruva-thema/team-grid
 * Categories: doruva-sections, team
 * Keywords: team, people, staff, portraits
 * Viewport Width: 1400
 * Description: Four portraits with names and roles.
 *
 * @package Doruva_Thema
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"},"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)">
<!-- wp:group {"align":"wide","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide">
<!-- wp:columns {"verticalAlignment":"bottom","style":{"spacing":{"margin":{"bottom":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns are-vertically-aligned-bottom" style="margin-bottom:var(--wp--preset--spacing--60)">
<!-- wp:column {"width":"55%"} -->
<div class="wp-block-column" style="flex-basis:55%">
<!-- wp:paragraph {"textColor":"accent","className":"is-style-doruva-eyebrow"} -->
<p class="is-style-doruva-eyebrow has-accent-color has-text-color"><?php echo esc_html__( 'People', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'The team you will work with.', 'doruva-thema' ); ?></h2>
<!-- /wp:heading -->

</div>
<!-- /wp:column -->
<!-- wp:column {"width":"45%"} -->
<div class="wp-block-column" style="flex-basis:45%">
<!-- wp:paragraph {"className":"doruva-muted"} -->
<p class="doruva-muted"><?php echo esc_html__( 'No hand-offs to juniors after the pitch. These are the people in the room.', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:column -->

</div>
<!-- /wp:columns -->
<!-- wp:group {"layout":{"type":"grid","columnCount":4,"minimumColumnWidth":"13rem"},"style":{"spacing":{"blockGap":"var:preset|spacing|40"}}} -->
<div class="wp-block-group">
<!-- wp:group {"layout":{"type":"flex","orientation":"vertical"},"style":{"spacing":{"blockGap":"var:preset|spacing|10"}}} -->
<div class="wp-block-group">
<!-- wp:image {"sizeSlug":"large","linkDestination":"none","aspectRatio":"4/5","scale":"cover"} -->
<figure class="wp-block-image size-large"><img src="<?php echo esc_url( doruva_thema_image( 'art-portrait-1.webp' ) ); ?>" alt="<?php echo esc_attr__( 'Portrait placeholder', 'doruva-thema' ); ?>" style="aspect-ratio:4/5;object-fit:cover"/></figure>
<!-- /wp:image -->
<!-- wp:heading {"level":3,"fontSize":"medium","style":{"spacing":{"margin":{"top":"var:preset|spacing|20"}},"typography":{"fontWeight":"600"}},"fontFamily":"body"} -->
<h3 class="wp-block-heading has-medium-font-size has-body-font-family" style="margin-top:var(--wp--preset--spacing--20);font-weight:600"><?php echo esc_html__( 'Name Surname', 'doruva-thema' ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"fontSize":"small","className":"doruva-muted"} -->
<p class="doruva-muted has-small-font-size"><?php echo esc_html__( 'Managing partner', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->
<!-- wp:group {"layout":{"type":"flex","orientation":"vertical"},"style":{"spacing":{"blockGap":"var:preset|spacing|10"}}} -->
<div class="wp-block-group">
<!-- wp:image {"sizeSlug":"large","linkDestination":"none","aspectRatio":"4/5","scale":"cover"} -->
<figure class="wp-block-image size-large"><img src="<?php echo esc_url( doruva_thema_image( 'art-portrait-2.webp' ) ); ?>" alt="<?php echo esc_attr__( 'Portrait placeholder', 'doruva-thema' ); ?>" style="aspect-ratio:4/5;object-fit:cover"/></figure>
<!-- /wp:image -->
<!-- wp:heading {"level":3,"fontSize":"medium","style":{"spacing":{"margin":{"top":"var:preset|spacing|20"}},"typography":{"fontWeight":"600"}},"fontFamily":"body"} -->
<h3 class="wp-block-heading has-medium-font-size has-body-font-family" style="margin-top:var(--wp--preset--spacing--20);font-weight:600"><?php echo esc_html__( 'Name Surname', 'doruva-thema' ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"fontSize":"small","className":"doruva-muted"} -->
<p class="doruva-muted has-small-font-size"><?php echo esc_html__( 'Partner, operations', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->
<!-- wp:group {"layout":{"type":"flex","orientation":"vertical"},"style":{"spacing":{"blockGap":"var:preset|spacing|10"}}} -->
<div class="wp-block-group">
<!-- wp:image {"sizeSlug":"large","linkDestination":"none","aspectRatio":"4/5","scale":"cover"} -->
<figure class="wp-block-image size-large"><img src="<?php echo esc_url( doruva_thema_image( 'art-portrait-3.webp' ) ); ?>" alt="<?php echo esc_attr__( 'Portrait placeholder', 'doruva-thema' ); ?>" style="aspect-ratio:4/5;object-fit:cover"/></figure>
<!-- /wp:image -->
<!-- wp:heading {"level":3,"fontSize":"medium","style":{"spacing":{"margin":{"top":"var:preset|spacing|20"}},"typography":{"fontWeight":"600"}},"fontFamily":"body"} -->
<h3 class="wp-block-heading has-medium-font-size has-body-font-family" style="margin-top:var(--wp--preset--spacing--20);font-weight:600"><?php echo esc_html__( 'Name Surname', 'doruva-thema' ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"fontSize":"small","className":"doruva-muted"} -->
<p class="doruva-muted has-small-font-size"><?php echo esc_html__( 'Principal, finance', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->
<!-- wp:group {"layout":{"type":"flex","orientation":"vertical"},"style":{"spacing":{"blockGap":"var:preset|spacing|10"}}} -->
<div class="wp-block-group">
<!-- wp:image {"sizeSlug":"large","linkDestination":"none","aspectRatio":"4/5","scale":"cover"} -->
<figure class="wp-block-image size-large"><img src="<?php echo esc_url( doruva_thema_image( 'art-portrait-4.webp' ) ); ?>" alt="<?php echo esc_attr__( 'Portrait placeholder', 'doruva-thema' ); ?>" style="aspect-ratio:4/5;object-fit:cover"/></figure>
<!-- /wp:image -->
<!-- wp:heading {"level":3,"fontSize":"medium","style":{"spacing":{"margin":{"top":"var:preset|spacing|20"}},"typography":{"fontWeight":"600"}},"fontFamily":"body"} -->
<h3 class="wp-block-heading has-medium-font-size has-body-font-family" style="margin-top:var(--wp--preset--spacing--20);font-weight:600"><?php echo esc_html__( 'Name Surname', 'doruva-thema' ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"fontSize":"small","className":"doruva-muted"} -->
<p class="doruva-muted has-small-font-size"><?php echo esc_html__( 'Senior consultant', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->

</div>
<!-- /wp:group -->

</div>
<!-- /wp:group -->

</section>
<!-- /wp:group -->
