<?php
/**
 * Theme supports, menus, image sizes, assets and front-end performance.
 *
 * @package TASUED_LIS
 */

defined( 'ABSPATH' ) || exit;

function tl_setup() {
	load_theme_textdomain( 'tasued-lis', TL_DIR . '/languages' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
	add_theme_support( 'custom-logo', array( 'height' => 80, 'width' => 260, 'flex-width' => true, 'flex-height' => true ) );

	add_image_size( 'tl-card', 720, 450, true );
	add_image_size( 'tl-portrait', 480, 600, true );
	add_image_size( 'tl-wide', 1600, 0, false );

	register_nav_menus(
		array(
			'primary'  => __( 'Main menu (with dropdowns)', 'tasued-lis' ),
			'topbar'   => __( 'Top bar quick links', 'tasued-lis' ),
			'footer_1' => __( 'Footer column 1', 'tasued-lis' ),
			'footer_2' => __( 'Footer column 2', 'tasued-lis' ),
			'footer_3' => __( 'Footer column 3', 'tasued-lis' ),
			'legal'    => __( 'Footer bottom links', 'tasued-lis' ),
		)
	);
}
add_action( 'after_setup_theme', 'tl_setup' );

function tl_content_width() {
	$GLOBALS['content_width'] = 760;
}
add_action( 'after_setup_theme', 'tl_content_width', 0 );

/**
 * Fonts: Merriweather (headings) and DM Sans (text), only the weights in use, swapped in.
 */
function tl_fonts_url() {
	return 'https://fonts.googleapis.com/css2?family=DM+Sans:opsz,wght@9..40,400;9..40,500;9..40,700&family=Merriweather:wght@700;900&display=swap';
}

/**
 * Minified copy of an asset when one ships with the theme (and SCRIPT_DEBUG is off).
 */
function tl_min( $path ) {
	$min = preg_replace( '/\.(css|js)$/', '.min.$1', $path );
	return ( ! defined( 'SCRIPT_DEBUG' ) || ! SCRIPT_DEBUG ) && file_exists( TL_DIR . '/assets/' . $min ) ? $min : $path;
}

/**
 * Marks the page as scripted before it paints, so scroll animations never flash.
 */
function tl_js_class() {
	echo "<script>(function(d){d.classList.add('tl-js');setTimeout(function(){if(!window.tlReady){d.classList.remove('tl-js');}},4000);})(document.documentElement);</script>\n";
}
add_action( 'wp_head', 'tl_js_class', 0 );

function tl_assets() {
	wp_enqueue_style( 'tl-fonts', tl_fonts_url(), array(), null );
	wp_enqueue_style( 'tl-theme', tl_asset( tl_min( 'css/theme.css' ) ), array(), TL_VERSION );
	wp_enqueue_script( 'tl-theme', tl_asset( tl_min( 'js/theme.js' ) ), array(), TL_VERSION, array( 'strategy' => 'defer', 'in_footer' => true ) );
	wp_localize_script(
		'tl-theme',
		'tlTheme',
		array(
			'i18n' => array(
				'copied'    => __( 'Copied', 'tasued-lis' ),
				'noResults' => __( 'No matching items. Try another filter or word.', 'tasued-lis' ),
				'results'   => __( '%d items', 'tasued-lis' ),
				/* translators: 1: shown 2: total */
				'showing'   => __( 'Showing %1$d of %2$d', 'tasued-lis' ),
				'clear'     => __( 'Clear filters', 'tasued-lis' ),
				'closeImg'  => __( 'Close image', 'tasued-lis' ),
				'open'      => __( 'Open menu', 'tasued-lis' ),
				'close'     => __( 'Close menu', 'tasued-lis' ),
			),
		)
	);
	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'tl_assets' );

function tl_resource_hints( $urls, $relation ) {
	if ( 'preconnect' === $relation ) {
		$urls[] = 'https://fonts.googleapis.com';
		$urls[] = array( 'href' => 'https://fonts.gstatic.com', 'crossorigin' => 'anonymous' );
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'tl_resource_hints', 10, 2 );

/**
 * Elementor's editor uses the same stylesheet so pages look right while editing.
 */
function tl_elementor_preview_styles() {
	wp_enqueue_style( 'tl-fonts', tl_fonts_url(), array(), null );
	wp_enqueue_style( 'tl-theme', tl_asset( tl_min( 'css/theme.css' ) ), array(), TL_VERSION );
}
add_action( 'elementor/preview/enqueue_styles', 'tl_elementor_preview_styles' );

/**
 * Fewer requests: emoji scripts, generator tags and unused head links removed;
 * block library CSS only where blocks are used.
 */
function tl_performance_cleanup() {
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
	remove_action( 'admin_print_styles', 'print_emoji_styles' );
	remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
	remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
	remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
	remove_action( 'wp_head', 'wp_generator' );
	remove_action( 'wp_head', 'wlwmanifest_link' );
	remove_action( 'wp_head', 'rsd_link' );
	remove_action( 'wp_head', 'wp_shortlink_wp_head' );
	add_filter( 'should_load_separate_core_block_assets', '__return_true' );
	// WordPress's sizes="auto" on lazy images can leave images inside aspect-ratio frames unpainted.
	add_filter( 'wp_img_tag_add_auto_sizes', '__return_false' );
}
add_action( 'init', 'tl_performance_cleanup' );

function tl_dequeue_unused() {
	wp_dequeue_style( 'wp-img-auto-sizes-contain' );
	if ( is_singular() && tl_is_elementor_post( get_queried_object_id() ) ) {
		wp_dequeue_style( 'wp-block-library' );
		wp_dequeue_style( 'global-styles' );
		wp_dequeue_style( 'classic-theme-styles' );
	}
}
add_action( 'wp_enqueue_scripts', 'tl_dequeue_unused', 100 );

function tl_body_classes( $classes ) {
	if ( is_singular() && tl_is_elementor_post( get_queried_object_id() ) ) {
		$classes[] = 'tl-builder-page';
	}
	return $classes;
}
add_filter( 'body_class', 'tl_body_classes' );

function tl_excerpt_length() {
	return 26;
}
add_filter( 'excerpt_length', 'tl_excerpt_length' );

function tl_excerpt_more() {
	return '…';
}
add_filter( 'excerpt_more', 'tl_excerpt_more' );

/**
 * Block styles for news writers (choose them in a block's "Styles" panel).
 */
function tl_block_styles() {
	register_block_style( 'core/paragraph', array( 'name' => 'tl-callout', 'label' => __( 'Callout', 'tasued-lis' ) ) );
	register_block_style( 'core/paragraph', array( 'name' => 'tl-takeaway', 'label' => __( 'Key takeaway', 'tasued-lis' ) ) );
	register_block_style( 'core/quote', array( 'name' => 'tl-pull', 'label' => __( 'Pull quote', 'tasued-lis' ) ) );
}
add_action( 'init', 'tl_block_styles' );

/**
 * Upload limits that suit low-data visitors: oversized photos are scaled to 2000 px.
 */
add_filter(
	'big_image_size_threshold',
	function () {
		return 2000;
	}
);
add_filter(
	'jpeg_quality',
	function () {
		return 78;
	}
);
