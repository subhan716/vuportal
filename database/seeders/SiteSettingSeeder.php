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
            ['stat_campuses', 'Modern Campuses Count', 'stats', '2', 'number'],
            ['stat_systems', 'Computer Systems Count', 'stats', '360', 'number'],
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
