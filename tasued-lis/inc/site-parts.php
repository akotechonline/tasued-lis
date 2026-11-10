<?php
/**
 * Site Templates (Appearance → Site Templates): the header and footer are Elementor
 * documents, so they can be edited with free Elementor. Until one is published, the
 * built-in header/footer below is used (and the Site Header / Site Footer widgets reuse it).
 *
 * @package TASUED_LIS
 */

defined( 'ABSPATH' ) || exit;

function tl_part_slots() {
	return array(
		'header' => __( 'Site header', 'tasued-lis' ),
		'footer' => __( 'Site footer', 'tasued-lis' ),
	);
}

function tl_register_site_parts() {
	register_post_type(
		'tl_part',
		array(
			'labels'              => array(
				'name'          => __( 'Site Templates', 'tasued-lis' ),
				'singular_name' => __( 'Site Template', 'tasued-lis' ),
				'menu_name'     => __( 'Site Templates', 'tasued-lis' ),
				'edit_item'     => __( 'Edit site template', 'tasued-lis' ),
				'not_found'     => __( 'No templates yet. Run Appearance → TASUED LIS Setup.', 'tasued-lis' ),
			),
			'public'              => false,
			'publicly_queryable'  => true,
			'show_ui'             => true,
			'show_in_menu'        => 'themes.php',
			'show_in_nav_menus'   => false,
			'show_in_rest'        => true,
			'exclude_from_search' => true,
			'rewrite'             => false,
			'query_var'           => 'tl_part',
			'capability_type'     => 'page',
			'map_meta_cap'        => true,
			'supports'            => array( 'title', 'editor', 'elementor' ),
		)
	);
}
add_action( 'init', 'tl_register_site_parts' );

function tl_part_slot( $part_id ) {
	return (string) get_post_meta( $part_id, '_tl_part_slot', true );
}

function tl_part_id( $slot ) {
	$id = (int) get_option( 'tl_part_' . $slot );
	if ( ! $id || 'tl_part' !== get_post_type( $id ) || 'publish' !== get_post_status( $id ) ) {
		return 0;
	}
	return tl_is_elementor_post( $id ) ? $id : 0;
}

function tl_render_site_part( $slot ) {
	if ( is_singular( 'tl_part' ) ) {
		$editing = tl_part_slot( get_queried_object_id() );
		if ( $editing === $slot ) {
			return true;
		}
	}
	$id = tl_part_id( $slot );
	if ( ! $id || ! class_exists( '\Elementor\Plugin' ) ) {
		return false;
	}
	$html = \Elementor\Plugin::$instance->frontend->get_builder_content_for_display( $id, true );
	if ( '' === trim( (string) $html ) ) {
		return false;
	}
	echo $html; // phpcs:ignore WordPress.Security.EscapeOutput
	return true;
}

function tl_protect_site_parts() {
	if ( is_singular( 'tl_part' ) && ! current_user_can( 'edit_post', get_queried_object_id() ) ) {
		global $wp_query;
		$wp_query->set_404();
		status_header( 404 );
		nocache_headers();
	}
}
add_action( 'template_redirect', 'tl_protect_site_parts' );

function tl_part_columns( $columns ) {
	$columns['tl_slot'] = __( 'Used for', 'tasued-lis' );
	unset( $columns['date'] );
	return $columns;
}
add_filter( 'manage_tl_part_posts_columns', 'tl_part_columns' );

function tl_part_column( $column, $post_id ) {
	if ( 'tl_slot' === $column ) {
		$slots = tl_part_slots();
		$slot  = tl_part_slot( $post_id );
		echo esc_html( isset( $slots[ $slot ] ) ? $slots[ $slot ] : '—' ) . ( (int) get_option( 'tl_part_' . $slot ) === (int) $post_id ? ' <strong>' . esc_html__( '(active)', 'tasued-lis' ) . '</strong>' : '' );
	}
}
add_action( 'manage_tl_part_posts_custom_column', 'tl_part_column', 10, 2 );

function tl_part_notice() {
	$screen = get_current_screen();
	if ( $screen && 'edit-tl_part' === $screen->id ) {
		echo '<div class="notice notice-info"><p>' . esc_html__( 'Hover a template and click "Edit with Elementor". The header and footer appear on every page. Menu links are edited in Appearance → Menus; contacts and social links in Appearance → Department Profile.', 'tasued-lis' ) . '</p></div>';
	}
}
add_action( 'admin_notices', 'tl_part_notice' );

/* ---------------------------------------------------------------------
 * Menus
 * ------------------------------------------------------------------- */

/**
 * Menu items of a theme location as a tree.
 */
function tl_menu_tree( $location ) {
	$locations = get_nav_menu_locations();
	if ( empty( $locations[ $location ] ) ) {
		return array();
	}
	$items = wp_get_nav_menu_items( $locations[ $location ] );
	if ( ! $items ) {
		return array();
	}
	_wp_menu_item_classes_by_context( $items );
	$tree = array();
	$refs = array();
	foreach ( $items as $item ) {
		$refs[ $item->ID ] = array( 'item' => $item, 'children' => array() );
	}
	foreach ( $items as $item ) {
		if ( $item->menu_item_parent && isset( $refs[ $item->menu_item_parent ] ) ) {
			$refs[ $item->menu_item_parent ]['children'][] = &$refs[ $item->ID ];
		} else {
			$tree[] = &$refs[ $item->ID ];
		}
	}
	return $tree;
}

function tl_menu_item_current( $item ) {
	$c = (array) $item->classes;
	// WordPress marks the News page as "parent" of every record; only true for news stories.
	if ( (int) $item->object_id === (int) get_option( 'page_for_posts' ) && is_singular() && ! is_singular( 'post' ) ) {
		$c = array_diff( $c, array( 'current_page_parent' ) );
	}
	if ( in_array( 'current-menu-item', $c, true ) || in_array( 'current-menu-ancestor', $c, true ) || in_array( 'current-menu-parent', $c, true ) || in_array( 'current_page_parent', $c, true ) ) {
		return true;
	}
	// Records (people, research, events…) light up the menu item of their listing page.
	if ( is_singular() && ! is_singular( array( 'post', 'page' ) ) ) {
		return untrailingslashit( $item->url ) === untrailingslashit( tl_type_url( get_post_type() ) );
	}
	return false;
}

/**
 * Main navigation with accessible disclosure dropdowns (mega panels for big sections).
 */
function tl_primary_nav( $location = 'primary' ) {
	$tree = tl_menu_tree( $location );
	if ( ! $tree ) {
		return '';
	}
	$out = '<ul class="tl-nav__list">';
	foreach ( $tree as $i => $node ) {
		$item = $node['item'];
		$cur  = tl_menu_item_current( $item );
		foreach ( $node['children'] as $child ) {
			$cur = $cur || tl_menu_item_current( $child['item'] );
		}
		$out .= '<li class="tl-nav__item' . ( $node['children'] ? ' has-panel' : '' ) . ( count( $node['children'] ) > 5 ? ' has-mega' : '' ) . ( $cur ? ' is-current' : '' ) . '">';
		$out .= '<a class="tl-nav__link" href="' . esc_url( $item->url ) . '"' . ( in_array( 'current-menu-item', (array) $item->classes, true ) ? ' aria-current="page"' : '' ) . '>' . esc_html( $item->title ) . '</a>';
		if ( $node['children'] ) {
			$pid  = 'tl-panel-' . $item->ID;
			$out .= '<button class="tl-nav__toggle" type="button" aria-expanded="false" aria-controls="' . esc_attr( $pid ) . '"><span class="screen-reader-text">' . esc_html( sprintf( /* translators: %s: section */ __( '%s submenu', 'tasued-lis' ), $item->title ) ) . '</span>' . tl_icon( 'chevron-down', 14 ) . '</button>';
			$wide = count( $node['children'] ) > 5;
			$out .= '<div class="tl-panel' . ( $wide ? ' tl-panel--wide' : '' ) . '" id="' . esc_attr( $pid ) . '">';
			if ( $wide ) {
				$out .= '<div class="tl-panel__intro"><p class="tl-panel__title">' . esc_html( $item->title ) . '</p>' . ( $item->description ? '<p>' . esc_html( $item->description ) . '</p>' : '' ) . tl_more( $item->url, sprintf( /* translators: %s: section */ __( 'Explore %s', 'tasued-lis' ), $item->title ) ) . '</div>';
			}
			$out .= '<ul class="tl-panel__list">';
			foreach ( $node['children'] as $child ) {
				$c    = $child['item'];
				$out .= '<li><a href="' . esc_url( $c->url ) . '"' . ( in_array( 'current-menu-item', (array) $c->classes, true ) ? ' aria-current="page"' : '' ) . '><span>' . esc_html( $c->title ) . '</span>' . ( $c->description ? '<small>' . esc_html( $c->description ) . '</small>' : '' ) . '</a></li>';
			}
			$out .= '</ul></div>';
		}
		$out .= '</li>';
	}
	return $out . '</ul>';
}

function tl_simple_menu( $location, $class = 'tl-links' ) {
	$tree = tl_menu_tree( $location );
	if ( ! $tree ) {
		return '';
	}
	$out = '<ul class="' . esc_attr( $class ) . '">';
	foreach ( $tree as $node ) {
		$out .= '<li><a href="' . esc_url( $node['item']->url ) . '">' . esc_html( $node['item']->title ) . '</a></li>';
	}
	return $out . '</ul>';
}

function tl_menu_name( $location ) {
	$locations = get_nav_menu_locations();
	$menu      = ! empty( $locations[ $location ] ) ? wp_get_nav_menu_object( $locations[ $location ] ) : null;
	return $menu ? $menu->name : '';
}

/* ---------------------------------------------------------------------
 * Built-in header and footer
 * ------------------------------------------------------------------- */

/**
 * @param array $o Options: topbar, cta_text, cta_link, search, sticky.
 */
function tl_header_html( $o = array() ) {
	$o = wp_parse_args(
		$o,
		array(
			'topbar'   => true,
			'cta_text' => __( 'How to apply', 'tasued-lis' ),
			'cta_link' => tl_page_url( 'how-to-apply' ),
			'search'   => true,
			'sticky'   => true,
		)
	);
	$out = '<header class="tl-header' . ( $o['sticky'] ? ' tl-header--sticky' : '' ) . '" data-header>';
	if ( $o['topbar'] ) {
		$contact = '';
		if ( tl_opt( 'email' ) ) {
			$contact .= '<a href="mailto:' . esc_attr( antispambot( tl_opt( 'email' ) ) ) . '">' . tl_icon( 'mail', 14 ) . '<span>' . esc_html( antispambot( tl_opt( 'email' ) ) ) . '</span></a>';
		}
		if ( tl_opt( 'phone' ) ) {
			$contact .= '<a href="tel:' . esc_attr( preg_replace( '/[^0-9+]/', '', tl_opt( 'phone' ) ) ) . '">' . tl_icon( 'phone', 14 ) . '<span>' . esc_html( tl_opt( 'phone' ) ) . '</span></a>';
		}
		$out .= '<div class="tl-topbar"><div class="tl-container tl-topbar__inner"><p class="tl-topbar__uni"><a href="' . esc_url( tl_opt( 'university_url' ) ) . '">' . esc_html( tl_opt( 'university' ) ) . '</a></p>' . tl_simple_menu( 'topbar', 'tl-topbar__links' ) . '<div class="tl-topbar__contact">' . $contact . tl_social_html( 'tl-social tl-social--sm' ) . '</div></div></div>';
	}
	$out .= '<div class="tl-bar"><div class="tl-container tl-bar__inner">' . tl_logo();
	$out .= '<nav class="tl-nav" id="tl-nav" aria-label="' . esc_attr__( 'Main', 'tasued-lis' ) . '"><div class="tl-nav__drawer-head">' . tl_logo() . '<button class="tl-iconbtn" type="button" data-nav-close aria-label="' . esc_attr__( 'Close menu', 'tasued-lis' ) . '">' . tl_icon( 'close', 20 ) . '</button></div>' . tl_primary_nav() . '<div class="tl-nav__drawer-foot">' . tl_btn( $o['cta_link'] ? ( is_array( $o['cta_link'] ) ? $o['cta_link']['url'] : $o['cta_link'] ) : '', $o['cta_text'], 'gold' ) . tl_social_html() . '</div></nav>';
	$out .= '<div class="tl-bar__actions">';
	if ( $o['search'] ) {
		$out .= '<button class="tl-iconbtn" type="button" data-search-open aria-label="' . esc_attr__( 'Search', 'tasued-lis' ) . '">' . tl_icon( 'search', 19 ) . '</button>';
	}
	$cta_url = is_array( $o['cta_link'] ) ? ( isset( $o['cta_link']['url'] ) ? $o['cta_link']['url'] : '' ) : $o['cta_link'];
	$out    .= $o['cta_text'] && $cta_url ? '<a class="tl-btn tl-btn--gold tl-bar__cta" href="' . esc_url( $cta_url ) . '">' . esc_html( $o['cta_text'] ) . '</a>' : '';
	$out    .= '<button class="tl-iconbtn tl-bar__menu" type="button" data-nav-open aria-controls="tl-nav" aria-expanded="false" aria-label="' . esc_attr__( 'Open menu', 'tasued-lis' ) . '">' . tl_icon( 'menu', 22 ) . '</button></div></div></div>';
	$out    .= '<div class="tl-search" role="dialog" aria-modal="true" aria-label="' . esc_attr__( 'Search', 'tasued-lis' ) . '" hidden data-search><div class="tl-container"><form role="search" method="get" action="' . esc_url( home_url( '/' ) ) . '" class="tl-search__form"><label class="screen-reader-text" for="tl-search-input">' . esc_html__( 'Search the website', 'tasued-lis' ) . '</label>' . tl_icon( 'search', 22 ) . '<input id="tl-search-input" type="search" name="s" placeholder="' . esc_attr__( 'Search lecturers, research, courses, news…', 'tasued-lis' ) . '" autocomplete="off"><button class="tl-btn tl-btn--primary" type="submit">' . esc_html__( 'Search', 'tasued-lis' ) . '</button><button class="tl-iconbtn" type="button" data-search-close aria-label="' . esc_attr__( 'Close search', 'tasued-lis' ) . '">' . tl_icon( 'close', 20 ) . '</button></form></div></div>';
	return $out . '<div class="tl-scrim" data-scrim hidden></div></header>';
}

/**
 * @param array $o Options: about, cta, show_map.
 */
function tl_footer_html( $o = array() ) {
	$o     = wp_parse_args( $o, array( 'about' => tl_opt( 'tagline' ), 'cta' => true ) );
	$cols  = '';
	foreach ( array( 'footer_1', 'footer_2', 'footer_3' ) as $loc ) {
		$menu = tl_simple_menu( $loc, 'tl-footer__links' );
		if ( $menu ) {
			$cols .= '<div class="tl-footer__col"><h2 class="tl-footer__title">' . esc_html( tl_menu_name( $loc ) ) . '</h2>' . $menu . '</div>';
		}
	}
	$contact  = '<ul class="tl-footer__contact">';
	$contact .= tl_opt( 'address' ) ? '<li>' . tl_icon( 'map-pin', 16 ) . '<span>' . esc_html( tl_opt( 'address' ) ) . '</span></li>' : '';
	$contact .= tl_opt( 'email' ) ? '<li>' . tl_icon( 'mail', 16 ) . '<a href="mailto:' . esc_attr( antispambot( tl_opt( 'email' ) ) ) . '">' . esc_html( antispambot( tl_opt( 'email' ) ) ) . '</a></li>' : '';
	$contact .= tl_opt( 'phone' ) ? '<li>' . tl_icon( 'phone', 16 ) . '<a href="tel:' . esc_attr( preg_replace( '/[^0-9+]/', '', tl_opt( 'phone' ) ) ) . '">' . esc_html( tl_opt( 'phone' ) ) . '</a></li>' : '';
	$contact .= tl_opt( 'office_hours' ) ? '<li>' . tl_icon( 'clock', 16 ) . '<span>' . esc_html( tl_opt( 'office_hours' ) ) . '</span></li>' : '';
	$contact .= '</ul>';
	$out  = '<footer class="tl-footer">';
	if ( $o['cta'] ) {
		$out .= '<div class="tl-footer__cta"><div class="tl-container tl-footer__cta-inner"><div><p class="tl-footer__cta-title">' . esc_html__( 'Have news, an achievement or a story to share?', 'tasued-lis' ) . '</p><p>' . esc_html__( 'Lecturers, students, alumni and partners can send it to the department in two minutes.', 'tasued-lis' ) . '</p></div><div class="tl-actions">' . tl_btn( tl_opt( 'submit_url' ) ? tl_opt( 'submit_url' ) : tl_page_url( 'submit-news' ), __( 'Submit news', 'tasued-lis' ), 'gold' ) . tl_btn( tl_page_url( 'alumni-registration' ), __( 'Join the alumni network', 'tasued-lis' ), 'ghost-light' ) . '</div></div></div>';
	}
	$out .= '<div class="tl-container tl-footer__main"><div class="tl-footer__brand">' . tl_logo( 'light' ) . '<p>' . esc_html( $o['about'] ) . '</p>' . $contact . tl_social_html() . '</div>' . $cols . '</div>';
	$out .= '<div class="tl-footer__bottom"><div class="tl-container tl-footer__bottom-inner"><p>&copy; ' . esc_html( gmdate( 'Y' ) . ' ' . tl_opt( 'department' ) . ', ' . tl_opt( 'university' ) ) . '</p>' . tl_simple_menu( 'legal', 'tl-footer__legal' ) . tl_footer_credit() . '<a class="tl-totop" href="#top" data-totop>' . tl_icon( 'arrow-up', 16 ) . esc_html__( 'Back to top', 'tasued-lis' ) . '</a></div></div>';
	return $out . '</footer>';
}

/* [tl_sitemap]: every page in the main menu, then the footer's website-information links. Updates with the menus. */
add_shortcode(
	'tl_sitemap',
	function () {
		$out = wp_nav_menu( array( 'theme_location' => 'primary', 'container' => false, 'menu_class' => 'tl-sitemap', 'depth' => 3, 'fallback_cb' => false, 'echo' => false ) );
		$legal = wp_nav_menu( array( 'theme_location' => 'legal', 'container' => false, 'menu_class' => 'tl-sitemap__legal', 'depth' => 1, 'fallback_cb' => false, 'echo' => false ) );
		if ( $legal ) {
			$out .= '<h2 class="tl-sitemap__title">' . esc_html__( 'About this website', 'tasued-lis' ) . '</h2>' . $legal;
		}
		return '<nav class="tl-sitemap-w" aria-label="' . esc_attr__( 'Site map', 'tasued-lis' ) . '">' . $out . '</nav>';
	}
);
