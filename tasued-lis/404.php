<?php
/**
 * Page not found, with search and the most useful links.
 *
 * @package TASUED_LIS
 */

defined( 'ABSPATH' ) || exit;

get_header();
$tl_links = array(
	'admissions'        => __( 'Admissions', 'tasued-lis' ),
	'people'            => __( 'Lecturers and staff', 'tasued-lis' ),
	'research-showcase' => __( 'Research showcase', 'tasued-lis' ),
	'news'              => __( 'News', 'tasued-lis' ),
	'contact'           => __( 'Contact us', 'tasued-lis' ),
);
$tl_html  = '';
foreach ( $tl_links as $tl_slug => $tl_label ) {
	$tl_html .= '<a class="tl-chip" href="' . esc_url( tl_page_url( $tl_slug ) ) . '">' . esc_html( $tl_label ) . '</a>';
}
echo tl_page_hero( // phpcs:ignore WordPress.Security.EscapeOutput
	array(
		'eyebrow' => '404',
		'title'   => esc_html__( 'We could not find that page', 'tasued-lis' ),
		'lead'    => __( 'It may have moved when the website was reorganised. Search below or pick one of the most visited pages.', 'tasued-lis' ),
		'meta'    => '<form class="tl-searchform" role="search" method="get" action="' . esc_url( home_url( '/' ) ) . '"><label class="screen-reader-text" for="tl-s-404">' . esc_html__( 'Search', 'tasued-lis' ) . '</label><input id="tl-s-404" type="search" name="s" placeholder="' . esc_attr__( 'Search the website', 'tasued-lis' ) . '"><button class="tl-btn tl-btn--primary" type="submit">' . tl_icon( 'search', 16 ) . esc_html__( 'Search', 'tasued-lis' ) . '</button></form><div class="tl-chips tl-chips--lg">' . $tl_html . '</div>',
		'crumbs'  => false,
	)
);
get_footer();
