<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Gives each program the address of its page on the Virtual University site. Programs an admin renamed or linked are left alone.
     */
    public function up(): void
    {
        foreach (config('portal.degree_levels', []) as $level) {
            $lines = collect($level['programs'])->keyBy(fn (string $line): string => trim(Str::beforeLast($line, '|')));

            foreach (DB::table('degree_levels')->where('name', $level['name'])->get(['id', 'programs']) as $row) {
                $programs = array_map(fn (string $program): string => $lines[$program] ?? $program, json_decode($row->programs, true));
                DB::table('degree_levels')->where('id', $row->id)->update(['programs' => json_encode($programs, JSON_UNESCAPED_SLASHES)]);
            }
        }
    }

    public function down(): void
    {
        foreach (DB::table('degree_levels')->get(['id', 'programs']) as $row) {
            $programs = array_map(fn (string $program): string => trim(Str::before($program, '|')), json_decode($row->programs, true));
            DB::table('degree_levels')->where('id', $row->id)->update(['programs' => json_encode($programs)]);
        }
    }
};
