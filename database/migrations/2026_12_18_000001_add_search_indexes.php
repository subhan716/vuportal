<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->index(['is_active', 'title'], 'events_active_title_idx');
        });
        Schema::table('courses', function (Blueprint $table) {
            $table->index(['is_active', 'title'], 'courses_active_title_idx');
        });
        Schema::table('achievers', function (Blueprint $table) {
            $table->index(['is_active', 'name'], 'achievers_active_name_idx');
        });
        Schema::table('success_stories', function (Blueprint $table) {
            $table->index(['is_active', 'name'], 'stories_active_name_idx');
        });
    }

    public function down(): void
    {
        Schema::table('events', fn (Blueprint $t) => $t->dropIndex('events_active_title_idx'));
        Schema::table('courses', fn (Blueprint $t) => $t->dropIndex('courses_active_title_idx'));
        Schema::table('achievers', fn (Blueprint $t) => $t->dropIndex('achievers_active_name_idx'));
        Schema::table('success_stories', fn (Blueprint $t) => $t->dropIndex('stories_active_name_idx'));
    }
};
