<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\ImportantDate;
use App\Models\Slider;
use App\Models\SuccessStory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PortalDataSeeder extends Seeder
{
    public function run(): void
    {
        Slider::truncate();
        ImportantDate::truncate();
        SuccessStory::truncate();
        Event::truncate();

        $sliders = [
            ['Virtual Campus Sialkot', 'Virtual Campus Sialkot', 'data1/images/slider01.jpg', 'data1/tooltips/slider01.jpg', 40, 55],
            ['Dr. Naveed at CCI Open House', 'Dr. Naveed at CCI Open House', 'data1/images/slider02.jpg', 'data1/tooltips/slider02.jpg', 10, 39],
            ['Campus Reception', 'Campus Reception', 'data1/images/slider03.jpg', 'data1/tooltips/slider03.jpg', 70, 76],
            ['Sohail Amir Khan CEO', 'Sohail Amir Khan CEO', 'data1/images/slider04.jpg', 'data1/tooltips/slider04.jpg', 0, 22],
            ['Convocation at Sialkot', 'Convocation at Sialkot', 'data1/images/slider05.jpg', 'data1/tooltips/slider05.jpg', 60, 66],
            ['Excursion to Khewera', 'Excursion to Khewera', 'data1/images/slider06.jpg', 'data1/tooltips/slider06.jpg', 50, 50],
        ];

        foreach ($sliders as $i => [$title, $alt, $img, $tip, $wide, $narrow]) {
            Slider::create([
                'title' => $title,
                'alt_text' => $alt,
                'image_path' => $img,
                'tooltip_path' => $tip,
                'focus_wide' => $wide,
                'focus_narrow' => $narrow,
                'sort_order' => $i + 1,
            ]);
        }

        $dates = [
            [null, 'Learn and Earn with DigiSkills.pk', 'https://digiskills.pk/', true],
            [null, 'OPEN COURSEWARE - Virtual University of Pakistan', 'https://ocw.vu.edu.pk/', true],
            ['06-JUL-2026', 'Admissions Open - Fall 2026', null, false],
            ['14-AUG-2026', 'Independence day (Holiday)', null, false],
            ['31-AUG-2026', 'Final-Term Result Announcement - Spring 2026', null, false],
            ['15-SEP-2026', 'Last Date to apply for Admissions', null, false],
            ['30-SEP-2026', 'Last date to apply for Readmission (existing students)', null, false],
            ['05-OCT-2026', 'Commencement of Classes - Fall 2026', null, false],
        ];

        foreach ($dates as $i => [$label, $title, $url, $ext]) {
            ImportantDate::create([
                'date_label' => $label,
                'title' => $title,
                'url' => $url,
                'is_external' => $ext,
                'sort_order' => $i + 1,
            ]);
        }

        $stories = [
            ['Ghulam Murtaza', 'images/murtaza-11.jpg', '/campus-life/gold-medalists'],
            ['Waqas Waheed', 'images/waqas-waheed.jpg', '/campus-life/position-holders'],
            ['Shakeel Ahmad', 'images/shakeel-11.jpg', '/campus-life/gold-medalists'],
            ['Adnan Hussain', 'images/adnan.jpg', '/campus-life/gold-medalists'],
            ['Safa Arooj', 'images/safa.jpg', '/campus-life/gold-medalists'],
            ['Muhammad Saqib Bajwa', 'images/saqib.jpg', '/campus-life/gold-medalists'],
            ['Shakila Naheed', 'images/shakeela-naheed_small.jpg', '/success-stories/sakeela'],
            ['Talal Ashraf Butt', 'images/m-talal2.jpg', '/campus-life/position-holders'],
            ['Haroon Khan', 'images/haroon-g.jpg', '/success-stories/haroon'],
            ['Khawar Raza', 'images/m_khawarraza.jpg', '/campus-life/gold-medalists'],
            ['Rashid Ali', 'images/m-rashid.jpg', '/success-stories/rashid-ali'],
            ['Ahmed Habib', 'images/AhmedHabib.jpg', '/success-stories/ahmed-habib'],
            ['Anum Rashid', 'images/anum-g.jpg', '/campus-life/gold-medalists'],
            ['Waqas Ahmed', 'images/waqas-g.jpg', '/campus-life/gold-medalists'],
            ['Anum Tufail', 'images/anumtufail.jpg', '/campus-life/gold-medalists'],
        ];

        foreach ($stories as $i => [$name, $img, $url]) {
            $slug = basename($url);
            $article = config("portal.stories.{$slug}");
            SuccessStory::create([
                'name' => $name,
                'slug' => $article ? $slug : Str::slug($name),
                'image_path' => $img,
                'image_focus' => (int) (config('portal.photo_focus')[$img] ?? 50),
                'target_url' => $article ? '' : $url,
                'sort_order' => $i + 1,
                ...$article ?? [],
            ]);
        }

        $events = [
            ['Sports Gala', 'Sports Gala 2023', 'images/a-58-sports-gala-2023.webp', 'other_page/campus_life/58-sports-gala-f23.html'],
            ['Orientation Fall 2023', 'Orientation Fall 2023', 'images/a-57.webp', 'other_page/campus_life/57_orientation-f23.html'],
            ['Seminar on WP and Job Fair', 'Seminar on WordPress and Job Fair', 'images/a-56.webp', 'other_page/campus_life/56_wp-s23.html'],
            ['Excursion to Pipe-Line Walk', 'Girls Trip to Changla Gali, Pipe-Line Walk & Monal Restaurant', 'images/a-55.webp', 'other_page/campus_life/55_trip-s23-f.html'],
            ['Rescue 1122 Training', 'Rescue 1122 Emergency Response Training Session', 'images/a-54.webp', 'other_page/campus_life/54_rescue-1122-s23.html'],
            ['Orientation Spring 2023', 'Orientation Spring 2023', 'images/a-53.webp', 'other_page/campus_life/53_orientation-s23.html'],
            ['12th Convocation', '12th Convocation at Sialkot', 'images/a-52.webp', 'other_page/campus_life/52_convocation_12.html'],
            ['Sports Gala Fall 2022', 'Sports Gala Fall 2022', 'images/a-51.webp', 'other_page/campus_life/51_sg22.html'],
            ['Orientation Fall 2022', 'Orientation Fall 2022', 'images/a-50.webp', 'other_page/campus_life/50_orientation-f22.html'],
            ['VU Plantation & Cleanliness', 'VU Plantation & Cleanliness Drive (12 Aug 2022)', 'images/a43.jpg', 'other_page/campus_life/49_plantation-s22.html'],
            ['Excursion to Babusar Top', 'Male Students Trip to Naran and Babusar Top', 'images/a42.webp', 'other_page/campus_life/48_trip-s22-m.html'],
            ['Excursion Tour to Shogran', 'Girls Trip tour to the Shogran Valley & Siri Paye Meadows', 'images/a41.jpg', 'other_page/campus_life/47_trip-s22-f.html'],
            ['Anti Tobacco Session', 'Anti Tobacco Seminar 2022', 'images/a40.jpg', 'other_page/campus_life/46_antitobacco-s22.html'],
            ['Orientation Spring 2022', 'Orientation Spring 2022', 'images/a39.jpg', 'other_page/campus_life/45_orientation-s22.html'],
            ['Sports Gala 2021', 'Sports Gala 2021', 'images/a38.jpg', 'other_page/campus_life/44_sg21.html'],
            ['Faculty Trip', 'Deo Sai, Shila Pass Trek, Shigar Valley and Abruzzi Garden School', 'images/a37.jpg', 'other_page/campus_life/43_stafftrip2021.html'],
            ['Orientation Fall 2020', 'Orientation Fall 2020', 'images/a36.jpg', 'other_page/campus_life/42_orientation-f20.html'],
            ['11th Convocation', '11th Convocation', 'images/a35.jpg', 'other_page/campus_life/41_convocation_11.html'],
            ['Sports Gala 2019', 'Sports Gala 2019', 'images/a34.jpg', 'other_page/campus_life/40_sg19.html'],
            ['Orientation Fall 2019', 'Orientation Fall 2019', 'images/a33.jpg', 'other_page/campus_life/39_orientation-f19.html'],
            ['SMEDA Workshop', 'Entrepreneurship as Career Option', 'images/a32.jpg', 'other_page/campus_life/38_smeda-s19.html'],
            ['Pakistan Independence Day', 'Celebrating Pakistan Independence Day', 'images/a31.jpg', 'other_page/campus_life/37_pakistan-day-s19.html'],
            ['Orientation Spring 2019', 'Session Spring 2019', 'images/a30.jpg', 'other_page/campus_life/36_orientation-s19.html'],
            ['10th VU Convocation', 'Another Academics Milestone in Sialkot', 'images/a29.png', 'other_page/campus_life/35_connvo_10.html'],
            ['Sports Gala 2018', 'Sports Gala 2018', 'images/a28.jpg', 'other_page/campus_life/34_sg18.html'],
            ['Faculty Trip 2018', 'Staff Trip to Kalash', 'images/a27.jpg', 'other_page/campus_life/33_stafftrip2018.html'],
            ['Orientation Fall 2018', 'Session Fall 2018', 'images/a26.jpg', 'other_page/campus_life/32_orientation-f18.html'],
            ['Excursion Spring 2018 (Boys)', 'Boys Trip to Neelum Valley Azad Kashmir', 'images/a25.jpg', 'other_page/campus_life/31_trip-s18-m.html'],
            ['Excursion Spring 2018 (Girls)', 'Girls Trip to Neelum Valley Azad Kashmir', 'images/a24.jpg', 'other_page/campus_life/30_trip-s18-f.html'],
            ['Orientation Spring 2018', 'Session Spring 2018', 'images/a23.jpg', 'other_page/campus_life/29_orientation-s18.html'],
            ['9th VU Convocation', 'Another Academics Milestone in Sialkot', 'images/a22.png', 'other_page/campus_life/28_connvocation_9.html'],
            ['Sports Gala 2017', 'Sports Gala 2017', 'images/a21.jpg', 'other_page/campus_life/27_sg17.html'],
            ['Orientation Fall 2017', 'Session Fall 2017', 'images/a20.jpg', 'other_page/campus_life/26_orientation-f17.html'],
            ['Staff Trip 2017', '10 Days Staff Trekking', 'images/a19.jpg', 'other_page/campus_life/25_stafftrip2017.html'],
            ['Excursion Spring 2017', 'Trip to Islamabad and Ayubia', 'images/a18-.jpg', 'other_page/campus_life/24a_trip-s17.html'],
            ['Orientation Spring 2017', 'Session Spring 2017', 'images/a18.jpg', 'other_page/campus_life/24_orientation-s17.html'],
            ['8th VU Convocation', 'Another Academics Milestone in Sialkot', 'images/a17.jpg', 'other_page/campus_life/23_connvocation_day.html'],
            ['Annual Sports Day 2016', 'Annual Sports Day 2016', 'images/a16.jpg', 'other_page/campus_life/22_sg16.html'],
            ['Orientation Fall 2016', 'Session Fall 2016', 'images/a15.jpg', 'other_page/campus_life/21_orientation-f16.html'],
            ['Excursion Spring 2016', 'Trip to Khewera, Katas & Kallar Kahar', 'images/a14.jpg', 'other_page/campus_life/20_trip-s16.html'],
            ['Anti Tobacco 2016', 'Session Spring 2016 at CCI', 'images/a13.jpg', 'other_page/campus_life/19_antitobacco.html'],
            ['Orientation Spring 2016', 'Session Spring 2016', 'images/a12.jpg', 'other_page/campus_life/18_orientation-s16.html'],
            ['7th VU Convocation', 'Another Academics Milestone in Sialkot', 'images/a10.jpg', 'other_page/campus_life/16_connvocation_day.html'],
            ['Sports Gala Nov 2015', 'Annual Sports Day November 2015', 'images/a1.jpg', 'other_page/campus_life/5_sportgala1.html'],
            ['CCI Excursions', 'CCI arranges Excursion Activities', 'images/a11.jpg', 'other_page/campus_life/17_trips.html'],
            ['Teacher Training', 'Training Workshop', 'images/a2.jpg', 'other_page/campus_life/9_teacher_worksop.html'],
            ['Programming Competition', 'Competition', 'images/a3.jpg', 'other_page/campus_life/10_program_competition.html'],
            ['1st Convocation', '1st Convocation at Sialkot', 'images/a6.jpg', 'other_page/campus_life/7_connvocation_day.html'],
            ['ITCD Inter-City', 'Inter-City', 'images/a4.jpg', 'other_page/campus_life/6_ITCD.html'],
            ['Independence Day', 'Celebrations', 'images/a5.jpg', 'other_page/campus_life/8_independence_day.html'],
            ['A Motivational Session', 'Dr. Haroon Mahmood addressing', 'images/a7.jpg', 'other_page/campus_life/haroon_event.html'],
            ['Open House & TEDx', 'CCI Open House & TEDx Event', 'images/a8.jpg', 'other_page/campus_life/14_ted_day.html'],
            ['Farewell', 'CCI Farewell Events', 'images/a9.jpg', 'other_page/campus_life/15_farewell_day.html'],
        ];

        foreach ($events as $i => [$title, $sub, $img, $legacy]) {
            $slug = Str::slug($title.'-'.($i + 1));
            $cover = config('portal.event_covers')[$slug] ?? [];

            Event::create([
                'title' => $title,
                'subtitle' => $sub,
                'slug' => $slug,
                'thumbnail_path' => $img,
                'cover_path' => $cover['path'] ?? null,
                'cover_focus' => $cover['focus'] ?? 50,
                'legacy_path' => $legacy,
                'sort_order' => $i + 1,
            ]);
        }
    }
}
