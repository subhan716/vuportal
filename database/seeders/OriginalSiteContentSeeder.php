<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Event;
use App\Models\FacultyMember;
use App\Models\SiteSetting;
use App\Services\TextRepair;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Content taken from the original cci.edu.pk pages, replacing outlines and
 * write-ups that an earlier import had split up or mixed with footer text.
 */
class OriginalSiteContentSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function (): void {
            $this->seedCourses();
            $this->seedFaculty();
            $this->seedEvents();

            SiteSetting::firstOrCreate(['key' => 'admissions_session'], [
                'label' => 'Admissions open for (e.g. Spring 2027; leave blank when closed)',
                'group' => 'admissions',
                'value' => 'Spring 2027',
                'type' => 'text',
            ]);
        });
    }

    private function seedCourses(): void
    {
        foreach ($this->courses() as $index => [$slug, $title, $duration, $overview, $modules]) {
            $course = Course::firstOrNew(['slug' => $slug], ['title' => $title, 'sort_order' => $index + 1, 'is_active' => true]);
            $course->fill(['duration' => $duration, 'overview' => $overview])->save();
            $course->modules()->delete();

            $order = 1;
            foreach ($modules as $module => $topics) {
                $course->modules()->create(['title' => $module, 'topics' => $topics, 'sort_order' => $order++]);
            }
        }
    }

    private function seedFaculty(): void
    {
        $corrections = [
            'info@cci.edu.pk' => ['qualification' => 'BE (Aerospace)', 'department' => 'QA & QC'],
            'fatima@cci.edu.pk' => ['department' => 'Administration & Academics (Accounts, Management)'],
            'umar@cci.edu.pk' => ['designation' => 'Associate Network Admin (Shahabpura)'],
            'umair@cci.edu.pk' => ['designation' => 'Associate Network Admin (Railway Road)'],
        ];

        foreach ($corrections as $email => $attributes) {
            FacultyMember::where('email', $email)->update($attributes);
        }
    }

    private function seedEvents(): void
    {
        $headings = $this->eventHeadings();

        foreach (Event::whereNotNull('legacy_path')->get() as $event) {
            $page = basename(str_replace('\\', '/', $event->legacy_path), '.html');
            $text = $page === 'haroon_event' ? $this->haroonLecture() : TextRepair::encoding((string) $event->description);
            $text = preg_replace('/\s*consisting of 3\d0 computer systems.*$/s', '', $text);
            $text = trim(preg_replace('/\s*\R\s*\R\s*/', "\n\n", $text));
            $heading = $headings[$page] ?? null;

            if ($heading !== null && ! str_contains($text, $heading)) {
                $text = trim($heading."\n\n".$text);
            }

            $event->update(['description' => $text]);
        }

        $orientation = Event::where('slug', 'orientation-fall-2019-20')->first();
        foreach ($orientation ? range(13, 26) : [] as $number) {
            $orientation->photos()->firstOrCreate(
                ['image_path' => "images/events/orientation-fall-2019-20/{$number}.jpg"],
                ['sort_order' => $number],
            );
        }
    }

    /**
     * Page headings from the original event pages, keyed by original file name.
     *
     * @return array<string, string>
     */
    private function eventHeadings(): array
    {
        $milestone = 'Another milestone in the field of academics in Sialkot';
        $orientation = 'Orientation Session for Newly Admitted Students';
        $gala = 'Virtual University Sialkot Campuses Annual Sports Gala';

        return [
            ...array_fill_keys(['52_convocation_12', '41_convocation_11', '35_connvo_10', '28_connvocation_9', '23_connvocation_day', '16_connvocation_day'], $milestone),
            ...array_fill_keys([
                '57_orientation-f23', '53_orientation-s23', '50_orientation-f22', '45_orientation-s22', '42_orientation-f20', '39_orientation-f19',
                '36_orientation-s19', '32_orientation-f18', '29_orientation-s18', '26_orientation-f17', '24_orientation-s17', '21_orientation-f16', '18_orientation-s16',
            ], $orientation),
            '58-sports-gala-f23' => "{$gala} 2023",
            '51_sg22' => "{$gala} 2022",
            '44_sg21' => "{$gala} 2021",
            '40_sg19' => "{$gala} 2019",
            '34_sg18' => "{$gala} 2018",
            '22_sg16' => 'Annual Sports Gala 2016',
            '6_ITCD' => '1st Inter City IT Culture Day',
            '7_connvocation_day' => 'First ever convocation in the history of Sialkot',
            '9_teacher_worksop' => 'Teachers’ Training Workshop',
            '47_trip-s22-f' => 'Excursion to Shogran Valley and Siri Paye Meadows',
            '43_stafftrip2021' => 'PSKT01 instructors’ trip to Deo Sai, Shila Pass Trek, Shigar Valley and Abruzzi Garden School',
            '33_stafftrip2018' => 'PSKT01 instructors’ Kalash trip',
            '25_stafftrip2017' => 'PSKT01 instructors’ ten day trekking trip',
            '31_trip-s18-m' => 'Excursion to Neelum Valley, Dhani & Kutton Waterfall, Upper Neelum, Keran, Sharda, Muzaffarabad',
            '30_trip-s18-f' => 'Excursion to Neelum Valley, Dhani & Kutton Waterfall, Upper Neelum, Keran, Muzaffarabad',
            '24a_trip-s17' => 'Excursion to Faisal Mosque, Ayubia National Park, Monal restaurant Islamabad',
            '20_trip-s16' => 'Excursion to Khewra Mines, Katas Temples and Kallar Kahar',
        ];
    }

    private function haroonLecture(): string
    {
        return <<<'TEXT'
        CCI had arranged a motivational lecture by one of our old students, Haroon Mahmood Khan, a VU gold medalist. Dr. Haroon Mehmood Khan is an Assistant Professor, Faculty of Information Technology, National University – FAST Lahore.

        Haroon’s educational background is in Computer Science. He had been a Virtual University of Pakistan BS (Computer Science) student (Sep 2002 - Sep 2006) and achieved CGPA 3.91/4.0 with the degree project "Courier Management System", and was awarded a gold medal in his Bachelor’s degree.

        He was awarded an HEC scholarship and did his MS (Computer Engineering), Sep 2008 - Nov 2010, at Politecnico di Torino, Torino, Italy, scoring 110/110 as final result with the thesis "Validation Issues in Federated Identity Management Model".

        He completed his PhD (Jan 2011 - Feb 2014) with the EDA Group, Dept. of Control and Computer Engineering, Politecnico di Torino, Torino, Italy, with the research area "Multi-criteria optimization for energy-efficient multi-core systems-on-chip".
        TEXT;
    }

    /**
     * @return list<array{0: string, 1: string, 2: string, 3: string, 4: array<string, list<string>>}>
     */
    private function courses(): array
    {
        $photoshop = [
            'Adobe Photoshop is the premier photo editing software tool, used to enhance your images.',
            'Introduction to canvas size, picture resolution for web and printing, types of modes.',
            'Creating attractive multicolor backgrounds using opacity. Beautify your graphics using filters.',
            'Creating layers using selection. Manipulating and transforming layers. Applying layer styles.',
            'Distinguish between grouping and merging of layers. Layer enhancement, i.e. color, brightness, contrast etc.',
            'Using and creating shapes, brushes and patterns.',
            'Image file types, cropping images, compositing (putting several images together).',
            'Grey scale picture to color using adjustment of level, color balance, brightness and contrast, and variations.',
            'Reducing image downloading time using the slice tool. Using and implementing the Path tool.',
        ];

        return [
            ['ccna', 'CCNA', '2 months', 'In this course you will learn the basic training of CCNA (Cisco Certified Networking Associate).', []],
            ['import-export', 'Import & Export Management', '2 months', 'How to set up and run an import and export business, from choosing a product line and registering the company to documentation, marketing, shipping and certification.', [
                'Business Introduction' => [
                    'How to select business and product line',
                    'Requirements of import and export business',
                    'Types of business',
                    'Procedure for establishment of business',
                    'Rules and regulations of opening a bank account and NTN registration process',
                    'Chamber of commerce roles and affiliation with other concerned bodies',
                ],
                'Business Letters' => [
                    'Request letter to Chamber for name selection',
                    'Request letter to bank for account opening / NTN / STN',
                    'Introduction letters / sales letters',
                    'Quotation send',
                    'L/C process / advance',
                    'IBN code',
                    'UCP practice and process',
                    'Preparation of customer invoices, packing lists, E form, CO',
                ],
                'Business Registration' => ['Documents used in partnership business', 'Company registration process', 'Preparing website of firm / company'],
                'Marketing' => ['Internet / online', 'Letters, catalogues', 'SCCI, directories, Yellow Pages', 'Exhibitions abroad'],
                'Transportation and Logistics' => [
                    'Incoterms 2010',
                    'Shipping lines and their responsibilities',
                    'Types of B/L, AWB, container types and dimensions',
                    'Clearing agencies and procedures',
                    'Custom taxes / port operations and services',
                ],
                'Awareness about Certifications' => ['ISO', 'FDA'],
            ]],
            ['it-office', 'IT Office', '2 months', 'This course covers basics, MS Windows, MS Word, MS Excel, MS PowerPoint and the Internet. It is for those who want to enhance their capabilities in automated office work, and is designed to fulfill the requirements of professionals working in any particular field.', [
                'Basics' => ['Introduction to computer history, applications', 'Types, parts and operation of a computer', 'Introduction to operating systems', 'Windows XP/7/8.1/10, Office 2007, installation / troubleshooting'],
                'MS Windows' => ['Introduction', 'Icons', 'Controlling applications', 'Arranging your desktop', 'Multitasking, Windows Explorer'],
                'MS Word' => [
                    'Navigating in Word', 'Creating, editing, saving and printing a document', 'Auto text, help tools', 'Using tabs, proofing tools',
                    'Borders and shading, bullets and numbering', 'Working with tables, columns', 'Styles, graphics and images', 'Long, multiple documents',
                    'Templates, forms and macros', 'Indexes and table of contents', 'Cross referencing', 'Spreadsheet import / link', 'Master documents',
                ],
                'MS Excel' => [
                    'Create / edit / format worksheets', 'Excel functions and charts', 'Macros, add-ins, style sheets', 'Formulas, creating and printing reports',
                    'Customization and advanced charting', 'Link columns and paste special', 'Pivot tables, problem solving', 'Analyzing and calculating data',
                    'Customizing and automation', 'Data maps, integration, macros',
                ],
                'MS PowerPoint' => ['Create / edit / enhance slides', 'Working with objects, printing and presentation', 'Insert objects, charting', 'Apply design, slide animations', 'Slide show'],
                'Internet' => ['Internet history, architecture, modem, ISP, internet account, login', 'Domain Name System, web searching and browsing', 'E-mail system, compose / forward / reply e-mail', 'Online shopping, chat and other services'],
            ]],
            ['web-designing', 'Web Page Designing', '3 months', 'This course covers the basics of HTML & CSS, JavaScript, FrontPage/Dreamweaver, Adobe Photoshop, Flash, Swish and uploading. You will be able to design web pages and websites, and upload them to free servers as well as to your own domain. It covers graphic and information design, page layout, web graphics and animation, and site organization.', [
                'HTML & CSS' => ['HTML (Hyper Text Markup Language) is a markup language for describing web documents (web pages).', 'HTML tags, attributes, colors, URL encoding.', 'Using CSS to control the style and layout of multiple web pages all at once.'],
                'JavaScript' => ['JavaScript is the programming language of HTML and the web.', 'Programming makes computers do what you want them to do.', 'Using different types of JavaScript examples in your web pages.'],
                'FrontPage / Dreamweaver' => [
                    'Introduction to FrontPage and three view options. Using toolbars. Three types of link. Web page layout.',
                    'Using tables, table properties, cell properties, merging and splitting cells, table in a cell.',
                    'Background color, properties, picture, music, link colors. Using image enhancer. Still background.',
                    'Dynamic HTML effects. Using marquee and hover buttons. Adding banners. Site map.',
                    'Using date, time, line, video files. Beautify with themes. Web page effects. Using picture gallery.',
                    'Form making, form properties, making different forms.',
                    'Introduction to ASP, introduction to Access, database connectivity.',
                    'Introduction to frames, frame properties.',
                ],
                'Adobe Photoshop' => $photoshop,
                'Flash' => [
                    'For people who are interested in creating graphics, media-rich animations, presentations and websites.',
                    'Introduction to toolbars, timeline and key frames, frame size and rate.',
                    'Create and edit text. Create basic shapes with the Line and Shape tools. Create and edit colors.',
                    'Create and edit movie clips, movie clip effects. Motion tween and motion guide. Layer masking, tween shape.',
                    'Importing files, concept of layers, multi-object motion. Export a Flash movie.',
                    'Adding sounds, buttons, library, use of common library. Publish and output to a web page.',
                    'Basic actions, http link, website in Flash, file loader.',
                ],
                'Swish' => ['Built-in text animation effects.'],
                'Uploading the site' => ['Testing and verifying the website.', 'Uploading your web pages to free servers and to a domain, using file manager and CuteFTP 7 Professional.'],
            ]],
            ['peachtree', 'PeachTree', '2 months', 'Peachtree is the study of a robust accounting software solution that allows users to view information for seven menu options.', [
                'Menu options' => ['Business Status', 'Customers and Sales', 'Vendors and Purchases', 'Inventory and Services', 'Employees and Payroll', 'Banking', 'System'],
            ]],
            ['networking-plus', 'Networking Plus', '2 months', 'In this course you will learn the basics of networking (client - server communication).', []],
            ['graphic-design', 'Graphic Designing', '2 months', 'In this course you will learn the basic tools of Corel Draw and Adobe Photoshop, and be able to develop brochures, print media designs, business cards and logos. Enhancement of images and photographs, compositing images with various effects.', [
                'Corel Draw' => [
                    'For people who wish to design and produce professional type-set quality documents ready for print in an efficient and cost-effective way.',
                    'Introduction to toolbar, page layout. Working with objects, shapes and nodes. Manipulate objects.',
                    'Alignment, spacing, scaling, measurements. Group and shape objects.',
                    'Create and handle text. Edit, resize, move and rotate text and graphics. Use fills and outline. Customizing the options. Graphic file formats.',
                    'Special effects: drop shadow, bitmap effects. Modify perspective, extrude text and graphics. Use the lens tool. PowerClips and envelopes. Fit to path text and shapes, blend, contour.',
                    'Artistic media. Import and export graphic files, PDF, barcodes, templates.',
                ],
                'Adobe Photoshop' => $photoshop,
            ]],
            ['ielts', 'IELTS', '2 months', null, [
                'What you will learn' => ['Communicate more confidently', 'Speak more accurately and fluently', 'Participate more successfully in meetings', 'Improve your written English including emails', 'Expand your professional vocabulary'],
            ]],
            ['advance-hardware', 'Advance Hardware', '2 months', 'This course provides all the necessary information about a computer hardware system. After completing it you will be able to assemble your PC, install operating systems and utility software, and troubleshoot problems with the techniques taught at campus.', [
                'Fundamentals of Computers' => ['What is a computer?', 'History and revolution in computers', 'Types of computers', 'Introduction to the personal computer (PC)'],
                'Hardware Components / Devices' => [
                    'Input / output (I/O) devices', 'Memory: main, secondary, cache and read only memory', 'Hard disk', 'Motherboard', 'Processors', 'Chipsets',
                    'BIOS and boot sequence', 'Video cards', 'Monitors and printers', 'Modem and LAN cards',
                ],
                'Architecture & Design' => ['Internal structure of a computer', 'How the internal organization works', 'How devices communicate with each other'],
                'Assembling & Organization' => ['Process of combining different individual components to form a fully working computer'],
                'Operating Systems' => ['Windows 10, Windows 8.1, Windows 7, Windows XP (dual booting)'],
                'Installations' => ['Operating systems', 'Drivers'],
                'Troubleshooting' => ['Identifying different problems and the process of resolving them'],
            ]],
        ];
    }
}
