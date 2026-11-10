<?php
/**
 * Appearance → Department Profile: the facts used across the site (name, contacts,
 * social accounts, HOD, admission contact, search engine verification).
 *
 * @package TASUED_LIS
 */

defined( 'ABSPATH' ) || exit;

function tl_profile_defaults() {
	return array(
		'department'        => 'Department of Library and Information Science',
		'short_name'        => 'TASUED LIS',
		'university'        => 'Tai Solarin Federal University of Education',
		'university_short'  => 'TASUED',
		'faculty'           => 'College of Specialised and Professional Education (COSPED)',
		'tagline'           => 'Connecting people with information, technology, knowledge and society.',
		'founded'           => '',
		'logo'              => 0,
		'logo_light'        => 0,
		'logo_height'       => '',
		'logo_name'         => '',
		'email'             => 'lis@tasued.edu.ng',
		'phone'             => '',
		'whatsapp'          => '',
		'address'           => 'Department of Library and Information Science, Tai Solarin Federal University of Education, Ijagun, Ijebu-Ode, Ogun State, Nigeria',
		'office_hours'      => 'Monday to Friday, 8:00 am to 4:00 pm',
		'map_embed'         => 'https://www.google.com/maps?q=Tai+Solarin+University+of+Education+Ijagun&output=embed',
		'university_url'    => 'https://tasued.edu.ng/',
		'admissions_url'    => 'https://tasued.edu.ng/',
		'pg_school_url'     => 'https://tasued.edu.ng/',
		'hod_name'          => 'Dr. T. A. Osisanwo',
		'hod_title'         => 'Head of Department',
		'hod_photo'         => 0,
		'admission_name'    => '',
		'admission_role'    => 'Admissions contact',
		'admission_email'   => '',
		'admission_phone'   => '',
		'admission_photo'   => 0,
		'facebook'          => '',
		'instagram'         => '',
		'linkedin'          => '',
		'youtube'           => '',
		'tiktok'            => '',
		'x'                 => '',
		'whatsapp_channel'  => '',
		'submit_url'        => '',
		'google_verify'     => '',
		'bing_verify'       => '',
		'demo_notice'       => '',
		'protect_content'   => '1',
		'paystack_public'   => '',
		'paystack_secret'   => '',
		'payments_demo'     => '1',
		'bank_name'         => '',
		'bank_account_name' => '',
		'bank_account_no'   => '',
	);
}

/**
 * Field definitions: key => array( label, type, tab, help ).
 */
function tl_profile_fields() {
	return array(
		'department'       => array( __( 'Department name', 'tasued-lis' ), 'text', 'identity', '' ),
		'short_name'       => array( __( 'Short name', 'tasued-lis' ), 'text', 'identity', __( 'Used in page titles, e.g. "TASUED LIS".', 'tasued-lis' ) ),
		'university'       => array( __( 'University', 'tasued-lis' ), 'text', 'identity', '' ),
		'university_short' => array( __( 'University short name', 'tasued-lis' ), 'text', 'identity', '' ),
		'faculty'          => array( __( 'Faculty / school', 'tasued-lis' ), 'text', 'identity', '' ),
		'tagline'          => array( __( 'One-line description', 'tasued-lis' ), 'text', 'identity', __( 'Shown under the logo in the footer and used for Google.', 'tasued-lis' ) ),
		'founded'          => array( __( 'Year established', 'tasued-lis' ), 'text', 'identity', '' ),
		'logo'             => array( __( 'Logo (for light backgrounds)', 'tasued-lis' ), 'media', 'identity', __( 'Upload a PNG, JPG or WebP (a transparent PNG at least 400 px wide looks best). It replaces the text wordmark in the header, mobile menu, login page, emails and Google data. Leave empty to show the department name as text.', 'tasued-lis' ) ),
		'logo_light'       => array( __( 'Logo (for dark backgrounds)', 'tasued-lis' ), 'media', 'identity', __( 'A white or light version for the footer. If empty, the main logo is shown on a white panel.', 'tasued-lis' ) ),
		'logo_height'      => array( __( 'Logo height in the header (pixels)', 'tasued-lis' ), 'text', 'identity', __( 'Between 24 and 120. Leave empty for 54.', 'tasued-lis' ) ),
		'logo_name'        => array( __( 'Show the department name beside the logo', 'tasued-lis' ), 'checkbox', 'identity', __( 'Tick this if the logo is only a crest or emblem without words.', 'tasued-lis' ) ),
		'email'            => array( __( 'Official email', 'tasued-lis' ), 'text', 'contact', __( 'Contact form messages are sent here.', 'tasued-lis' ) ),
		'phone'            => array( __( 'Official phone', 'tasued-lis' ), 'text', 'contact', __( 'Use an official line, never a personal number.', 'tasued-lis' ) ),
		'whatsapp'         => array( __( 'Official WhatsApp number', 'tasued-lis' ), 'text', 'contact', __( 'International format, e.g. 2348012345678.', 'tasued-lis' ) ),
		'address'          => array( __( 'Address', 'tasued-lis' ), 'textarea', 'contact', '' ),
		'office_hours'     => array( __( 'Office hours', 'tasued-lis' ), 'text', 'contact', '' ),
		'map_embed'        => array( __( 'Map embed link', 'tasued-lis' ), 'text', 'contact', __( 'Google Maps → Share → Embed a map → copy the src="…" link.', 'tasued-lis' ) ),
		'university_url'   => array( __( 'University website', 'tasued-lis' ), 'text', 'contact', '' ),
		'admissions_url'   => array( __( 'Official admissions page', 'tasued-lis' ), 'text', 'contact', __( 'Admission pages link here so visitors always see the official requirements.', 'tasued-lis' ) ),
		'pg_school_url'    => array( __( 'Postgraduate School website', 'tasued-lis' ), 'text', 'contact', '' ),
		'submit_url'       => array( __( 'News submission form link (optional)', 'tasued-lis' ), 'text', 'contact', __( 'Leave empty to use the built-in "Submit news" form page.', 'tasued-lis' ) ),
		'hod_name'         => array( __( 'Head of Department', 'tasued-lis' ), 'text', 'people', '' ),
		'hod_title'        => array( __( 'HOD title', 'tasued-lis' ), 'text', 'people', '' ),
		'hod_photo'        => array( __( 'HOD photograph', 'tasued-lis' ), 'media', 'people', '' ),
		'admission_name'   => array( __( 'Admissions contact name', 'tasued-lis' ), 'text', 'people', __( 'A named person, shown on the Admissions pages.', 'tasued-lis' ) ),
		'admission_role'   => array( __( 'Admissions contact role', 'tasued-lis' ), 'text', 'people', '' ),
		'admission_email'  => array( __( 'Admissions contact email', 'tasued-lis' ), 'text', 'people', '' ),
		'admission_phone'  => array( __( 'Admissions phone / WhatsApp', 'tasued-lis' ), 'text', 'people', '' ),
		'admission_photo'  => array( __( 'Admissions contact photograph', 'tasued-lis' ), 'media', 'people', '' ),
		'facebook'         => array( 'Facebook', 'text', 'social', '' ),
		'instagram'        => array( 'Instagram', 'text', 'social', '' ),
		'linkedin'         => array( 'LinkedIn', 'text', 'social', '' ),
		'youtube'          => array( 'YouTube', 'text', 'social', '' ),
		'tiktok'           => array( 'TikTok', 'text', 'social', '' ),
		'x'                => array( 'X (Twitter)', 'text', 'social', '' ),
		'whatsapp_channel' => array( __( 'WhatsApp Channel', 'tasued-lis' ), 'text', 'social', '' ),
		'google_verify'    => array( __( 'Google Search Console code', 'tasued-lis' ), 'text', 'seo', __( 'Only the content="…" value of the HTML tag.', 'tasued-lis' ) ),
		'bing_verify'      => array( __( 'Bing Webmaster code', 'tasued-lis' ), 'text', 'seo', '' ),
		'paystack_public'  => array( __( 'Paystack public key', 'tasued-lis' ), 'text', 'payments', __( 'Paystack dashboard → Settings → API Keys & Webhooks. Starts with pk_live_ (or pk_test_ for testing).', 'tasued-lis' ) ),
		'paystack_secret'  => array( __( 'Paystack secret key', 'tasued-lis' ), 'text', 'payments', __( 'Starts with sk_live_ (or sk_test_). Keep it private. Webhook URL to paste in Paystack: ', 'tasued-lis' ) . home_url( '/?tl_pay=webhook' ) ),
		'payments_demo'    => array( __( 'Demo checkout (no real payment)', 'tasued-lis' ), 'checkbox', 'payments', __( 'For testing only: buyers get the download without paying. Untick once Paystack keys are added.', 'tasued-lis' ) ),
		'bank_name'        => array( __( 'Bank name (for donations by transfer)', 'tasued-lis' ), 'text', 'payments', __( 'Shown on the Give back page. Use the official departmental or university account only.', 'tasued-lis' ) ),
		'bank_account_name' => array( __( 'Account name', 'tasued-lis' ), 'text', 'payments', '' ),
		'bank_account_no'  => array( __( 'Account number', 'tasued-lis' ), 'text', 'payments', '' ),
		'protect_content'  => array( __( 'Protect content from AI and copying', 'tasued-lis' ), 'checkbox', 'seo', __( 'Blocks AI training crawlers and website-copying tools, stops other sites showing our images, limits bulk downloading, and adds a source line when long passages are copied. Visitors and search engines (Google, Bing) are not affected.', 'tasued-lis' ) ),
		'demo_notice'      => array( __( 'Label sample content on the site', 'tasued-lis' ), 'checkbox', 'seo', __( 'Shows a small "Sample content" note on demo records until they are replaced.', 'tasued-lis' ) ),
	);
}

function tl_opt( $key ) {
	static $saved = null;
	if ( null === $saved ) {
		$saved = (array) get_option( 'tl_profile', array() );
	}
	if ( array_key_exists( $key, $saved ) && '' !== $saved[ $key ] ) {
		return $saved[ $key ];
	}
	$defaults = tl_profile_defaults();
	return isset( $defaults[ $key ] ) ? $defaults[ $key ] : '';
}

function tl_social_links() {
	$out = array();
	foreach ( array( 'facebook' => 'Facebook', 'instagram' => 'Instagram', 'linkedin' => 'LinkedIn', 'youtube' => 'YouTube', 'tiktok' => 'TikTok', 'x' => 'X' ) as $key => $label ) {
		$url = tl_opt( $key );
		if ( $url ) {
			$out[ $key ] = array( $label, $url );
		}
	}
	if ( tl_opt( 'whatsapp_channel' ) ) {
		$out['whatsapp'] = array( 'WhatsApp Channel', tl_opt( 'whatsapp_channel' ) );
	}
	return $out;
}

function tl_profile_menu() {
	add_theme_page( __( 'Department Profile', 'tasued-lis' ), __( 'Department Profile', 'tasued-lis' ), 'edit_theme_options', 'tl-profile', 'tl_profile_page' );
}
add_action( 'admin_menu', 'tl_profile_menu' );

function tl_profile_register() {
	register_setting(
		'tl_profile',
		'tl_profile',
		array(
			'type'              => 'array',
			'sanitize_callback' => 'tl_profile_sanitize',
		)
	);
}
add_action( 'admin_init', 'tl_profile_register' );

function tl_profile_sanitize( $input ) {
	$out = array();
	foreach ( tl_profile_fields() as $key => $field ) {
		$v = isset( $input[ $key ] ) ? $input[ $key ] : '';
		switch ( $field[1] ) {
			case 'media':
				$out[ $key ] = absint( $v );
				break;
			case 'checkbox':
				$out[ $key ] = $v ? '1' : '0';
				break;
			case 'textarea':
				$out[ $key ] = sanitize_textarea_field( $v );
				break;
			default:
				$out[ $key ] = in_array( $key, array( 'map_embed', 'university_url', 'admissions_url', 'pg_school_url', 'submit_url', 'facebook', 'instagram', 'linkedin', 'youtube', 'tiktok', 'x', 'whatsapp_channel' ), true ) ? esc_url_raw( $v ) : sanitize_text_field( $v );
		}
	}
	return $out;
}

function tl_profile_page() {
	$tabs  = array(
		'identity' => __( 'Identity', 'tasued-lis' ),
		'contact'  => __( 'Contact & links', 'tasued-lis' ),
		'people'   => __( 'HOD & admissions', 'tasued-lis' ),
		'social'   => __( 'Social media', 'tasued-lis' ),
		'seo'      => __( 'Search & display', 'tasued-lis' ),
		'payments' => __( 'Payments', 'tasued-lis' ),
	);
	$saved = (array) get_option( 'tl_profile', array() );
	wp_enqueue_media();
	echo '<div class="wrap tl-admin"><h1>' . esc_html__( 'Department Profile', 'tasued-lis' ) . '</h1>';
	echo '<p>' . esc_html__( 'These details appear across the website: header, footer, contact blocks, admission pages and search engine data. Update them here once and every page follows.', 'tasued-lis' ) . '</p>';
	echo '<form method="post" action="options.php">';
	settings_fields( 'tl_profile' );
	foreach ( $tabs as $tab => $label ) {
		echo '<h2 class="title">' . esc_html( $label ) . '</h2><table class="form-table" role="presentation">';
		foreach ( tl_profile_fields() as $key => $field ) {
			if ( $field[2] !== $tab ) {
				continue;
			}
			$value = array_key_exists( $key, $saved ) ? $saved[ $key ] : tl_profile_defaults()[ $key ];
			$name  = 'tl_profile[' . $key . ']';
			$id    = 'tl-' . $key;
			echo '<tr><th scope="row"><label for="' . esc_attr( $id ) . '">' . esc_html( $field[0] ) . '</label></th><td>';
			if ( 'textarea' === $field[1] ) {
				printf( '<textarea id="%s" name="%s" rows="3" class="large-text">%s</textarea>', esc_attr( $id ), esc_attr( $name ), esc_textarea( $value ) );
			} elseif ( 'checkbox' === $field[1] ) {
				printf( '<label><input type="checkbox" id="%s" name="%s" value="1"%s> %s</label>', esc_attr( $id ), esc_attr( $name ), checked( $value, '1', false ), esc_html__( 'Yes', 'tasued-lis' ) );
			} elseif ( 'media' === $field[1] ) {
				tl_admin_media_field( $id, $name, (int) $value );
			} else {
				printf( '<input type="text" id="%s" name="%s" value="%s" class="regular-text">', esc_attr( $id ), esc_attr( $name ), esc_attr( $value ) );
			}
			if ( $field[3] ) {
				echo '<p class="description">' . esc_html( $field[3] ) . '</p>';
			}
			echo '</td></tr>';
		}
		echo '</table>';
	}
	submit_button();
	echo '</form></div>';
}

/**
 * Image / file picker used by the profile and the detail boxes.
 */
function tl_admin_media_field( $id, $name, $value, $kind = 'image' ) {
	$preview = '';
	if ( $value ) {
		$preview = 'image' === $kind ? wp_get_attachment_image( $value, 'thumbnail' ) : esc_html( basename( (string) get_attached_file( $value ) ) );
	}
	printf(
		'<div class="tl-media" data-kind="%5$s"><input type="hidden" id="%1$s" name="%2$s" value="%3$s"><span class="tl-media__preview">%4$s</span> <button type="button" class="button tl-media__pick">%6$s</button> <button type="button" class="button-link tl-media__clear">%7$s</button></div>',
		esc_attr( $id ),
		esc_attr( $name ),
		esc_attr( $value ? $value : '' ),
		$preview, // phpcs:ignore WordPress.Security.EscapeOutput
		esc_attr( $kind ),
		esc_html( 'image' === $kind ? __( 'Choose image', 'tasued-lis' ) : __( 'Choose file', 'tasued-lis' ) ),
		esc_html__( 'Remove', 'tasued-lis' )
	);
}

function tl_admin_assets( $hook ) {
	wp_enqueue_style( 'tl-admin', tl_asset( 'css/admin.css' ), array(), TL_VERSION );
	wp_enqueue_script( 'tl-admin', tl_asset( 'js/admin.js' ), array( 'jquery' ), TL_VERSION, true );
	if ( in_array( $hook, array( 'post.php', 'post-new.php' ), true ) ) {
		wp_enqueue_media();
	}
}
add_action( 'admin_enqueue_scripts', 'tl_admin_assets' );
