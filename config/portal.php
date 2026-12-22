<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Virtual University Programs
    |--------------------------------------------------------------------------
    |
    | Transcribed from the campus's own Fall 2026 faculty posters, stored in
    | public/imagess/fac-*.webp. Update this list when new posters are issued.
    |
    */

    'faculties' => [
        [
            'slug' => 'cs-it',
            'photo' => 'images/events/orientation-fall-2017-33/04.jpg',
            'photo_alt' => 'Rows of students working at computers in a campus lab',
            'poster' => 'imagess/fac-cs-it.webp',
            'name' => 'Computer Science & IT',
            'levels' => ['MS', 'BS', 'BS Lateral', 'Associate Degree', 'Diploma'],
            'subjects' => ['Computer Science', 'Software Engineering', 'Information Technology', 'Data Science'],
        ],
        [
            'slug' => 'management',
            'photo' => 'images/events/smeda-workshop-21/13.jpg',
            'photo_alt' => 'A speaker addressing students at the SMEDA entrepreneurship workshop',
            'poster' => 'imagess/fac-management.webp',
            'name' => 'Management',
            'levels' => ['MBA', 'BS', 'BS Lateral', 'Associate Degree', 'Diploma', 'Specialization Certificate'],
            'subjects' => ['Business Administration', 'Accounting & Finance', 'Commerce', 'Business & Information Technology', 'Public Administration'],
        ],
        [
            'slug' => 'education',
            'photo' => 'images/events/orientation-fall-2022-9/09.jpg',
            'photo_alt' => 'An instructor teaching from the front of a lecture hall',
            'poster' => 'imagess/fac-education.webp',
            'name' => 'Education',
            'levels' => ['B.Ed. (Hons)', 'B.Ed.', 'Associate Degree'],
            'subjects' => ['Elementary', 'Secondary', 'Early Childhood Care and Education'],
        ],
        [
            'slug' => 'arts',
            'photo' => 'images/events/12th-convocation-7/22.jpg',
            'photo_alt' => 'A graduate speaking at the 12th Convocation lectern',
            'poster' => 'imagess/fac-arts.webp',
            'name' => 'Arts',
            'levels' => ['BS', 'BS Lateral', 'Associate Degree', 'Diploma'],
            'subjects' => ['Economics', 'English', 'Mass Communication', 'Psychology', 'Sociology', 'Islamic Studies'],
        ],
        [
            'slug' => 'science-technology',
            'photo' => 'images/events/orientation-fall-2022-9/14.jpg',
            'photo_alt' => 'Students at long rows of workstations in the computer hall',
            'poster' => 'imagess/fac-sci-tech.webp',
            'name' => 'Science & Technology',
            'levels' => ['BS', 'BS Lateral', 'Associate Degree', 'Diploma'],
            'subjects' => ['Bioinformatics', 'Biotechnology', 'Zoology', 'Mathematics', 'Statistics'],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Admissions
    |--------------------------------------------------------------------------
    |
    | Transcribed from the campus brochure and document checklist stored in
    | public/images/admissions. The open session itself is an admin setting.
    |
    */

    'admissions' => [
        'levels' => [
            ['name' => 'MS and MBA', 'url' => 'https://vu.edu.pk/AboutUs/ProgramsOffered?Degree=MS', 'programs' => ['MS Computer Science', 'MBA']],
            ['name' => 'BS degrees', 'url' => 'https://vu.edu.pk/AboutUs/ProgramsOffered?Degree=BS', 'programs' => [
                'Accounting & Finance', 'B.Ed. (Hons.) Elementary', 'B.Ed. (Hons.) Early Childhood Care and Education', 'BBIT (Bachelor of Business & Information Technology)',
                'Bioinformatics', 'Biotechnology', 'Business Administration', 'Commerce', 'Computer Science', 'Data Science', 'Economics', 'English (Applied Linguistics)',
                'Information Technology', 'Islamic Studies', 'Mass Communication', 'Mathematics', 'Psychology', 'Public Administration', 'Sociology', 'Software Engineering',
                'Statistics', 'Zoology',
            ]],
            ['name' => 'Associate degrees (ADP)', 'url' => 'https://vu.edu.pk/AboutUs/ProgramsOffered?Degree=Associate%20Degree%20Programs', 'programs' => [
                'Accounting & Finance', 'Biotechnology', 'Business Administration', 'Business Analytics', 'Commerce', 'Computer Networking', 'Computer Science', 'Data Science',
                'DBMS (Database Management System)', 'Early Childhood Care & Education', 'Economics', 'Education', 'English (Applied Linguistics)', 'HRM (Human Resource Management)',
                'Islamic Banking', 'Mass Communication', 'Mathematics', 'Operations Management', 'Psychology', 'Public Administration', 'Sales and Marketing', 'Sociology',
                'Statistics', 'Supply Chain Management', 'Web Design & Development', 'Zoology',
            ]],
            ['name' => 'B.Ed.', 'url' => 'https://vu.edu.pk/AboutUs/ProgramsOffered?Degree=B.Ed', 'programs' => ['B.Ed. Elementary (2.5 years)', 'B.Ed. Secondary (1.5 years)']],
            ['name' => 'Diplomas', 'url' => null, 'programs' => [
                'Accounting', 'Accounting and Finance', 'Applied Psychology', 'Banking & Finance', 'Bioinformatics', 'Business Administration', 'Computer Science',
                'ELT (English Language Teaching)', 'Entrepreneurship & SME Management', 'Finance', 'HRM', 'Information Technology', 'Linguistics', 'Marketing Management',
                'Molecular Biology', 'Public Administration', 'Television Production',
            ]],
            ['name' => 'Specialization certificates', 'url' => null, 'programs' => ['Finance', 'Management', 'HRM', 'Marketing', 'Banking']],
        ],
        'routes' => [
            'BS 5th semester (lateral entry)' => 'Equivalent to the old MA/MSc.',
            'Associate degree in Arts or Science' => 'Equivalent to the old BA/BSc.',
            'Zero Semester' => 'For applicants with less than 45% marks, in specific programs.',
            'Certificate courses' => 'For professionals.',
        ],
        'short_courses' => [
            'IT Basics Training' => '2 months',
            'AI Graphic Design' => '2 months',
            'Frontend Development' => '2 months',
            'AI Basics Training' => '1 month',
            'Video Editing' => '1 month',
            'SPSS Data Analysis' => '1 month',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Student Links
    |--------------------------------------------------------------------------
    */

    'student_links' => [
        'VULMS' => 'https://vulms.vu.edu.pk',
        'VU Datesheet' => 'https://datesheet.vu.edu.pk',
        'VU Student Handbook' => 'https://handbook.vu.edu.pk/',
        'VU Open CourseWare' => 'https://ocw.vu.edu.pk',
        'VU Email' => 'http://gmail.vu.edu.pk',
        'VU Societies' => 'http://societies.vu.edu.pk',
        'VU Contact List' => 'https://www.vu.edu.pk/contact',
        'We Care' => 'https://wecare.vu.edu.pk/',
        'VU Global Languages' => 'https://gl.vu.edu.pk/',
        'Computer Proficiency License' => 'https://cpl.vu.edu.pk/',
        'DigiSkills' => 'https://digiskills.pk/',
        'MIT Open CourseWare' => 'https://ocw.mit.edu/',
        'Khan Academy' => 'https://www.khanacademy.org/',
    ],

    /*
    |--------------------------------------------------------------------------
    | Affiliations
    |--------------------------------------------------------------------------
    */

    'affiliations' => [
        'Virtual University of Pakistan' => 'Computer Connection Institute is the Sialkot Virtual Campus of the Virtual University of the Government of Pakistan, whose founder is Dr. Atta-ur-Rehman / Dr. Naveed A Malik and whose Chancellor is the President of Pakistan. It offers MS, BS, M.Ed., diplomas, ADP, B.Ed., additional specializations, Zero Semester for students having a lower percentage, and various professional certificate programs. Established in March 2002.',
        'Pakistan Computer Bureau' => 'The Pakistan Computer Bureau of the Ministry of Information Technology, Islamabad, has chosen Computer Connection Institute as a Computer Training Institute for Government Employees of Pakistan.',
        'Skill Development Council' => 'The Skill Development Council of the Government of Pakistan has extended its accreditation to CCI to conduct one-year advance diploma courses (DIT Advance).',
        'UN Information Center' => 'The UN Information Center has chosen Computer Connection Institute to conduct online training for journalists on the occasion of the World Press Freedom Day Workshop, and for ongoing such programmes.',
        'Applied Excellence (Pvt.) Ltd. Islamabad' => 'Computer Connection Institute also trains Pakistan Government employees as data operators and for the Machine Readable Passport Project, in partnership with Applied Excellence.',
    ],

    /*
    |--------------------------------------------------------------------------
    | Campuses
    |--------------------------------------------------------------------------
    |
    | Phone numbers come from the admin panel's site settings; "phone" is the
    | fallback used when the setting is empty.
    |
    */

    'campuses' => [
        [
            'slug' => 'railway-road',
            'name' => 'Railway Road Campus',
            'code' => 'PSKT01',
            'address' => 'Next to HBL City Branch, Railway Road, Sialkot',
            'whatsapp' => '0345 2882759',
            'video' => '121854587',
            'map' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3365.188681534743!2d74.53532177559612!3d32.4943857983764!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x391eea670f4f738f%3A0x3faa35bf467aba4c!2sPSKT01%20-%20Computer%20Connection%2C%20Virtual%20University%20Sialkot%20Campus!5e0!3m2!1sen!2s!4v1694766018760!5m2!1sen!2s',
            'phone_setting' => 'campus_phone',
            'phone' => '+92 52 4598908 - 10',
        ],
        [
            'slug' => 'shahabpura',
            'name' => 'Shahabpura Campus',
            'code' => 'PSKTEXM',
            'address' => 'Near MCB, City Tower, Shahabpura Road, Sialkot',
            'whatsapp' => '0300 8678909',
            'video' => '120782658',
            'map' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3365.292802754006!2d74.52575107559599!3d32.491602398517536!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x391eeb7ad6c54e3d%3A0xeed0d92de797ebc4!2sPSKTEXM%20-%20Computer%20Connection%2C%20Virtual%20University%20Sialkot%20Campus!5e0!3m2!1sen!2s!4v1694763645273!5m2!1sen!2s',
            'phone_setting' => 'shahabpura_phone',
            'phone' => '+92 52 3258906-07',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Homepage Graduate Stories
    |--------------------------------------------------------------------------
    |
    | Slugs of the /success-stories/{slug} pages featured on the homepage, with
    | the horizontal focus point used when cropping each portrait.
    |
    */

    'featured_stories' => [
        'sakeela' => ['image' => 'images/achievers/shkilanaeed-g.jpg', 'focus' => '88%'],
        'rashid-ali' => ['image' => null, 'focus' => '55%'],
    ],

    /*
    |--------------------------------------------------------------------------
    | Graduate Story Profiles
    |--------------------------------------------------------------------------
    |
    | Name, optional line under it, and photo for each story page. A story that
    | is not listed uses its own title and image.
    |
    */

    'story_profiles' => [
        'ahmed-habib' => ['name' => 'Ahmed Habib', 'subtitle' => 'Inter-UNI Ideas Evolution', 'photo' => 'images/AhmedHabib.jpg', 'focus' => '80%'],
        'haroon' => ['name' => 'Dr. Haroon Mehmood', 'subtitle' => null, 'photo' => 'images/achievers/haroon-g.jpg', 'focus' => '80%'],
        'sakeela' => ['name' => 'Shakila Naheed', 'subtitle' => null, 'photo' => 'images/achievers/shkilanaeed-g.jpg', 'focus' => '75%'],
        'rashid-ali' => ['name' => 'Rashid Ali', 'subtitle' => null, 'photo' => 'images/m-rashid.jpg', 'focus' => '50%'],
    ],

    /*
    |--------------------------------------------------------------------------
    | Homepage Photo Direction
    |--------------------------------------------------------------------------
    |
    | Horizontal focus points used when wide photos are cropped, and preferred
    | cover photos for events. Anything not listed is centred, or uses the first
    | photo in the event's gallery, so new admin uploads work without edits here.
    |
    */

    'slide_focus' => [
        'data1/images/slider01.jpg' => ['wide' => '40%', 'narrow' => '55%'],
        'data1/images/slider02.jpg' => ['wide' => '10%', 'narrow' => '39%'],
        'data1/images/slider03.jpg' => ['wide' => '70%', 'narrow' => '76%'],
        'data1/images/slider04.jpg' => ['wide' => '0%', 'narrow' => '22%'],
        'data1/images/slider05.jpg' => ['wide' => '60%', 'narrow' => '66%'],
    ],

    'photo_focus' => [
        'images/achievers/shakeel-11.jpg' => '78%',
        'images/achievers/murtaza-11.jpg' => '92%',
        'images/achievers/saqib.jpg' => '72%',
        'images/achievers/adnan.jpg' => '82%',
        'images/achievers/safa.jpg' => '80%',
        'images/achievers/shkilanaeed-g.jpg' => '82%',
        'images/achievers/anumtufail.jpg' => '88%',
        'images/murtaza-11.jpg' => '100%',
        'images/waqas-waheed.jpg' => '85%',
        'images/shakeel-11.jpg' => '98%',
        'images/adnan.jpg' => '100%',
        'images/safa.jpg' => '98%',
        'images/saqib.jpg' => '85%',
        'images/m-talal2.jpg' => '75%',
        'images/haroon-g.jpg' => '95%',
        'images/m_khawarraza.jpg' => '100%',
        'images/anum-g.jpg' => '95%',
        'images/waqas-g.jpg' => '98%',
        'images/anumtufail.jpg' => '70%',
        'images/events/seminar-on-wp-and-job-fair-3/01.jpg' => '98%',
    ],

    'event_covers' => [
        'sports-gala-1' => 'images/events/sports-gala-1/21.jpg',
        'orientation-fall-2023-2' => 'images/events/orientation-fall-2023-2/22.jpg',
        'seminar-on-wp-and-job-fair-3' => 'images/events/seminar-on-wp-and-job-fair-3/01.jpg',
        'excursion-to-pipe-line-walk-4' => 'images/events/excursion-to-pipe-line-walk-4/08.jpg',
        'rescue-1122-training-5' => 'images/events/rescue-1122-training-5/05.jpg',
        'orientation-spring-2023-6' => 'images/events/orientation-spring-2023-6/04.jpg',
        '12th-convocation-7' => 'images/events/12th-convocation-7/27.jpg',
        'sports-gala-fall-2022-8' => 'images/events/sports-gala-fall-2022-8/36.jpg',
        'anti-tobacco-session-13' => 'images/events/anti-tobacco-session-13/03.jpg',
        'sports-gala-2021-15' => 'images/events/sports-gala-2021-15/05.jpg',
        '11th-convocation-18' => 'images/events/11th-convocation-18/03.jpg',
        'smeda-workshop-21' => 'images/events/smeda-workshop-21/02.jpg',
        '10th-vu-convocation-24' => 'images/events/10th-vu-convocation-24/05.jpg',
        'faculty-trip-2018-26' => 'images/events/faculty-trip-2018-26/02.jpg',
        '9th-vu-convocation-31' => 'images/events/9th-vu-convocation-31/04.jpg',
        'orientation-fall-2016-39' => 'images/events/orientation-fall-2016-39/08.jpg',
        '7th-vu-convocation-43' => 'images/events/7th-vu-convocation-43/02.jpg',
        '1st-convocation-48' => 'images/events/1st-convocation-48/11.jpg',
    ],

];
