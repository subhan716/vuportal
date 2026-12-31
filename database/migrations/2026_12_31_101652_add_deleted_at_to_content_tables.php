<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const array TABLES = ['announcements', 'events', 'important_dates', 'degree_faculties', 'degree_levels', 'courses', 'achievers', 'success_stories', 'faculty_members', 'sliders', 'contact_inquiries'];

    /**
     * Deleted items stay in their table for 30 days, so that they can be restored.
     */
    public function up(): void
    {
        foreach (self::TABLES as $name) {
            Schema::table($name, fn (Blueprint $table) => $table->softDeletes());
        }
    }

    public function down(): void
    {
        foreach (self::TABLES as $name) {
            Schema::table($name, fn (Blueprint $table) => $table->dropSoftDeletes());
        }
    }
};
