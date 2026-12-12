<?php
/**
 * Block style variations. All styles live in assets/css/theme.css.
 *
 * @package Doruva_Thema
 */

defined( 'ABSPATH' ) || exit;

/**
 * Registers block styles.
 */
function doruva_thema_register_block_styles() {
	$styles = array(
		'core/group'      => array(
			'doruva-card'     => __( 'Card', 'doruva-thema' ),
			'doruva-rule-top' => __( 'Hairline on top', 'doruva-thema' ),
			'doruva-sticky'   => __( 'Sticky (desktop)', 'doruva-thema' ),
		),
		'core/columns'    => array(
			'doruva-divided' => __( 'Divided by hairlines', 'doruva-thema' ),
		),
		'core/paragraph'  => array(
			'doruva-eyebrow' => __( 'Eyebrow label', 'doruva-thema' ),
			'doruva-lead'    => __( 'Lead', 'doruva-thema' ),
			'doruva-number'  => __( 'Section number', 'doruva-thema' ),
		),
		'core/heading'    => array(
			'doruva-eyebrow' => __( 'Eyebrow label', 'doruva-thema' ),
		),
		'core/button'     => array(
			'doruva-arrow' => __( 'With arrow', 'doruva-thema' ),
			'doruva-text'  => __( 'Text link', 'doruva-thema' ),
		),
		'core/image'      => array(
			'doruva-arch'    => __( 'Arch', 'doruva-thema' ),
			'doruva-rounded' => __( 'Soft corners', 'doruva-thema' ),
		),
		'core/list'       => array(
			'doruva-checks'   => __( 'Check marks', 'doruva-thema' ),
			'doruva-hairline' => __( 'Divided rows', 'doruva-thema' ),
		),
		'core/quote'      => array(
			'doruva-statement' => __( 'Large statement', 'doruva-thema' ),
		),
		'core/post-terms' => array(
			'doruva-pill' => __( 'Pill', 'doruva-thema' ),
		),
		'core/separator'  => array(
			'doruva-strong' => __( 'Strong', 'doruva-thema' ),
		),
	);

	foreach ( $styles as $block => $variations ) {
		foreach ( $variations as $name => $label ) {
			register_block_style(
				$block,
				array(
					'name'  => $name,
					'label' => $label,
				)
			);
		}
	}
}
add_action( 'init', 'doruva_thema_register_block_styles' );
