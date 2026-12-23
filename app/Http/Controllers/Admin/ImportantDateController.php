<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ImportantDate;
use App\Services\ActivityLogger;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class ImportantDateController extends Controller
{
    public function index(): View
    {
        [$dates, $links] = ImportantDate::orderBy('sort_order')->orderBy('id')->get()
            ->partition(fn (ImportantDate $item): bool => filled($item->date_label));
        [$passed, $upcoming] = $dates->partition(fn (ImportantDate $item): bool => $item->hasPassed());

        return view('admin.important-dates.index', [
            'upcoming' => $upcoming,
            'passed' => $passed,
            'links' => $links,
            'next' => ImportantDate::nextUpcoming(),
        ]);
    }

    public function create(Request $request): View
    {
        return view('admin.important-dates.form', [
            'item' => new ImportantDate(['is_active' => true]),
            'isLink' => $request->query('type') === 'link',
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $item = ImportantDate::create([...$this->validated($request), 'sort_order' => (int) ImportantDate::max('sort_order') + 1]);
        ImportantDate::putInOrder();
        ActivityLogger::log('created_important_date', $item, "Added important date: {$item->title}");

        return redirect()->route('admin.important-dates.index')->with('success', "“{$item->title}” added.");
    }

    public function edit(ImportantDate $importantDate): View
    {
        return view('admin.important-dates.form', ['item' => $importantDate, 'isLink' => blank($importantDate->date_label)]);
    }

    public function update(Request $request, ImportantDate $importantDate): RedirectResponse
    {
        $importantDate->update($this->validated($request));
        ImportantDate::putInOrder();
        ActivityLogger::log('updated_important_date', $importantDate, "Updated important date: {$importantDate->title}");

        return redirect()->route('admin.important-dates.index')->with('success', "“{$importantDate->title}” saved.");
    }

    public function destroy(ImportantDate $importantDate): RedirectResponse
    {
        $importantDate->delete();
        ActivityLogger::log('deleted_important_date', null, "Deleted important date: {$importantDate->title}");

        return redirect()->route('admin.important-dates.index')->with('success', "“{$importantDate->title}” deleted.");
    }

    /**
     * A record is either a dated item or, without a date, one of the site's useful links.
     *
     * @return array{date_label: ?string, title: string, url: ?string, is_external: bool, is_active: bool}
     */
    private function validated(Request $request): array
    {
        $isLink = $request->input('type') === 'link';
        $data = $request->validate([
            'date' => [$isLink ? 'exclude' : 'required', 'date_format:Y-m-d'],
            'title' => ['required', 'string', 'max:255'],
            'url' => [$isLink ? 'required' : 'nullable', 'url:http,https', 'max:255'],
        ], [
            'date.*' => 'Choose a date.',
            'url.url' => 'Enter a full web address that starts with https://.',
        ], ['url' => 'web address']);

        return [
            'date_label' => $isLink ? null : Str::upper(Carbon::parse($data['date'])->format('d-M-Y')),
            'title' => $data['title'],
            'url' => $data['url'] ?? null,
            'is_external' => filled($data['url'] ?? null),
            'is_active' => $request->boolean('is_active'),
        ];
    }
}
