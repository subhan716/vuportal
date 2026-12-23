<?php

namespace App\Http\Controllers;

use App\Models\DegreeFaculty;
use App\Models\DegreeLevel;
use App\Models\ImportantDate;
use App\Services\PageContent;
use Illuminate\Contracts\View\View;

class AdmissionsController extends Controller
{
    public function index(): View
    {
        $content = new PageContent('admissions');

        return view('pages.admissions', [
            'content' => $content,
            'session' => $content->text('session'),
            'levels' => DegreeLevel::active()->get(),
            'faculties' => DegreeFaculty::active()->get(),
            'dates' => ImportantDate::active()->get()->filter(fn (ImportantDate $date): bool => $date->calendarDate() !== null),
        ]);
    }
}
