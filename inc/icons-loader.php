<?php
/**
 * On-demand icon CSS.
 *
 * Icons are added in the editor by giving a block the classes
 * "doruva-icon doruva-icon--{name}". Only the icons that appear on the
 * rendered page are printed as tiny CSS masks, so unused icons cost nothing.
 *
 * @package Doruva_Thema
 */

defined( 'ABSPATH' ) || exit;

/**
 * Keeps track of the icons used on the current request.
 *
 * @param string|null $name Icon to register, or null to read the list.
 * @return array
 */
function doruva_thema_used_icons( $name = null ) {
	static $used = array();
	if ( null !== $name ) {
		$used[ $name ] = true;
	}
	return array_keys( $used );
}

/**
 * Scans rendered blocks for icon classes.
 *
 * @param string $content Rendered block content.
 * @return string
 */
function doruva_thema_collect_icons( $content ) {
	if ( false !== strpos( $content, 'doruva-icon--' ) && preg_match_all( '/doruva-icon--([a-z0-9-]+)/', $content, $matches ) ) {
		foreach ( array_unique( $matches[1] ) as $icon ) {
			doruva_thema_used_icons( $icon );
		}
	}
	return $content;
}
add_filter( 'render_block', 'doruva_thema_collect_icons' );

/**
 * Builds the mask URL for one icon.
 *
 * @param string $inner Inner SVG markup.
 * @return string
 */
function doruva_thema_icon_data_uri( $inner ) {
	$svg = "<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='black' stroke-width='1.5' stroke-linecap='round' stroke-linejoin='round'>" . str_replace( '"', "'", $inner ) . '</svg>';
	return 'data:image/svg+xml,' . strtr(
		$svg,
		array(
			'<' => '%3C',
			'>' => '%3E',
			'#' => '%23',
		)
	);
}

/**
 * Prints CSS for the icons used on this page.
 *
 * Block templates are rendered before wp_head(), so the list is complete here.
 */
function doruva_thema_print_icon_styles() {
	$used = doruva_thema_used_icons();
	if ( empty( $used ) ) {
		return;
	}
	$icons = require get_template_directory() . '/inc/icons.php';
	$css   = '';
	foreach ( $used as $name ) {
		if ( isset( $icons[ $name ] ) ) {
			$css .= '.doruva-icon--' . $name . '{--doruva-icon:url("' . doruva_thema_icon_data_uri( $icons[ $name ] ) . '")}';
		}
	}
	if ( $css ) {
		wp_add_inline_style( 'doruva-thema', $css );
	}
}
add_action( 'wp_enqueue_scripts', 'doruva_thema_print_icon_styles', 20 );
