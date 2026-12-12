<?php
/**
 * Title: About: story and timeline
 * Slug: doruva-thema/about-story
 * Categories: doruva-sections, about
 * Keywords: about, story, timeline, history
 * Viewport Width: 1400
 * Description: Image beside a short story and a timeline.
 *
 * @package Doruva_Thema
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"},"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)">
<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|70"}}}} -->
<div class="wp-block-columns alignwide">
<!-- wp:column {"width":"42%"} -->
<div class="wp-block-column" style="flex-basis:42%">
<!-- wp:image {"sizeSlug":"large","linkDestination":"none","aspectRatio":"3/4","scale":"cover"} -->
<figure class="wp-block-image size-large"><img src="<?php echo esc_url( doruva_thema_image( 'art-portrait-4.webp' ) ); ?>" alt="<?php echo esc_attr__( 'Placeholder artwork', 'doruva-thema' ); ?>" style="aspect-ratio:3/4;object-fit:cover"/></figure>
<!-- /wp:image -->

</div>
<!-- /wp:column -->
<!-- wp:column {"width":"58%"} -->
<div class="wp-block-column" style="flex-basis:58%">
<!-- wp:paragraph {"textColor":"accent","className":"is-style-doruva-eyebrow"} -->
<p class="is-style-doruva-eyebrow has-accent-color has-text-color"><?php echo esc_html__( 'Our story', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"className":"doruva-balance"} -->
<h2 class="wp-block-heading doruva-balance"><?php echo esc_html__( 'It started with a single client and a whiteboard.', 'doruva-thema' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"doruva-pretty"} -->
<p class="doruva-pretty"><?php echo esc_html__( 'Tell the story in two short paragraphs: why you started, what you learned, and what you refuse to compromise on.', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"doruva-pretty"} -->
<p class="doruva-pretty"><?php echo esc_html__( 'Readers trust specifics. A year, a place, a name — they make the story believable.', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:list {"className":"is-style-doruva-hairline","fontSize":"small","style":{"spacing":{"margin":{"top":"var:preset|spacing|50"}}}} -->
<ul class="wp-block-list is-style-doruva-hairline has-small-font-size" style="margin-top:var(--wp--preset--spacing--50)">
<!-- wp:list-item -->
<li><strong>2012</strong> — <?php echo esc_html__( 'Founded in a two-room office.', 'doruva-thema' ); ?></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><strong>2016</strong> — <?php echo esc_html__( 'First international project.', 'doruva-thema' ); ?></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><strong>2021</strong> — <?php echo esc_html__( 'Team of twenty-five.', 'doruva-thema' ); ?></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><strong>2026</strong> — <?php echo esc_html__( 'Opened our second studio.', 'doruva-thema' ); ?></li>
<!-- /wp:list-item -->
</ul>
<!-- /wp:list -->

</div>
<!-- /wp:column -->

</div>
<!-- /wp:columns -->

</section>
<!-- /wp:group -->
