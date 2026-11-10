<?php
/**
 * Sample records used by Appearance → TASUED LIS Setup. Every record is flagged as sample
 * content and can be removed in one click. Names marked as samples must be replaced with
 * verified departmental information before launch.
 *
 * Loaded only while importing.
 *
 * @package TASUED_LIS
 */

defined( 'ABSPATH' ) || exit;

function tl_demo_area_descriptions() {
	return array(
		'Information Behaviour'                        => 'How people look for, judge and use information in daily life, study and work.',
		'Information Retrieval'                        => 'How search engines, catalogues and databases index, rank and find information.',
		'Digital Libraries'                            => 'Designing, building and running digital collections people can trust and use.',
		'Archives and Records Management'              => 'Keeping the evidence of organisations and communities organised, safe and accessible.',
		'Information Literacy'                         => 'Teaching people to find, evaluate and use information responsibly, including online and with AI.',
		'Knowledge Management'                         => 'Helping organisations capture, share and reuse what their people know.',
		'Indigenous Knowledge'                         => 'Documenting community knowledge with consent, respect for custodians and the Yoruba language.',
		'Artificial Intelligence and Information'      => 'Metadata, evaluation and ethics for AI tools that create and organise information.',
		'Digital Preservation'                         => 'Keeping digital files, websites and data usable for decades, not just years.',
		'Information Management'                       => 'Managing information as an asset across businesses, government and NGOs.',
		'Cataloguing and Metadata'                     => 'Describing resources so people and machines can find them: DDC, LCC, MARC, Dublin Core.',
		'School and Public Librarianship'              => 'Reading, literacy and information services for children, schools and communities.',
		'Research Support and Scholarly Communication' => 'Helping researchers search, manage data, publish openly and show their impact.',
		'User Experience'                              => 'Designing information services and websites around the people who use them.',
	);
}

/**
 * People. Lecturers come from the department's first website prototype (sample names).
 */
function tl_demo_people() {
	$memberships = array( 'Nigerian Library Association', 'Librarians’ Registration Council of Nigeria' );
	return array(
		array(
			'title'        => 'Prof. M. A. Balogun',
			'group'        => 'Lecturers',
			'rank'         => 'Professor of Library and Information Science',
			'image'        => 'lecturer-balogun.jpg',
			'areas'        => array( 'Knowledge Management', 'Research Support and Scholarly Communication' ),
			'bio'          => 'Professor M. A. Balogun is a library and information science educator whose work explores how universities create, share and preserve knowledge. His teaching and research connect scholarly communication, academic librarianship and knowledge-management practice, with particular interest in strengthening research cultures in Nigerian higher education.',
			'education'    => array( 'PhD, Library and Information Science, University of Ibadan', 'MLIS, University of Ibadan', 'BLIS, Bayero University Kano' ),
			'interests'    => array( 'Academic librarianship' ),
			'courses'      => array( 'LIS 405 Knowledge Management', 'LIS 811 Research Methods in LIS', 'LIS 813 Scholarly Communication' ),
			'projects'     => array( 'Knowledge-sharing practices in public universities', 'Open scholarship capacity development' ),
			'memberships'  => $memberships,
			'awards'       => array( 'Faculty Research Excellence Award, 2024', 'University Distinguished Service Recognition, 2022' ),
			'supervises'   => 1,
			'featured'     => 1,
			'order'        => 1,
		),
		array(
			'title'        => 'Dr. O. A. Salami',
			'group'        => 'Lecturers',
			'position'     => 'Indigenous Knowledge Project Lead',
			'rank'         => 'Associate Professor',
			'image'        => 'lecturer-salami.jpg',
			'areas'        => array( 'Indigenous Knowledge', 'Archives and Records Management' ),
			'bio'          => 'Doctor O. A. Salami is an educator and researcher focused on indigenous knowledge, community archives and cultural heritage information. Her work considers how communities can participate meaningfully in documenting, describing and sustaining their own knowledge for future generations.',
			'education'    => array( 'PhD, Library and Information Science, University of Nigeria', 'MLIS, University of Lagos', 'BLIS, University of Ilorin' ),
			'interests'    => array( 'Community archives', 'Cultural heritage information' ),
			'courses'      => array( 'LIS 407 Indigenous Knowledge Systems', 'LIS 301 Archives Administration', 'LIS 103 Information and Society' ),
			'projects'     => array( 'Ogun State community knowledge documentation initiative', 'Participatory metadata for oral histories' ),
			'memberships'  => array( 'Nigerian Library Association', 'Society of Nigerian Archivists' ),
			'awards'       => array( 'Community Research Impact Award, 2025' ),
			'supervises'   => 1,
			'featured'     => 1,
			'order'        => 2,
		),
		array(
			'title'        => 'Dr. R. I. Ajayi',
			'group'        => 'Lecturers',
			'position'     => 'Postgraduate Coordinator',
			'rank'         => 'Senior Lecturer',
			'image'        => 'lecturer-ajayi.jpg',
			'areas'        => array( 'Information Literacy', 'Information Behaviour', 'Artificial Intelligence and Information' ),
			'bio'          => 'Doctor R. I. Ajayi teaches and researches information literacy, user behaviour and inclusive research-support services. His current interests centre on how students find, evaluate and use information responsibly across schools, universities and emerging digital environments.',
			'education'    => array( 'PhD, Information Science, University of South Africa', 'MLIS, University of Ibadan', 'BLIS, Tai Solarin University of Education' ),
			'interests'    => array( 'User studies', 'Research support services' ),
			'courses'      => array( 'LIS 105 Use of the Library and Information Literacy', 'LIS 203 Reference and Information Services', 'LIS 309 User Studies' ),
			'projects'     => array( 'Information literacy interventions in Ogun State schools', 'Student use of generative AI for academic work' ),
			'memberships'  => array( 'Nigerian Library Association', 'Association for Information Science and Technology' ),
			'awards'       => array( 'Early Career Research Award, 2023' ),
			'supervises'   => 1,
			'order'        => 3,
		),
		array(
			'title'        => 'Dr. E. O. Fashola',
			'group'        => 'Lecturers',
			'position'     => 'Examinations Officer',
			'rank'         => 'Senior Lecturer',
			'image'        => 'lecturer-fashola.jpg',
			'areas'        => array( 'Digital Libraries', 'Digital Preservation' ),
			'bio'          => 'Doctor E. O. Fashola specialises in digital libraries, preservation and library technologies. Her teaching connects technical systems with practical information-service needs, while her research examines sustainable approaches to digital collections and institutional repositories.',
			'education'    => array( 'PhD, Library and Information Science, University of Ibadan', 'MSc, Information Systems, University of Lagos', 'BLIS, University of Nigeria' ),
			'interests'    => array( 'Library systems and automation' ),
			'courses'      => array( 'LIS 303 Digital Libraries', 'LIS 205 Introduction to ICT in Libraries', 'LIS 409 Database Design for Information Professionals' ),
			'projects'     => array( 'Departmental digital archive prototype', 'Preservation readiness of institutional repositories' ),
			'memberships'  => array( 'Nigerian Library Association', 'Digital Library Federation' ),
			'awards'       => array( 'Teaching Innovation Recognition, 2024' ),
			'supervises'   => 1,
			'order'        => 4,
		),
		array(
			'title'        => 'Mrs. B. F. Odunuga',
			'group'        => 'Lecturers',
			'position'     => 'Undergraduate Coordinator',
			'rank'         => 'Lecturer I',
			'image'        => 'lecturer-odunuga.jpg',
			'areas'        => array( 'School and Public Librarianship', 'Information Literacy' ),
			'bio'          => 'Mrs. B. F. Odunuga is a lecturer with interests in school librarianship, children’s literature and reading development. Her work emphasises practical, child-centred library programmes that help young people build lasting reading habits and information skills.',
			'education'    => array( 'MLIS, University of Ibadan', 'BLIS, Tai Solarin University of Education' ),
			'interests'    => array( 'Children’s literature', 'Reading development' ),
			'courses'      => array( 'LIS 307 School Library Management', 'LIS 207 Children’s Literature', 'LIS 311 Library Services for Young People' ),
			'projects'     => array( 'Reading clubs and literacy outcomes in public schools', 'School library service models' ),
			'memberships'  => array( 'Nigerian Library Association', 'Nigerian School Library Association' ),
			'awards'       => array( 'Outstanding Student Mentorship Recognition, 2024' ),
			'order'        => 5,
		),
		array(
			'title'        => 'Mr. K. S. Adebowale',
			'group'        => 'Lecturers',
			'position'     => 'SIWES Coordinator',
			'rank'         => 'Lecturer II',
			'image'        => 'lecturer-adebowale.jpg',
			'areas'        => array( 'Archives and Records Management', 'Information Management' ),
			'bio'          => 'Mr. K. S. Adebowale teaches records management, archives administration and professional practice. His work explores how public institutions can improve information governance, electronic-records readiness and the practical preparation of future information professionals.',
			'education'    => array( 'MLIS, Tai Solarin University of Education', 'BLIS, University of Ilorin' ),
			'interests'    => array( 'Information governance' ),
			'courses'      => array( 'LIS 301 Records and Archives Management', 'LIS 399 SIWES', 'LIS 413 Professional Practice' ),
			'projects'     => array( 'Electronic records readiness in local government', 'Practicum models for records management education' ),
			'memberships'  => array( 'Nigerian Library Association', 'Society of Nigerian Archivists' ),
			'awards'       => array( 'Departmental Service Recognition, 2023' ),
			'order'        => 6,
		),
		array( 'title' => 'Mrs. A. O. Okeowo', 'group' => 'Administrative and Technical Staff', 'position' => 'Departmental Secretary', 'bio' => 'Coordinates the department office, student enquiries, correspondence and records. Visit the office for letters, forms and appointments with the Head of Department.', 'order' => 10 ),
		array( 'title' => 'Mr. T. J. Akinola', 'group' => 'Administrative and Technical Staff', 'position' => 'Systems Technician', 'bio' => 'Supports practical classes in the ICT and digital library laboratory, digitisation equipment and the departmental digital archive.', 'order' => 11 ),
		array( 'title' => 'T. A. Okeke', 'group' => 'PhD Students', 'programme' => 'PhD', 'entry_year' => '2022', 'topic' => 'Digital preservation readiness in Nigerian university repositories', 'supervisor' => 'Dr. E. O. Fashola', 'areas' => array( 'Digital Preservation' ), 'order' => 20 ),
		array( 'title' => 'Miss F. B. Adekunle', 'group' => 'Administrative and Technical Staff', 'position' => 'Library Assistant', 'bio' => 'Looks after the departmental library, theses collection and course materials.', 'order' => 12 ),
		array( 'title' => 'S. O. Akinyemi', 'group' => 'PhD Students', 'programme' => 'PhD', 'entry_year' => '2023', 'topic' => 'Metadata practices for community oral-history collections', 'supervisor' => 'Dr. O. A. Salami', 'areas' => array( 'Indigenous Knowledge', 'Cataloguing and Metadata' ), 'order' => 21 ),
		array( 'title' => 'K. M. Lawal', 'group' => "Master's Students", 'programme' => 'MLIS', 'entry_year' => '2024', 'topic' => 'Community participation in preserving local archives', 'supervisor' => 'Dr. O. A. Salami', 'areas' => array( 'Archives and Records Management' ), 'order' => 30 ),
		array( 'title' => 'D. I. Afolabi', 'group' => "Master's Students", 'programme' => 'MLIS', 'entry_year' => '2024', 'topic' => 'Responsible use of AI-assisted tools in reference services', 'supervisor' => 'Dr. R. I. Ajayi', 'areas' => array( 'Artificial Intelligence and Information' ), 'order' => 31 ),
		array( 'title' => 'Oluwatobi Adeyemi', 'group' => 'Student Executives', 'position' => 'President, LIS Students’ Association', 'rank' => '400 Level', 'bio' => 'Leads the departmental students’ association and represents students at departmental meetings.', 'order' => 40 ),
		array( 'title' => 'David Eze', 'group' => 'Student Executives', 'position' => 'General Secretary, LIS Students’ Association', 'rank' => '300 Level', 'order' => 41 ),
		array( 'title' => 'Mariam Olaniyan', 'group' => 'Student Ambassadors', 'position' => 'Student Ambassador', 'rank' => '300 Level', 'bio' => 'Talks to prospective students and parents about life and study in LIS.', 'order' => 45 ),
		array( 'title' => 'Dr. A. B. Adeyemi', 'group' => 'Former Heads of Department', 'position' => 'Former Head of Department', 'term' => '2008–2012', 'order' => 50 ),
		array( 'title' => 'Dr. F. O. Ogunleye', 'group' => 'Former Heads of Department', 'position' => 'Former Head of Department', 'term' => '2012–2016', 'order' => 51 ),
		array( 'title' => 'Dr. T. K. Olatunji', 'group' => 'Former Heads of Department', 'position' => 'Former Head of Department', 'term' => '2020–2024', 'order' => 52 ),
	);
}

function tl_demo_research() {
	$type = array( 'Undergraduate' => 'Undergraduate project', "Master's" => "Master's dissertation", 'PhD' => 'PhD thesis' );
	$area = array( 'Information literacy' => 'Information Literacy', 'Community archives' => 'Archives and Records Management', 'Digital preservation' => 'Digital Preservation', 'Knowledge management' => 'Knowledge Management', 'Records management' => 'Archives and Records Management', 'School librarianship' => 'School and Public Librarianship', 'Information retrieval' => 'Information Retrieval' );
	$sup  = array( 'r-i-ajayi' => 'Dr. R. I. Ajayi', 'o-a-salami' => 'Dr. O. A. Salami', 'e-o-fashola' => 'Dr. E. O. Fashola', 'm-a-balogun' => 'Prof. M. A. Balogun', 'k-s-adebowale' => 'Mr. K. S. Adebowale', 'b-f-odunuga' => 'Mrs. B. F. Odunuga' );
	$rows = array(
		array( 'Information literacy practices among secondary school students', 'A. O. Bello', 'Undergraduate', '2025', 'Information literacy', 'r-i-ajayi', 'A study of how students find, assess and use digital information for school work.', 'information literacy, secondary schools, source evaluation, Ogun State' ),
		array( 'Community participation in preserving local archives', 'K. M. Lawal', "Master's", '2025', 'Community archives', 'o-a-salami', 'An exploration of community-led description and access practices in Ogun State.', 'community archives, participatory description, access' ),
		array( 'Digital preservation readiness in university repositories', 'T. A. Okeke', 'PhD', '2024', 'Digital preservation', 'e-o-fashola', 'A framework for assessing sustainable preservation practice in Nigerian universities.', 'digital preservation, institutional repositories, readiness assessment' ),
		array( 'Knowledge-sharing culture in academic libraries', 'M. S. Yusuf', "Master's", '2024', 'Knowledge management', 'm-a-balogun', 'A comparative study of organisational conditions that support knowledge exchange.', 'knowledge sharing, academic libraries, organisational culture' ),
		array( 'Electronic records management in local government', 'P. E. Adeyemi', 'Undergraduate', '2023', 'Records management', 'k-s-adebowale', 'A review of readiness, staff practice and retention procedures in selected offices.', 'electronic records, local government, retention' ),
		array( 'School library programmes and reading engagement', 'F. N. Chukwu', 'Undergraduate', '2023', 'School librarianship', 'b-f-odunuga', 'A study of reading clubs and library use among junior secondary school pupils.', 'school libraries, reading clubs, literacy' ),
		array( 'Responsible use of AI-assisted tools in reference services', 'D. I. Afolabi', "Master's", '2025', 'Information retrieval', 'r-i-ajayi', 'Examines accuracy, disclosure and librarian oversight when AI tools support reference enquiries.', 'artificial intelligence, reference services, ethics' ),
		array( 'Metadata practices for community oral-history collections', 'S. O. Akinyemi', 'PhD', '2025', 'Community archives', 'o-a-salami', 'A framework for describing oral histories while respecting language, consent and community context.', 'oral history, metadata, Yoruba, consent' ),
		array( 'Discovery of open educational resources by student teachers', 'R. A. Musa', 'Undergraduate', '2024', 'Information literacy', 'b-f-odunuga', 'How student teachers find, evaluate and reuse openly licensed learning materials.', 'open educational resources, teacher education, discovery' ),
		array( 'Research data stewardship practices in education faculties', 'N. C. Eze', "Master's", '2024', 'Knowledge management', 'm-a-balogun', 'An assessment of data planning, documentation, storage and sharing across research teams.', 'research data management, data stewardship' ),
		array( 'Preservation planning for born-digital student records', 'Y. T. Ogunleye', 'PhD', '2023', 'Digital preservation', 'e-o-fashola', 'An investigation of file risks, retention responsibilities and sustainable access in tertiary institutions.', 'born-digital records, preservation planning, student records' ),
		array( 'Electronic filing practices in small professional firms', 'I. K. Hassan', 'Undergraduate', '2023', 'Records management', 'k-s-adebowale', 'A review of naming, access control, retention and recovery practices in selected offices.', 'electronic filing, small firms, records' ),
	);
	$out = array();
	foreach ( $rows as $r ) {
		$extra = 'Community archives' === $r[4] ? array( 'Indigenous Knowledge' ) : ( 'Information retrieval' === $r[4] ? array( 'Artificial Intelligence and Information' ) : array() );
		$out[] = array(
			'title'         => $r[0],
			'researcher'    => $r[1],
			'research_type' => $type[ $r[2] ],
			'year'          => $r[3],
			'areas'         => array_merge( array( $area[ $r[4] ] ), $extra ),
			'supervisor'    => $sup[ $r[5] ],
			'status'        => 'PhD' === $r[2] && '2025' === $r[3] ? 'In progress' : 'Completed',
			'abstract'      => $r[6] . '',
			'keywords'      => implode( "\n", array_map( 'trim', explode( ',', $r[7] ) ) ),
		);
	}
	return $out;
}

function tl_demo_publications() {
	return array(
		array( 'Knowledge-sharing cultures in Nigerian universities', 'Prof. M. A. Balogun', 'Journal article', '2025', 'Knowledge Management', 'Balogun, M. A. (2025). Knowledge-sharing cultures in Nigerian universities. Journal of Library and Information Science, 12(2), 1–18.' ),
		array( 'Academic libraries and institutional knowledge', 'Prof. M. A. Balogun', 'Book chapter', '2023', 'Knowledge Management', 'Balogun, M. A. (2023). Academic libraries and institutional knowledge. In Libraries in African higher education (pp. 45–62).' ),
		array( 'Community stewardship of indigenous knowledge', 'Dr. O. A. Salami', 'Journal article', '2025', 'Indigenous Knowledge', 'Salami, O. A. (2025). Community stewardship of indigenous knowledge. Journal of Archives and Records, 8(1), 22–39.' ),
		array( 'Ethical description in community archives', 'Dr. O. A. Salami', 'Conference paper', '2024', 'Archives and Records Management', 'Salami, O. A. (2024). Ethical description in community archives. Paper presented at the Nigerian Library Association conference.' ),
		array( 'Information literacy among secondary school students in Ogun State', 'Dr. R. I. Ajayi', 'Journal article', '2025', 'Information Literacy', 'Ajayi, R. I. (2025). Information literacy among secondary school students in Ogun State. Journal of Information Literacy, 6(3), 101–117.' ),
		array( 'Designing inclusive research support services', 'Dr. R. I. Ajayi', 'Journal article', '2023', 'Research Support and Scholarly Communication', 'Ajayi, R. I. (2023). Designing inclusive research support services. Library review, 72(4), 210–224.' ),
		array( 'Adoption of open-source library systems in Nigerian universities', 'Dr. E. O. Fashola', 'Journal article', '2024', 'Digital Libraries', 'Fashola, E. O. (2024). Adoption of open-source library systems in Nigerian universities. Library technology journal, 15(1), 33–50.' ),
		array( 'Sustainable workflows for digital collections', 'Dr. E. O. Fashola', 'Conference paper', '2022', 'Digital Preservation', 'Fashola, E. O. (2022). Sustainable workflows for digital collections. Paper presented at a digital libraries conference.' ),
		array( 'School library use and reading engagement', 'Mrs. B. F. Odunuga', 'Journal article', '2025', 'School and Public Librarianship', 'Odunuga, B. F. (2025). School library use and reading engagement. School library journal, 9(2), 55–70.' ),
		array( 'Records management practices in local government', 'Mr. K. S. Adebowale', 'Journal article', '2024', 'Archives and Records Management', 'Adebowale, K. S. (2024). Records management practices in local government. Records management journal, 4(1), 12–28.' ),
	);
}

function tl_demo_projects() {
	return array(
		array(
			'title'      => 'Indigenous Knowledge Project',
			'image'      => 'indigenous-knowledge.jpg',
			'status'     => 'Ongoing',
			'period'     => '2023 – present',
			'leads'      => array( 'Dr. O. A. Salami' ),
			'areas'      => array( 'Indigenous Knowledge', 'Archives and Records Management', 'Digital Preservation' ),
			'excerpt'    => 'Documenting and preserving community knowledge in Ogun State, with consent, community participation and the Yoruba language at its centre.',
			'content'    => '<p>The Indigenous Knowledge Project works with communities around Ijebu-Ode and wider Ogun State to record, describe and preserve local knowledge: oral histories, craft practices, festivals, plant knowledge and family records.</p><p>Communities decide what is recorded, how it is described and who may access it. Students take part as researchers and digitisation assistants, learning ethical documentation in practice.</p>',
			'objectives' => "Record oral histories and practices with the consent of knowledge holders\nDescribe recordings in Yoruba and English\nAgree access rules with each community\nTrain students in ethical documentation and digitisation",
			'activities' => "March 2025 | Community listening sessions in Ijebu-Ode\nJune 2025 | Oral history recording workshop for students\nSeptember 2025 | First items added to the digital collection",
			'partners'   => "Community elders and custodians\nTASUED University Library",
			'team'       => "Dr. O. A. Salami (lead)\nS. O. Akinyemi (PhD researcher)\nLIS student volunteers",
			'outcomes'   => "Oral history interviews recorded and described\nCommunity-approved access rules for each collection",
			'featured'   => 1,
		),
		array(
			'title'      => 'Departmental Digital Archive',
			'image'      => 'digital-archive.jpg',
			'status'     => 'Ongoing',
			'period'     => '2024 – present',
			'leads'      => array( 'Dr. E. O. Fashola' ),
			'areas'      => array( 'Digital Libraries', 'Digital Preservation', 'Cataloguing and Metadata' ),
			'excerpt'    => 'Building a permanent digital memory of the department: photographs, newsletters, programmes, lectures and student research.',
			'content'    => '<p>The archive brings together the department’s history in one searchable place. Students digitise, describe and preserve materials using international standards, and the results are published in the Digital Collections section of this website.</p>',
			'objectives' => "Collect and digitise departmental records and photographs\nDescribe items with consistent metadata\nPreserve files for long-term access",
			'activities' => "January 2025 | Digitisation workflow agreed\nApril 2025 | First photographs catalogued",
			'team'       => "Dr. E. O. Fashola (lead)\nDigital Laboratory Technologist\n300 and 400 level students",
		),
		array(
			'title'      => 'Information Literacy Outreach to Schools',
			'image'      => 'lis-careers-workshop.jpg',
			'status'     => 'Ongoing',
			'period'     => '2024 – present',
			'leads'      => array( 'Dr. R. I. Ajayi', 'Mrs. B. F. Odunuga' ),
			'areas'      => array( 'Information Literacy', 'School and Public Librarianship' ),
			'excerpt'    => 'Lecturers and students visit secondary schools to teach reliable searching, source checking and reading for pleasure.',
			'content'    => '<p>Each term, teams of LIS students and lecturers visit local secondary schools to run practical sessions on finding trustworthy information, spotting misinformation and using the school library.</p>',
			'objectives' => "Teach practical information skills to secondary school pupils\nSupport school libraries and reading clubs\nGive LIS students teaching experience",
		),
		array(
			'title'   => 'School Library Revitalisation',
			'image'   => 'student-leadership-campus.jpg',
			'status'  => 'Planned',
			'period'  => '2026',
			'leads'   => array( 'Mrs. B. F. Odunuga' ),
			'areas'   => array( 'School and Public Librarianship' ),
			'excerpt' => 'A planned partnership to reorganise and restock school libraries with community and alumni support.',
			'content' => '<p>This planned project will pair LIS students with partner schools to organise collections, set up simple catalogues and start reading clubs.</p>',
		),
	);
}

function tl_demo_events() {
	return array(
		array( 'Postgraduate research seminar', '+16 days', '10:00 am – 1:00 pm', 'Department seminar room', 'Seminar', "Master's and PhD researchers", 'postgraduate-research-seminar.jpg', 'Postgraduate students present proposals and progress, with feedback from supervisors and peers. Open to all postgraduate students and staff.' ),
		array( 'Information skills for professional practice', '+30 days', '12:00 noon', 'Digital library laboratory', 'Workshop', 'Undergraduate students', 'lis-digital-lab.jpg', 'A practical session on search strategy, source evaluation, citation tools and responsible use of information, including AI tools.' ),
		array( 'Careers beyond the library', '+44 days', '2:00 pm', 'Online and on campus', 'Guest Lecture', 'Students and recent graduates', 'lis-careers-workshop.jpg', 'A panel of alumni connects LIS skills to records, data, research support, publishing and digital services.' ),
		array( 'LIS Departmental Week', '-40 days', 'All day', 'Faculty of Education', 'Departmental Week', 'Everyone', 'student-leadership-campus.jpg', 'A week of talks, quizzes, exhibitions and outreach organised by the LIS Students’ Association.' ),
		array( 'Digital preservation seminar', '-62 days', '11:00 am', 'Department seminar room', 'Seminar', 'Staff and postgraduate students', 'digital-preservation-team.jpg', 'Staff and postgraduate students discussed sustainable approaches to preserving born-digital records in Nigerian institutions.' ),
	);
}

/**
 * News stories: title, category, days ago, image, excerpt, body, area.
 */
function tl_demo_posts() {
	return array(
		array( 'Student research showcase opens for the academic session', 'Department News', 40, 'research-showcase.jpg', 'The showcase brings undergraduate projects, master’s dissertations and PhD theses into one searchable collection.', '<p>The Department of Library and Information Science has opened its research showcase for the academic session. It brings together undergraduate projects, master’s dissertations and PhD theses, organised by level, year, research area and supervisor.</p><p>Students and supervisors will confirm how each item is described and accessed before it is published. Full texts link to the university repository where permission has been given.</p>', '' ),
		array( 'Seminar explores practical digital preservation for Nigerian institutions', 'Conferences and Events', 62, 'digital-preservation-team.jpg', 'Academic staff and postgraduate students discuss sustainable approaches to preserving born-digital records.', '<p>A departmental seminar brought together academic staff and postgraduate students to consider practical approaches to digital preservation in Nigerian institutions.</p><p>The programme covered file formats, documentation, storage planning and the responsibilities involved in preserving community and institutional records.</p>', 'Digital Preservation' ),
		array( 'Call for postgraduate research concept notes', 'Opportunities and Announcements', 90, 'postgraduate-research-seminar.jpg', 'Prospective researchers are invited to explore themes in digital libraries, archives, information literacy and knowledge management.', '<p>Prospective MLIS and PhD applicants are invited to send short concept notes to the Postgraduate Coordinator before applying.</p><p>Always check the official Postgraduate School information for requirements and deadlines.</p>', '' ),
		array( 'Student recognised in a national LIS essay competition', 'Student Achievement', 18, 'student-leadership-campus.jpg', 'A 300 level student reached the final of a national essay competition on libraries and misinformation.', '<p>Mariam Olaniyan, a 300 level student, reached the final of the Nigerian Library Association student essay competition with an essay on how school libraries can help pupils recognise misinformation.</p><p>She said the information literacy and reference services courses gave her the ideas and the evidence for her essay. Congratulations, Mariam.</p>', 'Information Literacy' ),
		array( 'Successful PhD thesis defence in Library and Information Science', 'Project Defence', 26, 'postgraduate-defence.jpg', 'A doctoral candidate successfully defended a thesis on digital preservation readiness.', '<p>The department congratulates the candidate on a successful oral examination of a doctoral thesis on digital preservation readiness in Nigerian university repositories, supervised by Dr. E. O. Fashola.</p><p>The thesis will be listed in the Research Showcase after final corrections.</p>', 'Digital Preservation' ),
		array( 'Research team documents community oral histories', 'Research News', 34, 'indigenous-knowledge.jpg', 'The Indigenous Knowledge Project has recorded its first oral history interviews with community elders.', '<p>The Indigenous Knowledge Project has recorded its first oral history interviews with elders in Ijebu-Ode. Recordings are described in Yoruba and English and shared only on the terms agreed with each community.</p>', 'Indigenous Knowledge' ),
		array( 'Students visit a national archives repository', 'Visits and Partnerships', 52, 'records-data-stewardship.jpg', 'Records management students observed accessioning, description and preservation in practice.', '<p>Students connected what they saw to their coursework in records and archives management.</p>', 'Archives and Records Management' ),
		array( 'New digital library laboratory for practical training', 'Department News', 70, 'lis-digital-lab.jpg', 'A refreshed laboratory supports cataloguing, database and digitisation practice.', '<p>The refreshed digital library laboratory is now open for cataloguing, database and digitisation practicals. Students can book supervised sessions through the Systems Technician.</p>', 'Digital Libraries' ),
		array( 'What is Library and Information Science? Five things to know', 'Discover LIS', 12, 'tasued-lis-hero.jpg', 'LIS is about how information is created, organised, preserved, found and used, and it leads to many careers beyond the library.', '<p>Library and Information Science is about how information is created, organised, managed, preserved, discovered and used.</p><h2>1. It is about people and information</h2><p>LIS professionals help people find what they need and judge whether it can be trusted.</p><h2>2. It is a technology course too</h2><p>Databases, digital libraries, search systems, metadata and AI tools are all part of the degree.</p><h2>3. Graduates work far beyond libraries</h2><p>Banks, courts, oil and gas companies, tech firms, media houses, NGOs, museums and government all need information professionals.</p><h2>4. It protects memory</h2><p>Archives and digital preservation keep records and culture safe for future generations.</p><h2>5. It is a recognised profession</h2><p>In Nigeria, librarians are registered by the Librarians’ Registration Council of Nigeria (LRCN).</p>', '' ),
	);
}

function tl_demo_achievements() {
	return array(
		array( 'National LIS essay competition finalist', 'Mariam Olaniyan', 'Student', '300 Level', 'Competition', 'Nigerian Library Association student essay competition', '-18 days', 'student-leadership-campus.jpg' ),
		array( 'Research grant for digital archives study', 'Dr. E. O. Fashola', 'Lecturer', 'Senior Lecturer', 'Research Achievement', 'University research grant', '-75 days', 'digital-archive.jpg' ),
		array( 'Best paper award at a national LIS conference', 'Dr. R. I. Ajayi', 'Lecturer', 'Senior Lecturer', 'Academic Award', 'National LIS conference', '-120 days', 'postgraduate-research-seminar.jpg' ),
		array( 'Alumna appointed Head of Records at a state judiciary', 'Kemi Odukoya', 'Alumnus', 'Class of 2015', 'Professional Certification', 'Ogun State Judiciary', '-45 days', 'records-data-stewardship.jpg' ),
		array( 'Alumnus elected to the NLA Ogun State Chapter executive', 'Tunde Bakare', 'Alumnus', 'Class of 2012', 'Leadership', 'Nigerian Library Association, Ogun State Chapter', '-95 days', 'lis-careers-workshop.jpg' ),
		array( 'Postgraduate scholarship awarded', 'S. O. Akinyemi', 'Student', 'PhD candidate', 'Scholarship', 'Postgraduate scholarship', '-150 days', 'postgraduate-defence.jpg' ),
	);
}

function tl_demo_graduates() {
	return array(
		array( 'Adeola Fasanya', '2024', 'First Class', 'Graduate Assistant, University Library', 'Treat every practical class as preparation for your first job. Ask questions and volunteer for projects.' ),
		array( 'Chinedu Okafor', '2023', 'First Class', 'Records Officer, Ogun State Ministry of Education', 'Start your professional network early: join the NLA student chapter and attend conferences.' ),
	);
}

function tl_demo_alumni() {
	return array(
		array( 'From SIWES placement to a career in records management', 'Kemi Odukoya', '2015', 'Records Manager', 'A commercial bank', 'Records', 'My SIWES placement in a registry showed me how much organisations depend on good records. Today I lead a team that manages them.', "Records lifecycle management\nClassification\nInformation governance" ),
		array( 'Building digital collections at a university library', 'Tunde Bakare', '2012', 'Digital Librarian', 'A Nigerian university library', 'Libraries', 'Cataloguing and metadata classes are the foundation of everything I do with digital collections.', "Metadata\nDigitisation\nRepository management" ),
		array( 'Information skills in a technology company', 'Funmilayo Adebayo', '2018', 'Content and Taxonomy Specialist', 'A Lagos technology company', 'Technology', 'LIS taught me to organise information so people can find it. Tech companies call that taxonomy and user experience.', "Taxonomy\nUser research\nSearch" ),
	);
}

function tl_demo_opportunities() {
	return array(
		array( 'Assistant Librarian, Learning Services', 'Job', 'Ogun Metropolitan University Library', 'Abeokuta, Ogun State', '+20 days', 'BLIS or a related degree, clear communication and working knowledge of library systems.', 'Support information literacy teaching, reference services and access to print and electronic resources.' ),
		array( 'Digital Archives Project Officer', 'Job', 'West African Heritage Trust', 'Lagos / Hybrid', '+34 days', 'Degree in LIS, archives or records management; understanding of metadata and digital preservation.', 'Coordinate description, digitisation and quality review of a cultural heritage collection.' ),
		array( 'Metadata Assistant Internship', 'Internship and SIWES', 'Open Knowledge Lab Nigeria', 'Remote', '+9 days', 'Final-year LIS students or recent graduates with reliable internet access.', 'Help clean up metadata and review controlled vocabularies for an open educational resources project.' ),
		array( 'Postgraduate research support scholarship', 'Scholarship', 'Foundation scholarship', 'Nigeria', '+55 days', 'MLIS and PhD students in good standing.', 'Support for fieldwork, data collection and conference attendance.' ),
		array( 'Call for papers: Information and society conference', 'Call for Papers', 'Nigerian Library Association, Ogun State Chapter', 'Ijebu-Ode', '+48 days', 'Students, lecturers and professionals.', 'Abstracts are invited on information literacy, digital preservation, indigenous knowledge and AI.' ),
		array( 'Records Officer Graduate Trainee', 'Job', 'Gateway Public Services Commission', 'Ogun State', '-30 days', 'Bachelor’s degree or HND in a relevant discipline.', 'Support registry operations, records classification and controlled access to administrative files.' ),
	);
}

function tl_demo_collections() {
	return array(
		array( 'First BLIS graduating class (photograph)', 'Photograph', 'Department History', 'c. 2012', 'tasued-lis-hero.jpg', 'Public', 'English', '' ),
		array( 'Students at a departmental workshop', 'Photograph', 'Photo Archive', '2024', 'lis-careers-workshop.jpg', 'Public', 'English', '' ),
		array( 'Oral history: market traditions of Ijebu-Ode', 'Oral history interview', 'Oral History', '2025', 'indigenous-knowledge.jpg', 'Community only', 'Yoruba', 'Ìtàn àtẹnudẹ́nu nípa àṣà ọjà ní Ìjẹ̀bú-Òde, tí àwọn àgbàlagbà àdúgbò sọ.' ),
		array( 'Departmental newsletter, first issue', 'Publication', 'Department Publications and Newsletters', '2015', '', 'Public', 'English', '' ),
		array( 'Digital preservation seminar recording', 'Video recording', 'Lectures and Events Archive', '2026', 'digital-preservation-team.jpg', 'Researchers on request', 'English', '' ),
		array( 'Herbal knowledge interview with a local custodian', 'Audio recording', 'Indigenous Knowledge Collection', '2025', '', 'Researchers on request', 'Yoruba', 'Ìfọ̀rọ̀wánilẹ́nuwò nípa ìmọ̀ ewé àti egbò pẹ̀lú olùtọ́jú ìmọ̀ ìbílẹ̀.' ),
		array( 'Best BLIS projects, 2023 (bound volume)', 'Document', 'Student Research Collection', '2023', 'research-showcase.jpg', 'Public', 'English', '' ),
		array( 'Records management students at the archives', 'Photograph', 'Photo Archive', '2025', 'records-data-stewardship.jpg', 'Public', 'English', '' ),
	);
}

/**
 * Courses: code, title, units, semester, status, level, description, area.
 */
function tl_demo_courses() {
	return array(
		array( 'LIS 101', 'Introduction to Library and Information Science', 2, 'First semester', 'Compulsory', '100 Level', 'What LIS is, its history, and the many places information professionals work.', 'Information Management' ),
		array( 'LIS 103', 'Libraries, Information and Society', 2, 'Second semester', 'Compulsory', '100 Level', 'How libraries, archives and information shape communities, democracy and development.', 'Information Behaviour' ),
		array( 'LIS 105', 'Use of the Library and Information Literacy', 2, 'First semester', 'Compulsory', '100 Level', 'Finding, judging and citing information for university study.', 'Information Literacy' ),
		array( 'LIS 201', 'Cataloguing and Classification I', 3, 'First semester', 'Compulsory', '200 Level', 'Describing and organising resources with DDC, LCC and cataloguing rules.', 'Cataloguing and Metadata' ),
		array( 'LIS 203', 'Reference and Information Services', 3, 'Second semester', 'Compulsory', '200 Level', 'Answering questions, interviewing users and choosing the right sources.', 'Information Behaviour' ),
		array( 'LIS 205', 'Introduction to ICT in Libraries', 2, 'Second semester', 'Compulsory', '200 Level', 'Computers, networks, library systems and the web in information work.', 'Digital Libraries' ),
		array( 'LIS 207', 'Children’s Literature', 2, 'First semester', 'Elective', '200 Level', 'Books and media for young people, and how to build reading habits.', 'School and Public Librarianship' ),
		array( 'LIS 301', 'Records and Archives Management', 3, 'First semester', 'Compulsory', '300 Level', 'Managing records from creation to disposal or permanent archiving.', 'Archives and Records Management' ),
		array( 'LIS 303', 'Digital Libraries', 3, 'First semester', 'Compulsory', '300 Level', 'Building and running digital collections, repositories and services.', 'Digital Libraries' ),
		array( 'LIS 307', 'School Library Management', 2, 'First semester', 'Elective', '300 Level', 'Running a school library that supports teaching and reading.', 'School and Public Librarianship' ),
		array( 'LIS 399', 'SIWES (Industrial Training)', 6, 'Second semester', 'Compulsory', '300 Level', 'Six months of supervised work in a library, archive or information centre.', 'Information Management' ),
		array( 'LIS 401', 'Information Retrieval Systems', 3, 'First semester', 'Compulsory', '400 Level', 'How search systems index, match and rank information, and how to evaluate them.', 'Information Retrieval' ),
		array( 'LIS 403', 'Management of Information Institutions', 3, 'First semester', 'Compulsory', '400 Level', 'Planning, staffing, budgeting and leading libraries and information centres.', 'Information Management' ),
		array( 'LIS 405', 'Knowledge Management', 2, 'Second semester', 'Elective', '400 Level', 'Capturing and sharing what people in organisations know.', 'Knowledge Management' ),
		array( 'LIS 407', 'Indigenous Knowledge Systems', 2, 'Second semester', 'Elective', '400 Level', 'Documenting community knowledge ethically, with custodians and in local languages.', 'Indigenous Knowledge' ),
		array( 'LIS 499', 'Research Project', 6, 'Both semesters', 'Compulsory', '400 Level', 'An independent, supervised study on a question that matters to you.', 'Research Support and Scholarly Communication' ),
		array( 'LIS 801', 'Advanced Information Organisation', 3, 'First semester', 'Compulsory', "Master's (MLIS)", 'Metadata standards, linked data and subject access for modern collections.', 'Cataloguing and Metadata' ),
		array( 'LIS 811', 'Research Methods in LIS', 3, 'First semester', 'Compulsory', "Master's (MLIS)", 'Designing and carrying out rigorous research in information science.', 'Research Support and Scholarly Communication' ),
		array( 'LIS 813', 'Scholarly Communication', 2, 'Second semester', 'Elective', "Master's (MLIS)", 'Publishing, open access, research impact and the librarian’s role.', 'Research Support and Scholarly Communication' ),
		array( 'LIS 899', 'Dissertation', 6, 'Both semesters', 'Compulsory', "Master's (MLIS)", 'A supervised dissertation on an approved topic.', 'Research Support and Scholarly Communication' ),
		array( 'LIS 901', 'Advanced Seminar in Information Science', 3, 'First semester', 'Compulsory', 'PhD', 'Current debates and theories in LIS research.', 'Information Behaviour' ),
		array( 'LIS 999', 'Thesis', 12, 'Both semesters', 'Compulsory', 'PhD', 'Original doctoral research, seminars and defence.', 'Research Support and Scholarly Communication' ),
	);
}

/**
 * FAQs from the planning document (Appendix A): question, answer, group.
 */
function tl_demo_faqs() {
	$p = 'Prospective students and parents';
	return array(
		array( 'What is Library and Information Science?', 'Library and Information Science (LIS) is about how information is created, organised, managed, preserved, discovered and used. Students learn to help people find trustworthy information and to manage records, collections, data and digital services.', $p ),
		array( 'Do LIS graduates only work in libraries?', 'No. Libraries are one option among many. LIS graduates work in archives, records units of banks, courts and ministries, technology companies, research institutes, publishing and media houses, NGOs, museums, schools and government.', $p ),
		array( 'Is LIS a technology-related course?', 'Yes. Students learn library systems, databases, digital libraries, search and retrieval, metadata, digital preservation and the responsible use of AI tools, alongside people-centred information services.', $p ),
		array( 'What UTME subjects and O’Level results do I need?', 'You need five O’Level credits including English Language and Mathematics, and the UTME subject combination set by JAMB and the university. Requirements can change each year, so always confirm on the official TASUED admissions page.', $p ),
		array( 'Can I get into LIS through Direct Entry?', 'Yes. Candidates with relevant NCE, ND, IJMB or A’Level qualifications can apply through Direct Entry and usually start at 200 level, subject to the university’s requirements for the year.', $p ),
		array( 'How many years is the programme?', 'The BLIS degree is four years for UTME candidates and three years for Direct Entry candidates.', $p ),
		array( 'What will I study in each level?', 'You start with the foundations of LIS and information literacy, move on to cataloguing, reference services and ICT, then records, digital libraries and SIWES, and finish with information retrieval, management and a research project. See Curriculum by Level for details.', $p ),
		array( 'Where do students go for SIWES?', 'Students spend six months in academic, public and school libraries, archives and records units, media and publishing houses, and ICT or data units, supervised by a workplace supervisor and a lecturer.', 'Current students' ),
		array( 'Will I be registered as a librarian after graduation?', 'Graduates can apply to the Librarians’ Registration Council of Nigeria (LRCN), the body that registers librarians in Nigeria. Registration has its own requirements, which the department explains during the programme.', $p ),
		array( 'What jobs can I get, and where do our graduates work?', 'Graduates work as librarians, archivists, records managers, information officers, metadata and taxonomy specialists, research support specialists, digital collection officers, teachers and lecturers. See “What can I do with an LIS degree?” for more.', $p ),
		array( 'Can I do postgraduate study after LIS, in Nigeria or abroad?', 'Yes. The department offers MLIS and PhD programmes, and LIS graduates also study information science, data, archives and related fields at universities abroad.', 'Postgraduate study' ),
		array( 'Are there scholarships for LIS students?', 'Scholarships and awards are listed under Opportunities as they are announced. Check the university’s official channels for fees and scholarship information.', $p ),
		array( 'Who can I talk to before applying?', 'Contact the department’s admissions contact or send a message through the Contact page. Student ambassadors can also tell you what studying LIS is like.', $p ),
		array( 'How do I join the alumni network?', 'Fill in the alumni registration form on this website. You can choose to mentor students, give a talk, offer placements or share your story.', 'Alumni' ),
	);
}

function tl_demo_milestones() {
	return array(
		array( '2005', 'Tai Solarin University of Education established', 'The university was founded in Ijagun, Ijebu-Ode, Ogun State, with a mission in teacher education.' ),
		array( '2008', 'Library and Information Science programme introduced', 'The department admitted its first students into the BLIS programme.' ),
		array( '2012', 'First BLIS graduates', 'The pioneer class graduated and entered libraries, schools and records units across Nigeria.' ),
		array( '2016', 'Accreditation milestone', 'The programme received full accreditation (date to be confirmed from departmental records).' ),
		array( '2019', 'Master’s (MLIS) programme launched', 'Postgraduate study began with the first MLIS cohort.' ),
		array( '2023', 'PhD programme and the Indigenous Knowledge Project', 'Doctoral research began and the department started documenting community knowledge.' ),
	);
}
