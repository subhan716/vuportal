<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\ImportantDate;

class ProgramController extends Controller
{
    public function show(string $slug)
    {
        $course = Course::with('modules')->where('slug', $slug)->where('is_active', true)->firstOrFail();

        return view('pages.programs.show', [
            'slug' => $slug,
            'course' => $course,
            'allCourses' => Course::active()->select('id', 'title', 'slug', 'duration')->get(),
            'importantDates' => ImportantDate::active()->get(),
        ]);
    }
}
