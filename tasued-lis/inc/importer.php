<?php
/**
 * Appearance → TASUED LIS Setup: one-click site setup (pages built with Elementor, menus,
 * header and footer templates, Media Library images and sample records) and one-click
 * removal of the sample records.
 *
 * @package TASUED_LIS
 */

defined( 'ABSPATH' ) || exit;

function tl_setup_menu() {
	add_theme_page( __( 'TASUED LIS Setup', 'tasued-lis' ), __( 'TASUED LIS Setup', 'tasued-lis' ), 'edit_theme_options', 'tl-setup', 'tl_setup_page' );
}
add_action( 'admin_menu', 'tl_setup_menu' );

function tl_demo_count() {
	global $wpdb;
	return (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$wpdb->postmeta} pm JOIN {$wpdb->posts} p ON p.ID = pm.post_id WHERE pm.meta_key = '_tl_demo' AND p.post_status <> 'trash'" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
}

function tl_setup_page() {
	$elementor = tl_elementor_active();
	$done      = get_option( 'tl_setup_done' );
	$demo      = tl_demo_count();
	$notice    = isset( $_GET['tl_done'] ) ? sanitize_key( wp_unslash( $_GET['tl_done'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	echo '<div class="wrap tl-setup">';
	echo '<div class="tl-setup__hero"><h1>' . esc_html__( 'TASUED LIS website setup', 'tasued-lis' ) . '</h1><p>' . esc_html__( 'Build the complete website in one click: every page from the project plan laid out with Elementor, the menus, the header and footer, and sample lecturers, research, projects, news and events to show how each section works. Replace the samples with verified information, then remove the rest.', 'tasued-lis' ) . '</p></div>';
	if ( 'import' === $notice ) {
		echo '<div class="notice notice-success"><p>' . esc_html__( 'Done. The website is set up. Visit the site to see it, then start replacing sample content.', 'tasued-lis' ) . ' <a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'View the website', 'tasued-lis' ) . '</a></p></div>';
	} elseif ( 'remove' === $notice ) {
		echo '<div class="notice notice-success"><p>' . esc_html__( 'Sample records removed. Pages, menus and your own content were kept.', 'tasued-lis' ) . '</p></div>';
	}
	echo '<div class="tl-setup__grid">';

	// Step 1.
	echo '<div class="tl-setup__card"><h2>1. ' . esc_html__( 'Elementor', 'tasued-lis' ) . ' ' . ( $elementor ? '<span class="tl-setup__status">' . esc_html__( 'Active', 'tasued-lis' ) . '</span>' : '<span class="tl-setup__status tl-setup__status--todo">' . esc_html__( 'Needed', 'tasued-lis' ) . '</span>' ) . '</h2>';
	echo '<p>' . esc_html__( 'The free Elementor plugin lets you edit every page by drag and drop. The theme adds 30+ TASUED LIS sections to Elementor’s panel.', 'tasued-lis' ) . '</p>';
	if ( ! $elementor && current_user_can( 'install_plugins' ) ) {
		$installed = file_exists( WP_PLUGIN_DIR . '/elementor/elementor.php' );
		$url       = $installed ? wp_nonce_url( admin_url( 'plugins.php?action=activate&plugin=elementor%2Felementor.php' ), 'activate-plugin_elementor/elementor.php' ) : wp_nonce_url( self_admin_url( 'update.php?action=install-plugin&plugin=elementor' ), 'install-plugin_elementor' );
		echo '<a class="button button-primary" href="' . esc_url( $url ) . '">' . esc_html( $installed ? __( 'Activate Elementor', 'tasued-lis' ) : __( 'Install Elementor', 'tasued-lis' ) ) . '</a>';
	}
	echo '</div>';

	// Step 2.
	echo '<div class="tl-setup__card"><h2>2. ' . esc_html__( 'Build the website', 'tasued-lis' ) . ' ' . ( $done ? '<span class="tl-setup__status">' . esc_html__( 'Done', 'tasued-lis' ) . '</span>' : '' ) . '</h2>';
	echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '"><input type="hidden" name="action" value="tl_setup_import">' . wp_nonce_field( 'tl_setup_import', '_wpnonce', true, false );
	echo '<p><label><input type="checkbox" name="pages" value="1" checked' . ( $elementor ? '' : ' disabled' ) . '> ' . esc_html__( 'Pages, menus, header and footer', 'tasued-lis' ) . '</label>' . ( $elementor ? '' : '<br><em>' . esc_html__( 'Activate Elementor first.', 'tasued-lis' ) . '</em>' ) . '</p>';
	echo '<p><label><input type="checkbox" name="records" value="1" checked> ' . esc_html__( 'Sample records (lecturers, research, projects, news, events…)', 'tasued-lis' ) . '</label></p>';
	echo '<p class="description">' . esc_html__( 'Safe to run again: existing pages and records with the same name are left as they are.', 'tasued-lis' ) . '</p>';
	submit_button( $done ? __( 'Run setup again', 'tasued-lis' ) : __( 'Build my website', 'tasued-lis' ), 'primary button-hero', 'submit', false );
	echo '</form></div>';

	// Step 3.
	echo '<div class="tl-setup__card"><h2>3. ' . esc_html__( 'Make it yours', 'tasued-lis' ) . '</h2><ol>';
	$steps = array(
		array( admin_url( 'themes.php?page=tl-profile' ), __( 'Department Profile: logo, email, phone, address, HOD, admissions contact, social links', 'tasued-lis' ) ),
		array( admin_url( 'edit.php?post_type=tl_person' ), __( 'People: replace the sample lecturers and staff', 'tasued-lis' ) ),
		array( admin_url( 'edit.php?post_type=tl_research' ), __( 'Research: add theses, dissertations and projects', 'tasued-lis' ) ),
		array( admin_url( 'edit.php?post_type=tl_course' ), __( 'Academics: check courses, FAQs and history milestones', 'tasued-lis' ) ),
		array( admin_url( 'post-new.php' ), __( 'Posts: publish real news (choose a category)', 'tasued-lis' ) ),
		array( admin_url( 'nav-menus.php' ), __( 'Menus: rename or reorder menu items', 'tasued-lis' ) ),
	);
	foreach ( $steps as $s ) {
		echo '<li><a href="' . esc_url( $s[0] ) . '">' . esc_html( $s[1] ) . '</a></li>';
	}
	echo '</ol></div>';

	// Step 4.
	echo '<div class="tl-setup__card tl-setup__danger"><h2>4. ' . esc_html__( 'Remove sample records', 'tasued-lis' ) . '</h2>';
	/* translators: %d: number of records */
	echo '<p>' . esc_html( sprintf( _n( '%d sample record is on the site.', '%d sample records are on the site.', $demo, 'tasued-lis' ), $demo ) ) . ' ' . esc_html__( 'Records you have marked “This is now real, verified content” are kept.', 'tasued-lis' ) . '</p>';
	echo '<form class="tl-setup__remove" data-confirm="' . esc_attr__( 'Delete all sample records? Pages, menus and your own content are kept.', 'tasued-lis' ) . '" method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '"><input type="hidden" name="action" value="tl_setup_remove">' . wp_nonce_field( 'tl_setup_remove', '_wpnonce', true, false );
	submit_button( __( 'Remove sample records', 'tasued-lis' ), 'delete', 'submit', false, $demo ? array() : array( 'disabled' => 'disabled' ) );
	echo '</form></div>';
	echo '</div>';

	// Where things are edited.
	echo '<div class="tl-setup__card"><h2>' . esc_html__( 'Where to edit what', 'tasued-lis' ) . '</h2><ul class="tl-setup__links">';
	$where = array(
		__( 'Lecturers, staff, postgraduate students, student leaders, former HODs', 'tasued-lis' ) => __( 'People (choose a Group)', 'tasued-lis' ),
		__( 'Theses, dissertations, final-year projects', 'tasued-lis' )                       => __( 'Research → Student & postgraduate research', 'tasued-lis' ),
		__( 'Journal articles, books, conference papers', 'tasued-lis' )                       => __( 'Research → Publications', 'tasued-lis' ),
		__( 'Research areas and their descriptions', 'tasued-lis' )                            => __( 'Research → Research Areas', 'tasued-lis' ),
		__( 'Departmental projects (Indigenous Knowledge…)', 'tasued-lis' )                   => __( 'Projects', 'tasued-lis' ),
		__( 'Seminars, workshops, defences, departmental week', 'tasued-lis' )                 => __( 'Events', 'tasued-lis' ),
		__( 'News and stories', 'tasued-lis' )                                                => __( 'Posts', 'tasued-lis' ),
		__( 'Achievements, best graduating students, alumni stories', 'tasued-lis' )           => __( 'Students & Alumni', 'tasued-lis' ),
		__( 'Courses, FAQs, history timeline', 'tasued-lis' )                                  => __( 'Academics', 'tasued-lis' ),
		__( 'Jobs, internships, scholarships, calls for papers', 'tasued-lis' )                => __( 'Opportunities', 'tasued-lis' ),
		__( 'Photographs, oral histories, archive items', 'tasued-lis' )                       => __( 'Collections', 'tasued-lis' ),
		__( 'Messages from the website forms', 'tasued-lis' )                                  => __( 'Form Inbox', 'tasued-lis' ),
		__( 'Page layouts and text', 'tasued-lis' )                                            => __( 'Pages → Edit with Elementor', 'tasued-lis' ),
		__( 'Header and footer', 'tasued-lis' )                                                => __( 'Appearance → Site Templates', 'tasued-lis' ),
	);
	foreach ( $where as $what => $place ) {
		echo '<li><strong>' . esc_html( $what ) . ':</strong> ' . esc_html( $place ) . '</li>';
	}
	echo '</ul></div></div>';
}

add_action(
	'admin_post_tl_setup_import',
	function () {
		if ( ! current_user_can( 'edit_theme_options' ) || ! check_admin_referer( 'tl_setup_import' ) ) {
			wp_die( esc_html__( 'Not allowed.', 'tasued-lis' ) );
		}
		tl_run_setup( ! empty( $_POST['pages'] ) && tl_elementor_active(), ! empty( $_POST['records'] ) );
		wp_safe_redirect( admin_url( 'themes.php?page=tl-setup&tl_done=import' ) );
		exit;
	}
);

add_action(
	'admin_post_tl_setup_remove',
	function () {
		if ( ! current_user_can( 'edit_theme_options' ) || ! check_admin_referer( 'tl_setup_remove' ) ) {
			wp_die( esc_html__( 'Not allowed.', 'tasued-lis' ) );
		}
		tl_remove_demo();
		wp_safe_redirect( admin_url( 'themes.php?page=tl-setup&tl_done=remove' ) );
		exit;
	}
);

/**
 * Runs the setup steps (also used by WP-CLI: wp eval 'tl_run_setup();').
 */
function tl_run_setup( $pages = true, $records = true ) {
	if ( function_exists( 'set_time_limit' ) ) {
		@set_time_limit( 300 ); // phpcs:ignore WordPress.PHP.NoSilencedErrors
	}
	require_once TL_DIR . '/inc/demo-data.php';
	require_once TL_DIR . '/inc/demo-layouts.php';
	require_once TL_DIR . '/inc/demo-content-2.php';
	require_once TL_DIR . '/inc/official-data.php';
	tl_seed_terms();
	tl_remove_wp_samples();
	tl_import_media();
	tl_import_area_descriptions();
	if ( $records ) {
		tl_import_records();
		tl_import_repository_demo();
		tl_import_v2();
		tl_import_official();
		tl_import_official_courses_v2();
	}
	if ( $pages ) {
		tl_import_pages();
		tl_import_menus();
		tl_import_parts();
		tl_setup_elementor_kit();
	}
	// News stories are announcements, not discussions: comments start closed (can be enabled per post).
	update_option( 'default_comment_status', 'closed' );
	update_option( 'default_ping_status', 'closed' );
	// Clean addresses (/news-story/) unless the site already chose its own structure.
	if ( in_array( get_option( 'permalink_structure' ), array( '', '/%year%/%monthnum%/%day%/%postname%/', '/index.php/%year%/%monthnum%/%day%/%postname%/' ), true ) ) {
		global $wp_rewrite;
		$wp_rewrite->set_permalink_structure( '/%postname%/' );
	}
	update_option( 'tl_setup_done', time() );
	flush_rewrite_rules( false );
	if ( class_exists( '\Elementor\Plugin' ) ) {
		\Elementor\Plugin::$instance->files_manager->clear_cache();
	}
}

/**
 * WordPress's own "Hello world!" post and "Sample Page", if never edited.
 */
function tl_remove_wp_samples() {
	foreach ( array( array( 'hello-world', 'post' ), array( 'sample-page', 'page' ) ) as $s ) {
		$p = get_page_by_path( $s[0], OBJECT, $s[1] );
		if ( $p && $p->post_date === $p->post_modified && false !== strpos( $p->post_content, 'WordPress' ) ) {
			wp_delete_post( $p->ID, true );
		}
	}
}

/* ---------------------------------------------------------------------
 * Media
 * ------------------------------------------------------------------- */

function tl_import_media() {
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';
	$media = (array) get_option( 'tl_media', array() );
	$alts  = array(
		'home-hero.jpg'                     => 'Library and Information Science students working together in the department',
		'tasued-lis-hero.jpg'               => 'Students working with books and a laptop in a library',
		'digital-archive.jpg'               => 'Historic records arranged for digitisation',
		'digital-preservation-team.jpg'     => 'Staff and students reviewing digital preservation work',
		'indigenous-knowledge.jpg'          => 'Community knowledge holders sharing stories with researchers',
		'lis-careers-workshop.jpg'          => 'Students at a careers workshop',
		'lis-digital-lab.jpg'               => 'Students working in the digital library laboratory',
		'postgraduate-defence.jpg'          => 'A postgraduate candidate presenting research to a panel',
		'postgraduate-research-seminar.jpg' => 'Postgraduate researchers at a seminar',
		'records-data-stewardship.jpg'      => 'Records being organised in an archive',
		'research-showcase.jpg'             => 'Students presenting research posters',
		'student-leadership-campus.jpg'     => 'Students on campus',
	);
	foreach ( glob( TL_DIR . '/assets/media/*.jpg' ) as $path ) {
		$file = basename( $path );
		if ( ! empty( $media[ $file ] ) && get_post( $media[ $file ] ) ) {
			continue;
		}
		$tmp = wp_tempnam( $file );
		copy( $path, $tmp );
		$id = media_handle_sideload( array( 'name' => $file, 'tmp_name' => $tmp ), 0, isset( $alts[ $file ] ) ? $alts[ $file ] : '' );
		if ( is_wp_error( $id ) ) {
			wp_delete_file( $tmp );
			continue;
		}
		$alt = isset( $alts[ $file ] ) ? $alts[ $file ] : ( 0 === strpos( $file, 'lecturer-' ) ? __( 'Portrait of a lecturer', 'tasued-lis' ) : '' );
		update_post_meta( $id, '_wp_attachment_image_alt', $alt );
		update_post_meta( $id, '_tl_bundled', 1 );
		$media[ $file ] = $id;
	}
	update_option( 'tl_media', $media, false );
}

function tl_media_id( $file ) {
	$media = (array) get_option( 'tl_media', array() );
	return $file && isset( $media[ $file ] ) ? (int) $media[ $file ] : 0;
}

function tl_import_area_descriptions() {
	foreach ( tl_demo_area_descriptions() as $name => $desc ) {
		$t = get_term_by( 'name', $name, 'tl_area' );
		if ( $t && ! $t->description ) {
			wp_update_term( $t->term_id, 'tl_area', array( 'description' => $desc ) );
		}
	}
}

/* ---------------------------------------------------------------------
 * Records
 * ------------------------------------------------------------------- */

/**
 * Creates a sample record unless one with the same title exists.
 */
function tl_demo_insert( $type, $title, $args = array(), $meta = array(), $terms = array(), $image = '' ) {
	$existing = get_posts( array( 'post_type' => $type, 'title' => $title, 'post_status' => 'any', 'numberposts' => 1, 'fields' => 'ids' ) );
	if ( $existing ) {
		return (int) $existing[0];
	}
	$id = wp_insert_post( array_merge( array( 'post_type' => $type, 'post_title' => $title, 'post_status' => 'publish', 'comment_status' => 'closed', 'ping_status' => 'closed' ), $args ) );
	if ( is_wp_error( $id ) || ! $id ) {
		return 0;
	}
	update_post_meta( $id, '_tl_demo', 1 );
	foreach ( $meta as $k => $v ) {
		if ( '' !== $v && null !== $v && array() !== $v ) {
			update_post_meta( $id, '_tl_' . $k, $v );
		}
	}
	foreach ( $terms as $tax => $names ) {
		$ids = array();
		foreach ( (array) $names as $n ) {
			$t = get_term_by( 'name', $n, $tax );
			if ( ! $t ) {
				$new = wp_insert_term( $n, $tax );
				$t   = is_wp_error( $new ) ? null : get_term( $new['term_id'], $tax );
			}
			if ( $t ) {
				$ids[] = (int) $t->term_id;
			}
		}
		if ( $ids ) {
			wp_set_object_terms( $id, $ids, $tax );
		}
	}
	if ( $image && tl_media_id( $image ) ) {
		set_post_thumbnail( $id, tl_media_id( $image ) );
	}
	return $id;
}

function tl_days( $offset ) {
	return wp_date( 'Y-m-d', strtotime( $offset, current_time( 'timestamp' ) ) );
}

function tl_import_records() {
	$people = array();
	$lines  = function ( $v ) { return is_array( $v ) ? implode( "\n", $v ) : (string) $v; };

	foreach ( tl_demo_people() as $p ) {
		$people[ $p['title'] ] = tl_demo_insert(
			'tl_person',
			$p['title'],
			array( 'post_content' => isset( $p['bio'] ) ? '<p>' . $p['bio'] . '</p>' : '', 'menu_order' => isset( $p['order'] ) ? $p['order'] : 0 ),
			array(
				'position'    => isset( $p['position'] ) ? $p['position'] : '',
				'rank'        => isset( $p['rank'] ) ? $p['rank'] : '',
				'education'   => isset( $p['education'] ) ? $lines( $p['education'] ) : '',
				'interests'   => isset( $p['interests'] ) ? $lines( $p['interests'] ) : '',
				'courses'     => isset( $p['courses'] ) ? $lines( $p['courses'] ) : '',
				'projects'    => isset( $p['projects'] ) ? $lines( $p['projects'] ) : '',
				'memberships' => isset( $p['memberships'] ) ? $lines( $p['memberships'] ) : '',
				'awards'      => isset( $p['awards'] ) ? $lines( $p['awards'] ) : '',
				'supervises'  => ! empty( $p['supervises'] ) ? '1' : '',
				'featured'    => ! empty( $p['featured'] ) ? '1' : '',
				'programme'   => isset( $p['programme'] ) ? $p['programme'] : '',
				'entry_year'  => isset( $p['entry_year'] ) ? $p['entry_year'] : '',
				'topic'       => isset( $p['topic'] ) ? $p['topic'] : '',
				'term'        => isset( $p['term'] ) ? $p['term'] : '',
				'consent'     => '1',
			),
			array( 'tl_group' => $p['group'], 'tl_area' => isset( $p['areas'] ) ? $p['areas'] : array() ),
			isset( $p['image'] ) ? $p['image'] : ''
		);
	}
	// Sample lecturers: profile buttons open a search for the name until real profile links are added.
	foreach ( tl_demo_people() as $p ) {
		if ( 'Lecturers' !== $p['group'] || empty( $people[ $p['title'] ] ) || ! tl_is_demo( $people[ $p['title'] ] ) ) {
			continue;
		}
		$q = rawurlencode( preg_replace( '/^(Prof|Dr|Mrs|Mr)\.\s+/', '', $p['title'] ) . ' library information science' );
		foreach ( array( 'scholar' => 'https://scholar.google.com/scholar?q=' . $q, 'orcid' => 'https://orcid.org/orcid-search/search?searchQuery=' . $q, 'researchgate' => 'https://www.researchgate.net/search?q=' . $q, 'linkedin' => 'https://www.linkedin.com/search/results/all/?keywords=' . $q ) as $k => $url ) {
			if ( ! get_post_meta( $people[ $p['title'] ], '_tl_' . $k, true ) ) {
				update_post_meta( $people[ $p['title'] ], '_tl_' . $k, $url );
			}
		}
	}
	foreach ( tl_demo_people() as $p ) {
		if ( ! empty( $p['supervisor'] ) && ! empty( $people[ $p['supervisor'] ] ) && ! get_post_meta( $people[ $p['title'] ], '_tl_supervisor', true ) ) {
			update_post_meta( $people[ $p['title'] ], '_tl_supervisor', $people[ $p['supervisor'] ] );
		}
	}

	$levels = array( 'Undergraduate project' => array( '400 Level' ), "Master's dissertation" => array( "Master's (MLIS)" ), 'PhD thesis' => array( 'PhD' ) );
	foreach ( tl_demo_research() as $r ) {
		tl_demo_insert(
			'tl_research',
			$r['title'],
			array(),
			array( 'researcher' => $r['researcher'], 'research_type' => $r['research_type'], 'year' => $r['year'], 'supervisor' => isset( $people[ $r['supervisor'] ] ) ? $people[ $r['supervisor'] ] : '', 'status' => $r['status'], 'abstract' => $r['abstract'], 'keywords' => $r['keywords'], 'consent' => '1' ),
			array( 'tl_area' => $r['areas'], 'tl_level' => $levels[ $r['research_type'] ] )
		);
	}

	foreach ( tl_demo_publications() as $pub ) {
		tl_demo_insert(
			'tl_publication',
			$pub[0],
			array(),
			array( 'pub_type' => $pub[2], 'year' => $pub[3], 'authors' => preg_replace( '/^(Prof|Dr|Mrs|Mr)\.\s+/', '', $pub[1] ), 'people' => isset( $people[ $pub[1] ] ) ? (string) $people[ $pub[1] ] : '', 'citation' => $pub[5], 'abstract' => '' ),
			array( 'tl_area' => array( $pub[4] ) )
		);
	}

	foreach ( tl_demo_projects() as $i => $pr ) {
		$leads = array_filter( array_map( function ( $n ) use ( $people ) { return isset( $people[ $n ] ) ? $people[ $n ] : 0; }, $pr['leads'] ) );
		tl_demo_insert(
			'tl_project',
			$pr['title'],
			array( 'post_content' => $pr['content'], 'post_excerpt' => $pr['excerpt'], 'menu_order' => $i ),
			array(
				'status'     => $pr['status'],
				'period'     => $pr['period'],
				'leads'      => implode( ',', $leads ),
				'objectives' => isset( $pr['objectives'] ) ? $pr['objectives'] : '',
				'activities' => isset( $pr['activities'] ) ? $pr['activities'] : '',
				'partners'   => isset( $pr['partners'] ) ? $pr['partners'] : '',
				'team'       => isset( $pr['team'] ) ? $pr['team'] : '',
				'outcomes'   => isset( $pr['outcomes'] ) ? $pr['outcomes'] : '',
				'featured'   => ! empty( $pr['featured'] ) ? '1' : '',
				'gallery'    => 'Indigenous Knowledge Project' === $pr['title'] ? implode( ',', array_filter( array( tl_media_id( 'indigenous-knowledge.jpg' ), tl_media_id( 'digital-archive.jpg' ), tl_media_id( 'records-data-stewardship.jpg' ) ) ) ) : '',
			),
			array( 'tl_area' => $pr['areas'] ),
			$pr['image']
		);
	}

	foreach ( tl_demo_events() as $e ) {
		tl_demo_insert(
			'tl_event',
			$e[0],
			array( 'post_content' => '<p>' . $e[7] . '</p>', 'post_excerpt' => $e[7] ),
			array( 'date' => tl_days( $e[1] ), 'time' => $e[2], 'venue' => $e[3], 'audience' => $e[5], 'mode' => 'Online and on campus' === $e[3] ? 'Hybrid' : 'In person', 'organiser' => tl_opt( 'department' ) ),
			array( 'tl_event_type' => array( $e[4] ) ),
			$e[6]
		);
	}

	foreach ( tl_demo_posts() as $n ) {
		$date = wp_date( 'Y-m-d H:i:s', current_time( 'timestamp' ) - $n[2] * DAY_IN_SECONDS );
		tl_demo_insert( 'post', $n[0], array( 'post_content' => $n[5], 'post_excerpt' => $n[4], 'post_date' => $date ), array(), array( 'category' => array( $n[1] ), 'tl_area' => $n[6] ? array( $n[6] ) : array() ), $n[3] );
	}

	foreach ( tl_demo_discover_posts() as $n ) {
		$date = wp_date( 'Y-m-d H:i:s', current_time( 'timestamp' ) - $n[1] * DAY_IN_SECONDS );
		tl_demo_insert( 'post', $n[0], array( 'post_content' => $n[4], 'post_excerpt' => $n[3], 'post_date' => $date ), array(), array( 'category' => array( 'Discover LIS' ) ), $n[2] );
	}

	foreach ( tl_demo_achievements() as $a ) {
		tl_demo_insert( 'tl_achievement', $a[0], array( 'post_content' => '<p>' . __( 'The department congratulates our student and staff achievers. Full details of the award, the awarding organisation and the date are shown on this page.', 'tasued-lis' ) . '</p>' ), array( 'person_name' => $a[1], 'person' => isset( $people[ $a[1] ] ) ? $people[ $a[1] ] : '', 'who' => $a[2], 'level' => $a[3], 'organisation' => $a[5], 'date' => tl_days( $a[6] ), 'consent' => '1' ), array( 'tl_award_type' => array( $a[4] ) ), $a[7] );
	}

	foreach ( tl_demo_graduates() as $g ) {
		tl_demo_insert( 'tl_graduate', $g[0], array(), array( 'year' => $g[1], 'class' => $g[2], 'now' => $g[3], 'advice' => $g[4], 'consent' => '1' ) );
	}

	$alumni_img = array( 'records-data-stewardship.jpg', 'digital-archive.jpg', 'lis-careers-workshop.jpg' );
	foreach ( tl_demo_alumni() as $ai => $al ) {
		tl_demo_insert( 'tl_alumni', $al[0], array( 'post_content' => '<p>' . $al[6] . '</p>' ), array( 'name' => $al[1], 'grad_year' => $al[2], 'role' => $al[3], 'organisation' => $al[4], 'sector' => $al[5], 'quote' => $al[6], 'skills' => $al[7], 'journey' => __( 'After graduating, a SIWES placement led to a first job and steady growth into the current role.', 'tasued-lis' ), 'advice' => __( 'Take SIWES seriously, build your network early and keep learning new tools.', 'tasued-lis' ), 'consent' => '1' ), array(), isset( $alumni_img[ $ai ] ) ? $alumni_img[ $ai ] : '' );
	}

	foreach ( tl_demo_opportunities() as $o ) {
		tl_demo_insert( 'tl_opportunity', $o[0], array( 'post_content' => '<p>' . $o[6] . '</p><p>' . __( 'Always apply through the official link. Never pay an application fee to an unverified recruiter.', 'tasued-lis' ) . '</p>', 'post_excerpt' => $o[6] ), array( 'organisation' => $o[2], 'location' => $o[3], 'deadline' => tl_days( $o[4] ), 'eligibility' => $o[5] ), array( 'tl_opp_type' => array( $o[1] ) ) );
	}

	// Job details (also filled in on sample jobs imported before these fields existed).
	foreach ( tl_demo_job_details() as $title => $fields ) {
		$found = get_posts( array( 'post_type' => 'tl_opportunity', 'title' => $title, 'numberposts' => 1, 'post_status' => 'any', 'fields' => 'ids' ) );
		if ( $found && tl_is_demo( $found[0] ) ) {
			foreach ( $fields as $k => $v ) {
				if ( ! get_post_meta( $found[0], '_tl_' . $k, true ) ) {
					update_post_meta( $found[0], '_tl_' . $k, $v );
				}
			}
		}
	}

	foreach ( tl_demo_collections() as $c ) {
		tl_demo_insert( 'tl_collection', $c[0], array( 'post_content' => '<p>' . __( 'Part of the department’s digital collections. The catalogue record lists what the item shows, who created it and how it may be used.', 'tasued-lis' ) . '</p>' ), array( 'item_type' => $c[1], 'date_text' => $c[3], 'access' => $c[5], 'language' => $c[6], 'yoruba' => $c[7], 'rights' => '© ' . tl_opt( 'short_name' ) . '. ' . __( 'Shared with permission.', 'tasued-lis' ), 'creators' => __( 'Department of Library and Information Science', 'tasued-lis' ) ), array( 'tl_collection_set' => array( $c[2] ), 'tl_area' => 'Yoruba' === $c[6] ? array( 'Indigenous Knowledge' ) : array() ), $c[4] );
	}

	foreach ( tl_demo_courses() as $i => $c ) {
		if ( in_array( $c[5], array( '100 Level', '200 Level', '300 Level', '400 Level' ), true ) ) {
			continue; // Undergraduate courses come from the official list (inc/official-data.php).
		}
		tl_demo_insert( 'tl_course', $c[1], array( 'menu_order' => $i ), array( 'code' => $c[0], 'units' => (string) $c[2], 'semester' => $c[3], 'status' => $c[4], 'description' => $c[6] ), array( 'tl_level' => array( $c[5] ), 'tl_area' => array( $c[7] ) ) );
	}

	foreach ( array_merge( tl_demo_faqs(), tl_demo_extra_faqs() ) as $i => $f ) {
		tl_demo_insert( 'tl_faq', $f[0], array( 'post_content' => $f[1], 'menu_order' => $i ), array(), array( 'tl_faq_group' => array( $f[2] ) ) );
	}

	foreach ( tl_demo_milestones() as $m ) {
		tl_demo_insert( 'tl_milestone', $m[1], array( 'post_content' => $m[2] ), array( 'year' => $m[0] ) );
	}
}

/**
 * Repository demo: more records, catalogue details, PDFs and statistics; the
 * Indigenous Knowledge collection for sale; purchase FAQs.
 */
function tl_import_repository_demo() {
	$person = function ( $title ) {
		$p = get_posts( array( 'post_type' => 'tl_person', 'title' => $title, 'numberposts' => 1, 'fields' => 'ids' ) );
		return $p ? (int) $p[0] : '';
	};
	$levels = array( 'Undergraduate project' => '400 Level', "Master's dissertation" => "Master's (MLIS)", 'PhD thesis' => 'PhD' );
	foreach ( tl_demo_more_research() as $r ) {
		tl_demo_insert( 'tl_research', $r[0], array(), array( 'researcher' => $r[1], 'research_type' => $r[2], 'year' => $r[3], 'supervisor' => $person( $r[5] ), 'status' => 'Completed', 'abstract' => $r[6], 'keywords' => $r[7], 'consent' => '1' ), array( 'tl_area' => $r[4], 'tl_level' => array( $levels[ $r[2] ] ) ) );
	}
	$pages = array( 'Undergraduate project' => array( 48, 92 ), "Master's dissertation" => array( 96, 168 ), 'PhD thesis' => array( 210, 320 ) );
	$items = get_posts( array( 'post_type' => 'tl_research', 'numberposts' => -1, 'meta_key' => '_tl_demo', 'meta_value' => '1', 'orderby' => 'ID', 'order' => 'ASC' ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
	foreach ( $items as $i => $p ) {
		$abs = (string) tl_meta( 'abstract', $p->ID );
		if ( strlen( $abs ) < 300 ) {
			$method = 'PhD thesis' === tl_meta( 'research_type', $p->ID ) ? 'The study adopted a mixed-methods design, combining a survey of respondents across selected institutions with in-depth interviews and document analysis.' : ( "Master's dissertation" === tl_meta( 'research_type', $p->ID ) ? 'A descriptive survey design was used; data were collected with a structured questionnaire and analysed with descriptive and inferential statistics.' : 'A descriptive survey design was adopted, and data were collected from a purposive sample using a structured questionnaire.' );
			$abs   .= ' ' . $method . ' Findings show that practice is uneven, with clear gaps in skills, policy and infrastructure, but also strong willingness among staff and users to improve. The study recommends targeted training, clearer institutional guidelines and better use of existing technology, and suggests areas for further research.';
			update_post_meta( $p->ID, '_tl_abstract', trim( $abs ) );
		}
		if ( tl_meta( 'file', $p->ID ) ) {
			continue;
		}
		mt_srand( $p->ID );
		$type = tl_meta( 'research_type', $p->ID );
		$rng  = isset( $pages[ $type ] ) ? $pages[ $type ] : array( 50, 90 );
		$meta = array(
			'date_issued' => tl_meta( 'year', $p->ID ) . '-' . str_pad( (string) mt_rand( 3, 11 ), 2, '0', STR_PAD_LEFT ) . '-' . str_pad( (string) mt_rand( 1, 28 ), 2, '0', STR_PAD_LEFT ),
			'pages'       => (string) mt_rand( $rng[0], $rng[1] ),
			'language'    => 'English',
			'licence'     => 0 === $i % 3 ? 'CC BY-NC 4.0' : 'All rights reserved',
			'access'      => 4 === $i % 7 ? 'Embargoed' : ( 6 === $i % 9 ? 'Restricted (on request)' : 'Open access' ),
			'consent'     => '1',
		);
		if ( 'Embargoed' === $meta['access'] ) {
			$meta['embargo'] = wp_date( 'Y-m-d', strtotime( '+10 months' ) );
		}
		foreach ( $meta as $k => $v ) {
			update_post_meta( $p->ID, '_tl_' . $k, $v );
		}
		$file = tl_pdf_attachment( sanitize_title( tl_meta( 'researcher', $p->ID ) . '-' . tl_meta( 'year', $p->ID ) . '-' . $p->post_title ) . '.pdf', $p->post_title, tl_demo_thesis_blocks( $p ), tl_opt( 'short_name' ) . ' Institutional Repository - ' . tl_repo_id( $p ) );
		if ( $file ) {
			update_post_meta( $p->ID, '_tl_file', $file );
		}
		update_post_meta( $p->ID, '_tl_downloads', mt_rand( 12, 380 ) );
		update_post_meta( $p->ID, '_tl_views', mt_rand( 60, 1400 ) );
	}
	foreach ( get_posts( array( 'post_type' => 'tl_publication', 'numberposts' => -1, 'meta_key' => '_tl_demo', 'meta_value' => '1' ) ) as $i => $p ) { // phpcs:ignore WordPress.DB.SlowDBQuery
		if ( tl_meta( 'file', $p->ID ) || $i > 5 ) {
			continue;
		}
		mt_srand( $p->ID );
		$blocks = array( array( 'small', tl_meta( 'pub_type', $p->ID ) . ' - ' . tl_meta( 'year', $p->ID ) ), array( 'gap', 20 ), array( 'h1', $p->post_title ), array( 'p', implode( ', ', tl_lines( tl_meta( 'authors', $p->ID ) ) ) . ', ' . tl_opt( 'department' ) . ', ' . tl_opt( 'university' ) ), array( 'h2', 'Abstract' ), array( 'p', 'This paper examines ' . strtolower( $p->post_title ) . ' in the Nigerian context, drawing on survey and interview data, and offers recommendations for libraries and information services.' ), array( 'small', 'Author’s accepted manuscript, shared in the departmental repository.' ) );
		$file   = tl_pdf_attachment( sanitize_title( $p->post_title ) . '.pdf', $p->post_title, $blocks, tl_opt( 'short_name' ) . ' Institutional Repository' );
		if ( $file ) {
			update_post_meta( $p->ID, '_tl_file', $file );
			update_post_meta( $p->ID, '_tl_access', 'Open access' );
			update_post_meta( $p->ID, '_tl_licence', 'CC BY 4.0' );
		}
		update_post_meta( $p->ID, '_tl_downloads', mt_rand( 20, 260 ) );
		update_post_meta( $p->ID, '_tl_views', mt_rand( 80, 900 ) );
	}
	// Indigenous Knowledge collection for sale.
	$ik = get_posts( array( 'post_type' => 'tl_project', 'title' => 'Indigenous Knowledge Project', 'numberposts' => 1 ) );
	if ( $ik && ! tl_meta( 'price', $ik[0]->ID ) ) {
		$id = $ik[0]->ID;
		foreach ( tl_demo_ik_sale() as $k => $v ) {
			update_post_meta( $id, '_tl_' . $k, $v );
		}
		$full   = tl_pdf_attachment( 'ijebu-indigenous-knowledge-full-collection.pdf', 'Indigenous Knowledge of the Ijebu: full collection', tl_demo_ik_blocks( true ), 'Indigenous Knowledge Project - licensed copy', true );
		$sample = tl_pdf_attachment( 'ijebu-indigenous-knowledge-preview.pdf', 'Indigenous Knowledge of the Ijebu: free preview', tl_demo_ik_blocks( false ), 'Indigenous Knowledge Project - free preview' );
		update_post_meta( $id, '_tl_sale_file', $full );
		update_post_meta( $id, '_tl_sample_file', $sample );
	}
	$g = 'Indigenous Knowledge collection';
	foreach ( array(
		array( 'What do I get when I buy the Indigenous Knowledge collection?', 'A PDF with the full project report, the transcripts of 40 oral history interviews in Yoruba and English, the photograph catalogue, a glossary of Yoruba terms and teaching notes. A free preview is available before you buy.' ),
		array( 'How do I receive the download?', 'Straight after payment you see a download button, and the same link is emailed to you. It works for 14 days and up to five downloads.' ),
		array( 'How can I pay?', 'Payments are processed securely by Paystack: debit or credit card, bank transfer or USSD. The department never sees your card details.' ),
		array( 'Can I share or publish the material?', 'You may use it for study, research and teaching with acknowledgement. Please do not redistribute, resell or publish the transcripts or photographs without written permission: they belong to the communities who shared them.' ),
		array( 'Where does the money go?', 'Part of every purchase supports the contributing communities, and the rest funds digitisation, transcription and student fieldwork for the project.' ),
	) as $i => $f ) {
		tl_demo_insert( 'tl_faq', $f[0], array( 'post_content' => $f[1], 'menu_order' => 100 + $i ), array(), array( 'tl_faq_group' => array( $g ) ) );
	}
	delete_transient( 'tl_repo_stats' );
}

/* ---------------------------------------------------------------------
 * Pages
 * ------------------------------------------------------------------- */

/**
 * Page tree: slug => array( title, parent slug ).
 */
function tl_page_tree() {
	return array(
		'home'                     => array( 'Home', '' ),
		'about'                    => array( 'About the Department', '' ),
		'history'                  => array( 'History and Former HODs', 'about' ),
		'hod-message'              => array( 'Head of Department’s Message', 'about' ),
		'facilities'               => array( 'Facilities', 'about' ),
		'leadership'               => array( 'Leadership and Accreditation', 'about' ),
		'partners'                 => array( 'Partners and Collaborations', 'about' ),
		'contact'                  => array( 'Contact Us', '' ),
		'programmes'               => array( 'Programmes', '' ),
		'undergraduate'            => array( 'Undergraduate Programme (BLIS)', 'programmes' ),
		'postgraduate'             => array( 'Postgraduate Study', 'programmes' ),
		'postgraduate-hub'         => array( 'Postgraduate Hub', 'programmes' ),
		'theses-and-dissertations' => array( 'Theses and Dissertations', 'programmes' ),
		'masters'                  => array( 'Master’s Programme (MLIS)', 'programmes' ),
		'phd'                      => array( 'PhD Programme', 'programmes' ),
		'curriculum'               => array( 'Curriculum by Level', 'programmes' ),
		'siwes'                    => array( 'SIWES and Practicum', 'programmes' ),
		'admissions'               => array( 'Admissions', '' ),
		'why-study-lis'            => array( 'Why Study LIS at TASUED?', 'admissions' ),
		'how-to-apply'             => array( 'How to Apply', 'admissions' ),
		'fees-and-scholarships'    => array( 'School Fees and Scholarships', 'admissions' ),
		'faqs'                     => array( 'Frequently Asked Questions', 'admissions' ),
		'careers'                  => array( 'What Can I Do With an LIS Degree?', '' ),
		'people'                   => array( 'People', '' ),
		'lecturers'                => array( 'Lecturers', '' ),
		'staff'                    => array( 'Administrative and Technical Staff', '' ),
		'postgraduate-students'    => array( 'PhD and Master’s Students', '' ),
		'student-leaders'          => array( 'Student Leaders', '' ),
		'research'                 => array( 'Research and Projects', '' ),
		'research-areas'           => array( 'Research Areas', 'research' ),
		'research-showcase'        => array( 'Research Repository', '' ),
		'publications'             => array( 'Publications', '' ),
		'projects'                 => array( 'Departmental Projects', '' ),
		'indigenous-knowledge'     => array( 'Indigenous Knowledge', 'research' ),
		'collections'              => array( 'Digital Collections', '' ),
		'students'                 => array( 'Students', '' ),
		'achievements'             => array( 'Achievements', '' ),
		'best-graduating-students' => array( 'Best Graduating Students', '' ),
		'opportunities'            => array( 'Opportunities', '' ),
		'events'                   => array( 'Events', '' ),
		'news'                     => array( 'News', '' ),
		'alumni'                   => array( 'Alumni and Careers', '' ),
		'alumni-stories'           => array( 'Alumni Stories', '' ),
		'alumni-registration'      => array( 'Alumni Registration', 'alumni' ),
		'career-resources'         => array( 'Career Resources', 'alumni' ),
		'jobs'                     => array( 'Job Opportunities', 'alumni' ),
		'mentoring'                => array( 'Mentoring', 'alumni' ),
		'give-back'                => array( 'Give Back', 'alumni' ),
		'discover-lis'             => array( 'Discover LIS', '' ),
		'resources'                => array( 'Resources', '' ),
		'downloads'                => array( 'Branding and Downloads', 'resources' ),
		'submit-news'              => array( 'Submit News', '' ),
		'accessibility'            => array( 'Accessibility', '' ),
		'privacy-policy'           => array( 'Privacy Policy', '' ),
	);
}

/** Elementor element id. */
function tl_el_id() {
	return substr( md5( uniqid( '', true ) . wp_rand() ), 0, 7 );
}

/** Repeater rows with ids. */
function tl_rows( $rows ) {
	foreach ( $rows as &$r ) {
		$r['_id'] = tl_el_id();
	}
	return $rows;
}

function tl_lnk( $slug ) {
	return array( 'url' => tl_page_url( $slug ), 'is_external' => '', 'nofollow' => '' );
}

function tl_ext( $url ) {
	return array( 'url' => $url, 'is_external' => 'on', 'nofollow' => '' );
}

/** One full-width Elementor container holding one widget. */
function tl_el( $widget, $settings = array() ) {
	return array(
		'id'       => tl_el_id(),
		'elType'   => 'container',
		'isInner'  => false,
		'settings' => array(
			'content_width' => 'full',
			'padding'       => array( 'unit' => 'px', 'top' => '0', 'right' => '0', 'bottom' => '0', 'left' => '0', 'isLinked' => true ),
			'flex_gap'      => array( 'unit' => 'px', 'size' => 0, 'column' => '0', 'row' => '0', 'isLinked' => true ),
		),
		'elements' => array(
			array(
				'id'         => tl_el_id(),
				'elType'     => 'widget',
				'widgetType' => $widget,
				'settings'   => $settings,
				'elements'   => array(),
			),
		),
	);
}

function tl_ph( $eyebrow, $title, $intro = '', $extra = array() ) {
	return tl_el( 'tl-page-header', array_merge( array( 'eyebrow' => '', 'title' => $title, 'intro' => $intro ), $extra ) );
}

function tl_img( $file ) {
	return array( 'url' => tl_media_id( $file ) ? wp_get_attachment_url( tl_media_id( $file ) ) : tl_asset( 'media/' . $file ), 'id' => tl_media_id( $file ) ? tl_media_id( $file ) : '' );
}

function tl_import_pages() {
	$ids = array();
	foreach ( tl_page_tree() as $slug => $d ) {
		$page = get_page_by_path( $d[1] ? $d[1] . '/' . $slug : $slug );
		if ( ! $page ) {
			$found = get_posts( array( 'post_type' => 'page', 'name' => $slug, 'post_status' => array( 'publish', 'draft', 'private' ), 'numberposts' => 1 ) );
			$page  = $found ? $found[0] : null;
		}
		if ( $page ) {
			$ids[ $slug ] = $page->ID;
			if ( 'privacy-policy' === $slug && 'publish' !== $page->post_status ) {
				wp_update_post( array( 'ID' => $page->ID, 'post_status' => 'publish', 'post_content' => tl_privacy_text() ) );
			}
			continue;
		}
		$ids[ $slug ] = wp_insert_post(
			array(
				'post_type'    => 'page',
				'post_title'   => $d[0],
				'post_name'    => $slug,
				'post_status'  => 'publish',
				'post_parent'  => $d[1] && isset( $ids[ $d[1] ] ) ? $ids[ $d[1] ] : 0,
				'post_content' => 'accessibility' === $slug ? tl_accessibility_text() : ( 'privacy-policy' === $slug ? tl_privacy_text() : '' ),
				'menu_order'   => count( $ids ),
			)
		);
		update_post_meta( $ids[ $slug ], '_tl_new_page', 1 );
	}
	// Best graduating students: kept as a draft until there are verified records to show.
	if ( ! empty( $ids['best-graduating-students'] ) && 'publish' === get_post_status( $ids['best-graduating-students'] ) && get_post_meta( $ids['best-graduating-students'], '_tl_new_page', true ) ) {
		wp_update_post( array( 'ID' => $ids['best-graduating-students'], 'post_status' => 'draft' ) );
	}
	update_option( 'show_on_front', 'page' );
	update_option( 'page_on_front', $ids['home'] );
	update_option( 'page_for_posts', $ids['news'] );
	update_option( 'wp_page_for_privacy_policy', $ids['privacy-policy'] );

	// Layouts only for pages this setup created (or that are still empty), never over your edits.
	foreach ( array_merge( tl_page_layouts(), tl_extra_layouts(), tl_final_layouts() ) as $slug => $elements ) {
		if ( empty( $ids[ $slug ] ) ) {
			continue;
		}
		$id = $ids[ $slug ];
		if ( get_post_meta( $id, '_elementor_data', true ) || ( ! get_post_meta( $id, '_tl_new_page', true ) && trim( get_post_field( 'post_content', $id ) ) ) ) {
			continue;
		}
		tl_save_elementor( $id, $elements, 'wp-page' );
	}
}

function tl_save_elementor( $id, $elements, $type = 'wp-page' ) {
	update_post_meta( $id, '_elementor_edit_mode', 'builder' );
	update_post_meta( $id, '_elementor_template_type', $type );
	update_post_meta( $id, '_elementor_version', defined( 'ELEMENTOR_VERSION' ) ? ELEMENTOR_VERSION : '3.0.0' );
	update_post_meta( $id, '_elementor_data', wp_slash( wp_json_encode( $elements ) ) );
	update_post_meta( $id, '_wp_page_template', 'default' );
	delete_post_meta( $id, '_elementor_css' );
}

/**
 * The Elementor layout of every page.
 */
function tl_page_layouts() {
	$apply  = tl_ext( tl_opt( 'admissions_url' ) );
	$pgs    = tl_ext( tl_opt( 'pg_school_url' ) );
	$cta    = function ( $title, $text, $b1, $l1, $b2 = '', $l2 = '', $tone = 'brand', $eyebrow = '' ) {
		return tl_el( 'tl-cta', array( 'tone' => $tone, 'eyebrow' => '', 'title' => $title, 'text' => $text, 'btn1_text' => $b1, 'btn1_link' => $l1, 'btn2_text' => $b2, 'btn2_link' => $l2 ? $l2 : tl_lnk( 'contact' ) ) );
	};
	$card   = function ( $icon, $title, $text, $link = '', $link_text = '', $extra = array() ) {
		return array_merge( array( 'icon' => $icon, 'title' => $title, 'text' => $text, 'link' => $link ? tl_lnk( $link ) : array( 'url' => '' ), 'link_text' => $link_text ), $extra );
	};
	$hod_text = '<p>On behalf of our lecturers, staff and students, I welcome you to the Department of Library and Information Science. We prepare graduates who understand how knowledge is created, organised, preserved and shared, and who can apply that understanding in libraries, schools, archives, businesses, technology companies and government.</p><p>We are committed to rigorous teaching, relevant research and practical training. Whether you are a prospective student, a parent, a current student, an alumnus or a partner, there is a place for you in our community.</p>';
	$sectors  = array(
		array( 'library', 'Libraries', 'Academic, public, school and special librarian' ),
		array( 'archive', 'Archives', 'Archivist, digital archivist' ),
		array( 'file-text', 'Records', 'Records manager and records officer in banks, courts, ministries, oil and gas' ),
		array( 'monitor', 'Technology', 'UX researcher, information architect, web content specialist' ),
		array( 'database', 'Data', 'Data librarian, research data specialist' ),
		array( 'network', 'Knowledge management', 'Knowledge manager, information manager' ),
		array( 'search-check', 'Research', 'Research librarian, research support specialist' ),
		array( 'book', 'Publishing and media', 'Metadata specialist, digital publishing specialist, media librarian' ),
		array( 'landmark', 'Government', 'Information officer, records officer, documentation officer' ),
		array( 'image', 'Museums and culture', 'Collections officer, documentation specialist' ),
		array( 'briefcase', 'Corporate', 'Competitive intelligence analyst, information specialist' ),
		array( 'school', 'Education', 'School media specialist, information literacy instructor, lecturer' ),
		array( 'layers', 'Digital preservation', 'Digital preservation specialist, digital collections specialist' ),
		array( 'compass', 'Content', 'Content strategist, taxonomy specialist' ),
	);
	$sector_cards = array();
	foreach ( $sectors as $s ) {
		$sector_cards[] = $card( $s[0], $s[1], $s[2] );
	}
	$programme_cards = tl_rows(
		array(
			array( 'image' => tl_img( 'tasued-lis-hero.jpg' ), 'tag' => '4 years · 3 years Direct Entry', 'title' => 'Bachelor of Library and Information Science (BLIS)', 'text' => 'Foundations, technology, SIWES placement and a final-year research project.', 'link' => tl_lnk( 'undergraduate' ), 'link_text' => 'Undergraduate programme' ),
			array( 'image' => tl_img( 'postgraduate-research-seminar.jpg' ), 'tag' => 'Coursework + dissertation', 'title' => 'Master of Library and Information Science (MLIS)', 'text' => 'Advanced study for librarians, archivists and information managers.', 'link' => tl_lnk( 'masters' ), 'link_text' => 'Master’s programme' ),
			array( 'image' => tl_img( 'postgraduate-defence.jpg' ), 'tag' => 'Research degree', 'title' => 'Doctor of Philosophy (PhD) in LIS', 'text' => 'Original research with experienced supervisors in fourteen research areas.', 'link' => tl_lnk( 'phd' ), 'link_text' => 'PhD programme' ),
		)
	);
	$why_cards = tl_rows(
		array(
			$card( 'monitor', 'Practical, technology-rich training', 'Cataloguing, digitisation, databases and digital libraries in a dedicated laboratory.' ),
			$card( 'briefcase', 'Real work experience', 'A six-month SIWES placement in libraries, archives, records units and information centres.' ),
			$card( 'search-check', 'Research-active lecturers', 'Learn from lecturers who publish, lead projects and supervise postgraduate research.' ),
			$card( 'leaf', 'Indigenous knowledge and heritage', 'Join projects that document community knowledge with care and respect.' ),
			$card( 'school', 'The strength of a university of education', 'TASUED’s teacher-education tradition makes our graduates confident teachers of information skills.' ),
			$card( 'users', 'A growing alumni network', 'Graduates working across Nigeria who mentor students and share opportunities.' ),
		)
	);
	$steps_apply = tl_rows(
		array(
			array( 'title' => 'Register for UTME', 'text' => 'Choose Tai Solarin Federal University of Education and Library and Information Science on your JAMB registration.' ),
			array( 'title' => 'Sit for the UTME', 'text' => 'Meet the cut-off mark set for the year. Direct Entry candidates apply through JAMB Direct Entry.' ),
			array( 'title' => 'Complete post-UTME screening', 'text' => 'Watch the official university portal for screening dates and upload your documents.' ),
			array( 'title' => 'Check the list and accept', 'text' => 'Check the admission list and accept your offer on JAMB CAPS.' ),
			array( 'title' => 'Pay and register', 'text' => 'Pay the acceptance fee and complete university and departmental registration.' ),
		)
	);
	$official = tl_el( 'tl-notice', array( 'tone' => 'gold', 'icon' => 'info', 'title' => 'Always check the official requirements', 'text' => 'Requirements, cut-off marks and fees are set by JAMB and the university each year. The official TASUED admissions page is the final authority. This page was last reviewed in ' . wp_date( 'F Y' ) . '.', 'link_text' => 'Official admissions page', 'link_url' => $apply ) );

	return array(
		'home'                     => array(
			tl_el( 'tl-ticker' ),
			tl_el(
				'tl-hero',
				array(
					'eyebrow'   => '{university} · {faculty}',
					'title'     => 'Department of Library and Information Science',
					'intro'     => 'We prepare graduates to organise, manage, preserve and share information in libraries, archives, records offices, schools, research institutions, government and technology companies.',
					'btn1_text' => 'How to apply',
					'btn1_link' => tl_lnk( 'how-to-apply' ),
					'btn2_text' => 'Our programmes',
					'btn2_link' => tl_lnk( 'programmes' ),
					'stats'     => tl_rows( array( array( 'value' => '3', 'label' => 'Degree programmes: BLIS, MLIS and PhD' ), array( 'value' => '14', 'label' => 'Research areas' ), array( 'value' => '6', 'label' => 'Months of SIWES work placement' ) ) ),
				)
			),
			tl_el( 'tl-text-media', array( 'eyebrow' => '', 'title' => 'What is Library and Information Science?', 'text' => '<p>Library and Information Science is about how information is created, organised, managed, preserved, discovered and used. Our students develop skills for careers in libraries, archives, records management, information management, technology, research, education, government and many other information-intensive industries.</p>', 'points' => "Libraries and archives\nRecords and data\nDigital and AI information services\nResearch and knowledge management", 'image' => tl_img( 'tasued-lis-hero.jpg' ), 'btn1_text' => 'Discover LIS', 'btn1_link' => tl_lnk( 'discover-lis' ), 'btn2_text' => 'What can I do with LIS?', 'btn2_link' => tl_lnk( 'careers' ), 'tl_pt' => 'xl' ) ),
			tl_el( 'tl-cards', array( 'eyebrow' => '', 'title' => 'Our programmes', 'intro' => 'From your first degree to doctoral research, with practical training throughout.', 'style' => 'image', 'items' => $programme_cards, 'link_text' => 'All programmes', 'link_url' => tl_lnk( 'programmes' ), 'tl_bg' => 'surface' ) ),
			tl_el( 'tl-cards', array( 'eyebrow' => '', 'title' => 'Why study LIS at TASUED', 'style' => 'line', 'cols' => '3', 'items' => $why_cards ) ),
			tl_el( 'tl-areas', array( 'eyebrow' => '', 'title' => 'Research areas', 'intro' => 'Each area brings together its lecturers, projects, student research, publications and news.', 'count' => 8, 'link_text' => 'All 14 research areas', 'link_url' => tl_lnk( 'research-areas' ) ) ),
			tl_el( 'tl-spotlight', array( 'eyebrow' => '', 'source' => 'tl_person', 'tl_bg' => 'tint' ) ),
			tl_el( 'tl-projects', array( 'count' => 4 ) ),
			tl_el( 'tl-research', array( 'count' => 3, 'tl_bg' => 'surface' ) ),
			tl_el( 'tl-news', array( 'count' => 5, 'layout' => 'feature' ) ),
			tl_el( 'tl-events', array( 'count' => 3, 'tl_bg' => 'brand', 'heading_align' => 'left' ) ),
			tl_el( 'tl-achievements', array( 'count' => 3 ) ),
			tl_el( 'tl-text-media', array( 'style' => 'message', 'eyebrow' => '', 'title' => 'Welcome from the Head of Department', 'text' => $hod_text, 'side' => 'left', 'image' => tl_img( 'student-leadership-campus.jpg' ), 'btn1_text' => 'Read the full message', 'btn1_link' => tl_lnk( 'hod-message' ), 'tl_bg' => 'cream' ) ),
			tl_el( 'tl-alumni', array( 'count' => 3, 'tl_bg' => 'tint' ) ),
			tl_el( 'tl-logos' ),
			$cta( 'Study Library and Information Science at TASUED', 'See what you need to apply, or ask the department a question.', 'How to apply', tl_lnk( 'how-to-apply' ), 'Contact us', tl_lnk( 'contact' ), 'brand', 'Admissions' ),
		),
		'about'                    => array(
			tl_ph( '', 'About TASUED LIS', 'A department preparing information professionals who organise, preserve and communicate knowledge for education, society and national development.', array( 'image' => tl_img( 'tasued-lis-hero.jpg' ), 'btn1_text' => 'Our history', 'btn1_link' => tl_lnk( 'history' ) ) ),
			tl_el( 'tl-text-media', array( 'eyebrow' => '', 'title' => 'About the department', 'text' => '<p>The Department of Library and Information Science is part of the Faculty of Education at Tai Solarin Federal University of Education, Ijagun, Ijebu-Ode. We offer undergraduate, master’s and doctoral programmes that combine professional practice, research and the university’s strength in teacher education.</p><p>Our graduates work in libraries, archives, records units, schools, universities, technology and media companies, NGOs and government across Nigeria.</p>', 'image' => tl_img( 'lis-digital-lab.jpg' ), 'points' => "BLIS, MLIS and PhD programmes\nPractical digital library laboratory\nSIWES placements across Nigeria\nIndigenous Knowledge Project" ) ),
			tl_el(
				'tl-cards',
				array(
					'eyebrow' => '',
					'title'   => 'Mission, vision and philosophy',
					'style'   => 'tile',
					'tl_bg'   => 'surface',
					'items'   => tl_rows(
						array(
							$card( 'compass', 'Mission', 'To produce competent, ethical and innovative information professionals through quality teaching, research and community service.' ),
							$card( 'star', 'Vision', 'To be a leading centre for library and information science education and research in Africa.' ),
							$card( 'heart', 'Philosophy', 'Information is a public good. Access to accurate, well-organised knowledge empowers people, strengthens institutions and sustains cultural heritage.' ),
						)
					),
				)
			),
			tl_el(
				'tl-cards',
				array(
					'eyebrow' => '',
					'title'   => 'Objectives',
					'style'   => 'number',
					'items'   => tl_rows(
						array(
							$card( '', 'Train graduates', 'For libraries, archives, records and information centres in every sector.' ),
							$card( '', 'Advance research', 'In information science, knowledge management and digital information.' ),
							$card( '', 'Preserve heritage', 'Document and promote indigenous knowledge with communities.' ),
							$card( '', 'Use technology well', 'Integrate technology, data and AI into information services responsibly.' ),
							$card( '', 'Serve communities', 'Support schools and communities through outreach and partnerships.' ),
							$card( '', 'Uphold standards', 'Meet the expectations of the NUC and the Librarians’ Registration Council of Nigeria.' ),
						)
					),
				)
			),
			tl_el( 'tl-text-media', array( 'style' => 'message', 'eyebrow' => '', 'title' => 'Message from the Head of Department', 'text' => $hod_text, 'side' => 'left', 'image' => tl_img( 'student-leadership-campus.jpg' ), 'btn1_text' => 'Read the full message', 'btn1_link' => tl_lnk( 'hod-message' ), 'tl_bg' => 'cream' ) ),
			tl_el(
				'tl-cards',
				array(
					'eyebrow' => '',
					'title'   => 'Leadership',
					'style'   => 'line',
					'cols'    => '3',
					'items'   => tl_rows(
						array(
							$card( '', '{hod}', 'Head of Department' ),
							$card( '', 'Postgraduate Coordinator', 'To be confirmed' ),
							$card( '', 'Undergraduate Coordinator', 'To be confirmed' ),
							$card( '', 'SIWES Coordinator', 'To be confirmed' ),
							$card( '', 'Examinations Officer', 'To be confirmed' ),
							$card( '', 'Former Heads of Department', 'See the record of past HODs on the History page.', 'history', 'History and former HODs' ),
						)
					),
				)
			),
			tl_el( 'tl-notice', array( 'tone' => 'info', 'icon' => 'check-circle', 'title' => 'Accreditation', 'text' => 'Programmes are accredited by the National Universities Commission (NUC), and graduates can register with the Librarians’ Registration Council of Nigeria (LRCN). Confirm the current status before publication.', 'link_text' => '', 'tl_pb' => 'l' ) ),
			tl_el( 'tl-stats', array( 'tl_bg' => 'brand' ) ),
			$cta( 'Visit the department', 'Visit the department in Ijagun, or send us a message.', 'Contact us', tl_lnk( 'contact' ), 'Facilities', tl_lnk( 'facilities' ), 'gold' ),
		),
		'history'                  => array(
			tl_ph( '', 'History and milestones', 'From the first BLIS students to doctoral research and the Indigenous Knowledge Project.' ),
			tl_el( 'tl-timeline', array( 'title' => '', 'eyebrow' => '' ) ),
			tl_el( 'tl-people', array( 'eyebrow' => '', 'title' => 'Former Heads of Department', 'groups' => array( 'former-heads-of-department' ), 'style' => 'compact', 'cols' => '3', 'count' => 50, 'link_text' => '', 'tl_bg' => 'surface' ) ),
			tl_el( 'tl-collections', array( 'title' => 'From the department archive', 'sets' => array( 'department-history', 'photo-archive' ), 'count' => 4 ) ),
		),
		'hod-message'              => array(
			tl_ph( '', 'Head of Department’s message' ),
			tl_el( 'tl-text-media', array( 'style' => 'message', 'eyebrow' => '', 'title' => 'Message from the Head of Department', 'text' => $hod_text . '<p>Explore this website to meet our lecturers, see our students’ research, follow our projects and news, and find out how to join us. If you have a question, our door is open.</p>', 'side' => 'left', 'image' => tl_img( 'student-leadership-campus.jpg' ), 'btn1_text' => 'Contact the department', 'btn1_link' => tl_lnk( 'contact' ) ) ),
		),
		'facilities'               => array(
			tl_ph( '', 'Our facilities', 'Spaces and tools for hands-on learning and research.' ),
			tl_el(
				'tl-cards',
				array(
					'style' => 'image',
					'items' => tl_rows(
						array(
							array( 'image' => tl_img( 'lis-digital-lab.jpg' ), 'title' => 'ICT and digital library laboratory', 'text' => 'Workstations for cataloguing, database and digitisation practice.' ),
							array( 'image' => tl_img( 'research-showcase.jpg' ), 'title' => 'Departmental library', 'text' => 'Reference collection, theses, dissertations and professional journals.' ),
							array( 'image' => tl_img( 'records-data-stewardship.jpg' ), 'title' => 'Archive and preservation workroom', 'text' => 'Handling, digitisation and conservation training.' ),
							array( 'image' => tl_img( 'digital-archive.jpg' ), 'title' => 'Cataloguing and classification room', 'text' => 'Practice with DDC, LCC and MARC records.' ),
							array( 'image' => tl_img( 'postgraduate-research-seminar.jpg' ), 'title' => 'Seminar room', 'text' => 'Postgraduate seminars, defences and guest lectures.' ),
							array( 'image' => tl_img( 'student-leadership-campus.jpg' ), 'title' => 'Student spaces', 'text' => 'Study areas and the LIS Students’ Association office.' ),
						)
					),
				)
			),
		),
		'contact'                  => array(
			tl_ph( '', 'Contact us', 'Questions about admission, postgraduate study, partnerships or the department? We are happy to help.' ),
			tl_el( 'tl-contact', array( 'eyebrow' => '', 'title' => 'Contact details', 'intro' => 'Visit the department office, email us, or use the form and the right person will reply.' ) ),
			tl_el( 'tl-faqs', array( 'count' => 4, 'group' => 'prospective-students-and-parents', 'tl_bg' => 'surface' ) ),
		),
		'programmes'               => array(
			tl_ph( '', 'Our programmes', 'Undergraduate, master’s and PhD study in Library and Information Science.', array( 'btn1_text' => 'How to apply', 'btn1_link' => tl_lnk( 'how-to-apply' ) ) ),
			tl_el( 'tl-cards', array( 'style' => 'image', 'items' => $programme_cards, 'title' => 'Degree programmes' ) ),
			tl_el(
				'tl-cards',
				array(
					'eyebrow' => '',
					'title'   => 'How you will learn',
					'style'   => 'icon',
					'cols'    => '4',
					'tl_bg'   => 'surface',
					'items'   => tl_rows(
						array(
							$card( 'book', 'Lectures and seminars', 'Core theory explained clearly, with discussion and case studies.' ),
							$card( 'monitor', 'Laboratory practice', 'Cataloguing, databases, digitisation and digital libraries.' ),
							$card( 'briefcase', 'SIWES placement', 'Six months in a real information workplace.', 'siwes', 'About SIWES' ),
							$card( 'search-check', 'Research project', 'Your own supervised study in the final year.', 'research-showcase', 'See student research' ),
						)
					),
				)
			),
			tl_el( 'tl-areas', array( 'style' => 'chips', 'eyebrow' => '', 'title' => 'Areas of study', 'link_text' => 'About each area', 'link_url' => tl_lnk( 'research-areas' ) ) ),
			tl_el( 'tl-courses', array( 'tl_bg' => 'surface', 'link_text' => '' ) ),
			$cta( 'Questions about our programmes?', 'Talk to the department, or read our frequently asked questions.', 'Read the FAQs', tl_lnk( 'faqs' ), 'Contact us', tl_lnk( 'contact' ) ),
		),
		'undergraduate'            => array(
			tl_ph( '', 'Bachelor of Library and Information Science (BLIS)', 'Four years (three for Direct Entry), with practical training and a final-year research project.', array( 'btn1_text' => 'How to apply', 'btn1_link' => tl_lnk( 'how-to-apply' ), 'btn2_text' => 'Curriculum', 'btn2_link' => tl_lnk( 'curriculum' ), 'image' => tl_img( 'tasued-lis-hero.jpg' ) ) ),
			tl_el( 'tl-text-media', array( 'eyebrow' => '', 'title' => 'About the programme', 'text' => '<p>You study the core of LIS (organising information, information services, records and archives, information retrieval and management) alongside education courses and electives. Practical work runs through every level.</p>', 'points' => "Degree awarded: BLIS\nDuration: 4 years (UTME), 3 years (Direct Entry)\nSIWES placement in 300 level\nFinal-year research project\nTeaching practice strengths of TASUED\nRoute to LRCN registration", 'image' => tl_img( 'lis-digital-lab.jpg' ) ) ),
			tl_el(
				'tl-cards',
				array(
					'eyebrow' => '',
					'title'   => 'From 100 to 400 level',
					'style'   => 'number',
					'cols'    => '4',
					'tl_bg'   => 'surface',
					'items'   => tl_rows(
						array(
							$card( '', '100 Level', 'Foundations of LIS, libraries and society, information literacy.' ),
							$card( '', '200 Level', 'Cataloguing, reference services and ICT in libraries.' ),
							$card( '', '300 Level', 'Records and archives, digital libraries and SIWES placement.' ),
							$card( '', '400 Level', 'Information retrieval, management and your research project.' ),
						)
					),
				)
			),
			tl_el( 'tl-courses', array( 'levels' => array( '100-level', '200-level', '300-level', '400-level' ) ) ),
			tl_el(
				'tl-cards',
				array(
					'eyebrow' => '',
					'title'   => 'By graduation you will be able to',
					'style'   => 'line',
					'tl_bg'   => 'tint',
					'items'   => tl_rows(
						array(
							$card( '', 'Organise information', 'Describe, classify and index resources using international standards.' ),
							$card( '', 'Serve users', 'Help people find, evaluate and use information effectively.' ),
							$card( '', 'Manage records', 'Run records and archives across their lifecycle.' ),
							$card( '', 'Use technology', 'Apply library systems, databases and digital tools.' ),
							$card( '', 'Do research', 'Plan, carry out and report an independent study.' ),
							$card( '', 'Act ethically', 'Respect privacy, copyright, consent and community knowledge.' ),
						)
					),
				)
			),
			$cta( 'Start your BLIS application', 'Follow the steps on How to apply and check the official requirements.', 'How to apply', tl_lnk( 'how-to-apply' ), 'Requirements', tl_lnk( 'admissions' ) ),
		),
		'postgraduate'             => array(
			tl_ph( '', 'Postgraduate study', 'Master’s and PhD research with experienced supervisors.', array( 'btn1_text' => 'Postgraduate School', 'btn1_link' => $pgs ) ),
			tl_el( 'tl-cards', array( 'style' => 'image', 'cols' => '2', 'items' => tl_rows( array_slice( $programme_cards, 1 ) ) ) ),
			tl_el( 'tl-people', array( 'eyebrow' => '', 'title' => 'Supervisors', 'intro' => 'Lecturers open to postgraduate supervision, with their research areas.', 'supervisors' => 'yes', 'groups' => array(), 'count' => 50, 'tl_bg' => 'surface', 'link_text' => '' ) ),
			tl_el( 'tl-research', array( 'title' => 'Postgraduate research', 'types' => array( "Master's dissertation", 'PhD thesis' ), 'count' => 6 ) ),
			tl_el( 'tl-faqs', array( 'group' => 'postgraduate-study', 'tl_bg' => 'surface' ) ),
			$official,
		),
		'masters'                  => array(
			tl_ph( '', 'Master of Library and Information Science (MLIS)', 'Advanced coursework followed by a supervised dissertation.', array( 'btn1_text' => 'Apply through the Postgraduate School', 'btn1_link' => $pgs ) ),
			tl_el( 'tl-text-media', array( 'eyebrow' => '', 'title' => 'About the programme', 'text' => '<p>The MLIS is for graduates who want to lead libraries, archives and information services, or go on to doctoral research. Coursework covers advanced information organisation, research methods and specialist electives.</p>', 'points' => "Entry: a bachelor’s degree in LIS or a related field (see official requirements)\nCoursework then dissertation\nSupervision in 14 research areas", 'image' => tl_img( 'postgraduate-research-seminar.jpg' ) ) ),
			tl_el( 'tl-courses', array( 'levels' => array( 'masters-mlis' ), 'tl_bg' => 'surface' ) ),
			tl_el( 'tl-research', array( 'title' => 'Recent master’s dissertations', 'types' => array( "Master's dissertation" ), 'count' => 3 ) ),
			tl_el( 'tl-people', array( 'title' => 'Master’s students', 'groups' => array( 'masters-students' ), 'style' => 'compact', 'cols' => '3', 'count' => 30, 'link_text' => '', 'tl_bg' => 'surface' ) ),
		),
		'phd'                      => array(
			tl_ph( '', 'PhD in Library and Information Science', 'Original research, seminars and a thesis, guided by experienced supervisors.', array( 'btn1_text' => 'Apply through the Postgraduate School', 'btn1_link' => $pgs ) ),
			tl_el( 'tl-steps', array( 'eyebrow' => '', 'title' => 'PhD stages', 'items' => tl_rows( array( array( 'title' => 'Coursework', 'text' => 'Advanced seminars and research methods.' ), array( 'title' => 'Proposal defence', 'text' => 'Present your research plan to the department.' ), array( 'title' => 'Research and seminars', 'text' => 'Collect and analyse data, presenting progress regularly.' ), array( 'title' => 'Thesis and defence', 'text' => 'Submit your thesis and defend it before examiners.' ) ) ) ) ),
			tl_el( 'tl-people', array( 'eyebrow' => '', 'title' => 'Supervisors', 'supervisors' => 'yes', 'groups' => array(), 'count' => 50, 'tl_bg' => 'surface', 'link_text' => '' ) ),
			tl_el( 'tl-research', array( 'title' => 'PhD theses', 'types' => array( 'PhD thesis' ), 'count' => 6 ) ),
			tl_el( 'tl-people', array( 'title' => 'Current PhD students', 'groups' => array( 'phd-students' ), 'style' => 'compact', 'cols' => '3', 'count' => 30, 'link_text' => '', 'tl_bg' => 'surface' ) ),
		),
		'curriculum'               => array(
			tl_ph( '', 'Curriculum by level', 'Every course by level, with its code, a short plain-language description and whether it is compulsory, required, elective or vocational.' ),
			tl_el( 'tl-courses', array( 'title' => '', 'eyebrow' => '' ) ),
		),
		'siwes'                    => array(
			tl_ph( '', 'SIWES and practicum', 'Real-world experience in libraries, archives and information centres.' ),
			tl_el( 'tl-text-media', array( 'eyebrow' => '', 'title' => 'About SIWES', 'text' => '<p>In 300 level, students complete a six-month placement supervised by an industry supervisor and a departmental lecturer, followed by a report and defence.</p>', 'image' => tl_img( 'records-data-stewardship.jpg' ) ) ),
			tl_el( 'tl-steps', array( 'eyebrow' => '', 'title' => 'The SIWES process', 'layout' => 'list', 'tl_width' => 'medium', 'tl_bg' => 'surface', 'items' => tl_rows( array( array( 'title' => 'Orientation', 'text' => 'Learn what to expect and how you will be assessed.' ), array( 'title' => 'Find a placement', 'text' => 'Choose an approved organisation with help from the SIWES Coordinator.' ), array( 'title' => 'Work and log', 'text' => 'Keep your logbook up to date with weekly tasks and reflections.' ), array( 'title' => 'Supervision visits', 'text' => 'A lecturer visits or calls to check progress.' ), array( 'title' => 'Report and defence', 'text' => 'Write your report and present what you learned.' ) ) ) ) ),
			tl_el(
				'tl-cards',
				array(
					'eyebrow' => '',
					'title'   => 'Typical placements',
					'cols'    => '3',
					'items'   => tl_rows(
						array(
							$card( 'library', 'Academic and public libraries', 'University, polytechnic and state libraries.' ),
							$card( 'school', 'School libraries', 'Primary and secondary school libraries and resource centres.' ),
							$card( 'archive', 'Archives and records units', 'National and state archives, ministries, courts and banks.' ),
							$card( 'book', 'Media and publishing houses', 'Newsrooms, broadcasters and publishers.' ),
							$card( 'database', 'ICT and data units', 'Organisations managing data and digital content.' ),
							$card( 'landmark', 'Government agencies', 'Information and documentation offices.' ),
						)
					),
				)
			),
			tl_el( 'tl-opportunities', array( 'title' => 'Current placements', 'types' => array( 'internship-and-siwes' ), 'count' => 3, 'tl_bg' => 'surface' ) ),
		),
		'admissions'               => array(
			tl_ph( '', 'Admissions', 'Everything students and parents need to know about applying.', array( 'btn1_text' => 'How to apply', 'btn1_link' => tl_lnk( 'how-to-apply' ), 'btn2_text' => 'Official admissions page', 'btn2_link' => $apply ) ),
			tl_el(
				'tl-cards',
				array(
					'eyebrow' => '',
					'title'   => 'Admission requirements',
					'style'   => 'icon',
					'items'   => tl_rows(
						array(
							$card( 'school', 'UTME', 'For school leavers applying through JAMB.', '', '', array( 'points' => tl_official_admission()['utme'] ) ),
							$card( 'graduation', 'Direct Entry', 'For candidates with A’Level, NCE or a Diploma in Library Studies.', '', '', array( 'points' => tl_official_admission()['de'] ) ),
							$card( 'award', 'Postgraduate', 'For MLIS and PhD applicants.', 'postgraduate', 'Postgraduate study', array( 'points' => "MLIS: a bachelor’s degree in LIS or a related field\nPhD: an MLIS and a research proposal\nApply through the Postgraduate School" ) ),
						)
					),
				)
			),
			$official,
			tl_el( 'tl-steps', array( 'title' => 'How to apply', 'items' => $steps_apply, 'tl_bg' => 'surface', 'link_text' => 'Step-by-step guide', 'link_url' => tl_lnk( 'how-to-apply' ) ) ),
			tl_el( 'tl-faqs', array( 'group' => 'prospective-students-and-parents', 'count' => 6, 'link_text' => 'All questions', 'link_url' => tl_lnk( 'faqs' ) ) ),
			tl_el( 'tl-person-card', array( 'title' => 'Admissions contact', 'tl_width' => 'medium', 'tl_pt' => 's', 'tl_pb' => 'l' ) ),
			$cta( 'What can I do with an LIS degree?', 'Explore the careers and sectors open to our graduates.', 'Explore careers', tl_lnk( 'careers' ), 'Why study LIS', tl_lnk( 'why-study-lis' ), 'gold' ),
		),
		'why-study-lis'            => array(
			tl_ph( '', 'Why study LIS at TASUED?', 'A plain explanation for students and parents.' ),
			tl_el( 'tl-text-media', array( 'eyebrow' => '', 'title' => 'What is LIS?', 'text' => '<p>LIS connects people with information. It touches technology (search, databases, AI), education (teaching information skills), research (helping researchers find and share knowledge), government and business (records and information management) and culture (archives, museums and heritage).</p><p>Every organisation runs on information, which is why LIS graduates find work in so many places.</p>', 'image' => tl_img( 'lis-careers-workshop.jpg' ), 'btn1_text' => 'What can I do with LIS?', 'btn1_link' => tl_lnk( 'careers' ) ) ),
			tl_el( 'tl-cards', array( 'eyebrow' => '', 'title' => 'Why TASUED LIS', 'style' => 'tile', 'items' => $why_cards, 'tl_bg' => 'surface' ) ),
			tl_el( 'tl-alumni', array( 'count' => 3 ) ),
			$cta( 'Apply now', 'Follow the steps and check the official requirements.', 'How to apply', tl_lnk( 'how-to-apply' ), 'Ask a question', tl_lnk( 'contact' ) ),
		),
		'how-to-apply'             => array(
			tl_ph( '', 'How to apply', 'A simple step-by-step guide.', array( 'btn1_text' => 'Official admissions page', 'btn1_link' => $apply ) ),
			tl_el( 'tl-steps', array( 'eyebrow' => '', 'title' => 'How to apply', 'items' => $steps_apply ) ),
			$official,
			tl_el( 'tl-person-card', array( 'title' => 'Admissions contact', 'tl_width' => 'medium', 'tl_pt' => 'm', 'tl_pb' => 'm' ) ),
			tl_el( 'tl-faqs', array( 'count' => 6, 'tl_bg' => 'surface' ) ),
		),
		'fees-and-scholarships'    => array(
			tl_ph( '', 'School fees and scholarships', 'Official fee information and scholarships relevant to LIS students.' ),
			tl_el( 'tl-notice', array( 'tone' => 'gold', 'icon' => 'info', 'title' => 'School fees', 'text' => 'Fees are set by the university and change from session to session. Always use the official university information.', 'link_text' => 'Official fee information', 'link_url' => tl_ext( tl_opt( 'university_url' ) ), 'tl_pt' => 'l' ) ),
			tl_el( 'tl-opportunities', array( 'title' => 'Scholarships and awards', 'types' => array( 'scholarship' ), 'count' => 20, 'hide_closed' => '' ) ),
		),
		'faqs'                     => array(
			tl_ph( '', 'Frequently asked questions', 'Answers for prospective students, parents, current students and alumni.' ),
			tl_el( 'tl-faqs', array( 'count' => 50, 'layout' => 'stack', 'title' => '', 'eyebrow' => '', 'link_text' => '', 'tl_width' => 'medium' ) ),
			$cta( 'Still have a question?', 'Send it to the department and we will reply by email.', 'Contact us', tl_lnk( 'contact' ), '', '', 'gold' ),
		),
		'careers'                  => array(
			tl_ph( '', 'What can I do with an LIS degree?', 'Far more than most people think. Every organisation runs on information.', array( 'image' => tl_img( 'lis-careers-workshop.jpg' ) ) ),
			tl_el( 'tl-cards', array( 'eyebrow' => '', 'title' => 'Career sectors', 'cols' => '4', 'items' => tl_rows( $sector_cards ) ) ),
			tl_el( 'tl-text-media', array( 'eyebrow' => '', 'title' => 'Where LIS graduates work', 'text' => '<p>LIS graduates work in universities, schools, public libraries, government agencies, banks, technology companies, research institutes, NGOs, archives, museums, publishing and media houses, hospitals, law firms, consulting firms and cultural institutions.</p><p>No degree guarantees a job, but LIS skills open many doors.</p>', 'points' => "Registration with the LRCN\nMembership of the Nigerian Library Association\nSIWES experience on your CV\nAlumni mentors in many sectors", 'image' => tl_img( 'records-data-stewardship.jpg' ), 'side' => 'left', 'tl_bg' => 'surface' ) ),
			tl_el( 'tl-alumni', array( 'count' => 3 ) ),
			tl_el( 'tl-opportunities', array( 'count' => 3, 'tl_bg' => 'tint' ) ),
			$cta( 'Study LIS at TASUED', 'See the programmes and how to apply.', 'Our programmes', tl_lnk( 'programmes' ), 'How to apply', tl_lnk( 'how-to-apply' ) ),
		),
		'people'                   => array(
			tl_ph( '', 'Our people', 'Lecturers, staff, postgraduate researchers and student leaders. Search by name, role or research interest.' ),
			tl_el( 'tl-people', array( 'eyebrow' => '', 'title' => '', 'groups' => array(), 'count' => 300, 'show_filters' => 'yes', 'link_text' => '' ) ),
		),
		'lecturers'                => array(
			tl_ph( '', 'Our lecturers', 'Teaching, research and supervision across fourteen research areas.' ),
			tl_el( 'tl-people', array( 'eyebrow' => '', 'title' => '', 'groups' => array( 'lecturers' ), 'count' => 200, 'show_filters' => 'yes', 'link_text' => '' ) ),
		),
		'staff'                    => array(
			tl_ph( '', 'Administrative and technical staff', 'The people who keep the department running.' ),
			tl_el( 'tl-people', array( 'eyebrow' => '', 'title' => '', 'groups' => array( 'administrative-and-technical-staff' ), 'count' => 100, 'link_text' => '' ) ),
		),
		'postgraduate-students'    => array(
			tl_ph( '', 'PhD and master’s students', 'Our postgraduate researchers and their topics.' ),
			tl_el( 'tl-people', array( 'eyebrow' => '', 'title' => '', 'groups' => array( 'phd-students', 'masters-students' ), 'count' => 200, 'show_filters' => 'yes', 'link_text' => '' ) ),
		),
		'student-leaders'          => array(
			tl_ph( '', 'Student executives and ambassadors', 'Students you can talk to about life in LIS. Listed with their consent.' ),
			tl_el( 'tl-people', array( 'eyebrow' => '', 'title' => 'Student executives', 'groups' => array( 'student-executives' ), 'count' => 50, 'link_text' => '' ) ),
			tl_el( 'tl-people', array( 'eyebrow' => '', 'title' => 'Student ambassadors', 'groups' => array( 'student-ambassadors' ), 'count' => 50, 'link_text' => '', 'tl_bg' => 'surface' ) ),
		),
		'research'                 => array(
			tl_ph( '', 'Research and projects', 'Lecturers’ research, departmental projects and the work of our students, all in one place.', array( 'btn1_text' => 'Research showcase', 'btn1_link' => tl_lnk( 'research-showcase' ), 'image' => tl_img( 'research-showcase.jpg' ) ) ),
			tl_el( 'tl-areas', array( 'count' => 14, 'link_text' => '' ) ),
			tl_el( 'tl-spotlight', array( 'eyebrow' => '', 'source' => 'tl_research', 'side' => 'right' ) ),
			tl_el( 'tl-projects', array( 'count' => 4, 'tl_bg' => 'surface' ) ),
			tl_el( 'tl-research', array( 'count' => 6 ) ),
			tl_el( 'tl-publications', array( 'count' => 4, 'tl_bg' => 'surface' ) ),
			$cta( 'Interested in postgraduate research?', 'Find a supervisor and see how to apply.', 'Postgraduate study', tl_lnk( 'postgraduate' ), 'Contact us', tl_lnk( 'contact' ) ),
		),
		'research-areas'           => array(
			tl_ph( '', 'Research areas', 'Each area page gathers its lecturers, projects, student research, publications, collections and news.' ),
			tl_el( 'tl-areas', array( 'eyebrow' => '', 'title' => '', 'count' => 50, 'link_text' => '' ) ),
		),
		'research-showcase'        => array(
			tl_ph( '', 'Research showcase', 'Undergraduate projects, master’s dissertations and PhD theses. Filter by level, year or research area.' ),
			tl_el( 'tl-research', array( 'eyebrow' => '', 'title' => '', 'count' => 300, 'show_filters' => 'yes', 'link_text' => '' ) ),
		),
		'publications'             => array(
			tl_ph( '', 'Publications', 'Journal articles, books, chapters and conference papers by our lecturers and students.' ),
			tl_el( 'tl-publications', array( 'eyebrow' => '', 'title' => '', 'count' => 300, 'cols' => '1', 'show_filters' => 'yes', 'link_text' => '', 'tl_width' => 'medium' ) ),
		),
		'projects'                 => array(
			tl_ph( '', 'Departmental projects', 'Projects that connect research, students and communities.' ),
			tl_el( 'tl-projects', array( 'eyebrow' => '', 'title' => '', 'count' => 100, 'show_filters' => 'yes', 'link_text' => '' ) ),
		),
		'indigenous-knowledge'     => array(
			tl_ph( '', 'Indigenous knowledge', 'Documenting community knowledge with consent, care and the Yoruba language.', array( 'image' => tl_img( 'indigenous-knowledge.jpg' ) ) ),
			tl_el( 'tl-text-media', array( 'eyebrow' => '', 'title' => 'Our approach', 'text' => '<p>Indigenous knowledge belongs to the communities who hold it. Our work records oral histories, practices and local knowledge only with permission, credits knowledge holders by name where they agree, and follows the access rules each community sets.</p>', 'image' => tl_img( 'digital-preservation-team.jpg' ), 'side' => 'left' ) ),
			tl_el(
				'tl-cards',
				array(
					'eyebrow' => '',
					'title'   => 'Principles',
					'style'   => 'number',
					'cols'    => '4',
					'tl_bg'   => 'surface',
					'items'   => tl_rows(
						array(
							$card( '', 'Consent first', 'Nothing is recorded or shared without informed permission.' ),
							$card( '', 'Community access rules', 'Some items are public, some on request, some for the community only.' ),
							$card( '', 'Language respected', 'Descriptions in Yoruba and English.' ),
							$card( '', 'Credit and benefit', 'Knowledge holders are credited and the community benefits.' ),
						)
					),
				)
			),
			tl_el( 'tl-collections', array( 'sets' => array( 'indigenous-knowledge-collection', 'oral-history' ), 'count' => 8 ) ),
			tl_el( 'tl-news', array( 'title' => 'News', 'areas' => array( 'indigenous-knowledge' ), 'layout' => 'grid', 'count' => 3, 'tl_bg' => 'surface' ) ),
		),
		'collections'              => array(
			tl_ph( '', 'Digital collections', 'The department’s memory: history, photographs, student research, indigenous knowledge, publications, lectures and oral histories.' ),
			tl_el( 'tl-collections', array( 'eyebrow' => '', 'title' => '', 'count' => 300, 'show_filters' => 'yes', 'link_text' => '' ) ),
			tl_el( 'tl-notice', array( 'tone' => 'info', 'icon' => 'lock', 'title' => 'About access levels', 'text' => 'Most items are public. Items marked with a lock are shown on request to researchers or only within the community that shared them.', 'link_text' => 'Share materials with the archive', 'link_url' => tl_lnk( 'contact' ), 'tl_pb' => 'l' ) ),
		),
		'students'                 => array(
			tl_ph( '', 'Student life', 'Achievements, leadership, opportunities and everything you need as an LIS student.', array( 'image' => tl_img( 'student-leadership-campus.jpg' ) ) ),
			tl_el(
				'tl-cards',
				array(
					'eyebrow' => '',
					'title'   => 'Student activities',
					'cols'    => '4',
					'items'   => tl_rows(
						array(
							$card( 'users', 'Students’ Association', 'Elected executives who represent you and run departmental week.', 'student-leaders', 'Meet the executives' ),
							$card( 'megaphone', 'Student ambassadors', 'Help prospective students and parents understand LIS.', 'student-leaders', 'Meet the ambassadors' ),
							$card( 'calendar', 'Events and conferences', 'Seminars, workshops, guest lectures and conferences.', 'events', 'See events' ),
							$card( 'search-check', 'Research showcase', 'Share your final-year project with the world.', 'research-showcase', 'Browse research' ),
						)
					),
				)
			),
			tl_el( 'tl-achievements', array( 'count' => 3, 'tl_bg' => 'surface' ) ),
			tl_el( 'tl-graduates', array( 'count' => 4 ) ),
			tl_el( 'tl-opportunities', array( 'count' => 3, 'tl_bg' => 'tint' ) ),
			tl_el( 'tl-events', array( 'count' => 3 ) ),
			$cta( 'Share your news', 'Tell the department so we can celebrate it.', 'Submit news', tl_lnk( 'submit-news' ), '', '', 'gold' ),
		),
		'achievements'             => array(
			tl_ph( '', 'Achievements', 'Awards, scholarships, publications, competitions and other successes of our students, lecturers and alumni.', array( 'btn1_text' => 'Share an achievement', 'btn1_link' => tl_lnk( 'submit-news' ) ) ),
			tl_el( 'tl-achievements', array( 'eyebrow' => '', 'title' => '', 'count' => 300, 'show_filters' => 'yes', 'link_text' => '' ) ),
		),
		'best-graduating-students' => array(
			tl_ph( '', 'Best graduating students', 'Our hall of excellence, year by year.' ),
			tl_el( 'tl-graduates', array( 'eyebrow' => '', 'title' => '', 'count' => 200, 'show_filters' => 'yes', 'link_text' => '' ) ),
		),
		'opportunities'            => array(
			tl_ph( '', 'Opportunities', 'Jobs, internships and SIWES, scholarships, calls for papers, training and competitions.' ),
			tl_el( 'tl-opportunities', array( 'eyebrow' => '', 'title' => '', 'count' => 300, 'show_filters' => 'yes', 'hide_closed' => '', 'link_text' => '' ) ),
			tl_el( 'tl-notice', array( 'tone' => 'gold', 'icon' => 'lock', 'title' => 'Stay safe', 'text' => 'Always apply through the official link. Never pay a fee to a recruiter or share personal details with an unverified address.', 'link_text' => '', 'tl_pb' => 'l' ) ),
		),
		'events'                   => array(
			tl_ph( '', 'Events', 'Seminars, workshops, defences, guest lectures, outreach and departmental week.' ),
			tl_el( 'tl-events', array( 'eyebrow' => '', 'title' => 'Upcoming events', 'count' => 50, 'fallback' => '', 'link_text' => '', 'empty_text' => 'No upcoming events have been announced yet.' ) ),
			tl_el( 'tl-events', array( 'eyebrow' => '', 'title' => 'Past events', 'when' => 'past', 'count' => 50, 'style' => 'card', 'cols' => '3', 'show_filters' => 'yes', 'link_text' => '', 'tl_bg' => 'surface' ) ),
		),
		'alumni'                   => array(
			tl_ph( '', 'Alumni and careers', 'Stay connected, grow your career and help the next generation.', array( 'btn1_text' => 'Join the alumni network', 'btn1_link' => tl_lnk( 'alumni-registration' ), 'image' => tl_img( 'lis-careers-workshop.jpg' ) ) ),
			tl_el( 'tl-alumni', array( 'count' => 3, 'link_text' => 'All alumni stories', 'link_url' => tl_lnk( 'alumni-stories' ) ) ),
			tl_el(
				'tl-cards',
				array(
					'eyebrow' => '',
					'title'   => 'Ways to stay involved',
					'style'   => 'tile',
					'cols'    => '3',
					'items'   => tl_rows(
						array(
							$card( 'users', 'Mentor a student', 'Share advice with students starting out.', 'alumni-registration', 'Sign up' ),
							$card( 'mic', 'Give a career talk', 'Speak at a seminar or departmental week.', 'alumni-registration', 'Sign up' ),
							$card( 'briefcase', 'Offer placements', 'Host SIWES students or interns.', 'alumni-registration', 'Sign up' ),
							$card( 'quote', 'Share your story', 'Inspire students with your career journey.', 'submit-news', 'Tell us' ),
							$card( 'heart', 'Support projects', 'Help fund equipment, prizes and outreach.', 'contact', 'Contact us' ),
							$card( 'megaphone', 'Share opportunities', 'Send jobs and internships for the board.', 'submit-news', 'Send one' ),
						)
					),
				)
			),
			tl_el( 'tl-opportunities', array( 'title' => 'Jobs and internships', 'types' => array( 'job', 'internship-and-siwes' ), 'count' => 3 ) ),
			tl_el( 'tl-graduates', array( 'count' => 4, 'tl_bg' => 'surface' ) ),
			$cta( 'Join the alumni network', 'Register in two minutes and hear about reunions, mentoring and opportunities.', 'Register', tl_lnk( 'alumni-registration' ), 'Career resources', tl_lnk( 'careers' ) ),
		),
		'alumni-stories'           => array(
			tl_ph( '', 'Alumni stories', 'Where an LIS degree from TASUED has taken our graduates.' ),
			tl_el( 'tl-alumni', array( 'eyebrow' => '', 'title' => '', 'count' => 200, 'show_filters' => 'yes', 'link_text' => '' ) ),
		),
		'alumni-registration'      => array(
			tl_ph( '', 'Join the alumni network', 'Stay in touch with the department and with fellow graduates.' ),
			tl_el( 'tl-form', array( 'form' => 'alumni', 'title' => '', 'aside' => '<h3>Why register?</h3><ul><li>Hear about reunions, events and opportunities</li><li>Mentor students and give career talks</li><li>Appear in alumni stories (only if you agree)</li></ul><p>Your details are used only for alumni activities, in line with the Nigeria Data Protection Act 2023.</p>', 'tl_width' => 'wide' ) ),
		),
		'discover-lis'             => array(
			tl_ph( '', 'Discover Library and Information Science', 'Plain-language guides to what LIS is, why it matters and where it can take you.', array( 'image' => tl_img( 'tasued-lis-hero.jpg' ) ) ),
			tl_el( 'tl-text-media', array( 'eyebrow' => '', 'title' => 'What is Library and Information Science?', 'text' => '<p>It covers how information is created, organised, managed, preserved, discovered and used, in libraries and far beyond them.</p>', 'image' => tl_img( 'lis-digital-lab.jpg' ), 'btn1_text' => 'Careers in LIS', 'btn1_link' => tl_lnk( 'careers' ) ) ),
			tl_el( 'tl-news', array( 'eyebrow' => '', 'title' => 'Guides', 'cats' => array( 'discover-lis' ), 'layout' => 'grid', 'count' => 9, 'tl_bg' => 'surface', 'link_text' => '' ) ),
			tl_el( 'tl-areas', array( 'style' => 'chips', 'title' => 'Areas of LIS', 'link_text' => '' ) ),
			$cta( 'Interested in studying LIS?', 'See the programmes and how to apply.', 'Our programmes', tl_lnk( 'programmes' ), 'Ask a question', tl_lnk( 'contact' ) ),
		),
		'resources'                => array(
			tl_ph( '', 'Student resources', 'Useful links, guides and professional bodies.' ),
			tl_el(
				'tl-cards',
				array(
					'cols'  => '3',
					'items' => tl_rows(
						array(
							array( 'icon' => 'file-text', 'title' => 'Forms and past questions', 'text' => 'Course registration, SIWES forms and past questions (add files to the Media Library and link them here).' ),
							array( 'icon' => 'database', 'title' => 'E-resources and databases', 'text' => 'Guides to the university library’s databases and open-access sources.', 'link' => tl_ext( tl_opt( 'university_url' ) ), 'link_text' => 'University library' ),
							array( 'icon' => 'calendar', 'title' => 'Academic calendar', 'text' => 'Key dates for the session from the university.', 'link' => tl_ext( tl_opt( 'university_url' ) ), 'link_text' => 'University website' ),
							array( 'icon' => 'users', 'title' => 'Nigerian Library Association', 'text' => 'The professional association for librarians in Nigeria.', 'link' => tl_ext( 'https://nla.ng/' ), 'link_text' => 'nla.ng' ),
							array( 'icon' => 'award', 'title' => 'Librarians’ Registration Council of Nigeria', 'text' => 'Registration and regulation of the profession.', 'link' => tl_ext( 'https://lrcn.gov.ng/' ), 'link_text' => 'lrcn.gov.ng' ),
							array( 'icon' => 'globe', 'title' => 'IFLA', 'text' => 'The International Federation of Library Associations and Institutions.', 'link' => tl_ext( 'https://www.ifla.org/' ), 'link_text' => 'ifla.org' ),
						)
					),
				)
			),
			tl_el( 'tl-faqs', array( 'group' => 'current-students', 'tl_bg' => 'surface' ) ),
		),
		'submit-news'              => array(
			tl_ph( '', 'Submit news or an achievement', 'Lecturers, students, alumni and partners can send stories to the department’s website team.' ),
			tl_el( 'tl-form', array( 'form' => 'news', 'title' => '', 'aside' => '<h3>What makes a good story?</h3><ul><li>Who was involved, what happened, when and where</li><li>Why it matters to the department</li><li>One or two good photos (with permission)</li><li>Names spelled correctly</li></ul><p>Stories are checked before publication. We may edit for length and clarity.</p>', 'tl_width' => 'wide' ) ),
		),
	);
}

function tl_accessibility_text() {
	return '<p>The department wants everyone to be able to use this website, including people who use screen readers, keyboards or magnification, and people on slow connections or small phones.</p><h2>What we do</h2><ul><li>Clear headings, plain language and descriptive links</li><li>Every page works with a keyboard, with a visible focus outline and a “Skip to content” link</li><li>Text and buttons meet WCAG 2.2 AA colour contrast</li><li>Images have text descriptions</li><li>Animations are reduced when your device asks for less motion</li><li>Pages are light and fast, even on mobile data</li></ul><h2>Tell us about a problem</h2><p>If something on the website is hard to use, please contact the department and we will fix it or provide the information another way.</p>';
}

function tl_privacy_text() {
	return '<p>This website is run by the Department of Library and Information Science, Tai Solarin Federal University of Education. We respect your privacy and follow the Nigeria Data Protection Act 2023.</p><h2>What we collect</h2><p>When you use a form on this website, we receive the details you type in (for example your name, email and message). We use them only to reply to you, to review news you send, or for alumni activities you sign up for.</p><h2>Students and people in stories</h2><p>We publish names and photographs of students only with their consent. If you appear on the website and want something changed or removed, contact the department.</p><h2>Cookies</h2><p>The website does not use advertising or tracking cookies. Embedded maps and videos from other services may set their own cookies.</p><h2>Your rights</h2><p>You can ask to see, correct or delete the details we hold about you by contacting the department.</p>';
}

/* ---------------------------------------------------------------------
 * Menus
 * ------------------------------------------------------------------- */

function tl_import_menus() {
	$menus = array(
		'primary'  => array(
			'Main menu',
			array(
				array( 'Home', 'home', '', array() ),
				array( 'About', 'about', 'Who we are, our history and leadership.', array( array( 'About the department', 'about', 'Mission, vision, objectives and leadership' ), array( 'History and former HODs', 'history', 'Milestones from 2008 to today' ), array( 'Head of Department’s message', 'hod-message', 'A welcome from the HOD' ), array( 'Leadership and accreditation', 'leadership', 'Who leads the department; NUC and LRCN' ), array( 'Facilities', 'facilities', 'Laboratory, library and seminar spaces' ), array( 'Partners and collaborations', 'partners', 'Who we work with, and how to join us' ), array( 'Contact us', 'contact', 'Address, email, map and enquiry form' ) ) ),
				array( 'Academics', 'programmes', 'Undergraduate, master’s and PhD study.', array( array( 'Undergraduate (BLIS)', 'undergraduate', 'Four-year degree with SIWES' ), array( 'Postgraduate study', 'postgraduate', 'MLIS and PhD research' ), array( 'Master’s (MLIS)', 'masters', 'Coursework and dissertation' ), array( 'PhD programme', 'phd', 'PhD stages' ), array( 'Curriculum by level', 'curriculum', 'Every course, in plain language' ), array( 'SIWES and practicum', 'siwes', 'About SIWES' ), array( 'Theses and dissertations', 'theses-and-dissertations', 'Stages' ), array( 'Postgraduate hub', 'postgraduate-hub', 'Seminars, defences and milestones' ) ) ),
				array( 'Admissions', 'admissions', 'Requirements and how to apply, for students and parents.', array( array( 'Admission requirements', 'admissions', 'UTME, Direct Entry and postgraduate' ), array( 'Why study LIS?', 'why-study-lis', 'What LIS is and why TASUED' ), array( 'How to apply', 'how-to-apply', 'Five simple steps' ), array( 'Fees and scholarships', 'fees-and-scholarships', 'Official fees and awards' ), array( 'FAQs', 'faqs', 'Answers to common questions' ), array( 'What can I do with LIS?', 'careers', 'Careers in 14 sectors' ) ) ),
				array( 'People', 'people', '', array( array( 'Lecturers', 'lecturers', '' ), array( 'Administrative and technical staff', 'staff', '' ), array( 'PhD and master’s students', 'postgraduate-students', '' ), array( 'Student leaders', 'student-leaders', '' ) ) ),
				array( 'Research', 'research', 'Research areas, projects and the work of our students.', array( array( 'Research areas', 'research-areas', 'Each with its people and projects' ), array( 'Research repository', 'research-showcase', 'Theses, dissertations, projects, publications' ), array( 'Publications', 'publications', 'Articles, books and papers' ), array( 'Departmental projects', 'projects', 'Research with communities' ), array( 'Indigenous knowledge', 'indigenous-knowledge', 'Community knowledge, with care' ), array( 'Digital collections', 'collections', 'The department’s memory' ) ) ),
				array( 'Students', 'students', '', array( array( 'Student life', 'students', '' ), array( 'Achievements', 'achievements', '' ), array( 'Student leaders', 'student-leaders', '' ), array( 'Opportunities', 'opportunities', '' ), array( 'Resources', 'resources', '' ), array( 'Branding and downloads', 'downloads', '' ) ) ),
				array( 'News', 'news', '', array( array( 'Latest news', 'news', '' ), array( 'Events', 'events', '' ), array( 'Discover LIS', 'discover-lis', '' ), array( 'Submit news', 'submit-news', '' ) ) ),
				array( 'Alumni', 'alumni', 'Stay connected, grow your career, help the next generation.', array( array( 'Alumni and careers', 'alumni', 'Everything for graduates' ), array( 'Alumni stories', 'alumni-stories', 'Where our graduates are now' ), array( 'Career resources', 'career-resources', 'CV, cover letter and interview help' ), array( 'Job opportunities', 'jobs', 'Openings for students and graduates' ), array( 'Mentoring', 'mentoring', 'Guide a current student' ), array( 'Give back', 'give-back', 'Support students and projects' ), array( 'Join the alumni network', 'alumni-registration', 'Register or update your details' ) ) ),
			),
		),
		'topbar'   => array( 'Top bar', array( array( 'Discover LIS', 'discover-lis' ), array( 'Digital Collections', 'collections' ), array( 'Job Opportunities', 'jobs' ), array( 'Contact', 'contact' ) ) ),
		'footer_1' => array( 'Study', array( array( 'Programmes', 'programmes' ), array( 'Admissions', 'admissions' ), array( 'How to apply', 'how-to-apply' ), array( 'What can I do with LIS?', 'careers' ), array( 'FAQs', 'faqs' ) ) ),
		'footer_2' => array( 'Explore', array( array( 'People', 'people' ), array( 'Research repository', 'research-showcase' ), array( 'Projects', 'projects' ), array( 'Digital collections', 'collections' ), array( 'Discover LIS', 'discover-lis' ) ) ),
		'footer_3' => array( 'Community', array( array( 'News', 'news' ), array( 'Events', 'events' ), array( 'Achievements', 'achievements' ), array( 'Alumni', 'alumni' ), array( 'Submit news', 'submit-news' ) ) ),
		'legal'    => array( 'Footer bottom', array( array( 'Privacy policy', 'privacy-policy' ), array( 'Accessibility', 'accessibility' ), array( 'Contact', 'contact' ) ) ),
	);
	$locations = get_nav_menu_locations();
	foreach ( $menus as $location => $menu ) {
		if ( ! empty( $locations[ $location ] ) && wp_get_nav_menu_object( $locations[ $location ] ) ) {
			continue;
		}
		$existing = wp_get_nav_menu_object( $menu[0] );
		$menu_id  = $existing ? $existing->term_id : wp_create_nav_menu( $menu[0] );
		if ( is_wp_error( $menu_id ) ) {
			continue;
		}
		if ( ! $existing ) {
			foreach ( $menu[1] as $i => $item ) {
				$parent = tl_menu_add( $menu_id, $item[0], $item[1], isset( $item[2] ) ? $item[2] : '', 0, $i );
				if ( ! empty( $item[3] ) ) {
					foreach ( $item[3] as $j => $child ) {
						tl_menu_add( $menu_id, $child[0], $child[1], $child[2], $parent, $j );
					}
				}
			}
		}
		$locations[ $location ] = $menu_id;
	}
	set_theme_mod( 'nav_menu_locations', $locations );
}

function tl_menu_add( $menu_id, $title, $slug, $desc, $parent, $order ) {
	$page = get_posts( array( 'post_type' => 'page', 'name' => $slug, 'numberposts' => 1 ) );
	$args = array(
		'menu-item-title'       => $title,
		'menu-item-description' => $desc,
		'menu-item-status'      => 'publish',
		'menu-item-parent-id'   => $parent,
		'menu-item-position'    => $order + 1,
	);
	if ( $page ) {
		$args += array( 'menu-item-object' => 'page', 'menu-item-object-id' => $page[0]->ID, 'menu-item-type' => 'post_type' );
	} else {
		$args += array( 'menu-item-url' => tl_page_url( $slug ), 'menu-item-type' => 'custom' );
	}
	return wp_update_nav_menu_item( $menu_id, 0, $args );
}

/* ---------------------------------------------------------------------
 * Header and footer templates, Elementor kit
 * ------------------------------------------------------------------- */

function tl_import_parts() {
	foreach ( array( 'header' => 'tl-site-header', 'footer' => 'tl-site-footer' ) as $slot => $widget ) {
		$id = (int) get_option( 'tl_part_' . $slot );
		if ( $id && get_post( $id ) ) {
			continue;
		}
		$id = wp_insert_post( array( 'post_type' => 'tl_part', 'post_title' => tl_part_slots()[ $slot ], 'post_status' => 'publish' ) );
		update_post_meta( $id, '_tl_part_slot', $slot );
		tl_save_elementor( $id, array( tl_el( $widget ) ), 'wp-post' );
		update_option( 'tl_part_' . $slot, $id );
	}
}

/**
 * Elementor's global colours, fonts and width follow the theme, so Elementor's own
 * widgets match the TASUED LIS look.
 */
function tl_setup_elementor_kit() {
	$kit = (int) get_option( 'elementor_active_kit' );
	if ( ! $kit || get_post_meta( $kit, '_tl_kit_done', true ) ) {
		return;
	}
	$s                          = (array) get_post_meta( $kit, '_elementor_page_settings', true );
	$s['container_width']       = array( 'unit' => 'px', 'size' => 1240, 'sizes' => array() );
	$s['system_colors']         = array(
		array( '_id' => 'primary', 'title' => 'Primary (deep purple)', 'color' => '#33195E' ),
		array( '_id' => 'secondary', 'title' => 'Secondary (gold)', 'color' => '#E8A926' ),
		array( '_id' => 'text', 'title' => 'Text', 'color' => '#3A3448' ),
		array( '_id' => 'accent', 'title' => 'Accent (violet)', 'color' => '#5D36A3' ),
	);
	$s['system_typography']     = array(
		array( '_id' => 'primary', 'title' => 'Headings', 'typography_typography' => 'custom', 'typography_font_family' => 'Merriweather', 'typography_font_weight' => '700' ),
		array( '_id' => 'secondary', 'title' => 'Secondary', 'typography_typography' => 'custom', 'typography_font_family' => 'DM Sans', 'typography_font_weight' => '500' ),
		array( '_id' => 'text', 'title' => 'Text', 'typography_typography' => 'custom', 'typography_font_family' => 'DM Sans', 'typography_font_weight' => '400' ),
		array( '_id' => 'accent', 'title' => 'Accent', 'typography_typography' => 'custom', 'typography_font_family' => 'DM Sans', 'typography_font_weight' => '700' ),
	);
	update_post_meta( $kit, '_elementor_page_settings', $s );
	update_post_meta( $kit, '_tl_kit_done', 1 );
}

/* ---------------------------------------------------------------------
 * Removal
 * ------------------------------------------------------------------- */

function tl_remove_demo() {
	$ids = get_posts( array( 'post_type' => 'any', 'post_status' => 'any', 'numberposts' => -1, 'fields' => 'ids', 'meta_key' => '_tl_demo', 'meta_value' => '1' ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
	foreach ( array( 'tl_course', 'tl_faq', 'tl_milestone' ) as $hidden ) {
		$ids = array_merge( $ids, get_posts( array( 'post_type' => $hidden, 'post_status' => 'any', 'numberposts' => -1, 'fields' => 'ids', 'meta_key' => '_tl_demo', 'meta_value' => '1' ) ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
	}
	foreach ( array_unique( $ids ) as $id ) {
		wp_delete_post( $id, true );
	}
}
