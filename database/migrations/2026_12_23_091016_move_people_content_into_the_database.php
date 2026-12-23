<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Photo positions, story articles and featured stories used to live in config and a JSON file.
     * They move to the records themselves, so the admin panel can edit them.
     */
    public function up(): void
    {
        Schema::table('achievers', function (Blueprint $table) {
            $table->unsignedTinyInteger('photo_focus')->default(50)->after('image_path');
        });
        Schema::table('success_stories', function (Blueprint $table) {
            $table->unsignedTinyInteger('image_focus')->default(50)->after('image_path');
            $table->string('subtitle')->nullable()->after('name');
            $table->string('photo_path')->nullable()->after('image_focus');
            $table->unsignedTinyInteger('photo_focus')->default(50)->after('photo_path');
            $table->unsignedTinyInteger('feature_focus')->default(50)->after('photo_focus');
            $table->boolean('is_featured')->default(false)->after('is_active');
        });

        foreach (config('portal.photo_focus', []) as $path => $focus) {
            DB::table('achievers')->where('image_path', $path)->update(['photo_focus' => (int) $focus]);
            DB::table('success_stories')->where('image_path', $path)->update(['image_focus' => (int) $focus]);
        }

        foreach (config('portal.stories', []) as $slug => $story) {
            DB::table('success_stories')->where('target_url', "/success-stories/{$slug}")->update([...$story, 'slug' => $slug, 'target_url' => '']);
        }

        // Medalists kept their convocation in position_title, position holders in convocation_group.
        DB::table('achievers')->whereNotNull('position_title')->update(['convocation_group' => DB::raw('position_title')]);
        DB::table('achievers')->where('cgpa', 'like', 'CGPA:%')->get(['id', 'cgpa'])->each(
            fn (object $achiever): int => DB::table('achievers')->where('id', $achiever->id)->update(['cgpa' => trim(substr($achiever->cgpa, 5))]),
        );
        Schema::table('achievers', fn (Blueprint $table) => $table->dropColumn('position_title'));
    }

    public function down(): void
    {
        Schema::table('achievers', fn (Blueprint $table) => $table->string('position_title')->nullable()->after('cgpa'));
        DB::table('achievers')->where('type', 'gold_medalist')->update(['position_title' => DB::raw('convocation_group')]);
        DB::table('success_stories')->where('target_url', '')->get(['id', 'slug'])->each(
            fn (object $story): int => DB::table('success_stories')->where('id', $story->id)->update(['target_url' => "/success-stories/{$story->slug}"]),
        );

        Schema::table('achievers', fn (Blueprint $table) => $table->dropColumn('photo_focus'));
        Schema::table('success_stories', fn (Blueprint $table) => $table->dropColumn(['image_focus', 'subtitle', 'photo_path', 'photo_focus', 'feature_focus', 'is_featured']));
    }
};
