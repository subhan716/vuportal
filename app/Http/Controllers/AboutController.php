<?php

namespace App\Http\Controllers;

use App\Models\ImportantDate;
use App\Services\AboutContent;
use Illuminate\Contracts\View\View;

class AboutController extends Controller
{
    public function page(string $section, AboutContent $about): View
    {
        abort_unless(in_array($section, ['welcome', 'ceo-message', 'affiliations', 'harassment-policy'], true), 404);

        return view("pages.about.{$section}", [
            'about' => $about,
            'importantDates' => ImportantDate::active()->get(),
        ]);
    }
}
