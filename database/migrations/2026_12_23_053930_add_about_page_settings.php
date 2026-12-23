<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * One-line summaries that were stored before the About pages could be edited. Without
     * them, the pages show the original text from config/pages.php.
     */
    private const UNUSED_SUMMARIES = [
        'welcome_message' => 'Welcome New Students! Congratulations on your acceptance to the Virtual University of Pakistan. We are committed to helping you create a positive university experience.',
        'ceo_message' => 'Establishment of Virtual University in March 2002 by the Government of Pakistan is a dream come true both for Male and Female students aspiring Higher Education.',
    ];

    public function up(): void
    {
        foreach (self::UNUSED_SUMMARIES as $key => $summary) {
            DB::table('site_settings')->where('key', $key)->where('value', $summary)->delete();
        }
    }
};
