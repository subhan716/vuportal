<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Position holders were listed from the first convocation to the latest. Students of one convocation keep their order.
     */
    public function up(): void
    {
        foreach (['gold_medalist', 'position_holder'] as $type) {
            DB::table('achievers')->where('type', $type)->orderBy('sort_order')->orderBy('id')->get(['id', 'convocation_group'])
                ->sortByDesc(fn (object $achiever): int => (int) $achiever->convocation_group)
                ->values()
                ->each(fn (object $achiever, int $index) => DB::table('achievers')->where('id', $achiever->id)->update(['sort_order' => $index + 1]));
        }
    }

    public function down(): void
    {
        // The earlier order was a mistake, so it is not restored.
    }
};
