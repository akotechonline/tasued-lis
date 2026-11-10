<?php
/**
 * Detail boxes on the edit screens. Each field is saved as post meta "_tl_{key}".
 * Field: key => array( label, type, help, options ).
 * Types: text, url, email, textarea, lines, select, checkbox, media, file, gallery, date, person, people.
 *
 * @package TASUED_LIS
 */

defined( 'ABSPATH' ) || exit;

function tl_field_boxes() {
	$lvl = array( 'Undergraduate project', "Master's dissertation", 'PhD thesis', 'SIWES report' );
	return array(
		'tl_person_main'   => array(
			'title'  => __( 'Profile details', 'tasued-lis' ),
			'intro'  => __( 'Write the full name with title (e.g. "Dr. T. A. Osisanwo") as the title above, choose the group(s) on the right, and set the photograph as the featured image. The biography goes in the main editor.', 'tasued-lis' ),
			'screen' => array( 'tl_person' ),
			'fields' => array(
				'position'   => array( __( 'Position / role', 'tasued-lis' ), 'text', __( 'e.g. Head of Department, Postgraduate Coordinator, Departmental Secretary, President (Student Association).', 'tasued-lis' ) ),
				'rank'       => array( __( 'Academic rank or level', 'tasued-lis' ), 'text', __( 'e.g. Professor, Senior Lecturer, Lecturer I, 300 Level.', 'tasued-lis' ) ),
				'email'      => array( __( 'Official email', 'tasued-lis' ), 'email', __( 'Official address only. Personal phone numbers are never published.', 'tasued-lis' ) ),
				'office'     => array( __( 'Office / location', 'tasued-lis' ), 'text', '' ),
				'featured'   => array( __( 'Feature in spotlights', 'tasued-lis' ), 'checkbox', __( 'Shows this person in "Spotlight" sections.', 'tasued-lis' ) ),
			),
		),
		'tl_person_acad'   => array(
			'title'  => __( 'Academic profile (lecturers)', 'tasued-lis' ),
			'intro'  => __( 'One item per line. Tick research areas in the "Research Areas" box so this profile appears on each area page and in the supervisor finder.', 'tasued-lis' ),
			'screen' => array( 'tl_person' ),
			'fields' => array(
				'education'    => array( __( 'Education', 'tasued-lis' ), 'lines', __( 'e.g. PhD, Library and Information Science, University of Ibadan', 'tasued-lis' ) ),
				'interests'    => array( __( 'Other research interests', 'tasued-lis' ), 'lines', '' ),
				'courses'      => array( __( 'Courses taught', 'tasued-lis' ), 'lines', __( 'e.g. LIS 301 Knowledge Management', 'tasued-lis' ) ),
				'publications' => array( __( 'Selected publications (APA)', 'tasued-lis' ), 'lines', __( 'One full APA reference per line. Web addresses and DOIs in a reference become clickable links. Repository items you authored or supervised are listed separately under "Available projects".', 'tasued-lis' ) ),
				'projects'     => array( __( 'Current research and projects', 'tasued-lis' ), 'lines', '' ),
				'memberships'  => array( __( 'Professional memberships', 'tasued-lis' ), 'lines', __( 'e.g. Nigerian Library Association; Librarians’ Registration Council of Nigeria', 'tasued-lis' ) ),
				'awards'       => array( __( 'Awards and recognition', 'tasued-lis' ), 'lines', '' ),
				'supervises'   => array( __( 'Available to supervise postgraduate research', 'tasued-lis' ), 'checkbox', '' ),
				'scholar'      => array( 'Google Scholar', 'url', '' ),
				'orcid'        => array( 'ORCID', 'url', '' ),
				'researchgate' => array( 'ResearchGate', 'url', '' ),
				'linkedin'     => array( 'LinkedIn', 'url', '' ),
				'scopus'       => array( 'Scopus Author ID page', 'url', '' ),
				'wos'          => array( 'Web of Science ResearcherID', 'url', '' ),
				'academia'     => array( 'Academia.edu', 'url', '' ),
				'semantic'     => array( 'Semantic Scholar', 'url', '' ),
				'x'            => array( 'X (Twitter)', 'url', '' ),
				'website'      => array( __( 'Personal or lab website', 'tasued-lis' ), 'url', __( 'Shown as a button on the profile. Leave any profile empty to hide it.', 'tasued-lis' ) ),
				'cv'           => array( __( 'CV (PDF)', 'tasued-lis' ), 'file', '' ),
			),
		),
		'tl_person_student' => array(
			'title'  => __( 'Student, postgraduate and former HOD details', 'tasued-lis' ),
			'intro'  => __( 'Only fill what applies. Students are listed only with their consent.', 'tasued-lis' ),
			'screen' => array( 'tl_person' ),
			'fields' => array(
				'programme'  => array( __( 'Programme', 'tasued-lis' ), 'select', '', array( '', 'BLIS', 'MLIS', 'PhD' ) ),
				'entry_year' => array( __( 'Year of entry', 'tasued-lis' ), 'text', '' ),
				'topic'      => array( __( 'Research topic (postgraduate)', 'tasued-lis' ), 'text', '' ),
				'supervisor' => array( __( 'Supervisor', 'tasued-lis' ), 'person', '' ),
				'term'       => array( __( 'Years served (former HODs, executives)', 'tasued-lis' ), 'text', __( 'e.g. 2016–2020', 'tasued-lis' ) ),
				'consent'    => array( __( 'Consent to publish confirmed', 'tasued-lis' ), 'checkbox', __( 'Required for students under the Nigeria Data Protection Act 2023.', 'tasued-lis' ) ),
			),
		),
		'tl_research'      => array(
			'title'  => __( 'Research details', 'tasued-lis' ),
			'intro'  => __( 'Final-year projects, master\'s dissertations and PhD theses. The title above is the project title; the abstract goes below. Tick research areas on the right.', 'tasued-lis' ),
			'screen' => array( 'tl_research' ),
			'fields' => array(
				'researcher'    => array( __( 'Author (student / researcher)', 'tasued-lis' ), 'text', __( 'Surname first is best for citations, e.g. Bello, A. O.', 'tasued-lis' ) ),
				'co_authors'    => array( __( 'Other authors (one per line)', 'tasued-lis' ), 'lines', '' ),
				'research_type' => array( __( 'Type', 'tasued-lis' ), 'select', '', $lvl ),
				'year'          => array( __( 'Year', 'tasued-lis' ), 'text', __( 'e.g. 2026', 'tasued-lis' ) ),
				'date_issued'   => array( __( 'Date of approval / defence', 'tasued-lis' ), 'date', '' ),
				'pages'         => array( __( 'Number of pages', 'tasued-lis' ), 'text', '' ),
				'language'      => array( __( 'Language', 'tasued-lis' ), 'text', __( 'Defaults to English.', 'tasued-lis' ) ),
				'supervisor'    => array( __( 'Supervisor', 'tasued-lis' ), 'person', '' ),
				'co_supervisor' => array( __( 'Co-supervisor', 'tasued-lis' ), 'person', '' ),
				'status'        => array( __( 'Status', 'tasued-lis' ), 'select', '', array( 'Completed', 'Defended', 'In progress' ) ),
				'abstract'      => array( __( 'Abstract', 'tasued-lis' ), 'textarea', '' ),
				'keywords'      => array( __( 'Keywords', 'tasued-lis' ), 'lines', '' ),
				'link'          => array( __( 'Where to access the research (link)', 'tasued-lis' ), 'url', __( 'University repository, journal or website where the full research can be read. Shown as an "Access the research" button.', 'tasued-lis' ) ),
				'file'          => array( __( 'Full text (PDF, only with permission)', 'tasued-lis' ), 'file', '' ),
				'access'        => array( __( 'Access', 'tasued-lis' ), 'select', __( 'Open access: free download. Paid: visitors request and buy a copy (set a price). Embargoed items open automatically after the embargo date.', 'tasued-lis' ), array( 'Open access', 'Paid (request and buy a copy)', 'Embargoed', 'Restricted (on request)' ) ),
				'price'         => array( __( 'Price for a full copy (naira)', 'tasued-lis' ), 'text', __( 'Only for "Paid" items, e.g. 2000. The PDF is moved to a private folder on save.', 'tasued-lis' ) ),
				'embargo'       => array( __( 'Embargo ends', 'tasued-lis' ), 'date', '' ),
				'licence'       => array( __( 'Licence', 'tasued-lis' ), 'select', '', array( 'All rights reserved', 'CC BY 4.0', 'CC BY-NC 4.0', 'CC BY-NC-ND 4.0' ) ),
				'consent'       => array( __( 'Student permission confirmed', 'tasued-lis' ), 'checkbox', __( 'The full text is only offered for download when this is ticked.', 'tasued-lis' ) ),
			),
		),
		'tl_publication'   => array(
			'title'  => __( 'Publication details', 'tasued-lis' ),
			'screen' => array( 'tl_publication' ),
			'fields' => array(
				'pub_type' => array( __( 'Type', 'tasued-lis' ), 'select', '', array( 'Journal article', 'Book', 'Book chapter', 'Conference paper', 'Report', 'Newsletter' ) ),
				'year'     => array( __( 'Year', 'tasued-lis' ), 'text', '' ),
				'authors'  => array( __( 'Authors (in order)', 'tasued-lis' ), 'lines', '' ),
				'people'   => array( __( 'Department authors', 'tasued-lis' ), 'people', __( 'Links the publication to these profiles.', 'tasued-lis' ) ),
				'venue'    => array( __( 'Journal, publisher or conference', 'tasued-lis' ), 'text', '' ),
				'volume'   => array( __( 'Volume, issue and pages', 'tasued-lis' ), 'text', '' ),
				'abstract' => array( __( 'Abstract or summary', 'tasued-lis' ), 'textarea', '' ),
				'citation' => array( __( 'Full citation (APA)', 'tasued-lis' ), 'textarea', __( 'Visitors can copy it with one click.', 'tasued-lis' ) ),
				'doi'      => array( 'DOI', 'text', __( 'e.g. 10.1000/xyz123', 'tasued-lis' ) ),
				'url'      => array( __( 'Publisher link', 'tasued-lis' ), 'url', __( 'Share full text only where copyright allows.', 'tasued-lis' ) ),
				'file'     => array( __( 'PDF (where allowed)', 'tasued-lis' ), 'file', '' ),
			),
		),
		'tl_project'       => array(
			'title'  => __( 'Project record', 'tasued-lis' ),
			'intro'  => __( 'The same structure for every project so none disappears after it ends. "About" goes in the main editor. One item per line; for activities write "Date | What was done".', 'tasued-lis' ),
			'screen' => array( 'tl_project' ),
			'fields' => array(
				'status'     => array( __( 'Status', 'tasued-lis' ), 'select', '', array( 'Ongoing', 'Completed', 'Planned' ) ),
				'period'     => array( __( 'Period', 'tasued-lis' ), 'text', __( 'e.g. 2023 – present', 'tasued-lis' ) ),
				'leads'      => array( __( 'Project leads', 'tasued-lis' ), 'people', '' ),
				'team'       => array( __( 'Team (students, partners, others)', 'tasued-lis' ), 'lines', '' ),
				'objectives' => array( __( 'Objectives', 'tasued-lis' ), 'lines', '' ),
				'partners'   => array( __( 'Communities and partners', 'tasued-lis' ), 'lines', '' ),
				'activities' => array( __( 'Activities', 'tasued-lis' ), 'lines', __( 'e.g. March 2025 | Community listening sessions in Ijebu-Ode', 'tasued-lis' ) ),
				'outcomes'   => array( __( 'Outcomes and impact', 'tasued-lis' ), 'lines', '' ),
				'outputs'    => array( __( 'Publications, reports and presentations', 'tasued-lis' ), 'lines', '' ),
				'resources'  => array( __( 'Datasets and resources', 'tasued-lis' ), 'lines', __( 'Only where sharing is appropriate.', 'tasued-lis' ) ),
				'gallery'    => array( __( 'Photographs (with consent)', 'tasued-lis' ), 'gallery', '' ),
				'video'      => array( __( 'Video link (YouTube)', 'tasued-lis' ), 'url', '' ),
				'featured'   => array( __( 'Feature on the home page', 'tasued-lis' ), 'checkbox', '' ),
			),
		),
		'tl_project_sale'  => array(
			'title'  => __( 'Sell the full content (paid download)', 'tasued-lis' ),
			'intro'  => __( 'Optional. Visitors pay online (Paystack) and receive a private download link by email. Set up payments under Appearance → Department Profile → Payments.', 'tasued-lis' ),
			'screen' => array( 'tl_project' ),
			'fields' => array(
				'sale_title'    => array( __( 'Product name', 'tasued-lis' ), 'text', __( 'e.g. Indigenous Knowledge Project: full collection', 'tasued-lis' ) ),
				'price'         => array( __( 'Price in naira', 'tasued-lis' ), 'text', __( 'Numbers only, e.g. 5000. Leave empty to not sell.', 'tasued-lis' ) ),
				'sale_includes' => array( __( 'What buyers get (one per line)', 'tasued-lis' ), 'lines', '' ),
				'sale_file'     => array( __( 'Full content file (PDF or ZIP)', 'tasued-lis' ), 'file', __( 'Moved to a private folder on save, so it can only be downloaded after payment.', 'tasued-lis' ) ),
				'sample_file'   => array( __( 'Free preview file (optional)', 'tasued-lis' ), 'file', '' ),
				'sale_licence'  => array( __( 'Terms of use', 'tasued-lis' ), 'textarea', __( 'Shown before payment. Buyers must agree to them.', 'tasued-lis' ) ),
			),
		),
		'tl_council'       => array(
			'title'  => __( 'Executive council', 'tasued-lis' ),
			'intro'  => __( 'One record per academic session. The title is the session (e.g. "2025/2026 Executive Council"). Set the president’s photograph as the featured image.', 'tasued-lis' ),
			'screen' => array( 'tl_council' ),
			'fields' => array(
				'session'     => array( __( 'Session', 'tasued-lis' ), 'text', __( 'e.g. 2025/2026', 'tasued-lis' ) ),
				'association' => array( __( 'Association', 'tasued-lis' ), 'text', __( 'e.g. Library and Information Science Students’ Association (LISSA)', 'tasued-lis' ) ),
				'president'   => array( __( 'President’s name', 'tasued-lis' ), 'text', '' ),
				'pres_level'  => array( __( 'President’s level', 'tasued-lis' ), 'text', __( 'e.g. 400 Level', 'tasued-lis' ) ),
				'members'     => array( __( 'Other executives', 'tasued-lis' ), 'lines', __( 'One per line as: Position | Name | Level, e.g. General Secretary | David Eze | 300 Level', 'tasued-lis' ) ),
				'consent'     => array( __( 'Consent to publish confirmed', 'tasued-lis' ), 'checkbox', '' ),
			),
		),
		'tl_event'         => array(
			'title'  => __( 'Event details', 'tasued-lis' ),
			'intro'  => __( 'After the event, link the news story so the calendar entry becomes a permanent record.', 'tasued-lis' ),
			'screen' => array( 'tl_event' ),
			'fields' => array(
				'date'         => array( __( 'Date', 'tasued-lis' ), 'date', '' ),
				'end_date'     => array( __( 'End date (multi-day events)', 'tasued-lis' ), 'date', '' ),
				'time'         => array( __( 'Time', 'tasued-lis' ), 'text', __( 'e.g. 10:00 am – 1:00 pm', 'tasued-lis' ) ),
				'venue'        => array( __( 'Venue', 'tasued-lis' ), 'text', '' ),
				'mode'         => array( __( 'Format', 'tasued-lis' ), 'select', '', array( 'In person', 'Online', 'Hybrid' ) ),
				'audience'     => array( __( 'Who it is for', 'tasued-lis' ), 'text', '' ),
				'organiser'    => array( __( 'Organiser', 'tasued-lis' ), 'text', '' ),
				'register_url' => array( __( 'Registration or livestream link', 'tasued-lis' ), 'url', '' ),
				'report_url'   => array( __( 'News story / photos after the event', 'tasued-lis' ), 'url', '' ),
			),
		),
		'tl_achievement'   => array(
			'title'  => __( 'Achievement record', 'tasued-lis' ),
			'intro'  => __( 'The headline is the title above; the two or three paragraph story goes in the main editor; the photograph (with consent) is the featured image.', 'tasued-lis' ),
			'screen' => array( 'tl_achievement' ),
			'fields' => array(
				'person_name'  => array( __( 'Name', 'tasued-lis' ), 'text', '' ),
				'person'       => array( __( 'Linked profile (optional)', 'tasued-lis' ), 'person', '' ),
				'who'          => array( __( 'Who achieved it', 'tasued-lis' ), 'select', '', array( 'Student', 'Lecturer', 'Alumnus', 'Department' ) ),
				'level'        => array( __( 'Level / role', 'tasued-lis' ), 'text', __( 'e.g. 300 Level, PhD candidate, Senior Lecturer', 'tasued-lis' ) ),
				'organisation' => array( __( 'Awarding organisation', 'tasued-lis' ), 'text', '' ),
				'date'         => array( __( 'Date', 'tasued-lis' ), 'date', '' ),
				'consent'      => array( __( 'Consent to publish confirmed', 'tasued-lis' ), 'checkbox', '' ),
			),
		),
		'tl_graduate'      => array(
			'title'  => __( 'Best graduating student', 'tasued-lis' ),
			'intro'  => __( 'Title = student name. Their story (experience at TASUED, achievements) goes in the main editor.', 'tasued-lis' ),
			'screen' => array( 'tl_graduate' ),
			'fields' => array(
				'year'      => array( __( 'Graduating year', 'tasued-lis' ), 'text', '' ),
				'class'     => array( __( 'Class of degree', 'tasued-lis' ), 'select', '', array( 'First Class', 'Second Class Upper', 'Second Class Lower' ) ),
				'cgpa'      => array( __( 'CGPA', 'tasued-lis' ), 'text', '' ),
				'show_cgpa' => array( __( 'Student allows CGPA to be shown', 'tasued-lis' ), 'checkbox', '' ),
				'now'       => array( __( 'What they do now', 'tasued-lis' ), 'text', __( 'e.g. Graduate Assistant, University Library', 'tasued-lis' ) ),
				'advice'    => array( __( 'Advice to current students', 'tasued-lis' ), 'textarea', '' ),
				'consent'   => array( __( 'Consent to publish confirmed', 'tasued-lis' ), 'checkbox', '' ),
			),
		),
		'tl_alumni'        => array(
			'title'  => __( 'Alumni story', 'tasued-lis' ),
			'intro'  => __( 'Title = a story headline, e.g. "From TASUED LIS to digital librarianship".', 'tasued-lis' ),
			'screen' => array( 'tl_alumni' ),
			'fields' => array(
				'name'         => array( __( 'Alumnus name', 'tasued-lis' ), 'text', '' ),
				'grad_year'    => array( __( 'Graduation year', 'tasued-lis' ), 'text', '' ),
				'role'         => array( __( 'Current role', 'tasued-lis' ), 'text', '' ),
				'organisation' => array( __( 'Organisation', 'tasued-lis' ), 'text', '' ),
				'sector'       => array( __( 'Sector', 'tasued-lis' ), 'select', '', array( 'Libraries', 'Archives', 'Records', 'Technology', 'Data', 'Knowledge Management', 'Research', 'Publishing and Media', 'Government', 'Museums and Culture', 'Corporate', 'Education', 'Other' ) ),
				'location'     => array( __( 'Location', 'tasued-lis' ), 'text', '' ),
				'linkedin'     => array( 'LinkedIn', 'url', '' ),
				'time'         => array( __( 'Their time at TASUED LIS', 'tasued-lis' ), 'textarea', '' ),
				'journey'      => array( __( 'Career journey', 'tasued-lis' ), 'textarea', '' ),
				'skills'       => array( __( 'LIS skills they use every day', 'tasued-lis' ), 'lines', '' ),
				'advice'       => array( __( 'Advice to students', 'tasued-lis' ), 'textarea', '' ),
				'quote'        => array( __( 'Short quote for cards', 'tasued-lis' ), 'textarea', '' ),
				'consent'      => array( __( 'Consent to publish confirmed', 'tasued-lis' ), 'checkbox', '' ),
			),
		),
		'tl_course'        => array(
			'title'  => __( 'Course details', 'tasued-lis' ),
			'intro'  => __( 'Title = course title. Choose the level in "Programme Levels" on the right.', 'tasued-lis' ),
			'screen' => array( 'tl_course' ),
			'fields' => array(
				'code'        => array( __( 'Course code', 'tasued-lis' ), 'text', __( 'e.g. LIS 101', 'tasued-lis' ) ),
				'units'       => array( __( 'Credit units', 'tasued-lis' ), 'text', '' ),
				'semester'    => array( __( 'Semester', 'tasued-lis' ), 'select', '', array( 'First semester', 'Second semester', 'Both semesters' ) ),
				'status'      => array( __( 'Status', 'tasued-lis' ), 'select', __( 'Compulsory: core departmental course. Required: university general studies (GNS) and entrepreneurship (ENT). Elective: chosen by the student. Vocational: CENVOS skills (VOS).', 'tasued-lis' ), array( 'Compulsory', 'Required', 'Elective', 'Vocational' ) ),
				'description' => array( __( 'Plain-language description', 'tasued-lis' ), 'textarea', '' ),
			),
		),
		'tl_milestone'     => array(
			'title'  => __( 'Milestone', 'tasued-lis' ),
			'screen' => array( 'tl_milestone' ),
			'fields' => array(
				'year' => array( __( 'Year', 'tasued-lis' ), 'text', '' ),
			),
		),
		'tl_opportunity'   => array(
			'title'  => __( 'Opportunity details', 'tasued-lis' ),
			'screen' => array( 'tl_opportunity' ),
			'fields' => array(
				'organisation' => array( __( 'Organisation', 'tasued-lis' ), 'text', '' ),
				'deadline'     => array( __( 'Deadline', 'tasued-lis' ), 'date', __( 'Closed opportunities are labelled automatically after this date.', 'tasued-lis' ) ),
				'location'     => array( __( 'Location', 'tasued-lis' ), 'text', __( 'e.g. Lagos / Remote', 'tasued-lis' ) ),
				'employment'   => array( __( 'Type of position', 'tasued-lis' ), 'select', __( 'For jobs and internships.', 'tasued-lis' ), array( '', 'Full time', 'Part time', 'Contract', 'Internship', 'SIWES placement', 'Volunteer' ) ),
				'arrangement'  => array( __( 'Work arrangement', 'tasued-lis' ), 'select', '', array( '', 'On site', 'Hybrid', 'Remote' ) ),
				'pay'          => array( __( 'Salary, stipend or award value', 'tasued-lis' ), 'text', __( 'e.g. ₦280,000 monthly, or "Stipend, to be confirmed".', 'tasued-lis' ) ),
				'eligibility'  => array( __( 'Who can apply', 'tasued-lis' ), 'textarea', '' ),
				'duties'       => array( __( 'What the role involves', 'tasued-lis' ), 'lines', __( 'One responsibility per line.', 'tasued-lis' ) ),
				'requirements' => array( __( 'Requirements', 'tasued-lis' ), 'lines', __( 'One per line.', 'tasued-lis' ) ),
				'desirable'    => array( __( 'Desirable (nice to have)', 'tasued-lis' ), 'lines', '' ),
				'how_to_apply' => array( __( 'How to apply', 'tasued-lis' ), 'lines', __( 'One step per line.', 'tasued-lis' ) ),
				'link'         => array( __( 'Official link to apply', 'tasued-lis' ), 'url', __( 'Always link to the official source.', 'tasued-lis' ) ),
			),
		),
		'tl_collection'    => array(
			'title'  => __( 'Catalogue record', 'tasued-lis' ),
			'intro'  => __( 'Describe every item consistently: title, date, people, event, source and rights. Indigenous Knowledge items follow community consent and access terms.', 'tasued-lis' ),
			'screen' => array( 'tl_collection' ),
			'fields' => array(
				'item_type'  => array( __( 'Item type', 'tasued-lis' ), 'select', '', array( 'Photograph', 'Document', 'Audio recording', 'Video recording', 'Oral history interview', 'Publication', 'Artefact' ) ),
				'date_text'  => array( __( 'Date', 'tasued-lis' ), 'text', __( 'e.g. 12 March 2014, or c. 2008', 'tasued-lis' ) ),
				'creators'   => array( __( 'Creators / contributors / knowledge holders', 'tasued-lis' ), 'lines', __( 'Credit by name where they agree.', 'tasued-lis' ) ),
				'subjects'   => array( __( 'People, places and events shown', 'tasued-lis' ), 'lines', '' ),
				'language'   => array( __( 'Language', 'tasued-lis' ), 'text', __( 'e.g. Yoruba, English', 'tasued-lis' ) ),
				'yoruba'     => array( __( 'Description in Yoruba', 'tasued-lis' ), 'textarea', '' ),
				'access'     => array( __( 'Access level', 'tasued-lis' ), 'select', __( '"On request" and "Community only" items show their record but not the file.', 'tasued-lis' ), array( 'Public', 'Researchers on request', 'Community only' ) ),
				'rights'     => array( __( 'Rights and credit', 'tasued-lis' ), 'text', __( 'e.g. © TASUED LIS. Shared with permission of the Ijagun community.', 'tasued-lis' ) ),
				'source'     => array( __( 'Source / original location', 'tasued-lis' ), 'text', '' ),
				'file'       => array( __( 'File (image, PDF or audio)', 'tasued-lis' ), 'file', '' ),
				'media_url'  => array( __( 'Audio / video link', 'tasued-lis' ), 'url', '' ),
				'consent'    => array( __( 'Consent record', 'tasued-lis' ), 'textarea', __( 'Who gave permission and on what terms. Not shown publicly.', 'tasued-lis' ) ),
			),
		),
		'tl_seo'           => array(
			'title'    => __( 'Search engine & sharing', 'tasued-lis' ),
			'screen'   => array( 'post', 'page', 'tl_person', 'tl_research', 'tl_publication', 'tl_project', 'tl_event', 'tl_achievement', 'tl_graduate', 'tl_alumni', 'tl_opportunity', 'tl_collection' ),
			'context'  => 'normal',
			'priority' => 'low',
			'fields'   => array(
				'seo_title' => array( __( 'SEO title', 'tasued-lis' ), 'text', __( 'Shown in Google. 50–60 characters. Leave empty for "Title | TASUED LIS".', 'tasued-lis' ) ),
				'seo_desc'  => array( __( 'Meta description', 'tasued-lis' ), 'textarea', __( '120–155 characters. Leave empty to use the summary.', 'tasued-lis' ) ),
				'noindex'   => array( __( 'Hide from search engines', 'tasued-lis' ), 'checkbox', '' ),
			),
		),
	);
}

function tl_add_field_boxes() {
	foreach ( tl_field_boxes() as $id => $box ) {
		if ( 'tl_seo' === $id && tl_seo_plugin_active() ) {
			continue;
		}
		add_meta_box( $id, $box['title'], 'tl_render_field_box', $box['screen'], isset( $box['context'] ) ? $box['context'] : 'normal', isset( $box['priority'] ) ? $box['priority'] : 'high', array( 'box' => $id ) );
	}
}
add_action( 'add_meta_boxes', 'tl_add_field_boxes' );

/**
 * Published people as id => name (for person / people fields).
 */
function tl_people_options() {
	static $opts = null;
	if ( null === $opts ) {
		$opts = array();
		foreach ( get_posts( array( 'post_type' => 'tl_person', 'numberposts' => 500, 'orderby' => 'title', 'order' => 'ASC', 'post_status' => array( 'publish', 'draft' ) ) ) as $p ) {
			$opts[ $p->ID ] = $p->post_title;
		}
	}
	return $opts;
}

function tl_render_field_box( $post, $args ) {
	$box_id = $args['args']['box'];
	$box    = tl_field_boxes()[ $box_id ];
	wp_nonce_field( 'tl_save_' . $box_id, 'tl_nonce_' . $box_id );
	if ( ! empty( $box['intro'] ) ) {
		echo '<p class="tl-box-intro">' . esc_html( $box['intro'] ) . '</p>';
	}
	echo '<table class="form-table tl-fields" role="presentation">';
	foreach ( $box['fields'] as $key => $field ) {
		$type  = $field[1];
		$name  = 'tl_' . $key;
		$id    = 'tl-field-' . $key;
		$value = get_post_meta( $post->ID, '_tl_' . $key, true );
		echo '<tr><th scope="row"><label for="' . esc_attr( $id ) . '">' . esc_html( $field[0] ) . '</label></th><td>';
		switch ( $type ) {
			case 'textarea':
			case 'lines':
				printf( '<textarea id="%1$s" name="%2$s" rows="%4$d" class="large-text">%3$s</textarea>', esc_attr( $id ), esc_attr( $name ), esc_textarea( $value ), 'lines' === $type ? 4 : 3 );
				break;
			case 'select':
				echo '<select id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '">';
				foreach ( $field[3] as $option ) {
					printf( '<option value="%1$s"%2$s>%3$s</option>', esc_attr( $option ), selected( $value, $option, false ), esc_html( '' === $option ? '—' : $option ) );
				}
				echo '</select>';
				break;
			case 'checkbox':
				printf( '<label><input type="checkbox" id="%1$s" name="%2$s" value="1"%3$s> %4$s</label>', esc_attr( $id ), esc_attr( $name ), checked( $value, '1', false ), esc_html__( 'Yes', 'tasued-lis' ) );
				break;
			case 'media':
				tl_admin_media_field( $id, $name, (int) $value );
				break;
			case 'file':
				tl_admin_media_field( $id, $name, (int) $value, 'file' );
				break;
			case 'gallery':
				$ids = array_filter( array_map( 'absint', explode( ',', (string) $value ) ) );
				echo '<div class="tl-gallery"><input type="hidden" id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" value="' . esc_attr( implode( ',', $ids ) ) . '"><ul class="tl-gallery__list">';
				foreach ( $ids as $img ) {
					echo '<li>' . wp_get_attachment_image( $img, 'thumbnail' ) . '</li>'; // phpcs:ignore WordPress.Security.EscapeOutput
				}
				echo '</ul><button type="button" class="button tl-gallery__pick">' . esc_html__( 'Choose / reorder photographs', 'tasued-lis' ) . '</button> <button type="button" class="button-link tl-gallery__clear">' . esc_html__( 'Clear', 'tasued-lis' ) . '</button></div>';
				break;
			case 'date':
				printf( '<input type="date" id="%1$s" name="%2$s" value="%3$s">', esc_attr( $id ), esc_attr( $name ), esc_attr( $value ) );
				break;
			case 'person':
				echo '<select id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '"><option value="">—</option>';
				foreach ( tl_people_options() as $pid => $pname ) {
					printf( '<option value="%1$d"%2$s>%3$s</option>', (int) $pid, selected( (int) $value, (int) $pid, false ), esc_html( $pname ) );
				}
				echo '</select>';
				break;
			case 'people':
				$chosen = array_map( 'absint', (array) ( is_array( $value ) ? $value : array_filter( explode( ',', (string) $value ) ) ) );
				echo '<select id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '[]" multiple size="6" class="tl-multi">';
				foreach ( tl_people_options() as $pid => $pname ) {
					printf( '<option value="%1$d"%2$s>%3$s</option>', (int) $pid, in_array( (int) $pid, $chosen, true ) ? ' selected' : '', esc_html( $pname ) );
				}
				echo '</select><p class="description">' . esc_html__( 'Hold Ctrl (Windows) or Cmd (Mac) to choose several.', 'tasued-lis' ) . '</p>';
				break;
			default:
				printf( '<input type="%1$s" id="%2$s" name="%3$s" value="%4$s" class="large-text">', in_array( $type, array( 'url', 'email' ), true ) ? $type : 'text', esc_attr( $id ), esc_attr( $name ), esc_attr( $value ) );
		}
		if ( ! empty( $field[2] ) ) {
			echo '<p class="description">' . esc_html( $field[2] ) . '</p>';
		}
		echo '</td></tr>';
	}
	echo '</table>';
}

function tl_save_field_boxes( $post_id, $post ) {
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $post_id ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	foreach ( tl_field_boxes() as $box_id => $box ) {
		if ( ! in_array( $post->post_type, $box['screen'], true ) ) {
			continue;
		}
		$nonce = isset( $_POST[ 'tl_nonce_' . $box_id ] ) ? sanitize_text_field( wp_unslash( $_POST[ 'tl_nonce_' . $box_id ] ) ) : '';
		if ( ! $nonce || ! wp_verify_nonce( $nonce, 'tl_save_' . $box_id ) ) {
			continue;
		}
		foreach ( $box['fields'] as $key => $field ) {
			$raw = isset( $_POST[ 'tl_' . $key ] ) ? wp_unslash( $_POST[ 'tl_' . $key ] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
			switch ( $field[1] ) {
				case 'textarea':
				case 'lines':
					$value = sanitize_textarea_field( $raw );
					break;
				case 'url':
					$value = esc_url_raw( trim( $raw ) );
					break;
				case 'email':
					$value = sanitize_email( $raw );
					break;
				case 'checkbox':
					$value = $raw ? '1' : '';
					break;
				case 'media':
				case 'file':
				case 'person':
					$value = absint( $raw );
					$value = $value ? $value : '';
					break;
				case 'people':
					$value = implode( ',', array_filter( array_map( 'absint', (array) $raw ) ) );
					break;
				case 'gallery':
					$value = implode( ',', array_filter( array_map( 'absint', explode( ',', (string) $raw ) ) ) );
					break;
				case 'date':
					$value = preg_match( '/^\d{4}-\d{2}-\d{2}$/', $raw ) ? $raw : '';
					break;
				case 'select':
					$value = in_array( $raw, $field[3], true ) ? $raw : $field[3][0];
					break;
				default:
					$value = sanitize_text_field( $raw );
			}
			if ( '' === $value ) {
				delete_post_meta( $post_id, '_tl_' . $key );
			} else {
				update_post_meta( $post_id, '_tl_' . $key, $value );
			}
		}
	}
	// "This is now real content" removes the sample label.
	if ( tl_is_demo( $post_id ) && ! empty( $_POST['tl_not_demo'] ) && isset( $_POST['tl_demo_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['tl_demo_nonce'] ) ), 'tl_demo_' . $post_id ) ) {
		delete_post_meta( $post_id, '_tl_demo' );
	}
}
add_action( 'save_post', 'tl_save_field_boxes', 10, 2 );

/**
 * Sample records show a notice with a tick box to mark them as real content.
 */
function tl_demo_box() {
	$post = get_post();
	if ( $post && tl_is_demo( $post->ID ) ) {
		add_meta_box( 'tl_demo', __( 'Sample content', 'tasued-lis' ), 'tl_render_demo_box', null, 'side', 'high' );
	}
}
add_action( 'add_meta_boxes', 'tl_demo_box' );

function tl_render_demo_box( $post ) {
	wp_nonce_field( 'tl_demo_' . $post->ID, 'tl_demo_nonce' );
	echo '<p>' . esc_html__( 'This record was added by the setup as an example. Replace the text, photo and details with verified information.', 'tasued-lis' ) . '</p>';
	echo '<label><input type="checkbox" name="tl_not_demo" value="1"> ' . esc_html__( 'This is now real, verified content', 'tasued-lis' ) . '</label>';
}

/**
 * Comma-separated people IDs → WP_Post objects.
 */
function tl_people( $value ) {
	$ids = array_filter( array_map( 'absint', explode( ',', (string) $value ) ) );
	return $ids ? get_posts( array( 'post_type' => 'tl_person', 'post__in' => $ids, 'orderby' => 'post__in', 'numberposts' => count( $ids ) ) ) : array();
}

/* ---------------------------------------------------------------------
 * Dashboard list columns
 * ------------------------------------------------------------------- */

function tl_admin_columns() {
	return array(
		'tl_person'      => array( 'position' => __( 'Position', 'tasued-lis' ), 'rank' => __( 'Rank / level', 'tasued-lis' ) ),
		'tl_research'    => array( 'researcher' => __( 'Researcher', 'tasued-lis' ), 'research_type' => __( 'Type', 'tasued-lis' ), 'year' => __( 'Year', 'tasued-lis' ) ),
		'tl_publication' => array( 'pub_type' => __( 'Type', 'tasued-lis' ), 'year' => __( 'Year', 'tasued-lis' ) ),
		'tl_project'     => array( 'status' => __( 'Status', 'tasued-lis' ), 'period' => __( 'Period', 'tasued-lis' ) ),
		'tl_event'       => array( 'date' => __( 'Event date', 'tasued-lis' ), 'venue' => __( 'Venue', 'tasued-lis' ) ),
		'tl_achievement' => array( 'person_name' => __( 'Name', 'tasued-lis' ), 'organisation' => __( 'Organisation', 'tasued-lis' ) ),
		'tl_graduate'    => array( 'year' => __( 'Year', 'tasued-lis' ), 'class' => __( 'Class', 'tasued-lis' ) ),
		'tl_alumni'      => array( 'name' => __( 'Alumnus', 'tasued-lis' ), 'role' => __( 'Role', 'tasued-lis' ) ),
		'tl_course'      => array( 'code' => __( 'Code', 'tasued-lis' ), 'units' => __( 'Units', 'tasued-lis' ), 'semester' => __( 'Semester', 'tasued-lis' ) ),
		'tl_milestone'   => array( 'year' => __( 'Year', 'tasued-lis' ) ),
		'tl_opportunity' => array( 'organisation' => __( 'Organisation', 'tasued-lis' ), 'deadline' => __( 'Deadline', 'tasued-lis' ) ),
		'tl_collection'  => array( 'item_type' => __( 'Type', 'tasued-lis' ), 'access' => __( 'Access', 'tasued-lis' ) ),
	);
}

function tl_register_admin_columns() {
	foreach ( tl_admin_columns() as $type => $cols ) {
		add_filter(
			"manage_{$type}_posts_columns",
			function ( $columns ) use ( $type, $cols ) {
				$new = array();
				foreach ( $columns as $key => $label ) {
					if ( 'title' === $key && post_type_supports( $type, 'thumbnail' ) ) {
						$new['tl_thumb'] = '<span class="screen-reader-text">' . esc_html__( 'Image', 'tasued-lis' ) . '</span>';
					}
					$new[ $key ] = $label;
					if ( 'title' === $key ) {
						foreach ( $cols as $c => $l ) {
							$new[ 'tl_' . $c ] = $l;
						}
					}
				}
				return $new;
			}
		);
		add_action(
			"manage_{$type}_posts_custom_column",
			function ( $column, $post_id ) {
				if ( 'tl_thumb' === $column ) {
					echo get_the_post_thumbnail( $post_id, array( 44, 44 ) ); // phpcs:ignore WordPress.Security.EscapeOutput
				} elseif ( 0 === strpos( $column, 'tl_' ) ) {
					echo esc_html( get_post_meta( $post_id, '_' . $column, true ) );
					if ( tl_is_demo( $post_id ) && in_array( $column, array( 'tl_position', 'tl_researcher', 'tl_pub_type', 'tl_status', 'tl_date', 'tl_person_name', 'tl_year', 'tl_name', 'tl_code', 'tl_organisation', 'tl_item_type' ), true ) ) {
						echo ' <span class="tl-demo-pill">' . esc_html__( 'Sample', 'tasued-lis' ) . '</span>';
					}
				}
			},
			10,
			2
		);
	}
}
add_action( 'admin_init', 'tl_register_admin_columns' );

function tl_title_placeholder( $text, $post ) {
	$map = array(
		'tl_person'      => __( 'Full name with title, e.g. Dr. T. A. Osisanwo', 'tasued-lis' ),
		'tl_research'    => __( 'Project, dissertation or thesis title', 'tasued-lis' ),
		'tl_publication' => __( 'Publication title', 'tasued-lis' ),
		'tl_project'     => __( 'Official project name', 'tasued-lis' ),
		'tl_event'       => __( 'Event name', 'tasued-lis' ),
		'tl_achievement' => __( 'Headline, e.g. LIS student wins national essay competition', 'tasued-lis' ),
		'tl_graduate'    => __( 'Student name', 'tasued-lis' ),
		'tl_alumni'      => __( 'Story headline', 'tasued-lis' ),
		'tl_course'      => __( 'Course title', 'tasued-lis' ),
		'tl_faq'         => __( 'Question', 'tasued-lis' ),
		'tl_milestone'   => __( 'What happened', 'tasued-lis' ),
		'tl_opportunity' => __( 'Opportunity title', 'tasued-lis' ),
		'tl_collection'  => __( 'Item title', 'tasued-lis' ),
	);
	return isset( $map[ $post->post_type ] ) ? $map[ $post->post_type ] : $text;
}
add_filter( 'enter_title_here', 'tl_title_placeholder', 10, 2 );
