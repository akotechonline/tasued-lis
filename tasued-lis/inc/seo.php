<?php
/**
 * Search engine basics: titles, descriptions, social cards, verification tags and
 * structured data (department, people, events, theses, publications, news, FAQs,
 * breadcrumbs). Steps aside automatically when Yoast SEO or Rank Math is active.
 *
 * @package TASUED_LIS
 */

defined( 'ABSPATH' ) || exit;

function tl_seo_plugin_active() {
	return defined( 'WPSEO_VERSION' ) || class_exists( 'RankMath' ) || defined( 'AIOSEO_VERSION' ) || defined( 'SEOPRESS_VERSION' );
}

function tl_seo_title_parts( $parts ) {
	if ( is_singular() ) {
		$custom = tl_meta( 'seo_title', get_queried_object_id() );
		if ( $custom ) {
			return array( 'title' => $custom );
		}
	}
	if ( is_front_page() ) {
		return array( 'title' => tl_opt( 'department' ), 'tagline' => tl_opt( 'university' ) );
	}
	// Term archives often share a name with a page ("Lecturers"): name the list type too.
	if ( is_category() || is_tag() || is_tax() ) {
		$tax = get_taxonomy( get_queried_object()->taxonomy );
		$parts['title'] = single_term_title( '', false ) . ' – ' . ( is_category() ? __( 'News', 'tasued-lis' ) : $tax->labels->singular_name );
	}
	$parts['site'] = tl_opt( 'short_name' );
	unset( $parts['tagline'] );
	return $parts;
}

function tl_seo_sep() {
	return '|';
}

/**
 * Meta description for the current view.
 */
function tl_seo_description() {
	if ( is_singular() ) {
		$id = get_queried_object_id();
		if ( tl_meta( 'seo_desc', $id ) ) {
			return tl_meta( 'seo_desc', $id );
		}
		if ( is_front_page() ) {
			return tl_opt( 'tagline' ) . ' ' . sprintf( /* translators: 1: department 2: university */ __( 'Undergraduate, master\'s and PhD study, research, people, news and alumni of the %1$s, %2$s.', 'tasued-lis' ), tl_opt( 'department' ), tl_opt( 'university' ) );
		}
		$post = get_post( $id );
		if ( 'tl_person' === $post->post_type ) {
			$areas = tl_term_names( $id, 'tl_area' );
			return tl_trim( sprintf( '%s, %s, %s.', $post->post_title, implode( ', ', array_filter( array( tl_meta( 'position', $id ), tl_meta( 'rank', $id ) ) ) ), tl_opt( 'department' ) . ', ' . tl_opt( 'university_short' ) ) . ( $areas ? ' ' . sprintf( /* translators: %s: areas */ __( 'Research interests: %s.', 'tasued-lis' ), implode( ', ', $areas ) ) : '' ), 158 );
		}
		$summary = tl_summary( $post, 158 );
		return $summary ? $summary : tl_seo_fallback_description( $post );
	}
	if ( is_tax() || is_category() || is_tag() ) {
		$term = get_queried_object();
		return $term->description ? tl_trim( $term->description, 158 ) : sprintf( /* translators: 1: term 2: department */ __( '%1$s at the %2$s.', 'tasued-lis' ), $term->name, tl_opt( 'department' ) . ', ' . tl_opt( 'university_short' ) );
	}
	if ( is_home() ) {
		return sprintf( /* translators: %s: department */ __( 'News, achievements, research, events and announcements from the %s.', 'tasued-lis' ), tl_opt( 'department' ) );
	}
	return tl_opt( 'tagline' );
}

/**
 * Pages built in Elementor keep their words in Elementor's data rather than the post
 * content: use the page header's intro, topped up with the department name when short.
 */
function tl_seo_fallback_description( $post ) {
	$intro = '';
	$data  = json_decode( (string) get_post_meta( $post->ID, '_elementor_data', true ), true );
	$walk  = function ( $nodes ) use ( &$walk, &$intro ) {
		foreach ( (array) $nodes as $n ) {
			if ( $intro ) {
				return;
			}
			foreach ( array( 'intro', 'lead', 'subtitle', 'text' ) as $k ) {
				if ( ! empty( $n['settings'][ $k ] ) && is_string( $n['settings'][ $k ] ) && strlen( wp_strip_all_tags( $n['settings'][ $k ] ) ) > 30 ) {
					$intro = trim( wp_strip_all_tags( $n['settings'][ $k ] ) );
					return;
				}
			}
			if ( ! empty( $n['elements'] ) ) {
				$walk( $n['elements'] );
			}
		}
	};
	$walk( $data );
	$where = tl_opt( 'department' ) . ', ' . tl_opt( 'university' ) . '.';
	if ( ! $intro ) {
		return tl_trim( $post->post_title . ': ' . $where, 158 );
	}
	return tl_trim( strlen( $intro ) < 100 ? rtrim( $intro, '.' ) . '. ' . $where : $intro, 158 );
}

function tl_seo_image() {
	if ( is_singular() && has_post_thumbnail( get_queried_object_id() ) ) {
		return get_the_post_thumbnail_url( get_queried_object_id(), 'large' );
	}
	$logo = tl_logo_id();
	return $logo ? wp_get_attachment_image_url( $logo, 'large' ) : tl_asset( 'media/tasued-lis-hero.jpg' );
}

/**
 * The address search engines should treat as the original of the current view.
 * Singular pages get theirs from WordPress itself; this covers the news page,
 * archives, terms and their numbered pages.
 */
function tl_seo_canonical() {
	if ( is_singular() ) {
		return wp_get_canonical_url( get_queried_object_id() );
	}
	if ( is_search() || is_404() ) {
		return '';
	}
	if ( is_front_page() ) {
		return home_url( '/' );
	}
	$paged = max( 1, (int) get_query_var( 'paged' ) );
	if ( is_home() || is_post_type_archive() || is_tax() || is_category() || is_tag() || is_date() ) {
		return get_pagenum_link( $paged, false );
	}
	return '';
}

function tl_seo_head() {
	$desc  = tl_seo_description();
	$title = wp_get_document_title();
	$url   = tl_seo_canonical();
	$img   = tl_seo_image();
	echo "\n<!-- TASUED LIS SEO -->\n";
	if ( $desc ) {
		echo '<meta name="description" content="' . esc_attr( $desc ) . '">' . "\n";
	}
	if ( $url && ! is_singular() ) {
		echo '<link rel="canonical" href="' . esc_url( $url ) . '">' . "\n";
	}
	if ( ! is_singular() && $GLOBALS['wp_query']->max_num_pages > 1 ) {
		$paged = max( 1, (int) get_query_var( 'paged' ) );
		if ( $paged > 1 ) {
			echo '<link rel="prev" href="' . esc_url( get_pagenum_link( $paged - 1, false ) ) . '">' . "\n";
		}
		if ( $paged < $GLOBALS['wp_query']->max_num_pages ) {
			echo '<link rel="next" href="' . esc_url( get_pagenum_link( $paged + 1, false ) ) . '">' . "\n";
		}
	}
	$og = array(
		'og:type'        => is_singular( 'post' ) ? 'article' : ( is_singular( 'tl_person' ) ? 'profile' : 'website' ),
		'og:title'       => $title,
		'og:description' => $desc,
		'og:url'         => $url ? $url : home_url( '/' ),
		'og:site_name'   => tl_opt( 'short_name' ),
		'og:image'       => $img,
		'og:image:alt'   => $title,
		'og:locale'      => str_replace( '-', '_', get_bloginfo( 'language' ) ),
	);
	foreach ( $og as $k => $v ) {
		if ( $v ) {
			echo '<meta property="' . esc_attr( $k ) . '" content="' . esc_attr( $v ) . '">' . "\n";
		}
	}
	echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
	foreach ( array( 'twitter:title' => $title, 'twitter:description' => $desc, 'twitter:image' => $img ) as $k => $v ) {
		if ( $v ) {
			echo '<meta name="' . esc_attr( $k ) . '" content="' . esc_attr( $v ) . '">' . "\n";
		}
	}
	$handle = tl_opt( 'x' ) ? trim( (string) wp_parse_url( tl_opt( 'x' ), PHP_URL_PATH ), '/' ) : '';
	if ( $handle && false === strpos( $handle, '/' ) ) {
		echo '<meta name="twitter:site" content="@' . esc_attr( $handle ) . '">' . "\n";
	}
	if ( is_singular( 'post' ) ) {
		echo '<meta property="article:published_time" content="' . esc_attr( get_the_date( 'c' ) ) . '">' . "\n";
		echo '<meta property="article:modified_time" content="' . esc_attr( get_the_modified_date( 'c' ) ) . '">' . "\n";
	}
}

function tl_seo_verification() {
	foreach ( array( 'google_verify' => 'google-site-verification', 'bing_verify' => 'msvalidate.01' ) as $key => $name ) {
		if ( tl_opt( $key ) ) {
			echo '<meta name="' . esc_attr( $name ) . '" content="' . esc_attr( tl_opt( $key ) ) . '">' . "\n";
		}
	}
}
add_action( 'wp_head', 'tl_seo_verification', 1 );

/**
 * Robots rules go into WordPress's own robots tag, so there is only ever one, and the
 * "Discourage search engines" setting keeps working during the preview.
 */
function tl_seo_robots( $robots ) {
	if ( ! get_option( 'blog_public' ) ) {
		return $robots;
	}
	if ( ( is_singular() && tl_meta( 'noindex', get_queried_object_id() ) ) || is_search() || is_404() ) {
		unset( $robots['index'], $robots['max-image-preview'] );
		$robots['noindex'] = true;
		$robots['follow']  = true;
	} else {
		$robots['index']             = true;
		$robots['follow']            = true;
		$robots['max-image-preview'] = 'large';
	}
	return $robots;
}

if ( ! tl_seo_plugin_active() ) {
	add_filter( 'wp_robots', 'tl_seo_robots' );
	add_filter( 'document_title_parts', 'tl_seo_title_parts' );
	add_filter( 'document_title_separator', 'tl_seo_sep' );
	add_action( 'wp_head', 'tl_seo_head', 2 );
	add_action( 'wp_head', 'tl_schema', 30 );
	add_action( 'wp_footer', 'tl_faq_schema', 30 );
}

/* ---------------------------------------------------------------------
 * Structured data
 * ------------------------------------------------------------------- */

function tl_org_schema() {
	$same = array_values( array_map( function ( $l ) { return $l[1]; }, tl_social_links() ) );
	$org  = array(
		'@type'              => array( 'EducationalOrganization', 'CollegeOrUniversity' ),
		'@id'                => home_url( '/#department' ),
		'name'               => tl_opt( 'department' ),
		'alternateName'      => tl_opt( 'short_name' ),
		'url'                => home_url( '/' ),
		'description'        => tl_opt( 'tagline' ),
		'email'              => tl_opt( 'email' ),
		'telephone'          => tl_opt( 'phone' ),
		'address'            => array( '@type' => 'PostalAddress', 'streetAddress' => tl_opt( 'address' ), 'addressLocality' => 'Ijebu-Ode', 'addressRegion' => 'Ogun State', 'addressCountry' => 'NG' ),
		'parentOrganization' => array( '@type' => 'CollegeOrUniversity', 'name' => tl_opt( 'university' ), 'alternateName' => tl_opt( 'university_short' ), 'url' => tl_opt( 'university_url' ) ),
		'logo'               => tl_seo_image(),
		'sameAs'             => $same,
	);
	if ( tl_opt( 'founded' ) ) {
		$org['foundingDate'] = tl_opt( 'founded' );
	}
	return array_filter( $org );
}

function tl_schema() {
	$graph = array( tl_org_schema() );
	if ( is_front_page() ) {
		$graph[] = array(
			'@type'           => 'WebSite',
			'@id'             => home_url( '/#website' ),
			'url'             => home_url( '/' ),
			'name'            => tl_opt( 'short_name' ),
			'publisher'       => array( '@id' => home_url( '/#department' ) ),
			'potentialAction' => array( '@type' => 'SearchAction', 'target' => home_url( '/?s={search_term_string}' ), 'query-input' => 'required name=search_term_string' ),
		);
	}
	$crumbs = tl_breadcrumb_items();
	if ( count( $crumbs ) > 1 ) {
		$list = array();
		foreach ( $crumbs as $i => $c ) {
			$list[] = array_filter( array( '@type' => 'ListItem', 'position' => $i + 1, 'name' => $c[0], 'item' => $c[1] ? $c[1] : null ) );
		}
		$graph[] = array( '@type' => 'BreadcrumbList', 'itemListElement' => $list );
	}
	if ( is_singular() ) {
		$item = tl_single_schema( get_queried_object() );
		if ( $item ) {
			$graph[] = $item;
		}
	}
	echo '<script type="application/ld+json">' . wp_json_encode( array( '@context' => 'https://schema.org', '@graph' => $graph ), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . "</script>\n";
}

function tl_single_schema( $post ) {
	$id  = $post->ID;
	$url = get_permalink( $post );
	$img = has_post_thumbnail( $post ) ? get_the_post_thumbnail_url( $post, 'large' ) : null;
	$dep = array( '@id' => home_url( '/#department' ) );
	switch ( $post->post_type ) {
		case 'tl_person':
			$same = array();
			foreach ( array( 'scholar', 'orcid', 'researchgate', 'linkedin', 'website' ) as $k ) {
				if ( tl_meta( $k, $id ) ) {
					$same[] = tl_meta( $k, $id );
				}
			}
			return array_filter( array( '@type' => 'Person', '@id' => $url . '#person', 'name' => $post->post_title, 'url' => $url, 'image' => $img, 'jobTitle' => implode( ', ', array_filter( array( tl_meta( 'position', $id ), tl_meta( 'rank', $id ) ) ) ), 'worksFor' => $dep, 'email' => tl_meta( 'email', $id ) ? 'mailto:' . tl_meta( 'email', $id ) : null, 'knowsAbout' => array_merge( tl_term_names( $id, 'tl_area' ), tl_lines( tl_meta( 'interests', $id ) ) ), 'sameAs' => $same, 'description' => tl_summary( $post, 200 ) ) );
		case 'tl_research':
			$sup = (int) tl_meta( 'supervisor', $id );
			return array_filter( array( '@type' => 'Thesis', 'name' => $post->post_title, 'url' => $url, 'author' => array( '@type' => 'Person', 'name' => tl_meta( 'researcher', $id ) ), 'contributor' => $sup ? array( '@type' => 'Person', 'name' => get_the_title( $sup ), 'url' => get_permalink( $sup ) ) : null, 'datePublished' => tl_meta( 'year', $id ), 'inSupportOf' => tl_meta( 'research_type', $id ), 'abstract' => tl_meta( 'abstract', $id ), 'keywords' => implode( ', ', tl_lines( tl_meta( 'keywords', $id ) ) ), 'sourceOrganization' => $dep ) );
		case 'tl_publication':
			return array_filter( array( '@type' => 'Book' === tl_meta( 'pub_type', $id ) ? 'Book' : 'ScholarlyArticle', 'name' => $post->post_title, 'url' => $url, 'author' => array_map( function ( $a ) { return array( '@type' => 'Person', 'name' => $a ); }, tl_lines( tl_meta( 'authors', $id ) ) ), 'datePublished' => tl_meta( 'year', $id ), 'abstract' => tl_meta( 'abstract', $id ), 'isPartOf' => tl_meta( 'venue', $id ) ? array( '@type' => 'Periodical', 'name' => tl_meta( 'venue', $id ) ) : null, 'sameAs' => tl_meta( 'doi', $id ) ? 'https://doi.org/' . tl_meta( 'doi', $id ) : null ) );
		case 'tl_event':
			$mode = tl_meta( 'mode', $id );
			return array_filter(
				array(
					'@type'               => 'Event',
					'name'                => $post->post_title,
					'url'                 => $url,
					'image'               => $img,
					'startDate'           => tl_meta( 'date', $id ),
					'endDate'             => tl_meta( 'end_date', $id ) ? tl_meta( 'end_date', $id ) : tl_meta( 'date', $id ),
					'eventStatus'         => 'https://schema.org/EventScheduled',
					'eventAttendanceMode' => 'Online' === $mode ? 'https://schema.org/OnlineEventAttendanceMode' : ( 'Hybrid' === $mode ? 'https://schema.org/MixedEventAttendanceMode' : 'https://schema.org/OfflineEventAttendanceMode' ),
					'location'            => 'Online' === $mode ? array( '@type' => 'VirtualLocation', 'url' => tl_meta( 'register_url', $id ) ? tl_meta( 'register_url', $id ) : $url ) : array( '@type' => 'Place', 'name' => tl_meta( 'venue', $id ) ? tl_meta( 'venue', $id ) : tl_opt( 'department' ), 'address' => tl_opt( 'address' ) ),
					'organizer'           => array( '@type' => 'Organization', 'name' => tl_meta( 'organiser', $id ) ? tl_meta( 'organiser', $id ) : tl_opt( 'department' ), 'url' => home_url( '/' ) ),
					'description'         => tl_summary( $post, 200 ),
				)
			);
		case 'post':
			return array_filter( array( '@type' => 'NewsArticle', 'headline' => $post->post_title, 'url' => $url, 'image' => $img ? array( $img ) : null, 'datePublished' => get_the_date( 'c', $post ), 'dateModified' => get_the_modified_date( 'c', $post ), 'author' => array( '@type' => 'Organization', 'name' => tl_opt( 'department' ), 'url' => home_url( '/' ) ), 'publisher' => $dep, 'articleSection' => implode( ', ', wp_list_pluck( get_the_category( $id ), 'name' ) ), 'description' => tl_summary( $post, 200 ) ) );
		case 'tl_collection':
			return array_filter( array( '@type' => 'CreativeWork', 'name' => $post->post_title, 'url' => $url, 'image' => 'Public' === tl_meta( 'access', $id ) || ! tl_meta( 'access', $id ) ? $img : null, 'dateCreated' => tl_meta( 'date_text', $id ), 'inLanguage' => tl_meta( 'language', $id ), 'creator' => array_map( function ( $c ) { return array( '@type' => 'Person', 'name' => $c ); }, tl_lines( tl_meta( 'creators', $id ) ) ), 'copyrightNotice' => tl_meta( 'rights', $id ), 'isPartOf' => array( '@type' => 'Collection', 'name' => implode( ', ', tl_term_names( $id, 'tl_collection_set' ) ) ) ) );
	}
	return null;
}

/**
 * FAQPage data for FAQ blocks printed on the page.
 */
function tl_faq_schema() {
	if ( empty( $GLOBALS['tl_faq_schema'] ) ) {
		return;
	}
	$items = array();
	foreach ( $GLOBALS['tl_faq_schema'] as $qa ) {
		$items[] = array( '@type' => 'Question', 'name' => $qa[0], 'acceptedAnswer' => array( '@type' => 'Answer', 'text' => $qa[1] ) );
	}
	echo '<script type="application/ld+json">' . wp_json_encode( array( '@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => $items ), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . "</script>\n";
}

/* ---------------------------------------------------------------------
 * Sitemaps and robots
 * ------------------------------------------------------------------- */

add_filter(
	'wp_sitemaps_post_types',
	function ( $types ) {
		unset( $types['tl_part'], $types['e-landing-page'], $types['elementor_library'] );
		return $types;
	}
);
add_filter(
	'wp_sitemaps_add_provider',
	function ( $provider, $name ) {
		return 'users' === $name ? false : $provider;
	},
	10,
	2
);
add_filter(
	'wp_sitemaps_posts_query_args',
	function ( $args ) {
		$args['meta_query'] = array( array( 'key' => '_tl_noindex', 'compare' => 'NOT EXISTS' ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
		return $args;
	}
);
add_filter(
	'robots_txt',
	function ( $output, $public ) {
		if ( $public ) {
			$output .= "Disallow: /?s=\nDisallow: /search/\nSitemap: " . home_url( '/wp-sitemap.xml' ) . "\n";
		}
		return $output;
	},
	10,
	2
);

/**
 * Author archives would only duplicate content: send them to the news page.
 */
add_action(
	'template_redirect',
	function () {
		if ( is_author() ) {
			wp_safe_redirect( get_option( 'page_for_posts' ) ? get_permalink( get_option( 'page_for_posts' ) ) : home_url( '/' ), 301 );
			exit;
		}
	}
);

/**
 * Attachment pages are thin duplicates of the file itself: send visitors to the file.
 */
add_action(
	'template_redirect',
	function () {
		if ( is_attachment() ) {
			$url = wp_get_attachment_url( get_queried_object_id() );
			wp_safe_redirect( $url ? $url : home_url( '/' ), 301 );
			exit;
		}
	}
);

/**
 * Browser tab icon: the Site Icon when one is set (Customizer → Site Identity),
 * otherwise the department logo.
 */
add_action(
	'wp_head',
	function () {
		if ( has_site_icon() ) {
			return;
		}
		$logo = tl_logo_id();
		if ( $logo ) {
			$src = wp_get_attachment_image_url( $logo, 'thumbnail' );
			echo '<link rel="icon" href="' . esc_url( $src ) . '">' . "\n" . '<link rel="apple-touch-icon" href="' . esc_url( $src ) . '">' . "\n";
		}
	},
	3
);

/**
 * Reminder for administrators while the site is hidden from search engines, with the
 * steps to take on launch day.
 */
add_action(
	'admin_notices',
	function () {
		if ( get_option( 'blog_public' ) || ! current_user_can( 'manage_options' ) ) {
			return;
		}
		$screen = get_current_screen();
		if ( ! $screen || ! in_array( $screen->id, array( 'dashboard', 'options-reading', 'appearance_page_tl-profile' ), true ) ) {
			return;
		}
		echo '<div class="notice notice-warning"><p><strong>' . esc_html__( 'Search engines are blocked while the site is in preview.', 'tasued-lis' ) . '</strong> ' . esc_html__( 'On launch day:', 'tasued-lis' ) . '</p><ol style="margin-left:2em">';
		foreach (
			array(
				__( 'Settings → General: set the Site Title to the final name (it appears in browser tabs and email subjects).', 'tasued-lis' ),
				__( 'Settings → Reading: untick "Discourage search engines from indexing this site". This also switches on the sitemap at /wp-sitemap.xml.', 'tasued-lis' ),
				__( 'Appearance → Department Profile → Search & display: paste the Google Search Console and Bing verification codes.', 'tasued-lis' ),
				__( 'In Google Search Console and Bing Webmaster Tools, submit the sitemap address /wp-sitemap.xml.', 'tasued-lis' ),
			) as $step
		) {
			echo '<li>' . esc_html( $step ) . '</li>';
		}
		echo '</ol></div>';
	}
);
