<?php
/**
 * Cards, lists and small UI pieces shared by widgets, archives and search.
 *
 * @package TASUED_LIS
 */

defined( 'ABSPATH' ) || exit;

/* ---------------------------------------------------------------------
 * Small pieces
 * ------------------------------------------------------------------- */

function tl_pill( $text, $variant = '' ) {
	return $text ? '<span class="tl-pill' . ( $variant ? ' tl-pill--' . esc_attr( $variant ) : '' ) . '">' . esc_html( $text ) . '</span>' : '';
}

/**
 * Term names of a post as small chips (linked when the taxonomy is public).
 */
function tl_term_chips( $post_id, $tax, $limit = 3, $link = true ) {
	$terms = get_the_terms( $post_id, $tax );
	if ( ! $terms || is_wp_error( $terms ) ) {
		return '';
	}
	$out = '';
	foreach ( array_slice( $terms, 0, $limit ) as $t ) {
		$out .= $link ? '<a class="tl-chip" href="' . esc_url( get_term_link( $t ) ) . '">' . esc_html( $t->name ) . '</a>' : '<span class="tl-chip">' . esc_html( $t->name ) . '</span>';
	}
	return '<div class="tl-chips">' . $out . '</div>';
}

function tl_term_names( $post_id, $tax ) {
	$terms = get_the_terms( $post_id, $tax );
	return $terms && ! is_wp_error( $terms ) ? wp_list_pluck( $terms, 'name' ) : array();
}

function tl_term_slugs( $post_id, $tax ) {
	$terms = get_the_terms( $post_id, $tax );
	return $terms && ! is_wp_error( $terms ) ? wp_list_pluck( $terms, 'slug' ) : array();
}

/**
 * Data attributes used by the client-side filters (no page reloads, works offline-first).
 */
function tl_filter_attrs( $facets, $text ) {
	$out = '';
	foreach ( $facets as $k => $v ) {
		$out .= ' data-' . esc_attr( $k ) . '="' . esc_attr( implode( ' ', array_map( 'sanitize_title', (array) $v ) ) ) . '"';
	}
	return $out . ' data-text="' . esc_attr( mb_strtolower( wp_strip_all_tags( $text ) ) ) . '"';
}

function tl_demo_note( $post_id ) {
	return ( '1' === tl_opt( 'demo_notice' ) && tl_is_demo( $post_id ) ) ? '<span class="tl-demo-note">' . esc_html__( 'Sample content', 'tasued-lis' ) . '</span>' : '';
}

/**
 * Photo of a post, or an initials tile for people without one.
 */
function tl_thumb( $post_id, $size = 'tl-card', $class = 'tl-card__img', $placeholder = '' ) {
	if ( has_post_thumbnail( $post_id ) ) {
		return get_the_post_thumbnail( $post_id, $size, array( 'class' => $class, 'loading' => 'lazy', 'decoding' => 'async' ) );
	}
	return $placeholder ? '<span class="tl-initials ' . esc_attr( $class ) . '" aria-hidden="true">' . esc_html( $placeholder ) . '</span>' : '';
}

function tl_date_parts( $ymd ) {
	$ts = $ymd ? strtotime( $ymd ) : 0;
	return $ts ? array( 'day' => wp_date( 'j', $ts ), 'month' => wp_date( 'M', $ts ), 'year' => wp_date( 'Y', $ts ), 'full' => wp_date( get_option( 'date_format' ), $ts ), 'ts' => $ts ) : null;
}

function tl_date_badge( $ymd ) {
	$d = tl_date_parts( $ymd );
	if ( ! $d ) {
		return '';
	}
	return '<time class="tl-datebadge" datetime="' . esc_attr( $ymd ) . '"><span class="tl-datebadge__day">' . esc_html( $d['day'] ) . '</span><span class="tl-datebadge__month">' . esc_html( $d['month'] ) . '</span></time>';
}

function tl_empty( $message ) {
	return '<div class="tl-empty">' . tl_icon( 'info', 20 ) . '<p>' . esc_html( $message ) . '</p></div>';
}

/**
 * "Read more" style arrow link.
 */
function tl_more( $url, $text, $class = 'tl-more' ) {
	return '<a class="' . esc_attr( $class ) . '" href="' . esc_url( $url ) . '">' . esc_html( $text ) . ' ' . tl_icon( 'arrow-right', 16 ) . '</a>';
}

/* ---------------------------------------------------------------------
 * Queries
 * ------------------------------------------------------------------- */

function tl_query( $type, $args = array() ) {
	$defaults = array(
		'post_type'           => $type,
		'posts_per_page'      => 6,
		'post_status'         => 'publish',
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	);
	return new WP_Query( array_merge( $defaults, $args ) );
}

/**
 * Events from today onwards (upcoming) or before today (past).
 */
function tl_events_args( $when = 'upcoming', $count = 3 ) {
	$today = wp_date( 'Y-m-d' );
	return array(
		'posts_per_page' => $count,
		'meta_key'       => '_tl_date',
		'orderby'        => 'meta_value',
		'order'          => 'upcoming' === $when ? 'ASC' : 'DESC',
		'meta_query'     => 'all' === $when ? array() : array(
			array(
				'key'     => '_tl_date',
				'value'   => $today,
				'compare' => 'upcoming' === $when ? '>=' : '<',
				'type'    => 'DATE',
			),
		),
	);
}

/* ---------------------------------------------------------------------
 * Cards
 * ------------------------------------------------------------------- */

function tl_card_person( $post, $style = 'card' ) {
	$post  = get_post( $post );
	$id    = $post->ID;
	$url   = get_permalink( $id );
	$pos   = tl_meta( 'position', $id );
	$rank  = tl_meta( 'rank', $id );
	$areas = tl_term_names( $id, 'tl_area' );
	$text  = $post->post_title . ' ' . $pos . ' ' . $rank . ' ' . implode( ' ', $areas ) . ' ' . tl_meta( 'interests', $id ) . ' ' . tl_meta( 'topic', $id );
	$attrs = tl_filter_attrs( array( 'group' => tl_term_slugs( $id, 'tl_group' ), 'area' => tl_term_slugs( $id, 'tl_area' ), 'supervises' => tl_meta( 'supervises', $id ) ? 'yes' : 'no' ), $text );
	$photo = tl_thumb( $id, 'tl-portrait', 'tl-person__img', tl_initials( $post->post_title ) );
	$sub   = $pos ? $pos : $rank;
	if ( tl_meta( 'term', $id ) ) {
		$sub .= ( $sub ? ' · ' : '' ) . tl_meta( 'term', $id ); // Years served (former HODs, executives).
	}
	if ( 'compact' === $style ) {
		return '<a class="tl-person tl-person--compact" href="' . esc_url( $url ) . '"' . $attrs . '><span class="tl-person__media">' . $photo . '</span><span class="tl-person__body"><strong class="tl-person__name">' . esc_html( $post->post_title ) . '</strong><span class="tl-person__role">' . esc_html( $sub ) . '</span></span></a>';
	}
	$topic = tl_meta( 'topic', $id );
	$out   = '<article class="tl-person tl-reveal"' . $attrs . '><a class="tl-person__media" href="' . esc_url( $url ) . '" tabindex="-1" aria-hidden="true">' . $photo . '</a><div class="tl-person__body">';
	$out  .= tl_demo_note( $id );
	$out  .= '<h3 class="tl-person__name"><a href="' . esc_url( $url ) . '">' . esc_html( $post->post_title ) . '</a></h3>';
	if ( $rank || $pos ) {
		$out .= '<p class="tl-person__role">' . esc_html( implode( ' · ', array_filter( array( $pos, $rank !== $pos ? $rank : '' ) ) ) ) . '</p>';
	}
	if ( $topic ) {
		$out .= '<p class="tl-person__topic">' . esc_html( $topic ) . '</p>';
	} elseif ( $areas ) {
		$out .= '<p class="tl-person__areas">' . esc_html( implode( ' · ', array_slice( $areas, 0, 2 ) ) . ( count( $areas ) > 2 ? ' +' . ( count( $areas ) - 2 ) : '' ) ) . '</p>';
	}
	$out .= '<div class="tl-person__foot">' . tl_more( $url, __( 'View profile', 'tasued-lis' ) );
	if ( tl_meta( 'email', $id ) ) {
		$out .= '<a class="tl-iconbtn" href="mailto:' . esc_attr( antispambot( tl_meta( 'email', $id ) ) ) . '" aria-label="' . esc_attr( sprintf( /* translators: %s: name */ __( 'Email %s', 'tasued-lis' ), $post->post_title ) ) . '">' . tl_icon( 'mail', 16 ) . '</a>';
	}
	return $out . '</div></div></article>';
}

function tl_research_type_variant( $type ) {
	return 'PhD thesis' === $type ? 'phd' : ( "Master's dissertation" === $type ? 'masters' : 'ug' );
}

function tl_card_research( $post ) {
	$post  = get_post( $post );
	$id    = $post->ID;
	$type  = tl_meta( 'research_type', $id );
	$year  = tl_meta( 'year', $id );
	$by    = tl_meta( 'researcher', $id );
	$sup   = 'publish' === get_post_status( (int) tl_meta( 'supervisor', $id ) ) ? (int) tl_meta( 'supervisor', $id ) : 0;
	$areas = tl_term_names( $id, 'tl_area' );
	$text  = $post->post_title . ' ' . $by . ' ' . ( $sup ? get_the_title( $sup ) : '' ) . ' ' . implode( ' ', $areas ) . ' ' . tl_meta( 'keywords', $id );
	$attrs = tl_filter_attrs( array( 'level' => $type, 'year' => $year, 'area' => tl_term_slugs( $id, 'tl_area' ) ), $text );
	$out   = '<article class="tl-research tl-reveal"' . $attrs . '><div class="tl-research__top">' . tl_pill( $type, tl_research_type_variant( $type ) ) . ( $year ? '<span class="tl-research__year">' . esc_html( $year ) . '</span>' : '' ) . '</div>';
	$out  .= tl_demo_note( $id );
	$out  .= '<h3 class="tl-research__title"><a href="' . esc_url( get_permalink( $id ) ) . '">' . esc_html( $post->post_title ) . '</a></h3>';
	$out  .= '<p class="tl-research__summary">' . esc_html( tl_summary( $post, 140 ) ) . '</p>';
	$out  .= '<dl class="tl-research__meta">';
	if ( $by ) {
		$out .= '<div><dt>' . esc_html__( 'Researcher', 'tasued-lis' ) . '</dt><dd>' . esc_html( $by ) . '</dd></div>';
	}
	if ( $sup ) {
		$out .= '<div><dt>' . esc_html__( 'Supervisor', 'tasued-lis' ) . '</dt><dd><a href="' . esc_url( get_permalink( $sup ) ) . '">' . esc_html( get_the_title( $sup ) ) . '</a></dd></div>';
	}
	$out .= '</dl>';
	if ( $areas ) {
		$out .= '<div class="tl-chips">';
		foreach ( array_slice( $areas, 0, 2 ) as $a ) {
			$out .= '<span class="tl-chip">' . esc_html( $a ) . '</span>';
		}
		$out .= '</div>';
	}
	return $out . '</article>';
}

function tl_card_project( $post, $large = false ) {
	$post   = get_post( $post );
	$id     = $post->ID;
	$status = tl_meta( 'status', $id );
	$url    = get_permalink( $id );
	$attrs  = tl_filter_attrs( array( 'status' => $status, 'area' => tl_term_slugs( $id, 'tl_area' ) ), $post->post_title . ' ' . tl_summary( $post, 300 ) );
	$out    = '<article class="tl-project tl-reveal' . ( $large ? ' tl-project--large' : '' ) . '"' . $attrs . '><a class="tl-project__media" href="' . esc_url( $url ) . '" tabindex="-1" aria-hidden="true">' . tl_thumb( $id, $large ? 'large' : 'tl-card', 'tl-project__img', tl_initials( $post->post_title ) ) . '</a><div class="tl-project__body">';
	$out   .= '<div class="tl-project__top">' . tl_pill( $status, 'Ongoing' === $status ? 'live' : '' ) . ( tl_meta( 'period', $id ) ? '<span>' . esc_html( tl_meta( 'period', $id ) ) . '</span>' : '' ) . '</div>' . tl_demo_note( $id );
	$out   .= '<h3 class="tl-project__title"><a href="' . esc_url( $url ) . '">' . esc_html( $post->post_title ) . '</a></h3>';
	$out   .= '<p>' . esc_html( tl_summary( $post, $large ? 220 : 130 ) ) . '</p>' . tl_more( $url, __( 'Explore the project', 'tasued-lis' ) );
	return $out . '</div></article>';
}

function tl_event_type_name( $id ) {
	$t = tl_term_names( $id, 'tl_event_type' );
	return $t ? $t[0] : __( 'Event', 'tasued-lis' );
}

function tl_card_event( $post, $style = 'row' ) {
	$post  = get_post( $post );
	$id    = $post->ID;
	$date  = tl_meta( 'date', $id );
	$d     = tl_date_parts( $date );
	$past  = $d && $d['ts'] < strtotime( wp_date( 'Y-m-d' ) );
	$url   = get_permalink( $id );
	$attrs = tl_filter_attrs( array( 'type' => tl_term_slugs( $id, 'tl_event_type' ), 'when' => $past ? 'past' : 'upcoming' ), $post->post_title );
	$meta  = array_filter( array( tl_meta( 'time', $id ) ? tl_icon( 'clock', 15 ) . esc_html( tl_meta( 'time', $id ) ) : '', tl_meta( 'venue', $id ) ? tl_icon( 'map-pin', 15 ) . esc_html( tl_meta( 'venue', $id ) ) : '' ) );
	$out   = '<article class="tl-event tl-event--' . esc_attr( $style ) . ( $past ? ' is-past' : '' ) . ' tl-reveal"' . $attrs . '>' . tl_date_badge( $date ) . '<div class="tl-event__body">';
	$out  .= '<p class="tl-event__type">' . esc_html( tl_event_type_name( $id ) ) . ( $past ? ' · ' . esc_html__( 'Past event', 'tasued-lis' ) : '' ) . '</p>' . tl_demo_note( $id );
	$out  .= '<h3 class="tl-event__title"><a href="' . esc_url( $url ) . '">' . esc_html( $post->post_title ) . '</a></h3>';
	if ( $meta ) {
		$out .= '<p class="tl-event__meta"><span>' . implode( '</span><span>', $meta ) . '</span></p>'; // phpcs:ignore
	}
	return $out . '</div></article>';
}

function tl_card_news( $post, $style = 'card' ) {
	$post = get_post( $post );
	$id   = $post->ID;
	$url  = get_permalink( $id );
	$cats = get_the_category( $id );
	$cat  = $cats ? $cats[0] : null;
	$attrs = tl_filter_attrs( array( 'cat' => wp_list_pluck( $cats, 'slug' ), 'year' => get_the_date( 'Y', $id ) ), $post->post_title . ' ' . get_the_excerpt( $id ) );
	$out  = '<article class="tl-news tl-news--' . esc_attr( $style ) . ' tl-reveal"' . $attrs . '>';
	if ( 'list' !== $style ) {
		$out .= '<a class="tl-news__media" href="' . esc_url( $url ) . '" tabindex="-1" aria-hidden="true">' . tl_thumb( $id, 'feature' === $style ? 'large' : 'tl-card', 'tl-news__img', '' ) . '</a>';
	}
	$out .= '<div class="tl-news__body"><p class="tl-news__meta">' . ( $cat ? '<a class="tl-news__cat" href="' . esc_url( get_category_link( $cat ) ) . '">' . esc_html( $cat->name ) . '</a>' : '' ) . '<time datetime="' . esc_attr( get_the_date( 'c', $id ) ) . '">' . esc_html( get_the_date( '', $id ) ) . '</time></p>';
	$out .= tl_demo_note( $id ) . '<h3 class="tl-news__title"><a href="' . esc_url( $url ) . '">' . esc_html( get_the_title( $id ) ) . '</a></h3>';
	if ( 'list' !== $style ) {
		$out .= '<p class="tl-news__excerpt">' . esc_html( tl_summary( $post, 'feature' === $style ? 220 : 120 ) ) . '</p>';
	}
	return $out . '</div></article>';
}

function tl_card_achievement( $post ) {
	$post  = get_post( $post );
	$id    = $post->ID;
	$name  = tl_meta( 'person_name', $id );
	$types = tl_term_names( $id, 'tl_award_type' );
	$d     = tl_date_parts( tl_meta( 'date', $id ) );
	$attrs = tl_filter_attrs( array( 'type' => tl_term_slugs( $id, 'tl_award_type' ), 'who' => tl_meta( 'who', $id ), 'year' => $d ? $d['year'] : '' ), $post->post_title . ' ' . $name );
	$out   = '<article class="tl-achv tl-reveal"' . $attrs . '><div class="tl-achv__media">' . tl_thumb( $id, 'tl-card', 'tl-achv__img', tl_initials( $name ? $name : $post->post_title ) ) . '<span class="tl-achv__icon">' . tl_icon( 'trophy', 18 ) . '</span></div><div class="tl-achv__body">';
	$out  .= '<p class="tl-achv__meta">' . esc_html( implode( ' · ', array_filter( array( $types ? $types[0] : '', $d ? $d['month'] . ' ' . $d['year'] : '' ) ) ) ) . '</p>' . tl_demo_note( $id );
	$out  .= '<h3 class="tl-achv__title"><a href="' . esc_url( get_permalink( $id ) ) . '">' . esc_html( $post->post_title ) . '</a></h3>';
	$who   = array_filter( array( $name, tl_meta( 'level', $id ), tl_meta( 'organisation', $id ) ) );
	if ( $who ) {
		$out .= '<p class="tl-achv__who">' . esc_html( implode( ' · ', $who ) ) . '</p>';
	}
	return $out . '</div></article>';
}

function tl_card_graduate( $post ) {
	$post = get_post( $post );
	$id   = $post->ID;
	$out  = '<article class="tl-grad tl-reveal"' . tl_filter_attrs( array( 'year' => tl_meta( 'year', $id ) ), $post->post_title ) . '><span class="tl-grad__year">' . esc_html( tl_meta( 'year', $id ) ) . '</span>';
	$out .= '<a class="tl-grad__media" href="' . esc_url( get_permalink( $id ) ) . '" tabindex="-1" aria-hidden="true">' . tl_thumb( $id, 'tl-portrait', 'tl-grad__img', tl_initials( $post->post_title ) ) . '</a><div class="tl-grad__body">' . tl_demo_note( $id );
	$out .= '<h3 class="tl-grad__name"><a href="' . esc_url( get_permalink( $id ) ) . '">' . esc_html( $post->post_title ) . '</a></h3>';
	$out .= '<p class="tl-grad__class">' . tl_icon( 'award', 15 ) . esc_html( tl_meta( 'class', $id ) ) . ( tl_meta( 'show_cgpa', $id ) && tl_meta( 'cgpa', $id ) ? ' · CGPA ' . esc_html( tl_meta( 'cgpa', $id ) ) : '' ) . '</p>';
	if ( tl_meta( 'now', $id ) ) {
		$out .= '<p class="tl-grad__now">' . esc_html( tl_meta( 'now', $id ) ) . '</p>';
	}
	return $out . '</div></article>';
}

function tl_card_alumni( $post ) {
	$post  = get_post( $post );
	$id    = $post->ID;
	$name  = tl_meta( 'name', $id );
	$role  = implode( ', ', array_filter( array( tl_meta( 'role', $id ), tl_meta( 'organisation', $id ) ) ) );
	$quote = tl_meta( 'quote', $id ) ? tl_meta( 'quote', $id ) : tl_summary( $post, 160 );
	$out   = '<article class="tl-alum tl-reveal"' . tl_filter_attrs( array( 'sector' => tl_meta( 'sector', $id ) ), $name . ' ' . $role ) . '><blockquote class="tl-alum__quote">' . tl_icon( 'quote', 26 ) . '<p>' . esc_html( $quote ) . '</p></blockquote>';
	$out  .= '<div class="tl-alum__who"><span class="tl-alum__media">' . tl_thumb( $id, 'thumbnail', 'tl-alum__img', tl_initials( $name ) ) . '</span><span><strong>' . esc_html( $name ) . '</strong>' . ( tl_meta( 'grad_year', $id ) ? ' <span class="tl-alum__year">' . esc_html( sprintf( /* translators: %s: year */ __( 'Class of %s', 'tasued-lis' ), tl_meta( 'grad_year', $id ) ) ) . '</span>' : '' ) . '<span class="tl-alum__role">' . esc_html( $role ) . '</span></span></div>';
	return $out . tl_demo_note( $id ) . tl_more( get_permalink( $id ), __( 'Read the story', 'tasued-lis' ) ) . '</article>';
}

/**
 * Open / closing soon / closed, from the deadline.
 */
function tl_opportunity_state( $id ) {
	$dl = tl_meta( 'deadline', $id );
	if ( ! $dl ) {
		return array( 'open', __( 'Open', 'tasued-lis' ) );
	}
	$days = ( strtotime( $dl ) - strtotime( wp_date( 'Y-m-d' ) ) ) / DAY_IN_SECONDS;
	if ( $days < 0 ) {
		return array( 'closed', __( 'Closed', 'tasued-lis' ) );
	}
	return $days <= 14 ? array( 'soon', __( 'Closing soon', 'tasued-lis' ) ) : array( 'open', __( 'Open', 'tasued-lis' ) );
}

function tl_card_opportunity( $post ) {
	$post  = get_post( $post );
	$id    = $post->ID;
	$state = tl_opportunity_state( $id );
	$types = tl_term_names( $id, 'tl_opp_type' );
	$d     = tl_date_parts( tl_meta( 'deadline', $id ) );
	$attrs = tl_filter_attrs( array( 'type' => tl_term_slugs( $id, 'tl_opp_type' ), 'state' => $state[0] ), $post->post_title . ' ' . tl_meta( 'organisation', $id ) );
	$out   = '<article class="tl-opp tl-opp--' . esc_attr( $state[0] ) . ' tl-reveal"' . $attrs . '><div class="tl-opp__top">' . tl_pill( $types ? $types[0] : '' ) . '<span class="tl-opp__state">' . esc_html( $state[1] ) . '</span></div>' . tl_demo_note( $id );
	$out  .= '<h3 class="tl-opp__title"><a href="' . esc_url( get_permalink( $id ) ) . '">' . esc_html( $post->post_title ) . '</a></h3>';
	$out  .= '<ul class="tl-opp__meta">' . ( tl_meta( 'organisation', $id ) ? '<li>' . tl_icon( 'building', 15 ) . esc_html( tl_meta( 'organisation', $id ) ) . '</li>' : '' ) . ( tl_meta( 'location', $id ) ? '<li>' . tl_icon( 'map-pin', 15 ) . esc_html( implode( ' · ', array_filter( array( tl_meta( 'location', $id ), tl_meta( 'arrangement', $id ) ) ) ) ) . '</li>' : '' ) . ( tl_meta( 'employment', $id ) ? '<li>' . tl_icon( 'briefcase', 15 ) . esc_html( implode( ' · ', array_filter( array( tl_meta( 'employment', $id ), tl_meta( 'pay', $id ) ) ) ) ) . '</li>' : '' ) . ( $d ? '<li>' . tl_icon( 'calendar', 15 ) . esc_html( sprintf( /* translators: %s: date */ __( 'Deadline %s', 'tasued-lis' ), $d['full'] ) ) . '</li>' : '' ) . '</ul>';
	return $out . tl_more( get_permalink( $id ), __( 'Details and how to apply', 'tasued-lis' ) ) . '</article>';
}

function tl_collection_type_icon( $type ) {
	$map = array( 'Photograph' => 'image', 'Document' => 'file-text', 'Audio recording' => 'mic', 'Video recording' => 'video', 'Oral history interview' => 'mic', 'Publication' => 'book', 'Artefact' => 'archive' );
	return isset( $map[ $type ] ) ? $map[ $type ] : 'archive';
}

function tl_card_collection( $post ) {
	$post   = get_post( $post );
	$id     = $post->ID;
	$type   = tl_meta( 'item_type', $id );
	$access = tl_meta( 'access', $id );
	$sets   = tl_term_names( $id, 'tl_collection_set' );
	$attrs  = tl_filter_attrs( array( 'set' => tl_term_slugs( $id, 'tl_collection_set' ), 'kind' => $type ), $post->post_title . ' ' . tl_meta( 'subjects', $id ) );
	$media  = tl_thumb( $id, 'tl-card', 'tl-coll__img', '' );
	$out    = '<article class="tl-coll tl-reveal"' . $attrs . '><a class="tl-coll__media" href="' . esc_url( get_permalink( $id ) ) . '" tabindex="-1" aria-hidden="true">' . ( $media ? $media : '<span class="tl-coll__ph">' . tl_icon( tl_collection_type_icon( $type ), 34 ) . '</span>' ) . ( $access && 'Public' !== $access ? '<span class="tl-coll__lock" title="' . esc_attr( $access ) . '">' . tl_icon( 'lock', 14 ) . '</span>' : '' ) . '</a><div class="tl-coll__body">';
	$out   .= '<p class="tl-coll__meta">' . esc_html( implode( ' · ', array_filter( array( $sets ? $sets[0] : '', tl_meta( 'date_text', $id ) ) ) ) ) . '</p>' . tl_demo_note( $id );
	$out   .= '<h3 class="tl-coll__title"><a href="' . esc_url( get_permalink( $id ) ) . '">' . esc_html( $post->post_title ) . '</a></h3><p class="tl-coll__type">' . tl_icon( tl_collection_type_icon( $type ), 15 ) . esc_html( $type ) . '</p>';
	return $out . '</div></article>';
}

function tl_card_publication( $post ) {
	$post     = get_post( $post );
	$id       = $post->ID;
	$citation = tl_meta( 'citation', $id );
	$link     = tl_meta( 'doi', $id ) ? 'https://doi.org/' . ltrim( tl_meta( 'doi', $id ), '/' ) : tl_meta( 'url', $id );
	$attrs    = tl_filter_attrs( array( 'type' => tl_meta( 'pub_type', $id ), 'year' => tl_meta( 'year', $id ), 'area' => tl_term_slugs( $id, 'tl_area' ) ), $post->post_title . ' ' . tl_meta( 'authors', $id ) );
	$out      = '<article class="tl-pub tl-reveal"' . $attrs . '><span class="tl-pub__year">' . esc_html( tl_meta( 'year', $id ) ) . '</span><div class="tl-pub__body"><p class="tl-pub__type">' . esc_html( tl_meta( 'pub_type', $id ) ) . '</p>' . tl_demo_note( $id );
	$out     .= '<h3 class="tl-pub__title"><a href="' . esc_url( get_permalink( $id ) ) . '">' . esc_html( $post->post_title ) . '</a></h3>';
	$out     .= '<p class="tl-pub__cite">' . esc_html( $citation ? $citation : implode( ', ', tl_lines( tl_meta( 'authors', $id ) ) ) . ( tl_meta( 'venue', $id ) ? '. ' . tl_meta( 'venue', $id ) : '' ) ) . '</p>';
	if ( $link ) {
		$out .= '<a class="tl-more" href="' . esc_url( $link ) . '" target="_blank" rel="noopener">' . esc_html__( 'Read at the publisher', 'tasued-lis' ) . ' ' . tl_icon( 'external', 15 ) . '</a>';
	}
	return $out . '</div></article>';
}

function tl_card_council( $post ) {
	$post = get_post( $post );
	$id   = $post->ID;
	$n    = count( tl_council_members( $id ) );
	$url  = get_permalink( $id );
	/* translators: %d: number */
	return '<article class="tl-person tl-council-card tl-reveal"' . tl_filter_attrs( array( 'year' => tl_meta( 'session', $id ) ), $post->post_title . ' ' . tl_meta( 'president', $id ) ) . '><a class="tl-person__media" href="' . esc_url( $url ) . '" tabindex="-1" aria-hidden="true">' . tl_thumb( $id, 'tl-portrait', 'tl-person__img', tl_initials( tl_meta( 'president', $id ) ) ) . '<span class="tl-council-card__session">' . esc_html( tl_meta( 'session', $id ) ) . '</span></a><div class="tl-person__body"><p class="tl-person__role">' . esc_html__( 'President', 'tasued-lis' ) . '</p><h3 class="tl-person__name"><a href="' . esc_url( $url ) . '">' . esc_html( tl_meta( 'president', $id ) ) . '</a></h3><p class="tl-person__topic">' . esc_html( $post->post_title ) . '</p><div class="tl-person__foot">' . tl_more( $url, sprintf( _n( 'View %d executive', 'View all %d executives', $n + 1, 'tasued-lis' ), $n + 1 ) ) . '</div></div></article>';
}

/**
 * Card for any post type (search results, related items).
 */
function tl_card_any( $post ) {
	$map = array( 'tl_council' => 'tl_card_council', 'tl_person' => 'tl_card_person', 'tl_research' => 'tl_card_research', 'tl_project' => 'tl_card_project', 'tl_event' => 'tl_card_event', 'tl_achievement' => 'tl_card_achievement', 'tl_graduate' => 'tl_card_graduate', 'tl_alumni' => 'tl_card_alumni', 'tl_opportunity' => 'tl_card_opportunity', 'tl_collection' => 'tl_card_collection', 'tl_publication' => 'tl_card_publication' );
	$type = get_post_type( $post );
	return isset( $map[ $type ] ) ? call_user_func( $map[ $type ], $post ) : tl_card_news( $post );
}

/* ---------------------------------------------------------------------
 * Grids and filter bars
 * ------------------------------------------------------------------- */

/**
 * Filter bar: search box plus select filters, wired up by theme.js.
 *
 * @param array $filters key => array( label, options value => label ).
 */
function tl_filter_bar( $filters, $search_label = '' ) {
	$out = '<div class="tl-filters" role="search">';
	if ( $search_label ) {
		$uid  = 'tl-q-' . wp_rand( 100, 9999 );
		$out .= '<label class="tl-filters__search" for="' . esc_attr( $uid ) . '"><span class="screen-reader-text">' . esc_html( $search_label ) . '</span>' . tl_icon( 'search', 18 ) . '<input id="' . esc_attr( $uid ) . '" type="search" data-filter-text placeholder="' . esc_attr( $search_label ) . '"></label>';
	}
	foreach ( $filters as $key => $f ) {
		if ( count( $f[1] ) < 2 ) {
			continue;
		}
		$uid  = 'tl-f-' . $key . '-' . wp_rand( 100, 9999 );
		$out .= '<label class="tl-filters__select" for="' . esc_attr( $uid ) . '"><span class="screen-reader-text">' . esc_html( $f[0] ) . '</span><select id="' . esc_attr( $uid ) . '" data-filter="' . esc_attr( $key ) . '"><option value="">' . esc_html( $f[0] ) . '</option>';
		foreach ( $f[1] as $value => $label ) {
			$out .= '<option value="' . esc_attr( sanitize_title( $value ) ) . '">' . esc_html( $label ) . '</option>';
		}
		$out .= '</select>' . tl_icon( 'chevron-down', 16 ) . '</label>';
	}
	return $out . '<p class="tl-filters__count" aria-live="polite"></p></div>';
}

/**
 * Filter options from the terms of a taxonomy (only terms in use).
 */
function tl_term_options( $tax, $type = '' ) {
	$out = array();
	foreach ( tl_terms( $tax, array( 'hide_empty' => true ) ) as $t ) {
		$out[ $t->slug ] = $t->name;
	}
	return $out;
}

/**
 * Distinct meta values (e.g. years) for filters, newest first.
 */
function tl_meta_options( $type, $key, $desc = true ) {
	global $wpdb;
	$vals = $wpdb->get_col( $wpdb->prepare( "SELECT DISTINCT pm.meta_value FROM {$wpdb->postmeta} pm JOIN {$wpdb->posts} p ON p.ID = pm.post_id WHERE p.post_type = %s AND p.post_status = 'publish' AND pm.meta_key = %s AND pm.meta_value <> ''", $type, '_tl_' . $key ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
	$desc ? rsort( $vals ) : sort( $vals );
	return array_combine( $vals, $vals );
}

function tl_grid( $html, $cols = 3, $class = '' ) {
	return '<div class="tl-grid tl-grid--' . (int) $cols . ' ' . esc_attr( $class ) . '" data-filter-list>' . $html . '</div><div class="tl-empty tl-empty--filtered" hidden>' . tl_icon( 'search', 20 ) . '<p>' . esc_html__( 'No matching items. Try another filter or word.', 'tasued-lis' ) . '</p></div>';
}

/* ---------------------------------------------------------------------
 * Courses, FAQs, timeline
 * ------------------------------------------------------------------- */

/**
 * Courses grouped by level as tabs (levels = term slugs, '' = all levels with courses).
 */
function tl_courses_html( $levels = array() ) {
	$terms = tl_terms( 'tl_level', array( 'hide_empty' => true ) );
	if ( $levels ) {
		$terms = array_values( array_filter( $terms, function ( $t ) use ( $levels ) { return in_array( $t->slug, $levels, true ); } ) );
	}
	if ( ! $terms ) {
		return tl_empty( __( 'Courses will appear here once they are added under Academics → Courses.', 'tasued-lis' ) );
	}
	$uid  = 'tl-c' . wp_rand( 100, 9999 );
	$tabs = '';
	$pans = '';
	foreach ( $terms as $i => $t ) {
		$tid   = $uid . '-' . $t->slug;
		$tabs .= '<button type="button" role="tab" id="' . esc_attr( $tid ) . '-tab" aria-controls="' . esc_attr( $tid ) . '" aria-selected="' . ( 0 === $i ? 'true' : 'false' ) . '"' . ( 0 === $i ? '' : ' tabindex="-1"' ) . '>' . esc_html( $t->name ) . '</button>';
		$q     = get_posts( array( 'post_type' => 'tl_course', 'numberposts' => 200, 'tax_query' => array( array( 'taxonomy' => 'tl_level', 'terms' => $t->term_id ) ), 'meta_key' => '_tl_code', 'orderby' => 'meta_value', 'order' => 'ASC' ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
		// Columns appear only when at least one course has a value (units, semester, status).
		$cols  = array( 'units' => false, 'semester' => false, 'status' => false );
		foreach ( $q as $c ) {
			foreach ( $cols as $k => $on ) {
				$cols[ $k ] = $on || '' !== (string) tl_meta( $k, $c->ID );
			}
		}
		$rows  = '';
		$units = 0;
		foreach ( $q as $c ) {
			$units += (int) tl_meta( 'units', $c->ID );
			$rows  .= '<tr><th scope="row"><span class="tl-course__code">' . esc_html( tl_meta( 'code', $c->ID ) ) . '</span></th><td><strong>' . esc_html( $c->post_title ) . '</strong>' . ( tl_meta( 'description', $c->ID ) ? '<span class="tl-course__desc">' . esc_html( tl_meta( 'description', $c->ID ) ) . '</span>' : '' ) . '</td>';
			$rows  .= $cols['units'] ? '<td>' . esc_html( tl_meta( 'units', $c->ID ) ) . '</td>' : '';
			$rows  .= $cols['semester'] ? '<td>' . esc_html( str_replace( array( 'Both semesters', ' semester' ), array( 'Both', '' ), tl_meta( 'semester', $c->ID ) ) ) . '</td>' : '';
			$variant = array( 'Required' => 'masters', 'Elective' => 'soft', 'Vocational' => 'live' );
			$st      = tl_meta( 'status', $c->ID );
			$rows  .= $cols['status'] ? '<td>' . tl_pill( $st, isset( $variant[ $st ] ) ? $variant[ $st ] : '' ) . '</td>' : '';
			$rows  .= '</tr>';
		}
		$head  = '<th scope="col">' . esc_html__( 'Code', 'tasued-lis' ) . '</th><th scope="col">' . esc_html__( 'Course', 'tasued-lis' ) . '</th>' . ( $cols['units'] ? '<th scope="col">' . esc_html__( 'Units', 'tasued-lis' ) . '</th>' : '' ) . ( $cols['semester'] ? '<th scope="col">' . esc_html__( 'Semester', 'tasued-lis' ) . '</th>' : '' ) . ( $cols['status'] ? '<th scope="col">' . esc_html__( 'Status', 'tasued-lis' ) . '</th>' : '' );
		/* translators: 1: courses 2: units */
		$total = $units ? sprintf( __( '%1$d courses · %2$d credit units listed', 'tasued-lis' ), count( $q ), $units ) : sprintf( _n( '%d course', '%d courses', count( $q ), 'tasued-lis' ), count( $q ) );
		$pans .= '<div role="tabpanel" id="' . esc_attr( $tid ) . '" aria-labelledby="' . esc_attr( $tid ) . '-tab"' . ( 0 === $i ? '' : ' hidden' ) . '><div class="tl-table-wrap"><table class="tl-table tl-courses' . ( $cols['units'] || $cols['semester'] || $cols['status'] ? '' : ' tl-courses--simple' ) . '"><caption class="screen-reader-text">' . esc_html( $t->name ) . '</caption><thead><tr>' . $head . '</tr></thead><tbody>' . $rows . '</tbody></table></div><p class="tl-courses__total">' . esc_html( $total ) . '</p></div>';
	}
	return '<div class="tl-tabs" data-tabs><div class="tl-tabs__list" role="tablist" aria-label="' . esc_attr__( 'Programme levels', 'tasued-lis' ) . '">' . $tabs . '</div>' . $pans . '</div>';
}

/**
 * FAQ accordion (native <details>) from FAQ posts; also feeds FAQPage structured data.
 */
function tl_faqs_html( $group = '', $limit = 50 ) {
	$args = array( 'post_type' => 'tl_faq', 'numberposts' => $limit, 'orderby' => array( 'menu_order' => 'ASC', 'date' => 'ASC' ) );
	if ( $group ) {
		$args['tax_query'] = array( array( 'taxonomy' => 'tl_faq_group', 'field' => 'slug', 'terms' => $group ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
	}
	$faqs = get_posts( $args );
	if ( ! $faqs ) {
		return tl_empty( __( 'Questions will appear here once they are added under Academics → FAQs.', 'tasued-lis' ) );
	}
	$out = '<div class="tl-faq">';
	foreach ( $faqs as $f ) {
		$GLOBALS['tl_faq_schema'][] = array( $f->post_title, wp_strip_all_tags( $f->post_content ) );
		$out .= '<details class="tl-faq__item"><summary><span>' . esc_html( $f->post_title ) . '</span>' . tl_icon( 'chevron-down', 18 ) . '</summary><div class="tl-faq__answer">' . wp_kses_post( wpautop( $f->post_content ) ) . '</div></details>';
	}
	return $out . '</div>';
}

function tl_timeline_html( $limit = 50 ) {
	$items = get_posts( array( 'post_type' => 'tl_milestone', 'numberposts' => $limit, 'meta_key' => '_tl_year', 'orderby' => 'meta_value', 'order' => 'ASC' ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
	if ( ! $items ) {
		return tl_empty( __( 'Milestones will appear here once they are added under Academics → History Milestones.', 'tasued-lis' ) );
	}
	$out = '<ol class="tl-timeline">';
	foreach ( $items as $m ) {
		$out .= '<li class="tl-timeline__item tl-reveal"><span class="tl-timeline__year">' . esc_html( tl_meta( 'year', $m->ID ) ) . '</span><div class="tl-timeline__card">' . ( has_post_thumbnail( $m ) ? get_the_post_thumbnail( $m, 'tl-card', array( 'class' => 'tl-timeline__img', 'loading' => 'lazy' ) ) : '' ) . '<h3>' . esc_html( $m->post_title ) . '</h3>' . ( $m->post_content ? wp_kses_post( wpautop( $m->post_content ) ) : '' ) . tl_demo_note( $m->ID ) . '</div></li>';
	}
	return $out . '</ol>';
}

/**
 * Breadcrumbs (also emitted as BreadcrumbList structured data in seo.php).
 */
function tl_breadcrumb_items() {
	$items = array( array( __( 'Home', 'tasued-lis' ), home_url( '/' ) ) );
	if ( is_front_page() ) {
		return array();
	}
	if ( is_singular() ) {
		$post = get_queried_object();
		$type = get_post_type_object( $post->post_type );
		if ( 'page' === $post->post_type ) {
			foreach ( array_reverse( get_post_ancestors( $post ) ) as $a ) {
				$items[] = array( get_the_title( $a ), get_permalink( $a ) );
			}
		} elseif ( 'post' === $post->post_type ) {
			$news    = (int) get_option( 'page_for_posts' );
			$items[] = array( $news ? get_the_title( $news ) : __( 'News', 'tasued-lis' ), $news ? get_permalink( $news ) : home_url( '/news/' ) );
		} elseif ( $type && isset( tl_post_types()[ $post->post_type ] ) ) {
			$items[] = array( $type->labels->name, tl_type_url( $post->post_type ) );
		}
		$items[] = array( get_the_title( $post ), '' );
	} elseif ( is_post_type_archive() ) {
		$items[] = array( post_type_archive_title( '', false ), '' );
	} elseif ( is_category() || is_tag() || is_tax() ) {
		$term = get_queried_object();
		$tax  = get_taxonomy( $term->taxonomy );
		if ( $tax && ! empty( $tax->object_type[0] ) && 'tl_area' !== $term->taxonomy ) {
			$pt = get_post_type_object( $tax->object_type[0] );
			if ( $pt && isset( tl_post_types()[ $pt->name ] ) ) {
				$items[] = array( $pt->labels->name, tl_type_url( $pt->name ) );
			}
		}
		$items[] = array( $term->name, '' );
	} elseif ( is_search() ) {
		$items[] = array( __( 'Search', 'tasued-lis' ), '' );
	} elseif ( is_home() ) {
		$items[] = array( __( 'News', 'tasued-lis' ), '' );
	}
	return $items;
}

function tl_breadcrumbs() {
	$items = tl_breadcrumb_items();
	if ( count( $items ) < 2 ) {
		return '';
	}
	$out = '<nav class="tl-crumbs" aria-label="' . esc_attr__( 'Breadcrumb', 'tasued-lis' ) . '"><ol>';
	foreach ( $items as $i => $it ) {
		$last = $i === count( $items ) - 1;
		$out .= '<li>' . ( $last || ! $it[1] ? '<span' . ( $last ? ' aria-current="page"' : '' ) . '>' . esc_html( $it[0] ) . '</span>' : '<a href="' . esc_url( $it[1] ) . '">' . esc_html( $it[0] ) . '</a>' ) . '</li>';
	}
	return $out . '</ol></nav>';
}

/**
 * Social links list.
 */
function tl_social_html( $class = 'tl-social' ) {
	$links = tl_social_links();
	if ( ! $links ) {
		return '';
	}
	$out = '<ul class="' . esc_attr( $class ) . '">';
	foreach ( $links as $key => $l ) {
		$out .= '<li><a href="' . esc_url( $l[1] ) . '" target="_blank" rel="noopener" aria-label="' . esc_attr( $l[0] ) . '">' . tl_icon( $key, 18 ) . '</a></li>';
	}
	return $out . '</ul>';
}

/**
 * Department logo or wordmark. An uploaded logo (Appearance → Department Profile, or
 * Customizer → Site Identity) replaces the text wordmark everywhere it appears.
 */
function tl_logo_id( $variant = 'dark' ) {
	$id = (int) tl_opt( 'light' === $variant ? 'logo_light' : 'logo' );
	if ( ! $id && 'light' === $variant ) {
		$id = (int) tl_opt( 'logo' );
	}
	if ( ! $id ) {
		$id = (int) get_theme_mod( 'custom_logo' );
	}
	return $id && wp_attachment_is_image( $id ) ? $id : 0;
}

function tl_logo( $variant = 'dark' ) {
	$id   = tl_logo_id( $variant );
	$name = tl_opt( 'department' );
	$text = '<span class="tl-logo__text"><strong>' . esc_html( tl_opt( 'short_name' ) ) . '</strong><span>' . esc_html( tl_opt( 'university' ) ) . '</span></span>';
	if ( $id ) {
		$height = absint( tl_opt( 'logo_height' ) );
		$style  = $height ? ' style="--tl-logo-h:' . min( 120, max( 24, $height ) ) . 'px"' : '';
		$with   = '1' === tl_opt( 'logo_name' );
		$plate  = 'light' === $variant && ! (int) tl_opt( 'logo_light' ) ? ' tl-logo--plate' : '';
		return '<a class="tl-logo tl-logo--image' . $plate . '" href="' . esc_url( home_url( '/' ) ) . '" rel="home"' . $style . '>' . wp_get_attachment_image( $id, 'full', false, array( 'class' => 'tl-logo__img', 'alt' => $with ? '' : $name . ', ' . tl_opt( 'university' ), 'loading' => 'eager', 'decoding' => 'async' ) ) . ( $with ? $text : '' ) . '</a>';
	}
	return '<a class="tl-logo tl-logo--text" href="' . esc_url( home_url( '/' ) ) . '" rel="home"><span class="tl-logo__mark" aria-hidden="true">' . tl_icon( 'book', 22 ) . '</span>' . $text . '</a>';
}

/**
 * Numbered page links for archives: Previous / Next with labels, current page marked,
 * and a short "Page 2 of 5" line for screen readers and visitors alike.
 */
function tl_pager( $query = null ) {
	$query = $query ? $query : $GLOBALS['wp_query'];
	$total = (int) $query->max_num_pages;
	if ( $total < 2 ) {
		return '';
	}
	$current = max( 1, (int) get_query_var( 'paged' ) );
	$links   = paginate_links(
		array(
			'total'     => $total,
			'current'   => $current,
			'type'      => 'list',
			'mid_size'  => 1,
			'end_size'  => 1,
			'prev_text' => tl_icon( 'chevron-left', 16 ) . '<span class="tl-pager__label">' . __( 'Previous', 'tasued-lis' ) . '</span>',
			'next_text' => '<span class="tl-pager__label">' . __( 'Next', 'tasued-lis' ) . '</span>' . tl_icon( 'chevron-right', 16 ),
		)
	);
	if ( ! $links ) {
		return '';
	}
	/* translators: 1: current page 2: total pages */
	$status = sprintf( __( 'Page %1$d of %2$d', 'tasued-lis' ), $current, $total );
	return '<nav class="tl-pager" aria-label="' . esc_attr__( 'Pages', 'tasued-lis' ) . '">' . $links . '<p class="tl-pager__status">' . esc_html( $status ) . '</p></nav>';
}
