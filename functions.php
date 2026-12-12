<?php
/**
 * Doruva Thema functions and definitions.
 *
 * @package Doruva_Thema
 * @since 1.0.0
 */

defined( 'ABSPATH' ) || exit;

define( 'DORUVA_THEMA_VERSION', '2.13.0' );

require get_template_directory() . '/inc/setup.php';
require get_template_directory() . '/inc/block-styles.php';
require get_template_directory() . '/inc/icons-loader.php';

if ( is_admin() ) {
	require get_template_directory() . '/inc/admin-page.php';
}
