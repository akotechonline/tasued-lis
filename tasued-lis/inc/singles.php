<?php
/**
 * Single pages for every content type. The layout comes from the theme; the text comes
 * from each record's fields. Records may also add an Elementor body (shown under the facts).
 *
 * @package TASUED_LIS
 */

defined( 'ABSPATH' ) || exit;

/* ---------------------------------------------------------------------
 * Building blocks
 * ------------------------------------------------------------------- */

function tl_page_hero( $args ) {
	$a   = wp_parse_args( $args, array( 'eyebrow' => '', 'title' => '', 'lead' => '', 'meta' => '', 'actions' => '', 'media' => '', 'class' => '', 'crumbs' => true ) );
	$out = '<header class="tl-hero-page ' . esc_attr( $a['class'] ) . '"><div class="tl-container tl-hero-page__inner' . ( $a['media'] ? ' has-media' : '' ) . '"><div class="tl-hero-page__text">';
	$out .= $a['crumbs'] ? tl_breadcrumbs() : '';
	$out .= $a['eyebrow'] ? '<p class="tl-eyebrow">' . $a['eyebrow'] . '</p>' : ''; // phpcs:ignore
	$out .= '<h1 class="tl-hero-page__title">' . tl_kses_inline( $a['title'] ) . '</h1>';
	$out .= $a['lead'] ? '<p class="tl-hero-page__lead">' . esc_html( $a['lead'] ) . '</p>' : '';
	$out .= $a['meta'] ? '<div class="tl-hero-page__meta">' . $a['meta'] . '</div>' : '';
	$out .= $a['actions'] ? '<div class="tl-actions">' . $a['actions'] . '</div>' : '';
	$out .= '</div>' . ( $a['media'] ? '<div class="tl-hero-page__media">' . $a['media'] . '</div>' : '' ) . '</div></header>';
	return $out;
}

function tl_btn( $url, $text, $variant = 'primary', $icon = 'arrow-right', $external = false ) {
	if ( ! $url ) {
		return '';
	}
	return '<a class="tl-btn tl-btn--' . esc_attr( $variant ) . '" href="' . esc_url( $url ) . '"' . ( $external ? ' target="_blank" rel="noopener"' : '' ) . '>' . esc_html( $text ) . ( $icon ? tl_icon( $icon, 16 ) : '' ) . '</a>';
}

/**
 * Titled list from a "one item per line" field.
 */
function tl_list_block( $title, $text, $icon = 'check', $id = '' ) {
	$items = is_array( $text ) ? $text : tl_lines( $text );
	if ( ! $items ) {
		return '';
	}
	$out = '<section class="tl-block"' . ( $id ? ' id="' . esc_attr( $id ) . '"' : '' ) . '><h2 class="tl-block__title">' . esc_html( $title ) . '</h2><ul class="tl-ticks">';
	foreach ( $items as $i ) {
		$out .= '<li>' . tl_icon( $icon, 16 ) . '<span>' . esc_html( $i ) . '</span></li>';
	}
	return $out . '</ul></section>';
}

function tl_text_block( $title, $text, $id = '' ) {
	return $text ? '<section class="tl-block"' . ( $id ? ' id="' . esc_attr( $id ) . '"' : '' ) . '><h2 class="tl-block__title">' . esc_html( $title ) . '</h2><div class="tl-prose">' . wp_kses_post( wpautop( $text ) ) . '</div></section>' : '';
}

/**
 * "Label: value" facts list. Rows with empty values are skipped.
 */
function tl_facts( $rows, $title = '' ) {
	$out = '';
	foreach ( $rows as $label => $value ) {
		if ( '' !== trim( wp_strip_all_tags( (string) $value ) ) ) {
			$out .= '<div><dt>' . esc_html( $label ) . '</dt><dd>' . wp_kses_post( $value ) . '</dd></div>';
		}
	}
	return $out ? '<div class="tl-facts">' . ( $title ? '<h2 class="tl-facts__title">' . esc_html( $title ) . '</h2>' : '' ) . '<dl>' . $out . '</dl></div>' : '';
}

function tl_person_link( $id ) {
	$id = (int) $id;
	return $id && 'publish' === get_post_status( $id ) ? '<a href="' . esc_url( get_permalink( $id ) ) . '">' . esc_html( get_the_title( $id ) ) . '</a>' : '';
}

function tl_people_links( $value ) {
	return implode( ', ', array_map( function ( $p ) { return tl_person_link( $p->ID ); }, tl_people( $value ) ) );
}

function tl_terms_links( $post_id, $tax ) {
	$terms = get_the_terms( $post_id, $tax );
	if ( ! $terms || is_wp_error( $terms ) ) {
		return '';
	}
	$tax_obj = get_taxonomy( $tax );
	return implode( ', ', array_map( function ( $t ) use ( $tax_obj ) { return $tax_obj && $tax_obj->public ? '<a href="' . esc_url( get_term_link( $t ) ) . '">' . esc_html( $t->name ) . '</a>' : esc_html( $t->name ); }, $terms ) );
}

/**
 * The record's own body: Elementor layout when built with it, otherwise the editor text.
 */
function tl_body( $post ) {
	if ( tl_is_elementor_post( $post->ID ) && class_exists( '\Elementor\Plugin' ) ) {
		return \Elementor\Plugin::$instance->frontend->get_builder_content_for_display( $post->ID );
	}
	$content = apply_filters( 'the_content', $post->post_content ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals
	return trim( wp_strip_all_tags( $content ) ) ? '<div class="tl-prose">' . $content . '</div>' : '';
}

function tl_related( $title, $query_args, $card = 'tl_card_any', $cols = 3, $more = '' ) {
	$q = new WP_Query( array_merge( array( 'posts_per_page' => 3, 'no_found_rows' => true, 'ignore_sticky_posts' => true ), $query_args ) );
	if ( ! $q->have_posts() ) {
		return '';
	}
	$html = '';
	foreach ( $q->posts as $p ) {
		$html .= call_user_func( $card, $p );
	}
	return '<section class="tl-related"><div class="tl-container"><div class="tl-heading tl-heading--split"><h2 class="tl-h2">' . esc_html( $title ) . '</h2>' . $more . '</div><div class="tl-grid tl-grid--' . (int) $cols . '">' . $html . '</div></div></section>';
}

function tl_share_links( $post ) {
	$url   = rawurlencode( get_permalink( $post ) );
	$title = rawurlencode( get_the_title( $post ) );
	$items = array(
		'whatsapp' => array( 'WhatsApp', 'https://wa.me/?text=' . $title . '%20' . $url ),
		'facebook' => array( 'Facebook', 'https://www.facebook.com/sharer/sharer.php?u=' . $url ),
		'linkedin' => array( 'LinkedIn', 'https://www.linkedin.com/sharing/share-offsite/?url=' . $url ),
		'x'        => array( 'X', 'https://x.com/intent/post?url=' . $url . '&text=' . $title ),
	);
	$out = '<div class="tl-share"><span class="tl-share__label">' . esc_html__( 'Share', 'tasued-lis' ) . '</span>';
	foreach ( $items as $k => $i ) {
		$out .= '<a class="tl-iconbtn" href="' . esc_url( $i[1] ) . '" target="_blank" rel="noopener" aria-label="' . esc_attr( sprintf( /* translators: %s: network */ __( 'Share on %s', 'tasued-lis' ), $i[0] ) ) . '">' . tl_icon( $k, 17 ) . '</a>';
	}
	return $out . '<button type="button" class="tl-iconbtn" data-copy="' . esc_attr( get_permalink( $post ) ) . '" aria-label="' . esc_attr__( 'Copy link', 'tasued-lis' ) . '">' . tl_icon( 'link', 17 ) . '</button></div>';
}

/* ---------------------------------------------------------------------
 * Router
 * ------------------------------------------------------------------- */

function tl_render_single( $post ) {
	$type = $post->post_type;
	if ( function_exists( 'tl_single_' . $type ) ) {
		return call_user_func( 'tl_single_' . $type, $post );
	}
	return 'post' === $type ? tl_single_post( $post ) : tl_single_generic( $post );
}

function tl_single_generic( $post ) {
	return tl_page_hero( array( 'title' => esc_html( get_the_title( $post ) ) ) ) . '<div class="tl-container tl-container--narrow tl-section">' . tl_body( $post ) . '</div>';
}

/* ---------------------------------------------------------------------
 * People
 * ------------------------------------------------------------------- */

function tl_single_tl_person( $post ) {
	$id       = $post->ID;
	$groups   = tl_term_names( $id, 'tl_group' );
	$group    = $groups ? $groups[0] : __( 'People', 'tasued-lis' );
	$pos      = tl_meta( 'position', $id );
	$rank     = tl_meta( 'rank', $id );
	$email    = tl_meta( 'email', $id );
	$role     = implode( ' · ', array_filter( array( $rank, $pos !== $rank ? $pos : '' ) ) );
	$profiles = array();
	$icons = array( 'scopus' => 'search-check', 'wos' => 'database', 'academia' => 'school', 'semantic' => 'network', 'website' => 'globe' );
	foreach ( array( 'website' => __( 'Website', 'tasued-lis' ), 'scholar' => 'Google Scholar', 'orcid' => 'ORCID', 'researchgate' => 'ResearchGate', 'scopus' => 'Scopus', 'wos' => 'Web of Science', 'academia' => 'Academia.edu', 'semantic' => 'Semantic Scholar', 'linkedin' => 'LinkedIn', 'x' => 'X' ) as $k => $label ) {
		if ( tl_meta( $k, $id ) ) {
			$profiles[ $k ] = '<a class="tl-profile-link" href="' . esc_url( tl_meta( $k, $id ) ) . '" target="_blank" rel="noopener">' . tl_icon( isset( $icons[ $k ] ) ? $icons[ $k ] : $k, 16 ) . esc_html( $label ) . tl_icon( 'external', 13 ) . '</a>';
		}
	}
	$mail = $email ? '<a class="tl-profile2__email" href="mailto:' . esc_attr( antispambot( $email ) ) . '">' . tl_icon( 'mail', 18 ) . esc_html( antispambot( $email ) ) . '</a>' : '';

	// Hero.
	$out  = '<header class="tl-profile2"><div class="tl-container tl-profile2__inner"><div class="tl-profile2__photo">' . tl_thumb( $id, 'tl-portrait', 'tl-profile2__img', tl_initials( $post->post_title ) ) . '</div><div class="tl-profile2__text">' . tl_breadcrumbs();
	$out .= '<p class="tl-eyebrow">' . esc_html( $group ) . '</p><h1 class="tl-profile2__name">' . esc_html( get_the_title( $post ) ) . '</h1>' . ( $role ? '<p class="tl-profile2__role">' . esc_html( $role ) . '</p>' : '' );
	$out .= tl_demo_note( $id ) . $mail;
	$actions = ( tl_meta( 'cv', $id ) ? tl_btn( wp_get_attachment_url( (int) tl_meta( 'cv', $id ) ), __( 'Download CV', 'tasued-lis' ), 'gold', 'download' ) : '' ) . ( tl_meta( 'supervises', $id ) ? tl_btn( tl_page_url( 'postgraduate' ), __( 'Postgraduate supervision', 'tasued-lis' ), 'ghost-light', 'arrow-right' ) : '' );
	$out .= $actions ? '<div class="tl-actions">' . $actions . '</div>' : '';
	$out .= '</div></div></header>';

	// Numbered sections (only those with content).
	$areas    = tl_term_names( $id, 'tl_area' );
	$sections = array();
	$bio      = tl_body( $post );
	if ( $bio ) {
		$sections['biography'] = array( __( 'Biography', 'tasued-lis' ), $bio );
	}
	$list = function ( $items, $icon = '' ) {
		$items = is_array( $items ) ? $items : tl_lines( $items );
		if ( ! $items ) {
			return '';
		}
		$o = '<ul class="tl-plist">';
		foreach ( $items as $i ) {
			$o .= '<li>' . esc_html( $i ) . '</li>';
		}
		return $o . '</ul>';
	};
	$facts_student = tl_facts(
		array(
			__( 'Programme', 'tasued-lis' )      => esc_html( tl_meta( 'programme', $id ) ),
			__( 'Research topic', 'tasued-lis' ) => esc_html( tl_meta( 'topic', $id ) ),
			__( 'Supervisor', 'tasued-lis' )     => tl_person_link( tl_meta( 'supervisor', $id ) ),
			__( 'Year of entry', 'tasued-lis' )  => esc_html( tl_meta( 'entry_year', $id ) ),
			__( 'Years served', 'tasued-lis' )   => esc_html( tl_meta( 'term', $id ) ),
		)
	);
	if ( $facts_student ) {
		$sections['details'] = array( __( 'Details', 'tasued-lis' ), $facts_student );
	}
	if ( tl_meta( 'education', $id ) ) {
		$sections['education'] = array( __( 'Educational background', 'tasued-lis' ), $list( tl_meta( 'education', $id ) ) );
	}
	$interests = array_merge( $areas, tl_lines( tl_meta( 'interests', $id ) ) );
	if ( $interests ) {
		$chips = '';
		foreach ( tl_terms_objects( $id, 'tl_area' ) as $t ) {
			$chips .= '<a class="tl-chip tl-chip--area" href="' . esc_url( get_term_link( $t ) ) . '">' . esc_html( $t->name ) . '</a>';
		}
		$lower = array_map( 'strtolower', $areas );
		foreach ( tl_lines( tl_meta( 'interests', $id ) ) as $i ) {
			if ( in_array( strtolower( $i ), $lower, true ) ) {
				continue; // Already shown as a research-area link.
			}
			$chips .='<span class="tl-chip tl-chip--area">' . esc_html( $i ) . '</span>';
		}
		$sections['research-interests'] = array( __( 'Research interests', 'tasued-lis' ), '<div class="tl-chips tl-chips--lg">' . $chips . '</div>' );
	}
	if ( tl_meta( 'courses', $id ) ) {
		$sections['courses'] = array( __( 'Courses taught', 'tasued-lis' ), $list( tl_meta( 'courses', $id ) ) );
	}
	// Available projects: repository items this person authored (publications) or supervised.
	$linked = get_posts( array( 'post_type' => 'tl_publication', 'numberposts' => 30, 'meta_key' => '_tl_year', 'orderby' => 'meta_value', 'order' => 'DESC', 'meta_query' => array( array( 'key' => '_tl_people', 'compare' => 'REGEXP', 'value' => '(^|,)' . $id . '(,|$)' ) ) ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
	$supd   = get_posts( array( 'post_type' => 'tl_research', 'numberposts' => 30, 'meta_key' => '_tl_year', 'orderby' => 'meta_value', 'order' => 'DESC', 'meta_query' => array( 'relation' => 'OR', array( 'key' => '_tl_supervisor', 'value' => $id ), array( 'key' => '_tl_co_supervisor', 'value' => $id ) ) ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
	if ( $linked || $supd ) {
		$html  = '<div class="tl-ir-list">';
		$all   = array_merge( $linked, $supd );
		foreach ( array_slice( $all, 0, 6 ) as $p ) {
			$html .= tl_card_repo( $p );
		}
		/* translators: %d: number of items */
		$html .= count( $all ) > 6 ? '<p class="tl-note">' . esc_html( sprintf( __( '%d more items in the repository.', 'tasued-lis' ), count( $all ) - 6 ) ) . '</p>' : '';
		$sections['available-projects'] = array( __( 'Available projects', 'tasued-lis' ), $html . '</div>' . tl_more( add_query_arg( 'rq', rawurlencode( preg_replace( '/^(Prof|Dr|Mrs|Mr|Miss)\.\s+/', '', $post->post_title ) ), tl_type_url( 'tl_research' ) ) . '#tl-repo', __( 'Search the repository', 'tasued-lis' ) ) );
	}
	// Selected publications: the lecturer's own APA list, with links made clickable.
	$pubs = tl_lines( tl_meta( 'publications', $id ) );
	if ( $pubs ) {
		$html = '<ol class="tl-apa">';
		foreach ( $pubs as $ref ) {
			$html .= '<li>' . tl_linkify_reference( $ref ) . '</li>';
		}
		$sections['publications'] = array( __( 'Selected publications', 'tasued-lis' ), $html . '</ol>' );
	}
	if ( tl_meta( 'projects', $id ) ) {
		$sections['current-research'] = array( __( 'Current research and projects', 'tasued-lis' ), $list( tl_meta( 'projects', $id ) ) );
	}
	if ( tl_meta( 'memberships', $id ) ) {
		$sections['memberships'] = array( __( 'Professional memberships', 'tasued-lis' ), $list( tl_meta( 'memberships', $id ) ) );
	}
	if ( tl_meta( 'awards', $id ) ) {
		$sections['awards'] = array( __( 'Awards and recognition', 'tasued-lis' ), $list( tl_meta( 'awards', $id ) ) );
	}
	if ( $profiles ) {
		$sections['profiles'] = array( __( 'Academic and professional profiles', 'tasued-lis' ), '<div class="tl-profile-links">' . implode( '', $profiles ) . '</div>' );
	}
	$contact  = '<div class="tl-pcontact">';
	$contact .= $email ? '<div><span>' . esc_html__( 'Official email', 'tasued-lis' ) . '</span><a href="mailto:' . esc_attr( antispambot( $email ) ) . '">' . esc_html( antispambot( $email ) ) . '</a></div>' : '<div><span>' . esc_html__( 'Department office', 'tasued-lis' ) . '</span><a href="mailto:' . esc_attr( antispambot( tl_opt( 'email' ) ) ) . '">' . esc_html( antispambot( tl_opt( 'email' ) ) ) . '</a></div>';
	$contact .= tl_meta( 'office', $id ) ? '<div><span>' . esc_html__( 'Office', 'tasued-lis' ) . '</span><strong>' . esc_html( tl_meta( 'office', $id ) ) . '</strong></div>' : '';
	$contact .= '</div><div class="tl-actions">' . tl_btn( tl_type_url( 'tl_person' ), __( 'All people', 'tasued-lis' ), 'ghost', 'arrow-left' ) . ( tl_meta( 'supervises', $id ) ? tl_btn( tl_page_url( 'phd' ), __( 'PhD admission', 'tasued-lis' ), 'ghost', 'arrow-right' ) : '' ) . '</div>';
	$sections['contact'] = array( __( 'Contact', 'tasued-lis' ), $contact );

	$main = '';
	$nav  = '';
	$n    = 0;
	foreach ( $sections as $anchor => $sec ) {
		$n++;
		$num   = str_pad( (string) $n, 2, '0', STR_PAD_LEFT );
		$main .= '<section class="tl-psec' . ( 'biography' === $anchor ? ' tl-psec--lead' : '' ) . '" id="' . esc_attr( $anchor ) . '"><h2 class="tl-psec__title"><span aria-hidden="true">' . esc_html( $num ) . '</span>' . esc_html( $sec[0] ) . '</h2>' . $sec[1] . '</section>';
		$nav  .= '<li><a href="#' . esc_attr( $anchor ) . '"><span aria-hidden="true">' . esc_html( $num ) . '</span>' . esc_html( $sec[0] ) . '</a></li>';
	}

	// Sidebar: on this page, facts, supervision, students, more people.
	$side  = '<nav class="tl-onpage" aria-label="' . esc_attr__( 'On this page', 'tasued-lis' ) . '"><p class="tl-facts__title">' . esc_html__( 'On this page', 'tasued-lis' ) . '</p><ol>' . $nav . '</ol></nav>';
	$students = get_posts( array( 'post_type' => 'tl_person', 'numberposts' => 12, 'meta_key' => '_tl_supervisor', 'meta_value' => $id ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
	if ( $students ) {
		$side .= '<div class="tl-side-list"><h2 class="tl-facts__title">' . esc_html__( 'Postgraduate students', 'tasued-lis' ) . '</h2><div class="tl-stack">';
		foreach ( $students as $st ) {
			$side .= tl_card_person( $st, 'compact' );
		}
		$side .= '</div></div>';
	}
	$group_ids = array_filter( wp_list_pluck( (array) get_the_terms( $id, 'tl_group' ), 'term_id' ) );
	$more      = $group_ids ? get_posts( array( 'post_type' => 'tl_person', 'post__not_in' => array( $id ), 'numberposts' => 8, 'orderby' => array( 'menu_order' => 'ASC', 'title' => 'ASC' ), 'tax_query' => array( array( 'taxonomy' => 'tl_group', 'terms' => $group_ids ) ) ) ) : array(); // phpcs:ignore WordPress.DB.SlowDBQuery
	if ( $more ) {
		/* translators: %s: group, e.g. Lecturers */
		$side .= '<div class="tl-side-list tl-more-people"><h2 class="tl-facts__title">' . esc_html( sprintf( __( 'More %s', 'tasued-lis' ), mb_strtolower( $group ) ) ) . '</h2><ul>';
		foreach ( $more as $m ) {
			$side .= '<li><a href="' . esc_url( get_permalink( $m ) ) . '">' . esc_html( $m->post_title ) . tl_icon( 'arrow-right', 15 ) . '</a><span>' . esc_html( tl_meta( 'rank', $m->ID ) ? tl_meta( 'rank', $m->ID ) : tl_meta( 'position', $m->ID ) ) . '</span></li>';
		}
		$side .= '</ul></div>';
	}
	return $out . '<div class="tl-container tl-split tl-section tl-profile2__body"><div class="tl-split__main">' . $main . '</div><aside class="tl-split__side tl-split__side--sticky">' . $side . '</aside></div>';
}

/**
 * An APA reference with its web address or DOI turned into a link.
 */
function tl_linkify_reference( $ref ) {
	$html = esc_html( $ref );
	$html = preg_replace( '#(https?://[^\s<]+[^\s<.,;)])#', '<a href="$1" target="_blank" rel="noopener">$1</a>', $html );
	if ( false === strpos( $html, '<a ' ) ) {
		$html = preg_replace( '#\b(10\.\d{4,9}/[^\s<]+[^\s<.,;)])#', '<a href="https://doi.org/$1" target="_blank" rel="noopener">$1</a>', $html );
	}
	return $html;
}

/**
 * Term objects of a post (empty array when none).
 */
function tl_terms_objects( $post_id, $tax ) {
	$t = get_the_terms( $post_id, $tax );
	return $t && ! is_wp_error( $t ) ? $t : array();
}

/* ---------------------------------------------------------------------
 * Research outputs and publications
 * ------------------------------------------------------------------- */

function tl_single_tl_research( $post ) {
	return tl_repo_record( $post );
}

function tl_research_citation( $post ) {
	$type = tl_meta( 'research_type', $post->ID );
	$kind = 'PhD thesis' === $type ? 'Doctoral thesis' : ( "Master's dissertation" === $type ? "Master's dissertation" : 'Undergraduate project' );
	return sprintf( '%1$s (%2$s). %3$s [%4$s]. %5$s, %6$s.', tl_meta( 'researcher', $post->ID ), tl_meta( 'year', $post->ID ), get_the_title( $post ), $kind, tl_opt( 'department' ), tl_opt( 'university' ) );
}

function tl_cite_box( $citation ) {
	return $citation ? '<div class="tl-cite"><h2 class="tl-facts__title">' . esc_html__( 'Cite this', 'tasued-lis' ) . '</h2><p>' . esc_html( $citation ) . '</p><button type="button" class="tl-btn tl-btn--ghost tl-btn--sm" data-copy="' . esc_attr( $citation ) . '">' . tl_icon( 'link', 15 ) . esc_html__( 'Copy citation', 'tasued-lis' ) . '</button></div>' : '';
}

function tl_single_tl_publication( $post ) {
	return tl_repo_record( $post );
}

/* ---------------------------------------------------------------------
 * Projects
 * ------------------------------------------------------------------- */

function tl_single_tl_project( $post ) {
	$id     = $post->ID;
	$status = tl_meta( 'status', $id );
	$out    = tl_page_hero(
		array(
			'eyebrow' => tl_pill( $status, 'Ongoing' === $status ? 'live' : '' ) . ( tl_meta( 'period', $id ) ? ' <span>' . esc_html( tl_meta( 'period', $id ) ) . '</span>' : '' ),
			'title'   => esc_html( get_the_title( $post ) ),
			'lead'    => has_excerpt( $post ) ? $post->post_excerpt : '',
			'meta'    => tl_demo_note( $id ),
			'class'   => 'tl-hero-page--project',
			'media'   => has_post_thumbnail( $post ) ? get_the_post_thumbnail( $post, 'large', array( 'class' => 'tl-hero-page__img', 'fetchpriority' => 'high' ) ) : '',
		)
	);
	$main  = tl_body( $post ) ? '<section class="tl-block" id="about"><h2 class="tl-block__title">' . esc_html__( 'About the project', 'tasued-lis' ) . '</h2>' . tl_body( $post ) . '</section>' : '';
	$main .= tl_list_block( __( 'Objectives', 'tasued-lis' ), tl_meta( 'objectives', $id ), 'compass', 'objectives' );
	$acts  = tl_lines( tl_meta( 'activities', $id ) );
	if ( $acts ) {
		$main .= '<section class="tl-block" id="activities"><h2 class="tl-block__title">' . esc_html__( 'Activities', 'tasued-lis' ) . '</h2><ol class="tl-steps-list">';
		foreach ( $acts as $a ) {
			$parts = array_map( 'trim', explode( '|', $a, 2 ) );
			$main .= '<li>' . ( isset( $parts[1] ) ? '<span class="tl-steps-list__when">' . esc_html( $parts[0] ) . '</span><span>' . esc_html( $parts[1] ) . '</span>' : '<span>' . esc_html( $parts[0] ) . '</span>' ) . '</li>';
		}
		$main .= '</ol></section>';
	}
	$gallery = array_filter( array_map( 'absint', explode( ',', (string) tl_meta( 'gallery', $id ) ) ) );
	if ( $gallery ) {
		$main .= '<section class="tl-block" id="media"><h2 class="tl-block__title">' . esc_html__( 'Photographs and media', 'tasued-lis' ) . '</h2><div class="tl-gallery-grid">';
		foreach ( $gallery as $img ) {
			$cap   = wp_get_attachment_caption( $img );
			$main .= '<figure><a href="' . esc_url( wp_get_attachment_url( $img ) ) . '" data-lightbox="gallery">' . wp_get_attachment_image( $img, 'tl-card', false, array( 'loading' => 'lazy' ) ) . '</a>' . ( $cap ? '<figcaption>' . esc_html( $cap ) . '</figcaption>' : '' ) . '</figure>';
		}
		$main .= '</div></section>';
	}
	if ( tl_meta( 'video', $id ) ) {
		$embed = wp_oembed_get( tl_meta( 'video', $id ) );
		$main .= $embed ? '<section class="tl-block"><div class="tl-embed">' . $embed . '</div></section>' : '';
	}
	$main .= tl_list_block( __( 'Outcomes and impact', 'tasued-lis' ), tl_meta( 'outcomes', $id ), 'sparkles', 'outcomes' );
	$main .= tl_list_block( __( 'Publications, reports and presentations', 'tasued-lis' ), tl_meta( 'outputs', $id ), 'file-text' );
	$main .= tl_list_block( __( 'Datasets and resources', 'tasued-lis' ), tl_meta( 'resources', $id ), 'database' );
	$side  = tl_facts(
		array(
			__( 'Status', 'tasued-lis' )         => esc_html( $status ),
			__( 'Period', 'tasued-lis' )         => esc_html( tl_meta( 'period', $id ) ),
			__( 'Project leads', 'tasued-lis' )  => tl_people_links( tl_meta( 'leads', $id ) ),
			__( 'Research areas', 'tasued-lis' ) => tl_terms_links( $id, 'tl_area' ),
		),
		__( 'Project at a glance', 'tasued-lis' )
	);
	$side .= tl_list_block( __( 'Project team', 'tasued-lis' ), tl_meta( 'team', $id ), 'users' );
	$side .= tl_list_block( __( 'Communities and partners', 'tasued-lis' ), tl_meta( 'partners', $id ), 'handshake' );
	$out  .= '<div class="tl-container tl-split tl-section"><div class="tl-split__main">' . $main . '</div><aside class="tl-split__side tl-split__side--sticky">' . ( tl_sale_ready( $id ) ? '<a class="tl-btn tl-btn--gold" href="#tl-buy">' . esc_html( sprintf( /* translators: %s: price */ __( 'Get the full collection: ₦%s', 'tasued-lis' ), number_format( tl_sale_price( $id ) ) ) ) . '</a>' : '' ) . $side . '</aside></div>';
	$out  .= tl_sale_ready( $id ) ? '<section class="tl-section tl-bg--tint"><div class="tl-container">' . tl_buy_box( $id ) . '</div></section>' : '';
	$out  .= tl_related( __( 'Related news', 'tasued-lis' ), array( 'post_type' => 'post', 's' => get_the_title( $post ) ), 'tl_card_news' );
	return $out . tl_related( __( 'Other departmental projects', 'tasued-lis' ), array( 'post_type' => 'tl_project', 'post__not_in' => array( $id ) ), 'tl_card_project' );
}

/* ---------------------------------------------------------------------
 * Events
 * ------------------------------------------------------------------- */

function tl_single_tl_event( $post ) {
	$id   = $post->ID;
	$date = tl_meta( 'date', $id );
	$d    = tl_date_parts( $date );
	$past = $d && $d['ts'] < strtotime( wp_date( 'Y-m-d' ) );
	$when = $d ? $d['full'] . ( tl_meta( 'end_date', $id ) && tl_date_parts( tl_meta( 'end_date', $id ) ) ? ' – ' . tl_date_parts( tl_meta( 'end_date', $id ) )['full'] : '' ) : '';
	$gcal = $d ? add_query_arg( array( 'action' => 'TEMPLATE', 'text' => get_the_title( $post ), 'dates' => gmdate( 'Ymd', $d['ts'] ) . '/' . gmdate( 'Ymd', strtotime( ( tl_meta( 'end_date', $id ) ? tl_meta( 'end_date', $id ) : $date ) . ' +1 day' ) ), 'location' => tl_meta( 'venue', $id ), 'details' => get_permalink( $post ) ), 'https://calendar.google.com/calendar/render' ) : '';
	$actions = $past ? tl_btn( tl_meta( 'report_url', $id ), __( 'Read the report and photos', 'tasued-lis' ) ) : tl_btn( tl_meta( 'register_url', $id ), __( 'Register or join', 'tasued-lis' ), 'primary', 'arrow-right', true ) . ( $gcal ? tl_btn( $gcal, __( 'Add to calendar', 'tasued-lis' ), 'ghost', 'calendar', true ) : '' );
	$out  = tl_page_hero(
		array(
			'eyebrow' => esc_html( tl_event_type_name( $id ) . ( $past ? ' · ' . __( 'Past event', 'tasued-lis' ) : '' ) ),
			'title'   => esc_html( get_the_title( $post ) ),
			'meta'    => tl_demo_note( $id ) . ( $when ? '<span>' . tl_icon( 'calendar', 16 ) . esc_html( $when ) . '</span>' : '' ) . ( tl_meta( 'time', $id ) ? '<span>' . tl_icon( 'clock', 16 ) . esc_html( tl_meta( 'time', $id ) ) . '</span>' : '' ) . ( tl_meta( 'venue', $id ) ? '<span>' . tl_icon( 'map-pin', 16 ) . esc_html( tl_meta( 'venue', $id ) ) . '</span>' : '' ),
			'actions' => $actions,
			'media'   => has_post_thumbnail( $post ) ? get_the_post_thumbnail( $post, 'large', array( 'class' => 'tl-hero-page__img' ) ) : tl_date_badge( $date ),
		)
	);
	$side = tl_facts(
		array(
			__( 'Date', 'tasued-lis' )      => esc_html( $when ),
			__( 'Time', 'tasued-lis' )      => esc_html( tl_meta( 'time', $id ) ),
			__( 'Venue', 'tasued-lis' )     => esc_html( tl_meta( 'venue', $id ) ),
			__( 'Format', 'tasued-lis' )    => esc_html( tl_meta( 'mode', $id ) ),
			__( 'For', 'tasued-lis' )       => esc_html( tl_meta( 'audience', $id ) ),
			__( 'Organiser', 'tasued-lis' ) => esc_html( tl_meta( 'organiser', $id ) ),
		),
		__( 'Event details', 'tasued-lis' )
	);
	$body = tl_body( $post );
	$out .= '<div class="tl-container tl-split tl-section"><div class="tl-split__main">' . ( $body ? $body : tl_empty( __( 'More details about this event will be published soon.', 'tasued-lis' ) ) ) . tl_share_links( $post ) . '</div><aside class="tl-split__side">' . $side . '</aside></div>';
	return $out . tl_related( __( 'More upcoming events', 'tasued-lis' ), array_merge( array( 'post_type' => 'tl_event', 'post__not_in' => array( $id ) ), tl_events_args( 'upcoming', 3 ) ), 'tl_card_event', 3, tl_more( tl_type_url( 'tl_event' ), __( 'Full events calendar', 'tasued-lis' ) ) );
}

/* ---------------------------------------------------------------------
 * Students and alumni
 * ------------------------------------------------------------------- */

function tl_single_tl_achievement( $post ) {
	$id    = $post->ID;
	$d     = tl_date_parts( tl_meta( 'date', $id ) );
	$types = tl_term_names( $id, 'tl_award_type' );
	$out   = tl_page_hero(
		array(
			'eyebrow' => esc_html( implode( ' · ', array_filter( array( $types ? $types[0] : __( 'Achievement', 'tasued-lis' ), $d ? $d['month'] . ' ' . $d['year'] : '' ) ) ) ),
			'title'   => esc_html( get_the_title( $post ) ),
			'meta'    => tl_demo_note( $id ) . '<span>' . tl_icon( 'trophy', 16 ) . esc_html( implode( ' · ', array_filter( array( tl_meta( 'person_name', $id ), tl_meta( 'level', $id ) ) ) ) ) . '</span>',
			'media'   => has_post_thumbnail( $post ) ? get_the_post_thumbnail( $post, 'large', array( 'class' => 'tl-hero-page__img' ) ) : '',
		)
	);
	$side = tl_facts(
		array(
			__( 'Name', 'tasued-lis' )                  => tl_meta( 'person', $id ) ? tl_person_link( tl_meta( 'person', $id ) ) : esc_html( tl_meta( 'person_name', $id ) ),
			__( 'Level / role', 'tasued-lis' )          => esc_html( tl_meta( 'level', $id ) ),
			__( 'Achievement', 'tasued-lis' )           => tl_terms_links( $id, 'tl_award_type' ),
			__( 'Awarding organisation', 'tasued-lis' ) => esc_html( tl_meta( 'organisation', $id ) ),
			__( 'Date', 'tasued-lis' )                  => $d ? esc_html( $d['full'] ) : '',
		),
		__( 'Record', 'tasued-lis' )
	);
	$out .= '<div class="tl-container tl-split tl-section"><div class="tl-split__main">' . tl_body( $post ) . tl_share_links( $post ) . '</div><aside class="tl-split__side">' . $side . '</aside></div>';
	return $out . tl_related( __( 'More achievements', 'tasued-lis' ), array( 'post_type' => 'tl_achievement', 'post__not_in' => array( $id ) ), 'tl_card_achievement', 3, tl_more( tl_type_url( 'tl_achievement' ), __( 'All achievements', 'tasued-lis' ) ) );
}

function tl_single_tl_graduate( $post ) {
	$id   = $post->ID;
	$out  = '<header class="tl-profile-hero tl-profile-hero--grad"><div class="tl-container tl-profile-hero__inner"><div class="tl-profile-hero__photo">' . tl_thumb( $id, 'tl-portrait', 'tl-profile-hero__img', tl_initials( $post->post_title ) ) . '</div><div class="tl-profile-hero__text">' . tl_breadcrumbs();
	$out .= '<p class="tl-eyebrow">' . esc_html( sprintf( /* translators: %s: year */ __( 'Best Graduating Student · %s', 'tasued-lis' ), tl_meta( 'year', $id ) ) ) . '</p><h1 class="tl-hero-page__title">' . esc_html( get_the_title( $post ) ) . '</h1>';
	$out .= '<p class="tl-profile-hero__role">' . tl_icon( 'award', 18 ) . esc_html( tl_meta( 'class', $id ) ) . ( tl_meta( 'show_cgpa', $id ) && tl_meta( 'cgpa', $id ) ? ' · CGPA ' . esc_html( tl_meta( 'cgpa', $id ) ) : '' ) . '</p>' . tl_demo_note( $id );
	$out .= tl_meta( 'now', $id ) ? '<p class="tl-profile-hero__now">' . esc_html__( 'Now:', 'tasued-lis' ) . ' ' . esc_html( tl_meta( 'now', $id ) ) . '</p>' : '';
	$out .= '</div></div></header>';
	$adv  = tl_meta( 'advice', $id ) ? '<blockquote class="tl-bigquote">' . tl_icon( 'quote', 30 ) . '<p>' . esc_html( tl_meta( 'advice', $id ) ) . '</p><cite>' . esc_html__( 'Advice to current students', 'tasued-lis' ) . '</cite></blockquote>' : '';
	$out .= '<div class="tl-container tl-container--narrow tl-section">' . tl_body( $post ) . $adv . '</div>';
	return $out . tl_related( __( 'More best graduating students', 'tasued-lis' ), array( 'post_type' => 'tl_graduate', 'post__not_in' => array( $id ), 'posts_per_page' => 4, 'meta_key' => '_tl_year', 'orderby' => 'meta_value', 'order' => 'DESC' ), 'tl_card_graduate', 4, tl_more( tl_type_url( 'tl_graduate' ), __( 'The full archive', 'tasued-lis' ) ) );
}

function tl_single_tl_alumni( $post ) {
	$id    = $post->ID;
	$name  = tl_meta( 'name', $id );
	$role  = implode( ', ', array_filter( array( tl_meta( 'role', $id ), tl_meta( 'organisation', $id ) ) ) );
	$quote = tl_meta( 'quote', $id );
	$out   = '<header class="tl-profile2 tl-alumni-hero"><div class="tl-container tl-profile2__inner"><div class="tl-profile2__photo">' . tl_thumb( $id, 'tl-portrait', 'tl-profile2__img', tl_initials( $name ) ) . '</div><div class="tl-profile2__text">' . tl_breadcrumbs();
	/* translators: %s: year */
	$out  .= '<p class="tl-eyebrow">' . esc_html( tl_meta( 'grad_year', $id ) ? sprintf( __( 'Alumni story · Class of %s', 'tasued-lis' ), tl_meta( 'grad_year', $id ) ) : __( 'Alumni story', 'tasued-lis' ) ) . '</p><h1 class="tl-profile2__name tl-alumni-hero__title">' . esc_html( get_the_title( $post ) ) . '</h1>';
	$out  .= '<p class="tl-profile2__role"><strong>' . esc_html( $name ) . '</strong>' . ( $role ? '<br>' . esc_html( $role ) : '' ) . '</p>';
	$out  .= tl_meta( 'linkedin', $id ) ? '<div class="tl-actions">' . tl_btn( tl_meta( 'linkedin', $id ), __( 'Connect on LinkedIn', 'tasued-lis' ), 'ghost-light', 'linkedin', true ) . '</div>' : '';
	$out  .= '</div></div></header>';

	$main  = $quote ? '<blockquote class="tl-alumni-quote">' . tl_icon( 'quote', 30 ) . '<p>' . esc_html( $quote ) . '</p></blockquote>' : '';
	$main .= tl_text_block( __( 'My time at TASUED LIS', 'tasued-lis' ), tl_meta( 'time', $id ) );
	$journey = tl_meta( 'journey', $id );
	$main .= tl_text_block( __( 'My career journey', 'tasued-lis' ), $journey );
	$body  = tl_body( $post );
	if ( $body && wp_strip_all_tags( $body ) !== $quote && false === strpos( wp_strip_all_tags( $body ), (string) $quote ) ) {
		$main .= '<section class="tl-block"><h2 class="tl-block__title">' . esc_html__( 'In my own words', 'tasued-lis' ) . '</h2>' . $body . '</section>';
	}
	$skills = tl_lines( tl_meta( 'skills', $id ) );
	if ( $skills ) {
		$main .= '<section class="tl-block"><h2 class="tl-block__title">' . esc_html__( 'LIS skills I use every day', 'tasued-lis' ) . '</h2><ul class="tl-ticks tl-ticks--grid">' . implode( '', array_map( function ( $sk ) { return '<li>' . tl_icon( 'check-circle', 18 ) . '<span>' . esc_html( $sk ) . '</span></li>'; }, $skills ) ) . '</ul></section>';
	}
	if ( tl_meta( 'advice', $id ) ) {
		$main .= '<section class="tl-block"><div class="tl-notice tl-notice--gold"><span class="tl-notice__icon">' . tl_icon( 'sparkles', 22 ) . '</span><div><p class="tl-notice__title">' . esc_html__( 'My advice to current students', 'tasued-lis' ) . '</p><p>' . esc_html( tl_meta( 'advice', $id ) ) . '</p></div></div></section>';
	}
	$main .= tl_share_links( $post );

	$side  = tl_facts(
		array(
			__( 'Graduated', 'tasued-lis' )    => esc_html( tl_meta( 'grad_year', $id ) ),
			__( 'Current role', 'tasued-lis' ) => esc_html( tl_meta( 'role', $id ) ),
			__( 'Organisation', 'tasued-lis' ) => esc_html( tl_meta( 'organisation', $id ) ),
			__( 'Sector', 'tasued-lis' )       => tl_meta( 'sector', $id ) ? '<a href="' . esc_url( add_query_arg( 'sector', sanitize_title( tl_meta( 'sector', $id ) ), tl_type_url( 'tl_alumni' ) ) ) . '">' . esc_html( tl_meta( 'sector', $id ) ) . '</a>' : '',
			__( 'Location', 'tasued-lis' )     => esc_html( tl_meta( 'location', $id ) ),
		),
		__( 'At a glance', 'tasued-lis' )
	);
	$side .= '<div class="tl-ir-box"><p class="tl-facts__title">' . esc_html__( 'Are you a graduate?', 'tasued-lis' ) . '</p><p>' . esc_html__( 'Share your journey so current students can see where LIS can take them.', 'tasued-lis' ) . '</p>' . tl_btn( tl_page_url( 'submit-news' ), __( 'Share your story', 'tasued-lis' ), 'primary', 'arrow-right' ) . tl_btn( tl_page_url( 'mentoring' ), __( 'Become a mentor', 'tasued-lis' ), 'ghost', 'heart' ) . '</div>';
	$out  .= '<div class="tl-container tl-split tl-section"><div class="tl-split__main tl-alumni-main">' . $main . '</div><aside class="tl-split__side tl-split__side--sticky">' . $side . '</aside></div>';
	return $out . tl_related( __( 'More alumni stories', 'tasued-lis' ), array( 'post_type' => 'tl_alumni', 'post__not_in' => array( $id ) ), 'tl_card_alumni', 3, tl_more( tl_type_url( 'tl_alumni' ), __( 'All alumni stories', 'tasued-lis' ) ) );
}

/* ---------------------------------------------------------------------
 * Student executive councils
 * ------------------------------------------------------------------- */

function tl_council_members( $id ) {
	$out = array();
	foreach ( tl_lines( tl_meta( 'members', $id ) ) as $line ) {
		$p     = array_map( 'trim', explode( '|', $line ) );
		$out[] = array( $p[0], isset( $p[1] ) ? $p[1] : '', isset( $p[2] ) ? $p[2] : '' );
	}
	return $out;
}

function tl_single_tl_council( $post ) {
	$id    = $post->ID;
	$assoc = tl_meta( 'association', $id ) ? tl_meta( 'association', $id ) : __( 'Library and Information Science Students’ Association', 'tasued-lis' );
	$out   = tl_page_hero( array( 'eyebrow' => esc_html( $assoc ), 'title' => esc_html( get_the_title( $post ) ), 'lead' => tl_meta( 'session', $id ) ? sprintf( /* translators: %s: session */ __( 'Student executives for the %s academic session.', 'tasued-lis' ), tl_meta( 'session', $id ) ) : '' ) );
	$pres  = '<div class="tl-council-pres">' . '<div class="tl-council-pres__photo">' . tl_thumb( $id, 'tl-portrait', 'tl-council-pres__img', tl_initials( tl_meta( 'president', $id ) ) ) . '</div><div><p class="tl-eyebrow">' . esc_html__( 'President', 'tasued-lis' ) . '</p><h2 class="tl-h2">' . esc_html( tl_meta( 'president', $id ) ) . '</h2><p class="tl-council-pres__level">' . esc_html( tl_meta( 'pres_level', $id ) ) . '</p>' . tl_body( $post ) . '</div></div>';
	$rows  = '';
	foreach ( tl_council_members( $id ) as $m ) {
		$rows .= '<li class="tl-council-member"><span class="tl-council-member__avatar" aria-hidden="true">' . esc_html( tl_initials( $m[1] ) ) . '</span><span><strong>' . esc_html( $m[1] ) . '</strong><em>' . esc_html( $m[0] ) . '</em>' . ( $m[2] ? '<small>' . esc_html( $m[2] ) . '</small>' : '' ) . '</span></li>';
	}
	$out .= '<div class="tl-container tl-section">' . $pres . ( $rows ? '<h2 class="tl-h3 tl-council-title">' . esc_html__( 'Executive council', 'tasued-lis' ) . '</h2><ul class="tl-council-list">' . $rows . '</ul>' : '' ) . '</div>';
	return $out . tl_related( __( 'Other sessions', 'tasued-lis' ), array( 'post_type' => 'tl_council', 'post__not_in' => array( $id ), 'posts_per_page' => 4, 'orderby' => 'title', 'order' => 'DESC' ), 'tl_card_council', 4 );
}

function tl_single_tl_opportunity( $post ) {
	$id    = $post->ID;
	$state = tl_opportunity_state( $id );
	$d     = tl_date_parts( tl_meta( 'deadline', $id ) );
	$out   = tl_page_hero(
		array(
			'eyebrow' => esc_html( implode( ' · ', array_merge( tl_term_names( $id, 'tl_opp_type' ), array( $state[1] ) ) ) ),
			'title'   => esc_html( get_the_title( $post ) ),
			'meta'    => tl_demo_note( $id ) . ( tl_meta( 'organisation', $id ) ? '<span>' . tl_icon( 'building', 16 ) . esc_html( tl_meta( 'organisation', $id ) ) . '</span>' : '' ) . ( $d ? '<span>' . tl_icon( 'calendar', 16 ) . esc_html( sprintf( /* translators: %s: date */ __( 'Deadline %s', 'tasued-lis' ), $d['full'] ) ) . '</span>' : '' ),
			'actions' => 'closed' !== $state[0] ? tl_btn( tl_meta( 'link', $id ), __( 'Apply now', 'tasued-lis' ), 'gold', 'external', true ) : '',
		)
	);
	$main  = tl_body( $post ) ? '<section class="tl-block"><h2 class="tl-block__title">' . esc_html__( 'About the opportunity', 'tasued-lis' ) . '</h2>' . tl_body( $post ) . '</section>' : '';
	$main .= tl_list_block( __( 'What the role involves', 'tasued-lis' ), tl_meta( 'duties', $id ), 'check' );
	$main .= tl_list_block( __( 'Requirements', 'tasued-lis' ), tl_meta( 'requirements', $id ), 'check-circle' );
	$main .= tl_list_block( __( 'Desirable', 'tasued-lis' ), tl_meta( 'desirable', $id ), 'star' );
	$main .= tl_text_block( __( 'Who can apply', 'tasued-lis' ), tl_meta( 'eligibility', $id ) );
	$steps = tl_lines( tl_meta( 'how_to_apply', $id ) );
	if ( $steps ) {
		$main .= '<section class="tl-block"><h2 class="tl-block__title">' . esc_html__( 'How to apply', 'tasued-lis' ) . '</h2><ol class="tl-steps tl-steps--list">';
		foreach ( $steps as $i => $st ) {
			$main .= '<li class="tl-step"><span class="tl-step__num" aria-hidden="true">' . (int) ( $i + 1 ) . '</span><div class="tl-step__body"><p>' . esc_html( $st ) . '</p></div></li>';
		}
		$main .= '</ol></section>';
	}
	$main .= 'closed' !== $state[0] && tl_meta( 'link', $id ) ? '<section class="tl-block tl-apply-block"><h2 class="tl-block__title">' . esc_html__( 'Ready to apply?', 'tasued-lis' ) . '</h2><p>' . esc_html__( 'Applications are made on the organisation’s official website. Read the requirements above first.', 'tasued-lis' ) . '</p>' . tl_btn( tl_meta( 'link', $id ), __( 'Apply on the official website', 'tasued-lis' ), 'gold', 'external', true ) . '</section>' : '';
	$apply = 'closed' !== $state[0] && tl_meta( 'link', $id ) ? '<div class="tl-ir-box"><p class="tl-facts__title">' . esc_html( $d ? sprintf( /* translators: %s: date */ __( 'Apply by %s', 'tasued-lis' ), $d['full'] ) : __( 'Apply now', 'tasued-lis' ) ) . '</p>' . tl_btn( tl_meta( 'link', $id ), __( 'Apply now', 'tasued-lis' ), 'gold', 'external', true ) . '<p class="tl-ir-box__licence">' . tl_icon( 'external', 14 ) . esc_html( wp_parse_url( tl_meta( 'link', $id ), PHP_URL_HOST ) ) . '</p></div>' : ( 'closed' === $state[0] ? '<div class="tl-ir-box"><p class="tl-facts__title">' . esc_html__( 'Applications closed', 'tasued-lis' ) . '</p>' . tl_btn( tl_page_url( 'opportunities' ), __( 'See open opportunities', 'tasued-lis' ), 'ghost', 'arrow-right' ) . '</div>' : '' );
	$side = $apply . tl_facts(
		array(
			__( 'Organisation', 'tasued-lis' ) => esc_html( tl_meta( 'organisation', $id ) ),
			__( 'Location', 'tasued-lis' )     => esc_html( tl_meta( 'location', $id ) ),
			__( 'Type', 'tasued-lis' )         => esc_html( tl_meta( 'employment', $id ) ),
			__( 'Arrangement', 'tasued-lis' )  => esc_html( tl_meta( 'arrangement', $id ) ),
			__( 'Pay or value', 'tasued-lis' ) => esc_html( tl_meta( 'pay', $id ) ),
			__( 'Deadline', 'tasued-lis' )     => $d ? esc_html( $d['full'] ) : esc_html__( 'Rolling', 'tasued-lis' ),
			__( 'Status', 'tasued-lis' )       => esc_html( $state[1] ),
		),
		__( 'Details', 'tasued-lis' )
	) . '<p class="tl-note">' . esc_html__( 'Always confirm details on the official link before applying. The department never charges a fee to share opportunities.', 'tasued-lis' ) . '</p>' . tl_more( tl_page_url( 'career-resources' ), __( 'Tips for your CV and interview', 'tasued-lis' ) );
	$out .= '<div class="tl-container tl-split tl-section"><div class="tl-split__main">' . $main . tl_share_links( $post ) . '</div><aside class="tl-split__side">' . $side . '</aside></div>';
	return $out . tl_related( __( 'More opportunities', 'tasued-lis' ), array( 'post_type' => 'tl_opportunity', 'post__not_in' => array( $id ) ), 'tl_card_opportunity' );
}

/* ---------------------------------------------------------------------
 * Digital collections
 * ------------------------------------------------------------------- */

function tl_single_tl_collection( $post ) {
	$id     = $post->ID;
	$access = tl_meta( 'access', $id ) ? tl_meta( 'access', $id ) : 'Public';
	$open   = 'Public' === $access;
	$sets   = tl_term_names( $id, 'tl_collection_set' );
	$media  = '';
	if ( $open ) {
		$file = (int) tl_meta( 'file', $id );
		if ( tl_meta( 'media_url', $id ) ) {
			$embed = wp_oembed_get( tl_meta( 'media_url', $id ) );
			$media = $embed ? '<div class="tl-embed">' . $embed . '</div>' : '';
		} elseif ( $file && wp_attachment_is( 'audio', $file ) ) {
			$media = wp_audio_shortcode( array( 'src' => wp_get_attachment_url( $file ) ) );
		} elseif ( has_post_thumbnail( $post ) ) {
			$media = '<figure class="tl-coll-figure">' . get_the_post_thumbnail( $post, 'tl-wide', array( 'fetchpriority' => 'high' ) ) . ( get_the_post_thumbnail_caption( $post ) ? '<figcaption>' . esc_html( get_the_post_thumbnail_caption( $post ) ) . '</figcaption>' : '' ) . '</figure>';
		}
	} else {
		$media = '<div class="tl-restricted">' . tl_icon( 'lock', 22 ) . '<div><strong>' . esc_html( $access ) . '</strong><p>' . esc_html__( 'This item is described here, but the item itself is shared only on the terms agreed with its community or creators. Contact the department to ask about access.', 'tasued-lis' ) . '</p></div></div>';
	}
	$file = (int) tl_meta( 'file', $id );
	$out  = tl_page_hero(
		array(
			'eyebrow' => esc_html( implode( ' · ', array_filter( array( $sets ? $sets[0] : __( 'Digital Collections', 'tasued-lis' ), tl_meta( 'item_type', $id ) ) ) ) ),
			'title'   => esc_html( get_the_title( $post ) ),
			'meta'    => tl_demo_note( $id ) . ( tl_meta( 'date_text', $id ) ? '<span>' . tl_icon( 'calendar', 16 ) . esc_html( tl_meta( 'date_text', $id ) ) . '</span>' : '' ) . '<span>' . tl_icon( $open ? 'eye' : 'lock', 16 ) . esc_html( $access ) . '</span>',
			'actions' => $open && $file && ! wp_attachment_is( 'audio', $file ) ? tl_btn( wp_get_attachment_url( $file ), __( 'View or download', 'tasued-lis' ), 'primary', 'download' ) : '',
		)
	);
	$main  = $media . tl_body( $post );
	$main .= tl_meta( 'yoruba', $id ) ? '<section class="tl-block" lang="yo"><h2 class="tl-block__title">Àpèjúwe ní èdè Yorùbá</h2><div class="tl-prose">' . wp_kses_post( wpautop( tl_meta( 'yoruba', $id ) ) ) . '</div></section>' : '';
	$side  = tl_facts(
		array(
			__( 'Collection', 'tasued-lis' )       => tl_terms_links( $id, 'tl_collection_set' ),
			__( 'Type', 'tasued-lis' )             => esc_html( tl_meta( 'item_type', $id ) ),
			__( 'Date', 'tasued-lis' )             => esc_html( tl_meta( 'date_text', $id ) ),
			__( 'Creators and contributors', 'tasued-lis' ) => esc_html( implode( '; ', tl_lines( tl_meta( 'creators', $id ) ) ) ),
			__( 'People, places, events', 'tasued-lis' )    => esc_html( implode( '; ', tl_lines( tl_meta( 'subjects', $id ) ) ) ),
			__( 'Language', 'tasued-lis' )         => esc_html( tl_meta( 'language', $id ) ),
			__( 'Research areas', 'tasued-lis' )   => tl_terms_links( $id, 'tl_area' ),
			__( 'Source', 'tasued-lis' )           => esc_html( tl_meta( 'source', $id ) ),
			__( 'Rights and credit', 'tasued-lis' ) => esc_html( tl_meta( 'rights', $id ) ),
			__( 'Access', 'tasued-lis' )           => esc_html( $access ),
		),
		__( 'Catalogue record', 'tasued-lis' )
	);
	$out  .= '<div class="tl-container tl-split tl-section"><div class="tl-split__main">' . $main . '</div><aside class="tl-split__side">' . $side . '</aside></div>';
	$set   = wp_list_pluck( (array) get_the_terms( $id, 'tl_collection_set' ), 'term_id' );
	return $out . tl_related( __( 'More from this collection', 'tasued-lis' ), array( 'post_type' => 'tl_collection', 'post__not_in' => array( $id ), 'posts_per_page' => 4, 'tax_query' => $set ? array( array( 'taxonomy' => 'tl_collection_set', 'terms' => array_filter( $set ) ) ) : array() ), 'tl_card_collection', 4 ); // phpcs:ignore WordPress.DB.SlowDBQuery
}

/* ---------------------------------------------------------------------
 * News stories
 * ------------------------------------------------------------------- */

function tl_single_post( $post ) {
	$id   = $post->ID;
	$cats = get_the_category( $id );
	$meta = '<span>' . tl_icon( 'calendar', 16 ) . '<time datetime="' . esc_attr( get_the_date( 'c', $post ) ) . '">' . esc_html( get_the_date( '', $post ) ) . '</time></span><span>' . tl_icon( 'clock', 16 ) . esc_html( sprintf( /* translators: %d: minutes */ _n( '%d min read', '%d min read', tl_reading_time( $post ), 'tasued-lis' ), tl_reading_time( $post ) ) ) . '</span>';
	if ( get_the_modified_date( 'U', $post ) - get_the_date( 'U', $post ) > DAY_IN_SECONDS ) {
		$meta .= '<span>' . esc_html( sprintf( /* translators: %s: date */ __( 'Updated %s', 'tasued-lis' ), get_the_modified_date( '', $post ) ) ) . '</span>';
	}
	$out = '<article class="tl-article"><header class="tl-article__head"><div class="tl-container tl-container--medium">' . tl_breadcrumbs() . '<p class="tl-eyebrow">' . implode( ' ', array_map( function ( $c ) { return '<a href="' . esc_url( get_category_link( $c ) ) . '">' . esc_html( $c->name ) . '</a>'; }, $cats ) ) . '</p><h1 class="tl-article__title">' . esc_html( get_the_title( $post ) ) . '</h1>' . ( has_excerpt( $post ) ? '<p class="tl-article__lead">' . esc_html( $post->post_excerpt ) . '</p>' : '' ) . '<div class="tl-hero-page__meta">' . tl_demo_note( $id ) . $meta . '</div></div></header>';
	if ( has_post_thumbnail( $post ) ) {
		$out .= '<figure class="tl-article__figure tl-container tl-container--medium">' . get_the_post_thumbnail( $post, 'tl-wide', array( 'fetchpriority' => 'high', 'loading' => 'eager' ) ) . ( get_the_post_thumbnail_caption( $post ) ? '<figcaption>' . esc_html( get_the_post_thumbnail_caption( $post ) ) . '</figcaption>' : '' ) . '</figure>';
	}
	$out .= '<div class="tl-container tl-container--narrow tl-article__body">' . tl_body( $post ) . tl_term_chips( $id, 'post_tag', 12 ) . tl_share_links( $post ) . '</div></article>';
	$cat_ids = wp_list_pluck( $cats, 'term_id' );
	return $out . tl_related( __( 'Related stories', 'tasued-lis' ), array( 'post_type' => 'post', 'post__not_in' => array( $id ), 'category__in' => $cat_ids ), 'tl_card_news', 3, tl_more( get_permalink( get_option( 'page_for_posts' ) ) ? get_permalink( get_option( 'page_for_posts' ) ) : home_url( '/' ), __( 'All news', 'tasued-lis' ) ) );
}
