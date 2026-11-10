<?php
/**
 * Site header: the Elementor "Site header" template when published, otherwise the built-in one.
 *
 * @package TASUED_LIS
 */

defined( 'ABSPATH' ) || exit;
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="tl-skip" href="#main"><?php esc_html_e( 'Skip to content', 'tasued-lis' ); ?></a>
<?php
if ( ! tl_render_site_part( 'header' ) ) {
	echo tl_header_html(); // phpcs:ignore WordPress.Security.EscapeOutput
}
?>
<main id="main" class="tl-main" tabindex="-1">
