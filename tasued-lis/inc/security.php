<?php
/**
 * Protection against common attacks and bots: login lockouts, hidden usernames,
 * XML-RPC off, safe headers, server rules for sensitive files, and a status page
 * (Appearance → Security).
 *
 * Every measure here works without a plugin. A security plugin such as Wordfence can
 * still be added on top; the login lockout steps aside when one is detected.
 *
 * @package TASUED_LIS
 */

defined( 'ABSPATH' ) || exit;

/* ---------------------------------------------------------------------
 * WordPress settings
 * ------------------------------------------------------------------- */

// No code editing from the dashboard: a stolen password cannot be turned into a hacked server.
if ( ! defined( 'DISALLOW_FILE_EDIT' ) ) {
	define( 'DISALLOW_FILE_EDIT', true );
}

// XML-RPC is an old remote-publishing door used mainly for password guessing and pingback floods.
add_filter( 'xmlrpc_enabled', '__return_false' );
add_filter( 'pings_open', '__return_false', 99 );
add_filter(
	'wp_headers',
	function ( $headers ) {
		unset( $headers['X-Pingback'] );
		return $headers;
	}
);
add_filter(
	'xmlrpc_methods',
	function () {
		return array();
	}
);

// Application passwords give API access that bypasses the login screen; the site does not need them.
add_filter( 'wp_is_application_passwords_available', '__return_false' );

// No WordPress version number anywhere it could help an attacker pick an exploit.
add_filter( 'the_generator', '__return_empty_string' );

/* ---------------------------------------------------------------------
 * Hide usernames
 * ------------------------------------------------------------------- */

// ?author=1 would otherwise redirect to /author/<username>/.
add_action(
	'init',
	function () {
		if ( ! is_admin() && isset( $_GET['author'] ) && ! current_user_can( 'list_users' ) ) { // phpcs:ignore WordPress.Security.NonceVerification
			wp_safe_redirect( home_url( '/' ), 301 );
			exit;
		}
	},
	1
);

// The REST API lists users to anyone by default.
add_filter(
	'rest_endpoints',
	function ( $endpoints ) {
		if ( current_user_can( 'list_users' ) ) {
			return $endpoints;
		}
		foreach ( array_keys( $endpoints ) as $route ) {
			if ( 0 === strpos( $route, '/wp/v2/users' ) ) {
				unset( $endpoints[ $route ] );
			}
		}
		return $endpoints;
	}
);

// Embeds of a page would name its author account.
add_filter(
	'oembed_response_data',
	function ( $data ) {
		unset( $data['author_name'], $data['author_url'] );
		return $data;
	}
);

// Comment author classes contain the username.
add_filter(
	'comment_class',
	function ( $classes ) {
		return array_filter(
			$classes,
			function ( $c ) {
				return 0 !== strpos( $c, 'comment-author-' );
			}
		);
	}
);

/* ---------------------------------------------------------------------
 * Login protection
 * ------------------------------------------------------------------- */

function tl_sec_ip() {
	return isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
}

function tl_sec_lockout_off() {
	return defined( 'WORDFENCE_VERSION' ) || class_exists( 'Limit_Login_Attempts' ) || defined( 'LLA_PLUGIN_URL' ) || ( defined( 'TL_NO_LOGIN_LIMIT' ) && TL_NO_LOGIN_LIMIT );
}

/**
 * Failed attempts per address. 5 failures within 15 minutes lock the address out for
 * 20 minutes; each further lockout in the same day doubles, up to 24 hours.
 */
function tl_sec_state( $ip ) {
	$s = get_transient( 'tl_login_' . md5( $ip ) );
	return is_array( $s ) ? $s : array( 'fails' => 0, 'first' => time(), 'until' => 0, 'locks' => 0 );
}

function tl_sec_locked( $ip ) {
	$s = tl_sec_state( $ip );
	return $s['until'] > time() ? $s['until'] : 0;
}

function tl_sec_log( $event, $detail = '' ) {
	$log   = (array) get_option( 'tl_security_log', array() );
	$log[] = array( time(), $event, tl_sec_ip(), $detail );
	update_option( 'tl_security_log', array_slice( $log, -100 ), false );
}

add_filter(
	'authenticate',
	function ( $user, $username ) {
		if ( tl_sec_lockout_off() || empty( $username ) ) {
			return $user;
		}
		$until = tl_sec_locked( tl_sec_ip() );
		if ( $until ) {
			/* translators: %d: minutes */
			return new WP_Error( 'tl_locked', sprintf( __( 'Too many failed attempts. Please try again in %d minutes.', 'tasued-lis' ), max( 1, ceil( ( $until - time() ) / 60 ) ) ) );
		}
		return $user;
	},
	30,
	2
);

add_action(
	'wp_login_failed',
	function ( $username ) {
		if ( tl_sec_lockout_off() ) {
			return;
		}
		$ip  = tl_sec_ip();
		$key = 'tl_login_' . md5( $ip );
		if ( tl_sec_locked( $ip ) ) {
			return;
		}
		$s   = tl_sec_state( $ip );
		if ( time() - $s['first'] > 15 * MINUTE_IN_SECONDS ) {
			$s['fails'] = 0;
			$s['first'] = time();
		}
		++$s['fails'];
		if ( $s['fails'] >= 5 ) {
			$minutes    = min( 24 * 60, 20 * pow( 2, $s['locks'] ) );
			$s['until'] = time() + $minutes * MINUTE_IN_SECONDS;
			++$s['locks'];
			$s['fails'] = 0;
			$s['first'] = time();
			/* translators: 1: username tried 2: minutes */
			tl_sec_log( 'lockout', sprintf( __( 'Username tried: %1$s (locked for %2$d minutes)', 'tasued-lis' ), sanitize_user( $username ), $minutes ) );
		}
		set_transient( $key, $s, DAY_IN_SECONDS );
	}
);

add_action(
	'wp_login',
	function ( $login, $user ) {
		delete_transient( 'tl_login_' . md5( tl_sec_ip() ) );
		if ( user_can( $user, 'manage_options' ) ) {
			tl_sec_log( 'admin-login', $login );
		}
	},
	10,
	2
);

// One message for a wrong username and a wrong password, so bots cannot test which accounts exist.
add_filter(
	'login_errors',
	function ( $error ) {
		global $errors;
		$codes = is_wp_error( $errors ) ? $errors->get_error_codes() : array();
		if ( array_intersect( $codes, array( 'invalid_username', 'invalid_email', 'incorrect_password' ) ) ) {
			return '<strong>' . esc_html__( 'Error:', 'tasued-lis' ) . '</strong> ' . esc_html__( 'The username or password is not correct.', 'tasued-lis' ) . ' <a href="' . esc_url( wp_lostpassword_url() ) . '">' . esc_html__( 'Lost your password?', 'tasued-lis' ) . '</a>';
		}
		return $error;
	}
);

// Password reset requests: the same answer whether or not the account exists.
add_action(
	'lostpassword_post',
	function ( $errors, $user_data = false ) {
		if ( $user_data || ! is_wp_error( $errors ) || array_diff( $errors->get_error_codes(), array( 'invalid_email', 'invalidcombo' ) ) ) {
			return;
		}
		$posted = isset( $_POST['user_login'] ) ? trim( sanitize_text_field( wp_unslash( $_POST['user_login'] ) ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
		if ( '' === $posted ) {
			return;
		}
		wp_safe_redirect( ! empty( $_REQUEST['redirect_to'] ) ? sanitize_text_field( wp_unslash( $_REQUEST['redirect_to'] ) ) : wp_login_url() . '?checkemail=confirm' ); // phpcs:ignore WordPress.Security.NonceVerification
		exit;
	},
	10,
	2
);

/* ---------------------------------------------------------------------
 * Browser security headers
 * ------------------------------------------------------------------- */

function tl_sec_headers() {
	if ( headers_sent() ) {
		return;
	}
	header( 'X-Content-Type-Options: nosniff' );
	header( 'X-Frame-Options: SAMEORIGIN' );
	header( 'Referrer-Policy: strict-origin-when-cross-origin' );
	header( 'Permissions-Policy: camera=(), microphone=(), geolocation=(), interest-cohort=()' );
	header( "Content-Security-Policy: frame-ancestors 'self'; base-uri 'self'; object-src 'none'; upgrade-insecure-requests" );
	// HSTS covers the whole domain, so it is only sent when the site has the domain to itself.
	if ( is_ssl() && '/' === trailingslashit( (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH ) ) ) {
		header( 'Strict-Transport-Security: max-age=31536000' );
	}
}
add_action( 'send_headers', 'tl_sec_headers' );
add_action( 'login_init', 'tl_sec_headers' );
add_action( 'admin_init', 'tl_sec_headers' );

/* ---------------------------------------------------------------------
 * Server rules (.htaccess), written when the theme version changes
 * ------------------------------------------------------------------- */

function tl_sec_root_rules() {
	return apply_filters( 'tl_security_root_rules', tl_sec_base_rules() );
}

function tl_sec_base_rules() {
	return array(
		'Options -Indexes',
		'ServerSignature Off',
		'<FilesMatch "^(wp-config\.php|wp-config-sample\.php|readme\.html|license\.txt|error_log|php_errorlog|debug\.log|\.user\.ini|php\.ini|\.htaccess|\.env|composer\.(json|lock))$">',
		'	Require all denied',
		'</FilesMatch>',
		'<FilesMatch "\.(sql|sqlite|bak|old|orig|swp|log|ini|sh|git)$">',
		'	Require all denied',
		'</FilesMatch>',
		'<Files xmlrpc.php>',
		'	Require all denied',
		'</Files>',
		'<IfModule mod_rewrite.c>',
		'RewriteEngine On',
		// Hidden folders such as .git and .svn.
		'RewriteRule (^|/)\.(?!well-known/) - [F]',
		// PHP files that are never meant to be opened directly.
		'RewriteRule ^wp-admin/includes/ - [F]',
		'RewriteRule !^wp-includes/ - [S=3]',
		'RewriteRule ^wp-includes/[^/]+\.php$ - [F]',
		'RewriteRule ^wp-includes/js/tinymce/langs/.+\.php - [F]',
		'RewriteRule ^wp-includes/theme-compat/ - [F]',
		// Known attack and scanning tools.
		'RewriteCond %{HTTP_USER_AGENT} (sqlmap|nikto|wpscan|masscan|zgrab|nmap|acunetix|netsparker|dirbuster|gobuster|nuclei|python-requests/|libwww-perl|havij|jorgee) [NC]',
		'RewriteRule .* - [F]',
		// Obvious injection attempts in the address.
		'RewriteCond %{QUERY_STRING} (\<|%3C).*script.*(\>|%3E) [NC,OR]',
		'RewriteCond %{QUERY_STRING} (GLOBALS|_REQUEST)(=|\[|%[0-9A-Z]{0,2}) [OR]',
		'RewriteCond %{QUERY_STRING} (base64_encode|base64_decode)\(.*\) [NC,OR]',
		'RewriteCond %{QUERY_STRING} (\.\./|\.\.%2f|%2e%2e) [NC,OR]',
		'RewriteCond %{QUERY_STRING} (union.*select|concat\(|information_schema) [NC]',
		'RewriteRule .* - [F]',
		'</IfModule>',
	);
}

function tl_sec_upload_rules() {
	return array(
		'# Uploaded files are never run as code.',
		'<FilesMatch "\.(php[0-9]?|phtml|phar|pl|py|cgi|sh|asp|aspx|jsp)$">',
		'	Require all denied',
		'</FilesMatch>',
		'Options -Indexes',
	);
}

/**
 * Puts the rules at the top of the file, ahead of the WordPress block, whose last rule
 * ends processing for every pretty address. Anything else in the file is kept.
 */
function tl_sec_prepend_block( $file, $lines ) {
	if ( file_exists( $file ) ? ! is_writable( $file ) : ! is_writable( dirname( $file ) ) ) {
		return false;
	}
	$current = file_exists( $file ) ? (string) file_get_contents( $file ) : ''; // phpcs:ignore WordPress.WP.AlternativeFunctions
	$current = preg_replace( '/# BEGIN TASUED LIS Security.*?# END TASUED LIS Security\R*/s', '', $current );
	$block   = "# BEGIN TASUED LIS Security\n# Written by the TASUED LIS theme (Appearance → Security). Changes here are replaced on theme updates.\n" . implode( "\n", $lines ) . "\n# END TASUED LIS Security\n\n";
	return false !== file_put_contents( $file, $block . ltrim( $current ), LOCK_EX ); // phpcs:ignore WordPress.WP.AlternativeFunctions
}

function tl_sec_write_rules( $force = false ) {
	if ( ! $force && get_option( 'tl_security_rules' ) === TL_VERSION ) {
		return;
	}
	if ( ! function_exists( 'insert_with_markers' ) ) {
		require_once ABSPATH . 'wp-admin/includes/misc.php';
	}
	$root    = get_home_path() . '.htaccess';
	$uploads = wp_get_upload_dir();
	$ok      = true;
	$ok = tl_sec_prepend_block( $root, tl_sec_root_rules() ) && $ok;
	if ( ! empty( $uploads['basedir'] ) && is_writable( $uploads['basedir'] ) ) {
		$ok = insert_with_markers( trailingslashit( $uploads['basedir'] ) . '.htaccess', 'TASUED LIS Security', tl_sec_upload_rules() ) && $ok;
	}
	update_option( 'tl_security_rules', $ok ? TL_VERSION : 'failed', false );
}
add_action(
	'admin_init',
	function () {
		if ( current_user_can( 'manage_options' ) && function_exists( 'get_home_path' ) ) {
			tl_sec_write_rules();
		}
	}
);
add_action(
	'after_switch_theme',
	function () {
		require_once ABSPATH . 'wp-admin/includes/file.php';
		tl_sec_write_rules( true );
	}
);

/* ---------------------------------------------------------------------
 * Appearance → Security: status and recent events
 * ------------------------------------------------------------------- */

add_action(
	'admin_menu',
	function () {
		add_theme_page( __( 'Security', 'tasued-lis' ), __( 'Security', 'tasued-lis' ), 'manage_options', 'tl-security', 'tl_security_page' );
	}
);

function tl_security_checks() {
	global $wpdb;
	$updates = get_site_transient( 'update_core' );
	$core_ok = ! ( $updates && ! empty( $updates->updates ) && 'upgrade' === $updates->updates[0]->response );
	$plugins = get_site_transient( 'update_plugins' );
	$admins  = get_users( array( 'role' => 'administrator', 'fields' => array( 'user_login' ) ) );
	$weak    = array_filter(
		wp_list_pluck( $admins, 'user_login' ),
		function ( $l ) {
			return in_array( strtolower( $l ), array( 'admin', 'administrator', 'root', 'test', 'user' ), true );
		}
	);
	return array(
		array( $core_ok, __( 'WordPress is up to date', 'tasued-lis' ), __( 'Dashboard → Updates.', 'tasued-lis' ) ),
		array( empty( $plugins->response ), __( 'Plugins are up to date', 'tasued-lis' ), __( 'Dashboard → Updates.', 'tasued-lis' ) ),
		array( 0 === strpos( home_url(), 'https://' ), __( 'The site is served over HTTPS', 'tasued-lis' ), __( 'Ask the host to install an SSL certificate, then use https:// in Settings → General.', 'tasued-lis' ) ),
		array( ! ( defined( 'WP_DEBUG' ) && WP_DEBUG && defined( 'WP_DEBUG_DISPLAY' ) && WP_DEBUG_DISPLAY !== false ), __( 'Error messages are hidden from visitors', 'tasued-lis' ), __( 'Set WP_DEBUG to false in wp-config.php.', 'tasued-lis' ) ),
		array( empty( $weak ), __( 'No administrator uses an easy-to-guess username', 'tasued-lis' ), __( 'Create a new administrator with a personal username, then delete the old account.', 'tasued-lis' ) ),
		array( count( $admins ) <= 3, sprintf( /* translators: %d: count */ __( 'Few administrator accounts (%d)', 'tasued-lis' ), count( $admins ) ), __( 'Give editors the Editor role instead of Administrator.', 'tasued-lis' ) ),
		array( ! get_option( 'users_can_register' ), __( 'Public registration is off', 'tasued-lis' ), __( 'Settings → General → untick "Anyone can register".', 'tasued-lis' ) ),
		array( 'wp_' !== $wpdb->prefix, __( 'Database tables use a non-default prefix', 'tasued-lis' ), __( 'Only matters for new installations.', 'tasued-lis' ) ),
		array( get_option( 'tl_security_rules' ) === TL_VERSION, __( 'Server protection rules are in place (.htaccess)', 'tasued-lis' ), __( 'The theme could not write .htaccess. Make it writable, then open this page again.', 'tasued-lis' ) ),
		array( true, __( 'Login lockout, hidden usernames, XML-RPC off, code editor off, security headers', 'tasued-lis' ), '' ),
		/* translators: %s: number */
		array( true, sprintf( __( 'Research submission form: honeypot, signed time check, script check, check question, rate limits and private uploads (%s robot attempts stopped so far)', 'tasued-lis' ), number_format_i18n( (int) get_option( 'tl_rs_blocked', 0 ) ) ), '' ),
		array( function_exists( 'tl_protect_on' ) && tl_protect_on(), __( 'Content protection: AI crawlers, site copiers and image hotlinking blocked', 'tasued-lis' ), __( 'Appearance → Department Profile → Search & display → Protect content.', 'tasued-lis' ) ),
	);
}

function tl_security_page() {
	if ( isset( $_POST['tl_sec_rewrite'] ) && check_admin_referer( 'tl_sec_rewrite' ) ) {
		tl_sec_write_rules( true );
	}
	if ( isset( $_POST['tl_sec_clear'] ) && check_admin_referer( 'tl_sec_rewrite' ) ) {
		delete_option( 'tl_security_log' );
	}
	echo '<div class="wrap"><h1>' . esc_html__( 'Security', 'tasued-lis' ) . '</h1>';
	echo '<p>' . esc_html__( 'The theme protects the site against password guessing, username discovery, spam bots and common attacks. This page shows what is in place and what needs attention.', 'tasued-lis' ) . '</p>';
	echo '<table class="widefat striped" style="max-width:900px"><tbody>';
	foreach ( tl_security_checks() as $c ) {
		echo '<tr><td style="width:28px">' . ( $c[0] ? '<span style="color:#008a20" aria-label="OK">✔</span>' : '<span style="color:#b42318" aria-label="Needs attention">✖</span>' ) . '</td><td><strong>' . esc_html( $c[1] ) . '</strong>' . ( ! $c[0] && $c[2] ? '<br><span class="description">' . esc_html( $c[2] ) . '</span>' : '' ) . '</td></tr>';
	}
	echo '</tbody></table>';
	echo '<h2>' . esc_html__( 'Good habits', 'tasued-lis' ) . '</h2><ul style="list-style:disc;margin-left:2em">';
	foreach (
		array(
			__( 'Use a long, unique password for every account, and never share accounts.', 'tasued-lis' ),
			__( 'Give each person only the role they need: Editor or Author for news writers, Administrator for one or two people.', 'tasued-lis' ),
			__( 'Install updates promptly, and only install plugins from wordpress.org or trusted vendors.', 'tasued-lis' ),
			__( 'Take a backup (Appearance → Backup & Move) before big changes and keep a copy off the server.', 'tasued-lis' ),
			__( 'For two-step login, add the free "Two Factor" plugin from wordpress.org.', 'tasued-lis' ),
		) as $tip
	) {
		echo '<li>' . esc_html( $tip ) . '</li>';
	}
	echo '</ul>';
	$log = array_reverse( (array) get_option( 'tl_security_log', array() ) );
	echo '<h2>' . esc_html__( 'Recent events', 'tasued-lis' ) . '</h2>';
	if ( ! $log ) {
		echo '<p>' . esc_html__( 'No lockouts or administrator logins recorded yet.', 'tasued-lis' ) . '</p>';
	} else {
		echo '<table class="widefat striped" style="max-width:900px"><thead><tr><th>' . esc_html__( 'When', 'tasued-lis' ) . '</th><th>' . esc_html__( 'Event', 'tasued-lis' ) . '</th><th>' . esc_html__( 'IP address', 'tasued-lis' ) . '</th><th>' . esc_html__( 'Details', 'tasued-lis' ) . '</th></tr></thead><tbody>';
		$names = array( 'lockout' => __( 'Login lockout', 'tasued-lis' ), 'admin-login' => __( 'Administrator login', 'tasued-lis' ), 'rate-limit' => __( 'Too many page requests (likely a scraper)', 'tasued-lis' ), 'export' => __( 'Records exported', 'tasued-lis' ), 'research-submitted' => __( 'Research submitted', 'tasued-lis' ), 'research-approved' => __( 'Research approved', 'tasued-lis' ), 'research-rejected' => __( 'Research declined', 'tasued-lis' ), 'research-blocked' => __( 'Robot stopped on the research form', 'tasued-lis' ) );
		foreach ( array_slice( $log, 0, 50 ) as $e ) {
			echo '<tr><td>' . esc_html( wp_date( 'j M Y, H:i', $e[0] ) ) . '</td><td>' . esc_html( isset( $names[ $e[1] ] ) ? $names[ $e[1] ] : $e[1] ) . '</td><td>' . esc_html( $e[2] ) . '</td><td>' . esc_html( $e[3] ) . '</td></tr>';
		}
		echo '</tbody></table>';
	}
	echo '<form method="post" style="margin-top:16px">';
	wp_nonce_field( 'tl_sec_rewrite' );
	submit_button( __( 'Rewrite server rules', 'tasued-lis' ), 'secondary', 'tl_sec_rewrite', false );
	echo ' ';
	submit_button( __( 'Clear event log', 'tasued-lis' ), 'secondary', 'tl_sec_clear', false );
	echo '</form></div>';
}
