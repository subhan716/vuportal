<?php

namespace Database\Seeders;

use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class SiteSettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            ['campus_phone', 'Main Campus Phone', 'contact', '+92 52 4598908 - 10', 'text'],
            ['campus_mobile', 'Main Campus Mobile', 'contact', '+92 300 8678909', 'text'],
            ['shahabpura_phone', 'Shahabpura Campus Phone', 'contact', '+92 52 3258906-07', 'text'],
            ['primary_email', 'Primary Email', 'contact', 'info@cci.edu.pk', 'text'],
            ['vu_email', 'VU Campus Email', 'contact', 'pskt01@vu.edu.pk', 'text'],
            ['welcome_message', 'Welcome Message', 'about', 'Welcome New Students! Congratulations on your acceptance to the Virtual University of Pakistan. We are committed to helping you create a positive university experience.', 'textarea'],
            ['ceo_message', 'CEO Message', 'about', 'Establishment of Virtual University in March 2002 by the Government of Pakistan is a dream come true both for Male and Female students aspiring Higher Education.', 'textarea'],
            ['stat_campuses', 'Modern Campuses Count', 'stats', '2', 'number'],
            ['stat_systems', 'Computer Systems Count', 'stats', '360', 'number'],
            ['stat_events', 'Campus Events Count', 'stats', '50', 'number'],
            ['stat_hec', 'HEC Recognized (%)', 'stats', '100', 'number'],
        ];

        foreach ($settings as [$key, $label, $group, $value, $type]) {
            SiteSetting::updateOrCreate(['key' => $key], [
                'label' => $label,
                'group' => $group,
                'value' => $value,
                'type' => $type,
            ]);
        }
    }
}
