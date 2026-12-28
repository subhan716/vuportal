<?php

/*
|--------------------------------------------------------------------------
| Editable Page Content
|--------------------------------------------------------------------------
|
| Every fixed text and photo that the admin panel can change, by page and
| section. The default is shown until an admin saves something else, and
| again whenever the field is cleared.
|
| Types: text, textarea, url, list (one item per line), pairs (one "Name | detail"
| per line), links (one "Name | address" per line), email, phone, phones (one per line), number, video
| (Vimeo or YouTube address), map (Google Maps embed address), photo,
| pdf, and position (which part of a cropped photo stays visible, 0 = left, 100 = right;
| "photo" names the photo field it belongs to). Fields marked minor are folded
| away under "Buttons and labels", and two fields marked half share a row. A page or section names the public route it
| belongs to, and a page with a role is only open to admins who have it.
|
*/

return [

    'home' => [
        'title' => 'Homepage',
        'route' => 'home',
        'sections' => [
            'top' => [
                'title' => 'Top of the page',
                'description' => 'The headline over the slideshow. The photos are under Slides.',
                'fields' => [
                    'hero_name' => ['label' => 'Name above the headline', 'type' => 'text', 'max' => 60, 'hint' => 'Google reads this as the main heading, so keep the name people search for.', 'default' => 'Virtual University Sialkot Campus (CCI)'],
                    'hero_title' => ['label' => 'Headline', 'type' => 'text', 'max' => 80, 'default' => 'World-class education at your doorstep'],
                    'hero_intro' => ['label' => 'Introduction', 'type' => 'textarea', 'max' => 300, 'default' => 'Computer Connection Institute (CCI) is the Sialkot campus of Virtual University of Pakistan, a federal government university established in 2002.'],
                    'hero_programs_button' => ['label' => 'Button to the programs', 'type' => 'text', 'minor' => true, 'max' => 40, 'default' => 'Explore programs'],
                    'hero_campus_button' => ['label' => 'Button to campus life', 'type' => 'text', 'minor' => true, 'max' => 40, 'default' => 'See campus life'],
                ],
            ],
            'about' => [
                'title' => 'About the campus',
                'description' => 'The numbers for campuses and computers are under Homepage numbers. Medalists and events are counted automatically.',
                'fields' => [
                    'about_statement' => ['label' => 'Statement', 'type' => 'textarea', 'max' => 400, 'default' => 'Virtual University teaches online. CCI gives its students in Sialkot a place to study, with lecture halls, computer labs and a library across two campuses.'],
                    'about_photo' => ['label' => 'Photo', 'type' => 'photo', 'default' => 'images/events/orientation-fall-2017-33/12.jpg'],
                    'about_photo_position' => ['label' => 'Part of the photo to keep in view', 'type' => 'position', 'photo' => 'about_photo', 'default' => '50'],
                    'about_photo_alt' => ['label' => 'Photo description', 'type' => 'text', 'default' => 'Students working at a long row of computers in a campus lab', 'hint' => 'Read aloud to visitors who cannot see the photo.'],
                    'about_photo_caption' => ['label' => 'Photo caption', 'type' => 'text', 'default' => 'Computer lab, Orientation Fall 2017'],
                    'about_text' => ['label' => 'Text beside the photo', 'type' => 'textarea', 'max' => 500, 'default' => 'Every computer system runs on backup power, with generators on site. Students also have indoor sports and cafeterias.'],
                    'about_facilities_link' => ['label' => 'Link to facilities', 'type' => 'text', 'minor' => true, 'max' => 60, 'default' => 'See all facilities'],
                    'about_railway_link' => ['label' => 'Link to the Railway Road tour', 'type' => 'text', 'minor' => true, 'max' => 60, 'default' => 'Tour Railway Road'],
                    'about_shahabpura_link' => ['label' => 'Link to the Shahabpura tour', 'type' => 'text', 'minor' => true, 'max' => 60, 'default' => 'Tour Shahabpura'],
                    'about_faculty_link' => ['label' => 'Link to faculty and staff', 'type' => 'text', 'minor' => true, 'max' => 60, 'default' => 'Meet the faculty and staff'],
                    'stat_campuses_label' => ['label' => 'Label for the number of campuses', 'type' => 'text', 'minor' => true, 'max' => 60, 'default' => 'Campuses in Sialkot'],
                    'stat_systems_label' => ['label' => 'Label for the number of computers', 'type' => 'text', 'minor' => true, 'max' => 60, 'default' => 'Computer systems'],
                    'stat_medalists_label' => ['label' => 'Label for the number of medalists', 'type' => 'text', 'minor' => true, 'max' => 60, 'default' => 'University gold medalists'],
                    'stat_events_label' => ['label' => 'Label for the number of events', 'type' => 'text', 'minor' => true, 'max' => 60, 'default' => 'Campus events on record'],
                ],
            ],
            'programs' => [
                'title' => 'Degree programs',
                'description' => 'The programs themselves are under Degree programs.',
                'fields' => [
                    'programs_title' => ['label' => 'Heading', 'type' => 'text', 'max' => 100, 'default' => 'Virtual University degrees, in five faculties'],
                    'programs_text' => ['label' => 'Text', 'type' => 'textarea', 'max' => 300, 'default' => 'Degree programs of Virtual University of Pakistan, approved by HEC.'],
                    'programs_levels_title' => ['label' => 'Heading above the list by level', 'type' => 'text', 'max' => 80, 'default' => 'Every program by level'],
                    'programs_subjects_label' => ['label' => 'Label for the subjects', 'type' => 'text', 'minor' => true, 'max' => 60, 'default' => 'Subjects'],
                    'programs_offered_label' => ['label' => 'Label for the degree levels', 'type' => 'text', 'minor' => true, 'max' => 60, 'default' => 'Offered as'],
                    'programs_poster_link' => ['label' => 'Link to a poster', 'type' => 'text', 'minor' => true, 'max' => 100, 'hint' => 'The site replaces :faculty with the name.', 'default' => 'View the :faculty poster'],
                    'programs_count' => ['label' => 'Number of programs in a level', 'type' => 'text', 'minor' => true, 'max' => 100, 'hint' => 'The site replaces :count with the number.', 'default' => ':count programs'],
                    'programs_level_link' => ['label' => 'Link under each level', 'type' => 'text', 'minor' => true, 'max' => 80, 'default' => 'Details on the Virtual University site'],
                ],
            ],
            'courses' => [
                'title' => 'Professional courses',
                'description' => 'The courses are under Courses, and the short courses under Admissions.',
                'fields' => [
                    'courses_title' => ['label' => 'Heading', 'type' => 'text', 'max' => 80, 'default' => 'Professional courses'],
                    'courses_text' => ['label' => 'Text', 'type' => 'textarea', 'max' => 300, 'default' => 'Taught by CCI alongside the university degrees. Open a course for its overview and outline.'],
                    'short_courses_title' => ['label' => 'Heading above the short courses', 'type' => 'text', 'max' => 80, 'default' => 'Short courses'],
                ],
            ],
            'medalists' => [
                'title' => 'Gold medalists',
                'description' => 'The students are under Medalists and positions.',
                'fields' => [
                    'medalists_title' => ['label' => 'Heading', 'type' => 'text', 'max' => 40, 'default' => 'Gold medalists'],
                    'medalists_text' => ['label' => 'Text', 'type' => 'textarea', 'max' => 300, 'default' => 'CCI students who were awarded gold medals at Virtual University convocations.'],
                    'medalists_button' => ['label' => 'Button', 'type' => 'text', 'minor' => true, 'max' => 60, 'default' => 'All :count gold medalists', 'hint' => 'The site replaces :count with the current number.'],
                    'positions_title' => ['label' => 'Heading above the position holders', 'type' => 'text', 'max' => 60, 'default' => 'Position holders'],
                    'positions_text' => ['label' => 'Text for the position holders', 'type' => 'textarea', 'max' => 300, 'default' => 'Second and third positions in their programs.'],
                    'positions_link' => ['label' => 'Link to the position holders', 'type' => 'text', 'minor' => true, 'max' => 60, 'default' => 'See their results'],
                ],
            ],
            'stories' => [
                'title' => 'Graduate stories',
                'description' => 'The graduates are under Graduate stories.',
                'fields' => [
                    'stories_title' => ['label' => 'Heading', 'type' => 'text', 'max' => 80, 'default' => 'After the degree'],
                    'stories_link' => ['label' => 'Link under each story', 'type' => 'text', 'minor' => true, 'max' => 60, 'default' => 'Read the full story'],
                    'graduates_title' => ['label' => 'Heading above the other graduates', 'type' => 'text', 'max' => 80, 'default' => 'More graduates'],
                ],
            ],
            'events' => [
                'title' => 'Campus life',
                'description' => 'The events are under Events.',
                'fields' => [
                    'events_title' => ['label' => 'Heading', 'type' => 'text', 'max' => 60, 'default' => 'Life outside the lecture'],
                    'events_button' => ['label' => 'Button', 'type' => 'text', 'minor' => true, 'max' => 60, 'default' => 'Browse all :count events', 'hint' => 'The site replaces :count with the current number.'],
                    'earlier_events_title' => ['label' => 'Heading above the earlier events', 'type' => 'text', 'max' => 80, 'default' => 'Earlier events'],
                ],
            ],
            'leadership' => [
                'title' => 'CEO and affiliations',
                'description' => 'The quote is the first paragraph of the CEO message. It and the affiliations are under About us.',
                'fields' => [
                    'ceo_photo' => ['label' => 'Photo', 'type' => 'photo', 'default' => 'images/ceo.jpg'],
                    'ceo_photo_position' => ['label' => 'Part of the photo to keep in view', 'type' => 'position', 'photo' => 'ceo_photo', 'default' => '12'],
                    'ceo_photo_alt' => ['label' => 'Photo description', 'type' => 'text', 'default' => 'Sohail Amir Khan speaking at a lectern during the CCI Open House', 'hint' => 'Read aloud to visitors who cannot see the photo.'],
                    'ceo_name' => ['label' => 'Name under the quote', 'type' => 'text', 'max' => 100, 'default' => 'Sohail Amir Khan, CEO'],
                    'ceo_link' => ['label' => 'Link to the CEO message', 'type' => 'text', 'minor' => true, 'max' => 60, 'default' => 'Read the CEO’s message'],
                    'welcome_link' => ['label' => 'Link to the welcome message', 'type' => 'text', 'minor' => true, 'max' => 60, 'default' => 'Welcome to new students'],
                    'affiliations_title' => ['label' => 'Heading above the affiliations', 'type' => 'text', 'max' => 60, 'default' => 'Affiliations'],
                    'affiliations_link' => ['label' => 'Link to the affiliations', 'type' => 'text', 'minor' => true, 'max' => 60, 'default' => 'More about our affiliations'],
                ],
            ],
            'students' => [
                'title' => 'Student information',
                'description' => 'The dates themselves are under Important dates.',
                'fields' => [
                    'dates_title' => ['label' => 'Heading above the dates', 'type' => 'text', 'max' => 40, 'default' => 'Important dates'],
                    'student_links_title' => ['label' => 'Heading above the student links', 'type' => 'text', 'max' => 40, 'default' => 'For students'],
                    'student_links' => ['label' => 'Student links', 'type' => 'links', 'hint' => 'One link per line: name | address. The footer also shows the links named VULMS and VU Datesheet.', 'default' => implode("\n", [
                        'VULMS | https://vulms.vu.edu.pk',
                        'VU Datesheet | https://datesheet.vu.edu.pk',
                        'VU Student Handbook | https://handbook.vu.edu.pk/',
                        'VU Open CourseWare | https://ocw.vu.edu.pk',
                        'VU Email | http://gmail.vu.edu.pk',
                        'VU Societies | http://societies.vu.edu.pk',
                        'VU Contact List | https://www.vu.edu.pk/contact',
                        'We Care | https://wecare.vu.edu.pk/',
                        'VU Global Languages | https://gl.vu.edu.pk/',
                        'Computer Proficiency License | https://cpl.vu.edu.pk/',
                        'DigiSkills | https://digiskills.pk/',
                        'MIT Open CourseWare | https://ocw.mit.edu/',
                        'Khan Academy | https://www.khanacademy.org/',
                    ])],
                    'safety_title' => ['label' => 'Heading for the harassment policy', 'type' => 'text', 'max' => 40, 'default' => 'Safe campus'],
                    'safety_text' => ['label' => 'Text for the harassment policy', 'type' => 'textarea', 'max' => 300, 'default' => 'Each campus has a focal person for HEC’s policy on protection against sexual harassment.'],
                    'safety_link' => ['label' => 'Link to the harassment policy', 'type' => 'text', 'minor' => true, 'max' => 60, 'default' => 'Policy and contacts'],
                ],
            ],
            'visit' => [
                'title' => 'Visit the campus',
                'description' => 'The last section, above the footer.',
                'fields' => [
                    'visit_title' => ['label' => 'Heading', 'type' => 'text', 'max' => 80, 'default' => 'Come and see the campus'],
                    'visit_text' => ['label' => 'Text', 'type' => 'textarea', 'max' => 300, 'default' => 'Visit either campus, or send us a question.'],
                    'visit_button' => ['label' => 'Button to the contact page', 'type' => 'text', 'minor' => true, 'max' => 40, 'default' => 'Ask a question'],
                    'visit_tour_link' => ['label' => 'Link under each campus', 'type' => 'text', 'minor' => true, 'max' => 60, 'default' => 'Video tour and map'],
                    'visit_photo' => ['label' => 'Photo', 'type' => 'photo', 'default' => 'data1/images/slider01.jpg'],
                    'visit_photo_position' => ['label' => 'Part of the photo to keep in view', 'type' => 'position', 'photo' => 'visit_photo', 'default' => '55'],
                    'visit_photo_alt' => ['label' => 'Photo description', 'type' => 'text', 'default' => 'Curved glass front of the Virtual University building at City Tower, Sialkot', 'hint' => 'Read aloud to visitors who cannot see the photo.'],
                ],
            ],
            'search' => [
                'title' => 'Google and browser tab',
                'description' => 'What people see in search results before they open the site.',
                'fields' => [
                    'seo_title' => ['label' => 'Page title', 'type' => 'text', 'max' => 70, 'default' => 'Virtual University Sialkot | Computer Connection Institute (CCI)'],
                    'seo_description' => ['label' => 'Description', 'type' => 'textarea', 'max' => 300, 'hint' => 'One or two sentences. Google shows about 155 characters.', 'default' => 'Computer Connection Institute (CCI), the Virtual University of Pakistan campus in Sialkot. MS, BS, associate degrees, diplomas, B.Ed. and computer courses.'],
                ],
            ],
        ],
    ],

    'admissions' => [
        'title' => 'Admissions page',
        'route' => 'admissions',
        'sections' => [
            'top' => [
                'title' => 'Top of the page',
                'fields' => [
                    'session' => ['label' => 'Session open for admission', 'type' => 'text', 'max' => 60, 'hint' => 'For example Spring 2027. Leave it empty when admissions are closed.', 'default' => ''],
                    'open_title' => ['label' => 'Heading while a session is open', 'type' => 'text', 'max' => 100, 'hint' => 'The site replaces :session with the session above.', 'default' => ':session admissions are open'],
                    'closed_title' => ['label' => 'Heading while admissions are closed', 'type' => 'text', 'max' => 100, 'default' => 'Admissions'],
                    'intro' => ['label' => 'Introduction', 'type' => 'textarea', 'max' => 500, 'default' => 'Apply for a Virtual University of Pakistan degree through the Sialkot campuses. VU admits students twice a year: spring (February to March) and fall (August to September).'],
                ],
            ],
            'apply' => [
                'title' => 'How to apply',
                'fields' => [
                    'apply_title' => ['label' => 'Heading', 'type' => 'text', 'max' => 80, 'default' => 'How to apply'],
                    'apply_text' => ['label' => 'Text', 'type' => 'textarea', 'max' => 1000, 'default' => 'Visit either campus with your original educational documents, CNIC or B-Form, two passport size photographs with a blue background, and two sets of attested photocopies of all required documents. The online admission form is filled in there.'],
                    'requirements_title' => ['label' => 'Heading above the requirements', 'type' => 'text', 'max' => 80, 'default' => 'Basic requirements'],
                    'requirements' => ['label' => 'Requirements', 'type' => 'list', 'default' => implode("\n", [
                        'Valid CNIC or B-Form number',
                        'Valid personal email address',
                        'Valid personal mobile number',
                        'Passport size photograph with blue background',
                        'Scanned copy of original educational documents',
                        'Applicant’s handwriting sample and signatures',
                    ])],
                    'waiting_title' => ['label' => 'Heading for students waiting for a result', 'type' => 'text', 'max' => 100, 'default' => 'Waiting for your Intermediate result?'],
                    'waiting_text' => ['label' => 'Text for students waiting for a result', 'type' => 'textarea', 'max' => 500, 'default' => 'You may apply with your Intermediate Part-I result card and the roll number slip or date sheet for your Part-II examinations.'],
                    'procedure_url' => ['label' => 'Address of VU’s admission procedure', 'type' => 'url', 'default' => 'https://www.vu.edu.pk/Admissions/AdmissionProcedure'],
                    'procedure_link' => ['label' => 'Link to VU’s admission procedure', 'type' => 'text', 'minor' => true, 'max' => 80, 'default' => 'VU’s official admission procedure'],
                ],
            ],
            'join' => [
                'title' => 'Dates and who can join',
                'description' => 'The dates themselves are under Important dates.',
                'fields' => [
                    'dates_title' => ['label' => 'Heading above the dates', 'type' => 'text', 'max' => 60, 'default' => 'Important dates'],
                    'join_title' => ['label' => 'Heading', 'type' => 'text', 'max' => 80, 'default' => 'Who can join?'],
                    'join_text' => ['label' => 'Text', 'type' => 'textarea', 'max' => 1000, 'default' => 'VU suits working professionals, self-motivated students, military personnel, stay-at-home parents, people with disabilities, HR managers looking for new opportunities for employees, and alumni of any university who have started a career and cannot go back to a traditional campus.'],
                    'benefits' => ['label' => 'Reasons to join', 'type' => 'list', 'default' => implode("\n", [
                        'Federal Government university',
                        'World-class course contents',
                        'Contact with tutors online (MDB, MS Teams, Google Meet)',
                        'Affordable fee with up to 5 installments',
                        'Merit and need-based scholarships',
                        'No age limit for admission',
                        'Flexibility in making a personalized datesheet',
                    ])],
                ],
            ],
            'programs' => [
                'title' => 'Programs offered',
                'description' => 'The programs and posters are under Degree programs.',
                'fields' => [
                    'programs_title' => ['label' => 'Heading', 'type' => 'text', 'max' => 80, 'default' => 'Programs offered'],
                    'programs_text' => ['label' => 'Text', 'type' => 'textarea', 'max' => 500, 'default' => 'Listed from the campus brochure. Confirm availability and eligibility with the admission office before you apply.'],
                    'routes_title' => ['label' => 'Heading above the other routes', 'type' => 'text', 'max' => 80, 'default' => 'Other routes'],
                    'routes' => ['label' => 'Other routes', 'type' => 'pairs', 'hint' => 'One route per line: name | explanation. Also shown on the homepage.', 'default' => implode("\n", [
                        'BS 5th semester (lateral entry) | Equivalent to the old MA/MSc.',
                        'Associate degree in Arts or Science | Equivalent to the old BA/BSc.',
                        'Zero Semester | For applicants with less than 45% marks, in specific programs.',
                        'Certificate courses | For professionals.',
                    ])],
                    'posters_title' => ['label' => 'Heading above the posters', 'type' => 'text', 'max' => 80, 'default' => 'Faculty posters'],
                    'level_link' => ['label' => 'Link beside each degree level', 'type' => 'text', 'minor' => true, 'max' => 80, 'default' => 'Details on vu.edu.pk'],
                    'poster_label' => ['label' => 'Name under each poster', 'type' => 'text', 'minor' => true, 'max' => 80, 'hint' => 'The site replaces :faculty with the name.', 'default' => ':faculty poster'],
                ],
            ],
            'short_courses' => [
                'title' => 'Short courses',
                'description' => 'Courses with a full outline are under Courses.',
                'fields' => [
                    'short_courses_title' => ['label' => 'Heading', 'type' => 'text', 'max' => 80, 'default' => 'CCI short courses'],
                    'short_courses' => ['label' => 'Short courses', 'type' => 'pairs', 'hint' => 'One course per line: name | duration. Also shown on the homepage.', 'default' => implode("\n", [
                        'IT Basics Training | 2 months',
                        'AI Graphic Design | 2 months',
                        'Frontend Development | 2 months',
                        'AI Basics Training | 1 month',
                        'Video Editing | 1 month',
                        'SPSS Data Analysis | 1 month',
                    ])],
                    'courses_link' => ['label' => 'Link to the professional courses', 'type' => 'text', 'minor' => true, 'max' => 80, 'default' => 'Professional courses with full outlines'],
                ],
            ],
            'documents' => [
                'title' => 'Document checklist',
                'fields' => [
                    'checklist_title' => ['label' => 'Heading', 'type' => 'text', 'max' => 80, 'default' => 'Document checklist'],
                    'checklist' => ['label' => 'Documents', 'type' => 'list', 'default' => implode("\n", [
                        'Two passport size pictures with blue background, attested on the back',
                        'Original CNIC, NICOP or B-Form of the candidate, as applicable',
                        'Original Matriculation / O-Level marksheet and equivalence certificate',
                        'Original Intermediate / A-Level marksheet and equivalence certificate',
                        'Original Bachelor / ADP DMC, result card, marksheet or transcript (consolidated, semester-wise or all parts), as applicable',
                        'Original BS / Master’s DMC, result card, marksheet or transcript (consolidated, semester-wise or all parts), as applicable',
                        'Two sets of attested and clear photocopies of all documents',
                    ])],
                    'checklist_photo' => ['label' => 'Printable checklist', 'type' => 'photo', 'default' => 'images/admissions/check list-both-P.webp'],
                    'before_title' => ['label' => 'Heading above the advice', 'type' => 'text', 'max' => 80, 'default' => 'Before you come'],
                    'before' => ['label' => 'Advice', 'type' => 'list', 'default' => implode("\n", [
                        'Bring your mobile, with a personal email ID and mobile number for form processing and official communication.',
                        'Bring the originals (items 1 to 6) to fill in the online form. The processing fee, handwriting sample, pictures and hard copies (item 7) are compulsory.',
                        'The admission office accepts or rejects applications on the basis of the data and documents provided.',
                        'Once your form is verified, download the fee voucher from the admission portal and pay through Telenor EasyPaisa or a panel bank named on the voucher.',
                        'Applicants to merit-based programs pay the admission fee after the merit list is announced.',
                        'Admission through general course exemption or the BS entry route is processed after the Equivalence Committee’s decision.',
                        'The University may ask for any other document, certificate or degree if required.',
                    ])],
                    'checklist_link' => ['label' => 'Link to the printable checklist', 'type' => 'text', 'minor' => true, 'max' => 80, 'default' => 'Open the printable checklist'],
                ],
            ],
            'transfer' => [
                'title' => 'Transferring credits',
                'fields' => [
                    'transfer_title' => ['label' => 'Heading', 'type' => 'text', 'max' => 80, 'default' => 'Transferring credits'],
                    'transfer_text' => ['label' => 'Text', 'type' => 'textarea', 'max' => 1000, 'default' => 'Applicants for course exemption or transfer must meet the eligibility criteria of the degree program, and provide these online and as hard copies:'],
                    'transfer_documents' => ['label' => 'What to provide', 'type' => 'list', 'default' => implode("\n", [
                        'Original NOC / migration certificate from the previous university (non-VU students)',
                        'Original incomplete or partial transcript issued by the Controller of Examinations (VU students may submit attested photocopies)',
                        'Attested syllabus with detailed course contents, verified by the university (non-VU students)',
                        'Course Exemption Proforma in hard copy, filled in at the time of admission (all students)',
                    ])],
                    'transfer_rules' => ['label' => 'Rules', 'type' => 'list', 'default' => implode("\n", [
                        'Only courses passed in the last five years are considered.',
                        'You need at least a B grade, with 75% content similarity in the respective course.',
                        'Transferred credits cannot exceed half (50%) of the credits required to complete the degree.',
                    ])],
                    'transfer_url' => ['label' => 'Address of VU’s credit transfer policy', 'type' => 'url', 'default' => 'https://www.vu.edu.pk/Admissions/TransferStudents'],
                    'transfer_link' => ['label' => 'Link to VU’s credit transfer policy', 'type' => 'text', 'minor' => true, 'max' => 80, 'default' => 'Read VU’s credit transfer policy'],
                ],
            ],
            'offices' => [
                'title' => 'Admission offices',
                'description' => 'The campus details below this heading are under Contact and campuses.',
                'fields' => [
                    'offices_title' => ['label' => 'Heading', 'type' => 'text', 'max' => 80, 'default' => 'Admission offices'],
                ],
            ],
            'search' => [
                'title' => 'Google and browser tab',
                'description' => 'What people see in search results before they open the site.',
                'fields' => [
                    'seo_title' => ['label' => 'Page title', 'type' => 'text', 'max' => 80, 'hint' => 'The site replaces :session with the open session.', 'default' => 'Admissions :session | Virtual University Sialkot'],
                    'seo_description' => ['label' => 'Description', 'type' => 'textarea', 'max' => 300, 'hint' => 'One or two sentences. Google shows about 155 characters.', 'default' => 'How to apply to Virtual University in Sialkot: open programs, documents you need, credit transfer, short computer courses and campus contacts.'],
                ],
            ],
        ],
    ],

    'about' => [
        'title' => 'About pages',
        'route' => ['about.page', 'welcome'],
        'sections' => [
            'welcome' => [
                'title' => 'Welcome message',
                'route' => ['about.page', 'welcome'],
                'fields' => [
                    'welcome_title' => ['label' => 'Heading', 'type' => 'text', 'max' => 80, 'default' => 'Welcome, new students'],
                    'welcome_message' => ['label' => 'Message', 'type' => 'textarea', 'max' => 10000, 'hint' => 'Leave an empty line between paragraphs.', 'default' => implode("\n\n", [
                        'Dear VU students, welcome and congratulations on your acceptance to the Virtual University of Pakistan.',
                        'We are thrilled that you will be joining our vibrant family! We are committed to helping you create a positive university experience, which we hope will be one of the best experiences of your life!',
                        'Successful students tend to take advantage of the numerous opportunities VU offers. It is our hope you will do the same.',
                        'As a new student at VU, you are bound to have questions. Orientation is designed around you, helping to uncover the answers to the questions you have, and providing you information about campus resources, programs and services. By the time you leave orientation, you’ll be on your way to becoming a successful VU student.',
                        'You will learn a lot about VU at Orientation. The program is an opportunity for you to learn how to navigate campus and will introduce CCI community.',
                        'During the program you will begin to build a network of resources that will help you to start your VU journey on the right path.',
                    ])],
                    'welcome_topics_title' => ['label' => 'Heading above the topics', 'type' => 'text', 'max' => 100, 'default' => 'At Orientation you will find out more about'],
                    'welcome_topics' => ['label' => 'Orientation topics', 'type' => 'list', 'default' => implode("\n", [
                        'Your major',
                        'Your schedule of classes',
                        'Financial aid and scholarships',
                        'Books & DVDs',
                        'Tutoring',
                    ])],
                    'welcome_photo' => ['label' => 'Photo', 'type' => 'photo', 'default' => 'images/events/orientation-fall-2022-9/09.jpg'],
                    'welcome_photo_position' => ['label' => 'Part of the photo to keep in view', 'type' => 'position', 'photo' => 'welcome_photo', 'default' => '50'],
                    'welcome_photo_alt' => ['label' => 'Photo description', 'type' => 'text', 'minor' => true, 'default' => 'An instructor teaching from the front of a lecture hall at the Fall 2022 orientation', 'hint' => 'Read aloud to visitors who cannot see the photo.'],
                    'welcome_seo_title' => ['label' => 'Title in Google and the browser tab', 'type' => 'text', 'minor' => true, 'max' => 100, 'default' => 'Welcome to Virtual University Sialkot | CCI'],
                    'welcome_seo_description' => ['label' => 'Description in Google', 'type' => 'textarea', 'minor' => true, 'max' => 300, 'hint' => 'One or two sentences. Google shows about 155 characters.', 'default' => 'A welcome to new students of Virtual University Sialkot at Computer Connection Institute, with what to expect from studying on campus.'],
                ],
            ],
            'ceo' => [
                'title' => 'CEO message',
                'route' => ['about.page', 'ceo-message'],
                'fields' => [
                    'ceo_title' => ['label' => 'Heading', 'type' => 'text', 'max' => 80, 'default' => 'CEO’s message'],
                    'ceo_lead' => ['label' => 'Name and position', 'type' => 'text', 'max' => 100, 'default' => 'Sohail Amir Khan, CEO of CCI'],
                    'ceo_message' => ['label' => 'Message', 'type' => 'textarea', 'max' => 10000, 'hint' => 'Leave an empty line between paragraphs. The first one is also the quote on the homepage.', 'default' => implode("\n\n", [
                        'Establishment of Virtual University in March 2002 by the Government of Pakistan is a dream come true both for the male and female students aspiring higher education (working or home based) and their parents.',
                        'We are all aware that IT revolution has impacted the field of education all over the world. Online universities are extending around the world and offering degree programs at a fraction of the cost of conventional universities.',
                        'Underdeveloped countries like ours need to spread Higher Education on emergency bases, and it is not possible for the Government to establish universities all over Pakistan to accommodate large number of students and provide them quality education and afford world class professors.',
                        'Virtual University of Pakistan provides quality education from Gwadar to Gilgit.',
                    ])],
                    'ceo_offers_title' => ['label' => 'Heading above the list', 'type' => 'text', 'max' => 100, 'default' => 'Virtual University offers'],
                    'ceo_offers' => ['label' => 'What Virtual University offers', 'type' => 'list', 'default' => implode("\n", [
                        'Internationally recognized degree',
                        'Affordable fee',
                        'Country’s best professors',
                        'Education to both males and females in their home towns',
                    ])],
                    'ceo_photo' => ['label' => 'Photo', 'type' => 'photo', 'default' => 'images/ceo.jpg'],
                    'ceo_photo_position' => ['label' => 'Part of the photo to keep in view', 'type' => 'position', 'photo' => 'ceo_photo', 'default' => '16'],
                    'ceo_photo_alt' => ['label' => 'Photo description', 'type' => 'text', 'minor' => true, 'default' => 'Sohail Amir Khan speaking at a lectern during the CCI Open House', 'hint' => 'Read aloud to visitors who cannot see the photo.'],
                    'ceo_seo_title' => ['label' => 'Title in Google and the browser tab', 'type' => 'text', 'minor' => true, 'max' => 100, 'default' => 'CEO’s Message | CCI Virtual University Sialkot'],
                    'ceo_seo_description' => ['label' => 'Description in Google', 'type' => 'textarea', 'minor' => true, 'max' => 300, 'hint' => 'One or two sentences. Google shows about 155 characters.', 'default' => 'A message from Sohail Amir Khan, CEO of Computer Connection Institute, the Sialkot campus of Virtual University of Pakistan.'],
                ],
            ],
            'affiliations' => [
                'title' => 'Affiliations',
                'description' => 'The organizations are also listed on the homepage.',
                'route' => ['about.page', 'affiliations'],
                'fields' => [
                    'affiliations_title' => ['label' => 'Heading', 'type' => 'text', 'max' => 80, 'default' => 'Affiliations'],
                    'affiliations_lead' => ['label' => 'Introduction', 'type' => 'textarea', 'max' => 300, 'default' => 'Computer Connection Institute is affiliated or accredited with the following organizations.'],
                    'affiliations' => ['label' => 'Organizations', 'type' => 'textarea', 'max' => 10000, 'hint' => 'The name on one line and its description on the next. Leave an empty line before the next organization.', 'default' => implode("\n\n", [
                        'Virtual University of Pakistan'."\n".'Computer Connection Institute is the Sialkot Virtual Campus of the Virtual University of the Government of Pakistan, whose founder is Dr. Atta-ur-Rehman / Dr. Naveed A Malik and whose Chancellor is the President of Pakistan. It offers MS, BS, M.Ed., diplomas, ADP, B.Ed., additional specializations, Zero Semester for students having a lower percentage, and various professional certificate programs. Established in March 2002.',
                        'Pakistan Computer Bureau'."\n".'The Pakistan Computer Bureau of the Ministry of Information Technology, Islamabad, has chosen Computer Connection Institute as a Computer Training Institute for Government Employees of Pakistan.',
                        'Skill Development Council'."\n".'The Skill Development Council of the Government of Pakistan has extended its accreditation to CCI to conduct one-year advance diploma courses (DIT Advance).',
                        'UN Information Center'."\n".'The UN Information Center has chosen Computer Connection Institute to conduct online training for journalists on the occasion of the World Press Freedom Day Workshop, and for ongoing such programmes.',
                        'Applied Excellence (Pvt.) Ltd. Islamabad'."\n".'Computer Connection Institute also trains Pakistan Government employees as data operators and for the Machine Readable Passport Project, in partnership with Applied Excellence.',
                    ])],
                    'affiliations_seo_title' => ['label' => 'Title in Google and the browser tab', 'type' => 'text', 'minor' => true, 'max' => 100, 'default' => 'Affiliations | CCI Virtual University Sialkot'],
                    'affiliations_seo_description' => ['label' => 'Description in Google', 'type' => 'textarea', 'minor' => true, 'max' => 300, 'hint' => 'One or two sentences. Google shows about 155 characters.', 'default' => 'The organizations Computer Connection Institute, the Virtual University campus in Sialkot, is affiliated with or accredited by.'],
                ],
            ],
            'policy' => [
                'title' => 'Harassment contacts',
                'description' => 'The people to contact on the harassment policy page.',
                'route' => ['about.page', 'harassment-policy'],
                'fields' => [
                    'focal_railway_name' => ['label' => 'Railway Road focal person', 'type' => 'text', 'max' => 100, 'default' => 'Ms. Memoona Ilyas'],
                    'focal_railway_phone' => ['half' => true, 'label' => 'Railway Road phone', 'type' => 'phones', 'hint' => 'One number per line.', 'default' => "052 4598908\n052 4598909"],
                    'focal_railway_email' => ['half' => true, 'label' => 'Railway Road email', 'type' => 'email', 'default' => 'memoona@cci.edu.pk'],
                    'focal_shahabpura_name' => ['label' => 'Shahabpura focal person', 'type' => 'text', 'max' => 100, 'default' => 'Ms. Fatima Jawad'],
                    'focal_shahabpura_phone' => ['half' => true, 'label' => 'Shahabpura phone', 'type' => 'phones', 'hint' => 'One number per line.', 'default' => "052 3258906\n052 3258907"],
                    'focal_shahabpura_email' => ['half' => true, 'label' => 'Shahabpura email', 'type' => 'email', 'default' => 'fatima@cci.edu.pk'],
                    'policy_vu_name' => ['label' => 'Virtual University contact', 'type' => 'text', 'max' => 100, 'default' => 'Harassment protection'],
                    'policy_vu_email' => ['label' => 'Virtual University email', 'type' => 'email', 'default' => 'harassment.protection@vu.edu.pk'],
                    'policy_contacts_title' => ['label' => 'Heading above the contacts', 'type' => 'text', 'minor' => true, 'max' => 60, 'default' => 'Who to contact'],
                ],
            ],
            'policy_text' => [
                'title' => 'Harassment policy',
                'description' => 'This is the official policy of Virtual University and HEC. Change it only when they publish a new version.',
                'route' => ['about.page', 'harassment-policy'],
                'fields' => [
                    'policy_title' => ['label' => 'Heading', 'type' => 'text', 'max' => 120, 'default' => 'Protection against harassment of women at the workplace'],
                    'policy_lead' => ['label' => 'Introduction', 'type' => 'textarea', 'max' => 300, 'default' => 'You will be heard and protected irrespective of any discrimination, including gender.'],
                    'policy_text' => ['label' => 'Policy', 'type' => 'textarea', 'max' => 20000, 'hint' => 'Leave an empty line between paragraphs. Start a heading with ##, a numbered item with 1. and a quote with >. Put ** on both sides of bold words.', 'default' => <<<'TEXT'
                        In accordance with the “Protection against Harassment of Women at the Workplace Act, 2010 (Amendment, 2022),” Virtual University has established an inquiry committee consisting of three members, including:

                        1. Convener Inquiry Committee
                        2. Member Inquiry Committee
                        3. Member/Secretary Inquiry Committee

                        Virtual University aims to create a safe working environment that is free of harassment, abuse, and intimidation to fulfill their right to work with dignity. It will also enable higher productivity and a better quality of life at work. This Act builds on the principles of equal opportunity for men and women and their right to earn a livelihood without fear of discrimination as stipulated in the Constitution. The Act, its amendment and the related policy are:

                        1. The Protection Against Harassment Act 2010
                        2. The Protection Against Harassment of Women at the Workplace (Amendment) Act, 2022
                        3. The Higher Education Commission Policy on Protection Against Sexual Harassment in Higher Education Institutions

                        As responsible citizens, staff and students, we must be aware of our rights.

                        ## Definition of harassment

                        All are advised to read the Act’s definition of “Harassment” before launching any complaint. The inquiry committee follows the definition of “Harassment” given in the Act, including but not limited to:

                        > “Any unwelcome sexual advance, request for sexual favors, stalking or cyberstalking or other verbal, visual or written communication or physical conduct of a sexual nature or sexually demeaning attitudes, including any gesture or expression conveying derogatory connotation causing interference with work performance or creating an intimidating, hostile or offensive work environment, or the attempt to punish the complainant for refusal to comply to such a request or is made a condition for employment;
                        >
                        > or
                        >
                        > Discrimination on basis of gender, which may or may not be sexual in nature, but which may embody a discriminatory and prejudicial mindset or notion, resulting in discriminatory behavior on basis of gender against the complainant;”

                        The above is unacceptable behavior in the organization and at the workplace, including any interaction or situation that is linked to official work or official activity outside the office.

                        ## Explanation

                        There are three significant manifestations of harassment in the work environment:

                        1. **Abuse of authority.** A demand by a person in authority, such as a supervisor, for sexual favors for the complainant to keep or obtain certain job benefits, be it a wage increase, a promotion, a training opportunity, a transfer, or the job itself.
                        2. **Creating a hostile environment.** Any unwelcome sexual advance, request for sexual favors, or other verbal or physical conduct of a sexual nature, which interferes with an individual’s work performance or creates an intimidating, hostile, abusive, or offensive work environment; or any discrimination based on the gender which may or may not be sexual in nature, but which may embody a discriminatory and prejudicial mindset or notion resulting in discriminatory behavior on basis of gender. The typical “hostile environment” claim, in general, requires finding a pattern of offensive conduct, however, in cases where the harassment is particularly severe, such as in cases involving physical contact, a single offensive incident will constitute a violation.
                        3. **Retaliation.** The refusal to grant a sexual favor can result in retaliation, which may include limiting the employee’s options for future promotions or training, distorting the evaluation reports, generating gossip against the employee, or other ways of limiting access to his/her rights. Such behavior is also a part of the harassment.

                        **The above are unacceptable behaviors at the Virtual University of Pakistan.**

                        ## Procedure for filing a complaint

                        Before lodging a complaint, the complainant shall make himself/herself understand the definition and explanation of harassment (as illustrated above) and only then should file a complaint.

                        ## Contents of the complaint

                        1. The complaint may contain:
                           1. Comprehensive statement of all facts, with all necessary details relating to an incident of harassment at the workplace;
                           2. All documents, evidence, or other supporting material, in whatever form it may be, such as audio, video, or documentary or in any other form;
                           3. Names of witnesses; and
                           4. Any other material, detail, evidence, or person, which will be relied upon or have any relation with the incident.
                        2. The complainant shall undertake that information contained in his/her complaint is true and correct to the best of his/her knowledge and beliefs.
                        3. The complaint shall be duly signed by the complainant or if he or she cannot sign shall fix the thumb impression.

                        Feel free to inbox us at [harassment.protection@vu.edu.pk](mailto:harassment.protection@vu.edu.pk) if you face any issue that falls under the domain of harassment, as explained in the Protection against Harassment of Women at the Workplace Act, 2010, and Protection against Harassment of Women at the Workplace (Amendments) Act, 2022.

                        **Please remember, do not misuse this platform. We protect everyone’s rights and dignity.**
                        TEXT],
                    'policy_seo_title' => ['label' => 'Title in Google and the browser tab', 'type' => 'text', 'minor' => true, 'max' => 100, 'default' => 'Protection Against Harassment Policy | Virtual University Sialkot'],
                    'policy_seo_description' => ['label' => 'Description in Google', 'type' => 'textarea', 'minor' => true, 'max' => 300, 'hint' => 'One or two sentences. Google shows about 155 characters.', 'default' => 'The policy on protection against harassment at Virtual University Sialkot, with the people to contact and how to make a complaint.'],
                ],
            ],
            'policy_files' => [
                'title' => 'Harassment policy files',
                'description' => 'The PDF and the original poster linked below the policy. Change them only when a new version is published.',
                'route' => ['about.page', 'harassment-policy'],
                'fields' => [
                    'policy_pdf' => ['label' => 'Policy PDF', 'type' => 'pdf', 'mb' => 10, 'default' => 'images/harassment-of-women/harassment-women.pdf'],
                    'policy_poster_1' => ['half' => true, 'label' => 'Poster, page 1', 'type' => 'photo', 'preview' => 'poster', 'default' => 'images/harassment-of-women/harassment-women-01.webp'],
                    'policy_poster_2' => ['half' => true, 'label' => 'Poster, page 2', 'type' => 'photo', 'preview' => 'poster', 'default' => 'images/harassment-of-women/harassment-women-02.webp'],
                    'policy_pdf_button' => ['label' => 'Button to the PDF', 'type' => 'text', 'minor' => true, 'max' => 60, 'default' => 'Open the policy PDF'],
                    'policy_poster_label' => ['label' => 'Text before the poster links', 'type' => 'text', 'minor' => true, 'max' => 60, 'default' => 'Original poster:'],
                    'policy_poster_page' => ['label' => 'Link to a poster page', 'type' => 'text', 'minor' => true, 'max' => 100, 'hint' => 'The site replaces :number with 1 or 2.', 'default' => 'page :number'],
                ],
            ],
        ],
    ],

    'facilities' => [
        'title' => 'Facilities page',
        'route' => 'campus.facilities',
        'sections' => [
            'top' => [
                'title' => 'Top of the page',
                'route' => 'campus.facilities',
                'fields' => [
                    'title' => ['label' => 'Heading', 'type' => 'text', 'max' => 80, 'default' => 'Campus facilities'],
                    'intro' => ['label' => 'Introduction', 'type' => 'textarea', 'max' => 800, 'default' => 'Computer Connection Institute is centrally and conveniently located in Sialkot city to enable both male and female students to conveniently attend classes at any time of the day. It is carefully planned to provide excellent educational facilities to its students, faculty and staff, and above all creates an environment conducive to learning.'],
                    'top_photo' => ['label' => 'Photo', 'type' => 'photo', 'default' => 'images/events/orientation-fall-2022-9/14.jpg'],
                    'top_photo_position' => ['label' => 'Part of the photo to keep in view', 'type' => 'position', 'photo' => 'top_photo', 'default' => '50'],
                    'top_photo_alt' => ['label' => 'Photo description', 'type' => 'text', 'minor' => true, 'max' => 200, 'hint' => 'Read aloud to visitors who cannot see the photo.', 'default' => 'Students at long rows of workstations in the computer hall'],
                    'facilities_seo_title' => ['label' => 'Title in Google and the browser tab', 'type' => 'text', 'minor' => true, 'max' => 100, 'default' => 'Campus Facilities | Virtual University Sialkot'],
                    'facilities_seo_description' => ['label' => 'Description in Google', 'type' => 'textarea', 'minor' => true, 'max' => 300, 'hint' => 'One or two sentences. Google shows about 155 characters.', 'default' => 'See the computer labs, lecture halls and other facilities for students at the two Virtual University campuses in Sialkot.'],
                ],
            ],
            'study' => [
                'title' => 'Places to study',
                'route' => 'campus.facilities',
                'fields' => [
                    'study_title' => ['label' => 'Heading', 'type' => 'text', 'max' => 80, 'default' => 'Places to study'],
                    'study_items' => ['label' => 'List', 'type' => 'list', 'default' => implode("\n", [
                        'Computer labs',
                        'Classrooms',
                        'Lecture halls',
                        'Library',
                    ])],
                    'study_photo' => ['label' => 'Photo', 'type' => 'photo', 'default' => 'images/events/orientation-fall-2017-33/03.jpg'],
                    'study_photo_position' => ['label' => 'Part of the photo to keep in view', 'type' => 'position', 'photo' => 'study_photo', 'default' => '50'],
                    'study_photo_alt' => ['label' => 'Photo description', 'type' => 'text', 'minor' => true, 'max' => 200, 'hint' => 'Read aloud to visitors who cannot see the photo.', 'default' => 'Students seated in a lecture hall during an orientation session'],
                ],
            ],
            'equipment' => [
                'title' => 'Computers and equipment',
                'route' => 'campus.facilities',
                'fields' => [
                    'equipment_title' => ['label' => 'Heading', 'type' => 'text', 'max' => 80, 'default' => 'Computers and equipment'],
                    'equipment_items' => ['label' => 'List', 'type' => 'list', 'hint' => 'One item per line. The site replaces :computers with the number of computer systems from Homepage numbers.', 'default' => implode("\n", [
                        'Two campuses consisting of :computers computer systems',
                        'DSL facility, 75 Mbps bandwidth',
                        'Modern training equipment and facilities like projectors, plasma, etc.',
                        'Dish antenna with digital tuners tuned to catch Paksat1 transmissions',
                        'All systems supported by UPS (uninterrupted power supplies)',
                        'Independent power generation (80, 75, 55, 50 KVA Japanese soundless diesel generators)',
                    ])],
                    'equipment_photo' => ['label' => 'Photo', 'type' => 'photo', 'default' => 'images/events/orientation-spring-2022-14/13.jpg'],
                    'equipment_photo_position' => ['label' => 'Part of the photo to keep in view', 'type' => 'position', 'photo' => 'equipment_photo', 'default' => '50'],
                    'equipment_photo_alt' => ['label' => 'Photo description', 'type' => 'text', 'minor' => true, 'max' => 200, 'hint' => 'Read aloud to visitors who cannot see the photo.', 'default' => 'Students working along the walls of a large computer lab'],
                ],
            ],
            'sports' => [
                'title' => 'Sports and food',
                'route' => 'campus.facilities',
                'fields' => [
                    'sports_title' => ['label' => 'Heading', 'type' => 'text', 'max' => 80, 'default' => 'Sports and food'],
                    'sports_items' => ['label' => 'List', 'type' => 'list', 'default' => implode("\n", [
                        'Indoor sports facilities',
                        'Cafeterias',
                    ])],
                    'sports_photo' => ['label' => 'Photo', 'type' => 'photo', 'default' => 'images/events/sports-gala-1/29.jpg'],
                    'sports_photo_position' => ['label' => 'Part of the photo to keep in view', 'type' => 'position', 'photo' => 'sports_photo', 'default' => '50'],
                    'sports_photo_alt' => ['label' => 'Photo description', 'type' => 'text', 'minor' => true, 'max' => 200, 'hint' => 'Read aloud to visitors who cannot see the photo.', 'default' => 'Students celebrating at the Sports Gala'],
                ],
            ],
            'training' => [
                'title' => 'Programs and training',
                'route' => 'campus.facilities',
                'fields' => [
                    'training_title' => ['label' => 'Heading', 'type' => 'text', 'max' => 80, 'default' => 'Programs and training'],
                    'training_items' => ['label' => 'List', 'type' => 'list', 'default' => implode("\n", [
                        'Offering BS, Masters, PGD, ADP, Additional Specializations, Zero Semester',
                        'CCI short courses, i.e. IT Office, Web and Graphic Designing, Advance Hardware, Networking Plus, Peachtree, Export & Import Management',
                        'Computer Training Institute for Government Employees of Pakistan',
                        'Training of Machine Readable Passports and Data Entry Operators',
                    ])],
                ],
            ],
        ],
    ],

    'other' => [
        'title' => 'Other pages',
        'route' => 'contact',
        'sections' => [
            'contact' => [
                'title' => 'Contact page',
                'description' => 'The headings and the form. The phone numbers, emails and maps are kept with each campus and under Email and mobile.',
                'route' => 'contact',
                'fields' => [
                    'contact_title' => ['label' => 'Heading', 'type' => 'text', 'max' => 80, 'default' => 'Contact us'],
                    'contact_lead' => ['label' => 'Introduction', 'type' => 'textarea', 'max' => 300, 'default' => 'Visit either campus, or send us a question.'],
                    'contact_form_title' => ['label' => 'Heading above the form', 'type' => 'text', 'max' => 80, 'default' => 'Send an inquiry'],
                    'contact_thanks' => ['label' => 'Message after sending', 'type' => 'textarea', 'max' => 300, 'default' => 'Thank you! Your inquiry has been submitted successfully.'],
                    'contact_photo' => ['label' => 'Photo', 'type' => 'photo', 'default' => 'data1/images/slider01.jpg'],
                    'contact_photo_position' => ['label' => 'Part of the photo to keep in view', 'type' => 'position', 'photo' => 'contact_photo', 'default' => '55'],
                    'contact_photo_alt' => ['label' => 'Photo description', 'type' => 'text', 'minor' => true, 'max' => 200, 'hint' => 'Read aloud to visitors who cannot see the photo.', 'default' => 'Curved glass front of the Virtual University building at City Tower, Sialkot'],
                    'contact_name_label' => ['label' => 'Label for the name', 'type' => 'text', 'minor' => true, 'max' => 60, 'default' => 'Complete name'],
                    'contact_phone_label' => ['label' => 'Label for the phone number', 'type' => 'text', 'minor' => true, 'max' => 60, 'default' => 'Contact no.'],
                    'contact_email_label' => ['label' => 'Label for the email', 'type' => 'text', 'minor' => true, 'max' => 60, 'default' => 'Email address'],
                    'contact_inquiry_label' => ['label' => 'Label for the message', 'type' => 'text', 'minor' => true, 'max' => 60, 'default' => 'Inquiry'],
                    'contact_submit' => ['label' => 'Send button', 'type' => 'text', 'minor' => true, 'max' => 30, 'default' => 'Submit'],
                    'contact_reset' => ['label' => 'Clear button', 'type' => 'text', 'minor' => true, 'max' => 30, 'default' => 'Reset'],
                    'contact_optional' => ['label' => 'Note beside a box that may stay empty', 'type' => 'text', 'minor' => true, 'max' => 60, 'default' => '(optional)'],
                    'contact_mobile_label' => ['label' => 'Label for the mobile number', 'type' => 'text', 'minor' => true, 'max' => 60, 'default' => 'Mobile and WhatsApp'],
                    'contact_vu_email_label' => ['label' => 'Label for the Virtual University email', 'type' => 'text', 'minor' => true, 'max' => 60, 'default' => 'VU email'],
                    'contact_details_title' => ['label' => 'Heading above the phone numbers', 'type' => 'text', 'minor' => true, 'max' => 60, 'default' => 'Call, message or email'],
                    'contact_campuses_title' => ['label' => 'Heading above the campuses', 'type' => 'text', 'minor' => true, 'max' => 60, 'default' => 'Our campuses'],
                    'contact_seo_title' => ['label' => 'Title in Google and the browser tab', 'type' => 'text', 'minor' => true, 'max' => 100, 'default' => 'Contact Virtual University Sialkot | Phone, Address and Map'],
                    'contact_seo_description' => ['label' => 'Description in Google', 'type' => 'textarea', 'minor' => true, 'max' => 300, 'hint' => 'One or two sentences. Google shows about 155 characters.', 'default' => 'Phone numbers, WhatsApp, email, addresses and maps of the two Virtual University campuses in Sialkot. Visit us or send a question.'],
                ],
            ],
            'tours' => [
                'title' => 'Campus tours',
                'description' => 'The headings. The videos, maps and addresses are kept with each campus.',
                'route' => ['campus.tour', 'railway-road'],
                'fields' => [
                    'tour_title' => ['label' => 'Heading above the video', 'type' => 'text', 'max' => 80, 'default' => 'Virtual tour'],
                    'tour_find_title' => ['label' => 'Heading above the address', 'type' => 'text', 'max' => 80, 'default' => 'Find us'],
                    'tour_watch' => ['label' => 'Link under the video', 'type' => 'text', 'max' => 60, 'hint' => 'The site replaces :site with Vimeo or YouTube.', 'default' => 'Watch on :site'],
                    'tour_other' => ['label' => 'Link to the other campus', 'type' => 'text', 'max' => 60, 'hint' => 'The site replaces :campus with the name of the other campus.', 'default' => 'Tour the :campus'],
                    'tour_seo_title' => ['label' => 'Title in Google and the browser tab', 'type' => 'text', 'max' => 100, 'default' => ':campus Tour and Address | Virtual University Sialkot'],
                    'tour_seo_description' => ['label' => 'Description in Google', 'type' => 'textarea', 'max' => 300, 'hint' => 'The site replaces :campus with the name.', 'default' => 'Watch the video tour of :campus of Virtual University in Sialkot, and find its address, map, phone number and WhatsApp.'],
                ],
            ],
            'faculty' => [
                'title' => 'Faculty and staff',
                'description' => 'The headings. The people are in the Faculty and staff list.',
                'route' => 'campus.faculty',
                'fields' => [
                    'faculty_title' => ['label' => 'Heading', 'type' => 'text', 'max' => 80, 'default' => 'Faculty and staff'],
                    'faculty_list_title' => ['label' => 'Heading above the list', 'type' => 'text', 'max' => 80, 'default' => 'Faculty at CCI'],
                    'faculty_photo' => ['label' => 'Photo', 'type' => 'photo', 'default' => 'images/events/faculty-trip-16/40.jpg'],
                    'faculty_photo_position' => ['label' => 'Part of the photo to keep in view', 'type' => 'position', 'photo' => 'faculty_photo', 'default' => '50'],
                    'faculty_photo_alt' => ['label' => 'Photo description', 'type' => 'text', 'minor' => true, 'max' => 200, 'hint' => 'Read aloud to visitors who cannot see the photo.', 'default' => 'CCI faculty and staff standing together in front of mountains on a faculty trip'],
                    'faculty_qualification_label' => ['label' => 'Label for the qualification', 'type' => 'text', 'minor' => true, 'max' => 60, 'default' => 'Qualification'],
                    'faculty_area_label' => ['label' => 'Label for the area', 'type' => 'text', 'minor' => true, 'max' => 60, 'default' => 'Area'],
                    'faculty_missing' => ['label' => 'Shown when a qualification or area is empty', 'type' => 'text', 'minor' => true, 'max' => 60, 'default' => 'Not listed'],
                    'faculty_seo_title' => ['label' => 'Title in Google and the browser tab', 'type' => 'text', 'minor' => true, 'max' => 100, 'default' => 'Faculty and Staff | CCI Virtual University Sialkot'],
                    'faculty_seo_description' => ['label' => 'Description in Google', 'type' => 'textarea', 'minor' => true, 'max' => 300, 'hint' => 'One or two sentences. Google shows about 155 characters.', 'default' => 'Meet the faculty and staff of Computer Connection Institute, the Sialkot campus of Virtual University of Pakistan.'],
                ],
            ],
            'events' => [
                'title' => 'Events and gallery',
                'description' => 'The headings. The events are in the Events list.',
                'route' => 'campus.gallery',
                'fields' => [
                    'gallery_title' => ['label' => 'Heading of the gallery', 'type' => 'text', 'max' => 80, 'default' => 'Happenings at VUCCI'],
                    'gallery_lead' => ['label' => 'Introduction', 'type' => 'textarea', 'max' => 300, 'hint' => 'The site replaces :count with the number of events.', 'default' => ':count convocations, orientations, sports days, trips and workshops, with photographs from each.'],
                    'event_upcoming_label' => ['half' => true, 'label' => 'Mark on an event still to come', 'type' => 'text', 'minor' => true, 'max' => 30, 'default' => 'Upcoming'],
                    'event_now_label' => ['half' => true, 'label' => 'Mark on an event going on now', 'type' => 'text', 'minor' => true, 'max' => 30, 'default' => 'Happening now'],
                    'event_popup_button' => ['label' => 'Button in the popup of an event', 'type' => 'text', 'minor' => true, 'max' => 40, 'default' => 'See the event'],
                    'event_text_title' => ['label' => 'Heading above an event’s text', 'type' => 'text', 'minor' => true, 'max' => 60, 'default' => 'About this event'],
                    'event_photos_title' => ['label' => 'Heading above an event’s photos', 'type' => 'text', 'minor' => true, 'max' => 60, 'default' => 'Photographs'],
                    'event_more_title' => ['label' => 'Heading above the other events', 'type' => 'text', 'minor' => true, 'max' => 60, 'default' => 'More events'],
                    'event_all_link' => ['label' => 'Link to all events', 'type' => 'text', 'minor' => true, 'max' => 60, 'default' => 'All events'],
                    'event_seo_title' => ['label' => 'Event: title in Google and the browser tab', 'type' => 'text', 'minor' => true, 'max' => 100, 'hint' => 'The site replaces :event with the name.', 'default' => ':event | Virtual University Sialkot'],
                    'event_seo_description' => ['label' => 'Event: description in Google', 'type' => 'textarea', 'minor' => true, 'max' => 300, 'hint' => 'The site replaces :event with the name and :summary with the start of the write-up.', 'default' => ':event, Virtual University Sialkot. :summary'],
                    'gallery_seo_title' => ['label' => 'Title in Google and the browser tab', 'type' => 'text', 'minor' => true, 'max' => 100, 'default' => 'Campus Events and Photos | Virtual University Sialkot'],
                    'gallery_seo_description' => ['label' => 'Description in Google', 'type' => 'textarea', 'minor' => true, 'max' => 300, 'hint' => 'One or two sentences. Google shows about 155 characters.', 'default' => 'Photos of convocations, orientations, sports galas, trips and workshops at the Virtual University campuses in Sialkot.'],
                ],
            ],
            'medalists' => [
                'title' => 'Gold medalists',
                'description' => 'The students are under Medalists and positions.',
                'route' => 'campus.gold-medalists',
                'fields' => [
                    'medalists_title' => ['label' => 'Heading', 'type' => 'text', 'max' => 80, 'default' => 'Gold medalists'],
                    'medalists_lead' => ['label' => 'Introduction', 'type' => 'textarea', 'max' => 300, 'default' => 'CCI students who were awarded gold medals at Virtual University convocations.'],
                    'medalists_photo' => ['label' => 'Photo', 'type' => 'photo', 'default' => 'images/events/11th-convocation-18/03.jpg'],
                    'medalists_photo_position' => ['label' => 'Part of the photo to keep in view', 'type' => 'position', 'photo' => 'medalists_photo', 'default' => '50'],
                    'medalists_photo_alt' => ['label' => 'Photo description', 'type' => 'text', 'minor' => true, 'max' => 200, 'hint' => 'Read aloud to visitors who cannot see the photo.', 'default' => 'Graduates throwing their caps in the air at the 11th Convocation'],
                    'medalists_seo_title' => ['label' => 'Title in Google and the browser tab', 'type' => 'text', 'minor' => true, 'max' => 100, 'default' => 'Gold Medalists | Virtual University Sialkot'],
                    'medalists_seo_description' => ['label' => 'Description in Google', 'type' => 'textarea', 'minor' => true, 'max' => 300, 'hint' => 'One or two sentences. Google shows about 155 characters.', 'default' => 'Gold medalists of Virtual University Sialkot, with their degree, CGPA and convocation.'],
                ],
            ],
            'positions' => [
                'title' => 'Position holders',
                'description' => 'The students are under Medalists and positions.',
                'route' => 'campus.position-holders',
                'fields' => [
                    'positions_title' => ['label' => 'Heading', 'type' => 'text', 'max' => 80, 'default' => 'Position holders'],
                    'positions_lead' => ['label' => 'Introduction', 'type' => 'textarea', 'max' => 300, 'default' => 'CCI students who took second and third positions in their Virtual University programs.'],
                    'positions_photo' => ['label' => 'Photo', 'type' => 'photo', 'default' => 'images/events/9th-vu-convocation-31/08.jpg'],
                    'positions_photo_position' => ['label' => 'Part of the photo to keep in view', 'type' => 'position', 'photo' => 'positions_photo', 'default' => '50'],
                    'positions_photo_alt' => ['label' => 'Photo description', 'type' => 'text', 'minor' => true, 'max' => 200, 'hint' => 'Read aloud to visitors who cannot see the photo.', 'default' => 'Graduates seated beside a sign reading Position Holders at the 9th Convocation'],
                    'positions_seo_title' => ['label' => 'Title in Google and the browser tab', 'type' => 'text', 'minor' => true, 'max' => 100, 'default' => 'Position Holders | Virtual University Sialkot'],
                    'positions_seo_description' => ['label' => 'Description in Google', 'type' => 'textarea', 'minor' => true, 'max' => 300, 'hint' => 'One or two sentences. Google shows about 155 characters.', 'default' => 'Position holders of Virtual University Sialkot, with their degree, position, CGPA and convocation.'],
                ],
            ],
            'details' => [
                'title' => 'Course and story pages',
                'description' => 'Small headings on the pages of single courses and graduates.',
                'route' => 'home',
                'fields' => [
                    'course_lead' => ['label' => 'Line under a course’s name', 'type' => 'text', 'max' => 80, 'default' => 'CCI professional course'],
                    'course_duration_label' => ['label' => 'Label for the duration', 'type' => 'text', 'max' => 40, 'default' => 'Duration'],
                    'course_overview_title' => ['label' => 'Heading above the overview', 'type' => 'text', 'max' => 80, 'default' => 'Course overview'],
                    'course_outline_title' => ['label' => 'Heading above the outline', 'type' => 'text', 'max' => 80, 'default' => 'Course outline'],
                    'course_other_title' => ['label' => 'Heading above the other courses', 'type' => 'text', 'max' => 80, 'default' => 'Other CCI courses'],
                    'course_seo_title' => ['label' => 'Course: title in Google and the browser tab', 'type' => 'text', 'minor' => true, 'max' => 100, 'hint' => 'The site replaces :course with the name.', 'default' => ':course Course in Sialkot | Computer Connection Institute'],
                    'course_seo_description' => ['label' => 'Course: description in Google', 'type' => 'textarea', 'minor' => true, 'max' => 300, 'hint' => 'The site replaces :course with the name and :summary with the start of the overview.', 'default' => ':course course at CCI in Sialkot. :summary'],
                    'story_seo_title' => ['label' => 'Graduate: title in Google and the browser tab', 'type' => 'text', 'minor' => true, 'max' => 100, 'hint' => 'The site replaces :graduate with the name.', 'default' => ':graduate, Success Story | Virtual University Sialkot'],
                    'story_seo_description' => ['label' => 'Graduate: description in Google', 'type' => 'textarea', 'minor' => true, 'max' => 300, 'hint' => 'The site replaces :graduate with the name and :summary with the start of the story.', 'default' => 'The success story of :graduate, a graduate of Virtual University Sialkot. :summary'],
                    'story_more_title' => ['label' => 'Heading above the other graduate stories', 'type' => 'text', 'max' => 80, 'default' => 'More graduate stories'],
                ],
            ],
            'search' => [
                'title' => 'Search and missing pages',
                'description' => 'What visitors see when they search, or open an address that does not exist.',
                'route' => 'search',
                'fields' => [
                    'search_title' => ['label' => 'Search heading', 'type' => 'text', 'max' => 80, 'default' => 'Search'],
                    'search_results_title' => ['label' => 'Heading above the results', 'type' => 'text', 'max' => 80, 'default' => 'Search results'],
                    'search_lead' => ['label' => 'Search introduction', 'type' => 'textarea', 'max' => 300, 'default' => 'Find programs, courses, people, events and pages.'],
                    'search_empty' => ['label' => 'Text when nothing is found', 'type' => 'textarea', 'max' => 300, 'default' => 'Nothing matched your search. Check the spelling or try a shorter word.'],
                    'search_corrected' => ['label' => 'Text when the spelling was corrected', 'type' => 'text', 'max' => 100, 'hint' => 'The site replaces :query with the corrected words.', 'default' => 'Showing results for “:query”'],
                    'search_popular' => ['label' => 'Heading above the links when nothing is found', 'type' => 'text', 'max' => 80, 'default' => 'Popular pages'],
                    'search_all' => ['label' => 'Link below the suggestions', 'type' => 'text', 'minor' => true, 'max' => 60, 'hint' => 'The site replaces :query with the typed words.', 'default' => 'See all results for “:query”'],
                    'search_ask' => ['label' => 'Link to the Contact page when nothing is found', 'type' => 'text', 'max' => 80, 'default' => 'Ask us a question'],
                    'missing_title' => ['label' => 'Missing page: heading', 'type' => 'text', 'max' => 80, 'default' => 'Page not found'],
                    'missing_lead' => ['label' => 'Missing page: text', 'type' => 'textarea', 'max' => 300, 'default' => 'The page may have been moved or removed, or the address might be incorrect.'],
                    'search_placeholder' => ['label' => 'Example inside the search box', 'type' => 'text', 'minor' => true, 'max' => 60, 'default' => 'Programs, people or events'],
                    'search_button' => ['label' => 'Search button, and the box in the header', 'type' => 'text', 'minor' => true, 'max' => 60, 'default' => 'Search'],
                    'search_seo_title' => ['label' => 'Search: title in the browser tab', 'type' => 'text', 'minor' => true, 'max' => 100, 'default' => 'Search | Virtual University Sialkot'],
                    'missing_seo_title' => ['label' => 'Missing page: title in the browser tab', 'type' => 'text', 'minor' => true, 'max' => 100, 'default' => 'Page Not Found | Virtual University Sialkot'],
                    'missing_home_link' => ['label' => 'Missing page: link to the homepage', 'type' => 'text', 'minor' => true, 'max' => 60, 'default' => 'Home'],
                    'missing_search_title' => ['label' => 'Missing page: heading above the search', 'type' => 'text', 'minor' => true, 'max' => 60, 'default' => 'Search the site'],
                    'missing_links_title' => ['label' => 'Missing page: heading above the links', 'type' => 'text', 'minor' => true, 'max' => 60, 'default' => 'Or go to'],
                ],
            ],
            'results' => [
                'title' => 'Search results',
                'description' => 'Headings above each kind of result, and the line that counts them.',
                'route' => ['search', ['query' => 'computer']],
                'fields' => [
                    'results_degrees' => ['half' => true, 'label' => 'Degree programs', 'type' => 'text', 'max' => 60, 'default' => 'Degree programs'],
                    'results_courses' => ['half' => true, 'label' => 'Professional courses', 'type' => 'text', 'max' => 60, 'default' => 'CCI professional courses'],
                    'results_short' => ['half' => true, 'label' => 'Short courses', 'type' => 'text', 'max' => 60, 'default' => 'CCI short courses'],
                    'results_pages' => ['half' => true, 'label' => 'Pages', 'type' => 'text', 'max' => 60, 'default' => 'Pages'],
                    'results_achievers' => ['half' => true, 'label' => 'Achievers', 'type' => 'text', 'max' => 60, 'default' => 'Gold medalists and position holders'],
                    'results_stories' => ['half' => true, 'label' => 'Success stories', 'type' => 'text', 'max' => 60, 'default' => 'Success stories'],
                    'results_faculty' => ['half' => true, 'label' => 'Faculty and staff', 'type' => 'text', 'max' => 60, 'default' => 'Faculty and staff'],
                    'results_events' => ['half' => true, 'label' => 'Events', 'type' => 'text', 'max' => 60, 'default' => 'Events'],
                    'results_count_one' => ['half' => true, 'label' => 'One result', 'type' => 'text', 'max' => 100, 'hint' => 'The site replaces :count and :query.', 'default' => ':count result for “:query”'],
                    'results_count_many' => ['half' => true, 'label' => 'Several results', 'type' => 'text', 'max' => 60, 'default' => ':count results for “:query”'],
                ],
            ],
            'labels' => [
                'title' => 'Small labels',
                'description' => 'Short words used on several pages. The site replaces a word that starts with a colon, such as :count.',
                'route' => ['campus.tour', 'railway-road'],
                'fields' => [
                    'label_address' => ['half' => true, 'label' => 'Address', 'type' => 'text', 'max' => 60, 'default' => 'Address'],
                    'label_phone' => ['half' => true, 'label' => 'Phone', 'type' => 'text', 'max' => 60, 'default' => 'Phone'],
                    'label_whatsapp' => ['half' => true, 'label' => 'WhatsApp', 'type' => 'text', 'max' => 60, 'default' => 'WhatsApp'],
                    'label_email' => ['half' => true, 'label' => 'Email', 'type' => 'text', 'max' => 60, 'default' => 'Email'],
                    'label_code' => ['half' => true, 'label' => 'Campus code', 'type' => 'text', 'max' => 60, 'default' => 'Campus code'],
                    'label_cgpa' => ['half' => true, 'label' => 'CGPA', 'type' => 'text', 'max' => 60, 'default' => 'CGPA'],
                    'label_tour' => ['half' => true, 'label' => 'Name of a campus tour in the menu', 'type' => 'text', 'max' => 60, 'default' => ':campus tour'],
                    'label_close' => ['half' => true, 'label' => 'Close a large photo', 'type' => 'text', 'max' => 60, 'default' => 'Close'],
                    'label_photos_one' => ['half' => true, 'label' => 'One photo', 'type' => 'text', 'max' => 60, 'default' => ':count photo'],
                    'label_photos_many' => ['half' => true, 'label' => 'Several photos', 'type' => 'text', 'max' => 60, 'default' => ':count photos'],
                    'label_topics_one' => ['half' => true, 'label' => 'One topic in a course outline', 'type' => 'text', 'max' => 60, 'default' => ':count topic'],
                    'label_topics_many' => ['half' => true, 'label' => 'Several topics', 'type' => 'text', 'max' => 60, 'default' => ':count topics'],
                    'label_open_all' => ['half' => true, 'label' => 'Open the whole course outline', 'type' => 'text', 'max' => 60, 'default' => 'Open all'],
                    'label_close_all' => ['half' => true, 'label' => 'Close the whole course outline', 'type' => 'text', 'max' => 60, 'default' => 'Close all'],
                    'label_position' => ['half' => true, 'label' => 'Photo number in the gallery', 'type' => 'text', 'max' => 60, 'default' => ':current of :total'],
                    'label_range' => ['half' => true, 'label' => 'Count beside page numbers', 'type' => 'text', 'max' => 60, 'default' => ':first to :last of :total'],
                ],
            ],
            'menus' => [
                'title' => 'Menu and footer links',
                'description' => 'Names in the top menu, the footer and the tabs under each page’s heading. Courses, faculties and campus tours are named after their own entries.',
                'route' => 'home',
                'fields' => [
                    'menu_programs' => ['half' => true, 'label' => 'Top menu: Programs', 'type' => 'text', 'max' => 25, 'default' => 'Programs'],
                    'menu_campus' => ['half' => true, 'label' => 'Top menu: Campus', 'type' => 'text', 'max' => 25, 'default' => 'Campus'],
                    'menu_achievements' => ['half' => true, 'label' => 'Top menu: Achievements', 'type' => 'text', 'max' => 25, 'default' => 'Achievements'],
                    'menu_about' => ['half' => true, 'label' => 'Top menu: About', 'type' => 'text', 'max' => 25, 'default' => 'About'],
                    'menu_degrees' => ['half' => true, 'label' => 'Virtual University degrees', 'type' => 'text', 'max' => 50, 'default' => 'Virtual University degrees'],
                    'menu_courses' => ['half' => true, 'label' => 'CCI professional courses', 'type' => 'text', 'max' => 50, 'default' => 'CCI professional courses'],
                    'menu_facilities' => ['half' => true, 'label' => 'Facilities', 'type' => 'text', 'max' => 50, 'default' => 'Facilities'],
                    'menu_faculty' => ['half' => true, 'label' => 'Faculty and staff', 'type' => 'text', 'max' => 50, 'default' => 'Faculty and staff'],
                    'menu_gallery' => ['half' => true, 'label' => 'Events and gallery', 'type' => 'text', 'max' => 50, 'default' => 'Events and gallery'],
                    'menu_medalists' => ['half' => true, 'label' => 'Gold medalists', 'type' => 'text', 'max' => 50, 'default' => 'Gold medalists'],
                    'menu_positions' => ['half' => true, 'label' => 'Position holders', 'type' => 'text', 'max' => 50, 'default' => 'Position holders'],
                    'menu_stories' => ['half' => true, 'label' => 'Graduate stories', 'type' => 'text', 'max' => 50, 'default' => 'Graduate stories'],
                    'menu_welcome' => ['half' => true, 'label' => 'Welcome message', 'type' => 'text', 'max' => 50, 'default' => 'Welcome message'],
                    'menu_ceo' => ['half' => true, 'label' => 'CEO message', 'type' => 'text', 'max' => 50, 'default' => 'CEO message'],
                    'menu_affiliations' => ['half' => true, 'label' => 'Affiliations', 'type' => 'text', 'max' => 50, 'default' => 'Affiliations'],
                    'menu_policy' => ['half' => true, 'label' => 'HEC harassment policy', 'type' => 'text', 'max' => 50, 'default' => 'HEC harassment policy'],
                    'menu_contact' => ['half' => true, 'label' => 'Contact', 'type' => 'text', 'max' => 50, 'default' => 'Contact'],
                    'footer_admission' => ['half' => true, 'label' => 'Footer: Admission information', 'type' => 'text', 'max' => 50, 'default' => 'Admission information'],
                    'footer_facilities' => ['half' => true, 'label' => 'Footer: Campus facilities', 'type' => 'text', 'max' => 50, 'default' => 'Campus facilities'],
                    'footer_student_links' => ['half' => true, 'label' => 'Footer: All student links', 'type' => 'text', 'max' => 50, 'default' => 'All student links'],
                ],
            ],
            'notices' => [
                'title' => 'Notices at the bottom',
                'description' => 'Shown at the bottom of most pages. The dates and links are under Important dates.',
                'route' => 'contact',
                'fields' => [
                    'notices_dates_title' => ['label' => 'Heading above the dates', 'type' => 'text', 'max' => 80, 'default' => 'Important dates'],
                    'notices_links_title' => ['label' => 'Heading above the links', 'type' => 'text', 'max' => 80, 'default' => 'Useful links'],
                    'notices_policy_link' => ['label' => 'Link to the harassment policy', 'type' => 'text', 'max' => 100, 'default' => 'HEC policy on protection against sexual harassment'],
                    'notices_facebook_link' => ['label' => 'Link to Facebook', 'type' => 'text', 'max' => 80, 'default' => 'VU Sialkot on Facebook'],
                ],
            ],
        ],
    ],

    'settings' => [
        'title' => 'Site settings',
        'route' => 'contact',
        'role' => 'super_admin',
        'sections' => [
            'railway' => [
                'title' => 'Railway Road campus',
                'description' => 'Shown on the campus tour page, Contact, Admissions, the homepage and the footer.',
                'route' => ['campus.tour', 'railway-road'],
                'fields' => [
                    'railway_name' => ['half' => true, 'label' => 'Campus name', 'type' => 'text', 'max' => 60, 'default' => 'Railway Road Campus'],
                    'railway_code' => ['half' => true, 'label' => 'Campus code', 'type' => 'text', 'max' => 20, 'default' => 'PSKT01'],
                    'railway_address' => ['label' => 'Address', 'type' => 'text', 'max' => 200, 'default' => 'Next to HBL City Branch, Railway Road, Sialkot'],
                    'railway_phone' => ['half' => true, 'label' => 'Phone numbers', 'type' => 'phones', 'hint' => 'One number per line. Each can be tapped to call, and the first one is shown at the top of the page.', 'default' => "052 4598908\n052 4598909\n052 4598910"],
                    'railway_whatsapp' => ['half' => true, 'label' => 'WhatsApp', 'type' => 'phone', 'default' => '0345 2882759'],
                    'railway_video' => ['label' => 'Virtual tour video', 'type' => 'video', 'hint' => 'The address of the video on Vimeo or YouTube.', 'default' => 'https://vimeo.com/121854587'],
                    'railway_map' => ['label' => 'Map', 'type' => 'map', 'hint' => 'In Google Maps, open the campus, choose Share, then Embed a map, and paste the code here.', 'default' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3365.188681534743!2d74.53532177559612!3d32.4943857983764!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x391eea670f4f738f%3A0x3faa35bf467aba4c!2sPSKT01%20-%20Computer%20Connection%2C%20Virtual%20University%20Sialkot%20Campus!5e0!3m2!1sen!2s!4v1694766018760!5m2!1sen!2s'],
                ],
            ],
            'shahabpura' => [
                'title' => 'Shahabpura campus',
                'description' => 'Shown on the campus tour page, Contact, Admissions, the homepage and the footer.',
                'route' => ['campus.tour', 'shahabpura'],
                'fields' => [
                    'shahabpura_name' => ['half' => true, 'label' => 'Campus name', 'type' => 'text', 'max' => 60, 'default' => 'Shahabpura Campus'],
                    'shahabpura_code' => ['half' => true, 'label' => 'Campus code', 'type' => 'text', 'max' => 20, 'default' => 'PSKTEXM'],
                    'shahabpura_address' => ['label' => 'Address', 'type' => 'text', 'max' => 200, 'default' => 'Near MCB, City Tower, Shahabpura Road, Sialkot'],
                    'shahabpura_phone' => ['half' => true, 'label' => 'Phone numbers', 'type' => 'phones', 'hint' => 'One number per line. Each can be tapped to call.', 'default' => "052 3258905\n052 3258906\n052 3258907"],
                    'shahabpura_whatsapp' => ['half' => true, 'label' => 'WhatsApp', 'type' => 'phone', 'default' => '0300 8678909'],
                    'shahabpura_video' => ['label' => 'Virtual tour video', 'type' => 'video', 'hint' => 'The address of the video on Vimeo or YouTube.', 'default' => 'https://vimeo.com/120782658'],
                    'shahabpura_map' => ['label' => 'Map', 'type' => 'map', 'hint' => 'In Google Maps, open the campus, choose Share, then Embed a map, and paste the code here.', 'default' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3365.292802754006!2d74.52575107559599!3d32.491602398517536!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x391eeb7ad6c54e3d%3A0xeed0d92de797ebc4!2sPSKTEXM%20-%20Computer%20Connection%2C%20Virtual%20University%20Sialkot%20Campus!5e0!3m2!1sen!2s!4v1694763645273!5m2!1sen!2s'],
                ],
            ],
            'contact' => [
                'title' => 'Email and mobile',
                'description' => 'Shown on the Contact page and at the top and bottom of every page.',
                'route' => 'contact',
                'fields' => [
                    'email' => ['half' => true, 'label' => 'Main email', 'type' => 'email', 'default' => 'info@cci.edu.pk'],
                    'vu_email' => ['half' => true, 'label' => 'Virtual University email', 'type' => 'email', 'default' => 'pskt01@vu.edu.pk'],
                    'mobile' => ['label' => 'Mobile and WhatsApp', 'type' => 'phone', 'hint' => 'Every general WhatsApp button opens a chat with this number.', 'default' => '0300 8678909'],
                ],
            ],
            'social' => [
                'title' => 'Social links',
                'description' => 'The icons at the bottom of every page, in this order. WhatsApp is added from Email and mobile.',
                'route' => 'home',
                'fields' => [
                    'social_links' => ['label' => 'Links', 'type' => 'links', 'hint' => 'One link per line: name | address. Remove a line to take its icon away.', 'default' => implode("\n", [
                        'Facebook | https://www.facebook.com/pskt01',
                        'Instagram | https://www.instagram.com/vusialkotofficial/',
                        'YouTube | https://www.youtube.com/@VUSialkotCampusPSKT01',
                        'LinkedIn | https://www.linkedin.com/in/vusialkotcampus/',
                        'Pinterest | https://www.pinterest.com/vusialkotofficial/',
                        'Twitter | https://twitter.com/pskt01',
                    ])],
                ],
            ],
            'numbers' => [
                'title' => 'Homepage numbers',
                'description' => 'Medalists and events are counted automatically.',
                'route' => 'home',
                'fields' => [
                    'campus_count' => ['half' => true, 'label' => 'Campuses', 'type' => 'number', 'default' => '2'],
                    'computer_count' => ['half' => true, 'label' => 'Computer systems', 'type' => 'number', 'default' => '360'],
                ],
            ],
            'google' => [
                'title' => 'Google',
                'description' => 'Proves to Google Search Console that this site is yours.',
                'route' => 'home',
                'fields' => [
                    'google_verification' => ['label' => 'Verification code', 'type' => 'text', 'max' => 100, 'hint' => 'In Search Console choose HTML tag, and paste only the code between the quotes after content=.', 'default' => ''],
                ],
            ],
            'frame' => [
                'title' => 'Logo and site name',
                'description' => 'The logo is cut to a circle, so use a square picture. It is also shown in the browser tab, in this panel and on the sign-in page.',
                'route' => 'home',
                'fields' => [
                    'logo' => ['label' => 'Logo', 'type' => 'photo', 'preview' => 'logo', 'mb' => 1, 'default' => 'images/cci-logo.jpg'],
                    'header_name' => ['label' => 'Name beside the logo', 'type' => 'text', 'max' => 50, 'default' => 'Virtual University, Sialkot'],
                    'footer_name' => ['half' => true, 'label' => 'Name in the footer', 'type' => 'text', 'max' => 60, 'default' => 'Computer Connection Institute'],
                    'footer_tagline' => ['half' => true, 'label' => 'Line under the name in the footer', 'type' => 'text', 'max' => 60, 'default' => 'Virtual University, Sialkot'],
                    'copyright' => ['label' => 'Copyright line', 'type' => 'text', 'max' => 120, 'hint' => 'The site adds © and the current year.', 'default' => 'Computer Connection Institute (VU Sialkot)'],
                    'login_url' => ['label' => 'Student login address', 'type' => 'url', 'default' => 'https://vulms.vu.edu.pk'],
                    'login_label' => ['label' => 'Student login link', 'type' => 'text', 'minor' => true, 'max' => 50, 'default' => 'Student login (VULMS)'],
                    'contact_button' => ['label' => 'Contact button', 'type' => 'text', 'minor' => true, 'max' => 25, 'default' => 'Contact us'],
                ],
            ],
        ],
    ],

];
