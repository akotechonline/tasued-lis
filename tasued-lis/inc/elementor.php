<?php
/**
 * Elementor integration: widget groups, widgets, editing support for records and
 * Site Templates, and sensible Elementor defaults (theme fonts and colours, no extra CSS).
 *
 * @package TASUED_LIS
 */

defined( 'ABSPATH' ) || exit;

function tl_elementor_categories( $elements_manager ) {
	$elements_manager->add_category( 'tasued-lis', array( 'title' => __( 'TASUED LIS: page sections', 'tasued-lis' ), 'icon' => 'eicon-star' ) );
	$elements_manager->add_category( 'tasued-lis-site', array( 'title' => __( 'TASUED LIS: header and footer', 'tasued-lis' ), 'icon' => 'eicon-header' ) );
}
add_action( 'elementor/elements/categories_registered', 'tl_elementor_categories' );

/**
 * Widget class names, in the order they appear in the Elementor panel.
 */
function tl_widget_classes() {
	return array(
		'TL_Hero_Widget',
		'TL_Page_Header_Widget',
		'TL_Glance_Widget',
		'TL_Ticker_Widget',
		'TL_Stats_Widget',
		'TL_Cards_Widget',
		'TL_Text_Media_Widget',
		'TL_Areas_Widget',
		'TL_People_Widget',
		'TL_Repository_Widget',
		'TL_Research_Widget',
		'TL_Projects_Widget',
		'TL_Publications_Widget',
		'TL_Spotlight_Widget',
		'TL_News_Widget',
		'TL_Events_Widget',
		'TL_Achievements_Widget',
		'TL_Graduates_Widget',
		'TL_Councils_Widget',
		'TL_Alumni_Widget',
		'TL_Opportunities_Widget',
		'TL_Collections_Widget',
		'TL_Courses_Widget',
		'TL_Steps_Widget',
		'TL_FAQs_Widget',
		'TL_Timeline_Widget',
		'TL_Quote_Widget',
		'TL_Buy_Widget',
		'TL_Donate_Widget',
		'TL_CTA_Widget',
		'TL_Contact_Widget',
		'TL_Person_Card_Widget',
		'TL_Form_Widget',
		'TL_Logos_Widget',
		'TL_Jump_Links_Widget',
		'TL_Notice_Widget',
		'TL_Downloads_Widget',
		'TL_Site_Header_Widget',
		'TL_Site_Footer_Widget',
	);
}

function tl_register_widgets( $widgets_manager ) {
	require_once TL_DIR . '/inc/widgets/base.php';
	require_once TL_DIR . '/inc/widgets/listings.php';
	require_once TL_DIR . '/inc/widgets/sections.php';
	foreach ( tl_widget_classes() as $class ) {
		$widgets_manager->register( new $class() );
	}
}
add_action( 'elementor/widgets/register', 'tl_register_widgets' );

/**
 * Pages, posts, records and Site Templates can all be edited with Elementor.
 */
function tl_elementor_post_types() {
	$types = array( 'page', 'post', 'tl_part' );
	foreach ( tl_post_types() as $type => $d ) {
		if ( ! empty( $d[4]['supports'] ) && in_array( 'elementor', $d[4]['supports'], true ) ) {
			$types[] = $type;
		}
	}
	return $types;
}

add_action(
	'after_switch_theme',
	function () {
		update_option( 'elementor_cpt_support', tl_elementor_post_types() );
		// Theme fonts and colours instead of Elementor's defaults; no Font Awesome or Google Fonts from Elementor.
		update_option( 'elementor_disable_color_schemes', 'yes' );
		update_option( 'elementor_disable_typography_schemes', 'yes' );
		update_option( 'elementor_google_font', '0' );
		update_option( 'elementor_font_display', 'swap' );
		update_option( 'elementor_load_fa4_shim', '' );
	}
);

add_filter(
	'option_elementor_cpt_support',
	function ( $types ) {
		return array_values( array_unique( array_merge( (array) $types, tl_elementor_post_types() ) ) );
	}
);

/**
 * Elementor Pro Theme Builder locations (optional).
 */
add_action(
	'elementor/theme/register_locations',
	function ( $locations_manager ) {
		$locations_manager->register_all_core_location();
	}
);

/**
 * Editor-only styles so editors see the theme while building.
 */
add_action(
	'elementor/preview/enqueue_styles',
	function () {
		wp_add_inline_style( 'tl-theme', '.tl-editor-note{display:flex}' );
	}
);

/**
 * Re-run the theme's scripts when a widget is re-rendered in the editor.
 */
add_action(
	'elementor/preview/enqueue_scripts',
	function () {
		wp_add_inline_script( 'tl-theme', 'window.addEventListener("elementor/frontend/init",function(){if(window.elementorFrontend&&elementorFrontend.hooks){elementorFrontend.hooks.addAction("frontend/element_ready/widget",function(el){var n=el[0]||el;if(window.tlInit){window.tlInit(n);}});}});' );
	}
);

/**
 * Whether Elementor data uses only TASUED LIS widgets and plain containers (no animation,
 * motion, sticky, slideshow or video settings), so Elementor's front-end scripts are not needed.
 */
function tl_elements_theme_only( $elements ) {
	foreach ( (array) $elements as $el ) {
		if ( ! is_array( $el ) ) {
			continue;
		}
		if ( 'widget' === ( isset( $el['elType'] ) ? $el['elType'] : '' ) && 0 !== strpos( (string) ( isset( $el['widgetType'] ) ? $el['widgetType'] : '' ), 'tl-' ) ) {
			return false;
		}
		foreach ( array_keys( isset( $el['settings'] ) ? (array) $el['settings'] : array() ) as $key ) {
			if ( preg_match( '/animation|motion_fx|sticky|slideshow|video|parallax/', $key ) ) {
				return false;
			}
		}
		if ( ! empty( $el['elements'] ) && ! tl_elements_theme_only( $el['elements'] ) ) {
			return false;
		}
	}
	return true;
}

function tl_page_needs_elementor_js() {
	if ( ! class_exists( '\Elementor\Plugin' ) || is_admin() || \Elementor\Plugin::$instance->preview->is_preview_mode() || isset( $_GET['elementor-preview'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		return true;
	}
	$ids = array( tl_part_id( 'header' ), tl_part_id( 'footer' ) );
	if ( is_singular() ) {
		$ids[] = get_queried_object_id();
	}
	foreach ( array_filter( $ids ) as $id ) {
		$data = get_post_meta( $id, '_elementor_data', true );
		if ( $data && ! tl_elements_theme_only( is_array( $data ) ? $data : json_decode( $data, true ) ) ) {
			return true;
		}
	}
	return (bool) apply_filters( 'tl_load_elementor_js', false );
}

/**
 * Pages built only from theme widgets skip Elementor's scripts (and jQuery): about 150 KB less.
 */
function tl_trim_elementor_js() {
	static $needed = null;
	if ( null === $needed ) {
		$needed = tl_page_needs_elementor_js();
	}
	if ( $needed ) {
		return;
	}
	foreach ( array( 'elementor-frontend', 'elementor-frontend-modules', 'elementor-webpack-runtime', 'elementor-pro-frontend', 'elementor-waypoints', 'jquery-ui-core', 'elementor-dialog', 'swiper', 'share-link' ) as $h ) {
		wp_dequeue_script( $h );
	}
	$wp_scripts = wp_scripts();
	$uses_jq    = false;
	foreach ( $wp_scripts->queue as $h ) {
		$reg = isset( $wp_scripts->registered[ $h ] ) ? $wp_scripts->registered[ $h ] : null;
		if ( 'jquery' !== $h && $reg && array_intersect( array( 'jquery', 'jquery-core' ), (array) $reg->deps ) ) {
			$uses_jq = true;
		}
	}
	if ( ! $uses_jq ) {
		wp_dequeue_script( 'jquery' );
	}
}
add_action( 'wp_enqueue_scripts', 'tl_trim_elementor_js', 1000 );
add_action( 'wp_print_footer_scripts', 'tl_trim_elementor_js', 1 );
