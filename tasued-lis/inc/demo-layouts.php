<?php
/**
 * Elementor layouts for the programme pages (modelled on leading iSchool programme pages:
 * facts at a glance, pathways, curriculum, practice, careers, admission, fees and funding,
 * named contact, FAQs) and for the alumni, careers, leadership, partners, theses and
 * postgraduate pages. Loaded only while importing.
 *
 * @package TASUED_LIS
 */

defined( 'ABSPATH' ) || exit;

/** Adds an anchor (for jump links) to a section. */
function tl_at( $el, $anchor ) {
	$el['elements'][0]['settings']['tl_anchor'] = $anchor;
	return $el;
}

function tl_card_row( $icon, $title, $text, $link = '', $link_text = '', $points = '' ) {
	if ( is_array( $link ) ) {
		$url = $link;
	} elseif ( is_string( $link ) && 0 === strpos( $link, 'http' ) ) {
		$url = array( 'url' => $link, 'is_external' => '', 'nofollow' => '' );
	} elseif ( is_string( $link ) && '' !== $link ) {
		$url = tl_lnk( $link );
	} else {
		$url = array( 'url' => '' );
	}
	return array( 'icon' => $icon, 'title' => $title, 'text' => $text, 'link' => $url, 'link_text' => $url['url'] ? $link_text : '', 'points' => $points );
}

/** Research area page address ('' when the area does not exist). */
function tl_area_url( $slug ) {
	$t = get_term_by( 'slug', $slug, 'tl_area' );
	return $t ? get_term_link( $t ) : '';
}

function tl_jump( $items ) {
	$rows = array();
	foreach ( $items as $anchor => $label ) {
		$rows[] = array( 'label' => $label, 'anchor' => $anchor );
	}
	return tl_el( 'tl-jump-links', array( 'items' => tl_rows( $rows ) ) );
}

function tl_contact_person( $title, $name = '', $role = '' ) {
	// The Head of Department (Department Profile) until programme coordinators are named.
	return tl_el( 'tl-person-card', array( 'title' => $title, 'who' => 'hod', 'tl_width' => 'medium', 'tl_pt' => 'm', 'tl_pb' => 'm' ) );
}

function tl_extra_layouts() {
	$apply = tl_ext( tl_opt( 'admissions_url' ) );
	$pgs   = tl_ext( tl_opt( 'pg_school_url' ) );
	$cta   = function ( $title, $text, $b1, $l1, $b2 = '', $l2 = '', $tone = 'brand', $eyebrow = '' ) {
		return tl_el( 'tl-cta', array( 'tone' => $tone, 'eyebrow' => '', 'title' => $title, 'text' => $text, 'btn1_text' => $b1, 'btn1_link' => $l1, 'btn2_text' => $b2, 'btn2_link' => $l2 ? $l2 : tl_lnk( 'contact' ) ) );
	};
	$official = function ( $what, $link ) {
		return tl_el( 'tl-notice', array( 'tone' => 'gold', 'icon' => 'info', 'title' => 'Always check the official requirements', 'text' => $what . ' are set by the university each year and can change. The official page is the final authority. Last reviewed ' . wp_date( 'F Y' ) . '.', 'link_text' => 'Official information', 'link_url' => $link, 'tl_width' => 'medium', 'tl_pt' => 's', 'tl_pb' => 'm' ) );
	};
	$pathways = array(
		tl_card_row( 'library', 'Libraries and information services', 'Collections, reference and user services in academic, public, school and special libraries.', tl_area_url( 'school-and-public-librarianship' ), 'Explore the area' ),
		tl_card_row( 'archive', 'Archives and records management', 'Keeping the evidence of organisations and communities organised, safe and accessible.', tl_area_url( 'archives-and-records-management' ), 'Explore the area' ),
		tl_card_row( 'monitor', 'Digital libraries and preservation', 'Digitisation, repositories and keeping digital information usable for decades.', tl_area_url( 'digital-libraries' ), 'Explore the area' ),
		tl_card_row( 'search-check', 'Information retrieval and metadata', 'How search systems, catalogues and metadata help people find what they need.', tl_area_url( 'information-retrieval' ), 'Explore the area' ),
		tl_card_row( 'network', 'Knowledge and information management', 'Helping businesses, government and NGOs manage information as an asset.', tl_area_url( 'knowledge-management' ), 'Explore the area' ),
		tl_card_row( 'book', 'Information literacy and school librarianship', 'Teaching people to find and judge information, from primary school to university.', tl_area_url( 'information-literacy' ), 'Explore the area' ),
	);

	return array(

		/* ------------------------------------------------------------- BLIS */
		'undergraduate'          => array(
			tl_ph( '', 'Bachelor of Library and Information Science (BLIS)', 'A professional first degree in how information is created, organised, preserved and used, for careers in libraries, archives, records, technology, education and government.', array( 'image' => tl_img( 'tasued-lis-hero.jpg' ), 'btn1_text' => 'How to apply', 'btn1_link' => tl_lnk( 'how-to-apply' ), 'btn2_text' => 'Ask a question', 'btn2_link' => tl_lnk( 'contact' ) ) ),
			tl_el(
				'tl-glance',
				array(
					'items' => tl_rows(
						array(
							array( 'icon' => 'award', 'label' => 'Award', 'value' => 'Bachelor of Library and Information Science (BLIS)' ),
							array( 'icon' => 'clock', 'label' => 'Duration', 'value' => '4 years (UTME) · 3 years (Direct Entry)' ),
							array( 'icon' => 'school', 'label' => 'Mode', 'value' => 'Full time, on campus at Ijagun' ),
							array( 'icon' => 'landmark', 'label' => 'College', 'value' => '{faculty}' ),
							array( 'icon' => 'briefcase', 'label' => 'Work placement', 'value' => 'Six-month SIWES in 300 level' ),
							array( 'icon' => 'graduation', 'label' => 'Professional route', 'value' => 'Eligible to seek LRCN registration' ),
						)
					),
				)
			),
			tl_jump( array( 'overview' => 'Overview', 'pathways' => 'Areas you can focus on', 'curriculum' => 'Curriculum', 'practice' => 'SIWES and project', 'careers' => 'Careers', 'admission' => 'Admission', 'fees' => 'Fees and scholarships', 'faqs' => 'FAQs' ) ),
			tl_at( tl_el( 'tl-text-media', array( 'eyebrow' => '', 'title' => 'About the BLIS programme', 'text' => '<p>Information is behind every decision a school, hospital, bank, court or company makes. The BLIS programme teaches you to organise it, protect it, find it and help people use it well, with practical training in our digital library laboratory and a six-month work placement.</p><p>You will graduate ready for professional work, for the LRCN registration process, or for postgraduate study.</p>', 'points' => "Organise and describe information using international standards\nDesign and run services that help people find trustworthy information\nManage records, archives and digital collections across their life cycle\nUse library systems, databases and digital tools with confidence", 'image' => tl_img( 'lis-digital-lab.jpg' ) ) ), 'overview' ),
			tl_at( tl_el( 'tl-cards', array( 'eyebrow' => '', 'title' => 'Areas you can focus on', 'intro' => 'Electives and your final-year project let you lean towards the area that excites you most.', 'style' => 'icon', 'items' => tl_rows( $pathways ) ) ), 'pathways' ),
			tl_at(
				tl_el(
					'tl-cards',
					array(
						'eyebrow' => '',
						'title'   => 'Programme structure',
						'intro'   => 'Core LIS courses run through every level alongside education courses, university-wide courses and electives.',
						'style'   => 'number',
						'cols'    => '4',
						'tl_bg'   => 'surface',
						'tl_pb'   => 'm',
						'items'   => tl_rows(
							array(
								tl_card_row( '', '100 Level: foundations', 'Foundation of LIS, information users, reference sources and services, bibliography, history of libraries and information technologies.' ),
								tl_card_row( '', '200 Level: organising information', 'Organisation of knowledge, knowledge management, database management, digital libraries, indigenous knowledge and information retrieval.' ),
								tl_card_row( '', '300 Level: practice', 'Research methods, archives and records, indexing and metadata, information literacy, library automation and SIWES (LIS 329).' ),
								tl_card_row( '', '400 Level: specialise', 'Library administration, internet resources, information ethics, entrepreneurship, types of libraries and your project (LIS 429).' ),
							)
						),
					)
				),
				'curriculum'
			),
			tl_el( 'tl-courses', array( 'eyebrow' => '', 'title' => 'Courses by level', 'levels' => array( '100-level', '200-level', '300-level', '400-level' ), 'tl_bg' => 'surface', 'tl_pt' => 's' ) ),
			tl_at(
				tl_el(
					'tl-cards',
					array(
						'eyebrow' => '',
						'title'   => 'SIWES, laboratory work and the final-year project',
						'style'   => 'image',
						'cols'    => '3',
						'items'   => tl_rows(
							array(
								array( 'image' => tl_img( 'records-data-stewardship.jpg' ), 'tag' => '300 Level', 'title' => 'SIWES placement', 'text' => 'Six months in a library, archive, records unit or information centre, supervised by the workplace and a lecturer.', 'link' => tl_lnk( 'siwes' ), 'link_text' => 'How SIWES works' ),
								array( 'image' => tl_img( 'research-showcase.jpg' ), 'tag' => '400 Level', 'title' => 'Final-year research project', 'text' => 'Your own supervised study on a real information problem, published in the Research Showcase.', 'link' => tl_lnk( 'research-showcase' ), 'link_text' => 'See student projects' ),
								array( 'image' => tl_img( 'lis-digital-lab.jpg' ), 'tag' => 'Every level', 'title' => 'Laboratory practicals', 'text' => 'Cataloguing, databases, digitisation and digital library software in our ICT laboratory.', 'link' => tl_lnk( 'facilities' ), 'link_text' => 'Our facilities' ),
							)
						),
					)
				),
				'practice'
			),
			tl_at(
				tl_el(
					'tl-cards',
					array(
						'eyebrow'   => 'Careers',
						'title'     => 'Career paths',
						'intro'     => 'No degree guarantees a job, but these are roles our graduates go into.',
						'style'     => 'line',
						'cols'      => '3',
						'tl_bg'     => 'tint',
						'link_text' => 'What can I do with an LIS degree?',
						'link_url'  => tl_lnk( 'careers' ),
						'items'     => tl_rows(
							array(
								tl_card_row( '', 'Librarian', 'Academic, public, school and special libraries.' ),
								tl_card_row( '', 'Records officer or manager', 'Banks, courts, ministries, oil and gas, hospitals.' ),
								tl_card_row( '', 'Archivist', 'National and state archives, universities, companies.' ),
								tl_card_row( '', 'Information officer', 'Government agencies, NGOs and international organisations.' ),
								tl_card_row( '', 'Metadata and digital content specialist', 'Publishers, media houses and technology companies.' ),
								tl_card_row( '', 'School library media specialist', 'Primary and secondary schools.' ),
							)
						),
					)
				),
				'careers'
			),
			tl_el( 'tl-alumni', array( 'count' => 3, 'title' => 'Alumni stories' ) ),
			tl_at(
				tl_el(
					'tl-cards',
					array(
						'eyebrow' => '',
						'title'   => 'Admission requirements',
						'cols'    => '2',
						'tl_bg'   => 'surface',
						'items'   => tl_rows(
							array(
								tl_card_row( 'school', 'UTME', 'For school leavers applying through JAMB.', '', '', tl_official_admission()['utme'] ),
								tl_card_row( 'graduation', 'Direct Entry', 'For candidates with A’Level, NCE or a Diploma in Library Studies.', '', '', tl_official_admission()['de'] ),
							)
						),
					)
				),
				'admission'
			),
			tl_el( 'tl-steps', array( 'eyebrow' => '', 'title' => 'How to apply', 'items' => tl_rows( array( array( 'title' => 'Register for UTME', 'text' => 'Choose TASUED and Library and Information Science on JAMB.' ), array( 'title' => 'Sit for the UTME', 'text' => 'Meet the cut-off mark for the year.' ), array( 'title' => 'Post-UTME screening', 'text' => 'Watch the university portal for dates and upload documents.' ), array( 'title' => 'Accept on JAMB CAPS', 'text' => 'Check the admission list and accept your offer.' ), array( 'title' => 'Pay and register', 'text' => 'Pay the acceptance fee and complete registration.' ) ) ), 'tl_bg' => 'surface', 'tl_pt' => 's' ) ),
			$official( 'Admission requirements and cut-off marks', $apply ),
			tl_at(
				tl_el(
					'tl-cards',
					array(
						'eyebrow' => '',
						'title'   => 'Fees and scholarships',
						'cols'    => '3',
						'items'   => tl_rows(
							array(
								tl_card_row( 'file-text', 'School fees', 'Fees are set by the university each session and paid through the official portal.', tl_ext( tl_opt( 'university_url' ) ), 'Official fee information' ),
								tl_card_row( 'award', 'Scholarships', 'Government, state, foundation and professional association scholarships are posted as they open.', 'fees-and-scholarships', 'Current scholarships' ),
								tl_card_row( 'trophy', 'Prizes and awards', 'Departmental prizes recognise top students and best graduating students each year.', 'best-graduating-students', 'Best graduating students' ),
							)
						),
					)
				),
				'fees'
			),
			tl_contact_person( 'Programme coordinator', 'Mrs. B. F. Odunuga', 'Undergraduate Coordinator' ),
			tl_at( tl_el( 'tl-faqs', array( 'group' => 'prospective-students-and-parents', 'count' => 8, 'tl_bg' => 'surface', 'link_text' => 'All FAQs', 'link_url' => tl_lnk( 'faqs' ) ) ), 'faqs' ),
			$cta( 'Apply for the BLIS programme', 'Check the official requirements and follow the steps to apply.', 'How to apply', tl_lnk( 'how-to-apply' ), 'Official admissions page', $apply, 'brand', 'Apply' ),
		),

		/* ------------------------------------------------------------- MLIS */
		'masters'                => array(
			tl_ph( '', 'Master of Library and Information Science (MLIS)', 'Advanced study and supervised research for information professionals and future leaders of libraries, archives and information services.', array( 'image' => tl_img( 'postgraduate-research-seminar.jpg' ), 'btn1_text' => 'Apply through the Postgraduate School', 'btn1_link' => $pgs, 'btn2_text' => 'Supervisors', 'btn2_link' => array( 'url' => tl_page_url( 'masters' ) . '#supervisors', 'is_external' => '', 'nofollow' => '' ) ) ),
			tl_el(
				'tl-glance',
				array(
					'items' => tl_rows(
						array(
							array( 'icon' => 'award', 'label' => 'Award', 'value' => 'Master of Library and Information Science (MLIS)' ),
							array( 'icon' => 'clock', 'label' => 'Duration', 'value' => 'Typically 3–4 semesters full time (confirm with the PG School)' ),
							array( 'icon' => 'layers', 'label' => 'Structure', 'value' => 'Coursework, seminar and dissertation' ),
							array( 'icon' => 'graduation', 'label' => 'Entry', 'value' => 'A bachelor’s degree in LIS or a related field' ),
							array( 'icon' => 'landmark', 'label' => 'Administered with', 'value' => 'Postgraduate School, {uni_short}' ),
							array( 'icon' => 'users', 'label' => 'Supervision', 'value' => 'Lecturers in 14 research areas' ),
						)
					),
				)
			),
			tl_jump( array( 'overview' => 'Overview', 'specialisations' => 'Specialisations', 'curriculum' => 'Curriculum', 'careers' => 'Careers', 'supervisors' => 'Supervisors', 'admission' => 'Admission', 'funding' => 'Fees and funding', 'faqs' => 'FAQs' ) ),
			tl_at( tl_el( 'tl-text-media', array( 'eyebrow' => '', 'title' => 'About the MLIS programme', 'text' => '<p>The MLIS deepens your expertise in organising, managing and providing access to information, and trains you to research the problems information services face. It suits practising librarians, archivists and records officers, graduates aiming for senior roles, and anyone planning a PhD.</p><p>You choose electives around your interests and write a dissertation under the supervision of a lecturer working in that area.</p>', 'points' => "Lead and manage libraries and information centres\nDesign digital and data services\nCarry out and use research to improve practice\nPrepare for doctoral study", 'image' => tl_img( 'postgraduate-research-seminar.jpg' ) ) ), 'overview' ),
			tl_at(
				tl_el(
					'tl-cards',
					array(
						'eyebrow' => '',
						'title'   => 'Specialisations',
						'intro'   => 'Specialisations are guides for choosing electives and a dissertation topic, not fixed tracks.',
						'cols'    => '3',
						'items'   => tl_rows(
							array(
								tl_card_row( 'monitor', 'Digital libraries and information systems', 'Repositories, library systems, digitisation and preservation.' ),
								tl_card_row( 'archive', 'Records and archives management', 'Records programmes, retention, archival description and access.' ),
								tl_card_row( 'network', 'Knowledge management', 'Knowledge sharing, organisational learning and information strategy.' ),
								tl_card_row( 'library', 'School and public librarianship', 'Reading, literacy and services for children and communities.' ),
								tl_card_row( 'database', 'Research data and scholarly communication', 'Research support, open access, data management and impact.' ),
								tl_card_row( 'leaf', 'Indigenous knowledge and heritage', 'Ethical documentation of community knowledge and oral history.' ),
							)
						),
					)
				),
				'specialisations'
			),
			tl_at(
				tl_el(
					'tl-cards',
					array(
						'eyebrow' => '',
						'title'   => 'Programme structure',
						'style'   => 'number',
						'cols'    => '4',
						'tl_bg'   => 'surface',
						'tl_pb'   => 'm',
						'items'   => tl_rows(
							array(
								tl_card_row( '', 'Core courses', 'Advanced information organisation, research methods in LIS and information policy, taken early in the programme.' ),
								tl_card_row( '', 'Electives', 'Chosen with your adviser from the specialisations, including scholarly communication and knowledge management.' ),
								tl_card_row( '', 'Research seminar', 'Present your proposal and progress to lecturers and fellow students.' ),
								tl_card_row( '', 'Dissertation', 'An independent, supervised study that is examined and added to the Research Showcase.' ),
							)
						),
					)
				),
				'curriculum'
			),
			tl_el( 'tl-courses', array( 'eyebrow' => '', 'title' => 'MLIS courses', 'levels' => array( 'masters-mlis' ), 'tl_bg' => 'surface', 'tl_pt' => 's' ) ),
			tl_at(
				tl_el(
					'tl-cards',
					array(
						'eyebrow' => '',
						'title'   => 'Career paths',
						'style'   => 'line',
						'cols'    => '3',
						'items'   => tl_rows(
							array(
								tl_card_row( '', 'Head of a library or information centre', 'Universities, colleges, schools, state libraries.' ),
								tl_card_row( '', 'Digital librarian or repository manager', 'Institutional repositories and digital collections.' ),
								tl_card_row( '', 'Records manager', 'Banks, ministries, courts and corporate organisations.' ),
								tl_card_row( '', 'Knowledge or information manager', 'Companies, NGOs and international organisations.' ),
								tl_card_row( '', 'Research support librarian', 'Supporting researchers, data and open access.' ),
								tl_card_row( '', 'Lecturer or researcher', 'With further study, in LIS schools and research institutes.' ),
							)
						),
					)
				),
				'careers'
			),
			tl_el( 'tl-research', array( 'title' => 'Recent master’s dissertations', 'types' => array( "Master's dissertation" ), 'count' => 3, 'tl_bg' => 'tint' ) ),
			tl_at( tl_el( 'tl-people', array( 'eyebrow' => '', 'title' => 'Supervisors', 'intro' => 'Lecturers open to postgraduate supervision. Read their profiles to find a good fit for your topic.', 'supervisors' => 'yes', 'groups' => array(), 'count' => 50, 'link_text' => '' ) ), 'supervisors' ),
			tl_at(
				tl_el(
					'tl-cards',
					array(
						'eyebrow' => '',
						'title'   => 'Admission requirements',
						'cols'    => '2',
						'tl_bg'   => 'surface',
						'items'   => tl_rows(
							array(
								tl_card_row( 'check-circle', 'Admission requirements', 'Confirm the current minimum grade with the Postgraduate School.', '', '', "A bachelor’s degree in LIS or a related field\nUsually at least a Second Class Lower, or as set by the PG School\nFive O’Level credits including English Language and Mathematics" ),
								tl_card_row( 'file-text', 'Documents usually required', 'The official application guidance has the definitive list.', '', '', "Degree certificate and academic transcript\nNYSC discharge or exemption certificate\nReferee reports (usually three)\nStatement of purpose and research interest" ),
							)
						),
					)
				),
				'admission'
			),
			tl_el( 'tl-steps', array( 'eyebrow' => '', 'title' => 'How to apply', 'items' => tl_rows( array( array( 'title' => 'Choose your focus', 'text' => 'Read the specialisations and supervisors on this page.' ), array( 'title' => 'Check requirements', 'text' => 'Confirm entry requirements and dates with the Postgraduate School.' ), array( 'title' => 'Apply online', 'text' => 'Complete the Postgraduate School application and upload documents.' ), array( 'title' => 'Screening', 'text' => 'Attend any screening or interview the school schedules.' ), array( 'title' => 'Accept and register', 'text' => 'Accept your offer, pay fees and register with the department.' ) ) ), 'tl_bg' => 'surface', 'tl_pt' => 's' ) ),
			$official( 'Postgraduate requirements, dates and fees', $pgs ),
			tl_at(
				tl_el(
					'tl-cards',
					array(
						'eyebrow' => '',
						'title'   => 'Fees and funding',
						'cols'    => '3',
						'items'   => tl_rows(
							array(
								tl_card_row( 'file-text', 'Tuition and fees', 'Set and published by the Postgraduate School each session.', $pgs, 'Postgraduate School' ),
								tl_card_row( 'award', 'Scholarships and grants', 'Foundation, government and professional association awards are posted as they open.', 'opportunities', 'Current opportunities' ),
								tl_card_row( 'building', 'Employer sponsorship', 'Many libraries and institutions sponsor staff for postgraduate study. Ask your employer.' ),
							)
						),
					)
				),
				'funding'
			),
			tl_contact_person( 'Programme coordinator', 'Dr. R. I. Ajayi', 'Postgraduate Coordinator' ),
			tl_at( tl_el( 'tl-faqs', array( 'group' => 'postgraduate-study', 'count' => 10, 'tl_bg' => 'surface' ) ), 'faqs' ),
			$cta( 'Apply for the MLIS', 'Applications are made through the Postgraduate School.', 'Apply now', $pgs, 'Contact the department', tl_lnk( 'contact' ), 'brand', 'Apply' ),
		),

		/* ------------------------------------------------------------- PhD */
		'phd'                    => array(
			tl_ph( '', 'PhD in Library and Information Science', 'Original research that advances knowledge in library and information science, with particular relevance to Nigerian and African information environments.', array( 'image' => tl_img( 'postgraduate-defence.jpg' ), 'btn1_text' => 'Apply through the Postgraduate School', 'btn1_link' => $pgs, 'btn2_text' => 'Supervisors', 'btn2_link' => array( 'url' => tl_page_url( 'phd' ) . '#supervisors', 'is_external' => '', 'nofollow' => '' ) ) ),
			tl_el(
				'tl-glance',
				array(
					'items' => tl_rows(
						array(
							array( 'icon' => 'award', 'label' => 'Award', 'value' => 'Doctor of Philosophy (PhD)' ),
							array( 'icon' => 'clock', 'label' => 'Minimum duration', 'value' => 'As set by the PG School (typically six semesters full time)' ),
							array( 'icon' => 'layers', 'label' => 'Structure', 'value' => 'Coursework, proposal, seminars and thesis' ),
							array( 'icon' => 'users', 'label' => 'Supervision', 'value' => 'A main supervisor, with co-supervision where needed' ),
							array( 'icon' => 'graduation', 'label' => 'Entry', 'value' => 'An MLIS (or equivalent) and a research proposal' ),
							array( 'icon' => 'search-check', 'label' => 'Research areas', 'value' => '14 areas, from AI to indigenous knowledge' ),
						)
					),
				)
			),
			tl_jump( array( 'overview' => 'Overview', 'milestones' => 'Milestones', 'research' => 'Research areas', 'supervisors' => 'Supervisors', 'theses' => 'Theses', 'careers' => 'Careers', 'admission' => 'Admission', 'funding' => 'Funding', 'faqs' => 'FAQs' ) ),
			tl_at( tl_el( 'tl-text-media', array( 'eyebrow' => '', 'title' => 'About the PhD programme', 'text' => '<p>The PhD is for researchers who want to make an original contribution to library and information science. You work closely with a supervisor, take advanced coursework in theory and research design, present your work at departmental and faculty seminars, and write a thesis examined by internal and external examiners.</p><p>Our doctoral research focuses on questions that matter here: how Nigerian students use information, how institutions preserve digital records, how communities protect their knowledge, and how AI is changing information work.</p>', 'points' => "Independent doctoral enquiry\nGuidance from experienced supervisors\nOriginal work with scholarly and practical value\nSeminars that build your academic voice", 'image' => tl_img( 'postgraduate-defence.jpg' ), 'side' => 'left' ) ), 'overview' ),
			tl_at( tl_el( 'tl-steps', array( 'eyebrow' => '', 'title' => 'Programme milestones', 'intro' => 'Timings are guidance; the Postgraduate School regulations are the final authority.', 'layout' => 'list', 'tl_width' => 'medium', 'items' => tl_rows( array( array( 'title' => 'Admission and supervisor allocation', 'text' => 'The department assigns a supervisor matched to your research area.' ), array( 'title' => 'Coursework', 'text' => 'Advanced seminar in information science, research design and methods.' ), array( 'title' => 'Proposal defence', 'text' => 'Present and defend your research proposal before the department.' ), array( 'title' => 'Fieldwork and analysis', 'text' => 'Collect and analyse data with ethics approval, reporting progress regularly.' ), array( 'title' => 'Departmental and faculty seminars', 'text' => 'Present your findings for critical feedback before submission.' ), array( 'title' => 'Thesis submission and oral examination', 'text' => 'Submit your thesis and defend it before internal and external examiners.' ) ) ) ) ), 'milestones' ),
			tl_at( tl_el( 'tl-areas', array( 'eyebrow' => '', 'title' => 'Research areas', 'count' => 14, 'tl_bg' => 'surface', 'link_text' => '' ) ), 'research' ),
			tl_at( tl_el( 'tl-people', array( 'eyebrow' => '', 'title' => 'Supervisors', 'intro' => 'Review a lecturer’s profile and publications before writing your concept note.', 'supervisors' => 'yes', 'groups' => array(), 'count' => 50, 'link_text' => '' ) ), 'supervisors' ),
			tl_el( 'tl-people', array( 'title' => 'Current PhD students', 'groups' => array( 'phd-students' ), 'style' => 'compact', 'cols' => '3', 'count' => 30, 'link_text' => '', 'tl_bg' => 'surface' ) ),
			tl_at( tl_el( 'tl-research', array( 'title' => 'PhD theses', 'types' => array( 'PhD thesis' ), 'count' => 6, 'link_text' => 'Browse all research', 'link_url' => tl_lnk( 'research-showcase' ) ) ), 'theses' ),
			tl_at(
				tl_el(
					'tl-cards',
					array(
						'eyebrow' => '',
						'title'   => 'Career paths',
						'style'   => 'line',
						'cols'    => '3',
						'tl_bg'   => 'tint',
						'items'   => tl_rows(
							array(
								tl_card_row( '', 'Lecturer and researcher', 'LIS schools, universities and colleges of education.' ),
								tl_card_row( '', 'University librarian', 'Senior leadership of academic libraries.' ),
								tl_card_row( '', 'Research scientist', 'Research institutes, data and information policy bodies.' ),
								tl_card_row( '', 'Digital scholarship specialist', 'Repositories, digital humanities and research data.' ),
								tl_card_row( '', 'Policy adviser', 'Government agencies and international organisations.' ),
								tl_card_row( '', 'Consultant', 'Records, knowledge management and information systems.' ),
							)
						),
					)
				),
				'careers'
			),
			tl_at(
				tl_el(
					'tl-cards',
					array(
						'eyebrow' => '',
						'title'   => 'Admission requirements',
						'cols'    => '2',
						'items'   => tl_rows(
							array(
								tl_card_row( 'compass', 'Prepare', 'A strong application starts with a clear research idea and a good supervisor fit.', '', '', "Review the research areas and lecturers on this page\nContact a potential supervisor with a short concept note\nPrepare a research proposal (problem, aims, methods, significance)\nConfirm requirements and dates with the Postgraduate School" ),
								tl_card_row( 'file-text', 'Documents usually required', 'Use the official application guidance for the definitive list.', '', '', "First and master’s degree certificates and transcripts\nResearch proposal\nReferee reports from academic referees\nCurriculum vitae and NYSC certificate or exemption" ),
							)
						),
					)
				),
				'admission'
			),
			$official( 'Doctoral requirements, dates and fees', $pgs ),
			tl_at(
				tl_el(
					'tl-cards',
					array(
						'eyebrow' => '',
						'title'   => 'Funding',
						'cols'    => '3',
						'tl_bg'   => 'surface',
						'items'   => tl_rows(
							array(
								tl_card_row( 'file-text', 'Tuition and fees', 'Set and published by the Postgraduate School.', $pgs, 'Postgraduate School' ),
								tl_card_row( 'award', 'Fellowships and grants', 'Research grants, fellowships and conference support are shared on the opportunities board.', 'opportunities', 'Current opportunities' ),
								tl_card_row( 'building', 'Staff development', 'Academic and library staff of public institutions may be eligible for staff development support, including TETFund. Ask your institution.' ),
							)
						),
					)
				),
				'funding'
			),
			tl_contact_person( 'Programme coordinator', 'Dr. R. I. Ajayi', 'Postgraduate Coordinator' ),
			tl_at( tl_el( 'tl-faqs', array( 'group' => 'postgraduate-study', 'count' => 10 ) ), 'faqs' ),
			$cta( 'Apply for the PhD', 'Identify a supervisor, then apply through the Postgraduate School.', 'Apply now', $pgs, 'Contact the department', tl_lnk( 'contact' ), 'brand', 'Apply' ),
		),

		/* ------------------------------------------------------------- Alumni */
		'alumni'                 => array(
			tl_ph( '', 'Alumni and careers', 'Share your story, find mentors and opportunities, and help the next generation of information professionals.', array( 'btn1_text' => 'Join the alumni network', 'btn1_link' => tl_lnk( 'alumni-registration' ), 'image' => tl_img( 'lis-careers-workshop.jpg' ) ) ),
			tl_el(
				'tl-cards',
				array(
					'eyebrow' => '',
					'title'   => 'For alumni',
					'cols'    => '3',
					'items'   => tl_rows(
						array(
							tl_card_row( 'quote', 'Alumni stories', 'Where our graduates are now and what they have achieved.', 'alumni-stories', 'Read the stories' ),
							tl_card_row( 'users', 'Alumni directory and your details', 'Register or update your role, organisation and contact details.', 'alumni-registration', 'Register or update' ),
							tl_card_row( 'heart', 'Mentoring', 'Mentor current students and join reunions, talks and networking events.', 'mentoring', 'Become a mentor' ),
							tl_card_row( 'file-text', 'Career resources', 'CV and cover-letter guidance, interview preparation and professional development.', 'career-resources', 'Get career help' ),
							tl_card_row( 'briefcase', 'Job opportunities', 'Openings across libraries, archives, records and digital information.', 'jobs', 'Browse jobs' ),
							tl_card_row( 'award', 'Give back', 'Ways to give time, expertise or resources to support students and projects.', 'give-back', 'Ways to help' ),
						)
					),
				)
			),
			tl_el( 'tl-alumni', array( 'count' => 3, 'tl_bg' => 'surface', 'link_text' => 'All alumni stories', 'link_url' => tl_lnk( 'alumni-stories' ) ) ),
			tl_el( 'tl-opportunities', array( 'title' => 'Job opportunities', 'types' => array( 'job', 'internship-and-siwes' ), 'count' => 3, 'link_text' => 'All job opportunities', 'link_url' => tl_lnk( 'jobs' ) ) ),
			tl_el( 'tl-graduates', array( 'count' => 4, 'tl_bg' => 'surface' ) ),
			$cta( 'Join the alumni network', 'Register in two minutes and hear about reunions, mentoring and opportunities.', 'Register', tl_lnk( 'alumni-registration' ), 'Become a mentor', tl_lnk( 'mentoring' ) ),
		),
		'alumni-stories'         => array(
			tl_ph( '', 'Alumni stories', 'Where our graduates are now: their journeys, the LIS skills they use every day, and their advice for students.', array( 'btn1_text' => 'Share your story', 'btn1_link' => tl_lnk( 'submit-news' ) ) ),
			tl_el( 'tl-alumni', array( 'eyebrow' => '', 'title' => '', 'count' => 200, 'show_filters' => 'yes', 'link_text' => '' ) ),
			tl_el( 'tl-achievements', array( 'title' => 'Alumni achievements', 'who' => array( 'Alumnus' ), 'count' => 6, 'tl_bg' => 'surface', 'empty_text' => 'Alumni achievements will appear here.' ) ),
			$cta( 'Are you a TASUED LIS graduate?', 'Tell us where you are now. Your story could inspire a student to choose LIS.', 'Share your story', tl_lnk( 'submit-news' ), 'Join the network', tl_lnk( 'alumni-registration' ), 'gold' ),
		),
		'career-resources'       => array(
			tl_ph( '', 'Career resources', 'Practical tools to describe your skills, prepare strong applications and grow a career in the information professions.', array( 'image' => tl_img( 'lis-careers-workshop.jpg' ) ) ),
			tl_el(
				'tl-cards',
				array(
					'eyebrow' => '',
					'title'   => 'Templates and checklists',
					'intro'   => 'Download a template, then tailor it to each vacancy.',
					'cols'    => '3',
					'items'   => tl_rows(
						array(
							tl_card_row( 'file-text', 'CV template for LIS graduates', 'A one-to-two page CV layout with sections for SIWES, projects, systems and skills.', 'contact', 'Request the template' ),
							tl_card_row( 'mail', 'Cover letter template', 'A short structure that links one employer need to clear evidence from your study or work.', 'contact', 'Request the template' ),
							tl_card_row( 'layers', 'Portfolio checklist', 'What to include: cataloguing samples, digitisation work, guides you wrote, your project summary.', 'contact', 'Request the checklist' ),
						)
					),
				)
			),
			tl_el(
				'tl-cards',
				array(
					'eyebrow' => '',
					'title'   => 'Application and interview guides',
					'cols'    => '2',
					'tl_bg'   => 'surface',
					'items'   => tl_rows(
						array(
							tl_card_row( 'file-text', 'Build a focused CV', 'Lead with the experience most relevant to the vacancy. Include SIWES, research, cataloguing, digitisation, records, service and technology projects.', tl_ext( 'https://nationalcareers.service.gov.uk/careers-advice/cv-sections' ), 'CV sections guide' ),
							tl_card_row( 'mail', 'Write a tailored cover letter', 'Connect one employer need to clear evidence from your study or work. Keep it specific, concise and proofread.', tl_ext( 'https://nationalcareers.service.gov.uk/careers-advice/covering-letter' ), 'Cover letter guide' ),
							tl_card_row( 'mic', 'Prepare for interviews', 'Practise short examples using situation, task, action and result. Prepare questions about users, systems, collections and team priorities.', tl_ext( 'https://nationalcareers.service.gov.uk/careers-advice/interview-advice' ), 'Interview advice' ),
							tl_card_row( 'linkedin', 'Strengthen your professional profile', 'Keep LinkedIn current, document useful projects, request references early and join professional communities.', tl_ext( 'https://www.linkedin.com/help/linkedin/answer/a554351' ), 'LinkedIn profile tips' ),
						)
					),
				)
			),
			tl_el(
				'tl-cards',
				array(
					'eyebrow' => '',
					'title'   => 'While you study',
					'style'   => 'number',
					'cols'    => '4',
					'items'   => tl_rows(
						array(
							tl_card_row( '', 'Make SIWES count', 'Keep a record of every task, system and project you worked on.' ),
							tl_card_row( '', 'Join professional bodies', 'Join the NLA student chapter and attend conferences and workshops.' ),
							tl_card_row( '', 'Learn the tools', 'Library systems, spreadsheets, metadata standards and digitisation equipment.' ),
							tl_card_row( '', 'Volunteer', 'Help with outreach, the digital archive or a school library.' ),
						)
					),
				)
			),
			tl_el( 'tl-notice', array( 'tone' => 'info', 'icon' => 'award', 'title' => 'Professional registration', 'text' => 'Librarians in Nigeria are registered by the Librarians’ Registration Council of Nigeria (LRCN). Check its website for current requirements.', 'link_text' => 'lrcn.gov.ng', 'link_url' => tl_ext( 'https://lrcn.gov.ng/' ), 'tl_width' => 'medium' ) ),
			$cta( 'Looking for a job?', 'Review current openings, compare requirements and tailor your application.', 'Browse job opportunities', tl_lnk( 'jobs' ), 'What can I do with LIS?', tl_lnk( 'careers' ) ),
		),
		'jobs'                   => array(
			tl_ph( '', 'Job opportunities', 'Openings across libraries, archives, records and digital information for students and graduates.', array( 'btn1_text' => 'Share a vacancy', 'btn1_link' => tl_lnk( 'submit-news' ) ) ),
			tl_el( 'tl-opportunities', array( 'eyebrow' => '', 'title' => '', 'types' => array( 'job', 'internship-and-siwes', 'volunteering' ), 'count' => 200, 'show_filters' => 'yes', 'hide_closed' => '', 'link_text' => '' ) ),
			tl_el( 'tl-notice', array( 'tone' => 'gold', 'icon' => 'lock', 'title' => 'Stay safe when applying', 'text' => 'Always apply through the employer’s official channel. Never pay an application fee or send personal documents to an unverified address.', 'link_text' => 'Career resources', 'link_url' => tl_lnk( 'career-resources' ), 'tl_width' => 'medium', 'tl_pb' => 'l' ) ),
		),
		'mentoring'              => array(
			tl_ph( '', 'Mentoring', 'Help current students grow through mentorship, and stay close to the department.', array( 'image' => tl_img( 'student-leadership-campus.jpg' ) ) ),
			tl_el( 'tl-text-media', array( 'eyebrow' => '', 'title' => 'Why mentor', 'text' => '<p>Students learn what an LIS career really looks like from people already doing the work. A monthly conversation can help a student choose electives, prepare for SIWES or land a first job.</p>', 'points' => "Share what you wish you had known\nGrow your leadership and coaching skills\nSpot future talent for your organisation\nStay connected to new ideas in LIS", 'image' => tl_img( 'lis-careers-workshop.jpg' ) ) ),
			tl_el( 'tl-steps', array( 'eyebrow' => '', 'title' => 'How it works', 'items' => tl_rows( array( array( 'title' => 'Sign up as a mentor', 'text' => 'Register and tick “Mentor students”.' ), array( 'title' => 'Get matched', 'text' => 'The department matches you with a student by interest and sector.' ), array( 'title' => 'Meet once a month', 'text' => 'In person, by phone or online, for one semester.' ), array( 'title' => 'Share progress', 'text' => 'Tell us how it went, and continue if you both wish.' ) ) ), 'tl_bg' => 'surface' ) ),
			tl_el(
				'tl-cards',
				array(
					'eyebrow' => '',
					'title'   => 'Talks, reunions and events',
					'cols'    => '3',
					'items'   => tl_rows(
						array(
							tl_card_row( 'mic', 'Career talks', 'Speak at a seminar or during departmental week.' ),
							tl_card_row( 'users', 'Reunions', 'Class reunions and alumni gatherings.' ),
							tl_card_row( 'calendar', 'Events', 'Workshops and conferences open to alumni.', 'events', 'See events' ),
						)
					),
				)
			),
			tl_el( 'tl-form', array( 'form' => 'alumni', 'title' => 'Mentor sign-up', 'tl_bg' => 'tint', 'aside' => '<h3>What we ask</h3><ul><li>About one hour a month for a semester</li><li>Respect for the student’s privacy</li><li>Honest, practical advice</li></ul>', 'tl_width' => 'wide' ) ),
		),
		'give-back'              => array(
			tl_ph( '', 'Give back', 'Support students and projects with your time, expertise or resources.' ),
			tl_el(
				'tl-cards',
				array(
					'eyebrow' => '',
					'title'   => 'Ways to help',
					'style'   => 'tile',
					'cols'    => '3',
					'items'   => tl_rows(
						array(
							tl_card_row( 'book', 'Donate books and equipment', 'Textbooks, journals, computers and scanners for the laboratory.', 'contact', 'Offer a donation' ),
							tl_card_row( 'trophy', 'Sponsor a student prize', 'Name a prize for a top student, project or best graduating student.', 'contact', 'Sponsor a prize' ),
							tl_card_row( 'mic', 'Give a guest lecture', 'Share your expertise with students in class or at a seminar.', 'contact', 'Offer a talk' ),
							tl_card_row( 'briefcase', 'Host SIWES students', 'Offer placements in your library, archive or organisation.', 'contact', 'Host a student' ),
							tl_card_row( 'archive', 'Support the digital archive', 'Fund digitisation or contribute photographs and documents.', 'collections', 'See the collections' ),
							tl_card_row( 'megaphone', 'Share opportunities', 'Send jobs, internships and scholarships for the board.', 'submit-news', 'Share one' ),
						)
					),
				)
			),
			$cta( 'Support the department', 'Tell the department how you would like to help and we will get in touch.', 'Contact the department', tl_lnk( 'contact' ), 'Join the alumni network', tl_lnk( 'alumni-registration' ), 'gold' ),
		),

		/* ------------------------------------------------------------- About extras */
		'leadership'             => array(
			tl_ph( '', 'Leadership and accreditation', 'The people who lead the department and the standards our programmes meet.' ),
			tl_el(
				'tl-cards',
				array(
					'eyebrow' => '',
					'title'   => 'Current leadership',
					'style'   => 'line',
					'cols'    => '3',
					'items'   => tl_rows(
						array(
							tl_card_row( '', '{hod}', 'Head of Department' ),
							tl_card_row( '', 'Postgraduate Coordinator', 'To be confirmed' ),
							tl_card_row( '', 'Undergraduate Coordinator', 'To be confirmed' ),
							tl_card_row( '', 'SIWES Coordinator', 'To be confirmed' ),
							tl_card_row( '', 'Examinations Officer', 'To be confirmed' ),
							tl_card_row( '', 'Academic staff', 'See all lecturers', 'lecturers', 'Lecturers' ),
						)
					),
				)
			),
			tl_el( 'tl-notice', array( 'tone' => 'success', 'icon' => 'check-circle', 'title' => 'Accreditation', 'text' => 'Programmes are accredited by the National Universities Commission (NUC), and graduates can seek registration with the Librarians’ Registration Council of Nigeria (LRCN). Confirm the current status and dates before publication.', 'link_text' => '', 'tl_width' => 'medium' ) ),
			tl_el( 'tl-people', array( 'eyebrow' => '', 'title' => 'Former Heads of Department', 'groups' => array( 'former-heads-of-department' ), 'style' => 'compact', 'cols' => '3', 'count' => 50, 'link_text' => 'Department history', 'link_url' => tl_lnk( 'history' ), 'tl_bg' => 'surface' ) ),
		),
		'partners'               => array(
			tl_ph( '', 'Partners and collaborations', 'Organisations we work with on teaching, research, SIWES placements and outreach.' ),
			tl_el(
				'tl-cards',
				array(
					'cols'  => '2',
					'items' => tl_rows(
						array(
							tl_card_row( 'school', 'Academic partners', 'Teaching and research links.', '', '', "Partner university LIS departments\nTASUED University Library\nOgun State school libraries network" ),
							tl_card_row( 'landmark', 'Professional bodies', 'Standards, registration and professional development.', '', '', "Nigerian Library Association (NLA)\nLibrarians’ Registration Council of Nigeria (LRCN)\nNational Archives (placement partner, sample)" ),
						)
					),
				)
			),
			tl_el( 'tl-logos', array( 'tl_bg' => 'surface' ) ),
			tl_el(
				'tl-cards',
				array(
					'eyebrow' => '',
					'title'   => 'Ways to collaborate',
					'style'   => 'number',
					'cols'    => '4',
					'items'   => tl_rows(
						array(
							tl_card_row( '', 'Joint research projects', 'Bring a question; we bring researchers and students.' ),
							tl_card_row( '', 'Co-supervision', 'Co-supervise master’s and PhD students.' ),
							tl_card_row( '', 'Visiting scholars', 'Teach, research or give seminars with us.' ),
							tl_card_row( '', 'Community digitisation', 'Partner on archives, oral history and heritage.' ),
						)
					),
				)
			),
			$cta( 'Interested in partnering?', 'Tell us about your organisation and idea.', 'Contact the department', tl_lnk( 'contact' ), '', '', 'gold' ),
		),

		/* ------------------------------------------------------------- Postgraduate extras */
		'theses-and-dissertations' => array(
			tl_ph( '', 'Theses and dissertations', 'What to expect from topic selection to final submission, for undergraduate projects, master’s dissertations and PhD theses.' ),
			tl_el( 'tl-steps', array( 'eyebrow' => '', 'title' => 'Stages', 'layout' => 'list', 'tl_width' => 'medium', 'items' => tl_rows( array( array( 'title' => 'Topic selection and supervisor allocation', 'text' => 'Discuss ideas with lecturers; the department allocates a supervisor.' ), array( 'title' => 'Proposal and seminar', 'text' => 'Write and present your proposal for feedback and approval.' ), array( 'title' => 'Ethics, data collection and analysis', 'text' => 'Collect data responsibly, with consent where people are involved.' ), array( 'title' => 'Internal review and pre-defence', 'text' => 'Your supervisor and the department review a full draft.' ), array( 'title' => 'Final defence and submission', 'text' => 'Defend your work, make corrections and submit the approved copy.' ) ) ) ) ),
			tl_el(
				'tl-cards',
				array(
					'cols'  => '3',
					'tl_bg' => 'surface',
					'items' => tl_rows(
						array(
							tl_card_row( 'file-text', 'Formatting and submission', 'The department’s formatting and binding guidelines will be published here once approved.', 'contact', 'Ask the department' ),
							tl_card_row( 'lock', 'Ethics and consent', 'Get permission before collecting data from people or communities, and protect their privacy.' ),
							tl_card_row( 'archive', 'Deposit and access', 'Approved work is listed in the Research Showcase and linked to the university repository with your permission.', 'research-showcase', 'Research showcase' ),
						)
					),
				)
			),
			tl_el( 'tl-research', array( 'count' => 6 ) ),
		),
		'postgraduate-hub'       => array(
			tl_ph( '', 'Postgraduate hub', 'Seminars, defences, guidelines and milestones for master’s and PhD students.' ),
			tl_el( 'tl-events', array( 'title' => 'Seminars and defences', 'types' => array( 'seminar', 'defence' ), 'count' => 6, 'link_text' => 'All events', 'link_url' => tl_lnk( 'events' ), 'empty_text' => 'Upcoming seminars and defences will be listed here.' ) ),
			tl_el( 'tl-steps', array( 'eyebrow' => '', 'title' => 'Milestones', 'tl_bg' => 'surface', 'items' => tl_rows( array( array( 'title' => 'Coursework', 'text' => 'Complete core and elective courses.' ), array( 'title' => 'Proposal defence', 'text' => 'Present your research plan.' ), array( 'title' => 'Seminars', 'text' => 'Share findings for feedback.' ), array( 'title' => 'Final defence', 'text' => 'Defend and submit your work.' ) ) ) ) ),
			tl_el(
				'tl-cards',
				array(
					'eyebrow' => '',
					'title'   => 'Guidelines and forms',
					'cols'    => '3',
					'items'   => tl_rows(
						array(
							tl_card_row( 'file-text', 'Theses and dissertations guide', 'Stages, ethics and submission.', 'theses-and-dissertations', 'Read the guide' ),
							tl_card_row( 'layers', 'Progress report form', 'Submit each semester to your supervisor (add the form file to the Media Library and link it here).' ),
							tl_card_row( 'landmark', 'Postgraduate School', 'Regulations, registration and deadlines.', $pgs, 'Postgraduate School' ),
						)
					),
				)
			),
			tl_el( 'tl-people', array( 'title' => 'Postgraduate students', 'groups' => array( 'phd-students', 'masters-students' ), 'style' => 'compact', 'cols' => '3', 'count' => 60, 'link_text' => '', 'tl_bg' => 'surface' ) ),
		),

		/* ------------------------------------------------------------- Repository */
		'research-showcase'      => array(
			tl_ph( '', 'Research Repository', 'The institutional repository of the ' . tl_opt( 'department' ) . ': undergraduate projects, master’s dissertations, PhD theses and staff publications, with open-access full texts where authors have given permission.' ),
			tl_el( 'tl-repository', array( 'title' => '', 'per_page' => 10, 'tl_pt' => 'm' ) ),
			tl_el(
				'tl-cards',
				array(
					'title' => 'About the repository',
					'cols'  => '3',
					'tl_bg' => 'surface',
					'items' => tl_rows(
						array(
							tl_card_row( 'archive', 'Depositing work', 'Approved projects, dissertations and theses are deposited by the department after the final examination, with the author’s signed permission.', 'theses-and-dissertations', 'Theses and dissertations guide' ),
							tl_card_row( 'lock', 'Access and embargoes', 'Most items are open access. Authors may request an embargo (for example before publication or a patent), after which the item opens automatically.' ),
							tl_card_row( 'file-text', 'Using items', 'Cite the item using the citation shown on its page. Items are protected by copyright unless a Creative Commons licence is shown.' ),
						)
					),
				)
			),
		),
		'indigenous-knowledge'   => array(
			tl_ph( '', 'Indigenous Knowledge Project', 'Recording, describing and preserving the knowledge of communities in Ijebu-Ode and Ogun State, with their consent and in their language.', array( 'image' => tl_img( 'indigenous-knowledge.jpg' ), 'btn1_text' => 'Get the full collection', 'btn1_link' => array( 'url' => '#collection', 'is_external' => '', 'nofollow' => '' ), 'btn2_text' => 'Download the free preview', 'btn2_link' => array( 'url' => '#collection', 'is_external' => '', 'nofollow' => '' ) ) ),
			tl_el(
				'tl-glance',
				array(
					'items' => tl_rows(
						array(
							array( 'icon' => 'calendar', 'label' => 'Started', 'value' => '2023, ongoing' ),
							array( 'icon' => 'map-pin', 'label' => 'Communities', 'value' => 'Ijebu-Ode and surrounding towns' ),
							array( 'icon' => 'mic', 'label' => 'Oral histories', 'value' => '40 interviews recorded' ),
							array( 'icon' => 'image', 'label' => 'Photographs', 'value' => '120 catalogued' ),
							array( 'icon' => 'globe', 'label' => 'Languages', 'value' => 'Yoruba and English' ),
							array( 'icon' => 'user', 'label' => 'Led by', 'value' => 'Department of Library and Information Science' ),
						)
					),
				)
			),
			tl_el( 'tl-text-media', array( 'title' => 'About the project', 'text' => '<p>Much of the knowledge of Ijebu communities (how markets were run, how adire cloth is dyed, which plants heal, how families and towns were founded) lives in the memories of elders and is rarely written down. The Indigenous Knowledge Project records that knowledge before it is lost, and makes it available for study, teaching and future generations.</p><p>Lecturers and students of the department carry out the interviews, transcribe and translate them, photograph objects and places with permission, and describe everything using library standards so it can be found and preserved.</p>', 'points' => "Oral history interviews in Yoruba
Transcripts with English translations
Photographs catalogued with names and places
Access rules agreed with each community", 'image' => tl_img( 'digital-preservation-team.jpg' ), 'side' => 'left' ) ),
			tl_el(
				'tl-cards',
				array(
					'title' => 'What the full collection contains',
					'cols'  => '3',
					'tl_bg' => 'surface',
					'items' => tl_rows(
						array(
							tl_card_row( 'file-text', 'Project report', 'Background, communities, methods, the consent process and what we learned.' ),
							tl_card_row( 'mic', 'Interview transcripts', '40 oral history interviews in Yoruba with English translations: markets and trade, crafts and dyeing, festivals, plants and healing, family and settlement histories.' ),
							tl_card_row( 'image', 'Photograph catalogue', '120 photographs of people, crafts, markets and places, each with a description.' ),
							tl_card_row( 'book', 'Glossary', 'About 300 Yoruba terms for crafts, festivals, plants and trade, with meanings.' ),
							tl_card_row( 'school', 'Teaching notes', 'Suggestions for using the material in secondary school and university classes.' ),
							tl_card_row( 'lock', 'Licensed for study', 'For personal study, research and teaching, with acknowledgement of the contributors.' ),
						)
					),
				)
			),
			tl_at( tl_el( 'tl-buy', array( 'title' => 'Get the full collection', 'intro' => 'Pay securely online and download the complete collection straight away. Download the free preview first if you would like to see a sample.', 'tl_bg' => 'tint' ) ), 'collection' ),
			tl_el(
				'tl-cards',
				array(
					'title' => 'How we work with communities',
					'style' => 'number',
					'cols'  => '4',
					'items' => tl_rows(
						array(
							tl_card_row( '', 'Consent first', 'Nothing is recorded or shared without the informed permission of the knowledge holder and community.' ),
							tl_card_row( '', 'Community access rules', 'Some material is public, some is for researchers on request and some stays within the community.' ),
							tl_card_row( '', 'Credit by name', 'Knowledge holders are credited by name where they wish to be.' ),
							tl_card_row( '', 'Benefit sharing', 'Part of every sale goes back to the contributing communities.' ),
						)
					),
				)
			),
			tl_el( 'tl-collections', array( 'title' => 'Selected items from the collection', 'sets' => array( 'indigenous-knowledge-collection', 'oral-history' ), 'count' => 4, 'tl_bg' => 'surface' ) ),
			tl_el( 'tl-faqs', array( 'title' => 'Buying the collection', 'group' => 'indigenous-knowledge-collection', 'count' => 10, 'link_text' => 'Contact the project team', 'link_url' => tl_lnk( 'contact' ) ) ),
			tl_el( 'tl-news', array( 'title' => 'Project news', 'areas' => array( 'indigenous-knowledge' ), 'layout' => 'grid', 'count' => 3, 'tl_bg' => 'surface', 'link_text' => '' ) ),
		),
		'research'               => array(
			tl_ph( '', 'Research and Projects', 'Lecturers’ research, departmental projects, and the theses, dissertations and publications held in our repository.', array( 'btn1_text' => 'Search the repository', 'btn1_link' => tl_lnk( 'research-showcase' ), 'image' => tl_img( 'research-showcase.jpg' ) ) ),
			tl_el( 'tl-repository', array( 'title' => 'Recently added to the repository', 'mode' => 'recent', 'per_page' => 5, 'link_text' => 'Browse the full repository', 'link_url' => tl_lnk( 'research-showcase' ) ) ),
			tl_el( 'tl-areas', array( 'title' => 'Research areas', 'count' => 14, 'link_text' => '', 'tl_bg' => 'surface' ) ),
			tl_el( 'tl-projects', array( 'title' => 'Departmental projects', 'count' => 4 ) ),
			tl_el( 'tl-publications', array( 'title' => 'Recent staff publications', 'count' => 4, 'tl_bg' => 'surface' ) ),
			tl_el( 'tl-cta', array( 'tone' => 'brand', 'title' => 'Interested in postgraduate research?', 'text' => 'Find a supervisor and see how to apply.', 'btn1_text' => 'Postgraduate study', 'btn1_link' => tl_lnk( 'postgraduate' ), 'btn2_text' => 'Contact us', 'btn2_link' => tl_lnk( 'contact' ) ) ),
		),

		/* ------------------------------------------------------------- About pages with more depth */
		'facilities'             => array(
			tl_ph( '', 'Facilities', 'Spaces and tools for hands-on learning and research.', array( 'image' => tl_img( 'lis-digital-lab.jpg' ) ) ),
			tl_el( 'tl-text-media', array( 'title' => 'Learning spaces built for practice', 'text' => '<p>Library and information science is learnt by doing. Our facilities let students catalogue real materials, run library software, digitise documents and practise preservation before they meet them at work.</p>', 'points' => "Workstations with library and database software
Digitisation equipment for documents and photographs
A reference collection and past theses
A seminar room for defences and guest lectures", 'image' => tl_img( 'records-data-stewardship.jpg' ) ) ),
			tl_el(
				'tl-cards',
				array(
					'title' => 'Our facilities',
					'style' => 'image',
					'tl_bg' => 'surface',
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
			tl_el( 'tl-notice', array( 'tone' => 'info', 'icon' => 'calendar', 'title' => 'Using the laboratory', 'text' => 'Students can book supervised sessions in the digital library laboratory outside class hours through the Systems Technician in the department office.', 'link_text' => 'Contact the department', 'link_url' => tl_lnk( 'contact' ), 'tl_width' => 'medium' ) ),
		),
		'hod-message'            => array(
			tl_ph( '', 'Message from the Head of Department' ),
			tl_el( 'tl-text-media', array( 'style' => 'message', 'title' => 'Welcome to the Department of Library and Information Science', 'text' => '<p>On behalf of our lecturers, staff and students, I welcome you to the Department of Library and Information Science. We prepare graduates who understand how knowledge is created, organised, preserved and shared, and who can apply that understanding in libraries, schools, archives, businesses, technology companies and government.</p><p>We are committed to rigorous teaching, relevant research and practical training. Our students spend six months on SIWES placements, work in our digital library laboratory and carry out research that matters to Nigerian communities, including our Indigenous Knowledge Project.</p><p>Whether you are a prospective student, a parent, a current student, an alumnus or a partner, there is a place for you in our community. Explore this website to meet our lecturers, read our students’ research, follow our news and find out how to join us. If you have a question, our door is open.</p>', 'side' => 'left', 'image' => tl_img( 'student-leadership-campus.jpg' ) ) ),
			tl_el(
				'tl-cards',
				array(
					'title' => 'Our priorities',
					'style' => 'line',
					'cols'  => '3',
					'tl_bg' => 'surface',
					'items' => tl_rows(
						array(
							tl_card_row( '', 'Practical teaching', 'More laboratory time, better SIWES placements and closer links with employers.' ),
							tl_card_row( '', 'Visible research', 'Every approved project, dissertation and thesis in our open repository.' ),
							tl_card_row( '', 'Community impact', 'Outreach to schools and the Indigenous Knowledge Project.' ),
						)
					),
				)
			),
			tl_el( 'tl-cta', array( 'tone' => 'gold', 'title' => 'Get in touch with the department', 'text' => 'The department office is open Monday to Friday.', 'btn1_text' => 'Contact us', 'btn1_link' => tl_lnk( 'contact' ), 'btn2_text' => 'Leadership', 'btn2_link' => tl_lnk( 'leadership' ) ) ),
		),
		'staff'                  => array(
			tl_ph( '', 'Administrative and Technical Staff', 'The staff who keep the department running.' ),
			tl_el( 'tl-people', array( 'eyebrow' => '', 'title' => '', 'groups' => array( 'administrative-and-technical-staff' ), 'count' => 100, 'link_text' => '' ) ),
			tl_el(
				'tl-cards',
				array(
					'title' => 'How the office can help',
					'cols'  => '3',
					'tl_bg' => 'surface',
					'items' => tl_rows(
						array(
							tl_card_row( 'file-text', 'Departmental administration', 'Letters, forms, records, appointments with the Head of Department and general guidance.' ),
							tl_card_row( 'monitor', 'Technical support', 'Teaching technology, digital laboratory access and first-line systems support.' ),
							tl_card_row( 'book', 'Resource support', 'The departmental library, theses collection, course materials and learning spaces.' ),
						)
					),
				)
			),
		),

		/* ------------------------------------------------------------- Resources extras */
		'downloads'              => array(
			tl_ph( '', 'Branding and downloads', 'Official logos, colours and templates for staff and students.' ),
			tl_el(
				'tl-cards',
				array(
					'cols'  => '4',
					'items' => tl_rows(
						array(
							tl_card_row( 'image', 'Department logo', 'For light and dark backgrounds (add the files to the Media Library and link them here).' ),
							tl_card_row( 'layers', 'Colours and fonts', 'Deep purple #33195E, gold #E8A926; Merriweather for headings and DM Sans for text.' ),
							tl_card_row( 'file-text', 'Assignment template', 'A cover page and layout for coursework.' ),
							tl_card_row( 'monitor', 'Presentation template', 'Slides for seminars, defences and conferences.' ),
						)
					),
				)
			),
			tl_el( 'tl-notice', array( 'tone' => 'info', 'icon' => 'info', 'title' => 'Using the logo', 'text' => 'Use the logo without changing its colours or proportions, and keep clear space around it. Ask the department before using it on merchandise or third-party materials.', 'link_text' => '', 'tl_width' => 'medium', 'tl_pb' => 'l' ) ),
		),
	);
}

/**
 * Extra Discover LIS guides (category "Discover LIS"): title, days ago, image, excerpt, body.
 */
function tl_demo_discover_posts() {
	return array(
		array( 'LIS and artificial intelligence: why information professionals matter more than ever', 20, 'lis-digital-lab.jpg', 'AI depends on well-organised, trustworthy data. LIS skills in metadata, evaluation and information ethics are central to responsible AI.', '<p>AI tools are only as good as the information they learn from and the way their answers are checked. That is LIS territory.</p><h2>Where LIS skills fit</h2><ul><li><strong>Metadata:</strong> describing data so systems can find and use it correctly</li><li><strong>Evaluation:</strong> checking whether an answer is accurate, current and fairly sourced</li><li><strong>Information ethics:</strong> privacy, bias, copyright and consent</li><li><strong>Information literacy:</strong> teaching people to use AI tools responsibly</li></ul><p>At TASUED LIS, students explore these questions in courses on information retrieval, information literacy and research, and in projects on AI-assisted reference services.</p>' ),
		array( 'LIS and data: data is information that needs care', 27, 'records-data-stewardship.jpg', 'Research data, business data and government data all need to be organised, described, preserved and shared responsibly.', '<p>Data is one of the fastest-growing areas for information professionals.</p><h2>Key skills</h2><ul><li>Metadata standards and documentation</li><li>Data curation and research data management</li><li>Storage, backup and preservation</li><li>Data literacy and responsible sharing</li></ul><p>Roles include data librarian, research data specialist and data steward.</p>' ),
		array( 'Digital libraries: collections anyone can reach online', 33, 'digital-archive.jpg', 'Digitisation, repositories and online access put knowledge within reach of anyone with a phone.', '<p>A digital library is an organised collection of digital materials with services that help people find and use them.</p><h2>What it involves</h2><ul><li>Digitising books, records and photographs to standards</li><li>Running repositories for theses, articles and data</li><li>Designing search and discovery for real users</li></ul>' ),
		array( 'Archives and records management: protecting evidence and memory', 41, 'records-data-stewardship.jpg', 'Records prove what organisations decided and did; archives keep that evidence and a community’s memory for the future.', '<p>Every bank, court, ministry and company creates records. Managing them well protects rights, supports accountability and saves money.</p><h2>The records life cycle</h2><ol><li>Creation and capture</li><li>Classification and use</li><li>Retention and disposal</li><li>Archival preservation and access</li></ol>' ),
		array( 'Knowledge management: helping organisations learn and remember', 48, 'postgraduate-research-seminar.jpg', 'When experienced staff leave, what they know often leaves with them. Knowledge management keeps it.', '<p>Knowledge management helps organisations capture, share and reuse what their people know.</p><h2>Topics</h2><ul><li>Tacit and explicit knowledge</li><li>Communities of practice</li><li>Knowledge-sharing tools and culture</li></ul>' ),
		array( 'Digital preservation: keeping digital information usable over time', 55, 'digital-preservation-team.jpg', 'Files, formats and storage change quickly. Digital preservation makes sure today’s information is still readable in decades.', '<p>Digital files are fragile: formats go out of date, storage fails and links break.</p><h2>How preservation works</h2><ul><li>Choosing sustainable file formats</li><li>Migration and emulation</li><li>Fixity checks and multiple copies</li><li>Trusted digital repositories</li></ul>' ),
	);
}

/**
 * More FAQs for the programme pages.
 */
function tl_demo_extra_faqs() {
	$pg = 'Postgraduate study';
	return array(
		array( 'Do I need to contact a supervisor before applying for the PhD?', 'It helps. Reviewing lecturers’ profiles and sending a short concept note to a potential supervisor can help you shape a suitable research proposal. Confirm the official process with the department.', $pg ),
		array( 'Can I study the MLIS or PhD part time?', 'Study mode, duration and residency requirements are set by the Postgraduate School. Check the current regulations or ask the Postgraduate Coordinator.', $pg ),
		array( 'What documents are required for postgraduate admission?', 'Usually degree certificates and transcripts, referee reports, a statement of purpose or research proposal and an NYSC certificate or exemption. Use the official application guidance for the definitive list.', $pg ),
		array( 'Can I apply for the MLIS with a degree in another subject?', 'Graduates of related fields may be considered. Contact the Postgraduate Coordinator with your degree details before applying.', $pg ),
		array( 'Is there funding for postgraduate study?', 'Scholarships, grants and fellowships are shared on the Opportunities page when available. Staff of public institutions may be eligible for staff development support from their employer.', $pg ),
	);
}

/**
 * Job details for sample opportunities: title => fields.
 */
function tl_demo_job_details() {
	return array(
		'Assistant Librarian, Learning Services' => array( 'employment' => 'Full time', 'arrangement' => 'On site', 'pay' => 'In line with the institution’s approved scale', 'duties' => "Deliver introductory information-literacy sessions\nProvide reference and enquiry support\nCreate user guides for databases and library services\nSupport circulation, collection use and service reporting", 'requirements' => "BLIS or a related bachelor’s degree\nClear written and spoken communication\nWorking knowledge of library systems and online databases\nPatience and professionalism with learners", 'desirable' => "Relevant SIWES or library experience\nMembership of a professional association\nExperience preparing learning materials", 'how_to_apply' => "Prepare a tailored CV and one-page cover letter\nInclude copies of relevant qualifications\nApply through the employer’s official recruitment channel\nQuote the role title in the subject line" ),
		'Digital Archives Project Officer'       => array( 'employment' => 'Contract', 'arrangement' => 'Hybrid', 'pay' => '₦280,000 to ₦340,000 monthly', 'duties' => "Prepare materials for digitisation\nCreate consistent descriptive metadata\nTrack rights, consent and file status\nComplete quality checks and weekly progress reports", 'requirements' => "Degree in LIS, archives, records management or a related discipline\nUnderstanding of metadata and digital preservation\nStrong attention to detail\nConfidence with spreadsheets and shared workspaces", 'desirable' => "Experience with Dublin Core\nKnowledge of Nigerian cultural heritage collections\nBasic image editing skills", 'how_to_apply' => "Submit a two-page CV\nInclude a short statement about a relevant project\nProvide portfolio links if available\nApply only through the verified employer channel" ),
		'Metadata Assistant Internship'          => array( 'employment' => 'Internship', 'arrangement' => 'Remote', 'pay' => 'Monthly stipend, to be confirmed', 'duties' => "Review and standardise descriptive records\nFlag duplicate or incomplete entries\nDocument recurring data issues\nJoin weekly remote project meetings", 'requirements' => "Final-year LIS student or recent graduate\nReliable internet access\nComfort with spreadsheets\nInterest in metadata and data quality", 'desirable' => "Coursework in cataloguing or information retrieval\nA small academic or personal data project", 'how_to_apply' => "Submit a one-page CV\nAnswer the employer’s short application questions\nUse a professional email address\nDo not pay any application fee" ),
		'Records Officer Graduate Trainee'       => array( 'employment' => 'Full time', 'arrangement' => 'On site', 'pay' => 'Entry-level public service scale', 'duties' => "Register incoming and outgoing files\nApply the approved classification plan\nRetrieve and refile records\nSupport retention and disposal reviews", 'requirements' => "Bachelor’s degree or HND in a relevant discipline\nUnderstanding of the records life cycle\nIntegrity and confidentiality\nCareful record keeping", 'desirable' => "NYSC completion\nRecords or registry placement experience", 'how_to_apply' => "This sample vacancy is closed\nUse the requirements to practise tailoring a CV" ),
	);
}

/**
 * More repository records (same columns as tl_demo_research rows).
 */
function tl_demo_more_research() {
	return array(
		array( 'Use of electronic resources by postgraduate students in Ogun State universities', 'Ogunbiyi, T. A.', "Master's dissertation", '2023', array( 'Information Behaviour', 'Digital Libraries' ), 'Dr. E. O. Fashola', 'A survey of how postgraduate students discover, access and use subscribed and open electronic resources, and the barriers they face.', "electronic resources\npostgraduate students\ninformation use\nOgun State" ),
		array( 'Library anxiety among first-year undergraduates', 'Adebisi, K. O.', 'Undergraduate project', '2024', array( 'Information Behaviour', 'Information Literacy' ), 'Dr. R. I. Ajayi', 'An examination of library anxiety among 100 level students and the effect of orientation on their confidence in using the university library.', "library anxiety\nfirst-year students\norientation" ),
		array( 'Records retention practices in Nigerian secondary schools', 'Lawal, M. B.', 'Undergraduate project', '2025', array( 'Archives and Records Management' ), 'Mr. K. S. Adebowale', 'A study of how secondary schools in Ijebu-Ode create, keep and dispose of student and administrative records.', "records retention\nschools\nadministrative records" ),
		array( 'Cataloguing of Yoruba-language materials in academic libraries', 'Ajibola, F. E.', "Master's dissertation", '2025', array( 'Cataloguing and Metadata', 'Indigenous Knowledge' ), 'Dr. O. A. Salami', 'An investigation of subject headings, transliteration and metadata quality for Yoruba-language books and recordings in South-West Nigerian university libraries.', "cataloguing\nYoruba\nsubject headings\nmetadata quality" ),
		array( 'Knowledge retention in Nigerian public universities: the role of exit interviews', 'Okonkwo, C. N.', 'PhD thesis', '2024', array( 'Knowledge Management' ), 'Prof. M. A. Balogun', 'A mixed-methods study of how universities capture the knowledge of retiring and departing staff, proposing a knowledge-retention framework.', "knowledge retention\nexit interviews\nuniversities\nframework" ),
		array( 'Information needs of artisans in Ijebu-Ode', 'Salako, R. O.', 'Undergraduate project', '2023', array( 'Information Behaviour' ), 'Mrs. B. F. Odunuga', 'A study of the information needs and sources of tailors, carpenters and mechanics, and how public libraries could serve them.', "information needs\nartisans\npublic libraries" ),
		array( 'Adoption of institutional repositories by academic staff', 'Ibrahim, S. A.', "Master's dissertation", '2024', array( 'Research Support and Scholarly Communication', 'Digital Libraries' ), 'Prof. M. A. Balogun', 'Factors that encourage or discourage lecturers from depositing their work in institutional repositories.', "institutional repositories\nopen access\nself-archiving" ),
		array( 'Generative AI and academic integrity: perceptions of LIS students', 'Bankole, D. T.', 'Undergraduate project', '2025', array( 'Artificial Intelligence and Information', 'Information Literacy' ), 'Dr. R. I. Ajayi', 'A survey of how LIS students use generative AI tools for assignments and how they understand plagiarism and acknowledgement.', "generative AI\nacademic integrity\nplagiarism\nstudents" ),
	);
}

/**
 * Text of a demonstration thesis PDF.
 */
function tl_demo_thesis_blocks( $post ) {
	$id   = $post->ID;
	$type = tl_meta( 'research_type', $id );
	$deg  = 'PhD thesis' === $type ? 'Doctor of Philosophy (PhD) in Library and Information Science' : ( "Master's dissertation" === $type ? 'Master of Library and Information Science (MLIS)' : 'Bachelor of Library and Information Science (BLIS)' );
	$doc  = 'PhD thesis' === $type ? 'thesis' : ( "Master's dissertation" === $type ? 'dissertation' : 'project' );
	$statement = 'SIWES report' === $type ? 'A technical report on the Students Industrial Work Experience Scheme (SIWES) submitted to the ' . tl_opt( 'department' ) . ', ' . tl_opt( 'university' ) . ', in partial fulfilment of the requirements of LIS 329 (Industrial Practice / SIWES).' : '';
	$sup  = (int) tl_meta( 'supervisor', $id );
	$kw   = tl_lines( tl_meta( 'keywords', $id ) );
	$topic = $kw ? $kw[0] : 'information';
	$b    = array(
		array( 'small', strtoupper( tl_opt( 'university' ) ) ),
		array( 'small', tl_opt( 'faculty' ) . ' - ' . tl_opt( 'department' ) ),
		array( 'gap', 120 ),
		array( 'h1', get_the_title( $post ) ),
		array( 'gap', 20 ),
		array( 'p', 'By' ),
		array( 'h2', tl_meta( 'researcher', $id ) ),
		array( 'gap', 30 ),
		array( 'p', $statement ? $statement : 'A ' . $doc . ' submitted to the ' . tl_opt( 'department' ) . ', ' . tl_opt( 'university' ) . ', in partial fulfilment of the requirements for the award of the degree of ' . $deg . '.' ),
		array( 'gap', 20 ),
		array( 'p', 'Supervisor: ' . ( $sup ? get_the_title( $sup ) : '' ) ),
		array( 'p', 'Year: ' . tl_meta( 'year', $id ) ),
		array( 'break', '' ),
		array( 'h2', 'Abstract' ),
		array( 'p', tl_meta( 'abstract', $id ) ),
		array( 'p', 'Keywords: ' . implode( ', ', $kw ) ),
		array( 'h2', 'Table of contents' ),
		array( 'p', 'Chapter One: Introduction' ),
		array( 'p', 'Chapter Two: Review of related literature' ),
		array( 'p', 'Chapter Three: Research methodology' ),
		array( 'p', 'Chapter Four: Data presentation, analysis and discussion' ),
		array( 'p', 'Chapter Five: Summary, conclusion and recommendations' ),
		array( 'p', 'References and appendices' ),
		array( 'break', '' ),
		array( 'h2', 'Chapter One: Introduction' ),
		array( 'h2', '1.1 Background to the study' ),
		array( 'p', 'Libraries and information centres in Nigeria are changing quickly as services move online and users expect fast, reliable access to information. This study focuses on ' . $topic . ', an issue that affects how students, researchers and communities find and use information in everyday life and in academic work.' ),
		array( 'p', 'Earlier studies in Nigerian universities and schools have shown that access to information alone is not enough: people also need the skills, systems and services that help them judge, organise and apply it. Little of that research, however, has been carried out in Ogun State, and few studies have looked at the setting examined here.' ),
		array( 'h2', '1.2 Statement of the problem' ),
		array( 'p', 'Despite investment in information services, there is limited evidence on ' . $topic . ' in this setting. Without such evidence, librarians and administrators cannot plan services that respond to what users actually need.' ),
		array( 'h2', '1.3 Objectives of the study' ),
		array( 'p', '1. To examine current practices related to ' . $topic . '.' ),
		array( 'p', '2. To identify the challenges faced by users and information professionals.' ),
		array( 'p', '3. To recommend practical strategies for improvement.' ),
		array( 'h2', '1.4 Significance of the study' ),
		array( 'p', 'The findings will help librarians, records officers, lecturers and policy makers improve services, and will add to the growing body of Nigerian research in library and information science.' ),
		array( 'gap', 30 ),
		array( 'small', 'This file is a demonstration copy created for the departmental repository. It contains the preliminary pages and first chapter only.' ),
	);
	return $b;
}

/**
 * Indigenous Knowledge Project: what is sold, and the two demonstration PDFs.
 */
function tl_demo_ik_sale() {
	return array(
		'sale_title'    => 'Indigenous Knowledge of the Ijebu: full project collection',
		'price'         => '5000',
		'sale_includes' => "Full project report (methods, consent process and findings)\nTranscripts of 40 oral history interviews in Yoruba and English\nCatalogue of 120 photographs with descriptions\nGlossary of 300 Yoruba terms for crafts, festivals, plants and trade\nTeaching notes for secondary schools and universities",
		'sale_licence'  => "This collection is shared with the permission of the communities and knowledge holders who contributed to it.\n\nYou may use it for personal study, research and teaching, with acknowledgement of the contributors and the Department of Library and Information Science, Tai Solarin Federal University of Education.\n\nYou may not redistribute, resell or publish the transcripts or photographs without written permission. Part of every purchase supports the contributing communities and the continued work of the project.",
	);
}

function tl_demo_ik_blocks( $full ) {
	$b = array(
		array( 'small', 'TAI SOLARIN FEDERAL UNIVERSITY OF EDUCATION - DEPARTMENT OF LIBRARY AND INFORMATION SCIENCE' ),
		array( 'gap', 100 ),
		array( 'h1', 'Indigenous Knowledge of the Ijebu' ),
		array( 'h2', $full ? 'Full project collection' : 'Free preview' ),
		array( 'p', 'Indigenous Knowledge Project, ' . ( $full ? 'complete edition' : 'sample pages' ) ),
		array( 'p', 'Project lead: Dr. O. A. Salami' ),
		array( 'break', '' ),
		array( 'h2', 'About this collection' ),
		array( 'p', 'Since 2023 the Indigenous Knowledge Project has worked with elders, craftspeople, traders and family historians in Ijebu-Ode and surrounding communities to record and preserve local knowledge. Every recording was made with informed consent, and each community agreed how its material may be shared.' ),
		array( 'h2', 'How the knowledge was gathered' ),
		array( 'p', 'Students of the department, trained in ethical documentation, carried out oral history interviews in Yoruba. Interviews were transcribed, translated into English and described using a shared metadata scheme. Photographs were taken with permission and catalogued with names, places and dates.' ),
		array( 'h2', 'Contents' ),
		array( 'p', '1. Project report' ),
		array( 'p', '2. Oral history transcripts: markets and trade; crafts and dyeing; festivals and ceremonies; plants and healing; family and settlement histories' ),
		array( 'p', '3. Photograph catalogue' ),
		array( 'p', '4. Glossary of Yoruba terms' ),
		array( 'p', '5. Teaching notes' ),
		array( 'break', '' ),
		array( 'h2', 'Sample transcript: market traditions' ),
		array( 'p', 'Interviewer: E kaaro ma. Se e le so fun wa nipa oja ni igba atijo? (Good morning, ma. Can you tell us about the market in the old days?)' ),
		array( 'p', 'Contributor: Oja wa ni ojo kerin-kerin. Awon obinrin lo n ta aso ati ounje, awon okunrin si n ta irinse. (Our market held every fourth day. The women sold cloth and food, while the men sold tools.)' ),
		array( 'p', 'Interviewer: Bawo ni won se n pin aye ninu oja? (How were places in the market shared?)' ),
		array( 'p', 'Contributor: Iyaloja lo n pin aye. Ko si eni to le gbe aye elomiran. (The market leader allocated places. Nobody could take another trader\'s place.)' ),
	);
	if ( $full ) {
		for ( $i = 1; $i <= 6; $i++ ) {
			$b[] = array( 'break', '' );
			$b[] = array( 'h2', 'Interview ' . $i . ': summary and key terms' );
			$b[] = array( 'p', 'This interview records the experience of a knowledge holder in Ijebu-Ode, covering daily practice, the meaning of key terms, how skills were passed between generations and how practice has changed in recent decades. The full transcript appears in Yoruba with an English translation, followed by notes on people, places and terms mentioned.' );
			$b[] = array( 'p', 'Key terms recorded: adire (resist-dyed cloth), aroko (symbolic message), ojo oja (market day), iyaloja (market leader), agbo (herbal infusion).' );
			$b[] = array( 'p', 'Access: shared for study and research with the permission of the contributor and community.' );
		}
		$b[] = array( 'break', '' );
		$b[] = array( 'h2', 'Glossary (extract)' );
		foreach ( array( 'adire - resist-dyed indigo cloth', 'aroko - a symbolic message sent with objects', 'iyaloja - leader of the market women', 'ojo oja - market day', 'agbo - herbal infusion', 'ewe - leaves used in healing', 'oriki - praise poetry of a family or town', 'ijala - hunters\' chant' ) as $g ) {
			$b[] = array( 'p', $g );
		}
	} else {
		$b[] = array( 'gap', 20 );
		$b[] = array( 'small', 'This free preview contains the introduction and one sample transcript. The full collection is available from the department website.' );
	}
	return $b;
}
