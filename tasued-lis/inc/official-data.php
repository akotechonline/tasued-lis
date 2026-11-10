<?php
/**
 * Official departmental information from tasued.edu.ng/library-and-information-science/
 * (read October 2026): staff list, undergraduate courses and admission requirements.
 * These are imported as real records (not sample content). Loaded only while importing.
 *
 * Course list note: the official page repeats several titles under two codes
 * (e.g. LIS 220/221 Library Routines, LIS 222/228 Introduction to Information Science,
 * LIS 329/338 SIWES). Each title is imported once, under the first code listed.
 * Credit units, semester and status are not published there and are left empty.
 *
 * @package TASUED_LIS
 */

defined( 'ABSPATH' ) || exit;

/** Staff: name, rank, position, order. */
function tl_official_staff() {
	return array(
		array( 'Dr. Temitope Adeleke Osisanwo', 'Associate Professor', 'Head of Department', 1 ),
		array( 'Prof. Adeniran Abimbola Adetoro', 'Professor', '', 2 ),
		array( 'Prof. Ahmed Olakunle Simisaye', 'Professor', '', 3 ),
		array( 'Dr. Anuoluwa Feyikemi Awodoyin', 'Associate Professor', '', 4 ),
		array( 'Olufela Ibiyemi Adeyeoye', 'Lecturer I', '', 5 ),
		array( 'Esther Oluwaseyi Afolabi', 'Assistant Lecturer', '', 6 ),
		array( 'Esther Adeola Olutoki', 'Assistant Lecturer', '', 7 ),
		array( 'Fajiwe Olabode Thomas', 'Assistant Lecturer', '', 8 ),
	);
}

/** Undergraduate courses: code, title, research area (for linking). */
function tl_official_courses() {
	return array(
		'100 Level' => array(
			array( 'GNS 112', 'Use of Library and Study Skills', 'Information Literacy' ),
			array( 'LIS 111', 'Foundation of Library and Information Science', 'Information Management' ),
			array( 'LIS 112', 'Information Users', 'Information Behaviour' ),
			array( 'LIS 113', 'Introduction to Library and Information Profession', 'Information Management' ),
			array( 'LIS 114', 'Information and Community Development', 'Information Behaviour' ),
			array( 'LIS 115', 'Introduction to Library and Information Resources', 'School and Public Librarianship' ),
			array( 'LIS 116', 'Library Visit', 'School and Public Librarianship' ),
			array( 'LIS 121', 'Reference and Information Sources and Services', 'Information Behaviour' ),
			array( 'LIS 122', 'Introduction to Information Technologies', 'Digital Libraries' ),
			array( 'LIS 123', 'Introduction to Bibliography', 'Cataloguing and Metadata' ),
			array( 'LIS 124', 'History of Libraries and Information Centres', 'Information Management' ),
			array( 'LIS 125', 'Libraries and Mass Media', 'Information Management' ),
			array( 'LIS 126', 'Computer Systems and Data Processing', 'Digital Libraries' ),
		),
		'200 Level' => array(
			array( 'LIS 211', 'Introduction to Organisation of Knowledge', 'Cataloguing and Metadata' ),
			array( 'LIS 212', 'Introduction to Knowledge Management', 'Knowledge Management' ),
			array( 'LIS 213', 'Database Management', 'Digital Libraries' ),
			array( 'LIS 214', 'Oral Information and Indigenous Knowledge', 'Indigenous Knowledge' ),
			array( 'LIS 215', 'Digital Libraries and Preservation', 'Digital Preservation' ),
			array( 'LIS 216', 'Information Storage and Retrieval Systems', 'Information Retrieval' ),
			array( 'LIS 217', 'Management Theories and Application to Libraries and Information Centres', 'Information Management' ),
			array( 'LIS 220', 'Library Routines', 'School and Public Librarianship' ),
			array( 'LIS 222', 'Introduction to Information Science', 'Information Retrieval' ),
			array( 'LIS 223', 'School Library Media Resource Centre', 'School and Public Librarianship' ),
			array( 'LIS 224', 'Preservation and Conservation of Information Resources', 'Digital Preservation' ),
			array( 'LIS 225', 'Web Publishing', 'User Experience' ),
			array( 'LIS 226', 'Collection Management', 'School and Public Librarianship' ),
		),
		'300 Level' => array(
			array( 'LIS 311', 'Organisation of Knowledge', 'Cataloguing and Metadata' ),
			array( 'LIS 312', 'Audio-Visuals and Multimedia Resources Management', 'Digital Libraries' ),
			array( 'LIS 313', 'Research Methods in Library and Information Science', 'Research Support and Scholarly Communication' ),
			array( 'LIS 314', 'Publishing, Book Trade and Sales', 'Research Support and Scholarly Communication' ),
			array( 'LIS 315', 'Library Services to Handicapped and Disadvantaged Persons', 'School and Public Librarianship' ),
			array( 'LIS 316', 'Principles of Archives and Records Management', 'Archives and Records Management' ),
			array( 'LIS 317', 'Book Editing and Indexing', 'Cataloguing and Metadata' ),
			array( 'LIS 319', 'Information Technologies II', 'Digital Libraries' ),
			array( 'LIS 320', 'Marketing of Information Products and Services', 'Information Management' ),
			array( 'LIS 322', 'Indexing, Abstracting and Metadata', 'Cataloguing and Metadata' ),
			array( 'LIS 323', 'Information Literacy', 'Information Literacy' ),
			array( 'LIS 324', 'IT Applications to Library and Information Centres', 'Digital Libraries' ),
			array( 'LIS 325', 'African Bibliography', 'Cataloguing and Metadata' ),
			array( 'LIS 326', 'Information Sources and Services in Humanities', 'Information Behaviour' ),
			array( 'LIS 327', 'Information Sources and Services in Social and Management Sciences', 'Information Behaviour' ),
			array( 'LIS 328', 'Information Sources and Services in Science and Technology', 'Information Behaviour' ),
			array( 'LIS 329', 'Industrial Practice / SIWES', 'Information Management' ),
			array( 'LIS 333', 'Automation of Libraries and Information Centres', 'Digital Libraries' ),
		),
		'400 Level' => array(
			array( 'LIS 421', 'Internet Information Resources', 'Information Retrieval' ),
			array( 'LIS 422', 'Library Administration', 'Information Management' ),
			array( 'LIS 423', 'Academic, Research and Special Libraries', 'Research Support and Scholarly Communication' ),
			array( 'LIS 424', 'National, State and Public Libraries', 'School and Public Librarianship' ),
			array( 'LIS 425', 'Entrepreneurship in Information Services', 'Information Management' ),
			array( 'LIS 426', 'Introduction to Information Ethics', 'Artificial Intelligence and Information' ),
			array( 'LIS 427', 'Information and Gender Studies', 'Information Behaviour' ),
			array( 'LIS 429', 'Project', 'Research Support and Scholarly Communication' ),
		),
	);
}

/** Official admission requirements (points for the admission cards). */
function tl_official_admission() {
	return array(
		'utme' => "Five O’Level credits at one sitting, or six at two sittings\nCredits must include English Language, Mathematics and three other relevant Arts, Science or Social Science subjects\nUTME: Use of English plus any three subjects\nMeet the university’s post-UTME screening requirements",
		'de'   => "At least two A’Level passes, or NCE (Merit)\nOr a Diploma in Library Studies from a recognised institution with at least Upper Credit\nO’Level credits as for UTME candidates\nDirect Entry candidates start at 200 level",
	);
}

/**
 * Imports the official records and retires sample lecturers and their sample publications.
 */
function tl_import_official() {
	tl_import_official_profiles();
	foreach ( tl_official_staff() as $s ) {
		$id = tl_demo_insert( 'tl_person', $s[0], array( 'menu_order' => $s[3] ), array( 'rank' => $s[1], 'position' => $s[2], 'featured' => 'Head of Department' === $s[2] ? '1' : '' ), array( 'tl_group' => array( 'Lecturers' ) ) );
		delete_post_meta( $id, '_tl_demo' ); // Official record.
	}
	// Courses: official undergraduate list replaces sample undergraduate courses.
	$ug_levels = array( '100 Level', '200 Level', '300 Level', '400 Level' );
	foreach ( get_posts( array( 'post_type' => 'tl_course', 'numberposts' => -1, 'meta_key' => '_tl_demo', 'meta_value' => '1', 'tax_query' => array( array( 'taxonomy' => 'tl_level', 'field' => 'name', 'terms' => $ug_levels ) ) ) ) as $c ) { // phpcs:ignore WordPress.DB.SlowDBQuery
		wp_delete_post( $c->ID, true );
	}
	$order = 0;
	foreach ( tl_official_courses() as $level => $courses ) {
		foreach ( $courses as $c ) {
			$found = get_posts( array( 'post_type' => 'tl_course', 'numberposts' => 1, 'meta_key' => '_tl_code', 'meta_value' => $c[0], 'fields' => 'ids' ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
			if ( $found ) {
				continue;
			}
			$id = tl_demo_insert( 'tl_course', $c[0] . ' ' . $c[1], array( 'post_title' => $c[1], 'menu_order' => $order++ ), array( 'code' => $c[0] ), array( 'tl_level' => array( $level ), 'tl_area' => array( $c[2] ) ) );
			delete_post_meta( $id, '_tl_demo' );
		}
	}
	// Sample lecturers (invented names) and items that name them are taken off the public site.
	// One sample former HOD stays on the History page as an example; "Remove sample records" deletes it.
	$keep = get_posts( array( 'post_type' => 'tl_person', 'title' => 'Dr. A. B. Adeyemi', 'post_status' => 'any', 'numberposts' => 1, 'fields' => 'ids', 'meta_key' => '_tl_demo', 'meta_value' => '1' ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
	if ( $keep && ! get_option( 'tl_demo_hod_shown' ) ) {
		wp_update_post( array( 'ID' => $keep[0], 'post_status' => 'publish' ) );
		update_option( 'tl_demo_hod_shown', 1, false );
	}
	$sample = array();
	foreach ( get_posts( array( 'post_type' => 'tl_person', 'numberposts' => -1, 'post_status' => 'publish', 'post__not_in' => $keep, 'meta_key' => '_tl_demo', 'meta_value' => '1', 'tax_query' => array( array( 'taxonomy' => 'tl_group', 'field' => 'slug', 'terms' => array( 'lecturers', 'former-heads-of-department' ) ) ) ) ) as $p ) { // phpcs:ignore WordPress.DB.SlowDBQuery
		$sample[] = $p->post_title;
		wp_update_post( array( 'ID' => $p->ID, 'post_status' => 'draft' ) );
	}
	foreach ( get_posts( array( 'post_type' => array( 'tl_publication', 'tl_achievement' ), 'numberposts' => -1, 'post_status' => 'publish', 'meta_key' => '_tl_demo', 'meta_value' => '1' ) ) as $p ) { // phpcs:ignore WordPress.DB.SlowDBQuery
		if ( 'tl_publication' === $p->post_type || in_array( trim( tl_meta( 'person_name', $p->ID ) ), $sample, true ) ) {
			wp_update_post( array( 'ID' => $p->ID, 'post_status' => 'draft' ) );
		}
	}
	// Admission FAQs follow the official requirements.
	$faq = array(
		'What UTME subjects and O’Level results do I need?' => 'Five O’Level credits at one sitting, or six credits at two sittings, including English Language, Mathematics and three other relevant Arts, Science or Social Science subjects. In the UTME you take Use of English plus any three subjects. Requirements can change each year, so always confirm on the official TASUED admissions page.',
		'Can I get into LIS through Direct Entry?'          => 'Yes. You need at least two A’Level passes or an NCE (Merit), or a Diploma in Library Studies from a recognised institution with at least an Upper Credit, plus the O’Level requirements. Direct Entry candidates usually start at 200 level.',
		'What will I study in each level?'                  => '100 Level covers the foundations: information users, reference sources, bibliography, the history of libraries and information technology. 200 Level introduces organisation of knowledge, knowledge management, database management, digital libraries and indigenous knowledge. 300 Level covers research methods, archives and records, indexing and metadata, information literacy and your SIWES placement (LIS 329). 400 Level includes library administration, internet resources, information ethics, entrepreneurship and your final-year project (LIS 429). See Curriculum by Level for every course.',
	);
	foreach ( $faq as $q => $a ) {
		$f = get_posts( array( 'post_type' => 'tl_faq', 'title' => $q, 'numberposts' => 1 ) );
		if ( $f && tl_is_demo( $f[0]->ID ) ) {
			wp_update_post( array( 'ID' => $f[0]->ID, 'post_content' => $a ) );
		}
	}
	$prof = (array) get_option( 'tl_profile', array() );
	if ( empty( $prof['faculty'] ) || 'Faculty of Education' === $prof['faculty'] ) {
		$prof['faculty'] = 'College of Specialised and Professional Education (COSPED)';
		update_option( 'tl_profile', $prof );
	}
}

/**
 * General studies (GNS) and entrepreneurship (ENT) courses run by CENVOS (tasued.edu.ng/cenvos/).
 */
function tl_official_general_courses() {
	return array(
		'100 Level' => array(
			array( 'GNS 111', 'Introduction to Logic and Philosophy', 'Required' ),
			array( 'GNS 121', 'Philosophy of Science', 'Required' ),
			array( 'ENT 121', 'General Management and Human Resources', 'Required' ),
		),
		'200 Level' => array(
			array( 'GNS 212', 'Use of English', 'Required' ),
			array( 'GNS 213', 'Nigerian Cultures and Citizenship Education', 'Required' ),
			array( 'GNS 221', 'Introduction to Computer Appreciation and Application', 'Required' ),
			array( 'GNS 222', 'Land Use and General Agriculture', 'Required' ),
			array( 'ENT 221', 'Entrepreneurship and Business Management', 'Required' ),
		),
		'300 Level' => array( array( 'ENT 321', 'Accounting for Business Management', 'Required' ) ),
		'400 Level' => array( array( 'ENT 421', 'Investments, Marketing and Purchasing', 'Required' ) ),
	);
}

/**
 * Vocational studies (VOS) skills, each taken at 100 and 400 level (tasued.edu.ng/cenvos/).
 */
function tl_official_vos() {
	return array(
		array( 'VOS 111 / 411', 'Fashion Design and Accessory', 'Designing, cutting and sewing clothes and making fashion accessories.' ),
		array( 'VOS 112 / 412', 'Catering and Confectionaries', 'Food preparation, baking, small chops and running a catering service.' ),
		array( 'VOS 113 / 413', 'Textile Designing', 'Tie-and-dye, adire, batik and fabric printing.' ),
		array( 'VOS 114 / 414', 'Computer Servicing and Maintenance', 'Assembling, repairing and maintaining computers and installing software.' ),
		array( 'VOS 115 / 415', 'Woodwork', 'Making furniture and wooden products with hand and power tools.' ),
		array( 'VOS 116 / 416', 'Fruit Juice, Beverages and Non-Alcoholic Drinks', 'Producing, packaging and selling juices and soft drinks hygienically.' ),
		array( 'VOS 117 / 417', 'Fish Farming', 'Raising fish in ponds, from fingerlings to market, using the university’s fish ponds and hatchery.' ),
		array( 'VOS 118 / 418 (P)', 'Poultry', 'Raising chickens for eggs and meat, housing, feeding and disease control.' ),
		array( 'VOS 118 / 418 (R)', 'Rabbitry', 'Breeding and raising rabbits for meat and sale.' ),
		array( 'VOS 118 / 418 (B)', 'Beekeeping', 'Keeping bees and harvesting and processing honey and wax.' ),
		array( 'VOS 119 / 419', 'Hairdressing and Cosmetology', 'Hair care, styling, beauty treatments and running a salon.' ),
		array( 'VOS 110 / 410', 'Shoe and Bag Making', 'Designing and making shoes, bags and other leather goods.' ),
	);
}

/**
 * Plain-language descriptions of every course (written by the department website team; check against the official course outlines).
 */
function tl_official_course_descriptions() {
	return array(
		'GNS 111' => 'How to think clearly: the basics of logic, sound arguments and the big questions of philosophy.',
		'GNS 112' => 'How to use a university library and its catalogue, find and cite sources, and study, take notes and prepare for exams effectively.',
		'GNS 121' => 'What science is, how scientific knowledge is produced and tested, and its place in society.',
		'GNS 212' => 'Clear academic and professional English: reading, writing essays and reports, and speaking with confidence.',
		'GNS 213' => 'Nigeria’s peoples, cultures and history, and the rights and duties of good citizenship.',
		'GNS 221' => 'Practical computer skills: operating systems, word processing, spreadsheets, presentations, the internet and email.',
		'GNS 222' => 'How land is used and managed, and the basics of agriculture, with practicals on the university farm.',
		'ENT 121' => 'The basics of managing an organisation and its people: planning, organising, leading and staff welfare.',
		'ENT 221' => 'How to spot a business opportunity, write a business plan and start and run a small business.',
		'ENT 321' => 'Basic bookkeeping and accounts for small businesses: income, expenses, profit and simple financial statements.',
		'ENT 421' => 'Investing, marketing products and services, and buying and managing supplies for a business.',
		'LIS 111' => 'What Library and Information Science is, the history of the profession, the main types of libraries and information centres, and the careers open to LIS graduates.',
		'LIS 112' => 'Who uses information and why: types of library and information users, how their needs differ and how to find out what they need.',
		'LIS 113' => 'An introduction to working as a librarian or information professional: professional bodies (NLA, LRCN), ethics and what the job involves.',
		'LIS 114' => 'How access to information supports community development, health, education, farming and democracy, especially in rural Nigeria.',
		'LIS 115' => 'The different kinds of information resources (books, journals, reports, audio-visual and electronic resources) and how they are produced and used.',
		'LIS 116' => 'Organised visits to academic, public, special and school libraries to see how they are run and the services they offer.',
		'LIS 121' => 'Dictionaries, encyclopaedias, directories, databases and other reference sources, and how librarians use them to answer users’ questions.',
		'LIS 122' => 'An introduction to computers, networks, the internet and other technologies used to manage and share information.',
		'LIS 123' => 'What bibliographies are, the different types, and how to compile one.',
		'LIS 124' => 'How libraries developed from ancient times to the present, in Nigeria, Africa and the rest of the world.',
		'LIS 125' => 'How libraries work with newspapers, radio, television and new media to inform the public.',
		'LIS 126' => 'How computers store and process data: hardware, software, files and databases.',
		'LIS 211' => 'The basics of describing and arranging information resources: cataloguing rules, classification schemes and subject headings.',
		'LIS 212' => 'How organisations capture, share and reuse what their people know.',
		'LIS 213' => 'Designing and using databases to store and retrieve information, with hands-on practice.',
		'LIS 214' => 'Oral traditions and the indigenous knowledge of Nigerian communities, and how to document and preserve them ethically.',
		'LIS 215' => 'Building digital collections and keeping digital and digitised materials usable for the long term.',
		'LIS 216' => 'How information systems store, index and retrieve information, and how to search them effectively.',
		'LIS 217' => 'Management theories and how they apply to running libraries and information centres.',
		'LIS 220' => 'The everyday work of a library: acquisitions, processing, circulation, shelving and stock checking.',
		'LIS 222' => 'The science of information: what information is, how it flows and the theories behind information work.',
		'LIS 223' => 'Setting up and running a school library and media resource centre that supports teaching and reading.',
		'LIS 224' => 'Protecting books, documents and other materials from damage, and repairing them.',
		'LIS 225' => 'Creating and managing web pages and online content for libraries and information services.',
		'LIS 226' => 'Selecting, acquiring, evaluating and weeding a library’s collection to meet users’ needs.',
		'LIS 311' => 'Advanced cataloguing and classification (DDC, LCC, MARC) for print and digital resources.',
		'LIS 312' => 'Managing audio-visual and multimedia collections: films, recordings, images and digital media.',
		'LIS 313' => 'How to plan and carry out research in LIS: research questions, design, sampling, data collection, analysis and reporting. Prepares you for your final-year project.',
		'LIS 314' => 'How books are published, distributed and sold, and the book trade in Nigeria.',
		'LIS 315' => 'Library and information services for people with disabilities and disadvantaged groups, and how to make services accessible.',
		'LIS 316' => 'The principles of managing records and archives through their life cycle, from creation to disposal or permanent preservation.',
		'LIS 317' => 'Editing manuscripts for publication and preparing indexes for books.',
		'LIS 319' => 'Further information technology for libraries: networks, software and emerging technologies.',
		'LIS 320' => 'How to market library and information products and services so that more people use them.',
		'LIS 322' => 'Writing indexes and abstracts, and creating metadata so resources can be found.',
		'LIS 323' => 'Teaching people to find, evaluate and use information responsibly, including online and with AI tools.',
		'LIS 324' => 'Using information technology in libraries and information centres: library systems, databases and online services.',
		'LIS 325' => 'Bibliographies of African and Nigerian publications and how to use them.',
		'LIS 326' => 'Key information sources and services for the humanities: history, languages, religion and the arts.',
		'LIS 327' => 'Key information sources and services for the social and management sciences.',
		'LIS 328' => 'Key information sources and services for science and technology.',
		'LIS 329' => 'Six months of supervised work experience in a library, archive, records office or information centre (SIWES), with a logbook, report and defence.',
		'LIS 333' => 'Planning and introducing computerised systems for library operations such as cataloguing, circulation and acquisitions.',
		'LIS 421' => 'Finding and evaluating information on the internet: search engines, databases, open-access resources and websites.',
		'LIS 422' => 'Administering libraries: planning, budgeting, staffing, policies and leadership.',
		'LIS 423' => 'The aims, users and services of academic, research and special libraries.',
		'LIS 424' => 'National, state and public libraries: their roles, laws and services in Nigeria.',
		'LIS 425' => 'Starting and running businesses that provide information services, such as consultancy, publishing and information brokerage.',
		'LIS 426' => 'Ethical issues in information work: privacy, censorship, intellectual property and equal access.',
		'LIS 427' => 'How gender shapes access to and use of information, and services for women and girls.',
		'LIS 429' => 'An independent research project on an information problem, supervised by a lecturer, written up and defended in the final year.',
	);
}

/**
 * Adds general, entrepreneurship and vocational courses; sets descriptions and status.
 */
function tl_import_official_courses_v2() {
	$desc  = tl_official_course_descriptions();
	$order = 500;
	foreach ( tl_official_general_courses() as $level => $courses ) {
		foreach ( $courses as $c ) {
			$found = get_posts( array( 'post_type' => 'tl_course', 'numberposts' => 1, 'meta_key' => '_tl_code', 'meta_value' => $c[0], 'fields' => 'ids' ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
			if ( ! $found ) {
				$id = tl_demo_insert( 'tl_course', $c[0] . ' ' . $c[1], array( 'post_title' => $c[1], 'menu_order' => $order++ ), array( 'code' => $c[0] ), array( 'tl_level' => array( $level ) ) );
				delete_post_meta( $id, '_tl_demo' );
			}
		}
	}
	foreach ( tl_official_vos() as $i => $v ) {
		$found = get_posts( array( 'post_type' => 'tl_course', 'numberposts' => 1, 'meta_key' => '_tl_code', 'meta_value' => $v[0], 'fields' => 'ids' ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
		if ( ! $found ) {
			$id = tl_demo_insert( 'tl_course', $v[0] . ' ' . $v[1], array( 'post_title' => $v[1], 'menu_order' => 600 + $i ), array( 'code' => $v[0], 'status' => 'Vocational', 'description' => $v[2] ), array( 'tl_level' => array( 'Vocational Studies (VOS)' ) ) );
			delete_post_meta( $id, '_tl_demo' );
		}
	}
	$vos_level = get_term_by( 'name', 'Vocational Studies (VOS)', 'tl_level' );
	if ( $vos_level ) {
		update_term_meta( $vos_level->term_id, 'tl_order', 4 ); // After 400 Level, before postgraduate.
		$pg = get_term_by( 'name', "Master's (MLIS)", 'tl_level' );
		if ( $pg && (int) get_term_meta( $pg->term_id, 'tl_order', true ) <= 4 ) {
			update_term_meta( $pg->term_id, 'tl_order', 5 );
			$phd = get_term_by( 'name', 'PhD', 'tl_level' );
			if ( $phd ) {
				update_term_meta( $phd->term_id, 'tl_order', 6 );
			}
		}
	}
	foreach ( get_posts( array( 'post_type' => 'tl_course', 'numberposts' => -1 ) ) as $c ) {
		$code = tl_meta( 'code', $c->ID );
		if ( isset( $desc[ $code ] ) && ! tl_meta( 'description', $c->ID ) ) {
			update_post_meta( $c->ID, '_tl_description', $desc[ $code ] );
		}
		if ( ! tl_meta( 'status', $c->ID ) ) {
			$status = 0 === strpos( $code, 'VOS' ) ? 'Vocational' : ( 0 === strpos( $code, 'GNS' ) || 0 === strpos( $code, 'ENT' ) ? 'Required' : 'Compulsory' );
			update_post_meta( $c->ID, '_tl_status', $status );
		}
	}
}

/** Section explaining general, entrepreneurship and vocational courses. */
function tl_vos_section( $anchor = 'vocational' ) {
	return tl_at(
		tl_el(
			'tl-text-media',
			array(
				'title'     => 'Vocational, entrepreneurship and general studies',
				'text'      => '<p>Alongside your LIS courses, every TASUED student takes university-wide courses run by the <strong>Centre for Entrepreneurial and Vocational Studies (CENVOS)</strong>, so that graduates leave with practical skills for self-employment as well as their degree.</p><ul><li><strong>General Studies (GNS)</strong>: logic and philosophy, use of the library, use of English, Nigerian cultures, computer skills and agriculture.</li><li><strong>Entrepreneurship (ENT)</strong>: management, starting a business, accounting and marketing, from 100 to 400 level.</li><li><strong>Vocational Studies (VOS)</strong>: a practical skill such as catering, fashion design, computer servicing, fish farming, beekeeping or textile design, taken at 100 and 400 level.</li></ul><p>To graduate, UTME students must pass at least <strong>three</strong> vocational skill courses and Direct Entry students at least <strong>two</strong>. Graduates receive a <strong>Certificate of Proficiency</strong> in their chosen vocational area.</p>',
				'points'    => "Fashion design, catering, textile design\nComputer servicing and maintenance\nWoodwork, shoe and bag making\nFish farming, poultry, rabbitry, beekeeping\nFruit juice and beverage production\nHairdressing and cosmetology",
				'image'     => tl_img( 'student-leadership-campus.jpg' ),
				'side'      => 'left',
				'btn1_text' => 'About CENVOS',
				'btn1_link' => tl_ext( 'https://tasued.edu.ng/cenvos/' ),
				'tl_bg'     => 'surface',
			)
		),
		$anchor
	);
}

/** Key to the course status labels. */
function tl_course_key() {
	return tl_el( 'tl-cards', array( 'title' => 'What the course labels mean', 'style' => 'line', 'cols' => '4', 'items' => tl_rows( array( tl_card_row( '', 'Compulsory', 'Core LIS courses every student in the department takes.' ), tl_card_row( '', 'Required', 'University general studies (GNS) and entrepreneurship (ENT) courses taken by all TASUED students.' ), tl_card_row( '', 'Elective', 'Courses you choose to suit your interests. The department confirms the electives offered each session.' ), tl_card_row( '', 'Vocational', 'Practical CENVOS skills (VOS). UTME students pass at least three; Direct Entry students at least two.' ) ) ) ) );
}

/**
 * Full lecturer profiles. Awodoyin, Osisanwo and Fajiwe come from the department's
 * earlier site (akotech.org/listasued, October 2026). Adetoro and Simisaye use public
 * sources only: TASUED inaugural lecture reports, Library Philosophy and Practice and UJOLIS.
 * Keys: previous titles to rename, meta fields (one item per line), areas, photo, biography.
 */
function tl_official_profiles() {
	$l = function () {
		return implode( "\n", func_get_args() );
	};
	return array(
		'Dr. Temitope Adeleke Osisanwo'  => array(
			'old'   => array(),
			'image' => 'lecturer-osisanwo.jpg',
			'areas' => array( 'Knowledge Management', 'Research Support and Scholarly Communication', 'Digital Libraries', 'Information Behaviour' ),
			'bio'   => 'Dr. Temitope A. Osisanwo is an Associate Professor of Library and Information Science and Head of Department. He joined the Department of Library and Information Science at TASUED as a lecturer in 2012, and holds a PhD in Information Resources Management from Babcock University (2018). His teaching and research explore how people use information and technology in academic and library environments, with a focus on knowledge management and knowledge sharing, the psychology of information use, digital information resources and open educational resources, information behaviour, and emerging technologies, including artificial intelligence, in learning, research and library services.',
			'meta'  => array(
				'rank'         => 'Associate Professor',
				'email'        => 'osisanwota@tasued.edu.ng',
				'education'    => $l( 'PhD, Information Resources Management, Babcock University (2018)', 'M.IRM (ICT), Information Resources Management, Babcock University (2012)', 'B.Ed., Guidance and Counselling Psychology, University of Ilorin (2004)', 'NCE, Biology/Chemistry, Adeyemi College of Education (1999)' ),
				'interests'    => $l( 'Knowledge management practices', 'Psychology of information', 'Information technology use', 'Open educational resources', 'Scholarly communication', 'Academic librarianship' ),
				'courses'      => $l( 'LIS 114 Information and Community Development', 'LIS 122 Introduction to Information Technologies', 'LIS 126 Computer Systems and Data Processing', 'LIS 323 Information Literacy', 'LIS 212 Introduction to Knowledge Management' ),
				'publications' => $l(
					'Adegbilero-Iwari, I., Osisanwo, T. A., & Awonusi, S. O. (2026). Social media use affects teaching effectiveness of library schools lecturers in Southwest, Nigeria. Open Information Science, 10(1), 20250034. https://doi.org/10.1515/opis-2025-0034',
					'Osisanwo, T. A., & Dasaolu, O. O. (2026). Metadata knowledge and the use of institutional repositories by librarians in university libraries in South West Nigeria. Bayero Journal of Library and Information Science, 6(2), 229–250.',
					'Rafiu, W. K., Osisanwo, T. A., & Olutoki, A. E. (2026). Knowledge of use of open educational resources (OERs) by lecturers in federal universities in Southwest, Nigeria. Communicate: Journal of Library and Information Science, 28(1), 193–209.',
					'Simisaye, A. O., Awodoyin, A. F., Osisanwo, T. A., & Olutoki, A. E. (2026). Awareness, knowledge, and attitude towards predatory journals among early career lecturers (ECLs) in Tai Solarin Federal University of Education. Lokoja Journal of Information Science Research, 4(1), 184–205.',
					'Sodipe, O. M., Osisanwo, T. A., Adeyeoye, O. I., & Dasaolu, O. O. (2026). Digital resource acquisition as a determinant of collection development in academic libraries in Ogun State. Bayero Journal of Library and Information Science, 6(2), 312–330.',
					'Osisanwo, T. A., Simisaye, A. O., Awonusi, S. O., & Adegbilero-Iwari, I. (2025). Knowledge utilisation in teaching effectiveness among lecturers in library schools in Southwest, Nigeria. African Journal of Library, Archives and Information Science, 35(2), 59–71.',
					'Osisanwo, T. A., Ogunbanjo, B., & Adeyeni, M. T. (2025). Organizational culture and knowledge sharing practices among academic staff in library schools in Southwest Nigeria. Communicate: Journal of Library and Information Science, 27(1), 39–54.',
					'Osisanwo, T. A., Olaniyi, I., & Sowale, O. (2025). Motivation of library and information science students in sharing online fake news and misinformation in two universities in South-West, Nigeria. Nigerian School Library Journal, 24(1), 12–29.',
					'Osisanwo, T. A. (2025). Research competence and use of open educational resources by lecturers in federal universities in Southwest, Nigeria. Nigerian School Library Journal, 24(1), 3–18.',
					'Osisanwo, T. A. (2025). Disciplinary differences, gender on the use of academic networks as perceived by postgraduate students of Tai Solarin University of Education, Ijagun. Journal of Science and Information Technology, 19(1), 291–303.',
					'Osisanwo, T. A., Simisaye, A. O., Adegbilero-Iwari, I., & Awonusi, S. O. (2025). Pattern of knowledge creation on teaching effectiveness among lecturers in library schools in Southwest, Nigeria. Àgídìgbo: ABUAD Journal of the Humanities, 13(1), 348–363.',
					'Osisanwo, T. A., Bello, S. B., & Idowu, T. A. (2025). Perceived usefulness of remote learning platforms among distance learners in South-West universities in Nigeria. Lafia Journal of Library and Information Science, 7(1), 133–149.',
					'Osisanwo, T. A., Simisaye, A. O., & Esun, J. K. (2024). Computer self-efficacy, computer playfulness as determinants of academic performance of library and information science undergraduates in web publishing course in Tai Solarin University of Education, Ijagun. Journal of Science and Information Technology, 18(2), 202–215.',
					'Osisanwo, T. A., & Afolabi, O. E. (2024). Information literacy skills and perceived ease of use of EDUTAMS for educational activities by secondary school teachers in Ogun State. Global Review of Library and Information Science, 20(1), 83–102.',
					'Osisanwo, T. A., & Olutoki, A. E. (2024). Perceived ease of use of innovative library practices for service delivery by librarians in public institutions in Ogun State. The Catalyst Journal of Library and Information Literacy, 3(1), 174–188.',
					'Simisaye, A. O., Osisanwo, T. A., & Adeyeoye, O. I. (2024). Availability and utilisation of library resources and services by students and faculty of Tai Solarin University of Education. UNIZIK Journal of Research in Library and Information Science, 8(1&2). https://journals.unizik.edu.ng/ujolis/article/view/5378',
					'Osisanwo, T. A., & Kanu, I. G. (2022). Technology literacy and research productivity of academic staff of selected private universities in Ogun State, Nigeria. Communicate: Journal of Library and Information Science, 24(2).',
					'Osisanwo, T., & Josephs, O. (2020). Web search skills and use of online information resources by library and information science undergraduates of a Nigerian university of education. Nigerian School Library Journal, 19(1), 24–39.',
					'Awodoyin, A., Adetoro, N., & Osisanwo, T. (2017). Self-efficacy and new technology adoption and use among trainee mid-wives in Ijebu-Ode, Nigeria. Education and Information Technologies, 22(4), 1911–1925. https://doi.org/10.1007/s10639-016-9524-7',
					'Awodoyin, A., Osisanwo, T., Adetoro, N., & Adeyemo, I. (2016). Knowledge sharing behaviour pattern analysis of academic librarians in Nigeria. Journal of Balkan Libraries Union, 4(1), 12–19. https://doi.org/10.16918/bluj.39024',
					'Yaya, J. A., Achonna, A. U., & Osisanwo, T. (2014). Competitive intelligence: A tool for effective job performance in academic library. Sky Journal of Educational Research, 2(4), 20–27.'
				),
				'projects'     => $l( 'Knowledge sharing cultures in Nigerian universities', 'University libraries and research support services' ),
				'memberships'  => $l( 'Nigerian Library Association (NLA)', 'International Federation of Library Associations and Institutions (IFLA)' ),
				'awards'       => $l( 'Faculty Research Excellence Award, 2024', 'University Staff Development Grant, 2022' ),
				'supervises'   => '1',
				'scholar'      => 'https://scholar.google.com/citations?user=7oaCaeoAAAAJ&hl=en',
				'orcid'        => 'https://orcid.org/0000-0003-2277-873X',
				'researchgate' => 'https://www.researchgate.net/profile/Temitope-Osisanwo',
				'linkedin'     => 'https://www.linkedin.com/in/temitope-osisanwo-a836a9344/',
			),
		),
		'Dr. Anuoluwa Feyikemi Awodoyin' => array(
			'old'   => array( 'Anuoluwa Feyikemi Awodoyin' ),
			'image' => 'lecturer-awodoyin.jpg',
			'areas' => array( 'Information Literacy', 'Knowledge Management', 'Digital Libraries', 'Information Behaviour', 'Indigenous Knowledge' ),
			'bio'   => 'Dr. Anuoluwa F. Awodoyin is an Associate Professor of Library and Information Science. She joined the Department of Library and Information Science at TASUED as a lecturer in 2012, after working as an IT officer in industry. Her teaching and research focus on LIS education, information technology, knowledge sharing, reference services and information literacy. Recent work examines how well LIS curricula prepare graduates for the Fourth Industrial Revolution, including the Internet of Things and the ICT skills employers expect, alongside students’ social media competence, research self-efficacy, and how lecturers and librarians use digital information resources, remote teaching platforms and knowledge-sharing tools.',
			'meta'  => array(
				'rank'         => 'Associate Professor',
				'email'        => 'awodoyinaf@tasued.edu.ng',
				'education'    => $l( 'PhD, Library and Information Science, University of Ilorin, Nigeria', 'MLIS, Library and Information Studies, University of Ibadan, Nigeria', 'B.IRM (Hons), Information Resources Management, Babcock University, Ilishan-Remo, Nigeria' ),
				'interests'    => $l( 'Library and information science education', 'Information technology and emerging technologies', 'Knowledge sharing and knowledge management', 'Reference and information services', 'Information literacy', 'Technology adoption and use', 'Research skills and research competencies', 'User studies', 'Indigenous knowledge' ),
				'courses'      => $l( 'LIS 121 Reference and Information Sources and Services', 'LIS 323 Information Literacy', 'Technology Adoption and Use' ),
				'publications' => $l(
					'Awodoyin, A. F., Osisanwo, T. A., Simisaye, A. O., & Fajiwe, O. T. (2026). Comparative analysis of innovative preparedness of library schools in Nigeria and abroad for the Fourth Industrial Revolution (4IR). Journal of Library and Information Management, Technology, Education, 3(6). https://doi.org/10.5281/zenodo.23351422',
					'Awodoyin, A. F., Olumide, I., & Okiki, O. C. (2026). Social media use and competence among library and information science undergraduates in South West, Nigeria. University of Arusha Academic Journal, 281. https://doi.org/10.69713/uoaaj2026v04i03.20',
					'Simisaye, A. O., Awodoyin, A. F., Osisanwo, T. A., & Olutoki, A. E. (2026). Awareness, knowledge, and attitude towards predatory journals among early career lecturers (ECLs) in Tai Solarin Federal University of Education. Lokoja Journal of Information Science Research, 4(1), 184–205.',
					'Awodoyin, A. F., Simisaye, A. O., Osisanwo, T. A., & Afolabi, O. E. (2026). Availability, accessibility and utilisation of sex education information resources among undergraduates in a Nigerian university of education. Journal of Science and Information Technology.',
					'Awodoyin, A. F., & Olaniyi, I. (2025). Behavioural intention of library and information science educators to use emerging technologies. Samaru Journal of Information Studies, 25(2).',
					'Awodoyin, A. F., Fajiwe, O. T., Subair, R. E., & Adegbilero-Iwari, I. (2025). Information literacy skills and digital information resources use by science lecturers in federal universities in Southwest, Nigeria. Journal of Science and Information Technology, 19(1), 257–272. https://journals.tasued.edu.ng/index.php/josit/article/view/196',
					'Awodoyin, A. F., & Ibikunle, O. R. (2024). Librarian’s core competencies expectations in service delivery: A comprehensive examination using American Library Association (ALA) guidelines in university libraries. Global Review of Library and Information Science, 20(2), 75–97.',
					'Awodoyin, A. F., Ojo, S., & Idowu, T. A. (2024). Facebook literacy and Facebook information sharing behaviour of library and information science (LIS) undergraduates in universities in South-West, Nigeria. Adeleke University Journal of Business and Social Sciences, 4(1), 176–193.',
					'Awodoyin, A. F., Olutoki, A. E., & Osoba, M. A. (2024). Research self-efficacy as correlates of research competence of library and information science postgraduate students in selected universities in South-West, Nigeria. Communicate: Journal of Library and Information Science, 26(1), 19–36.',
					'Awodoyin, A. F., & Akinlabi, O. D. (2024). Knowledge sharing behaviour pattern analysis of postgraduate students in universities in South-West, Nigeria. The Catalyst Journal of Library and Information Literacy, 3(1), 15–29.',
					'Awodoyin, A. F., & Fajiwe, O. T. (2024). Utilisation of remote teaching platforms by science lecturers in some selected federal universities in South-West, Nigeria. UNIZIK Journal of Research in Library and Information Science, 8(1&2), 86–100. https://journals.unizik.edu.ng/index.php/ujolis/article/view/5380',
					'Awodoyin, A., & Okiki, O. C. (2023). Integrating Internet of Things (IoT) into library and information science (LIS) school’s curriculum in selected universities in Nigeria. Folia Toruniensia, 23, 97–117. https://doi.org/10.12775/ft.2023.005',
					'Awodoyin, A. F. (2023). ICT competency of library and information science undergraduates: Examining workplace requirements and curriculum response to the skills gap in a Nigerian university of education. Lafia Journal of Library and Information Science, 3(1), 57–71.',
					'Awodoyin, A. F., Simisaye, A. O., Osisanwo, T. A., & Adeyeoye, O. I. (2023). Awareness and use of emerging tools for knowledge sharing as perceived by library and information science educators in selected library schools in South-West, Nigeria. Lafia Journal of Library and Information Science, 4(1), 38–55.',
					'Awodoyin, A. F., & Ogungbade, A. O. (2023). Technophobia and use of social media by undergraduates in South-West, Nigeria. UNIZIK Journal of Research in Library and Information Science, 7, 32–46.',
					'Awodoyin, A. F., & Okiki, O. C. (2022). Perceived self-efficacy and information literacy skills as influencing factors for reference service delivery in academic libraries, South-West, Nigeria. Communicate: Journal of Library and Information Science, 24(2).',
					'Awodoyin, A. F., & Ojo, O. (2021). Sustainable development goals attainment: Examining librarians’ awareness and perception in selected university libraries in Ogun State, Nigeria. Samaru Journal of Information Studies, 21(1), 24–37.',
					'Awodoyin, A., Adetoro, N., & Oke, P. (2020). Perceived research skills of graduating library and information science (LIS) undergraduates in a Nigerian university of education. Library Philosophy and Practice, 1–23.',
					'Awodoyin, A., & Aina, L. O. (2018). An analysis of quality reference services delivery as perceived by undergraduates in selected university libraries in South-West, Nigeria. Library Philosophy and Practice.',
					'Simisaye, A., Salisu, T., & Awodoyin, A. (2018). Developing innovative services in libraries and information centres in Nigeria. Nigerian Libraries, 51(1), 24–39.',
					'Simisaye, A. O., Awodoyin, A. F., & Osisanwo, T. O. (2018). Influence of gender on satisfaction of library school students with SIWES in Tai Solarin University of Education. Middlebelt Journal of Library and Information Science, 16.',
					'Awodoyin, A., Adetoro, N., & Osisanwo, T. (2017). Self-efficacy and new technology adoption and use among trainee mid-wives in Ijebu-Ode, Nigeria. Education and Information Technologies, 22(4), 1911–1925. https://doi.org/10.1007/s10639-016-9524-7',
					'Awodoyin, A., Osisanwo, T., Adetoro, N., & Adeyemo, I. (2016). Knowledge sharing behaviour pattern analysis of academic librarians in Nigeria. Journal of Balkan Libraries Union, 4(1), 12–19. https://doi.org/10.16918/bluj.39024'
				),
				'projects'     => $l( 'LIS undergraduate learning styles and collaborative tools utilisation in selected library schools in Southwest Nigeria (conference paper, December 2025, with Ganiyat Adijolola Salawudeen and Monisola Adebanke Osoba)' ),
				'memberships'  => $l( 'Certified Librarian of Nigeria (CLN)', 'National Association of Library and Information Science Educators (NALISE)', 'Association for Information Science and Technology (ASIS&T)' ),
				'awards'       => $l( 'Carnegie-funded grant for young library and information science professionals in Africa, Department of Information Science, University of Pretoria, 2014', 'Carnegie-funded grant for young library and information science professionals in Africa, Department of Information Science, University of Pretoria, 2019', 'CODATA-RDA School of Research Data Science scholarship, South Africa, 2021' ),
				'supervises'   => '1',
				'scholar'      => 'https://scholar.google.com/citations?hl=en&user=YRG0ajQAAAAJ',
				'orcid'        => 'https://orcid.org/0000-0001-9530-7328',
				'researchgate' => 'https://www.researchgate.net/profile/Anuoluwa-Awodoyin',
				'linkedin'     => 'https://ng.linkedin.com/in/anuoluwa-f-awodoyin-00428244',
			),
		),
		'Fajiwe Olabode Thomas'          => array(
			'old'   => array(),
			'image' => 'lecturer-fajiwe.jpg',
			'areas' => array( 'Cataloguing and Metadata', 'Information Literacy', 'Artificial Intelligence and Information', 'Digital Libraries' ),
			'bio'   => 'Fajiwe Olabode Thomas is a Library and Information Science educator whose teaching and research focus on cataloguing, classification, information literacy, and digital information resources. His work explores how information professionals organise and provide access to knowledge, with growing research interests in artificial intelligence, digital scholarship, and emerging technologies in academic libraries. Before joining the Department he worked as an academic librarian at Afe Babalola University, Ado-Ekiti. His recent studies look at automated cataloguing systems and cataloguing efficiency, librarians’ technology skills and computer self-efficacy in medical libraries, and how prepared library schools are for the Fourth Industrial Revolution.',
			'meta'  => array(
				'rank'         => 'Assistant Lecturer',
				'email'        => 'fajiweot@tasued.edu.ng',
				'education'    => $l( 'PhD, Library and Information Science (in progress), Tai Solarin Federal University of Education, Nigeria', 'MLIS, Library and Information Science, Tai Solarin University of Education, Nigeria', 'M.Ed., Physics Education, University of Ibadan, Nigeria', 'B.Ed., Physics/Mathematics, Tai Solarin College of Education, Nigeria' ),
				'interests'    => $l( 'Cataloguing and classification', 'Knowledge organisation and information access', 'Information literacy', 'Digital information resources', 'Artificial intelligence in libraries', 'Digital scholarship and emerging technologies' ),
				'courses'      => $l( 'LIS 115 Introduction to Library and Information Resources', 'LIS 124 History of Libraries and Information Centres', 'LIS 313 Research Methods in Library and Information Science' ),
				'publications' => $l(
					'Awodoyin, A. F., Osisanwo, T. A., Simisaye, A. O., & Fajiwe, O. T. (2026). Comparative analysis of innovative preparedness of library schools in Nigeria and abroad for the Fourth Industrial Revolution (4IR). Journal of Library and Information Management, Technology, Education, 3(6). https://doi.org/10.5281/zenodo.23351422',
					'Dasaolu, O. O., Adeyeoye, O. I., Fajiwe, O. T., & Sodipe, O. M. (2026). Librarians’ technology skills, computer self-efficacy and service delivery in selected medical libraries in South-West Nigeria [Preprint]. Zenodo. https://doi.org/10.5281/zenodo.22723227',
					'Sodipe, O. M., Bamgbose, A. A., Fajiwe, O. T., Mabawonku, T. O., & Rafiu, W. K. (2025). Assessing the impact of automated cataloguing systems on cataloguing efficiency in academic libraries in South-West, Nigeria. Communicate: Journal of Library and Information Science. https://doi.org/10.5281/zenodo.18957124',
					'Awodoyin, A. F., Fajiwe, O. T., Subair, R. E., & Adegbilero-Iwari, I. (2025). Information literacy skills and digital information resources use by science lecturers in federal universities in Southwest, Nigeria. Journal of Science and Information Technology, 19(1), 257–272. https://journals.tasued.edu.ng/index.php/josit/article/view/196',
					'Awodoyin, A. F., & Fajiwe, O. T. (2024). Utilisation of remote teaching platforms by science lecturers in some selected federal universities in South-West, Nigeria. UNIZIK Journal of Research in Library and Information Science, 8(1&2), 86–100. https://journals.unizik.edu.ng/index.php/ujolis/article/view/5380',
					'Fajiwe, O. T., Subair, R. E., Enamudu, A. I., Omonagbe, C. O., & Ogungbemile, A. E. (2023). Influence of librarians attitude toward cataloguing and classification in academic libraries. Library Philosophy and Practice, Article 7795. https://scholarworks.sjsu.edu/libphilprac/7795/'
				),
				'projects'     => $l( 'Artificial intelligence literacy, digital agility and digital scholarship among professional librarians in Southwest Nigeria: an ongoing study of how AI tools, AI literacy and digital agility influence librarians’ participation in digital research and scholarly activities.' ),
				'memberships'  => $l( 'Librarians’ Registration Council of Nigeria (LRCN)', 'Nigerian Library Association (NLA), Cataloguing, Classification and Indexing Section' ),
				'scholar'      => 'https://scholar.google.com/scholar?hl=en&q=Fajiwe+Olabode+Thomas',
				'orcid'        => 'https://orcid.org/0000-0002-2676-0003',
			),
		),
		'Prof. Adeniran Abimbola Adetoro' => array(
			'old'   => array(),
			'image' => '',
			'areas' => array( 'Information Behaviour', 'School and Public Librarianship', 'Research Support and Scholarly Communication', 'Information Literacy' ),
			'bio'   => 'Professor Niran (Adeniran Abimbola) Adetoro is a Professor of Library and Information Science (Social Informatics) and the pioneer Head of the Department of Library and Information Science at TASUED, where he has taught since 2005. For many years he has researched the information behaviour of user groups in Nigeria: technology use and information use by different categories of users, including disadvantaged groups and especially persons with visual impairment, and the psychology of information use. His inaugural lecture, the 14th in the University’s series (2023), was titled “Information Use Phenomenon: Unlocking Its Techno-Psychological Nexuses and Dilemma of the Excluded”. He was Director of Academic Planning and Quality Assurance at TASUED (2015–2023) and Vice-Chancellor of Gerar University of Medical Sciences (2023–2025). He has coordinated TASUED trainings in technology integration in education and chaired the management board of the University’s EdTech Centre of Excellence. He was Visiting Associate Professor at the Department of Library, Archival and Information Studies, University of Ibadan (2015–2016), is Editor-in-Chief of Gateway Information Journal of the Nigerian Library Association, and has served on NUC accreditation and resource verification teams to several Nigerian universities.',
			'meta'  => array(
				'education'    => $l( 'PhD, Library, Archival and Information Studies, University of Ibadan (2009)' ),
				'interests'    => $l( 'Social informatics', 'Information technology use by different user groups', 'Psychology of information use', 'Information services to persons with visual impairment', 'Open access and scholarly communication', 'Library information system security' ),
				'publications' => $l(
					'Adegbilero-Iwari, I., & Adetoro, N. (2026). Use characteristics of indexed scholarly communication venues (ISCVs): The case of library and information science scholars in Nigeria. The International Information & Library Review. https://doi.org/10.1080/10572317.2026.2736417',
					'Oyedokun, S. O., & Adetoro, N. (2024). Open source software use characteristics among library personnel in southwest Nigerian universities. Information Development. https://doi.org/10.1177/02666669241289917',
					'Adegbilero-Iwari, I., Adetoro, N., & Salawu, I. K. (2023). The open access movement and its march in Africa. African Journal of Library, Archives and Information Science, 33(2), 115–129. https://doi.org/10.4314/ajlais.v33i2.1',
					'Adetoro, N. (2023). Information use phenomenon: Unlocking its techno-psychological nexuses and dilemma of the excluded (14th Inaugural Lecture). Tai Solarin University of Education Press.',
					'Ayanbode, O. F., & Adetoro, N. (2021). Librarians’ management of COVID-19 information glut on social media: A study of information censorship, evaluation, use and dissemination in Ogun State, Nigeria. Journal of Hospital Librarianship, 21(4), 328–347. https://doi.org/10.1080/15323269.2021.1982256',
					'Okike, B. O. I., & Adetoro, N. (2019). Securing the information systems of libraries and the influence of tech-skills of librarians and users. Education and Information Technologies, 24(2), 1583–1602. https://doi.org/10.1007/s10639-018-9842-z',
					'Ayeni, P. O., & Adetoro, N. (2017). Growth of predatory open access journals: Implication for quality assurance in library and information science research. Library Hi Tech News, 34(1), 17–22. https://doi.org/10.1108/LHTN-10-2016-0046',
					'Awodoyin, A., Adetoro, N., & Osisanwo, T. (2017). Self-efficacy and new technology adoption and use among trainee mid-wives in Ijebu-Ode, Nigeria. Education and Information Technologies, 22(4), 1911–1925. https://doi.org/10.1007/s10639-016-9524-7',
					'Awodoyin, A., Osisanwo, T., Adetoro, N., & Adeyemo, I. (2016). Knowledge sharing behaviour pattern analysis of academic librarians in Nigeria. Journal of Balkan Libraries Union, 4(1), 12–19.',
					'Adetoro, N. (2015). Non-governmental organization (NGO) libraries for the visually impaired in Nigeria: Alternative format use and perception of information services. Journal of Information Science Theory and Practice, 3(1), 40–49. https://doi.org/10.1633/JISTAP.2015.3.1.3',
					'Adetoro, N. (2012). Alternative format preferences among secondary school visually impaired students in Nigeria. Journal of Librarianship and Information Science, 44(2), 90–96. https://doi.org/10.1177/0961000611435139',
					'Adetoro, N. (2010). Reading interest and information needs of persons with visual impairment in Nigeria. South African Journal of Libraries and Information Science, 76(1), 49–56. https://doi.org/10.7553/76-1-85',
					'Adetoro, N., Simisaye, A. O., & Oyefuga, A. B. (2010). Relationship between perceived self-efficacy and information literacy among library and information science undergraduates in a Nigerian university of education. IFE PsychologIA, 18(2), 172–191. https://doi.org/10.4314/ifep.v18i2.56758'
				),
				'memberships'  => $l( 'Chartered Librarian, Librarians’ Registration Council of Nigeria (LRCN)', 'National Association of Library and Information Science Educators (NALISE)', 'Association for Information Science and Technology (ASIS&T)', 'Editor-in-Chief, Gateway Information Journal (Nigerian Library Association)', 'Member, National Universities Commission (NUC) accreditation and resource verification teams' ),
				'supervises'   => '1',
				'scholar'      => 'https://scholar.google.com/citations?user=GCa07KEAAAAJ&hl=en',
				'orcid'        => 'https://orcid.org/0000-0002-1828-0317',
				'researchgate' => 'https://www.researchgate.net/profile/Niran-Adetoro',
				'linkedin'     => 'https://ng.linkedin.com/in/niran-adetoro-63320216',
				'scopus'       => 'https://www.scopus.com/authid/detail.uri?authorId=24342674100',
				'academia'     => 'https://tasu.academia.edu/niranadetoro',
			),
		),
		'Prof. Ahmed Olakunle Simisaye'  => array(
			'old'   => array(),
			'image' => '',
			'areas' => array( 'Information Literacy', 'Information Behaviour', 'Research Support and Scholarly Communication', 'Digital Libraries' ),
			'bio'   => 'Professor Ahmed Olakunle Simisaye is a Professor of Library and Information Science at TASUED. Before joining the University he worked for the Lagos State Government as a librarian in reference and information services from 1994 to 2008, rising to Assistant Chief Librarian. He holds a PhD in Information Resources Management from Babcock University, an MLIS from the University of Ibadan and a B.A. in Library Science from Bayero University, Kano. His research covers information literacy, information use, the research productivity of academic staff, the marketing of library and information services and entrepreneurship in LIS, and the application of information technology in libraries and information centres. He has also published on reading and library use in schools, open educational resources, and citation analysis of LIS literature.',
			'meta'  => array(
				'email'        => 'simisayyeao@tasued.edu.ng',
				'education'    => $l( 'PhD, Information Resources Management, Babcock University (2016)', 'MLIS, Library, Archival and Information Studies, University of Ibadan (2000)', 'B.A. (Library Science), Bayero University, Kano (1993)' ),
				'interests'    => $l( 'Information literacy', 'Research productivity of academic staff', 'Marketing of library and information services', 'Entrepreneurship in library and information science', 'Application of information technology in libraries', 'Information use', 'Use of academic library resources and services' ),
				'publications' => $l(
					'Bello, M. A., & Simisaye, A. O. (2026). Leadership styles and continuous professional development impacts (CPDI) in university libraries in Southwest Nigeria. Journal of Library Administration, 66(4), 350–374. https://doi.org/10.1080/01930826.2026.2655039',
					'Solomon, R. O., Simisaye, A. O., & Ayanbode, O. F. (2026). Digital literacy skills and utilisation of online reproductive health information among child-bearing women in Ogun State, Nigeria. Education for Information. https://doi.org/10.1177/01678329261456186',
					'Simisaye, A. O., Awodoyin, A. F., Osisanwo, T. A., & Olutoki, A. E. (2026). Awareness, knowledge, and attitude towards predatory journals among early career lecturers (ECLs) in Tai Solarin Federal University of Education. Lokoja Journal of Information Science Research, 4(1), 184–205.',
					'Osisanwo, T. A., Simisaye, A. O., Awonusi, S. O., & Adegbilero-Iwari, I. (2025). Knowledge utilisation in teaching effectiveness among lecturers in library schools in Southwest, Nigeria. African Journal of Library, Archives and Information Science, 35(2), 59–71.',
					'Simisaye, A. O., Osisanwo, T. A., & Adeyeoye, O. I. (2024). Availability and utilisation of library resources and services by students and faculty of Tai Solarin University of Education. UNIZIK Journal of Research in Library and Information Science, 8(1&2). https://journals.unizik.edu.ng/ujolis/article/view/5378',
					'Osisanwo, T. A., Simisaye, A. O., & Esun, J. K. (2024). Computer self-efficacy, computer playfulness as determinants of academic performance of library and information science undergraduates in web publishing course in Tai Solarin University of Education, Ijagun. Journal of Science and Information Technology, 18(2), 202–215.',
					'Simisaye, A. O., & Popoola, S. O. (2022). Determinants of research productivity of academic staff in Nigerian research institutes. Regional Journal of Information and Knowledge Management, 7(1), 70–91.',
					'Simisaye, A. O., & Popoola, S. O. (2019). Relationship between information literacy skills and research productivity of researchers in Nigeria, and the mediating role of socio-economic factors. Library and Information Science Research E-Journal (LIBRES), 29(1). https://doi.org/10.32655/libres.2019.1.4',
					'Simisaye, A. O. (2019). A study of research productivity of the academic staff in research institutes in south-west Nigeria. Samaru Journal of Information Studies, 19(2), 75–99.',
					'Simisaye, A. O. (2014). Training of library and information professionals for the 21st-century job market in Nigeria: Implications for curriculum redesign. Journal of Education and Practice, 5(2).',
					'Okpe, I. J., Simisaye, A. O., & Otuza, C. E. (2013). Research output and pattern of publication among faculty in Nigerian private universities: Babcock University experience. Information and Knowledge Management, 3(9), 64–71.',
					'Simisaye, A. O. (2012). Faculty use of university library resources: A study of Tai Solarin University of Education, Ijagun, Ogun State, Nigeria. Library Philosophy and Practice (e-journal), 820. https://digitalcommons.unl.edu/libphilprac/820',
					'Simisaye, A. O., & Quadri, M. O. (2010). Developing a reading habit in children: Lagos State Library Board summer reading programme experience. Library Philosophy and Practice.',
					'Adetoro, N., Simisaye, A. O., & Oyefuga, A. B. (2010). Relationship between perceived self-efficacy and information literacy among library and information science undergraduates in a Nigerian university of education. IFE PsychologIA, 18(2), 172–191. https://doi.org/10.4314/ifep.v18i2.56758'
				),
				'supervises'   => '1',
				'scholar'      => 'https://scholar.google.com/citations?user=sfdobK8AAAAJ&hl=en',
				'orcid'        => 'https://orcid.org/0000-0002-8721-7100',
				'researchgate' => 'https://www.researchgate.net/profile/Ahmed-Simisaye',
			),
		),
		'Esther Oluwaseyi Afolabi'       => array(
			'old'   => array(),
			'image' => '',
			'areas' => array( 'Information Literacy', 'Knowledge Management' ),
			'bio'   => 'Esther Oluwaseyi Afolabi teaches in the Department of Library and Information Science at TASUED. A graduate of the Department (B.Ed. Library and Information Science), Afolabi holds a Master of Library, Archival and Information Studies from the University of Ibadan and is working towards a PhD in Library and Information Science at TASUED. Afolabi’s research looks at people in libraries and universities: the job motivation and performance of library staff, self-efficacy and knowledge sharing among academic staff, and undergraduates’ digital literacy skills and attitudes to e-resources.',
			'meta'  => array(
				'education'    => $l( 'PhD, Library and Information Science (in progress), Tai Solarin Federal University of Education', 'MLIS, Library, Archival and Information Studies, University of Ibadan', 'B.Ed., Library and Information Science, Tai Solarin University of Education' ),
				'interests'    => $l( 'Job motivation and performance of library staff', 'Knowledge sharing and self-efficacy of academic staff', 'Digital literacy and use of e-resources' ),
				'publications' => $l(
					'Afolabi, O. E., Olatunji, S. O., Enamudu, J. O., Jimoh, M. O., & Olaseigbe, Y. F. (2026). Influence of job motivation on library staff’s performance in selected Ogun State universities, Nigeria. University of Dar es Salaam Library Journal, 20(2), 154–169. https://doi.org/10.4314/udslj.v20i2.10',
					'Afolabi, O. E., & Idowu, T. A. (2024). Self-efficacy, knowledge sharing and job performance of academic staff in selected universities in Ogun State. UNIZIK Journal of Research in Library and Information Science.',
					'Afolabi, O. E., & Afolabi, O. E. (2024). Digital literacy skills and attitude of undergraduates towards use of e-resources in selected universities in Ogun State, Nigeria. Communicate: Journal of Library and Information Science.'
				),
				'orcid'        => 'https://orcid.org/0000-0001-7983-6908',
			),
		),
		'Esther Adeola Olutoki'          => array(
			'old'   => array(),
			'image' => '',
			'areas' => array( 'Information Literacy', 'Research Support and Scholarly Communication', 'Digital Libraries' ),
			'bio'   => 'Mrs. Adeola Esther Olutoki is an Assistant Lecturer in the Department of Library and Information Science at TASUED, with more than a decade of experience in the University. She joined the University Library in 2010 and rose through the ranks of Library Assistant, Senior Library Assistant, Principal Library Assistant and Assistant Librarian before moving into teaching in 2023. She holds a B.Sc. (2016) and an MLIS (2022) from the University and is pursuing a PhD in Library and Information Science, with doctoral research on research competence, ICT skills and self-efficacy among postgraduate students in Nigerian library schools. Her research interests include serials management, LIS research and education, and the application of information technology in libraries. She serves the Department as a Level Adviser and Part-Time Coordinator.',
			'meta'  => array(
				'education'    => $l( 'PhD, Library and Information Science (in progress)', 'MLIS, Tai Solarin University of Education (2022)', 'B.Sc., Library and Information Science, Tai Solarin University of Education (2016)' ),
				'interests'    => $l( 'Serials management', 'Library and information science research and education', 'Application of information technology in libraries', 'Research competence and research self-efficacy', 'ICT skills and digital literacy' ),
				'courses'      => $l( 'LIS 216 Information Storage and Retrieval Systems', 'LIS 226 Collection Management', 'LIS 320 Marketing of Information Products and Services', 'Serials Management', 'Scientific Management in Library and Information Centres' ),
				'publications' => $l(
					'Aderibigbe, A. D., Adeleye, R. A., Dasaolu, O. O., & Olutoki, A. E. (2026). Digital literacy skills of library and information science educators in Southwest Nigeria. Global Review of Library and Information Science, 25(1), 1–12. https://doi.org/10.67662/grelis/2026.1.9',
					'Rafiu, W. K., Osisanwo, T. A., & Olutoki, A. E. (2026). Knowledge of use of open educational resources (OERs) by lecturers in federal universities in Southwest, Nigeria. Communicate: Journal of Library and Information Science, 28(1), 193–209.',
					'Simisaye, A. O., Awodoyin, A. F., Osisanwo, T. A., & Olutoki, A. E. (2026). Awareness, knowledge, and attitude towards predatory journals among early career lecturers (ECLs) in Tai Solarin Federal University of Education. Lokoja Journal of Information Science Research, 4(1), 184–205.',
					'Olutoki, A. E., Simisaye, A. O., Adeyemi, O. R., & Rebecca, I. O. (2025). Awareness and use of reference management software among librarians in universities in Ogun State. The Catalyst Journal of Library and Information Literacy, 4(2), 37–49.',
					'Olutoki, A. E., Dada, M., Babatunde, O. E., & Sodipe, O. M. (2025). Nurses’ digital literacy skills and use of online health information resources (OHIRs) in primary healthcare centres (PHCs) in Ijebu-Ode LG, Ogun State. Global Review of Library and Information Science. https://doi.org/10.5281/zenodo.19398525',
					'Sodipe, O. M., Ukangwa, C. C., Adebiyi, A. O., & Olutoki, A. E. (2025). Awareness, application and use of Fourth Industrial Revolution (4IR) technologies in selected libraries in Ogun State, Nigeria. Lafia Journal of Library and Information Science. https://doi.org/10.5281/zenodo.18936412',
					'Awodoyin, A. F., Olutoki, A. E., & Osoba, M. A. (2024). Research self-efficacy as correlates of research competence of library and information science postgraduate students in selected universities in South-West, Nigeria. Communicate: Journal of Library and Information Science, 26(1), 19–36.',
					'Osisanwo, T. A., & Olutoki, A. E. (2024). Perceived ease of use of innovative library practices for service delivery by librarians in public institutions in Ogun State. The Catalyst Journal of Library and Information Literacy, 3(1), 174–188.',
					'Quadri, M. O., & Olutoki, A. E. (2024). Effects of library orientation programme on the use of library resources by newly-admitted undergraduate students of Tai Solarin University of Education, Ijagun, Ogun State, Nigeria. FUGUS International Journal of Library and Information Science, 1(1), 160–172. https://doi.org/10.57233/fijlis.v1i1.16',
					'Olutoki, A. E., & Osoba, M. A. (2017). Utilization of serial resources in libraries of selected tertiary institutions in Nigeria. Information Impact: Journal of Information and Knowledge Management, 8(2), 55. https://doi.org/10.4314/iijikm.v8i2.5'
				),
				'memberships'  => $l( 'Nigerian Library Association (NLA)', 'National Association of Library and Information Science Educators (NALISE)', 'Women in Academics', 'Academic Staff Union of Universities (ASUU)' ),
				'awards'       => $l( 'Awards of Appreciation, Library and Information Science Students Association (LISSA)' ),
				'orcid'        => 'https://orcid.org/0009-0004-6604-7685',
			),
		),
		'Olufela Ibiyemi Adeyeoye'       => array(
			'old'   => array(),
			'image' => '',
			'areas' => array( 'Digital Libraries', 'Information Behaviour', 'Information Literacy' ),
			'bio'   => 'Olufela Ibiyemi Adeyeoye is a lecturer in the Department of Library and Information Science at TASUED. Adeyeoye’s research looks at how university libraries and their users work with digital information: postgraduate students’ use of digital information resources and the challenge of information overload, staff development and policy adoption for open educational resources in federal universities in South-West Nigeria, librarians’ digital literacy skills and innovative service delivery, digital resource acquisition and collection development in academic libraries, and the use of library resources and services by students and faculty.',
			'meta'  => array(
				'email'        => 'adeyeoyeoi@tasued.edu.ng',
				'interests'    => $l( 'Digital information resources and information overload', 'Open educational resources (OER)', 'Digital literacy and innovative library services', 'Collection development in academic libraries', 'Use of academic library resources and services' ),
				'publications' => $l(
					'Dasaolu, O. O., & Adeyeoye, O. I. (2026). Digital literacy skills and innovative services delivery by librarians in selected public academic libraries in Ogun State. Global Review of Library and Information Science, 25(1), 1–21. https://doi.org/10.67662/grelis/2026.1.7',
					'Adeyeoye, O. I., Adetoro, N., & Babatunde, O. E. (2026). Staff development and policy adoption in the use of open educational resources in federal universities in South-West Nigeria. Bayero Journal of Library and Information Science, 6(2), 386–406.',
					'Sodipe, O. M., Osisanwo, T., Adeyeoye, O., & Dasaolu, O. (2026). Digital resource acquisition as a determinant of collection development in academic libraries in Ogun State [Preprint]. SSRN. https://doi.org/10.2139/ssrn.7093418',
					'Adeyeoye, O. I., Adetoro, N., & Obayomi, F. I. (2025). Postgraduates’ utilization of digital information resources in university libraries and the challenge of information overload. The Catalyst Journal of Library and Information Literacy, 4(2), 1–16. https://journals.journalsplace.org/index.php/CJLIL/article/view/758',
					'Simisaye, A. O., Osisanwo, T. A., & Adeyeoye, O. I. (2024). Availability and utilisation of library resources and services by students and faculty of Tai Solarin University of Education. UNIZIK Journal of Research in Library and Information Science, 8(1&2). https://journals.unizik.edu.ng/ujolis/article/view/5378'
				),
				'researchgate' => 'https://www.researchgate.net/profile/Olufela-Adeyeoye',
				'academia'     => 'https://independent.academia.edu/OLUFELAAdeyeoye',
			),
		),
	);
}

/**
 * Applies the profiles once per person (flag _tl_profile_v1), so later edits in the
 * admin are never overwritten. A photo is set only when the person has none.
 */
function tl_import_official_profiles() {
	foreach ( tl_official_profiles() as $title => $p ) {
		$found = get_posts( array( 'post_type' => 'tl_person', 'title' => $title, 'post_status' => 'any', 'numberposts' => 1, 'fields' => 'ids' ) );
		foreach ( $p['old'] as $old ) {
			if ( $found ) {
				break;
			}
			$found = get_posts( array( 'post_type' => 'tl_person', 'title' => $old, 'post_status' => 'any', 'numberposts' => 1, 'fields' => 'ids' ) );
			if ( $found ) {
				wp_update_post( array( 'ID' => $found[0], 'post_title' => $title, 'post_name' => sanitize_title( $title ) ) );
			}
		}
		$id = $found ? (int) $found[0] : tl_demo_insert( 'tl_person', $title, array( 'menu_order' => 8 ), array(), array( 'tl_group' => array( 'Lecturers' ) ) );
		if ( ! $id ) {
			continue;
		}
		delete_post_meta( $id, '_tl_demo' );
		if ( $p['image'] && ! has_post_thumbnail( $id ) && tl_media_id( $p['image'] ) ) {
			set_post_thumbnail( $id, tl_media_id( $p['image'] ) );
			update_post_meta( tl_media_id( $p['image'] ), '_wp_attachment_image_alt', $title );
		}
		if ( get_post_meta( $id, '_tl_profile_v1', true ) ) {
			continue;
		}
		if ( $p['bio'] ) {
			wp_update_post( array( 'ID' => $id, 'post_content' => '<!-- wp:paragraph --><p>' . esc_html( $p['bio'] ) . '</p><!-- /wp:paragraph -->', 'post_excerpt' => wp_trim_words( $p['bio'], 30 ) ) );
		}
		foreach ( $p['meta'] as $k => $v ) {
			update_post_meta( $id, '_tl_' . $k, $v );
		}
		if ( $p['areas'] ) {
			wp_set_object_terms( $id, $p['areas'], 'tl_area' );
		}
		update_post_meta( $id, '_tl_profile_v1', 1 );
	}
}
