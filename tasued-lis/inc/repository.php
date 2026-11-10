<?php
/**
 * Institutional repository: theses, dissertations, projects and staff publications with
 * catalogue records, access control (open, embargoed, restricted), downloads, statistics,
 * citations (APA, BibTeX) and a search / browse interface.
 *
 * @package TASUED_LIS
 */

defined( 'ABSPATH' ) || exit;

/**
 * Repository collections: key => array( label, post type, research type value, icon ).
 */
function tl_repo_collections() {
	return array(
		'ug'      => array( __( 'Undergraduate projects', 'tasued-lis' ), 'tl_research', 'Undergraduate project', 'school' ),
		'masters' => array( __( 'Master’s dissertations', 'tasued-lis' ), 'tl_research', "Master's dissertation", 'graduation' ),
		'phd'     => array( __( 'PhD theses', 'tasued-lis' ), 'tl_research', 'PhD thesis', 'award' ),
		'siwes'   => array( __( 'SIWES reports', 'tasued-lis' ), 'tl_research', 'SIWES report', 'briefcase' ),
		'staff'   => array( __( 'Staff publications', 'tasued-lis' ), 'tl_publication', '', 'book' ),
	);
}

function tl_repo_collection_of( $post ) {
	$post = get_post( $post );
	if ( 'tl_publication' === $post->post_type ) {
		return 'staff';
	}
	foreach ( tl_repo_collections() as $k => $c ) {
		if ( $c[2] && $c[2] === tl_meta( 'research_type', $post->ID ) ) {
			return $k;
		}
	}
	return 'ug';
}

/** Persistent identifier, e.g. TASUED-LIS/2025/0042. */
function tl_repo_id( $post ) {
	$post = get_post( $post );
	$year = tl_meta( 'year', $post->ID ) ? tl_meta( 'year', $post->ID ) : get_the_date( 'Y', $post );
	return strtoupper( sanitize_title( tl_opt( 'short_name' ) ) ) . '/' . $year . '/' . str_pad( (string) $post->ID, 4, '0', STR_PAD_LEFT );
}

/**
 * Access state: array( key, label ). Keys: open, embargo, restricted, none (no file).
 */
function tl_repo_access( $post ) {
	$post   = get_post( $post );
	$file   = (int) tl_meta( 'file', $post->ID );
	$access = tl_meta( 'access', $post->ID );
	if ( 'tl_research' === $post->post_type && ! tl_meta( 'consent', $post->ID ) ) {
		$file = 0;
	}
	if ( 'Embargoed' === $access ) {
		$until = tl_meta( 'embargo', $post->ID );
		if ( ! $until || strtotime( $until ) > strtotime( wp_date( 'Y-m-d' ) ) ) {
			$d = tl_date_parts( $until );
			/* translators: %s: date */
			return array( 'embargo', $d ? sprintf( __( 'Embargoed until %s', 'tasued-lis' ), $d['full'] ) : __( 'Embargoed', 'tasued-lis' ) );
		}
	}
	if ( 'Paid (request and buy a copy)' === $access ) {
		/* translators: %s: price */
		return array( 'paid', tl_sale_price( $post->ID ) > 0 ? sprintf( __( 'Full copy on request: ₦%s', 'tasued-lis' ), number_format( tl_sale_price( $post->ID ) ) ) : __( 'Full copy on request', 'tasued-lis' ) );
	}
	if ( 'Restricted (on request)' === $access ) {
		return array( 'restricted', __( 'Restricted: available on request', 'tasued-lis' ) );
	}
	if ( ! $file ) {
		return tl_meta( 'link', $post->ID ) || tl_meta( 'url', $post->ID ) || tl_meta( 'doi', $post->ID ) ? array( 'external', __( 'Full text elsewhere', 'tasued-lis' ) ) : array( 'none', __( 'Record only', 'tasued-lis' ) );
	}
	return array( 'open', __( 'Open access', 'tasued-lis' ) );
}

function tl_repo_download_url( $post ) {
	return add_query_arg( 'tl_get', get_post( $post )->ID, home_url( '/' ) );
}

function tl_repo_file_info( $post ) {
	$id   = (int) tl_meta( 'file', get_post( $post )->ID );
	$path = $id ? get_attached_file( $id ) : '';
	if ( ! $path || ! file_exists( $path ) ) {
		return null;
	}
	return array( 'name' => basename( $path ), 'size' => size_format( filesize( $path ), 1 ), 'type' => strtoupper( pathinfo( $path, PATHINFO_EXTENSION ) ) );
}

function tl_is_bot() {
	$ua = isset( $_SERVER['HTTP_USER_AGENT'] ) ? strtolower( sanitize_text_field( wp_unslash( $_SERVER['HTTP_USER_AGENT'] ) ) ) : '';
	return '' === $ua || (bool) preg_match( '/bot|crawl|spider|slurp|preview|headless|monitor|curl|wget/', $ua );
}

/**
 * Downloads: counted, then sent to the file. Only open-access items are served.
 */
function tl_repo_download() {
	if ( empty( $_GET['tl_get'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		return;
	}
	$post = get_post( absint( $_GET['tl_get'] ) ); // phpcs:ignore WordPress.Security.NonceVerification
	if ( ! $post || 'publish' !== $post->post_status || ! in_array( $post->post_type, array( 'tl_research', 'tl_publication' ), true ) ) {
		return;
	}
	if ( 'open' !== tl_repo_access( $post )[0] ) {
		wp_safe_redirect( get_permalink( $post ) );
		exit;
	}
	if ( ! tl_is_bot() ) {
		update_post_meta( $post->ID, '_tl_downloads', (int) get_post_meta( $post->ID, '_tl_downloads', true ) + 1 );
	}
	wp_redirect( wp_get_attachment_url( (int) tl_meta( 'file', $post->ID ) ) ); // phpcs:ignore WordPress.Security.SafeRedirect
	exit;
}
add_action( 'template_redirect', 'tl_repo_download', 1 );

/** Record views (not for bots or editors). */
add_action(
	'template_redirect',
	function () {
		if ( is_singular( array( 'tl_research', 'tl_publication' ) ) && ! tl_is_bot() && ! current_user_can( 'edit_posts' ) ) {
			$id = get_queried_object_id();
			update_post_meta( $id, '_tl_views', (int) get_post_meta( $id, '_tl_views', true ) + 1 );
		}
	}
);

/* ---------------------------------------------------------------------
 * Citations
 * ------------------------------------------------------------------- */

function tl_repo_authors( $post ) {
	$post = get_post( $post );
	if ( 'tl_publication' === $post->post_type ) {
		return tl_lines( tl_meta( 'authors', $post->ID ) );
	}
	return array_values( array_filter( array_merge( array( tl_meta( 'researcher', $post->ID ) ), tl_lines( tl_meta( 'co_authors', $post->ID ) ) ) ) );
}

function tl_repo_apa( $post ) {
	$post = get_post( $post );
	if ( 'tl_publication' === $post->post_type && tl_meta( 'citation', $post->ID ) ) {
		return tl_meta( 'citation', $post->ID );
	}
	$kind = array( 'ug' => 'Undergraduate project', 'masters' => "Master's dissertation", 'phd' => 'Doctoral thesis', 'siwes' => 'SIWES report', 'staff' => 'Publication' );
	return sprintf( '%1$s (%2$s). %3$s [%4$s, %5$s]. %6$s. %7$s', implode( ', ', tl_repo_authors( $post ) ), tl_meta( 'year', $post->ID ), get_the_title( $post ), $kind[ tl_repo_collection_of( $post ) ], tl_opt( 'university' ), tl_opt( 'short_name' ) . ' Institutional Repository', get_permalink( $post ) );
}

function tl_repo_bibtex( $post ) {
	$post    = get_post( $post );
	$col     = tl_repo_collection_of( $post );
	$type    = 'phd' === $col ? 'phdthesis' : ( 'masters' === $col ? 'mastersthesis' : ( 'staff' === $col ? 'article' : 'misc' ) );
	$authors = tl_repo_authors( $post );
	$key     = sanitize_title( ( $authors ? strtok( $authors[0], ',' ) : 'item' ) . tl_meta( 'year', $post->ID ) );
	$fields  = array(
		'title'  => get_the_title( $post ),
		'author' => implode( ' and ', $authors ),
		'year'   => tl_meta( 'year', $post->ID ),
		'school' => 'staff' === $col ? '' : tl_opt( 'university' ),
		'journal' => 'staff' === $col ? tl_meta( 'venue', $post->ID ) : '',
		'note'   => 'ug' === $col ? 'Undergraduate project, ' . tl_opt( 'department' ) : '',
		'url'    => get_permalink( $post ),
	);
	$out = '@' . $type . '{' . str_replace( '-', '', $key ) . ",\n";
	foreach ( array_filter( $fields ) as $k => $v ) {
		$out .= '  ' . $k . ' = {' . str_replace( array( '{', '}' ), '', $v ) . "},\n";
	}
	return rtrim( $out, ",\n" ) . "\n}";
}

/**
 * Citations in common styles: key => array( label, text ).
 */
function tl_repo_citations( $post ) {
	$post    = get_post( $post );
	$col     = tl_repo_collection_of( $post );
	$authors = tl_repo_authors( $post );
	$year    = tl_meta( 'year', $post->ID );
	$title   = get_the_title( $post );
	$uni     = tl_opt( 'university' );
	$url     = get_permalink( $post );
	$kinds   = array( 'ug' => 'Undergraduate project', 'masters' => "Master's dissertation", 'phd' => 'Doctoral thesis', 'siwes' => 'SIWES report', 'staff' => 'Article' );
	$kind    = $kinds[ $col ];
	$first   = $authors ? $authors[0] : '';
	$and     = count( $authors ) > 1 ? implode( ', ', array_slice( $authors, 0, -1 ) ) . ' and ' . end( $authors ) : $first;
	$venue   = 'staff' === $col ? tl_meta( 'venue', $post->ID ) : $uni;
	$accessed = wp_date( 'j F Y' );
	$ris  = "TY  - " . ( 'phd' === $col || 'masters' === $col ? 'THES' : ( 'staff' === $col ? 'JOUR' : 'RPRT' ) ) . "
";
	foreach ( $authors as $a ) {
		$ris .= "AU  - {$a}
";
	}
	$ris .= "TI  - {$title}
PY  - {$year}
" . ( 'staff' === $col ? "JO  - {$venue}
" : "PB  - {$uni}
" ) . ( tl_meta( 'doi', $post->ID ) ? 'DO  - ' . tl_meta( 'doi', $post->ID ) . "
" : '' ) . "UR  - {$url}
KW  - " . implode( "
KW  - ", tl_lines( tl_meta( 'keywords', $post->ID ) ) ) . "
ER  - ";
	return array(
		'apa'     => array( 'APA 7', tl_repo_apa( $post ) ),
		'mla'     => array( 'MLA 9', sprintf( '%1$s. "%2$s." %3$s, %4$s, %5$s. %6$s.', $and, $title, 'staff' === $col ? $venue : $kind, 'staff' === $col ? $year : $uni, 'staff' === $col ? '' : $year, $url ) ),
		'chicago' => array( 'Chicago', sprintf( '%1$s. "%2$s." %3$s, %4$s, %5$s. %6$s.', $and, $title, $kind, $venue, $year, $url ) ),
		'harvard' => array( 'Harvard', sprintf( '%1$s (%2$s) %3$s. %4$s. %5$s. Available at: %6$s (Accessed: %7$s).', $and, $year, $title, $kind, $venue, $url, $accessed ) ),
		'ieee'    => array( 'IEEE', sprintf( '%1$s, "%2$s," %3$s, %4$s, %5$s. [Online]. Available: %6$s', $and, $title, $kind, $venue, $year, $url ) ),
		'bibtex'  => array( 'BibTeX', tl_repo_bibtex( $post ) ),
		'ris'     => array( 'RIS', $ris ),
	);
}

/** Paid items keep their PDF private; it returns to the public uploads if the item becomes free. */
add_action(
	'save_post_tl_research',
	function ( $post_id ) {
		$file = (int) tl_meta( 'file', $post_id );
		if ( ! $file ) {
			return;
		}
		// Paid items, and submissions not yet approved, keep their file out of the public uploads.
		if ( 'Paid (request and buy a copy)' === tl_meta( 'access', $post_id ) || ( tl_meta( 'sub', $post_id ) && 'publish' !== get_post_status( $post_id ) ) ) {
			tl_protect_attachment( $file );
		} else {
			tl_unprotect_attachment( $file );
		}
	},
	20
);

/* ---------------------------------------------------------------------
 * Search and browse
 * ------------------------------------------------------------------- */

function tl_repo_args() {
	$g = function ( $k ) {
		return isset( $_GET[ $k ] ) ? sanitize_text_field( wp_unslash( $_GET[ $k ] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	};
	return array(
		'q'      => $g( 'rq' ),
		'col'    => array_key_exists( $g( 'rcol' ), tl_repo_collections() ) ? $g( 'rcol' ) : '',
		'year'   => preg_match( '/^\d{4}$/', $g( 'ryear' ) ) ? $g( 'ryear' ) : '',
		'area'   => sanitize_title( $g( 'rarea' ) ),
		'access' => in_array( $g( 'racc' ), array( 'open', 'paid', 'embargo', 'restricted' ), true ) ? $g( 'racc' ) : '',
		'sort'   => in_array( $g( 'rsort' ), array( 'newest', 'oldest', 'title', 'downloads' ), true ) ? $g( 'rsort' ) : 'newest',
		'page'   => max( 1, absint( $g( 'rpage' ) ) ),
	);
}

function tl_repo_query( $a, $per_page = 10 ) {
	$cols = tl_repo_collections();
	$args = array(
		'post_type'      => $a['col'] ? $cols[ $a['col'] ][1] : array( 'tl_research', 'tl_publication' ),
		'post_status'    => 'publish',
		'posts_per_page' => $per_page,
		'paged'          => $a['page'],
		'meta_query'     => array( 'relation' => 'AND' ), // phpcs:ignore WordPress.DB.SlowDBQuery
	);
	if ( $a['q'] ) {
		$args['s'] = $a['q'];
	}
	if ( $a['col'] && $cols[ $a['col'] ][2] ) {
		$args['meta_query'][] = array( 'key' => '_tl_research_type', 'value' => $cols[ $a['col'] ][2] );
	}
	if ( $a['year'] ) {
		$args['meta_query'][] = array( 'key' => '_tl_year', 'value' => $a['year'] );
	}
	if ( 'embargo' === $a['access'] ) {
		$args['meta_query'][] = array( 'key' => '_tl_access', 'value' => 'Embargoed' );
	} elseif ( 'paid' === $a['access'] ) {
		$args['meta_query'][] = array( 'key' => '_tl_access', 'value' => 'Paid (request and buy a copy)' );
	} elseif ( 'restricted' === $a['access'] ) {
		$args['meta_query'][] = array( 'key' => '_tl_access', 'value' => 'Restricted (on request)' );
	} elseif ( 'open' === $a['access'] ) {
		$args['meta_query'][] = array( 'key' => '_tl_file', 'compare' => 'EXISTS' );
		$args['meta_query'][] = array( 'relation' => 'OR', array( 'key' => '_tl_access', 'compare' => 'NOT EXISTS' ), array( 'key' => '_tl_access', 'value' => 'Open access' ) );
	}
	if ( $a['area'] ) {
		$args['tax_query'] = array( array( 'taxonomy' => 'tl_area', 'field' => 'slug', 'terms' => $a['area'] ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
	}
	switch ( $a['sort'] ) {
		case 'oldest':
			$args['meta_key'] = '_tl_year'; // phpcs:ignore WordPress.DB.SlowDBQuery
			$args['orderby']  = array( 'meta_value' => 'ASC', 'title' => 'ASC' );
			break;
		case 'title':
			$args['orderby'] = 'title';
			$args['order']   = 'ASC';
			break;
		case 'downloads':
			$args['meta_key'] = '_tl_downloads'; // phpcs:ignore WordPress.DB.SlowDBQuery
			$args['orderby']  = 'meta_value_num';
			$args['order']    = 'DESC';
			break;
		default:
			$args['meta_key'] = '_tl_year'; // phpcs:ignore WordPress.DB.SlowDBQuery
			$args['orderby']  = array( 'meta_value' => 'DESC', 'date' => 'DESC' );
	}
	return new WP_Query( $args );
}

/** Counts for the browse panels (cached for an hour, cleared when records change). */
function tl_repo_stats() {
	$stats = get_transient( 'tl_repo_stats' );
	if ( false !== $stats ) {
		return $stats;
	}
	global $wpdb;
	$stats = array( 'total' => 0, 'open' => 0, 'downloads' => 0, 'cols' => array(), 'years' => array(), 'areas' => array() );
	$posts = get_posts( array( 'post_type' => array( 'tl_research', 'tl_publication' ), 'numberposts' => -1, 'post_status' => 'publish' ) );
	foreach ( $posts as $p ) {
		$stats['total']++;
		$col                    = tl_repo_collection_of( $p );
		$stats['cols'][ $col ]  = ( isset( $stats['cols'][ $col ] ) ? $stats['cols'][ $col ] : 0 ) + 1;
		$y                      = tl_meta( 'year', $p->ID );
		if ( $y ) {
			$stats['years'][ $y ] = ( isset( $stats['years'][ $y ] ) ? $stats['years'][ $y ] : 0 ) + 1;
		}
		foreach ( tl_terms_objects( $p->ID, 'tl_area' ) as $t ) {
			$stats['areas'][ $t->slug ] = array( $t->name, ( isset( $stats['areas'][ $t->slug ] ) ? $stats['areas'][ $t->slug ][1] : 0 ) + 1 );
		}
		if ( 'open' === tl_repo_access( $p )[0] ) {
			$stats['open']++;
		}
		$stats['downloads'] += (int) get_post_meta( $p->ID, '_tl_downloads', true );
	}
	krsort( $stats['years'] );
	uasort( $stats['areas'], function ( $a, $b ) { return $b[1] - $a[1]; } );
	set_transient( 'tl_repo_stats', $stats, HOUR_IN_SECONDS );
	return $stats;
}
add_action(
	'save_post',
	function ( $id, $post ) {
		if ( in_array( $post->post_type, array( 'tl_research', 'tl_publication' ), true ) ) {
			delete_transient( 'tl_repo_stats' );
		}
	},
	10,
	2
);

/**
 * One result row.
 */
function tl_card_repo( $post ) {
	$post   = get_post( $post );
	$id     = $post->ID;
	$col    = tl_repo_collections()[ tl_repo_collection_of( $post ) ];
	$acc    = tl_repo_access( $post );
	$people = tl_repo_authors( $post );
	$sup    = 'publish' === get_post_status( (int) tl_meta( 'supervisor', $id ) ) ? (int) tl_meta( 'supervisor', $id ) : 0;
	$meta   = array_filter( array( implode( '; ', $people ), tl_meta( 'year', $id ), $sup ? __( 'Supervisor:', 'tasued-lis' ) . ' ' . get_the_title( $sup ) : tl_meta( 'venue', $id ) ) );
	$out    = '<article class="tl-ir-row"><div class="tl-ir-row__badges"><span class="tl-ir-type">' . tl_icon( $col[3], 14 ) . esc_html( $col[0] ) . '</span><span class="tl-ir-access tl-ir-access--' . esc_attr( $acc[0] ) . '">' . tl_icon( 'open' === $acc[0] ? 'check-circle' : ( 'none' === $acc[0] || 'external' === $acc[0] ? 'file-text' : ( 'paid' === $acc[0] ? 'award' : 'lock' ) ), 14 ) . esc_html( $acc[1] ) . '</span></div>';
	$out   .= '<h3 class="tl-ir-row__title"><a href="' . esc_url( get_permalink( $id ) ) . '">' . esc_html( get_the_title( $id ) ) . '</a></h3>';
	$out   .= '<p class="tl-ir-row__meta">' . esc_html( implode( ' · ', $meta ) ) . '</p>';
	$abs    = tl_meta( 'abstract', $id ) ? tl_meta( 'abstract', $id ) : tl_summary( $post, 300 );
	$out   .= $abs ? '<p class="tl-ir-row__abstract">' . esc_html( tl_trim( $abs, 240 ) ) . '</p>' : '';
	$out   .= '<p class="tl-ir-row__foot"><span>' . esc_html( tl_repo_id( $post ) ) . '</span>';
	$dl     = (int) get_post_meta( $id, '_tl_downloads', true );
	/* translators: %s: number */
	$out   .= $dl ? '<span>' . tl_icon( 'download', 13 ) . esc_html( sprintf( _n( '%s download', '%s downloads', $dl, 'tasued-lis' ), number_format_i18n( $dl ) ) ) . '</span>' : '';
	if ( 'open' === $acc[0] ) {
		$out .= '<a class="tl-ir-row__pdf" href="' . esc_url( tl_repo_download_url( $post ) ) . '">' . tl_icon( 'download', 14 ) . esc_html__( 'Download PDF', 'tasued-lis' ) . '</a>';
	} elseif ( 'paid' === $acc[0] ) {
		$out .= '<a class="tl-ir-row__pdf" href="' . esc_url( get_permalink( $id ) . '#tl-buy' ) . '">' . tl_icon( 'lock', 14 ) . esc_html__( 'Request full copy', 'tasued-lis' ) . '</a>';
	}
	return $out . '</p></article>';
}

/**
 * The full repository interface (search, browse panels, results, paging).
 */
function tl_repository_html( $per_page = 10 ) {
	$a     = tl_repo_args();
	$q     = tl_repo_query( $a, $per_page );
	$stats = tl_repo_stats();
	$cols  = tl_repo_collections();
	$base  = remove_query_arg( array( 'rq', 'rcol', 'ryear', 'rarea', 'racc', 'rsort', 'rpage' ) );
	$link  = function ( $changes ) use ( $a, $base ) {
		$p = array_filter( array( 'rq' => $a['q'], 'rcol' => $a['col'], 'ryear' => $a['year'], 'rarea' => $a['area'], 'racc' => $a['access'], 'rsort' => 'newest' !== $a['sort'] ? $a['sort'] : '' ) );
		$p = array_filter( array_merge( $p, $changes ) );
		unset( $p['rpage'] );
		if ( ! empty( $changes['rpage'] ) && $changes['rpage'] > 1 ) {
			$p['rpage'] = $changes['rpage'];
		}
		return add_query_arg( $p, $base ) . '#tl-repo';
	};

	$out  = '<div class="tl-ir" id="tl-repo">';
	// Statistics strip.
	$out .= '<dl class="tl-ir-stats"><div><dt>' . esc_html__( 'Items', 'tasued-lis' ) . '</dt><dd>' . esc_html( number_format_i18n( $stats['total'] ) ) . '</dd></div><div><dt>' . esc_html__( 'Open access', 'tasued-lis' ) . '</dt><dd>' . esc_html( number_format_i18n( $stats['open'] ) ) . '</dd></div><div><dt>' . esc_html__( 'Downloads', 'tasued-lis' ) . '</dt><dd>' . esc_html( number_format_i18n( $stats['downloads'] ) ) . '</dd></div><div><dt>' . esc_html__( 'Collections', 'tasued-lis' ) . '</dt><dd>' . count( $cols ) . '</dd></div></dl>';

	// Search form.
	$out .= '<form class="tl-ir-search" method="get" action="' . esc_url( $base ) . '#tl-repo" role="search"><label class="screen-reader-text" for="tl-rq">' . esc_html__( 'Search the repository', 'tasued-lis' ) . '</label>' . tl_icon( 'search', 20 ) . '<input id="tl-rq" type="search" name="rq" value="' . esc_attr( $a['q'] ) . '" placeholder="' . esc_attr__( 'Search titles, authors, supervisors, abstracts and keywords', 'tasued-lis' ) . '">';
	$out .= '<select name="rcol" aria-label="' . esc_attr__( 'Collection', 'tasued-lis' ) . '"><option value="">' . esc_html__( 'All collections', 'tasued-lis' ) . '</option>';
	foreach ( $cols as $k => $c ) {
		$out .= '<option value="' . esc_attr( $k ) . '"' . selected( $a['col'], $k, false ) . '>' . esc_html( $c[0] ) . '</option>';
	}
	$out .= '</select><button class="tl-btn tl-btn--primary" type="submit">' . esc_html__( 'Search', 'tasued-lis' ) . '</button></form>';

	// Sidebar browse panels.
	$side  = '<aside class="tl-ir-side"><div class="tl-ir-panel"><h2>' . esc_html__( 'Collections', 'tasued-lis' ) . '</h2><ul>';
	foreach ( $cols as $k => $c ) {
		$side .= '<li><a' . ( $a['col'] === $k ? ' class="is-on"' : '' ) . ' href="' . esc_url( $link( array( 'rcol' => $a['col'] === $k ? '' : $k ) ) ) . '">' . tl_icon( $c[3], 15 ) . '<span>' . esc_html( $c[0] ) . '</span><em>' . (int) ( isset( $stats['cols'][ $k ] ) ? $stats['cols'][ $k ] : 0 ) . '</em></a></li>';
	}
	$side .= '</ul></div><div class="tl-ir-panel"><h2>' . esc_html__( 'Year', 'tasued-lis' ) . '</h2><ul class="tl-ir-years">';
	foreach ( $stats['years'] as $y => $n ) {
		$side .= '<li><a' . ( $a['year'] === (string) $y ? ' class="is-on"' : '' ) . ' href="' . esc_url( $link( array( 'ryear' => $a['year'] === (string) $y ? '' : $y ) ) ) . '"><span>' . esc_html( $y ) . '</span><em>' . (int) $n . '</em></a></li>';
	}
	$side .= '</ul></div><div class="tl-ir-panel"><h2>' . esc_html__( 'Subject', 'tasued-lis' ) . '</h2><ul>';
	foreach ( array_slice( $stats['areas'], 0, 10, true ) as $slug => $ar ) {
		$side .= '<li><a' . ( $a['area'] === $slug ? ' class="is-on"' : '' ) . ' href="' . esc_url( $link( array( 'rarea' => $a['area'] === $slug ? '' : $slug ) ) ) . '"><span>' . esc_html( $ar[0] ) . '</span><em>' . (int) $ar[1] . '</em></a></li>';
	}
	$side .= '</ul></div><div class="tl-ir-panel"><h2>' . esc_html__( 'Access', 'tasued-lis' ) . '</h2><ul>';
	foreach ( array( 'open' => __( 'Open access', 'tasued-lis' ), 'paid' => __( 'Paid copy', 'tasued-lis' ), 'embargo' => __( 'Embargoed', 'tasued-lis' ), 'restricted' => __( 'Restricted', 'tasued-lis' ) ) as $k => $label ) {
		$side .= '<li><a' . ( $a['access'] === $k ? ' class="is-on"' : '' ) . ' href="' . esc_url( $link( array( 'racc' => $a['access'] === $k ? '' : $k ) ) ) . '"><span>' . esc_html( $label ) . '</span></a></li>';
	}
	$side .= '</ul></div><div class="tl-ir-panel tl-ir-panel--note"><h2>' . esc_html__( 'Deposit your work', 'tasued-lis' ) . '</h2><p>' . esc_html__( 'Students and staff can deposit approved projects, dissertations, theses and publications through the department office.', 'tasued-lis' ) . '</p>' . tl_more( tl_page_url( 'contact' ), __( 'Contact the repository team', 'tasued-lis' ) ) . '</div></aside>';

	// Results.
	$active = array();
	if ( $a['q'] ) {
		$active[] = array( '“' . $a['q'] . '”', array( 'rq' => '' ) );
	}
	if ( $a['col'] ) {
		$active[] = array( $cols[ $a['col'] ][0], array( 'rcol' => '' ) );
	}
	if ( $a['year'] ) {
		$active[] = array( $a['year'], array( 'ryear' => '' ) );
	}
	if ( $a['area'] && isset( $stats['areas'][ $a['area'] ] ) ) {
		$active[] = array( $stats['areas'][ $a['area'] ][0], array( 'rarea' => '' ) );
	}
	if ( $a['access'] ) {
		$active[] = array( ucfirst( $a['access'] ), array( 'racc' => '' ) );
	}
	$main  = '<div class="tl-ir-main"><div class="tl-ir-bar"><p>';
	/* translators: %s: number of items */
	$main .= esc_html( sprintf( _n( '%s item', '%s items', $q->found_posts, 'tasued-lis' ), number_format_i18n( $q->found_posts ) ) );
	foreach ( $active as $f ) {
		$main .= ' <a class="tl-chip is-active" href="' . esc_url( $link( $f[1] ) ) . '">' . esc_html( $f[0] ) . ' ' . tl_icon( 'close', 12 ) . '</a>';
	}
	$main .= '</p><form method="get" action="' . esc_url( $base ) . '#tl-repo">';
	foreach ( array( 'rq' => $a['q'], 'rcol' => $a['col'], 'ryear' => $a['year'], 'rarea' => $a['area'], 'racc' => $a['access'] ) as $k => $v ) {
		$main .= $v ? '<input type="hidden" name="' . esc_attr( $k ) . '" value="' . esc_attr( $v ) . '">' : '';
	}
	$main .= '<label>' . esc_html__( 'Sort', 'tasued-lis' ) . ' <select name="rsort" onchange="this.form.submit()">';
	foreach ( array( 'newest' => __( 'Newest first', 'tasued-lis' ), 'oldest' => __( 'Oldest first', 'tasued-lis' ), 'title' => __( 'Title A–Z', 'tasued-lis' ), 'downloads' => __( 'Most downloaded', 'tasued-lis' ) ) as $k => $label ) {
		$main .= '<option value="' . esc_attr( $k ) . '"' . selected( $a['sort'], $k, false ) . '>' . esc_html( $label ) . '</option>';
	}
	$main .= '</select></label><noscript><button type="submit">' . esc_html__( 'Sort', 'tasued-lis' ) . '</button></noscript></form></div>';
	if ( $q->have_posts() ) {
		foreach ( $q->posts as $p ) {
			$main .= tl_card_repo( $p );
		}
	} else {
		$main .= tl_empty( __( 'No items match. Try fewer words or remove a filter.', 'tasued-lis' ) );
	}
	if ( $q->max_num_pages > 1 ) {
		$main .= '<nav class="tl-pager" aria-label="' . esc_attr__( 'Result pages', 'tasued-lis' ) . '"><ul>';
		for ( $i = 1; $i <= $q->max_num_pages; $i++ ) {
			$main .= '<li>' . ( $i === $a['page'] ? '<span class="page-numbers current" aria-current="page">' . $i . '</span>' : '<a class="page-numbers" href="' . esc_url( $link( array( 'rpage' => $i ) ) ) . '">' . $i . '</a>' ) . '</li>';
		}
		$main .= '</ul></nav>';
	}
	$main .= '</div>';
	return $out . '<div class="tl-ir-layout">' . $side . $main . '</div></div>';
}

/* ---------------------------------------------------------------------
 * Catalogue record (single item)
 * ------------------------------------------------------------------- */

function tl_repo_record( $post ) {
	$id      = $post->ID;
	$colkey  = tl_repo_collection_of( $post );
	$col     = tl_repo_collections()[ $colkey ];
	$acc     = tl_repo_access( $post );
	$authors = tl_repo_authors( $post );
	$sup     = 'publish' === get_post_status( (int) tl_meta( 'supervisor', $id ) ) ? (int) tl_meta( 'supervisor', $id ) : 0;
	$file    = tl_repo_file_info( $post );
	$listing = add_query_arg( 'rcol', $colkey, tl_type_url( 'tl_research' ) ) . '#tl-repo';

	$hero  = '<header class="tl-hero-page tl-ir-hero"><div class="tl-container"><nav class="tl-crumbs" aria-label="' . esc_attr__( 'Breadcrumb', 'tasued-lis' ) . '"><ol><li><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'tasued-lis' ) . '</a></li><li><a href="' . esc_url( tl_type_url( 'tl_research' ) ) . '">' . esc_html__( 'Repository', 'tasued-lis' ) . '</a></li><li><a href="' . esc_url( $listing ) . '">' . esc_html( $col[0] ) . '</a></li><li><span aria-current="page">' . esc_html( tl_trim( get_the_title( $post ), 60 ) ) . '</span></li></ol></nav>';
	$hero .= '<div class="tl-ir-row__badges"><span class="tl-ir-type">' . tl_icon( $col[3], 14 ) . esc_html( $col[0] ) . '</span><span class="tl-ir-access tl-ir-access--' . esc_attr( $acc[0] ) . '">' . esc_html( $acc[1] ) . '</span></div>';
	$hero .= '<h1 class="tl-hero-page__title tl-ir-hero__title">' . esc_html( get_the_title( $post ) ) . '</h1><p class="tl-ir-hero__by">' . esc_html( implode( '; ', $authors ) ) . ( tl_meta( 'year', $id ) ? ' · ' . esc_html( tl_meta( 'year', $id ) ) : '' ) . '</p></div></header>';

	// Main column.
	$abs   = tl_meta( 'abstract', $id );
	$main  = $abs ? '<section class="tl-block"><h2 class="tl-block__title">' . esc_html__( 'Abstract', 'tasued-lis' ) . '</h2><div class="tl-prose">' . wp_kses_post( wpautop( $abs ) ) . '</div></section>' : '';
	$kw    = tl_lines( tl_meta( 'keywords', $id ) );
	if ( $kw ) {
		$main .= '<section class="tl-block"><h2 class="tl-block__title">' . esc_html__( 'Keywords', 'tasued-lis' ) . '</h2><div class="tl-chips">';
		foreach ( $kw as $k ) {
			$main .= '<a class="tl-chip" href="' . esc_url( add_query_arg( 'rq', rawurlencode( $k ), tl_type_url( 'tl_research' ) ) . '#tl-repo' ) . '">' . esc_html( $k ) . '</a>';
		}
		$main .= '</div></section>';
	}
	$main .= tl_body( $post );

	// Files.
	$main .= '<section class="tl-block"><h2 class="tl-block__title">' . esc_html__( 'Files in this item', 'tasued-lis' ) . '</h2>';
	if ( $file && 'open' === $acc[0] ) {
		$main .= '<div class="tl-table-wrap"><table class="tl-table tl-ir-files"><thead><tr><th scope="col">' . esc_html__( 'File', 'tasued-lis' ) . '</th><th scope="col">' . esc_html__( 'Size', 'tasued-lis' ) . '</th><th scope="col">' . esc_html__( 'Format', 'tasued-lis' ) . '</th><th scope="col"><span class="screen-reader-text">' . esc_html__( 'Download', 'tasued-lis' ) . '</span></th></tr></thead><tbody><tr><td>' . tl_icon( 'file-text', 16 ) . ' ' . esc_html( $file['name'] ) . '</td><td>' . esc_html( $file['size'] ) . '</td><td>' . esc_html( $file['type'] ) . '</td><td>' . tl_btn( tl_repo_download_url( $post ), __( 'Download', 'tasued-lis' ), 'primary', 'download' ) . '</td></tr></tbody></table></div>';
	} elseif ( 'paid' === $acc[0] ) {
		$main .= '<p class="tl-note">' . tl_icon( 'info', 16 ) . esc_html__( 'The abstract and full record are free to read. The complete text is available as a paid copy: request it below and download it straight after payment.', 'tasued-lis' ) . '</p>' . tl_buy_box( $id );
	} elseif ( 'embargo' === $acc[0] || 'restricted' === $acc[0] ) {
		$main .= '<div class="tl-restricted">' . tl_icon( 'lock', 22 ) . '<div><strong>' . esc_html( $acc[1] ) . '</strong><p>' . esc_html__( 'The full text is held by the department. You can request a copy for private research, subject to the author’s permission and university policy.', 'tasued-lis' ) . '</p>' . tl_more( add_query_arg( 'item', rawurlencode( tl_repo_id( $post ) ), tl_page_url( 'contact' ) ), __( 'Request a copy', 'tasued-lis' ) ) . '</div></div>';
	} else {
		$ext   = tl_meta( 'link', $id ) ? tl_meta( 'link', $id ) : ( tl_meta( 'doi', $id ) ? 'https://doi.org/' . tl_meta( 'doi', $id ) : tl_meta( 'url', $id ) );
		$main .= $ext ? tl_btn( $ext, __( 'Read the full text', 'tasued-lis' ), 'primary', 'external', true ) : '<p class="tl-note">' . esc_html__( 'Only the catalogue record is available online.', 'tasued-lis' ) . '</p>';
	}
	$ext_link = tl_meta( 'link', $id );
	if ( $ext_link && ( 'open' === $acc[0] || 'paid' === $acc[0] ) ) {
		$main .= '<p class="tl-ir-access-link">' . tl_btn( $ext_link, __( 'Access the research', 'tasued-lis' ), 'ghost', 'external', true ) . '</p>';
	}
	$main .= '</section>';

	// Full record.
	$licence = tl_meta( 'licence', $id ) ? tl_meta( 'licence', $id ) : __( 'All rights reserved', 'tasued-lis' );
	$d       = tl_date_parts( tl_meta( 'date_issued', $id ) );
	$rows    = array(
		__( 'Title', 'tasued-lis' )             => esc_html( get_the_title( $post ) ),
		__( 'Author(s)', 'tasued-lis' )         => esc_html( implode( '; ', $authors ) ),
		__( 'Supervisor', 'tasued-lis' )        => tl_person_link( $sup ),
		__( 'Co-supervisor', 'tasued-lis' )     => tl_person_link( tl_meta( 'co_supervisor', $id ) ),
		__( 'Department authors', 'tasued-lis' ) => 'tl_publication' === $post->post_type ? tl_people_links( tl_meta( 'people', $id ) ) : '',
		__( 'Type', 'tasued-lis' )              => esc_html( 'tl_publication' === $post->post_type ? tl_meta( 'pub_type', $id ) : tl_meta( 'research_type', $id ) ),
		__( 'Published in', 'tasued-lis' )      => esc_html( implode( ', ', array_filter( array( tl_meta( 'venue', $id ), tl_meta( 'volume', $id ) ) ) ) ),
		__( 'Date issued', 'tasued-lis' )       => esc_html( $d ? $d['full'] : tl_meta( 'year', $id ) ),
		__( 'Department', 'tasued-lis' )        => esc_html( tl_opt( 'department' ) ),
		__( 'Faculty', 'tasued-lis' )           => esc_html( tl_opt( 'faculty' ) ),
		__( 'Institution', 'tasued-lis' )       => esc_html( tl_opt( 'university' ) ),
		__( 'Subjects', 'tasued-lis' )          => tl_terms_links( $id, 'tl_area' ),
		__( 'Language', 'tasued-lis' )          => esc_html( tl_meta( 'language', $id ) ? tl_meta( 'language', $id ) : 'English' ),
		__( 'Pages', 'tasued-lis' )             => esc_html( tl_meta( 'pages', $id ) ),
		__( 'Status', 'tasued-lis' )            => esc_html( tl_meta( 'status', $id ) ),
		__( 'Rights', 'tasued-lis' )            => esc_html( $licence ),
		'DOI'                                   => tl_meta( 'doi', $id ) ? '<a href="' . esc_url( 'https://doi.org/' . tl_meta( 'doi', $id ) ) . '">' . esc_html( tl_meta( 'doi', $id ) ) . '</a>' : '',
		__( 'Identifier', 'tasued-lis' )        => esc_html( tl_repo_id( $post ) ),
		__( 'Permanent link', 'tasued-lis' )    => '<a href="' . esc_url( wp_get_shortlink( $id ) ? wp_get_shortlink( $id ) : get_permalink( $post ) ) . '">' . esc_html( wp_get_shortlink( $id ) ? wp_get_shortlink( $id ) : get_permalink( $post ) ) . '</a>',
	);
	$table = '';
	foreach ( $rows as $label => $value ) {
		if ( '' !== trim( wp_strip_all_tags( (string) $value ) ) ) {
			$table .= '<tr><th scope="row">' . esc_html( $label ) . '</th><td>' . wp_kses_post( $value ) . '</td></tr>';
		}
	}
	$main .= '<section class="tl-block"><h2 class="tl-block__title">' . esc_html__( 'Full item record', 'tasued-lis' ) . '</h2><div class="tl-table-wrap"><table class="tl-table tl-ir-record"><tbody>' . $table . '</tbody></table></div></section>';

	// Citation formats.
	$uid    = 'tl-cite-' . $id;
	$cites  = tl_repo_citations( $post );
	$tabs   = '';
	$panels = '';
	$n      = 0;
	foreach ( $cites as $key => $c ) {
		$tid     = $uid . '-' . $key;
		$tabs   .= '<button type="button" role="tab" id="' . esc_attr( $tid ) . '-tab" aria-controls="' . esc_attr( $tid ) . '" aria-selected="' . ( 0 === $n ? 'true' : 'false' ) . '"' . ( 0 === $n ? '' : ' tabindex="-1"' ) . '>' . esc_html( $c[0] ) . '</button>';
		$body    = in_array( $key, array( 'bibtex', 'ris' ), true ) ? '<pre>' . esc_html( $c[1] ) . '</pre>' : '<p>' . esc_html( $c[1] ) . '</p>';
		$panels .= '<div role="tabpanel" id="' . esc_attr( $tid ) . '" aria-labelledby="' . esc_attr( $tid ) . '-tab" class="tl-cite"' . ( 0 === $n ? '' : ' hidden' ) . '>' . $body . '<div class="tl-actions"><button type="button" class="tl-btn tl-btn--ghost tl-btn--sm" data-copy="' . esc_attr( $c[1] ) . '">' . tl_icon( 'link', 15 ) . esc_html__( 'Copy', 'tasued-lis' ) . '</button>' . ( 'ris' === $key || 'bibtex' === $key ? '<a class="tl-btn tl-btn--ghost tl-btn--sm" download="' . esc_attr( sanitize_title( get_the_title( $post ) ) . ( 'ris' === $key ? '.ris' : '.bib' ) ) . '" href="data:' . ( 'ris' === $key ? 'application/x-research-info-systems' : 'application/x-bibtex' ) . ';charset=utf-8,' . rawurlencode( $c[1] ) . '">' . tl_icon( 'download', 15 ) . esc_html__( 'Download for reference managers', 'tasued-lis' ) . '</a>' : '' ) . '</div></div>';
		$n++;
	}
	$main .= '<section class="tl-block"><h2 class="tl-block__title">' . esc_html__( 'Cite this item', 'tasued-lis' ) . '</h2><div class="tl-tabs tl-cite-tabs" data-tabs><div class="tl-tabs__list" role="tablist" aria-label="' . esc_attr__( 'Citation style', 'tasued-lis' ) . '">' . $tabs . '</div>' . $panels . '</div><p class="tl-cite-hint">' . esc_html__( 'Use the RIS or BibTeX file with Zotero, Mendeley, EndNote or Microsoft Word.', 'tasued-lis' ) . '</p></section>';
	$main .= tl_share_links( $post );

	// Side column.
	$side = '<div class="tl-ir-box"><p class="tl-facts__title">' . esc_html__( 'Access', 'tasued-lis' ) . '</p><p class="tl-ir-access tl-ir-access--' . esc_attr( $acc[0] ) . '">' . esc_html( $acc[1] ) . '</p>';
	if ( $file && 'open' === $acc[0] ) {
		$side .= tl_btn( tl_repo_download_url( $post ), __( 'Download PDF', 'tasued-lis' ), 'primary', 'download' ) . '<p class="tl-ir-box__file">' . esc_html( $file['type'] . ' · ' . $file['size'] ) . '</p>';
	} elseif ( 'paid' === $acc[0] ) {
		$side .= '<a class="tl-btn tl-btn--gold" href="#tl-buy">' . esc_html__( 'Request a full copy', 'tasued-lis' ) . tl_icon( 'arrow-right', 16 ) . '</a>';
	} elseif ( 'embargo' === $acc[0] || 'restricted' === $acc[0] ) {
		$side .= tl_btn( add_query_arg( 'item', rawurlencode( tl_repo_id( $post ) ), tl_page_url( 'contact' ) ), __( 'Request a copy', 'tasued-lis' ), 'ghost', 'mail' );
	}
	$side .= $ext_link ? tl_btn( $ext_link, __( 'Access the research', 'tasued-lis' ), 'ghost', 'external', true ) : '';
	$side .= '<p class="tl-ir-box__licence">' . tl_icon( 'info', 14 ) . esc_html( $licence ) . '</p></div>';
	$side .= '<dl class="tl-ir-statbox"><div><dt>' . esc_html__( 'Views', 'tasued-lis' ) . '</dt><dd>' . esc_html( number_format_i18n( (int) get_post_meta( $id, '_tl_views', true ) ) ) . '</dd></div><div><dt>' . esc_html__( 'Downloads', 'tasued-lis' ) . '</dt><dd>' . esc_html( number_format_i18n( (int) get_post_meta( $id, '_tl_downloads', true ) ) ) . '</dd></div></dl>';
	$side .= tl_facts( array( __( 'Collection', 'tasued-lis' ) => '<a href="' . esc_url( $listing ) . '">' . esc_html( $col[0] ) . '</a>', __( 'Identifier', 'tasued-lis' ) => esc_html( tl_repo_id( $post ) ), __( 'Added', 'tasued-lis' ) => esc_html( get_the_date( '', $post ) ) ), __( 'In the repository', 'tasued-lis' ) );
	if ( $sup ) {
		$side .= '<div class="tl-side-list"><h2 class="tl-facts__title">' . esc_html__( 'Supervisor', 'tasued-lis' ) . '</h2><div class="tl-stack">' . tl_card_person( $sup, 'compact' ) . '</div></div>';
	}

	$out    = $hero . '<div class="tl-container tl-split tl-section"><div class="tl-split__main">' . $main . '</div><aside class="tl-split__side">' . $side . '</aside></div>';
	$areas  = array_filter( wp_list_pluck( tl_terms_objects( $id, 'tl_area' ), 'term_id' ) );
	$related = new WP_Query( array( 'post_type' => array( 'tl_research', 'tl_publication' ), 'post__not_in' => array( $id ), 'posts_per_page' => 4, 'no_found_rows' => true, 'tax_query' => $areas ? array( array( 'taxonomy' => 'tl_area', 'terms' => $areas ) ) : array() ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
	if ( $related->have_posts() ) {
		$out .= '<section class="tl-related"><div class="tl-container"><div class="tl-heading tl-heading--split"><h2 class="tl-h2">' . esc_html__( 'Related items', 'tasued-lis' ) . '</h2>' . tl_more( tl_type_url( 'tl_research' ), __( 'Search the repository', 'tasued-lis' ) ) . '</div><div class="tl-ir-related">';
		foreach ( $related->posts as $p ) {
			$out .= tl_card_repo( $p );
		}
		$out .= '</div></div></section>';
	}
	return $out;
}
