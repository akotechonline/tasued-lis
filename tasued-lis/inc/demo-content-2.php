<?php
/**
 * Second content pack: SIWES guides, research-area write-ups, scholarships and fees,
 * international-student information, career stories, student councils, Indigenous
 * Knowledge research (paid copies), past SIWES reports, and the page layouts that use them.
 * Loaded only while importing.
 *
 * @package TASUED_LIS
 */

defined( 'ABSPATH' ) || exit;

/* ---------------------------------------------------------------------
 * Research area write-ups
 * ------------------------------------------------------------------- */

function tl_demo_area_details() {
	return array(
		'information-behaviour'                        => array( 'lis-careers-workshop.jpg', "Information behaviour is the study of how people need, seek, judge and use information in everyday life, at school and at work. It asks why a farmer trusts a neighbour more than a radio programme, why students start with Google rather than the library catalogue, and how people decide that information is good enough.\n\nAt TASUED LIS we study information behaviour in Nigerian settings: students, artisans, traders, health workers and rural communities. The findings help libraries and information services design around real people instead of assumptions.", "Models of information seeking\nUser studies and survey design\nInformation needs of special groups\nInterviewing and observation methods", "How do Nigerian students decide which online sources to trust?\nWhat information do artisans and traders need, and where do they find it?\nHow does language shape information use in multilingual communities?", "User researcher\nReference and information services librarian\nMarket and social researcher\nInformation officer in NGOs and government" ),
		'information-retrieval'                        => array( 'lis-digital-lab.jpg', "Information retrieval is the science behind search: how systems index documents, match them to a query and rank the results. Every library catalogue, search engine and database depends on it.\n\nStudents learn how indexing, Boolean logic, relevance ranking and evaluation work, and how to design better searches and better search systems. Our research looks at search in Nigerian libraries and the growing role of AI tools in finding information.", "Indexing and abstracting\nSearch strategies and Boolean logic\nRanking and relevance\nEvaluating search systems", "How accurate are AI tools when they answer library reference questions?\nHow can catalogues serve users searching in Yoruba and other Nigerian languages?\nWhat makes a search system easy for first-year students?", "Search and discovery specialist\nDatabase manager\nTaxonomy specialist\nSystems librarian" ),
		'digital-libraries'                            => array( 'digital-archive.jpg', "A digital library is an organised collection of digital materials, with services that help people find and use them. It can hold books, theses, photographs, recordings and data, and can be reached by anyone with a phone.\n\nStudents learn to plan digitisation, run repositories and design online services. The department’s own digital archive and research repository are working examples that students help to build.", "Digitisation standards and workflows\nInstitutional repositories\nDigital library software\nAccess, discovery and user experience", "Are Nigerian university repositories ready for long-term preservation?\nWhat do students expect from a digital library on their phones?\nHow can digital libraries share content that belongs to communities?", "Digital librarian\nRepository manager\nDigitisation officer\nDigital collections specialist" ),
		'archives-and-records-management'              => array( 'records-data-stewardship.jpg', "Records are the evidence of what organisations decided and did; archives keep that evidence, and a community’s memory, for the future. Banks, courts, ministries, schools and companies all depend on good records management to protect rights, stay accountable and save money.\n\nStudents learn the records life cycle, from creation to disposal or permanent preservation, and how to arrange, describe and give access to archives. SIWES placements in registries and archives put this into practice.", "The records life cycle\nClassification and retention schedules\nArchival arrangement and description\nElectronic records management", "How ready are Nigerian local governments for electronic records?\nHow should schools keep student records safely?\nHow can community archives be described ethically?", "Records manager\nArchivist\nRegistry officer\nInformation governance officer" ),
		'information-literacy'                         => array( 'research-showcase.jpg', "Information literacy is the ability to find, evaluate and use information well, and to recognise misinformation. In an age of social media and AI tools it is one of the most important skills a person can have.\n\nOur lecturers teach information literacy to students across the university and run outreach in local secondary schools. Research in this area looks at how Nigerian students judge information and how teaching can make a difference.", "Teaching information skills\nEvaluating sources and spotting misinformation\nCitation and academic integrity\nDesigning workshops and guides", "How well do secondary school pupils evaluate online information?\nHow are students using generative AI for coursework?\nWhich teaching methods improve information skills most?", "Information literacy librarian\nSchool library media specialist\nTeacher and trainer\nFact-checker" ),
		'knowledge-management'                         => array( 'postgraduate-research-seminar.jpg', "Knowledge management helps organisations capture, share and reuse what their people know, so that expertise is not lost when someone retires or leaves. It combines people, processes and technology.\n\nStudents learn how organisations build knowledge-sharing cultures and systems. Research focuses on universities, libraries and public institutions in Nigeria.", "Tacit and explicit knowledge\nKnowledge-sharing cultures\nCommunities of practice\nKnowledge management systems", "How do Nigerian universities keep the knowledge of retiring staff?\nWhat helps or blocks knowledge sharing in academic libraries?\nHow can research data be managed as a shared asset?", "Knowledge manager\nInformation manager\nLearning and development officer\nConsultant" ),
		'indigenous-knowledge'                         => array( 'indigenous-knowledge.jpg', "Indigenous knowledge is the knowledge that communities hold about their history, crafts, plants, health, trade and beliefs, much of it passed on by word of mouth. When elders pass away without it being recorded, it can be lost for ever.\n\nThe department’s Indigenous Knowledge Project records this knowledge with the consent of communities, describes it in Yoruba and English, and agrees access rules with each community. Students take part as researchers and learn ethical documentation in practice.", "Ethical documentation and consent\nOral history methods\nDescribing materials in Yoruba and English\nCommunity access rules", "How can communities control access to their own knowledge?\nHow should oral histories be described so they can be found?\nWhat role can libraries play in protecting cultural heritage?", "Cultural heritage officer\nOral historian\nArchivist\nMuseum documentation officer" ),
		'artificial-intelligence-and-information'      => array( 'lis-digital-lab.jpg', "AI tools now write, summarise and search, but they are only as good as the information they learn from and the way their answers are checked. LIS brings the skills AI needs: organising data, describing it with metadata, evaluating answers and thinking about ethics.\n\nOur research looks at how AI is changing reference services, teaching and student work, and how to use it responsibly.", "Metadata and data quality for AI\nEvaluating AI-generated information\nPrivacy, bias and copyright\nAI in library services", "How accurate and fair are AI answers to library questions?\nHow should students acknowledge AI tools in their work?\nWhat skills do librarians need in an AI age?", "AI content evaluator\nData curator\nMetadata specialist\nDigital services librarian" ),
		'digital-preservation'                         => array( 'digital-preservation-team.jpg', "Digital files are fragile: formats go out of date, storage fails and links break. Digital preservation makes sure that today’s theses, photographs, records and data can still be opened and trusted in twenty or fifty years.\n\nStudents learn file formats, preservation planning and trusted repositories, and practise in the department’s digital archive.", "File formats and migration\nPreservation metadata\nStorage, backup and fixity checks\nTrusted digital repositories", "Are university repositories in Nigeria preserving files properly?\nWhat are the risks to born-digital student records?\nHow can small institutions preserve digital collections cheaply?", "Digital preservation specialist\nDigital archivist\nRepository manager\nData steward" ),
		'information-management'                       => array( 'records-data-stewardship.jpg', "Information management is about getting the right information to the right people at the right time, in businesses, government and NGOs. It covers how information is created, stored, secured, shared and eventually deleted.\n\nStudents learn information governance, systems and policy, preparing them for roles well beyond libraries.", "Information governance\nInformation systems\nPrivacy and data protection\nPolicy and compliance", "How are organisations responding to the Nigeria Data Protection Act?\nHow is information shared between government agencies?\nWhat makes an information policy work in practice?", "Information manager\nData protection officer\nCompliance officer\nBusiness analyst" ),
		'cataloguing-and-metadata'                     => array( 'digital-archive.jpg', "Cataloguing and metadata describe resources so that people and machines can find them. Without good description, even the best collection is invisible.\n\nStudents learn Dewey Decimal and Library of Congress classification, cataloguing rules, MARC and Dublin Core, and how metadata powers digital libraries and search engines.", "Classification (DDC and LCC)\nCataloguing rules and MARC\nDublin Core and digital metadata\nSubject headings and controlled vocabularies", "How well are Yoruba-language materials catalogued in our libraries?\nHow can metadata describe oral histories respectfully?\nWhat metadata do repositories need for long-term access?", "Cataloguer\nMetadata specialist\nTaxonomy specialist\nCollections officer" ),
		'school-and-public-librarianship'              => array( 'student-leadership-campus.jpg', "School and public libraries are often a child’s first contact with books and reliable information. School librarians support teaching and build reading habits; public librarians serve whole communities.\n\nThe department’s strength in teacher education makes this a natural focus. Students learn to run school libraries, choose children’s literature and design reading programmes.", "School library management\nChildren’s and young adult literature\nReading promotion\nCommunity library services", "Do reading clubs improve literacy in public schools?\nHow can school libraries be revitalised with little money?\nWhat services do public libraries offer young people?", "School librarian\nPublic librarian\nReading programme coordinator\nTeacher librarian" ),
		'research-support-and-scholarly-communication' => array( 'postgraduate-research-seminar.jpg', "Research support helps lecturers and postgraduate students find literature, manage data, publish their work and show its impact. Scholarly communication covers how research is shared: journals, open access, repositories and metrics.\n\nStudents learn to support researchers, and our own repository is an example of open scholarship in practice.", "Literature searching and citation management\nOpen access and repositories\nResearch data management\nResearch impact and metrics", "Why do some lecturers not deposit their work in repositories?\nHow can Nigerian research become more visible?\nWhat support do postgraduate students need most?", "Research support librarian\nRepository manager\nResearch data specialist\nJournal editor" ),
		'user-experience'                              => array( 'lis-careers-workshop.jpg', "User experience (UX) is about designing services, websites and spaces around the people who use them. In libraries it means asking users, watching how they work and improving what does not.\n\nStudents learn UX research methods and how to apply them to library services, websites and information systems.", "User research methods\nUsability testing\nService and website design\nAccessibility", "How easy is it for students to use university library websites?\nWhat makes a library space welcoming?\nHow accessible are Nigerian library services to people with disabilities?", "UX researcher\nInformation architect\nWeb content specialist\nService designer" ),
	);
}

/* ---------------------------------------------------------------------
 * Blog posts: student guides and career stories
 * ------------------------------------------------------------------- */

function tl_demo_guide_posts() {
	$table = '<table><thead><tr><th>Organisation</th><th>Location</th><th>Type of placement</th></tr></thead><tbody>'
		. '<tr><td>TASUED University Library</td><td>Ijagun, Ijebu-Ode</td><td>Academic library</td></tr>'
		. '<tr><td>Olabisi Onabanjo University Library</td><td>Ago-Iwoye, Ogun State</td><td>Academic library</td></tr>'
		. '<tr><td>Kenneth Dike Library, University of Ibadan</td><td>Ibadan, Oyo State</td><td>Academic library</td></tr>'
		. '<tr><td>Ogun State public library branches</td><td>Abeokuta, Ijebu-Ode and other towns</td><td>Public library</td></tr>'
		. '<tr><td>National Library of Nigeria state branches</td><td>Abeokuta and other state capitals</td><td>National library</td></tr>'
		. '<tr><td>National Archives of Nigeria</td><td>Ibadan</td><td>Archives</td></tr>'
		. '<tr><td>State ministries, courts and local government registries</td><td>Abeokuta, Ijebu-Ode, Lagos</td><td>Records management</td></tr>'
		. '<tr><td>Federal Medical Centre library and records</td><td>Abeokuta</td><td>Medical library and health records</td></tr>'
		. '<tr><td>Research institute libraries</td><td>Ibadan and Lagos</td><td>Special library</td></tr>'
		. '<tr><td>Banks, media houses and publishers</td><td>Lagos and Abeokuta</td><td>Records, media libraries, information units</td></tr>'
		. '<tr><td>Secondary school libraries</td><td>Ijebu-Ode and environs</td><td>School library</td></tr>'
		. '</tbody></table>';
	return array(
		array( 'Where LIS students do SIWES: a placement directory', 'Student Guides', 8, 'records-data-stewardship.jpg', 'The kinds of organisations, and some examples, where TASUED LIS students carry out their six-month SIWES placement, with locations.', '<p>SIWES (the Students Industrial Work Experience Scheme) places 300 level students in real workplaces for six months. This directory lists the kinds of organisations that usually accept Library and Information Science students, with examples and locations. Use it to plan where to apply.</p><p><strong>Important:</strong> organisations decide each year whether they can take students. Always discuss your choice with the departmental SIWES Coordinator before applying, and apply early.</p>' . $table . '<h2>How to choose a placement</h2><ul><li><strong>Match your interest.</strong> If you enjoy records and organisation, a registry or archive is ideal. If you prefer people and teaching, choose an academic or school library.</li><li><strong>Think about travel and cost.</strong> Placements close to home or to friends you can stay with are easier to sustain for six months.</li><li><strong>Ask past students.</strong> Seniors and alumni can tell you which organisations give students real responsibility.</li><li><strong>Apply in writing.</strong> Take an introduction letter from the department, a copy of your student ID and a short CV.</li></ul><h2>Can I do SIWES outside Ogun State, or outside Nigeria?</h2><p>Many students train in Lagos, Oyo and other states. Placements outside Nigeria are rare and need special approval; speak to the SIWES Coordinator well in advance.</p>', 'Archives and Records Management' ),
		array( 'How to fill your SIWES logbook and get it stamped at the SIWES centre', 'Student Guides', 15, 'research-showcase.jpg', 'A step-by-step guide to the SIWES logbook: what to write each day, how supervisors sign it, and what the SIWES centre checks.', '<p>The logbook is the official daily record of your SIWES placement. Your industry supervisor, your departmental supervisor and the university SIWES centre all read it, and it counts towards your grade. A well-kept logbook also makes writing your final report much easier.</p><h2>Before you start</h2><ol><li>Collect your logbook and ITF forms from the university SIWES centre after the departmental orientation.</li><li>Fill in the personal details page clearly, attach a passport photograph and have the page stamped.</li><li>Submit the commencement form to your placement organisation in your first week and return the signed copy as instructed.</li></ol><h2>Every day</h2><ul><li>Write the date, the section you worked in and what you did, in full sentences. For example: <em>Catalogued 25 new books using the Dewey Decimal Classification and entered the records into the library system.</em></li><li>Note anything new you learnt: a tool, a procedure, a term.</li><li>Add simple diagrams where they help, such as the layout of a registry or the steps in a workflow.</li><li>Never leave days blank. If you were absent, say why.</li></ul><h2>Every week</h2><ul><li>Write a short weekly summary.</li><li>Ask your industry supervisor to sign and stamp the week.</li></ul><h2>Supervision visits</h2><p>A lecturer will visit or call during your placement. They will read your logbook, ask about your work and sign it. Keep it with you at work at all times.</p><h2>At the end</h2><ol><li>Ask your industry supervisor to complete the assessment form and the final page of the logbook.</li><li>Take the logbook to the departmental SIWES Coordinator for signing, then to the university SIWES centre for verification and stamping before the deadline.</li><li>Keep photocopies of every signed page.</li></ol><h2>Common mistakes</h2><ul><li>Filling several weeks at once from memory: supervisors notice.</li><li>Copying another student’s entries.</li><li>Missing signatures or stamps.</li><li>Losing the logbook: it cannot easily be replaced.</li></ul>', 'Information Management' ),
		array( 'How to write your SIWES report: structure, tips and a sample outline', 'Student Guides', 22, 'postgraduate-research-seminar.jpg', 'What to include in your SIWES technical report, chapter by chapter, plus formatting tips and how the report and defence are assessed.', '<p>When your placement ends you will write a technical report on your SIWES experience and present it at a short defence. The report shows what you did, what you learnt and how it connects to your LIS courses.</p><h2>Recommended structure</h2><ol><li><strong>Preliminary pages:</strong> title page, certification (signed by your supervisor), dedication, acknowledgements, abstract and table of contents.</li><li><strong>Chapter one: Introduction.</strong> What SIWES is, its objectives, and the aims of your placement.</li><li><strong>Chapter two: The organisation.</strong> History, mission, structure (an organisation chart helps) and the sections you worked in.</li><li><strong>Chapter three: Work done and experience gained.</strong> The main part of the report. Describe each section, the tasks you carried out and the skills you learnt, with examples and photographs where allowed.</li><li><strong>Chapter four: Problems encountered and recommendations.</strong> Be honest and constructive.</li><li><strong>Chapter five: Summary and conclusion.</strong></li><li><strong>References and appendices:</strong> forms, samples of work, photographs.</li></ol><h2>Formatting tips</h2><ul><li>Use the department’s format: usually A4, Times New Roman 12 point, 1.5 line spacing, with page numbers.</li><li>Use APA style for references.</li><li>Ask permission before including photographs or documents from your placement.</li><li>Proofread, then ask a friend to proofread.</li></ul><h2>The defence</h2><p>You will present a short summary of your placement to a panel of lecturers and answer questions. Bring your logbook and a printed copy of your report. The best reports are added to the department’s repository, where you can read past SIWES reports for ideas.</p>', 'Information Management' ),
		array( 'A day in the life of a records manager at a Lagos bank', 'Careers in LIS', 30, 'records-data-stewardship.jpg', 'From retention schedules to data protection requests: what an LIS graduate does all day in a commercial bank.', '<p><strong>8:00 am.</strong> Kemi checks the overnight requests: a branch needs a customer’s account-opening documents from 2014, and the legal team wants every file connected to a dispute.</p><p><strong>10:00 am.</strong> A meeting with IT about moving paper records to the electronic records system. Kemi’s job is to make sure files are classified the same way in both systems, so they can still be found.</p><p><strong>1:00 pm.</strong> Training new staff on the bank’s retention schedule: what must be kept, for how long, and what can be destroyed.</p><p><strong>3:00 pm.</strong> A data protection request: a customer wants to know what records the bank holds about them. Kemi coordinates the search.</p><h2>The LIS skills she uses</h2><ul><li>Classification and indexing</li><li>Records life cycle and retention</li><li>Information governance and data protection</li><li>Training and communication</li></ul><p>“My SIWES in a registry taught me how much organisations depend on good records,” Kemi says. “The bank hired me because I could organise information and explain why it matters.”</p>', 'Archives and Records Management' ),
		array( 'From BLIS to UX research: one graduate’s path into tech', 'Careers in LIS', 36, 'lis-careers-workshop.jpg', 'How cataloguing, user studies and information retrieval led to a career designing apps in a Lagos technology company.', '<p>Funmilayo graduated with a BLIS in 2018. Today she is a content and taxonomy specialist at a Lagos technology company, helping millions of users find what they need in an app.</p><h2>How LIS led to tech</h2><ul><li><strong>Cataloguing</strong> taught her to organise information into clear categories: the basis of an app’s menus and search.</li><li><strong>User studies</strong> taught her to interview and observe users, now her daily UX research work.</li><li><strong>Information retrieval</strong> helped her understand how search ranks results.</li></ul><h2>Her advice</h2><p>“Learn a little about design and data while you study. Build a portfolio: a library guide you designed, a small survey you ran, a website you organised. Tech companies care what you can show.”</p>', 'User Experience' ),
		array( 'What does a school librarian actually do all day?', 'Careers in LIS', 44, 'student-leadership-campus.jpg', 'Reading clubs, information skills lessons and a lot of problem solving: inside a secondary school library in Ogun State.', '<p>A school librarian does much more than lend books. In a typical week they teach information skills lessons, run a reading club, help teachers find resources for their lessons, organise the collection and look after the library’s computers.</p><h2>A typical week</h2><ul><li>Two information skills lessons with JSS classes: how to search, how to tell whether a website can be trusted.</li><li>A lunchtime reading club where pupils choose and discuss books.</li><li>Ordering and cataloguing new books.</li><li>Preparing a display for World Book Day.</li></ul><p>The department’s strength in teacher education makes TASUED LIS graduates well prepared for this role.</p>', 'School and Public Librarianship' ),
		array( 'Data librarian: the job you didn’t know existed', 'Careers in LIS', 52, 'lis-digital-lab.jpg', 'Researchers produce huge amounts of data. Data librarians help them describe it, store it safely and share it.', '<p>Universities and research institutes produce more data than ever: survey results, interviews, images, measurements. A data librarian helps researchers plan how they will manage their data, describe it with metadata, store it safely and share it when the project ends.</p><h2>Skills you need</h2><ul><li>Metadata and documentation</li><li>Research data management planning</li><li>Basic spreadsheet and data skills</li><li>Understanding of privacy and ethics</li></ul><p>It is a growing field worldwide, and Nigerian universities and research institutes are starting to create these roles.</p>', 'Research Support and Scholarly Communication' ),
	);
}

/* ---------------------------------------------------------------------
 * FAQs: SIWES fun facts, international applicants, scholarships
 * ------------------------------------------------------------------- */

function tl_demo_faqs_v2() {
	$s = 'SIWES';
	$i = 'International applicants';
	$f = 'Fees and scholarships';
	return array(
		array( 'What does SIWES stand for?', 'Students Industrial Work Experience Scheme. It is Nigeria’s national work-placement programme for students in professional courses, managed by the Industrial Training Fund (ITF) together with universities.', $s ),
		array( 'How old is SIWES?', 'SIWES was established in 1973, which makes it one of the oldest national student internship programmes in Africa. Generations of Nigerian librarians and archivists started their careers on a SIWES placement.', $s ),
		array( 'Is SIWES like an internship?', 'Yes. If you are not from Nigeria, think of SIWES as a compulsory, supervised internship that counts towards your degree. For LIS students it lasts six months, in the 300 level.', $s ),
		array( 'Do students get paid during SIWES?', 'The Industrial Training Fund pays a small allowance to eligible students, and some organisations give their own stipend. Do not plan your budget around it: payments can be delayed.', $s ),
		array( 'Can I find my own placement?', 'Yes, many students do. Discuss your choice with the SIWES Coordinator first so the department can confirm the organisation is suitable and can supervise you.', $s ),
		array( 'Fun fact: what is the strangest thing a student has catalogued on SIWES?', 'Past students have catalogued old court exhibits, radio recordings from the 1970s and a collection of hand-written family histories. Every placement brings surprises.', $s ),
		array( 'Can international students study at TASUED?', 'Yes. International applicants should contact the university admissions office for the admission route, documents and fees that apply to them. Teaching is in English.', $i ),
		array( 'My qualifications are not WAEC or NECO. Can I still apply?', 'Usually yes. Equivalent secondary school qualifications such as GCE O Level, IGCSE and comparable national certificates are normally considered. The university confirms equivalence during admission.', $i ),
		array( 'Do I need a visa to study in Nigeria?', 'Most international students need a Nigerian student visa or residence permit. The university provides an admission letter to support the application. Check the requirements with the Nigerian embassy in your country.', $i ),
		array( 'Do international students do SIWES?', 'Yes. SIWES is part of the degree for all BLIS students. The department helps international students find a suitable placement in Nigeria.', $i ),
		array( 'How much are school fees?', 'Fees are set by the university each session and differ for new and returning students and for postgraduate students. The official amounts are published on the university portal. The department never collects fees in cash.', $f ),
		array( 'How do I pay school fees?', 'Generate your payment invoice on the university student portal and pay through the approved online channels or banks. Keep your receipt and upload it as instructed to complete registration.', $f ),
		array( 'Can I get a student loan?', 'The Nigerian Education Loan Fund (NELFUND) offers interest-free loans to eligible Nigerian students in public tertiary institutions to cover tuition and some living costs. Apply on the official NELFUND website.', $f ),
		array( 'Which scholarships can LIS students apply for?', 'Federal and state government scholarships and bursaries, foundation scholarships, professional association awards and departmental prizes. Current ones are listed on this page as they open.', $f ),
	);
}

/* ---------------------------------------------------------------------
 * Records: scholarships, councils, SIWES reports, Indigenous Knowledge research
 * ------------------------------------------------------------------- */

function tl_demo_scholarships() {
	return array(
		array( 'Nigerian Education Loan Fund (NELFUND) student loan', 'Scholarship', 'Nigerian Education Loan Fund', 'Nigeria (online)', '', 'Nigerian students admitted into public universities, polytechnics and colleges of education.', 'Interest-free student loans covering tuition and some living costs, repaid after graduation and employment.', 'https://www.nelf.gov.ng/', "Create an account on the NELFUND portal\nProvide your admission and student details\nUpload the required documents\nTrack your application on the portal" ),
		array( 'Jim Ovia Foundation Leaders Scholarship', 'Scholarship', 'Jim Ovia Foundation', 'Nigeria', '+70 days', 'Nigerian undergraduates with strong academic records (check current criteria).', 'A merit scholarship for Nigerian undergraduates with leadership potential.', 'https://www.jimoviafoundation.org/', "Read the eligibility rules on the foundation’s website\nPrepare your transcript and recommendation letter\nApply online before the deadline" ),
		array( 'State government scholarships and bursaries', 'Scholarship', 'State scholarship boards', 'Your state of origin', '', 'Indigenes of the awarding state; criteria vary by state.', 'Most state governments run scholarship or bursary schemes for their indigenes studying in Nigerian universities.', '', "Check your state scholarship board’s announcements\nObtain a certificate of state of origin\nApply with your admission letter and results" ),
		array( 'Departmental prizes for top students', 'Scholarship', 'Department of Library and Information Science', 'Ijebu-Ode', '', 'Current BLIS students with outstanding results.', 'Prizes awarded each year to the best students at each level and to the best graduating student.', '', "No application needed: prizes are awarded on results" ),
	);
}

function tl_demo_councils() {
	return array(
		array( '2025/2026 Executive Council', '2025/2026', 'Oluwatobi Adeyemi', '400 Level', 'student-leadership-campus.jpg', "Vice President | Mariam Olaniyan | 300 Level\nGeneral Secretary | David Eze | 300 Level\nAssistant General Secretary | Aisha Bello | 200 Level\nFinancial Secretary | Grace Ibe | 300 Level\nTreasurer | Kunle Ojo | 300 Level\nPublic Relations Officer | Samuel Kolawole | 300 Level\nSocial Director | Temi Adewale | 200 Level\nSports Director | Ibrahim Musa | 200 Level\nWelfare Officer | Blessing Okon | 300 Level" ),
		array( '2024/2025 Executive Council', '2024/2025', 'Halimat Bakare', '400 Level', 'lis-careers-workshop.jpg', "Vice President | Chidi Nwosu | 300 Level\nGeneral Secretary | Folake Alabi | 300 Level\nFinancial Secretary | Yusuf Abdullahi | 300 Level\nPublic Relations Officer | Esther Daniel | 300 Level\nSocial Director | Tobi Fashola | 200 Level" ),
		array( '2023/2024 Executive Council', '2023/2024', 'Chinedu Okafor', '400 Level', 'research-showcase.jpg', "Vice President | Adeola Fasanya | 300 Level\nGeneral Secretary | Rukayat Lawal | 300 Level\nFinancial Secretary | Emeka Obi | 300 Level\nPublic Relations Officer | Sade Ogun | 300 Level" ),
	);
}

/** Rows: title, author, type, year, areas, supervisor, abstract, keywords, access, price. */
function tl_demo_research_v2() {
	return array(
		array( 'SIWES report: experience at the Ogun State public library, Abeokuta', 'Adeyemi, O. T.', 'SIWES report', '2025', array( 'School and Public Librarianship' ), 'Mr. K. S. Adebowale', 'A report on six months of industrial training in a public library: circulation, cataloguing, children’s services and outreach, with recommendations for improving services to young readers.', "SIWES\npublic library\ncirculation\nchildren’s services", 'Open access', '' ),
		array( 'SIWES report: records management at a state ministry registry', 'Eze, D. C.', 'SIWES report', '2025', array( 'Archives and Records Management' ), 'Mr. K. S. Adebowale', 'An account of training in a government registry: file registration, classification, retrieval, and the move towards electronic records.', "SIWES\nregistry\nrecords management\ngovernment", 'Open access', '' ),
		array( 'SIWES report: digitisation work at a university library', 'Bello, A. A.', 'SIWES report', '2024', array( 'Digital Libraries', 'Digital Preservation' ), 'Dr. E. O. Fashola', 'A report on industrial training in an academic library digitisation unit: scanning, quality control, metadata and repository upload.', "SIWES\ndigitisation\nacademic library\nrepository", 'Open access', '' ),
		array( 'SIWES report: health records at a federal medical centre', 'Ibe, G. N.', 'SIWES report', '2024', array( 'Archives and Records Management', 'Information Management' ), 'Mr. K. S. Adebowale', 'Training in a hospital health records department: patient registration, record retrieval, confidentiality and coding.', "SIWES\nhealth records\nconfidentiality\nhospital", 'Open access', '' ),
		array( 'Adire textile knowledge among women dyers in Abeokuta and Ijebu-Ode', 'Ajibade, F. O.', "Master's dissertation", '2025', array( 'Indigenous Knowledge' ), 'Dr. O. A. Salami', 'A study of how women dyers learn, practise and pass on the knowledge of adire resist-dyeing, based on interviews with 18 dyers, and how this knowledge can be documented with their consent.', "adire\nindigenous knowledge\nwomen dyers\noral history", 'Paid (request and buy a copy)', '2500' ),
		array( 'Oriki as an information resource: documenting family praise poetry in Ijebu communities', 'Sodeinde, B. A.', 'PhD thesis', '2025', array( 'Indigenous Knowledge', 'Cataloguing and Metadata' ), 'Dr. O. A. Salami', 'An investigation of oriki (family praise poetry) as a source of historical and genealogical information, proposing a framework for recording, describing and preserving oriki in Yoruba and English.', "oriki\nYoruba\ngenealogy\npreservation", 'Paid (request and buy a copy)', '3500' ),
		array( 'Traditional market information systems in Ijebu-Ode', 'Olumide, K. A.', 'Undergraduate project', '2024', array( 'Indigenous Knowledge', 'Information Behaviour' ), 'Mrs. B. F. Odunuga', 'How traders in traditional markets share information about prices, supplies and market days, and the role of market leaders (iyaloja) in that system.', "markets\ntraders\ninformation sharing\niyaloja", 'Paid (request and buy a copy)', '1500' ),
		array( 'Transmission of herbal knowledge among traditional healers in Ogun State', 'Adebanjo, M. T.', "Master's dissertation", '2024', array( 'Indigenous Knowledge' ), 'Dr. O. A. Salami', 'A study of how traditional healers learn and pass on knowledge of medicinal plants, and the ethical questions raised by documenting it.', "herbal medicine\ntraditional healers\nethics\nknowledge transmission", 'Paid (request and buy a copy)', '2500' ),
	);
}

/** Opportunity links and fees for the sample jobs. */
function tl_demo_opp_links() {
	return array(
		'Assistant Librarian, Learning Services' => 'https://www.jobberman.com/',
		'Digital Archives Project Officer'       => 'https://www.jobberman.com/',
		'Metadata Assistant Internship'          => 'https://www.linkedin.com/jobs/',
		'Records Officer Graduate Trainee'       => 'https://www.jobberman.com/',
		'Postgraduate research support scholarship' => tl_page_url( 'contact' ),
		'Call for papers: Information and society conference' => tl_page_url( 'contact' ),
	);
}

/* ---------------------------------------------------------------------
 * Layouts (pages changed in this pack)
 * ------------------------------------------------------------------- */

function tl_glossary_cards( $keys = array() ) {
	$all = array(
		'jamb'   => array( 'JAMB', 'Joint Admissions and Matriculation Board: the national body that runs university entrance in Nigeria.' ),
		'utme'   => array( 'UTME', 'Unified Tertiary Matriculation Examination: the JAMB entrance exam taken by school leavers.' ),
		'post'   => array( 'Post-UTME', 'The university’s own screening after the UTME.' ),
		'olevel' => array( 'O’Level (WAEC / NECO)', 'Senior secondary school certificate results. International equivalents such as IGCSE are usually accepted.' ),
		'de'     => array( 'Direct Entry', 'Admission straight into 200 level with A’Level, NCE, ND or IJMB qualifications.' ),
		'caps'   => array( 'JAMB CAPS', 'JAMB’s online system where you accept your admission offer.' ),
		'siwes'  => array( 'SIWES', 'Students Industrial Work Experience Scheme: Nigeria’s compulsory six-month internship for students in professional courses.' ),
		'itf'    => array( 'ITF', 'Industrial Training Fund: the federal agency that manages SIWES.' ),
		'nysc'   => array( 'NYSC', 'National Youth Service Corps: one year of national service for Nigerian graduates under 30.' ),
		'cgpa'   => array( 'CGPA', 'Cumulative Grade Point Average on a 5-point scale. A First Class is 4.50 and above.' ),
		'lrcn'   => array( 'LRCN', 'Librarians’ Registration Council of Nigeria: registers and regulates librarians.' ),
		'level'  => array( '100 to 400 Level', 'Year of study: 100 Level is the first year, 400 Level the final year.' ),
	);
	$rows = array();
	foreach ( $keys ? $keys : array_keys( $all ) as $k ) {
		$rows[] = tl_card_row( '', $all[ $k ][0], $all[ $k ][1] );
	}
	return tl_rows( $rows );
}

function tl_layouts_v2() {
	$apply = tl_ext( tl_opt( 'admissions_url' ) );
	$L     = array();

	$L['siwes'] = array(
		tl_ph( '', 'SIWES and Practicum', 'SIWES (Students Industrial Work Experience Scheme) is Nigeria’s national work-placement programme. LIS students spend six months in their 300 level working in a library, archive, records office or information centre.', array( 'image' => tl_img( 'records-data-stewardship.jpg' ), 'btn1_text' => 'Placement directory', 'btn1_link' => tl_post_link( 'Where LIS students do SIWES: a placement directory' ), 'btn2_text' => 'Past SIWES reports', 'btn2_link' => array( 'url' => add_query_arg( 'rcol', 'siwes', tl_page_url( 'research-showcase' ) ) . '#tl-repo', 'is_external' => '', 'nofollow' => '' ) ) ),
		tl_el( 'tl-glance', array( 'items' => tl_rows( array( array( 'icon' => 'briefcase', 'label' => 'What it is', 'value' => 'A compulsory, supervised internship' ), array( 'icon' => 'landmark', 'label' => 'Run by', 'value' => 'Industrial Training Fund (ITF) with the university' ), array( 'icon' => 'clock', 'label' => 'Length', 'value' => 'Six months' ), array( 'icon' => 'calendar', 'label' => 'When', 'value' => '300 Level' ), array( 'icon' => 'book', 'label' => 'Course', 'value' => 'LIS 329 (Industrial Practice / SIWES)' ), array( 'icon' => 'check-circle', 'label' => 'Assessed by', 'value' => 'Logbook, supervisor reports, report and defence' ) ) ) ) ),
		tl_el( 'tl-text-media', array( 'title' => 'SIWES explained', 'text' => '<p>Every Nigerian university student in a professional course must complete SIWES, the Students Industrial Work Experience Scheme. It was created in 1973 so that students graduate with real work experience, not just classroom knowledge.</p><p><strong>If you are new to the Nigerian system,</strong> think of SIWES as a compulsory, assessed internship. You work full time in an approved organisation, keep a daily logbook, are visited by a lecturer, and finish with a written report and a short presentation. It counts towards your degree.</p><p>For LIS students, SIWES is where cataloguing, records management, reference work and digital skills become real.</p>', 'points' => "Six months of real work in an information setting\nSupervised by the workplace and a lecturer\nCounts towards your BLIS degree\nOften leads to a first job offer", 'image' => tl_img( 'lis-digital-lab.jpg' ) ) ),
		tl_el( 'tl-steps', array( 'title' => 'The SIWES process, step by step', 'layout' => 'list', 'tl_width' => 'medium', 'tl_bg' => 'surface', 'items' => tl_rows( array( array( 'title' => 'Orientation (before the placement)', 'text' => 'Attend the departmental and university SIWES orientation. Collect your logbook and ITF forms from the SIWES centre.' ), array( 'title' => 'Find and confirm a placement', 'text' => 'Choose an organisation (see the placement directory), get an introduction letter from the department and confirm acceptance with the SIWES Coordinator.' ), array( 'title' => 'Start work and submit your commencement form', 'text' => 'Begin the placement and return the signed commencement form in your first week.' ), array( 'title' => 'Keep your logbook every day', 'text' => 'Record your daily work, have it signed weekly, and keep it with you for supervision visits.', 'link_text' => 'How to fill the logbook', 'link' => tl_post_link( 'How to fill your SIWES logbook and get it stamped at the SIWES centre' ) ), array( 'title' => 'Supervision visit', 'text' => 'A lecturer visits or calls to check your progress and sign your logbook.' ), array( 'title' => 'Report and defence (after the placement)', 'text' => 'Write your technical report, present it to a panel and submit the logbook and assessment forms.', 'link_text' => 'How to write the report', 'link' => tl_post_link( 'How to write your SIWES report: structure, tips and a sample outline' ) ) ) ) ) ),
		tl_el(
			'tl-cards',
			array(
				'title'     => 'Typical places of placement',
				'intro'     => 'LIS students train in many kinds of organisations. See the directory for examples and locations.',
				'cols'      => '3',
				'link_text' => 'Full placement directory',
				'link_url'  => tl_post_link( 'Where LIS students do SIWES: a placement directory' ),
				'items'     => tl_rows(
					array(
						tl_card_row( 'library', 'Academic libraries', 'University and polytechnic libraries in Ijebu-Ode, Ago-Iwoye, Ibadan and Lagos.' ),
						tl_card_row( 'book', 'Public and national libraries', 'State public library branches and National Library of Nigeria branches.' ),
						tl_card_row( 'archive', 'Archives', 'National and state archives, and university archives.' ),
						tl_card_row( 'file-text', 'Records offices and registries', 'Ministries, courts, local governments, banks and hospitals.' ),
						tl_card_row( 'school', 'School libraries', 'Secondary school libraries and resource centres.' ),
						tl_card_row( 'database', 'Media, publishing and data units', 'Broadcasters, newspapers, publishers and information units in companies.' ),
					)
				),
			)
		),
		tl_el(
			'tl-cards',
			array(
				'title' => 'SIWES guides',
				'style' => 'image',
				'cols'  => '3',
				'tl_bg' => 'surface',
				'items' => tl_rows(
					array(
						array( 'image' => tl_img( 'records-data-stewardship.jpg' ), 'title' => 'Placement directory', 'text' => 'Where LIS students do SIWES, with locations and types of placement.', 'link' => tl_post_link( 'Where LIS students do SIWES: a placement directory' ), 'link_text' => 'Read the guide' ),
						array( 'image' => tl_img( 'research-showcase.jpg' ), 'title' => 'Filling your logbook', 'text' => 'What to write each day, signatures, stamps and the SIWES centre.', 'link' => tl_post_link( 'How to fill your SIWES logbook and get it stamped at the SIWES centre' ), 'link_text' => 'Read the guide' ),
						array( 'image' => tl_img( 'postgraduate-research-seminar.jpg' ), 'title' => 'Writing your SIWES report', 'text' => 'Structure, formatting and the defence.', 'link' => tl_post_link( 'How to write your SIWES report: structure, tips and a sample outline' ), 'link_text' => 'Read the guide' ),
					)
				),
			)
		),
		tl_el( 'tl-repository', array( 'title' => 'Past SIWES reports', 'intro' => 'Read reports by past students for ideas on structure and content.', 'mode' => 'recent', 'collection' => 'siwes', 'per_page' => 4, 'search_box' => '', 'link_text' => 'All SIWES reports', 'link_url' => array( 'url' => add_query_arg( 'rcol', 'siwes', tl_page_url( 'research-showcase' ) ) . '#tl-repo', 'is_external' => '', 'nofollow' => '' ) ) ),
		tl_el( 'tl-faqs', array( 'title' => 'SIWES questions and fun facts', 'group' => 'siwes', 'count' => 10, 'tl_bg' => 'surface', 'link_text' => 'Ask the SIWES Coordinator', 'link_url' => tl_lnk( 'contact' ) ) ),
		tl_el( 'tl-cards', array( 'title' => 'Terms you will hear', 'style' => 'line', 'cols' => '3', 'items' => tl_glossary_cards( array( 'siwes', 'itf', 'level' ) ) ) ),
		tl_el( 'tl-opportunities', array( 'title' => 'Current placements and internships', 'types' => array( 'internship-and-siwes' ), 'count' => 3, 'tl_bg' => 'tint', 'empty_text' => 'New placement offers will be posted here.' ) ),
	);

	$L['fees-and-scholarships'] = array(
		tl_ph( '', 'School Fees and Scholarships', 'What studying costs, how to pay, and the scholarships, loans and prizes available to LIS students.', array( 'btn1_text' => 'Official fee information', 'btn1_link' => tl_ext( tl_opt( 'university_url' ) ), 'btn2_text' => 'Apply for a student loan', 'btn2_link' => tl_ext( 'https://www.nelf.gov.ng/' ) ) ),
		tl_el( 'tl-text-media', array( 'title' => 'Understanding school fees', 'text' => '<p>School fees at Tai Solarin Federal University of Education are set by the university for each academic session. They differ for new and returning students, for undergraduate and postgraduate programmes, and for international students. The official amounts are always published on the university portal.</p><p>The department never collects school fees in cash or through personal accounts.</p>', 'points' => "Acceptance fee (new students, once)\nTuition and school charges (each session)\nFaculty and departmental dues\nSIWES, project and fieldwork costs\nAccommodation (if you live on campus)\nBooks and study materials", 'image' => tl_img( 'student-leadership-campus.jpg' ) ) ),
		tl_el( 'tl-steps', array( 'title' => 'How to pay school fees', 'tl_bg' => 'surface', 'items' => tl_rows( array( array( 'title' => 'Log in to the portal', 'text' => 'Use your student or applicant number on the official university portal.' ), array( 'title' => 'Generate an invoice', 'text' => 'Select the fees for your level and session to get a payment reference.' ), array( 'title' => 'Pay', 'text' => 'Pay online or at an approved bank using the reference.' ), array( 'title' => 'Keep your receipt', 'text' => 'Download or print the receipt and upload it if asked.' ), array( 'title' => 'Complete registration', 'text' => 'Register your courses and submit documents to the department.' ) ) ) ) ),
		tl_el( 'tl-notice', array( 'tone' => 'gold', 'icon' => 'lock', 'title' => 'Avoid fee scams', 'text' => 'Only pay through the official university portal or approved banks. Nobody in the department will ask you to pay fees into a personal account.', 'link_text' => 'Official university website', 'link_url' => tl_ext( tl_opt( 'university_url' ) ), 'tl_width' => 'medium', 'tl_pt' => 's' ) ),
		tl_el( 'tl-opportunities', array( 'title' => 'Scholarships, loans and prizes', 'intro' => 'Current schemes LIS students can apply for. Open each one for eligibility and how to apply.', 'types' => array( 'scholarship' ), 'count' => 20, 'hide_closed' => '', 'show_filters' => '' ) ),
		tl_el( 'tl-steps', array( 'title' => 'How to apply for a scholarship', 'layout' => 'list', 'tl_width' => 'medium', 'tl_bg' => 'surface', 'items' => tl_rows( array( array( 'title' => 'Check eligibility', 'text' => 'Read who can apply: level, state of origin, grades, financial need.' ), array( 'title' => 'Prepare documents', 'text' => 'Usually an admission letter or student ID, recent results, a recommendation letter from a lecturer and a short personal statement.' ), array( 'title' => 'Ask for a recommendation early', 'text' => 'Give your lecturer at least two weeks and a copy of your CV.' ), array( 'title' => 'Apply on the official website', 'text' => 'Never pay anyone to apply for a scholarship.' ), array( 'title' => 'Tell the department', 'text' => 'Let us know if you win so we can celebrate you.', 'link_text' => 'Share your news', 'link' => tl_lnk( 'submit-news' ) ) ) ) ) ),
		tl_el( 'tl-cards', array( 'title' => 'For international students', 'cols' => '2', 'items' => tl_rows( array( tl_card_row( 'globe', 'Fees for international students', 'International students pay fees set by the university, which may differ from those for Nigerian students. Ask the admissions office for the current schedule.', 'admissions', 'International applicants' ), tl_card_row( 'award', 'Scholarships from home', 'Many governments and foundations fund study abroad. Check what your country offers before you apply.' ) ) ) ) ),
		tl_el( 'tl-faqs', array( 'title' => 'Fees questions', 'group' => 'fees-and-scholarships', 'count' => 10, 'tl_bg' => 'surface' ) ),
	);

	$L['student-leaders'] = array(
		tl_ph( '', 'Student Leaders', 'The executives of the Library and Information Science Students’ Association, session by session, and our student ambassadors.' ),
		tl_el( 'tl-councils', array( 'title' => 'Student executive councils', 'intro' => 'Select a session to see the full executive council.', 'count' => 12 ) ),
		tl_el( 'tl-people', array( 'eyebrow' => '', 'title' => 'Student ambassadors', 'intro' => 'Ambassadors talk to prospective students and parents about life and study in LIS.', 'groups' => array( 'student-ambassadors' ), 'count' => 50, 'link_text' => '', 'tl_bg' => 'surface' ) ),
	);
	return $L;
}

/** Link value to a post by title (falls back to the news page). */
function tl_post_link( $title ) {
	$p = get_posts( array( 'post_type' => 'post', 'title' => $title, 'numberposts' => 1 ) );
	return array( 'url' => $p ? get_permalink( $p[0] ) : tl_page_url( 'news' ), 'is_external' => '', 'nofollow' => '' );
}

/** Elementor core text block in a reading-width container (legal pages). */
function tl_el_text( $html ) {
	return array(
		'id'       => tl_el_id(),
		'elType'   => 'container',
		'isInner'  => false,
		'settings' => array( 'content_width' => 'boxed', 'boxed_width' => array( 'unit' => 'px', 'size' => 760, 'sizes' => array() ), 'padding' => array( 'unit' => 'px', 'top' => '64', 'right' => '24', 'bottom' => '80', 'left' => '24', 'isLinked' => false ) ),
		'elements' => array( array( 'id' => tl_el_id(), 'elType' => 'widget', 'widgetType' => 'text-editor', 'settings' => array( 'editor' => $html ), 'elements' => array() ) ),
	);
}

/**
 * Inserts elements into a layout before the first element of a given widget type.
 */
function tl_insert_before( $layout, $widget, $elements ) {
	foreach ( $layout as $i => $el ) {
		if ( isset( $el['elements'][0]['widgetType'] ) && $widget === $el['elements'][0]['widgetType'] ) {
			array_splice( $layout, $i, 0, $elements );
			return $layout;
		}
	}
	return array_merge( $layout, $elements );
}

/**
 * Final layouts for the pages changed in this pack (merged over the earlier ones).
 */
function tl_final_layouts() {
	$base = array_merge( tl_page_layouts(), tl_extra_layouts() );
	$v2   = tl_layouts_v2();
	$out  = array();

	// Programme pages: lecturers, facilities, key terms and international note before the contact card.
	$facilities = tl_el( 'tl-cards', array( 'title' => 'Facilities you will use', 'style' => 'image', 'cols' => '3', 'lightbox' => 'yes', 'link_text' => 'All facilities', 'link_url' => tl_lnk( 'facilities' ), 'items' => tl_rows( array( array( 'image' => tl_img( 'lis-digital-lab.jpg' ), 'title' => 'Digital library laboratory', 'text' => 'Cataloguing, databases and digitisation practice.' ), array( 'image' => tl_img( 'research-showcase.jpg' ), 'title' => 'Departmental library', 'text' => 'Reference collection, theses and journals.' ), array( 'image' => tl_img( 'postgraduate-research-seminar.jpg' ), 'title' => 'Seminar room', 'text' => 'Seminars, defences and guest lectures.' ) ) ) ) );
	$intl       = tl_el( 'tl-notice', array( 'tone' => 'info', 'icon' => 'globe', 'title' => 'Applying from outside Nigeria?', 'text' => 'International applicants are welcome. Teaching is in English, and equivalent qualifications are usually accepted. See the international applicants section for documents, visas and fees.', 'link_text' => 'International applicants', 'link_url' => array( 'url' => tl_page_url( 'admissions' ) . '#international', 'is_external' => '', 'nofollow' => '' ), 'tl_width' => 'medium', 'tl_pt' => 'm' ) );
	foreach ( array( 'undergraduate' => array( 'olevel', 'de', 'utme', 'siwes', 'cgpa', 'lrcn' ), 'masters' => array( 'nysc', 'cgpa', 'lrcn' ), 'phd' => array( 'nysc', 'cgpa' ) ) as $slug => $terms ) {
		$extra = array(
			tl_el( 'tl-people', array( 'title' => 'Meet some of your lecturers', 'groups' => array( 'lecturers' ), 'count' => 4, 'link_text' => 'All lecturers', 'link_url' => tl_lnk( 'lecturers' ), 'tl_bg' => 'surface' ) ),
			$facilities,
			tl_el( 'tl-cards', array( 'title' => 'Terms explained', 'intro' => 'New to the Nigerian university system? These are terms you will see on this page.', 'style' => 'line', 'cols' => '3', 'items' => tl_glossary_cards( $terms ), 'tl_bg' => 'surface' ) ),
			$intl,
		);
		$out[ $slug ] = tl_insert_before( $base[ $slug ], 'tl-person-card', $extra );
	}

	// Vocational and general studies on the BLIS and curriculum pages.
	if ( function_exists( 'tl_vos_section' ) ) {
		$out['undergraduate'] = tl_insert_before( $out['undergraduate'], 'tl-people', array( tl_vos_section() ) );
		foreach ( $out['undergraduate'] as &$el ) {
			if ( 'tl-courses' === $el['elements'][0]['widgetType'] ) {
				$el['elements'][0]['settings']['levels'] = array( '100-level', '200-level', '300-level', '400-level', 'vocational-studies-vos' );
			}
		}
		unset( $el );
		$out['undergraduate'] = tl_insert_before( $out['undergraduate'], 'tl-cards', array() );
		$out['curriculum']    = array_merge( $base['curriculum'], array( tl_course_key(), tl_vos_section() ) );
	}

	// Admissions: international applicants and key terms.
	$out['admissions'] = tl_insert_before(
		$base['admissions'],
		'tl-faqs',
		array(
			tl_at(
				tl_el(
					'tl-cards',
					array(
						'title' => 'International applicants',
						'intro' => 'Students from outside Nigeria are welcome. Here is what is different for you.',
						'cols'  => '2',
						'tl_bg' => 'tint',
						'items' => tl_rows(
							array(
								tl_card_row( 'graduation', 'Qualifications', 'Equivalent secondary school results (for example GCE O Level, IGCSE or national certificates) are normally considered in place of WAEC or NECO. The university confirms equivalence.' ),
								tl_card_row( 'file-text', 'How to apply', 'Contact the university admissions office first: they will tell you the admission route, documents and deadlines that apply to you.', $apply, 'University admissions' ),
								tl_card_row( 'globe', 'Visa and residence', 'Most international students need a Nigerian student visa or residence permit. Your admission letter supports the application. Check with the Nigerian embassy in your country.' ),
								tl_card_row( 'book', 'Language and teaching', 'All teaching and assessment are in English. Some research, such as the Indigenous Knowledge Project, also uses Yoruba.' ),
							)
						),
					)
				),
				'international'
			),
			tl_el( 'tl-faqs', array( 'title' => 'Questions from international applicants', 'group' => 'international-applicants', 'count' => 10, 'layout' => 'split' ) ),
			tl_el( 'tl-cards', array( 'title' => 'Admission terms explained', 'intro' => 'A quick guide to the words used in Nigerian admissions.', 'style' => 'line', 'cols' => '3', 'items' => tl_glossary_cards( array( 'jamb', 'utme', 'post', 'olevel', 'de', 'caps', 'level', 'siwes', 'nysc' ) ), 'tl_bg' => 'surface' ) ),
		)
	);
	$out['how-to-apply'] = array_merge( $base['how-to-apply'], array( tl_el( 'tl-cards', array( 'title' => 'Terms explained', 'style' => 'line', 'cols' => '3', 'items' => tl_glossary_cards( array( 'jamb', 'utme', 'post', 'olevel', 'de', 'caps' ) ) ) ) ) );

	// Careers: scenario stories from the "Careers in LIS" category.
	$out['careers'] = tl_insert_before( $base['careers'], 'tl-alumni', array( tl_el( 'tl-news', array( 'title' => 'Career stories', 'intro' => 'Real scenarios: what LIS graduates do day to day in different jobs. New stories are added to the “Careers in LIS” news category.', 'cats' => array( 'careers-in-lis' ), 'layout' => 'grid', 'count' => 6, 'tl_bg' => 'tint', 'link_text' => 'All career stories', 'link_url' => array( 'url' => get_term_link( 'careers-in-lis', 'category' ) && ! is_wp_error( get_term_link( 'careers-in-lis', 'category' ) ) ? get_term_link( 'careers-in-lis', 'category' ) : tl_page_url( 'news' ), 'is_external' => '', 'nofollow' => '' ) ) ) ) );

	// Indigenous Knowledge: the research list with abstracts and paid copies.
	$out['indigenous-knowledge'] = tl_insert_before( $base['indigenous-knowledge'], 'tl-buy', array( tl_at( tl_el( 'tl-repository', array( 'title' => 'Indigenous Knowledge research', 'intro' => 'Theses, dissertations and projects from the Indigenous Knowledge Project. Abstracts and full records are free to read; full copies can be requested and bought online.', 'mode' => 'recent', 'area' => 'indigenous-knowledge', 'per_page' => 10, 'search_box' => '', 'link_text' => 'Search all Indigenous Knowledge research', 'link_url' => array( 'url' => add_query_arg( 'rarea', 'indigenous-knowledge', tl_page_url( 'research-showcase' ) ) . '#tl-repo', 'is_external' => '', 'nofollow' => '' ) ) ), 'research' ) ) );

	// Facilities: photos open in a gallery.
	$out['facilities'] = $base['facilities'];
	foreach ( $out['facilities'] as &$el ) {
		if ( 'tl-cards' === $el['elements'][0]['widgetType'] && isset( $el['elements'][0]['settings']['style'] ) && 'image' === $el['elements'][0]['settings']['style'] ) {
			$el['elements'][0]['settings']['lightbox'] = 'yes';
		}
	}
	unset( $el );

	// Mentoring: a form for students too.
	$out['mentoring'] = tl_insert_before( $base['mentoring'], 'tl-form', array( tl_el( 'tl-form', array( 'form' => 'mentee', 'title' => 'Students: apply for a mentor', 'intro' => 'Current LIS students can ask to be matched with a graduate working in the area that interests them.', 'aside' => '<h3>What to expect</h3><ul><li>A mentor matched to your interests</li><li>About one conversation a month for a semester</li><li>Help with CVs, SIWES, career choices or postgraduate study</li></ul>', 'tl_width' => 'wide' ) ) ) );
	foreach ( $out['mentoring'] as &$el ) {
		if ( 'tl-form' === $el['elements'][0]['widgetType'] && 'alumni' === $el['elements'][0]['settings']['form'] ) {
			$el['elements'][0]['settings']['title'] = 'Graduates: sign up to mentor';
		}
	}
	unset( $el );

	// Give back: donation box first.
	$out['give-back'] = array_merge( array( $base['give-back'][0], tl_at( tl_el( 'tl-donate', array( 'title' => 'Make a gift', 'intro' => 'Choose an amount and what you would like to support. You can give by card, bank transfer or USSD, and a receipt is emailed to you.' ) ), 'give' ) ), array_slice( $base['give-back'], 1 ) );

	// Student leaders.
	$out['student-leaders'] = $v2['student-leaders'];
	$out['siwes']           = $v2['siwes'];
	$out['fees-and-scholarships'] = $v2['fees-and-scholarships'];

	// Legal pages built with Elementor too.
	$out['accessibility']  = array( tl_ph( '', 'Accessibility', 'How we make this website usable for everyone.', array( 'crumbs' => 'yes' ) ), tl_el_text( tl_accessibility_text() ) );
	$out['privacy-policy'] = array( tl_ph( '', 'Privacy Policy', 'How the department uses the details you share with us.' ), tl_el_text( tl_privacy_text() ) );

	// Graduates no longer link to the (draft) best graduating students page.
	foreach ( $base as $slug => $layout ) {
		if ( isset( $out[ $slug ] ) || ! is_array( $layout ) ) {
			continue;
		}
		$changed = false;
		foreach ( $layout as &$el ) {
			if ( isset( $el['elements'][0]['widgetType'] ) && 'tl-graduates' === $el['elements'][0]['widgetType'] ) {
				$el['elements'][0]['settings']['link_text'] = '';
				$changed = true;
			}
		}
		unset( $el );
		if ( $changed ) {
			$out[ $slug ] = $layout;
		}
	}
	foreach ( $out as $slug => &$layout ) {
		foreach ( $layout as &$el ) {
			if ( isset( $el['elements'][0]['widgetType'] ) && 'tl-graduates' === $el['elements'][0]['widgetType'] ) {
				$el['elements'][0]['settings']['link_text'] = '';
			}
		}
		unset( $el );
	}
	unset( $layout );
	return $out;
}

/**
 * Imports this pack's records and term details.
 */
function tl_import_v2() {
	$person = function ( $title ) {
		$p = get_posts( array( 'post_type' => 'tl_person', 'title' => $title, 'numberposts' => 1, 'fields' => 'ids' ) );
		return $p ? (int) $p[0] : '';
	};
	// Research area write-ups.
	foreach ( tl_demo_area_details() as $slug => $d ) {
		$t = get_term_by( 'slug', $slug, 'tl_area' );
		if ( ! $t || get_term_meta( $t->term_id, 'tl_about', true ) ) {
			continue;
		}
		update_term_meta( $t->term_id, 'tl_image', tl_media_id( $d[0] ) );
		update_term_meta( $t->term_id, 'tl_about', $d[1] );
		update_term_meta( $t->term_id, 'tl_study', $d[2] );
		update_term_meta( $t->term_id, 'tl_questions', $d[3] );
		update_term_meta( $t->term_id, 'tl_careers', $d[4] );
	}
	// Guides and career stories.
	foreach ( tl_demo_guide_posts() as $n ) {
		$date = wp_date( 'Y-m-d H:i:s', current_time( 'timestamp' ) - $n[2] * DAY_IN_SECONDS );
		tl_demo_insert( 'post', $n[0], array( 'post_content' => $n[5], 'post_excerpt' => $n[4], 'post_date' => $date ), array(), array( 'category' => array( $n[1] ), 'tl_area' => $n[6] ? array( $n[6] ) : array() ), $n[3] );
	}
	// FAQs.
	foreach ( tl_demo_faqs_v2() as $i => $f ) {
		tl_demo_insert( 'tl_faq', $f[0], array( 'post_content' => $f[1], 'menu_order' => 200 + $i ), array(), array( 'tl_faq_group' => array( $f[2] ) ) );
	}
	// Scholarships and loans.
	foreach ( tl_demo_scholarships() as $o ) {
		tl_demo_insert( 'tl_opportunity', $o[0], array( 'post_content' => '<p>' . $o[6] . '</p>', 'post_excerpt' => $o[6] ), array( 'organisation' => $o[2], 'location' => $o[3], 'deadline' => $o[4] ? tl_days( $o[4] ) : '', 'eligibility' => $o[5], 'link' => $o[7], 'how_to_apply' => $o[8] ), array( 'tl_opp_type' => array( $o[1] ) ) );
	}
	// Apply links for sample jobs.
	foreach ( tl_demo_opp_links() as $title => $url ) {
		$o = get_posts( array( 'post_type' => 'tl_opportunity', 'title' => $title, 'numberposts' => 1, 'fields' => 'ids' ) );
		if ( $o && tl_is_demo( $o[0] ) && ! tl_meta( 'link', $o[0] ) ) {
			update_post_meta( $o[0], '_tl_link', $url );
		}
	}
	// Student councils.
	foreach ( tl_demo_councils() as $c ) {
		tl_demo_insert( 'tl_council', $c[0], array(), array( 'session' => $c[1], 'association' => 'Library and Information Science Students’ Association (LISSA)', 'president' => $c[2], 'pres_level' => $c[3], 'members' => $c[5], 'consent' => '1' ), array(), $c[4] );
	}
	// SIWES reports and Indigenous Knowledge research.
	$levels = array( 'Undergraduate project' => '400 Level', "Master's dissertation" => "Master's (MLIS)", 'PhD thesis' => 'PhD', 'SIWES report' => '300 Level' );
	foreach ( tl_demo_research_v2() as $r ) {
		$id = tl_demo_insert( 'tl_research', $r[0], array(), array( 'researcher' => $r[1], 'research_type' => $r[2], 'year' => $r[3], 'supervisor' => $person( $r[5] ), 'status' => 'Completed', 'abstract' => $r[6], 'keywords' => $r[7], 'consent' => '1', 'access' => $r[8], 'price' => $r[9], 'language' => 'English' ), array( 'tl_area' => $r[4], 'tl_level' => array( $levels[ $r[2] ] ) ) );
		if ( $id && ! tl_meta( 'file', $id ) ) {
			$p    = get_post( $id );
			$file = tl_pdf_attachment( sanitize_title( $r[1] . '-' . $r[3] . '-' . $r[0] ) . '.pdf', $r[0], tl_demo_thesis_blocks( $p ), tl_opt( 'short_name' ) . ' Institutional Repository - ' . tl_repo_id( $p ), 'Paid (request and buy a copy)' === $r[8] );
			if ( $file ) {
				update_post_meta( $id, '_tl_file', $file );
			}
			mt_srand( $id );
			update_post_meta( $id, '_tl_pages', (string) ( 'SIWES report' === $r[2] ? mt_rand( 38, 64 ) : ( 'PhD thesis' === $r[2] ? mt_rand( 220, 310 ) : mt_rand( 70, 160 ) ) ) );
			update_post_meta( $id, '_tl_date_issued', $r[3] . '-0' . mt_rand( 3, 9 ) . '-1' . mt_rand( 0, 9 ) );
			update_post_meta( $id, '_tl_views', mt_rand( 40, 600 ) );
			update_post_meta( $id, '_tl_downloads', 'Open access' === $r[8] ? mt_rand( 10, 200 ) : 0 );
		}
	}
	// Lecturers' APA publication lists (from their publication records, linked to the repository).
	foreach ( get_posts( array( 'post_type' => 'tl_person', 'numberposts' => -1, 'meta_key' => '_tl_demo', 'meta_value' => '1' ) ) as $pp ) { // phpcs:ignore WordPress.DB.SlowDBQuery
		if ( tl_meta( 'publications', $pp->ID ) ) {
			continue;
		}
		$refs = array();
		foreach ( get_posts( array( 'post_type' => 'tl_publication', 'numberposts' => 10, 'meta_query' => array( array( 'key' => '_tl_people', 'compare' => 'REGEXP', 'value' => '(^|,)' . $pp->ID . '(,|$)' ) ) ) ) as $pub ) { // phpcs:ignore WordPress.DB.SlowDBQuery
			$refs[] = rtrim( tl_meta( 'citation', $pub->ID ), '.' ) . '. ' . get_permalink( $pub );
		}
		if ( $refs ) {
			update_post_meta( $pp->ID, '_tl_publications', implode( "\n", $refs ) );
		}
	}
	delete_transient( 'tl_repo_stats' );
}
