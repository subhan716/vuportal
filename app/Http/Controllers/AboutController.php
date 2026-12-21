<?php

namespace App\Http\Controllers;

use App\Models\ImportantDate;

class AboutController extends Controller
{
    public function page(string $section)
    {
        abort_unless(in_array($section, ['welcome', 'ceo-message', 'affiliations', 'harassment-policy'], true), 404);

        return view("pages.about.{$section}", [
            'importantDates' => ImportantDate::active()->get(),
        ]);
    }
}
