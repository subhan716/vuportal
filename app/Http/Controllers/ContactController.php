<?php

namespace App\Http\Controllers;

use App\Models\ContactInquiry;
use App\Models\ImportantDate;
use App\Services\PortalLayout;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        return view('pages.contact', [
            'importantDates' => ImportantDate::active()->get(),
        ]);
    }

    public function store(Request $request, PortalLayout $layout)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['nullable', 'string', 'max:50', 'regex:/^\+?[\d\s()-]{7,}$/'],
            'email' => ['required', 'email', 'max:150'],
            'inquiry' => ['required', 'string', 'max:2000'],
        ], [
            'name.required' => 'Please enter your name.',
            'phone.regex' => 'Please enter a full phone number, such as 0300 1234567, or leave this empty.',
            'email.required' => 'Please enter your email address, so we can reply.',
            'email.email' => 'Please enter a full email address, such as name@example.com.',
            'inquiry.required' => 'Please write your question or message.',
            'max' => 'This is too long. Please keep it under :max characters.',
        ]);

        // People never see this field, so only automated senders fill it in.
        if (blank($request->input('contact_reference'))) {
            ContactInquiry::create($validated);
        }

        return to_route('contact')->withFragment('inquiry-form')->with('success', $layout->labels()->text('contact_thanks'));
    }
}
