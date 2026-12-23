<?php

use App\Services\AboutContent;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * One-line summaries that were stored before the About pages read these settings.
     */
    private const UNUSED_SUMMARIES = [
        'welcome_message' => 'Welcome New Students! Congratulations on your acceptance to the Virtual University of Pakistan. We are committed to helping you create a positive university experience.',
        'ceo_message' => 'Establishment of Virtual University in March 2002 by the Government of Pakistan is a dream come true both for Male and Female students aspiring Higher Education.',
    ];

    public function up(): void
    {
        foreach (AboutContent::defaults() as $key => $setting) {
            $existing = DB::table('site_settings')->where('key', $key)->first();

            if ($existing === null) {
                DB::table('site_settings')->insert([...$setting, 'key' => $key, 'group' => 'about', 'created_at' => now(), 'updated_at' => now()]);

                continue;
            }

            $keepValue = filled($existing->value) && $existing->value !== (self::UNUSED_SUMMARIES[$key] ?? null);

            DB::table('site_settings')->where('key', $key)->update([
                ...$setting,
                'value' => $keepValue ? $existing->value : $setting['value'],
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        DB::table('site_settings')
            ->whereIn('key', array_diff(array_keys(AboutContent::defaults()), array_keys(self::UNUSED_SUMMARIES)))
            ->delete();
    }
};
