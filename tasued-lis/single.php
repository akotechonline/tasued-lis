<?php
/**
 * Single records of every content type (people, research, projects, events, news…).
 *
 * @package TASUED_LIS
 */

defined( 'ABSPATH' ) || exit;

get_header();
while ( have_posts() ) :
	the_post();
	echo tl_render_single( get_post() ); // phpcs:ignore WordPress.Security.EscapeOutput
	if ( 'post' === get_post_type() && ( comments_open() || get_comments_number() ) ) {
		echo '<div class="tl-container tl-container--narrow tl-section tl-section--tight">';
		comments_template();
		echo '</div>';
	}
endwhile;
get_footer();
