<?php
/**
 * Editing a Site Template in Elementor: the template alone on a plain page.
 *
 * @package TASUED_LIS
 */

defined( 'ABSPATH' ) || exit;

get_header();
while ( have_posts() ) :
	the_post();
	$tl_slot = tl_part_slot( get_the_ID() );
	echo '<div class="tl-part-preview tl-part-preview--' . esc_attr( $tl_slot ) . '">';
	the_content();
	echo '</div>';
endwhile;
get_footer();
