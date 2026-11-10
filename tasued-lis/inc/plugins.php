<?php
/**
 * Recommends Elementor (needed for drag-and-drop editing) with one-click install links.
 *
 * @package TASUED_LIS
 */

defined( 'ABSPATH' ) || exit;

function tl_plugin_notice() {
	if ( tl_elementor_active() || ! current_user_can( 'install_plugins' ) || get_user_meta( get_current_user_id(), 'tl_hide_plugin_notice', true ) ) {
		return;
	}
	$screen = get_current_screen();
	if ( $screen && in_array( $screen->id, array( 'update', 'plugin-install' ), true ) ) {
		return;
	}
	$file      = 'elementor/elementor.php';
	$installed = file_exists( WP_PLUGIN_DIR . '/' . $file );
	$url       = $installed ? wp_nonce_url( admin_url( 'plugins.php?action=activate&plugin=' . rawurlencode( $file ) ), 'activate-plugin_' . $file ) : wp_nonce_url( self_admin_url( 'update.php?action=install-plugin&plugin=elementor' ), 'install-plugin_elementor' );
	$dismiss   = wp_nonce_url( add_query_arg( 'tl_hide_plugin_notice', 1 ), 'tl_hide_plugin_notice' );
	echo '<div class="notice notice-info tl-admin-notice"><p><strong>' . esc_html__( 'TASUED LIS theme:', 'tasued-lis' ) . '</strong> ' . esc_html__( 'Install the free Elementor plugin to edit every page by drag and drop. Lecturers, research, projects, news and the other records are edited in the left-hand menu either way.', 'tasued-lis' ) . '</p><p><a class="button button-primary" href="' . esc_url( $url ) . '">' . esc_html( $installed ? __( 'Activate Elementor', 'tasued-lis' ) : __( 'Install Elementor', 'tasued-lis' ) ) . '</a> <a class="button-link" href="' . esc_url( $dismiss ) . '">' . esc_html__( 'Hide this message', 'tasued-lis' ) . '</a></p></div>';
}
add_action( 'admin_notices', 'tl_plugin_notice' );

add_action(
	'admin_init',
	function () {
		if ( isset( $_GET['tl_hide_plugin_notice'] ) && check_admin_referer( 'tl_hide_plugin_notice' ) ) {
			update_user_meta( get_current_user_id(), 'tl_hide_plugin_notice', 1 );
			wp_safe_redirect( remove_query_arg( array( 'tl_hide_plugin_notice', '_wpnonce' ) ) );
			exit;
		}
	}
);

/**
 * After switching to the theme, send the admin to the setup page.
 */
add_action(
	'after_switch_theme',
	function () {
		if ( ! get_option( 'tl_setup_done' ) ) {
			set_transient( 'tl_setup_redirect', 1, 60 );
		}
	}
);
add_action(
	'admin_init',
	function () {
		if ( get_transient( 'tl_setup_redirect' ) && current_user_can( 'edit_theme_options' ) && ! wp_doing_ajax() ) {
			delete_transient( 'tl_setup_redirect' );
			wp_safe_redirect( admin_url( 'themes.php?page=tl-setup' ) );
			exit;
		}
	}
);
