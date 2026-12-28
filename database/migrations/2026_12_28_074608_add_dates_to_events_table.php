<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->date('starts_on')->nullable()->after('subtitle');
            $table->date('ends_on')->nullable()->after('starts_on');
            $table->boolean('is_announced')->default(false)->after('ends_on');
        });
    }

    public function down(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->dropColumn(['starts_on', 'ends_on', 'is_announced']);
        });
    }
};
