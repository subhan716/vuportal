<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Virtual University Programs
    |--------------------------------------------------------------------------
    |
    | Transcribed from the campus's own Fall 2026 faculty posters, stored in
    | public/imagess/fac-*.webp. It only fills a new database: after that, the
    | faculties are edited in the admin panel.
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
    | Degree Levels
    |--------------------------------------------------------------------------
    |
    | Transcribed from the campus brochure in public/images/admissions. Like the
    | faculties, they only fill a new database.
    |
    */

    'degree_levels' => [
        ['name' => 'MS and MBA', 'url' => 'https://vu.edu.pk/AboutUs/ProgramsOffered?Degree=MS', 'programs' => [
            'MS Computer Science',
            'MBA',
        ]],
        ['name' => 'BS degrees', 'url' => 'https://vu.edu.pk/AboutUs/ProgramsOffered?Degree=BS', 'programs' => [
            'Accounting & Finance | https://www.vu.edu.pk/AboutUs/ProgramDetails?StudyProgramID=1',
            'B.Ed. (Hons.) Elementary | https://www.vu.edu.pk/AboutUs/ProgramDetails?StudyProgramID=59',
            'B.Ed. (Hons.) Early Childhood Care and Education | https://www.vu.edu.pk/AboutUs/ProgramDetails?StudyProgramID=169',
            'BBIT (Bachelor of Business & Information Technology) | https://www.vu.edu.pk/AboutUs/ProgramDetails?StudyProgramID=55',
            'Bioinformatics | https://www.vu.edu.pk/AboutUs/ProgramDetails?StudyProgramID=108',
            'Biotechnology | https://www.vu.edu.pk/AboutUs/ProgramDetails?StudyProgramID=116',
            'Business Administration | https://www.vu.edu.pk/AboutUs/ProgramDetails?StudyProgramID=2',
            'Commerce | https://www.vu.edu.pk/AboutUs/ProgramDetails?StudyProgramID=3',
            'Computer Science | https://www.vu.edu.pk/AboutUs/ProgramDetails?StudyProgramID=4',
            'Data Science | https://www.vu.edu.pk/AboutUs/ProgramDetails?StudyProgramID=260',
            'Economics | https://www.vu.edu.pk/AboutUs/ProgramDetails?StudyProgramID=154',
            'English (Applied Linguistics) | https://www.vu.edu.pk/AboutUs/ProgramDetails?StudyProgramID=167',
            'Information Technology | https://www.vu.edu.pk/AboutUs/ProgramDetails?StudyProgramID=7',
            'Islamic Studies | https://www.vu.edu.pk/AboutUs/ProgramDetails?StudyProgramID=261',
            'Mass Communication | https://www.vu.edu.pk/AboutUs/ProgramDetails?StudyProgramID=8',
            'Mathematics | https://www.vu.edu.pk/AboutUs/ProgramDetails?StudyProgramID=161',
            'Psychology | https://www.vu.edu.pk/AboutUs/ProgramDetails?StudyProgramID=10',
            'Public Administration | https://www.vu.edu.pk/AboutUs/ProgramDetails?StudyProgramID=11',
            'Sociology | https://www.vu.edu.pk/AboutUs/ProgramDetails?StudyProgramID=152',
            'Software Engineering | https://www.vu.edu.pk/AboutUs/ProgramDetails?StudyProgramID=91',
            'Statistics | https://www.vu.edu.pk/AboutUs/ProgramDetails?StudyProgramID=280',
            'Zoology | https://www.vu.edu.pk/AboutUs/ProgramDetails?StudyProgramID=168',
        ]],
        ['name' => 'Associate degrees (ADP)', 'url' => 'https://vu.edu.pk/AboutUs/ProgramsOffered?Degree=Associate%20Degree%20Programs', 'programs' => [
            'Accounting & Finance | https://www.vu.edu.pk/AboutUs/ProgramDetails?StudyProgramID=110',
            'Biotechnology | https://www.vu.edu.pk/AboutUs/ProgramDetails?StudyProgramID=278',
            'Business Administration | https://www.vu.edu.pk/AboutUs/ProgramDetails?StudyProgramID=175',
            'Business Analytics | https://www.vu.edu.pk/AboutUs/ProgramDetails?StudyProgramID=262',
            'Commerce | https://www.vu.edu.pk/AboutUs/ProgramDetails?StudyProgramID=173',
            'Computer Networking | https://www.vu.edu.pk/AboutUs/ProgramDetails?StudyProgramID=105',
            'Computer Science | https://www.vu.edu.pk/AboutUs/ProgramDetails?StudyProgramID=349',
            'Data Science | https://www.vu.edu.pk/AboutUs/ProgramDetails?StudyProgramID=263',
            'DBMS (Database Management System) | https://www.vu.edu.pk/AboutUs/ProgramDetails?StudyProgramID=106',
            'Early Childhood Care & Education | https://www.vu.edu.pk/AboutUs/ProgramDetails?StudyProgramID=177',
            'Economics | https://www.vu.edu.pk/AboutUs/ProgramDetails?StudyProgramID=282',
            'Education | https://www.vu.edu.pk/AboutUs/ProgramDetails?StudyProgramID=128',
            'English (Applied Linguistics) | https://www.vu.edu.pk/AboutUs/ProgramDetails?StudyProgramID=275',
            'HRM (Human Resource Management) | https://www.vu.edu.pk/AboutUs/ProgramDetails?StudyProgramID=112',
            'Islamic Banking | https://www.vu.edu.pk/AboutUs/ProgramDetails?StudyProgramID=111',
            'Mass Communication | https://www.vu.edu.pk/AboutUs/ProgramDetails?StudyProgramID=170',
            'Mathematics | https://www.vu.edu.pk/AboutUs/ProgramDetails?StudyProgramID=276',
            'Operations Management | https://www.vu.edu.pk/AboutUs/ProgramDetails?StudyProgramID=113',
            'Psychology | https://www.vu.edu.pk/AboutUs/ProgramDetails?StudyProgramID=171',
            'Public Administration | https://www.vu.edu.pk/AboutUs/ProgramDetails?StudyProgramID=274',
            'Sales and Marketing | https://www.vu.edu.pk/AboutUs/ProgramDetails?StudyProgramID=114',
            'Sociology | https://www.vu.edu.pk/AboutUs/ProgramDetails?StudyProgramID=281',
            'Statistics | https://www.vu.edu.pk/AboutUs/ProgramDetails?StudyProgramID=279',
            'Supply Chain Management | https://www.vu.edu.pk/AboutUs/ProgramDetails?StudyProgramID=115',
            'Web Design & Development | https://www.vu.edu.pk/AboutUs/ProgramDetails?StudyProgramID=107',
            'Zoology | https://www.vu.edu.pk/AboutUs/ProgramDetails?StudyProgramID=277',
        ]],
        ['name' => 'B.Ed.', 'url' => 'https://vu.edu.pk/AboutUs/ProgramsOffered?Degree=B.Ed', 'programs' => [
            'B.Ed. Elementary (2.5 years) | https://www.vu.edu.pk/AboutUs/ProgramDetails?StudyProgramID=157',
            'B.Ed. Secondary (1.5 years) | https://www.vu.edu.pk/AboutUs/ProgramDetails?StudyProgramID=150',
        ]],
        ['name' => 'Diplomas', 'url' => null, 'programs' => [
            'Accounting | https://www.vu.edu.pk/AboutUs/ProgramDetails?StudyProgramID=182',
            'Accounting and Finance | https://www.vu.edu.pk/AboutUs/ProgramDetails?StudyProgramID=183',
            'Applied Psychology | https://www.vu.edu.pk/AboutUs/ProgramDetails?StudyProgramID=190',
            'Banking & Finance | https://www.vu.edu.pk/AboutUs/ProgramDetails?StudyProgramID=184',
            'Bioinformatics | https://www.vu.edu.pk/AboutUs/ProgramDetails?StudyProgramID=205',
            'Business Administration | https://www.vu.edu.pk/AboutUs/ProgramDetails?StudyProgramID=181',
            'Computer Science | https://www.vu.edu.pk/AboutUs/ProgramDetails?StudyProgramID=191',
            'ELT (English Language Teaching) | https://www.vu.edu.pk/AboutUs/ProgramDetails?StudyProgramID=197',
            'Entrepreneurship & SME Management | https://www.vu.edu.pk/AboutUs/ProgramDetails?StudyProgramID=187',
            'Finance | https://www.vu.edu.pk/AboutUs/ProgramDetails?StudyProgramID=185',
            'HRM | https://www.vu.edu.pk/AboutUs/ProgramDetails?StudyProgramID=189',
            'Information Technology | https://www.vu.edu.pk/AboutUs/ProgramDetails?StudyProgramID=192',
            'Linguistics | https://www.vu.edu.pk/AboutUs/ProgramDetails?StudyProgramID=195',
            'Marketing Management | https://www.vu.edu.pk/AboutUs/ProgramDetails?StudyProgramID=186',
            'Molecular Biology | https://www.vu.edu.pk/AboutUs/ProgramDetails?StudyProgramID=196',
            'Public Administration | https://www.vu.edu.pk/AboutUs/ProgramDetails?StudyProgramID=188',
            'Television Production | https://www.vu.edu.pk/AboutUs/ProgramDetails?StudyProgramID=194',
        ]],
        ['name' => 'Specialization certificates', 'url' => null, 'programs' => [
            'Finance | https://www.vu.edu.pk/AboutUs/ProgramDetails?StudyProgramID=39',
            'Management | https://www.vu.edu.pk/AboutUs/ProgramDetails?StudyProgramID=41',
            'HRM | https://www.vu.edu.pk/AboutUs/ProgramDetails?StudyProgramID=40',
            'Marketing | https://www.vu.edu.pk/AboutUs/ProgramDetails?StudyProgramID=43',
            'Banking | https://www.vu.edu.pk/AboutUs/ProgramDetails?StudyProgramID=37',
        ]],
    ],

    /*
    |--------------------------------------------------------------------------
    | Graduate Stories
    |--------------------------------------------------------------------------
    |
    | The original site's story articles, keyed by their address. They only fill a
    | new database: after that, stories are edited in the admin panel.
    |
    */

    'stories' => [
        'ahmed-habib' => [
            'name' => 'Ahmed Habib',
            'subtitle' => 'Inter-UNI Ideas Evolution',
            'photo_path' => 'images/AhmedHabib.jpg',
            'photo_focus' => 80,
            'feature_focus' => 50,
            'is_featured' => false,
            'content' => implode("\n\n", [
                'Once again the talent of the students of Virtual University has been acknowledged among the other institutes. An event with the name “Inter-UNI Ideas Evolution” was held on 16th June 2015 at UMT Sialkot campus. This is the moment of pride for CCI that the idea of our student Ahmad Habib was rated the best. The core idea of Ahmad Habib was to create a new market entry strategy and business plan for students of fashion designing who are unaware of entering in practical fields to lead through their careers. Mian Hammad (Regional head JS Bank), Usman Dar (Director of VIP Ltd.) were honorable guests at the occasion. Performance of the students was rated by asking different questions by jury.',
            ]),
        ],
        'haroon' => [
            'name' => 'Dr. Haroon Mehmood',
            'subtitle' => null,
            'photo_path' => 'images/achievers/haroon-g.jpg',
            'photo_focus' => 80,
            'feature_focus' => 50,
            'is_featured' => false,
            'content' => implode("\n\n", [
                'Dr. Haroon Mehmood is an Assistant Professor at National University of Computer and Emerging sciences. Haroon’s educational background is in Computer Science. He had been a Virtual University of Pakistan BS (Computer Science) student (Sep 2002 - Sep 2006) and achieved CGPA: 3.91/4.0 with Degree Project "Courier Management System" and was awarded with Gold medal in Bachelors degree. He explains that the Virtual University strengthened his determination and enabled him to consider careers such as a researcher and instructor in an academic institution or a quantitative researcher in the industry field on his own. He got a chance to study in Italy on scholarship on the basis of his excellent results in VU. So he moved to Italy and done his MS (Computer Engineering) Sep 2008 - Nov 2010 from Politecnico di Torino, Italy, scored 110/110 as final result with Final Thesis, "Validation Issues in Federated Identity Management Model". Moreover he completed his PhD (Jan 2011 - Feb 2014) from EDA Group, Dept. of Control and Computer Engineering Politecnico di Torino, Torino, Italy with Research area "Multi-criteria optimization for energy-efficient multi-core systems-on-chip"',
                'He adds that his habit of self studying and familiarity with online education system made him able to Achieve Fully funded HEC scholarship for MS leading to PhD, Top score of 110/110 in Masters degree (according to Italian degree system). He explains these events and his interest in computer markets were his motivation to pursue a PhD in computer engineering. He shared that he wanted to study and research several aspects of embedded system design with particular emphasis on the design and modeling of reliable and power-efficient solutions. Moreover, he was interested in the analyses of how the various combinations and styles of memory and communication affect the real-time computation capability, reliability and its associated power consumption and propose new architectures and techniques to reduce overall aging and energy requirements of embedded systems.',
                'Dr. Haroon Mehmood is grateful to the Virtual University of Pakistan for uprooting him as an achiever and he believes that if you have will only then you can win because the difference between a successful person and others is not a lack of strength, not a lack of knowledge, but rather lack of will.',
            ]),
        ],
        'sakeela' => [
            'name' => 'Shakila Naheed',
            'subtitle' => null,
            'photo_path' => 'images/achievers/shkilanaeed-g.jpg',
            'photo_focus' => 75,
            'feature_focus' => 88,
            'is_featured' => true,
            'content' => implode("\n\n", [
                'The journey had not been so easy for a married girl ShakilaNaheed who was awarded with a Gold medal from Virtual University on 6th Convocation. Shakila completed her Masters degree in Business studies with 3.98 CGPA. She got scholarships throughout her study tenure in VU. She also got first position in her bachelor’s degree. She said as she could not attend regular classes in VU but she attributes her success to her study planner. It gave her a sense of accomplishment and made her get things done, remember to do them.',
                'She shared her motivation saying, “I want everyone to know the importance of getting education and chasing their dreams regardless of the circumstances they have. And now I feel I am armed with new knowledge, a lot of working experience and I am ready for the flight that will take me onwards to new horizons”.',
            ]),
        ],
        'rashid-ali' => [
            'name' => 'Rashid Ali',
            'subtitle' => null,
            'photo_path' => 'images/m-rashid.jpg',
            'photo_focus' => 50,
            'feature_focus' => 55,
            'is_featured' => true,
            'content' => implode("\n\n", [
                'Rashid Ali a young, dynamic and self-motivated entrepreneur completed his 4 years bachelors in computer science from Virtual University of Pakistan Sialkot campus and then moved to Lahore after being selected in the Pakistan’s largest acceleration program PlanX run by Punjab Information Technology Board. He gained huge exposure and success; qualified the regional finals of Get in the Ring held in Riyadh, KSA; Selected and participated in the Startup Turkey among the top 50 global startups. He also qualified for the participation in Collision conference (USA) and many other achievements. Along with the professional career, he continued his study and now doing Master of Information Technology from Australia.',
            ]),
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Homepage Photo Direction
    |--------------------------------------------------------------------------
    |
    | Horizontal focus points used when wide photos are cropped; anything not
    | listed is centred. These only fill a new database: after that, covers and
    | positions are chosen in the admin panel.
    |
    */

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
    ],

    'event_covers' => [
        'sports-gala-1' => ['path' => 'images/events/sports-gala-1/21.jpg'],
        'orientation-fall-2023-2' => ['path' => 'images/events/orientation-fall-2023-2/22.jpg'],
        'seminar-on-wp-and-job-fair-3' => ['path' => 'images/events/seminar-on-wp-and-job-fair-3/01.jpg', 'focus' => 98],
        'excursion-to-pipe-line-walk-4' => ['path' => 'images/events/excursion-to-pipe-line-walk-4/08.jpg'],
        'rescue-1122-training-5' => ['path' => 'images/events/rescue-1122-training-5/05.jpg'],
        'orientation-spring-2023-6' => ['path' => 'images/events/orientation-spring-2023-6/04.jpg'],
        '12th-convocation-7' => ['path' => 'images/events/12th-convocation-7/27.jpg'],
        'sports-gala-fall-2022-8' => ['path' => 'images/events/sports-gala-fall-2022-8/36.jpg'],
        'anti-tobacco-session-13' => ['path' => 'images/events/anti-tobacco-session-13/03.jpg'],
        'sports-gala-2021-15' => ['path' => 'images/events/sports-gala-2021-15/05.jpg'],
        '11th-convocation-18' => ['path' => 'images/events/11th-convocation-18/03.jpg'],
        'smeda-workshop-21' => ['path' => 'images/events/smeda-workshop-21/02.jpg'],
        '10th-vu-convocation-24' => ['path' => 'images/events/10th-vu-convocation-24/05.jpg'],
        'faculty-trip-2018-26' => ['path' => 'images/events/faculty-trip-2018-26/02.jpg'],
        '9th-vu-convocation-31' => ['path' => 'images/events/9th-vu-convocation-31/04.jpg'],
        'orientation-fall-2016-39' => ['path' => 'images/events/orientation-fall-2016-39/08.jpg'],
        '7th-vu-convocation-43' => ['path' => 'images/events/7th-vu-convocation-43/02.jpg'],
        '1st-convocation-48' => ['path' => 'images/events/1st-convocation-48/11.jpg'],
    ],

];
