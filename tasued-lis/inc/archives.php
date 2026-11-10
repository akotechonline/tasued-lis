<?php
/**
 * Archive views the theme draws itself: research area hubs, people groups and other
 * taxonomy pages, news (blog, categories, tags, dates) and site search.
 * Directory pages (People, Research Showcase, Events…) are Elementor pages using widgets.
 *
 * @package TASUED_LIS
 */

defined( 'ABSPATH' ) || exit;

function tl_render_archive() {
	if ( is_search() ) {
		return tl_archive_search();
	}
	if ( is_tax( 'tl_area' ) ) {
		return tl_archive_area( get_queried_object() );
	}
	if ( is_tax() ) {
		return tl_archive_term( get_queried_object() );
	}
	return tl_archive_news();
}

/**
 * Research area page: about the area, what you study, research questions, careers,
 * lecturers, research in the repository, projects, courses, collections and news.
 */
function tl_archive_area( $term ) {
	$tid   = $term->term_id;
	$tax   = array( array( 'taxonomy' => 'tl_area', 'terms' => $tid ) );
	$img   = (int) get_term_meta( $tid, 'tl_image', true );
	$about = get_term_meta( $tid, 'tl_about', true );
	$study = tl_lines( get_term_meta( $tid, 'tl_study', true ) );
	$quest = tl_lines( get_term_meta( $tid, 'tl_questions', true ) );
	$jobs  = tl_lines( get_term_meta( $tid, 'tl_careers', true ) );
	$out   = tl_page_hero(
		array(
			'eyebrow' => esc_html__( 'Research area', 'tasued-lis' ),
			'title'   => esc_html( $term->name ),
			'lead'    => $term->description ? wp_strip_all_tags( $term->description ) : '',
			'actions' => tl_btn( add_query_arg( 'rarea', $term->slug, tl_type_url( 'tl_research' ) ) . '#tl-repo', __( 'Research in this area', 'tasued-lis' ), 'gold', 'arrow-right' ) . tl_btn( tl_page_url( 'research-areas' ), __( 'All research areas', 'tasued-lis' ), 'ghost-light', 'arrow-right' ),
			'media'   => $img ? wp_get_attachment_image( $img, 'large', false, array( 'class' => 'tl-hero-page__img', 'fetchpriority' => 'high' ) ) : '',
			'class'   => 'tl-hero-page--area',
		)
	);
	$sections = array();
	// About.
	if ( $about || $study ) {
		$html = '<div class="tl-area-about">' . ( $about ? '<div class="tl-prose tl-area-about__text">' . wp_kses_post( wpautop( $about ) ) . '</div>' : '' );
		if ( $study ) {
			$html .= '<div class="tl-area-about__box"><h3 class="tl-facts__title">' . esc_html__( 'What you will study', 'tasued-lis' ) . '</h3><ul class="tl-ticks">';
			foreach ( $study as $i ) {
				$html .= '<li>' . tl_icon( 'check', 15 ) . '<span>' . esc_html( $i ) . '</span></li>';
			}
			$html .= '</ul></div>';
		}
		$sections[] = array( 'about', __( 'About this area', 'tasued-lis' ), $html . '</div>', '' );
	}
	if ( $quest || $jobs ) {
		$html = '<div class="tl-grid tl-grid--2">';
		foreach ( array( array( __( 'Questions our researchers ask', 'tasued-lis' ), $quest, 'search-check' ), array( __( 'Where this area can take you', 'tasued-lis' ), $jobs, 'briefcase' ) ) as $col ) {
			if ( $col[1] ) {
				$html .= '<div class="tl-area-col"><h3 class="tl-h3">' . tl_icon( $col[2], 20 ) . ' ' . esc_html( $col[0] ) . '</h3><ul class="tl-plist">' . implode( '', array_map( function ( $q ) { return '<li>' . esc_html( $q ) . '</li>'; }, $col[1] ) ) . '</ul></div>';
			}
		}
		$sections[] = array( 'questions', '', $html . '</div>', 'surface' );
	}
	// Lecturers.
	$people = get_posts( array( 'post_type' => 'tl_person', 'numberposts' => 12, 'tax_query' => array_merge( $tax, array( array( 'taxonomy' => 'tl_group', 'field' => 'slug', 'terms' => array( 'lecturers' ) ) ) ), 'orderby' => array( 'menu_order' => 'ASC', 'title' => 'ASC' ) ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
	if ( $people ) {
		$sections[] = array( 'people', __( 'Lecturers in this area', 'tasued-lis' ), tl_grid( implode( '', array_map( 'tl_card_person', $people ) ), 4 ), '' );
	}
	// Research in the repository.
	$res = get_posts( array( 'post_type' => array( 'tl_research', 'tl_publication' ), 'numberposts' => 8, 'tax_query' => $tax, 'meta_key' => '_tl_year', 'orderby' => 'meta_value', 'order' => 'DESC' ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
	if ( $res ) {
		$sections[] = array( 'research', __( 'Research in this area', 'tasued-lis' ), '<div class="tl-ir-list">' . implode( '', array_map( 'tl_card_repo', $res ) ) . '</div>' . tl_more( add_query_arg( 'rarea', $term->slug, tl_type_url( 'tl_research' ) ) . '#tl-repo', __( 'See all research in this area', 'tasued-lis' ) ), 'surface' );
	}
	// Projects.
	$proj = get_posts( array( 'post_type' => 'tl_project', 'numberposts' => 6, 'tax_query' => $tax ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
	if ( $proj ) {
		$sections[] = array( 'projects', __( 'Departmental projects', 'tasued-lis' ), '<div class="tl-grid tl-grid--3">' . implode( '', array_map( 'tl_card_project', $proj ) ) . '</div>', '' );
	}
	// Courses.
	$courses = get_posts( array( 'post_type' => 'tl_course', 'numberposts' => 30, 'tax_query' => $tax, 'meta_key' => '_tl_code', 'orderby' => 'meta_value', 'order' => 'ASC' ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
	if ( $courses ) {
		$rows = '';
		foreach ( $courses as $c ) {
			$rows .= '<li><strong>' . esc_html( tl_meta( 'code', $c->ID ) ) . '</strong> ' . esc_html( $c->post_title ) . ( tl_meta( 'description', $c->ID ) ? '<span>' . esc_html( tl_meta( 'description', $c->ID ) ) . '</span>' : '' ) . '</li>';
		}
		$sections[] = array( 'courses', __( 'Related courses', 'tasued-lis' ), '<ul class="tl-course-list tl-course-list--desc">' . $rows . '</ul>', 'surface' );
	}
	// Collections and news.
	$coll = get_posts( array( 'post_type' => 'tl_collection', 'numberposts' => 4, 'tax_query' => $tax ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
	if ( $coll ) {
		$sections[] = array( 'collections', __( 'From the digital collections', 'tasued-lis' ), '<div class="tl-grid tl-grid--4">' . implode( '', array_map( 'tl_card_collection', $coll ) ) . '</div>', '' );
	}
	$news = get_posts( array( 'post_type' => 'post', 'numberposts' => 3, 'tax_query' => $tax ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
	if ( $news ) {
		$sections[] = array( 'news', __( 'News', 'tasued-lis' ), '<div class="tl-grid tl-grid--3">' . implode( '', array_map( 'tl_card_news', $news ) ) . '</div>', 'surface' );
	}

	$nav  = '';
	$body = '';
	foreach ( $sections as $sec ) {
		if ( $sec[1] ) {
			$nav .= '<a href="#tl-' . esc_attr( $sec[0] ) . '">' . esc_html( $sec[1] ) . '</a>';
		}
		$body .= '<section class="tl-section tl-section--tight' . ( $sec[3] ? ' tl-bg--' . esc_attr( $sec[3] ) : '' ) . '" id="tl-' . esc_attr( $sec[0] ) . '"><div class="tl-container">' . ( $sec[1] ? '<h2 class="tl-h2">' . esc_html( $sec[1] ) . '</h2>' : '' ) . $sec[2] . '</div></section>';
	}
	$others = '';
	foreach ( tl_terms( 'tl_area', array( 'exclude' => array( $tid ) ) ) as $t ) {
		$others .= '<a class="tl-chip" href="' . esc_url( get_term_link( $t ) ) . '">' . esc_html( $t->name ) . '</a>';
	}
	$out .= $nav ? '<nav class="tl-jumpnav" aria-label="' . esc_attr__( 'On this page', 'tasued-lis' ) . '"><div class="tl-container">' . $nav . '</div></nav>' : '';
	$out .= $body ? $body : '<div class="tl-container tl-section">' . tl_empty( __( 'Content for this area will appear here as lecturers, projects and research are tagged with it.', 'tasued-lis' ) ) . '</div>';
	$out .= $others ? '<section class="tl-section tl-section--tight"><div class="tl-container"><h2 class="tl-h3">' . esc_html__( 'Explore other research areas', 'tasued-lis' ) . '</h2><div class="tl-chips tl-chips--lg">' . $others . '</div></div></section>' : '';
	return $out;
}

/**
 * Other taxonomy pages (people groups, event types, collections…): filtered grid.
 */
function tl_archive_term( $term ) {
	global $wp_query;
	$tax   = get_taxonomy( $term->taxonomy );
	$type  = $tax && $tax->object_type ? $tax->object_type[0] : 'post';
	$cards = array( 'tl_person' => array( 'tl_card_person', 4 ), 'tl_event' => array( 'tl_card_event', 1 ), 'tl_achievement' => array( 'tl_card_achievement', 3 ), 'tl_opportunity' => array( 'tl_card_opportunity', 3 ), 'tl_collection' => array( 'tl_card_collection', 4 ) );
	$card  = isset( $cards[ $type ] ) ? $cards[ $type ] : array( 'tl_card_any', 3 );
	$posts = get_posts( array( 'post_type' => $type, 'numberposts' => 300, 'tax_query' => array( array( 'taxonomy' => $term->taxonomy, 'terms' => $term->term_id ) ), 'orderby' => 'tl_person' === $type ? array( 'menu_order' => 'ASC', 'title' => 'ASC' ) : 'date' ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
	$html  = '';
	foreach ( $posts as $p ) {
		$html .= call_user_func( $card[0], $p );
	}
	$filters = 'tl_person' === $type ? tl_filter_bar( array( 'area' => array( __( 'All research areas', 'tasued-lis' ), tl_term_options( 'tl_area' ) ) ), __( 'Search by name or interest', 'tasued-lis' ) ) : tl_filter_bar( array(), __( 'Search', 'tasued-lis' ) );
	$out   = tl_page_hero(
		array(
			'eyebrow' => esc_html( $tax ? $tax->labels->singular_name : '' ),
			'title'   => esc_html( $term->name ),
			'lead'    => wp_strip_all_tags( $term->description ),
			'actions' => isset( tl_post_types()[ $type ] ) ? tl_btn( tl_type_url( $type ), sprintf( /* translators: %s: listing */ __( 'All %s', 'tasued-lis' ), mb_strtolower( tl_type_label( $type ) ) ), 'ghost', 'arrow-right' ) : '',
		)
	);
	return $out . '<div class="tl-container tl-section" data-filter-scope>' . ( $posts ? $filters . tl_grid( $html, $card[1] ) : tl_empty( __( 'Nothing has been added here yet.', 'tasued-lis' ) ) ) . '</div>';
}

/**
 * News: the blog page, categories, tags and date archives.
 */
function tl_archive_news() {
	global $wp_query;
	$title = __( 'News and stories', 'tasued-lis' );
	$lead  = __( 'Achievements, research, events, defences, outreach and announcements from the department.', 'tasued-lis' );
	if ( is_category() || is_tag() ) {
		$title = single_term_title( '', false );
		$lead  = wp_strip_all_tags( term_description() );
	} elseif ( is_date() ) {
		$title = get_the_archive_title();
		$lead  = '';
	} elseif ( is_home() && get_option( 'page_for_posts' ) ) {
		$news_page = get_post( (int) get_option( 'page_for_posts' ) );
		$title     = get_the_title( $news_page );
		$lead      = has_excerpt( $news_page ) ? $news_page->post_excerpt : $lead; // Edit: Pages → News → Excerpt.
	}
	$current = is_category() ? get_queried_object_id() : 0;
	$chips   = '<a class="tl-chip' . ( ! $current ? ' is-active' : '' ) . '" href="' . esc_url( get_option( 'page_for_posts' ) ? get_permalink( get_option( 'page_for_posts' ) ) : home_url( '/' ) ) . '">' . esc_html__( 'All stories', 'tasued-lis' ) . '</a>';
	foreach ( tl_terms( 'category', array( 'hide_empty' => true ) ) as $c ) {
		$chips .= '<a class="tl-chip' . ( $current === $c->term_id ? ' is-active' : '' ) . '" href="' . esc_url( get_category_link( $c ) ) . '"' . ( $current === $c->term_id ? ' aria-current="page"' : '' ) . '>' . esc_html( $c->name ) . '</a>';
	}
	$out  = tl_page_hero( array( 'eyebrow' => esc_html__( 'News & Events', 'tasued-lis' ), 'title' => esc_html( $title ), 'lead' => $lead ) );
	$out .= '<nav class="tl-catnav" aria-label="' . esc_attr__( 'News categories', 'tasued-lis' ) . '"><div class="tl-container"><div class="tl-chips">' . $chips . '</div></div></nav>';
	if ( ! have_posts() ) {
		return $out . '<div class="tl-container tl-section">' . tl_empty( __( 'No stories here yet.', 'tasued-lis' ) ) . '</div>';
	}
	$html  = '';
	$first = true;
	while ( have_posts() ) {
		the_post();
		$feature = $first && ! is_paged();
		$html   .= $feature ? '<div class="tl-grid__feature">' . tl_card_news( get_post(), 'feature' ) . '</div>' : tl_card_news( get_post() );
		$first   = false;
	}
	wp_reset_postdata();
	return $out . '<div class="tl-container tl-section"><div class="tl-grid tl-grid--3 tl-grid--news">' . $html . '</div>' . tl_pager() . '</div>';
}

/**
 * Site search: results grouped by type, with counts.
 */
function tl_archive_search() {
	$q     = get_search_query();
	$types = array_merge( array( 'post' => __( 'News and articles', 'tasued-lis' ), 'page' => __( 'Pages', 'tasued-lis' ) ), array_map( function ( $d ) { return $d[1]; }, array_filter( tl_post_types(), function ( $d ) { return ! isset( $d[4]['public'] ) || $d[4]['public']; } ) ) );
	$form  = '<form class="tl-searchform" role="search" method="get" action="' . esc_url( home_url( '/' ) ) . '"><label class="screen-reader-text" for="tl-s-page">' . esc_html__( 'Search the website', 'tasued-lis' ) . '</label><input id="tl-s-page" type="search" name="s" value="' . esc_attr( $q ) . '" placeholder="' . esc_attr__( 'Search people, research, news, courses…', 'tasued-lis' ) . '"><button class="tl-btn tl-btn--primary" type="submit">' . tl_icon( 'search', 16 ) . esc_html__( 'Search', 'tasued-lis' ) . '</button></form>';
	$out   = tl_page_hero( array( 'eyebrow' => esc_html__( 'Search', 'tasued-lis' ), 'title' => $q ? sprintf( /* translators: %s: query */ esc_html__( 'Results for “%s”', 'tasued-lis' ), esc_html( $q ) ) : esc_html__( 'Search the website', 'tasued-lis' ), 'meta' => $form ) );
	if ( '' === trim( $q ) ) {
		return $out;
	}
	$body  = '';
	$total = 0;
	foreach ( $types as $type => $label ) {
		$res = get_posts( array( 'post_type' => $type, 's' => $q, 'numberposts' => 9, 'post_status' => 'publish' ) );
		if ( ! $res ) {
			continue;
		}
		$total += count( $res );
		$html   = '';
		foreach ( $res as $p ) {
			$html .= 'page' === $type ? '<article class="tl-news tl-news--list"><div class="tl-news__body"><h3 class="tl-news__title"><a href="' . esc_url( get_permalink( $p ) ) . '">' . esc_html( $p->post_title ) . '</a></h3><p class="tl-news__excerpt">' . esc_html( tl_summary( $p, 140 ) ) . '</p></div></article>' : tl_card_any( $p );
		}
		$body .= '<section class="tl-section tl-section--tight"><div class="tl-container"><h2 class="tl-h3">' . esc_html( $label ) . ' <span class="tl-count">' . count( $res ) . '</span></h2><div class="tl-grid tl-grid--' . ( in_array( $type, array( 'tl_person', 'tl_collection' ), true ) ? 4 : ( in_array( $type, array( 'page', 'tl_event', 'tl_publication' ), true ) ? 1 : 3 ) ) . '">' . $html . '</div></div></section>';
	}
	return $out . ( $body ? $body : '<div class="tl-container tl-section">' . tl_empty( __( 'No results. Check the spelling, try a shorter word, or browse the menu above.', 'tasued-lis' ) ) . '</div>' );
}

/**
 * Search covers people, research and the other records, not just posts and pages.
 */
function tl_search_types( $q ) {
	if ( ! is_admin() && $q->is_main_query() && $q->is_search() ) {
		$q->set( 'posts_per_page', 1 ); // The grouped view runs its own queries.
	}
}
add_action( 'pre_get_posts', 'tl_search_types' );

/**
 * Meta fields (researcher, abstract, keywords, position…) are searchable too.
 */
function tl_search_meta( $search, $q ) {
	global $wpdb;
	if ( is_admin() || ! $q->is_search() || '' === $q->get( 's' ) ) {
		return $search;
	}
	$like = '%' . $wpdb->esc_like( $q->get( 's' ) ) . '%';
	$keys = "'_tl_researcher','_tl_abstract','_tl_keywords','_tl_position','_tl_rank','_tl_interests','_tl_topic','_tl_person_name','_tl_name','_tl_organisation','_tl_code','_tl_authors','_tl_subjects','_tl_creators'";
	return preg_replace( '/^\s*AND\s*\(/', ' AND ( ' . $wpdb->prepare( "{$wpdb->posts}.ID IN ( SELECT post_id FROM {$wpdb->postmeta} WHERE meta_key IN ( {$keys} ) AND meta_value LIKE %s ) OR ", $like ), $search, 1 ); // phpcs:ignore WordPress.DB.PreparedSQL
}
add_filter( 'posts_search', 'tl_search_meta', 10, 2 );
