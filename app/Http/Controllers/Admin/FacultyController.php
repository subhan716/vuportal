<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FacultyMember;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;

class FacultyController extends Controller
{
    public function index()
    {
        return view('admin.faculty.index', [
            'members' => FacultyMember::orderBy('sort_order')->paginate(10),
        ]);
    }

    public function create()
    {
        return view('admin.faculty.form', ['member' => new FacultyMember()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'designation' => ['required', 'string', 'max:150'],
            'qualification' => ['nullable', 'string', 'max:150'],
            'department' => ['nullable', 'string', 'max:150'],
            'email' => ['nullable', 'email', 'max:150'],
            'campus' => ['required', 'string', 'max:60'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $member = FacultyMember::create($data + ['is_active' => $request->boolean('is_active', true)]);
        ActivityLogger::log('created_faculty', $member, "Added faculty: {$member->name}");

        return redirect()->route('admin.faculty.index')->with('success', 'Faculty member added.');
    }

    public function edit(FacultyMember $faculty)
    {
        return view('admin.faculty.form', ['member' => $faculty]);
    }

    public function update(Request $request, FacultyMember $faculty)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'designation' => ['required', 'string', 'max:150'],
            'qualification' => ['nullable', 'string', 'max:150'],
            'department' => ['nullable', 'string', 'max:150'],
            'email' => ['nullable', 'email', 'max:150'],
            'campus' => ['required', 'string', 'max:60'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $faculty->update($data + ['is_active' => $request->boolean('is_active')]);
        ActivityLogger::log('updated_faculty', $faculty, "Updated faculty: {$faculty->name}");

        return redirect()->route('admin.faculty.index')->with('success', 'Faculty member updated.');
    }

    public function destroy(FacultyMember $faculty)
    {
        $name = $faculty->name;
        $faculty->delete();
        ActivityLogger::log('deleted_faculty', null, "Deleted faculty: {$name}");

        return redirect()->route('admin.faculty.index')->with('success', 'Faculty member deleted.');
    }
}
