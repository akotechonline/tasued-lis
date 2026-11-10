=== TASUED LIS ===
Requires at least: 6.3
Tested up to: 7.1
Requires PHP: 7.4
License: GPLv2 or later

Website theme for the Department of Library and Information Science,
Tai Solarin Federal University of Education.

== Installation ==

1. Appearance → Themes → Add New → Upload Theme → choose tasued-lis.zip → Activate.
2. You are taken to Appearance → TASUED LIS Setup.
   a. Install and activate Elementor (free) with the button on that page.
   b. Click "Build my website". This creates every page in the sitemap (built with
      Elementor), the menus, the header and footer, and sample records.
3. Appearance → Department Profile: add the logo, phone, WhatsApp, HOD photo,
   admissions contact and social media links. They appear everywhere at once.
4. Replace the sample records (each shows a small "Sample content" label) with real,
   verified information. Tick "This is now real, verified content" on each one you keep.
5. When finished, Appearance → TASUED LIS Setup → "Remove sample records".

== Where to edit what ==

* People (lecturers, staff, PhD/master's students, executives, ambassadors, former HODs):
  People. Choose a Group; the photo is the "Photograph" box.
* Theses, dissertations and projects: Research → Student & postgraduate research.
* Publications: Research → Publications (tick the department authors to link profiles).
* Research areas and their descriptions: Research → Research Areas.
* Departmental projects (e.g. Indigenous Knowledge): Projects.
* Events: Events. Past events move to "Past" automatically after the date.
* News: Posts. Always choose a category.
* Achievements, best graduating students, alumni stories: Students & Alumni.
* Courses, FAQs, history milestones: Academics.
* Jobs, internships, scholarships, calls for papers: Opportunities (closed ones hide automatically).
* Archive photographs, oral histories, documents: Collections (set the access level).
* Form messages (contact, submit news, alumni registration): Form Inbox.
* Page text and layout: Pages → Edit with Elementor. Look for the "TASUED LIS" sections
  in Elementor's panel.
* Header and footer: Appearance → Site Templates → Edit with Elementor. Menu items:
  Appearance → Menus. A description on a sub-menu item shows in the large dropdown.

Headings in Elementor sections: wrap words in *stars* to highlight them in gold.
Tokens such as {department}, {university}, {hod} and {email} are replaced with the
Department Profile values.

== Performance and accessibility ==

* No jQuery or Elementor scripts on pages built only from theme sections (about 150 KB saved).
* Two font families, swap loading, lazy images, no emoji scripts.
* Keyboard navigation, skip link, visible focus, reduced-motion support, WCAG 2.2 AA colours.
* Search engine data (department, people, events, theses, articles, FAQs, breadcrumbs) and
  page descriptions are built in; they switch off automatically if Yoast SEO or Rank Math is active.

== For developers ==

assets/css/theme.min.css is a minified copy of theme.css and is loaded when present.
After editing theme.css, regenerate the minified file or delete it (or set SCRIPT_DEBUG
to true while working).
