<?php
/**
 * Paid downloads (e.g. the Indigenous Knowledge Project full collection).
 * Buyers pay with Paystack (card, bank transfer, USSD), then receive a private,
 * time-limited download link on screen and by email. Paid files live in a private
 * folder and are only ever sent through PHP after the payment is verified.
 *
 * @package TASUED_LIS
 */

defined( 'ABSPATH' ) || exit;

const TL_DL_DAYS = 14;  // Download link lifetime.
const TL_DL_MAX  = 5;   // Downloads allowed per purchase.

/* ---------------------------------------------------------------------
 * Private folder and file protection
 * ------------------------------------------------------------------- */

function tl_protected_dir() {
	$up  = wp_upload_dir();
	$dir = trailingslashit( $up['basedir'] ) . 'tl-protected/';
	if ( ! is_dir( $dir ) ) {
		wp_mkdir_p( $dir );
	}
	if ( ! file_exists( $dir . '.htaccess' ) ) {
		file_put_contents( $dir . '.htaccess', "Require all denied\nDeny from all\n" ); // phpcs:ignore WordPress.WP.AlternativeFunctions
		file_put_contents( $dir . 'index.php', "<?php\n// Silence.\n" ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	}
	return $dir;
}

/**
 * Moves a paid file into the private folder when a project is saved.
 */
function tl_protect_attachment( $att_id ) {
	$att_id = (int) $att_id;
	$path   = $att_id ? get_attached_file( $att_id ) : '';
	if ( ! $path || ! file_exists( $path ) || get_post_meta( $att_id, '_tl_protected', true ) ) {
		return;
	}
	$dest = tl_protected_dir() . wp_unique_filename( tl_protected_dir(), basename( $path ) );
	if ( @rename( $path, $dest ) ) { // phpcs:ignore WordPress.PHP.NoSilencedErrors
		update_attached_file( $att_id, $dest );
		update_post_meta( $att_id, '_tl_protected', 1 );
	}
}
add_action(
	'save_post_tl_project',
	function ( $post_id ) {
		if ( tl_meta( 'sale_file', $post_id ) ) {
			tl_protect_attachment( tl_meta( 'sale_file', $post_id ) );
		}
	},
	20
);

function tl_unprotect_attachment( $att_id ) {
	$att_id = (int) $att_id;
	$path   = $att_id ? get_attached_file( $att_id ) : '';
	if ( ! $path || ! get_post_meta( $att_id, '_tl_protected', true ) || ! file_exists( $path ) ) {
		return;
	}
	$up   = wp_upload_dir();
	$dest = trailingslashit( $up['path'] ) . wp_unique_filename( $up['path'], basename( $path ) );
	if ( @rename( $path, $dest ) ) { // phpcs:ignore WordPress.PHP.NoSilencedErrors
		update_attached_file( $att_id, $dest );
		delete_post_meta( $att_id, '_tl_protected' );
	}
}

/** Protected files never show a public address. */
add_filter(
	'wp_get_attachment_url',
	function ( $url, $id ) {
		return get_post_meta( $id, '_tl_protected', true ) ? '' : $url;
	},
	10,
	2
);

/* ---------------------------------------------------------------------
 * Orders (Purchases)
 * ------------------------------------------------------------------- */

add_action(
	'init',
	function () {
		register_post_type(
			'tl_order',
			array(
				'labels'          => array( 'name' => __( 'Purchases and donations', 'tasued-lis' ), 'singular_name' => __( 'Payment', 'tasued-lis' ), 'menu_name' => __( 'Payments', 'tasued-lis' ), 'not_found' => __( 'No purchases yet.', 'tasued-lis' ) ),
				'public'          => false,
				'show_ui'         => true,
				'show_in_menu'    => true,
				'menu_icon'       => 'dashicons-money-alt',
				'menu_position'   => 27,
				'capability_type' => 'post',
				'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
				'map_meta_cap'    => true,
				'supports'        => array( 'title' ),
			)
		);
	}
);

add_filter(
	'manage_tl_order_posts_columns',
	function ( $c ) {
		return array( 'cb' => $c['cb'], 'title' => __( 'Buyer', 'tasued-lis' ), 'tl_item' => __( 'Item', 'tasued-lis' ), 'tl_amount' => __( 'Amount', 'tasued-lis' ), 'tl_status' => __( 'Status', 'tasued-lis' ), 'tl_dl' => __( 'Downloads', 'tasued-lis' ), 'date' => $c['date'] );
	}
);
add_action(
	'manage_tl_order_posts_custom_column',
	function ( $col, $id ) {
		switch ( $col ) {
			case 'tl_item':
				echo 'donation' === get_post_meta( $id, '_tl_kind', true ) ? esc_html__( 'Donation:', 'tasued-lis' ) . ' ' . esc_html( get_post_meta( $id, '_tl_use', true ) ) : esc_html( get_the_title( (int) get_post_meta( $id, '_tl_item', true ) ) );
				break;
			case 'tl_amount':
				echo esc_html( '₦' . number_format( (float) get_post_meta( $id, '_tl_amount', true ) ) );
				break;
			case 'tl_status':
				$st = get_post_meta( $id, '_tl_status', true );
				echo '<strong style="color:' . ( 'paid' === $st ? '#157a4a' : '#8a5d00' ) . '">' . esc_html( ucfirst( $st ) ) . '</strong>' . ( 'demo' === get_post_meta( $id, '_tl_gateway', true ) ? ' <span class="tl-sample-pill">' . esc_html__( 'Demo', 'tasued-lis' ) . '</span>' : '' );
				break;
			case 'tl_dl':
				echo (int) get_post_meta( $id, '_tl_downloads', true ) . ' / ' . (int) TL_DL_MAX;
				break;
		}
	},
	10,
	2
);
add_action(
	'add_meta_boxes_tl_order',
	function () {
		add_meta_box(
			'tl_order_box',
			__( 'Purchase details', 'tasued-lis' ),
			function ( $post ) {
				$rows = array( 'email' => __( 'Email', 'tasued-lis' ), 'phone' => __( 'Phone', 'tasued-lis' ), 'amount' => __( 'Amount (₦)', 'tasued-lis' ), 'status' => __( 'Status', 'tasued-lis' ), 'gateway' => __( 'Paid with', 'tasued-lis' ), 'reference' => __( 'Payment reference', 'tasued-lis' ), 'paid_at' => __( 'Paid on', 'tasued-lis' ), 'downloads' => __( 'Downloads used', 'tasued-lis' ) );
				echo '<table class="widefat striped"><tbody><tr><th style="width:28%">' . esc_html__( 'Item', 'tasued-lis' ) . '</th><td>' . esc_html( get_the_title( (int) get_post_meta( $post->ID, '_tl_item', true ) ) ) . '</td></tr>';
				foreach ( $rows as $k => $label ) {
					echo '<tr><th>' . esc_html( $label ) . '</th><td>' . esc_html( (string) get_post_meta( $post->ID, '_tl_' . $k, true ) ) . '</td></tr>';
				}
				echo '</tbody></table>';
				if ( 'paid' === get_post_meta( $post->ID, '_tl_status', true ) ) {
					echo '<p>' . esc_html__( 'Download link (share with the buyer if their email did not arrive):', 'tasued-lis' ) . '<br><code>' . esc_html( tl_order_link( $post->ID ) ) . '</code></p>';
				}
			},
			'tl_order',
			'normal',
			'high'
		);
	}
);

function tl_order_link( $order_id ) {
	return add_query_arg( 'tl_file', get_post_meta( $order_id, '_tl_token', true ), home_url( '/' ) );
}

function tl_order_by( $key, $value ) {
	$o = get_posts( array( 'post_type' => 'tl_order', 'post_status' => 'any', 'numberposts' => 1, 'meta_key' => '_tl_' . $key, 'meta_value' => $value ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
	return $o ? $o[0] : null;
}

/* ---------------------------------------------------------------------
 * Product helpers and the buy box
 * ------------------------------------------------------------------- */

function tl_sale_price( $item_id ) {
	return (float) preg_replace( '/[^0-9.]/', '', (string) tl_meta( 'price', $item_id ) );
}

/**
 * The file a buyer receives: a project's "full content file", or a paid research item's PDF.
 */
function tl_sale_file( $item_id ) {
	if ( 'tl_project' === get_post_type( $item_id ) ) {
		return (int) tl_meta( 'sale_file', $item_id );
	}
	return 'Paid (request and buy a copy)' === tl_meta( 'access', $item_id ) ? (int) tl_meta( 'file', $item_id ) : 0;
}

function tl_sale_ready( $item_id ) {
	$file = tl_sale_file( $item_id );
	return tl_sale_price( $item_id ) > 0 && $file && get_attached_file( $file ) && file_exists( get_attached_file( $file ) );
}

function tl_payments_live() {
	return (bool) tl_opt( 'paystack_secret' ) && '1' !== tl_opt( 'payments_demo' );
}

function tl_payments_demo() {
	return '1' === tl_opt( 'payments_demo' );
}

/**
 * Price, contents, free preview and checkout form.
 */
function tl_buy_box( $item_id ) {
	$item_id = (int) $item_id;
	if ( ! $item_id || ! tl_sale_ready( $item_id ) ) {
		return current_user_can( 'edit_posts' ) ? tl_empty( __( 'Add a price and a full content file in the project’s “Sell the full content” box to start selling.', 'tasued-lis' ) ) : '';
	}
	$name     = tl_meta( 'sale_title', $item_id ) ? tl_meta( 'sale_title', $item_id ) : get_the_title( $item_id );
	$price    = tl_sale_price( $item_id );
	$includes = tl_lines( tl_meta( 'sale_includes', $item_id ) );
	$is_research = 'tl_project' !== get_post_type( $item_id );
	if ( $is_research && ! $includes ) {
		$includes = array_filter( array( __( 'The complete text as a PDF', 'tasued-lis' ) . ( tl_meta( 'pages', $item_id ) ? ' (' . sprintf( /* translators: %s: pages */ __( '%s pages', 'tasued-lis' ), tl_meta( 'pages', $item_id ) ) . ')' : '' ), __( 'Licensed for personal study, research and teaching', 'tasued-lis' ), __( 'Download link by email, valid for 14 days', 'tasued-lis' ) ) );
	}
	$sample   = (int) tl_meta( 'sample_file', $item_id );
	$terms    = tl_meta( 'sale_licence', $item_id );
	$status   = isset( $_GET['tl_buy'] ) ? sanitize_key( wp_unslash( $_GET['tl_buy'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	$main     = tl_sale_file_info( $item_id );

	$out  = '<div class="tl-buy" id="tl-buy"><div class="tl-buy__info"><p class="tl-buy__label">' . esc_html( $is_research ? __( 'Request a full copy', 'tasued-lis' ) : __( 'Full collection', 'tasued-lis' ) ) . '</p><h3 class="tl-buy__name">' . esc_html( $name ) . '</h3>';
	$out .= $includes ? '<ul class="tl-ticks">' . implode( '', array_map( function ( $i ) { return '<li>' . tl_icon( 'check', 15 ) . '<span>' . esc_html( $i ) . '</span></li>'; }, $includes ) ) . '</ul>' : '';
	$out .= $main ? '<p class="tl-buy__file">' . tl_icon( 'file-text', 15 ) . esc_html( $main ) . '</p>' : '';
	if ( $sample && wp_get_attachment_url( $sample ) ) {
		$out .= '<a class="tl-btn tl-btn--ghost tl-btn--sm" href="' . esc_url( wp_get_attachment_url( $sample ) ) . '" download>' . tl_icon( 'download', 15 ) . esc_html__( 'Download the free preview', 'tasued-lis' ) . '</a>';
	}
	$out .= '</div><div class="tl-buy__pay"><p class="tl-buy__price"><span>' . esc_html__( 'Price', 'tasued-lis' ) . '</span>₦' . esc_html( number_format( $price ) ) . '</p>';
	if ( 'failed' === $status ) {
		$out .= '<div class="tl-form-error" role="alert">' . tl_icon( 'info', 18 ) . '<p>' . esc_html__( 'The payment was not completed. No money has been taken. Please try again.', 'tasued-lis' ) . '</p></div>';
	} elseif ( 'error' === $status ) {
		$out .= '<div class="tl-form-error" role="alert">' . tl_icon( 'info', 18 ) . '<p>' . esc_html__( 'Please enter your name and a valid email, and accept the terms.', 'tasued-lis' ) . '</p></div>';
	}
	if ( ! tl_payments_live() && ! tl_payments_demo() ) {
		return $out . '<p class="tl-note">' . esc_html__( 'Online payment is being set up. To buy the collection now, please contact the department.', 'tasued-lis' ) . '</p>' . tl_btn( tl_page_url( 'contact' ), __( 'Contact the department', 'tasued-lis' ), 'primary', 'mail' ) . '</div></div>';
	}
	$back = get_permalink() ? get_permalink() : home_url( '/' );
	$out .= '<form class="tl-form tl-buy__form" method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '"><input type="hidden" name="action" value="tl_buy"><input type="hidden" name="item" value="' . esc_attr( $item_id ) . '"><input type="hidden" name="back" value="' . esc_url( $back ) . '">' . wp_nonce_field( 'tl_buy_' . $item_id, 'tl_buy_nonce', false, false );
	$out .= '<div class="tl-field"><label for="tl-buy-name">' . esc_html__( 'Full name', 'tasued-lis' ) . ' <span class="tl-req">*</span></label><input id="tl-buy-name" type="text" name="name" required autocomplete="name"></div>';
	$out .= '<div class="tl-field"><label for="tl-buy-email">' . esc_html__( 'Email (your download link is sent here)', 'tasued-lis' ) . ' <span class="tl-req">*</span></label><input id="tl-buy-email" type="email" name="email" required autocomplete="email"></div>';
	$out .= '<div class="tl-field"><label for="tl-buy-phone">' . esc_html__( 'Phone (optional)', 'tasued-lis' ) . '</label><input id="tl-buy-phone" type="tel" name="phone" autocomplete="tel"></div>';
	$out .= '<div class="tl-field"><label for="tl-buy-use">' . esc_html__( 'Intended use', 'tasued-lis' ) . '</label><select id="tl-buy-use" name="use"><option>' . esc_html__( 'Personal study', 'tasued-lis' ) . '</option><option>' . esc_html__( 'Academic research', 'tasued-lis' ) . '</option><option>' . esc_html__( 'Teaching', 'tasued-lis' ) . '</option><option>' . esc_html__( 'Library or archive collection', 'tasued-lis' ) . '</option><option>' . esc_html__( 'Other', 'tasued-lis' ) . '</option></select></div>';
	$out .= $terms ? '<details class="tl-buy__terms"><summary>' . esc_html__( 'Terms of use', 'tasued-lis' ) . '</summary><div>' . wp_kses_post( wpautop( $terms ) ) . '</div></details>' : '';
	$out .= '<label class="tl-check"><input type="checkbox" name="agree" value="1" required><span>' . esc_html__( 'I agree to the terms of use and will not redistribute the material.', 'tasued-lis' ) . '</span></label>';
	/* translators: %s: price */
	$out .= '<button class="tl-btn tl-btn--gold tl-buy__btn" type="submit">' . esc_html( sprintf( __( 'Pay ₦%s and download', 'tasued-lis' ), number_format( $price ) ) ) . tl_icon( 'lock', 16 ) . '</button>';
	$out .= tl_payments_demo() ? '<p class="tl-buy__secure tl-buy__secure--demo">' . tl_icon( 'info', 14 ) . esc_html__( 'Demo checkout: no money is taken. The download link is created straight away.', 'tasued-lis' ) . '</p>' : '<p class="tl-buy__secure">' . tl_icon( 'lock', 14 ) . esc_html__( 'Secure payment by Paystack: card, bank transfer or USSD. Your link arrives by email.', 'tasued-lis' ) . '</p>';
	return $out . '</form></div></div>';
}

function tl_sale_file_info( $item_id ) {
	$path = get_attached_file( tl_sale_file( $item_id ) );
	return $path && file_exists( $path ) ? strtoupper( pathinfo( $path, PATHINFO_EXTENSION ) ) . ' · ' . size_format( filesize( $path ), 1 ) : '';
}

/* ---------------------------------------------------------------------
 * Checkout, verification, webhook and download
 * ------------------------------------------------------------------- */

function tl_handle_buy() {
	$item = isset( $_POST['item'] ) ? absint( $_POST['item'] ) : 0;
	$back = isset( $_POST['back'] ) ? wp_validate_redirect( esc_url_raw( wp_unslash( $_POST['back'] ) ), home_url( '/' ) ) : home_url( '/' );
	if ( ! $item || ! isset( $_POST['tl_buy_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['tl_buy_nonce'] ) ), 'tl_buy_' . $item ) || ! tl_sale_ready( $item ) ) {
		wp_safe_redirect( add_query_arg( 'tl_buy', 'error', $back ) . '#tl-buy' );
		exit;
	}
	$name  = isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '';
	$email = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	if ( ! $name || ! is_email( $email ) || empty( $_POST['agree'] ) ) {
		wp_safe_redirect( add_query_arg( 'tl_buy', 'error', $back ) . '#tl-buy' );
		exit;
	}
	$price = tl_sale_price( $item );
	$ref   = 'TLIS-' . strtoupper( wp_generate_password( 10, false ) );
	$order = wp_insert_post( array( 'post_type' => 'tl_order', 'post_status' => 'private', 'post_title' => $name . ' <' . $email . '>' ) );
	foreach ( array( 'item' => $item, 'email' => $email, 'phone' => isset( $_POST['phone'] ) ? sanitize_text_field( wp_unslash( $_POST['phone'] ) ) : '', 'use' => isset( $_POST['use'] ) ? sanitize_text_field( wp_unslash( $_POST['use'] ) ) : '', 'amount' => $price, 'status' => 'pending', 'reference' => $ref, 'token' => wp_generate_password( 32, false ), 'downloads' => 0, 'back' => $back ) as $k => $v ) {
		update_post_meta( $order, '_tl_' . $k, $v );
	}

	if ( tl_payments_demo() ) {
		tl_order_paid( $order, 'demo' );
		wp_safe_redirect( add_query_arg( 'tl_thanks', get_post_meta( $order, '_tl_token', true ), home_url( '/' ) ) );
		exit;
	}
	if ( ! tl_payments_live() ) {
		wp_safe_redirect( add_query_arg( 'tl_buy', 'failed', $back ) . '#tl-buy' );
		exit;
	}
	$res = wp_remote_post(
		'https://api.paystack.co/transaction/initialize',
		array(
			'timeout' => 20,
			'headers' => array( 'Authorization' => 'Bearer ' . tl_opt( 'paystack_secret' ), 'Content-Type' => 'application/json' ),
			'body'    => wp_json_encode(
				array(
					'email'        => $email,
					'amount'       => (int) round( $price * 100 ),
					'currency'     => 'NGN',
					'reference'    => $ref,
					'callback_url' => add_query_arg( 'tl_pay', 'callback', home_url( '/' ) ),
					'metadata'     => array( 'order_id' => $order, 'item' => get_the_title( $item ), 'buyer' => $name ),
				)
			),
		)
	);
	$body = is_wp_error( $res ) ? null : json_decode( wp_remote_retrieve_body( $res ), true );
	if ( empty( $body['status'] ) || empty( $body['data']['authorization_url'] ) ) {
		update_post_meta( $order, '_tl_status', 'failed' );
		wp_safe_redirect( add_query_arg( 'tl_buy', 'failed', $back ) . '#tl-buy' );
		exit;
	}
	wp_redirect( esc_url_raw( $body['data']['authorization_url'] ) ); // phpcs:ignore WordPress.Security.SafeRedirect
	exit;
}
add_action( 'admin_post_tl_buy', 'tl_handle_buy' );
add_action( 'admin_post_nopriv_tl_buy', 'tl_handle_buy' );

/**
 * Asks Paystack whether a reference was paid in full.
 */
function tl_paystack_verify( $ref, $order ) {
	$res  = wp_remote_get( 'https://api.paystack.co/transaction/verify/' . rawurlencode( $ref ), array( 'timeout' => 20, 'headers' => array( 'Authorization' => 'Bearer ' . tl_opt( 'paystack_secret' ) ) ) );
	$body = is_wp_error( $res ) ? null : json_decode( wp_remote_retrieve_body( $res ), true );
	return ! empty( $body['data']['status'] ) && 'success' === $body['data']['status'] && (int) $body['data']['amount'] >= (int) round( (float) get_post_meta( $order, '_tl_amount', true ) * 100 ) && 'NGN' === $body['data']['currency'];
}

function tl_order_paid( $order, $gateway = 'paystack' ) {
	if ( 'paid' === get_post_meta( $order, '_tl_status', true ) ) {
		return;
	}
	update_post_meta( $order, '_tl_status', 'paid' );
	update_post_meta( $order, '_tl_gateway', $gateway );
	update_post_meta( $order, '_tl_paid_at', current_time( 'mysql' ) );
	$item  = (int) get_post_meta( $order, '_tl_item', true );
	$email = get_post_meta( $order, '_tl_email', true );
	if ( 'donation' === get_post_meta( $order, '_tl_kind', true ) ) {
		$amount = number_format( (float) get_post_meta( $order, '_tl_amount', true ) );
		/* translators: 1: amount 2: purpose 3: department */
		wp_mail( $email, '[' . tl_opt( 'short_name' ) . '] ' . __( 'Thank you for your gift', 'tasued-lis' ), sprintf( __( "Thank you for your gift of ₦%1\$s towards %2\$s.\n\nYour support helps our students and projects. This email is your receipt; your payment reference is %4\$s.\n\n%3\$s", 'tasued-lis' ), $amount, get_post_meta( $order, '_tl_use', true ), tl_opt( 'department' ) . ', ' . tl_opt( 'university' ), get_post_meta( $order, '_tl_reference', true ) ) );
		/* translators: 1: amount 2: donor 3: purpose */
		wp_mail( tl_opt( 'email' ), '[' . tl_opt( 'short_name' ) . '] ' . __( 'New donation', 'tasued-lis' ), sprintf( __( "₦%1\$s from %2\$s for %3\$s.\n\n", 'tasued-lis' ), $amount, get_the_title( $order ), get_post_meta( $order, '_tl_use', true ) ) . admin_url( 'edit.php?post_type=tl_order' ) );
		return;
	}
	$name  = tl_meta( 'sale_title', $item ) ? tl_meta( 'sale_title', $item ) : get_the_title( $item );
	/* translators: 1: product 2: link 3: days 4: downloads 5: department */
	$msg = sprintf( __( "Thank you for your purchase of \"%1\$s\".\n\nDownload it here:\n%2\$s\n\nThe link works for %3\$d days and up to %4\$d downloads. Please respect the terms of use: the material is shared with the permission of its community.\n\n%5\$s", 'tasued-lis' ), $name, tl_order_link( $order ), TL_DL_DAYS, TL_DL_MAX, tl_opt( 'department' ) . ', ' . tl_opt( 'university' ) );
	wp_mail( $email, '[' . tl_opt( 'short_name' ) . '] ' . __( 'Your download', 'tasued-lis' ) . ': ' . $name, $msg );
	/* translators: 1: product 2: buyer 3: amount */
	wp_mail( tl_opt( 'email' ), '[' . tl_opt( 'short_name' ) . '] ' . __( 'New purchase', 'tasued-lis' ), sprintf( __( "%1\$s was bought by %2\$s for ₦%3\$s.\n\n", 'tasued-lis' ), $name, get_the_title( $order ), number_format( (float) get_post_meta( $order, '_tl_amount', true ) ) ) . admin_url( 'edit.php?post_type=tl_order' ) );
}

add_action(
	'template_redirect',
	function () {
		// Paystack returns the buyer here.
		if ( isset( $_GET['tl_pay'] ) && 'callback' === $_GET['tl_pay'] ) { // phpcs:ignore WordPress.Security.NonceVerification
			$ref   = isset( $_GET['reference'] ) ? sanitize_text_field( wp_unslash( $_GET['reference'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
			$order = $ref ? tl_order_by( 'reference', $ref ) : null;
			if ( $order && tl_paystack_verify( $ref, $order->ID ) ) {
				tl_order_paid( $order->ID );
				wp_safe_redirect( add_query_arg( 'tl_thanks', get_post_meta( $order->ID, '_tl_token', true ), home_url( '/' ) ) );
				exit;
			}
			$back = $order ? get_post_meta( $order->ID, '_tl_back', true ) : home_url( '/' );
			wp_safe_redirect( add_query_arg( 'tl_buy', 'failed', $back ) . '#tl-buy' );
			exit;
		}
		// Paystack webhook (backup confirmation if the buyer closes the page).
		if ( isset( $_GET['tl_pay'] ) && 'webhook' === $_GET['tl_pay'] ) { // phpcs:ignore WordPress.Security.NonceVerification
			$raw = file_get_contents( 'php://input' ); // phpcs:ignore WordPress.WP.AlternativeFunctions
			$sig = isset( $_SERVER['HTTP_X_PAYSTACK_SIGNATURE'] ) ? sanitize_text_field( wp_unslash( $_SERVER['HTTP_X_PAYSTACK_SIGNATURE'] ) ) : '';
			if ( tl_opt( 'paystack_secret' ) && $sig && hash_equals( hash_hmac( 'sha512', $raw, tl_opt( 'paystack_secret' ) ), $sig ) ) {
				$e = json_decode( $raw, true );
				if ( isset( $e['event'], $e['data']['reference'] ) && 'charge.success' === $e['event'] ) {
					$order = tl_order_by( 'reference', sanitize_text_field( $e['data']['reference'] ) );
					if ( $order && tl_paystack_verify( get_post_meta( $order->ID, '_tl_reference', true ), $order->ID ) ) {
						tl_order_paid( $order->ID );
					}
				}
			}
			status_header( 200 );
			exit;
		}
		// Thank-you page.
		if ( ! empty( $_GET['tl_thanks'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
			$order = tl_order_by( 'token', sanitize_text_field( wp_unslash( $_GET['tl_thanks'] ) ) ); // phpcs:ignore WordPress.Security.NonceVerification
			if ( ! $order || 'paid' !== get_post_meta( $order->ID, '_tl_status', true ) ) {
				return;
			}
			$item = (int) get_post_meta( $order->ID, '_tl_item', true );
			if ( 'donation' === get_post_meta( $order->ID, '_tl_kind', true ) ) {
				add_action( 'wp_head', function () { echo '<meta name="robots" content="noindex, nofollow">' . "\n"; }, 1 );
				status_header( 200 );
				get_header();
				echo tl_page_hero( array( 'title' => esc_html__( 'Thank you for your gift', 'tasued-lis' ), 'lead' => sprintf( /* translators: 1: amount 2: purpose */ __( '₦%1$s towards %2$s', 'tasued-lis' ), number_format( (float) get_post_meta( $order->ID, '_tl_amount', true ) ), get_post_meta( $order->ID, '_tl_use', true ) ), 'crumbs' => false ) ); // phpcs:ignore WordPress.Security.EscapeOutput
				echo '<div class="tl-container tl-container--narrow tl-section"><div class="tl-form-done">' . tl_icon( 'heart', 28 ) . '<p>' . esc_html( sprintf( /* translators: %s: email */ __( 'Your gift has been received. A receipt has been sent to %s. Thank you for supporting our students and projects.', 'tasued-lis' ), get_post_meta( $order->ID, '_tl_email', true ) ) ) . '</p></div>' . ( 'demo' === get_post_meta( $order->ID, '_tl_gateway', true ) ? '<p class="tl-note">' . esc_html__( 'This was a demo checkout: no money was taken.', 'tasued-lis' ) . '</p>' : '' ) . '<p class="tl-actions">' . tl_btn( home_url( '/' ), __( 'Back to the home page', 'tasued-lis' ), 'ghost', 'arrow-left' ) . '</p></div>'; // phpcs:ignore WordPress.Security.EscapeOutput
				get_footer();
				exit;
			}
			$name = tl_meta( 'sale_title', $item ) ? tl_meta( 'sale_title', $item ) : get_the_title( $item );
			add_filter( 'pre_get_document_title', function () { return __( 'Thank you for your purchase', 'tasued-lis' ) . ' | ' . tl_opt( 'short_name' ); } );
			add_action( 'wp_head', function () { echo '<meta name="robots" content="noindex, nofollow">' . "\n"; }, 1 );
			status_header( 200 );
			get_header();
			echo tl_page_hero( array( 'title' => esc_html__( 'Thank you for your purchase', 'tasued-lis' ), 'lead' => $name, 'crumbs' => false ) ); // phpcs:ignore WordPress.Security.EscapeOutput
			echo '<div class="tl-container tl-container--narrow tl-section"><div class="tl-form-done">' . tl_icon( 'check-circle', 28 ) . '<p>' . esc_html( sprintf( /* translators: 1: email 2: days 3: downloads */ __( 'Your payment is confirmed. We have also emailed the link to %1$s. It works for %2$d days and up to %3$d downloads.', 'tasued-lis' ), get_post_meta( $order->ID, '_tl_email', true ), TL_DL_DAYS, TL_DL_MAX ) ) . '</p></div><p class="tl-actions">' . tl_btn( tl_order_link( $order->ID ), __( 'Download now', 'tasued-lis' ), 'gold', 'download' ) . tl_btn( get_permalink( $item ), __( 'Back', 'tasued-lis' ), 'ghost', 'arrow-left' ) . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput
			echo 'demo' === get_post_meta( $order->ID, '_tl_gateway', true ) ? '<p class="tl-note">' . esc_html__( 'This was a demo checkout: no money was taken.', 'tasued-lis' ) . '</p>' : '';
			echo '</div>';
			get_footer();
			exit;
		}
		// Download.
		if ( ! empty( $_GET['tl_file'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
			$order = tl_order_by( 'token', sanitize_text_field( wp_unslash( $_GET['tl_file'] ) ) ); // phpcs:ignore WordPress.Security.NonceVerification
			$ok    = $order && 'paid' === get_post_meta( $order->ID, '_tl_status', true );
			$used  = $order ? (int) get_post_meta( $order->ID, '_tl_downloads', true ) : 0;
			$fresh = $order && strtotime( (string) get_post_meta( $order->ID, '_tl_paid_at', true ) ) > current_time( 'timestamp' ) - TL_DL_DAYS * DAY_IN_SECONDS;
			if ( ! $ok || ! $fresh || $used >= TL_DL_MAX ) {
				wp_die( esc_html__( 'This download link has expired or has been used the maximum number of times. Please contact the department with your payment reference.', 'tasued-lis' ), esc_html__( 'Download unavailable', 'tasued-lis' ), array( 'response' => 403, 'link_url' => esc_url( tl_page_url( 'contact' ) ), 'link_text' => esc_html__( 'Contact the department', 'tasued-lis' ) ) );
			}
			$path = get_attached_file( tl_sale_file( (int) get_post_meta( $order->ID, '_tl_item', true ) ) );
			if ( ! $path || ! file_exists( $path ) ) {
				wp_die( esc_html__( 'The file is temporarily unavailable. Please contact the department.', 'tasued-lis' ) );
			}
			update_post_meta( $order->ID, '_tl_downloads', $used + 1 );
			nocache_headers();
			header( 'Content-Type: ' . ( wp_check_filetype( $path )['type'] ? wp_check_filetype( $path )['type'] : 'application/octet-stream' ) );
			header( 'Content-Disposition: attachment; filename="' . basename( $path ) . '"' );
			header( 'Content-Length: ' . filesize( $path ) );
			header( 'X-Robots-Tag: noindex' );
			readfile( $path ); // phpcs:ignore WordPress.WP.AlternativeFunctions
			exit;
		}
	},
	2
);

/* ---------------------------------------------------------------------
 * Donations
 * ------------------------------------------------------------------- */

function tl_donation_purposes() {
	return array( __( 'Where it is needed most', 'tasued-lis' ), __( 'Student prizes and scholarships', 'tasued-lis' ), __( 'Digital library laboratory equipment', 'tasued-lis' ), __( 'Indigenous Knowledge Project', 'tasued-lis' ), __( 'Books for the departmental library', 'tasued-lis' ), __( 'SIWES and outreach support', 'tasued-lis' ) );
}

function tl_donate_html( $amounts = array( 5000, 10000, 25000, 50000 ) ) {
	$status = isset( $_GET['tl_buy'] ) ? sanitize_key( wp_unslash( $_GET['tl_buy'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	$out    = '<div class="tl-donate" id="tl-donate"><div class="tl-donate__pay">';
	if ( 'failed' === $status || 'error' === $status ) {
		$out .= '<div class="tl-form-error" role="alert">' . tl_icon( 'info', 18 ) . '<p>' . esc_html__( 'The gift was not completed. Please check the amount and your details and try again. No money has been taken.', 'tasued-lis' ) . '</p></div>';
	}
	if ( ! tl_payments_live() && ! tl_payments_demo() ) {
		$out .= '<p class="tl-note">' . esc_html__( 'Online giving is being set up. Please use a bank transfer or contact the department.', 'tasued-lis' ) . '</p>';
	} else {
		$out .= '<form class="tl-form" method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '"><input type="hidden" name="action" value="tl_donate"><input type="hidden" name="back" value="' . esc_url( get_permalink() ? get_permalink() : home_url( '/' ) ) . '">' . wp_nonce_field( 'tl_donate', 'tl_donate_nonce', false, false );
		$out .= '<fieldset class="tl-donate__amounts"><legend>' . esc_html__( 'Choose an amount', 'tasued-lis' ) . '</legend><div>';
		foreach ( $amounts as $i => $a ) {
			$out .= '<label class="tl-amount"><input type="radio" name="amount" value="' . (int) $a . '"' . ( 1 === $i ? ' checked' : '' ) . '><span>₦' . esc_html( number_format( $a ) ) . '</span></label>';
		}
		$out .= '<label class="tl-amount tl-amount--other"><input type="radio" name="amount" value="other"><span>' . esc_html__( 'Other', 'tasued-lis' ) . '</span></label></div>';
		$out .= '<div class="tl-field tl-donate__other"><label for="tl-don-other">' . esc_html__( 'Other amount (₦)', 'tasued-lis' ) . '</label><input id="tl-don-other" type="number" name="other" min="500" step="100" inputmode="numeric" placeholder="e.g. 15000"></div></fieldset>';
		$out .= '<div class="tl-field"><label for="tl-don-use">' . esc_html__( 'What would you like to support?', 'tasued-lis' ) . '</label><select id="tl-don-use" name="use">';
		foreach ( tl_donation_purposes() as $p ) {
			$out .= '<option>' . esc_html( $p ) . '</option>';
		}
		$out .= '</select></div><div class="tl-form__grid"><div class="tl-field"><label for="tl-don-name">' . esc_html__( 'Full name', 'tasued-lis' ) . ' <span class="tl-req">*</span></label><input id="tl-don-name" type="text" name="name" required autocomplete="name"></div><div class="tl-field"><label for="tl-don-email">' . esc_html__( 'Email (for your receipt)', 'tasued-lis' ) . ' <span class="tl-req">*</span></label><input id="tl-don-email" type="email" name="email" required autocomplete="email"></div></div>';
		$out .= '<div class="tl-field"><label for="tl-don-msg">' . esc_html__( 'Message (optional)', 'tasued-lis' ) . '</label><textarea id="tl-don-msg" name="message" rows="2"></textarea></div>';
		$out .= '<label class="tl-check"><input type="checkbox" name="anonymous" value="1"><span>' . esc_html__( 'Keep my gift anonymous in any public thank-you list', 'tasued-lis' ) . '</span></label>';
		$out .= '<button class="tl-btn tl-btn--gold tl-buy__btn" type="submit">' . esc_html__( 'Give now', 'tasued-lis' ) . tl_icon( 'heart', 16 ) . '</button>';
		$out .= tl_payments_demo() ? '<p class="tl-buy__secure tl-buy__secure--demo">' . tl_icon( 'info', 14 ) . esc_html__( 'Demo checkout: no money is taken.', 'tasued-lis' ) . '</p>' : '<p class="tl-buy__secure">' . tl_icon( 'lock', 14 ) . esc_html__( 'Secure payment by Paystack: card, bank transfer or USSD. A receipt is emailed to you.', 'tasued-lis' ) . '</p>';
		$out .= '</form>';
	}
	$out .= '</div><div class="tl-donate__other-ways"><h3 class="tl-h3">' . esc_html__( 'Other ways to give', 'tasued-lis' ) . '</h3>';
	if ( tl_opt( 'bank_account_no' ) ) {
		$out .= '<div class="tl-bank"><p class="tl-facts__title">' . esc_html__( 'Bank transfer', 'tasued-lis' ) . '</p><dl><div><dt>' . esc_html__( 'Bank', 'tasued-lis' ) . '</dt><dd>' . esc_html( tl_opt( 'bank_name' ) ) . '</dd></div><div><dt>' . esc_html__( 'Account name', 'tasued-lis' ) . '</dt><dd>' . esc_html( tl_opt( 'bank_account_name' ) ) . '</dd></div><div><dt>' . esc_html__( 'Account number', 'tasued-lis' ) . '</dt><dd><strong>' . esc_html( tl_opt( 'bank_account_no' ) ) . '</strong> <button type="button" class="tl-iconbtn" data-copy="' . esc_attr( tl_opt( 'bank_account_no' ) ) . '" aria-label="' . esc_attr__( 'Copy account number', 'tasued-lis' ) . '">' . tl_icon( 'link', 15 ) . '</button></dd></div></dl><p>' . esc_html__( 'Please email the department after your transfer so we can thank you and send a receipt.', 'tasued-lis' ) . '</p></div>';
	} elseif ( current_user_can( 'edit_theme_options' ) ) {
		$out .= '<p class="tl-editor-note" style="display:flex">' . esc_html__( 'Add the official bank details under Appearance → Department Profile → Payments to show them here.', 'tasued-lis' ) . '</p>';
	}
	$out .= '<ul class="tl-ticks"><li>' . tl_icon( 'book', 15 ) . '<span>' . esc_html__( 'Donate books, computers or scanners', 'tasued-lis' ) . '</span></li><li>' . tl_icon( 'briefcase', 15 ) . '<span>' . esc_html__( 'Host SIWES students at your organisation', 'tasued-lis' ) . '</span></li><li>' . tl_icon( 'mic', 15 ) . '<span>' . esc_html__( 'Give a guest lecture or mentor a student', 'tasued-lis' ) . '</span></li></ul>' . tl_btn( tl_page_url( 'contact' ), __( 'Tell us how you would like to help', 'tasued-lis' ), 'ghost', 'mail' );
	return $out . '</div></div>';
}

function tl_handle_donate() {
	$back = isset( $_POST['back'] ) ? wp_validate_redirect( esc_url_raw( wp_unslash( $_POST['back'] ) ), home_url( '/' ) ) : home_url( '/' );
	$fail = function () use ( $back ) {
		wp_safe_redirect( add_query_arg( 'tl_buy', 'error', $back ) . '#tl-donate' );
		exit;
	};
	if ( ! isset( $_POST['tl_donate_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['tl_donate_nonce'] ) ), 'tl_donate' ) ) {
		$fail();
	}
	$amount = isset( $_POST['amount'] ) && 'other' !== $_POST['amount'] ? absint( $_POST['amount'] ) : ( isset( $_POST['other'] ) ? absint( $_POST['other'] ) : 0 );
	$name   = isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '';
	$email  = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	$use    = isset( $_POST['use'] ) ? sanitize_text_field( wp_unslash( $_POST['use'] ) ) : '';
	if ( $amount < 500 || ! $name || ! is_email( $email ) || ! in_array( $use, tl_donation_purposes(), true ) ) {
		$fail();
	}
	$ref   = 'TLGIFT-' . strtoupper( wp_generate_password( 10, false ) );
	$order = wp_insert_post( array( 'post_type' => 'tl_order', 'post_status' => 'private', 'post_title' => $name . ' <' . $email . '>' ) );
	foreach ( array( 'kind' => 'donation', 'item' => 0, 'email' => $email, 'use' => $use, 'amount' => $amount, 'status' => 'pending', 'reference' => $ref, 'token' => wp_generate_password( 32, false ), 'back' => $back, 'anonymous' => empty( $_POST['anonymous'] ) ? '' : '1', 'message' => isset( $_POST['message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['message'] ) ) : '' ) as $k => $v ) {
		update_post_meta( $order, '_tl_' . $k, $v );
	}
	if ( tl_payments_demo() ) {
		tl_order_paid( $order, 'demo' );
		wp_safe_redirect( add_query_arg( 'tl_thanks', get_post_meta( $order, '_tl_token', true ), home_url( '/' ) ) );
		exit;
	}
	if ( ! tl_payments_live() ) {
		$fail();
	}
	$res  = wp_remote_post( 'https://api.paystack.co/transaction/initialize', array( 'timeout' => 20, 'headers' => array( 'Authorization' => 'Bearer ' . tl_opt( 'paystack_secret' ), 'Content-Type' => 'application/json' ), 'body' => wp_json_encode( array( 'email' => $email, 'amount' => $amount * 100, 'currency' => 'NGN', 'reference' => $ref, 'callback_url' => add_query_arg( 'tl_pay', 'callback', home_url( '/' ) ), 'metadata' => array( 'order_id' => $order, 'purpose' => $use, 'donor' => $name, 'kind' => 'donation' ) ) ) ) );
	$body = is_wp_error( $res ) ? null : json_decode( wp_remote_retrieve_body( $res ), true );
	if ( empty( $body['data']['authorization_url'] ) ) {
		update_post_meta( $order, '_tl_status', 'failed' );
		$fail();
	}
	wp_redirect( esc_url_raw( $body['data']['authorization_url'] ) ); // phpcs:ignore WordPress.Security.SafeRedirect
	exit;
}
add_action( 'admin_post_tl_donate', 'tl_handle_donate' );
add_action( 'admin_post_nopriv_tl_donate', 'tl_handle_donate' );
