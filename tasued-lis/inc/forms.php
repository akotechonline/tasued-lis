<?php
/**
 * Built-in forms (enquiry, news submission, alumni registration). They need no plugin:
 * every message is saved under "Form Inbox" in the admin and emailed to the department.
 * A Contact Form 7 (or any) shortcode can replace any of them in the Form widget.
 *
 * @package TASUED_LIS
 */

defined( 'ABSPATH' ) || exit;

/**
 * Form definitions: key => title, intro, submit label, fields (name => label, type, required, options/help).
 */
function tl_forms() {
	$areas = wp_list_pluck( tl_terms( 'tl_area' ), 'name' );
	return array(
		'enquiry' => array(
			'title'  => __( 'Send the department a message', 'tasued-lis' ),
			'submit' => __( 'Send message', 'tasued-lis' ),
			'fields' => array(
				'name'    => array( __( 'Your name', 'tasued-lis' ), 'text', true ),
				'email'   => array( __( 'Email address', 'tasued-lis' ), 'email', true ),
				'phone'   => array( __( 'Phone or WhatsApp (optional)', 'tasued-lis' ), 'tel', false ),
				'topic'   => array( __( 'What is it about?', 'tasued-lis' ), 'select', true, array( __( 'Undergraduate admission', 'tasued-lis' ), __( 'Postgraduate study (MLIS / PhD)', 'tasued-lis' ), __( 'Current student matter', 'tasued-lis' ), __( 'Alumni', 'tasued-lis' ), __( 'Partnership or collaboration', 'tasued-lis' ), __( 'Media enquiry', 'tasued-lis' ), __( 'Report a problem with the website', 'tasued-lis' ), __( 'Something else', 'tasued-lis' ) ) ),
				'message' => array( __( 'Message', 'tasued-lis' ), 'textarea', true ),
			),
		),
		'news'    => array(
			'title'  => __( 'Submit news or an achievement', 'tasued-lis' ),
			'submit' => __( 'Send for review', 'tasued-lis' ),
			'fields' => array(
				'name'     => array( __( 'Your name', 'tasued-lis' ), 'text', true ),
				'email'    => array( __( 'Email address', 'tasued-lis' ), 'email', true ),
				'role'     => array( __( 'You are a…', 'tasued-lis' ), 'select', true, array( __( 'Student', 'tasued-lis' ), __( 'Lecturer or staff', 'tasued-lis' ), __( 'Alumnus', 'tasued-lis' ), __( 'Partner or visitor', 'tasued-lis' ) ) ),
				'category' => array( __( 'Type of story', 'tasued-lis' ), 'select', true, wp_list_pluck( tl_terms( 'category' ), 'name' ) ),
				'headline' => array( __( 'Headline', 'tasued-lis' ), 'text', true ),
				'date'     => array( __( 'When did it happen?', 'tasued-lis' ), 'date', false ),
				'story'    => array( __( 'What happened? (who, what, where, why it matters)', 'tasued-lis' ), 'textarea', true ),
				'people'   => array( __( 'Names of the people involved', 'tasued-lis' ), 'text', false ),
				'link'     => array( __( 'Link to photos (Google Drive, Dropbox…) or a source', 'tasued-lis' ), 'url', false ),
				'photo'    => array( __( 'One photograph (JPG or PNG, up to 5 MB)', 'tasued-lis' ), 'file', false ),
				'consent'  => array( __( 'The people named or shown agree to this being published, and I may share any photos sent.', 'tasued-lis' ), 'checkbox', true ),
			),
		),
		'mentee'  => array(
			'title'  => __( 'Apply for a mentor', 'tasued-lis' ),
			'submit' => __( 'Apply for a mentor', 'tasued-lis' ),
			'fields' => array(
				'name'     => array( __( 'Full name', 'tasued-lis' ), 'text', true ),
				'email'    => array( __( 'Email address', 'tasued-lis' ), 'email', true ),
				'phone'    => array( __( 'Phone or WhatsApp (optional)', 'tasued-lis' ), 'tel', false ),
				'matric'   => array( __( 'Matriculation number', 'tasued-lis' ), 'text', true ),
				'level'    => array( __( 'Level / programme', 'tasued-lis' ), 'select', true, array( '100 Level', '200 Level', '300 Level', '400 Level', 'MLIS', 'PhD' ) ),
				'sector'   => array( __( 'Area you would like guidance in', 'tasued-lis' ), 'select', true, array( __( 'Libraries', 'tasued-lis' ), __( 'Archives and records', 'tasued-lis' ), __( 'Data and technology', 'tasued-lis' ), __( 'Research and postgraduate study', 'tasued-lis' ), __( 'Publishing and media', 'tasued-lis' ), __( 'Government and NGOs', 'tasued-lis' ), __( 'Not sure yet', 'tasued-lis' ) ) ),
				'goals'    => array( __( 'What would you like help with? (CV, SIWES, career choice, postgraduate study…)', 'tasued-lis' ), 'textarea', true ),
				'mode'     => array( __( 'How would you like to meet?', 'tasued-lis' ), 'select', false, array( __( 'Online', 'tasued-lis' ), __( 'In person', 'tasued-lis' ), __( 'Either', 'tasued-lis' ) ) ),
				'consent'  => array( __( 'The department may share my name, level and goals with a matched mentor.', 'tasued-lis' ), 'checkbox', true ),
			),
		),
		'alumni'  => array(
			'title'  => __( 'Join the alumni network', 'tasued-lis' ),
			'submit' => __( 'Register', 'tasued-lis' ),
			'fields' => array(
				'name'         => array( __( 'Full name', 'tasued-lis' ), 'text', true ),
				'email'        => array( __( 'Email address', 'tasued-lis' ), 'email', true ),
				'phone'        => array( __( 'Phone or WhatsApp (optional)', 'tasued-lis' ), 'tel', false ),
				'programme'    => array( __( 'Programme completed', 'tasued-lis' ), 'select', true, array( 'BLIS', 'MLIS', 'PhD' ) ),
				'grad_year'    => array( __( 'Graduation year', 'tasued-lis' ), 'text', true ),
				'role'         => array( __( 'Current role', 'tasued-lis' ), 'text', false ),
				'organisation' => array( __( 'Organisation', 'tasued-lis' ), 'text', false ),
				'location'     => array( __( 'City and country', 'tasued-lis' ), 'text', false ),
				'linkedin'     => array( __( 'LinkedIn profile', 'tasued-lis' ), 'url', false ),
				'help'         => array( __( 'I would like to…', 'tasued-lis' ), 'checkboxes', false, array( __( 'Mentor students', 'tasued-lis' ), __( 'Give a guest talk', 'tasued-lis' ), __( 'Offer internships or SIWES places', 'tasued-lis' ), __( 'Share my story on the website', 'tasued-lis' ), __( 'Support departmental projects', 'tasued-lis' ) ) ),
				'interests'    => array( __( 'Area of work', 'tasued-lis' ), 'select', false, $areas ),
				'consent'      => array( __( 'The department may keep these details to contact me about alumni activities. I can ask for them to be removed at any time.', 'tasued-lis' ), 'checkbox', true ),
			),
		),
	);
}

/* ---------------------------------------------------------------------
 * Inbox
 * ------------------------------------------------------------------- */

function tl_register_inbox() {
	register_post_type(
		'tl_submission',
		array(
			'labels'          => array(
				'name'          => __( 'Form Inbox', 'tasued-lis' ),
				'singular_name' => __( 'Form message', 'tasued-lis' ),
				'menu_name'     => __( 'Form Inbox', 'tasued-lis' ),
				'edit_item'     => __( 'Form message', 'tasued-lis' ),
				'not_found'     => __( 'No messages yet.', 'tasued-lis' ),
			),
			'public'          => false,
			'show_ui'         => true,
			'show_in_menu'    => true,
			'menu_position'   => 26,
			'menu_icon'       => 'dashicons-email-alt',
			'capability_type' => 'post',
			'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
			'map_meta_cap'    => true,
			'supports'        => array( 'title' ),
		)
	);
}
add_action( 'init', 'tl_register_inbox' );

add_action(
	'add_meta_boxes_tl_submission',
	function () {
		add_meta_box(
			'tl_submission_body',
			__( 'Message', 'tasued-lis' ),
			function ( $post ) {
				$data = (array) get_post_meta( $post->ID, '_tl_form_data', true );
				$form = get_post_meta( $post->ID, '_tl_form', true );
				$defs = tl_forms();
				echo '<table class="widefat striped tl-admin-table"><tbody>';
				foreach ( $data as $k => $v ) {
					$label = isset( $defs[ $form ]['fields'][ $k ] ) ? $defs[ $form ]['fields'][ $k ][0] : $k;
					if ( 'photo' === $k && $v ) {
						$v = wp_get_attachment_image( (int) $v, 'medium' ) . '<br><a href="' . esc_url( wp_get_attachment_url( (int) $v ) ) . '">' . esc_html__( 'Open original', 'tasued-lis' ) . '</a>';
					} else {
						$v = make_clickable( nl2br( esc_html( is_array( $v ) ? implode( ', ', $v ) : $v ) ) );
					}
					echo '<tr><th style="width:28%">' . esc_html( wp_strip_all_tags( $label ) ) . '</th><td>' . wp_kses_post( $v ) . '</td></tr>';
				}
				echo '</tbody></table>';
				if ( ! empty( $data['email'] ) ) {
					echo '<p><a class="button button-primary" href="mailto:' . esc_attr( $data['email'] ) . '">' . esc_html__( 'Reply by email', 'tasued-lis' ) . '</a></p>';
				}
				if ( 'news' === $form ) {
					echo '<p>' . esc_html__( 'To publish it, copy the text into Posts → Add New (check facts, names and consent first).', 'tasued-lis' ) . '</p>';
				}
			},
			'tl_submission',
			'normal',
			'high'
		);
	}
);

add_filter(
	'manage_tl_submission_posts_columns',
	function ( $cols ) {
		return array( 'cb' => $cols['cb'], 'title' => __( 'Subject', 'tasued-lis' ), 'tl_form' => __( 'Form', 'tasued-lis' ), 'tl_from' => __( 'From', 'tasued-lis' ), 'date' => $cols['date'] );
	}
);
add_action(
	'manage_tl_submission_posts_custom_column',
	function ( $col, $id ) {
		$data = (array) get_post_meta( $id, '_tl_form_data', true );
		if ( 'tl_form' === $col ) {
			$defs = tl_forms();
			$form = get_post_meta( $id, '_tl_form', true );
			echo esc_html( isset( $defs[ $form ] ) ? $defs[ $form ]['title'] : $form );
		} elseif ( 'tl_from' === $col ) {
			echo esc_html( trim( ( isset( $data['name'] ) ? $data['name'] : '' ) . ' ' . ( isset( $data['email'] ) ? '<' . $data['email'] . '>' : '' ) ) );
		}
	},
	10,
	2
);

/**
 * Unread count bubble on the menu.
 */
add_action(
	'admin_menu',
	function () {
		global $menu;
		$count = (int) wp_count_posts( 'tl_submission' )->pending;
		if ( ! $count || ! is_array( $menu ) ) {
			return;
		}
		foreach ( $menu as $k => $item ) {
			if ( isset( $item[2] ) && 'edit.php?post_type=tl_submission' === $item[2] ) {
				$menu[ $k ][0] .= ' <span class="awaiting-mod"><span class="pending-count">' . $count . '</span></span>'; // phpcs:ignore WordPress.WP.GlobalVariablesOverride
			}
		}
	},
	99
);

/* Opening a message marks it as read. */
add_action(
	'load-post.php',
	function () {
		$id = isset( $_GET['post'] ) ? absint( $_GET['post'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification
		if ( $id && 'tl_submission' === get_post_type( $id ) && 'pending' === get_post_status( $id ) ) {
			wp_update_post( array( 'ID' => $id, 'post_status' => 'private' ) );
		}
	}
);

/* ---------------------------------------------------------------------
 * Rendering
 * ------------------------------------------------------------------- */

/**
 * HTML of a built-in form.
 */
function tl_form_html( $key, $args = array() ) {
	$forms = tl_forms();
	if ( ! isset( $forms[ $key ] ) ) {
		return '';
	}
	$f      = $forms[ $key ];
	$a      = wp_parse_args( $args, array( 'submit' => $f['submit'], 'success' => '' ) );
	$uid    = 'tl-form-' . $key;
	$status = isset( $_GET['tl_sent'] ) ? sanitize_key( wp_unslash( $_GET['tl_sent'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	$out    = '';
	if ( $key === $status ) {
		$msg = $a['success'] ? $a['success'] : ( 'mentee' === $key ? __( 'Thank you. Your request has been received and the department will match you with a mentor and email you.', 'tasued-lis' ) : ( 'news' === $key ? __( 'Thank you. Your story has been sent to the department’s website team for review.', 'tasued-lis' ) : ( 'alumni' === $key ? __( 'Welcome back! Your details have been received and the department will be in touch.', 'tasued-lis' ) : __( 'Thank you. Your message has been sent and the department will reply by email.', 'tasued-lis' ) ) ) );
		return '<div class="tl-form-done" role="status" tabindex="-1" id="' . esc_attr( $uid ) . '">' . tl_icon( 'check-circle', 28 ) . '<p>' . esc_html( $msg ) . '</p></div>';
	}
	if ( 'error-' . $key === $status ) {
		$out .= '<div class="tl-form-error" role="alert">' . tl_icon( 'info', 18 ) . '<p>' . esc_html__( 'Some required fields were missing or the message could not be sent. Please check and try again.', 'tasued-lis' ) . '</p></div>';
	}
	$multipart = false;
	$fields    = '';
	foreach ( $f['fields'] as $name => $d ) {
		$id    = $uid . '-' . $name;
		$req   = ! empty( $d[2] );
		$label = esc_html( $d[0] ) . ( $req ? ' <span class="tl-req" aria-hidden="true">*</span>' : '' );
		$attr  = ' id="' . esc_attr( $id ) . '" name="tl[' . esc_attr( $name ) . ']"' . ( $req ? ' required' : '' );
		$wide  = in_array( $d[1], array( 'textarea', 'checkbox', 'checkboxes', 'file' ), true ) || in_array( $name, array( 'headline', 'link' ), true );
		$fields .= '<div class="tl-field' . ( $wide ? ' tl-field--wide' : '' ) . ' tl-field--' . esc_attr( $d[1] ) . '">';
		switch ( $d[1] ) {
			case 'textarea':
				$fields .= '<label for="' . esc_attr( $id ) . '">' . $label . '</label><textarea' . $attr . ' rows="5"></textarea>';
				break;
			case 'select':
				$fields .= '<label for="' . esc_attr( $id ) . '">' . $label . '</label><select' . $attr . '><option value="">' . esc_html__( 'Choose…', 'tasued-lis' ) . '</option>';
				foreach ( (array) $d[3] as $o ) {
					$fields .= '<option>' . esc_html( $o ) . '</option>';
				}
				$fields .= '</select>';
				break;
			case 'checkbox':
				$fields .= '<label class="tl-check" for="' . esc_attr( $id ) . '"><input type="checkbox" value="1"' . $attr . '><span>' . $label . '</span></label>';
				break;
			case 'checkboxes':
				$fields .= '<fieldset><legend>' . $label . '</legend><div class="tl-checks">';
				foreach ( (array) $d[3] as $i => $o ) {
					$fields .= '<label class="tl-check"><input type="checkbox" name="tl[' . esc_attr( $name ) . '][]" value="' . esc_attr( $o ) . '"><span>' . esc_html( $o ) . '</span></label>';
				}
				$fields .= '</div></fieldset>';
				break;
			case 'file':
				$multipart = true;
				$fields   .= '<label for="' . esc_attr( $id ) . '">' . $label . '</label><input type="file" accept="image/jpeg,image/png" id="' . esc_attr( $id ) . '" name="tl_' . esc_attr( $name ) . '">';
				break;
			default:
				$auto = array( 'name' => 'name', 'email' => 'email', 'phone' => 'tel', 'organisation' => 'organization', 'role' => 'organization-title' );
				$fields .= '<label for="' . esc_attr( $id ) . '">' . $label . '</label><input type="' . esc_attr( $d[1] ) . '"' . $attr . ( isset( $auto[ $name ] ) ? ' autocomplete="' . esc_attr( $auto[ $name ] ) . '"' : '' ) . '>';
		}
		$fields .= '</div>';
	}
	$out .= '<form class="tl-form" id="' . esc_attr( $uid ) . '" method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '"' . ( $multipart ? ' enctype="multipart/form-data"' : '' ) . '>';
	$out .= '<input type="hidden" name="action" value="tl_form"><input type="hidden" name="tl_form" value="' . esc_attr( $key ) . '"><input type="hidden" name="tl_back" value="' . esc_url( get_permalink() ? get_permalink() : home_url( add_query_arg( array() ) ) ) . '">';
	$out .= '<input type="hidden" name="tl_t" value="' . esc_attr( time() ) . '">' . wp_nonce_field( 'tl_form_' . $key, 'tl_nonce', false, false );
	$out .= '<div class="tl-hp" aria-hidden="true"><label>' . esc_html__( 'Leave this empty', 'tasued-lis' ) . '<input type="text" name="tl_website" tabindex="-1" autocomplete="off"></label></div>';
	$out .= '<div class="tl-form__grid">' . $fields . '</div><p class="tl-form__note">' . esc_html__( 'Fields marked * are required. Your details are only used to respond to you, in line with the Nigeria Data Protection Act 2023.', 'tasued-lis' ) . '</p>';
	$out .= '<button class="tl-btn tl-btn--primary" type="submit">' . esc_html( $a['submit'] ) . tl_icon( 'arrow-right', 16 ) . '</button></form>';
	return $out;
}

add_shortcode(
	'tl_form',
	function ( $atts ) {
		$atts = shortcode_atts( array( 'form' => 'enquiry' ), $atts );
		return tl_form_html( sanitize_key( $atts['form'] ) );
	}
);

/* ---------------------------------------------------------------------
 * Handling
 * ------------------------------------------------------------------- */

function tl_handle_form() {
	$key   = isset( $_POST['tl_form'] ) ? sanitize_key( wp_unslash( $_POST['tl_form'] ) ) : '';
	$back  = isset( $_POST['tl_back'] ) ? esc_url_raw( wp_unslash( $_POST['tl_back'] ) ) : home_url( '/' );
	$back  = wp_validate_redirect( $back, home_url( '/' ) );
	$forms = tl_forms();
	$fail  = function () use ( $back, $key ) {
		wp_safe_redirect( add_query_arg( 'tl_sent', 'error-' . $key, $back ) . '#tl-form-' . $key );
		exit;
	};
	if ( ! isset( $forms[ $key ] ) || ! isset( $_POST['tl_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['tl_nonce'] ) ), 'tl_form_' . $key ) ) {
		$fail();
	}
	// Spam traps: hidden field filled in, or sent faster than a person can type.
	$t = isset( $_POST['tl_t'] ) ? (int) $_POST['tl_t'] : 0;
	if ( ! empty( $_POST['tl_website'] ) || ( time() - $t ) < 3 ) {
		wp_safe_redirect( add_query_arg( 'tl_sent', $key, $back ) . '#tl-form-' . $key );
		exit;
	}
	// One message per address every 30 seconds.
	$ip_key = 'tl_form_' . md5( isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '' );
	if ( get_transient( $ip_key ) ) {
		$fail();
	}
	$raw  = isset( $_POST['tl'] ) && is_array( $_POST['tl'] ) ? wp_unslash( $_POST['tl'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
	$data = array();
	foreach ( $forms[ $key ]['fields'] as $name => $d ) {
		if ( 'file' === $d[1] ) {
			continue;
		}
		$v = isset( $raw[ $name ] ) ? $raw[ $name ] : '';
		switch ( $d[1] ) {
			case 'email':
				$v = sanitize_email( $v );
				break;
			case 'url':
				$v = esc_url_raw( $v );
				break;
			case 'textarea':
				$v = sanitize_textarea_field( $v );
				break;
			case 'checkboxes':
				$v = array_map( 'sanitize_text_field', (array) $v );
				break;
			case 'checkbox':
				$v = $v ? __( 'Yes', 'tasued-lis' ) : '';
				break;
			default:
				$v = sanitize_text_field( $v );
		}
		if ( ! empty( $d[2] ) && ( '' === $v || array() === $v ) ) {
			$fail();
		}
		if ( 'email' === $d[1] && $v && ! is_email( $v ) ) {
			$fail();
		}
		$data[ $name ] = $v;
	}
	// Optional photograph.
	if ( ! empty( $_FILES['tl_photo']['name'] ) && isset( $_FILES['tl_photo']['size'] ) && $_FILES['tl_photo']['size'] <= 5 * MB_IN_BYTES ) {
		require_once ABSPATH . 'wp-admin/includes/file.php';
		require_once ABSPATH . 'wp-admin/includes/image.php';
		require_once ABSPATH . 'wp-admin/includes/media.php';
		$check = wp_check_filetype_and_ext( $_FILES['tl_photo']['tmp_name'], sanitize_file_name( $_FILES['tl_photo']['name'] ) ); // phpcs:ignore
		if ( in_array( $check['type'], array( 'image/jpeg', 'image/png' ), true ) ) {
			$att = media_handle_upload( 'tl_photo', 0, array(), array( 'test_form' => false, 'mimes' => array( 'jpg|jpeg' => 'image/jpeg', 'png' => 'image/png' ) ) );
			if ( ! is_wp_error( $att ) ) {
				$data['photo'] = $att;
			}
		}
	}
	$title = 'mentee' === $key ? sprintf( /* translators: 1: name 2: level */ __( 'Mentor request: %1$s (%2$s)', 'tasued-lis' ), $data['name'], $data['level'] ) : ( 'news' === $key ? $data['headline'] : ( 'alumni' === $key ? sprintf( /* translators: 1: name 2: year */ __( 'Alumni registration: %1$s (%2$s)', 'tasued-lis' ), $data['name'], $data['grad_year'] ) : sprintf( '%s: %s', $data['topic'], $data['name'] ) ) );
	wp_insert_post(
		array(
			'post_type'   => 'tl_submission',
			'post_status' => 'pending',
			'post_title'  => wp_strip_all_tags( $title ),
			'meta_input'  => array( '_tl_form' => $key, '_tl_form_data' => $data, '_tl_source' => remove_query_arg( 'tl_sent', $back ) ),
		)
	);
	set_transient( $ip_key, 1, 30 );

	// Email the department.
	$to   = 'alumni' === $key || 'enquiry' !== $key ? tl_opt( 'email' ) : ( false !== stripos( $data['topic'], 'admission' ) && tl_opt( 'admission_email' ) ? tl_opt( 'admission_email' ) : tl_opt( 'email' ) );
	$body = '';
	foreach ( $data as $k => $v ) {
		$label = isset( $forms[ $key ]['fields'][ $k ] ) ? $forms[ $key ]['fields'][ $k ][0] : $k;
		$body .= wp_strip_all_tags( $label ) . ":\n" . ( 'photo' === $k ? wp_get_attachment_url( (int) $v ) : ( is_array( $v ) ? implode( ', ', $v ) : $v ) ) . "\n\n";
	}
	$body .= admin_url( 'edit.php?post_type=tl_submission' );
	$headers = ! empty( $data['email'] ) ? array( 'Reply-To: ' . $data['name'] . ' <' . $data['email'] . '>' ) : array();
	wp_mail( $to, '[' . tl_opt( 'short_name' ) . '] ' . $forms[ $key ]['title'] . ': ' . $title, $body, $headers );

	wp_safe_redirect( add_query_arg( 'tl_sent', $key, remove_query_arg( 'tl_sent', $back ) ) . '#tl-form-' . $key );
	exit;
}
add_action( 'admin_post_tl_form', 'tl_handle_form' );
add_action( 'admin_post_nopriv_tl_form', 'tl_handle_form' );
