<?php
/**
 * Department branding outside the public pages: the login screen, every email the
 * site sends (forms, purchases, password resets, admin notices) and the dashboard.
 *
 * @package TASUED_LIS
 */

defined( 'ABSPATH' ) || exit;

/* ---------------------------------------------------------------------
 * Login, registration and password screens
 * ------------------------------------------------------------------- */

function tl_login_styles() {
	$logo = tl_logo_id();
	$img  = $logo ? wp_get_attachment_image_src( $logo, 'medium' ) : null;
	$bg   = tl_asset( 'media/tasued-lis-hero.jpg' );
	$css  = '
	body.login { background: #1f0d3d linear-gradient(rgba(31,13,61,.88), rgba(31,13,61,.94)) center/cover; background-image: linear-gradient(rgba(31,13,61,.86), rgba(31,13,61,.94)), url(' . esc_url( $bg ) . '); font-family: "DM Sans", system-ui, -apple-system, "Segoe UI", sans-serif; }
	#login { width: 360px; padding: 6vh 0 24px; }
	.login h1 a { background: none; width: auto; height: auto; text-indent: 0; font-size: 0; margin: 0 auto 20px; display: block; text-align: center; }
	.login h1 a .tl-login-mark { display: inline-grid; place-items: center; width: 54px; height: 54px; border-radius: 14px; background: #fff; color: #33195e; margin-bottom: 12px; }
	.login h1 a .tl-login-name { display: block; font: 900 22px/1.2 Merriweather, Georgia, serif; color: #fff; }
	.login h1 a .tl-login-uni { display: block; font-size: 13px; color: #cfc3e6; margin-top: 6px; font-weight: 400; }
	.login h1 a img { max-width: 220px; max-height: 110px; width: auto; height: auto; background: #fff; padding: 12px 16px; border-radius: 12px; }
	.login form { border: 0; border-radius: 16px; box-shadow: 0 24px 60px rgba(0,0,0,.35); padding: 28px 26px; }
	.login label { color: #2a2238; font-weight: 500; }
	.login input[type=text], .login input[type=password], .login input[type=email] { border-radius: 10px; border-color: #d9d1e6; }
	.login input[type=text]:focus, .login input[type=password]:focus, .login input[type=email]:focus { border-color: #33195e; box-shadow: 0 0 0 2px rgba(51,25,94,.25); }
	.wp-core-ui .button-primary { background: #33195e; border-color: #33195e; border-radius: 999px; padding: 0 22px; font-weight: 600; }
	.wp-core-ui .button-primary:hover, .wp-core-ui .button-primary:focus { background: #1f0d3d; border-color: #1f0d3d; }
	.wp-core-ui .button-secondary, .login .button.wp-hide-pw { color: #33195e; }
	.login #nav, .login #backtoblog, .login .privacy-policy-page-link { text-align: center; }
	.login #nav a, .login #backtoblog a, .login .privacy-policy-page-link a { color: #e3dbf1; }
	.login #nav a:hover, .login #backtoblog a:hover { color: #fff; }
	.login .message, .login .notice, .login .success { border-radius: 12px; border-left-color: #33195e; }
	.login #login_error { border-left-color: #b42318; }
	.tl-login-foot { text-align: center; color: #a99bc4; font-size: 12px; margin-top: 18px; }
	.language-switcher { display: none; }
	';
	if ( $img ) {
		$css .= '.login h1 a .tl-login-mark { display: none; }';
	}
	wp_enqueue_style( 'tl-fonts', tl_fonts_url(), array(), null );
	wp_register_style( 'tl-login', false, array(), TL_VERSION );
	wp_enqueue_style( 'tl-login' );
	wp_add_inline_style( 'tl-login', $css );
}
add_action( 'login_enqueue_scripts', 'tl_login_styles' );

add_filter(
	'login_headerurl',
	function () {
		return home_url( '/' );
	}
);
add_filter(
	'login_headertext',
	function () {
		return tl_opt( 'short_name' );
	}
);

/**
 * The heading link: the logo when one is uploaded, otherwise the department name.
 */
function tl_login_heading_markup( $text ) {
	$logo = tl_logo_id();
	if ( $logo ) {
		return wp_get_attachment_image( $logo, 'medium', false, array( 'alt' => tl_opt( 'department' ) . ', ' . tl_opt( 'university' ) ) ) . '<span class="screen-reader-text">' . esc_html( $text ) . '</span>';
	}
	return '<span class="tl-login-mark" aria-hidden="true">' . tl_icon( 'book', 26 ) . '</span><span class="tl-login-name">' . esc_html( tl_opt( 'short_name' ) ) . '</span><span class="tl-login-uni">' . esc_html( tl_opt( 'university' ) ) . '</span>';
}

/**
 * login_headertext is escaped by WordPress, so the heading is rebuilt in the page
 * with a tiny script instead (the plain text stays as the no-script fallback).
 */
add_action(
	'login_footer',
	function () {
		echo '<p class="tl-login-foot">' . esc_html( tl_opt( 'department' ) ) . ' · ' . esc_html( tl_opt( 'university' ) ) . '</p>';
		echo '<script>(function(){var a=document.querySelector(".login h1 a");if(a){a.innerHTML=' . wp_json_encode( tl_login_heading_markup( tl_opt( 'short_name' ) ) ) . ';}})();</script>';
	}
);

add_filter(
	'login_title',
	function ( $title ) {
		$parts = preg_split( '/\s*(‹|&lsaquo;)\s*/u', $title );
		return trim( $parts[0] ) . ' · ' . tl_opt( 'short_name' );
	}
);

add_filter(
	'login_message',
	function ( $message ) {
		$action = isset( $_GET['action'] ) ? sanitize_key( $_GET['action'] ) : 'login'; // phpcs:ignore WordPress.Security.NonceVerification
		if ( ! $message && 'login' === $action && empty( $_GET['loggedout'] ) && empty( $_GET['checkemail'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
			$message = '<p class="message">' . esc_html__( 'Staff and website editors only. Students and visitors do not need an account to use this website.', 'tasued-lis' ) . '</p>';
		}
		return $message;
	}
);

/* ---------------------------------------------------------------------
 * Email: sender name and address, and a branded HTML layout for every message
 * ------------------------------------------------------------------- */

/**
 * Sender address on the site's own domain (so it passes the host's mail checks),
 * unless another plugin (an SMTP plugin, for example) has already set one.
 */
add_filter(
	'wp_mail_from',
	function ( $from ) {
		if ( 0 !== strpos( $from, 'wordpress@' ) ) {
			return $from;
		}
		$host = wp_parse_url( home_url(), PHP_URL_HOST );
		$host = preg_replace( '/^www\./', '', (string) $host );
		return $host ? 'noreply@' . $host : $from;
	}
);
add_filter(
	'wp_mail_from_name',
	function ( $name ) {
		return 'WordPress' === $name ? tl_opt( 'short_name' ) : $name;
	}
);

/**
 * Wraps a plain-text message in the department email layout.
 */
function tl_email_html( $text, $subject = '' ) {
	$logo  = tl_logo_id();
	$brand = '#33195e';
	$body  = make_clickable( nl2br( esc_html( trim( $text ) ) ) );
	$body  = preg_replace( '#<a #', '<a style="color:' . $brand . ';word-break:break-all;" ', $body );
	$head  = $logo
		? '<img src="' . esc_url( wp_get_attachment_image_url( $logo, 'medium' ) ) . '" alt="' . esc_attr( tl_opt( 'short_name' ) ) . '" style="max-height:60px;max-width:220px;height:auto;width:auto;background:#fff;padding:8px 12px;border-radius:8px;">'
		: '<div style="font:900 20px/1.2 Georgia,serif;color:#fff;">' . esc_html( tl_opt( 'short_name' ) ) . '</div><div style="font-size:13px;color:#cfc3e6;margin-top:4px;">' . esc_html( tl_opt( 'university' ) ) . '</div>';
	$foot  = esc_html( tl_opt( 'department' ) ) . '<br>' . esc_html( tl_opt( 'university' ) ) . '<br>' . esc_html( tl_opt( 'address' ) );
	if ( tl_opt( 'email' ) ) {
		$foot .= '<br><a href="mailto:' . esc_attr( tl_opt( 'email' ) ) . '" style="color:#6b5a8e;">' . esc_html( tl_opt( 'email' ) ) . '</a>';
	}
	$foot .= ' · <a href="' . esc_url( home_url( '/' ) ) . '" style="color:#6b5a8e;">' . esc_html( preg_replace( '#^https?://#', '', untrailingslashit( home_url() ) ) ) . '</a>';

	return '<!DOCTYPE html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>' . esc_html( $subject ) . '</title></head>'
		. '<body style="margin:0;padding:0;background:#f4f1f8;">'
		. '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f4f1f8;padding:24px 12px;"><tr><td align="center">'
		. '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:600px;background:#fff;border-radius:12px;overflow:hidden;font-family:Arial,Helvetica,sans-serif;">'
		. '<tr><td style="background:' . $brand . ';padding:22px 28px;">' . $head . '</td></tr>'
		. ( $subject ? '<tr><td style="padding:26px 28px 0;font:700 19px/1.35 Georgia,serif;color:#1f0d3d;">' . esc_html( $subject ) . '</td></tr>' : '' )
		. '<tr><td style="padding:16px 28px 28px;font-size:15px;line-height:1.65;color:#2a2238;">' . $body . '</td></tr>'
		. '<tr><td style="padding:18px 28px;background:#faf8fc;border-top:1px solid #ece6f3;font-size:12px;line-height:1.6;color:#6b5a8e;">' . $foot . '</td></tr>'
		. '</table></td></tr></table></body></html>';
}

/**
 * Plain-text emails become branded HTML; a plain-text copy is kept for mail apps
 * that prefer it. Messages that are already HTML are left alone.
 */
function tl_brand_mail( $args ) {
	$headers = $args['headers'];
	$flat    = is_array( $headers ) ? implode( "\n", $headers ) : (string) $headers;
	if ( false !== stripos( $flat, 'content-type' ) || false !== stripos( (string) $args['message'], '<html' ) || apply_filters( 'tl_skip_mail_branding', false, $args ) ) {
		return $args;
	}
	$GLOBALS['tl_mail_plain'] = (string) $args['message'];
	// Core puts "[Site name] " in front of most subjects; it reads better without it in the body.
	$subject           = trim( preg_replace( '/^\[[^\]]+\]\s*/', '', (string) $args['subject'] ) );
	$args['message']   = tl_email_html( (string) $args['message'], $subject );
	$headers           = is_array( $headers ) ? $headers : array_filter( explode( "\n", str_replace( "\r\n", "\n", $flat ) ) );
	$headers[]         = 'Content-Type: text/html; charset=UTF-8';
	$args['headers']   = $headers;
	return $args;
}
add_filter( 'wp_mail', 'tl_brand_mail', 99 );

add_action(
	'phpmailer_init',
	function ( $mailer ) {
		if ( ! empty( $GLOBALS['tl_mail_plain'] ) ) {
			$mailer->AltBody          = $GLOBALS['tl_mail_plain']; // phpcs:ignore WordPress.NamingConventions.ValidVariableName
			$GLOBALS['tl_mail_plain'] = '';
		}
	}
);

/* ---------------------------------------------------------------------
 * Dashboard
 * ------------------------------------------------------------------- */

add_action(
	'admin_bar_menu',
	function ( $bar ) {
		$bar->remove_node( 'wp-logo' );
	},
	99
);

add_filter(
	'admin_footer_text',
	function () {
		return esc_html( tl_opt( 'short_name' ) . ' website · ' . tl_opt( 'department' ) . ', ' . tl_opt( 'university_short' ) );
	}
);

add_action(
	'wp_dashboard_setup',
	function () {
		remove_meta_box( 'dashboard_primary', 'dashboard', 'side' );
		wp_add_dashboard_widget(
			'tl_welcome',
			tl_opt( 'short_name' ),
			function () {
				$links = array(
					array( admin_url( 'post-new.php' ), __( 'Write a news story', 'tasued-lis' ) ),
					array( admin_url( 'edit.php?post_type=tl_submission' ), __( 'Review submissions from the website forms', 'tasued-lis' ) ),
					array( admin_url( 'edit.php?post_type=tl_person' ), __( 'Update staff profiles', 'tasued-lis' ) ),
					array( admin_url( 'themes.php?page=tl-profile' ), __( 'Department Profile: logo, contacts and social links', 'tasued-lis' ) ),
					array( admin_url( 'themes.php?page=tl-security' ), __( 'Security status', 'tasued-lis' ) ),
				);
				echo '<p>' . esc_html( tl_opt( 'department' ) ) . ', ' . esc_html( tl_opt( 'university' ) ) . '</p><ul>';
				foreach ( $links as $l ) {
					echo '<li><a href="' . esc_url( $l[0] ) . '">' . esc_html( $l[1] ) . '</a></li>';
				}
				echo '</ul>';
			}
		);
	}
);
