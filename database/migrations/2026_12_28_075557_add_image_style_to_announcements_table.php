<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Whether the picture is a finished poster, shown alone, or a photo that the site puts the text on.
     */
    public function up(): void
    {
        Schema::table('announcements', function (Blueprint $table) {
            $table->string('image_style', 10)->default('photo')->after('image_path');
            $table->unsignedTinyInteger('image_focus')->default(50)->after('image_style');
        });
    }

    public function down(): void
    {
        Schema::table('announcements', function (Blueprint $table) {
            $table->dropColumn(['image_style', 'image_focus']);
        });
    }
};
