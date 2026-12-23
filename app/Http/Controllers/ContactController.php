<?php

namespace App\Http\Controllers;

use App\Models\ContactInquiry;
use App\Models\ImportantDate;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        return view('pages.contact', [
            'importantDates' => ImportantDate::active()->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['nullable', 'string', 'max:50'],
            'email' => ['required', 'email', 'max:150'],
            'inquiry' => ['required', 'string', 'max:2000'],
        ]);

        ContactInquiry::create($validated);

        return to_route('contact')->withFragment('inquiry-form')->with('success', 'Thank you! Your inquiry has been submitted successfully.');
    }
}
