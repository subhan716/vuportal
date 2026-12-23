<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /** Old setting => page and field that replace it. */
    private const KEYS = [
        'campus_phone' => 'settings.railway_phone',
        'shahabpura_phone' => 'settings.shahabpura_phone',
        'campus_mobile' => 'settings.mobile',
        'primary_email' => 'settings.email',
        'vu_email' => 'settings.vu_email',
        'stat_campuses' => 'settings.campus_count',
        'stat_systems' => 'settings.computer_count',
        'welcome_message' => 'about.welcome_message',
        'welcome_topics' => 'about.welcome_topics',
        'ceo_message' => 'about.ceo_message',
        'ceo_offers' => 'about.ceo_offers',
        'affiliations' => 'about.affiliations',
        'focal_railway_name' => 'about.focal_railway_name',
        'focal_railway_phone' => 'about.focal_railway_phone',
        'focal_railway_email' => 'about.focal_railway_email',
        'focal_shahabpura_name' => 'about.focal_shahabpura_name',
        'focal_shahabpura_phone' => 'about.focal_shahabpura_phone',
        'focal_shahabpura_email' => 'about.focal_shahabpura_email',
    ];

    /**
     * Site settings and About texts are now edited like the other pages, where only changed values are stored.
     */
    public function up(): void
    {
        $originals = [];
        foreach (['settings', 'about'] as $page) {
            foreach (config("pages.{$page}.sections") as $section) {
                foreach ($section['fields'] as $key => $field) {
                    $originals["{$page}.{$key}"] = $field['default'];
                }
            }
        }

        foreach (self::KEYS as $old => $new) {
            $setting = DB::table('site_settings')->where('key', $old);
            $value = trim(str_replace("\r\n", "\n", (string) $setting->value('value')));

            if ($value === '' || $value === $originals[$new]) {
                $setting->delete();
            } else {
                $setting->update(['key' => $new, 'group' => 'pages', 'value' => $value]);
            }
        }
    }

    public function down(): void
    {
        foreach (self::KEYS as $old => $new) {
            DB::table('site_settings')->where('key', $new)->update([
                'key' => $old,
                'group' => match (true) {
                    str_starts_with($new, 'about.') => 'about',
                    str_ends_with($new, '_count') => 'stats',
                    default => 'contact',
                },
            ]);
        }
    }
};
