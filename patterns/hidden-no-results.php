<?php
/**
 * Title: No results
 * Slug: doruva-thema/hidden-no-results
 * Inserter: no
 * Description: Message shown when a query has no posts.
 *
 * @package Doruva_Thema
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:paragraph -->
<p><?php echo esc_html__( 'Nothing matched. Try different words or browse the latest posts.', 'doruva-thema' ); ?></p>
<!-- /wp:paragraph -->
