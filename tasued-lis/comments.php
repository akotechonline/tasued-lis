<?php
/**
 * Comments on news stories.
 *
 * @package TASUED_LIS
 */

defined( 'ABSPATH' ) || exit;

if ( post_password_required() ) {
	return;
}
echo '<section class="tl-comments" id="comments">';
if ( have_comments() ) {
	echo '<h2 class="tl-h3">' . esc_html( sprintf( /* translators: %d: comments */ _n( '%d comment', '%d comments', get_comments_number(), 'tasued-lis' ), get_comments_number() ) ) . '</h2><ol class="tl-comments__list">';
	wp_list_comments( array( 'style' => 'ol', 'short_ping' => true, 'avatar_size' => 40 ) );
	echo '</ol>';
	the_comments_navigation();
}
comment_form( array( 'class_submit' => 'tl-btn tl-btn--primary', 'title_reply_before' => '<h2 id="reply-title" class="tl-h3">', 'title_reply_after' => '</h2>' ) );
echo '</section>';
