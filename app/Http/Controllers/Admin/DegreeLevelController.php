<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DegreeLevel;
use App\Services\ActivityLogger;
use App\Services\TextLines;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class DegreeLevelController extends Controller
{
    public function create(): View
    {
        return view('admin.degrees.level', ['level' => new DegreeLevel(['is_active' => true, 'programs' => []])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $level = DegreeLevel::create([...$this->validated($request), 'sort_order' => (int) DegreeLevel::max('sort_order') + 1]);
        ActivityLogger::log('created_degree_level', $level, "Added degree level: {$level->name}");

        return redirect()->route('admin.degree-faculties.index')->with('success', "“{$level->name}” added.");
    }

    public function edit(DegreeLevel $degreeLevel): View
    {
        return view('admin.degrees.level', ['level' => $degreeLevel]);
    }

    public function update(Request $request, DegreeLevel $degreeLevel): RedirectResponse
    {
        $degreeLevel->update($this->validated($request));
        ActivityLogger::log('updated_degree_level', $degreeLevel, "Updated degree level: {$degreeLevel->name}");

        return redirect()->route('admin.degree-faculties.index')->with('success', "“{$degreeLevel->name}” saved.");
    }

    public function destroy(DegreeLevel $degreeLevel): RedirectResponse
    {
        $degreeLevel->delete();
        ActivityLogger::log('deleted_degree_level', null, "Deleted degree level: {$degreeLevel->name}");

        return redirect()->route('admin.degree-faculties.index')->with('success', "“{$degreeLevel->name}” deleted.");
    }

    /**
     * @return array{name: string, url: ?string, programs: list<string>, is_active: bool}
     */
    private function validated(Request $request): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'programs' => ['required', 'string', 'max:10000', function (string $attribute, string $value, Closure $fail): void {
                foreach (TextLines::items($value) as $line) {
                    if (str_contains($line, '|') && (Str::startsWith($line, '|') || ! Str::isUrl(trim(Str::afterLast($line, '|')), ['http', 'https']))) {
                        $fail("Check this line: “{$line}”. Write it as: Name | https://address");
                    }
                }
            }],
            'url' => ['nullable', 'url:http,https', 'max:255'],
        ], ['url.url' => 'Enter a full web address that starts with https://.'], ['url' => 'web address']);

        return [
            'name' => $data['name'],
            'url' => $data['url'] ?? null,
            'programs' => TextLines::items($data['programs']),
            'is_active' => $request->boolean('is_active'),
        ];
    }
}
