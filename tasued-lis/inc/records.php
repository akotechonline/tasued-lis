<?php
/**
 * Records: one place for everything visitors send or pay for. Form messages (every
 * form, every field), purchases, donations and repository downloads, with totals,
 * filters, spreadsheet (CSV) export, and personal-data export/erase by email address
 * for requests under the Nigeria Data Protection Act.
 *
 * @package TASUED_LIS
 */

defined( 'ABSPATH' ) || exit;

function tl_records_tabs() {
	$tabs = array( 'overview' => __( 'Overview', 'tasued-lis' ) );
	foreach ( tl_forms() as $key => $f ) {
		$tabs[ 'form-' . $key ] = tl_records_form_name( $key );
	}
	$tabs['purchases'] = __( 'Purchases', 'tasued-lis' );
	$tabs['donations'] = __( 'Donations', 'tasued-lis' );
	$tabs['downloads'] = __( 'Repository downloads', 'tasued-lis' );
	return $tabs;
}

function tl_records_form_name( $key ) {
	$names = array(
		'enquiry' => __( 'Contact messages', 'tasued-lis' ),
		'news'    => __( 'News submissions', 'tasued-lis' ),
		'mentee'  => __( 'Mentor requests', 'tasued-lis' ),
		'alumni'  => __( 'Alumni registrations', 'tasued-lis' ),
	);
	$forms = tl_forms();
	return isset( $names[ $key ] ) ? $names[ $key ] : ( isset( $forms[ $key ] ) ? $forms[ $key ]['title'] : $key );
}

add_action(
	'admin_menu',
	function () {
		add_menu_page( __( 'Records', 'tasued-lis' ), __( 'Records', 'tasued-lis' ), 'edit_others_posts', 'tl-records', 'tl_records_page', 'dashicons-database', 25 );
	}
);

/* ---------------------------------------------------------------------
 * Data: one table (header + rows) per tab, used by the screen and the export
 * ------------------------------------------------------------------- */

function tl_records_filters() {
	$g = function ( $k ) {
		return isset( $_GET[ $k ] ) ? sanitize_text_field( wp_unslash( $_GET[ $k ] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	};
	return array(
		'from'   => preg_match( '/^\d{4}-\d{2}-\d{2}$/', $g( 'from' ) ) ? $g( 'from' ) : '',
		'to'     => preg_match( '/^\d{4}-\d{2}-\d{2}$/', $g( 'to' ) ) ? $g( 'to' ) : '',
		'q'      => $g( 'q' ),
		'status' => sanitize_key( $g( 'status' ) ),
	);
}

function tl_records_query_args( $type, $f ) {
	$args = array( 'post_type' => $type, 'post_status' => 'any', 'numberposts' => -1, 'orderby' => 'date', 'order' => 'DESC' );
	$date = array();
	if ( $f['from'] ) {
		$date['after'] = $f['from'];
	}
	if ( $f['to'] ) {
		$date['before'] = $f['to'] . ' 23:59:59';
	}
	if ( $date ) {
		$date['inclusive']  = true;
		$args['date_query'] = array( $date );
	}
	return $args;
}

function tl_records_matches( $row, $q ) {
	if ( '' === $q ) {
		return true;
	}
	return false !== stripos( implode( ' ', array_map( 'strval', $row ) ), $q );
}

function tl_records_table( $tab, $f ) {
	$head = array();
	$rows = array();
	if ( 0 === strpos( $tab, 'form-' ) ) {
		$key   = substr( $tab, 5 );
		$forms = tl_forms();
		if ( ! isset( $forms[ $key ] ) ) {
			return array( array(), array(), array() );
		}
		$fields = $forms[ $key ]['fields'];
		$head   = array( __( 'Date', 'tasued-lis' ), __( 'Status', 'tasued-lis' ) );
		foreach ( $fields as $name => $d ) {
			$head[] = wp_strip_all_tags( $d[0] );
		}
		$head[] = __( 'Sent from page', 'tasued-lis' );
		$args   = tl_records_query_args( 'tl_submission', $f );
		$args['meta_query'] = array( array( 'key' => '_tl_form', 'value' => $key ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
		if ( in_array( $f['status'], array( 'pending', 'private', 'trash' ), true ) ) {
			$args['post_status'] = $f['status'];
		}
		$ids = array();
		foreach ( get_posts( $args ) as $p ) {
			$data = (array) get_post_meta( $p->ID, '_tl_form_data', true );
			$row  = array( get_the_date( 'Y-m-d H:i', $p ), 'pending' === $p->post_status ? __( 'Unread', 'tasued-lis' ) : __( 'Read', 'tasued-lis' ) );
			foreach ( $fields as $name => $d ) {
				$v = isset( $data[ $name ] ) ? $data[ $name ] : '';
				if ( 'photo' === $name && $v ) {
					$v = wp_get_attachment_url( (int) $v );
				}
				$row[] = is_array( $v ) ? implode( '; ', $v ) : (string) $v;
			}
			$row[] = (string) get_post_meta( $p->ID, '_tl_source', true );
			if ( tl_records_matches( $row, $f['q'] ) ) {
				$rows[] = $row;
				$ids[]  = $p->ID;
			}
		}
		return array( $head, $rows, $ids );
	}
	if ( 'purchases' === $tab || 'donations' === $tab ) {
		$donation = 'donations' === $tab;
		$head     = $donation
			? array( __( 'Date', 'tasued-lis' ), __( 'Donor', 'tasued-lis' ), __( 'Email', 'tasued-lis' ), __( 'Towards', 'tasued-lis' ), __( 'Amount (₦)', 'tasued-lis' ), __( 'Status', 'tasued-lis' ), __( 'Paid with', 'tasued-lis' ), __( 'Reference', 'tasued-lis' ), __( 'Paid on', 'tasued-lis' ), __( 'Anonymous', 'tasued-lis' ), __( 'Message', 'tasued-lis' ) )
			: array( __( 'Date', 'tasued-lis' ), __( 'Buyer', 'tasued-lis' ), __( 'Email', 'tasued-lis' ), __( 'Phone', 'tasued-lis' ), __( 'Item', 'tasued-lis' ), __( 'Intended use', 'tasued-lis' ), __( 'Amount (₦)', 'tasued-lis' ), __( 'Status', 'tasued-lis' ), __( 'Paid with', 'tasued-lis' ), __( 'Reference', 'tasued-lis' ), __( 'Paid on', 'tasued-lis' ), __( 'Downloads used', 'tasued-lis' ) );
		$ids      = array();
		foreach ( get_posts( tl_records_query_args( 'tl_order', $f ) ) as $p ) {
			$m = function ( $k ) use ( $p ) {
				return (string) get_post_meta( $p->ID, '_tl_' . $k, true );
			};
			if ( ( 'donation' === $m( 'kind' ) ) !== $donation ) {
				continue;
			}
			if ( $f['status'] && $f['status'] !== $m( 'status' ) ) {
				continue;
			}
			$name = trim( preg_replace( '/\s*<[^>]*>\s*$/', '', $p->post_title ) );
			$row  = $donation
				? array( get_the_date( 'Y-m-d H:i', $p ), $name, $m( 'email' ), $m( 'use' ), $m( 'amount' ), $m( 'status' ), $m( 'gateway' ), $m( 'reference' ), $m( 'paid_at' ), $m( 'anonymous' ) ? __( 'Yes', 'tasued-lis' ) : '', $m( 'message' ) )
				: array( get_the_date( 'Y-m-d H:i', $p ), $name, $m( 'email' ), $m( 'phone' ), get_the_title( (int) $m( 'item' ) ), $m( 'use' ), $m( 'amount' ), $m( 'status' ), $m( 'gateway' ), $m( 'reference' ), $m( 'paid_at' ), $m( 'downloads' ) );
			if ( tl_records_matches( $row, $f['q'] ) ) {
				$rows[] = $row;
				$ids[]  = $p->ID;
			}
		}
		return array( $head, $rows, $ids );
	}
	if ( 'downloads' === $tab ) {
		$head = array( __( 'Title', 'tasued-lis' ), __( 'Type', 'tasued-lis' ), __( 'Year', 'tasued-lis' ), __( 'Downloads', 'tasued-lis' ), __( 'Address', 'tasued-lis' ) );
		$ids  = array();
		$list = get_posts( array( 'post_type' => array( 'tl_research', 'tl_publication', 'tl_collection' ), 'post_status' => 'publish', 'numberposts' => -1, 'meta_key' => '_tl_downloads', 'orderby' => 'meta_value_num', 'order' => 'DESC' ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
		foreach ( $list as $p ) {
			$type = get_post_type_object( $p->post_type );
			$row  = array( $p->post_title, $type ? $type->labels->singular_name : $p->post_type, (string) tl_meta( 'year', $p->ID ), (string) (int) get_post_meta( $p->ID, '_tl_downloads', true ), get_permalink( $p ) );
			if ( tl_records_matches( $row, $f['q'] ) ) {
				$rows[] = $row;
				$ids[]  = $p->ID;
			}
		}
		return array( $head, $rows, $ids );
	}
	return array( array(), array(), array() );
}

/* ---------------------------------------------------------------------
 * CSV export (opens in Excel, Google Sheets, LibreOffice)
 * ------------------------------------------------------------------- */

add_action(
	'admin_post_tl_records_export',
	function () {
		if ( ! current_user_can( 'edit_others_posts' ) || ! check_admin_referer( 'tl_records_export' ) ) {
			wp_die( esc_html__( 'You are not allowed to export records.', 'tasued-lis' ) );
		}
		$tab  = isset( $_GET['tab'] ) ? sanitize_key( wp_unslash( $_GET['tab'] ) ) : '';
		$tabs = tl_records_tabs();
		if ( ! isset( $tabs[ $tab ] ) || 'overview' === $tab ) {
			wp_die( esc_html__( 'Choose a list to export.', 'tasued-lis' ) );
		}
		list( $head, $rows ) = tl_records_table( $tab, tl_records_filters() );
		$file = sanitize_title( tl_opt( 'short_name' ) . '-' . $tabs[ $tab ] ) . '-' . wp_date( 'Y-m-d' ) . '.csv';
		nocache_headers();
		header( 'Content-Type: text/csv; charset=utf-8' );
		header( 'Content-Disposition: attachment; filename="' . $file . '"' );
		$out = fopen( 'php://output', 'w' ); // phpcs:ignore WordPress.WP.AlternativeFunctions
		fwrite( $out, "\xEF\xBB\xBF" ); // phpcs:ignore WordPress.WP.AlternativeFunctions
		fputcsv( $out, $head );
		foreach ( $rows as $r ) {
			// A cell starting with = + - @ would run as a formula in a spreadsheet.
			fputcsv(
				$out,
				array_map(
					function ( $c ) {
						return preg_match( '/^[=+\-@\t\r]/', (string) $c ) ? "'" . $c : $c;
					},
					$r
				)
			);
		}
		fclose( $out ); // phpcs:ignore WordPress.WP.AlternativeFunctions
		tl_sec_log( 'export', $tabs[ $tab ] . ' (' . count( $rows ) . ')' );
		exit;
	}
);

/* ---------------------------------------------------------------------
 * Screen
 * ------------------------------------------------------------------- */

function tl_records_count_forms() {
	$out = array();
	foreach ( array_keys( tl_forms() ) as $key ) {
		$all    = get_posts( array( 'post_type' => 'tl_submission', 'post_status' => array( 'pending', 'private', 'publish' ), 'numberposts' => -1, 'fields' => 'ids', 'meta_key' => '_tl_form', 'meta_value' => $key ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
		$unread = get_posts( array( 'post_type' => 'tl_submission', 'post_status' => 'pending', 'numberposts' => -1, 'fields' => 'ids', 'meta_key' => '_tl_form', 'meta_value' => $key ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
		$out[ $key ] = array( count( $all ), count( $unread ) );
	}
	return $out;
}

function tl_records_money() {
	$t = array( 'purchases' => array( 0, 0, 0 ), 'donations' => array( 0, 0, 0 ) );
	foreach ( get_posts( array( 'post_type' => 'tl_order', 'post_status' => 'any', 'numberposts' => -1, 'fields' => 'ids' ) ) as $id ) {
		$k = 'donation' === get_post_meta( $id, '_tl_kind', true ) ? 'donations' : 'purchases';
		++$t[ $k ][0];
		if ( 'paid' === get_post_meta( $id, '_tl_status', true ) ) {
			++$t[ $k ][1];
			if ( 'demo' !== get_post_meta( $id, '_tl_gateway', true ) ) {
				$t[ $k ][2] += (float) get_post_meta( $id, '_tl_amount', true );
			}
		}
	}
	return $t;
}

function tl_records_page() {
	$tabs = tl_records_tabs();
	$tab  = isset( $_GET['tab'] ) ? sanitize_key( wp_unslash( $_GET['tab'] ) ) : 'overview'; // phpcs:ignore WordPress.Security.NonceVerification
	$tab  = isset( $tabs[ $tab ] ) ? $tab : 'overview';
	$base = admin_url( 'admin.php?page=tl-records' );

	echo '<div class="wrap tl-records"><h1>' . esc_html__( 'Records', 'tasued-lis' ) . '</h1>';
	echo '<p>' . esc_html__( 'Everything sent through the website forms and every payment, in one place. Filter a list, then download it as a spreadsheet.', 'tasued-lis' ) . '</p>';
	echo '<nav class="nav-tab-wrapper">';
	foreach ( $tabs as $k => $label ) {
		echo '<a class="nav-tab' . ( $k === $tab ? ' nav-tab-active' : '' ) . '" href="' . esc_url( add_query_arg( 'tab', $k, $base ) ) . '">' . esc_html( $label ) . '</a>';
	}
	echo '</nav>';

	if ( 'overview' === $tab ) {
		$forms = tl_records_count_forms();
		$money = tl_records_money();
		echo '<div class="tl-rec-cards">';
		foreach ( $forms as $key => $c ) {
			echo '<a class="tl-rec-card" href="' . esc_url( add_query_arg( 'tab', 'form-' . $key, $base ) ) . '"><span>' . esc_html( tl_records_form_name( $key ) ) . '</span><strong>' . esc_html( number_format_i18n( $c[0] ) ) . '</strong><em>' . esc_html( sprintf( /* translators: %d: unread */ __( '%d unread', 'tasued-lis' ), $c[1] ) ) . '</em></a>';
		}
		foreach ( array( 'purchases' => __( 'Purchases', 'tasued-lis' ), 'donations' => __( 'Donations', 'tasued-lis' ) ) as $k => $label ) {
			echo '<a class="tl-rec-card" href="' . esc_url( add_query_arg( 'tab', $k, $base ) ) . '"><span>' . esc_html( $label ) . '</span><strong>' . esc_html( number_format_i18n( $money[ $k ][1] ) ) . '</strong><em>' . esc_html( sprintf( /* translators: 1: total 2: started */ __( '₦%1$s received · %2$d started', 'tasued-lis' ), number_format_i18n( $money[ $k ][2] ), $money[ $k ][0] ) ) . '</em></a>';
		}
		$dl = 0;
		foreach ( get_posts( array( 'post_type' => array( 'tl_research', 'tl_publication', 'tl_collection' ), 'post_status' => 'publish', 'numberposts' => -1, 'fields' => 'ids' ) ) as $id ) {
			$dl += (int) get_post_meta( $id, '_tl_downloads', true );
		}
		echo '<a class="tl-rec-card" href="' . esc_url( add_query_arg( 'tab', 'downloads', $base ) ) . '"><span>' . esc_html__( 'Repository downloads', 'tasued-lis' ) . '</span><strong>' . esc_html( number_format_i18n( $dl ) ) . '</strong><em>' . esc_html__( 'all time', 'tasued-lis' ) . '</em></a>';
		echo '</div>';
		echo '<h2>' . esc_html__( 'Where things are', 'tasued-lis' ) . '</h2><ul class="ul-disc">';
		echo '<li>' . wp_kses_post( sprintf( /* translators: %s: link */ __( 'To read and reply to a single message, open the %s.', 'tasued-lis' ), '<a href="' . esc_url( admin_url( 'edit.php?post_type=tl_submission' ) ) . '">' . esc_html__( 'Form Inbox', 'tasued-lis' ) . '</a>' ) ) . '</li>';
		echo '<li>' . wp_kses_post( sprintf( /* translators: %s: link */ __( 'To see one payment and its download link, open %s.', 'tasued-lis' ), '<a href="' . esc_url( admin_url( 'edit.php?post_type=tl_order' ) ) . '">' . esc_html__( 'Payments', 'tasued-lis' ) . '</a>' ) ) . '</li>';
		echo '<li>' . wp_kses_post( sprintf( /* translators: %s: link */ __( 'If someone asks for a copy of their data or asks to be removed, use %s (search by their email).', 'tasued-lis' ), '<a href="' . esc_url( admin_url( 'export-personal-data.php' ) ) . '">' . esc_html__( 'Tools → Export Personal Data / Erase Personal Data', 'tasued-lis' ) . '</a>' ) ) . '</li>';
		echo '</ul></div>';
		return;
	}

	$f = tl_records_filters();
	list( $head, $rows, $ids ) = tl_records_table( $tab, $f );

	echo '<form method="get" class="tl-rec-filter"><input type="hidden" name="page" value="tl-records"><input type="hidden" name="tab" value="' . esc_attr( $tab ) . '">';
	if ( 'downloads' !== $tab ) {
		echo '<label>' . esc_html__( 'From', 'tasued-lis' ) . ' <input type="date" name="from" value="' . esc_attr( $f['from'] ) . '"></label> ';
		echo '<label>' . esc_html__( 'To', 'tasued-lis' ) . ' <input type="date" name="to" value="' . esc_attr( $f['to'] ) . '"></label> ';
		$statuses = 0 === strpos( $tab, 'form-' ) ? array( '' => __( 'All', 'tasued-lis' ), 'pending' => __( 'Unread', 'tasued-lis' ), 'private' => __( 'Read', 'tasued-lis' ), 'trash' => __( 'Bin', 'tasued-lis' ) ) : array( '' => __( 'All', 'tasued-lis' ), 'paid' => __( 'Paid', 'tasued-lis' ), 'pending' => __( 'Not completed', 'tasued-lis' ) );
		echo '<label>' . esc_html__( 'Status', 'tasued-lis' ) . ' <select name="status">';
		foreach ( $statuses as $k => $label ) {
			echo '<option value="' . esc_attr( $k ) . '"' . selected( $f['status'], $k, false ) . '>' . esc_html( $label ) . '</option>';
		}
		echo '</select></label> ';
	}
	echo '<label>' . esc_html__( 'Search', 'tasued-lis' ) . ' <input type="search" name="q" value="' . esc_attr( $f['q'] ) . '"></label> ';
	submit_button( __( 'Filter', 'tasued-lis' ), 'secondary', '', false );
	$export = wp_nonce_url( add_query_arg( array_filter( array_merge( array( 'action' => 'tl_records_export', 'tab' => $tab ), $f ) ), admin_url( 'admin-post.php' ) ), 'tl_records_export' );
	echo ' <a class="button button-primary" href="' . esc_url( $export ) . '"><span class="dashicons dashicons-download" style="vertical-align:middle"></span> ' . esc_html__( 'Download spreadsheet (CSV)', 'tasued-lis' ) . '</a>';
	echo '</form>';

	/* translators: %d: count */
	echo '<p class="tl-rec-count">' . esc_html( sprintf( _n( '%d record', '%d records', count( $rows ), 'tasued-lis' ), count( $rows ) ) ) . '</p>';
	if ( ! $rows ) {
		echo '<p>' . esc_html__( 'Nothing here yet.', 'tasued-lis' ) . '</p></div>';
		return;
	}
	echo '<div class="tl-rec-scroll"><table class="widefat striped tl-rec-table"><thead><tr>';
	foreach ( $head as $h ) {
		echo '<th>' . esc_html( $h ) . '</th>';
	}
	echo '<th></th></tr></thead><tbody>';
	foreach ( $rows as $i => $r ) {
		echo '<tr>';
		foreach ( $r as $c ) {
			$c = (string) $c;
			echo '<td>' . ( preg_match( '#^https?://#', $c ) ? '<a href="' . esc_url( $c ) . '" target="_blank" rel="noopener">' . esc_html( wp_html_excerpt( $c, 40, '…' ) ) . '</a>' : esc_html( wp_html_excerpt( $c, 160, '…' ) ) ) . '</td>';
		}
		echo '<td><a href="' . esc_url( 'downloads' === $tab ? get_edit_post_link( $ids[ $i ] ) : get_edit_post_link( $ids[ $i ] ) ) . '">' . esc_html__( 'Open', 'tasued-lis' ) . '</a></td></tr>';
	}
	echo '</tbody></table></div></div>';
}

add_action(
	'admin_head',
	function () {
		$screen = get_current_screen();
		if ( ! $screen || 'toplevel_page_tl-records' !== $screen->id ) {
			return;
		}
		echo '<style>
		.tl-rec-cards{display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:14px;margin:20px 0;max-width:1100px}
		.tl-rec-card{display:grid;gap:4px;padding:16px 18px;background:#fff;border:1px solid #dcd5e6;border-radius:10px;text-decoration:none;color:#2a2238}
		.tl-rec-card:hover{border-color:#33195e;box-shadow:0 2px 10px rgba(51,25,94,.12)}
		.tl-rec-card span{font-size:13px;color:#5d5470}.tl-rec-card strong{font-size:28px;color:#33195e;line-height:1.1}.tl-rec-card em{font-style:normal;font-size:12px;color:#6b5a8e}
		.tl-rec-filter{display:flex;flex-wrap:wrap;gap:10px;align-items:center;margin:18px 0 6px}
		.tl-rec-scroll{overflow-x:auto;max-width:100%}.tl-rec-table th,.tl-rec-table td{white-space:nowrap;max-width:320px;overflow:hidden;text-overflow:ellipsis}
		</style>';
	}
);

/* Export buttons on the Form Inbox and Payments lists. */
add_action(
	'manage_posts_extra_tablenav',
	function ( $which ) {
		$screen = get_current_screen();
		if ( 'top' !== $which || ! $screen || ! in_array( $screen->post_type, array( 'tl_submission', 'tl_order' ), true ) ) {
			return;
		}
		echo '<div class="alignleft actions"><a class="button" href="' . esc_url( admin_url( 'admin.php?page=tl-records' ) ) . '">' . esc_html__( 'All records and spreadsheet export', 'tasued-lis' ) . '</a></div>';
	}
);

/* Form Inbox: filter by form. */
add_action(
	'restrict_manage_posts',
	function ( $type ) {
		if ( 'tl_submission' !== $type ) {
			return;
		}
		$cur = isset( $_GET['tl_form'] ) ? sanitize_key( wp_unslash( $_GET['tl_form'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
		echo '<select name="tl_form"><option value="">' . esc_html__( 'All forms', 'tasued-lis' ) . '</option>';
		foreach ( array_keys( tl_forms() ) as $key ) {
			echo '<option value="' . esc_attr( $key ) . '"' . selected( $cur, $key, false ) . '>' . esc_html( tl_records_form_name( $key ) ) . '</option>';
		}
		echo '</select>';
	}
);
add_action(
	'pre_get_posts',
	function ( $q ) {
		if ( is_admin() && $q->is_main_query() && 'tl_submission' === $q->get( 'post_type' ) && ! empty( $_GET['tl_form'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
			$q->set( 'meta_key', '_tl_form' );
			$q->set( 'meta_value', sanitize_key( wp_unslash( $_GET['tl_form'] ) ) ); // phpcs:ignore WordPress.Security.NonceVerification
		}
	}
);

/* ---------------------------------------------------------------------
 * Personal data requests (Tools → Export / Erase Personal Data)
 * ------------------------------------------------------------------- */

function tl_records_by_email( $email ) {
	$found = array();
	foreach ( get_posts( array( 'post_type' => 'tl_submission', 'post_status' => 'any', 'numberposts' => -1 ) ) as $p ) {
		$data = (array) get_post_meta( $p->ID, '_tl_form_data', true );
		if ( isset( $data['email'] ) && 0 === strcasecmp( $data['email'], $email ) ) {
			$found[] = $p;
		}
	}
	foreach ( get_posts( array( 'post_type' => 'tl_order', 'post_status' => 'any', 'numberposts' => -1, 'meta_key' => '_tl_email', 'meta_value' => $email ) ) as $p ) { // phpcs:ignore WordPress.DB.SlowDBQuery
		$found[] = $p;
	}
	return $found;
}

add_filter(
	'wp_privacy_personal_data_exporters',
	function ( $exporters ) {
		$exporters['tasued-lis'] = array(
			'exporter_friendly_name' => __( 'TASUED LIS forms and payments', 'tasued-lis' ),
			'callback'               => function ( $email ) {
				$items = array();
				foreach ( tl_records_by_email( $email ) as $p ) {
					$data = array( array( 'name' => __( 'Date', 'tasued-lis' ), 'value' => get_the_date( 'Y-m-d H:i', $p ) ) );
					if ( 'tl_submission' === $p->post_type ) {
						foreach ( (array) get_post_meta( $p->ID, '_tl_form_data', true ) as $k => $v ) {
							$data[] = array( 'name' => $k, 'value' => is_array( $v ) ? implode( ', ', $v ) : (string) $v );
						}
					} else {
						foreach ( array( 'email', 'phone', 'amount', 'status', 'reference', 'use', 'message' ) as $k ) {
							$data[] = array( 'name' => $k, 'value' => (string) get_post_meta( $p->ID, '_tl_' . $k, true ) );
						}
					}
					$items[] = array( 'group_id' => 'tasued-lis', 'group_label' => __( 'TASUED LIS records', 'tasued-lis' ), 'item_id' => 'tl-' . $p->ID, 'data' => $data );
				}
				return array( 'data' => $items, 'done' => true );
			},
		);
		return $exporters;
	}
);

add_filter(
	'wp_privacy_personal_data_erasers',
	function ( $erasers ) {
		$erasers['tasued-lis'] = array(
			'eraser_friendly_name' => __( 'TASUED LIS forms and payments', 'tasued-lis' ),
			'callback'             => function ( $email ) {
				$removed  = false;
				$retained = false;
				$messages = array();
				foreach ( tl_records_by_email( $email ) as $p ) {
					if ( 'tl_order' === $p->post_type && 'paid' === get_post_meta( $p->ID, '_tl_status', true ) ) {
						// Paid records are financial records: keep the amount and reference, remove the contact details.
						foreach ( array( 'email', 'phone', 'message' ) as $k ) {
							delete_post_meta( $p->ID, '_tl_' . $k );
						}
						wp_update_post( array( 'ID' => $p->ID, 'post_title' => __( '[removed on request]', 'tasued-lis' ) ) );
						$retained   = true;
						$messages[] = __( 'Paid purchases and donations were kept as financial records, with name and contact details removed.', 'tasued-lis' );
					} else {
						wp_delete_post( $p->ID, true );
					}
					$removed = true;
				}
				return array( 'items_removed' => $removed, 'items_retained' => $retained, 'messages' => array_unique( $messages ), 'done' => true );
			},
		);
		return $erasers;
	}
);
