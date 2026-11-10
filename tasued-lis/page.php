<?php
/**
 * Pages: Elementor layouts fill the width; ordinary pages get a page title and reading column.
 *
 * @package TASUED_LIS
 */

defined( 'ABSPATH' ) || exit;

get_header();
while ( have_posts() ) :
	the_post();
	if ( tl_is_elementor_post() ) {
		the_content();
	} else {
		echo tl_page_hero( array( 'title' => esc_html( get_the_title() ), 'lead' => has_excerpt() ? get_the_excerpt() : '' ) ); // phpcs:ignore WordPress.Security.EscapeOutput
		echo '<div class="tl-container tl-container--narrow tl-section"><div class="tl-prose">';
		the_content();
		echo '</div></div>';
	}
endwhile;
get_footer();
