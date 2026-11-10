<?php
/**
 * Appearance → Backup & Move: one-file backups of the whole website (database, Media
 * Library and plugins) that can be downloaded, and restored here or on another server
 * where WordPress and this theme are installed. On restore the web addresses and table
 * prefix are changed to the new site's automatically.
 *
 * Backups are kept in wp-content/uploads/tl-backups (closed to the public).
 *
 * @package TASUED_LIS
 */

defined( 'ABSPATH' ) || exit;

function tl_bk_dir() {
	$dir = wp_upload_dir()['basedir'] . '/tl-backups';
	if ( ! is_dir( $dir ) ) {
		wp_mkdir_p( $dir );
	}
	if ( ! file_exists( $dir . '/.htaccess' ) ) {
		file_put_contents( $dir . '/.htaccess', "Require all denied\nDeny from all\n" ); // phpcs:ignore WordPress.WP.AlternativeFunctions
		file_put_contents( $dir . '/index.php', "<?php\n// Silence.\n" ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	}
	return $dir;
}

/** Backup files in the folder, newest first. */
function tl_bk_list() {
	$files = glob( tl_bk_dir() . '/*.zip' );
	usort(
		$files,
		function ( $a, $b ) {
			return filemtime( $b ) - filemtime( $a );
		}
	);
	return $files;
}

/** A backup file name from the request, only if it exists in the backup folder. */
function tl_bk_file( $name ) {
	$name = basename( (string) $name );
	if ( ! preg_match( '/^[A-Za-z0-9._-]+\.zip$/', $name ) ) {
		return '';
	}
	$path = tl_bk_dir() . '/' . $name;
	return file_exists( $path ) ? $path : '';
}

function tl_bk_long_task() {
	if ( function_exists( 'set_time_limit' ) ) {
		@set_time_limit( 0 ); // phpcs:ignore WordPress.PHP.NoSilencedErrors
	}
	ignore_user_abort( true );
	wp_raise_memory_limit( 'admin' );
}

/** Database connection for raw statements (no WordPress query filtering). */
function tl_bk_sql( $sql ) {
	global $wpdb;
	$dbh = $wpdb->dbh;
	if ( $dbh instanceof mysqli ) {
		return mysqli_query( $dbh, $sql ) ? true : mysqli_error( $dbh ); // phpcs:ignore WordPress.DB.RestrictedFunctions
	}
	return false !== $wpdb->query( $sql ) ? true : $wpdb->last_error; // phpcs:ignore WordPress.DB.PreparedSQL
}

function tl_bk_quote( $v ) {
	if ( null === $v ) {
		return 'NULL';
	}
	return "'" . strtr( $v, array( '\\' => '\\\\', "\0" => '\\0', "\n" => '\\n', "\r" => '\\r', "'" => "\\'", '"' => '\\"', "\x1a" => '\\Z' ) ) . "'";
}

/**
 * Writes every table of this site to an SQL file, one statement per line.
 */
function tl_bk_dump( $file ) {
	global $wpdb;
	$fh = fopen( $file, 'w' ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	if ( ! $fh ) {
		return false;
	}
	fwrite( $fh, '-- TASUED LIS backup ' . gmdate( 'c' ) . "\n" ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	$tables = $wpdb->get_col( $wpdb->prepare( 'SHOW TABLES LIKE %s', $wpdb->esc_like( $wpdb->prefix ) . '%' ) ); // phpcs:ignore WordPress.DB
	foreach ( $tables as $t ) {
		$create = $wpdb->get_row( "SHOW CREATE TABLE `$t`", ARRAY_N ); // phpcs:ignore WordPress.DB
		if ( ! $create ) {
			continue;
		}
		fwrite( $fh, "DROP TABLE IF EXISTS `$t`;\n" ); // phpcs:ignore WordPress.WP.AlternativeFunctions
		fwrite( $fh, str_replace( array( "\r", "\n" ), ' ', $create[1] ) . ";\n" ); // phpcs:ignore WordPress.WP.AlternativeFunctions
		$cols   = '`' . implode( '`,`', $wpdb->get_col( "SHOW COLUMNS FROM `$t`" ) ) . '`'; // phpcs:ignore WordPress.DB
		$offset = 0;
		do {
			$rows = $wpdb->get_results( "SELECT * FROM `$t` LIMIT $offset, 300", ARRAY_N ); // phpcs:ignore WordPress.DB
			$buf  = '';
			foreach ( $rows as $r ) {
				$buf .= ( '' === $buf ? '' : ',' ) . '(' . implode( ',', array_map( 'tl_bk_quote', $r ) ) . ')';
				if ( strlen( $buf ) > 900000 ) { // Keep each statement well under MySQL's packet limit.
					fwrite( $fh, "INSERT INTO `$t` ($cols) VALUES $buf;\n" ); // phpcs:ignore WordPress.WP.AlternativeFunctions
					$buf = '';
				}
			}
			if ( '' !== $buf ) {
				fwrite( $fh, "INSERT INTO `$t` ($cols) VALUES $buf;\n" ); // phpcs:ignore WordPress.WP.AlternativeFunctions
			}
			$offset += 300;
		} while ( count( $rows ) === 300 );
	}
	fclose( $fh ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	return true;
}

function tl_bk_add_folder( ZipArchive $zip, $src, $base, $skip = array() ) {
	if ( ! is_dir( $src ) ) {
		return;
	}
	$it = new RecursiveIteratorIterator( new RecursiveDirectoryIterator( $src, FilesystemIterator::SKIP_DOTS ), RecursiveIteratorIterator::SELF_FIRST );
	foreach ( $it as $f ) {
		$rel = str_replace( '\\', '/', substr( $f->getPathname(), strlen( $src ) + 1 ) );
		foreach ( $skip as $s ) {
			if ( $rel === $s || 0 === strpos( $rel, $s . '/' ) ) {
				continue 2;
			}
		}
		if ( $f->isDir() ) {
			$zip->addEmptyDir( $base . '/' . $rel );
		} elseif ( $f->isReadable() ) {
			$zip->addFile( $f->getPathname(), $base . '/' . $rel );
		}
	}
}

/**
 * Creates a backup and returns its path, or a WP_Error.
 */
function tl_bk_create( $uploads = true, $plugins = true, $label = '' ) {
	global $wpdb;
	if ( ! class_exists( 'ZipArchive' ) ) {
		return new WP_Error( 'zip', __( 'This server’s PHP has no Zip support (ZipArchive). Ask the host to enable the zip extension.', 'tasued-lis' ) );
	}
	tl_bk_long_task();
	$dir  = tl_bk_dir();
	$name = 'tasued-lis-' . ( $label ? sanitize_key( $label ) . '-' : '' ) . wp_date( 'Y-m-d-His' ) . '-' . strtolower( wp_generate_password( 6, false ) ) . '.zip';
	$sql  = $dir . '/database-' . wp_generate_password( 8, false ) . '.sql';
	if ( ! tl_bk_dump( $sql ) ) {
		return new WP_Error( 'sql', __( 'Could not write the database file. Check that wp-content/uploads is writable.', 'tasued-lis' ) );
	}
	$zip = new ZipArchive();
	if ( true !== $zip->open( $dir . '/' . $name, ZipArchive::CREATE ) ) {
		wp_delete_file( $sql );
		return new WP_Error( 'zip', __( 'Could not create the backup file.', 'tasued-lis' ) );
	}
	$theme    = wp_get_theme();
	$manifest = array(
		'format'        => 1,
		'created'       => gmdate( 'c' ),
		'home'          => home_url(),
		'siteurl'       => site_url(),
		'abspath'       => ABSPATH,
		'uploads_url'   => wp_upload_dir()['baseurl'],
		'prefix'        => $wpdb->prefix,
		'theme'         => $theme->get_stylesheet(),
		'theme_version' => TL_VERSION,
		'wp_version'    => get_bloginfo( 'version' ),
		'plugins'       => (array) get_option( 'active_plugins', array() ),
		'includes'      => array( 'database' => true, 'uploads' => (bool) $uploads, 'plugins' => (bool) $plugins ),
	);
	$zip->addFromString( 'manifest.json', wp_json_encode( $manifest, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES ) );
	$zip->addFile( $sql, 'database.sql' );
	if ( $uploads ) {
		tl_bk_add_folder( $zip, wp_upload_dir()['basedir'], 'uploads', array( 'tl-backups' ) );
	}
	if ( $plugins ) {
		tl_bk_add_folder( $zip, WP_PLUGIN_DIR, 'plugins' );
	}
	$ok = $zip->close();
	wp_delete_file( $sql );
	return $ok ? $dir . '/' . $name : new WP_Error( 'zip', __( 'The backup file could not be finished (the disk may be full).', 'tasued-lis' ) );
}

/** Replaces strings inside plain, JSON-escaped and PHP-serialised values. */
function tl_bk_replace_value( $v, $pairs ) {
	if ( is_string( $v ) && is_serialized( $v ) ) {
		$data = @unserialize( $v, array( 'allowed_classes' => false ) ); // phpcs:ignore WordPress.PHP
		if ( false !== $data || 'b:0;' === $v ) {
			return serialize( tl_bk_replace_deep( $data, $pairs ) ); // phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions
		}
	}
	return tl_bk_replace_deep( $v, $pairs );
}

function tl_bk_replace_deep( $v, $pairs ) {
	if ( is_array( $v ) ) {
		foreach ( $v as $k => $item ) {
			$v[ $k ] = tl_bk_replace_deep( $item, $pairs );
		}
		return $v;
	}
	if ( is_string( $v ) ) {
		if ( is_serialized( $v ) ) {
			return tl_bk_replace_value( $v, $pairs );
		}
		foreach ( $pairs as $from => $to ) {
			// Not followed by a letter, digit, "_" or "-", so ".../lis" does not change ".../listasued".
			$v = preg_replace( '#' . preg_quote( $from, '#' ) . '(?![\w-])#', addcslashes( $to, '\\$' ), $v );
		}
	}
	return $v; // Objects are kept as they are.
}

/** Old web address and server path → new, including the escaped forms used in Elementor data. */
function tl_bk_pairs( $manifest ) {
	$pairs = array();
	$new   = untrailingslashit( home_url() );
	$old   = untrailingslashit( $manifest['home'] );
	$bare  = preg_replace( '#^https?:#', '', $old );
	foreach ( array( 'https:' . $bare, 'http:' . $bare ) as $o ) {
		if ( $o !== $new ) {
			$pairs[ $o ]                          = $new;
			$pairs[ str_replace( '/', '\/', $o ) ] = str_replace( '/', '\/', $new );
		}
	}
	if ( ! empty( $manifest['siteurl'] ) && untrailingslashit( $manifest['siteurl'] ) !== $old ) {
		$pairs[ untrailingslashit( $manifest['siteurl'] ) ] = untrailingslashit( site_url() );
	}
	if ( ! empty( $manifest['abspath'] ) && untrailingslashit( $manifest['abspath'] ) !== untrailingslashit( ABSPATH ) ) {
		$pairs[ untrailingslashit( $manifest['abspath'] ) ] = untrailingslashit( ABSPATH );
	}
	uksort(
		$pairs,
		function ( $a, $b ) {
			return strlen( $b ) - strlen( $a );
		}
	);
	return $pairs;
}

function tl_bk_search_replace( $tables, $pairs ) {
	global $wpdb;
	if ( ! $pairs ) {
		return;
	}
	foreach ( $tables as $t ) {
		$pk   = '';
		$text = array();
		foreach ( $wpdb->get_results( "SHOW COLUMNS FROM `$t`" ) as $c ) { // phpcs:ignore WordPress.DB
			if ( 'PRI' === $c->Key && ! $pk ) {
				$pk = $c->Field;
			}
			if ( preg_match( '/char|text/i', $c->Type ) ) {
				$text[] = $c->Field;
			}
		}
		if ( ! $pk || ! $text ) {
			continue;
		}
		$like = array();
		foreach ( $text as $col ) {
			foreach ( array_keys( $pairs ) as $from ) {
				$like[] = $wpdb->prepare( "`$col` LIKE %s", '%' . $wpdb->esc_like( $from ) . '%' ); // phpcs:ignore WordPress.DB
			}
		}
		$where = implode( ' OR ', $like );
		$last  = null;
		do {
			$after = null === $last ? '' : $wpdb->prepare( "`$pk` > %s AND ", $last ); // phpcs:ignore WordPress.DB
			$rows  = $wpdb->get_results( "SELECT `$pk`, `" . implode( '`,`', $text ) . "` FROM `$t` WHERE $after($where) ORDER BY `$pk` LIMIT 200", ARRAY_A ); // phpcs:ignore WordPress.DB
			foreach ( $rows as $r ) {
				$last   = $r[ $pk ];
				$update = array();
				foreach ( $text as $col ) {
					if ( null === $r[ $col ] ) {
						continue;
					}
					$new = tl_bk_replace_value( $r[ $col ], $pairs );
					if ( $new !== $r[ $col ] ) {
						$update[ $col ] = $new;
					}
				}
				if ( $update ) {
					$wpdb->update( $t, $update, array( $pk => $r[ $pk ] ) ); // phpcs:ignore WordPress.DB
				}
			}
		} while ( count( $rows ) === 200 );
	}
}

/** Extracts uploads/ and plugins/ entries, refusing any path that leaves those folders. */
function tl_bk_extract( ZipArchive $zip, $prefix, $dest ) {
	$dest = untrailingslashit( $dest );
	for ( $i = 0; $i < $zip->numFiles; $i++ ) {
		$name = $zip->getNameIndex( $i );
		if ( 0 !== strpos( $name, $prefix . '/' ) ) {
			continue;
		}
		$rel = substr( $name, strlen( $prefix ) + 1 );
		if ( '' === $rel || false !== strpos( $rel, '..' ) || false !== strpos( $rel, "\0" ) || preg_match( '#^[/\\\\]|^[a-z]:#i', $rel ) ) {
			continue;
		}
		$target = $dest . '/' . $rel;
		if ( '/' === substr( $name, -1 ) ) {
			wp_mkdir_p( $target );
			continue;
		}
		wp_mkdir_p( dirname( $target ) );
		$in = $zip->getStream( $name );
		if ( ! $in ) {
			continue;
		}
		$out = fopen( $target, 'w' ); // phpcs:ignore WordPress.WP.AlternativeFunctions
		if ( $out ) {
			stream_copy_to_stream( $in, $out );
			fclose( $out ); // phpcs:ignore WordPress.WP.AlternativeFunctions
		}
		fclose( $in ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	}
}

/**
 * Restores a backup over this site. The database is first loaded into temporary tables,
 * so a failure leaves the current site untouched. Returns true or a WP_Error.
 */
function tl_bk_restore( $path ) {
	global $wpdb;
	tl_bk_long_task();
	$zip = new ZipArchive();
	if ( true !== $zip->open( $path ) ) {
		return new WP_Error( 'zip', __( 'This file is not a readable backup.', 'tasued-lis' ) );
	}
	$manifest = json_decode( (string) $zip->getFromName( 'manifest.json' ), true );
	if ( empty( $manifest['prefix'] ) || empty( $manifest['home'] ) || false === $zip->locateName( 'database.sql' ) ) {
		$zip->close();
		return new WP_Error( 'manifest', __( 'This zip was not made by Backup & Move (manifest.json or database.sql is missing).', 'tasued-lis' ) );
	}
	$old_prefix = $manifest['prefix'];
	$live       = $wpdb->prefix;
	$tmp        = 'tltmp_';
	$pairs      = tl_bk_pairs( $manifest );

	// 1. Database into temporary tables.
	foreach ( $wpdb->get_col( $wpdb->prepare( 'SHOW TABLES LIKE %s', $wpdb->esc_like( $tmp ) . '%' ) ) as $t ) { // phpcs:ignore WordPress.DB
		tl_bk_sql( "DROP TABLE IF EXISTS `$t`" );
	}
	tl_bk_sql( "SET SESSION sql_mode = ''" );
	$in = $zip->getStream( 'database.sql' );
	if ( ! $in ) {
		$zip->close();
		return new WP_Error( 'sql', __( 'The database file inside the backup could not be read.', 'tasued-lis' ) );
	}
	$tables = array();
	$head   = '/^(DROP TABLE IF EXISTS|CREATE TABLE|INSERT INTO) `' . preg_quote( $old_prefix, '/' ) . '([^`]+)`/';
	$error  = '';
	$line   = '';
	while ( ! feof( $in ) ) {
		$line .= fgets( $in );
		if ( "\n" !== substr( $line, -1 ) && ! feof( $in ) ) {
			continue; // Long statement: keep reading.
		}
		$stmt = rtrim( $line, "\r\n" );
		$line = '';
		if ( '' === $stmt || 0 === strpos( $stmt, '--' ) ) {
			continue;
		}
		if ( ! preg_match( $head, $stmt, $m ) ) {
			continue; // Only this site's own tables.
		}
		$tables[ $m[2] ] = true;
		$stmt            = preg_replace( $head, '$1 `' . $tmp . '$2`', $stmt, 1 );
		if ( 'CREATE TABLE' === $m[1] ) {
			$stmt = str_replace( array( 'utf8mb4_0900_ai_ci', 'utf8mb4_unicode_520_ci' ), 'utf8mb4_unicode_ci', $stmt ); // MySQL 8 / MariaDB differences.
		}
		$r = tl_bk_sql( $stmt );
		if ( true !== $r ) {
			$error = $r;
			break;
		}
	}
	fclose( $in ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	if ( $error || empty( $tables['options'] ) ) {
		foreach ( array_keys( $tables ) as $t ) {
			tl_bk_sql( "DROP TABLE IF EXISTS `$tmp$t`" );
		}
		$zip->close();
		/* translators: %s: database error */
		return new WP_Error( 'sql', sprintf( __( 'The database could not be loaded, so nothing was changed. Database said: %s', 'tasued-lis' ), $error ? $error : __( 'no options table in the backup', 'tasued-lis' ) ) );
	}

	// 2. Swap the temporary tables in.
	$final = array();
	foreach ( array_keys( $tables ) as $t ) {
		tl_bk_sql( "DROP TABLE IF EXISTS `$live$t`" );
		tl_bk_sql( "RENAME TABLE `$tmp$t` TO `$live$t`" );
		$final[] = $live . $t;
	}
	// 3. Table prefix stored inside the data (user roles and capabilities).
	if ( $old_prefix !== $live ) {
		$wpdb->query( $wpdb->prepare( "UPDATE `{$live}options` SET option_name = %s WHERE option_name = %s", $live . 'user_roles', $old_prefix . 'user_roles' ) ); // phpcs:ignore WordPress.DB
		$wpdb->query( $wpdb->prepare( "UPDATE `{$live}usermeta` SET meta_key = CONCAT(%s, SUBSTRING(meta_key, %d)) WHERE meta_key LIKE %s", $live, strlen( $old_prefix ) + 1, $wpdb->esc_like( $old_prefix ) . '%' ) ); // phpcs:ignore WordPress.DB
	}
	// 4. Web addresses and server paths.
	tl_bk_search_replace( $final, $pairs );

	// 5. Files.
	if ( ! empty( $manifest['includes']['uploads'] ) ) {
		tl_bk_extract( $zip, 'uploads', wp_upload_dir()['basedir'] );
	}
	if ( ! empty( $manifest['includes']['plugins'] ) ) {
		tl_bk_extract( $zip, 'plugins', WP_PLUGIN_DIR );
	}
	$zip->close();

	// 6. Caches: rebuilt on the next page view.
	wp_cache_flush();
	$wpdb->query( "DELETE FROM `{$live}options` WHERE option_name IN ('rewrite_rules','_elementor_global_css','elementor_pro_theme_builder_conditions_cache') OR option_name LIKE '\_transient\_%' OR option_name LIKE '\_site\_transient\_%'" ); // phpcs:ignore WordPress.DB
	$wpdb->query( "DELETE FROM `{$live}postmeta` WHERE meta_key IN ('_elementor_css','_elementor_page_assets')" ); // phpcs:ignore WordPress.DB
	$css = wp_upload_dir()['basedir'] . '/elementor/css';
	foreach ( (array) glob( $css . '/*.css' ) as $f ) {
		wp_delete_file( $f );
	}
	return true;
}

/* ---------------------------------------------------------------------
 * Admin page
 * ------------------------------------------------------------------- */

function tl_bk_menu() {
	add_theme_page( __( 'Backup & Move', 'tasued-lis' ), __( 'Backup & Move', 'tasued-lis' ), 'manage_options', 'tl-backup', 'tl_bk_page' );
}
add_action( 'admin_menu', 'tl_bk_menu' );

function tl_bk_page() {
	$done = isset( $_GET['tl_bk'] ) ? sanitize_key( wp_unslash( $_GET['tl_bk'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	$err  = get_transient( 'tl_bk_error_' . get_current_user_id() );
	$post = esc_url( admin_url( 'admin-post.php' ) );
	echo '<div class="wrap tl-setup tl-backup">';
	echo '<div class="tl-setup__hero"><h1>' . esc_html__( 'Backup & Move', 'tasued-lis' ) . '</h1><p>' . esc_html__( 'Make a single backup file of the whole website: every page, record and setting, the Media Library and the plugins. Download it and keep it somewhere safe, or restore it on another server that has WordPress and this theme installed. Web addresses are changed to the new site’s automatically.', 'tasued-lis' ) . '</p></div>';
	if ( $err ) {
		delete_transient( 'tl_bk_error_' . get_current_user_id() );
		echo '<div class="notice notice-error"><p>' . esc_html( $err ) . '</p></div>';
	} elseif ( 'made' === $done ) {
		echo '<div class="notice notice-success"><p>' . esc_html__( 'Backup made. Download it below and keep a copy off this server.', 'tasued-lis' ) . '</p></div>';
	} elseif ( 'uploaded' === $done ) {
		echo '<div class="notice notice-success"><p>' . esc_html__( 'Backup file uploaded. Press Restore beside it when you are ready.', 'tasued-lis' ) . '</p></div>';
	} elseif ( 'deleted' === $done ) {
		echo '<div class="notice notice-success"><p>' . esc_html__( 'Backup deleted.', 'tasued-lis' ) . '</p></div>';
	}
	echo '<div class="tl-setup__grid">';

	// Make.
	echo '<div class="tl-setup__card"><h2>1. ' . esc_html__( 'Make a backup', 'tasued-lis' ) . '</h2>';
	echo '<form method="post" action="' . $post . '"><input type="hidden" name="action" value="tl_bk_create">' . wp_nonce_field( 'tl_bk_create', '_wpnonce', true, false ); // phpcs:ignore WordPress.Security.EscapeOutput
	echo '<p><label><input type="checkbox" checked disabled> ' . esc_html__( 'Database: pages, lecturers, research, news, settings, users, form entries and payments', 'tasued-lis' ) . '</label></p>';
	echo '<p><label><input type="checkbox" name="uploads" value="1" checked> ' . esc_html__( 'Media Library and protected download files', 'tasued-lis' ) . '</label></p>';
	echo '<p><label><input type="checkbox" name="plugins" value="1" checked> ' . esc_html__( 'Plugins (Elementor and any others)', 'tasued-lis' ) . '</label></p>';
	echo '<p class="description">' . esc_html__( 'The theme itself is not included: install it from its zip on the new server. Large sites can take a minute or two; keep this tab open.', 'tasued-lis' ) . '</p>';
	submit_button( __( 'Make backup now', 'tasued-lis' ), 'primary button-hero', 'submit', false );
	echo '</form></div>';

	// Upload.
	echo '<div class="tl-setup__card"><h2>2. ' . esc_html__( 'Bring a backup from another site', 'tasued-lis' ) . '</h2>';
	echo '<form method="post" enctype="multipart/form-data" action="' . $post . '"><input type="hidden" name="action" value="tl_bk_upload">' . wp_nonce_field( 'tl_bk_upload', '_wpnonce', true, false ); // phpcs:ignore WordPress.Security.EscapeOutput
	echo '<p><input type="file" name="tl_backup" accept=".zip,application/zip" required></p>';
	/* translators: %s: maximum upload size */
	echo '<p class="description">' . esc_html( sprintf( __( 'Largest upload this server accepts: %s.', 'tasued-lis' ), size_format( wp_max_upload_size() ) ) ) . ' ' . esc_html__( 'For a bigger file, copy it by FTP or the hosting File Manager into', 'tasued-lis' ) . ' <code>wp-content/uploads/tl-backups/</code> ' . esc_html__( 'and reload this page.', 'tasued-lis' ) . '</p>';
	submit_button( __( 'Upload backup file', 'tasued-lis' ), 'secondary', 'submit', false );
	echo '</form></div>';
	echo '</div>';

	// List.
	echo '<h2 style="margin-top:28px">' . esc_html__( 'Backups on this server', 'tasued-lis' ) . '</h2>';
	$files = tl_bk_list();
	if ( ! $files ) {
		echo '<p>' . esc_html__( 'No backups yet.', 'tasued-lis' ) . '</p>';
	} else {
		echo '<table class="widefat striped"><thead><tr><th>' . esc_html__( 'File', 'tasued-lis' ) . '</th><th>' . esc_html__( 'Made', 'tasued-lis' ) . '</th><th>' . esc_html__( 'Size', 'tasued-lis' ) . '</th><th>' . esc_html__( 'From site', 'tasued-lis' ) . '</th><th>' . esc_html__( 'Actions', 'tasued-lis' ) . '</th></tr></thead><tbody>';
		foreach ( $files as $f ) {
			$name = basename( $f );
			$from = '';
			$zip  = new ZipArchive();
			if ( true === $zip->open( $f ) ) {
				$m    = json_decode( (string) $zip->getFromName( 'manifest.json' ), true );
				$from = isset( $m['home'] ) ? $m['home'] : '';
				$zip->close();
			}
			$dl  = wp_nonce_url( admin_url( 'admin-post.php?action=tl_bk_download&file=' . rawurlencode( $name ) ), 'tl_bk_file_' . $name );
			$del = wp_nonce_url( admin_url( 'admin-post.php?action=tl_bk_delete&file=' . rawurlencode( $name ) ), 'tl_bk_file_' . $name );
			echo '<tr><td><code>' . esc_html( $name ) . '</code></td><td>' . esc_html( wp_date( 'j M Y, H:i', filemtime( $f ) ) ) . '</td><td>' . esc_html( size_format( filesize( $f ) ) ) . '</td><td>' . esc_html( $from ? $from : '—' ) . '</td><td>';
			echo '<a class="button" href="' . esc_url( $dl ) . '">' . esc_html__( 'Download', 'tasued-lis' ) . '</a> ';
			echo '<details style="display:inline-block;vertical-align:top"><summary class="button">' . esc_html__( 'Restore…', 'tasued-lis' ) . '</summary><form method="post" action="' . $post . '" style="margin-top:8px;max-width:360px"><input type="hidden" name="action" value="tl_bk_restore"><input type="hidden" name="file" value="' . esc_attr( $name ) . '">' . wp_nonce_field( 'tl_bk_file_' . $name, '_wpnonce', true, false ); // phpcs:ignore WordPress.Security.EscapeOutput
			echo '<p>' . esc_html__( 'This replaces everything on this website with the backup: pages, records, settings and users. A backup of the current site is made first. You will be asked to log in again with a username and password from the backup.', 'tasued-lis' ) . '</p>';
			echo '<p><label>' . esc_html__( 'Type RESTORE to confirm', 'tasued-lis' ) . '<br><input type="text" name="confirm" autocomplete="off" required pattern="RESTORE"></label></p>';
			echo '<button class="button button-primary" type="submit">' . esc_html__( 'Restore this backup', 'tasued-lis' ) . '</button></form></details> ';
			echo '<a class="button-link-delete" style="margin-left:8px" href="' . esc_url( $del ) . '" onclick="return confirm(\'' . esc_js( __( 'Delete this backup file?', 'tasued-lis' ) ) . '\')">' . esc_html__( 'Delete', 'tasued-lis' ) . '</a>';
			echo '</td></tr>';
		}
		echo '</tbody></table>';
	}

	echo '<div class="tl-setup__card" style="margin-top:28px"><h2>' . esc_html__( 'Moving to another server', 'tasued-lis' ) . '</h2><ol>';
	foreach (
		array(
			__( 'Here: make a backup and download it.', 'tasued-lis' ),
			__( 'New server: install WordPress, then Appearance → Themes → Add New → Upload Theme, choose tasued-lis.zip and activate it. Do not run the TASUED LIS Setup there.', 'tasued-lis' ),
			__( 'New server: Appearance → Backup & Move → upload the backup file (or copy it into wp-content/uploads/tl-backups by FTP).', 'tasued-lis' ),
			__( 'Press Restore beside it and type RESTORE. Log in again with your usual username and password from this site.', 'tasued-lis' ),
			__( 'Settings → Permalinks → Save once, then add the Paystack keys again if the new site uses a different domain in Paystack.', 'tasued-lis' ),
		) as $step
	) {
		echo '<li>' . esc_html( $step ) . '</li>';
	}
	echo '</ol></div></div>';
}

function tl_bk_guard( $nonce ) {
	if ( ! current_user_can( 'manage_options' ) || ! check_admin_referer( $nonce ) ) {
		wp_die( esc_html__( 'Not allowed.', 'tasued-lis' ) );
	}
}

function tl_bk_back( $code, $error = '' ) {
	if ( $error ) {
		set_transient( 'tl_bk_error_' . get_current_user_id(), $error, 300 );
	}
	wp_safe_redirect( admin_url( 'themes.php?page=tl-backup' . ( $code ? '&tl_bk=' . $code : '' ) ) );
	exit;
}

add_action(
	'admin_post_tl_bk_create',
	function () {
		tl_bk_guard( 'tl_bk_create' );
		$r = tl_bk_create( ! empty( $_POST['uploads'] ), ! empty( $_POST['plugins'] ) );
		is_wp_error( $r ) ? tl_bk_back( '', $r->get_error_message() ) : tl_bk_back( 'made' );
	}
);

add_action(
	'admin_post_tl_bk_upload',
	function () {
		tl_bk_guard( 'tl_bk_upload' );
		$f = isset( $_FILES['tl_backup'] ) ? $_FILES['tl_backup'] : null; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
		if ( ! $f || UPLOAD_ERR_OK !== $f['error'] || ! is_uploaded_file( $f['tmp_name'] ) ) {
			tl_bk_back( '', __( 'The file did not upload. It may be larger than the server allows; copy it by FTP instead.', 'tasued-lis' ) );
		}
		$name = sanitize_file_name( wp_basename( $f['name'] ) );
		$name = preg_replace( '/[^A-Za-z0-9._-]/', '-', preg_replace( '/\.zip$/i', '', $name ) ) . '.zip';
		$zip  = new ZipArchive();
		if ( true !== $zip->open( $f['tmp_name'] ) || false === $zip->locateName( 'manifest.json' ) ) {
			tl_bk_back( '', __( 'That file is not a Backup & Move backup.', 'tasued-lis' ) );
		}
		$zip->close();
		$dest = tl_bk_dir() . '/' . ( file_exists( tl_bk_dir() . '/' . $name ) ? wp_generate_password( 4, false ) . '-' : '' ) . $name;
		move_uploaded_file( $f['tmp_name'], $dest ) ? tl_bk_back( 'uploaded' ) : tl_bk_back( '', __( 'The file could not be saved.', 'tasued-lis' ) );
	}
);

add_action(
	'admin_post_tl_bk_download',
	function () {
		$name = isset( $_GET['file'] ) ? sanitize_file_name( wp_unslash( $_GET['file'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
		tl_bk_guard( 'tl_bk_file_' . $name );
		$path = tl_bk_file( $name );
		if ( ! $path ) {
			tl_bk_back( '', __( 'Backup not found.', 'tasued-lis' ) );
		}
		while ( ob_get_level() ) {
			ob_end_clean();
		}
		nocache_headers();
		header( 'Content-Type: application/zip' );
		header( 'Content-Disposition: attachment; filename="' . basename( $path ) . '"' );
		header( 'Content-Length: ' . filesize( $path ) );
		readfile( $path ); // phpcs:ignore WordPress.WP.AlternativeFunctions
		exit;
	}
);

add_action(
	'admin_post_tl_bk_delete',
	function () {
		$name = isset( $_GET['file'] ) ? sanitize_file_name( wp_unslash( $_GET['file'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
		tl_bk_guard( 'tl_bk_file_' . $name );
		$path = tl_bk_file( $name );
		if ( $path ) {
			wp_delete_file( $path );
		}
		tl_bk_back( 'deleted' );
	}
);

add_action(
	'admin_post_tl_bk_restore',
	function () {
		$name = isset( $_POST['file'] ) ? sanitize_file_name( wp_unslash( $_POST['file'] ) ) : '';
		tl_bk_guard( 'tl_bk_file_' . $name );
		$path = tl_bk_file( $name );
		if ( ! $path || ! isset( $_POST['confirm'] ) || 'RESTORE' !== $_POST['confirm'] ) {
			tl_bk_back( '', __( 'Type RESTORE in capitals to confirm.', 'tasued-lis' ) );
		}
		$safety = tl_bk_create( false, false, 'before-restore' );
		if ( is_wp_error( $safety ) ) {
			tl_bk_back( '', __( 'A safety backup of the current site could not be made, so nothing was restored.', 'tasued-lis' ) . ' ' . $safety->get_error_message() );
		}
		$r = tl_bk_restore( $path );
		if ( is_wp_error( $r ) ) {
			tl_bk_back( '', $r->get_error_message() );
		}
		// The users table now comes from the backup, so log in again.
		wp_clear_auth_cookie();
		wp_safe_redirect( wp_login_url( admin_url( 'themes.php?page=tl-backup' ) ) );
		exit;
	}
);
