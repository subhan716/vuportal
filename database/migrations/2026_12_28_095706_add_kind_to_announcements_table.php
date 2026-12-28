<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * What an announcement is about, which decides how it looks, and when and where it takes place.
     */
    public function up(): void
    {
        Schema::table('announcements', function (Blueprint $table) {
            $table->string('kind', 20)->default('general')->after('id');
            $table->string('when_text', 80)->nullable()->after('body');
            $table->string('where_text', 80)->nullable()->after('when_text');
        });

        DB::table('announcements')->where('link_page', 'admissions')->update(['kind' => 'admissions']);
    }

    public function down(): void
    {
        Schema::table('announcements', function (Blueprint $table) {
            $table->dropColumn(['kind', 'when_text', 'where_text']);
        });
    }
};
