<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * The cover photo of an event and which part of it stays visible when cropped (0 = left, 100 = right).
     */
    public function up(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->string('cover_path')->nullable()->after('thumbnail_path');
            $table->unsignedTinyInteger('cover_focus')->default(50)->after('cover_path');
        });

        foreach (config('portal.event_covers', []) as $slug => $cover) {
            DB::table('events')->where('slug', $slug)->update(['cover_path' => $cover['path'], 'cover_focus' => $cover['focus'] ?? 50]);
        }
    }

    public function down(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->dropColumn(['cover_path', 'cover_focus']);
        });
    }
};
