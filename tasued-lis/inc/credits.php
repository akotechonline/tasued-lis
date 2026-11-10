<?php
/**
 * Credits: the website builder's credit in the footer and a Credits page, with the
 * lead developer first and acknowledgements below (editable in the page editor).
 *
 * @package TASUED_LIS
 */

defined( 'ABSPATH' ) || exit;

function tl_credit_builder() {
	return array(
		'name'      => 'Rasheed Adigun',
		'full_name' => 'Rasheed Akorede Adigun',
		'cite_name' => 'Adigun, A. R.',
		'role'      => __( 'Website design and development', 'tasued-lis' ),
		'titles'    => __( 'Librarian · Software Developer · UX Strategist · UI Designer', 'tasued-lis' ),
		'url'       => 'https://rasheedadigun.com/',
		'email'     => 'rasheedadig@gmail.com',
		'year'      => '2026',
		'links'     => array(
			'ORCID'          => 'https://orcid.org/0009-0007-3928-4660',
			'LinkedIn'       => 'https://www.linkedin.com/in/rasheedadigun',
			'Google Scholar' => 'https://scholar.google.com/citations?user=gR0Gu80AAAAJ',
			'GitHub'         => 'https://github.com/akotechonline',
			'Behance'        => 'https://www.behance.net/akotechonline',
		),
	);
}

function tl_credits_url() {
	$page = get_page_by_path( 'credits' );
	return $page && 'publish' === $page->post_status ? get_permalink( $page ) : tl_credit_builder()['url'];
}

/**
 * What was built, in plain words. Grouped for the Credits page.
 */
function tl_credit_work() {
	return array(
		__( 'Research and strategy', 'tasued-lis' ) => array(
			__( 'Audience research and information architecture for prospective students, current students, postgraduates, alumni, staff, partners and the public.', 'tasued-lis' ),
			__( 'Site structure, navigation and page plans for 54 pages, from Admissions and Programmes to Research, People, Students and Alumni.', 'tasued-lis' ),
			__( 'Content gathering: lecturer profiles researched and written from Google Scholar, ORCID, OpenAlex and Crossref records, with education, publications and research areas.', 'tasued-lis' ),
		),
		__( 'Design', 'tasued-lis' ) => array(
			__( 'The visual identity of the website: a plain, institutional look, typography, colour, page layouts and responsive designs for phones, tablets and computers.', 'tasued-lis' ),
			__( 'Branded login page and branded emails, so every message the website sends carries the department’s identity.', 'tasued-lis' ),
		),
		__( 'Development', 'tasued-lis' ) => array(
			__( 'A custom WordPress theme written from scratch for the department (more than 14,000 lines of code), with 38 custom Elementor building blocks so staff can edit pages without coding.', 'tasued-lis' ),
			__( 'Fourteen kinds of content with their own forms and pages: staff profiles, student and postgraduate research, publications, projects, events, achievements, best graduating students, executive councils, alumni stories, courses, FAQs, history milestones, opportunities and digital collections.', 'tasued-lis' ),
			__( 'An institutional research repository with search, filters, citations (APA, RIS, BibTeX), access levels, embargoes and download counts.', 'tasued-lis' ),
			__( 'Online payments with Paystack for paid research copies, project content and donations, with private download links.', 'tasued-lis' ),
			__( 'Website forms (contact, news submission, mentoring, alumni registration), a Form Inbox and a Records centre with spreadsheet export and personal-data tools for the Nigeria Data Protection Act 2023.', 'tasued-lis' ),
			__( 'A research submission system: anyone can submit their work, the department approves or declines it from the dashboard, and both sides are notified by email.', 'tasued-lis' ),
			__( 'Search engine optimisation: titles, descriptions, social sharing cards, structured data for Google and a sitemap on every page.', 'tasued-lis' ),
			__( 'Security: login lockout, hidden usernames, server protection rules and security headers, plus protection against AI scraping and website copying.', 'tasued-lis' ),
			__( 'Backup & Move, a one-click backup and restore tool for moving the website to its permanent home.', 'tasued-lis' ),
		),
		__( 'Documentation and handover', 'tasued-lis' ) => array(
			__( 'An illustrated administrator manual of more than 60 pages, with annotated screenshots showing how to add and edit every part of the website.', 'tasued-lis' ),
		),
		__( 'Career resources for students and alumni', 'tasued-lis' ) => array(
			__( 'Fifteen free Word templates: six CV and résumé designs, six cover letters (academic and public libraries, faculty posts, tech and data, archives and records, internship and SIWES requests) and three portfolio documents.', 'tasued-lis' ),
			__( 'Four detailed career guides: building a focused CV, writing a tailored cover letter, preparing for interviews and strengthening a professional profile.', 'tasued-lis' ),
			__( 'Two detailed SIWES guides (writing the SIWES report and filling the logbook) and a SIWES report template.', 'tasued-lis' ),
		),
		__( 'Brand kit', 'tasued-lis' ) => array(
			__( 'Horizontal and stacked logo versions (colour and white, SVG and PNG) built around the department seal, and the downloadable logo pack.', 'tasued-lis' ),
			__( 'Branded templates: individual and group assignments, a research project, letterhead, certificate, presentation slides, project defence slides, an A1 research poster and video-call backgrounds.', 'tasued-lis' ),
		),
	);
}

/**
 * Suggested reference for this work (APA 7th).
 */
function tl_credit_citation() {
	$b = tl_credit_builder();
	/* translators: 1: author 2: year 3: department 4: university 5: url */
	return sprintf( __( '%1$s (%2$s). Website of the %3$s, %4$s [Website design and development]. %5$s', 'tasued-lis' ), $b['cite_name'], $b['year'], tl_opt( 'department' ), tl_opt( 'university' ), tl_credits_url() );
}

/* [tl_credit_lead]: everything about the builder on the Credits page. */
add_shortcode(
	'tl_credit_lead',
	function () {
		$b     = tl_credit_builder();
		$photo = (int) get_option( 'tl_credit_photo' );
		$img   = $photo ? wp_get_attachment_image( $photo, 'medium_large', false, array( 'class' => 'tl-credit-lead__photo', 'alt' => $b['full_name'] ) ) : '';
		$email = antispambot( $b['email'] );
		$links = '';
		foreach ( $b['links'] as $label => $url ) {
			$links .= '<li><a href="' . esc_url( $url ) . '" target="_blank" rel="noopener me">' . esc_html( $label ) . '</a></li>';
		}

		$out  = '<section class="tl-credit-lead" aria-labelledby="tl-credit-name">';
		$out .= $img ? '<div class="tl-credit-lead__media">' . $img . '</div>' : '';
		$out .= '<div class="tl-credit-lead__body"><p class="tl-eyebrow">' . esc_html__( 'Designed and built by', 'tasued-lis' ) . '</p>';
		$out .= '<h2 class="tl-credit-lead__name" id="tl-credit-name">' . esc_html( $b['full_name'] ) . '</h2>';
		$out .= '<p class="tl-credit-lead__role">' . esc_html( $b['titles'] ) . '</p>';
		$out .= '<p class="tl-credit-lead__probono">' . tl_icon( 'check-circle', 16 ) . esc_html__( 'Built pro bono: no fee was charged for this website.', 'tasued-lis' ) . '</p>';
		$out .= '<ul class="tl-credit-lead__contact"><li>' . tl_icon( 'mail', 16 ) . '<a href="mailto:' . esc_attr( $email ) . '">' . esc_html( $email ) . '</a></li><li>' . tl_icon( 'link', 16 ) . '<a href="' . esc_url( $b['url'] ) . '" target="_blank" rel="noopener me">rasheedadigun.com</a></li></ul>';
		$out .= '<ul class="tl-credit-lead__links">' . $links . '</ul>';
		$out .= '<p class="tl-actions">' . tl_btn( $b['url'], __( 'Visit rasheedadigun.com', 'tasued-lis' ), 'primary', 'arrow-right', true ) . tl_btn( 'mailto:' . $b['email'], __( 'Email Rasheed', 'tasued-lis' ), 'ghost', 'mail' ) . '</p>';
		$out .= '</div></section>';

		$out .= '<h2>' . esc_html__( 'The story behind this website', 'tasued-lis' ) . '</h2>';
		foreach (
			array(
				__( 'This website was designed and built by Rasheed Akorede Adigun, a graduate of this department. Rasheed earned a BSc in Library and Information Science from Tai Solarin University of Education in 2019 with Second Class Upper Division.', 'tasued-lis' ),
				__( 'In 2021 Rasheed gave the keynote at the department’s Grand Symposium, “The Information Professional: Examining the Market Requirements in the Artificial Intelligence Era”, and in 2022 published, with Prof. A. O. Simisaye and colleagues, a peer-reviewed study of undergraduates’ use of online forums in a Nigerian university of education.', 'tasued-lis' ),
				__( 'Alongside librarianship, Rasheed built a career in technology: as a UI/UX designer for Serveased Technology, Ontario (2020–2022), running user research, personas, user flows, wireframes and prototypes; and as a software developer (web application builder) at AKOTECH Dynamics, Lagos (2022–2025), building and maintaining websites and web applications in WordPress, PHP, JavaScript, React, TypeScript, Python and MySQL. Rasheed also served as a school librarian during the National Youth Service.', 'tasued-lis' ),
				__( 'Today Rasheed is an MSLIS candidate at the University of Illinois, United States (expected May 2027), a Pre-Professional Graduate Assistant at the Grainger Engineering Library working on reference, information literacy instruction and digital accessibility, and a recipient of the 2026 HSLI Jira Scholarship.', 'tasued-lis' ),
				__( 'This website brings those strands together: a librarian’s understanding of how students, researchers and the public look for information; a UX strategist’s research into what each audience needs; a designer’s eye for a clear, accessible interface; and a developer’s skill to build it, secure it and hand it over with full documentation. Rasheed built it pro bono, as a contribution to the department where that journey began. No fee was charged to the department or the university for the research, design, development, content set-up or documentation.', 'tasued-lis' ),
			) as $para
		) {
			$out .= '<p>' . esc_html( $para ) . '</p>';
		}

		$out .= '<h2>' . esc_html__( 'What Rasheed built', 'tasued-lis' ) . '</h2>';
		foreach ( tl_credit_work() as $group => $items ) {
			$out .= '<h3>' . esc_html( $group ) . '</h3><ul>';
			foreach ( $items as $item ) {
				$out .= '<li>' . esc_html( $item ) . '</li>';
			}
			$out .= '</ul>';
		}

		$cite = tl_credit_citation();
		$out .= '<h2>' . esc_html__( 'How to reference this work', 'tasued-lis' ) . '</h2>';
		$out .= '<div class="tl-credit-cite"><p>' . esc_html( $cite ) . '</p><div class="tl-actions"><button type="button" class="tl-btn tl-btn--ghost tl-btn--sm" data-copy="' . esc_attr( $cite ) . '">' . tl_icon( 'link', 15 ) . esc_html__( 'Copy reference', 'tasued-lis' ) . '</button></div></div>';
		/* translators: %s: email */
		$out .= '<p class="tl-credit-note">' . esc_html( sprintf( __( 'For confirmation of this work, contact the Department of Library and Information Science or Rasheed Adigun at %s.', 'tasued-lis' ), $email ) ) . '</p>';
		return $out;
	}
);

/**
 * Technologies used to build and run the website, grouped. Versions are read live where
 * possible so the list stays accurate after updates.
 */
function tl_credit_stack() {
	global $wpdb, $wp_version;
	$db  = method_exists( $wpdb, 'db_server_info' ) ? (string) $wpdb->db_server_info() : '';
	$db  = preg_match( '/(\d+\.\d+)[^-]*-MariaDB/i', $db, $m ) ? 'MariaDB ' . $m[1] : 'MySQL / MariaDB';
	$php = 'PHP ' . implode( '.', array_slice( explode( '.', PHP_VERSION ), 0, 2 ) );
	$wp  = 'WordPress ' . implode( '.', array_slice( explode( '.', $wp_version ), 0, 2 ) );
	$el  = defined( 'ELEMENTOR_VERSION' ) ? 'Elementor ' . implode( '.', array_slice( explode( '.', ELEMENTOR_VERSION ), 0, 2 ) ) : 'Elementor';
	return array(
		__( 'Programming languages', 'tasued-lis' ) => array(
			array( $php, __( 'server-side code for the custom theme and all its features', 'tasued-lis' ) ),
			array( 'JavaScript', __( 'modern vanilla JavaScript (no front-end framework) for menus, filters, search, scroll effects and copy buttons', 'tasued-lis' ) ),
			array( 'HTML5', __( 'semantic, accessible page markup', 'tasued-lis' ) ),
			array( 'CSS3', __( 'custom properties, CSS Grid and Flexbox for the responsive design', 'tasued-lis' ) ),
			array( 'SQL', __( 'database queries, backup and restore', 'tasued-lis' ) ),
		),
		__( 'Platform and frameworks', 'tasued-lis' ) => array(
			array( $wp, __( 'content management system and application framework: Theme and Plugin APIs, Settings API, REST API, custom post types and taxonomies, block editor (Gutenberg), privacy tools', 'tasued-lis' ) ),
			array( $el, __( 'visual page builder, extended with 38 custom widgets through the Elementor Widget API', 'tasued-lis' ) ),
			array( 'jQuery', __( 'admin screens only (media pickers and field tools)', 'tasued-lis' ) ),
		),
		__( 'Database and server', 'tasued-lis' ) => array(
			array( $db, __( 'database', 'tasued-lis' ) ),
			array( 'LiteSpeed / Apache', __( 'web server, with .htaccess and mod_rewrite security rules', 'tasued-lis' ) ),
			array( 'PHP ZipArchive and mysqli', __( 'one-file website backups and restores (Backup & Move)', 'tasued-lis' ) ),
		),
		__( 'Integrations and services', 'tasued-lis' ) => array(
			array( 'Paystack API', __( 'online payments: transaction set-up, verification and signed (HMAC-SHA512) webhooks', 'tasued-lis' ) ),
			array( 'Google Fonts', __( 'DM Sans and Merriweather typefaces', 'tasued-lis' ) ),
			array( 'Lucide', __( 'open-source icon set, built in as inline SVG', 'tasued-lis' ) ),
			array( 'Google Maps embed', __( 'location map on the Contact page', 'tasued-lis' ) ),
		),
		__( 'Web standards', 'tasued-lis' ) => array(
			array( 'Schema.org JSON-LD', __( 'structured data for Google: department, people, events, theses, publications, news, FAQs and breadcrumbs', 'tasued-lis' ) ),
			array( 'Open Graph and Twitter Cards', __( 'link previews on WhatsApp, Facebook, X and LinkedIn', 'tasued-lis' ) ),
			array( 'XML Sitemaps and robots rules', __( 'search engine indexing', 'tasued-lis' ) ),
			array( 'WAI-ARIA', __( 'accessible menus, tabs and dialogs for screen-reader users', 'tasued-lis' ) ),
			array( 'APA, RIS and BibTeX', __( 'citation formats for research outputs', 'tasued-lis' ) ),
			array( 'CSV', __( 'spreadsheet export of records', 'tasued-lis' ) ),
			array( 'PDF', __( 'a built-in PDF writer (no external library)', 'tasued-lis' ) ),
			array( 'HTTP security headers and TDMRep', __( 'Content-Security-Policy, Referrer-Policy, Permissions-Policy, HSTS, noai and the text-and-data-mining reservation', 'tasued-lis' ) ),
		),
		__( 'Design and build tools', 'tasued-lis' ) => array(
			array( 'React, TypeScript, Vite and Tailwind CSS (Lovable)', __( 'the early interactive design prototype', 'tasued-lis' ) ),
			array( 'WP-CLI and SSH', __( 'deployment, content import and server administration', 'tasued-lis' ) ),
			array( 'Python, Playwright and headless Chrome', __( 'automated quality checks, annotated screenshots and the PDF manual', 'tasued-lis' ) ),
		),
	);
}

/* [tl_credit_stack]: the grouped technology list on the Credits page. */
add_shortcode(
	'tl_credit_stack',
	function () {
		$out = '<div class="tl-credit-stack">';
		foreach ( tl_credit_stack() as $group => $items ) {
			$out .= '<div class="tl-credit-stack__group"><h3>' . esc_html( $group ) . '</h3><ul>';
			foreach ( $items as $i ) {
				$out .= '<li><strong>' . esc_html( $i[0] ) . '</strong>: ' . esc_html( $i[1] ) . '</li>';
			}
			$out .= '</ul></div>';
		}
		return $out . '</div>';
	}
);

/* Structured data, so search engines connect this website with its builder. */
add_action(
	'wp_head',
	function () {
		if ( ! is_page( 'credits' ) ) {
			return;
		}
		$b     = tl_credit_builder();
		$photo = (int) get_option( 'tl_credit_photo' );
		$data  = array(
			'@context' => 'https://schema.org',
			'@type'    => 'WebSite',
			'url'      => home_url( '/' ),
			'name'     => tl_opt( 'department' ) . ', ' . tl_opt( 'university' ),
			'creator'  => array_filter(
				array(
					'@type'       => 'Person',
					'name'        => $b['full_name'],
					'alternateName' => $b['name'],
					'url'         => $b['url'],
					'email'       => 'mailto:' . $b['email'],
					'image'       => $photo ? wp_get_attachment_image_url( $photo, 'medium_large' ) : null,
					'jobTitle'    => $b['titles'],
					'alumniOf'    => array( '@type' => 'CollegeOrUniversity', 'name' => 'Tai Solarin University of Education' ),
					'sameAs'      => array_values( $b['links'] ),
				)
			),
			'dateCreated' => $b['year'],
		);
		echo '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . "</script>\n";
	},
	31
);

/* Footer: "Website built by Rasheed Adigun", linking to the Credits page. */
function tl_footer_credit() {
	$b = tl_credit_builder();
	return '<p class="tl-footer__credit">' . esc_html__( 'Website built by', 'tasued-lis' ) . ' <a href="' . esc_url( tl_credits_url() ) . '">' . esc_html( $b['name'] ) . '</a></p>';
}

/**
 * Creates the Credits page once. After that it is an ordinary page: add or change the
 * acknowledgements in Pages → Credits.
 */
function tl_create_credits_page() {
	if ( get_option( 'tl_credits_page' ) || get_page_by_path( 'credits' ) ) {
		update_option( 'tl_credits_page', 1, false );
		return;
	}
	$dept    = tl_opt( 'department' );
	$content = "<!-- wp:shortcode -->\n[tl_credit_lead]\n<!-- /wp:shortcode -->\n\n"
		. "<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">" . esc_html__( 'Acknowledgements', 'tasued-lis' ) . "</h2>\n<!-- /wp:heading -->\n\n"
		. "<!-- wp:paragraph -->\n<p>" . esc_html__( 'With thanks to:', 'tasued-lis' ) . "</p>\n<!-- /wp:paragraph -->\n\n"
		. "<!-- wp:list -->\n<ul class=\"wp-block-list\">"
		. "<!-- wp:list-item -->\n<li>" . esc_html( sprintf( /* translators: %s: department */ __( 'The Head of Department, lecturers and staff of the %s, for the department’s information, profiles and guidance.', 'tasued-lis' ), $dept ) ) . "</li>\n<!-- /wp:list-item -->\n"
		. "<!-- wp:list-item -->\n<li>" . esc_html__( 'Students and alumni who shared their stories, achievements and photographs.', 'tasued-lis' ) . "</li>\n<!-- /wp:list-item -->"
		. "</ul>\n<!-- /wp:list -->\n\n"
		. "<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">" . esc_html__( 'Built with', 'tasued-lis' ) . "</h2>\n<!-- /wp:heading -->\n\n"
		. "<!-- wp:shortcode -->\n[tl_credit_stack]\n<!-- /wp:shortcode -->";
	$id = wp_insert_post(
		array(
			'post_type'    => 'page',
			'post_status'  => 'publish',
			'post_title'   => __( 'Credits', 'tasued-lis' ),
			'post_name'    => 'credits',
			'post_excerpt' => __( 'The people behind this website.', 'tasued-lis' ),
			'post_content' => $content,
		)
	);
	if ( $id && ! is_wp_error( $id ) ) {
		update_option( 'tl_credits_page', 1, false );
	}
}
add_action(
	'admin_init',
	function () {
		if ( current_user_can( 'edit_pages' ) ) {
			tl_create_credits_page();
		}
	}
);
