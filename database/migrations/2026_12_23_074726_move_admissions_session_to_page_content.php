<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * The open session is now edited with the rest of the Admissions page. A blank one is not stored.
     */
    public function up(): void
    {
        DB::table('site_settings')->where('key', 'admissions_session')->where(fn ($query) => $query->whereNull('value')->orWhere('value', ''))->delete();
        DB::table('site_settings')->where('key', 'admissions_session')->update(['key' => 'admissions.session', 'group' => 'pages']);
    }

    public function down(): void
    {
        DB::table('site_settings')->where('key', 'admissions.session')->update(['key' => 'admissions_session', 'group' => 'admissions']);
    }
};
