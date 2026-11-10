<?php
/**
 * Small helpers used across the theme.
 *
 * @package TASUED_LIS
 */

defined( 'ABSPATH' ) || exit;

function tl_asset( $path ) {
	return TL_URI . '/assets/' . ltrim( $path, '/' );
}

function tl_elementor_active() {
	return did_action( 'elementor/loaded' ) || class_exists( '\Elementor\Plugin' );
}

function tl_is_elementor_post( $post_id = 0 ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	return $post_id && 'builder' === get_post_meta( $post_id, '_elementor_edit_mode', true ) && get_post_meta( $post_id, '_elementor_data', true );
}

/**
 * URL of a page by its slug (or the home URL when missing).
 */
function tl_page_url( $slug ) {
	if ( '' === $slug || 'home' === $slug ) {
		return home_url( '/' );
	}
	static $cache = array();
	if ( isset( $cache[ $slug ] ) ) {
		return $cache[ $slug ];
	}
	$page = get_page_by_path( $slug );
	if ( ! $page && false === strpos( $slug, '/' ) ) {
		// Nested pages (e.g. admissions/how-to-apply) are found by their own slug.
		$found = get_posts( array( 'post_type' => 'page', 'name' => $slug, 'numberposts' => 1, 'post_status' => 'publish' ) );
		$page  = $found ? $found[0] : null;
	}
	$url = $page ? get_permalink( $page ) : home_url( '/' . trim( $slug, '/' ) . '/' );
	if ( $page ) {
		$cache[ $slug ] = $url;
	}
	return $url;
}

/**
 * Meta value saved by the detail boxes ( "_tl_" + key ).
 */
function tl_meta( $key, $post_id = 0 ) {
	return get_post_meta( $post_id ? $post_id : get_the_ID(), '_tl_' . $key, true );
}

/**
 * Text with one item per line → array of non-empty lines.
 */
function tl_lines( $text ) {
	return array_values( array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', (string) $text ) ), 'strlen' ) );
}

/**
 * Inline HTML allowed in headings and short texts (emphasis and line breaks).
 */
function tl_kses_inline( $text ) {
	return wp_kses(
		$text,
		array(
			'em'     => array( 'class' => true ),
			'strong' => array(),
			'br'     => array(),
			'span'   => array( 'class' => true ),
			'a'      => array( 'href' => true, 'target' => true, 'rel' => true ),
		)
	);
}

/**
 * Inline SVG icons (Lucide, MIT licence).
 */
function tl_icon( $name, $size = 18, $class = '' ) {
	static $paths = null;
	if ( null === $paths ) {
		$paths = array(
			'arrow-right'    => '<path d="M5 12h14"/><path d="m12 5 7 7-7 7"/>',
			'arrow-up-right' => '<path d="M7 7h10v10"/><path d="M7 17 17 7"/>',
			'arrow-left'     => '<path d="m12 19-7-7 7-7"/><path d="M19 12H5"/>',
			'arrow-up'       => '<path d="m5 12 7-7 7 7"/><path d="M12 19V5"/>',
			'chevron-down'   => '<path d="m6 9 6 6 6-6"/>',
			'chevron-right'  => '<path d="m9 18 6-6-6-6"/>',
			'chevron-left'   => '<path d="m15 18-6-6 6-6"/>',
			'search'         => '<circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>',
			'menu'           => '<path d="M4 6h16"/><path d="M4 12h16"/><path d="M4 18h16"/>',
			'close'          => '<path d="M18 6 6 18"/><path d="m6 6 12 12"/>',
			'mail'           => '<rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>',
			'phone'          => '<path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>',
			'whatsapp'       => '<path d="M21 12a9 9 0 0 1-13.5 7.8L3 21l1.2-4.5A9 9 0 1 1 21 12z"/><path d="M9 10c.5 2 2 3.5 4 4l1.2-1.2 2 1-1 2c-3 0-7-4-7-7l2-1 1 2z"/>',
			'map-pin'        => '<path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/>',
			'clock'          => '<circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/>',
			'calendar'       => '<rect width="18" height="18" x="3" y="4" rx="2"/><path d="M16 2v4"/><path d="M8 2v4"/><path d="M3 10h18"/>',
			'users'          => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>',
			'user'           => '<path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>',
			'graduation'     => '<path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/>',
			'book'           => '<path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/>',
			'library'        => '<path d="m16 6 4 14"/><path d="M12 6v14"/><path d="M8 8v12"/><path d="M4 4v16"/>',
			'archive'        => '<rect width="20" height="5" x="2" y="3" rx="1"/><path d="M4 8v11a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8"/><path d="M10 12h4"/>',
			'database'       => '<ellipse cx="12" cy="5" rx="9" ry="3"/><path d="M3 5v14a9 3 0 0 0 18 0V5"/><path d="M3 12a9 3 0 0 0 18 0"/>',
			'search-check'   => '<path d="m8 11 2 2 4-4"/><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>',
			'network'        => '<rect x="16" y="16" width="6" height="6" rx="1"/><rect x="2" y="16" width="6" height="6" rx="1"/><rect x="9" y="2" width="6" height="6" rx="1"/><path d="M5 16v-3a1 1 0 0 1 1-1h12a1 1 0 0 1 1 1v3"/><path d="M12 12V8"/>',
			'cpu'            => '<rect width="16" height="16" x="4" y="4" rx="2"/><rect width="6" height="6" x="9" y="9" rx="1"/><path d="M15 2v2"/><path d="M15 20v2"/><path d="M2 15h2"/><path d="M2 9h2"/><path d="M20 15h2"/><path d="M20 9h2"/><path d="M9 2v2"/><path d="M9 20v2"/>',
			'monitor'        => '<rect width="20" height="14" x="2" y="3" rx="2"/><path d="M8 21h8"/><path d="M12 17v4"/>',
			'building'       => '<rect width="16" height="20" x="4" y="2" rx="2"/><path d="M9 22v-4h6v4"/><path d="M8 6h.01"/><path d="M16 6h.01"/><path d="M12 6h.01"/><path d="M12 10h.01"/><path d="M12 14h.01"/><path d="M16 10h.01"/><path d="M16 14h.01"/><path d="M8 10h.01"/><path d="M8 14h.01"/>',
			'landmark'       => '<path d="M3 22h18"/><path d="M6 18v-7"/><path d="M10 18v-7"/><path d="M14 18v-7"/><path d="M18 18v-7"/><path d="M12 2 20 7H4z"/>',
			'briefcase'      => '<rect width="20" height="14" x="2" y="7" rx="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/>',
			'handshake'      => '<path d="m11 17 2 2a1 1 0 1 0 3-3"/><path d="m14 14 2.5 2.5a1 1 0 1 0 3-3l-3.88-3.88a3 3 0 0 0-4.24 0l-.88.88a1 1 0 1 1-3-3l2.81-2.81a5.79 5.79 0 0 1 7.06-.87l.47.28a2 2 0 0 0 1.42.25L21 4"/><path d="m21 3 1 11h-2"/><path d="M3 3 2 14l6.5 6.5a1 1 0 1 0 3-3"/><path d="M3 4h8"/>',
			'award'          => '<circle cx="12" cy="8" r="6"/><path d="M15.48 12.89 17 22l-5-3-5 3 1.52-9.11"/>',
			'trophy'         => '<path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6"/><path d="M18 9h1.5a2.5 2.5 0 0 0 0-5H18"/><path d="M4 22h16"/><path d="M10 14.66V17c0 .55-.47.98-.97 1.21C7.85 18.75 7 20.24 7 22"/><path d="M14 14.66V17c0 .55.47.98.97 1.21C16.15 18.75 17 20.24 17 22"/><path d="M18 2H6v7a6 6 0 0 0 12 0V2Z"/>',
			'star'           => '<path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01z"/>',
			'sparkles'       => '<path d="M9.94 15.5A2 2 0 0 0 8.5 14.06l-6.14-1.58a.5.5 0 0 1 0-.96L8.5 9.94A2 2 0 0 0 9.94 8.5l1.58-6.14a.5.5 0 0 1 .96 0l1.58 6.14a2 2 0 0 0 1.44 1.44l6.14 1.58a.5.5 0 0 1 0 .96l-6.14 1.58a2 2 0 0 0-1.44 1.44l-1.58 6.14a.5.5 0 0 1-.96 0z"/>',
			'file-text'      => '<path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/><path d="M14 2v4a2 2 0 0 0 2 2h4"/><path d="M10 9H8"/><path d="M16 13H8"/><path d="M16 17H8"/>',
			'download'       => '<path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><path d="m7 10 5 5 5-5"/><path d="M12 15V3"/>',
			'link'           => '<path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/>',
			'external'       => '<path d="M15 3h6v6"/><path d="M10 14 21 3"/><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/>',
			'globe'          => '<circle cx="12" cy="12" r="10"/><path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"/><path d="M2 12h20"/>',
			'check'          => '<path d="M20 6 9 17l-5-5"/>',
			'check-circle'   => '<circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/>',
			'info'           => '<circle cx="12" cy="12" r="10"/><path d="M12 16v-4"/><path d="M12 8h.01"/>',
			'lock'           => '<rect width="18" height="11" x="3" y="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>',
			'eye'            => '<path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/>',
			'image'          => '<rect width="18" height="18" x="3" y="3" rx="2" ry="2"/><circle cx="9" cy="9" r="2"/><path d="m21 15-3.09-3.09a2 2 0 0 0-2.82 0L6 21"/>',
			'mic'            => '<path d="M12 2a3 3 0 0 0-3 3v7a3 3 0 0 0 6 0V5a3 3 0 0 0-3-3Z"/><path d="M19 10v2a7 7 0 0 1-14 0v-2"/><path d="M12 19v3"/>',
			'video'          => '<path d="m16 13 5.22 3.48a.5.5 0 0 0 .78-.42V7.94a.5.5 0 0 0-.78-.42L16 11"/><rect x="2" y="6" width="14" height="12" rx="2"/>',
			'leaf'           => '<path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/><path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/>',
			'compass'        => '<circle cx="12" cy="12" r="10"/><path d="m16.24 7.76-2.12 6.36-6.36 2.12 2.12-6.36 6.36-2.12z"/>',
			'layers'         => '<path d="m12.83 2.18a2 2 0 0 0-1.66 0L2.6 6.08a1 1 0 0 0 0 1.83l8.58 3.91a2 2 0 0 0 1.66 0l8.58-3.9a1 1 0 0 0 0-1.83Z"/><path d="m22 17.65-9.17 4.16a2 2 0 0 1-1.66 0L2 17.65"/><path d="m22 12.65-9.17 4.16a2 2 0 0 1-1.66 0L2 12.65"/>',
			'quote'          => '<path d="M3 21c3 0 7-1 7-8V5c0-1.25-.756-2.017-2-2H4c-1.25 0-2 .75-2 1.972V11c0 1.25.75 2 2 2 1 0 1 0 1 1v1c0 1-1 2-2 2s-1 .008-1 1.031V20c0 1 0 1 1 1z"/><path d="M15 21c3 0 7-1 7-8V5c0-1.25-.757-2.017-2-2h-4c-1.25 0-2 .75-2 1.972V11c0 1.25.75 2 2 2h.75c0 2.25.25 4-2.75 4v3c0 1 0 1 1 1z"/>',
			'megaphone'      => '<path d="m3 11 18-5v12L3 14v-3z"/><path d="M11.6 16.8a3 3 0 1 1-5.8-1.6"/>',
			'heart'          => '<path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/>',
			'filter'         => '<path d="M22 3H2l8 9.46V19l4 2v-8.54L22 3z"/>',
			'school'         => '<path d="M14 22v-4a2 2 0 1 0-4 0v4"/><path d="m18 10 4 2v8a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2v-8l4-2"/><path d="M18 5v17"/><path d="m4 6 8-4 8 4"/><path d="M6 5v17"/><circle cx="12" cy="9" r="2"/>',
			'linkedin'       => '<path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-4 0v7h-4v-7a6 6 0 0 1 6-6z"/><rect width="4" height="12" x="2" y="9"/><circle cx="4" cy="4" r="2"/>',
			'facebook'       => '<path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/>',
			'instagram'      => '<rect width="20" height="20" x="2" y="2" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><path d="M17.5 6.5h.01"/>',
			'youtube'        => '<path d="M2.5 17a24.12 24.12 0 0 1 0-10 2 2 0 0 1 1.4-1.4 49.56 49.56 0 0 1 16.2 0A2 2 0 0 1 21.5 7a24.12 24.12 0 0 1 0 10 2 2 0 0 1-1.4 1.4 49.55 49.55 0 0 1-16.2 0A2 2 0 0 1 2.5 17"/><path d="m10 15 5-3-5-3z"/>',
			'tiktok'         => '<path d="M9 12a4 4 0 1 0 4 4V2a5 5 0 0 0 5 5"/>',
			'scholar'        => '<path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/>',
			'orcid'          => '<circle cx="12" cy="12" r="10"/><path d="M9 8v8"/><path d="M9 6h.01"/><path d="M13 8h1.5a4 4 0 0 1 0 8H13z"/>',
			'researchgate'   => '<circle cx="12" cy="12" r="10"/><path d="M9 8h3a2.5 2.5 0 0 1 0 5H9z"/><path d="M9 8v9"/><path d="m11.5 13 3 4"/>',
		);
	}
	$class = trim( 'tl-icon ' . $class );
	if ( 'x' === $name ) {
		return sprintf( '<svg class="%1$s" width="%2$d" height="%2$d" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false"><path d="M18.244 2H21.5l-7.5 8.57L22.5 22h-6.9l-4.9-6.4L5.1 22H1.84l7.98-9.12L1.5 2h7.07l4.43 5.86L18.244 2Zm-1.14 18h1.81L7.02 3.9H5.08L17.104 20Z"/></svg>', esc_attr( $class ), (int) $size );
	}
	if ( ! isset( $paths[ $name ] ) ) {
		return '';
	}
	return sprintf( '<svg class="%1$s" width="%2$d" height="%2$d" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">%3$s</svg>', esc_attr( $class ), (int) $size, $paths[ $name ] );
}

/**
 * Icon choices for Elementor controls.
 */
function tl_icon_choices() {
	$names = array( 'graduation', 'book', 'library', 'archive', 'database', 'search-check', 'network', 'cpu', 'monitor', 'building', 'landmark', 'briefcase', 'handshake', 'award', 'trophy', 'star', 'sparkles', 'users', 'user', 'file-text', 'globe', 'leaf', 'compass', 'layers', 'megaphone', 'heart', 'school', 'calendar', 'mic', 'video', 'image', 'lock', 'check-circle', 'info', 'phone', 'mail', 'map-pin', 'clock' );
	return array_combine( $names, array_map( 'ucwords', str_replace( '-', ' ', $names ) ) );
}

/**
 * Image from an attachment ID or Elementor media value, falling back to a bundled image.
 */
function tl_image( $media, $alt = null, $class = '', $size = 'large', $attrs = array() ) {
	$id    = is_numeric( $media ) ? (int) $media : ( ! empty( $media['id'] ) ? (int) $media['id'] : 0 );
	$url   = is_array( $media ) && ! empty( $media['url'] ) ? $media['url'] : '';
	$attrs = wp_parse_args( $attrs, array( 'loading' => 'lazy', 'decoding' => 'async' ) );
	if ( $id && wp_attachment_is_image( $id ) ) {
		$args = array_merge( $attrs, array( 'class' => $class ) );
		if ( null !== $alt && '' !== $alt ) {
			$args['alt'] = $alt; // Otherwise the Media Library description is used.
		}
		return wp_get_attachment_image( $id, $size, false, $args );
	}
	if ( ! $url ) {
		return '';
	}
	$extra = '';
	foreach ( $attrs as $k => $v ) {
		if ( false !== $v ) {
			$extra .= ' ' . esc_attr( $k ) . '="' . esc_attr( $v ) . '"';
		}
	}
	return sprintf( '<img src="%s" alt="%s" class="%s"%s>', esc_url( $url ), esc_attr( (string) $alt ), esc_attr( $class ), $extra );
}

/**
 * Bundled demo image → Media Library attachment value.
 */
function tl_media( $file ) {
	$media = (array) get_option( 'tl_media', array() );
	$id    = isset( $media[ $file ] ) ? (int) $media[ $file ] : 0;
	return array( 'url' => $id ? wp_get_attachment_url( $id ) : tl_asset( 'media/' . $file ), 'id' => $id ? $id : '' );
}

/**
 * href/target/rel attributes from an Elementor URL setting or a plain URL.
 */
function tl_link_attrs( $link ) {
	if ( is_string( $link ) ) {
		$link = array( 'url' => $link, 'is_external' => tl_is_external( $link ) ? 'on' : '' );
	}
	$url = is_array( $link ) && ! empty( $link['url'] ) ? $link['url'] : '#';
	$out = ' href="' . esc_url( $url ) . '"';
	$rel = array();
	if ( ! empty( $link['is_external'] ) ) {
		$out  .= ' target="_blank"';
		$rel[] = 'noopener';
	}
	if ( ! empty( $link['nofollow'] ) ) {
		$rel[] = 'nofollow';
	}
	return $rel ? $out . ' rel="' . esc_attr( implode( ' ', $rel ) ) . '"' : $out;
}

function tl_is_external( $url ) {
	$host = wp_parse_url( (string) $url, PHP_URL_HOST );
	return $host && wp_parse_url( home_url(), PHP_URL_HOST ) !== $host;
}

/**
 * Plain-text summary trimmed on a word boundary.
 */
function tl_trim( $text, $length = 155 ) {
	$text = preg_replace( '#</?(p|h[1-6]|li|ul|ol|div|br|blockquote|figure)\b[^>]*>#i', ' ', strip_shortcodes( (string) $text ) );
	$text = trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( $text ) ) );
	if ( mb_strlen( $text ) <= $length ) {
		return $text;
	}
	return rtrim( preg_replace( '/\s+\S*$/u', '', mb_substr( $text, 0, $length ) ), ' ,;:.-' ) . '…';
}

/**
 * Post summary: excerpt, then the "summary"/"abstract" field, then the content.
 */
function tl_summary( $post = null, $length = 150 ) {
	$post = get_post( $post );
	if ( ! $post ) {
		return '';
	}
	if ( has_excerpt( $post ) ) {
		return tl_trim( $post->post_excerpt, $length );
	}
	foreach ( array( 'summary', 'abstract', 'about', 'story' ) as $key ) {
		$v = tl_meta( $key, $post->ID );
		if ( $v ) {
			return tl_trim( $v, $length );
		}
	}
	return tl_trim( $post->post_content, $length );
}

function tl_reading_time( $post = null ) {
	$post = get_post( $post );
	return max( 1, (int) ceil( str_word_count( wp_strip_all_tags( (string) ( $post ? $post->post_content : '' ) ) ) / 225 ) );
}

/**
 * First letters of a name, for photo placeholders.
 */
function tl_initials( $name ) {
	$name  = preg_replace( '/\([^)]*\)/', '', (string) $name ); // drop "(sample)" and similar notes
	$name  = preg_replace( '/[^\p{L}\s.]/u', '', $name );
	$name  = preg_replace( '/^(prof\.?|dr\.?|mr\.?|mrs\.?|ms\.?|miss|engr\.?)\s+/i', '', trim( $name ) );
	$parts = preg_split( '/[\s.]+/', $name, -1, PREG_SPLIT_NO_EMPTY );
	$out   = '';
	if ( count( $parts ) > 2 ) {
		$parts = array( $parts[0], end( $parts ) ); // First and last name.
	}
	foreach ( $parts as $p ) {
		$out .= mb_strtoupper( mb_substr( $p, 0, 1 ) );
	}
	return $out ? $out : '•';
}

/**
 * Replaces Department Profile tokens such as {department} in widget text.
 */
function tl_tokens( $text ) {
	return strtr(
		(string) $text,
		array(
			'{department}' => tl_opt( 'department' ),
			'{short}'      => tl_opt( 'short_name' ),
			'{university}' => tl_opt( 'university' ),
			'{uni_short}'  => tl_opt( 'university_short' ),
			'{faculty}'    => tl_opt( 'faculty' ),
			'{email}'      => tl_opt( 'email' ),
			'{phone}'      => tl_opt( 'phone' ),
			'{year}'       => gmdate( 'Y' ),
			'{hod}'        => tl_opt( 'hod_name' ),
			'{hod_title}'  => tl_opt( 'hod_title' ),
		)
	);
}

/**
 * Whether a post is sample content created by the setup importer.
 */
function tl_is_demo( $post_id ) {
	return (bool) get_post_meta( $post_id, '_tl_demo', true );
}
