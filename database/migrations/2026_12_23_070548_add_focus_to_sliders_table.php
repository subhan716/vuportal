<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Which part of a slide stays visible when it is cropped (0 = left, 100 = right),
     * on wide screens and on phones. The values for the original slides were in config/portal.php.
     */
    public function up(): void
    {
        Schema::table('sliders', function (Blueprint $table) {
            $table->unsignedTinyInteger('focus_wide')->default(50)->after('tooltip_path');
            $table->unsignedTinyInteger('focus_narrow')->default(50)->after('focus_wide');
        });

        foreach (['slider01' => [40, 55], 'slider02' => [10, 39], 'slider03' => [70, 76], 'slider04' => [0, 22], 'slider05' => [60, 66]] as $photo => [$wide, $narrow]) {
            DB::table('sliders')->where('image_path', "data1/images/{$photo}.jpg")->update(['focus_wide' => $wide, 'focus_narrow' => $narrow]);
        }
    }

    public function down(): void
    {
        Schema::table('sliders', function (Blueprint $table) {
            $table->dropColumn(['focus_wide', 'focus_narrow']);
        });
    }
};
