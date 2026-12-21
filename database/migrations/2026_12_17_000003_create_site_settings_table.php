<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->string('label');
            $table->string('group', 40)->default('general');
            $table->longText('value')->nullable();
            $table->string('type', 20)->default('text'); // text | textarea | image | pdf
            $table->timestamps();
        });

        Schema::table('contact_inquiries', function (Blueprint $table) {
            $table->text('admin_notes')->nullable()->after('status');
        });
    }

    public function down(): void
    {
        Schema::table('contact_inquiries', function (Blueprint $table) {
            $table->dropColumn('admin_notes');
        });
        Schema::dropIfExists('site_settings');
    }
};
