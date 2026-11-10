<?php
/**
 * News, taxonomy hubs (research areas, people groups…) and search.
 *
 * @package TASUED_LIS
 */

defined( 'ABSPATH' ) || exit;

get_header();
echo tl_render_archive(); // phpcs:ignore WordPress.Security.EscapeOutput
get_footer();
