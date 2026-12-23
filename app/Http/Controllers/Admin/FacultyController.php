<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FacultyMember;
use App\Services\ActivityLogger;
use App\Services\AdminList;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class FacultyController extends Controller
{
    public function index(Request $request): View
    {
        $list = new AdminList($request, 'faculty');

        return view('admin.faculty.index', [
            'list' => $list,
            'members' => $list->paginate(FacultyMember::query(), ['name', 'designation', 'qualification', 'department', 'email']),
        ]);
    }

    public function create(): View
    {
        return view('admin.faculty.form', ['member' => new FacultyMember(['is_active' => true])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $member = FacultyMember::create([...$this->validated($request), 'sort_order' => (int) FacultyMember::max('sort_order') + 1]);
        ActivityLogger::log('created_faculty', $member, "Added staff member: {$member->name}");

        return redirect()->route('admin.faculty.index', ['page' => (int) ceil(FacultyMember::count() / AdminList::PER_PAGE)])->with('success', "“{$member->name}” added at the end of the list.");
    }

    public function edit(FacultyMember $faculty): View
    {
        return view('admin.faculty.form', ['member' => $faculty]);
    }

    public function update(Request $request, FacultyMember $faculty): RedirectResponse
    {
        $faculty->update($this->validated($request));
        ActivityLogger::log('updated_faculty', $faculty, "Updated staff member: {$faculty->name}");

        return redirect()->to(AdminList::url('faculty'))->with('success', "“{$faculty->name}” saved.");
    }

    public function destroy(FacultyMember $faculty): RedirectResponse
    {
        $faculty->delete();
        ActivityLogger::log('deleted_faculty', null, "Deleted staff member: {$faculty->name}");

        return redirect()->to(AdminList::url('faculty'))->with('success', "“{$faculty->name}” deleted.");
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'designation' => ['required', 'string', 'max:150'],
            'qualification' => ['nullable', 'string', 'max:150'],
            'department' => ['nullable', 'string', 'max:150'],
            'email' => ['nullable', 'email', 'max:150'],
        ], [], ['designation' => 'job title', 'department' => 'area']);

        return [...$data, 'is_active' => $request->boolean('is_active')];
    }
}
