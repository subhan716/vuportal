<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * The homepage counts events itself and states HEC approval in words, so neither setting was read.
     */
    public function up(): void
    {
        DB::table('site_settings')->whereIn('key', ['stat_events', 'stat_hec'])->delete();
    }

    public function down(): void
    {
        DB::table('site_settings')->insertOrIgnore([
            ['key' => 'stat_events', 'label' => 'Campus Events Count', 'group' => 'stats', 'value' => '50', 'type' => 'number'],
            ['key' => 'stat_hec', 'label' => 'HEC Recognized (%)', 'group' => 'stats', 'value' => '100', 'type' => 'number'],
        ]);
    }
};
