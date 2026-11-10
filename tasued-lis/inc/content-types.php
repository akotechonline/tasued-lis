<?php
/**
 * Content types managed from the dashboard, and the shared "Research area" taxonomy
 * that links people, research, publications, projects, courses, collections and news.
 *
 * @package TASUED_LIS
 */

defined( 'ABSPATH' ) || exit;

/**
 * Post types: key => array( singular, plural, slug, icon, extra args ).
 */
function tl_post_types() {
	return array(
		'tl_person'      => array( __( 'Person', 'tasued-lis' ), __( 'People', 'tasued-lis' ), 'people', 'dashicons-groups', array( 'menu_position' => 5, 'supports' => array( 'title', 'editor', 'thumbnail', 'excerpt', 'page-attributes', 'revisions', 'elementor' ) ) ),
		'tl_research'    => array( __( 'Research output', 'tasued-lis' ), __( 'Research Showcase', 'tasued-lis' ), 'research-showcase', 'dashicons-welcome-learn-more', array( 'menu_position' => 6, 'menu_name' => __( 'Research', 'tasued-lis' ), 'all_items' => __( 'Student & postgraduate research', 'tasued-lis' ) ) ),
		'tl_publication' => array( __( 'Publication', 'tasued-lis' ), __( 'Publications', 'tasued-lis' ), 'publications', 'dashicons-book-alt', array( 'show_in_menu' => 'edit.php?post_type=tl_research' ) ),
		'tl_project'     => array( __( 'Project', 'tasued-lis' ), __( 'Departmental Projects', 'tasued-lis' ), 'projects', 'dashicons-portfolio', array( 'menu_position' => 7, 'menu_name' => __( 'Projects', 'tasued-lis' ), 'supports' => array( 'title', 'editor', 'thumbnail', 'excerpt', 'revisions', 'elementor' ) ) ),
		'tl_event'       => array( __( 'Event', 'tasued-lis' ), __( 'Events', 'tasued-lis' ), 'events', 'dashicons-calendar-alt', array( 'menu_position' => 8, 'supports' => array( 'title', 'editor', 'thumbnail', 'excerpt', 'revisions', 'elementor' ) ) ),
		'tl_achievement' => array( __( 'Achievement', 'tasued-lis' ), __( 'Achievements', 'tasued-lis' ), 'achievements', 'dashicons-awards', array( 'menu_position' => 9, 'menu_name' => __( 'Students & Alumni', 'tasued-lis' ), 'all_items' => __( 'Achievements', 'tasued-lis' ) ) ),
		'tl_graduate'    => array( __( 'Best graduating student', 'tasued-lis' ), __( 'Best Graduating Students', 'tasued-lis' ), 'best-graduating-students', 'dashicons-star-filled', array( 'show_in_menu' => 'edit.php?post_type=tl_achievement' ) ),
		'tl_council'     => array( __( 'Executive council', 'tasued-lis' ), __( 'Student Executive Councils', 'tasued-lis' ), 'student-executives', 'dashicons-groups', array( 'show_in_menu' => 'edit.php?post_type=tl_achievement', 'supports' => array( 'title', 'editor', 'thumbnail', 'revisions' ) ) ),
		'tl_alumni'      => array( __( 'Alumni story', 'tasued-lis' ), __( 'Alumni Stories', 'tasued-lis' ), 'alumni-stories', 'dashicons-id-alt', array( 'show_in_menu' => 'edit.php?post_type=tl_achievement' ) ),
		'tl_course'      => array( __( 'Course', 'tasued-lis' ), __( 'Courses', 'tasued-lis' ), 'courses', 'dashicons-welcome-write-blog', array( 'menu_position' => 10, 'menu_name' => __( 'Academics', 'tasued-lis' ), 'all_items' => __( 'Courses', 'tasued-lis' ), 'public' => false, 'supports' => array( 'title', 'page-attributes' ) ) ),
		'tl_faq'         => array( __( 'FAQ', 'tasued-lis' ), __( 'FAQs', 'tasued-lis' ), 'faqs', 'dashicons-editor-help', array( 'show_in_menu' => 'edit.php?post_type=tl_course', 'public' => false, 'supports' => array( 'title', 'editor', 'page-attributes' ) ) ),
		'tl_milestone'   => array( __( 'History milestone', 'tasued-lis' ), __( 'History Milestones', 'tasued-lis' ), 'milestones', 'dashicons-backup', array( 'show_in_menu' => 'edit.php?post_type=tl_course', 'public' => false, 'supports' => array( 'title', 'editor', 'thumbnail', 'page-attributes' ) ) ),
		'tl_opportunity' => array( __( 'Opportunity', 'tasued-lis' ), __( 'Opportunities', 'tasued-lis' ), 'opportunities', 'dashicons-megaphone', array( 'menu_position' => 11 ) ),
		'tl_collection'  => array( __( 'Collection item', 'tasued-lis' ), __( 'Digital Collections', 'tasued-lis' ), 'collections', 'dashicons-format-gallery', array( 'menu_position' => 12, 'menu_name' => __( 'Collections', 'tasued-lis' ) ) ),
	);
}

/**
 * Taxonomies: key => array( singular, plural, slug, post types, hierarchical, public ).
 */
function tl_taxonomies() {
	return array(
		'tl_area'        => array( __( 'Research area', 'tasued-lis' ), __( 'Research Areas', 'tasued-lis' ), 'research/areas', array( 'tl_person', 'tl_research', 'tl_publication', 'tl_project', 'tl_course', 'tl_collection', 'post' ), true, true ),
		'tl_group'       => array( __( 'Group', 'tasued-lis' ), __( 'People Groups', 'tasued-lis' ), 'people/group', array( 'tl_person' ), true, true ),
		'tl_level'       => array( __( 'Programme level', 'tasued-lis' ), __( 'Programme Levels', 'tasued-lis' ), 'programme-level', array( 'tl_course', 'tl_research' ), true, false ),
		'tl_event_type'  => array( __( 'Event type', 'tasued-lis' ), __( 'Event Types', 'tasued-lis' ), 'events/type', array( 'tl_event' ), true, true ),
		'tl_award_type'  => array( __( 'Achievement type', 'tasued-lis' ), __( 'Achievement Types', 'tasued-lis' ), 'achievements/type', array( 'tl_achievement' ), true, true ),
		'tl_opp_type'    => array( __( 'Opportunity type', 'tasued-lis' ), __( 'Opportunity Types', 'tasued-lis' ), 'opportunities/type', array( 'tl_opportunity' ), true, true ),
		'tl_collection_set' => array( __( 'Collection', 'tasued-lis' ), __( 'Collections', 'tasued-lis' ), 'collections/set', array( 'tl_collection' ), true, true ),
		'tl_faq_group'   => array( __( 'FAQ group', 'tasued-lis' ), __( 'FAQ Groups', 'tasued-lis' ), 'faq-group', array( 'tl_faq' ), true, false ),
	);
}

function tl_register_content_types() {
	foreach ( tl_post_types() as $type => $d ) {
		list( $one, $many, $slug, $icon, $extra ) = $d;
		$public = isset( $extra['public'] ) ? $extra['public'] : true;
		$labels = array(
			'name'               => $many,
			'singular_name'      => $one,
			'menu_name'          => isset( $extra['menu_name'] ) ? $extra['menu_name'] : $many,
			'all_items'          => isset( $extra['all_items'] ) ? $extra['all_items'] : $many,
			/* translators: %s: singular name */
			'add_new_item'       => sprintf( __( 'Add %s', 'tasued-lis' ), mb_strtolower( $one ) ),
			/* translators: %s: singular name */
			'edit_item'          => sprintf( __( 'Edit %s', 'tasued-lis' ), mb_strtolower( $one ) ),
			/* translators: %s: singular name */
			'view_item'          => sprintf( __( 'View %s', 'tasued-lis' ), mb_strtolower( $one ) ),
			/* translators: %s: plural name */
			'search_items'       => sprintf( __( 'Search %s', 'tasued-lis' ), mb_strtolower( $many ) ),
			'not_found'          => __( 'Nothing here yet.', 'tasued-lis' ),
			'featured_image'     => 'tl_person' === $type ? __( 'Photograph', 'tasued-lis' ) : __( 'Featured image', 'tasued-lis' ),
			'set_featured_image' => 'tl_person' === $type ? __( 'Set photograph', 'tasued-lis' ) : __( 'Set featured image', 'tasued-lis' ),
		);
		register_post_type(
			$type,
			array(
				'labels'              => $labels,
				'public'              => $public,
				'show_ui'             => true,
				'show_in_menu'        => isset( $extra['show_in_menu'] ) ? $extra['show_in_menu'] : true,
				'show_in_rest'        => true,
				'menu_icon'           => $icon,
				'menu_position'       => isset( $extra['menu_position'] ) ? $extra['menu_position'] : null,
				'has_archive'         => false, // Each listing is an Elementor page at the same address (see tl_type_url()).
				'rewrite'             => $public ? array( 'slug' => $slug, 'with_front' => false ) : false,
				'exclude_from_search' => ! $public,
				'supports'            => isset( $extra['supports'] ) ? $extra['supports'] : array( 'title', 'editor', 'thumbnail', 'excerpt', 'revisions' ),
			)
		);
	}
}
add_action( 'init', 'tl_register_content_types', 5 );

/**
 * Taxonomies are registered first so their addresses (people/group/…, events/type/…)
 * are matched before the post types' own rules.
 */
function tl_register_taxonomies() {
	foreach ( tl_taxonomies() as $tax => $d ) {
		list( $one, $many, $slug, $types, $hier, $public ) = $d;
		register_taxonomy(
			$tax,
			$types,
			array(
				'labels'            => array(
					'name'          => $many,
					'singular_name' => $one,
					/* translators: %s: singular name */
					'add_new_item'  => sprintf( __( 'Add %s', 'tasued-lis' ), mb_strtolower( $one ) ),
					'all_items'     => $many,
				),
				'public'            => $public,
				'show_ui'           => true,
				'show_in_rest'      => true,
				'show_admin_column' => true,
				'hierarchical'      => $hier,
				'rewrite'           => $public ? array( 'slug' => $slug, 'with_front' => false ) : false,
			)
		);
	}
}
add_action( 'init', 'tl_register_taxonomies', 4 );

/**
 * The fixed vocabularies from the project plan (controlled lists keep tags consistent).
 */
function tl_vocabularies() {
	return array(
		'tl_area'           => array( 'Information Behaviour', 'Information Retrieval', 'Digital Libraries', 'Archives and Records Management', 'Information Literacy', 'Knowledge Management', 'Indigenous Knowledge', 'Artificial Intelligence and Information', 'Digital Preservation', 'Information Management', 'Cataloguing and Metadata', 'School and Public Librarianship', 'Research Support and Scholarly Communication', 'User Experience' ),
		'tl_group'          => array( 'Lecturers', 'Administrative and Technical Staff', 'PhD Students', "Master's Students", 'Student Executives', 'Student Ambassadors', 'Former Heads of Department' ),
		'tl_level'          => array( '100 Level', '200 Level', '300 Level', '400 Level', "Master's (MLIS)", 'PhD' ),
		'tl_event_type'     => array( 'Conference', 'Seminar', 'Workshop', 'Guest Lecture', 'Orientation', 'Departmental Week', 'Defence', 'Outreach', 'Matriculation and Convocation' ),
		'tl_award_type'     => array( 'Academic Award', 'Scholarship', 'Conference Participation', 'Publication', 'Competition', 'Professional Certification', 'Research Achievement', 'Internship', 'Community Service', 'Leadership', 'Graduation Honour' ),
		'tl_opp_type'       => array( 'Job', 'Internship and SIWES', 'Scholarship', 'Call for Papers', 'Training and Workshop', 'Competition', 'Volunteering' ),
		'tl_collection_set' => array( 'Department History', 'Photo Archive', 'Student Research Collection', 'Indigenous Knowledge Collection', 'Department Publications and Newsletters', 'Lectures and Events Archive', 'Oral History' ),
		'tl_faq_group'      => array( 'Prospective students and parents', 'Postgraduate study', 'Current students', 'Alumni' ),
		'category'          => array( 'Student Achievement', 'Faculty Achievement', 'Department News', 'Research News', 'Project Defence', 'Conferences and Events', 'Visits and Partnerships', 'Outreach and Community', 'Alumni News', 'Opportunities and Announcements', 'Discover LIS' ),
	);
}

function tl_seed_terms() {
	if ( get_option( 'tl_terms_v1' ) ) {
		return;
	}
	foreach ( tl_vocabularies() as $tax => $terms ) {
		foreach ( $terms as $i => $name ) {
			if ( ! term_exists( $name, $tax ) ) {
				$t = wp_insert_term( $name, $tax );
				if ( ! is_wp_error( $t ) ) {
					update_term_meta( $t['term_id'], 'tl_order', $i );
				}
			}
		}
	}
	// "Uncategorized" becomes "Department News" so nothing is ever uncategorised.
	$default = get_term_by( 'slug', 'uncategorized', 'category' );
	$news    = get_term_by( 'name', 'Department News', 'category' );
	if ( $default && $news && (int) get_option( 'default_category' ) === (int) $default->term_id ) {
		update_option( 'default_category', $news->term_id );
	}
	update_option( 'tl_terms_v1', 1 );
}
add_action( 'init', 'tl_seed_terms', 20 );

/**
 * Terms in their planned order (term meta "tl_order"), then by name.
 */
function tl_terms( $tax, $args = array() ) {
	$terms = get_terms( array_merge( array( 'taxonomy' => $tax, 'hide_empty' => false ), $args ) );
	if ( is_wp_error( $terms ) ) {
		return array();
	}
	usort(
		$terms,
		function ( $a, $b ) {
			$oa = get_term_meta( $a->term_id, 'tl_order', true );
			$ob = get_term_meta( $b->term_id, 'tl_order', true );
			$oa = '' === $oa ? 999 : (int) $oa;
			$ob = '' === $ob ? 999 : (int) $ob;
			return $oa === $ob ? strcasecmp( $a->name, $b->name ) : $oa - $ob;
		}
	);
	return $terms;
}

/**
 * Pretty URLs right after activation, and again whenever the rules lose our types.
 */
function tl_check_rewrites() {
	$rules = get_option( 'rewrite_rules' );
	$ok    = false;
	if ( is_array( $rules ) ) {
		foreach ( $rules as $query ) {
			if ( 0 === strpos( $query, 'index.php?tl_person=' ) ) {
				$ok = true;
				break;
			}
		}
	}
	if ( ! $ok || TL_VERSION !== get_option( 'tl_rewrite_ver' ) ) {
		flush_rewrite_rules( false );
		update_option( 'tl_rewrite_ver', TL_VERSION );
	}
}
add_action( 'init', 'tl_check_rewrites', 100 );

/**
 * Listing page of a content type (an Elementor page with the same slug).
 */
function tl_type_url( $type ) {
	// Records whose listing lives on another page.
	$listing = array( 'tl_council' => 'student-leaders', 'tl_graduate' => 'students' );
	if ( isset( $listing[ $type ] ) ) {
		return tl_page_url( $listing[ $type ] );
	}
	$types = tl_post_types();
	return isset( $types[ $type ] ) ? tl_page_url( $types[ $type ][2] ) : home_url( '/' );
}

function tl_type_label( $type ) {
	$obj = get_post_type_object( $type );
	return $obj ? $obj->labels->name : '';
}

/**
 * Archive ordering: people by menu order then name, courses by code, events by date,
 * graduates by year, research and alumni newest first.
 */
function tl_archive_order( $q ) {
	if ( is_admin() || ! $q->is_main_query() ) {
		return;
	}
	if ( $q->is_post_type_archive( 'tl_person' ) || $q->is_tax( 'tl_group' ) ) {
		$q->set( 'orderby', array( 'menu_order' => 'ASC', 'title' => 'ASC' ) );
		$q->set( 'posts_per_page', 48 );
	}
	if ( $q->is_post_type_archive( 'tl_event' ) ) {
		$q->set( 'meta_key', '_tl_date' );
		$q->set( 'orderby', 'meta_value' );
		$q->set( 'order', 'DESC' );
	}
	if ( $q->is_post_type_archive( array( 'tl_graduate', 'tl_research' ) ) ) {
		$q->set( 'meta_key', '_tl_year' );
		$q->set( 'orderby', array( 'meta_value' => 'DESC', 'title' => 'ASC' ) );
		$q->set( 'posts_per_page', 24 );
	}
}
add_action( 'pre_get_posts', 'tl_archive_order' );

/* ---------------------------------------------------------------------
 * Research area details (Research → Research Areas → Edit)
 * ------------------------------------------------------------------- */

function tl_area_term_fields() {
	return array(
		'tl_about'     => array( __( 'About this area (long description)', 'tasued-lis' ), 'textarea', __( 'Two to four paragraphs. Leave a blank line between paragraphs.', 'tasued-lis' ) ),
		'tl_study'     => array( __( 'What students study (one per line)', 'tasued-lis' ), 'textarea', '' ),
		'tl_questions' => array( __( 'Questions our researchers ask (one per line)', 'tasued-lis' ), 'textarea', '' ),
		'tl_careers'   => array( __( 'Careers this area leads to (one per line)', 'tasued-lis' ), 'textarea', '' ),
		'tl_image'     => array( __( 'Photograph', 'tasued-lis' ), 'media', '' ),
	);
}

add_action(
	'tl_area_edit_form_fields',
	function ( $term ) {
		wp_nonce_field( 'tl_area_meta', 'tl_area_nonce' );
		foreach ( tl_area_term_fields() as $key => $f ) {
			$v = get_term_meta( $term->term_id, $key, true );
			echo '<tr class="form-field"><th scope="row"><label for="' . esc_attr( $key ) . '">' . esc_html( $f[0] ) . '</label></th><td>';
			if ( 'media' === $f[1] ) {
				tl_admin_media_field( $key, $key, (int) $v );
			} else {
				echo '<textarea id="' . esc_attr( $key ) . '" name="' . esc_attr( $key ) . '" rows="' . ( 'tl_about' === $key ? 8 : 5 ) . '" class="large-text">' . esc_textarea( $v ) . '</textarea>';
			}
			echo $f[2] ? '<p class="description">' . esc_html( $f[2] ) . '</p>' : '';
			echo '</td></tr>';
		}
	}
);

add_action(
	'edited_tl_area',
	function ( $term_id ) {
		if ( ! isset( $_POST['tl_area_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['tl_area_nonce'] ) ), 'tl_area_meta' ) || ! current_user_can( 'manage_categories' ) ) {
			return;
		}
		foreach ( tl_area_term_fields() as $key => $f ) {
			$v = isset( $_POST[ $key ] ) ? wp_unslash( $_POST[ $key ] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
			$v = 'media' === $f[1] ? absint( $v ) : sanitize_textarea_field( $v );
			$v ? update_term_meta( $term_id, $key, $v ) : delete_term_meta( $term_id, $key );
		}
	}
);

add_action(
	'admin_enqueue_scripts',
	function ( $hook ) {
		if ( 'term.php' === $hook ) {
			wp_enqueue_media();
		}
	}
);
