<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ImportantDate;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;

class ImportantDateController extends Controller
{
    public function index()
    {
        return view('admin.important-dates.index', [
            'dates' => ImportantDate::orderBy('sort_order')->paginate(10),
        ]);
    }

    public function create()
    {
        return view('admin.important-dates.form', ['date' => new ImportantDate()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'date_label' => ['nullable', 'string', 'max:50'],
            'title' => ['required', 'string', 'max:255'],
            'url' => ['nullable', 'url', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_external' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $item = ImportantDate::create([
            'date_label' => $data['date_label'] ?? null,
            'title' => $data['title'],
            'url' => $data['url'] ?? null,
            'is_external' => $request->boolean('is_external'),
            'sort_order' => $data['sort_order'] ?? 0,
            'is_active' => $request->boolean('is_active', true),
        ]);

        ActivityLogger::log('created_important_date', $item, "Added notice: {$item->title}");

        return redirect()->route('admin.important-dates.index')->with('success', 'Important date added.');
    }

    public function edit(ImportantDate $importantDate)
    {
        return view('admin.important-dates.form', ['date' => $importantDate]);
    }

    public function update(Request $request, ImportantDate $importantDate)
    {
        $data = $request->validate([
            'date_label' => ['nullable', 'string', 'max:50'],
            'title' => ['required', 'string', 'max:255'],
            'url' => ['nullable', 'url', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_external' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $importantDate->update([
            'date_label' => $data['date_label'] ?? null,
            'title' => $data['title'],
            'url' => $data['url'] ?? null,
            'is_external' => $request->boolean('is_external'),
            'sort_order' => $data['sort_order'] ?? 0,
            'is_active' => $request->boolean('is_active'),
        ]);

        ActivityLogger::log('updated_important_date', $importantDate, "Updated notice: {$importantDate->title}");

        return redirect()->route('admin.important-dates.index')->with('success', 'Important date updated.');
    }

    public function destroy(ImportantDate $importantDate)
    {
        $title = $importantDate->title;
        $importantDate->delete();
        ActivityLogger::log('deleted_important_date', null, "Deleted notice: {$title}");

        return redirect()->route('admin.important-dates.index')->with('success', 'Important date deleted.');
    }
}
