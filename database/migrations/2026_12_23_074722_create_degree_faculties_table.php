<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Virtual University's degree programs, edited in the admin panel. They start
     * with the lists transcribed from the campus posters and brochure in config/portal.php.
     */
    public function up(): void
    {
        Schema::create('degree_faculties', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('slug')->unique();
            $table->string('photo_path');
            $table->string('photo_alt')->nullable();
            $table->unsignedTinyInteger('photo_focus')->default(50);
            $table->string('poster_path')->nullable();
            $table->json('subjects');
            $table->json('levels');
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('degree_levels', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('url')->nullable();
            $table->json('programs');
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        foreach (config('portal.faculties', []) as $index => $faculty) {
            DB::table('degree_faculties')->insert([
                'name' => $faculty['name'],
                'slug' => $faculty['slug'],
                'photo_path' => $faculty['photo'],
                'photo_alt' => $faculty['photo_alt'],
                'poster_path' => $faculty['poster'],
                'subjects' => json_encode($faculty['subjects']),
                'levels' => json_encode($faculty['levels']),
                'sort_order' => $index + 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        foreach (config('portal.degree_levels', []) as $index => $level) {
            DB::table('degree_levels')->insert([
                'name' => $level['name'],
                'url' => $level['url'],
                'programs' => json_encode($level['programs']),
                'sort_order' => $index + 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('degree_levels');
        Schema::dropIfExists('degree_faculties');
    }
};
