<?php
/**
 * Theme setup: supports, styles and pattern categories.
 *
 * @package Doruva_Thema
 */

defined( 'ABSPATH' ) || exit;

/**
 * Registers theme supports and editor styles.
 */
function doruva_thema_setup() {
	load_theme_textdomain( 'doruva-thema', get_template_directory() . '/languages' );

	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'html5', array( 'comment-form', 'comment-list', 'search-form', 'gallery', 'caption', 'style', 'script' ) );
	add_editor_style( array( 'assets/css/theme.css', 'assets/css/sections.css', 'assets/css/icons.css' ) );
}
add_action( 'after_setup_theme', 'doruva_thema_setup' );

/**
 * Enqueues the single front-end stylesheet.
 */
function doruva_thema_enqueue_styles() {
	wp_enqueue_style(
		'doruva-thema',
		get_theme_file_uri( 'assets/css/theme.css' ),
		array(),
		DORUVA_THEMA_VERSION
	);
	wp_enqueue_style(
		'doruva-thema-sections',
		get_theme_file_uri( 'assets/css/sections.css' ),
		array( 'doruva-thema' ),
		DORUVA_THEMA_VERSION
	);

	wp_enqueue_script(
		'doruva-thema',
		get_theme_file_uri( 'assets/js/doruva.js' ),
		array(),
		DORUVA_THEMA_VERSION,
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);
	wp_add_inline_script(
		'doruva-thema',
		'window.doruvaThema = ' . wp_json_encode(
			array(
				'prev'    => __( 'Previous', 'doruva-thema' ),
				'next'    => __( 'Next', 'doruva-thema' ),
				/* translators: 1: current slide number, 2: number of slides. */
				'slide'   => __( 'Slide %1$s of %2$s', 'doruva-thema' ),
				'close'   => __( 'Close', 'doruva-thema' ),
				'gallery' => __( 'Image gallery', 'doruva-thema' ),
			)
		) . ';',
		'before'
	);
}
add_action( 'wp_enqueue_scripts', 'doruva_thema_enqueue_styles' );

/**
 * Slug of the active style variation, when the variation declares one
 * (settings.custom.doruva.variation). Empty for the default style.
 *
 * @return string
 */
function doruva_thema_active_variation() {
	$slug = function_exists( 'wp_get_global_settings' ) ? wp_get_global_settings( array( 'custom', 'doruva', 'variation' ) ) : '';
	return is_string( $slug ) ? sanitize_key( $slug ) : '';
}

/**
 * Stylesheet that belongs to one style variation only (assets/css/variations/<slug>.css).
 * Loaded only while that variation is active, so it can never affect another one.
 *
 * @return string Relative path or empty string.
 */
function doruva_thema_variation_stylesheet() {
	$slug = doruva_thema_active_variation();
	if ( '' === $slug ) {
		return '';
	}
	$file = 'assets/css/variations/' . $slug . '.css';
	return file_exists( get_theme_file_path( $file ) ) ? $file : '';
}

/**
 * Front end: the variation stylesheet loads after the shared section styles.
 */
function doruva_thema_enqueue_variation_style() {
	$file = doruva_thema_variation_stylesheet();
	if ( $file ) {
		wp_enqueue_style( 'doruva-thema-variation', get_theme_file_uri( $file ), array( 'doruva-thema-sections' ), DORUVA_THEMA_VERSION );
	}
}
add_action( 'wp_enqueue_scripts', 'doruva_thema_enqueue_variation_style', 20 );

/**
 * Editors (post and site editor canvas): the same variation stylesheet.
 */
function doruva_thema_editor_variation_style() {
	if ( ! is_admin() ) {
		return;
	}
	$file = doruva_thema_variation_stylesheet();
	if ( $file ) {
		wp_enqueue_style( 'doruva-thema-variation-editor', get_theme_file_uri( $file ), array(), DORUVA_THEMA_VERSION );
	}
}
add_action( 'enqueue_block_assets', 'doruva_thema_editor_variation_style' );

/**
 * Registers pattern categories used by the bundled patterns.
 */
function doruva_thema_pattern_categories() {
	$categories = array(
		'doruva-hero'     => array( __( 'Doruva: Heroes', 'doruva-thema' ), __( 'Opening sections for landing pages.', 'doruva-thema' ) ),
		'doruva-sections' => array( __( 'Doruva: Sections', 'doruva-thema' ), __( 'Features, services, stats, team and more.', 'doruva-thema' ) ),
		'doruva-social'   => array( __( 'Doruva: Social proof', 'doruva-thema' ), __( 'Testimonials, logos and numbers.', 'doruva-thema' ) ),
		'doruva-posts'    => array( __( 'Doruva: Posts', 'doruva-thema' ), __( 'Blog grids and lists.', 'doruva-thema' ) ),
		'doruva-pages'    => array( __( 'Doruva: Page layouts', 'doruva-thema' ), __( 'Full page compositions.', 'doruva-thema' ) ),
	);
	foreach ( $categories as $slug => $data ) {
		register_block_pattern_category(
			$slug,
			array(
				'label'       => $data[0],
				'description' => $data[1],
			)
		);
	}
}
add_action( 'init', 'doruva_thema_pattern_categories' );

/**
 * Returns the URL of a bundled placeholder image.
 *
 * @param string $file File name inside assets/images.
 * @return string
 */
function doruva_thema_image( $file ) {
	/**
	 * Filters the URL of a bundled pattern image.
	 *
	 * @param string $url  Image URL.
	 * @param string $file File name.
	 */
	return apply_filters( 'doruva_thema_image_url', get_theme_file_uri( 'assets/images/' . $file ), $file );
}

/**
 * Remembers which query loops are "related posts" loops (class doruva-related).
 *
 * @param array $parsed Parsed block.
 * @return array
 */
function doruva_thema_mark_related_query( $parsed ) {
	if ( 'core/query' === $parsed['blockName'] && ! empty( $parsed['attrs']['className'] ) && false !== strpos( $parsed['attrs']['className'], 'doruva-related' ) && isset( $parsed['attrs']['queryId'] ) ) {
		$GLOBALS['doruva_thema_related_queries'][ (int) $parsed['attrs']['queryId'] ] = true;
	}
	return $parsed;
}
add_filter( 'render_block_data', 'doruva_thema_mark_related_query' );

/**
 * Related loops on single posts show posts from the same category, without
 * the post being read.
 *
 * @param array    $query Query vars.
 * @param WP_Block $block Post template block.
 * @return array
 */
function doruva_thema_related_query( $query, $block ) {
	$query_id = isset( $block->context['queryId'] ) ? (int) $block->context['queryId'] : -1;
	if ( ! is_singular( 'post' ) || empty( $GLOBALS['doruva_thema_related_queries'][ $query_id ] ) ) {
		return $query;
	}
	$post_id               = get_queried_object_id();
	$query['post__not_in'] = array( $post_id ); // phpcs:ignore WordPressVIPMinimum.Performance.WPQueryParams.PostNotIn_post__not_in -- Excludes the post being read.
	$categories            = wp_get_post_categories( $post_id );
	if ( $categories ) {
		$same = get_posts(
			array(
				'category__in'   => $categories,
				'post__not_in'   => array( $post_id ), // phpcs:ignore WordPressVIPMinimum.Performance.WPQueryParams.PostNotIn_post__not_in -- Excludes the post being read.
				'posts_per_page' => 2,
				'fields'         => 'ids',
				'no_found_rows'  => true,
			)
		);
		// Only narrow to the category when it has enough other posts.
		if ( count( $same ) >= 2 ) {
			$query['category__in'] = $categories;
		}
	}
	$query['ignore_sticky_posts'] = true;
	return $query;
}
add_filter( 'query_loop_block_query_vars', 'doruva_thema_related_query', 10, 2 );

/**
 * Single posts carry their categories as body classes (doruva-term-<slug>),
 * so a style variation can colour a story by its section.
 *
 * @param string[] $classes Body classes.
 * @return string[]
 */
function doruva_thema_term_body_class( $classes ) {
	if ( is_singular( 'post' ) ) {
		foreach ( (array) get_the_category( get_queried_object_id() ) as $term ) {
			$classes[] = 'doruva-term-' . sanitize_html_class( $term->slug );
		}
	}
	return $classes;
}
add_filter( 'body_class', 'doruva_thema_term_body_class' );
