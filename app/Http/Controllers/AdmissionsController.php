<?php

namespace App\Http\Controllers;

use App\Models\ImportantDate;
use App\Models\SiteSetting;
use Illuminate\Contracts\View\View;

class AdmissionsController extends Controller
{
    public function index(): View
    {
        return view('pages.admissions', [
            'session' => SiteSetting::getValue('admissions_session', ''),
            'admissions' => config('portal.admissions'),
            'faculties' => config('portal.faculties'),
            'dates' => ImportantDate::active()->get()->filter(fn (ImportantDate $date): bool => $date->calendarDate() !== null),
        ]);
    }
}
