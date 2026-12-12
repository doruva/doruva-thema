<?php
/**
 * Title: Search title
 * Slug: doruva-thema/hidden-search-title
 * Inserter: no
 * Description: Search results heading.
 *
 * @package Doruva_Thema
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:paragraph {"textColor":"accent","className":"is-style-doruva-eyebrow"} -->
<p class="is-style-doruva-eyebrow has-accent-color has-text-color"><?php echo esc_html__( 'Search', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:query-title {"type":"search","fontSize":"x-large"} /-->
<!-- wp:search {"label":"<?php echo esc_attr__( 'Search', 'doruva-thema' ); ?>","showLabel":false,"placeholder":"<?php echo esc_attr__( 'Search the site…', 'doruva-thema' ); ?>","buttonText":"<?php echo esc_attr__( 'Search', 'doruva-thema' ); ?>","width":100,"widthUnit":"%","style":{"spacing":{"margin":{"top":"var:preset|spacing|40"}}}} /-->
